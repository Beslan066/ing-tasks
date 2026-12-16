<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Department;
use App\Models\Task;
use App\Models\UserVisit;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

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

        $departments = $company->departments()->get();
        $departmentIds = $departmentId
            ? [(int) $departmentId]
            : $departments->pluck('id')->toArray();

        // Базовый запрос по командным задачам компании (исключаем личные is_personal)
        $tasksQuery = Task::where('company_id', $company->id)
            ->where(function ($q) {
                $q->where('is_personal', false)->orWhereNull('is_personal');
            });

        if ($departmentId) {
            $tasksQuery->where('department_id', (int) $departmentId);
        }

        if ($startDate) {
            $tasksQuery->where('created_at', '>=', $startDate);
        }

        $totalTasks = (clone $tasksQuery)->count();
        $completedTasks = (clone $tasksQuery)->where('status', Task::STATUS_COMPLETED)->count();
        $overdueTasks = (clone $tasksQuery)
            ->where('status', '!=', Task::STATUS_COMPLETED)
            ->where(function ($q) {
                $q->where('status', Task::STATUS_OVERDUE)
                  ->orWhere('deadline', '<', now());
            })
            ->count();

        $completedRate = $totalTasks > 0
            ? round(($completedTasks / $totalTasks) * 100)
            : 0;

        // Отработанное время по всей компании из модели UserVisit (total_time_seconds)
        $companyUserIds = $company->users()->pluck('id');
        $visitsQuery = UserVisit::whereIn('user_id', $companyUserIds);
        if ($startDate) {
            $visitsQuery->where('date', '>=', $startDate->toDateString());
        }
        $totalSeconds = (int) $visitsQuery->sum('total_time_seconds');

        $kpi = [
            'total_tasks'    => $totalTasks,
            'completed_rate' => $completedRate,
            'overdue_tasks'  => $overdueTasks,
            'worked_hours'   => $this->formatSeconds($totalSeconds),
        ];

        // Линейный график: Создано vs Завершено по дням
        $chartTrend = $this->buildTrendChart($company->id, $departmentId ? (int) $departmentId : null, $period);

        // Кольцевая диаграмма по реальным статусам модели Task
        $chartStatus = [
            (clone $tasksQuery)->whereIn('status', [Task::STATUS_NOT_ASSIGNED, Task::STATUS_ASSIGNED])->count(),
            (clone $tasksQuery)->where('status', Task::STATUS_IN_PROGRESS)->count(),
            (clone $tasksQuery)->where('status', Task::STATUS_REVIEW)->count(),
            $overdueTasks,
        ];

        // Эффективность отделов
        $departmentStats = $departments->map(function (Department $dept) use ($startDate) {
            $q = $dept->tasks()->where(function ($sub) {
                $sub->where('is_personal', false)->orWhereNull('is_personal');
            });

            if ($startDate) {
                $q->where('created_at', '>=', $startDate);
            }

            return [
                'name'      => $dept->name,
                'total'     => (clone $q)->count(),
                'completed' => (clone $q)->where('status', Task::STATUS_COMPLETED)->count(),
            ];
        })->values();

        // Активность сотрудников: считаем задачи, где сотрудник ИМЕННО ИСПОЛНИТЕЛЬ (user_id)
        $employees = $company->users()->where('is_active', true)->get();
        $employeeStats = $employees->map(function ($emp) use ($company, $departmentId, $startDate) {
            $empTasks = $emp->assignedTasks()
                ->where('company_id', $company->id)
                ->where(function ($q) {
                    $q->where('is_personal', false)->orWhereNull('is_personal');
                });

            if ($departmentId) {
                $empTasks->where('department_id', (int) $departmentId);
            }

            if ($startDate) {
                $empTasks->where('created_at', '>=', $startDate);
            }

            $total = (clone $empTasks)->count();
            $completed = (clone $empTasks)->where('status', Task::STATUS_COMPLETED)->count();
            $overdue = (clone $empTasks)
                ->where('status', '!=', Task::STATUS_COMPLETED)
                ->where(function ($q) {
                    $q->where('status', Task::STATUS_OVERDUE)
                      ->orWhere('deadline', '<', now());
                })
                ->count();

            // Реальное время сотрудника на сайте из UserVisit
            $empVisits = $emp->visits();
            if ($startDate) {
                $empVisits->where('date', '>=', $startDate->toDateString());
            }
            $empSeconds = (int) $empVisits->sum('total_time_seconds');

            return [
                'name'        => $emp->name,
                'total'       => $total,
                'completed'   => $completed,
                'overdue'     => $overdue,
                'worked_time' => $this->formatSeconds($empSeconds),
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

    private function buildTrendChart(int $companyId, ?int $departmentId, string $period): array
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

            $createdQ = Task::where('company_id', $companyId)
                ->where(function ($q) {
                    $q->where('is_personal', false)->orWhereNull('is_personal');
                })
                ->whereDate('created_at', $dateStr);

            if ($departmentId) {
                $createdQ->where('department_id', $departmentId);
            }
            $created[] = $createdQ->count();

            $completedQ = Task::where('company_id', $companyId)
                ->where(function ($q) {
                    $q->where('is_personal', false)->orWhereNull('is_personal');
                })
                ->where('status', Task::STATUS_COMPLETED)
                ->whereDate('completed_at', $dateStr);

            if ($departmentId) {
                $completedQ->where('department_id', $departmentId);
            }

            $completed[] = $completedQ->count();
        }

        return [
            'labels'    => $labels,
            'created'   => $created,
            'completed' => $completed,
        ];
    }

    private function formatSeconds(int $totalSeconds): string
    {
        if ($totalSeconds <= 0) {
            return '0 мин.';
        }

        $hours = intdiv($totalSeconds, 3600);
        $minutes = intdiv($totalSeconds % 3600, 60);

        if ($hours > 0) {
            return sprintf('%d ч. %d мин.', $hours, $minutes);
        }

        return sprintf('%d мин.', $minutes);
    }
}
