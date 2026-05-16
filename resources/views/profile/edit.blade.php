<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-500">User Profile</p>
                <h2 class="text-3xl font-bold tracking-tight text-slate-900">
                    {{ __('Profile Settings') }}
                </h2>
            </div>
            <p class="max-w-2xl text-sm leading-7 text-slate-500">Kelola informasi akun, ubah password, dan atur keamanan
                akun Anda dalam tampilan yang konsisten dengan area user.</p>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div class="grid gap-6 xl:grid-cols-[0.9fr_1.1fr]">
            <div
                class="rounded-[1.75rem] border border-slate-200 bg-[linear-gradient(180deg,#1a365d_0%,#0f172a_100%)] p-8 text-white shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-[0.3em] text-blue-200">Account Center</p>
                <h3 class="mt-3 text-3xl font-bold">Atur data akun dengan cepat</h3>
                <p class="mt-4 text-sm leading-7 text-blue-100">Halaman profile mengikuti bahasa visual storefront user:
                    kartu terang, radius besar, dan hirarki informasi yang lebih rapi.</p>

                <div class="mt-8 space-y-3 text-sm text-blue-100">
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                        <p class="font-semibold text-white">Informasi Profil</p>
                        <p class="mt-1 leading-6">Perbarui nama dan email yang digunakan saat login.</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                        <p class="font-semibold text-white">Keamanan</p>
                        <p class="mt-1 leading-6">Gunakan password baru yang kuat dan aman.</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                        <p class="font-semibold text-white">Danger Zone</p>
                        <p class="mt-1 leading-6">Hapus akun jika memang sudah tidak digunakan lagi.</p>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="rounded-[1.75rem] border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    <div class="max-w-2xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <div class="rounded-[1.75rem] border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    <div class="max-w-2xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                <div class="rounded-[1.75rem] border border-rose-100 bg-rose-50/40 p-6 shadow-sm sm:p-8">
                    <div class="max-w-2xl">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
