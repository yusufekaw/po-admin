<?php

namespace App\Livewire\Organisasi;

use Livewire\Component;
use App\Models\Divisi;
use App\Models\Jabatan;
use Livewire\WithPagination;

//use Illuminate\Support\Facades\Auth;

class Struktur extends Component
{
    use WithPagination;

    // Form Divisi
    public string $nama_divisi = '';
    public ?int $editDivisiId = null;

    // Form Jabatan
    public string $nama_jabatan = '';
    public ?int $jabatan_divisi_id = null;
    public ?int $editJabatanId = null;

    public string $perusahaanId = '';

    public function mount()
    {
        /** @var User|null $user */
        $user = user()->load('sdm.jabatan.divisi');

        $this->perusahaanId = $user?->sdm?->jabatan?->divisi?->perusahaan_id;
    }

    protected function rulesDivisi(): array
    {
        return [
            'nama_divisi' => 'required|string|max:100|unique:divisi,nama,' . $this->editDivisiId,
        ];
    }

    protected function rulesJabatan(): array
    {
        return [
            'nama_jabatan' => 'required|string|max:100',
            'jabatan_divisi_id' => 'required|exists:divisi,id',
        ];
    }

    // ---- DIVISI ----

    public function saveDivisi()
    {
        $this->validate($this->rulesDivisi(), [], ['nama_divisi' => 'nama divisi']);
        //$perusahaanID = "";

        Divisi::updateOrCreate(
            ['id' => $this->editDivisiId],
            [
                'perusahaan_id' => $this->perusahaanId,
                'nama' => $this->nama_divisi
            ]
        );

        $this->reset(['nama_divisi', 'editDivisiId']);
        session()->flash('success', 'Divisi berhasil disimpan.');
    }

    public function editDivisi(int $id)
    {
        $divisi = Divisi::findOrFail($id);
        $this->editDivisiId = $divisi->id;
        $this->nama_divisi = $divisi->nama;
    }

    public function cancelEditDivisi()
    {
        $this->reset(['nama_divisi', 'editDivisiId']);
    }

    public function deleteDivisi(int $id)
    {
        $divisi = Divisi::findOrFail($id);

        if ($divisi->jabatan()->exists()) {
            session()->flash('error', 'Divisi tidak bisa dihapus karena masih punya jabatan.');
            return;
        }

        $divisi->delete();
        session()->flash('success', 'Divisi berhasil dihapus.');
    }

    // ---- JABATAN ----

    public function saveJabatan()
    {
        $this->validate($this->rulesJabatan(), [], [
            'nama_jabatan' => 'nama jabatan',
            'jabatan_divisi_id' => 'divisi',
        ]);

        Jabatan::updateOrCreate(
            ['id' => $this->editJabatanId],
            [
                'nama' => $this->nama_jabatan,
                'divisi_id' => $this->jabatan_divisi_id,
            ]
        );

        $this->reset(['nama_jabatan', 'jabatan_divisi_id', 'editJabatanId']);
        session()->flash('success', 'Jabatan berhasil disimpan.');
    }

    public function editJabatan(int $id)
    {
        $jabatan = Jabatan::findOrFail($id);
        $this->editJabatanId = $jabatan->id;
        $this->nama_jabatan = $jabatan->nama;
        $this->jabatan_divisi_id = $jabatan->divisi_id;
    }

    public function cancelEditJabatan()
    {
        $this->reset(['nama_jabatan', 'jabatan_divisi_id', 'editJabatanId']);
    }

    public function deleteJabatan(int $id)
    {
        Jabatan::findOrFail($id)->delete();
        session()->flash('success', 'Jabatan berhasil dihapus.');
    }

    public function render()
    {
        $divisi = Divisi::orderBy('nama')->paginate(10);

        //$namaPerusahaan = $user->sdm->jabatan->divisi->perusahaan->nama;

        return view('livewire.organisasi.struktur', [
            'divisis' => $divisi,//Divisi::orderBy('nama')->get(),
            'jabatans' => Jabatan::with('divisi')->orderBy('nama')->paginate(10),
        ]);
        //return view('livewire.organisasi.struktur');
    }
}
