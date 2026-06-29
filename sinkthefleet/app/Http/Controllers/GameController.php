<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\GamersRepository;
use App\Repositories\GamesRepository;
use App\Repositories\DashboardRepository;

class GameController extends Controller
{
    private $gamersRepo;
    private $gamesRepo;
    private $dashboardRepo;

    public function __construct(
        GamersRepository $gamersRepo,
        GamesRepository $gamesRepo,
        DashboardRepository $dashboardRepo
    )
    {
        $this->gamersRepo = $gamersRepo;
        $this->gamesRepo = $gamesRepo;
        $this->dashboardRepo = $dashboardRepo;
    }

    public function index()
    {
        return view('hundirlaflota.welcome');
    }

    public function register(Request $request)
    {
        $gamer = $this->gamersRepo->create($request->name);
            session([
                'gamer_id' => $gamer->gamers_id
            ]);
            $waitingGame = $this->gamesRepo->findWaitingGame();
        if ($waitingGame) {

        $this->gamesRepo->joinGame(
            $waitingGame->game_id,
            $gamer->gamers_id
        );

        session([
            'game_id' => $waitingGame->game_id
        ]);

        $this->dashboardRepo->deleteBoard(
            $waitingGame->jugador_1
        );

        $this->dashboardRepo->deleteBoard(
            $gamer->gamers_id
        );
        $ships1 = $this->dashboardRepo->generateShips();
        $ships2 = $this->dashboardRepo->generateShips();

        $this->dashboardRepo->createBoard($waitingGame->jugador_1,$ships1);
        $this->dashboardRepo->createBoard($gamer->gamers_id,$ships2);
        } else {
            $game = $this->gamesRepo->createGame($gamer->gamers_id);
            session([
                'game_id' => $game->game_id
            ]);
        }
        return redirect('hundirlaflota/waiting');
    }

    public function waiting()
    {
        $gameId = session('game_id');
        if (!$gameId) {
            return redirect('/hundirlaflota');
        }

        $game = $this->gamesRepo->getGame($gameId);
        if ($game->jugador_2 != null) {
    return redirect('/hundirlaflota/game');

        }
        return view('hundirlaflota.waiting');
    }

    public function game()
    {
        $gameId = session('game_id');
        $gamerId = session('gamer_id');
        if (!$gameId || !$gamerId) {
            return redirect('/hundirlaflota');
        }

        $game = $this->gamesRepo->getGame($gameId);
        if (!$game->jugador_2) {
            return redirect('/hundirlaflota/waiting');
        }

        $opponentId = $this->gamesRepo->getOpponentId($gameId,$gamerId);
        $myBoard = $this->dashboardRepo->getBoard($gamerId);
        $opponentBoard = $this->dashboardRepo->getBoard($opponentId);
        $winner = null;

        if (
            $this->dashboardRepo->allShipsDestroyed($game->jugador_1)) 
        {
            $winner = $game->jugador_2;
        }

        if ($this->dashboardRepo->allShipsDestroyed($game->jugador_2))
        {
            $winner = $game->jugador_1;
        }
        return view(
            'hundirlaflota.game',
            [
                'game' => $game,
                'gamerId' => $gamerId,
                'opponentId' => $opponentId,
                'myBoard' => $myBoard,
                'opponentBoard' => $opponentBoard,
                'winner' => $winner
            ]
        );
    }

    public function shoot(Request $request)
    {
        $coordinate = $request->coordinate;
        $gameId = session('game_id');
        $gamerId = session('gamer_id');
        $game = $this->gamesRepo->getGame($gameId);

        if ($game->turno_actual != $gamerId) {
            return redirect('/hundirlaflota/game');
        }

        $opponentId = $this->gamesRepo->getOpponentId(
            $gameId,
            $gamerId
        );

        $result = $this->dashboardRepo->shoot(
            $opponentId,
            $coordinate
        );

        if ($result == 'agua') {
            $this->gamesRepo->changeTurn($gameId);
        }
        return redirect('/hundirlaflota/game');
    }

   public function shootAjax(Request $request)
{
    $coordinate = $request->coordinate;
    $gameId = session('game_id');
    $gamerId = session('gamer_id');
    $game = $this->gamesRepo->getGame($gameId);
    
    if (!$game || $game->jugador_2 == null) {
        return response()->json(['error' => 'Partida no válida'], 400);
    }
    
    // Comprobar si ya hay ganador (partida terminada)
    $winner = $this->checkWinner($game);
    if ($winner) {
        return response()->json(['game_over' => true, 'winner' => $winner == $gamerId ? 'you' : 'opponent']);
    }
    
    if ($game->turno_actual != $gamerId) {
        return response()->json(['error' => 'No es tu turno'], 403);
    }
    
    $opponentId = $this->gamesRepo->getOpponentId($gameId, $gamerId);
    $result = $this->dashboardRepo->shoot($opponentId, $coordinate); // 'agua', 'tocado', 'hundido' o 'repetido'
    
    if ($result == 'repetido') {
        return response()->json(['error' => 'Ya disparaste ahí'], 400);
    }
    
    // Cambiar turno SIEMPRE después de disparo válido
    $this->gamesRepo->changeTurn($gameId);
    
    // Volver a cargar el juego para comprobar si ha terminado
    $gameFresh = $this->gamesRepo->getGame($gameId);
    $winnerNow = $this->checkWinner($gameFresh);
    
    return response()->json([
        'result' => $result,
        'coordinate' => $coordinate,
        'turno_actual' => $gameFresh->turno_actual,
        'game_over' => $winnerNow ? true : false,
        'winner' => $winnerNow ? ($winnerNow == $gamerId ? 'you' : 'opponent') : null
    ]);
}

private function checkWinner($game)
{
    if ($this->dashboardRepo->allShipsDestroyed($game->jugador_1)) return $game->jugador_2;
    if ($this->dashboardRepo->allShipsDestroyed($game->jugador_2)) return $game->jugador_1;
    return null;
}

public function getEstado(Request $request)
{
    $gameId = session('game_id');
    $gamerId = session('gamer_id');
    $game = $this->gamesRepo->getGame($gameId);
    if (!$game) return response()->json(['error' => 'No game'], 404);
    
    $opponentId = $this->gamesRepo->getOpponentId($gameId, $gamerId);
    $myBoard = $this->dashboardRepo->getBoard($gamerId);
    $opponentBoard = $this->dashboardRepo->getBoard($opponentId);
    
    $winner = $this->checkWinner($game);
    
    return response()->json([
        'turno_actual' => $game->turno_actual,
        'mi_turno' => $game->turno_actual == $gamerId,
        'disparos_recibidos_mios' => json_decode($myBoard->disparos_recibidos, true),
        'disparos_recibidos_enemigo' => json_decode($opponentBoard->disparos_recibidos, true),
        'barcos_enemigo' => json_decode($opponentBoard->barcos, true),
        'game_over' => $winner ? true : false,
        'winner_id' => $winner
    ]);
}

public function abandonar(Request $request)
{
    $gameId = session('game_id');
    $gamerId = session('gamer_id');
    $game = $this->gamesRepo->getGame($gameId);
    
    if ($game && $game->jugador_2 == null) {
        // Solo se borra al primer jugador si está esperando
        $game->delete(); // o simplemente marcar como abandonada
        session()->forget(['game_id', 'gamer_id']);
    }
    return response()->json(['ok' => true]);
}
}