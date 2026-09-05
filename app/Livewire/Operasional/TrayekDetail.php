<?php

namespace App\Livewire\Operasional;

use Livewire\Component;
use App\Models\Trayek;
use App\Models\Rute;
use App\Models\Tarif;

class TrayekDetail extends Component
{
    public Trayek $trayek;

    // Form Rute
    public string $lokasi = '';
    public ?int $no_urut = null;
    public ?int $editRuteId = null;

    // Modal Tarif
    public bool $showTarifModal = false;
    public ?int $tarifAsalId = null;
    public ?int $tarifTujuanId = null;
    public string $tarifAsalNama = '';
    public string $tarifTujuanNama = '';
    public ?int $editTarifId = null;
    public string $harga = '';

    public function mount(Trayek $trayek)
    {
        $this->trayek = $trayek;
    }

    // ---- RUTE ----

    protected function rulesRute(): array
    {
        return [
            'lokasi' => 'required|string|max:100',
            'no_urut' => 'required|integer|min:1|unique:rute,no_urut,' . $this->editRuteId . ',id,trayek_id,' . $this->trayek->id,
        ];
    }

    public function saveRute()
    {
        $this->validate($this->rulesRute(), [], ['lokasi' => 'lokasi', 'no_urut' => 'no urut']);

        Rute::updateOrCreate(
            ['id' => $this->editRuteId],
            [
                'lokasi' => $this->lokasi,
                'no_urut' => $this->no_urut,
                'trayek_id' => $this->trayek->id,
            ]
        );

        $this->reset(['lokasi', 'no_urut', 'editRuteId']);
        session()->flash('success', 'Rute berhasil disimpan.');
    }

    public function editRute(int $id)
    {
        $rute = Rute::findOrFail($id);
        $this->editRuteId = $rute->id;
        $this->lokasi = $rute->lokasi;
        $this->no_urut = $rute->no_urut;
    }

    public function cancelEditRute()
    {
        $this->reset(['lokasi', 'no_urut', 'editRuteId']);
    }

    public function deleteRute(int $id)
    {
        // cek dulu apakah rute ini dipakai di tabel tarif
        $dipakai = Tarif::where('rute_asal_id', $id)->orWhere('rute_tujuan_id', $id)->exists();

        if ($dipakai) {
            session()->flash('error', 'Rute tidak bisa dihapus karena sudah punya data tarif. Hapus tarif terkait dulu.');
            return;
        }

        Rute::findOrFail($id)->delete();
        session()->flash('success', 'Rute berhasil dihapus.');
    }

    // ---- TARIF (via matriks) ----

    public function openTarifModal(int $asalId, int $tujuanId)
    {
        // Normalisasi: rute dengan no_urut lebih kecil selalu jadi "asal" di database,
        // supaya 1 pasangan rute hanya punya 1 baris tarif (berlaku 2 arah).
        $ruteA = Rute::findOrFail($asalId);
        $ruteB = Rute::findOrFail($tujuanId);

        if ($ruteA->no_urut > $ruteB->no_urut) {
            [$ruteA, $ruteB] = [$ruteB, $ruteA];
        }

        $this->tarifAsalId = $ruteA->id;
        $this->tarifTujuanId = $ruteB->id;
        $this->tarifAsalNama = $ruteA->lokasi;
        $this->tarifTujuanNama = $ruteB->lokasi;

        $existing = Tarif::where('rute_asal_id', $ruteA->id)
            ->where('rute_tujuan_id', $ruteB->id)
            ->first();

        $this->editTarifId = $existing?->id;
        $this->harga = $existing?->harga ?? '';

        $this->showTarifModal = true;
    }

    public function saveTarif()
    {
        $this->validate([
            'harga' => 'required|numeric|min:0',
        ], [], ['harga' => 'harga tarif']);

        Tarif::updateOrCreate(
            ['id' => $this->editTarifId],
            [
                'trayek_id' => $this->trayek->id,
                'rute_asal_id' => $this->tarifAsalId,
                'rute_tujuan_id' => $this->tarifTujuanId,
                'harga' => $this->harga,
            ]
        );

        $this->closeTarifModal();
        session()->flash('success', 'Tarif berhasil disimpan.');
    }

    public function closeTarifModal()
    {
        $this->reset([
            'showTarifModal', 'tarifAsalId', 'tarifTujuanId',
            'tarifAsalNama', 'tarifTujuanNama', 'editTarifId', 'harga',
        ]);
    }

    public function deleteTarif()
    {
        if ($this->editTarifId) {
            Tarif::findOrFail($this->editTarifId)->delete();
            session()->flash('success', 'Tarif berhasil dihapus.');
        }

        $this->closeTarifModal();
    }

    public function render()
    {
        $rutes = Rute::where('trayek_id', $this->trayek->id)->orderBy('no_urut')->get();

        // Ambil semua tarif untuk trayek ini, index by "asalId-tujuanId" biar gampang dicari di view
        $tarifs = Tarif::whereIn('rute_asal_id', $rutes->pluck('id'))
            ->whereIn('rute_tujuan_id', $rutes->pluck('id'))
            ->get()
            ->keyBy(fn ($t) => $t->rute_asal_id . '-' . $t->rute_tujuan_id);

        return view('livewire.operasional.trayek-detail', [
            'rutes' => $rutes,
            'tarifs' => $tarifs,
        ]);
    }
}
