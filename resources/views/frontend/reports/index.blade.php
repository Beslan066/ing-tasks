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
    $inputClass = $hasBg
        ? 'bg-black/35 backdrop-blur-md border-white/20 text-white focus:border-white/50'
        : 'bg-white border-gray-200 text-gray-700 focus:border-[#16a34a]';

    $presets = [
        'tasks'       => ['title' => 'Реестр задач',       'desc' => 'Все задачи за период со статусами и сроками'],
        'overdue'     => ['title' => 'Просроченные',       'desc' => 'Задачи с истёкшим дедлайном по отделам'],
        'attendance'  => ['title' => 'Рабочее время',      'desc' => 'Посещаемость, рабочие дни и часы сотрудников'],
        'departments' => ['title' => 'По отделам',         'desc' => 'Сравнение нагрузки и процента выполнения'],
    ];
@endphp

<div class="w-full pb-8">
    <!-- Шапка + кнопки выгрузки (в стиле кнопок на странице «Команда») -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6 print:hidden">
        <div>
            <h2 class="text-2xl sm:text-3xl font-bold {{ $titleClass }}">Отчёты</h2>
            <p class="text-sm mt-1 {{ $subtitleClass }}">Формирование сводных таблиц и выгрузка данных по компании</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 max-[500px]:flex-nowrap">
            <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}"
                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-[14px] font-medium bg-emerald-500 hover:bg-emerald-600 text-white focus:outline-none focus:ring-4 focus:ring-emerald-500/20 shadow-sm hover:shadow-md transition-all duration-200 max-[500px]:basis-1/2">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span>Excel (CSV)</span>
                </a>

            <button type="button" onclick="window.print()"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-medium bg-indigo-600 hover:bg-indigo-700 text-white shadow-sm transition-colors cursor-pointer max-[500px]:basis-1/2 max-[500px]:px-5 max-[500px]:py-2.5 max-[500px]:justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
                Печать / PDF
            </button>
        </div>
    </div>

    <!-- 4 карточки выбора типа отчёта -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 mb-6 print:hidden">
        @foreach($presets as $key => $preset)
            @php $isActive = $type === $key; @endphp
            <a href="{{ route('reports.index', array_merge(request()->except(['page', 'export']), ['type' => $key])) }}"
               class="rounded-xl p-4 transition-all duration-150 block {{ $cardClass }} {{ $isActive ? 'ring-2 ring-[#16a34a]' : 'opacity-85 hover:opacity-100' }}">
                <div class="flex items-center justify-between">
                    <span class="font-semibold text-sm {{ $isActive && !$hasBg ? 'text-[#16a34a]' : '' }}">{{ $preset['title'] }}</span>
                    @if($isActive)
                        <span class="w-2 h-2 rounded-full bg-[#16a34a]"></span>
                    @endif
                </div>
                <p class="text-xs mt-1.5 leading-relaxed {{ $mutedClass }}">{{ $preset['desc'] }}</p>
            </a>
        @endforeach
    </div>

    <!-- Панель фильтров -->
     @if($hasBg)
     <form method="GET" action="{{ route('reports.index') }}" class="relative z-[9] backdrop-blur-md bg-black/20 shadow-sm rounded-xl p-4 mb-6 flex flex-wrap items-end gap-3 print:hidden">
    <input type="hidden" name="type" value="{{ $type }}">

    <x-form.input
        type="date"
        name="date_from"
        label="С даты"
        :value="$dateFrom"
        variant="dark"
        inputClass="!py-2"
        class="w-full"
    />

    <x-form.input
        type="date"
        name="date_to"
        label="По дату"
        :value="$dateTo"
        variant="dark"
        inputClass="!py-2"
        class="w-full"
    />

    <x-ui.select
        name="department_id"
        label="Отдел"
        variant="dark"
        :selected="$departmentId"
        :options="$departments->pluck('name', 'id')->prepend('Все отделы', '')"
        class="min-w-[180px] w-full"
    />

    @if($type !== 'departments')
        <x-ui.select
            name="user_id"
            label="Сотрудник"
            variant="dark"
            :selected="$userId"
            :options="$employees->pluck('name', 'id')->prepend('Все сотрудники', '')"
            class="min-w-[190px] w-full"
        />
    @endif

    <x-ui.button
        type="submit"
        variant="primary"
        class="!px-4 !py-2 !rounded-lg cursor-pointer"
    >
        Сформировать
    </x-ui.button>
</form>
@else
    <form method="GET" action="{{ route('reports.index') }}" class="relative z-[9] bg-white border border-slate-200 shadow-sm rounded-xl p-4 mb-6 flex flex-wrap items-end gap-3 print:hidden">
    <input type="hidden" name="type" value="{{ $type }}">

    <x-form.input
        type="date"
        name="date_from"
        label="С даты"
        :value="$dateFrom"
        variant="light"
        inputClass="!py-2"
        class="w-full"
    />

    <x-form.input
        type="date"
        name="date_to"
        label="По дату"
        :value="$dateTo"
        variant="light"
        inputClass="!py-2"
        class="w-full"
    />

    <x-ui.select
        name="department_id"
        label="Отдел"
        variant="light"
        :selected="$departmentId"
        :options="$departments->pluck('name', 'id')->prepend('Все отделы', '')"
        class="min-w-[180px] w-full"
    />

    @if($type !== 'departments')
        <x-ui.select
            name="user_id"
            label="Сотрудник"
            variant="light"
            :selected="$userId"
            :options="$employees->pluck('name', 'id')->prepend('Все сотрудники', '')"
            class="min-w-[190px] w-full"
        />
    @endif

    <x-ui.button
        type="submit"
        variant="primary"
        class="!px-4 !py-2 !rounded-lg cursor-pointer"
    >
        Сформировать
    </x-ui.button>
</form>
@endif
    <!-- Таблица отчёта -->
    <div class="w-full rounded-xl overflow-hidden {{ $cardClass }}">
        <div class="px-5 py-3.5 flex items-center justify-between border-b {{ $hasBg ? 'border-white/10 bg-white/5' : 'border-gray-200/80 bg-gray-50/70' }}">
            <div>
                <h3 class="text-base font-semibold">{{ $reportData['title'] }}</h3>
                <p class="text-xs mt-0.5 {{ $mutedClass }}">
                    Период: {{ \Carbon\Carbon::parse($dateFrom)->format('d.m.Y') }} — {{ \Carbon\Carbon::parse($dateTo)->format('d.m.Y') }}
                </p>
            </div>
            <span class="text-xs font-medium {{ $mutedClass }}">
                Строк: {{ count($reportData['rows']) }}
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[11px] uppercase tracking-wider border-b {{ $hasBg ? 'border-white/10 text-white/60 bg-white/5' : 'border-gray-200/80 text-gray-500 bg-gray-50/50' }}">
                        @foreach($reportData['headers'] as $header)
                            <th class="py-3 px-5 font-semibold whitespace-nowrap">{{ $header }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y text-sm {{ $hasBg ? 'divide-white/10' : 'divide-gray-100' }}">
                    @forelse($reportData['rows'] as $row)
                        <tr class="{{ $hasBg ? 'hover:bg-white/5' : 'hover:bg-gray-50/80' }}">
                            @foreach($row as $cell)
                                <td class="py-3.5 px-5 {{ $loop->first ? 'font-medium' : $mutedClass }}">
                                    {{ $cell }}
                                </td>
                            @endforeach
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($reportData['headers']) }}" class="py-14 text-center text-sm {{ $mutedClass }}">
                                За выбранный период данных не найдено
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
