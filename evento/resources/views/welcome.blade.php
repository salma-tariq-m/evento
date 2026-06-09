@extends('layouts.guest')

@section('content')
<!-- Section Hero WOW -->
<section class="hero-prestige">
    <!-- Glowing Animated Background Orbs -->
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    <div class="container relative" style="z-index: 2;">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="reveal-slide-up stagger-container">
                    <h1 class="typewriter-title text-gradient-electric mb-3 stagger-item">
                        L'excellence événementielle
                    </h1>
                    <h2 class="fw-light text-gradient mb-4 stagger-item">
                        Créez des souvenirs <span class="text-gradient-electric fw-bold">inoubliables</span> avec Evento.
                    </h2>
                    <p class="lead text-muted mb-5 stagger-item">
                        La plateforme intelligente pour découvrir, organiser et vivre des moments d'exception. 
                        Design de prestige, gestion simplifiée.
                    </p>
                    <div class="d-flex gap-4 stagger-item">
                        <a href="/register" class="btn btn-primary btn-lg px-5 shadow-lg pulse-glow">
                            <i class="bi bi-stars me-2"></i> Découvrir
                        </a>
                        <a href="/events" class="btn btn-outline btn-lg px-5">
                            Voir l'agenda
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div class="reveal-scale-in">
                    <div class="thumb-container">
                        <img src="https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=800&q=80" 
                             alt="Luxury Event" class="img-fluid float-y w-100 h-100" style="object-fit: cover;">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Features -->
<section class="py-5 bg-dark-section">
    <div class="container">
        <div class="row g-5 stagger-container reveal-slide-up">
            <div class="col-md-4 stagger-item">
                <div class="card h-100 p-5 border-0 shadow-sm text-center text-md-start">
                    <div class="icon-box rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center mb-4 mx-auto mx-md-0" style="width: 70px; height: 70px; border: 1px solid rgba(108, 99, 255, 0.2);">
                        <i class="bi bi-gem fs-2"></i>
                    </div>
                    <h3 class="h4 fw-bold mb-3 text-gradient-electric">Prestige</h3>
                    <p class="text-muted mb-0">Une interface raffinée pour des événements d'exception, pensée pour l'élégance.</p>
                </div>
            </div>
            <div class="col-md-4 stagger-item">
                <div class="card h-100 p-5 border-0 shadow-sm text-center text-md-start">
                    <div class="icon-box rounded-circle bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center mb-4 mx-auto mx-md-0" style="width: 70px; height: 70px; border: 1px solid rgba(0, 242, 254, 0.2);">
                        <i class="bi bi-lightning-charge fs-2"></i>
                    </div>
                    <h3 class="h4 fw-bold mb-3 text-gradient-electric">Fluidité</h3>
                    <p class="text-muted mb-0">Gestion en temps réel et inscriptions instantanées pour une expérience sans couture.</p>
                </div>
            </div>
            <div class="col-md-4 stagger-item">
                <div class="card h-100 p-5 border-0 shadow-sm text-center text-md-start">
                    <div class="icon-box rounded-circle bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center mb-4 mx-auto mx-md-0" style="width: 70px; height: 70px; border: 1px solid rgba(255, 0, 127, 0.2);">
                        <i class="bi bi-graph-up-arrow fs-2"></i>
                    </div>
                    <h3 class="h4 fw-bold mb-3 text-gradient-electric">Analyse</h3>
                    <p class="text-muted mb-0">Statistiques avancées et rapports détaillés pour optimiser chaque événement.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Événements -->
<section class="py-5 bg-darker-section">
    <div class="container">
        <div class="reveal-slide-up mb-5">
            <div class="d-flex justify-content-between align-items-end flex-wrap gap-3">
                <div>
                    <h2 class="fw-bold text-gradient mb-2">Agenda de Prestige</h2>
                    <div class="line-grow" style="height: 4px; width: 80px; border-radius: 2px; background: var(--grad-electric);"></div>
                </div>
                <a href="/events" class="btn btn-outline px-4 py-2">
                    Explorer tout l'agenda <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
        
        <div class="row g-4 stagger-container reveal-slide-up">
            @forelse($upcoming_events as $event)
                <div class="col-md-4 stagger-item">
                    <x-event-card :event="$event" />
                </div>
            @empty
                <div class="col-12 text-center py-5 rounded-4" style="background: rgba(255, 255, 255, 0.02); border: 1px dashed var(--border-color);">
                    <p class="text-muted fs-5 mb-0">Aucun événement à venir pour le moment.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Section Stats WOW -->
<section class="py-5 bg-dark-section">
    <div class="container">
        <div class="row g-4 text-center stagger-container reveal-slide-up">
            <div class="col-md-3 stagger-item">
                <div class="stat-card">
                    <h2 class="display-4 fw-bold text-gradient-electric mb-1 count-up" data-count="150">0</h2>
                    <p class="text-muted fw-semibold uppercase small tracking-wider mb-3">Événements</p>
                    <div class="mx-auto" style="height: 2px; width: 30px; background: var(--primary);"></div>
                </div>
            </div>
            <div class="col-md-3 stagger-item">
                <div class="stat-card">
                    <h2 class="display-4 fw-bold text-gradient-electric mb-1 count-up" data-count="1200">0</h2>
                    <p class="text-muted fw-semibold uppercase small tracking-wider mb-3">Participants</p>
                    <div class="mx-auto" style="height: 2px; width: 30px; background: var(--secondary);"></div>
                </div>
            </div>
            <div class="col-md-3 stagger-item">
                <div class="stat-card">
                    <h2 class="display-4 fw-bold text-gradient-electric mb-1 count-up" data-count="98">0</h2>
                    <p class="text-muted fw-semibold uppercase small tracking-wider mb-3">Satisfaction %</p>
                    <div class="mx-auto" style="height: 2px; width: 30px; background: var(--accent);"></div>
                </div>
            </div>
            <div class="col-md-3 stagger-item">
                <div class="stat-card">
                    <h2 class="display-4 fw-bold text-gradient-electric mb-1 count-up" data-count="25">0</h2>
                    <p class="text-muted fw-semibold uppercase small tracking-wider mb-3">Villes</p>
                    <div class="mx-auto" style="height: 2px; width: 30px; background: var(--primary);"></div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
