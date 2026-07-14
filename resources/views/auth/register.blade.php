<x-guest-layout>
    <div class="mb-6 md:mb-8 text-center">
        <h2 class="text-xl md:text-2xl font-bold text-gray-900 tracking-tight">Buat Akun Baru</h2>
        <p class="text-xs md:text-sm text-gray-500 mt-1.5">Silakan lengkapi data di bawah ini untuk mendaftar</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4 md:space-y-5">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Nama Lengkap')" class="text-gray-700 font-medium text-sm" />
            <x-text-input id="name" class="block mt-1 w-full bg-gray-50 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl px-4 py-2.5 md:py-3 text-sm md:text-base transition duration-150 shadow-sm" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Masukkan nama lengkap" />
            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" class="text-gray-700 font-medium text-sm" />
            <x-text-input id="email" class="block mt-1 w-full bg-gray-50 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl px-4 py-2.5 md:py-3 text-sm md:text-base transition duration-150 shadow-sm" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="contoh@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <!-- Password  -->
        <div x-data="{ showPassword: false }">
            <x-input-label for="password" :value="__('Kata Sandi')" class="text-gray-700 font-medium text-sm" />

            <div class="relative mt-1">
                <x-text-input id="password" class="block mt-1 w-full bg-gray-50 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl pl-4 pr-12 py-2.5 md:py-3 text-sm md:text-base transition duration-150 shadow-sm" x-bind:type="showPassword ? 'text' : 'password'" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter" />
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div x-data="{ showConfirmPassword: false }">
            <x-input-label for="password_confirmation" :value="__('Konfirmasi Kata Sandi')" class="text-gray-700 font-medium text-sm" />

            <div class="relative mt-1">
                <x-text-input id="password_confirmation" class="block mt-1 w-full bg-gray-50 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl pl-4 pr-12 py-2.5 md:py-3 text-sm md:text-base transition duration-150 shadow-sm" x-bind:type="showConfirmPassword ? 'text' : 'password'" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi kata sandi" />
                </span>
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <x-primary-button class="w-full justify-center py-3 text-sm md:text-base font-semibold rounded-xl bg-indigo-600 hover:bg-indigo-700 focus:ring-offset-2 focus:ring-indigo-500 transition-all duration-200 shadow-md shadow-indigo-100">
                {{ __('Daftar Sekarang') }}
            </x-primary-button>
        </div>

        <!-- Login Link -->
        <div class="text-center pt-2">
            <p class="text-xs md:text-sm text-gray-600">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-semibold text-indigo-600 hover:text-indigo-800 transition duration-150">Log in di sini</a>
            </p>
        </div>
    </form>
</x-guest-layout>