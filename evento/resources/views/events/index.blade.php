@extends('layouts.app')

@section('title', 'Explorer les événements')

@section('content')
<div class="card border-0 shadow-sm bg-white p-4 mb-4">
    <form action="/events" method="GET" class="row g-3">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0 text-muted">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" name="search" class="form-control bg-light border-start-0" placeholder="Rechercher un événement..." value="{{ request('search') }}">
            </div>
        </div>
        <div class="col-md-3">
            <select name="categorie" class="form-select bg-light">
                <option value="">Toutes les catégories</option>
                <option value="Conférence" {{ request('categorie') == 'Conférence' ? 'selected' : '' }}>Conférence</option>
                <option value="Atelier" {{ request('categorie') == 'Atelier' ? 'selected' : '' }}>Atelier</option>
                <option value="Networking" {{ request('categorie') == 'Networking' ? 'selected' : '' }}>Networking</option>
                <option value="Concert" {{ request('categorie') == 'Concert' ? 'selected' : '' }}>Concert</option>
                <option value="Sport" {{ request('categorie') == 'Sport' ? 'selected' : '' }}>Sport</option>
            </select>
        </div>
        <div class="col-md-3">
            <select name="statut" class="form-select bg-light">
                <option value="">Tous les statuts</option>
                <option value="ouvert" {{ request('statut') == 'ouvert' ? 'selected' : '' }}>Ouvert</option>
                <option value="complet" {{ request('statut') == 'complet' ? 'selected' : '' }}>Complet</option>
                <option value="annule" {{ request('statut') == 'annule' ? 'selected' : '' }}>Annulé</option>
            </select>
        </div>
        <div class="col-md-1">
            <button type="submit" class="btn btn-navy w-100">Filtrer</button>
        </div>
    </form>
</div>

<div class="row g-4 mb-4">
    @forelse($events as $event)
        <div class="col-md-4">
            <x-event-card :event="$event" />
        </div>
    @empty
        <div class="col-12 text-center py-5">
            <i class="bi bi-calendar-x fs-1 text-muted d-block mb-3"></i>
            <h4 class="text-muted">Aucun événement trouvé</h4>
            <p class="text-muted">Essayez de modifier vos filtres de recherche.</p>
        </div>
    @endforelse
</div>

<div class="d-flex justify-content-center">
    {{ $events->links() }}
</div>
@endsection
