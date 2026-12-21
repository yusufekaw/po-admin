<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class Login extends Component
{
    public string $email = '';
    public string $password = '';
    public bool $remember = false;

    public function login()
    {
        $this->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        /*$this->ensureIsNotRateLimited();

        if (! Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => 'Email atau password salah.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());

        //$this->form->authenticate();


        session()->regenerate();

 

        //Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);

        //dd(Auth::check(), Auth::id());

        //$this->redirect(route('dashboard', absolute: false), navigate: true);
        //$this->redirect(route('dashboard', absolute: false));*/
        $this->ensureIsNotRateLimited();

    try {
        if (! Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            RateLimiter::hit($this->throttleKey());
            throw ValidationException::withMessages(['email' => 'Email atau password salah.']);
        }
    } catch (ValidationException $e) {
        throw $e; // biarkan pesan validasi normal tetap tampil
    } catch (\Throwable $e) {
        report($e);
        $this->addError('email', 'Login gagal: ' . $e->getMessage());
        return;
    }

    RateLimiter::clear($this->throttleKey());
    session()->regenerate();

    $this->redirect(route('dashboard', absolute: false));
    }

    protected function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout(request()));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => "Terlalu banyak percobaan. Coba lagi dalam {$seconds} detik.",
        ]);
    }

    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->email) . '|' . request()->ip());
    }
    
    public function render()
    {
        return view('livewire.auth.login');
    }
}
