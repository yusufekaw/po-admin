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
    public ?int $editId = null;

    protected function rules(): array
    {
        return [
            'kode' => 'required|string|max:50|unique:armada,kode,' . $this->editId,
            'nopol' => 'required|string|max:20|unique:armada,nopol,' . $this->editId,
        ];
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

    public function edit(int $id)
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

    public function delete(int $id)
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
