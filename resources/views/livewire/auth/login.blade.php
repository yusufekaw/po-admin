{{-- resources/views/livewire/auth/login.blade.php --}}
<div>
    login ya
    <form wire:submit="login" class="space-y-4">

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input wire:model="email" name="email" id="email" class="block mt-1 w-full" type="email" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div>
            <x-input-label for="password" value="Password" />
            <x-text-input wire:model="password" name="password" id="password" class="block mt-1 w-full" type="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div class="flex items-center justify-between">
            <label class="flex items-center">
                <input wire:model="remember" type="checkbox" class="rounded border-gray-300">
                <span class="ms-2 text-sm text-gray-600">Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-gray-600 underline" href="{{ route('password.request') }}" wire:navigate>
                    Lupa password?
                </a>
            @endif
        </div>

        <div class="flex items-center justify-end">
            <a class="underline text-sm text-gray-600 me-3" href="{{ route('register') }}" wire:navigate>
                Belum punya akun?
            </a>
            <x-primary-button>Masuk</x-primary-button>
        </div>
    </form>
</div>