@extends('layouts.app')

@section('title', 'Créer un événement')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm bg-white p-5">
            <h4 class="fw-bold text-navy mb-4">Informations sur l'événement</h4>
            <form action="/admin/events" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="form-label fw-bold small text-muted">Titre de l'événement</label>
                    <input type="text" name="titre" class="form-control @error('titre') is-invalid @enderror" value="{{ old('titre') }}" placeholder="Ex: Conférence sur l'IA" required>
                    @error('titre')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted">Catégorie</label>
                        <select name="categorie" class="form-select @error('categorie') is-invalid @enderror" required>
                            <option value="">Sélectionnez une catégorie</option>
                            <option value="Conférence" {{ old('categorie') == 'Conférence' ? 'selected' : '' }}>Conférence</option>
                            <option value="Atelier" {{ old('categorie') == 'Atelier' ? 'selected' : '' }}>Atelier</option>
                            <option value="Networking" {{ old('categorie') == 'Networking' ? 'selected' : '' }}>Networking</option>
                            <option value="Concert" {{ old('categorie') == 'Concert' ? 'selected' : '' }}>Concert</option>
                            <option value="Sport" {{ old('categorie') == 'Sport' ? 'selected' : '' }}>Sport</option>
                        </select>
                        @error('categorie')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-muted">Date & Heure</label>
                        <input type="datetime-local" name="date_evenement" class="form-control @error('date_evenement') is-invalid @enderror" value="{{ old('date_evenement') }}" required>
                        @error('date_evenement')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-8">
                        <label class="form-label fw-bold small text-muted">Lieu</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-geo-alt"></i></span>
                            <input type="text" name="lieu" class="form-control border-start-0 @error('lieu') is-invalid @enderror" value="{{ old('lieu') }}" placeholder="Ex: Paris, France" required>
                        </div>
                        @error('lieu')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-muted">Capacité Max</label>
                        <input type="number" name="capacite_max" class="form-control @error('capacite_max') is-invalid @enderror" value="{{ old('capacite_max') }}" placeholder="Ex: 100" min="1" required>
                        @error('capacite_max')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold small text-muted">Description</label>
                    <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="5" placeholder="Décrivez votre événement en quelques lignes...">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-3 mt-5">
                    <a href="/admin/dashboard" class="btn btn-light px-4">Annuler</a>
                    <button type="submit" class="btn btn-primary px-5 py-2 fw-bold">Créer l'événement</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
