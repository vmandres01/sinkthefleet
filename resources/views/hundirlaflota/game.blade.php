@extends('layouts.main')

@section('content')

<style>

    .game-container {
        margin-top: 30px;
    }

    .boards {
        display: flex;
        justify-content: space-around;
        gap: 40px;
        flex-wrap: wrap;
    }

    .board table {
        border-collapse: collapse;
    }

    .board td {
        width: 65px;
        height: 65px;
        border: 1px solid #999;
        text-align: center;
        vertical-align: middle;
        font-size: 24px;
        position: relative;
    }

    .enemy td {
        cursor: pointer;
        background-color: #f8f9fa;
    }

    .enemy td.clickable:hover {
        background-color: #ffc107;
    }

    .coordinate {
        position: absolute;
        top: 2px;
        left: 4px;
        font-size: 10px;
        color: #777;
    }

</style>


<div class="game-container">

    <h1>Hundir la Flota</h1>

    <div id="messages"></div>

    <div
        id="turno-alert"
        class="alert alert-primary"
    >
        Cargando...
    </div>


    <div class="boards">

        <div class="board">

            <h3>Mis barcos</h3>

            <table id="my-board-table"></table>

        </div>


        <div class="board">

            <h3>Disparar al enemigo</h3>

            <table
                id="enemy-board-table"
                class="enemy"
            ></table>

        </div>

    </div>

</div>


<script>

    const gameId = @json($gameId);
    const gamerId = @json($gamerId);

    const myShips =
        @json(json_decode($myBoard->barcos, true) ?? [])
        .flat();

    const enemyShips =
        @json(json_decode($opponentBoard->barcos, true) ?? [])
        .flat();

    let myShotsReceived =
        @json(json_decode($myBoard->disparos_recibidos, true) ?? []);

    let enemyShotsReceived =
        @json(json_decode($opponentBoard->disparos_recibidos, true) ?? []);

    let myTurn =
        @json($game->turno_actual == $gamerId);

    let gameOver =
        @json($winner !== null);

    let shooting = false;


    const coordinates = [];

    for (
        let row = 'A'.charCodeAt(0);
        row <= 'E'.charCodeAt(0);
        row++
    ) {

        for (let col = 1; col <= 5; col++) {

            coordinates.push(
                String.fromCharCode(row) + col
            );

        }

    }


    function renderMyBoard(shots) {

        myShotsReceived = shots;

        let html = '<tr>';

        coordinates.forEach(
            function (cell, index) {

                let icon = '';

                const hasShip =
                    myShips.includes(cell);

                const receivedShot =
                    myShotsReceived.includes(cell);


                if (hasShip && receivedShot) {

                    icon = '💥';

                } else if (hasShip) {

                    icon = '🚢';

                } else if (receivedShot) {

                    icon = '🌊';

                }


                html += `
                    <td>
                        <span class="coordinate">
                            ${cell}
                        </span>

                        ${icon}
                    </td>
                `;


                if ((index + 1) % 5 === 0) {

                    html += '</tr>';

                    if (index < coordinates.length - 1) {
                        html += '<tr>';
                    }

                }

            }
        );


        document.getElementById(
            'my-board-table'
        ).innerHTML = html;
    }


    function renderEnemyBoard(shots) {

        enemyShotsReceived = shots;

        let html = '<tr>';

        coordinates.forEach(
            function (cell, index) {

                let icon = '';

                const alreadyShot =
                    enemyShotsReceived.includes(cell);


                if (alreadyShot) {

                    if (enemyShips.includes(cell)) {

                        icon = '💥';

                    } else {

                        icon = '🌊';

                    }

                }


                const canShoot =
                    !gameOver &&
                    myTurn &&
                    !alreadyShot;


                const click =
                    canShoot
                        ? `onclick="disparar('${cell}')"`
                        : '';


                const cssClass =
                    canShoot
                        ? 'clickable'
                        : '';


                html += `
                    <td
                        class="${cssClass}"
                        ${click}
                    >

                        <span class="coordinate">
                            ${cell}
                        </span>

                        ${icon}

                    </td>
                `;


                if ((index + 1) % 5 === 0) {

                    html += '</tr>';

                    if (index < coordinates.length - 1) {
                        html += '<tr>';
                    }

                }

            }
        );


        document.getElementById(
            'enemy-board-table'
        ).innerHTML = html;
    }


    function actualizarTurno() {

        const alert =
            document.getElementById(
                'turno-alert'
            );


        if (gameOver) {

            alert.className =
                'alert alert-secondary';

            alert.textContent =
                'Partida terminada';

            return;
        }


        if (myTurn) {

            alert.className =
                'alert alert-success';

            alert.textContent =
                'Es tu turno';

        } else {

            alert.className =
                'alert alert-warning';

            alert.textContent =
                'Espera tu turno';

        }

    }


    function disparar(coordinate) {

        if (
            shooting ||
            !myTurn ||
            gameOver
        ) {
            return;
        }

        shooting = true;


        fetch(
            '/hundirlaflota/shoot-ajax',
            {

                method: 'POST',

                headers: {

                    'Content-Type':
                        'application/json',

                    'Accept':
                        'application/json',

                    'X-CSRF-TOKEN':
                        '{{ csrf_token() }}'

                },

                body: JSON.stringify({

                    game_id: gameId,
                    gamer_id: gamerId,
                    coordinate: coordinate

                })

            }
        )

        .then(
            response => response.json()
        )

        .then(
            data => {

                shooting = false;


                if (data.error) {

                    mostrarMensaje(
                        data.error,
                        'danger'
                    );

                    fetchEstado();

                    return;
                }


                if (data.result === 'agua') {

                    mostrarMensaje(
                        '🌊 Agua',
                        'info'
                    );

                }


                if (data.result === 'tocado') {

                    mostrarMensaje(
                        '💥 ¡Tocado!',
                        'warning'
                    );

                }


                if (data.result === 'hundido') {

                    mostrarMensaje(
                        '🚢 ¡Hundido!',
                        'danger'
                    );

                }


                fetchEstado();

            }
        )

        .catch(
            function () {

                shooting = false;

                mostrarMensaje(
                    'Error de conexión',
                    'danger'
                );

            }
        );

    }


    function fetchEstado() {

        fetch(
            `/hundirlaflota/estado?game_id=${gameId}&gamer_id=${gamerId}`
        )

        .then(
            response => response.json()
        )

        .then(
            data => {

                if (data.error) {
                    return;
                }


                myTurn = data.mi_turno;

                gameOver = data.game_over;


                renderMyBoard(
                    data.disparos_recibidos_mios
                );


                renderEnemyBoard(
                    data.disparos_recibidos_enemigo
                );


                actualizarTurno();


                if (data.game_over) {

                    if (
                        data.winner_id == gamerId
                    ) {

                        mostrarFinal(
                            '🎉 ¡HAS GANADO! 🎉',
                            'success'
                        );

                    } else {

                        mostrarFinal(
                            '😭 HAS PERDIDO',
                            'danger'
                        );

                    }

                }

            }
        );

    }


    function mostrarMensaje(texto, tipo) {

        const div =
            document.createElement('div');

        div.className =
            `alert alert-${tipo}`;

        div.textContent = texto;


        document.getElementById(
            'messages'
        ).appendChild(div);


        setTimeout(
            function () {
                div.remove();
            },
            2500
        );

    }


    let finalMostrado = false;


    function mostrarFinal(texto, tipo) {

        if (finalMostrado) {
            return;
        }

        finalMostrado = true;


        const div =
            document.createElement('div');

        div.className =
            `alert alert-${tipo}`;

        div.innerHTML =
            `<h2>${texto}</h2>`;


        document.getElementById(
            'messages'
        ).prepend(div);

    }


    renderMyBoard(
        myShotsReceived
    );

    renderEnemyBoard(
        enemyShotsReceived
    );

    actualizarTurno();

    fetchEstado();


    setInterval(
        fetchEstado,
        1500
    );

</script>

@endsection