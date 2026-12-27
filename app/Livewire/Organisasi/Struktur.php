<?php
// app/Livewire/Organisasi/Struktur.php

namespace App\Livewire\Organisasi;

use App\Models\Divisi;
use App\Models\Jabatan;
use App\Models\Sdm as SdmModel;
use Livewire\Component;
use Livewire\WithPagination;

class Struktur extends Component
{
    use WithPagination;

    public string $nama_divisi = '';
    public ?string $editDivisiId = null;

    public string $nama_jabatan = '';
    public ?string $jabatan_divisi_id = null;
    public ?string $editJabatanId = null;

    // ---- DIVISI ----

    public function saveDivisi()
    {
        $this->validate(
            ['nama_divisi' => 'required|string|max:100'],
            [],
            ['nama_divisi' => 'nama divisi']
        );

        // query Divisi sudah otomatis terfilter perusahaan user yang login
        $duplikat = Divisi::where('nama', $this->nama_divisi)
            ->when($this->editDivisiId, fn ($q) => $q->whereKeyNot($this->editDivisiId))
            ->exists();

        if ($duplikat) {
            $this->addError('nama_divisi', 'Nama divisi sudah ada.');
            return;
        }

        if ($this->editDivisiId) {
            Divisi::bukanOwner()->findOrFail($this->editDivisiId)->update(['nama' => $this->nama_divisi]);
        } else {
            Divisi::create(['nama' => $this->nama_divisi]);
        }

        $this->reset(['nama_divisi', 'editDivisiId']);
        session()->flash('success', 'Divisi berhasil disimpan.');
    }

    public function editDivisi(string $id)
    {
        $divisi = Divisi::bukanOwner()->findOrFail($id);
        $this->editDivisiId = $divisi->id;
        $this->nama_divisi = $divisi->nama;
    }

    public function cancelEditDivisi()
    {
        $this->reset(['nama_divisi', 'editDivisiId']);
    }

    public function deleteDivisi(string $id)
    {
        $divisi = Divisi::findOrFail($id);

        if ($divisi->jabatans()->exists() || SdmModel::where('divisi_id', $divisi->id)->exists()) {
            session()->flash('error', 'Divisi tidak bisa dihapus karena masih punya jabatan atau SDM.');
            return;
        }

        $divisi->delete();
        session()->flash('success', 'Divisi berhasil dihapus.');
    }

    // ---- JABATAN ----

    public function saveJabatan()
    {
        $this->validate([
            'nama_jabatan' => 'required|string|max:100',
            'jabatan_divisi_id' => 'required',
        ], [], [
            'nama_jabatan' => 'nama jabatan',
            'jabatan_divisi_id' => 'divisi',
        ]);

        // findOrFail lewat model Divisi yang ter-scope: divisi milik perusahaan lain otomatis 404
        $divisi = Divisi::bukanOwner()->findOrFail($this->jabatan_divisi_id);

        $duplikat = Jabatan::where('divisi_id', $divisi->id)
            ->where('nama', $this->nama_jabatan)
            ->when($this->editJabatanId, fn ($q) => $q->whereKeyNot($this->editJabatanId))
            ->exists();

        if ($duplikat) {
            $this->addError('nama_jabatan', 'Jabatan ini sudah ada di divisi tersebut.');
            return;
        }

        if ($this->editJabatanId) {
            $this->jabatanMilikPerusahaan($this->editJabatanId)->update([
                'nama' => $this->nama_jabatan,
                'divisi_id' => $divisi->id,
            ]);
        } else {
            Jabatan::create([
                'nama' => $this->nama_jabatan,
                'divisi_id' => $divisi->id,
            ]);
        }

        $this->reset(['nama_jabatan', 'jabatan_divisi_id', 'editJabatanId']);
        session()->flash('success', 'Jabatan berhasil disimpan.');
    }

    public function editJabatan(string $id)
    {
        $jabatan = $this->jabatanMilikPerusahaan($id);
        $this->editJabatanId = $jabatan->id;
        $this->nama_jabatan = $jabatan->nama;
        $this->jabatan_divisi_id = $jabatan->divisi_id;
    }

    public function cancelEditJabatan()
    {
        $this->reset(['nama_jabatan', 'jabatan_divisi_id', 'editJabatanId']);
    }

    public function deleteJabatan(string $id)
    {
        $jabatan = $this->jabatanMilikPerusahaan($id);

        if (SdmModel::where('jabatan_id', $jabatan->id)->exists()) {
            session()->flash('error', 'Jabatan tidak bisa dihapus karena masih dipakai SDM.');
            return;
        }

        $jabatan->delete();
        session()->flash('success', 'Jabatan berhasil dihapus.');
    }

    // Jabatan tidak punya perusahaan_id, jadi dipastikan lewat divisinya
    protected function jabatanMilikPerusahaan(string $id): Jabatan
    {
        return Jabatan::whereHas('divisi')->findOrFail($id);
    }

    public function render()
    {
        return view('livewire.organisasi.struktur', [
            //'divisis' => Divisi::whereNot('nama', 'Owner')->orderBy('nama')->get(),
            //'jabatans' => Jabatan::with('divisi')->whereHas('divisi')->orderBy('nama')->paginate(10),
            'divisis' => Divisi::bukanOwner()->orderBy('nama')->get(),
            'jabatans' => Jabatan::bukanOwner()->with('divisi')->orderBy('nama')->paginate(10),
        ]);
    }
}