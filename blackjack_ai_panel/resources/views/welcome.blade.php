<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Alvexa') }}</title>
    <link rel="icon" href="{{ asset('images/alvexa-logo2.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Outfit', sans-serif;
        }

        .glass-nav {
            background: rgba(17, 24, 39, 0.7);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .hero-gradient {
            background: radial-gradient(circle at center, rgba(16, 185, 129, 0.15) 0%, rgba(0, 0, 0, 0) 70%);
        }

        .text-gradient {
            background: linear-gradient(to right, #34d399, #60a5fa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>

<body class="bg-gray-950 text-white antialiased selection:bg-emerald-500 selection:text-white">

    <!-- Navigation -->
    @include('layouts.partials.header')

    <!-- Hero Section -->
    <section id="home" class="relative min-h-screen flex items-center justify-center pt-20 overflow-hidden">
        {{-- ... content ... --}}
        <div class="absolute inset-0 hero-gradient pointer-events-none"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col items-center text-center z-10">
            <div
                class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm font-medium mb-8 animate-fade-in-up">
                <span class="relative flex h-2 w-2">
                    <span
                        class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                </span>
                Yapay Zeka Destekli Blackjack Asistanı
            </div>

            <h1 class="text-5xl md:text-7xl font-bold tracking-tight mb-6 leading-tight">
                Kazanma Şansınızı <br>
                <span class="text-gradient">Maximize Edin</span>
            </h1>

            <p class="mt-4 max-w-2xl text-xl text-gray-400 mb-10 leading-relaxed">
                Alvexa AI, gerçek zamanlı görüntü işleme teknolojisi ile oyununuzu analiz eder ve en doğru hamleyi
                yapmanıza yardımcı olur.
            </p>

            <div class="flex flex-col sm:flex-row gap-4 w-full sm:w-auto">
                <a href="{{ route('download.android') }}"
                    class="bg-emerald-600 hover:bg-emerald-500 text-white px-8 py-4 rounded-xl text-lg font-semibold transition-all shadow-xl shadow-emerald-900/30 flex items-center justify-center gap-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                    </svg>
                    Hemen İndir
                </a>
                <a href="{{ route('contact') }}"
                    class="bg-gray-800 hover:bg-gray-700 text-white px-8 py-4 rounded-xl text-lg font-semibold transition-all border border-gray-700">
                    Bize Ulaşın
                </a>
            </div>

            <!-- Stats/Trust -->
            <div
                class="mt-16 grid grid-cols-2 gap-8 md:flex md:gap-16 text-center text-gray-400 border-t border-white/5 pt-8 w-full max-w-4xl justify-center">
                <div>
                    <div class="text-3xl font-bold text-white mb-1">%99.2</div>
                    <div class="text-sm font-medium">Doğruluk Oranı</div>
                </div>
                <div>
                    <div class="text-3xl font-bold text-white mb-1">24/7</div>
                    <div class="text-sm font-medium">Kesintisiz Analiz</div>
                </div>
                <div>
                    <div class="text-3xl font-bold text-white mb-1">50K+</div>
                    <div class="text-sm font-medium">Analiz Edilen El</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-24 bg-gray-900/50 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Neden Alvexa?</h2>
                <p class="text-gray-400 max-w-2xl mx-auto">Gelişmiş algoritmalarımız ve kullanıcı dostu arayüzümüz ile
                    oyun deneyiminizi bir üst seviyeye taşıyın.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div
                    class="bg-gray-800/40 p-8 rounded-2xl border border-white/5 hover:border-emerald-500/30 transition-all hover:-translate-y-1 group">
                    <div
                        class="w-12 h-12 bg-emerald-500/10 rounded-lg flex items-center justify-center mb-6 group-hover:bg-emerald-500/20 transition-colors">
                        <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Gerçek Zamanlı Analiz</h3>
                    <p class="text-gray-400 leading-relaxed">Ekrandaki kartları anlık olarak tarar ve saniyeler içinde
                        en iyi hamleyi hesaplar.</p>
                </div>

                <!-- Feature 2 -->
                <div
                    class="bg-gray-800/40 p-8 rounded-2xl border border-white/5 hover:border-emerald-500/30 transition-all hover:-translate-y-1 group">
                    <div
                        class="w-12 h-12 bg-emerald-500/10 rounded-lg flex items-center justify-center mb-6 group-hover:bg-emerald-500/20 transition-colors">
                        <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Güvenli & Gizli</h3>
                    <p class="text-gray-400 leading-relaxed">Kişisel verileriniz ve oyun geçmişiniz en üst düzey
                        güvenlik protokolleri ile korunur.</p>
                </div>

                <!-- Feature 3 -->
                <div
                    class="bg-gray-800/40 p-8 rounded-2xl border border-white/5 hover:border-emerald-500/30 transition-all hover:-translate-y-1 group">
                    <div
                        class="w-12 h-12 bg-emerald-500/10 rounded-lg flex items-center justify-center mb-6 group-hover:bg-emerald-500/20 transition-colors">
                        <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Hızlı Kurulum</h3>
                    <p class="text-gray-400 leading-relaxed">APK dosyasını indirin, kurun ve kazanmaya hemen başlayın.
                        Karmaşık ayarlar yok.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Download Section -->
    <section id="download" class="py-24 relative overflow-hidden">
        <div class="absolute inset-0 bg-emerald-600/5"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <h2 class="text-3xl md:text-5xl font-bold mb-6">Oyuna Hakim Olun</h2>
            <p class="text-xl text-gray-400 mb-10 max-w-2xl mx-auto">Mobil uygulamamızı şimdi indirin ve yapay zeka
                gücünü cebinizde taşıyın.</p>

            <div class="p-8 bg-gray-900 rounded-2xl border border-white/10 max-w-md mx-auto shadow-2xl">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center gap-4">
                        <div class="h-16 w-16 bg-gray-800 p-2 rounded-xl flex items-center justify-center">
                            <img src="{{ asset('images/alvexa-logo2.png') }}" alt="Alvexa Logo"
                                class="h-full w-auto object-contain">
                        </div>
                        <div class="text-left">
                            <div class="font-bold text-lg">Alvexa AI App</div>
                            <div class="text-xs text-gray-400">Versiyon {{ $latestVersion->version_code ?? '1.0.0' }}</div>
                        </div>
                    </div>
                    <a href="{{ route('download.android') }}"
                        class="bg-emerald-600 hover:bg-emerald-500 text-white px-6 py-2 rounded-lg text-sm font-semibold transition-colors">
                        İndir (APK)
                    </a>
                </div>
                <div class="text-xs text-gray-500">
                    Android 8.0 ve üzeri cihazlar ile uyumludur.
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    @include('layouts.partials.footer')

    @if(session('success'))
        <div
            class="fixed bottom-4 right-4 bg-emerald-600 text-white px-6 py-4 rounded-xl shadow-2xl animate-fade-in-up z-50">
            {{ session('success') }}
        </div>
        <script>         setTimeout(() => { document.querySelector('.fixed.bottom-4').remove(); }, 5000);
        </script>
    @endif

</body>

</html>