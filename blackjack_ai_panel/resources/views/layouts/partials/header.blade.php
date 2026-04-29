<nav class="fixed w-full z-50 glass-nav transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <div class="flex-shrink-0 flex items-center gap-3">
                <a href="{{ url('/') }}">
                    <img class="h-12 w-auto" src="{{ asset('images/alvexa-logo.png') }}" alt="Alvexa Logo">
                </a>
            </div>
            <div class="hidden md:block">
                <div class="ml-10 flex items-baseline space-x-8">
                    <a href="{{ url('/#home') }}"
                        class="hover:text-emerald-400 transition-colors px-3 py-2 rounded-md text-sm font-medium">Ana
                        Sayfa</a>
                    <a href="{{ url('/#features') }}"
                        class="hover:text-emerald-400 transition-colors px-3 py-2 rounded-md text-sm font-medium">Özellikler</a>
                    <a href="{{ url('/#download') }}"
                        class="hover:text-emerald-400 transition-colors px-3 py-2 rounded-md text-sm font-medium">İndir</a>
                    <a href="{{ route('contact') }}"
                        class="hover:text-emerald-400 transition-colors px-3 py-2 rounded-md text-sm font-medium">Bize
                        Ulaşın</a>
                </div>
            </div>
            <div class="hidden md:block">
                @auth
                    <div class="relative" x-data="{ open: false }" @click.away="open = false">
                        <button @click="open = !open"
                            class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2 rounded-full text-sm font-medium transition-all shadow-lg shadow-emerald-900/20 flex items-center gap-2">
                            <span>{{ Auth::user()->name }}</span>
                            <svg class="w-4 h-4 transition-transform duration-200" :class="{'rotate-180': open}" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                                </path>
                            </svg>
                        </button>

                        <div x-show="open" style="display: none;" x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="transform opacity-0 scale-95"
                            x-transition:enter-end="transform opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="transform opacity-100 scale-100"
                            x-transition:leave-end="transform opacity-0 scale-95"
                            class="absolute right-0 mt-2 w-48 bg-gray-900 rounded-xl shadow-xl py-2 border border-white/10 z-50">
                            @if(auth()->user()->is_admin)
                                <a href="{{ route('admin.dashboard') }}"
                                    class="block px-4 py-2 text-sm text-gray-300 hover:bg-white/5 hover:text-emerald-400 transition-colors">
                                    Admin Panel
                                </a>
                            @endif
                            <a href="{{ route('dashboard') }}"
                                class="block px-4 py-2 text-sm text-gray-300 hover:bg-white/5 hover:text-white transition-colors">
                                Profilim
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="block w-full text-left px-4 py-2 text-sm text-gray-300 hover:bg-white/5 hover:text-red-400 transition-colors">
                                    Çıkış Yap
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}"
                        class="text-gray-300 hover:text-white mr-4 text-sm font-medium transition-colors">Giriş Yap</a>
                    <a href="{{ route('register') }}"
                        class="bg-white/10 hover:bg-white/20 border border-white/10 text-white px-6 py-2 rounded-full text-sm font-medium transition-all backdrop-blur-sm">Kayıt
                        Ol</a>
                @endauth
            </div>
        </div>
    </div>
</nav>