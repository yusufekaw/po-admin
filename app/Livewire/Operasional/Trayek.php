<?php

namespace App\Livewire\Operasional;

use Livewire\Component;
use App\Models\Trayek as TrayekModel;
use Livewire\WithPagination;

class Trayek extends Component
{
    use WithPagination;

    public string $nama = '';
    public string $asal = '';
    public string $tujuan = '';
    public string $layanan = '';
    public string $kelas = '';
    public ?int $editId = null;

    protected function rules(): array
    {
        return [
            'nama' => 'required|string|max:100',
            'asal' => 'required|string|max:100',
            'tujuan' => 'required|string|max:100',
            'layanan' => 'required|string|max:100',
            'kelas' => 'required|string|max:50',
        ];
    }

    public function save()
    {
        $this->validate($this->rules(), [], [
            'nama' => 'nama trayek', 'asal' => 'asal', 'tujuan' => 'tujuan',
            'layanan' => 'layanan', 'kelas' => 'kelas',
        ]);

        TrayekModel::updateOrCreate(
            ['id' => $this->editId],
            $this->only(['nama', 'asal', 'tujuan', 'layanan', 'kelas'])
        );

        $this->reset(['nama', 'asal', 'tujuan', 'layanan', 'kelas', 'editId']);
        session()->flash('success', 'Trayek berhasil disimpan.');
    }

    public function edit(int $id)
    {
        $t = TrayekModel::findOrFail($id);
        $this->editId = $t->id;
        $this->nama = $t->nama;
        $this->asal = $t->asal;
        $this->tujuan = $t->tujuan;
        $this->layanan = $t->layanan;
        $this->kelas = $t->kelas;
    }

    public function cancelEdit()
    {
        $this->reset(['nama', 'asal', 'tujuan', 'layanan', 'kelas', 'editId']);
    }

    public function delete(int $id)
    {
        TrayekModel::findOrFail($id)->delete();
        session()->flash('success', 'Trayek berhasil dihapus.');
    }

    public function render()
    {
        return view('livewire.operasional.trayek', [
            'trayeks' => TrayekModel::orderBy('nama')->paginate(10),
        ]);
    }
}
