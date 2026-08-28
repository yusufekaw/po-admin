{{-- resources/views/livewire/master-office/index.blade.php --}}
<div>
    <h1 class="text-xl font-bold mb-4">Master Office</h1>
    <livewire:organisasi.struktur />
    {{-- nanti section SDM & User di-include di sini juga --}}

    <div class="mt-10">
        <livewire:organisasi.karyawan />
    </div>
</div>