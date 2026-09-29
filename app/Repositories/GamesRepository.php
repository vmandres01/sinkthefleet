<?php

namespace App\Repositories;

use App\Models\Games;

class GamesRepository
{
    public function createGame(int $gamerId): Games
    {
        return Games::create([
            'jugador_1' => $gamerId,
            'jugador_2' => null,
            'turno_actual' => $gamerId
        ]);
    }

    public function findWaitingGame(): ?Games
{
    return Games::whereNull('jugador_2')
        ->latest('game_id')
        ->first();
}

    public function joinGame(int $gameId, int $gamerId): void
    {
        $game = Games::find($gameId);
        if ($game) {
            $game->jugador_2 = $gamerId;
            $game->save();
        }
    }

    public function getGame(int $gameId): ?Games
    {
        return Games::find($gameId);
    }

    public function changeTurn(int $gameId): void
    {
        $game = Games::find($gameId);
        if (!$game) {
            return;
        }
        if ($game->turno_actual == $game->jugador_1) {
            $game->turno_actual = $game->jugador_2;
        } else {
            $game->turno_actual = $game->jugador_1;
        }
        $game->save();
    }

    public function getOpponentId(int $gameId, int $gamerId): ?int
    {
        $game = Games::find($gameId);
        if (!$game) {
            return null;
        }
        if ($game->jugador_1 == $gamerId) {
            return $game->jugador_2;
        }
        return $game->jugador_1;
    }
}