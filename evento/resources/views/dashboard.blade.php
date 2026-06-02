@extends('layouts.app')

@section('title', 'Mon Dashboard')

@section('content')
<div class="row g-4 mb-5">
    <div class="col-md-3">
        <div class="card p-4 border-0 shadow-sm bg-white">
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-orange text-navy d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                    <i class="bi bi-calendar-check fs-5"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0 text-navy">{{ $stats['total_inscriptions'] }}</h3>
                    <p class="text-muted small mb-0">Inscriptions</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-4 border-0 shadow-sm bg-white">
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                    <i class="bi bi-clock-history fs-5"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0 text-navy">{{ $stats['upcoming_events'] }}</h3>
                    <p class="text-muted small mb-0">À venir</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-4 border-0 shadow-sm bg-white">
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                    <i class="bi bi-star fs-5"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0 text-navy">{{ $stats['evaluations_done'] }}</h3>
                    <p class="text-muted small mb-0">Évaluations</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-4 border-0 shadow-sm bg-white">
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                    <i class="bi bi-graph-up fs-5"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0 text-navy">{{ number_format($stats['avg_note_given'], 1) }}</h3>
                    <p class="text-muted small mb-0">Note Moyenne</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm bg-white">
            <div class="card-header bg-white py-3 border-bottom-0">
                <h5 class="fw-bold text-navy mb-0">Mes inscriptions récentes</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="px-4 border-0 small text-muted text-uppercase">Événement</th>
                                <th class="border-0 small text-muted text-uppercase">Date</th>
                                <th class="border-0 small text-muted text-uppercase">Statut</th>
                                <th class="px-4 border-0 small text-muted text-uppercase text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($my_inscriptions as $participation)
                            <tr>
                                <td class="px-4">
                                    <div class="fw-bold text-navy">{{ $participation->evenement->titre }}</div>
                                    <div class="small text-muted">{{ $participation->evenement->categorie }}</div>
                                </td>
                                <td>
                                    <div class="small">{{ $participation->evenement->date_evenement->format('d/m/Y') }}</div>
                                    <div class="small text-muted">{{ $participation->evenement->date_evenement->format('H:i') }}</div>
                                </td>
                                <td>
                                    @if($participation->statut === 'inscrit')
                                        <span class="badge rounded-pill bg-success bg-opacity-10 text-success">Inscrit</span>
                                    @else
                                        <span class="badge rounded-pill bg-danger bg-opacity-10 text-danger">Annulé</span>
                                    @endif
                                </td>
                                <td class="px-4 text-end">
                                    <a href="/events/{{ $participation->evenement_id }}" class="btn btn-light btn-sm rounded-circle">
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
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-navy text-white p-4">
            <h5 class="fw-bold mb-3" style="color: var(--orange);">Explorez de nouveaux horizons</h5>
            <p class="small text-white-50 mb-4">Découvrez des événements qui correspondent à vos centres d'intérêt et inscrivez-vous en un clic.</p>
            <a href="/events" class="btn btn-primary w-100 py-2">Explorer les événements</a>
        </div>
        
        <div class="card border-0 shadow-sm bg-white p-4 mt-4">
            <h5 class="fw-bold text-navy mb-3">Besoin d'aide ?</h5>
            <div class="d-flex align-items-center mb-3">
                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-3" style="width: 32px; height: 32px;">
                    <i class="bi bi-question-circle text-navy"></i>
                </div>
                <div class="small">Centre d'assistance</div>
            </div>
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-3" style="width: 32px; height: 32px;">
                    <i class="bi bi-chat-left-text text-navy"></i>
                </div>
                <div class="small">Contactez le support</div>
            </div>
        </div>
    </div>
</div>
@endsection
