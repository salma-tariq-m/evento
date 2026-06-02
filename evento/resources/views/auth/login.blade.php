@extends('layouts.guest')

@section('content')
<div class="row justify-content-center py-5">
    <div class="col-md-5">
        <div class="card shadow-lg border-0 overflow-hidden">
            <div class="card-header py-4 text-center border-0" style="background: var(--navy);">
                <h3 class="fw-bold mb-0 text-white">Connexion</h3>
                <p class="text-white-50 mb-0 small">Accédez à votre compte Evento</p>
            </div>
            <div class="card-body p-5">
                <form action="/login" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label text-navy fw-semibold">Adresse Email</label>
                        <input type="email" name="email" class="form-control form-control-lg @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-navy fw-semibold">Mot de passe</label>
                        <input type="password" name="password" class="form-control form-control-lg" required>
                    </div>
                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="remember">
                        <label class="form-check-label text-muted" for="remember">Se souvenir de moi</label>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg w-100 py-3 shadow-sm mb-4">Se connecter</button>
                    
                    <div class="text-center">
                        <p class="text-muted small">Vous n'avez pas de compte ? <a href="/register" class="text-navy fw-bold text-decoration-none">Inscrivez-vous</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
