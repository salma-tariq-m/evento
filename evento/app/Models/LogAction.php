<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogAction extends Model
{
    protected $table = 'logs_actions';
    public $timestamps = false;

    protected $fillable = [
        'utilisateur_id',
        'action',
        'details'
    ];

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'utilisateur_id');
    }
}
