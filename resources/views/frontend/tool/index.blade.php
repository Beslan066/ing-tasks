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
                                <li class="text-sm {{ $backgroundEnabled && $backgroundImage ? 'text-white' : 'text-gray-800 dark:text-white/90' }}" x-text="pageName">Инструменты</li>
                            </ol>
                        </nav>
        <div class="max-[500px]:hidden">
                @if($backgroundEnabled && $backgroundImage)
                    <h2 class="text-3xl font-bold text-white  max-[500px]:text-[26px]">Инструменты</h2>
                    <p class="text-white text-sm  max-[500px]:text-[13px]">Инструменты для продуктивной работы</p>
                @else
                    <h2 class="text-3xl font-bold  max-[500px]:text-[26px]" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Инструменты</h2>
                    <p class="text-gray-700 text-sm  max-[500px]:text-[13px]">Инструменты для продуктивной работы</p>
                @endif
            </div>
        </div>



        <!-- Основной контейнер -->
        @if($backgroundEnabled && $backgroundImage)
            <div class="backdrop-blur-md bg-transparent/20 rounded-lg shadow-sm md:shadow-md p-4 md:p-6">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 md:mb-6 gap-3">
                    <div class="text-base md:text-lg font-semibold text-white">
                        Инструменты
                    </div>
                </div>

                <!-- Карточки инструментов -->
                <div class="grid grid-cols-1 min-[880px]:grid-cols-2 lg:grid-cols-2 min-[1200px]:grid-cols-3 gap-4 md:gap-6">
                    <!-- Фотобанк -->
                    <div onclick="window.location.href='{{ route('photobank') }}'"
                         class="group cursor-pointer bg-transparent/20 border-none rounded-xl p-4 md:p-6 transition-all duration-300 hover:shadow-lg hover:-translate-y-1">
                        <div class="flex items-start gap-4">
                            <div
                                class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center group-hover:bg-green-200 transition-colors">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-lg font-semibold text-white transition-colors  max-[500px]:text-[16px]">
                                    Фотобанк</h3>
                                <p class="text-gray-300 text-sm mt-1 max-[500px]:text-[13px]">Хранилище изображений и медиафайлов</p>
                            </div>
                        </div>
                    </div>

                    <!-- Видеоконференции -->
                    <div onclick="openConferenceManager()"
                         class="group cursor-pointer backdrop-blur-md bg-transparent/20 border-none rounded-xl p-4 md:p-6 transition-all duration-300 hover:shadow-lg hover:border-green-300 hover:-translate-y-1">
                        <div class="flex items-start gap-4">
                            <div
                                class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center group-hover:bg-blue-200 transition-colors">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-lg font-semibold text-white transition-colors max-[500px]:text-[16px]">
                                    Видеоконференции</h3>
                                <p class="text-gray-300 text-sm mt-1 max-[500px]:text-[13px]">Создайте комнату и пригласите коллег</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="bg-white rounded-lg shadow-sm md:shadow-md p-4 md:p-6">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 md:mb-6 gap-3">
                    <div class="text-base md:text-lg font-semibold text-gray-700">
                        Инструменты
                    </div>
                </div>

                <!-- Карточки инструментов -->
                <div class="grid grid-cols-1 min-[880px]:grid-cols-2 lg:grid-cols-2 min-[1200px]:grid-cols-3 gap-4 md:gap-6">
                    <!-- Фотобанк -->
                    <div onclick="window.location.href='{{ route('photobank') }}'"
                         class="group cursor-pointer bg-white border border-gray-200 rounded-xl p-4 md:p-6 transition-all duration-300 hover:shadow-lg hover:border-green-300 hover:-translate-y-1">
                        <div class="flex items-start gap-4">
                            <div
                                class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center group-hover:bg-green-200 transition-colors">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-lg font-semibold text-gray-800 group-hover:text-green-600 transition-colors max-[500px]:text-[16px]">
                                    Фотобанк</h3>
                                <p class="text-gray-500 text-sm mt-1 max-[500px]:text-[13px]">Хранилище изображений и медиафайлов</p>
                            </div>
                        </div>
                    </div>

                    <!-- Видеоконференции -->
                    <div onclick="openConferenceManager()"
                         class="group cursor-pointer bg-white border border-gray-200 rounded-xl p-4 md:p-6 transition-all duration-300 hover:shadow-lg hover:border-green-300 hover:-translate-y-1">
                        <div class="flex items-start gap-4">
                            <div
                                class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center group-hover:bg-blue-200 transition-colors">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-lg font-semibold text-gray-800 group-hover:text-green-600 transition-colors max-[500px]:text-[16px]">
                                    Видеоконференции</h3>
                                <p class="text-gray-500 text-sm mt-1 max-[500px]:text-[13px]">Создайте комнату и пригласите коллег</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Менеджер комнаты -->
    <div id="conferenceManager"
     class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm flex items-center justify-center hidden z-50 p-4">
    <div class="modal-content bg-white rounded-[24px] w-full max-w-xl max-h-[90vh] overflow-y-auto shadow-2xl shadow-slate-900/10
                scrollbar-none [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden max-[500px]:w-[98%]">

        <!-- Заголовок -->
        <div class="sticky top-0 z-10 bg-white/80 backdrop-blur-md border-b border-slate-100">
            <div class="flex justify-between items-center px-8 py-6 max-[500px]:px-5 max-[500px]:py-4">
                <div>
                    <h3 class="text-[22px] font-semibold text-slate-800 tracking-tight max-[500px]:text-xl">Видеоконференция</h3>
                    <p class="text-[13px] text-slate-400 mt-0.5 max-[500px]:text-[12px]">Создайте комнату или присоединитесь к существующей</p>
                </div>
                <button type="button" onclick="closeConferenceManager()"
                        class="text-slate-400 hover:text-slate-700 bg-slate-50 hover:bg-slate-100 transition-all duration-200 p-2.5 rounded-full focus:outline-none focus:ring-2 focus:ring-slate-200">
                    <i class="fas fa-times text-sm"></i>
                </button>
            </div>
        </div>

        <div class="px-8 py-6 space-y-5 max-[500px]:px-5 max-[500px]:py-4">

            <!-- Создание новой комнаты -->
            <div class="border border-slate-200 rounded-xl p-5 bg-slate-50/50 hover:border-slate-300 transition-all duration-200">
                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 shrink-0 bg-white rounded-full flex items-center justify-center shadow-sm border border-slate-100">
                        <i class="fas fa-video text-emerald-500"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h4 class="text-[14px] font-medium text-slate-700">Создать новую комнату</h4>
                        <p class="text-[11px] text-slate-400 mt-0.5 mb-4">Вы станете организатором, а ID комнаты можно отправить участникам</p>

                        <x-ui.button
                            type="button"
                            variant="primary"
                            icon="fas fa-plus"
                            class="w-full"
                            onclick="createNewRoom()"
                        >
                            Создать комнату
                        </x-ui.button>
                    </div>
                </div>
            </div>

            <!-- Разделитель -->
            <div class="flex items-center gap-3">
                <div class="flex-1 border-t border-slate-100"></div>
                <span class="text-[11px] text-slate-400 uppercase tracking-wider">или</span>
                <div class="flex-1 border-t border-slate-100"></div>
            </div>

            <!-- Войти в существующую комнату -->
            <div class="border border-slate-200 rounded-xl p-5 bg-slate-50/50 hover:border-slate-300 transition-all duration-200">
                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 shrink-0 bg-white rounded-full flex items-center justify-center shadow-sm border border-slate-100">
                        <i class="fas fa-door-open text-emerald-500"></i>
                    </div>
                    <div class="flex-1 min-w-0 space-y-4">
                        <div>
                            <h4 class="text-[14px] font-medium text-slate-700">Войти в комнату</h4>
                            <p class="text-[11px] text-slate-400 mt-0.5">Введите ID комнаты, который вам прислали</p>
                        </div>

                        <x-form.input
                            name="roomId"
                            id="roomIdInput"
                            placeholder="Введите ID комнаты"
                        />

                        <x-ui.button
                            type="button"
                            variant="outline"
                            icon="fas fa-sign-in-alt"
                            class="w-full"
                            onclick="joinRoom()"
                        >
                            Войти
                        </x-ui.button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- Окно конференции -->
    <div id="conferenceModal" class="fixed inset-0 bg-black bg-opacity-95 z-50 hidden flex flex-col">
        <div class="bg-gray-900 text-white p-3 flex justify-between items-center">
            <div class="flex items-center gap-4">
                <span class="font-semibold">Комната: <span id="currentRoomId" class="text-green-400"></span></span>
                <button onclick="copyRoomLink()"
                    class="bg-gray-700 hover:bg-gray-600 px-3 py-1 rounded text-sm transition-colors">
                    📋 Копировать ссылку
                </button>
            </div>
            <button onclick="closeConference()" class="text-red-400 hover:text-red-300">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <div class="flex-1">
            <div id="jitsiContainer" class="w-full h-full"></div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let currentRoomId = null;
        let jitsiApi = null;

        // Открыть менеджер комнат
        function openConferenceManager() {
            document.getElementById('conferenceManager').style.display = 'flex';
            document.getElementById('roomIdInput').value = '';
        }

        function closeConferenceManager() {
            document.getElementById('conferenceManager').style.display = 'none';
        }

        // Создать новую комнату
        function createNewRoom() {
            const roomId = 'team_' + Date.now() + '_' + Math.random().toString(36).substr(2, 8);
            startConference(roomId);
            closeConferenceManager();
        }

        // Войти в существующую комнату
        function joinRoom() {
            const roomId = document.getElementById('roomIdInput').value.trim();
            if (!roomId) {
                alert('Введите ID комнаты');
                return;
            }
            startConference(roomId);
            closeConferenceManager();
        }

        // Запустить конференцию
        async function startConference(roomId) {
            currentRoomId = roomId;
            document.getElementById('currentRoomId').textContent = roomId;

            const modal = document.getElementById('conferenceModal');
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';

            // Загружаем Jitsi API если нужно
            if (!window.JitsiMeetExternalAPI) {
                await loadJitsiAPI();
            }

            // Создаем конференцию
            const domain = 'meet.jit.si';
            const options = {
                roomName: roomId,
                width: '100%',
                height: '100%',
                parentNode: document.getElementById('jitsiContainer'),
                userInfo: {
                    displayName: 'Участник ' + Math.floor(Math.random() * 1000)
                },
                configOverwrite: {
                    startWithVideoMuted: true,
                    startWithAudioMuted: false,
                    disableDeepLinking: true,
                    enableWelcomePage: false,
                    prejoinPageEnabled: false
                }
            };

            jitsiApi = new JitsiMeetExternalAPI(domain, options);
        }

        // Скопировать ссылку на комнату
        function copyRoomLink() {
            if (!currentRoomId) return;

            // Ссылка для приглашения
            const inviteLink = `https://meet.jit.si/${currentRoomId}`;

            navigator.clipboard.writeText(inviteLink).then(() => {
                // Показываем уведомление
                const btn = event.target;
                const originalText = btn.innerText;
                btn.innerText = '✅ Скопировано!';
                setTimeout(() => {
                    btn.innerText = originalText;
                }, 2000);
            }).catch(() => {
                alert('Ссылка для приглашения: ' + inviteLink);
            });
        }

        // Загрузка Jitsi API
        function loadJitsiAPI() {
            return new Promise((resolve, reject) => {
                const script = document.createElement('script');
                script.src = 'https://meet.jit.si/external_api.js';
                script.async = true;
                script.onload = resolve;
                script.onerror = reject;
                document.head.appendChild(script);
            });
        }

        // Закрыть конференцию
        function closeConference() {
            const modal = document.getElementById('conferenceModal');
            modal.style.display = 'none';
            document.body.style.overflow = '';

            if (jitsiApi) {
                jitsiApi.dispose();
                jitsiApi = null;
            }

            document.getElementById('jitsiContainer').innerHTML = '';
            currentRoomId = null;
        }

        // Закрытие по Escape
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                const modal = document.getElementById('conferenceModal');
                if (modal.style.display === 'flex') {
                    closeConference();
                }
                closeConferenceManager();
            }
        });
    </script>
@endpush
