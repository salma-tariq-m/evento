@extends('layouts.app')

@section('title', 'Calendrier des événements')

@section('content')
<div class="card border-0 shadow-sm bg-white p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-navy mb-0">
            {{ $startOfMonth->translatedFormat('F Y') }}
        </h4>
        <div class="btn-group">
            <a href="?month={{ $startOfMonth->copy()->subMonth()->month }}&year={{ $startOfMonth->copy()->subMonth()->year }}" class="btn btn-outline-navy btn-sm">
                <i class="bi bi-chevron-left"></i>
            </a>
            <a href="?month={{ now()->month }}&year={{ now()->year }}" class="btn btn-outline-navy btn-sm">Aujourd'hui</a>
            <a href="?month={{ $startOfMonth->copy()->addMonth()->month }}&year={{ $startOfMonth->copy()->addMonth()->year }}" class="btn btn-outline-navy btn-sm">
                <i class="bi bi-chevron-right"></i>
            </a>
        </div>
    </div>

    <div class="calendar-grid">
        @php
            $daysInMonth = $startOfMonth->daysInMonth;
            $dayOfWeek = $startOfMonth->dayOfWeek; // 0 (Sun) to 6 (Sat)
            // Adjust to start Monday (1)
            $dayOfWeek = ($dayOfWeek == 0) ? 6 : $dayOfWeek - 1;
            
            $prevMonth = $startOfMonth->copy()->subMonth();
            $prevMonthDays = $prevMonth->daysInMonth;
        @endphp

        <!-- Header -->
        <div class="bg-light py-2 text-center small fw-bold text-muted border-right border-bottom">LUN</div>
        <div class="bg-light py-2 text-center small fw-bold text-muted border-right border-bottom">MAR</div>
        <div class="bg-light py-2 text-center small fw-bold text-muted border-right border-bottom">MER</div>
        <div class="bg-light py-2 text-center small fw-bold text-muted border-right border-bottom">JEU</div>
        <div class="bg-light py-2 text-center small fw-bold text-muted border-right border-bottom">VEN</div>
        <div class="bg-light py-2 text-center small fw-bold text-muted border-right border-bottom">SAM</div>
        <div class="bg-light py-2 text-center small fw-bold text-muted border-right border-bottom">DIM</div>

        <!-- Empty days from previous month -->
        @for($i = $dayOfWeek; $i > 0; $i--)
            <div class="calendar-day other-month">
                <span class="small">{{ $prevMonthDays - $i + 1 }}</span>
            </div>
        @endfor

        <!-- Days of current month -->
        @for($day = 1; $day <= $daysInMonth; $day++)
            @php
                $currentDate = $startOfMonth->copy()->day($day)->format('Y-m-d');
                $isToday = $currentDate == now()->format('Y-m-d');
                $dayEvents = $eventsByDate[$currentDate] ?? [];
            @endphp
            <div class="calendar-day {{ $isToday ? 'today' : '' }}">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="fw-bold {{ $isToday ? 'text-primary' : '' }}">{{ $day }}</span>
                </div>
                <div class="event-list">
                    @foreach($dayEvents as $event)
                        <a href="/events/{{ $event->id }}" class="badge w-100 text-truncate mb-1 py-1 text-start fw-normal" 
                           style="background: {{ $event->statut == 'ouvert' ? 'var(--orange)' : ($event->statut == 'complet' ? 'var(--navy)' : 'var(--red)') }}; 
                                  color: {{ $event->statut == 'ouvert' ? 'var(--navy)' : 'white' }};">
                            {{ $event->titre }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endfor

        <!-- Empty days for next month -->
        @php
            $remainingDays = 42 - ($dayOfWeek + $daysInMonth);
            if ($remainingDays >= 7) $remainingDays -= 7;
        @endphp
        @for($i = 1; $i <= $remainingDays; $i++)
            <div class="calendar-day other-month">
                <span class="small">{{ $i }}</span>
            </div>
        @endfor
    </div>
    
    <div class="mt-4 d-flex gap-4 small">
        <div class="d-flex align-items-center">
            <span class="rounded-circle me-2" style="width: 12px; height: 12px; background: var(--orange);"></span>
            <span>Ouvert</span>
        </div>
        <div class="d-flex align-items-center">
            <span class="rounded-circle me-2" style="width: 12px; height: 12px; background: var(--navy);"></span>
            <span>Complet</span>
        </div>
        <div class="d-flex align-items-center">
            <span class="rounded-circle me-2" style="width: 12px; height: 12px; background: var(--red);"></span>
            <span>Annulé</span>
        </div>
    </div>
</div>
@endsection
