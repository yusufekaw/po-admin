{{-- resources/views/livewire/master-operasional/index.blade.php --}}
<div class="space-y-10">
    <h1 class="text-xl font-bold">Master Operasional</h1>

    <div>
        <h2 class="text-lg font-semibold mb-2">Armada</h2>
        <livewire:operasional.armada />
    </div>

    <div>
        <h2 class="text-lg font-semibold mb-2">Trayek</h2>
        <livewire:operasional.trayek />
    </div>

    <div>
        <h2 class="text-lg font-semibold mb-2">Kategori Operasional Jalan</h2>
        <livewire:operasional.kategori-operasional-jalan />
    </div>
</div>