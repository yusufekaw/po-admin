{{-- resources/views/livewire/master-operasional/trayek.blade.php --}}
<div class="space-y-6">
    @if (session('success')) <div class="p-3 bg-green-100 text-green-700 rounded">{{ session('success') }}</div> @endif

    <div class="border rounded p-4">
        <h3 class="font-semibold mb-3">{{ $editId ? 'Edit Trayek' : 'Tambah Trayek' }}</h3>
        <form wire:submit="save" class="grid grid-cols-2 md:grid-cols-5 gap-2 items-start">
            <div>
                <input type="text" wire:model="nama" placeholder="Nama Trayek" class="border rounded px-3 py-2 w-full">
                @error('nama') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            <div>
                <input type="text" wire:model="asal" placeholder="Asal" class="border rounded px-3 py-2 w-full">
                @error('asal') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            <div>
                <input type="text" wire:model="tujuan" placeholder="Tujuan" class="border rounded px-3 py-2 w-full">
                @error('tujuan') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            <div>
                <input type="text" wire:model="layanan" placeholder="Layanan" class="border rounded px-3 py-2 w-full">
                @error('layanan') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            <div class="flex gap-2">
                <input type="text" wire:model="kelas" placeholder="Kelas" class="border rounded px-3 py-2 w-full">
            </div>
        </form>
        <div class="mt-2">
            <button wire:click="save" class="bg-blue-600 text-white px-4 py-2 rounded">{{ $editId ? 'Update' : 'Simpan' }}</button>
            @if ($editId)
                <button wire:click="cancelEdit" class="px-4 py-2 rounded border">Batal</button>
            @endif
        </div>
    </div>

    <table class="w-full border text-sm">
        <thead>
            <tr class="bg-gray-100">
                <th class="p-2 text-left">Nama</th>
                <th class="p-2 text-left">Asal</th>
                <th class="p-2 text-left">Tujuan</th>
                <th class="p-2 text-left">Layanan</th>
                <th class="p-2 text-left">Kelas</th>
                <th class="p-2 w-56">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($trayeks as $t)
                <tr class="border-t">
                    <td class="p-2">{{ $t->nama }}</td>
                    <td class="p-2">{{ $t->asal }}</td>
                    <td class="p-2">{{ $t->tujuan }}</td>
                    <td class="p-2">{{ $t->layanan }}</td>
                    <td class="p-2">{{ $t->kelas }}</td>
                    <td class="p-2 space-x-2">
                        <a href="{{ route('master-operasional.trayek.rute-tarif', $t->id) }}" class="text-green-600">Kelola Rute & Tarif</a>
                        <button wire:click="edit({{ $t->id }})" class="text-blue-600">Edit</button>
                        <button wire:click="delete({{ $t->id }})" wire:confirm="Yakin hapus trayek ini? Rute & tarif terkait ikut terhapus." class="text-red-600">Hapus</button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-3 text-center text-gray-400">Belum ada data</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $trayeks->links() }}
</div>