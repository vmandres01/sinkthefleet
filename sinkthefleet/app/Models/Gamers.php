<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gamers extends Model
{
    protected $table = 'gamers';
    protected $primaryKey = 'gamers_id';
    protected $fillable = [
        'names'
    ];
}