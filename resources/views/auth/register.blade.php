<x-guest-layout>
    <div class="mx-auto w-full max-w-md">
        <p class="text-xs font-semibold uppercase tracking-[0.35em] text-slate-500">Create Account</p>
        <h2 class="mt-3 text-4xl font-bold tracking-tight text-slate-900">Daftar akun baru</h2>
        <p class="mt-3 text-sm leading-7 text-slate-500">Buat akun user untuk mulai belanja buku, menyimpan cart, dan
            melihat riwayat pesanan.</p>

        <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-5">
            @csrf

            <div>
                <x-input-label for="name" :value="__('Name')" class="text-sm font-semibold text-slate-700" />
                <x-text-input id="name" class="mt-2 block w-full rounded-2xl border-slate-200 px-4 py-3"
                    type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-2 text-sm" />
            </div>

            <div>
                <x-input-label for="email" :value="__('Email')" class="text-sm font-semibold text-slate-700" />
                <x-text-input id="email" class="mt-2 block w-full rounded-2xl border-slate-200 px-4 py-3"
                    type="email" name="email" :value="old('email')" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm" />
            </div>

            <div>
                <x-input-label for="password" :value="__('Password')" class="text-sm font-semibold text-slate-700" />
                <x-text-input id="password" class="mt-2 block w-full rounded-2xl border-slate-200 px-4 py-3"
                    type="password" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm" />
            </div>

            <div>
                <x-input-label for="password_confirmation" :value="__('Confirm Password')"
                    class="text-sm font-semibold text-slate-700" />
                <x-text-input id="password_confirmation"
                    class="mt-2 block w-full rounded-2xl border-slate-200 px-4 py-3" type="password"
                    name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-sm" />
            </div>

            <div class="flex items-center justify-between gap-4">
                <a class="text-sm text-slate-500 hover:text-slate-700" href="{{ route('login') }}">Sudah punya akun?</a>
                <button type="submit"
                    class="rounded-full bg-[#1a365d] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#002045]">
                    {{ __('Register') }}
                </button>
            </div>
        </form>
    </div>
</x-guest-layout>
