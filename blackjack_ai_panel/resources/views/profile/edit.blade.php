<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- AI Usage & Cost Stats (For User) -->
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-4xl">
                    <section>
                        <header>
                            <h2 class="text-lg font-medium text-gray-900">
                                {{ __('AI Kullanım İstatistikleri') }}
                            </h2>
                            <p class="mt-1 text-sm text-gray-600">
                                {{ __('Hesabınızın yapay zeka kullanım detayları ve tahmini maliyetleri.') }}
                            </p>
                        </header>

                        <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div
                                class="bg-violet-50 rounded-xl p-6 border border-violet-100 flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-violet-600 mb-1">Toplam Token</p>
                                    <h4 class="text-2xl font-bold text-violet-900">{{ number_format($totalTokens) }}
                                    </h4>
                                </div>
                                <div class="p-3 bg-violet-100 rounded-lg">
                                    <svg class="w-6 h-6 text-violet-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" />
                                    </svg>
                                </div>
                            </div>

                            <div
                                class="bg-emerald-50 rounded-xl p-6 border border-emerald-100 flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-emerald-600 mb-1">Tahmini Maliyet</p>
                                    <h4 class="text-2xl font-bold text-emerald-900">${{ number_format($totalCost, 4) }}
                                    </h4>
                                </div>
                                <div class="p-3 bg-emerald-100 rounded-lg">
                                    <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Mini Recent Logs Table -->
                        <div class="mt-8 border border-gray-100 rounded-lg overflow-hidden">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">
                                            Tarih</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">
                                            İşlem</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">
                                            Token</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse($usageLogs as $log)
                                        <tr>
                                            <td class="px-4 py-2 text-sm text-gray-500">
                                                {{ $log->created_at->format('d.m.Y H:i') }}</td>
                                            <td class="px-4 py-2 text-sm text-gray-900 font-medium">{{ $log->action }}</td>
                                            <td class="px-4 py-2 text-sm text-gray-500">{{ $log->tokens }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="px-4 py-2 text-center text-sm text-gray-500">Kayıt yok.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </section>
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <section>
                        <header>
                            <h2 class="text-lg font-medium text-gray-900">
                                {{ __('Cihaz Bilgisi') }}
                            </h2>
                            <p class="mt-1 text-sm text-gray-600">
                                {{ __('Hesabınızın bağlı olduğu cihaz bilgisi.') }}
                            </p>
                        </header>

                        @if (session('status') === 'device-reset')
                            <p class="mt-2 font-medium text-sm text-green-600">
                                {{ __('Cihaz kilidi başarıyla kaldırıldı.') }}
                            </p>
                        @endif

                        <div class="mt-6 space-y-6">
                            @if($user->device_model)
                                <div>
                                    <x-input-label value="{{ __('Kayıtlı Cihaz') }}" />
                                    <p class="mt-1 text-sm text-gray-900">{{ $user->device_model }}</p>
                                </div>

                                <form method="POST" action="{{ route('profile.reset-device') }}">
                                    @csrf
                                    <x-danger-button
                                        onclick="return confirm('Cihaz kilidini kaldırmak istediğinizden emin misiniz?')">
                                        {{ __('Cihaz Kilidini Kaldır') }}
                                    </x-danger-button>
                                </form>
                            @else
                                <p class="text-sm text-gray-600">
                                    {{ __('Henüz bir cihaz kaydedilmedi.') }}
                                </p>
                            @endif
                        </div>
                    </section>
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>