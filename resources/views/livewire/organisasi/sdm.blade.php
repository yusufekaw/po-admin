{{-- resources/views/livewire/organisasi/sdm.blade.php --}}
<div class="space-y-6">

    @if (session('success')) <div class="p-3 bg-green-100 text-green-700 rounded">{{ session('success') }}</div> @endif
    @if (session('error')) <div class="p-3 bg-red-100 text-red-700 rounded">{{ session('error') }}</div> @endif

    <div class="border rounded p-4">
        <h3 class="font-semibold mb-3">{{ $editId ? 'Edit SDM' : 'Tambah SDM' }}</h3>
        <form wire:submit="save" class="grid grid-cols-1 md:grid-cols-4 gap-2 items-start">
            <div>
                <input type="text" wire:model="nama" placeholder="Nama" class="border rounded px-3 py-2 w-full">
                @error('nama') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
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
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">{{ $editId ? 'Update' : 'Simpan' }}</button>
                @if ($editId)
                    <button type="button" wire:click="cancelEdit" class="px-3 py-2 rounded border">Batal</button>
                @endif
            </div>
        </form>
    </div>

    <div>
        <h3 class="font-semibold mb-2">Daftar SDM</h3>
        <table class="w-full border text-sm">
            <thead>
                <tr class="bg-gray-100">
                    <th class="p-2 text-left">Nama</th>
                    <th class="p-2 text-left">Divisi</th>
                    <th class="p-2 text-left">Jabatan</th>
                    <th class="p-2 text-left">Akun</th>
                    <th class="p-2 w-32">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($sdmList as $sdm)
                    <tr class="border-t" wire:key="sdm-{{ $sdm->id }}">
                        <td class="p-2">{{ $sdm->nama }}</td>
                        <td class="p-2">{{ $sdm->jabatan->divisi->nama ?? '-' }}</td>
                        <td class="p-2">{{ $sdm->jabatan->nama ?? '-' }}</td>
                        <td class="p-2 text-xs">
                            @if ($sdm->user)
                                <span class="text-green-600">{{ $sdm->user->email }}</span>
                            @else
                                <span class="text-gray-400">Belum ada user</span>
                            @endif
                        </td>
                        <td class="p-2 space-x-2">
                            <button wire:click="edit('{{ $sdm->id }}')" class="text-blue-600">Edit</button>
                            <button wire:click="delete('{{ $sdm->id }}')" wire:confirm="Yakin hapus SDM ini?" class="text-red-600">Hapus</button>
                            @if ($sdm->user)
                                <button wire:click="openUserModal('{{ $sdm->id }}')" class="text-orange-600">Edit User</button>
                            @else
                                <button wire:click="openUserModal('{{ $sdm->id }}')" class="text-green-600">Buat User</button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="p-3 text-center text-gray-400">Belum ada data</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $sdmList->links() }}
    </div>

    @if ($showUserModal)
    <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
        <div class="bg-white rounded p-6 w-96">
            <h3 class="font-semibold mb-1">{{ $userId ? 'Edit User' : 'Buat User' }}</h3>
            <p class="text-sm text-gray-500 mb-4">{{ $userSdmNama }}</p>

            <form wire:submit="saveUser" class="space-y-3">
                <div>
                    <input type="email" wire:model="user_email" placeholder="Email" class="border rounded px-3 py-2 w-full">
                    @error('user_email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <input type="password" wire:model="user_password"
                           placeholder="{{ $userId ? 'Password baru (kosongkan jika tidak diubah)' : 'Password' }}"
                           class="border rounded px-3 py-2 w-full">
                    @error('user_password') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <input type="password" wire:model="user_password_confirmation" placeholder="Konfirmasi password" class="border rounded px-3 py-2 w-full">
                </div>
                <div>
                    <select wire:model="user_role" class="border rounded px-3 py-2 w-full">
                        <option value="admin">Admin</option>
                        <option value="kondektur">Kondektur</option>
                    </select>
                    @error('user_role') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div class="flex gap-2 pt-2">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded flex-1">Simpan</button>
                    <button type="button" wire:click="closeUserModal" class="border px-4 py-2 rounded flex-1">Batal</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>

