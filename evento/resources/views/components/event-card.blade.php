<div class="card h-100" style="border-radius:12px; border:1px solid var(--border);"> 
   <div class="card-header" style="background:var(--navy); color:white; border-radius:12px 12px 0 0; padding:16px;"> 
     <span class="badge" style="background:var(--orange); color:var(--navy);">{{ $event->categorie }}</span> 
     <h5 class="mt-2 mb-0 fw-500 text-white">{{ $event->titre }}</h5> 
   </div> 
   <div class="card-body"> 
     <p class="text-muted small mb-1"><i class="bi bi-calendar3"></i> {{ $event->date_evenement->format('d/m/Y H:i') }}</p> 
     <p class="text-muted small mb-3"><i class="bi bi-geo-alt"></i> {{ $event->lieu }}</p> 
     <div class="mb-3"> 
       <div class="d-flex justify-content-between small mb-1"> 
         <span>{{ $event->nb_inscrits }} / {{ $event->capacite_max }} inscrits</span> 
         <span>{{ max(0, $event->capacite_max - $event->nb_inscrits) }} restantes</span> 
       </div> 
       <div class="progress" style="height:6px;"> 
         <div class="progress-bar" style="width:{{ ($event->nb_inscrits/$event->capacite_max)*100 }}%;"></div> 
       </div> 
     </div> 
     @if($event->statut === 'ouvert') 
       <span class="badge bg-success">Ouvert</span> 
     @elseif($event->statut === 'complet') 
       <span class="badge" style="background:var(--orange);color:var(--navy);">Complet</span> 
     @else 
       <span class="badge bg-danger">Annulé</span> 
     @endif 
     
     @if($event->note_moyenne > 0)
        <div class="mt-2 small text-warning">
            @for($i=1; $i<=5; $i++)
                <i class="bi bi-star{{ $i <= round($event->note_moyenne) ? '-fill' : '' }}"></i>
            @endfor
            <span class="text-muted ms-1">({{ $event->note_moyenne }})</span>
        </div>
     @endif
   </div> 
   <div class="card-footer bg-white border-top-0 pb-3" style="border-radius: 0 0 12px 12px;"> 
     <a href="/events/{{ $event->id }}" class="btn btn-navy btn-sm w-100">Voir les détails</a> 
   </div> 
 </div> 
