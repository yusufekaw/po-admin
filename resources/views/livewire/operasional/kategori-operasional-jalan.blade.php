{{-- resources/views/livewire/master-operasional/kategori-operasional-jalan.blade.php --}}
<div class="space-y-6">
    @if (session('success')) <div class="p-3 bg-green-100 text-green-700 rounded">{{ session('success') }}</div> @endif

    <div class="border rounded p-4">
        <h3 class="font-semibold mb-3">{{ $editId ? 'Edit Kategori' : 'Tambah Kategori Operasional Jalan' }}</h3>
        <form wire:submit="save" class="flex gap-2 items-start">
            <div class="flex-1">
                <input type="text" wire:model="nama" placeholder="Nama Kategori" class="border rounded px-3 py-2 w-full">
                @error('nama') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">{{ $editId ? 'Update' : 'Simpan' }}</button>
            @if ($editId)
                <button type="button" wire:click="cancelEdit" class="px-4 py-2 rounded border">Batal</button>
            @endif
        </form>
    </div>

    <table class="w-full border text-sm">
        <thead><tr class="bg-gray-100"><th class="p-2 text-left">Nama</th><th class="p-2 w-32">Aksi</th></tr></thead>
        <tbody>
            @forelse ($kategoris as $k)
                <tr class="border-t">
                    <td class="p-2">{{ $k->nama }}</td>
                    <td class="p-2 space-x-2">
                        <button wire:click="edit({{ $k->id }})" class="text-blue-600">Edit</button>
                        <button wire:click="delete({{ $k->id }})" wire:confirm="Yakin hapus kategori ini?" class="text-red-600">Hapus</button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="2" class="p-3 text-center text-gray-400">Belum ada data</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $kategoris->links() }}
</div>
