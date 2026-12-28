<?php

namespace App\Livewire\Jadwal;

use Livewire\Component;
use App\Models\Jadwal;
use App\Models\Trayek;
use App\Models\Armada;
use App\Models\Sdm as SdmModel;
use App\Models\Kru;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;

class Index extends Component
{

    use WithPagination;

    // Form generate jadwal
    public ?string $trayek_id = null;
    public ?string $armada_id = null;
    public string $jam = '';
    public string $tanggal_mulai = '';
    public string $tanggal_selesai = '';

    // Filter tabel
    public string $filterMulai = '';
    public string $filterSelesai = '';

    // property form (dipakai untuk tambah & edit)
    public ?string $editId = null;

    // kru
    public bool $showKruModal = false;
    public ?string $kruJadwalId = null;
    public string $kruInfo = '';
    public ?string $kru_driver = null;
    public ?string $kru_kondektur = null;
    public ?string $kru_kernet = null;

    protected function rules(): array
    {
        $rules = [
            'trayek_id' => 'required',
            'armada_id' => 'required',
            'jam' => 'required|date_format:H:i',
            'tanggal_mulai' => 'required|date',
        ];

        // rentang tanggal hanya dipakai saat tambah
        if (! $this->editId) {
            $rules['tanggal_selesai'] = 'required|date|after_or_equal:tanggal_mulai';
        }

        return $rules;
    }

    public function save()
    {
        $this->validate($this->rules(), [], [
            'trayek_id' => 'trayek',
            'armada_id' => 'armada',
            'jam' => 'jam',
            'tanggal_mulai' => 'tanggal',
            'tanggal_selesai' => 'tanggal selesai',
        ]);

        // lewat model ter-scope: data perusahaan lain otomatis 404
        $trayek = Trayek::findOrFail($this->trayek_id);
        $armada = Armada::findOrFail($this->armada_id);

        $this->editId
            ? $this->updateJadwal($trayek, $armada)
            : $this->createJadwal($trayek, $armada);
    }

    public function generateJadwal()
    {
        $mulai = Carbon::parse($this->tanggal_mulai);
        $selesai = Carbon::parse($this->tanggal_selesai);

        if ($mulai->diffInDays($selesai) > 90) {
            $this->addError('tanggal_selesai', 'Rentang tanggal maksimal 90 hari.');
            return;
        }

        $tanggalList = [];
        for ($d = $mulai->copy(); $d->lte($selesai); $d->addDay()) {
            $tanggalList[] = $d->format('Y-m-d');
        }

        $bentrok = Jadwal::where('armada_id', $armada->id)
            ->where('jam', $this->jam)
            ->whereIn('tanggal', $tanggalList)
            ->pluck('tanggal')
            ->map(fn ($t) => Carbon::parse($t)->format('d/m/Y'))
            ->toArray();

        if (! empty($bentrok)) {
            $this->addError('armada_id', 'Armada sudah punya jadwal jam ' . $this->jam . ' pada: ' . implode(', ', $bentrok));
            return;
        }

        DB::transaction(function () use ($tanggalList, $trayek, $armada) {
            foreach ($tanggalList as $tanggal) {
                Jadwal::create([
                    'trayek_id' => $trayek->id,
                    'armada_id' => $armada->id,
                    'tanggal' => $tanggal,
                    'jam' => $this->jam,
                ]);
            }
        });

        $this->resetForm();
        session()->flash('success', count($tanggalList) . ' jadwal berhasil dibuat.');
    }

    protected function updateJadwal(Trayek $trayek, Armada $armada): void
    {
        $jadwal = Jadwal::findOrFail($this->editId);

        $bentrok = Jadwal::where('armada_id', $armada->id)
            ->whereDate('tanggal', $this->tanggal_mulai)
            ->where('jam', $this->jam)
            ->whereKeyNot($jadwal->id)
            ->exists();

        if ($bentrok) {
            $this->addError('armada_id', 'Armada sudah punya jadwal di tanggal dan jam tersebut.');
            return;
        }

        $jadwal->update([
            'trayek_id' => $trayek->id,
            'armada_id' => $armada->id,
            'tanggal' => $this->tanggal_mulai,
            'jam' => $this->jam,
        ]);

        $this->resetForm();
        session()->flash('success', 'Jadwal berhasil diperbarui.');
    }

    public function edit(string $id)
    {
        $j = Jadwal::findOrFail($id);

        $this->resetValidation();
        $this->editId = $j->id;
        $this->trayek_id = $j->trayek_id;
        $this->armada_id = $j->armada_id;
        $this->jam = substr($j->jam, 0, 5);
        $this->tanggal_mulai = Carbon::parse($j->tanggal)->format('Y-m-d');
        $this->tanggal_selesai = '';

        $this->dispatch('jadwal-edit'); // scroll ke form
    }

    public function cancelEdit()
    {
        $this->resetForm();
    }

    protected function resetForm(): void
    {
        $this->resetValidation();
        $this->reset(['editId', 'trayek_id', 'armada_id', 'jam', 'tanggal_mulai', 'tanggal_selesai']);
    }

    public function deleteJadwal(string $id)
    {
        $jadwal = Jadwal::findOrFail($id);

        DB::transaction(function () use ($jadwal) {
            $jadwal->kru()->delete();
            $jadwal->delete();
        });

        if ($this->editId === $id) {
            $this->resetForm();
        }

        session()->flash('success', 'Jadwal berhasil dihapus.');
    }

    public function openKruModal(string $id)
{
    $j = Jadwal::with(['trayek', 'armada', 'kru'])->findOrFail($id);

    $this->resetValidation();
    $this->kruJadwalId = $j->id;
    $this->kruInfo = \Carbon\Carbon::parse($j->tanggal)->format('d/m/Y') . ' ' . substr($j->jam, 0, 5)
        . ' • ' . ($j->trayek->nama ?? '-') . ' • ' . ($j->armada->kode ?? '-');

    $this->kru_driver = $j->kru->firstWhere('posisi', 'driver')?->sdm_id;
    $this->kru_kondektur = $j->kru->firstWhere('posisi', 'kondektur')?->sdm_id;
    $this->kru_kernet = $j->kru->firstWhere('posisi', 'kernet')?->sdm_id;

    $this->showKruModal = true;
}

public function saveKru()
{
    $this->validate([
        'kru_driver' => 'required',
        'kru_kondektur' => 'required',
        'kru_kernet' => 'nullable',
    ], [], [
        'kru_driver' => 'driver',
        'kru_kondektur' => 'kondektur',
        'kru_kernet' => 'kernet',
    ]);

    $jadwal = Jadwal::findOrFail($this->kruJadwalId);

    $pilihan = array_filter([
        'driver' => $this->kru_driver ?: null,
        'kondektur' => $this->kru_kondektur ?: null,
        'kernet' => $this->kru_kernet ?: null,
    ]);

    // 1. orang yang sama tidak boleh di dua posisi
    if (count($pilihan) !== count(array_unique($pilihan))) {
        $this->addError('kru_driver', 'SDM yang sama tidak boleh dipilih di dua posisi.');
        return;
    }

    // 2. SDM harus milik perusahaan ini (model ter-scope)
    $valid = SdmModel::bukanOwner()->whereIn('id', array_values($pilihan))->pluck('id')->all();
    if (count($valid) !== count($pilihan)) {
        $this->addError('kru_driver', 'Ada SDM yang tidak valid.');
        return;
    }

    // 3. SDM tidak boleh bertugas di jadwal lain pada tanggal & jam yang sama
    $bentrok = Kru::with('sdm')
        ->whereIn('sdm_id', array_values($pilihan))
        ->whereHas('jadwal', fn ($q) => $q
            ->whereDate('tanggal', $jadwal->tanggal)
            ->where('jam', $jadwal->jam)
            ->whereKeyNot($jadwal->id))
        ->get();

    if ($bentrok->isNotEmpty()) {
        $nama = $bentrok->pluck('sdm.nama')->unique()->implode(', ');
        $this->addError('kru_driver', $nama . ' sudah bertugas di jadwal lain pada tanggal dan jam yang sama.');
        return;
    }

    DB::transaction(function () use ($jadwal, $pilihan) {
        foreach (['driver', 'kondektur', 'kernet'] as $posisi) {
            if (isset($pilihan[$posisi])) {
                $jadwal->kru()->updateOrCreate(
                    ['posisi' => $posisi],
                    ['sdm_id' => $pilihan[$posisi]]
                );
            } else {
                $jadwal->kru()->where('posisi', $posisi)->delete();
            }
        }
    });

    $this->closeKruModal();
    session()->flash('success', 'Kru berhasil disimpan.');
}

public function closeKruModal()
{
    $this->resetValidation();
    $this->reset([
        'showKruModal', 'kruJadwalId', 'kruInfo',
        'kru_driver', 'kru_kondektur', 'kru_kernet',
    ]);
}

    public function render()
    {
        $query = Jadwal::with(['trayek', 'armada', 'kru.sdm']);

        if ($this->filterMulai) {
            $query->whereDate('tanggal', '>=', $this->filterMulai);
        }
        if ($this->filterSelesai) {
            $query->whereDate('tanggal', '<=', $this->filterSelesai);
        }

        return view('livewire.jadwal.index', [
            'sdmList' => SdmModel::bukanOwner()->orderBy('nama')->get(),
            'jadwals' => $query->orderBy('tanggal')->orderBy('jam')->paginate(15),
            'trayeks' => Trayek::orderBy('layanan')->get(),
            'armadas' => Armada::orderBy('kode')->get(),
        ]);
    }
}
