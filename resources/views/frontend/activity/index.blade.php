@extends('layouts.app')

@section('content')
@php
    $hasBg = auth()->check() && auth()->user()->background_enabled && auth()->user()->background_image;

    $titleClass = $hasBg ? 'text-white drop-shadow-md' : 'text-[#16a34a]';
    $subtitleClass = $hasBg ? 'text-white/80 drop-shadow-sm' : 'text-gray-500';
    $selectClass = $hasBg
        ? 'bg-black/35 backdrop-blur-md border-white/20 text-white focus:border-white/50 shadow-sm'
        : 'bg-white border-gray-200 text-gray-700 focus:border-[#16a34a]';

    $actionLabels = [
        'task_created'   => ['label' => 'Создание',    'light' => 'bg-emerald-50 text-emerald-700 border-emerald-200/70', 'dark' => 'bg-emerald-500/25 text-emerald-200 border-emerald-400/30'],
        'status_changed' => ['label' => 'Статус',      'light' => 'bg-blue-50 text-blue-700 border-blue-200/70',         'dark' => 'bg-blue-500/25 text-blue-200 border-blue-400/30'],
        'task_assigned'  => ['label' => 'Назначение',  'light' => 'bg-violet-50 text-violet-700 border-violet-200/70',   'dark' => 'bg-violet-500/25 text-violet-200 border-violet-400/30'],
        'task_deleted'   => ['label' => 'Удаление',    'light' => 'bg-red-50 text-red-700 border-red-200/70',            'dark' => 'bg-red-500/25 text-red-200 border-red-400/30'],
        'task_rejected'  => ['label' => 'Отклонено',   'light' => 'bg-amber-50 text-amber-700 border-amber-200/70',      'dark' => 'bg-amber-500/25 text-amber-200 border-amber-400/30'],
        'file_uploaded'  => ['label' => 'Файл',        'light' => 'bg-gray-100 text-gray-700 border-gray-200',           'dark' => 'bg-white/15 text-white border-white/25'],
        'user_removed'   => ['label' => 'Команда',     'light' => 'bg-rose-50 text-rose-700 border-rose-200/70',         'dark' => 'bg-rose-500/25 text-rose-200 border-rose-400/30'],
        'member_removed' => ['label' => 'Команда',     'light' => 'bg-rose-50 text-rose-700 border-rose-200/70',         'dark' => 'bg-rose-500/25 text-rose-200 border-rose-400/30'],
        'user_joined'    => ['label' => 'Команда',     'light' => 'bg-teal-50 text-teal-700 border-teal-200/70',         'dark' => 'bg-teal-500/25 text-teal-200 border-teal-400/30'],
        'member_joined'  => ['label' => 'Команда',     'light' => 'bg-teal-50 text-teal-700 border-teal-200/70',         'dark' => 'bg-teal-500/25 text-teal-200 border-teal-400/30'],
        'user_invited'   => ['label' => 'Приглашение', 'light' => 'bg-indigo-50 text-indigo-700 border-indigo-200/70',   'dark' => 'bg-indigo-500/25 text-indigo-200 border-indigo-400/30'],
        'member_invited' => ['label' => 'Приглашение', 'light' => 'bg-indigo-50 text-indigo-700 border-indigo-200/70',   'dark' => 'bg-indigo-500/25 text-indigo-200 border-indigo-400/30'],
    ];

    $groupedActivities = $activities->getCollection()->groupBy(function ($item) {
        return \Carbon\Carbon::parse($item->created_at)->format('Y-m-d');
    });
@endphp

<div class="w-full pb-8">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl sm:text-3xl font-bold {{ $titleClass }}">Лента событий</h2>
            <p class="text-sm mt-1 {{ $subtitleClass }}">История изменений и действий в компании</p>
        </div>

        <div class="flex flex-wrap items-end gap-2.5 max-[420px]:flex-nowrap max-[350px]:flex-wrap">
            <x-ui.select
                id="action-filter"
                :variant="$hasBg ? 'dark' : 'light'"
                :selected="request('action', 'all')"
                :options="[
                    'all'            => 'Все события',
                    'task_created'   => 'Создание задач',
                    'status_changed' => 'Смена статусов',
                    'task_assigned'  => 'Назначения',
                    'task_deleted'   => 'Удаление',
                ]"
                class="max-[420px]:basis-[50%] max-[420px]:shrink max-[350px]:basis-full max-[350px]:shrink-0"
            />

            @if(isset($users) && $users->count() > 0)
                <x-ui.select
                    id="user-filter"
                    :variant="$hasBg ? 'dark' : 'light'"
                    :selected="request('user_id', '')"
                    :options="$users->pluck('name', 'id')->prepend('Все сотрудники', '')"
                    class="max-[420px]:basis-[50%] max-[420px]:shrink max-[350px]:basis-full max-[350px]:shrink-0"

                />
            @endif

            @if(request()->hasAny(['action', 'user_id']) && (request('action') !== 'all' || request('user_id')))
                 <x-ui.button
            variant="outline"
            onclick="resetFilters()"
            @class([
                '!px-3 !py-2 !rounded-lg cursor-pointer',
                '!bg-white/10 !border-white/20 !text-white backdrop-blur-md hover:!bg-white/15 hover:!border-white/30' => $hasBg,
            ])
        >
            Сбросить
        </x-ui.button>
            @endif
        </div>
    </div>

        @if($hasBg)
        <div class="space-y-6">
            @php
            $isPremium = auth()->user()->company && auth()->user()->company->license_type === 'premium';
            $canReceiveDigest = auth()->user()->isManager();
            @endphp


                @if($isPremium)
                    <div class="flex justify-end">
                        <label class="inline-flex items-center gap-2.5 px-3 py-2 rounded-lg border text-sm cursor-pointer select-none transition-colors {{ $hasBg ? 'bg-black/35 backdrop-blur-md border-white/20 text-white hover:bg-black/50' : 'bg-white border-gray-200 text-gray-700 hover:bg-gray-50' }}">
                        <input type="checkbox"
                            id="activity-email-toggle"
                            onchange="toggleActivityNotifications(this)"
                            {{ auth()->user()->activity_email_notifications ? 'checked' : '' }}
                            class="w-4 h-4 rounded text-[#16a34a] focus:ring-[#16a34a] border-gray-300 cursor-pointer">
                        <span>Уведомлять на Email</span>
                    </label>
                    </div>
                @else
                    <div class="flex justify-end">
                        <a href="{{ route('licence.index') }}"
                    title="Доступно на тарифе Премиум"
                    class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border text-sm transition-colors {{ $hasBg ? 'bg-black/35 backdrop-blur-md border-white/20 text-white/75 hover:text-white' : 'bg-gray-50 border-gray-200 text-gray-500 hover:bg-gray-100' }}">
                        <span>Уведомлять на Email</span>
                        <span class="px-1.5 py-0.5 text-[10px] font-bold uppercase rounded bg-amber-400/20 text-amber-500 border border-amber-400/30">
                            PRO
                        </span>
                    </a>
                    </div>
                @endif


            @forelse($groupedActivities as $date => $dayActivities)
                @php
                    $carbonDate = \Carbon\Carbon::parse($date)->locale('ru');
                    $dayTitle = $carbonDate->isToday()
                        ? 'Сегодня, ' . $carbonDate->translatedFormat('j F')
                        : ($carbonDate->isYesterday() ? 'Вчера, ' . $carbonDate->translatedFormat('j F') : $carbonDate->translatedFormat('j F Y'));
                @endphp

                <div>
                    <div class="flex items-center gap-3 mb-2.5">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-black/40 backdrop-blur-md text-white/90 border border-white/15 shadow-sm">
                            {{ $dayTitle }}
                        </span>
                        <div class="h-px flex-1 bg-white/15"></div>
                    </div>

                    <div class="space-y-2">
                        @foreach($dayActivities as $activity)
                            @php $badgeInfo = $actionLabels[$activity->action] ?? null; @endphp

                            <div class="px-4 py-3 rounded-xl bg-black/30 hover:bg-black/45 backdrop-blur-md border border-white/15 transition-all duration-150 flex items-start sm:items-center justify-between gap-4 shadow-sm">
                                <div class="flex items-start sm:items-center gap-3.5 min-w-0 flex-1">
                                    <div class="flex-shrink-0">
                                        <div class="w-9 h-9 rounded-lg ring-1 ring-inset flex items-center justify-center {{ $activity->getColorClass(true) }}">
                                            {!! $activity->getIcon() !!}
                                        </div>
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <div class="text-sm text-white leading-snug drop-shadow-xs">
                                            {!! $activity->description !!}
                                        </div>

                                        <div class="flex flex-wrap items-center gap-2 mt-1 empty:hidden">
                                            @if($activity->action === 'task_assigned' && isset($activity->properties['assigned_to_name']))
                                                <span class="inline-flex items-center gap-1.5 text-xs px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-200 border border-emerald-400/25">
                                                    Исполнитель: <strong class="font-medium">{{ $activity->properties['assigned_to_name'] }}</strong>
                                                </span>
                                            @endif
                                            @if($activity->action === 'task_rejected' && isset($activity->properties['reason']))
                                                <span class="inline-flex items-center gap-1 text-xs px-2 py-0.5 rounded bg-red-500/20 text-red-200 border border-red-400/25">
                                                    Причина: {{ $activity->properties['reason'] }}
                                                </span>
                                            @endif
                                            @if($activity->action === 'file_uploaded' && isset($activity->properties['file_name']))
                                                <span class="inline-flex items-center gap-1 text-xs px-2 py-0.5 rounded bg-white/15 text-white border border-white/20">
                                                    Файл: {{ $activity->properties['file_name'] }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3 flex-shrink-0 pl-12 sm:pl-0">
                                    @if($badgeInfo)
                                        <button type="button" onclick="filterByAction('{{ $activity->action }}')" class="hidden md:inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium border transition-opacity hover:opacity-80 cursor-pointer {{ $badgeInfo['dark'] }}">
                                            {{ $badgeInfo['label'] }}
                                        </button>
                                    @endif
                                    <span class="text-xs tabular-nums text-white/75 whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($activity->created_at)->format('H:i') }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="py-16 px-6 rounded-xl bg-black/30 backdrop-blur-md border border-white/15 text-center">
                    <p class="text-base font-medium text-white">Пока нет событий</p>
                    <p class="text-sm mt-1 text-white/75">Новые события будут появляться здесь по мере активности в системе</p>
                </div>
            @endforelse
        </div>

     @else
        <div class="space-y-4">
            @php
                $isPremium = auth()->user()->company && auth()->user()->company->license_type === 'premium';
                $canReceiveDigest = auth()->user()->isManager();
            @endphp

            @if($isPremium)
                <div class="flex justify-end">
                    <label class="inline-flex items-center gap-2.5 px-3 py-2 rounded-lg border text-sm cursor-pointer select-none transition-colors bg-white border-gray-200 text-gray-700 hover:bg-gray-50 shadow-xs">
                        <input type="checkbox"
                            id="activity-email-toggle"
                            onchange="toggleActivityNotifications(this)"
                            {{ auth()->user()->activity_email_notifications ? 'checked' : '' }}
                            class="w-4 h-4 rounded text-[#16a34a] focus:ring-[#16a34a] border-gray-300 cursor-pointer">
                        <span>Уведомлять на Email</span>
                    </label>
                </div>
            @else
                <div class="flex justify-end">
                    <a href="{{ route('licence.index') }}"
                        title="Доступно на тарифе Премиум"
                        class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border text-sm transition-colors bg-gray-50 border-gray-200 text-gray-500 hover:bg-gray-100">
                        <span>Уведомлять на Email</span>
                        <span class="px-1.5 py-0.5 text-[10px] font-bold uppercase rounded bg-amber-400/20 text-amber-500 border border-amber-400/30">
                            PRO
                        </span>
                    </a>
                </div>
            @endif

            <div class="w-full rounded-xl overflow-hidden bg-white border border-gray-200/90 shadow-sm">
                @forelse($groupedActivities as $date => $dayActivities)
                    @php
                        $carbonDate = \Carbon\Carbon::parse($date)->locale('ru');
                        $dayTitle = $carbonDate->isToday()
                            ? 'Сегодня, ' . $carbonDate->translatedFormat('j F')
                            : ($carbonDate->isYesterday() ? 'Вчера, ' . $carbonDate->translatedFormat('j F') : $carbonDate->translatedFormat('j F Y'));
                    @endphp

                    <div class="px-5 py-2.5 flex items-center justify-between text-xs font-medium bg-gray-50/90 text-gray-500 border-b border-gray-200/80 {{ !$loop->first ? 'border-t border-gray-200/80' : '' }}">
                        <span>{{ $dayTitle }}</span>
                        <span class="text-gray-400">Событий: {{ $dayActivities->count() }}</span>
                    </div>

                    <div class="divide-y divide-gray-100">
                        @foreach($dayActivities as $activity)
                            @php $badgeInfo = $actionLabels[$activity->action] ?? null; @endphp

                            <div class="px-5 py-3.5 transition-colors duration-150 flex items-start sm:items-center justify-between gap-4 hover:bg-gray-50/80">
                                <div class="flex items-start sm:items-center gap-3.5 min-w-0 flex-1">
                                    <div class="flex-shrink-0">
                                        <div class="w-9 h-9 rounded-lg ring-1 ring-inset flex items-center justify-center {{ $activity->getColorClass(false) }}">
                                            {!! $activity->getIcon() !!}
                                        </div>
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <div class="text-sm text-gray-800 leading-snug">
                                            {!! $activity->description !!}
                                        </div>

                                        <div class="flex flex-wrap items-center gap-2 mt-1 empty:hidden">
                                            @if($activity->action === 'task_assigned' && isset($activity->properties['assigned_to_name']))
                                                <span class="inline-flex items-center gap-1.5 text-xs px-2 py-0.5 rounded bg-green-50 text-[#16a34a] border border-green-200/70">
                                                    Исполнитель: <strong class="font-medium">{{ $activity->properties['assigned_to_name'] }}</strong>
                                                </span>
                                            @endif
                                            @if($activity->action === 'task_rejected' && isset($activity->properties['reason']))
                                                <span class="inline-flex items-center gap-1 text-xs px-2 py-0.5 rounded bg-red-50 text-red-600 border border-red-200/70">
                                                    Причина: {{ $activity->properties['reason'] }}
                                                </span>
                                            @endif
                                            @if($activity->action === 'file_uploaded' && isset($activity->properties['file_name']))
                                                <span class="inline-flex items-center gap-1 text-xs px-2 py-0.5 rounded bg-gray-100 text-gray-700">
                                                    Файл: {{ $activity->properties['file_name'] }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3.5 flex-shrink-0 pl-12 sm:pl-0">
                                    @if($badgeInfo)
                                        <button type="button" onclick="filterByAction('{{ $activity->action }}')" class="hidden md:inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium border transition-opacity hover:opacity-80 cursor-pointer {{ $badgeInfo['light'] }}">
                                            {{ $badgeInfo['label'] }}
                                        </button>
                                    @endif
                                    <span class="text-xs tabular-nums text-gray-400 whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($activity->created_at)->format('H:i') }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @empty
                    <div class="py-16 px-6 text-center">
                        <p class="text-base font-medium text-gray-800">Пока нет событий</p>
                        <p class="text-sm mt-1 text-gray-400">Новые события будут появляться здесь по мере активности в системе</p>
                    </div>
                @endforelse
            </div>
        </div>
    @endif

    @if($activities->hasPages())
        <div class="mt-6">
            {{ $activities->withQueryString()->links() }}
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
function updateFilters() {
    const actionEl = document.getElementById('action-filter');
    const userEl = document.getElementById('user-filter');
    const action = actionEl ? actionEl.value : null;
    const userId = userEl ? userEl.value : null;
    let url = '{{ route("activity.index") }}';
    const params = new URLSearchParams();
    if (action && action !== 'all') params.append('action', action);
    if (userId) params.append('user_id', userId);
    if (params.toString()) url += '?' + params.toString();
    window.location.href = url;
}
function filterByAction(action) {
    const url = new URL(window.location.href);
    url.searchParams.set('action', action);
    url.searchParams.delete('page');
    window.location.href = url.toString();
}
function resetFilters() {
    window.location.href = '{{ route("activity.index") }}';
}
function toggleActivityNotifications(checkbox) {
    fetch('{{ route("activity.notifications.toggle") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ enabled: checkbox.checked })
    }).catch(() => {
        checkbox.checked = !checkbox.checked;
    });
}

document.getElementById('action-filter')?.addEventListener('change', updateFilters);
document.getElementById('user-filter')?.addEventListener('change', updateFilters);
</script>
@endpush
