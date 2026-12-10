<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>МенеджерПлюс — современная система управления командами</title>
    <link rel="icon" type="image/png" href="/favicon-96x96.png" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="/favicon.svg" />
    <link rel="shortcut icon" href="/favicon.ico" />
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png" />
    <meta name="apple-mobile-web-app-title" content="Менеджер+" />
    <meta name="yandex-verification" content="59722ddb6c3a2d5d" />
    <link rel="manifest" href="/site.webmanifest" />
    <meta name="description" content="Современное проектное управление. Agile-доски, корпоративный чат, всё в онлайн и мобильных приложениях." />
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap');
        * { font-family: 'Inter', -apple-system, system-ui, sans-serif; }

        body {
            background: #f8fafc;
            color: #1e293b;
        }

        .gradient-primary {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }
        .gradient-text-primary {
            background: linear-gradient(135deg, #10b981, #059669);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .btn-primary {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            box-shadow: 0 8px 30px rgba(16, 185, 129, 0.35);
            transform: translateY(-2px);
        }

        .btn-outline {
            border: 1.5px solid #e2e8f0;
            color: #475569;
            transition: all 0.3s ease;
        }
        .btn-outline:hover {
            border-color: #10b981;
            color: #10b981;
            background: rgba(16, 185, 129, 0.05);
        }

        /* Стиль для фичей как на скриншоте — иконка слева, текст справа */
        .feature-row {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px 20px;
            background: white;
            border: 1px solid #f1f5f9;
            border-radius: 12px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: default;
        }
        .feature-row:hover {
            border-color: #10b981;
            box-shadow: 0 4px 16px -6px rgba(16, 185, 129, 0.15);
            transform: translateY(-2px);
        }
        .feature-row .icon {
            width: 44px;
            height: 44px;
            min-width: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            flex-shrink: 0;
        }
        .feature-row .icon svg {
            width: 22px;
            height: 22px;
        }
        .feature-row .info {
            flex: 1;
        }
        .feature-row .info .title {
            font-weight: 600;
            font-size: 15px;
            color: #0f172a;
            line-height: 1.3;
        }
        .feature-row .info .desc {
            font-size: 13px;
            color: #64748b;
            margin-top: 2px;
            line-height: 1.4;
        }

        .card-hover {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: white;
            border: 1px solid #f1f5f9;
        }
        .card-hover:hover {
            transform: translateY(-6px);
            border-color: #10b981;
            box-shadow: 0 20px 40px -12px rgba(16, 185, 129, 0.2);
        }

        .image-placeholder {
            background: #f1f4f9;
            border: 2px dashed #dce3ef;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 300px;
            transition: all 0.3s ease;
        }
        .image-placeholder:hover {
            border-color: #10b981;
            background: #f8fafc;
        }
        .image-placeholder .placeholder-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            color: #94a3b8;
        }
        .image-placeholder .placeholder-content svg {
            width: 56px;
            height: 56px;
            stroke: #10b981;
            opacity: 0.5;
        }
        .image-placeholder .placeholder-content span {
            font-size: 14px;
            font-weight: 500;
            color: #64748b;
            background: white;
            padding: 6px 20px;
            border-radius: 40px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        .pricing-card {
            background: white;
            border: 1px solid #f1f5f9;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .pricing-card:hover {
            transform: scale(1.02);
            border-color: #10b981;
        }
        .pricing-card.popular {
            border: 2px solid #10b981;
            position: relative;
        }
        .pricing-card.popular .badge {
            background: linear-gradient(135deg, #10b981, #059669);
        }

        .faq-item {
            border-bottom: 1px solid #f1f5f9;
        }
        .faq-item:last-child {
            border-bottom: none;
        }

        .testimonial-card {
            background: white;
            border: 1px solid #f1f5f9;
            transition: all 0.3s ease;
        }
        .testimonial-card:hover {
            border-color: #10b981;
            box-shadow: 0 12px 30px -12px rgba(16, 185, 129, 0.12);
        }

        .stat-number {
            background: linear-gradient(135deg, #10b981, #059669);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .container-wide {
            max-width: 1440px;
            margin-left: auto;
            margin-right: auto;
            padding-left: 24px;
            padding-right: 24px;
        }

        @media (min-width: 640px) {
            .container-wide { padding-left: 40px; padding-right: 40px; }
        }
        @media (min-width: 1024px) {
            .container-wide { padding-left: 60px; padding-right: 60px; }
        }

        input, textarea, select {
            background: white;
            border: 1px solid #e2e8f0;
            color: #1e293b;
        }
        input:focus, textarea:focus, select:focus {
            border-color: #10b981;
            outline: none;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
        }
        input::placeholder, textarea::placeholder {
            color: #94a3b8;
        }
        @keyframes marquee-scroll {
        0% {
            transform: translateX(0);
        }
        100% {
            transform: translateX(-50%);
        }
    }

    .animate-marquee {
        display: flex;
        width: max-content;
        animation: marquee-scroll 28s linear infinite;
    }

    /* Останавливаем прокрутку при наведении курсора */
    .marquee-wrapper:hover .animate-marquee {
        animation-play-state: paused;
    }

    /* Плавное растворение краёв слева и справа */
    .marquee-mask {
        mask-image: linear-gradient(to right, transparent, black 10%, black 90%, transparent);
        -webkit-mask-image: linear-gradient(to right, transparent, black 10%, black 90%, transparent);
    }
    </style>
</head>
<body>

<!-- ===== HEADER ===== -->
<header class="fixed top-0 w-full bg-white/90 backdrop-blur-md border-b border-gray-100/80 z-50">
    <div class="container-wide">
        <div class="flex items-center justify-between h-16">
            <a href="/" class="flex items-center gap-3 group">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center text-white font-bold text-sm" style="background: linear-gradient(135deg, #10b981, #059669);">
                    <img src="{{asset('img/logo.svg')}}" alt="">
                </div>
                <span class="text-xl font-bold text-gray-800 tracking-tight">Менеджер<span style="background: linear-gradient(135deg, #10b981, #059669); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Плюс</span></span>
            </a>

            <nav class="hidden lg:flex items-center gap-8">
                <a href="/posts" class="text-sm font-medium text-gray-600 hover:text-[#10b981] transition">Новости</a>
                <a href="/requisites" class="text-sm font-medium text-gray-600 hover:text-[#10b981] transition">Реквизиты</a>
                <a href="/about-us" class="text-sm font-medium text-gray-600 hover:text-[#10b981] transition">О нас</a>
                <a href="/contacts" class="text-sm font-medium text-gray-600 hover:text-[#10b981] transition">Контакты</a>
            </nav>

            <div class="flex items-center gap-3">
                <a href="{{route('login')}}" class="hidden sm:inline-block text-sm font-medium text-gray-600 hover:text-[#10b981] transition px-4 py-2 rounded-lg">Войти</a>
                <a href="{{route('register')}}" class="btn-primary text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-lg shadow-[#10b981]/25">
                    Начать
                </a>
            </div>
        </div>
    </div>
</header>

<main class="pt-16">

    @yield('content')

</main>

<footer class="bg-white border-t border-gray-100">
    <div class="container-wide py-12">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            <div class="col-span-2 md:col-span-1">
                <a href="/" class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl flex items-center justify-center text-white font-bold text-xs" style="background: linear-gradient(135deg, #10b981, #059669);">
                        МП
                    </div>
                    <span class="text-lg font-bold text-gray-800">Менеджер<span style="background: linear-gradient(135deg, #10b981, #059669); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Плюс</span></span>
                </a>
                <p class="mt-4 text-sm text-gray-400 max-w-xs">Современная система управления командами и задачами.</p>
                
                <!-- Ссылка на Telegram -->
                <div class="mt-4">
                    <a href="https://t.me" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-gray-50 hover:bg-[#10b981]/10 text-gray-600 hover:text-[#10b981] text-xs font-medium transition border border-gray-100 hover:border-[#10b981]/20">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/>
                        </svg>
                        <span>Наш Telegram</span>
                    </a>
                </div>

                <p class="mt-4 text-xs text-gray-400">Разработчик и правообладатель: <a href="https://ingtech.pro" target="_blank" class="text-gray-500 hover:text-[#10b981] underline transition">ООО «ИНГТЕХ»</a></p>
            </div>
            <div>
                <h4 class="font-semibold text-gray-800 text-sm">Продукт</h4>
                <ul class="mt-3 space-y-2 text-sm text-gray-400">
                    <li><a href="/posts" class="hover:text-[#10b981] transition">Новости</a></li>
                    <li><a href="{{ route('licence') }}" class="hover:text-[#10b981] transition">Документы</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold text-gray-800 text-sm">Компания</h4>
                <ul class="mt-3 space-y-2 text-sm text-gray-400">
                    <li><a href="/about-us" class="hover:text-[#10b981] transition">О нас</a></li>
                    <li><a href="/requisites" class="hover:text-[#10b981] transition">Реквизиты</a></li>
                    <li><a href="/contacts" class="hover:text-[#10b981] transition">Контакты</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold text-gray-800 text-sm">Подписка</h4>
                <p class="mt-3 text-sm text-gray-400">Подпишитесь, чтобы получать последние новости и обновления.</p>
                <form class="mt-3 flex">
                    <input type="email" required placeholder="Email" class="flex-1 px-4 py-2.5 rounded-l-xl border border-r-0 border-gray-200 bg-white focus:border-[#10b981] focus:ring-2 focus:ring-[#10b981]/20 outline-none transition text-gray-800 placeholder:text-gray-400 text-sm" />
                    <button type="submit" class="btn-primary text-white px-4 py-2.5 rounded-r-xl">
                        <i data-lucide="send" class="w-4 h-4"></i>
                    </button>
                </form>
                <p class="mt-2 text-[11px] text-gray-400 leading-tight">
                    Нажимая кнопку, вы соглашаетесь с <a href="{{ route('privacy') }}" class="underline hover:text-[#10b981]">Политикой конфиденциальности</a>.
                </p>
            </div>
        </div>

        <div class="border-t border-gray-100 mt-8 pt-6 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 text-xs text-gray-400">
            <span class="max-w-xl leading-relaxed">© 2026 ООО «ИНГТЕХ» (ИНН 0600025663, ОГРН 1260600002860). Все права защищены. Платформа «МенеджерПлюс» является собственным программным продуктом ООО «ИНГТЕХ».</span>
            
            <div class="flex flex-wrap gap-x-5 gap-y-2 text-gray-500">
                <a href="{{ route('licence') }}" class="hover:text-[#10b981] transition">Лицензионное соглашение / Оферта</a>
                <a href="{{ route('privacy') }}" class="hover:text-[#10b981] transition">Политика конфиденциальности</a>
                <a href="{{ route('terms') }}" class="hover:text-[#10b981] transition">Правила использования сервиса</a>
            </div>
        </div>
    </div>
</footer>

<!-- ===== COOKIE БАННЕР ===== -->
<div id="cookie-banner" class="fixed bottom-4 left-4 right-4 md:left-auto md:right-6 md:bottom-6 md:max-w-md bg-white border border-gray-200/90 rounded-2xl shadow-xl shadow-gray-900/10 p-5 z-50 hidden transition-all duration-300">
    <div class="flex items-start gap-3.5">
        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
            <i data-lucide="cookie" class="w-5 h-5"></i>
        </div>
        <div class="flex-1">
            <h4 class="text-sm font-bold text-gray-900 mb-1">Мы используем файлы cookie</h4>
            <p class="text-xs text-gray-500 leading-relaxed mb-3.5">
                Сайт <strong>менеджерплюс.рф</strong> использует файлы cookie и сервис аналитики Яндекс.Метрика для корректной работы платформы и улучшения интерфейса. Продолжая пользоваться сайтом, вы соглашаетесь с <a href="{{ route('privacy') }}" class="text-emerald-600 hover:underline font-medium">Политикой конфиденциальности</a>.
            </p>
            <div class="flex items-center gap-2.5">
                <button id="cookie-accept-btn" type="button" class="btn-primary text-xs font-semibold px-4 py-2 rounded-xl shadow-sm">
                    Принять
                </button>
                <a href="{{ route('privacy') }}" class="btn-outline text-xs font-medium px-3.5 py-2 rounded-xl">
                    Подробнее
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    lucide.createIcons();


     // Логика Cookie-баннера
    document.addEventListener('DOMContentLoaded', function () {
        const banner = document.getElementById('cookie-banner');
        const acceptBtn = document.getElementById('cookie-accept-btn');
        const storageKey = 'mp_cookie_accepted_v1';

        if (!localStorage.getItem(storageKey)) {
            banner.classList.remove('hidden');
        }

        acceptBtn.addEventListener('click', function () {
            localStorage.setItem(storageKey, 'true');
            banner.classList.add('opacity-0', 'translate-y-2');
            setTimeout(() => banner.classList.add('hidden'), 300);
        });
    });
</script>
<!-- Yandex.Metrika counter -->
<script type="text/javascript">
    (function(m,e,t,r,i,k,a){
        m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
        m[i].l=1*new Date();
        for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
        k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)
    })(window, document,'script','https://mc.yandex.ru/metrika/tag.js?id=114831465', 'ym');

    ym(114831465, 'init', {ssr:true, webvisor:true, clickmap:true, ecommerce:"dataLayer", referrer: document.referrer, url: location.href, accurateTrackBounce:true, trackLinks:true});
</script>
<noscript><div><img src="https://mc.yandex.ru/watch/114831465" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
<!-- /Yandex.Metrika counter -->

</body>
</html>
