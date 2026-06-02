@extends('layouts.guest')

@section('content')
<div class="row justify-content-center py-5">
    <div class="col-md-6">
        <div class="card shadow-lg border-0 overflow-hidden">
            <div class="card-header py-4 text-center border-0" style="background: var(--navy);">
                <h3 class="fw-bold mb-0 text-white">Inscription</h3>
                <p class="text-white-50 mb-0 small">Rejoignez la communauté Evento</p>
            </div>
            <div class="card-body p-5">
                <form action="/register" method="POST">
                    @csrf
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <label class="form-label text-navy fw-semibold">Nom Complet</label>
                            <input type="text" name="nom" class="form-control form-control-lg @error('nom') is-invalid @enderror" value="{{ old('nom') }}" required>
                            @error('nom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-navy fw-semibold">Adresse Email</label>
                        <input type="email" name="email" class="form-control form-control-lg @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label text-navy fw-semibold">Mot de passe</label>
                            <input type="password" name="password" class="form-control form-control-lg @error('password') is-invalid @enderror" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-navy fw-semibold">Confirmer</label>
                            <input type="password" name="password_confirmation" class="form-control form-control-lg" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-navy fw-semibold">Vous êtes :</label>
                        <div class="d-flex gap-4">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="role" id="roleUser" value="user" checked>
                                <label class="form-check-label" for="roleUser">Utilisateur</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="role" id="roleAdmin" value="admin">
                                <label class="form-check-label" for="roleAdmin">Administrateur</label>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg w-100 py-3 shadow-sm mb-4">S'inscrire</button>
                    
                    <div class="text-center">
                        <p class="text-muted small">Vous avez déjà un compte ? <a href="/login" class="text-navy fw-bold text-decoration-none">Connectez-vous</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
