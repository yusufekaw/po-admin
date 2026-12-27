{{-- resources/views/livewire/master-operasional/trayek-rute-tarif.blade.php --}}
<div>
    <h1 class="text-xl font-bold mb-1">Kelola Rute & Tarif</h1>
    <p class="text-gray-500 mb-6">Trayek: {{ $trayek->nama }} ({{ $trayek->asal }} - {{ $trayek->tujuan }})</p>

    @if (session('success')) <div class="p-3 bg-green-100 text-green-700 rounded mb-4">{{ session('success') }}</div> @endif
    @if (session('error')) <div class="p-3 bg-red-100 text-red-700 rounded mb-4">{{ session('error') }}</div> @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        {{-- KIRI: RUTE --}}
        <div>
            <h3 class="font-semibold mb-3">{{ $editRuteId ? 'Edit Rute' : 'Tambah Rute' }}</h3>
            <form wire:submit="saveRute" class="flex gap-2 items-start mb-4">
                <div class="w-20">
                    <input type="number" wire:model="no_urut" placeholder="No" class="border rounded px-3 py-2 w-full">
                    @error('no_urut') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div class="flex-1">
                    <input type="text" wire:model="lokasi" placeholder="Lokasi" class="border rounded px-3 py-2 w-full">
                    @error('lokasi') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">{{ $editRuteId ? 'Update' : 'Tambah' }}</button>
                @if ($editRuteId)
                    <button type="button" wire:click="cancelEditRute" class="px-3 py-2 rounded border">Batal</button>
                @endif
            </form>

            <table class="w-full border text-sm">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="p-2 w-12">No</th>
                        <th class="p-2 text-left">Lokasi</th>
                        <th class="p-2 w-28">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rutes as $r)
                        <tr class="border-t">
                            <td class="p-2 text-center">{{ $r->no_urut }}</td>
                            <td class="p-2">{{ $r->lokasi }}</td>
                            <td class="p-2 space-x-2">
                                <button wire:click="editRute('{{ $r->id }}')" class="text-blue-600">Edit</button>
                                <button wire:click="deleteRute('{{ $r->id }}')" wire:confirm="Yakin hapus rute ini?" class="text-red-600">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="p-3 text-center text-gray-400">Belum ada rute</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- KANAN: MATRIKS TARIF --}}
        <div>
            <h3 class="font-semibold mb-3">Matriks Tarif</h3>

            @if ($rutes->count() < 2)
                <p class="text-gray-400 text-sm">Tambahkan minimal 2 rute untuk mengatur tarif.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="border text-sm">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="p-2 border"></th>
                                @foreach ($rutes as $col)
                                    <th class="p-2 border">{{ $col->lokasi }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rutes as $row)
                                <tr>
                                    <th class="p-2 border bg-gray-100 text-left">{{ $row->lokasi }}</th>
                                    @foreach ($rutes as $col)
                                        <td class="p-2 border text-center">
                                            @if ($row->no_urut >= $col->no_urut)
                                                <span class="text-gray-300">-</span>
                                            @else
                                                @php
                                                    $key = $row->id . '-' . $col->id;
                                                    $tarif = $tarifs[$key] ?? null;
                                                @endphp
                                                <button
                                                    wire:click="openTarifModal('{{ $row->id }}', '{{ $col->id }}')"
                                                    class="{{ $tarif ? 'text-green-700 font-medium' : 'text-blue-500' }} hover:underline"
                                                >
                                                    {{ $tarif ? 'Rp ' . number_format($tarif->harga, 0, ',', '.') : 'Set Tarif' }}
                                                </button>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p class="text-xs text-gray-400 mt-2">Tarif berlaku 2 arah (misal {{ $rutes->first()->nama }} - {{ $rutes->last()->nama }} sama dengan arah sebaliknya).</p>
            @endif
        </div>
    </div>

    {{-- MODAL INPUT TARIF --}}
@if ($showTarifModal)
    <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
        <div class="bg-white rounded p-6 w-96">
            <h3 class="font-semibold mb-1">Set Tarif</h3>
            <p class="text-sm text-gray-500 mb-4">{{ $tarifAsalNama }} — {{ $tarifTujuanNama }}</p>

            <form wire:submit="saveTarif">
                <input type="number" wire:model="harga" placeholder="Harga Tarif" class="border rounded px-3 py-2 w-full mb-1">
                @error('harga') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror

                <div class="flex gap-2 mt-4">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded flex-1">Simpan</button>
                    @if ($editTarifId)
                        <button type="button" wire:click="deleteTarif" wire:confirm="Yakin hapus tarif ini?" class="bg-red-600 text-white px-4 py-2 rounded">Hapus</button>
                    @endif
                    <button type="button" wire:click="closeTarifModal" class="border px-4 py-2 rounded flex-1">Batal</button>
                </div>
            </form>
        </div>
    </div>
@endif
</div>