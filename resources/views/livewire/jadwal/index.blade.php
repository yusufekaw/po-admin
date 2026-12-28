{{-- resources/views/livewire/penjadwalan/index.blade.php --}}
<div class="space-y-6"
     x-data
     x-on:jadwal-edit.window="window.scrollTo({ top: 0, behavior: 'smooth' })">

    <h1 class="text-xl font-bold">Penjadwalan</h1>

    <p class="text-xs text-red-500">showKruModal: {{ $showKruModal ? 'TRUE' : 'FALSE' }}</p>

    @if (session('success')) <div class="p-3 bg-green-100 text-green-700 rounded">{{ session('success') }}</div> @endif
    @if (session('error')) <div class="p-3 bg-red-100 text-red-700 rounded">{{ session('error') }}</div> @endif

    {{-- FORM GENERATE JADWAL --}}
    <div class="border rounded p-4">
        <h3 class="font-semibold mb-3">{{ $editId ? 'Edit Jadwal' : 'Buat Jadwal' }}</h3>

        <form wire:submit="save" class="grid grid-cols-2 md:grid-cols-6 gap-2 items-start">
            <div>
                <label class="text-xs text-gray-500">Trayek</label>
                <select wire:model="trayek_id" class="border rounded px-3 py-2 w-full">
                    <option value="">-- Trayek --</option>
                    @foreach ($trayeks as $t)
                        <option value="{{ $t->id }}">{{ $t->tujuan.'-'.$t->asal.' '.$t->kelas }}</option>
                    @endforeach
                </select>
                @error('trayek_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="text-xs text-gray-500">Armada</label>
                <select wire:model="armada_id" class="border rounded px-3 py-2 w-full">
                    <option value="">-- Armada --</option>
                    @foreach ($armadas as $a)
                        <option value="{{ $a->id }}">{{ $a->kode }} ({{ $a->nopol }})</option>
                    @endforeach
                </select>
                @error('armada_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="text-xs text-gray-500">Jam</label>
                <input type="time" wire:model="jam" class="border rounded px-3 py-2 w-full">
                @error('jam') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="text-xs text-gray-500">{{ $editId ? 'Tanggal' : 'Dari tanggal' }}</label>
                <input type="date" wire:model="tanggal_mulai" class="border rounded px-3 py-2 w-full">
                @error('tanggal_mulai') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            @unless ($editId)
                <div>
                    <label class="text-xs text-gray-500">Sampai tanggal</label>
                    <input type="date" wire:model="tanggal_selesai" class="border rounded px-3 py-2 w-full">
                    @error('tanggal_selesai') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
            @endunless

            <div class="flex gap-2 items-end h-full">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
                    {{ $editId ? 'Update' : 'Generate' }}
                </button>
                @if ($editId)
                    <button type="button" wire:click="cancelEdit" class="px-3 py-2 rounded border">Batal</button>
                @endif
            </div>
        </form>

        <p class="text-xs text-gray-400 mt-2">
            {{ $editId
                ? 'Mengedit 1 jadwal. Kru diatur lewat tombol Kru di tabel.'
                : 'Jadwal dibuat untuk setiap tanggal dalam rentang, dengan trayek, armada, dan jam yang sama.' }}
        </p>
    </div>

    {{-- FILTER --}}
    <div class="flex gap-2 items-end">
        <div>
            <label class="text-xs text-gray-500">Dari Tanggal</label>
            <input type="date" wire:model.live="filterMulai" class="border rounded px-3 py-2">
        </div>
        <div>
            <label class="text-xs text-gray-500">Sampai Tanggal</label>
            <input type="date" wire:model.live="filterSelesai" class="border rounded px-3 py-2">
        </div>
    </div>

    {{-- TABEL JADWAL --}}
    <table class="w-full border text-sm">
        <thead>
            <tr class="bg-gray-100">
                <th class="p-2 text-left">Tanggal</th>
                <th class="p-2 text-left">Jam</th>
                <th class="p-2 text-left">Trayek</th>
                <th class="p-2 text-left">Armada</th>
                <th class="p-2 text-left">Kru</th>
                <th class="p-2 w-32">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($jadwals as $j)
                <tr class="border-t">
                    <td class="p-2">{{ \Carbon\Carbon::parse($j->tanggal)->format('d/m/Y') }}</td>
                    <td class="p-2">{{ $j->jam }}</td>
                    <td class="p-2">{{ $j->trayek->asal.'-'.$j->trayek->tujuan.' '.$j->trayek->kelas }}</td>
                    <td class="p-2">{{ $j->armada->kode ?? '-' }}</td>
                    <td class="p-2 text-xs">
                        @forelse ($j->kru as $k)
                            <div>{{ ucfirst($k->posisi) }}: {{ $k->sdm->nama ?? '-' }}</div>
                        @empty
                            <span class="text-gray-400">Belum ada kru</span>
                        @endforelse
                    </td>
                    <td class="p-2 space-x-2">
                        <button wire:click="openKruModal('{{ $j->id }}')" class="text-blue-600">Kru</button>
                        <button wire:click="deleteJadwal('{{ $j->id }}')" wire:confirm="Yakin hapus jadwal ini?" class="text-red-600">Hapus</button>
                        <button wire:click="edit('{{ $j->id }}')" class="text-orange-600">Edit</button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-3 text-center text-gray-400">Belum ada jadwal</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $jadwals->links() }}

{{-- MODAL KRU --}}
@if ($showKruModal)
    <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
        <div class="bg-white rounded p-6 w-96">
            <h3 class="font-semibold mb-1">Kru Bertugas</h3>
            <p class="text-sm text-gray-500 mb-4">{{ $kruInfo }}</p>

            <form wire:submit="saveKru" class="space-y-3">
                <div>
                    <label class="text-xs text-gray-500">Driver *</label>
                    <select wire:model="kru_driver" class="border rounded px-3 py-2 w-full">
                        <option value="">-- Pilih Driver --</option>
                        @foreach ($sdmList as $s)
                            <option value="{{ $s->id }}">{{ $s->nama }}</option>
                        @endforeach
                    </select>
                    @error('kru_driver') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="text-xs text-gray-500">Kondektur *</label>
                    <select wire:model="kru_kondektur" class="border rounded px-3 py-2 w-full">
                        <option value="">-- Pilih Kondektur --</option>
                        @foreach ($sdmList as $s)
                            <option value="{{ $s->id }}">{{ $s->nama }}</option>
                        @endforeach
                    </select>
                    @error('kru_kondektur') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="text-xs text-gray-500">Kernet (opsional)</label>
                    <select wire:model="kru_kernet" class="border rounded px-3 py-2 w-full">
                        <option value="">-- Tanpa Kernet --</option>
                        @foreach ($sdmList as $s)
                            <option value="{{ $s->id }}">{{ $s->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-2 pt-2">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded flex-1">Simpan</button>
                    <button type="button" wire:click="closeKruModal" class="border px-4 py-2 rounded flex-1">Batal</button>
                </div>
            </form>
        </div>
    </div>
@endif
</div>

