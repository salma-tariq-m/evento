<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Evenement extends Model
{
    use HasFactory;

    protected $table = 'evenements';
    public $timestamps = false; // Using database default CURRENT_TIMESTAMP

    protected $fillable = [
        'titre',
        'description',
        'categorie',
        'date_evenement',
        'lieu',
        'capacite_max',
        'nb_inscrits',
        'statut',
        'note_moyenne',
        'createur_id'
    ];

    protected $casts = [
        'date_evenement' => 'datetime',
        'note_moyenne' => 'decimal:2',
    ];

    public function createur()
    {
        return $this->belongsTo(User::class, 'createur_id');
    }

    public function participations()
    {
        return $this->hasMany(Participation::class, 'evenement_id');
    }

    public function evaluations()
    {
        return $this->hasMany(Evaluation::class, 'evenement_id');
    }
}
