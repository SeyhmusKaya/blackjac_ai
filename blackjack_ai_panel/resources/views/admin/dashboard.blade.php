<x-admin-layout>
    <x-slot name="header">
        Dashboard Overview
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <!-- Users Card -->
        <a href="{{ route('admin.users.index') }}"
            class="bg-white overflow-hidden shadow-sm hover:shadow-lg transition-shadow duration-300 rounded-2xl p-6 border border-gray-100 block group cursor-pointer">
            <div class="flex justify-between items-start">
                <div>
                    <h3
                        class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-1 group-hover:text-emerald-600 transition-colors">
                        Toplam Kullanıcı</h3>
                    <div class="text-3xl font-bold text-gray-900">{{ $stats['total_users'] }}</div>
                </div>
                <div class="p-3 bg-indigo-50 rounded-xl group-hover:bg-indigo-100 transition-colors">
                    <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                        </path>
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm text-gray-600">
                <span class="text-green-500 font-medium flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    Aktif
                </span>
                <span class="mx-2">•</span>
                <span>Tüm zamanlar</span>
            </div>
        </a>

        <!-- Messages Card -->
        <a href="{{ route('admin.contact-messages.index') }}"
            class="bg-white overflow-hidden shadow-sm hover:shadow-lg transition-shadow duration-300 rounded-2xl p-6 border border-gray-100 block group cursor-pointer">
            <div class="flex justify-between items-start">
                <div>
                    <h3
                        class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-1 group-hover:text-orange-600 transition-colors">
                        Gelen Mesajlar</h3>
                    <div class="text-3xl font-bold text-gray-900">{{ $stats['new_messages'] }}</div>
                </div>
                <div class="p-3 bg-orange-50 rounded-xl group-hover:bg-orange-100 transition-colors">
                    <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                        </path>
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm text-gray-600">
                <span class="{{ $stats['new_messages'] > 0 ? 'text-orange-500' : 'text-gray-500' }} font-medium">
                    {{ $stats['new_messages'] > 0 ? 'Okunmamış' : 'Hepsi Okundu' }}
                </span>
                <span class="mx-2">•</span>
                <span>Gelen Kutusu</span>
            </div>
        </a>

        <!-- System Status Card -->
        <div
            class="bg-white overflow-hidden shadow-sm hover:shadow-lg transition-shadow duration-300 rounded-2xl p-6 border border-gray-100">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-1">Sistem Durumu</h3>
                    <div class="text-3xl font-bold text-emerald-600">Aktif</div>
                </div>
                <div class="p-3 bg-emerald-50 rounded-xl">
                    <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm text-gray-600">
                <span class="text-emerald-500 font-medium flex items-center gap-1">
                    <span class="relative flex h-3 w-3">
                        <span
                            class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                    </span>
                    Çalışıyor
                </span>
                <span class="mx-2">•</span>
                <span>v{{ config('app.version', '1.0.0') }}</span>
            </div>
        </div>
    </div>

    <!-- Quick Actions or Recent Activity could go here -->
    <div class="bg-gradient-to-r from-gray-900 to-gray-800 rounded-2xl p-8 text-white mb-8 relative overflow-hidden">
        <div class="absolute right-0 top-0 h-full w-1/3 bg-white/5 skew-x-12 transform translate-x-1/2"></div>
        <div class="relative z-10">
            <h2 class="text-2xl font-bold mb-2">Hoşgeldin, {{ Auth::user()->name }}!</h2>
            <p class="text-gray-400 mb-6 max-w-xl">
                Alvexa yönetim paneline hoşgeldin. Buradan kullanıcıları yönetebilir, lisans tanımlayabilir ve
                uygulamanın yeni versiyonlarını yayınlayabilirsin.
            </p>
            <div class="flex gap-4">
                <a href="{{ route('admin.app-versions.create') }}"
                    class="px-5 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white font-medium rounded-xl transition-colors inline-flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                    </svg>
                    Yeni Versiyon Yayınla
                </a>
                <a href="{{ route('admin.licenses.create') }}"
                    class="px-5 py-2.5 bg-white/10 hover:bg-white/20 text-white font-medium rounded-xl transition-colors inline-flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z">
                        </path>
                    </svg>
                    Lisans Tanımla
                </a>
            </div>
        </div>
    </div>
    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Users & Licenses Growth Chart -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Büyüme Grafiği</h3>
            <div class="relative h-72">
                <canvas id="growthChart"></canvas>
            </div>
        </div>

        <!-- User/License Ratio Chart -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-800">Kullanıcı / Lisans Oranı</h3>
                <span class="text-emerald-600 font-bold text-xl">%{{ $ratio['percentage'] }}</span>
            </div>
            <div class="relative h-72 flex justify-center">
                <canvas id="ratioChart"></canvas>
            </div>
            <div class="mt-4 text-center text-sm text-gray-500">
                Toplam {{ $stats['total_users'] }} kullanıcıdan {{ $ratio['with_license'] }} tanesinin aktif lisansı
                var.
            </div>
        </div>

        <!-- Monthly Conversion Rate Chart -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Aylık Lisans Edinme Oranı (Yeni Lisans / Yeni Üye)</h3>
            <div class="relative h-72">
                <canvas id="rateChart"></canvas>
            </div>
        </div>

        <!-- AI Usage Chart (New) -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 lg:col-span-2">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Son 7 Günlük AI Analiz Kullanımı</h3>
            <div class="relative h-72">
                <canvas id="aiChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Growth Chart
        const ctxGrowth = document.getElementById('growthChart').getContext('2d');
        new Chart(ctxGrowth, {
            type: 'line',
            data: {
                labels: {!! $chartData['labels']->toJson() !!},
                datasets: [
                    {
                        label: 'Kullanıcılar',
                        data: {!! json_encode($chartData['users']) !!},
                        borderColor: '#10b981', // emerald-500
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        fill: true,
                        tension: 0.4
                    },
                    {
                        label: 'Lisanslar',
                        data: {!! json_encode($chartData['licenses']) !!},
                        borderColor: '#6366f1', // indigo-500
                        backgroundColor: 'rgba(99, 102, 241, 0.1)',
                        fill: true,
                        tension: 0.4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });

        // Ratio Chart (Doughnut)
        const ctxRatio = document.getElementById('ratioChart').getContext('2d');
        new Chart(ctxRatio, {
            type: 'doughnut',
            data: {
                labels: ['Lisanslı', 'Lisanssız'],
                datasets: [{
                    data: [{{ $ratio['with_license'] }}, {{ $ratio['without_license'] }}],
                    backgroundColor: [
                        '#10b981', // emerald-500
                        '#e5e7eb'  // gray-200
                    ],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Monthly Rate Chart (Line)
        const ctxRate = document.getElementById('rateChart').getContext('2d');
        new Chart(ctxRate, {
            type: 'line',
            data: {
                labels: {!! $chartData['labels']->toJson() !!},
                datasets: [
                    {
                        label: 'Lisans Edinme Oranı (%)',
                        data: {!! json_encode($chartData['rates']) !!},
                        borderColor: '#f59e0b', // amber-500
                        backgroundColor: 'rgba(245, 158, 11, 0.1)',
                        fill: true,
                        tension: 0.4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function (value) {
                                return '%' + value;
                            }
                        }
                    }
                }
            }
        });

        // AI Usage Chart (Bar)
        const ctxAI = document.getElementById('aiChart').getContext('2d');
        new Chart(ctxAI, {
            type: 'bar',
            data: {
                labels: {!! json_encode($aiChartData['labels']) !!},
                datasets: [{
                    label: 'AI Analiz Sayısı',
                    data: {!! json_encode($aiChartData['data']) !!},
                    backgroundColor: '#8b5cf6', // violet-500
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    </script>
</x-admin-layout>