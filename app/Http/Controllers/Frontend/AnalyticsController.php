<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Department;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $company = $user->company;

        if (!$company) {
            abort(403, 'Компания не найдена');
        }

        $period = $request->input('period', '30');
        $departmentId = $request->input('department_id');

        $startDate = match ($period) {
            '7'     => Carbon::now()->subDays(7)->startOfDay(),
            '30'    => Carbon::now()->subDays(30)->startOfDay(),
            '90'    => Carbon::now()->subDays(90)->startOfDay(),
            default => null,
        };

        // Все отделы компании для фильтра и статистики
        $departments = $company->departments()->withCount('tasks')->get();
        $departmentIds = $departmentId
            ? [(int) $departmentId]
            : $departments->pluck('id')->toArray();

        // Базовый запрос по задачам компании
        $tasksQuery = Task::whereIn('department_id', $departmentIds);
        if ($startDate) {
            $tasksQuery->where('created_at', '>=', $startDate);
        }

        $totalTasks = (clone $tasksQuery)->count();
        $completedTasks = (clone $tasksQuery)->where('status', 'выполнена')->count();
        $overdueTasks = (clone $tasksQuery)
            ->where('status', '!=', 'выполнена')
            ->where(function ($q) {
                $q->where('status', 'просрочена')
                  ->orWhere('deadline', '<', now());
            })
            ->count();

        $completedRate = $totalTasks > 0
            ? round(($completedTasks / $totalTasks) * 100)
            : 0;

        // Подсчет отработанного времени
        $workedMinutes = $this->getCompanyWorkedMinutes($company->id, $startDate);
        $workedHoursFormatted = $this->formatMinutes($workedMinutes);

        $kpi = [
            'total_tasks'    => $totalTasks,
            'completed_rate' => $completedRate,
            'overdue_tasks'  => $overdueTasks,
            'worked_hours'   => $workedHoursFormatted,
        ];

        // Данные для линейного графика: Создано vs Завершено (по дням)
        $chartTrend = $this->buildTrendChart($company->id, $departmentIds, $period);

        // Данные для кольцевой диаграммы по статусам
        $chartStatus = [
            (clone $tasksQuery)->where('status', 'не назначена')->count(),
            (clone $tasksQuery)->where('status', 'в работе')->count(),
            (clone $tasksQuery)->where('status', 'на проверке')->count(),
            $overdueTasks,
        ];

        // Эффективность по отделам
        $departmentStats = $departments->map(function (Department $dept) use ($startDate) {
            $q = $dept->tasks();
            if ($startDate) {
                $q->where('created_at', '>=', $startDate);
            }
            return [
                'name'      => $dept->name,
                'total'     => (clone $q)->count(),
                'completed' => (clone $q)->where('status', 'выполнена')->count(),
            ];
        })->values();

        // Определяем реальные колонки привязки сотрудника в таблице tasks
        $taskColumns = Schema::getColumnListing('tasks');
        $userColumnCandidates = array_intersect(
            ['assigned_to', 'executor_id', 'assignee_id', 'responsible_id', 'user_id', 'created_by', 'author_id'],
            $taskColumns
        );
        $hasPivotUsers = Schema::hasTable('task_user');

        // Активность сотрудников компании
        $employees = $company->users()->where('is_active', true)->get();
        $employeeStats = $employees->map(function ($emp) use ($departmentIds, $startDate, $userColumnCandidates, $hasPivotUsers) {
            $empTasks = Task::whereIn('department_id', $departmentIds);

            $empTasks->where(function ($q) use ($emp, $userColumnCandidates, $hasPivotUsers) {
                $hasCondition = false;

                foreach ($userColumnCandidates as $col) {
                    if (!$hasCondition) {
                        $q->where($col, $emp->id);
                        $hasCondition = true;
                    } else {
                        $q->orWhere($col, $emp->id);
                    }
                }

                if ($hasPivotUsers) {
                    $method = $hasCondition ? 'orWhereExists' : 'whereExists';
                    $q->$method(function ($sub) use ($emp) {
                        $sub->select(DB::raw(1))
                            ->from('task_user')
                            ->whereColumn('task_user.task_id', 'tasks.id')
                            ->where('task_user.user_id', $emp->id);
                    });
                }
            });

            if ($startDate) {
                $empTasks->where('created_at', '>=', $startDate);
            }

            $total = (clone $empTasks)->count();
            $completed = (clone $empTasks)->where('status', 'выполнена')->count();
            $overdue = (clone $empTasks)
                ->where('status', '!=', 'выполнена')
                ->where(function ($q) {
                    $q->where('status', 'просрочена')->orWhere('deadline', '<', now());
                })
                ->count();

            $empMinutes = $this->getUserWorkedMinutes($emp->id, $startDate);

            return [
                'name'        => $emp->name,
                'total'       => $total,
                'completed'   => $completed,
                'overdue'     => $overdue,
                'worked_time' => $this->formatMinutes($empMinutes),
            ];
        })->sortByDesc('completed')->values();

        return view('frontend.analytics.index', compact(
            'kpi',
            'departments',
            'chartTrend',
            'chartStatus',
            'departmentStats',
            'employeeStats'
        ));
    }

    private function buildTrendChart(int $companyId, array $departmentIds, string $period): array
    {
        $days = match ($period) {
            '7'     => 7,
            '90'    => 30,
            default => 14,
        };

        $labels = [];
        $created = [];
        $completed = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dateStr = $date->format('Y-m-d');

            $labels[] = $date->locale('ru')->translatedFormat('d M');

            $created[] = Task::whereIn('department_id', $departmentIds)
                ->whereDate('created_at', $dateStr)
                ->count();

            $completedCount = Activity::forCompany($companyId)
                ->ofType('task_completed')
                ->whereDate('created_at', $dateStr)
                ->count();

            if ($completedCount === 0) {
                $completedCount = Task::whereIn('department_id', $departmentIds)
                    ->where('status', 'выполнена')
                    ->whereDate('updated_at', $dateStr)
                    ->count();
            }

            $completed[] = $completedCount;
        }

        return [
            'labels'    => $labels,
            'created'   => $created,
            'completed' => $completed,
        ];
    }

    private function getCompanyWorkedMinutes(int $companyId, ?Carbon $startDate): int
    {
        if (Schema::hasTable('user_sessions') && Schema::hasColumn('user_sessions', 'duration_minutes')) {
            $q = DB::table('user_sessions')
                ->join('users', 'users.id', '=', 'user_sessions.user_id')
                ->where('users.company_id', $companyId);
            if ($startDate) {
                $q->where('user_sessions.created_at', '>=', $startDate);
            }
            return (int) $q->sum('duration_minutes');
        }

        if (Schema::hasTable('attendances') && Schema::hasColumn('attendances', 'minutes')) {
            $q = DB::table('attendances')
                ->join('users', 'users.id', '=', 'attendances.user_id')
                ->where('users.company_id', $companyId);
            if ($startDate) {
                $q->where('attendances.created_at', '>=', $startDate);
            }
            return (int) $q->sum('minutes');
        }

        return 0;
    }

    private function getUserWorkedMinutes(int $userId, ?Carbon $startDate): int
    {
        if (Schema::hasTable('user_sessions') && Schema::hasColumn('user_sessions', 'duration_minutes')) {
            $q = DB::table('user_sessions')->where('user_id', $userId);
            if ($startDate) {
                $q->where('created_at', '>=', $startDate);
            }
            return (int) $q->sum('duration_minutes');
        }

        if (Schema::hasTable('attendances') && Schema::hasColumn('attendances', 'minutes')) {
            $q = DB::table('attendances')->where('user_id', $userId);
            if ($startDate) {
                $q->where('created_at', '>=', $startDate);
            }
            return (int) $q->sum('minutes');
        }

        return 0;
    }

    private function formatMinutes(int $minutes): string
    {
        if ($minutes <= 0) {
            return '0 мин';
        }
        $hours = intdiv($minutes, 60);
        $mins = $minutes % 60;

        return $hours > 0 ? "{$hours} ч {$mins} м" : "{$mins} мин";
    }
}
