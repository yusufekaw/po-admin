<div>
    <form wire:submit="register" class="space-y-4">

        <div class="border-b pb-4 mb-2">
            <h3 class="font-semibold mb-3">Data Perusahaan</h3>

            <div class="mb-3">
                <x-input-label for="nama_perusahaan" value="Nama Perusahaan" />
                <x-text-input wire:model="nama_perusahaan" id="nama_perusahaan" class="block mt-1 w-full" type="text" required />
                <x-input-error :messages="$errors->get('nama_perusahaan')" class="mt-1" />
            </div>

            <div class="mb-3">
                <x-input-label for="alamat_perusahaan" value="Alamat (opsional)" />
                <x-text-input wire:model="alamat_perusahaan" id="alamat_perusahaan" class="block mt-1 w-full" type="text" />
                <x-input-error :messages="$errors->get('alamat_perusahaan')" class="mt-1" />
            </div>

            <div>
                <x-input-label for="telepon_perusahaan" value="Telepon (opsional)" />
                <x-text-input wire:model="telepon_perusahaan" id="telepon_perusahaan" class="block mt-1 w-full" type="text" />
                <x-input-error :messages="$errors->get('telepon_perusahaan')" class="mt-1" />
            </div>
        </div>

        <div>
            <h3 class="font-semibold mb-3">Data Anda (Owner)</h3>

            <div class="mb-3">
                <x-input-label for="nama" value="Nama Lengkap" />
                <x-text-input wire:model="nama" id="nama" class="block mt-1 w-full" type="text" required autofocus />
                <x-input-error :messages="$errors->get('nama')" class="mt-1" />
            </div>

            <div class="mb-3">
                <x-input-label for="email" value="Email" />
                <x-text-input wire:model="email" id="email" class="block mt-1 w-full" type="email" required />
                <x-input-error :messages="$errors->get('email')" class="mt-1" />
            </div>

            <div class="mb-3">
                <x-input-label for="password" value="Password" />
                <x-text-input wire:model="password" id="password" class="block mt-1 w-full" type="password" required />
                <x-input-error :messages="$errors->get('password')" class="mt-1" />
            </div>

            <div>
                <x-input-label for="password_confirmation" value="Konfirmasi Password" />
                <x-text-input wire:model="password_confirmation" id="password_confirmation" class="block mt-1 w-full" type="password" required />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
            </div>
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600" href="{{ route('login') }}" wire:navigate>
                Sudah punya akun?
            </a>
            <x-primary-button class="ms-4">Daftar</x-primary-button>
        </div>
    </form>
</div>