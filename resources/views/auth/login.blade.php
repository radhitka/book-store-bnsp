<x-guest-layout>
    <div class="mx-auto w-full max-w-md">
        <p class="text-xs font-semibold uppercase tracking-[0.35em] text-slate-500">Welcome Back</p>
        <h2 class="mt-3 text-4xl font-bold tracking-tight text-slate-900">Login ke akun Anda</h2>
        <p class="mt-3 text-sm leading-7 text-slate-500">Masuk untuk mengakses cart, checkout, dan dashboard user. Jika
            akun Anda admin, sistem akan mengarahkan ke panel admin.</p>

        <x-auth-session-status
            class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700"
            :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
            @csrf

            <div>
                <x-input-label for="email" :value="__('Email')" class="text-sm font-semibold text-slate-700" />
                <x-text-input id="email" class="mt-2 block w-full rounded-2xl border-slate-200 px-4 py-3"
                    type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm" />
            </div>

            <div>
                <x-input-label for="password" :value="__('Password')" class="text-sm font-semibold text-slate-700" />
                <x-text-input id="password" class="mt-2 block w-full rounded-2xl border-slate-200 px-4 py-3"
                    type="password" name="password" required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm" />
            </div>

            <div class="flex items-center justify-between gap-4">
                @if (Route::has('password.request'))
                    <a class="text-sm font-medium text-[#1a365d] hover:text-[#002045]"
                        href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif
                <a class="text-sm text-slate-500 hover:text-slate-700" href="{{ route('register') }}">Belum punya
                    akun?</a>
            </div>

            <button type="submit"
                class="w-full rounded-full bg-[#1a365d] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#002045]">
                {{ __('Log in') }}
            </button>
        </form>
    </div>
</x-guest-layout>
