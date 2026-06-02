<?php

namespace App\Http\Controllers;

use App\Models\Evenement;
use App\Models\Participation;
use App\Models\Evaluation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        
        $stats = [
            'total_inscriptions' => Participation::where('utilisateur_id', $userId)->where('statut', 'inscrit')->count(),
            'upcoming_events' => Evenement::whereHas('participations', function($query) use ($userId) {
                $query->where('utilisateur_id', $userId)->where('statut', 'inscrit');
            })->where('date_evenement', '>', now())->count(),
            'evaluations_done' => Evaluation::where('utilisateur_id', $userId)->count(),
            'avg_note_given' => Evaluation::where('utilisateur_id', $userId)->avg('note') ?? 0,
        ];

        $my_inscriptions = Participation::with('evenement')
            ->where('utilisateur_id', $userId)
            ->orderBy('date_inscription', 'desc')
            ->get();

        return view('dashboard', compact('stats', 'my_inscriptions'));
    }
}
