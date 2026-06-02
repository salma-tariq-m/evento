<?php

namespace App\Http\Controllers;

use App\Models\Evenement;
use App\Models\User;
use App\Models\Participation;
use App\Models\Evaluation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_events' => Evenement::count(),
            'total_users' => User::count(),
            'total_participations' => Participation::where('statut', 'inscrit')->count(),
            'avg_note' => Evenement::avg('note_moyenne') ?? 0,
        ];

        $latest_events = Evenement::orderBy('created_at', 'desc')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'latest_events'));
    }

    public function users()
    {
        $users = User::withCount(['participations' => function($query) {
            $query->where('statut', 'inscrit');
        }])->paginate(20);
        
        return view('admin.users', compact('users'));
    }

    public function reports()
    {
        // Top events by inscriptions
        $top_events = Evenement::orderBy('nb_inscrits', 'desc')->take(5)->get();
        
        // Best rated events
        $best_rated = Evenement::orderBy('note_moyenne', 'desc')->take(5)->get();

        return view('admin.reports', compact('top_events', 'best_rated'));
    }

    public function archive()
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement('CALL sp_archiver_evenements_passes()');
        } else {
            // Fallback
            Evenement::where('date_evenement', '<', now())
                ->where('statut', '!=', 'annule')
                ->update(['statut' => 'annule']);
        }

        return back()->with('success', 'Événements passés archivés avec succès.');
    }
}
