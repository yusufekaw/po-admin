{{-- resources/views/livewire/master-office/sdm-user.blade.php --}}
<div class="space-y-8">

    @if (session('success'))
        <div class="p-3 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="p-3 bg-red-100 text-red-700 rounded">{{ session('error') }}</div>
    @endif

    {{-- FORM SDM --}}
    <div class="border rounded p-4">
        <h3 class="font-semibold mb-3">{{ $editSdmId ? 'Edit SDM' : 'Tambah SDM' }}</h3>
        <form wire:submit="saveSdm" class="grid grid-cols-2 md:grid-cols-5 gap-2 items-start">
            <div>
                <input type="text" wire:model="nik" placeholder="NIK" class="border rounded px-3 py-2 w-full">
                @error('nik') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            <div>
                <input type="text" wire:model="nama" placeholder="Nama" class="border rounded px-3 py-2 w-full">
                @error('nama') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            <div>
                <input type="text" wire:model="no_hp" placeholder="No HP" class="border rounded px-3 py-2 w-full">
                @error('no_hp') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            <div>
                <select wire:model.live="divisi_id" class="border rounded px-3 py-2 w-full">
                    <option value="">-- Divisi --</option>
                    @foreach ($divisis as $d)
                        <option value="{{ $d->id }}">{{ $d->nama }}</option>
                    @endforeach
                </select>
                @error('divisi_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            <div>
                <select wire:model="jabatan_id" class="border rounded px-3 py-2 w-full" @disabled(!$divisi_id)>
                    <option value="">-- Jabatan --</option>
                    @foreach ($jabatans as $j)
                        <option value="{{ $j->id }}">{{ $j->nama }}</option>
                    @endforeach
                </select>
                @error('jabatan_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            <div class="flex gap-2">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
                    {{ $editSdmId ? 'Update' : 'Simpan' }}
                </button>
                @if ($editSdmId)
                    <button type="button" wire:click="cancelEditSdm" class="px-3 py-2 rounded border">Batal</button>
                @endif
            </div>
        </form>
    </div>

    {{-- TABEL SDM + USER --}}
    <div>
        <h3 class="font-semibold mb-2">Daftar SDM & Akun</h3>
        <table class="w-full border text-sm">
            <thead>
                <tr class="bg-gray-100">
                    <th class="p-2 text-left">NIK</th>
                    <th class="p-2 text-left">Nama</th>
                    <th class="p-2 text-left">Divisi</th>
                    <th class="p-2 text-left">Jabatan</th>
                    <th class="p-2 text-left">No HP</th>
                    <th class="p-2 text-left">Akun</th>
                    <th class="p-2 w-56">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($sdmList as $sdm)
                    <tr class="border-t">
                        <td class="p-2">{{ $sdm->nik }}</td>
                        <td class="p-2">{{ $sdm->nama }}</td>
                        <td class="p-2">{{ $sdm->divisi->nama ?? '-' }}</td>
                        <td class="p-2">{{ $sdm->jabatan->nama ?? '-' }}</td>
                        <td class="p-2">{{ $sdm->no_hp }}</td>
                        <td class="p-2">
                            @if ($sdm->user)
                                <span class="text-green-600 text-xs">{{ $sdm->user->email }}</span>
                            @else
                                <span class="text-gray-400 text-xs">Belum ada akun</span>
                            @endif
                        </td>
                        <td class="p-2 space-x-2">
                            <button wire:click="editSdm({{ $sdm->id }})" class="text-blue-600">Edit</button>

                            @if (!$sdm->user)
                                <button wire:click="generateUser({{ $sdm->id }})"
                                        wire:confirm="Buat akun untuk {{ $sdm->nama }}?"
                                        class="text-green-600">Buat Akun</button>
                            @else
                                <button wire:click="confirmResetPassword({{ $sdm->user->id }})"
                                        class="text-orange-600">Reset Password</button>
                                <button wire:click="deleteUser({{ $sdm->user->id }})"
                                        wire:confirm="Hapus akun {{ $sdm->nama }}?"
                                        class="text-red-600">Hapus Akun</button>
                            @endif

                            @if (!$sdm->user)
                                <button wire:click="deleteSdm({{ $sdm->id }})"
                                        wire:confirm="Yakin hapus data SDM ini?"
                                        class="text-red-600">Hapus</button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-3 text-center text-gray-400">Belum ada data</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $sdmList->links() }}
    </div>

    {{-- MODAL: TAMPILKAN PASSWORD HASIL GENERATE / RESET --}}
    @if ($showPasswordModal)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
            <div class="bg-white rounded p-6 w-96">
                <h3 class="font-semibold mb-2">Akun Berhasil Dibuat</h3>
                <p class="text-sm text-gray-600 mb-4">
                    Catat / sampaikan info ini ke yang bersangkutan. Password tidak bisa dilihat lagi setelah ini ditutup.
                </p>
                <div class="bg-gray-100 rounded p-3 mb-4 text-sm">
                    <div><span class="font-medium">Email:</span> {{ $generatedEmail }}</div>
                    <div><span class="font-medium">Password:</span> {{ $generatedPassword }}</div>
                </div>
                <button wire:click="closePasswordModal" class="bg-blue-600 text-white px-4 py-2 rounded w-full">
                    Sudah Dicatat, Tutup
                </button>
            </div>
        </div>
    @endif

    {{-- MODAL: KONFIRMASI RESET PASSWORD --}}
    @if ($showResetModal)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
            <div class="bg-white rounded p-6 w-96">
                <h3 class="font-semibold mb-2">Reset Password</h3>
                <p class="text-sm text-gray-600 mb-4">
                    Yakin reset password untuk akun <strong>{{ $resetEmail }}</strong>? Password lama tidak akan berlaku lagi.
                </p>
                <div class="flex gap-2">
                    <button wire:click="resetPassword" class="bg-orange-600 text-white px-4 py-2 rounded flex-1">
                        Ya, Reset
                    </button>
                    <button wire:click="$set('showResetModal', false)" class="border px-4 py-2 rounded flex-1">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>