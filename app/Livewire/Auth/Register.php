<?php

namespace App\Livewire\Auth;

use Livewire\Component;

use App\Models\Perusahaan;
use App\Models\Divisi;
use App\Models\Jabatan;
use App\Models\Sdm;
use App\Models\User;

use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Layout;

class Register extends Component
{

    // Data Perusahaan
    public string $nama_perusahaan = '';
    public string $alamat_perusahaan = '';
    public string $telepon_perusahaan = '';

    // Data Owner (SDM + User)
    public string $nama = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    protected function rules(): array
    {
        return [
            'nama_perusahaan' => 'required|string|max:150',
            'alamat_perusahaan' => 'nullable|string|max:255',
            'telepon_perusahaan' => 'nullable|string|max:20',
            'nama' => 'required|string|max:100',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => ['required', 'confirmed', Password::defaults()],
        ];
    }

    public function register()
    {
        $this->validate($this->rules(), [], [
            'nama_perusahaan' => 'nama perusahaan',
            'nama' => 'nama',
            'email' => 'email',
            'password' => 'password',
        ]);

        // Semua langkah dibungkus 1 transaksi:
        // kalau salah satu gagal (misal error di tengah), semua di-rollback,
        // jadi tidak ada perusahaan "yatim" tanpa user pemilik.
        $user = DB::transaction(function () {
            $perusahaan = Perusahaan::create([
                'nama' => $this->nama_perusahaan,
                'alamat' => $this->alamat_perusahaan,
                'telepon' => $this->telepon_perusahaan,
            ]);

            $divisi = Divisi::create([
                'nama' => 'Owner',
                'perusahaan_id' => $perusahaan->id,
            ]);

            $jabatan = Jabatan::create([
                'nama' => 'Owner',
                'divisi_id' => $divisi->id,
            ]);

            $sdm = Sdm::create([
                'nama' => $this->nama,
                'jabatan_id' => $jabatan->id,
            ]);

            $user = User::create([
                'email' => $this->email,
                'password' => $this->password,
                'role' => 'superadmin',
                'sdm_id' => $sdm->id,
            ]);

            return $user;
        });

        event(new Registered($user));

        Auth::login($user);

        $this->redirect(route('dashboard', absolute: false));

        //$this->redirect(route('dashboard', absolute: false), navigate: true);
    }


    public function render()
    {
        return view('livewire.auth.register');
    }
}
