@extends('layouts.guest')

@section('content')
<div class="row align-items-center py-5">
    <div class="col-lg-6">
        <h1 class="display-4 fw-bold text-navy mb-3">Connectez-vous à l'événement parfait</h1>
        <p class="lead text-muted mb-4">
            Découvrez, créez et participez aux meilleurs événements de votre région. 
            Evento vous simplifie la gestion et l'organisation.
        </p>
        <div class="d-flex gap-3">
            <a href="/register" class="btn btn-primary btn-lg px-4">Commencer maintenant</a>
            <a href="/events" class="btn btn-outline-navy btn-lg px-4">Explorer les événements</a>
        </div>
    </div>
    <div class="col-lg-6 d-none d-lg-block">
        <img src="https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=800&q=80" alt="Events" class="img-fluid rounded-4 shadow">
    </div>
</div>

<div class="row g-4 py-5">
    <div class="col-md-4">
        <div class="card h-100 p-4 border-0 shadow-sm">
            <div class="rounded-circle bg-orange text-navy d-flex align-items-center justify-content-center mb-3" style="width: 50px; height: 50px;">
                <i class="bi bi-plus-lg fs-4"></i>
            </div>
            <h4 class="fw-bold text-navy">Créer</h4>
            <p class="text-muted">Organisez vos propres événements en quelques clics et gérez les inscriptions facilement.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 p-4 border-0 shadow-sm">
            <div class="rounded-circle bg-orange text-navy d-flex align-items-center justify-content-center mb-3" style="width: 50px; height: 50px;">
                <i class="bi bi-people fs-4"></i>
            </div>
            <h4 class="fw-bold text-navy">Participer</h4>
            <p class="text-muted">Rejoignez des événements passionnants et rencontrez des personnes partageant vos intérêts.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 p-4 border-0 shadow-sm">
            <div class="rounded-circle bg-orange text-navy d-flex align-items-center justify-content-center mb-3" style="width: 50px; height: 50px;">
                <i class="bi bi-star fs-4"></i>
            </div>
            <h4 class="fw-bold text-navy">Évaluer</h4>
            <p class="text-muted">Donnez votre avis sur les événements auxquels vous avez participé pour aider la communauté.</p>
        </div>
    </div>
</div>

<div class="py-5">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h2 class="fw-bold text-navy">Événements à venir</h2>
            <p class="text-muted">Ne manquez pas ces opportunités</p>
        </div>
        <a href="/events" class="btn btn-link text-navy fw-bold text-decoration-none">Voir tout <i class="bi bi-arrow-right"></i></a>
    </div>
    
    <div class="row g-4">
        @forelse($upcoming_events as $event)
            <div class="col-md-4">
                <x-event-card :event="$event" />
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted">Aucun événement à venir pour le moment.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
