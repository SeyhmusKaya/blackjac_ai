<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Yeni Versiyon Yayınla') }}
            </h2>
            <a href="{{ route('admin.app-versions.index') }}"
                class="px-4 py-2 bg-gray-200 border border-transparent rounded-lg font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2 transition ease-in-out duration-150">
                Geri Dön
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border border-gray-100">
                <div class="p-8">
                    <form method="POST" action="{{ route('admin.app-versions.store') }}" enctype="multipart/form-data"
                        class="space-y-6">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Left Column: Version Details -->
                            <div class="space-y-6">
                                <div class="bg-emerald-50/50 p-6 rounded-xl border border-emerald-100">
                                    <h3 class="text-lg font-medium text-emerald-900 mb-4 flex items-center">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                            </path>
                                        </svg>
                                        Versiyon Bilgileri
                                    </h3>

                                    <!-- Version Code -->
                                    <div class="mb-4">
                                        <x-input-label for="version_code" :value="__('Versiyon Kodu (Örn: v1.0.1)')"
                                            class="text-emerald-900" />
                                        <x-text-input id="version_code"
                                            class="block mt-1 w-full border-emerald-200 focus:border-emerald-500 focus:ring-emerald-500"
                                            type="text" name="version_code" :value="old('version_code')" required
                                            autofocus />
                                        <x-input-error :messages="$errors->get('version_code')" class="mt-2" />
                                    </div>

                                    <!-- Release Notes -->
                                    <div>
                                        <x-input-label for="release_notes" :value="__('Sürüm Notları')"
                                            class="text-emerald-900" />
                                        <textarea id="release_notes" name="release_notes" rows="6"
                                            class="block mt-1 w-full border-emerald-200 focus:border-emerald-500 focus:ring-emerald-500 rounded-md shadow-sm"
                                            placeholder="Bu güncelleme ile gelen yenilikler...">{{ old('release_notes') }}</textarea>
                                        <x-input-error :messages="$errors->get('release_notes')" class="mt-2" />
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column: File & Options -->
                            <div class="space-y-6">
                                <div class="bg-gray-50 p-6 rounded-xl border border-gray-100">
                                    <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12">
                                            </path>
                                        </svg>
                                        Dosya ve Ayarlar
                                    </h3>

                                    <!-- APK File Upload -->
                                    <div class="mb-6">
                                        <x-input-label for="apk_file" :value="__('APK/Bundle Dosyası')"
                                            class="text-gray-900" />
                                        <div
                                            class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md hover:border-emerald-400 transition-colors bg-white">
                                            <div class="space-y-1 text-center">
                                                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor"
                                                    fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                                    <path
                                                        d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                                        stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                                <div class="flex text-sm text-gray-900 justify-center">
                                                    <label for="apk_file"
                                                        class="relative cursor-pointer bg-white rounded-md font-medium text-emerald-600 hover:text-emerald-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-emerald-500">
                                                        <span>Dosya Seç</span>
                                                        <input id="apk_file" name="apk_file" type="file" class="sr-only"
                                                            accept=".apk,.zip,.rar">
                                                    </label>
                                                    <p class="pl-1">veya sürükleyip bırakın</p>
                                                </div>
                                                <p class="text-xs text-gray-900">
                                                    APK, ZIP, RAR (Max 500MB)
                                                </p>
                                            </div>
                                        </div>
                                        <x-input-error :messages="$errors->get('apk_file')" class="mt-2" />
                                    </div>

                                    <!-- Switch Toggles -->
                                    <div class="space-y-4">
                                        <div
                                            class="flex items-center justify-between p-4 bg-white rounded-lg border border-gray-200 shadow-sm">
                                            <div class="flex flex-col">
                                                <span class="font-medium text-gray-700">Zorunlu Güncelleme</span>
                                                <span class="text-xs text-gray-900">Kullanıcıları güncellemeyi yapmaya
                                                    zorlar.</span>
                                            </div>
                                            <div class="flex items-center">
                                                <input id="force_update" type="checkbox" name="force_update" value="1"
                                                    {{ old('force_update', true) ? 'checked' : '' }}
                                                    class="h-6 w-6 text-emerald-600 focus:ring-emerald-500 border-gray-300 rounded">
                                            </div>
                                        </div>

                                        <div
                                            class="flex items-center justify-between p-4 bg-white rounded-lg border border-gray-200 shadow-sm">
                                            <div class="flex flex-col">
                                                <span class="font-medium text-gray-700">Aktif Durum</span>
                                                <span class="text-xs text-gray-900">İşaretlenirse versiyon hemen yayına
                                                    alınır.</span>
                                            </div>
                                            <div class="flex items-center">
                                                <input id="is_active" type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                                                    class="h-6 w-6 text-emerald-600 focus:ring-emerald-500 border-gray-300 rounded">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end pt-6 border-t border-gray-100">
                            <x-primary-button
                                class="bg-emerald-600 hover:bg-emerald-700 focus:ring-emerald-500 px-8 py-3 text-base shadow-lg shadow-emerald-500/20 transition-all hover:-translate-y-0.5">
                                {{ __('Versiyonu Yayınla') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>