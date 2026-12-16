@php
    $backgroundEnabled = auth()->check() && auth()->user()->background_enabled;
    $backgroundImage = auth()->check() ? auth()->user()->background_image : null;
    $company = auth()->check() ? auth()->user()->company : null;

@endphp


    @if($backgroundEnabled && $backgroundImage)
        <div class="top-menu bg-transparent/10">
    @else
        <div class="top-menu" style="background: linear-gradient(to right, #1a1f2e 0%, #161b28 100%);">
    @endif
    <div class="top-menu__inner">
        <nav class="top-menu__navigation">
            <ul>
                <li>
                    <a href="{{route('allTeamTasks')}}" class="top-menu__link text-white">
                        <span class="font-medium text-[16px]">
                            Задачи
                        </span>
                    </a>
                </li>
                <li><a href="{{route('analytics.index')}}" class="top-menu__link text-white">
                        <span class="font-medium text-[16px]">
                            Аналитика
                        </span>
                    </a>
                </li>

                <li><a href="{{route('events.index')}}" class="top-menu__link text-white">
                        <span class="font-medium text-[16px]">
                            Календарь
                        </span>
                    </a>
                </li>
                <li>
                    <a href="{{route('reports.index')}}" class="top-menu__link text-white">
                        <span class="font-medium text-[16px]">
                            Отчеты
                        </span>
                    </a>
                </li>
                <li><a href="{{route('activity.index')}}" class="top-menu__link text-white">
                        <span class="font-medium text-[16px]">
                            Лента
                        </span>
                    </a>
                </li>
            </ul>
        </nav>
        <div class="top-menu__right">
            @if(isset($company))
                <div>
                    @if($company->license_type !== 'premium')
                        <button onclick="openUpgradeModal()"
                                class="bg-gradient-to-r from-yellow-500 to-yellow-600 hover:from-yellow-600
                            hover:to-yellow-700 text-white font-bold py-2 px-2  rounded-lg shadow-lg transition
                            duration-300 transform hover:scale-105 flex items-center text-sm md:text-base">
                            <i class="fas fa-crown"></i>
                            <span>Улучшить подписку</span>
                        </button>
                    @else
                        <span
                            class="bg-gradient-to-r from-purple-500 to-pink-500 text-white font-bold py-2 px-2
                                gap-2 rounded-lg shadow-lg inline-flex items-center  text-sm md:text-base">
                        <i class="fas fa-check-circle"></i>
                        <span>Премиум</span>
                        <i class="fas fa-star"></i>
                    </span>
                    @endif
                </div>
            @endif
                <a href="/profile" class="w-10 h-10 rounded-lg overflow-hidden bg-gradient-to-br from-primary-500 to-primary-700 flex items-center justify-center text-white font-bold shadow-lg">
                    @if(auth()->user()->avatar)
                        <img class="w-full h-full object-cover"
                            src="{{ Auth::user()->avatar_url }}"
                            alt="{{ Auth()->user()->name }}">
                    @else
                        <span>
                        {{ collect(explode(' ', trim(auth()->user()->name)))
                            ->filter()
                            ->take(2)
                            ->map(fn($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                            ->implode('') }}
                    </span>
                    @endif
                </a>
        </div>
    </div>
</div>

@once
<style>
    .main-container.sidebar-mode-collapsed {
        .top-menu {
            padding-left: calc(3rem + 4.5rem);
        }
    }
    .top-menu {
        transition: padding 0.4s ease;
         padding-left: calc(3rem + 256px);

        width: 100%;
        height: 60px;
    }
    .top-menu__inner {
        height: 100%;
        display: flex;
        align-items: center;
        padding-right: 1.0rem;
    }
    .top-menu__right {
        display: flex;
        align-items: center;
        gap: 0.5rem;
            margin-left: auto;
    }
    .top-menu__navigation {
        ul {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }
    }
    @media (max-width: 1020px) {
        .top-menu__navigation {
            display: none;
        }
    }
    @media (max-width: 768px) {
        .top-menu {
            padding-left: 1.5rem;
            margin-bottom: 3%0px;
        }
    }
    @media (max-width: 500px) {
        .top-menu {
            display: none !important;
        }
    }
</style>
<script>
     function userProfileModal() {
        currentModalType = 'user';
        document.getElementById('userProfileModal').classList.remove('hidden');
    }
       function closeUserProfileModal() {
        document.getElementById('userProfileModal').classList.add('hidden');
        document.getElementById('userForm').reset();
    }


</script>

@endonce
