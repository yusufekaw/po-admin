{{-- resources/views/livewire/master-office/divisi-jabatan.blade.php --}}
<div class="space-y-8">

    @if (session('success'))
        <div class="p-3 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="p-3 bg-red-100 text-red-700 rounded">{{ session('error') }}</div>
    @endif

    {{-- FORM DIVISI --}}
    <div class="border rounded p-4">
        <h3 class="font-semibold mb-3">{{ $editDivisiId ? 'Edit Divisi' : 'Tambah Divisi' }}</h3>
        <form wire:submit="saveDivisi" class="flex gap-2 items-start">
            <div class="flex-1">
                <input type="text" wire:model="nama_divisi" placeholder="Nama Divisi"
                       class="border rounded px-3 py-2 w-full">
                @error('nama_divisi') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
                {{ $editDivisiId ? 'Update' : 'Simpan' }}
            </button>
            @if ($editDivisiId)
                <button type="button" wire:click="cancelEditDivisi" class="px-4 py-2 rounded border">Batal</button>
            @endif
        </form>
    </div>

    {{-- FORM JABATAN --}}
    <div class="border rounded p-4">
        <h3 class="font-semibold mb-3">{{ $editJabatanId ? 'Edit Jabatan' : 'Tambah Jabatan' }}</h3>
        <form wire:submit="saveJabatan" class="flex gap-2 items-start">
            <div class="flex-1">
                <select wire:model="jabatan_divisi_id" class="border rounded px-3 py-2 w-full">
                    <option value="">-- Pilih Divisi --</option>
                    @foreach ($divisis as $d)
                        <option value="{{ $d->id }}">{{ $d->nama }}</option>
                    @endforeach
                </select>
                @error('jabatan_divisi_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div class="flex-1">
                <input type="text" wire:model="nama_jabatan" placeholder="Nama Jabatan"
                       class="border rounded px-3 py-2 w-full">
                @error('nama_jabatan') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
                {{ $editJabatanId ? 'Update' : 'Simpan' }}
            </button>
            @if ($editJabatanId)
                <button type="button" wire:click="cancelEditJabatan" class="px-4 py-2 rounded border">Batal</button>
            @endif
        </form>
    </div>

    {{-- TABEL DIVISI --}}
    <div>
        <h3 class="font-semibold mb-2">Daftar Divisi</h3>
        <table class="w-full border text-sm">
            <thead>
                <tr class="bg-gray-100">
                    <th class="p-2 text-left">Nama Divisi</th>
                    <th class="p-2 w-32">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($divisis as $d)
                    <tr class="border-t">
                        <td class="p-2">{{ $d->nama }}</td>
                        <td class="p-2 space-x-2">
                            <button wire:click="editDivisi({{ $d->id }})" class="text-blue-600">Edit</button>
                            <button wire:click="deleteDivisi({{ $d->id }})"
                                    wire:confirm="Yakin hapus divisi ini?"
                                    class="text-red-600">Hapus</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="2" class="p-3 text-center text-gray-400">Belum ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- TABEL JABATAN --}}
    <div>
        <h3 class="font-semibold mb-2">Daftar Jabatan</h3>
        <table class="w-full border text-sm">
            <thead>
                <tr class="bg-gray-100">
                    <th class="p-2 text-left">Nama Jabatan</th>
                    <th class="p-2 text-left">Divisi</th>
                    <th class="p-2 w-32">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($jabatans as $j)
                    <tr class="border-t">
                        <td class="p-2">{{ $j->nama }}</td>
                        <td class="p-2">{{ $j->divisi->nama ?? '-' }}</td>
                        <td class="p-2 space-x-2">
                            <button wire:click="editJabatan({{ $j->id }})" class="text-blue-600">Edit</button>
                            <button wire:click="deleteJabatan({{ $j->id }})"
                                    wire:confirm="Yakin hapus jabatan ini?"
                                    class="text-red-600">Hapus</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="p-3 text-center text-gray-400">Belum ada data</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $jabatans->links() }}
    </div>
</div>