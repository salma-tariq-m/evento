@extends('layouts.app')

@section('title', 'Mon Dashboard')

@section('content')
<div class="row g-4 mb-5 stagger-container reveal-slide-up">
    <!-- Stat Item 1 -->
    <div class="col-12 col-sm-6 col-xl-3 stagger-item">
        <div class="card stat-card p-4 border-0">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-muted small uppercase tracking-wider fw-semibold">Inscriptions</span>
                <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; border: 1px solid rgba(108, 99, 255, 0.25);">
                    <i class="bi bi-calendar-check fs-5"></i>
                </div>
            </div>
            <h2 class="display-5 fw-bold text-gradient-electric mb-0 count-up" data-count="{{ $stats['total_inscriptions'] }}">0</h2>
        </div>
    </div>
    
    <!-- Stat Item 2 -->
    <div class="col-12 col-sm-6 col-xl-3 stagger-item">
        <div class="card stat-card p-4 border-0">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-muted small uppercase tracking-wider fw-semibold">À venir</span>
                <div class="rounded-circle bg-secondary bg-opacity-10 text-secondary d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; border: 1px solid rgba(0, 242, 254, 0.25);">
                    <i class="bi bi-clock-history fs-5"></i>
                </div>
            </div>
            <h2 class="display-5 fw-bold text-gradient-electric mb-0 count-up" data-count="{{ $stats['upcoming_events'] }}">0</h2>
        </div>
    </div>
    
    <!-- Stat Item 3 -->
    <div class="col-12 col-sm-6 col-xl-3 stagger-item">
        <div class="card stat-card p-4 border-0">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-muted small uppercase tracking-wider fw-semibold">Évaluations</span>
                <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; border: 1px solid rgba(108, 99, 255, 0.25);">
                    <i class="bi bi-star fs-5"></i>
                </div>
            </div>
            <h2 class="display-5 fw-bold text-gradient-electric mb-0 count-up" data-count="{{ $stats['evaluations_done'] }}">0</h2>
        </div>
    </div>
    
    <!-- Stat Item 4 -->
    <div class="col-12 col-sm-6 col-xl-3 stagger-item">
        <div class="card stat-card p-4 border-0">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-muted small uppercase tracking-wider fw-semibold">Note Moyenne</span>
                <div class="rounded-circle bg-secondary bg-opacity-10 text-secondary d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; border: 1px solid rgba(0, 242, 254, 0.25);">
                    <i class="bi bi-graph-up fs-5"></i>
                </div>
            </div>
            <h2 class="display-5 fw-bold text-gradient-electric mb-0 count-up" data-count="{{ number_format($stats['avg_note_given'], 1) }}">0</h2>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card border-0 shadow-sm bg-card">
            <div class="card-header py-3 border-bottom-0">
                <h5 class="fw-bold text-gradient mb-0">Mes inscriptions récentes</h5>
            </div>
            <div class="card-body p-0">
                <!-- Desktop Table View (>= 576px) -->
                <div class="table-responsive d-none d-sm-block">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="px-4 border-0">Événement</th>
                                <th class="border-0">Date</th>
                                <th class="border-0">Statut</th>
                                <th class="px-4 border-0 text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($my_inscriptions as $participation)
                            <tr>
                                <td class="px-4">
                                    <div class="fw-bold text-light">{{ $participation->evenement->titre }}</div>
                                    <div class="small text-muted">{{ $participation->evenement->categorie }}</div>
                                </td>
                                <td>
                                    <div class="small">{{ $participation->evenement->date_evenement->format('d/m/Y') }}</div>
                                    <div class="small text-muted">{{ $participation->evenement->date_evenement->format('H:i') }}</div>
                                </td>
                                <td>
                                    @if($participation->statut === 'inscrit')
                                        <span class="badge badge-status badge-status-success">Inscrit</span>
                                    @else
                                        <span class="badge badge-status badge-status-danger">Annulé</span>
                                    @endif
                                </td>
                                <td class="px-4 text-end">
                                    <a href="/events/{{ $participation->evenement_id }}" class="btn-icon">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <i class="bi bi-calendar-x fs-1 d-block mb-3"></i>
                                    Vous n'avez aucune inscription.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Card List View (< 576px) -->
                <div class="d-block d-sm-none p-3">
                    @forelse($my_inscriptions as $participation)
                    <div class="card p-3 mb-3 border-0 bg-dark-section" style="background: rgba(255, 255, 255, 0.02); border: 1px solid var(--border-color) !important;">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h4 class="h6 fw-bold mb-1 text-light">{{ $participation->evenement->titre }}</h4>
                                <span class="badge badge-custom py-1 px-2" style="font-size: 0.65rem;">{{ $participation->evenement->categorie }}</span>
                            </div>
                            @if($participation->statut === 'inscrit')
                                <span class="badge badge-status badge-status-success">Inscrit</span>
                            @else
                                <span class="badge badge-status badge-status-danger">Annulé</span>
                            @endif
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted small">
                                <i class="bi bi-calendar3 me-1 text-primary"></i> 
                                {{ $participation->evenement->date_evenement->format('d/m H:i') }}
                            </span>
                            <a href="/events/{{ $participation->evenement_id }}" class="btn btn-primary btn-sm py-1 px-3" style="font-size: 0.8rem;">
                                Voir
                            </a>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-calendar-x fs-2 d-block mb-2"></i>
                        Vous n'avez aucune inscription.
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <!-- Explorer Sidebar CTA -->
        <div class="card border-0 shadow-sm p-4 text-center text-sm-start mb-4" style="background: linear-gradient(135deg, var(--bg-card) 0%, rgba(108, 99, 255, 0.15) 100%);">
            <h5 class="fw-bold mb-3 text-gradient-electric">Explorez de nouveaux horizons</h5>
            <p class="small text-muted mb-4">Découvrez des événements qui correspondent à vos centres d'intérêt et inscrivez-vous en un clic.</p>
            <a href="/events" class="btn btn-primary w-100 py-2">Explorer les événements</a>
        </div>
        
        <!-- Assistance Card -->
        <div class="card border-0 shadow-sm p-4">
            <h5 class="fw-bold text-gradient mb-3">Besoin d'aide ?</h5>
            <div class="d-flex align-items-center mb-3">
                <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center me-3" style="width: 36px; height: 36px; border: 1px solid rgba(108, 99, 255, 0.2);">
                    <i class="bi bi-question-circle"></i>
                </div>
                <div class="small text-muted fw-semibold">Centre d'assistance</div>
            </div>
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-secondary bg-opacity-10 text-secondary d-flex align-items-center justify-content-center me-3" style="width: 36px; height: 36px; border: 1px solid rgba(0, 242, 254, 0.2);">
                    <i class="bi bi-chat-left-text"></i>
                </div>
                <div class="small text-muted fw-semibold">Contactez le support</div>
            </div>
        </div>
    </div>
</div>
@endsection
