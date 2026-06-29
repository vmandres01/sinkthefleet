<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dashboard extends Model
{
    protected $table = 'dashboards';
    protected $primaryKey = 'dashboard_id';
    protected $fillable = [
        'gamer_id',
        'barcos',
        'disparos_recibidos'
    ];
}