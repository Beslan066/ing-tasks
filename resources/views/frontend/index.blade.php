@extends('layouts.main')

@section('content')

    <!-- ===== HERO ===== -->
   <section class="relative overflow-hidden">
    <div class="absolute inset-0 -z-10" style="background: radial-gradient(ellipse at 30% 20%, rgba(16, 185, 129, 0.06) 0%, transparent 60%), radial-gradient(ellipse at 70% 80%, rgba(16, 185, 129, 0.04) 0%, transparent 50%);"></div>
    <div class="container-wide pt-16 pb-12 lg:pt-24 lg:pb-16">

        <div class="grid lg:grid-cols-12 gap-8 lg:gap-10 items-center">


            <div class="lg:col-span-5">
                <div class="inline-flex items-center gap-2 bg-[#ecfdf5] text-[#10b981] text-xs font-semibold px-4 py-1.5 rounded-full border border-[#a7f3d0]/60 mb-6">
                    <span class="w-2 h-2 rounded-full" style="background: #10b981;"></span>
                    Выведите свой менеджмент на новый уровень
                </div>
                <h1 class="text-4xl sm:text-5xl lg:text-[44px] xl:text-5xl font-bold tracking-tight text-gray-900 leading-[1.12]">
                    Современная система управления
                    <span class="gradient-text-primary">командами</span> и
                    <span class="gradient-text-primary">задачами</span>
                </h1>
                <p class="mt-6 text-lg text-gray-500 max-w-lg leading-relaxed">
                    Agile-доски, корпоративный чат, аналитика и хранилище — всё в одном месте.
                    Безопасное коробочное решение для больших проектов и бесплатная версия для начинающих.
                </p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="#" class="btn-primary text-white px-7 py-3.5 rounded-xl font-semibold shadow-lg shadow-[#10b981]/25 flex items-center gap-2">
                        <i data-lucide="rocket" class="w-5 h-5"></i>
                        Начать бесплатно
                    </a>
                    <a href="#" class="btn-outline text-gray-600 px-7 py-3.5 rounded-xl font-semibold flex items-center gap-2">
                        <i data-lucide="play-circle" class="w-5 h-5"></i>
                        Смотреть демо
                    </a>
                </div>
            </div>

           <div class="relative lg:col-span-7 lg:-mr-10 xl:-mr-16 max-[500px]:hidden">
                <div class="rounded-2xl p-1.5 bg-white border border-gray-200/80 shadow-2xl shadow-gray-200/60">
                    <div class="overflow-hidden rounded-xl">
                        <video class="w-full h-auto block contrast-[1.001]" playsinline loop autoplay muted>
                            <source src="/video171226.mp4" type="video/mp4">
                        </video>
                    </div>
                </div>
                <div class="absolute -top-4 -right-4 w-24 h-24 rounded-full blur-3xl opacity-30 -z-10" style="background: #10b981;"></div>
                <div class="absolute -bottom-8 -left-8 w-32 h-32 rounded-full blur-3xl opacity-20 -z-10" style="background: #10b981;"></div>
            </div>

        </div>
    </div>
</section>

    <!-- ===== КЛИЕНТЫ (Единый стиль МИЛЛЕНИУМ) ===== -->
    <section class="border-y border-gray-100 bg-white overflow-hidden">
        <div class="container-wide py-12">
            <p class="text-center text-xs font-semibold text-gray-400 uppercase tracking-widest mb-8">
                Нам доверяют
            </p>

            <div class="marquee-wrapper marquee-mask relative w-full overflow-hidden py-2">
                <div class="animate-marquee items-center">

                    <!-- ===== ПЕРВЫЙ НАБОР ===== -->
                    <div class="flex items-center gap-16 md:gap-24 pr-16 md:pr-24 shrink-0 text-gray-400">

                        <div class="text-xl md:text-2xl font-extrabold tracking-widest uppercase hover:text-gray-800 transition-colors duration-300 cursor-default select-none whitespace-nowrap">
                            ИД «СЕРДАЛО»
                        </div>

                        <div class="text-xl md:text-2xl font-extrabold tracking-widest uppercase hover:text-gray-800 transition-colors duration-300 cursor-default select-none whitespace-nowrap">
                            МИЛЛЕНИУМ
                        </div>

                        <a href="https://ingtech.pro" target="_blank" rel="noopener noreferrer" class="text-xl md:text-2xl font-extrabold tracking-widest uppercase hover:text-gray-800 transition-colors duration-300 whitespace-nowrap">
                            ИНГТЕХ
                        </a>

                        <a href="https://magas.tv" target="_blank" rel="noopener noreferrer" class="text-xl md:text-2xl font-extrabold tracking-widest uppercase hover:text-gray-800 transition-colors duration-300 whitespace-nowrap">
                            НТРК «МАГАС»
                        </a>

                    </div>

                    <!-- ===== ДУБЛИКАТ НАБОРА (для бесшовной прокрутки) ===== -->
                    <div class="flex items-center gap-16 md:gap-24 pr-16 md:pr-24 shrink-0 text-gray-400" aria-hidden="true">

                        <div class="text-xl md:text-2xl font-extrabold tracking-widest uppercase hover:text-gray-800 transition-colors duration-300 cursor-default select-none whitespace-nowrap">
                            ИД «СЕРДАЛО»
                        </div>

                        <div class="text-xl md:text-2xl font-extrabold tracking-widest uppercase hover:text-gray-800 transition-colors duration-300 cursor-default select-none whitespace-nowrap">
                            МИЛЛЕНИУМ
                        </div>

                        <a href="https://ingtech.pro" target="_blank" rel="noopener noreferrer" tabindex="-1" class="text-xl md:text-2xl font-extrabold tracking-widest uppercase hover:text-gray-800 transition-colors duration-300 whitespace-nowrap">
                            ИНГТЕХ
                        </a>

                        <a href="https://magas.tv" target="_blank" rel="noopener noreferrer" tabindex="-1" class="text-xl md:text-2xl font-extrabold tracking-widest uppercase hover:text-gray-800 transition-colors duration-300 whitespace-nowrap">
                            НТРК «МАГАС»
                        </a>

                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- ===== БЛОК С ФИЧАМИ (как на скриншоте — иконка слева, текст справа) ===== -->
    <section class="py-16 bg-white">
        <div class="container-wide">
            <div class="grid md:grid-cols-2 gap-4 max-w-4xl mx-auto">
                <!-- Задачи и проекты -->
                <div class="feature-row">
                    <div class="icon">
                        <i data-lucide="clipboard-list"></i>
                    </div>
                    <div class="info">
                        <div class="title">Задачи и проекты</div>
                        <div class="desc">Управляйте задачами и проектами в одном месте</div>
                    </div>
                </div>

                <!-- Совместная работа -->
                <div class="feature-row">
                    <div class="icon">
                        <i data-lucide="users"></i>
                    </div>
                    <div class="info">
                        <div class="title">Совместная работа</div>
                        <div class="desc">Работайте вместе над общими проектами</div>
                    </div>
                </div>

                <!-- Мессенджер -->
                <div class="feature-row">
                    <div class="icon">
                        <i data-lucide="message-square"></i>
                    </div>
                    <div class="info">
                        <div class="title">Мессенджер</div>
                        <div class="desc">Общайтесь в корпоративном чате</div>
                    </div>
                </div>

                <!-- Аналитика -->
                <div class="feature-row">
                    <div class="icon">
                        <i data-lucide="bar-chart-3"></i>
                    </div>
                    <div class="info">
                        <div class="title">Аналитика</div>
                        <div class="desc">Отслеживайте прогресс и эффективность</div>
                    </div>
                </div>

                <!-- Инструменты -->
                <div class="feature-row">
                    <div class="icon">
                        <i data-lucide="tool"></i>
                    </div>
                    <div class="info">
                        <div class="title">Инструменты</div>
                        <div class="desc">Полный набор для продуктивной работы</div>
                    </div>
                </div>

                <!-- Хранилище -->
                <div class="feature-row">
                    <div class="icon">
                        <i data-lucide="hard-drive"></i>
                    </div>
                    <div class="info">
                        <div class="title">Хранилище</div>
                        <div class="desc">Все файлы под рукой в облаке</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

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
                        <li class="flex items-center gap-3 text-gray-600"><i data-lucide="check" class="w-4 h-4 text-[#10b981]"></i> 25 ГБ хранилище</li>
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
    <section class="py-20 max-[500px]:py-12 bg-gray-50/50">
    <div class="container-wide max-[500px]:px-4">
        <div class="grid lg:grid-cols-2 gap-16 max-[500px]:gap-10">
            <div>
                <span class="text-[#10b981] font-semibold text-sm max-[500px]:text-xs tracking-widest uppercase">Контакты</span>
                <h2 class="text-3xl sm:text-4xl max-[500px]:text-2xl font-bold text-gray-900 mt-3 max-[500px]:mt-2">
                    Оставьте <span class="gradient-text-primary">заявку</span>
                </h2>

                @if(session('success'))
                    <div class="mt-6 max-[500px]:mt-4 p-4 max-[500px]:p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm max-[500px]:text-xs">
                        {{ session('success') }}
                    </div>
                @endif

                <form class="mt-8 max-[500px]:mt-6 space-y-4 max-[500px]:space-y-3" action="{{ route('support.send') }}" method="POST">
                    @csrf
                    <div>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Ваше ФИО" required
                               class="w-full px-5 py-3.5 max-[500px]:px-4 max-[500px]:py-3 max-[500px]:text-sm rounded-xl border border-gray-200 bg-white focus:border-[#10b981] focus:ring-2 focus:ring-[#10b981]/20 outline-none transition text-gray-800 placeholder:text-gray-400" />
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4 max-[500px]:gap-3">
                        <div>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required
                                   class="w-full px-5 py-3.5 max-[500px]:px-4 max-[500px]:py-3 max-[500px]:text-sm rounded-xl border border-gray-200 bg-white focus:border-[#10b981] focus:ring-2 focus:ring-[#10b981]/20 outline-none transition text-gray-800 placeholder:text-gray-400" />
                            @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="Номер телефона"
                                   class="w-full px-5 py-3.5 max-[500px]:px-4 max-[500px]:py-3 max-[500px]:text-sm rounded-xl border border-gray-200 bg-white focus:border-[#10b981] focus:ring-2 focus:ring-[#10b981]/20 outline-none transition text-gray-800 placeholder:text-gray-400" />
                            @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <input type="text" name="subject" value="{{ old('subject') }}" placeholder="Тема обращения" required
                               class="w-full px-5 py-3.5 max-[500px]:px-4 max-[500px]:py-3 max-[500px]:text-sm rounded-xl border border-gray-200 bg-white focus:border-[#10b981] focus:ring-2 focus:ring-[#10b981]/20 outline-none transition text-gray-800 placeholder:text-gray-400" />
                        @error('subject') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <textarea name="message" rows="4" placeholder="Сообщение" required
                                  class="w-full px-5 py-3.5 max-[500px]:px-4 max-[500px]:py-3 max-[500px]:text-sm rounded-xl border border-gray-200 bg-white focus:border-[#10b981] focus:ring-2 focus:ring-[#10b981]/20 outline-none transition text-gray-800 placeholder:text-gray-400 resize-none">{{ old('message') }}</textarea>
                        @error('message') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex flex-wrap max-[500px]:flex-col items-center max-[500px]:items-stretch justify-between gap-4 pt-2 max-[500px]:pt-1">
                        <label class="flex items-start gap-2.5 text-sm max-[500px]:text-xs text-gray-500 cursor-pointer max-w-md max-[500px]:max-w-none">
                            <input type="checkbox" name="agreement" required
                                   class="mt-1 max-[500px]:mt-0.5 w-4 h-4 shrink-0 rounded border-gray-300 text-[#10b981] focus:ring-[#10b981]" />
                            <span>
                                Согласен с <a href="{{ route('terms') }}" class="text-[#10b981] hover:underline">условиями использования</a> и <a href="{{ route('privacy') }}" class="text-[#10b981] hover:underline">обработкой персональных данных</a>
                            </span>
                        </label>

                        <button type="submit"
                                class="btn-primary text-white px-8 py-3.5 max-[500px]:px-6 max-[500px]:py-3 max-[500px]:text-sm rounded-xl font-semibold shadow-lg shadow-[#10b981]/25 flex items-center justify-center gap-2 ml-auto max-[500px]:ml-0 max-[500px]:w-full">
                            Отправить
                            <i data-lucide="send" class="w-4 h-4"></i>
                        </button>
                    </div>
                </form>
            </div>

            <div class="space-y-6 max-[500px]:space-y-4">
                <div class="bg-white rounded-2xl max-[500px]:rounded-xl p-8 max-[500px]:p-5 border border-gray-100">
                    <h3 class="text-lg max-[500px]:text-base font-bold text-gray-800">Наш адрес</h3>
                    <p class="text-gray-500 max-[500px]:text-sm mt-2 max-[500px]:mt-1.5 leading-relaxed">
                        386101, Республика Ингушетия, г. Назрань, тер. Центральный округ, пр. И. Базоркина, д. 60.
                    </p>
                </div>

                <div class="bg-white rounded-2xl max-[500px]:rounded-xl p-8 max-[500px]:p-5 border border-gray-100">
                    <h3 class="text-lg max-[500px]:text-base font-bold text-gray-800">Email</h3>
                    <a href="mailto:info@менеджерплюс.рф"
                       class="text-[#10b981] max-[500px]:text-sm font-semibold hover:underline mt-2 max-[500px]:mt-1.5 inline-block break-all">
                        info@менеджерплюс.рф
                    </a>
                </div>

                <div class="bg-white rounded-2xl max-[500px]:rounded-xl p-8 max-[500px]:p-5 border border-gray-100">
                    <h3 class="text-lg max-[500px]:text-base font-bold text-gray-800">Телефон</h3>
                    <a href="tel:+79067913131"
                       class="text-[#10b981] max-[500px]:text-sm font-semibold hover:underline mt-2 max-[500px]:mt-1.5 inline-block">
                        +7 906 791 31 31
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
