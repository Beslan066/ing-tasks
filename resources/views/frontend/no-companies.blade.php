@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-gradient-to-br">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Hero Section -->
            <div class="text-center mb-12">
                <div class="mb-8">
                    <h2 class="text-4xl font-bold text-gray-800 mb-4">
                        Добро пожаловать в Менеджер<span style="color: #16a34a">Плюс</span>!
                    </h2>
                    <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                        Чтобы начать работу, вам нужно присоединиться к организации или создать свою.
                    </p>
                </div>
            </div>

            <!-- Active Invitations -->
            @if($activeInvitations->count() > 0)
                <div class="mb-12">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">
                        Активные приглашения
                    </h2>
                    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                        @foreach($activeInvitations as $invitation)
                            <div
                                class="bg-white rounded-xl shadow-lg border border-blue-200 p-6 hover:shadow-xl transition-shadow duration-300">
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="text-lg font-semibold text-gray-900">{{ $invitation->company->name }}</h3>
                                    <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">
                                        Активно
                                    </span>
                                </div>

                                <div class="space-y-3 mb-6">
                                    <div class="flex items-center text-sm text-gray-600">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                        Пригласил: {{ $invitation->inviter->name }}
                                    </div>

                                    @if($invitation->role)
                                        <div class="flex items-center text-sm text-gray-600">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                            Роль: {{ $invitation->role->name }}
                                        </div>
                                    @endif

                                    <div class="flex items-center text-sm text-gray-500">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Действует до: {{ $invitation->expires_at->format('d.m.Y H:i') }}
                                    </div>
                                </div>

                                <a  href="{{ route('invitation.accept', $invitation->token) }}"
                                    class="w-full transition-all duration-200 focus:outline-none max-[500px]:w-full flex items-center justify-center disabled:opacity-60 disabled:cursor-not-allowed px-5 py-2.5 rounded-xl text-[14px] font-medium bg-emerald-500 hover:bg-emerald-600 text-white focus:ring-4 focus:ring-emerald-500/20 shadow-sm hover:shadow-md">
                                Присоединиться
                                    <svg class="w-4 h-4 ml-2 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                                </svg>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Action Cards -->
            <div class="grid gap-8 md:grid-cols-2">
                <!-- Join Company Card -->
                <div class="bg-white rounded-xl shadow-lg p-8 border border-gray-200">
                    <div class="text-center mb-6">
                        <div class="w-16 h-16 mx-auto bg-green-100 rounded-full flex items-center justify-center mb-4">
                            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Присоединиться к компании</h3>
                        <p class="text-gray-600">
                            Получите приглашение от администратора компании по email
                        </p>
                    </div>

                    <div class="space-y-4">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-green-500 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-gray-700">Быстрое подключение к рабочему процессу</span>
                        </div>
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-green-500 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-gray-700">Автоматическая настройка прав доступа</span>
                        </div>
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-green-500 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-gray-700">Мгновенный доступ к задачам и проектам</span>
                        </div>
                    </div>
                </div>

                <!-- Create Company Card -->
                <div class="bg-white rounded-xl shadow-lg p-8 border border-blue-200 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-green-500 opacity-5 rounded-full -mr-6 -mt-6"></div>

                    <div class="text-center mb-6">
                        <div class="w-16 h-16 mx-auto bg-blue-100 rounded-full flex items-center justify-center mb-4">
                            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Создать компанию</h3>
                        <p class="text-gray-600">
                            Создайте новую компанию и пригласите сотрудников
                        </p>
                    </div>

                    <div class="space-y-4 mb-6">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-green-500 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-gray-700">Полный контроль над настройками компании</span>
                        </div>
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-green-500 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-gray-700">Возможность приглашать неограниченное количество сотрудников</span>
                        </div>
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-green-500 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-gray-700">Расширенная аналитика и управление задачами</span>
                        </div>
                    </div>

                    <a href="{{ route('companies.create') }}"
                        class="w-full transition-all duration-200 focus:outline-none max-[500px]:w-full flex items-center justify-center disabled:opacity-60 disabled:cursor-not-allowed px-5 py-2.5 rounded-xl text-[14px] font-medium bg-emerald-500 hover:bg-emerald-600 text-white focus:ring-4 focus:ring-emerald-500/20 shadow-sm hover:shadow-md">
                        Создать компанию
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Help Section -->
            <div class="mt-12 text-center">
                <div class="bg-green-50 rounded-2xl p-6 ">
                    <h4 class="text-lg font-semibold text-gray-900 mb-2">Нужна помощь?</h4>
                    <p class="text-gray-600 mb-4">
                        Обратитесь к администратору вашей компании или в службу поддержки
                    </p>
                    <div class="flex justify-center space-x-4">
                        <a href="mailto:support@example.com"
                            class="text-green-600 hover:text-green-700 font-medium flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            Написать в поддержку
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
