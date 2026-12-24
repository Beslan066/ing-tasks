@extends('layouts.app')

@section('content')
@php
    $hasBg = auth()->check() && auth()->user()->background_enabled && auth()->user()->background_image;

    $titleClass = $hasBg ? 'text-white drop-shadow-md' : 'text-[#16a34a]';
    $subtitleClass = $hasBg ? 'text-white/80 drop-shadow-sm' : 'text-gray-500';
    $cardClass = $hasBg
        ? 'bg-black/35 backdrop-blur-md border border-white/15 text-white shadow-sm'
        : 'bg-white border border-gray-200/90 text-gray-800 shadow-sm';
    $mutedClass = $hasBg ? 'text-white/65' : 'text-gray-500';
    $selectClass = $hasBg
        ? 'bg-black/35 backdrop-blur-md border-white/20 text-white focus:border-white/50'
        : 'bg-white border-gray-200 text-gray-700 focus:border-[#16a34a]';

    // Безопасные значения по умолчанию, чтобы страница работала сразу
    $kpi = $kpi ?? [
        'total_tasks'     => 0,
        'completed_rate'  => 0,
        'overdue_tasks'   => 0,
        'worked_hours'    => '0 ч',
    ];
@endphp

<div class="w-full pb-8">
    <!-- Шапка страницы в стиле проекта -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl sm:text-3xl font-bold {{ $titleClass }}">Аналитика</h2>
            <p class="text-sm mt-1 {{ $subtitleClass }}">Ключевые показатели эффективности, динамика задач и нагрузка команды</p>
        </div>

        <!-- Панель фильтров справа -->
            <div class="flex flex-wrap items-center gap-2.5">
                @if($hasBg)
                <x-ui.select
                    id="period-filter"
                    variant="dark"
                    :selected="request('period', '30')"
                    :options="[
                        '7'   => 'За 7 дней',
                        '30'  => 'За 30 дней',
                        '90'  => 'За квартал',
                        'all' => 'За всё время',
                    ]"
                    @change="applyAnalyticsFilter()"
                    class="min-w-[160px]"
                />
                @else
                <x-ui.select
                    id="period-filter"
                    variant="light"
                    :selected="request('period', '30')"
                    :options="[
                        '7'   => 'За 7 дней',
                        '30'  => 'За 30 дней',
                        '90'  => 'За квартал',
                        'all' => 'За всё время',
                    ]"
                    @change="applyAnalyticsFilter()"
                    class="min-w-[160px]"
                />
                @endif

                @if(isset($departments) && $departments->count() > 0)
                 @if($hasBg)
                    <x-ui.select
                        id="department-filter"
                       variant="dark"
                        :selected="request('department_id', '')"
                        :options="$departments->pluck('name', 'id')->prepend('Все отделы', '')"
                        @change="applyAnalyticsFilter()"
                        class="min-w-[180px]"
                    />
                     @else
                     <x-ui.select
                        id="department-filter"
                        variant="light"
                        :selected="request('department_id', '')"
                        :options="$departments->pluck('name', 'id')->prepend('Все отделы', '')"
                        @change="applyAnalyticsFilter()"
                        class="min-w-[180px]"
                    />
                     @endif
                @endif
            </div>
    </div>

    <!-- 4 KPI-карточки (в стиле верхнего ряда страницы «Задачи компании») -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Карточка 1 -->
        <div class="rounded-xl p-5 flex items-center justify-between {{ $cardClass }}">
            <div>
                <p class="text-xs font-medium uppercase tracking-wider {{ $mutedClass }}">Всего задач</p>
                <p class="text-2xl sm:text-3xl font-bold mt-1.5 tabular-nums">{{ $kpi['total_tasks'] }}</p>
            </div>
            <div class="w-11 h-11 rounded-xl flex items-center justify-center {{ $hasBg ? 'bg-blue-500/20 text-blue-300' : 'bg-blue-50 text-blue-600' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
            </div>
        </div>

        <!-- Карточка 2 -->
        <div class="rounded-xl p-5 flex items-center justify-between {{ $cardClass }}">
            <div>
                <p class="text-xs font-medium uppercase tracking-wider {{ $mutedClass }}">Выполнено в срок</p>
                <p class="text-2xl sm:text-3xl font-bold mt-1.5 tabular-nums text-[#16a34a]">{{ $kpi['completed_rate'] }}%</p>
            </div>
            <div class="w-11 h-11 rounded-xl flex items-center justify-center {{ $hasBg ? 'bg-emerald-500/20 text-emerald-300' : 'bg-emerald-50 text-[#16a34a]' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>

        <!-- Карточка 3 -->
        <div class="rounded-xl p-5 flex items-center justify-between {{ $cardClass }}">
            <div>
                <p class="text-xs font-medium uppercase tracking-wider {{ $mutedClass }}">Просрочено</p>
                <p class="text-2xl sm:text-3xl font-bold mt-1.5 tabular-nums {{ $kpi['overdue_tasks'] > 0 ? 'text-red-500' : '' }}">{{ $kpi['overdue_tasks'] }}</p>
            </div>
            <div class="w-11 h-11 rounded-xl flex items-center justify-center {{ $hasBg ? 'bg-red-500/20 text-red-300' : 'bg-red-50 text-red-600' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>

        <!-- Карточка 4 -->
        <div class="rounded-xl p-5 flex items-center justify-between {{ $cardClass }}">
            <div>
                <p class="text-xs font-medium uppercase tracking-wider {{ $mutedClass }}">Отработано времени</p>
                <p class="text-2xl sm:text-3xl font-bold mt-1.5 tabular-nums">{{ $kpi['worked_hours'] }}</p>
            </div>
            <div class="w-11 h-11 rounded-xl flex items-center justify-center {{ $hasBg ? 'bg-violet-500/20 text-violet-300' : 'bg-violet-50 text-violet-600' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
            </div>
        </div>
    </div>
    <!-- Сетка графиков: Динамика (2/3 ширины) + Статусы (1/3 ширины) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <div class="lg:col-span-2 rounded-xl p-5 {{ $cardClass }}">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-base font-semibold">Динамика создания и закрытия задач</h3>
                    <p class="text-xs mt-0.5 {{ $mutedClass }}">Сравнение новых и завершённых задач по дням</p>
                </div>
            </div>
            <div class="relative h-64 w-full">
                <canvas id="tasksTrendChart"></canvas>
            </div>
        </div>

        <div class="rounded-xl p-5 {{ $cardClass }}">
            <div class="mb-4">
                <h3 class="text-base font-semibold">Распределение по статусам</h3>
                <p class="text-xs mt-0.5 {{ $mutedClass }}">Текущее состояние всех задач</p>
            </div>
            <div class="relative h-64 w-full flex items-center justify-center">
                <canvas id="tasksStatusChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Нижний блок: Нагрузка по отделам + Рейтинг сотрудников -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Прогресс по отделам -->
        <div class="rounded-xl p-5 {{ $cardClass }}">
            <div class="mb-4">
                <h3 class="text-base font-semibold">Эффективность отделов</h3>
                <p class="text-xs mt-0.5 {{ $mutedClass }}">Процент выполненных задач по подразделениям</p>
            </div>

            <div class="space-y-4">
                @forelse($departmentStats ?? [] as $dept)
                    @php
                        $percent = $dept['total'] > 0 ? round(($dept['completed'] / $dept['total']) * 100) : 0;
                    @endphp
                    <div>
                        <div class="flex items-center justify-between text-sm mb-1.5">
                            <span class="font-medium">{{ $dept['name'] }}</span>
                            <span class="text-xs tabular-nums {{ $mutedClass }}">
                                {{ $dept['completed'] }} из {{ $dept['total'] }} ({{ $percent }}%)
                            </span>
                        </div>
                        <div class="w-full h-2 rounded-full overflow-hidden {{ $hasBg ? 'bg-white/10' : 'bg-gray-100' }}">
                            <div class="h-full rounded-full bg-[#16a34a] transition-all duration-300" style="width: {{ $percent }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm py-8 text-center {{ $mutedClass }}">Нет данных по отделам за выбранный период</p>
                @endforelse
            </div>
        </div>

        <!-- Топ сотрудников -->
        <div class="rounded-xl overflow-hidden {{ $cardClass }}">
            <div class="p-5 pb-3">
                <h3 class="text-base font-semibold">Активность сотрудников</h3>
                <p class="text-xs mt-0.5 {{ $mutedClass }}">Закрытые задачи и отработанное время</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-[11px] uppercase tracking-wider border-b {{ $hasBg ? 'border-white/10 text-white/55 bg-white/5' : 'border-gray-100 text-gray-400 bg-gray-50/70' }}">
                            <th class="py-2.5 px-5 font-medium">Сотрудник</th>
                            <th class="py-2.5 px-3 font-medium text-center">Задач</th>
                            <th class="py-2.5 px-3 font-medium text-center">Просрочено</th>
                            <th class="py-2.5 px-5 font-medium text-right">Время</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y text-sm {{ $hasBg ? 'divide-white/10' : 'divide-gray-100' }}">
                        @forelse($employeeStats ?? [] as $emp)
                            <tr class="{{ $hasBg ? 'hover:bg-white/5' : 'hover:bg-gray-50/80' }}">
                                <td class="py-3 px-5 flex items-center gap-2.5">
                                    <span class="w-7 h-7 rounded-full bg-[#16a34a] text-white text-xs font-semibold flex items-center justify-center flex-shrink-0">
                                        {{ mb_substr($emp['name'], 0, 1) }}
                                    </span>
                                    <span class="font-medium truncate">{{ $emp['name'] }}</span>
                                </td>
                                <td class="py-3 px-3 text-center tabular-nums">{{ $emp['completed'] }}/{{ $emp['total'] }}</td>
                                <td class="py-3 px-3 text-center tabular-nums {{ $emp['overdue'] > 0 ? 'text-red-500 font-medium' : $mutedClass }}">
                                    {{ $emp['overdue'] }}
                                </td>
                                <td class="py-3 px-5 text-right tabular-nums {{ $mutedClass }}">{{ $emp['worked_time'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-sm {{ $mutedClass }}">Нет данных по сотрудникам</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script src="{{ asset('js/chart.umd.js') }}"></script>

<script>
function applyAnalyticsFilter() {
    const period = document.getElementById('period-filter')?.value;
    const dept = document.getElementById('department-filter')?.value;
    const url = new URL(window.location.href);
    if (period) url.searchParams.set('period', period);
    if (dept) {
        url.searchParams.set('department_id', dept);
    } else {
        url.searchParams.delete('department_id');
    }
    window.location.href = url.toString();
}

document.addEventListener('DOMContentLoaded', function () {
    const hasBg = {{ $hasBg ? 'true' : 'false' }};
    const textColor = hasBg ? 'rgba(255, 255, 255, 0.75)' : '#6b7280';
    const gridColor = hasBg ? 'rgba(255, 255, 255, 0.08)' : 'rgba(0, 0, 0, 0.05)';

    const trendLabels = {!! json_encode($chartTrend['labels'] ?? array('Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб', 'Вс')) !!};
    const trendCreated = {!! json_encode($chartTrend['created'] ?? array(0, 0, 0, 0, 0, 0, 0)) !!};
    const trendCompleted = {!! json_encode($chartTrend['completed'] ?? array(0, 0, 0, 0, 0, 0, 0)) !!};

    const trendCtx = document.getElementById('tasksTrendChart');
    if (trendCtx) {
        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: trendLabels,
                datasets: [
                    {
                        label: 'Создано',
                        data: trendCreated,
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.12)',
                        borderWidth: 2,
                        tension: 0.35,
                        fill: true
                    },
                    {
                        label: 'Завершено',
                        data: trendCompleted,
                        borderColor: '#16a34a',
                        backgroundColor: 'rgba(22, 163, 74, 0.15)',
                        borderWidth: 2,
                        tension: 0.35,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { labels: { color: textColor, usePointStyle: true, boxWidth: 8 } }
                },
                scales: {
                    x: { ticks: { color: textColor }, grid: { color: gridColor } },
                    y: { beginAtZero: true, ticks: { color: textColor, precision: 0 }, grid: { color: gridColor } }
                }
            }
        });
    }

    const statusData = {!! json_encode($chartStatus ?? array(0, 0, 0, 0)) !!};
    const statusCtx = document.getElementById('tasksStatusChart');
    if (statusCtx) {
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Новые', 'В работе', 'На проверке', 'Просрочено'],
                datasets: [{
                    data: statusData,
                    backgroundColor: ['#3b82f6', '#8b5cf6', '#f59e0b', '#ef4444'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: { position: 'bottom', labels: { color: textColor, padding: 14, usePointStyle: true, boxWidth: 8 } }
                }
            }
        });
    }
});
</script>
@endpush
