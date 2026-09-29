<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Games extends Model
{
    protected $table = 'games';
    protected $primaryKey = 'game_id';
    protected $fillable = [
        'jugador_1',
        'jugador_2',
        'turno_actual'
    ];
}