<x-guest-layout :hideLogo="true">
    <div class="mb-4 text-sm text-gray-400">
        Şifrenizi mi unuttunuz? Sorun değil. Sadece bize e-posta adresinizi bildirin ve size yeni bir şifre seçmenize
        olanak sağlayacak bir şifre sıfırlama bağlantısını e-posta ile gönderelim.
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="E-posta Adresi" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required
                autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button class="bg-emerald-600 hover:bg-emerald-500 focus:bg-emerald-700 active:bg-emerald-900">
                Şifre Sıfırlama Bağlantısı Gönder
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>