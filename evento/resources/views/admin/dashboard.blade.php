@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="row g-4 mb-5">
    <div class="col-md-3">
        <div class="card p-4 border-0 shadow-sm bg-white">
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-navy text-white d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                    <i class="bi bi-calendar-event fs-5"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0 text-navy">{{ $stats['total_events'] }}</h3>
                    <p class="text-muted small mb-0">Événements</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-4 border-0 shadow-sm bg-white">
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                    <i class="bi bi-people fs-5"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0 text-navy">{{ $stats['total_users'] }}</h3>
                    <p class="text-muted small mb-0">Utilisateurs</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-4 border-0 shadow-sm bg-white">
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                    <i class="bi bi-person-check fs-5"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0 text-navy">{{ $stats['total_participations'] }}</h3>
                    <p class="text-muted small mb-0">Participations</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-4 border-0 shadow-sm bg-white">
            <div class="d-flex align-items-center">
                <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                    <i class="bi bi-star-fill fs-5"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0 text-navy">{{ number_format($stats['avg_note'], 1) }}</h3>
                    <p class="text-muted small mb-0">Note Moyenne</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm bg-white">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold text-navy mb-0">Derniers événements créés</h5>
                <a href="/admin/events/create" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg"></i> Nouvel événement
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="px-4">ID</th>
                                <th>Titre</th>
                                <th>Catégorie</th>
                                <th>Date</th>
                                <th>Inscrits</th>
                                <th>Statut</th>
                                <th class="px-4 text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($latest_events as $event)
                            <tr>
                                <td class="px-4">#{{ $event->id }}</td>
                                <td>
                                    <div class="fw-bold text-navy">{{ $event->titre }}</div>
                                    <div class="small text-muted">{{ Str::limit($event->description, 50) }}</div>
                                </td>
                                <td><span class="badge bg-light text-navy border">{{ $event->categorie }}</span></td>
                                <td>{{ $event->date_evenement->format('d/m/Y H:i') }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span class="me-2">{{ $event->nb_inscrits }}/{{ $event->capacite_max }}</span>
                                        <div class="progress flex-grow-1" style="height: 4px; max-width: 60px;">
                                            <div class="progress-bar" style="width: {{ ($event->nb_inscrits/$event->capacite_max)*100 }}%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($event->statut === 'ouvert')
                                        <span class="badge bg-success-subtle text-success">Ouvert</span>
                                    @elseif($event->statut === 'complet')
                                        <span class="badge bg-warning-subtle text-warning">Complet</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger">Annulé</span>
                                    @endif
                                </td>
                                <td class="px-4 text-end">
                                    <a href="/events/{{ $event->id }}" class="btn btn-light btn-sm"><i class="bi bi-eye"></i></a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
