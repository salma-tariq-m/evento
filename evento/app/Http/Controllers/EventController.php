<?php

namespace App\Http\Controllers;

use App\Models\Evenement;
use App\Models\Participation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $query = Evenement::query();

        if ($request->has('search')) {
            $query->where('titre', 'like', '%' . $request->search . '%');
        }

        if ($request->has('categorie') && $request->categorie != '') {
            $query->where('categorie', $request->categorie);
        }

        if ($request->has('statut') && $request->statut != '') {
            $query->where('statut', $request->statut);
        }

        $events = $query->paginate(9);
        return view('events.index', compact('events'));
    }

    public function show($id)
    {
        $event = Evenement::with(['evaluations.utilisateur', 'createur'])->findOrFail($id);
        
        $userParticipation = null;
        if (Auth::check()) {
            $userParticipation = Participation::where('utilisateur_id', Auth::id())
                ->where('evenement_id', $id)
                ->where('statut', 'inscrit')
                ->first();
        }

        // Use MySQL function if available, otherwise fallback to Laravel logic
        $placesRestantes = 0;
        if (DB::getDriverName() === 'mysql') {
            $result = DB::select('SELECT fn_places_restantes(?) as restantes', [$id]);
            $placesRestantes = $result[0]->restantes;
        } else {
            $placesRestantes = max(0, $event->capacite_max - $event->nb_inscrits);
        }

        return view('events.show', compact('event', 'userParticipation', 'placesRestantes'));
    }

    public function create()
    {
        return view('events.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => 'required|max:200',
            'description' => 'nullable',
            'categorie' => 'nullable|max:100',
            'date_evenement' => 'required|date',
            'lieu' => 'nullable|max:200',
            'capacite_max' => 'required|integer|min:1',
        ]);

        $validated['createur_id'] = Auth::id();
        
        Evenement::create($validated);

        return redirect('/admin/dashboard')->with('success', 'Événement créé avec succès.');
    }

    public function register($id)
    {
        $userId = Auth::id();
        
        if (DB::getDriverName() === 'mysql') {
            // Call stored procedure
            DB::statement('CALL sp_inscrire_utilisateur(?, ?, @msg)', [$userId, $id]);
            $result = DB::select('SELECT @msg as message');
            $message = $result[0]->message;
            
            if ($message === 'Inscription réussie') {
                return back()->with('success', $message);
            } else {
                return back()->with('error', $message);
            }
        } else {
            // Fallback for non-MySQL environments
            $event = Evenement::findOrFail($id);
            if ($event->nb_inscrits >= $event->capacite_max) {
                return back()->with('error', 'Événement complet');
            }
            
            $exists = Participation::where('utilisateur_id', $userId)
                ->where('evenement_id', $id)
                ->where('statut', 'inscrit')
                ->exists();
                
            if ($exists) {
                return back()->with('error', 'Déjà inscrit');
            }

            Participation::create([
                'utilisateur_id' => $userId,
                'evenement_id' => $id,
                'statut' => 'inscrit'
            ]);
            
            // Note: In MySQL, the trigger would handle nb_inscrits. 
            // Here we do it manually for fallback.
            $event->increment('nb_inscrits');

            return back()->with('success', 'Inscription réussie');
        }
    }

    public function cancel($id)
    {
        $userId = Auth::id();

        if (DB::getDriverName() === 'mysql') {
            DB::statement('CALL sp_annuler_inscription(?, ?, @msg)', [$userId, $id]);
            $result = DB::select('SELECT @msg as message');
            $message = $result[0]->message;
            
            if ($message === 'Annulation réussie') {
                return back()->with('success', $message);
            } else {
                return back()->with('error', $message);
            }
        } else {
            $participation = Participation::where('utilisateur_id', $userId)
                ->where('evenement_id', $id)
                ->where('statut', 'inscrit')
                ->first();

            if ($participation) {
                $participation->update(['statut' => 'annule']);
                Evenement::where('id', $id)->decrement('nb_inscrits');
                return back()->with('success', 'Annulation réussie');
            }

            return back()->with('error', 'Aucune inscription active');
        }
    }
}
