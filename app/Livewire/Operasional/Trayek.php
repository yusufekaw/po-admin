<?php

namespace App\Livewire\Operasional;

use Livewire\Component;
use App\Models\Trayek as TrayekModel;
use Livewire\WithPagination;

class Trayek extends Component
{
    use WithPagination;

    public string $asal = '';
    public string $tujuan = '';
    public string $layanan = '';
    public string $kelas = '';
    public ?string $editId = null;

    protected function rules(): array
    {
        return [
            'asal' => 'required|string|max:100',
            'tujuan' => 'required|string|max:100',
            'layanan' => 'required|string|max:100',
            'kelas' => 'required|string|max:50',
        ];
    }

    public function save()
    {
        $this->validate($this->rules(), [], [
            'asal' => 'asal', 'tujuan' => 'tujuan',
            'layanan' => 'layanan', 'kelas' => 'kelas',
        ]);

        TrayekModel::updateOrCreate(
            ['id' => $this->editId],
            $this->only(['asal', 'tujuan', 'layanan', 'kelas'])
        );

        $this->reset(['asal', 'tujuan', 'layanan', 'kelas', 'editId']);
        session()->flash('success', 'Trayek berhasil disimpan.');
    }

    public function edit(string $id)
    {
        $t = TrayekModel::findOrFail($id);
        $this->editId = $t->id;
        $this->asal = $t->asal;
        $this->tujuan = $t->tujuan;
        $this->layanan = $t->layanan;
        $this->kelas = $t->kelas;
    }

    public function cancelEdit()
    {
        $this->reset(['asal', 'tujuan', 'layanan', 'kelas', 'editId']);
    }

    public function delete(string $id)
    {
        TrayekModel::findOrFail($id)->delete();
        session()->flash('success', 'Trayek berhasil dihapus.');
    }

    public function render()
    {
        return view('livewire.operasional.trayek', [
            'trayeks' => TrayekModel::orderBy('layanan')->paginate(10),
        ]);
    }
}
