<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Alvexa') }} - Bize Ulaşın</title>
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
    </style>
</head>

<body
    class="bg-gray-950 text-white antialiased selection:bg-emerald-500 selection:text-white flex flex-col min-h-screen">

    @include('layouts.partials.header')

    <main class="flex-grow flex items-center justify-center relative pt-20 pb-12">
        <div class="absolute inset-0 hero-gradient pointer-events-none"></div>

        <div class="relative w-full max-w-2xl px-4 sm:px-6 lg:px-8 z-10">
            <div class="text-center mb-10">
                <h1 class="text-4xl font-bold mb-4">Bize Ulaşın</h1>
                <p class="text-gray-400">Sorularınız veya geri bildirimleriniz için aşağıdaki formu doldurabilirsiniz.
                </p>
            </div>

            <div
                class="bg-gray-900 border border-white/10 rounded-2xl p-8 shadow-2xl relative bg-gradient-to-b from-gray-900 to-gray-800">
                <form action="{{ route('contact.store') }}" method="POST">
                    @csrf
                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-200 mb-2">Adınız Soyadınız</label>
                                <input type="text" name="name"
                                    class="w-full bg-gray-950/50 border border-white/10 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-colors"
                                    value="{{ auth()->check() ? auth()->user()->name : '' }}" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-200 mb-2">E-posta Adresiniz</label>
                                <input type="email" name="email"
                                    class="w-full bg-gray-950/50 border border-white/10 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-colors"
                                    value="{{ auth()->check() ? auth()->user()->email : '' }}" required>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-200 mb-2">Telefon (Opsiyonel)</label>
                            <input type="text" name="phone"
                                class="w-full bg-gray-950/50 border border-white/10 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-colors"
                                value="{{ auth()->check() ? auth()->user()->phone : '' }}">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-200 mb-2">Mesajınız</label>
                            <textarea name="message" rows="5"
                                class="w-full bg-gray-950/50 border border-white/10 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-colors"
                                required></textarea>
                        </div>
                    </div>

                    <div class="mt-8">
                        <button type="submit"
                            class="w-full bg-emerald-600 hover:bg-emerald-500 text-white py-4 rounded-xl font-medium transition-all shadow-lg shadow-emerald-900/20 transform hover:-translate-y-0.5 text-lg">
                            Gönder
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    @include('layouts.partials.footer')

    @if(session('success'))
        <div
            class="fixed bottom-4 right-4 bg-emerald-600 text-white px-6 py-4 rounded-xl shadow-2xl animate-fade-in-up z-50">
            {{ session('success') }}
        </div>
        <script>
            setTimeout(() => { document.querySelector('.fixed.bottom-4').remove(); }, 5000);
        </script>
    @endif
</body>

</html>