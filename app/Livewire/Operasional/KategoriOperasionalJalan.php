<?php

namespace App\Livewire\Operasional;

use Livewire\Component;
use App\Models\KategoriOperasionalJalan as KategoriModel;
use Livewire\WithPagination;


class KategoriOperasionalJalan extends Component
{
    use WithPagination;

    public string $nama = '';
    public ?string $editId = null;

    protected function rules(): array
    {
        return ['nama' => 'required|string|max:100|unique:kategori_operasional_jalan,nama,' . $this->editId];
    }

    public function save()
    {
        $this->validate($this->rules(), [], ['nama' => 'nama kategori']);

        KategoriModel::updateOrCreate(['id' => $this->editId], ['nama' => $this->nama]);

        $this->reset(['nama', 'editId']);
        session()->flash('success', 'Kategori berhasil disimpan.');
    }

    public function edit(string $id)
    {
        $k = KategoriModel::findOrFail($id);
        $this->editId = $k->id;
        $this->nama = $k->nama;
    }

    public function cancelEdit()
    {
        $this->reset(['nama', 'editId']);
    }

    public function delete(string $id)
    {
        KategoriModel::findOrFail($id)->delete();
        session()->flash('success', 'Kategori berhasil dihapus.');
    }


    public function render()
    {
        return view('livewire.operasional.kategori-operasional-jalan', [
            'kategoris' => KategoriModel::orderBy('nama')->paginate(10),
        ]);
    }
}
