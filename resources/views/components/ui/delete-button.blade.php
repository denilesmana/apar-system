@props(['action', 'confirm' => 'Yakin ingin menghapus data ini?', 'label' => 'Hapus'])

<form method="POST" action="{{ $action }}" data-confirm="{{ $confirm }}" {{ $attributes }}>
    @csrf
    @method('DELETE')
    <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg px-2 py-1.5 text-sm font-semibold text-rose-600 hover:bg-rose-50">
        <x-icon name="trash-2" class="size-4" />
        <span>{{ $label }}</span>
    </button>
</form>
