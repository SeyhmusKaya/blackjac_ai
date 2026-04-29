<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Kullanıcı Düzenle') }}
            </h2>
            <a href="{{ route('admin.users.index') }}"
                class="px-4 py-2 bg-gray-200 border border-transparent rounded-lg font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2 transition ease-in-out duration-150">
                Geri Dön
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border border-gray-100">
                <div class="p-8">
                    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Left Column -->
                            <div class="space-y-6">
                                <div class="bg-emerald-50/50 p-6 rounded-xl border border-emerald-100">
                                    <h3 class="text-lg font-medium text-emerald-900 mb-4 flex items-center">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                            </path>
                                        </svg>
                                        Profil Bilgileri
                                    </h3>

                                    <!-- Name -->
                                    <div class="mb-4">
                                        <x-input-label for="name" :value="__('İsim Soyisim')"
                                            class="text-emerald-900" />
                                        <input id="name"
                                            class="block mt-1 w-full border-emerald-200 focus:border-emerald-500 focus:ring-emerald-500 rounded-md shadow-sm"
                                            type="text" name="name" value="{{ old('name', $user->name) }}" required
                                            autofocus />
                                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                    </div>

                                    <!-- Email -->
                                    <div>
                                        <x-input-label for="email" :value="__('Email Adresi')"
                                            class="text-emerald-900" />
                                        <input id="email"
                                            class="block mt-1 w-full border-emerald-200 focus:border-emerald-500 focus:ring-emerald-500 rounded-md shadow-sm"
                                            type="email" name="email" value="{{ old('email', $user->email) }}"
                                            required />
                                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="space-y-6">
                                <div class="bg-gray-50 p-6 rounded-xl border border-gray-100">
                                    <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                            </path>
                                        </svg>
                                        Hesap Ayarları
                                    </h3>

                                    <!-- Password Change Section -->
                                    <div class="mb-6 border-b border-gray-200 pb-6">
                                        <h4 class="text-sm font-semibold text-gray-700 mb-3">Şifre Değiştir (Opsiyonel)
                                        </h4>

                                        <div class="space-y-4">
                                            <!-- Password -->
                                            <div>
                                                <x-input-label for="password" :value="__('Yeni Şifre')" />
                                                <input id="password"
                                                    class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                                                    type="password" name="password" autocomplete="new-password"
                                                    placeholder="Değiştirmek istemiyorsanız boş bırakın" />
                                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                            </div>

                                            <!-- Confirm Password -->
                                            <div>
                                                <x-input-label for="password_confirmation" :value="__('Şifre Tekrar')" />
                                                <input id="password_confirmation"
                                                    class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                                                    type="password" name="password_confirmation" />
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Admin Role -->
                                    <div
                                        class="flex items-center p-4 bg-white rounded-lg border border-gray-200 shadow-sm">
                                        <div class="flex items-center h-5">
                                            <input id="is_admin" type="hidden" name="is_admin" value="0">
                                            <input id="is_admin" type="checkbox"
                                                class="w-5 h-5 rounded border-gray-300 text-emerald-600 shadow-sm focus:ring-emerald-500"
                                                name="is_admin" value="1" {{ old('is_admin', $user->is_admin) ? 'checked' : '' }}>
                                        </div>
                                        <div class="ml-3 text-sm">
                                            <label for="is_admin" class="font-medium text-gray-700">Yönetici
                                                Yetkisi</label>
                                            <p class="text-gray-500 text-xs">Bu kullanıcıya tam yönetim paneli erişimi
                                                verir.</p>
                                        </div>
                                        </div>


                                    <!-- Device Info & Reset -->
                                    <div class="p-4 bg-white rounded-lg border border-gray-200 shadow-sm">
                                        <h4 class="text-sm font-semibold text-gray-700 mb-2">Cihaz Bilgisi</h4>
                                        @if($user->device_model)
                                            <div class="flex items-center justify-between">
                                                <div class="text-sm">
                                                    <p class="text-gray-900 font-medium">{{ $user->device_model }}</p>
                                                    <p class="text-xs text-gray-500 font-mono">{{ $user->device_id ?? 'ID Yok' }}</p>
                                                </div>
                                                
                                                <!-- Reset Button Form -->
                                                <!-- Note: Form inside form is invalid HTML. We must use 'form' attribute or move outside. 
                                                     Best practice: Use a button that submits a separate form via JS or move this form outside the main form.
                                                     However, Laravel standard approach is separate form. 
                                                     Since we are inside the main 'update' form, we cannot nest another form.
                                                     Solution: Place the reset form OUTSIDE the main form (at the bottom of page) and link it or use a modal.
                                                     
                                                     Simpler Solution for this context: 
                                                     Just display info here. Add the button at the bottom of the page or in a separate card outside the main form.
                                                 -->
                                            </div>
                                            <p class="text-xs text-amber-600 mt-2">
                                                <i class="fas fa-exclamation-triangle"></i> Kullanıcı sadece bu cihazdan giriş yapabilir.
                                            </p>
                                        @else
                                            <p class="text-sm text-gray-500 italic">Henüz bir cihaz eşleşmesi yok.</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end pt-6 border-t border-gray-100">
                            <x-primary-button class="bg-emerald-600 hover:bg-emerald-700 focus:ring-emerald-500 px-8 py-3 text-base shadow-lg shadow-emerald-500/20 transition-all hover:-translate-y-0.5">
                                {{ __('Değişiklikleri Kaydet') }}
                            </x-primary-button>
                        </div>
                    </form>

                    <!-- Device Reset Form (Outside Main Form) -->
                    @if($user->device_model)
                        <div class="mt-8 bg-amber-50 rounded-2xl border border-amber-100 p-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                            <div>
                                <h3 class="text-lg font-bold text-amber-900">Cihaz Kilidini Kaldır</h3>
                                <p class="text-amber-700 text-sm mt-1">
                                    Kullanıcının mevcut cihaz eşleşmesini ({{ $user->device_model }}) kaldırarak yeni bir cihazdan giriş yapmasına izin verir.
                                </p>
                            </div>
                            <form method="POST" action="{{ route('admin.users.reset-device', $user) }}">
                                @csrf
                                <button type="submit" onclick="return confirm('Bu kullanıcının cihaz kilidini kaldırmak istediğinize emin misiniz?')" 
                                    class="px-6 py-2.5 bg-white border border-amber-200 text-amber-700 font-semibold rounded-xl hover:bg-amber-100 hover:text-amber-800 transition-colors shadow-sm">
                                    Kilidi Kaldır
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>

            <!-- License History -->
            <div class="mt-8 bg-white overflow-hidden shadow-xl sm:rounded-2xl border border-gray-100">
                <div class="px-6 py-4 border-b border-gray-100 bg-emerald-50/20">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z">
                            </path>
                        </svg>
                        Lisans Geçmişi
                    </h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Lisans Anahtarı</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Durum</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Başlangıç</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Bitiş</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Oluşturulma</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($licenses as $license)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-gray-600">
                                        {{ $license->license_key }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span
                                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $license->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                            {{ $license->status === 'active' ? 'Aktif' : 'Pasif/Süresi Dolmuş' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $license->starts_at ? $license->starts_at->format('d.m.Y H:i') : '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $license->expires_at ? $license->expires_at->format('d.m.Y H:i') : '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $license->created_at->format('d.m.Y H:i') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">Herhangi bir lisans
                                        kaydı bulunamadı.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- AI Cost Stats -->
            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-indigo-50 rounded-xl p-6 border border-indigo-100 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-indigo-600 mb-1">Toplam İşlem</p>
                        <h4 class="text-2xl font-bold text-indigo-900">{{ $usageLogs->count() }} /
                            {{ $user->usageLogs()->count() }}</h4>
                    </div>
                    <div class="p-3 bg-indigo-100 rounded-lg">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                </div>

                <div class="bg-violet-50 rounded-xl p-6 border border-violet-100 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-violet-600 mb-1">Toplam Token</p>
                        <h4 class="text-2xl font-bold text-violet-900">{{ number_format($totalTokens) }}</h4>
                    </div>
                    <div class="p-3 bg-violet-100 rounded-lg">
                        <svg class="w-6 h-6 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" />
                        </svg>
                    </div>
                </div>

                <div class="bg-emerald-50 rounded-xl p-6 border border-emerald-100 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-emerald-600 mb-1">Tahmini Maliyet</p>
                        <h4 class="text-2xl font-bold text-emerald-900">${{ number_format($totalCost, 4) }}</h4>
                    </div>
                    <div class="p-3 bg-emerald-100 rounded-lg">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- AI Usage Logs (Last 100) -->
            <div class="mt-8 bg-white overflow-hidden shadow-xl sm:rounded-2xl border border-gray-100">
                <div class="px-6 py-4 border-b border-gray-100 bg-indigo-50/20">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        Son AI İşlemleri (Son 100)
                    </h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    İşlem</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Detay</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Token</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Tarih</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($usageLogs as $log)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ $log->action }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate"
                                        title="{{ $log->details }}">{{ $log->details ?? '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $log->tokens }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $log->created_at->format('d.m.Y H:i:s') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">Henüz bir işlem
                                        kaydı yok.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>