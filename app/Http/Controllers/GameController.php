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
    ) {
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
        $request->validate([
            'name' => 'required|string|max:50'
        ]);

        $gamer = $this->gamersRepo->create(
            trim($request->name)
        );

        $gamerId = $gamer->gamers_id;

        // Buscar una partida que esté esperando jugador 2
        $waitingGame = $this->gamesRepo->findWaitingGame();

        if ($waitingGame) {

            // Este jugador será el jugador 2
            $this->gamesRepo->joinGame(
                $waitingGame->game_id,
                $gamerId
            );

            $gameId = $waitingGame->game_id;

            // Limpiar tableros antiguos por si existieran
            $this->dashboardRepo->deleteBoard(
                $waitingGame->jugador_1
            );

            $this->dashboardRepo->deleteBoard(
                $gamerId
            );

            // Generar barcos de los dos jugadores
            $ships1 = $this->dashboardRepo->generateShips();
            $ships2 = $this->dashboardRepo->generateShips();

            // Crear tableros
            $this->dashboardRepo->createBoard(
                $waitingGame->jugador_1,
                $ships1
            );

            $this->dashboardRepo->createBoard(
                $gamerId,
                $ships2
            );

        } else {

            // No hay partida esperando.
            // Este jugador será jugador 1.
            $game = $this->gamesRepo->createGame(
                $gamerId
            );

            $gameId = $game->game_id;
        }

        return redirect(
            '/hundirlaflota/waiting'
            . '?game_id=' . $gameId
            . '&gamer_id=' . $gamerId
        );
    }

    public function waiting(Request $request)
    {
        $gameId = (int) $request->query('game_id');
        $gamerId = (int) $request->query('gamer_id');

        if (!$gameId || !$gamerId) {
            return redirect('/hundirlaflota');
        }

        $game = $this->gamesRepo->getGame($gameId);

        if (!$game) {
            return redirect('/hundirlaflota');
        }

        // Comprobar que este jugador pertenece realmente a la partida
        if (!$this->playerBelongsToGame($game, $gamerId)) {
            return redirect('/hundirlaflota');
        }

        // Ya hay dos jugadores
        if ($game->jugador_2 !== null) {

            return redirect(
                '/hundirlaflota/game'
                . '?game_id=' . $gameId
                . '&gamer_id=' . $gamerId
            );
        }

        return view(
            'hundirlaflota.waiting',
            [
                'gameId' => $gameId,
                'gamerId' => $gamerId
            ]
        );
    }

    public function game(Request $request)
    {
        $gameId = (int) $request->query('game_id');
        $gamerId = (int) $request->query('gamer_id');

        if (!$gameId || !$gamerId) {
            return redirect('/hundirlaflota');
        }

        $game = $this->gamesRepo->getGame($gameId);

        if (!$game) {
            return redirect('/hundirlaflota');
        }

        if (!$this->playerBelongsToGame($game, $gamerId)) {
            return redirect('/hundirlaflota');
        }

        // Todavía falta jugador 2
        if ($game->jugador_2 === null) {

            return redirect(
                '/hundirlaflota/waiting'
                . '?game_id=' . $gameId
                . '&gamer_id=' . $gamerId
            );
        }

        $opponentId = $this->gamesRepo->getOpponentId(
            $gameId,
            $gamerId
        );

        $myBoard = $this->dashboardRepo->getBoard(
            $gamerId
        );

        $opponentBoard = $this->dashboardRepo->getBoard(
            $opponentId
        );

        if (!$myBoard || !$opponentBoard) {
            return redirect('/hundirlaflota');
        }

        $winner = $this->checkWinner($game);

        return view(
            'hundirlaflota.game',
            [
                'game' => $game,
                'gameId' => $gameId,
                'gamerId' => $gamerId,
                'opponentId' => $opponentId,
                'myBoard' => $myBoard,
                'opponentBoard' => $opponentBoard,
                'winner' => $winner
            ]
        );
    }

    public function shootAjax(Request $request)
    {
        $coordinate = strtoupper(
            trim((string) $request->input('coordinate'))
        );

        $gameId = (int) $request->input('game_id');
        $gamerId = (int) $request->input('gamer_id');

        // Coordenadas válidas: A1 hasta E5
        if (!preg_match('/^[A-E][1-5]$/', $coordinate)) {
            return response()->json([
                'error' => 'Coordenada no válida'
            ], 400);
        }

        $game = $this->gamesRepo->getGame($gameId);

        if (!$game || !$this->playerBelongsToGame($game, $gamerId)) {
            return response()->json([
                'error' => 'Partida no válida'
            ], 400);
        }

        if ($game->jugador_2 === null) {
            return response()->json([
                'error' => 'Todavía falta el segundo jugador'
            ], 400);
        }

        // Comprobar si ya ha terminado
        $winner = $this->checkWinner($game);

        if ($winner) {
            return response()->json([
                'game_over' => true,
                'winner' => $winner == $gamerId
                    ? 'you'
                    : 'opponent'
            ]);
        }

        // Comprobar turno
        if ($game->turno_actual != $gamerId) {
            return response()->json([
                'error' => 'No es tu turno'
            ], 403);
        }

        $opponentId = $this->gamesRepo->getOpponentId(
            $gameId,
            $gamerId
        );

        $result = $this->dashboardRepo->shoot(
            $opponentId,
            $coordinate
        );

        if ($result === 'repetido') {
            return response()->json([
                'error' => 'Ya disparaste ahí'
            ], 400);
        }

        // Después de cualquier disparo válido cambia el turno
        $this->gamesRepo->changeTurn($gameId);

        $gameFresh = $this->gamesRepo->getGame($gameId);

        $winnerNow = $this->checkWinner(
            $gameFresh
        );

        return response()->json([
            'result' => $result,
            'coordinate' => $coordinate,
            'turno_actual' => $gameFresh->turno_actual,
            'game_over' => $winnerNow !== null,
            'winner' => $winnerNow
                ? (
                    $winnerNow == $gamerId
                        ? 'you'
                        : 'opponent'
                )
                : null
        ]);
    }

    public function getEstado(Request $request)
    {
        $gameId = (int) $request->query('game_id');
        $gamerId = (int) $request->query('gamer_id');

        $game = $this->gamesRepo->getGame(
            $gameId
        );

        if (
            !$game ||
            !$this->playerBelongsToGame($game, $gamerId)
        ) {
            return response()->json([
                'error' => 'Partida no válida'
            ], 404);
        }

        if ($game->jugador_2 === null) {
            return response()->json([
                'waiting' => true
            ]);
        }

        $opponentId = $this->gamesRepo->getOpponentId(
            $gameId,
            $gamerId
        );

        $myBoard = $this->dashboardRepo->getBoard(
            $gamerId
        );

        $opponentBoard = $this->dashboardRepo->getBoard(
            $opponentId
        );

        if (!$myBoard || !$opponentBoard) {
            return response()->json([
                'error' => 'No se encontraron los tableros'
            ], 404);
        }

        $winner = $this->checkWinner($game);

        return response()->json([
            'turno_actual' => $game->turno_actual,

            'mi_turno' =>
                $game->turno_actual == $gamerId,

            'disparos_recibidos_mios' =>
                json_decode(
                    $myBoard->disparos_recibidos,
                    true
                ) ?? [],

            'disparos_recibidos_enemigo' =>
                json_decode(
                    $opponentBoard->disparos_recibidos,
                    true
                ) ?? [],

            'game_over' => $winner !== null,

            'winner_id' => $winner
        ]);
    }

    private function checkWinner($game)
    {
        if (!$game || $game->jugador_2 === null) {
            return null;
        }

        if (
            $this->dashboardRepo->allShipsDestroyed(
                $game->jugador_1
            )
        ) {
            return $game->jugador_2;
        }

        if (
            $this->dashboardRepo->allShipsDestroyed(
                $game->jugador_2
            )
        ) {
            return $game->jugador_1;
        }

        return null;
    }

    private function playerBelongsToGame(
        $game,
        int $gamerId
    ): bool {

        return
            $game->jugador_1 == $gamerId ||
            $game->jugador_2 == $gamerId;
    }
}