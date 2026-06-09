<div class="card h-100 border-0"> 
   <div class="card-header border-0 p-0 position-relative thumb-container"> 
      <img src="https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="{{ $event->titre }}" style="height: 220px; object-fit: cover;">
      <div class="position-absolute top-0 start-0 m-3">
         <span class="badge badge-custom shadow-sm">{{ $event->categorie }}</span> 
      </div>
   </div> 
   <div class="card-body p-4"> 
      <h3 class="h5 fw-bold mb-3">{{ $event->titre }}</h3> 
      
      <div class="d-flex align-items-center text-muted small mb-2">
         <i class="bi bi-calendar3 me-2 text-primary"></i> 
         <span>{{ $event->date_evenement->format('d M Y, H:i') }}</span>
      </div>
      <div class="d-flex align-items-center text-muted small mb-4">
         <i class="bi bi-geo-alt me-2 text-primary"></i> 
         <span>{{ $event->lieu }}</span>
      </div>
      
      <div class="mb-4"> 
         <div class="d-flex justify-content-between small mb-2"> 
            <span class="fw-bold text-light">{{ $event->nb_inscrits }} / {{ $event->capacite_max }}</span> 
            <span class="text-muted">{{ max(0, $event->capacite_max - $event->nb_inscrits) }} places</span> 
         </div> 
         <div class="progress" style="height: 6px;"> 
            <div class="progress-bar" style="width: {{ ($event->nb_inscrits/$event->capacite_max)*100 }}%;"></div> 
         </div> 
      </div> 
      
      <div class="d-flex justify-content-between align-items-center">
         @if($event->statut === 'ouvert') 
             <span class="badge badge-status badge-status-success">Ouvert</span> 
         @elseif($event->statut === 'complet') 
             <span class="badge badge-status badge-status-warning">Complet</span> 
         @else 
             <span class="badge badge-status badge-status-danger">Annulé</span> 
         @endif 
         
         @if($event->note_moyenne > 0)
             <div class="text-warning small fw-bold">
                 <i class="bi bi-star-fill me-1"></i> {{ number_format($event->note_moyenne, 1) }}
             </div>
         @endif
      </div>
   </div> 
   <div class="card-footer border-0 p-4 pt-0"> 
      <a href="/events/{{ $event->id }}" class="btn btn-primary w-100 py-2">
         Détails <i class="bi bi-arrow-right ms-2"></i>
      </a> 
   </div> 
</div> 
