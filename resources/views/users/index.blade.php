<x-layouts.app title="Pengguna">
    <x-ui.page-header title="Pengguna" subtitle="Akun admin, petugas inspeksi, dan viewer." :breadcrumbs="['Master data', 'Pengguna']">
        <x-slot:actions>
            <x-ui.button :href="route('users.create')" icon="plus">Tambah pengguna</x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <form class="mb-4 max-w-sm">
        <x-form.input name="q" :value="request('q')" icon="search" placeholder="Cari nama atau username…" />
    </form>

    <x-ui.responsive-list :empty="$users->isEmpty()" empty-icon="users" empty-title="Tidak ada pengguna" :footer="$users->hasPages() ? $users->links() : null">
        <x-slot:table>
            <thead class="bg-slate-50/80"><tr><th>Nama</th><th>Peran</th><th>Kontak</th><th>Inspeksi</th><th>Login terakhir</th><th></th></tr></thead>
            <tbody>
                @foreach ($users as $user)
                    <tr @class(['opacity-60' => ! $user->is_active])>
                        <td>
                            <div class="flex items-center gap-3">
                                <x-ui.avatar :user="$user" />
                                <div>
                                    <p class="font-semibold text-slate-900">{{ $user->name }} @if ($user->is(auth()->user()))<span class="text-xs font-medium text-slate-400">(Anda)</span>@endif</p>
                                    <p class="text-xs text-slate-500">{{ '@'.$user->username }}</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <x-ui.badge :tone="$user->role->tone()">{{ $user->role->label() }}</x-ui.badge>
                            @unless ($user->is_active)<x-ui.badge>Nonaktif</x-ui.badge>@endunless
                        </td>
                        <td class="text-slate-600">{{ $user->email ?? $user->phone ?? '—' }}</td>
                        <td class="font-semibold text-slate-800">{{ $user->inspections_count }}</td>
                        <td class="text-slate-500">{{ $user->last_login_at?->diffForHumans() ?? 'Belum pernah' }}</td>
                        <td>
                            <div class="flex justify-end gap-1">
                                <x-ui.button variant="ghost" size="sm" icon="pencil" :href="route('users.edit', $user)">Ubah</x-ui.button>
                                @unless ($user->is(auth()->user()))
                                    <x-ui.delete-button :action="route('users.destroy', $user)" confirm="Hapus {{ $user->name }}? Jika punya riwayat inspeksi, akun hanya dinonaktifkan." />
                                @endunless
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </x-slot:table>
        <x-slot:cards>
            @foreach ($users as $user)
                <a href="{{ route('users.edit', $user) }}" @class(['flex items-center gap-3 p-4', 'opacity-60' => ! $user->is_active])>
                    <x-ui.avatar :user="$user" />
                    <div class="min-w-0 flex-1">
                        <p class="font-bold text-slate-900">{{ $user->name }}</p>
                        <p class="text-xs text-slate-500">{{ '@'.$user->username }} · {{ $user->inspections_count }} inspeksi</p>
                    </div>
                    <x-ui.badge :tone="$user->is_active ? $user->role->tone() : 'slate'">{{ $user->is_active ? $user->role->label() : 'Nonaktif' }}</x-ui.badge>
                </a>
            @endforeach
        </x-slot:cards>
    </x-ui.responsive-list>
</x-layouts.app>
