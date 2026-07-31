<x-guest-layout>
<div class="auth-ichtus-page">
    <div class="auth-ichtus-card">
        <div class="auth-ichtus-logo">
            <img src="/ictus/assets/img/logo/logo.png" alt="Clínica Ichtus">
        </div>
        <h1>Plataforma Ichtus</h1>
        <p class="sub">Panel de administración del sitio web</p>

        <x-auth-session-status class="admin-alert admin-alert-success admin-animate-in" :status="session('status')" />

        @if ($errors->has('login'))
            <div class="admin-alert admin-alert-danger admin-animate-in" role="alert">
                <i class="bi bi-exclamation-circle-fill me-1" aria-hidden="true"></i>{{ $errors->first('login') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div style="margin-bottom:1rem">
                <label class="admin-form-label" for="email">Correo</label>
                <input id="email" class="admin-form-control" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                <x-input-error :messages="$errors->get('email')" class="admin-alert admin-alert-danger" style="margin-top:.5rem;padding:.5rem" />
            </div>
            <div style="margin-bottom:1rem">
                <label class="admin-form-label" for="password">Contraseña</label>
                <input id="password" class="admin-form-control" type="password" name="password" required autocomplete="current-password">
                <x-input-error :messages="$errors->get('password')" class="admin-alert admin-alert-danger" style="margin-top:.5rem;padding:.5rem" />
            </div>
            <label style="display:flex;align-items:center;gap:.5rem;font-size:.8125rem;color:#94a3b8;margin-bottom:1.25rem">
                <input id="remember_me" type="checkbox" name="remember" style="accent-color:var(--ichtus-teal)">
                Recordarme en este equipo
            </label>
            <button type="submit" class="admin-btn admin-btn-primary" style="width:100%">
                <i class="bi bi-box-arrow-in-right"></i> Ingresar
            </button>
        </form>
    </div>
</div>
</x-guest-layout>
