@extends('layouts.app')

@section('title', 'Rapports & Statistiques')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm bg-white p-4">
            <h5 class="fw-bold text-navy mb-4">Top événements (par inscriptions)</h5>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr class="small text-muted text-uppercase">
                            <th>Événement</th>
                            <th class="text-center">Inscrits</th>
                            <th class="text-end">Remplissage</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($top_events as $event)
                        <tr>
                            <td>
                                <div class="fw-bold text-navy small">{{ $event->titre }}</div>
                                <div class="text-muted" style="font-size: 10px;">{{ $event->categorie }}</div>
                            </td>
                            <td class="text-center fw-bold">{{ $event->nb_inscrits }}</td>
                            <td class="text-end">
                                <div class="small">{{ number_format(($event->nb_inscrits/$event->capacite_max)*100, 1) }}%</div>
                                <div class="progress" style="height: 3px;">
                                    <div class="progress-bar" style="width: {{ ($event->nb_inscrits/$event->capacite_max)*100 }}%"></div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm bg-white p-4">
            <h5 class="fw-bold text-navy mb-4">Mieux notés</h5>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr class="small text-muted text-uppercase">
                            <th>Événement</th>
                            <th class="text-center">Note Moy.</th>
                            <th class="text-end">Avis</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($best_rated as $event)
                        <tr>
                            <td>
                                <div class="fw-bold text-navy small">{{ $event->titre }}</div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-warning text-navy">{{ number_format($event->note_moyenne, 1) }}</span>
                            </td>
                            <td class="text-end small text-muted">
                                {{ $event->evaluations()->count() }} avis
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm bg-white p-4">
            <h5 class="fw-bold text-navy mb-4">Actions de maintenance</h5>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="p-3 border rounded-3 d-flex align-items-center">
                        <div class="rounded-circle bg-light p-3 me-3">
                            <i class="bi bi-archive text-navy fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Archivage automatique</h6>
                            <p class="small text-muted mb-2">Clôture les événements passés.</p>
                            <form action="{{ route('admin.archive') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-navy btn-sm">Lancer maintenant</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 border rounded-3 d-flex align-items-center">
                        <div class="rounded-circle bg-light p-3 me-3">
                            <i class="bi bi-file-earmark-pdf text-navy fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Exporter le rapport</h6>
                            <p class="small text-muted mb-2">Générer un PDF des stats mensuelles.</p>
                            <button class="btn btn-outline-navy btn-sm">Exporter</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 border rounded-3 d-flex align-items-center">
                        <div class="rounded-circle bg-light p-3 me-3">
                            <i class="bi bi-shield-lock text-navy fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Logs d'audit</h6>
                            <p class="small text-muted mb-2">Consulter les actions système.</p>
                            <button class="btn btn-outline-navy btn-sm">Voir les logs</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
