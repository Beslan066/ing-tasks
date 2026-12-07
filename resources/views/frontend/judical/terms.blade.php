@extends('layouts.main')

@section('title', 'Правила использования сервиса — МенеджерПлюс')

@section('content')
<section>
    <div class="container-wide">
        <!-- Хлебные крошки -->
        <div class="flex items-center gap-2 text-xs text-gray-400 mb-6">
            <a href="/" class="hover:text-emerald-600 transition-colors">Главная</a>
            <i data-lucide="chevron-right" class="w-3 h-3"></i>
            <span class="text-gray-600">Правила сервиса</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 items-start">
            <!-- Левое боковое меню (Навигация) -->
            <div class="lg:col-span-1 bg-white p-4 rounded-2xl border border-gray-100 shadow-sm sticky top-24">
                <p class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-3 px-3">Юридическая информация</p>
                <nav class="flex lg:flex-col gap-1 overflow-x-auto whitespace-nowrap lg:whitespace-normal">
                    <a href="{{ route('licence') }}" class="w-full text-left px-4 py-3 rounded-xl text-sm font-medium flex items-center gap-3 transition-all text-gray-600 hover:bg-gray-50">
                        <i data-lucide="file-text" class="w-4 h-4 shrink-0"></i> Лицензионная оферта
                    </a>
                    <a href="{{ route('privacy') }}" class="w-full text-left px-4 py-3 rounded-xl text-sm font-medium flex items-center gap-3 transition-all text-gray-600 hover:bg-gray-50">
                        <i data-lucide="shield-check" class="w-4 h-4 shrink-0"></i> Конфиденциальность
                    </a>
                    <a href="{{ route('terms') }}" class="w-full text-left px-4 py-3 rounded-xl text-sm font-medium flex items-center gap-3 transition-all bg-emerald-50 text-emerald-700 border-l-4 border-emerald-500">
                        <i data-lucide="scale" class="w-4 h-4 shrink-0"></i> Правила сервиса
                    </a>
                </nav>
            </div>

            <!-- Контентная зона -->
            <div class="lg:col-span-3 bg-white p-6 md:p-10 rounded-2xl border border-gray-100 shadow-sm">
                <div class="flex items-center gap-3 mb-4">
                    <span class="px-3 py-1 bg-amber-100 text-amber-800 text-xs font-semibold rounded-full">Правила использования</span>
                    <span class="text-xs text-gray-400">Редакция от 07.12.2026</span>
                </div>
                
                <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mb-6">Пользовательское соглашение и правила платформы «МенеджерПлюс»</h1>

                <div class="text-sm text-gray-600 mb-8 bg-gray-50 p-5 rounded-xl border border-gray-100 leading-relaxed">
                    Настоящие Правила являются неотъемлемой частью <a href="{{ route('licence') }}" class="text-emerald-600 hover:underline">Лицензионного договора-оферты ООО «ИНГТЕХ»</a> и устанавливают обязательные требования для всех пользователей платформы <strong>менеджерплюс.рф</strong> при работе с функционалом, файлами и инструментами коммуникации.
                </div>
                
                <div class="space-y-6 text-gray-600 text-sm leading-relaxed">
                    <div>
                        <h3 class="text-base font-bold text-gray-900 mb-2">1. Регистрация и безопасность учётной записи</h3>
                        <p>1.1. Пользователь обязуется указывать достоверные сведения при регистрации и поддерживать их в актуальном состоянии.</p>
                        <p class="mt-2">1.2. Пользователь самостоятельно обеспечивает конфиденциальность своих логина, пароля и токенов доступа API и несёт полную ответственность за все действия, совершённые под его учётной записью. При подозрении на несанкционированный доступ Пользователь обязан незамедлительно сменить пароль и уведомить службу поддержки по адресу <a href="mailto:info@менеджерплюс.рф" class="text-emerald-600 hover:underline">info@менеджерплюс.рф</a>.</p>
                    </div>

                    <div>
                        <h3 class="text-base font-bold text-gray-900 mb-2">2. Обязанности сторон при отправке приглашений (Инвайтов)</h3>
                        <p>2.1. Платформа предоставляет функционал приглашения сотрудников и участников команд в рабочее пространство по адресу электронной почты (email). Платформа выступает исключительно техническим инструментом автоматической доставки системных приглашений.</p>
                        <p class="mt-2">2.2. Инициатор отправки приглашения (Администратор рабочего пространства) гарантирует, что им получено законное предварительное согласие адресата на ввод его email-адреса в систему «МенеджерПлюс» и направление ему приглашения. Всю ответственность за возможные претензии получателей приглашений несёт инициатор рассылки.</p>
                    </div>

                    <div>
                        <h3 class="text-base font-bold text-gray-900 mb-2">3. Запрещённый контент и техническое использование</h3>
                        <p class="mb-2">3.1. При использовании Платформы, облачного хранилища, задач и встроенных средств связи <strong>строго запрещается</strong>:</p>
                        <ul class="list-disc pl-5 space-y-1.5">
                            <li>загружать, хранить, пересылать или публиковать материалы, нарушающие законодательство РФ (экстремистские материалы, призывы к насилию, порнографию, пропаганду наркотиков, клевету, вредоносное ПО, фишинговые ссылки);</li>
                            <li>нарушать интеллектуальные права третьих лиц (размещать нелицензионное ПО, контрафактный контент, чужие базы данных без разрешения правообладателей);</li>
                            <li>использовать Платформу для массовых несогласованных рассылок (спама);</li>
                            <li>предпринимать попытки обхода технических ограничений Тарифа, проводить сканирование уязвимостей, нагрузочное тестирование или DDoS-атаки без письменного согласия ООО «ИНГТЕХ»;</li>
                            <li>использовать автоматизированные скрипты (парсеры, боты) для извлечения данных вне документированного API.</li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-base font-bold text-gray-900 mb-2">4. Модерация контента, контроль доступов и блокировки</h3>
                        <p>4.1. ООО «ИНГТЕХ» не осуществляет предварительную модерацию закрытых рабочих пространств пользователей, однако вправе применять автоматизированные и ручные средства технической модерации медиафайлов для пресечения распространения противоправного контента.</p>
                        <p class="mt-2">4.2. При выявлении нарушений настоящих Правил, поступлении обоснованных жалоб правообладателей или законных требований государственных органов ООО «ИНГТЕХ» вправе без предварительного уведомления заблокировать доступ к спорным файлам, приостановить действие учётной записи нарушителя либо полностью ограничить доступ к рабочему пространству без возврата уплаченного лицензионного вознаграждения.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
