<?php
// app/Livewire/Organisasi/Sdm.php

namespace App\Livewire\Organisasi;

use App\Models\Divisi;
use App\Models\Jabatan;
use App\Models\Sdm as SdmModel;
use App\Models\User;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Hash;

class Sdm extends Component
{
    use WithPagination;

    public string $nama = '';
    public ?string $divisi_id = null;
    public ?string $jabatan_id = null;
    public ?string $editId = null;

    // property modal user
    public bool $showUserModal = false;
    public ?string $userSdmId = null;
    public string $userSdmNama = '';
    public ?string $userId = null;
    public string $user_email = '';
    public string $user_password = '';
    public string $user_password_confirmation = '';
    public string $user_role = 'admin';

    // dipanggil saat divisi diganti dari dropdown: pilihan jabatan lama dibuang
    public function updatedDivisiId($value)
    {
        $this->jabatan_id = null;
    }

    public function save()
    {
        $this->validate([
            'nama' => 'required|string|max:100',
            'divisi_id' => 'required',
            'jabatan_id' => [
                'required',
                // jabatan harus benar-benar milik divisi yang dipilih
                Rule::exists('jabatan', 'id')->where('divisi_id', $this->divisi_id),
            ],
        ], [], [
            'nama' => 'nama',
            'divisi_id' => 'divisi',
            'jabatan_id' => 'jabatan',
        ]);

        // divisi dicek lewat model ter-scope: divisi perusahaan lain otomatis 404
        $divisi = Divisi::findOrFail($this->divisi_id);

        $data = [
            'nama' => $this->nama,
            'divisi_id' => $divisi->id,
            'jabatan_id' => $this->jabatan_id,
        ];

        if ($this->editId) {
            SdmModel::findOrFail($this->editId)->update($data);
        } else {
            SdmModel::create($data); // perusahaan_id diisi otomatis oleh trait
        }

        $this->reset(['nama', 'divisi_id', 'jabatan_id', 'editId']);
        session()->flash('success', 'Data SDM berhasil disimpan.');
    }

    public function edit(string $id)
    {
        $sdm = SdmModel::findOrFail($id);
        $this->editId = $sdm->id;
        $this->nama = $sdm->nama;
        $this->divisi_id = $sdm->divisi_id;
        $this->jabatan_id = $sdm->jabatan_id;
    }

    public function cancelEdit()
    {
        $this->reset(['nama', 'divisi_id', 'jabatan_id', 'editId']);
    }

    public function delete(string $id)
    {
        $sdm = SdmModel::findOrFail($id);

        if ($sdm->user()->exists()) {
            session()->flash('error', 'SDM ini sudah punya akun user, tidak bisa dihapus.');
            return;
        }

        $sdm->delete();
        session()->flash('success', 'Data SDM berhasil dihapus.');
    }

    public function openUserModal(string $sdmId)
    {
        abort_if($sdmId === auth()->user()->sdm_id, 403);

        // lewat model Sdm yang ter-scope: SDM perusahaan lain otomatis 404
        $sdm = SdmModel::with('user')->findOrFail($sdmId);

        $this->resetValidation();
        $this->reset(['user_email', 'user_password', 'user_password_confirmation']);

        $this->userSdmId = $sdm->id;
        $this->userSdmNama = $sdm->nama;
        $this->userId = $sdm->user?->id;
        $this->user_email = $sdm->user?->email ?? '';
        $this->user_role = $sdm->user?->role ?? 'admin';
        $this->showUserModal = true;
    }

    public function saveUser()
    {
        $sdm = SdmModel::with('user')->findOrFail($this->userSdmId);
        abort_if($sdm->id === auth()->user()->sdm_id, 403);

        $user = $sdm->user;

        // akun superadmin (owner) tidak boleh diubah rolenya dari halaman ini
        abort_if($user?->role === 'superadmin', 403);

        $this->validate([
            'user_email' => [
                'required', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($user?->id),
            ],
            'user_role' => ['required', Rule::in(['admin', 'kondektur'])],
            'user_password' => [$user ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
        ], [], [
            'user_email' => 'email',
            'user_role' => 'role',
            'user_password' => 'password',
        ]);

        if ($user) {
            $user->email = $this->user_email;
            $user->role = $this->user_role;

            if ($this->user_password !== '') {
                $user->password = Hash::make($this->user_password);
            }

            $user->save();
            $pesan = 'User ' . $sdm->nama . ' berhasil diperbarui.';
        } else {
            User::create([
                'email' => $this->user_email,
                'password' => Hash::make($this->user_password),
                'role' => $this->user_role,
                'sdm_id' => $sdm->id,
            ]);
            $pesan = 'User untuk ' . $sdm->nama . ' berhasil dibuat.';
        }

        $this->closeUserModal();
        session()->flash('success', $pesan);
    }

    public function closeUserModal()
    {
        $this->resetValidation();
        $this->reset([
            'showUserModal', 'userSdmId', 'userSdmNama', 'userId',
            'user_email', 'user_role', 'user_password', 'user_password_confirmation',
        ]);
    }

    public function render()
    {
        return view('livewire.organisasi.sdm', [
            //'sdmList' => SdmModel::with(['divisi', 'jabatan'])->orderBy('nama')->paginate(10),
            /*'sdmList' => SdmModel::with('jabatan.divisi')
                        ->whereKeyNot(auth()->user()->sdm_id)   // poin 2
                        ->orderBy('nama')
                        ->paginate(10),*/
            /*'sdmList' => SdmModel::with(['jabatan.divisi', 'user'])
                        ->whereKeyNot(auth()->user()->sdm_id)
                        ->orderBy('nama')
                        ->paginate(10),
            'divisis' => Divisi::whereNot('nama', 'Owner')->orderBy('nama')->get(),
            'jabatans' => $this->divisi_id
                ? Jabatan::where('divisi_id', $this->divisi_id)->whereHas('divisi')->orderBy('nama')->get()
                : collect(),*/
            // render()
            'sdmList' => SdmModel::bukanOwner()
                        ->with(['jabatan.divisi', 'user'])
                        ->whereKeyNot(auth()->user()->sdm_id)
                        ->orderBy('nama')
                        ->paginate(10),
            'divisis' => Divisi::bukanOwner()->orderBy('nama')->get(),
            'jabatans' => $this->divisi_id ? Jabatan::bukanOwner()->where('divisi_id', $this->divisi_id)->orderBy('nama')->get() : collect(),
        ]);
    }
}