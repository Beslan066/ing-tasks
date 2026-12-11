@extends('layouts.app')

@section('content')
    @php
        $backgroundEnabled = auth()->check() && auth()->user()->background_enabled;
        $backgroundImage = auth()->check() ? auth()->user()->background_image : null;
    @endphp
    <div id="team">
        <!-- Заголовок и кнопка -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 md:mb-8 gap-4">
            <nav class="hidden max-[500px]:block">
                <ol class="flex items-center gap-1.5">
                    <li>
                        <a class="inline-flex items-center gap-1.5 text-sm {{ $backgroundEnabled && $backgroundImage ? 'text-white' : 'text-gray-500 dark:text-gray-400' }}"
                           href="{{ route('welcome') }}">
                            Главная
                            <svg class="stroke-current" width="17" height="16" viewBox="0 0 17 16" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path d="M6.0765 12.667L10.2432 8.50033L6.0765 4.33366" stroke="" stroke-width="1.2"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </a>
                    </li>
                    <li class="text-sm {{ $backgroundEnabled && $backgroundImage ? 'text-white' : 'text-gray-800 dark:text-white/90' }}"
                        x-text="pageName">Команда
                    </li>
                </ol>
            </nav>
            <div class="max-[500px]:hidden">
                @if($backgroundEnabled && $backgroundImage)
                    <h2 class="text-3xl font-bold text-white  max-[500px]:text-[26px]">Команда</h2>
                    <p class="text-white text-sm  max-[500px]:text-[13px]">Участники вашей организации</p>
                @else
                    <h2 class="text-3xl font-bold max-[500px]:text-[26px]"
                        style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                        Команда</h2>
                    <p class="text-gray-700 text-sm  max-[500px]:text-[13px]">Участники вашей организации</p>
                @endif
            </div>

            <div class="flex flex-wrap gap-2 w-full md:w-auto">
                @if($backgroundEnabled && $backgroundImage)
                    <button  id="filterToggle"
                            class="flex-1 md:flex-none bg-transparent/20 border-none text-white px-3 py-2 md:px-4 md:py-2 rounded-lg flex items-center justify-center space-x-2  transition text-sm md:text-base">
                        <i class="fas fa-filter"></i>
                        <span>Фильтры</span>
                        <i class="fas fa-chevron-down text-xs ml-1" id="filterArrow"></i>
                    </button>
                @else
                    <button  id="filterToggle"
                            class="flex-1 md:flex-none bg-white border border-gray-300 text-gray-700 px-3 py-2 md:px-4 md:py-2 rounded-lg flex items-center justify-center space-x-2  transition text-sm md:text-base">
                        <i class="fas fa-filter"></i>
                        <span>Фильтры</span>
                        <i class="fas fa-chevron-down text-xs ml-1" id="filterArrow"></i>
                    </button>
                @endif
                @if(auth()->user()->isLeader())
                    <x-ui.button
                        id="inviteUserBtn"
                        class="flex-1 px-3 py-2 md:px-6 md:py-2 text-sm md:text-base"
                        variant="action"
                        icon="fas fa-user-plus"
                    >
                        <span>Пригласить</span>
                    </x-ui.button>
                @endif


            </div>
        </div>

        @if ($backgroundEnabled && $backgroundImage)
    <!-- Скрываемый блок фильтров (стеклянный) -->
    <div id="filtersPanel"
         class="hidden backdrop-blur-md bg-black/20 rounded-lg shadow-sm md:shadow-md mb-4 md:mb-6 transition-all duration-300">

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4 p-2">
            <!-- <div>
                <label for="searchInput" class="block text-sm font-medium text-white mb-1">Поиск</label>
                <input type="text" id="searchInput"
                       placeholder="Поиск по имени или email..."
                       value="{{ request('search') }}"
                       class="w-full px-3 py-2 border-none rounded-lg text-sm md:text-base text-white placeholder:text-white/60 bg-white/10 focus:outline-none">
            </div> -->
    <x-form.input
                name="searchInput"
                label="Поиск"
                placeholder="Поиск по имени или email..."
                :required="false"
                variant="dark"
                value="{{ request('search') }}"
            />
            <x-form.input-select
                variant="dark"
                id="departmentFilter"
                name="department"
                label="Отдел"
                :required="false"
                :value="request('department')"
                :options="$departments->pluck('name', 'id')->prepend('Все отделы', '')->toArray()"
                :teleport="true" />

            <x-form.input-select
                variant="dark"
                id="roleFilter"
                name="role"
                label="Роль"
                :required="false"
                :value="request('role')"
                :options="$roles->pluck('name', 'id')->prepend('Все роли', '')->toArray()"
                :teleport="true" />

            <x-form.input-select
                variant="dark"
                id="statusFilter"
                name="status"
                label="Статус"
                :required="false"
                :value="request('status')"
                :options="['' => 'Все', 'active' => 'Активные', 'inactive' => 'Неактивные']"
                :teleport="true" />
        </div>

        <!-- Дополнительные фильтры -->
        <div id="advancedFilters"
             class="hidden mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4 p-2">
            <div>
                <label for="dateFrom" class="block text-sm font-medium text-white mb-1">Дата регистрации от</label>
                <input type="date" id="dateFrom"
                       class="w-full px-3 py-2 border-none rounded-lg text-sm md:text-base text-white bg-white/10 focus:outline-none">
            </div>
            <div>
                <label for="dateTo" class="block text-sm font-medium text-white mb-1">Дата регистрации до</label>
                <input type="date" id="dateTo"
                       class="w-full px-3 py-2 border-none rounded-lg text-sm md:text-base text-white bg-white/10 focus:outline-none">
            </div>
            <div>
                <label for="completionMin" class="block text-sm font-medium text-white mb-1">Мин. % выполнения</label>
                <input type="number" id="completionMin" min="0" max="100" placeholder="0"
                       class="w-full px-3 py-2 border-none rounded-lg text-sm md:text-base text-white placeholder:text-white/60 bg-white/10 focus:outline-none">
            </div>
            <div>
                <label for="completionMax" class="block text-sm font-medium text-white mb-1">Макс. % выполнения</label>
                <input type="number" id="completionMax" min="0" max="100" placeholder="100"
                       class="w-full px-3 py-2 border-none rounded-lg text-sm md:text-base text-white placeholder:text-white/60 bg-white/10 focus:outline-none">
            </div>
        </div>

        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mt-4 px-2 pb-2">
            <div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
                <x-ui.button
                type="button"
                id="applyFilters"
                variant="primary"
                class="flex-1 md:flex-none max-[500px]:basis-1/2"
                icon="fas fa-check">
                    <span>Применить</span>
                </x-ui.button>

                <x-ui.button
                type="button"
                id="resetFilters"
                variant="outline"
                 icon="fas fa-redo">
                    <span>Сбросить</span>
                </x-ui.button>

                <x-ui.button
                type="button"
                id="toggleAdvancedFilters"
                variant="outline"
                icon="fas fa-cog">
                    <span>Расширенные</span>
                   <i class="fas fa-chevron-down text-xs ml-1 transition-transform duration-300" id="advancedArrow"></i>
                </x-ui.button>
            </div>

            <div class="text-sm text-white">
                Найдено сотрудников: {{ $users->total() }}
            </div>
        </div>
    </div>
@else
    <!-- Скрываемый блок фильтров (светлый) -->
    <div id="filtersPanel"
         class="hidden bg-white rounded-lg shadow-sm md:shadow-md mb-4 md:mb-6 transition-all duration-300">

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4 p-2">
            <!-- <div>
                <label for="searchInput" class="block text-sm font-medium text-gray-700 mb-1">Поиск</label>
                <input type="text" id="searchInput"
                       placeholder="Поиск по имени или email..."
                       value="{{ request('search') }}"
                       class="w-full px-3 py-2 border-2 border-gray-300 rounded-lg text-sm md:text-base focus:outline-none focus:border-green-400 focus:ring-4 focus:ring-green-100">
            </div> -->
 <x-form.input
                name="searchInput"
                label="Поиск"
                placeholder="Поиск по имени или email..."
                :required="false"
                variant="light"
                value="{{ request('search') }}"
            />
            <x-form.input-select
                variant="light"
                id="departmentFilter"
                name="department"
                label="Отдел"
                :required="false"
                :value="request('department')"
                :options="$departments->pluck('name', 'id')->prepend('Все отделы', '')->toArray()" />

            <x-form.input-select
                variant="light"
                id="roleFilter"
                name="role"
                label="Роль"
                :required="false"
                :value="request('role')"
                :options="$roles->pluck('name', 'id')->prepend('Все роли', '')->toArray()" />

            <x-form.input-select
                variant="light"
                id="statusFilter"
                name="status"
                label="Статус"
                :required="false"
                :value="request('status')"
                :options="['' => 'Все', 'active' => 'Активные', 'inactive' => 'Неактивные']" />
        </div>

        <!-- Дополнительные фильтры -->
        <div id="advancedFilters"
             class="hidden mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4 p-2">
            <div>
                <label for="dateFrom" class="block text-sm font-medium text-gray-700 mb-1">Дата регистрации от</label>
                <input type="date" id="dateFrom"
                       class="w-full px-3 py-2 border-2 border-gray-300 rounded-lg text-sm md:text-base focus:outline-none focus:border-green-400 focus:ring-4 focus:ring-green-100">
            </div>
            <div>
                <label for="dateTo" class="block text-sm font-medium text-gray-700 mb-1">Дата регистрации до</label>
                <input type="date" id="dateTo"
                       class="w-full px-3 py-2 border-2 border-gray-300 rounded-lg text-sm md:text-base focus:outline-none focus:border-green-400 focus:ring-4 focus:ring-green-100">
            </div>
            <div>
                <label for="completionMin" class="block text-sm font-medium text-gray-700 mb-1">Мин. % выполнения</label>
                <input type="number" id="completionMin" min="0" max="100" placeholder="0"
                       class="w-full px-3 py-2 border-2 border-gray-300 rounded-lg text-sm md:text-base focus:outline-none focus:border-green-400 focus:ring-4 focus:ring-green-100">
            </div>
            <div>
                <label for="completionMax" class="block text-sm font-medium text-gray-700 mb-1">Макс. % выполнения</label>
                <input type="number" id="completionMax" min="0" max="100" placeholder="100"
                       class="w-full px-3 py-2 border-2 border-gray-300 rounded-lg text-sm md:text-base focus:outline-none focus:border-green-400 focus:ring-4 focus:ring-green-100">
            </div>
        </div>

        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mt-4 px-2 pb-2">
            <div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
                <x-ui.button
                type="button"
                id="applyFilters"
                variant="primary"
                class="flex-1 md:flex-none max-[500px]:basis-1/2"
                icon="fas fa-check">
                    <span>Применить</span>
                </x-ui.button>

                <x-ui.button
                type="button"
                id="resetFilters"
                variant="secondary"
                 icon="fas fa-redo">
                    <span>Сбросить</span>
                </x-ui.button>

                <x-ui.button
                type="button"
                id="toggleAdvancedFilters"
                variant="secondary"
                icon="fas fa-cog">
                    <span>Расширенные</span>
                   <i class="fas fa-chevron-down text-xs ml-1 transition-transform duration-300" id="advancedArrow"></i>
                </x-ui.button>
            </div>

            <div class="text-sm text-gray-600">
                Найдено сотрудников: {{ $users->total() }}
            </div>
        </div>
    </div>
@endif

        @if($backgroundEnabled && $backgroundImage)
            <!-- Основной контейнер с таблицей -->
            <div class="backdrop-blur-md bg-transparent/20 rounded-lg shadow-sm md:shadow-md p-4 md:p-6">

                <!-- Кнопки экспорта и печати -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 md:mb-6 gap-3">
                    <div class="text-base md:text-lg font-semibold text-white">
                        Список сотрудников
                    </div>
                    <div class="flex flex-wrap gap-2 w-full sm:w-auto">
                        <a href="{{ route('team.export-table', array_merge(request()->query(), ['format' => 'excel'])) }}"
                            class="flex-1 md:flex-none max-[500px]:w-full flex items-center justify-center px-5 py-2.5 rounded-xl text-[14px] font-medium bg-emerald-500 hover:bg-emerald-600 text-white focus:outline-none focus:ring-4 focus:ring-emerald-500/20 shadow-sm hover:shadow-md transition-all duration-200">
                                <i class="fas fa-file-excel text-[12px] mr-1.5" aria-hidden="true"></i>
                                <span>Excel</span>
                            </a>

                            <a href="{{ route('team.export-table', array_merge(request()->query(), ['format' => 'pdf'])) }}"
                            class="flex-1 md:flex-none max-[500px]:w-full flex items-center justify-center px-5 py-2.5 rounded-xl text-[14px] font-medium bg-rose-500 hover:bg-rose-600 text-white focus:outline-none focus:ring-4 focus:ring-rose-500/20 shadow-sm hover:shadow-md transition-all duration-200">
                                <i class="fas fa-file-pdf text-[12px] mr-1.5" aria-hidden="true"></i>
                                <span>PDF</span>
                            </a>

                            <a href="{{ route('team.print-table', request()->query()) }}"
                            target="_blank"
                            class="flex-1 md:flex-none max-[500px]:w-full flex items-center justify-center px-5 py-2.5 rounded-xl text-[14px] font-medium bg-blue-500 hover:bg-blue-600 text-white focus:outline-none focus:ring-4 focus:ring-blue-500/20 shadow-sm hover:shadow-md transition-all duration-200">
                                <i class="fas fa-print text-[12px] mr-1.5" aria-hidden="true"></i>
                                <span>Печать</span>
                            </a>
                    </div>
                </div>

                <!-- Десктопный вид таблицы -->
                <div class="overflow-x-auto -mx-4 md:mx-0 hidden md:block">
                    <div class="inline-block min-w-full align-middle">
                        <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                            <table class="min-w-full">
                                <thead class="bg-transparent/20">
                                <tr>
                                    <th scope="col"
                                        class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'name', 'direction' => $currentSort == 'name' && $currentDirection == 'asc' ? 'desc' : 'asc']) }}"
                                           class="flex items-center space-x-1 hover:text-blue-600 {{ $currentSort == 'name' ? 'text-blue-600 font-semibold' : '' }}">
                                            <span>Пользователь</span>
                                            @if($currentSort == 'name')
                                                <span
                                                    class="text-xs">{{ $currentDirection == 'asc' ? '↑' : '↓' }}</span>
                                            @endif
                                        </a>
                                    </th>
                                    <th scope="col"
                                        class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Роль
                                    </th>
                                    <th scope="col"
                                        class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Отделы
                                    </th>
                                    <th scope="col"
                                        class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Всего задач
                                    </th>
                                    <th scope="col"
                                        class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Выполнено
                                    </th>
                                    <th scope="col"
                                        class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        % выполнения
                                    </th>
                                    <th scope="col"
                                        class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Просрочено
                                    </th>
                                    <th scope="col"
                                        class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'created_at', 'direction' => $currentSort == 'created_at' && $currentDirection == 'asc' ? 'desc' : 'asc']) }}"
                                           class="flex items-center space-x-1 hover:text-blue-600 {{ $currentSort == 'created_at' ? 'text-blue-600 font-semibold' : '' }}">
                                            <span>Зарегистрирован</span>
                                            @if($currentSort == 'created_at')
                                                <span
                                                    class="text-xs">{{ $currentDirection == 'asc' ? '↑' : '↓' }}</span>
                                            @endif
                                        </a>
                                    </th>
                                    <th scope="col"
                                        class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Действия
                                    </th>
                                </tr>
                                </thead>
                                <tbody>
                                @if(isset($users) && $users->count() > 0)
                                    @foreach($users as $user)
                                        @php
                                            $stats = $user->getTaskCompletionStats();
                                            $overdue = $user->assignedTasks()
                                                ->where('status', '!=', 'выполнена')
                                                ->where('is_personal', '!=', true)
                                                ->where('deadline', '<', now())
                                                ->count();
                                        @endphp
                                        <tr class="bg-transparent/10 hover:bg-gray-50 transition user-row cursor-pointer text-white hover:text-gray-800"
                                            data-user-id="{{ $user->id }}">
                                            <td class="px-3 py-4">
                                                <div class="flex items-center space-x-3 border-1 border-gray-800">
                                                    @if($user->avatar)
                                                        <img src="{{ $user->avatar_url }}"
                                                             alt="{{auth()->user()->name}}"
                                                             alt="{{ $user->name }}"
                                                             class="w-8 h-8 rounded-full object-cover"
                                                             style="width:40px; height: 40px;">
                                                    @else
                                                        <div
                                                            class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center flex-shrink-0">
                                                            <span
                                                                class="text-white text-xs font-medium">{{ substr($user->name, 0, 1) }}</span>
                                                        </div>
                                                    @endif
                                                    <div class="min-w-0 ">
                                                        <div
                                                            class="text-sm font-medium  truncate">{{ $user->name }}</div>
                                                        <div
                                                            class="text-xs text-gray-500 truncate">{{ $user->email }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-3 py-4">
                                                @if($user->role)
                                                    <span
                                                        class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">
                                                        {{ $user->role->name }}
                                                    </span>
                                                @else
                                                    <span class="text-gray-400 text-xs">Не назначена</span>
                                                @endif
                                            </td>
                                            <td class="px-3 py-4 text-sm text-gray-900">
                                                @if($user->departments->count() > 0)
                                                    <div class="flex flex-wrap gap-1">
                                                        @foreach($user->departments as $dept)
                                                            <span
                                                                class="inline-block px-2 py-1 bg-gray-100 text-gray-700 rounded text-xs">
                                                                {{ $dept->name }}
                                                            </span>
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <span class="text-gray-400">—</span>
                                                @endif
                                            </td>
                                            <td class="px-3 py-4 font-medium text-sm">{{ $stats['total'] }}</td>
                                            <td class="px-3 py-4  font-medium text-sm">{{ $stats['completed'] }}</td>
                                            <td class="px-3 py-4">
                                                <div class="flex items-center space-x-2">
                                                    <div class="w-12 bg-gray-200 rounded-full h-1.5">
                                                        <div
                                                            class="h-1.5 rounded-full {{ $stats['completion_rate'] >= 80 ? 'bg-green-600' : ($stats['completion_rate'] >= 50 ? 'bg-yellow-500' : 'bg-red-600') }}"
                                                            style="width: {{ min($stats['completion_rate'], 100) }}%"></div>
                                                    </div>
                                                    <span
                                                        class="text-xs font-medium {{ $stats['completion_rate'] >= 80 ? 'text-green-600' : ($stats['completion_rate'] >= 50 ? 'text-yellow-600' : 'text-red-600') }}">
                                                        {{ $stats['completion_rate'] }}%
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="px-3 py-4">
                                                <span class="text-sm">
                                                    {{ $overdue }}
                                                </span>
                                            </td>
                                            <td class="px-3 py-4 text-sm ">{{ $user->created_at->format('d.m.Y') }}</td>
                                            @if(auth()->user()->isLeader())
                                                <td class="px-3 py-4">
                                                    <div class="flex items-center space-x-2">
                                                        <button
                                                            class="change-role-btn text-purple-600 hover:text-purple-800 p-1"
                                                            data-user-id="{{ $user->id }}" title="Изменить роль">
                                                            <i class="fas fa-user-cog"></i>
                                                        </button>
                                                        <button
                                                            class="delete-user-btn text-red-600 hover:text-red-800 p-1"
                                                            data-user-id="{{ $user->id }}"
                                                            data-user-name="{{ $user->name }}" title="Удалить">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            @else
                                                <td class="px-3 py-4">

                                                </td>
                                            @endif
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="10" class="px-6 py-4 text-center text-gray-500">
                                            <div class="flex flex-col items-center justify-center py-8">
                                                <i class="fas fa-users text-4xl text-gray-300 mb-4"></i>
                                                <p class="text-lg font-medium text-gray-500">Сотрудники не найдены</p>
                                                <p class="text-gray-400 text-sm">Попробуйте изменить параметры
                                                    фильтрации</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Мобильный вид (карточки) -->
                <div class="md:hidden space-y-4">
                    @forelse($users as $user)
                        @php
                            $stats = $user->getTaskCompletionStats();
                            $overdue = $user->assignedTasks()
                                ->where('status', '!=', 'выполнена')
                                ->where('is_personal', '!=', true)
                                ->where('deadline', '<', now())
                                ->count();
                        @endphp
                        <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm user-row cursor-pointer"
                             data-user-id="{{ $user->id }}">
                            <div class="flex justify-between items-start mb-3">
                                <div class="flex items-center space-x-3">
                                    @if($user->avatar)
                                        <img src="{{ $user->avatar_url }}"
                                             alt="{{auth()->user()->name}}" alt="{{ $user->name }}"
                                             class="w-10 h-10 rounded-full">
                                    @else
                                        <div
                                            class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center">
                                            <span
                                                class="text-gray-600 font-medium">{{ substr($user->name, 0, 1) }}</span>
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <h3 class="font-semibold text-gray-900 truncate">{{ $user->name }}</h3>
                                        <p class="text-sm text-gray-600 truncate">{{ $user->email }}</p>
                                    </div>
                                </div>
                                @if(auth()->user()->isLeader())
                                    <div class="flex space-x-1">
                                        <button class="change-role-btn text-purple-600 hover:text-purple-800 p-1"
                                                data-user-id="{{ $user->id }}" title="Изменить роль">
                                            <i class="fas fa-user-cog"></i>
                                        </button>
                                        <button class="delete-user-btn text-red-600 hover:text-red-800 p-1"
                                                data-user-id="{{ $user->id }}" data-user-name="{{ $user->name }}"
                                                title="Удалить">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                @else
                                    <div class="flex space-x-1">
                                    </div>
                                @endif
                            </div>

                            <div class="space-y-3">
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <span class="text-xs text-gray-600 block mb-1">Роль:</span>
                                        @if($user->role)
                                            <span class="px-2 py-1 bg-blue-50 text-blue-700 rounded-full text-xs">
                                                {{ $user->role->name }}
                                            </span>
                                        @else
                                            <span class="text-gray-400 text-xs">Не назначена</span>
                                        @endif
                                    </div>
                                    <div>
                                        <span class="text-xs text-gray-600 block mb-1">Отделы:</span>
                                        <div class="flex flex-wrap gap-1">
                                            @forelse($user->departments as $dept)
                                                <span
                                                    class="inline-block px-2 py-1 bg-gray-100 text-gray-700 rounded text-xs">
                                                    {{ $dept->name }}
                                                </span>
                                            @empty
                                                <span class="text-sm text-gray-400">—</span>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <span class="text-xs text-gray-600 block mb-1">Всего задач:</span>
                                        <span class="text-sm font-medium">{{ $stats['total'] }}</span>
                                    </div>
                                    <div>
                                        <span class="text-xs text-gray-600 block mb-1">Выполнено:</span>
                                        <span
                                            class="text-sm font-medium text-green-600">{{ $stats['completed'] }}</span>
                                    </div>
                                </div>

                                <div>
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-xs text-gray-600">% выполнения:</span>
                                        <span
                                            class="text-xs font-medium {{ $stats['completion_rate'] >= 80 ? 'text-green-600' : ($stats['completion_rate'] >= 50 ? 'text-yellow-600' : 'text-red-600') }}">
                                            {{ $stats['completion_rate'] }}%
                                        </span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-1.5">
                                        <div
                                            class="h-1.5 rounded-full {{ $stats['completion_rate'] >= 80 ? 'bg-green-600' : ($stats['completion_rate'] >= 50 ? 'bg-yellow-500' : 'bg-red-600') }}"
                                            style="width: {{ min($stats['completion_rate'], 100) }}%"></div>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <span class="text-xs text-gray-600 block mb-1">Просрочено:</span>
                                        <span
                                            class="text-sm font-medium {{ $overdue > 0 ? 'text-red-600' : 'text-green-600' }}">
                                            {{ $overdue }}
                                        </span>
                                    </div>
                                    <div>
                                        <span class="text-xs text-gray-600 block mb-1">Зарегистрирован:</span>
                                        <span class="text-sm">{{ $user->created_at->format('d.m.Y') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="bg-white border border-gray-200 rounded-lg p-8 text-center">
                            <i class="fas fa-users text-4xl text-gray-300 mb-4"></i>
                            <p class="text-lg font-medium text-gray-500">Сотрудники не найдены</p>
                            <p class="text-gray-400 text-sm">Попробуйте изменить параметры фильтрации</p>
                        </div>
                    @endforelse
                </div>

                <!-- Пагинация -->
                @if($users->hasPages())
                    <div class="mt-4 md:mt-6">
                        {{ $users->links('vendor.pagination.tailwind') }}
                    </div>
                @endif
            </div>
        @else
            <div class="bg-white rounded-lg shadow-sm md:shadow-md p-4 md:p-6">

                <!-- Кнопки экспорта и печати -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 md:mb-6 gap-3">
                    <div class="text-base md:text-lg font-semibold text-gray-700">
                        Список сотрудников
                    </div>
                    <div class="flex flex-wrap gap-2 w-full sm:w-auto">
                        <a href="{{ route('team.export-table', array_merge(request()->query(), ['format' => 'excel'])) }}"
                            class="flex-1 md:flex-none max-[500px]:w-full flex items-center justify-center px-5 py-2.5 rounded-xl text-[14px] font-medium bg-emerald-500 hover:bg-emerald-600 text-white focus:outline-none focus:ring-4 focus:ring-emerald-500/20 shadow-sm hover:shadow-md transition-all duration-200">
                                <i class="fas fa-file-excel text-[12px] mr-1.5" aria-hidden="true"></i>
                                <span>Excel</span>
                            </a>

                            <a href="{{ route('team.export-table', array_merge(request()->query(), ['format' => 'pdf'])) }}"
                            class="flex-1 md:flex-none max-[500px]:w-full flex items-center justify-center px-5 py-2.5 rounded-xl text-[14px] font-medium bg-rose-500 hover:bg-rose-600 text-white focus:outline-none focus:ring-4 focus:ring-rose-500/20 shadow-sm hover:shadow-md transition-all duration-200">
                                <i class="fas fa-file-pdf text-[12px] mr-1.5" aria-hidden="true"></i>
                                <span>PDF</span>
                            </a>

                            <a href="{{ route('team.print-table', request()->query()) }}"
                            target="_blank"
                            class="flex-1 md:flex-none max-[500px]:w-full flex items-center justify-center px-5 py-2.5 rounded-xl text-[14px] font-medium bg-blue-500 hover:bg-blue-600 text-white focus:outline-none focus:ring-4 focus:ring-blue-500/20 shadow-sm hover:shadow-md transition-all duration-200">
                                <i class="fas fa-print text-[12px] mr-1.5" aria-hidden="true"></i>
                                <span>Печать</span>
                            </a>
                    </div>
                </div>

                <!-- Десктопный вид таблицы -->
                <div class="overflow-x-auto -mx-4 md:mx-0 hidden md:block">
                    <div class="inline-block min-w-full align-middle">
                        <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                            <table class="min-w-full">
                                <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col"
                                        class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'name', 'direction' => $currentSort == 'name' && $currentDirection == 'asc' ? 'desc' : 'asc']) }}"
                                           class="flex items-center space-x-1 hover:text-blue-600 {{ $currentSort == 'name' ? 'text-blue-600 font-semibold' : '' }}">
                                            <span>Пользователь</span>
                                            @if($currentSort == 'name')
                                                <span
                                                    class="text-xs">{{ $currentDirection == 'asc' ? '↑' : '↓' }}</span>
                                            @endif
                                        </a>
                                    </th>
                                    <th scope="col"
                                        class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Роль
                                    </th>
                                    <th scope="col"
                                        class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Отделы
                                    </th>
                                    <th scope="col"
                                        class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Всего задач
                                    </th>
                                    <th scope="col"
                                        class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Выполнено
                                    </th>
                                    <th scope="col"
                                        class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        % выполнения
                                    </th>
                                    <th scope="col"
                                        class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Просрочено
                                    </th>
                                    <th scope="col"
                                        class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'created_at', 'direction' => $currentSort == 'created_at' && $currentDirection == 'asc' ? 'desc' : 'asc']) }}"
                                           class="flex items-center space-x-1 hover:text-blue-600 {{ $currentSort == 'created_at' ? 'text-blue-600 font-semibold' : '' }}">
                                            <span>Зарегистрирован</span>
                                            @if($currentSort == 'created_at')
                                                <span
                                                    class="text-xs">{{ $currentDirection == 'asc' ? '↑' : '↓' }}</span>
                                            @endif
                                        </a>
                                    </th>
                                    <th scope="col"
                                        class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Действия
                                    </th>
                                </tr>
                                </thead>
                                <tbody>
                                @if(isset($users) && $users->count() > 0)
                                    @foreach($users as $user)
                                        @php
                                            $stats = $user->getTaskCompletionStats();
                                            $overdue = $user->assignedTasks()
                                                ->where('status', '!=', 'выполнена')
                                                ->where('is_personal', '!=', true)
                                                ->where('deadline', '<', now())
                                                ->count();
                                        @endphp
                                        <tr class="bg-white border-b hover:bg-gray-50 transition user-row cursor-pointer"
                                            data-user-id="{{ $user->id }}">
                                            <td class="px-3 py-4">
                                                <div class="flex items-center space-x-3">
                                                    @if($user->avatar)
                                                        <img src="{{ $user->avatar_url }}"
                                                             alt="{{auth()->user()->name}}"
                                                             class="w-8 h-8 rounded-full object-cover"
                                                             style="width:40px; height: 40px;">
                                                    @else
                                                        <div
                                                            class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center flex-shrink-0">
                                                            <span
                                                                class="text-gray-600 text-xs font-medium">{{ substr($user->name, 0, 1) }}</span>
                                                        </div>
                                                    @endif
                                                    <div class="min-w-0">
                                                        <div
                                                            class="text-sm font-medium text-gray-900 truncate">{{ $user->name }}</div>
                                                        <div
                                                            class="text-xs text-gray-500 truncate">{{ $user->email }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-3 py-4">
                                                @if($user->role)
                                                    <span
                                                        class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">
                                                    {{ $user->role->name }}
                                                </span>
                                                @else
                                                    <span class="text-gray-400 text-xs">Не назначена</span>
                                                @endif
                                            </td>
                                            <td class="px-3 py-4 text-sm text-gray-900">
                                                @if($user->departments->count() > 0)
                                                    <div class="flex flex-wrap gap-1">
                                                        @foreach($user->departments as $dept)
                                                            <span
                                                                class="inline-block px-2 py-1 bg-gray-100 text-gray-700 rounded text-xs">
                                                            {{ $dept->name }}
                                                        </span>
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <span class="text-gray-400">—</span>
                                                @endif
                                            </td>
                                            <td class="px-3 py-4 font-medium text-sm">{{ $stats['total'] }}</td>
                                            <td class="px-3 py-4 text-green-600 font-medium text-sm">{{ $stats['completed'] }}</td>
                                            <td class="px-3 py-4">
                                                <div class="flex items-center space-x-2">
                                                    <div class="w-12 bg-gray-200 rounded-full h-1.5">
                                                        <div
                                                            class="h-1.5 rounded-full {{ $stats['completion_rate'] >= 80 ? 'bg-green-600' : ($stats['completion_rate'] >= 50 ? 'bg-yellow-500' : 'bg-red-600') }}"
                                                            style="width: {{ min($stats['completion_rate'], 100) }}%"></div>
                                                    </div>
                                                    <span
                                                        class="text-xs font-medium {{ $stats['completion_rate'] >= 80 ? 'text-green-600' : ($stats['completion_rate'] >= 50 ? 'text-yellow-600' : 'text-red-600') }}">
                                                    {{ $stats['completion_rate'] }}%
                                                </span>
                                                </div>
                                            </td>
                                            <td class="px-3 py-4">
                                            <span
                                                class="text-sm {{ $overdue > 0 ? 'text-red-600 font-medium' : 'text-green-600' }}">
                                                {{ $overdue }}
                                            </span>
                                            </td>
                                            <td class="px-3 py-4 text-sm text-gray-900">{{ $user->created_at->format('d.m.Y') }}</td>
                                            @if(auth()->user()->isLeader())
                                                <td class="px-3 py-4">
                                                    <div class="flex items-center space-x-2">
                                                        <button
                                                            class="change-role-btn text-purple-600 hover:text-purple-800 p-1"
                                                            data-user-id="{{ $user->id }}" title="Изменить роль">
                                                            <i class="fas fa-user-cog"></i>
                                                        </button>
                                                        <button
                                                            class="delete-user-btn text-red-600 hover:text-red-800 p-1"
                                                            data-user-id="{{ $user->id }}"
                                                            data-user-name="{{ $user->name }}" title="Удалить">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            @else
                                                <td class="px-3 py-4">

                                                </td>
                                            @endif
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="10" class="px-6 py-4 text-center text-gray-500">
                                            <div class="flex flex-col items-center justify-center py-8">
                                                <i class="fas fa-users text-4xl text-gray-300 mb-4"></i>
                                                <p class="text-lg font-medium text-gray-500">Сотрудники не найдены</p>
                                                <p class="text-gray-400 text-sm">Попробуйте изменить параметры
                                                    фильтрации</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Мобильный вид (карточки) -->
                <div class="md:hidden space-y-4">
                    @forelse($users as $user)
                        @php
                            $stats = $user->getTaskCompletionStats();
                            $overdue = $user->assignedTasks()
                                ->where('status', '!=', 'выполнена')
                                ->where('is_personal', '!=', true)
                                ->where('deadline', '<', now())
                                ->count();
                        @endphp
                        <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm user-row cursor-pointer"
                             data-user-id="{{ $user->id }}">
                            <div class="flex justify-between items-start mb-3">
                                <div class="flex items-center space-x-3">
                                    @if($user->avatar)
                                        <img src="{{ $user->avatar_url }}"
                                             alt="{{auth()->user()->name}}"
                                             class="w-10 h-10 rounded-full">
                                    @else
                                        <div
                                            class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center">
                                            <span
                                                class="text-gray-600 font-medium">{{ substr($user->name, 0, 1) }}</span>
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <h3 class="font-semibold text-gray-900 truncate">{{ $user->name }}</h3>
                                        <p class="text-sm text-gray-600 truncate">{{ $user->email }}</p>
                                    </div>
                                </div>
                                <div class="flex space-x-1">
                                    <button class="delete-user-btn text-red-600 hover:text-red-800 p-1"
                                            data-user-id="{{ $user->id }}" data-user-name="{{ $user->name }}"
                                            title="Удалить">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="space-y-3">
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <span class="text-xs text-gray-600 block mb-1">Роль:</span>
                                        @if($user->role)
                                            <span class="px-2 py-1 bg-blue-50 text-blue-700 rounded-full text-xs">
                                            {{ $user->role->name }}
                                        </span>
                                        @else
                                            <span class="text-gray-400 text-xs">Не назначена</span>
                                        @endif
                                    </div>
                                    <div>
                                        <span class="text-xs text-gray-600 block mb-1">Отделы:</span>
                                        <div class="flex flex-wrap gap-1">
                                            @forelse($user->departments as $dept)
                                                <span
                                                    class="inline-block px-2 py-1 bg-gray-100 text-gray-700 rounded text-xs">
                                                {{ $dept->name }}
                                            </span>
                                            @empty
                                                <span class="text-sm text-gray-400">—</span>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <span class="text-xs text-gray-600 block mb-1">Всего задач:</span>
                                        <span class="text-sm font-medium">{{ $stats['total'] }}</span>
                                    </div>
                                    <div>
                                        <span class="text-xs text-gray-600 block mb-1">Выполнено:</span>
                                        <span
                                            class="text-sm font-medium text-green-600">{{ $stats['completed'] }}</span>
                                    </div>
                                </div>

                                <div>
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-xs text-gray-600">% выполнения:</span>
                                        <span
                                            class="text-xs font-medium {{ $stats['completion_rate'] >= 80 ? 'text-green-600' : ($stats['completion_rate'] >= 50 ? 'text-yellow-600' : 'text-red-600') }}">
                                        {{ $stats['completion_rate'] }}%
                                    </span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-1.5">
                                        <div
                                            class="h-1.5 rounded-full {{ $stats['completion_rate'] >= 80 ? 'bg-green-600' : ($stats['completion_rate'] >= 50 ? 'bg-yellow-500' : 'bg-red-600') }}"
                                            style="width: {{ min($stats['completion_rate'], 100) }}%"></div>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <span class="text-xs text-gray-600 block mb-1">Просрочено:</span>
                                        <span
                                            class="text-sm font-medium {{ $overdue > 0 ? 'text-red-600' : 'text-green-600' }}">
                                        {{ $overdue }}
                                    </span>
                                    </div>
                                    <div>
                                        <span class="text-xs text-gray-600 block mb-1">Зарегистрирован:</span>
                                        <span class="text-sm">{{ $user->created_at->format('d.m.Y') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="bg-white border border-gray-200 rounded-lg p-8 text-center">
                            <i class="fas fa-users text-4xl text-gray-300 mb-4"></i>
                            <p class="text-lg font-medium text-gray-500">Сотрудники не найдены</p>
                            <p class="text-gray-400 text-sm">Попробуйте изменить параметры фильтрации</p>
                        </div>
                    @endforelse
                </div>

                <!-- Пагинация -->
                @if($users->hasPages())
                    <div class="mt-4 md:mt-6">
                        {{ $users->links('vendor.pagination.tailwind') }}
                    </div>
                @endif
            </div>
        @endif

    </div>

    <!-- Модальное окно пользователя -->
    @include('partials.modal.team.user-modal')

    <!-- Модальное окно приглашения -->
    @include('partials.modal.team.invite-user')

    <!-- Модальное окно подтверждения удаления -->
    @include('partials.modal.team.delete-user')

     @include('partials.modal.team.edit-role')
@endsection

@push('scripts')
 @vite ('resources/js/pages/team.page.js')
    <script>
        // Глобальные переменные
        let selectedUsersData = new Map();
        let searchTimeout = null;
        let currentDeleteUserId = null;

        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function getCompletionRateColor(rate) {
            if (rate >= 80) return 'text-green-600';
            if (rate >= 60) return 'text-yellow-600';
            if (rate >= 40) return 'text-orange-600';
            return 'text-red-600';
        }


        function getCsrfToken() {
            const metaTag = document.querySelector('meta[name="csrf-token"]');
            if (metaTag) return metaTag.getAttribute('content');
            const csrfInput = document.querySelector('input[name="_token"]');
            if (csrfInput) return csrfInput.value;
            return '';
        }

        document.addEventListener('DOMContentLoaded', function () {

            const modal = document.getElementById('userModal');
            const modalContent = document.getElementById('modalContent');
            const closeModal = document.getElementById('closeModal');

            // Модальное окно удаления
            const deleteModal = document.getElementById('deleteConfirmModal');
            const closeDeleteModal = document.getElementById('closeDeleteModal');
            const cancelDeleteBtn = document.getElementById('cancelDeleteBtn');
            const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
            const deleteUserNameSpan = document.getElementById('deleteUserName');

            // Фильтры
            const filtersSection = document.getElementById('filtersSection');
            const toggleFiltersBtn = document.getElementById('toggleFilters');
            const filterArrow = document.getElementById('filterArrow');
            const advancedFilters = document.getElementById('advancedFilters');
            const toggleAdvancedFiltersBtn = document.getElementById('toggleAdvancedFilters');
            const advancedArrow = document.getElementById('advancedArrow');

            let filtersVisible = localStorage.getItem('teamFiltersVisible') === 'true';
            let advancedFiltersVisible = localStorage.getItem('teamAdvancedFiltersVisible') === 'true';

            // ============================================
            // ОБРАБОТЧИК ДЛЯ КНОПКИ ИЗМЕНЕНИЯ РОЛИ - ПЕРВЫЙ
            // ============================================
            document.querySelectorAll('.change-role-btn').forEach(btn => {
                btn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    e.preventDefault();
                    const userId = this.dataset.userId;
                    console.log('Change role clicked for user:', userId);
                    if (userId) {
                        openRoleEditModal(userId);
                    }
                });
            });

            // ============================================
            // ОТКРЫТИЕ МОДАЛЬНОГО ОКНА ПОЛЬЗОВАТЕЛЯ
            // ============================================
            // Обработчик для кнопки просмотра
            document.querySelectorAll('.view-user-btn').forEach(btn => {
                btn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const userId = this.dataset.userId;
                    console.log('View user clicked:', userId);
                    if (userId) {
                        loadUserDetails(userId);
                    }
                });
            });

            // Обработчик для клика по строке
            document.querySelectorAll('.user-row').forEach(row => {
                row.addEventListener('click', function (e) {
                    // Проверяем, не кликнули ли по кнопке или ссылке
                    if (e.target.closest('button') || e.target.closest('a')) {
                        return;
                    }
                    const userId = this.dataset.userId;
                    console.log('Row clicked:', userId);
                    if (userId) {
                        loadUserDetails(userId);
                    }
                });
            });

            // ============================================
            // ФУНКЦИИ ФИЛЬТРОВ
            // ============================================
            document.addEventListener('click', (e) => {
                const btn = e.target.closest('#toggleAdvancedFilters');
                if (!btn) return;

                const panel = document.getElementById('advancedFilters');
                const arrow = document.getElementById('advancedArrow');
                if (!panel) return;

                const isOpen = !panel.classList.toggle('hidden');

                arrow?.classList.toggle('rotate-180', isOpen);
                btn.setAttribute('aria-expanded', String(isOpen));
            });

            // ============================================
            // УДАЛЕНИЕ ПОЛЬЗОВАТЕЛЯ
            // ============================================
            document.querySelectorAll('.delete-user-btn').forEach(btn => {
                btn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const userId = this.dataset.userId;
                    const userName = this.dataset.userName;
                    currentDeleteUserId = userId;
                    if (deleteUserNameSpan) deleteUserNameSpan.textContent = userName;
                    if (deleteModal) deleteModal.classList.remove('hidden');
                });
            });

            function closeDeleteModalFunc() {
                if (deleteModal) deleteModal.classList.add('hidden');
                currentDeleteUserId = null;
            }

            closeDeleteModal?.addEventListener('click', closeDeleteModalFunc);
            cancelDeleteBtn?.addEventListener('click', closeDeleteModalFunc);

            confirmDeleteBtn?.addEventListener('click', function () {
                if (!currentDeleteUserId) return;
                fetch(`/team/${currentDeleteUserId}`, {
                    method: 'DELETE',
                    headers: {'X-CSRF-TOKEN': getCsrfToken(), 'Accept': 'application/json'}
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            showNotification('Пользователь удален','success');
                            setTimeout(() => location.reload(), 1500);
                        } else {
                            showNotification(data.error || 'Ошибка при удалении','error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showNotification('Ошибка при удалении пользователя','error');
                    })
                    .finally(() => closeDeleteModalFunc());
            });

            closeModal?.addEventListener('click', () => {
                modal.classList.add('hidden')
                document.body.classList.remove('overflow-y-hidden')
            });
            modal?.addEventListener('click', (e) => {
                if (e.target === modal) modal.classList.add('hidden');
                document.body.classList.remove('overflow-y-hidden')
            });

            // ============================================
            // ФУНКЦИЯ ЗАГРУЗКИ ДАННЫХ ПОЛЬЗОВАТЕЛЯ
            // ============================================
            function loadUserDetails(userId) {
                console.log('Loading user details for:', userId);
                modalContent.innerHTML = `<div class="flex justify-center items-center py-8">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
            <span class="ml-3 text-gray-600">Загрузка данных...</span>
        </div>`;
                modal.classList.remove('hidden');
                document.body.classList.add('overflow-y-hidden')
                fetch(`/team/user/${userId}`)
                    .then(res => res.json())
                    .then(data => {
                        console.log('User data received:', data);
                        if (data.success) {
                            renderUserModal(data);
                        } else {
                            throw new Error(data.error || 'Unknown error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        modalContent.innerHTML = `<div class="text-center py-8">
                    <div class="text-red-600 text-xl mb-4"><i class="fas fa-exclamation-triangle"></i></div>
                    <p class="text-red-600 font-semibold">Ошибка загрузки данных</p>
                    <p class="text-gray-600 mt-2">${error.message}</p>
                    <button class="mt-4 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition" onclick="location.reload()">Попробовать снова</button>
                </div>`;
                    });
            }

            // ============================================
            // ФУНКЦИЯ RENDER USER MODAL
            // ============================================
          function renderUserModal(data) {
                const user = data.user;
                const stats = data.stats;

                // ───────── Общие стили (как в taskModal) ─────────
                const PILL_BASE = 'px-3 py-1.5 border rounded-lg text-[12px] font-medium transition-all duration-200';
                const PILL_ON  = 'bg-emerald-500 hover:bg-emerald-600 text-white border-emerald-500 shadow-sm';
                const PILL_OFF = 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50 hover:border-slate-300';
                const pill = (active) => `${PILL_BASE} ${active ? PILL_ON : PILL_OFF}`;

                const TAB_BASE = 'tab-btn py-2.5 px-1 border-b-2 outline-none font-medium text-[13px] focus:outline-none transition-all duration-200 max-[500px]:text-[12px]';
                const TAB_ON   = 'text-emerald-600 border-emerald-500';
                const TAB_OFF  = 'text-slate-400 border-transparent hover:text-slate-600';

                const INPUT = 'px-4 py-2.5 bg-slate-50/50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all duration-200 text-slate-700 text-sm hover:border-slate-300';
                const BTN_SECONDARY = 'inline-flex items-center gap-1.5 px-3 py-1.5 border border-slate-200 rounded-lg text-[12px] font-medium text-slate-600 bg-white hover:bg-slate-50 hover:border-slate-300 transition-all duration-200';
                const BTN_PRIMARY = 'inline-flex items-center justify-center px-5 py-2.5 rounded-xl text-[14px] font-medium bg-emerald-500 hover:bg-emerald-600 text-white focus:outline-none focus:ring-4 focus:ring-emerald-500/20 shadow-sm hover:shadow-md transition-all duration-200';
                const BTN_OUTLINE = 'inline-flex items-center justify-center px-5 py-2.5 rounded-xl text-[14px] font-medium text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 hover:border-slate-300 focus:outline-none focus:ring-4 focus:ring-slate-200/60 transition-all duration-200';
                const EXPORT_BASE = 'flex-1 md:flex-none inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-[14px] font-medium focus:outline-none focus:ring-4 transition-all duration-200 max-[500px]:basis-1/2';

                const loader = (text, py = 'py-8') => `
                    <div class="flex justify-center items-center ${py}">
                        <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-emerald-500"></div>
                        <span class="ml-3 text-[13px] text-slate-500">${text}</span>
                    </div>`;

                const statCard = (value, label, colorClass) => `
                    <div class="bg-slate-50/50 border border-slate-100 rounded-xl p-4 text-center">
                        <div class="text-2xl font-semibold ${colorClass}">${value}</div>
                        <div class="text-[12px] text-slate-500 mt-1">${label}</div>
                    </div>`;

                const setPillActive = (selector, activeBtn) => {
                    modalContent.querySelectorAll(selector).forEach(b => {
                        b.classList.remove(...PILL_ON.split(' '), ...PILL_OFF.split(' '));
                        b.classList.add(...(b === activeBtn ? PILL_ON : PILL_OFF).split(' '));
                    });
                };

                const rateColor = getCompletionRateColor(data.completion_rate);
                const rateBg = rateColor.startsWith('text-') ? rateColor.replace('text-', 'bg-') : 'bg-emerald-500';
                const userName = user.name || '?';

                modalContent.innerHTML = `
    <div class="grid grid-cols-1 min-[800px]:grid-cols-3 gap-x-6 gap-y-6">

        <!-- ═════ Левая колонка: профиль ═════ -->
        <div class="min-[800px]:col-span-1">
            <div class="bg-slate-50/50 border border-slate-100 rounded-2xl p-6 max-[500px]:p-5">
                <div class="text-center">
                    ${user.avatar_url
                        ? `<img src="${escapeHtml(user.avatar_url)}" alt="${escapeHtml(userName)}" class="w-24 h-24 rounded-full mx-auto mb-4 object-cover ring-4 ring-white shadow-sm">`
                        : `<div class="w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-4 bg-emerald-500 ring-4 ring-white shadow-sm"><span class="text-white text-3xl font-semibold">${escapeHtml(userName.charAt(0))}</span></div>`}
                    <h4 class="text-[18px] font-semibold text-slate-800 tracking-tight break-words">${escapeHtml(userName)}
                    </h4>
                    <p class="text-[13px] text-slate-400 mt-0.5 break-all">${escapeHtml(user.email)}</p>

                    <div class="mt-3 flex flex-wrap items-center justify-center gap-2">
                        <span class="inline-flex items-center px-3 py-1 bg-emerald-50 text-emerald-700 border border-emerald-100 rounded-full text-[12px] font-medium">
                            ${user.role ? escapeHtml(user.role.name) : 'Роль не назначена'}
                        </span>
                        @if(auth()->user()->isLeader())
                        <button onclick="openRoleEditModal(${user.id})" class="${BTN_SECONDARY} !rounded-full !px-3 !py-1">
                            <i class="fas fa-edit text-[10px] opacity-70"></i>
                            <span>Изменить</span>
                        </button>
                        @endif
                    </div>
                </div>

                <div class="mt-6 pt-5 border-t border-slate-100 space-y-5">
                    <!-- Отделы -->
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label class="text-[13px] font-medium text-slate-600">Отделы</label>
                            @if(auth()->user()->isLeader())
                            <button id="editDepartmentsBtn" type="button" class="${BTN_SECONDARY} !px-2.5 !py-1">
                                <i class="fas fa-edit text-[10px] opacity-70"></i>
                                <span>Изменить</span>
                            </button>
                            @endif
                        </div>
                        <div id="departmentsList" class="flex flex-wrap gap-2">
                            ${user.departments && user.departments.length > 0
                                ? user.departments.map(dept => `<span class="px-2.5 py-1 bg-white border border-slate-200 text-slate-600 rounded-lg text-[11px] font-medium">${escapeHtml(dept.name)}</span>`).join('')
                                : '<span class="text-slate-400 text-[13px]">Не назначен</span>'}
                        </div>
                        <div id="departmentsEditForm" class="hidden mt-3">
                            <select id="departmentsSelect" multiple size="5" class="w-full ${INPUT}"></select>
                            <p class="text-[11px] text-slate-400 mt-1.5">Удерживайте Ctrl (⌘), чтобы выбрать несколько</p>
                            <div class="flex gap-2 mt-3">
                                <button id="saveDepartmentsBtn" type="button" class="${BTN_PRIMARY}"><span>Сохранить</span></button>
                                <button id="cancelDepartmentsBtn" type="button" class="${BTN_OUTLINE}">Отмена</button>
                            </div>
                        </div>
                    </div>

                    <!-- Даты -->
                    <div>
                        <label class="block text-[13px] font-medium text-slate-600 mb-0.5">Зарегистрирован</label>
                        <p class="text-sm text-slate-800">${new Date(user.created_at).toLocaleDateString('ru-RU')}</p>
                    </div>
                    ${user.last_login_at ? `
                    <div>
                        <label class="block text-[13px] font-medium text-slate-600 mb-0.5">Последний вход</label>
                        <p class="text-sm text-slate-800">${new Date(user.last_login_at).toLocaleString('ru-RU')}</p>
                    </div>` : ''}
                </div>
            </div>
        </div>

        <!-- ═════ Правая колонка: вкладки ═════ -->
        <div class="min-[800px]:col-span-2 min-w-0">
            <div class="border-b border-slate-100 mb-5">
                <nav class="flex space-x-6" aria-label="Tabs">
                    <button type="button" class="${TAB_BASE} ${TAB_ON}" data-tab="tasks">
                        <i class="fas fa-list-check mr-1.5 opacity-70"></i>Задачи
                    </button>
                    <button type="button" class="${TAB_BASE} ${TAB_OFF}" data-tab="visits">
                        <i class="fas fa-clock mr-1.5 opacity-70"></i>Посещения
                    </button>
                </nav>
            </div>

            <!-- Вкладка: Задачи -->
            <div id="tab-tasks" class="tab-content space-y-6">
                <div>
                    <div class="mb-4">
                        <h4 class="text-[13px] font-medium text-slate-700">Статистика выполнения задач</h4>
                        <p class="text-[11px] text-slate-400 mt-0.5">Выберите период для отображения</p>
                    </div>

                    <div class="flex flex-wrap gap-2 mb-5">
                        <button type="button" class="period-filter-btn ${pill(true)}"  data-period="week">Неделя</button>
                        <button type="button" class="period-filter-btn ${pill(false)}" data-period="month">Месяц</button>
                        <button type="button" class="period-filter-btn ${pill(false)}" data-period="year">Год</button>
                        <button type="button" class="period-filter-btn ${pill(false)}" data-period="all">Все время</button>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-4">
                        ${statCard(stats.total_tasks, 'Всего задач', 'text-blue-600')}
                        ${statCard(stats.completed_tasks, 'Выполнено', 'text-emerald-600')}
                        ${statCard(`${data.completion_rate}%`, 'Средний % выполнения', rateColor)}
                        ${statCard(stats.overdue_tasks, 'Просрочено', stats.overdue_tasks > 0 ? 'text-rose-600' : 'text-emerald-600')}
                    </div>

                    <div class="bg-slate-50/50 border border-slate-100 rounded-xl p-4">
                        <div class="flex justify-between items-center mb-2.5">
                            <span class="text-[13px] font-medium text-slate-600">Средний процент выполнения</span>
                            <span class="text-[13px] font-semibold ${rateColor}">${data.completion_rate}%</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                            <div class="h-2.5 rounded-full transition-all duration-500 ${rateBg}" style="width: ${Math.min(data.completion_rate, 100)}%"></div>
                        </div>
                        <div class="flex justify-between text-[11px] text-slate-400 mt-1.5"><span>0%</span><span>50%</span><span>100%</span></div>
                    </div>
                </div>

                <!-- Экспорт -->
                <div class="flex flex-wrap gap-2 max-[365px]:grid max-[365px]:grid-cols-2">
                    <a href="{{ route('team.export-table', array_merge(request()->query(), ['format' => 'excel'])) }}"
                       class="${EXPORT_BASE} bg-emerald-500 hover:bg-emerald-600 text-white focus:ring-emerald-500/20 shadow-sm hover:shadow-md">
                        <i class="fas fa-file-excel text-[12px]"></i><span>Excel</span>
                    </a>
                    <a href="/team/user/${user.id}/export?type=pdf&period=all"
                       class="${EXPORT_BASE} bg-rose-500 hover:bg-rose-600 text-white focus:ring-rose-500/20 shadow-sm hover:shadow-md">
                        <i class="fas fa-file-pdf text-[12px]"></i><span>PDF</span>
                    </a>
                    <a href="/team/user/${user.id}/print" target="_blank"
                       class="${EXPORT_BASE} text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 hover:border-slate-300 focus:ring-slate-200/60">
                        <i class="fas fa-print text-[12px]"></i><span>Печать</span>
                    </a>
                </div>

                <!-- Список задач -->
                <div class="pt-5 border-t border-slate-100">
                    <h4 class="text-[13px] font-medium text-slate-700 mb-3">Задачи</h4>
                    <div id="userTasksList">${loader('Загрузка задач...', 'py-4')}</div>
                </div>
            </div>

            <!-- Вкладка: Посещения -->
            <div id="tab-visits" class="tab-content hidden">
                <div class="mb-5">
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" class="visit-period-btn ${pill(true)}"  data-period="today">Сегодня</button>
                        <button type="button" class="visit-period-btn ${pill(false)}" data-period="yesterday">Вчера</button>
                        <button type="button" class="visit-period-btn ${pill(false)}" data-period="week">Неделя</button>
                        <button type="button" class="visit-period-btn ${pill(false)}" data-period="month">Месяц</button>
                        <button type="button" class="visit-period-btn ${pill(false)}" data-period="custom" id="customPeriodBtn">Выбрать период</button>
                        <a href="#" class="export-visits-btn ${BTN_SECONDARY} ml-auto max-[500px]:ml-0">
                            <i class="fas fa-download opacity-70"></i><span>CSV</span>
                        </a>
                    </div>

                    <div id="customDateRange" class="hidden mt-3 flex flex-wrap items-center gap-2 max-[500px]:flex-col max-[500px]:items-stretch">
                        <input type="date" id="startDate" class="${INPUT} text-slate-700 cursor-pointer">
                        <input type="date" id="endDate" class="${INPUT} text-slate-700 cursor-pointer">
                        <button type="button" id="applyCustomRange" class="${BTN_PRIMARY}"><span>Применить</span></button>
                    </div>
                </div>

                <div id="visitStatsContent">${loader('Загрузка статистики...')}</div>
            </div>
        </div>
    </div>`;

                // ───────── Вкладки ─────────
                modalContent.querySelectorAll('.tab-btn').forEach(btn => {
                    btn.addEventListener('click', function () {
                        const tab = this.dataset.tab;

                        modalContent.querySelectorAll('.tab-btn').forEach(b => {
                            b.classList.remove(...TAB_ON.split(' '), ...TAB_OFF.split(' '));
                            b.classList.add(...(b === this ? TAB_ON : TAB_OFF).split(' '));
                        });

                        modalContent.querySelectorAll('.tab-content').forEach(content => {
                            content.classList.add('hidden');
                        });
                        modalContent.querySelector(`#tab-${tab}`).classList.remove('hidden');

                        if (tab === 'visits') {
                            loadVisitStats(user.id, 'today');
                        }
                    });
                });

                // Загружаем задачи
                loadUserTasks(user.id);

                // ───────── Статистика посещений ─────────
                function loadVisitStats(userId, period, startDate = null, endDate = null) {
                    const container = document.getElementById('visitStatsContent');
                    if (!container) return;

                    container.innerHTML = loader('Загрузка статистики...');

                    let url = `/team/user/${userId}/detailed-stats?period=${period}`;
                    if (startDate && endDate) {
                        url += `&start_date=${startDate}&end_date=${endDate}`;
                    }

                    fetch(url)
                        .then(res => res.json())
                        .then(result => {
                            if (result.success) {
                                renderVisitStats(result, period);
                            } else {
                                container.innerHTML = `<div class="text-center py-8 text-[13px] text-rose-600">${escapeHtml(result.error || 'Ошибка загрузки')}</div>`;
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            container.innerHTML = `<div class="text-center py-8 text-[13px] text-rose-600">Ошибка загрузки статистики</div>`;
                        });
                }

                function renderVisitStats(data, currentPeriod) {
                    const container = document.getElementById('visitStatsContent');
                    const stats = data.visit_stats;

                    container.innerHTML = `
                <div class="grid grid-cols-2 md:grid-cols-3 gap-3 mb-5">
                    ${statCard(stats.total_visits, 'Рабочих дней', 'text-blue-600')}
                    ${statCard(formatDurationTotal(stats.total_time_seconds), 'Общее время работы', 'text-purple-600')}
                    ${statCard(formatDurationTotal(stats.average_time_per_visit), 'Среднее в день', 'text-orange-600')}
                </div>

                <div class="border border-slate-100 rounded-xl overflow-hidden">
                    <div class="px-4 py-3 bg-slate-50/50 border-b border-slate-100">
                        <h5 class="text-[13px] font-medium text-slate-700">Время работы по дням</h5>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="border-b border-slate-100 text-left text-[12px] text-slate-400">
                                    <th class="font-medium px-4 py-2.5">Дата</th>
                                    <th class="font-medium px-4 py-2.5">Время работы</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                ${stats.daily_stats.map(day => `
                                    <tr class="hover:bg-slate-50/50 transition-colors duration-200">
                                        <td class="px-4 py-2.5 text-slate-700">${escapeHtml(String(day.date))}</td>
                                        <td class="px-4 py-2.5 font-medium ${day.seconds > 0 ? 'text-emerald-600' : 'text-slate-400'}">${escapeHtml(String(day.time))}</td>
                                    </tr>
                                `).join('')}
                                ${stats.daily_stats.length === 0 ? `
                                    <tr>
                                        <td colspan="2" class="text-center py-8">
                                            <i class="fas fa-calendar-xmark text-2xl text-slate-300 mb-2"></i>
                                            <p class="text-[13px] text-slate-400">Нет данных за выбранный период</p>
                                        </td>
                                    </tr>
                                ` : ''}
                            </tbody>
                        </table>
                    </div>
                </div>
            `;

                    // Обновляем ссылку на экспорт
                    const exportBtn = modalContent.querySelector('.export-visits-btn');
                    if (exportBtn) {
                        exportBtn.href = `/team/user/${user.id}/export-stats?period=${currentPeriod}`;
                    }
                }

                function formatDurationTotal(seconds) {
                    if (!seconds) return '0 мин.';
                    const hours = Math.floor(seconds / 3600);
                    const minutes = Math.floor((seconds % 3600) / 60);
                    if (hours > 0) {
                        return `${hours} ч. ${minutes} мин.`;
                    }
                    return `${minutes} мин.`;
                }

                // ───────── Кнопки периода посещений ─────────
                const customDateRange = document.getElementById('customDateRange');

                modalContent.querySelectorAll('.visit-period-btn').forEach(btn => {
                    btn.addEventListener('click', function () {
                        const period = this.dataset.period;
                        setPillActive('.visit-period-btn', this);

                        if (period === 'custom') {
                            customDateRange.classList.remove('hidden');
                        } else {
                            customDateRange.classList.add('hidden');
                            loadVisitStats(user.id, period);
                        }
                    });
                });

                const applyCustomRange = document.getElementById('applyCustomRange');
                if (applyCustomRange) {
                    applyCustomRange.addEventListener('click', function () {
                        const startDate = document.getElementById('startDate').value;
                        const endDate = document.getElementById('endDate').value;
                        if (startDate && endDate) {
                            loadVisitStats(user.id, 'custom', startDate, endDate);
                        } else {
                            showNotification('Выберите обе даты', 'error');
                        }
                    });
                }

                // ───────── Кнопки периода задач ─────────
                modalContent.querySelectorAll('.period-filter-btn').forEach(btn => {
                    btn.addEventListener('click', function () {
                        setPillActive('.period-filter-btn', this);
                        loadUserTasks(user.id, this.dataset.period);
                    });
                });

                // ───────── Редактирование отделов ─────────
                const editBtn = document.getElementById('editDepartmentsBtn');
                const departmentsList = document.getElementById('departmentsList');
                const editForm = document.getElementById('departmentsEditForm');
                const departmentsSelect = document.getElementById('departmentsSelect');
                const saveBtn = document.getElementById('saveDepartmentsBtn');
                const cancelBtn = document.getElementById('cancelDepartmentsBtn');

                if (editBtn) {
                    fetch('/team/departments/list')
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                departmentsSelect.innerHTML = data.departments.map(dept =>
                                    `<option value="${dept.id}" ${user.departments && user.departments.some(ud => ud.id === dept.id) ? 'selected' : ''}>${escapeHtml(dept.name)}</option>`
                                ).join('');
                            }
                        });

                    editBtn.addEventListener('click', () => {
                        departmentsList.classList.add('hidden');
                        editForm.classList.remove('hidden');
                    });

                    saveBtn?.addEventListener('click', () => {
                        const selectedIds = Array.from(departmentsSelect.selectedOptions).map(opt => opt.value);
                        fetch(`/team/user/${user.id}/departments`, {
                            method: 'PUT',
                            headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': getCsrfToken()},
                            body: JSON.stringify({department_ids: selectedIds})
                        }).then(res => res.json()).then(data => {
                            if (data.success) {
                                showNotification('Отделы обновлены', 'success');
                                loadUserDetails(user.id);
                            } else {
                                showNotification(data.error || 'Ошибка при обновлении', 'error');
                            }
                        });
                    });

                    cancelBtn?.addEventListener('click', () => {
                        departmentsList.classList.remove('hidden');
                        editForm.classList.add('hidden');
                    });
                }
            }

            function loadUserTasks(userId, period = 'month') {
                const tasksList = document.getElementById('userTasksList');
                if (!tasksList) return;
                tasksList.innerHTML = `<div class="flex justify-center items-center py-4">
            <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600"></div>
            <span class="ml-2 text-gray-600">Загрузка задач...</span>
        </div>`;

                fetch(`/team/user/${userId}/tasks?period=${period}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            let tasksHtml = '';
                            if (data.period_completion_rate !== undefined) {
                                tasksHtml += `<div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                            <div class="flex justify-between items-center">
                                <span class="font-medium text-blue-800">Статистика за период:</span>
                                <span class="font-bold ${getCompletionRateColor(data.period_completion_rate)}">${data.period_completion_rate}% выполнения</span>
                            </div>
                        </div>`;
                            }
                            if (data.tasks.length === 0) {
                                tasksHtml += '<p class="text-gray-500 text-center py-4">Задачи не найдены</p>';
                            } else {
                                tasksHtml += '<div class="space-y-3 max-h-96 overflow-y-auto">';
                                data.tasks.forEach(task => {
                                    const statusColors = {
                                        'выполнена': 'bg-green-100 text-green-800',
                                        'в работе': 'bg-blue-100 text-blue-800',
                                        'просрочена': 'bg-red-100 text-red-800',
                                        'не назначена': 'bg-gray-100 text-gray-800'
                                    };
                                    tasksHtml += `<div class="bg-white border border-gray-200 rounded-lg p-4">
                                <div class="flex justify-between items-start mb-2">
                                    <h5 class="font-semibold text-gray-900">${escapeHtml(task.name)}</h5>
                                    <span class="px-2 py-1 ${statusColors[task.status] || 'bg-gray-100'} rounded-full text-xs">${task.status}</span>
                                </div>

                                <div class="flex justify-between text-xs text-gray-500">
                                    <span>Создана: ${new Date(task.created_at).toLocaleDateString('ru-RU')}</span>
                                    ${task.deadline ? `<span>Дедлайн: ${new Date(task.deadline).toLocaleDateString('ru-RU')}</span>` : ''}
                                </div>
                            </div>`;
                                });
                                tasksHtml += '</div>';
                            }
                            tasksList.innerHTML = tasksHtml;
                        } else {
                            throw new Error(data.error || 'Unknown error');
                        }
                    })
                    .catch(error => {
                        console.error('Error loading tasks:', error);
                        if (tasksList) tasksList.innerHTML = `<div class="text-center py-4">
                    <p class="text-red-600">Ошибка загрузки задач</p>
                    <p class="text-gray-600 text-sm mt-1">${error.message}</p>
                </div>`;
                    });
            }

            // ============================================
            // ФИЛЬТРАЦИЯ
            // ============================================
            const applyFiltersBtn = document.getElementById('applyFilters');
            const resetFiltersBtn = document.getElementById('resetFilters');

            function applyFilters() {
                let url = new URL(window.location.href);
                const search = document.getElementById('searchInput')?.value;
                const department = document.getElementById('departmentFilter')?.value;
                const role = document.getElementById('roleFilter')?.value;
                const status = document.getElementById('statusFilter')?.value;
                const dateFrom = document.getElementById('dateFrom')?.value;
                const dateTo = document.getElementById('dateTo')?.value;
                const completionMin = document.getElementById('completionMin')?.value;
                const completionMax = document.getElementById('completionMax')?.value;

                if (search) url.searchParams.set('search', search); else url.searchParams.delete('search');
                if (department) url.searchParams.set('department', department); else url.searchParams.delete('department');
                if (role) url.searchParams.set('role', role); else url.searchParams.delete('role');
                if (status) url.searchParams.set('status', status); else url.searchParams.delete('status');
                if (dateFrom) url.searchParams.set('date_from', dateFrom); else url.searchParams.delete('date_from');
                if (dateTo) url.searchParams.set('date_to', dateTo); else url.searchParams.delete('date_to');
                if (completionMin) url.searchParams.set('completion_min', completionMin); else url.searchParams.delete('completion_min');
                if (completionMax) url.searchParams.set('completion_max', completionMax); else url.searchParams.delete('completion_max');
                url.searchParams.delete('page');
                window.location.href = url.toString();
            }

            function resetFilters() {
                const inputs = ['searchInput', 'departmentFilter', 'roleFilter', 'statusFilter', 'dateFrom', 'dateTo', 'completionMin', 'completionMax'];
                inputs.forEach(id => {
                    const el = document.getElementById(id);
                    if (el) el.value = '';
                });
                window.location.href = window.location.pathname;
            }

            applyFiltersBtn?.addEventListener('click', applyFilters);
            resetFiltersBtn?.addEventListener('click', resetFilters);

            let searchTimeoutFilter;
            document.getElementById('searchInput')?.addEventListener('input', function () {
                clearTimeout(searchTimeoutFilter);
                searchTimeoutFilter = setTimeout(applyFilters, 800);
            });

            // ============================================
            // ДЕЛАЕМ ФУНКЦИИ ГЛОБАЛЬНЫМИ
            // ============================================
            window.loadUserDetails = loadUserDetails;
            window.renderUserModal = renderUserModal;
            window.loadUserTasks = loadUserTasks;
            window.saveUserRole = saveUserRole;

            console.log('DOMContentLoaded completed successfully');
        });

        // Логика приглашений (оставляем как было)
        const inviteModal = document.getElementById('inviteModal');
        const closeInviteModal = document.getElementById('closeInviteModal');
        const cancelInvite = document.getElementById('cancelInvite');
        const inviteForm = document.getElementById('inviteForm');
        const userSearch = document.getElementById('userSearch');
        const searchResults = document.getElementById('searchResults');
        const selectedUsersElement = document.getElementById('selectedUsers');
        const submitInvite = document.getElementById('submitInvite');

        function selectUser(email, name) {
            if (selectedUsersData.has(email)) return;
            selectedUsersData.set(email, {email: email, name: name});
            updateSelectedUsers();
            if (userSearch) userSearch.value = '';
            hideSearchResults();
            updateSubmitButton();
        }

        window.selectUser = selectUser;
        window.removeSelectedUser = function (email) {
            selectedUsersData.delete(email);
            updateSelectedUsers();
            updateSubmitButton();
        };

        function updateSelectedUsers() {
            if (!selectedUsersElement) return;
            if (selectedUsersData.size === 0) {
                selectedUsersElement.innerHTML = '<div class="text-gray-500 text-sm italic">Пользователи не выбраны</div>';
                return;
            }
            let html = '<div class="text-sm font-medium text-gray-700 mb-2">Выбранные пользователи:</div>';
            selectedUsersData.forEach((user) => {
                const displayName = user.name || user.email.split('@')[0];
                const safeEmail = escapeHtml(user.email);
                const safeName = escapeHtml(displayName);
                html += `<div class="flex items-center justify-between bg-blue-50 border border-blue-200 rounded-lg px-3 py-2 mb-2">
                            <div class="flex-1 min-w-0">
                                <div class="font-medium text-blue-900 truncate">${safeName}</div>
                                <div class="text-sm text-blue-600 truncate">${safeEmail}</div>
                            </div>
                            <button type="button" onclick="removeSelectedUser('${safeEmail.replace(/'/g, "\\'")}')" class="flex-shrink-0 text-red-500 hover:text-red-700 ml-2">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>`;
            });
            selectedUsersElement.innerHTML = html;
        }

        function updateSubmitButton() {
            if (submitInvite) {
                submitInvite.disabled = selectedUsersData.size === 0;
            }
        }

        function displaySearchResults(users) {
            if (!searchResults) return;
            if (users.length === 0) {
                searchResults.innerHTML = `<div class="p-4 text-center text-gray-500"><i class="fas fa-search mb-2"></i><p>Пользователи не найдены</p></div>`;
                searchResults.classList.remove('hidden');
                return;
            }
            let html = '';
            users.forEach(user => {
                const isDisabled = user.status !== 'can_invite';
                const statusText = user.status === 'already_member' ? 'Уже в организации' : user.status === 'already_invited' ? 'Уже приглашен' : '';
                const safeEmail = escapeHtml(user.email);
                const safeName = escapeHtml(user.name);
                html += `<div class="p-3 border-b border-gray-100 last:border-b-0 hover:bg-gray-50 ${isDisabled ? 'opacity-60' : 'cursor-pointer'}" onclick="${isDisabled ? '' : `selectUser('${safeEmail.replace(/'/g, "\\'")}', '${safeName.replace(/'/g, "\\'")}')`}">
                            <div class="flex justify-between items-center">
                                <div><div class="font-medium text-gray-900">${safeName}</div><div class="text-sm text-gray-600">${safeEmail}</div></div>
                                <div class="flex items-center space-x-2">${statusText ? `<span class="text-xs px-2 py-1 rounded-full ${user.status === 'already_member' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'}">${statusText}</span>` : ''}${!isDisabled ? `<i class="fas fa-plus text-green-500"></i>` : ''}</div>
                            </div>
                        </div>`;
            });
            searchResults.innerHTML = html;
            searchResults.classList.remove('hidden');
        }

        function hideSearchResults() {
            if (searchResults) searchResults.classList.add('hidden');
        }

        function searchUsers(searchTerm) {
            const url = new URL('/team/invitations/search', window.location.origin);
            url.searchParams.append('search', searchTerm);
            fetch(url.toString(), {
                method: 'GET',
                headers: {'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json'}
            }).then(response => response.json()).then(data => {
                if (data.success) displaySearchResults(data.users);
                else hideSearchResults();
            }).catch(error => {
                console.error('Search error:', error);
                hideSearchResults();
            });
        }

        if (inviteModal && closeInviteModal && cancelInvite && inviteForm && userSearch) {
            const inviteUserBtn = document.getElementById('inviteUserBtn');
            if (inviteUserBtn) {
                inviteUserBtn.addEventListener('click', function () {
                    inviteModal.classList.remove('hidden');
                    if (userSearch) userSearch.focus();
                    resetForm();
                });
            }
            closeInviteModal.addEventListener('click', function () {
                inviteModal.classList.add('hidden');
                resetForm();
            });
            cancelInvite.addEventListener('click', function () {
                inviteModal.classList.add('hidden');
                resetForm();
            });
            userSearch.addEventListener('input', function (e) {
                const searchTerm = e.target.value.trim();
                clearTimeout(searchTimeout);
                if (searchTerm.length < 2) {
                    hideSearchResults();
                    return;
                }
                searchTimeout = setTimeout(() => searchUsers(searchTerm), 300);
            });
            document.addEventListener('click', function (e) {
                if (searchResults && !searchResults.contains(e.target) && e.target !== userSearch) hideSearchResults();
            });
            inviteForm.addEventListener('submit', function (e) {
                e.preventDefault();
                if (selectedUsersData.size === 0) {
                    showNotification('Выберите хотя бы одного пользователя','error');
                    return;
                }
                const formData = new FormData();
                const emailsArray = Array.from(selectedUsersData.keys());
                formData.append('emails', emailsArray.join(','));
                const roleId = document.getElementById('inviteRole')?.value;
                const departmentId = document.getElementById('inviteDepartment')?.value;
                if (roleId) formData.append('role_id', roleId);
                if (departmentId) formData.append('department_id', departmentId);
                const csrfToken = getCsrfToken();
                if (csrfToken) formData.append('_token', csrfToken);
                const originalText = submitInvite.innerHTML;
                submitInvite.innerHTML = `<div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white mr-2"></div><span>Отправка...</span>`;
                submitInvite.disabled = true;
                fetch('/team/invite', {
                    method: 'POST',
                    headers: {'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json'},
                    body: formData
                }).then(response => response.json()).then(data => {
                    if (data.success) {
                        showNotification(data.message || 'Приглашения отправлены!','success');
                        if (data.warning) showNotification(data.warning,'warning');
                        if (data.info) showNotification(data.info,'info');
                        setTimeout(() => {
                            inviteModal.classList.add('hidden');
                            resetForm();
                        }, 1000);
                    } else {
                        showNotification(data.error || 'Произошла ошибка при отправке приглашений','error');
                    }
                }).catch(error => {
                    console.error('Error:', error);
                    showNotification('Произошла ошибка при отправке приглашений','error');
                }).finally(() => {
                    submitInvite.innerHTML = originalText;
                    submitInvite.disabled = selectedUsersData.size === 0;
                });
            });
        }

        function resetForm() {
            selectedUsersData.clear();
            if (userSearch) userSearch.value = '';
            if (selectedUsersElement) selectedUsersElement.innerHTML = '';
            hideSearchResults();
            const roleSelect = document.getElementById('inviteRole');
            const deptSelect = document.getElementById('inviteDepartment');
            if (roleSelect) roleSelect.value = '';
            if (deptSelect) deptSelect.value = '';
            updateSubmitButton();
        }

        // Функция сохранения роли
        function saveUserRole(userId) {
            const select = document.getElementById('roleSelect');
            if (!select) {
                showNotification('Ошибка: форма не найдена','error');
                return;
            }

            const roleId = select.value;
            const saveBtn = document.getElementById('saveRoleBtn');
            const originalText = saveBtn ? saveBtn.innerHTML : '';

            if (saveBtn) {
                saveBtn.disabled = true;
                saveBtn.innerHTML = `
            <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white"></div>
            <span>Сохранение...</span>
        `;
            }

            fetch(`/team/user/${userId}/role`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({role_id: roleId || null})
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        showNotification('Роль успешно обновлена','success');
                        closeRoleEditModal();

                        // Обновляем данные в модальном окне пользователя, если оно открыто
                        const userModal = document.getElementById('userModal');
                        if (userModal && !userModal.classList.contains('hidden')) {
                            // Находим ID пользователя из текущего модального окна
                            const userIdElement = document.querySelector('[data-user-id]');
                            if (userIdElement) {
                                const currentUserId = userIdElement.dataset.userId;
                                if (currentUserId) {
                                    loadUserDetails(currentUserId);
                                }
                            }
                        } else {
                            // Обновляем таблицу через перезагрузку страницы
                            setTimeout(() => {
                                location.reload();
                            }, 1500);
                        }
                    } else {
                        showNotification(data.error || 'Ошибка при обновлении роли','error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Ошибка при обновлении роли','error');
                })
                .finally(() => {
                    if (saveBtn) {
                        saveBtn.disabled = false;
                        saveBtn.innerHTML = originalText;
                    }
                });
        }

        function updateRoleDisplay(userId, roleName) {
            // Обновляем в таблице
            document.querySelectorAll(`.user-row[data-user-id="${userId}"]`).forEach(row => {
                const roleCell = row.querySelector('td:nth-child(2)');
                if (roleCell) {
                    if (roleName) {
                        roleCell.innerHTML = `
                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">
                        ${escapeHtml(roleName)}
                    </span>
                `;
                    } else {
                        roleCell.innerHTML = `<span class="text-gray-400 text-xs">Не назначена</span>`;
                    }
                }
            });

            // Обновляем в мобильных карточках
            document.querySelectorAll(`.user-row[data-user-id="${userId}"] .grid-cols-2`).forEach(card => {
                const roleDiv = card.querySelector('div:first-child');
                if (roleDiv) {
                    const roleSpan = roleDiv.querySelector('span');
                    if (roleSpan) {
                        if (roleName) {
                            roleSpan.className = 'px-2 py-1 bg-blue-50 text-blue-700 rounded-full text-xs';
                            roleSpan.textContent = roleName;
                        } else {
                            roleSpan.className = 'text-gray-400 text-xs';
                            roleSpan.textContent = 'Не назначена';
                        }
                    }
                }
            });
        }

    </script>

    <style>
        #filtersSection {
            transition: max-height 0.3s ease-in-out, opacity 0.3s ease-in-out;
            max-height: 0;
            opacity: 0;
        }

        .truncate {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .min-w-0 {
            min-width: 0;
        }

        @media (max-width: 768px) {
            #userModal > div, #inviteModal > div {
                width: 100%;
                max-height: 90vh;
            }

            .overflow-y-auto {
                -webkit-overflow-scrolling: touch;
            }
        }
    </style>
@endpush
