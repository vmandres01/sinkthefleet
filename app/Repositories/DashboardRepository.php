<?php

namespace App\Repositories;

use App\Models\Dashboard;

class DashboardRepository
{
    public function createBoard(int $gamerId, array $ships): Dashboard
    {
        return Dashboard::create([
            'gamer_id' => $gamerId,
            'barcos' => json_encode($ships),
            'disparos_recibidos' => json_encode([])
        ]);
    }

    public function getBoard(int $gamerId): ?Dashboard
    {
        return Dashboard::where('gamer_id', $gamerId)->first();
    }

  public function generateShips(): array
{
    $ships = []; 
    $sizes = [3, 2, 1];
    $board = array_fill(0, 5, array_fill(0, 5, false));

    foreach ($sizes as $size) {
        $placed = false;
        while (!$placed) {
            $vertical = rand(0, 1);
            $row = rand(0, 4);
            $col = rand(0, 4);

            if ($vertical) {
                if ($row + $size > 5) continue;
                $cells = [];
                $ok = true;
                for ($i = 0; $i < $size; $i++) {
                    if ($board[$row + $i][$col]) { $ok = false; break; }
                    $cells[] = chr(65 + $row + $i) . ($col + 1);
                }
                if ($ok) {
                    $ships[] = $cells;
                    for ($i = 0; $i < $size; $i++) $board[$row + $i][$col] = true;
                    $placed = true;
                }
            } else {
                if ($col + $size > 5) continue;
                $cells = [];
                $ok = true;
                for ($i = 0; $i < $size; $i++) {
                    if ($board[$row][$col + $i]) { $ok = false; break; }
                    $cells[] = chr(65 + $row) . ($col + $i + 1);
                }
                if ($ok) {
                    $ships[] = $cells;
                    for ($i = 0; $i < $size; $i++) $board[$row][$col + $i] = true;
                    $placed = true;
                }
            }
        }
    }
    return $ships; // array de barcos
}

public function shoot(int $gamerId, string $coordinate): string
{
    $board = Dashboard::where('gamer_id', $gamerId)->first();
    $ships = json_decode($board->barcos, true); // array de barcos
    $shots = json_decode($board->disparos_recibidos, true);
    
    if (in_array($coordinate, $shots)) {
        return 'repetido';
    }
    $shots[] = $coordinate;
    $board->disparos_recibidos = json_encode($shots);
    $board->save();
    
    // Buscar si la coordenada pertenece a algún barco
    $hitShipIndex = null;
    foreach ($ships as $index => $shipCells) {
        if (in_array($coordinate, $shipCells)) {
            $hitShipIndex = $index;
            break;
        }
    }
    
    if ($hitShipIndex === null) {
        return 'agua';
    }
    
    // Comprobar si todas las celdas de ese barco están en disparos_recibidos
    $shipCells = $ships[$hitShipIndex];
    $allHit = true;
    foreach ($shipCells as $cell) {
        if (!in_array($cell, $shots)) {
            $allHit = false;
            break;
        }
    }
    
    return $allHit ? 'hundido' : 'tocado';
}

    public function allShipsDestroyed(int $gamerId): bool
{
    $board = Dashboard::where(
        'gamer_id',
        $gamerId
    )->first();

    if (!$board) {
        return false;
    }

    $ships =
        json_decode(
            $board->barcos,
            true
        ) ?? [];

    $shots =
        json_decode(
            $board->disparos_recibidos,
            true
        ) ?? [];


    foreach ($ships as $ship) {

        foreach ($ship as $cell) {

            if (!in_array($cell, $shots)) {
                return false;
            }

        }

    }

    return true;
}
    
    public function deleteBoard(int $gamerId): void
    {
        Dashboard::where(
            'gamer_id',
            $gamerId
        )->delete();
    }
}