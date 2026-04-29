<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Yeni Lisans Oluştur') }}
            </h2>
            <a href="{{ route('admin.licenses.index') }}"
                class="px-4 py-2 bg-gray-200 border border-transparent rounded-lg font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2 transition ease-in-out duration-150">
                Geri Dön
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border border-gray-100">
                <div class="p-8">
                    <form method="POST" action="{{ route('admin.licenses.store') }}" class="space-y-6">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Left Column: User & License -->
                            <div class="space-y-6">
                                <div class="bg-emerald-50/50 p-6 rounded-xl border border-emerald-100">
                                    <h3 class="text-lg font-medium text-emerald-900 mb-4 flex items-center">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z">
                                            </path>
                                        </svg>
                                        Lisans Detayları
                                    </h3>

                                    <!-- User -->
                                    <div class="mb-4" x-data="{
                                        search: '',
                                        open: false,
                                        selectedId: '',
                                        selectedName: 'Kullanıcı Seçiniz...',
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
                                        },
                                        init() {
                                            // Handle old input if validation failed
                                            let oldId = '{{ old('user_id') }}';
                                            if(oldId) {
                                                let user = this.users.find(u => u.id == oldId);
                                                if(user) this.selectUser(user);
                                            }
                                        }
                                    }">
                                        <x-input-label for="user_id" :value="__('Kullanıcı Seçimi')"
                                            class="text-emerald-900" />
                                        <input type="hidden" name="user_id" :value="selectedId">

                                        <div class="relative mt-1">
                                            <button type="button" @click="open = !open" @click.away="open = false"
                                                class="relative w-full cursor-default rounded-md border border-emerald-200 bg-white py-2 pl-3 pr-10 text-left shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500 sm:text-sm h-10">
                                                <span class="block truncate" x-text="selectedName"
                                                    :class="{'text-gray-500': !selectedId, 'text-gray-900': selectedId}"></span>
                                                <span
                                                    class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                                    <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20"
                                                        fill="currentColor" aria-hidden="true">
                                                        <path fill-rule="evenodd"
                                                            d="M10 3a.75.75 0 01.55.24l3.25 3.5a.75.75 0 11-1.1 1.02L10 4.852 7.3 7.76a.75.75 0 01-1.1-1.02l3.25-3.5A.75.75 0 0110 3zm-3.76 9.2a.75.75 0 011.06.04l2.7 2.908 2.7-2.908a.75.75 0 111.1 1.02l-3.25 3.5a.75.75 0 01-1.1 0l-3.25-3.5a.75.75 0 01.04-1.06z"
                                                            clip-rule="evenodd" />
                                                    </svg>
                                                </span>
                                            </button>

                                            <div x-show="open"
                                                class="absolute z-50 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm"
                                                style="display: none;"
                                                x-transition:enter="transition ease-out duration-100"
                                                x-transition:enter-start="transform opacity-0 scale-95"
                                                x-transition:enter-end="transform opacity-100 scale-100"
                                                x-transition:leave="transition ease-in duration-75"
                                                x-transition:leave-start="transform opacity-100 scale-100"
                                                x-transition:leave-end="transform opacity-0 scale-95">

                                                <div class="px-3 py-2 sticky top-0 bg-white border-b z-10">
                                                    <input type="text" x-model="search"
                                                        placeholder="İsim veya email ara..." @click.stop
                                                        class="block w-full border-gray-300 rounded-md text-sm focus:ring-emerald-500 focus:border-emerald-500 p-2">
                                                </div>

                                                <ul class="max-h-48 overflow-auto py-1">
                                                    <template x-for="user in filteredUsers" :key="user.id">
                                                        <li @click="selectUser(user)"
                                                            class="text-gray-900 relative cursor-pointer select-none py-2 pl-3 pr-9 hover:bg-emerald-50 transition-colors">
                                                            <span class="block truncate" x-text="user.name"></span>
                                                        </li>
                                                    </template>
                                                    <li x-show="filteredUsers.length === 0"
                                                        class="text-gray-500 select-none py-2 pl-3 pr-9 text-sm italic">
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
                                            class="text-emerald-900" />
                                        <div class="relative mt-1">
                                            <input id="license_key"
                                                class="block w-full border-emerald-200 focus:border-emerald-500 focus:ring-emerald-500 bg-gray-50 font-mono text-sm rounded-md shadow-sm"
                                                type="text" name="license_key" value="{{ strtoupper(Str::random(20)) }}"
                                                required readonly />
                                            <div
                                                class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                                    </path>
                                                </svg>
                                            </div>
                                        </div>
                                        <p class="mt-1 text-xs text-gray-500">Otomatik oluşturulmuş benzersiz anahtar.
                                        </p>
                                        <x-input-error :messages="$errors->get('license_key')" class="mt-2" />
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column: Dates & Status -->
                            <div class="space-y-6">
                                <div class="bg-gray-50 p-6 rounded-xl border border-gray-100">
                                    <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                            </path>
                                        </svg>
                                        Süre ve Durum
                                    </h3>

                                    <!-- Start Date -->
                                    <div class="mb-4">
                                        <x-input-label for="starts_at" :value="__('Başlangıç Tarihi')" />
                                        <input id="starts_at"
                                            class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                                            type="date" name="starts_at" value="{{ now()->format('Y-m-d') }}"
                                            required />
                                        <x-input-error :messages="$errors->get('starts_at')" class="mt-2" />
                                    </div>

                                    <!-- Expires At -->
                                    <div class="mb-4">
                                        <x-input-label for="expires_at" :value="__('Bitiş Tarihi')" />
                                        <input id="expires_at"
                                            class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                                            type="date" name="expires_at"
                                            value="{{ now()->addYear()->format('Y-m-d') }}" required />
                                        <x-input-error :messages="$errors->get('expires_at')" class="mt-2" />
                                    </div>

                                    <!-- Status -->
                                    <div>
                                        <x-input-label for="status" :value="__('Lisans Durumu')" />
                                        <div class="mt-1 relative">
                                            <select id="status" name="status"
                                                class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm appearance-none">
                                                <option value="active" selected>Aktif</option>
                                                <option value="inactive">Pasif</option>
                                                <option value="expired">Süresi Dolmuş</option>
                                            </select>
                                            <div
                                                class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                                    viewBox="0 0 20 20">
                                                    <path
                                                        d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z" />
                                                </svg>
                                            </div>
                                        </div>
                                        <x-input-error :messages="$errors->get('status')" class="mt-2" />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end pt-6 border-t border-gray-100">
                            <x-primary-button
                                class="bg-emerald-600 hover:bg-emerald-700 focus:ring-emerald-500 px-8 py-3 text-base shadow-lg shadow-emerald-500/20 transition-all hover:-translate-y-0.5">
                                {{ __('Lisansı Oluştur') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>