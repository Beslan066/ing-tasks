<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Task;
use App\Models\User;
use App\Models\UserVisit;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReportsController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $company = $user->company;

        if (!$company) {
            abort(403, 'Компания не найдена');
        }

        $type = $request->input('type', 'tasks');
        $dateFrom = $request->input('date_from', Carbon::now()->subDays(30)->format('Y-m-d'));
        $dateTo = $request->input('date_to', Carbon::now()->format('Y-m-d'));
        $departmentId = $request->input('department_id');
        $userId = $request->input('user_id');

        $departments = $company->departments()->get();
        $employees = $company->users()->where('is_active', true)->orderBy('name')->get();

        $reportData = $this->buildReportData(
            $company->id,
            $type,
            $dateFrom,
            $dateTo,
            $departmentId ? (int) $departmentId : null,
            $userId ? (int) $userId : null
        );

        // Если нажата кнопка экспорта в CSV (открывается в Excel)
        if ($request->input('export') === 'csv') {
            return $this->exportCsv($type, $reportData, $dateFrom, $dateTo);
        }

        return view('frontend.reports.index', compact(
            'type',
            'dateFrom',
            'dateTo',
            'departmentId',
            'userId',
            'departments',
            'employees',
            'reportData'
        ));
    }

    private function buildReportData(
        int $companyId,
        string $type,
        string $dateFrom,
        string $dateTo,
        ?int $departmentId,
        ?int $userId
    ): array {
        $start = Carbon::parse($dateFrom)->startOfDay();
        $end = Carbon::parse($dateTo)->endOfDay();

        // 1. ТАБЕЛЬ РАБОЧЕГО ВРЕМЕНИ (UserVisit)
        if ($type === 'attendance') {
            $usersQuery = User::where('company_id', $companyId)->where('is_active', true)->orderBy('name');
            if ($userId) {
                $usersQuery->where('id', $userId);
            }
            if ($departmentId) {
                $usersQuery->whereHas('departments', fn($q) => $q->where('departments.id', $departmentId));
            }

            $rows = $usersQuery->get()->map(function (User $emp) use ($start, $end) {
                $visits = $emp->visits()
                    ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
                    ->get();

                $daysCount = $visits->count();
                $totalSeconds = (int) $visits->sum('total_time_seconds');
                $avgSeconds = $daysCount > 0 ? intdiv($totalSeconds, $daysCount) : 0;

                return [
                    $emp->name,
                    $emp->departments_list ?: 'Без отдела',
                    $daysCount,
                    (int) $visits->sum('page_views'),
                    $this->formatSeconds($totalSeconds),
                    $this->formatSeconds($avgSeconds),
                ];
            })->toArray();

            return [
                'title'   => 'Табель рабочего времени сотрудников',
                'headers' => ['Сотрудник', 'Отдел', 'Рабочих дней', 'Просмотров страниц', 'Общее время', 'В среднем за день'],
                'rows'    => $rows,
            ];
        }

        // 2. ЭФФЕКТИВНОСТЬ ОТДЕЛОВ
        if ($type === 'departments') {
            $deptQuery = Department::where('company_id', $companyId)->orderBy('name');
            if ($departmentId) {
                $deptQuery->where('id', $departmentId);
            }

            $rows = $deptQuery->get()->map(function (Department $dept) use ($start, $end) {
                $tasks = $dept->tasks()
                    ->where(fn($q) => $q->where('is_personal', false)->orWhereNull('is_personal'))
                    ->whereBetween('created_at', [$start, $end]);

                $total = (clone $tasks)->count();
                $completed = (clone $tasks)->where('status', Task::STATUS_COMPLETED)->count();
                $overdue = (clone $tasks)
                    ->where('status', '!=', Task::STATUS_COMPLETED)
                    ->where(fn($q) => $q->where('status', Task::STATUS_OVERDUE)->orWhere('deadline', '<', now()))
                    ->count();
                $rate = $total > 0 ? round(($completed / $total) * 100) . '%' : '0%';

                return [
                    $dept->name,
                    $dept->supervisor?->name ?? 'Не назначен',
                    $dept->getUsersCount(),
                    $total,
                    $completed,
                    $overdue,
                    $rate,
                ];
            })->toArray();

            return [
                'title'   => 'Сводный отчёт по отделам',
                'headers' => ['Отдел', 'Руководитель', 'Сотрудников', 'Всего задач', 'Выполнено', 'Просрочено', '% выполнения'],
                'rows'    => $rows,
            ];
        }

        // 3. СВОДНЫЙ ОТЧЁТ ПО ЗАДАЧАМ ИЛИ ПРОСРОЧЕННЫЕ ЗАДАЧИ
        $tasksQuery = Task::with(['user', 'author', 'department'])
            ->where('company_id', $companyId)
            ->where(fn($q) => $q->where('is_personal', false)->orWhereNull('is_personal'))
            ->whereBetween('created_at', [$start, $end])
            ->orderBy('created_at', 'desc');

        if ($departmentId) {
            $tasksQuery->where('department_id', $departmentId);
        }
        if ($userId) {
            $tasksQuery->where('user_id', $userId);
        }

        if ($type === 'overdue') {
            $tasksQuery->where('status', '!=', Task::STATUS_COMPLETED)
                ->where(fn($q) => $q->where('status', Task::STATUS_OVERDUE)->orWhere('deadline', '<', now()));
        }

        $rows = $tasksQuery->get()->map(function (Task $task) {
            return [
                $task->name,
                $task->department?->name ?? 'Без отдела',
                $task->user?->name ?? 'Не назначен',
                $task->status,
                $task->priority ?? '—',
                $task->deadline ? $task->deadline->format('d.m.Y H:i') : 'Без срока',
                $task->created_at->format('d.m.Y'),
            ];
        })->toArray();

        return [
            'title'   => $type === 'overdue' ? 'Отчёт по просроченным задачам' : 'Сводный реестр задач компании',
            'headers' => ['Задача', 'Отдел', 'Исполнитель', 'Статус', 'Приоритет', 'Дедлайн', 'Создана'],
            'rows'    => $rows,
        ];
    }

    private function exportCsv(string $type, array $reportData, string $dateFrom, string $dateTo)
    {
        $filename = "report_{$type}_{$dateFrom}_{$dateTo}.csv";

        return response()->streamDownload(function () use ($reportData) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM для корректного открытия русских букв в Excel
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, $reportData['headers'], ';');
            foreach ($reportData['rows'] as $row) {
                fputcsv($handle, $row, ';');
            }
            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function formatSeconds(int $totalSeconds): string
    {
        if ($totalSeconds <= 0) {
            return '0 мин.';
        }
        $hours = intdiv($totalSeconds, 3600);
        $minutes = intdiv($totalSeconds % 3600, 60);

        return $hours > 0 ? sprintf('%d ч. %d мин.', $hours, $minutes) : sprintf('%d мин.', $minutes);
    }
}
