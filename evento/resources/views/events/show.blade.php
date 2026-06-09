@extends('layouts.app')

@section('title', 'Détails de l\'événement')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm bg-white overflow-hidden mb-4">
            <div class="card-header p-0 position-relative">
                <img src="https://images.unsplash.com/photo-1540575861501-7cf05a4b125a?auto=format&fit=crop&w=1200&q=80" class="img-fluid w-100" style="height: 300px; object-fit: crop;" alt="Event cover">
                <div class="position-absolute top-0 end-0 m-3">
                    @if($event->statut === 'ouvert')
                        <span class="badge badge-status badge-status-success">Ouvert</span>
                    @elseif($event->statut === 'complet')
                        <span class="badge badge-status badge-status-warning">Complet</span>
                    @else
                        <span class="badge badge-status badge-status-danger">Annulé</span>
                    @endif
                </div>
            </div>
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="badge-orange badge mb-2">{{ $event->categorie }}</span>
                        <h2 class="fw-bold text-navy mb-0">{{ $event->titre }}</h2>
                    </div>
                    @if($event->note_moyenne > 0)
                    <div class="text-end">
                        <div class="text-warning mb-1">
                            @for($i=1; $i<=5; $i++)
                                <i class="bi bi-star{{ $i <= round($event->note_moyenne) ? '-fill' : '' }}"></i>
                            @endfor
                        </div>
                        <span class="fw-bold text-navy">{{ $event->note_moyenne }} / 5</span>
                        <div class="small text-muted">{{ $event->evaluations->count() }} avis</div>
                    </div>
                    @endif
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                <i class="bi bi-calendar3 text-navy"></i>
                            </div>
                            <div>
                                <div class="small text-muted">Date & Heure</div>
                                <div class="fw-bold">{{ $event->date_evenement->format('d M Y, H:i') }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                <i class="bi bi-geo-alt text-navy"></i>
                            </div>
                            <div>
                                <div class="small text-muted">Lieu</div>
                                <div class="fw-bold">{{ $event->lieu }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                <i class="bi bi-person text-navy"></i>
                            </div>
                            <div>
                                <div class="small text-muted">Organisateur</div>
                                <div class="fw-bold">{{ $event->createur ? $event->createur->nom : 'Inconnu' }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <h5 class="fw-bold text-navy mb-3">Description</h5>
                <p class="text-muted mb-4">{{ $event->description ?: 'Aucune description fournie.' }}</p>

                <div class="p-4 rounded-3 bg-light">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold text-navy mb-0">Capacité de l'événement</h6>
                        <span class="fw-bold">{{ $event->nb_inscrits }} / {{ $event->capacite_max }} inscrits</span>
                    </div>
                    <div class="progress mb-2" style="height: 8px;">
                        <div class="progress-bar" style="width: {{ ($event->nb_inscrits/$event->capacite_max)*100 }}%"></div>
                    </div>
                    <div class="small text-muted">
                        <i class="bi bi-info-circle me-1"></i> Il reste <strong>{{ $placesRestantes }}</strong> places disponibles.
                    </div>
                </div>
            </div>
        </div>

        <!-- Évaluations -->
        <div class="card border-0 shadow-sm bg-white p-4 mb-4">
            <h5 class="fw-bold text-navy mb-4">Évaluations de la communauté</h5>
            
            @auth
                @if($userParticipation && $event->date_evenement < now())
                <div class="bg-light p-4 rounded-3 mb-4">
                    <h6 class="fw-bold text-navy mb-3">Donnez votre avis</h6>
                    <form action="/events/{{ $event->id }}/evaluate" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Note</label>
                            <div class="d-flex gap-2">
                                @for($i=1; $i<=5; $i++)
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="note" id="note{{ $i }}" value="{{ $i }}" required>
                                    <label class="form-check-label" for="note{{ $i }}">{{ $i }} <i class="bi bi-star-fill text-warning"></i></label>
                                </div>
                                @endfor
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Commentaire</label>
                            <textarea name="commentaire" class="form-control" rows="3" placeholder="Qu'avez-vous pensé de cet événement ?"></textarea>
                        </div>
                        <button type="submit" class="btn btn-navy btn-sm">Envoyer l'évaluation</button>
                    </form>
                </div>
                @endif
            @endauth

            <div class="evaluation-list">
                @forelse($event->evaluations as $evaluation)
                <div class="d-flex mb-4 pb-4 border-bottom last-child-border-0">
                    <div class="flex-shrink-0">
                        <div class="rounded-circle bg-navy text-white d-flex align-items-center justify-content-center fw-bold" style="width: 48px; height: 48px;">
                            {{ strtoupper(substr($evaluation->utilisateur->nom, 0, 1)) }}
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <h6 class="fw-bold text-navy mb-0">{{ $evaluation->utilisateur->nom }}</h6>
                            <span class="small text-muted">{{ $evaluation->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="text-warning mb-2">
                            @for($i=1; $i<=5; $i++)
                                <i class="bi bi-star{{ $i <= $evaluation->note ? '-fill' : '' }}"></i>
                            @endfor
                        </div>
                        <p class="text-muted small mb-0">{{ $evaluation->commentaire }}</p>
                    </div>
                </div>
                @empty
                <div class="text-center py-4 text-muted small">
                    <i class="bi bi-chat-left-dots fs-3 d-block mb-2"></i>
                    Aucune évaluation pour le moment.
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm bg-white p-4 sticky-top" style="top: 20px; z-index: 1000;">
            <h5 class="fw-bold text-navy mb-4">Inscription</h5>
            
            @auth
                @if($userParticipation)
                    <div class="alert alert-success bg-success bg-opacity-10 border-0 text-success small mb-4">
                        <i class="bi bi-check-circle-fill me-2"></i> Vous êtes inscrit à cet événement.
                    </div>
                    <form action="/events/{{ $event->id }}/cancel" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger w-100 py-2">
                            <i class="bi bi-x-circle me-2"></i> Annuler mon inscription
                        </button>
                    </form>
                @else
                    @if($event->statut === 'ouvert' && $event->date_evenement > now())
                        <p class="small text-muted mb-4">Réservez votre place dès maintenant pour participer à cet événement unique.</p>
                        <form action="/events/{{ $event->id }}/register" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary w-100 py-3 shadow-sm fw-bold">
                                <i class="bi bi-pencil-square me-2"></i> S'inscrire maintenant
                            </button>
                        </form>
                    @elseif($event->statut === 'complet')
                        <button class="btn btn-secondary w-100 py-3 disabled">
                            <i class="bi bi-slash-circle me-2"></i> Événement complet
                        </button>
                    @else
                        <button class="btn btn-light w-100 py-3 disabled">
                            <i class="bi bi-clock-history me-2"></i> Inscriptions fermées
                        </button>
                    @endif
                @endif
            @else
                <div class="text-center">
                    <p class="small text-muted mb-4">Vous devez être connecté pour vous inscrire.</p>
                    <a href="/login" class="btn btn-navy w-100 py-2 mb-2">Se connecter</a>
                    <a href="/register" class="btn btn-link text-navy text-decoration-none small">Créer un compte</a>
                </div>
            @endauth

            <hr class="my-4">
            
            <div class="d-flex align-items-center mb-3">
                <i class="bi bi-shield-check text-success me-2"></i>
                <span class="small">Paiement sécurisé</span>
            </div>
            <div class="d-flex align-items-center mb-3">
                <i class="bi bi-ticket-perforated text-navy me-2"></i>
                <span class="small">Billet numérique envoyé par email</span>
            </div>
            <div class="d-flex align-items-center">
                <i class="bi bi-arrow-repeat text-navy me-2"></i>
                <span class="small">Annulation possible jusqu'à 24h avant</span>
            </div>
        </div>
    </div>
</div>
@endsection
