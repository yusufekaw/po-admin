<?php

namespace App\Livewire\Organisasi;

use Livewire\Component;
use App\Models\Sdm;
use App\Models\Jabatan;
use App\Models\Divisi;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Livewire\WithPagination;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Karyawan extends Component
{

    use WithPagination;

    // Form SDM
    public string $nik = '';
    public string $nama = '';
    public string $no_hp = '';
    public ?int $jabatan_id = null;
    public ?int $editSdmId = null;
    public ?int $divisi_id = null;

    // Modal password hasil generate
    public bool $showPasswordModal = false;
    public string $generatedEmail = '';
    public string $generatedPassword = '';

    // Modal reset password
    public bool $showResetModal = false;
    public ?int $resetUserId = null;
    public string $resetEmail = '';

    // tambahkan method lifecycle hook — otomatis terpanggil tiap kali divisi_id berubah
    public function updatedDivisiId($value)
    {
        // reset pilihan jabatan tiap kali divisi diganti, biar tidak nyangkut jabatan dari divisi lain
        $this->jabatan_id = null;
    }

    protected function rulesSdm(): array
    {
        return [
            'nik' => 'required|string|max:30|unique:sdm,nik,' . $this->editSdmId,
            'nama' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
            'divisi_id' => 'required|exists:divisi,id',
            'jabatan_id' => 'required|exists:jabatan,id',
        ];
    }

    public function saveSdm()
    {
        $this->validate($this->rulesSdm(), [], [
            'nik' => 'NIK',
            'nama' => 'nama',
            'no_hp' => 'no HP',
            'divisi_id' => 'divisi',
            'jabatan_id' => 'jabatan',
        ]);
        

        Sdm::updateOrCreate(
            ['id' => $this->editSdmId],
            [
                'nik' => $this->nik,
                'nama' => $this->nama,
                'no_hp' => $this->no_hp,
                'divisi_id' => $this->divisi_id,
                'jabatan_id' => $this->jabatan_id,
            ]
        );

        $this->reset(['nik', 'nama', 'no_hp', 'divisi_id', 'jabatan_id', 'editSdmId']);
        session()->flash('success', 'Data SDM berhasil disimpan.');
    }

    public function editSdm(int $id)
    {
        $sdm = Sdm::findOrFail($id);
        $this->editSdmId = $sdm->id;
        $this->nik = $sdm->nik;
        $this->nama = $sdm->nama;
        $this->no_hp = $sdm->no_hp;
        $this->divisi_id = $sdm->divisi_id;
        $this->jabatan_id = $sdm->jabatan_id;
    }

    public function cancelEditSdm()
    {
        $this->reset(['nik', 'nama', 'no_hp', 'divisi_id', 'jabatan_id', 'editSdmId']);
    }

    public function deleteSdm(int $id)
    {
        $sdm = Sdm::findOrFail($id);

        if ($sdm->user()->exists()) {
            session()->flash('error', 'SDM ini sudah punya akun user, tidak bisa dihapus. Hapus akun usernya dulu.');
            return;
        }

        $sdm->delete();
        session()->flash('success', 'Data SDM berhasil dihapus.');
    }

    // ---- GENERATE USER ----

    public function generateUser(int $sdmId)
    {
        $sdm = Sdm::findOrFail($sdmId);

        if ($sdm->user()->exists()) {
            session()->flash('error', 'SDM ini sudah punya akun.');
            return;
        }

        $jabatan = Jabatan::findOrFail($sdm->jabatan_id);
        $jabatan = Str::of($jabatan->nama)->squish()->replace(' ', '')->lower();
        $nama = Str::lower(Str::before(trim($sdm->nama), ' '));
        $email = $nama.'.'.$jabatan.'@name.po';
        $plainPassword = Str::password(8, symbols: false); // 8 karakter huruf+angka

        $user = User::create([
            'name' => $sdm->nama,
            'email' => $email,
            'password' => Hash::make($plainPassword),
            'sdm_id' => $sdm->id,
        ]);

        // Tampilkan sekali ke admin
        $this->generatedEmail = $email;
        $this->generatedPassword = $plainPassword;
        $this->showPasswordModal = true;

        session()->flash('success', 'Akun user berhasil dibuat untuk ' . $sdm->nama . '.');
    }

    public function closePasswordModal()
    {
        $this->reset(['showPasswordModal', 'generatedEmail', 'generatedPassword']);
    }

    // ---- RESET PASSWORD ----

    public function confirmResetPassword(int $userId)
    {
        $user = User::findOrFail($userId);
        $this->resetUserId = $user->id;
        $this->resetEmail = $user->email;
        $this->showResetModal = true;
    }

    public function resetPassword()
    {
        $user = User::findOrFail($this->resetUserId);
        $plainPassword = Str::password(8, symbols: false);

        $user->update(['password' => Hash::make($plainPassword)]);

        $this->generatedEmail = $user->email;
        $this->generatedPassword = $plainPassword;
        $this->showResetModal = false;
        $this->showPasswordModal = true;

        session()->flash('success', 'Password berhasil di-reset.');
    }

    public function deleteUser(int $userId)
    {
        User::findOrFail($userId)->delete();
        session()->flash('success', 'Akun user berhasil dihapus.');
    }

    public function render()
    {
        /*$divisi = Divisi::query()
            ->whereBelongsTo(auth()->user()->perusahaan)
            ->orderBy('nama')
            ->paginate(10);*/
        return view('livewire.organisasi.karyawan', [
            'sdmList' => Sdm::with(['jabatan', 'user'])->orderBy('nama')->paginate(10),
            'divisis' => Divisi::orderBy('nama')->get(),
            'jabatans' => $this->divisi_id
                ? Jabatan::where('divisi_id', $this->divisi_id)->orderBy('nama')->get()
                : collect(),
        ]);
    }
}
