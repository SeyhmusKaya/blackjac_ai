<x-admin-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center w-full">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Lisans Düzenle') }}
            </h2>
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <span>Lisanslar</span>
                <span>/</span>
                <span class="text-emerald-600 font-medium">{{ $license->license_key }}</span>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-gray-100">
                <!-- Form Header -->
                <div
                    class="bg-gradient-to-r from-emerald-50 to-teal-50 px-8 py-6 border-b border-emerald-100 flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="bg-white p-3 rounded-xl shadow-sm border border-emerald-100 text-emerald-600">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Lisans Bilgilerini Güncelle</h3>
                            <p class="text-sm text-gray-500 mt-1">Lisans detaylarını veya kullanıcı atamasını
                                değiştirebilirsiniz.</p>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.licenses.update', $license) }}" class="p-8">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                        <!-- Left Column -->
                        <div class="space-y-6">
                            <!-- User Selection (Searchable) -->
                            <div class="relative" x-data="{
                                search: '',
                                open: false,
                                selectedId: '{{ $license->user_id }}',
                                selectedName: '{{ $license->user ? $license->user->name . ' (' . $license->user->email . ')' : 'Kullanıcı Seçiniz...' }}',
                                users: {{ $users->map(function ($u) {
    return ['id' => $u->id, 'name' => $u->name . ' (' . $u->email . ')']; })->toJson() }},
                                get filteredUsers() {
                                    if (this.search === '') return this.users;
                                    return this.users.filter(user => user.name.toLowerCase().includes(this.search.toLowerCase()));
                                },
                                selectUser(user) {
                                    this.selectedId = user.id;
                                    this.selectedName = user.name;
                                    this.open = false;
                                    this.search = '';
                                }
                            }">
                                <x-input-label for="user_id" :value="__('Kullanıcı')"
                                    class="text-emerald-900 font-semibold mb-2" />
                                <input type="hidden" name="user_id" :value="selectedId">

                                <div class="relative">
                                    <button type="button" @click="open = !open" @click.away="open = false"
                                        class="relative w-full cursor-default rounded-xl border border-gray-200 bg-gray-50 py-3 pl-4 pr-10 text-left shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 sm:text-sm hover:bg-white hover:border-emerald-300 transition-all">
                                        <span class="block truncate font-medium text-gray-700"
                                            x-text="selectedName"></span>
                                        <span
                                            class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                            <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd"
                                                    d="M10 3a.75.75 0 01.55.24l3.25 3.5a.75.75 0 11-1.1 1.02L10 4.852 7.3 7.76a.75.75 0 01-1.1-1.02l3.25-3.5A.75.75 0 0110 3zm-3.76 9.2a.75.75 0 011.06.04l2.7 2.908 2.7-2.908a.75.75 0 111.1 1.02l-3.25 3.5a.75.75 0 01-1.1 0l-3.25-3.5a.75.75 0 01.04-1.06z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </span>
                                    </button>

                                    <div x-show="open"
                                        class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-xl bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm"
                                        style="display: none;" x-transition:enter="transition ease-out duration-100"
                                        x-transition:enter-start="transform opacity-0 scale-95"
                                        x-transition:enter-end="transform opacity-100 scale-100"
                                        x-transition:leave="transition ease-in duration-75"
                                        x-transition:leave-start="transform opacity-100 scale-100"
                                        x-transition:leave-end="transform opacity-0 scale-95">

                                        <div class="px-3 py-2 sticky top-0 bg-white border-b z-10">
                                            <input type="text" x-model="search" placeholder="İsim veya email ara..."
                                                @click.stop
                                                class="block w-full border-gray-200 rounded-lg text-sm focus:ring-emerald-500 focus:border-emerald-500 p-2 bg-gray-50">
                                        </div>

                                        <ul class="max-h-48 overflow-auto py-1">
                                            <template x-for="user in filteredUsers" :key="user.id">
                                                <li @click="selectUser(user)"
                                                    class="text-gray-900 relative cursor-pointer select-none py-3 pl-4 pr-9 hover:bg-emerald-50 transition-colors">
                                                    <span class="block truncate font-medium" x-text="user.name"></span>
                                                </li>
                                            </template>
                                            <li x-show="filteredUsers.length === 0"
                                                class="text-gray-500 select-none py-3 pl-4 pr-9 text-sm italic text-center">
                                                Sonuç bulunamadı.
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <x-input-error :messages="$errors->get('user_id')" class="mt-2" />
                            </div>

                            <!-- License Key -->
                            <div>
                                <x-input-label for="license_key" :value="__('Lisans Anahtarı')"
                                    class="text-emerald-900 font-semibold mb-2" />
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z">
                                            </path>
                                        </svg>
                                    </div>
                                    <input id="license_key"
                                        class="block w-full pl-10 bg-gray-50 border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 rounded-xl"
                                        type="text" name="license_key" value="{{ $license->license_key }}" required />
                                </div>
                                <x-input-error :messages="$errors->get('license_key')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="space-y-6">
                            <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100">
                                <h4
                                    class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4 border-b border-gray-200 pb-2">
                                    Lisans Geçerliliği</h4>

                                <div class="space-y-4">
                                    <!-- Start Date -->
                                    <div>
                                        <x-input-label for="starts_at" :value="__('Başlangıç Tarihi')"
                                            class="text-gray-700 font-medium mb-1" />
                                        <input id="starts_at"
                                            class="block w-full border-gray-200 rounded-lg focus:border-emerald-500 focus:ring-emerald-500"
                                            type="date" name="starts_at"
                                            value="{{ old('starts_at', $license->starts_at?->format('Y-m-d')) }}"
                                            required />
                                        <x-input-error :messages="$errors->get('starts_at')" class="mt-2" />
                                    </div>

                                    <!-- Expires At -->
                                    <div>
                                        <x-input-label for="expires_at" :value="__('Bitiş Tarihi')"
                                            class="text-gray-700 font-medium mb-1" />
                                        <input id="expires_at"
                                            class="block w-full border-gray-200 rounded-lg focus:border-emerald-500 focus:ring-emerald-500"
                                            type="date" name="expires_at"
                                            value="{{ old('expires_at', $license->expires_at?->format('Y-m-d')) }}"
                                            required />
                                        <x-input-error :messages="$errors->get('expires_at')" class="mt-2" />
                                    </div>

                                    <!-- Status -->
                                    <div>
                                        <x-input-label for="status" :value="__('Durum')"
                                            class="text-gray-700 font-medium mb-1" />
                                        <div class="relative">
                                            <select id="status" name="status"
                                                class="block w-full border-gray-200 rounded-lg focus:border-emerald-500 focus:ring-emerald-500 appearance-none bg-white py-2 pl-3 pr-10">
                                                <option value="active" {{ $license->status == 'active' ? 'selected' : '' }}>Aktif</option>
                                                <option value="inactive" {{ $license->status == 'inactive' ? 'selected' : '' }}>Pasif</option>
                                                <option value="expired" {{ $license->status == 'expired' ? 'selected' : '' }}>Süresi Dolmuş</option>
                                            </select>
                                            <div
                                                class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-500">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        <x-input-error :messages="$errors->get('status')" class="mt-2" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end mt-8 border-t border-gray-100 pt-6 gap-3">
                        <a href="{{ route('admin.licenses.index') }}"
                            class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 hover:text-gray-900 transition-colors">
                            {{ __('İptal') }}
                        </a>
                        <button type="submit"
                            class="inline-flex items-center px-5 py-2.5 bg-emerald-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-700 focus:bg-emerald-700 active:bg-emerald-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-lg shadow-emerald-500/30">
                            <span class="mr-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                            </span>
                            {{ __('Değişiklikleri Kaydet') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>