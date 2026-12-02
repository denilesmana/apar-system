@php
    $editing = $user->exists;
    $self = $editing && $user->is(auth()->user());
@endphp

<x-layouts.app :title="$editing ? 'Ubah pengguna' : 'Tambah pengguna'">
    <x-ui.page-header :title="$editing ? 'Ubah '.$user->name : 'Tambah pengguna'" :back="route('users.index')" :breadcrumbs="['Pengguna' => route('users.index'), $editing ? 'Ubah' : 'Tambah']" />

    <form method="POST" action="{{ $editing ? route('users.update', $user) : route('users.store') }}" class="max-w-4xl">
        @csrf
        @if ($editing) @method('PUT') @endif

        <x-ui.card>
            <x-ui.section title="Data akun" description="Username dipakai untuk login. Gunakan huruf kecil tanpa spasi.">
                <x-form.input name="name" label="Nama lengkap" :value="$user->name" required />
                <x-form.input name="username" label="Username" :value="$user->username" autocapitalize="none" required />
                <x-form.input name="email" type="email" label="Email" :value="$user->email" hint="Admin perlu email untuk menerima pengingat kadaluarsa." />
                <x-form.input name="phone" label="No. HP" :value="$user->phone" inputmode="tel" />
            </x-ui.section>

            <x-ui.section title="Peran" description="Menentukan menu dan aksi yang bisa diakses.">
                @if ($self)
                    <p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-600 sm:col-span-2">Anda tidak bisa mengubah peran dan status akun sendiri.</p>
                @else
                    <div class="grid gap-3 sm:col-span-2 sm:grid-cols-3">
                        @foreach ($roles as $role)
                            <x-form.radio-card name="role" :value="$role->value" :title="$role->label()" :description="$role->description()"
                                :checked="old('role', $user->role?->value) === $role->value" />
                        @endforeach
                    </div>
                    @error('role')<p class="text-sm text-rose-600 sm:col-span-2">{{ $message }}</p>@enderror
                    <x-form.toggle name="is_active" label="Akun aktif" description="Akun nonaktif tidak bisa login." :checked="$user->is_active" class="sm:col-span-2" />
                @endif
            </x-ui.section>

            <x-ui.section title="Password" :description="$editing ? 'Kosongkan jika tidak ingin mengganti password.' : 'Minimal 8 karakter.'">
                <x-form.input name="password" type="password" label="Password" autocomplete="new-password" :required="! $editing" />
                <x-form.input name="password_confirmation" type="password" label="Ulangi password" autocomplete="new-password" :required="! $editing" />
            </x-ui.section>
        </x-ui.card>

        <div class="mt-5 flex justify-end gap-2">
            <x-ui.button variant="ghost" :href="route('users.index')">Batal</x-ui.button>
            <x-ui.button type="submit" icon="check">Simpan</x-ui.button>
        </div>
    </form>
</x-layouts.app>
