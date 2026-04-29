<x-web-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- Welcome Section -->
            <div class="bg-gray-800/50 backdrop-blur-xl overflow-hidden shadow-2xl sm:rounded-2xl border border-white/10 relative group">
                <div class="absolute inset-0 bg-gradient-to-r from-emerald-500/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div class="p-8 relative z-10">
                    <h2 class="text-3xl font-bold text-white mb-2">Hoşgeldin, <span class="text-emerald-400">{{ $user->name }}</span>!</h2>
                    <p class="text-gray-400 text-lg">Alvexa AI panelindesiniz. Lisans durumunuzu ve kullanım istatistiklerinizi buradan takip edebilirsiniz.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Active Licenses Card -->
                <div class="bg-gray-800/50 backdrop-blur-xl overflow-hidden shadow-xl sm:rounded-2xl border border-white/10 hover:border-emerald-500/30 transition-all hover:-translate-y-1">
                    <div class="p-8">
                        <div class="flex items-center mb-6">
                            <div class="p-4 rounded-xl bg-emerald-500/10 text-emerald-400">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z">
                                    </path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-lg font-medium text-gray-300">Aktif Lisanslar</h4>
                                <div class="text-4xl font-bold text-white mt-1">{{ $activeLicenses->count() }}</div>
                            </div>
                        </div>
                        @if($activeLicenses->isEmpty())
                            <div class="mt-4 text-sm text-yellow-400 bg-yellow-500/10 p-3 rounded-lg border border-yellow-500/20">
                                Aktif lisansınız bulunmamaktadır.
                            </div>
                        @else
                            <div class="mt-4 space-y-3">
                                @foreach($activeLicenses as $license)
                                    @php
                                        $daysLeft = max(0, ceil(now()->floatDiffInDays($license->expires_at, false)));
                                    @endphp
                                    <div class="text-sm bg-gray-900/50 p-4 rounded-xl border border-white/5 flex flex-col gap-3 group hover:border-emerald-500/30 transition-colors">
                                        <div class="flex justify-between items-center">
                                            <span class="font-mono text-emerald-400 font-bold tracking-wider">{{ Str::limit($license->license_key, 12) }}...</span>
                                            <span class="text-xs px-2 py-1 rounded bg-white/5 text-gray-400 border border-white/5">
                                                {{ $license->expires_at->format('d.m.Y') }}
                                            </span>
                                        </div>
                                        <div class="flex justify-between items-center text-xs pt-2 border-t border-white/5">
                                            <span class="text-gray-500">Kalan Süre:</span>
                                            <span class="{{ $daysLeft <= 3 ? 'text-red-400 font-bold' : ($daysLeft <= 7 ? 'text-yellow-400' : 'text-emerald-400') }}">
                                                {{ $daysLeft < 1 ? 'Bugün Bitiyor' : intval($daysLeft) . ' Gün Kaldı' }}
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Usage Stats Card -->
                <div class="bg-gray-800/50 backdrop-blur-xl overflow-hidden shadow-xl sm:rounded-2xl border border-white/10 hover:border-emerald-500/30 transition-all hover:-translate-y-1">
                    <div class="p-8">
                        <div class="flex items-center mb-6">
                            <div class="p-4 rounded-xl bg-blue-500/10 text-blue-400">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                                    </path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-lg font-medium text-gray-300">Toplam Analiz</h4>
                                <div class="text-4xl font-bold text-white mt-1">{{ $totalUsage }}</div>
                            </div>
                        </div>
                        <p class="mt-4 text-sm text-gray-400">
                            Bugüne kadar yaptığınız toplam blackjack el analizi sayısı.
                        </p>
                    </div>
                </div>

                <!-- Download App Card -->
                <div
                    class="bg-gradient-to-br from-emerald-600 to-teal-700 overflow-hidden shadow-xl sm:rounded-2xl text-white relative group">
                    <div class="absolute inset-0 bg-white/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="p-8 relative z-10 h-full flex flex-col justify-between">
                        <div>
                            <h4 class="text-2xl font-bold mb-3">Mobil Uygulamayı İndir</h4>
                            <p class="text-emerald-100 text-sm mb-6 leading-relaxed">En son yapay zeka destekli sürümü indirerek kazanmaya hemen başlayın.</p>
                        </div>
                        <a href="{{ route('download.android') }}"
                            class="inline-flex items-center justify-center w-full px-4 py-3 bg-white text-emerald-700 rounded-xl text-sm font-bold shadow-lg hover:bg-gray-50 transition-all transform hover:scale-[1.02]">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                            </svg>
                            APK İndir
                        </a>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="bg-gray-800/50 backdrop-blur-xl overflow-hidden shadow-xl sm:rounded-2xl border border-white/10">
                <div class="p-8">
                    <h3 class="text-xl font-bold text-white mb-6">Son Aktiviteler</h3>
                    @if($recentusages->isEmpty())
                        <p class="text-gray-500 text-sm bg-gray-900/50 p-4 rounded-xl text-center border border-white/5">Henüz bir aktivite kaydı bulunmuyor.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-white/5">
                                <thead class="bg-gray-900/50">
                                    <tr>
                                        <th
                                            class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider rounded-tl-xl">
                                            İşlem</th>
                                        <th
                                            class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">
                                            Detay</th>
                                        <th
                                            class="px-6 py-4 text-left text-xs font-medium text-gray-400 uppercase tracking-wider rounded-tr-xl">
                                            Tarih</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-white/5">
                                    @foreach($recentusages as $log)
                                        <tr class="hover:bg-white/5 transition-colors">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300 font-medium">{{ $log->action }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">
                                                {{ Str::limit($log->details, 40) }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $log->created_at->diffForHumans() }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-web-layout>