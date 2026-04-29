<x-admin-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center w-full">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Versiyon Düzenle') }}
            </h2>
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <span>Versiyonlar</span>
                <span>/</span>
                <span class="text-emerald-600 font-medium">{{ $appVersion->version_code }}</span>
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
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Versiyon Detaylarını Düzenle</h3>
                            <p class="text-sm text-gray-500 mt-1">Sürüm notlarını güncelleyebilir veya yeni bir APK
                                dosyası yükleyebilirsiniz.</p>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.app-versions.update', $appVersion) }}"
                    enctype="multipart/form-data" class="p-8">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                        <!-- Main Content (Left) -->
                        <div class="lg:col-span-2 space-y-6">
                            <!-- Version Code -->
                            <div>
                                <x-input-label for="version_code" :value="__('Versiyon Kodu')"
                                    class="text-emerald-900 font-semibold mb-2" />
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                                        </svg>
                                    </div>
                                    <x-text-input id="version_code"
                                        class="block w-full pl-10 bg-gray-50 border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 rounded-xl"
                                        type="text" name="version_code" :value="old('version_code', $appVersion->version_code)" required placeholder="Örn: v1.0.1" />
                                </div>
                                <x-input-error :messages="$errors->get('version_code')" class="mt-2" />
                            </div>

                            <!-- Release Notes -->
                            <div>
                                <x-input-label for="release_notes" :value="__('Sürüm Notları')"
                                    class="text-emerald-900 font-semibold mb-2" />
                                <div class="relative">
                                    <textarea id="release_notes" name="release_notes" rows="6"
                                        class="block w-full bg-gray-50 border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 rounded-xl shadow-sm transition-all"
                                        placeholder="Bu sürümde neler değişti?">{{ old('release_notes', $appVersion->release_notes) }}</textarea>
                                </div>
                                <p class="text-xs text-gray-500 mt-2">Kullanıcılara gösterilecek yenilikler listesi.</p>
                                <x-input-error :messages="$errors->get('release_notes')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Sidebar (Right) -->
                        <div class="space-y-6">
                            <!-- File Upload Card -->
                            <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100">
                                <h4
                                    class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4 border-b border-gray-200 pb-2">
                                    APK Dosyası</h4>

                                @if($appVersion->file_path)
                                    <div class="mb-4 bg-white p-3 rounded-lg border border-emerald-100 text-sm">
                                        <p class="text-gray-500 text-xs mb-1">Mevcut Dosya:</p>
                                        <div class="flex items-center gap-2 text-emerald-700 font-medium break-all">
                                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                                </path>
                                            </svg>
                                            {{ basename($appVersion->file_path) }}
                                        </div>
                                    </div>
                                @endif

                                <div class="relative">
                                    <input id="apk_file" type="file" name="apk_file" accept=".apk,.zip,.rar"
                                        class="hidden"
                                        onchange="document.getElementById('file-chosen').textContent = this.files[0].name" />
                                    <label for="apk_file"
                                        class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-white hover:bg-gray-50 hover:border-emerald-400 transition-all group">
                                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                            <svg class="w-8 h-8 mb-3 text-gray-400 group-hover:text-emerald-500 transition-colors"
                                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12">
                                                </path>
                                            </svg>
                                            <p class="mb-2 text-sm text-gray-500 font-medium"><span
                                                    class="font-bold text-emerald-600">Dosya seçin</span></p>
                                            <p class="text-xs text-gray-400">APK, ZIP veya RAR</p>
                                        </div>
                                    </label>
                                    <p id="file-chosen" class="mt-2 text-xs text-gray-500 text-center"></p>
                                </div>
                                <x-input-error :messages="$errors->get('apk_file')" class="mt-2" />
                            </div>

                            <!-- Settings Card -->
                            <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100">
                                <h4
                                    class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4 border-b border-gray-200 pb-2">
                                    Ayarlar</h4>

                                <div class="space-y-4">
                                    <label
                                        class="flex items-center p-3 bg-white rounded-lg border border-gray-200 cursor-pointer hover:border-emerald-300 transition-colors">
                                        <input type="checkbox" name="force_update" value="1"
                                            class="w-5 h-5 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500"
                                            {{ old('force_update', $appVersion->force_update) ? 'checked' : '' }}>
                                        <div class="ml-3">
                                            <span class="block text-sm font-medium text-gray-900">Zorunlu
                                                Güncelleme</span>
                                            <span class="block text-xs text-gray-500">Kullanıcıları güncellemeye
                                                zorlar.</span>
                                        </div>
                                    </label>

                                    <label
                                        class="flex items-center p-3 bg-white rounded-lg border border-gray-200 cursor-pointer hover:border-emerald-300 transition-colors">
                                        <input type="checkbox" name="is_active" value="1"
                                            class="w-5 h-5 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500"
                                            {{ old('is_active', $appVersion->is_active) ? 'checked' : '' }}>
                                        <div class="ml-3">
                                            <span class="block text-sm font-medium text-gray-900">Aktif</span>
                                            <span class="block text-xs text-gray-500">Bu versiyonu yayınla.</span>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end mt-8 border-t border-gray-100 pt-6 gap-3">
                        <a href="{{ route('admin.app-versions.index') }}"
                            class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 hover:text-gray-900 transition-colors">
                            {{ __('İptal') }}
                        </a>
                        <button type="submit"
                            class="inline-flex items-center px-5 py-2.5 bg-emerald-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-700 focus:bg-emerald-700 active:bg-emerald-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-lg shadow-emerald-500/30">
                            <span class="mr-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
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