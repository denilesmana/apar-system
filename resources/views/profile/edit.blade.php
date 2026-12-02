<x-layouts.app title="Profil">
    <x-ui.page-header title="Profil & password" :breadcrumbs="['Profil']" />

    <div class="grid max-w-5xl gap-6 lg:grid-cols-3">
        <div class="flex flex-col items-center rounded-2xl bg-white p-6 text-center shadow-card ring-1 ring-slate-200/70">
            <x-ui.avatar :user="$user" size="lg" class="size-20 text-2xl" />
            <p class="mt-4 text-lg font-extrabold text-slate-900">{{ $user->name }}</p>
            <p class="text-sm text-slate-500">{{ '@'.$user->username }}</p>
            <x-ui.badge :tone="$user->role->tone()" class="mt-3">{{ $user->role->label() }}</x-ui.badge>
            <p class="mt-3 text-xs text-slate-500">{{ $user->role->description() }}</p>

            <form method="POST" action="{{ route('logout') }}" class="mt-6 w-full border-t border-slate-100 pt-4">
                @csrf
                <x-ui.button type="submit" variant="danger" icon="log-out" class="w-full">Keluar</x-ui.button>
            </form>
        </div>

        <div class="min-w-0 space-y-6 lg:col-span-2">
            <x-ui.card title="Data diri" icon="user">
                <form method="POST" action="{{ route('profile.update') }}" class="grid gap-4 sm:grid-cols-2">
                    @csrf @method('PUT')
                    <x-form.input name="name" label="Nama lengkap" :value="$user->name" required class="sm:col-span-2" />
                    <x-form.input name="email" type="email" label="Email" :value="$user->email" />
                    <x-form.input name="phone" label="No. HP" :value="$user->phone" inputmode="tel" />
                    <div class="sm:col-span-2 sm:text-right"><x-ui.button type="submit" icon="check">Simpan</x-ui.button></div>
                </form>
            </x-ui.card>

            <x-ui.card title="Ganti password" icon="lock">
                <form method="POST" action="{{ route('profile.password') }}" class="grid gap-4 sm:grid-cols-2">
                    @csrf @method('PUT')
                    <x-form.input name="current_password" type="password" label="Password saat ini" autocomplete="current-password" required class="sm:col-span-2" />
                    <x-form.input name="password" type="password" label="Password baru" autocomplete="new-password" required />
                    <x-form.input name="password_confirmation" type="password" label="Ulangi password baru" autocomplete="new-password" required />
                    <div class="sm:col-span-2 sm:text-right"><x-ui.button type="submit" icon="check">Ganti password</x-ui.button></div>
                </form>
            </x-ui.card>
        </div>
    </div>
</x-layouts.app>
