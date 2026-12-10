@extends('layouts.main')

@section('content')

    <!-- ===== HERO ===== -->
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 -z-10" style="background: radial-gradient(ellipse at 30% 20%, rgba(16, 185, 129, 0.06) 0%, transparent 60%), radial-gradient(ellipse at 70% 80%, rgba(16, 185, 129, 0.04) 0%, transparent 50%);"></div>
        <div class="container-wide pt-16 pb-12 lg:pt-24 lg:pb-16">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    <div class="inline-flex items-center gap-2 bg-[#ecfdf5] text-[#10b981] text-xs font-semibold px-4 py-1.5 rounded-full border border-[#a7f3d0]/60 mb-6">
                        <span class="w-2 h-2 rounded-full" style="background: #10b981;"></span>
                        Выведите свой менеджмент на новый уровень
                    </div>
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-gray-900 leading-[1.1]">
                        Современная система управления
                        <span class="gradient-text-primary">командами</span> и
                        <span class="gradient-text-primary">задачами</span>
                    </h1>
                    <p class="mt-6 text-lg text-gray-500 max-w-lg leading-relaxed">
                        Agile-доски, корпоративный чат, аналитика и хранилище — всё в одном месте.
                        Безопасное коробочное решение для больших проектов и бесплатная версия для начинающих.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-4">
                        <a href="#" class="btn-primary text-white px-8 py-3.5 rounded-xl font-semibold shadow-lg shadow-[#10b981]/25 flex items-center gap-2">
                            <i data-lucide="rocket" class="w-5 h-5"></i>
                            Начать бесплатно
                        </a>
                        <a href="#" class="btn-outline text-gray-600 px-8 py-3.5 rounded-xl font-semibold flex items-center gap-2">
                            <i data-lucide="play-circle" class="w-5 h-5"></i>
                            Смотреть демо
                        </a>
                    </div>

                </div>
                <div class="relative">
                    <div class="rounded-2xl p-3 bg-white border border-gray-200/80 shadow-xl shadow-gray-200/50">
                        <!-- <div class="image-placeholder" style="min-height: 360px;"> -->
                            <!-- <div class="placeholder-content">
                                <i data-lucide="layout-dashboard"></i>
                                <span>Скриншот вашей доски проектов</span>
                            </div> -->
                            <video class="w-full h-full object-cover rounded-xl" height="auto" playsinline loop autoplay muted>
                            <source src="/FIRSTVIDEO2.1.mp4" type="video/mp4">
                            </video>
                        <!-- </div> -->
                    </div>
                    <div class="absolute -top-4 -right-4 w-24 h-24 rounded-full blur-3xl opacity-30 -z-10" style="background: #10b981;"></div>
                    <div class="absolute -bottom-8 -left-8 w-32 h-32 rounded-full blur-3xl opacity-20 -z-10" style="background: #10b981;"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== КЛИЕНТЫ (Бегущая строка) ===== -->
<section class="border-y border-gray-100 bg-gradient-to-b from-gray-50/50 to-white overflow-hidden">
    <div class="container-wide py-12">
        <p class="text-center text-xs font-semibold text-gray-400 uppercase tracking-widest mb-8">
            Нам доверяют
        </p>

        <!-- Контейнер с маской затухания по краям -->
        <div class="marquee-wrapper marquee-mask relative w-full overflow-hidden py-2">
            <div class="animate-marquee gap-6">
                
                <!-- ===== ПЕРВЫЙ НАБОР КОМПАНИЙ ===== -->
                <div class="flex items-center gap-6 shrink-0">
                    <!-- ИД «Сердало» -->
                    <div class="group flex items-center gap-3 px-6 py-3.5 rounded-2xl bg-white border border-gray-100 shadow-sm hover:border-[#10b981]/30 hover:shadow-md hover:shadow-[#10b981]/5 transition-all duration-300">
                        <div class="w-8 h-8 rounded-lg bg-gray-50 group-hover:bg-[#10b981]/10 flex items-center justify-center text-gray-400 group-hover:text-[#10b981] transition-colors">
                            <i data-lucide="newspaper" class="w-4 h-4"></i>
                        </div>
                        <span class="font-bold text-gray-600 group-hover:text-gray-900 tracking-tight transition-colors whitespace-nowrap">
                            ИД «Сердало»
                        </span>
                    </div>

                    <!-- ООО «Миллениум» -->
                    <div class="group flex items-center gap-3 px-6 py-3.5 rounded-2xl bg-white border border-gray-100 shadow-sm hover:border-[#10b981]/30 hover:shadow-md hover:shadow-[#10b981]/5 transition-all duration-300">
                        <div class="w-8 h-8 rounded-lg bg-gray-50 group-hover:bg-[#10b981]/10 flex items-center justify-center text-gray-400 group-hover:text-[#10b981] transition-colors">
                            <i data-lucide="building-2" class="w-4 h-4"></i>
                        </div>
                        <span class="font-bold text-gray-600 group-hover:text-gray-900 tracking-tight transition-colors whitespace-nowrap">
                            ООО «Миллениум»
                        </span>
                    </div>

                    <!-- ООО «ИНГТЕХ» -->
                    <a href="https://ingtech.pro" target="_blank" rel="noopener noreferrer" class="group flex items-center gap-3 px-6 py-3.5 rounded-2xl bg-white border border-gray-100 shadow-sm hover:border-[#10b981]/30 hover:shadow-md hover:shadow-[#10b981]/5 transition-all duration-300">
                        <div class="w-8 h-8 rounded-lg bg-gray-50 group-hover:bg-[#10b981]/10 flex items-center justify-center text-gray-400 group-hover:text-[#10b981] transition-colors">
                            <i data-lucide="cpu" class="w-4 h-4"></i>
                        </div>
                        <span class="font-bold text-gray-600 group-hover:text-gray-900 tracking-tight transition-colors whitespace-nowrap">
                            ООО «ИНГТЕХ»
                        </span>
                    </a>

                    <!-- НТРК «Магас» -->
                    <a href="https://magas.tv" target="_blank" rel="noopener noreferrer" class="group flex items-center gap-3 px-6 py-3.5 rounded-2xl bg-white border border-gray-100 shadow-sm hover:border-[#10b981]/30 hover:shadow-md hover:shadow-[#10b981]/5 transition-all duration-300">
                        <div class="w-8 h-8 rounded-lg bg-gray-50 group-hover:bg-[#10b981]/10 flex items-center justify-center text-gray-400 group-hover:text-[#10b981] transition-colors">
                            <i data-lucide="tv" class="w-4 h-4"></i>
                        </div>
                        <div class="flex flex-col text-left">
                            <span class="font-bold text-gray-600 group-hover:text-gray-900 leading-none tracking-tight transition-colors whitespace-nowrap">
                                НТРК «Магас»
                            </span>
                            <span class="text-[11px] font-medium text-gray-400 group-hover:text-[#10b981] mt-1 transition-colors">
                                magas.tv
                            </span>
                        </div>
                    </a>
                </div>

                <!-- ===== ДУБЛИКАТ НАБОРА (для бесшовного зацикливания) ===== -->
                <div class="flex items-center gap-6 shrink-0" aria-hidden="true">
                    <!-- ИД «Сердало» -->
                    <div class="group flex items-center gap-3 px-6 py-3.5 rounded-2xl bg-white border border-gray-100 shadow-sm hover:border-[#10b981]/30 hover:shadow-md hover:shadow-[#10b981]/5 transition-all duration-300">
                        <div class="w-8 h-8 rounded-lg bg-gray-50 group-hover:bg-[#10b981]/10 flex items-center justify-center text-gray-400 group-hover:text-[#10b981] transition-colors">
                            <i data-lucide="newspaper" class="w-4 h-4"></i>
                        </div>
                        <span class="font-bold text-gray-600 group-hover:text-gray-900 tracking-tight transition-colors whitespace-nowrap">
                            ИД «Сердало»
                        </span>
                    </div>

                    <!-- ООО «Миллениум» -->
                    <div class="group flex items-center gap-3 px-6 py-3.5 rounded-2xl bg-white border border-gray-100 shadow-sm hover:border-[#10b981]/30 hover:shadow-md hover:shadow-[#10b981]/5 transition-all duration-300">
                        <div class="w-8 h-8 rounded-lg bg-gray-50 group-hover:bg-[#10b981]/10 flex items-center justify-center text-gray-400 group-hover:text-[#10b981] transition-colors">
                            <i data-lucide="building-2" class="w-4 h-4"></i>
                        </div>
                        <span class="font-bold text-gray-600 group-hover:text-gray-900 tracking-tight transition-colors whitespace-nowrap">
                            ООО «Миллениум»
                        </span>
                    </div>

                    <!-- ООО «ИНГТЕХ» -->
                    <a href="https://ingtech.pro" target="_blank" rel="noopener noreferrer" tabindex="-1" class="group flex items-center gap-3 px-6 py-3.5 rounded-2xl bg-white border border-gray-100 shadow-sm hover:border-[#10b981]/30 hover:shadow-md hover:shadow-[#10b981]/5 transition-all duration-300">
                        <div class="w-8 h-8 rounded-lg bg-gray-50 group-hover:bg-[#10b981]/10 flex items-center justify-center text-gray-400 group-hover:text-[#10b981] transition-colors">
                            <i data-lucide="cpu" class="w-4 h-4"></i>
                        </div>
                        <span class="font-bold text-gray-600 group-hover:text-gray-900 tracking-tight transition-colors whitespace-nowrap">
                            ООО «ИНГТЕХ»
                        </span>
                    </a>

                    <!-- НТРК «Магас» -->
                    <a href="https://magas.tv" target="_blank" rel="noopener noreferrer" tabindex="-1" class="group flex items-center gap-3 px-6 py-3.5 rounded-2xl bg-white border border-gray-100 shadow-sm hover:border-[#10b981]/30 hover:shadow-md hover:shadow-[#10b981]/5 transition-all duration-300">
                        <div class="w-8 h-8 rounded-lg bg-gray-50 group-hover:bg-[#10b981]/10 flex items-center justify-center text-gray-400 group-hover:text-[#10b981] transition-colors">
                            <i data-lucide="tv" class="w-4 h-4"></i>
                        </div>
                        <div class="flex flex-col text-left">
                            <span class="font-bold text-gray-600 group-hover:text-gray-900 leading-none tracking-tight transition-colors whitespace-nowrap">
                                НТРК «Магас»
                            </span>
                            <span class="text-[11px] font-medium text-gray-400 group-hover:text-[#10b981] mt-1 transition-colors">
                                magas.tv
                            </span>
                        </div>
                    </a>
                </div>

            </div>
        </div>
    </div>
</section>

    <!-- ===== БЛОК С ФИЧАМИ ===== -->
<section class="py-20 bg-white border-t border-gray-100/80">
    <div class="container-wide max-w-6xl mx-auto">
        
        <!-- Заголовок секции -->
        <div class="max-w-2xl mb-12">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#10b981]/10 text-[#059669] text-xs font-semibold mb-4">
                <span class="w-1.5 h-1.5 rounded-full bg-[#10b981]"></span>
                Возможности платформы
            </div>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 tracking-tight leading-tight">
                Всё для управления командой — <span class="text-[#10b981]">в одном окне</span>
            </h2>
            <p class="mt-4 text-base text-gray-500 leading-relaxed">
                Замените разрозненные мессенджеры, таблицы и диски единой системой, где задачи, переписка и файлы связаны между собой.
            </p>
        </div>

        <!-- Асимметричная Bento-сетка (6 карточек) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

            <!-- 1. Задачи и проекты (Широкая главная карточка на 2 колонки) -->
            <div class="lg:col-span-2 group relative overflow-hidden rounded-3xl bg-gray-50/80 hover:bg-white border border-gray-200/70 hover:border-[#10b981]/40 p-7 transition-all duration-300 hover:shadow-xl hover:shadow-gray-200/40 flex flex-col justify-between">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-6">
                    <div class="max-w-md">
                        <div class="w-11 h-11 rounded-2xl bg-[#10b981] text-white flex items-center justify-center shadow-sm shadow-[#10b981]/30 mb-5">
                            <i data-lucide="clipboard-list" class="w-5 h-5"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">Задачи и проекты</h3>
                        <p class="mt-2 text-sm text-gray-500 leading-relaxed">
                            Канбан-доски, списки, дедлайны и чек-листы. Управляйте задачами и проектами в одном месте без бесконечных созвонов и таблиц.
                        </p>
                    </div>

                    <!-- Декоративный мини-виджет задач -->
                    <div class="hidden sm:flex flex-col gap-2 bg-white p-3.5 rounded-2xl border border-gray-100 shadow-sm w-56 shrink-0 group-hover:border-[#10b981]/20 transition-colors">
                        <div class="flex items-center justify-between text-[11px] font-medium text-gray-400">
                            <span>Текущий спринт</span>
                            <span class="px-1.5 py-0.5 rounded bg-emerald-50 text-[#059669]">В работе</span>
                        </div>
                        <div class="p-2 rounded-xl bg-gray-50 border border-gray-100 text-xs font-medium text-gray-700 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-[#10b981]"></span>
                            Подготовка релиза
                        </div>
                        <div class="p-2 rounded-xl bg-gray-50 border border-gray-100 text-xs font-medium text-gray-700 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                            Проверка отчётов
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-gray-200/60 flex flex-wrap gap-2">
                    <span class="text-xs font-medium text-gray-500 bg-white px-2.5 py-1 rounded-lg border border-gray-100">Канбан и списки</span>
                    <span class="text-xs font-medium text-gray-500 bg-white px-2.5 py-1 rounded-lg border border-gray-100">Чек-листы</span>
                    <span class="text-xs font-medium text-gray-500 bg-white px-2.5 py-1 rounded-lg border border-gray-100">Контроль сроков</span>
                </div>
            </div>

            <!-- 2. Совместная работа -->
            <div class="group rounded-3xl bg-gray-50/80 hover:bg-white border border-gray-200/70 hover:border-[#10b981]/40 p-7 transition-all duration-300 hover:shadow-xl hover:shadow-gray-200/40 flex flex-col justify-between">
                <div>
                    <div class="w-11 h-11 rounded-2xl bg-white border border-gray-200/80 group-hover:bg-[#10b981] group-hover:border-[#10b981] text-gray-700 group-hover:text-white flex items-center justify-center transition-colors mb-5">
                        <i data-lucide="users" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">Совместная работа</h3>
                    <p class="mt-2 text-sm text-gray-500 leading-relaxed">
                        Работайте вместе над общими проектами: распределяйте роли, назначайте ответственных и наблюдателей в один клик.
                    </p>
                </div>
                <div class="mt-6 text-xs font-medium text-gray-400 group-hover:text-[#059669] transition-colors">
                    Гибкие права доступа →
                </div>
            </div>

            <!-- 3. Мессенджер -->
            <div class="group rounded-3xl bg-gray-50/80 hover:bg-white border border-gray-200/70 hover:border-[#10b981]/40 p-7 transition-all duration-300 hover:shadow-xl hover:shadow-gray-200/40 flex flex-col justify-between">
                <div>
                    <div class="w-11 h-11 rounded-2xl bg-white border border-gray-200/80 group-hover:bg-[#10b981] group-hover:border-[#10b981] text-gray-700 group-hover:text-white flex items-center justify-center transition-colors mb-5">
                        <i data-lucide="message-square" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">Мессенджер</h3>
                    <p class="mt-2 text-sm text-gray-500 leading-relaxed">
                        Общайтесь в корпоративном чате и обсуждайте детали прямо внутри задач — рабочие вопросы не теряются в личных переписках.
                    </p>
                </div>
                <div class="mt-6 text-xs font-medium text-gray-400 group-hover:text-[#059669] transition-colors">
                    Личные и групповые чаты →
                </div>
            </div>

            <!-- 4. Аналитика -->
            <div class="group rounded-3xl bg-gray-50/80 hover:bg-white border border-gray-200/70 hover:border-[#10b981]/40 p-7 transition-all duration-300 hover:shadow-xl hover:shadow-gray-200/40 flex flex-col justify-between">
                <div>
                    <div class="w-11 h-11 rounded-2xl bg-white border border-gray-200/80 group-hover:bg-[#10b981] group-hover:border-[#10b981] text-gray-700 group-hover:text-white flex items-center justify-center transition-colors mb-5">
                        <i data-lucide="bar-chart-3" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">Аналитика</h3>
                    <p class="mt-2 text-sm text-gray-500 leading-relaxed">
                        Отслеживайте прогресс и эффективность команды на наглядных графиках: закрытые задачи, соблюдение сроков и загрузка.
                    </p>
                </div>
                <div class="mt-6 text-xs font-medium text-gray-400 group-hover:text-[#059669] transition-colors">
                    Отчёты по отделам и проектам →
                </div>
            </div>

            <!-- 5. Инструменты (Исправлена иконка: wrench вместо несуществующей tool) -->
            <div class="group rounded-3xl bg-gray-50/80 hover:bg-white border border-gray-200/70 hover:border-[#10b981]/40 p-7 transition-all duration-300 hover:shadow-xl hover:shadow-gray-200/40 flex flex-col justify-between">
                <div>
                    <div class="w-11 h-11 rounded-2xl bg-white border border-gray-200/80 group-hover:bg-[#10b981] group-hover:border-[#10b981] text-gray-700 group-hover:text-white flex items-center justify-center transition-colors mb-5">
                        <i data-lucide="wrench" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">Инструменты</h3>
                    <p class="mt-2 text-sm text-gray-500 leading-relaxed">
                        Полный набор для продуктивной работы: шаблоны задач, быстрые фильтры, теги и автоматизация рутинных действий.
                    </p>
                </div>
                <div class="mt-6 text-xs font-medium text-gray-400 group-hover:text-[#059669] transition-colors">
                    Всё под рукой без лишних настроек →
                </div>
            </div>

            <!-- 6. Хранилище (Широкая завершающая карточка на 3 колонки на десктопе, чтобы сетка 2+1+3 закрылась ровно) -->
            <div class="md:col-span-2 lg:col-span-3 group rounded-3xl bg-gradient-to-r from-gray-50/90 via-gray-50/60 to-emerald-50/30 hover:from-white hover:to-emerald-50/40 border border-gray-200/70 hover:border-[#10b981]/40 p-7 transition-all duration-300 hover:shadow-xl hover:shadow-gray-200/40 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-5">
                    <div class="w-12 h-12 rounded-2xl bg-white border border-gray-200/80 group-hover:bg-[#10b981] group-hover:border-[#10b981] text-gray-700 group-hover:text-white flex items-center justify-center shrink-0 transition-colors">
                        <i data-lucide="hard-drive" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2.5">
                            <h3 class="text-lg font-bold text-gray-900">Облачное хранилище</h3>


    <!-- ===== БЛОК "СОЗДАВАЙТЕ КОМАНДЫ" ===== -->
    <section class="py-20 bg-gray-50/50">
        <div class="container-wide">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div>
                    <span class="text-[#10b981] font-semibold text-sm tracking-widest uppercase">Управление</span>
                    <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mt-3">
                        Создавайте <span class="gradient-text-primary">команды</span> и назначайте <span class="gradient-text-primary">задачи</span>
                    </h2>
                    <p class="mt-5 text-gray-500 text-lg leading-relaxed">
                        Создавайте команды для любых масштабов: от личного планирования до корпоративного управления.
                        Создавайте отделы, добавляйте участников и ставьте задачи, чтобы всё было под контролем.
                    </p>
                    <ul class="mt-6 space-y-3">
                        <li class="flex items-start gap-3">
                            <i data-lucide="check-circle" class="w-5 h-5 text-[#10b981] mt-0.5"></i>
                            <span class="text-gray-700">Неограниченное количество команд</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i data-lucide="check-circle" class="w-5 h-5 text-[#10b981] mt-0.5"></i>
                            <span class="text-gray-700">Гибкие настройки ролей и прав</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i data-lucide="check-circle" class="w-5 h-5 text-[#10b981] mt-0.5"></i>
                            <span class="text-gray-700">Умное назначение задач</span>
                        </li>
                    </ul>
                </div>
                <div class="rounded-2xl p-3 bg-white border border-gray-200/80 shadow-xl shadow-gray-200/50">
                    <div class="image-placeholder" style="min-height: 320px;">
                        <div class="placeholder-content">
                            <i data-lucide="users-round"></i>
                            <span>Скриншот управления командой</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== БЛОК "ПРОДУКТИВНОСТЬ" ===== -->
    <section class="py-20 bg-white">
        <div class="container-wide">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="order-2 lg:order-1">
                    <div class="rounded-2xl p-3 bg-white border border-gray-200/80 shadow-xl shadow-gray-200/50">
                        <div class="image-placeholder" style="min-height: 320px;">
                            <div class="placeholder-content">
                                <i data-lucide="activity"></i>
                                <span>Скриншот дашборда аналитики</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="order-1 lg:order-2">
                    <span class="text-[#10b981] font-semibold text-sm tracking-widest uppercase">Аналитика</span>
                    <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mt-3">
                        Отслеживайте активность и <span class="gradient-text-primary">продуктивность</span>
                    </h2>
                    <p class="mt-5 text-gray-500 text-lg leading-relaxed">
                        Отслеживайте прогресс и эффективность — для себя или всей команды.
                        Знайте, кто чем занят и всё ли идёт по плану.
                    </p>
                    <div class="mt-6 grid grid-cols-2 gap-4">
                        <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                            <p class="text-2xl font-bold text-gray-900"><span class="stat-number">87%</span></p>
                            <p class="text-sm text-gray-500">Рост продуктивности</p>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                            <p class="text-2xl font-bold text-gray-900"><span class="stat-number">2.4x</span></p>
                            <p class="text-sm text-gray-500">Быстрее завершение</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== БЛОК "ОСТАВАЙТЕСЬ НА СВЯЗИ" ===== -->
    <section class="py-20 bg-gray-50/50">
        <div class="container-wide">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div>
                    <span class="text-[#10b981] font-semibold text-sm tracking-widest uppercase">Коммуникация</span>
                    <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mt-3">
                        Оставайтесь <span class="gradient-text-primary">на связи</span>
                    </h2>
                    <p class="mt-5 text-gray-500 text-lg leading-relaxed">
                        Пишите сообщения коллегам и комментируйте задачи — вся коммуникация в одном месте.
                        Корпоративный мессенджер держит вас на связи, а уведомления не дадут упустить важное.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <span class="inline-flex items-center gap-2 bg-[#ecfdf5] text-[#10b981] px-4 py-2 rounded-full text-sm font-medium">
                            <i data-lucide="message-circle" class="w-4 h-4"></i> Общие чаты
                        </span>
                        <span class="inline-flex items-center gap-2 bg-[#ecfdf5] text-[#10b981] px-4 py-2 rounded-full text-sm font-medium">
                            <i data-lucide="at-sign" class="w-4 h-4"></i> Упоминания
                        </span>
                        <span class="inline-flex items-center gap-2 bg-[#ecfdf5] text-[#10b981] px-4 py-2 rounded-full text-sm font-medium">
                            <i data-lucide="bell" class="w-4 h-4"></i> Уведомления
                        </span>
                    </div>
                </div>
                <div class="rounded-2xl p-3 bg-white border border-gray-200/80 shadow-xl shadow-gray-200/50">
                    <div class="image-placeholder" style="min-height: 320px;">
                        <div class="placeholder-content">
                            <i data-lucide="message-square"></i>
                            <span>Скриншот корпоративного чата</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== О НАС + СТАТИСТИКА ===== -->
    <section class="py-20 bg-white">
        <div class="container-wide">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-[#10b981] font-semibold text-sm tracking-widest uppercase">О нас</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mt-3">
                    МенеджерПлюс — <span class="gradient-text-primary">быстроразвивающийся продукт</span>
                </h2>
                <p class="mt-4 text-gray-500 text-lg leading-relaxed">
                    Разработан на основе передовых технологий. Платформа предоставляет все необходимые инструменты
                    для комфортной и продуктивной работы. Мы уделяем большое внимание конфиденциальности и безопасности
                    ваших данных.
                </p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-4xl mx-auto">
                <div class="text-center p-8 bg-gray-50 rounded-2xl border border-gray-100">
                    <p class="text-4xl font-bold text-gray-900"><span class="stat-number">15K+</span></p>
                    <p class="text-gray-500 mt-2 font-medium">Пользователей</p>
                </div>
                <div class="text-center p-8 bg-gray-50 rounded-2xl border border-gray-100">
                    <p class="text-4xl font-bold text-gray-900"><span class="stat-number">2.4K+</span></p>
                    <p class="text-gray-500 mt-2 font-medium">Компаний</p>
                </div>
                <div class="text-center p-8 bg-gray-50 rounded-2xl border border-gray-100">
                    <p class="text-4xl font-bold text-gray-900"><span class="stat-number">6</span></p>
                    <p class="text-gray-500 mt-2 font-medium">Тарифных планов</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== ТАРИФЫ ===== -->
    <section class="py-20 bg-gray-50/50">
        <div class="container-wide">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-[#10b981] font-semibold text-sm tracking-widest uppercase">Тарифы</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mt-3">
                    Выберите <span class="gradient-text-primary">свой план</span>
                </h2>
            </div>
            <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                <!-- Базовый -->
                <div class="pricing-card rounded-2xl p-8">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xl font-bold text-gray-800">Базовый</h3>
                        <span class="text-sm font-semibold text-gray-400">Для старта</span>
                    </div>
                    <div class="mt-4 flex items-baseline gap-1">
                        <span class="text-5xl font-bold text-gray-900">0</span>
                        <span class="text-xl font-semibold text-gray-400">₽</span>
                        <span class="text-gray-400 ml-2">/месяц</span>
                    </div>
                    <ul class="mt-6 space-y-3 text-sm">
                        <li class="flex items-center gap-3 text-gray-600"><i data-lucide="check" class="w-4 h-4 text-[#10b981]"></i> До 3 пользователей</li>
                        <li class="flex items-center gap-3 text-gray-600"><i data-lucide="check" class="w-4 h-4 text-[#10b981]"></i> До 2 ГБ хранилище</li>
                        <li class="flex items-center gap-3 text-gray-600"><i data-lucide="check" class="w-4 h-4 text-[#10b981]"></i> Аналитика и трекинг</li>
                        <li class="flex items-center gap-3 text-gray-400"><i data-lucide="x" class="w-4 h-4 text-gray-300"></i> Приоритетная поддержка</li>
                        <li class="flex items-center gap-3 text-gray-400"><i data-lucide="x" class="w-4 h-4 text-gray-300"></i> Полный набор инструментов</li>
                    </ul>
                    <a href="#" class="mt-8 block w-full text-center border-2 border-gray-200 text-gray-600 font-semibold py-3 rounded-xl hover:border-[#10b981] hover:text-[#10b981] transition">
                        Попробовать
                    </a>
                </div>

                <!-- Оптимальный -->
                <div class="pricing-card popular rounded-2xl p-8">
                    <div class="badge absolute -top-3 left-1/2 -translate-x-1/2 text-white text-xs font-bold px-4 py-1 rounded-full">Рекомендуем</div>
                    <div class="flex items-center justify-between">
                        <h3 class="text-xl font-bold text-gray-800">Оптимальный</h3>
                        <span class="text-sm font-semibold text-[#10b981]">Популярный</span>
                    </div>
                    <div class="mt-4 flex items-baseline gap-1">
                        <span class="text-5xl font-bold text-gray-900">1 490</span>
                        <span class="text-xl font-semibold text-gray-400">₽</span>
                        <span class="text-gray-400 ml-2">/месяц</span>
                    </div>
                    <ul class="mt-6 space-y-3 text-sm">
                        <li class="flex items-center gap-3 text-gray-600"><i data-lucide="check" class="w-4 h-4 text-[#10b981]"></i> До 15 пользователей</li>
                        <li class="flex items-center gap-3 text-gray-600"><i data-lucide="check" class="w-4 h-4 text-[#10b981]"></i> До 1 ТБ хранилище</li>
                        <li class="flex items-center gap-3 text-gray-600"><i data-lucide="check" class="w-4 h-4 text-[#10b981]"></i> Корпоративный мессенджер</li>
                        <li class="flex items-center gap-3 text-gray-600"><i data-lucide="check" class="w-4 h-4 text-[#10b981]"></i> Приоритетная поддержка 24/7</li>
                        <li class="flex items-center gap-3 text-gray-600"><i data-lucide="check" class="w-4 h-4 text-[#10b981]"></i> Полный набор инструментов</li>
                    </ul>
                    <a href="#" class="mt-8 block w-full text-center btn-primary text-white font-semibold py-3 rounded-xl shadow-lg shadow-[#10b981]/25">
                        Попробовать
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== ЧАВО ===== -->
    <section class="py-20 bg-white">
        <div class="container-wide">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-[#10b981] font-semibold text-sm tracking-widest uppercase">ЧАВО</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mt-3">
                    Часто задаваемые <span class="gradient-text-primary">вопросы</span>
                </h2>
            </div>
            <div class="max-w-3xl mx-auto divide-y divide-gray-100">
                <div class="py-6 faq-item">
                    <button class="w-full flex items-center justify-between text-left group" onclick="this.nextElementSibling.classList.toggle('hidden')">
                        <span class="text-lg font-semibold text-gray-800 group-hover:text-[#10b981] transition">Подходит ли платформа для личного использования?</span>
                        <i data-lucide="chevron-down" class="w-5 h-5 text-gray-400 group-hover:text-[#10b981] transition flex-shrink-0 ml-4"></i>
                    </button>
                    <div class="hidden mt-3 text-gray-500 leading-relaxed">
                        Да, платформа идеально подходит для личного использования, просто создайте команду и начните работать.
                    </div>
                </div>
                <div class="py-6 faq-item">
                    <button class="w-full flex items-center justify-between text-left group" onclick="this.nextElementSibling.classList.toggle('hidden')">
                        <span class="text-lg font-semibold text-gray-800 group-hover:text-[#10b981] transition">Можно ли оплачивать подписку по договору?</span>
                        <i data-lucide="chevron-down" class="w-5 h-5 text-gray-400 group-hover:text-[#10b981] transition flex-shrink-0 ml-4"></i>
                    </button>
                    <div class="hidden mt-3 text-gray-500 leading-relaxed">
                        Да! Мы предоставляем возможность оплаты счетов после составления договора. Свяжитесь с нашими специалистами, они составят необходимые документы.
                        <div class="mt-3 p-3 bg-gray-50 rounded-lg border border-gray-100">
                            <span class="text-sm font-medium text-gray-600">Email для связи:</span>
                            <a href="mailto:mail@managerplus.ru" class="text-[#10b981] font-semibold hover:underline ml-2">info@менеджерплюс.рф</a>
                        </div>
                    </div>
                </div>
                <div class="py-6 faq-item">
                    <button class="w-full flex items-center justify-between text-left group" onclick="this.nextElementSibling.classList.toggle('hidden')">
                        <span class="text-lg font-semibold text-gray-800 group-hover:text-[#10b981] transition">Какие инструменты входят в полный набор?</span>
                        <i data-lucide="chevron-down" class="w-5 h-5 text-gray-400 group-hover:text-[#10b981] transition flex-shrink-0 ml-4"></i>
                    </button>
                    <div class="hidden mt-3 text-gray-500 leading-relaxed">
                        Полный набор включает: управление задачами, канбан-доски, корпоративный чат, аналитику, файловое хранилище, календари, интеграции и многое другое.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== ОТЗЫВЫ ===== -->
    <section class="py-20 bg-gray-50/50">
        <div class="container-wide">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-[#10b981] font-semibold text-sm tracking-widest uppercase">Отзывы</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mt-3">
                    Что говорят <span class="gradient-text-primary">пользователи</span>
                </h2>
            </div>
            <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                <div class="testimonial-card rounded-2xl p-8">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center text-white font-bold text-lg" style="background: linear-gradient(135deg, #10b981, #059669);">ДС</div>
                        <div>
                            <p class="font-semibold text-gray-800">Дмитрий Смирнов</p>
                            <p class="text-sm text-gray-400">CEO, TechStart</p>
                        </div>
                    </div>
                    <p class="text-gray-600 leading-relaxed">МенеджерПлюс полностью изменил наш подход к управлению проектами. Команда стала более организованной, а задачи выполняются в срок.</p>
                    <div class="mt-3 flex text-[#fbbf24]">
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                    </div>
                </div>
                <div class="testimonial-card rounded-2xl p-8">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center text-white font-bold text-lg" style="background: linear-gradient(135deg, #10b981, #059669);">АК</div>
                        <div>
                            <p class="font-semibold text-gray-800">Анна Кузнецова</p>
                            <p class="text-sm text-gray-400">Product Manager, CloudPro</p>
                        </div>
                    </div>
                    <p class="text-gray-600 leading-relaxed">Интуитивно понятный интерфейс и мощная аналитика. Мы сократили время на планирование на 40%.</p>
                    <div class="mt-3 flex text-[#fbbf24]">
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== CTA ===== -->
    <section class="py-20 bg-white">
        <div class="container-wide">
            <div class="rounded-3xl p-12 text-center text-white relative overflow-hidden" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                <div class="absolute -top-20 -right-20 w-64 h-64 rounded-full blur-3xl opacity-20" style="background: #10b981;"></div>
                <div class="absolute -bottom-20 -left-20 w-64 h-64 rounded-full blur-3xl opacity-20" style="background: #10b981;"></div>
                <div class="relative z-10">
                    <h2 class="text-3xl sm:text-4xl font-bold">Начните уже сегодня</h2>
                    <p class="mt-4 text-white/80 max-w-lg mx-auto text-lg">Повысьте вашу продуктивность. Вам доступна бесплатная версия до 3 пользователей.</p>
                    <div class="mt-8 flex flex-wrap justify-center gap-4">
                        <a href="{{route('register')}}" class="bg-white text-[#10b981] px-8 py-3.5 rounded-xl font-semibold hover:shadow-xl transition shadow-lg flex items-center gap-2">
                            <i data-lucide="user-plus" class="w-5 h-5"></i>
                            Зарегистрироваться
                        </a>
                        <a href="#" class="bg-white/20 text-white px-8 py-3.5 rounded-xl font-semibold hover:bg-white/30 transition border border-white/20 flex items-center gap-2">
                            <i data-lucide="phone" class="w-5 h-5"></i>
                            Связаться с нами
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== КОНТАКТЫ ===== -->
    <section class="py-20 bg-gray-50/50">
        <div class="container-wide">
            <div class="grid lg:grid-cols-2 gap-16">
                <div>
                    <span class="text-[#10b981] font-semibold text-sm tracking-widest uppercase">Контакты</span>
                    <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mt-3">
                        Оставьте <span class="gradient-text-primary">заявку</span>
                    </h2>
                    <form class="mt-8 space-y-4">
                        <div>
                            <input type="text" placeholder="Ваше ФИО" class="w-full px-5 py-3.5 rounded-xl border border-gray-200 bg-white focus:border-[#10b981] focus:ring-2 focus:ring-[#10b981]/20 outline-none transition text-gray-800 placeholder:text-gray-400" />
                        </div>
                        <div class="grid sm:grid-cols-2 gap-4">
                            <input type="email" placeholder="Email" class="px-5 py-3.5 rounded-xl border border-gray-200 bg-white focus:border-[#10b981] focus:ring-2 focus:ring-[#10b981]/20 outline-none transition text-gray-800 placeholder:text-gray-400" />
                            <input type="tel" placeholder="Номер телефона" class="px-5 py-3.5 rounded-xl border border-gray-200 bg-white focus:border-[#10b981] focus:ring-2 focus:ring-[#10b981]/20 outline-none transition text-gray-800 placeholder:text-gray-400" />
                        </div>
                        <div>
                            <textarea placeholder="Сообщение" rows="4" class="w-full px-5 py-3.5 rounded-xl border border-gray-200 bg-white focus:border-[#10b981] focus:ring-2 focus:ring-[#10b981]/20 outline-none transition text-gray-800 placeholder:text-gray-400 resize-none"></textarea>
                        </div>
                        <div class="flex flex-wrap items-center gap-4">
                            <label class="flex items-center gap-2 text-sm text-gray-500 cursor-pointer">
                                <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-[#10b981] focus:ring-[#10b981]" checked />
                                Согласен с условиями использования
                            </label>
                            <button type="submit" class="btn-primary text-white px-8 py-3.5 rounded-xl font-semibold shadow-lg shadow-[#10b981]/25 flex items-center gap-2 ml-auto">
                                Отправить
                                <i data-lucide="send" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </form>
                </div>
                <div class="space-y-6">
                    <div class="bg-white rounded-2xl p-8 border border-gray-100">
                        <h3 class="text-lg font-bold text-gray-800">Наш адрес</h3>
                        <p class="text-gray-500 mt-2">386101, Республика Ингушетия, г. Назрань, тер. Центральный округ, пр. И. Базоркина, д. 60.</p>
                    </div>
                    <div class="bg-white rounded-2xl p-8 border border-gray-100">
                        <h3 class="text-lg font-bold text-gray-800">Email</h3>
                        <a href="mailto:mail@managerplus.ru" class="text-[#10b981] font-semibold hover:underline mt-2 block">info@менеджерплюс.рф</a>
                    </div>
                    <div class="bg-white rounded-2xl p-8 border border-gray-100">
                        <h3 class="text-lg font-bold text-gray-800">Телефон</h3>
                        <a href="tel:+7009423346343" class="text-[#10b981] font-semibold hover:underline mt-2 block">+7 906 791 31 31</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection