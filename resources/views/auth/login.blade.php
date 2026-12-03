
<x-guest-layout>

    <div class="mb-8 text-center">
        <span class="inline-flex rounded-full bg-[#EDF3ED] px-4 py-2 text-xs font-bold uppercase tracking-wider text-[#2F5D3A]">
            Welcome Back
        </span>

        <h2 class="mt-5 text-3xl font-extrabold tracking-tight text-[#2F5D3A] sm:text-4xl">
            Selamat Datang!
        </h2>

        <p class="mt-3 text-sm leading-relaxed text-[#7B887E]">
            Masuk ke akun ADOPET dan temukan sahabat terbaikmu.
        </p>
    </div>

    <x-auth-session-status class="mb-5 rounded-xl bg-[#EDF3ED] px-4 py-3 text-sm text-[#2F5D3A]" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" value="Alamat Email" class="mb-2 font-semibold text-[#34483A]" />

            <x-text-input
                id="email"
                class="block w-full rounded-xl border-[#E1E8E0] px-4 py-3 text-sm shadow-sm focus:border-[#2F5D3A] focus:ring-[#2F5D3A]"
                type="email"
                name="email"
                :value="old('email')"
                placeholder="nama@email.com"
                required
                autofocus
                autocomplete="username"
            />

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" value="Password" class="mb-2 font-semibold text-[#34483A]" />

            <x-text-input
                id="password"
                class="block w-full rounded-xl border-[#E1E8E0] px-4 py-3 text-sm shadow-sm focus:border-[#2F5D3A] focus:ring-[#2F5D3A]"
                type="password"
                name="password"
                placeholder="Masukkan password"
                required
                autocomplete="current-password"
            />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex flex-col gap-3 text-sm sm:flex-row sm:items-center sm:justify-between">
            <label for="remember_me" class="inline-flex items-center gap-2 text-[#69776D]">
                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    class="rounded border-[#C8D5C8] text-[#2F5D3A] shadow-sm focus:ring-[#2F5D3A]"
                >
                Ingat saya
            </label>

            @if (Route::has('password.request'))
                <a
                    href="{{ route('password.request') }}"
                    class="font-semibold text-[#2F5D3A] transition hover:text-[#A67C52]"
                >
                    Lupa password?
                </a>
            @endif
        </div>

        {{-- Google reCAPTCHA --}}
        <div class="flex flex-col items-center gap-2">
            <div
                class="g-recaptcha"
                data-sitekey="{{ config('services.recaptcha.site_key') }}">
            </div>

            <x-input-error :messages="$errors->get('g-recaptcha-response')" />
            <x-input-error :messages="$errors->get('captcha')" />
        </div>

        <button
            type="submit"
            class="flex w-full items-center justify-center rounded-xl bg-[#2F5D3A] px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-[#2F5D3A]/15 transition duration-200 hover:-translate-y-0.5 hover:bg-[#1F4128] focus:outline-none focus:ring-2 focus:ring-[#2F5D3A] focus:ring-offset-2"
        >
            Masuk ke Akun
            <span class="ml-2">→</span>
        </button>
    </form>

    @if (Route::has('register'))
        <div class="mt-7 border-t border-[#EDF0EB] pt-6 text-center">
            <p class="text-sm text-[#7B887E]">
                Belum punya akun?
                <a
                    href="{{ route('register') }}"
                    class="font-bold text-[#2F5D3A] transition hover:text-[#A67C52]"
                >
                    Daftar sekarang
                </a>
            </p>
        </div>
    @endif

    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

</x-guest-layout>
