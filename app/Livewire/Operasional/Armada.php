<?php

namespace App\Livewire\Operasional;

use Livewire\Component;
use App\Models\Armada as ArmadaModel;
use Livewire\WithPagination;

class Armada extends Component
{
    use WithPagination;

    public string $kode = '';
    public string $nopol = '';
    public ?string $editId = null;

    protected function rules(): array
    {
        return [
            'kode' => 'required|string|max:50|unique:armada,kode,' . $this->editId,
            'nopol' => 'required|string|max:20|unique:armada,nopol,' . $this->editId,
        ];
    }

    protected function duplikat(string $kolom): bool
    {
        return ArmadaModel::where($kolom, $this->$kolom)
            ->when($this->editId, fn ($q) => $q->whereKeyNot($this->editId))
            ->exists();
    }

    public function save()
    {
        $this->validate($this->rules(), [], ['kode' => 'kode', 'nopol' => 'nomor polisi']);

        ArmadaModel::updateOrCreate(
            ['id' => $this->editId],
            ['kode' => $this->kode, 'nopol' => $this->nopol]
        );

        $this->reset(['kode', 'nopol', 'editId']);
        session()->flash('success', 'Armada berhasil disimpan.');
    }

    public function edit(string $id)
    {
        $a = ArmadaModel::findOrFail($id);
        $this->editId = $a->id;
        $this->kode = $a->kode;
        $this->nopol = $a->nopol;
    }

    public function cancelEdit()
    {
        $this->reset(['kode', 'nopol', 'editId']);
    }

    public function delete(string $id)
    {
        ArmadaModel::findOrFail($id)->delete();
        session()->flash('success', 'Armada berhasil dihapus.');
    }

    public function render()
    {
        return view('livewire.operasional.armada', [
            'armadas' => ArmadaModel::orderBy('kode')->paginate(10),
        ]);
    }
}
