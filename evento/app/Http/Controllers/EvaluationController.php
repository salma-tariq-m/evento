<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;
use App\Models\Evenement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EvaluationController extends Controller
{
    public function store(Request $request, $id)
    {
        $request->validate([
            'note' => 'required|integer|min:1|max:5',
            'commentaire' => 'nullable|string',
        ]);

        Evaluation::create([
            'utilisateur_id' => Auth::id(),
            'evenement_id' => $id,
            'note' => $request->note,
            'commentaire' => $request->commentaire,
        ]);

        // Note: Trigger trg_after_evaluation updates note_moyenne in MySQL.
        // Fallback for non-MySQL:
        if (DB::getDriverName() !== 'mysql') {
            $event = Evenement::find($id);
            $avg = Evaluation::where('evenement_id', $id)->avg('note');
            $event->update(['note_moyenne' => $avg]);
        }

        return back()->with('success', 'Merci pour votre évaluation !');
    }
}
