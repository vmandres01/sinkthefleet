<?php

namespace App\Repositories;

use App\Models\Gamers;

class GamersRepository
{
    public function create(string $name): Gamers
    {
        return Gamers::create([
            'names' => $name
        ]);
    }

    public function findById(int $id): ?Gamers
    {
        return Gamers::find($id);
    }
}