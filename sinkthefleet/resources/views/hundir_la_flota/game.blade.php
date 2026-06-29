@extends('layouts.main')
@section('content')
<style>
    .board {
        display: inline-block;
        margin: 20px;
    }
    .board table {
        border-collapse: collapse;
    }
    .board td {
        width: 50px;
        height: 50px;
        text-align: center;
        vertical-align: middle;
        border: 1px solid #ccc;
        cursor: pointer;
    }
    .enemy td {
        background-color: #f8f9fa;
    }
    .enemy td:hover {
        background-color: #ffc107;
    }
    .material-symbols-outlined {
        font-size: 28px;
    }
</style>

<h1>Hundir la Flota</h1>
<div id="alert-area"></div>
<div id="turno-alert" class="alert alert-primary">Cargando...</div>

<div style="display: flex; justify-content: space-around;">
    <div class="board">
        <h3>Mis barcos</h3>
        <table id="my-board-table">
            <!-- se llena con JS -->
        </table>
    </div>
    <div class="board">
        <h3>Disparar al enemigo</h3>
        <table id="enemy-board-table" class="enemy">
            <!-- se llena con JS -->
        </table>
    </div>
</div>

<a href="/hundirlaflota/game" class="btn btn-secondary">Recargar manual</a>

<script>
    const myShips = @json(json_decode($myBoard->barcos, true));
    const myShotsReceived = @json(json_decode($myBoard->disparos_recibidos, true));
    const enemyShips = @json(json_decode($opponentBoard->barcos, true));
    const enemyShotsReceived = @json(json_decode($opponentBoard->disparos_recibidos, true));
    const coordinates = [];
    for (let row = 'A'.charCodeAt(0); row <= 'E'.charCodeAt(0); row++) {
        for (let col = 1; col <= 5; col++) {
            coordinates.push(String.fromCharCode(row) + col);
        }
    }

    function renderMyBoard() {
        let html = '<tr>';
        for (let i = 0; i < coordinates.length; i++) {
            const cell = coordinates[i];
            let content = '';
            if (myShips.includes(cell)) {
                content = '<span class="material-symbols-outlined">sailing</span>';
                if (myShotsReceived.includes(cell)) {
                    content += '<span class="material-symbols-outlined">bomb</span>';
                }
            } else {
                if (myShotsReceived.includes(cell)) {
                    content = '<span class="material-symbols-outlined">tsunami</span>';
                }
            }
            html += `<td>${content}</td>`;
            if ((i + 1) % 5 === 0) html += '</tr><tr>';
        }
        document.getElementById('my-board-table').innerHTML = html;
    }

    function renderEnemyBoard(enemyDisparosRecibidos, gameOver) {
        let html = '<tr>';
        for (let i = 0; i < coordinates.length; i++) {
            const cell = coordinates[i];
            let content = '';
            if (enemyDisparosRecibidos.includes(cell)) {
                if (enemyShips.includes(cell)) {
                    content = '<span class="material-symbols-outlined">bomb</span>';
                } else {
                    content = '<span class="material-symbols-outlined">tsunami</span>';
                }
            }
            const clickable = (!gameOver && !enemyDisparosRecibidos.includes(cell));
            const onclickAttr = clickable ? `onclick="disparar('${cell}')"` : '';
            html += `<td ${onclickAttr}>${content}</td>`;
            if ((i + 1) % 5 === 0) html += '</tr><tr>';
        }
        document.getElementById('enemy-board-table').innerHTML = html;
    }

    function disparar(coordinate) {
        fetch('/hundirlaflota/shoot-ajax', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ coordinate: coordinate })
        })
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                document.getElementById('alert-area').innerHTML = `<div class="alert alert-danger">${data.error}</div>`;
                return;
            }
            if (data.game_over) {
                let msg = data.winner === 'you' ? '¡HAS GANADO!' : '¡HAS PERDIDO!';
                document.getElementById('alert-area').innerHTML = `<div class="alert alert-success">${msg}</div>`;
                location.reload(); // o refrescar el estado final
            } else {
                // Actualizar turno
                if (data.turno_actual == {{ $gamerId }}) {
                    document.getElementById('turno-alert').innerHTML = '<div class="alert alert-primary">Es tu turno</div>';
                } else {
                    document.getElementById('turno-alert').innerHTML = '<div class="alert alert-warning">Espera tu turno</div>';
                }
                // Refrescar ambos tableros vía polling (llamar a getEstado)
                fetchEstado();
            }
        });
    }

    function fetchEstado() {
        fetch('/hundirlaflota/estado')
            .then(response => response.json())
            .then(data => {
                if (data.error) return;
                if (data.game_over) {
                    let msg = data.winner_id == {{ $gamerId }} ? '¡HAS GANADO!' : '¡HAS PERDIDO!';
                    document.getElementById('alert-area').innerHTML = `<div class="alert alert-success">${msg}</div>`;
                    renderEnemyBoard(data.disparos_recibidos_enemigo, true);
                    return;
                }
                // Actualizar mi tablero (disparos recibidos)
                // Nota: myShotsReceived debería venir de data.disparos_recibidos_mios
                // Pero los barcos propios no cambian. Para simplificar, recargamos la página cada cierto tiempo? Mejor actualizar solo la tabla enemiga y el turno.
                renderEnemyBoard(data.disparos_recibidos_enemigo, false);
                if (data.mi_turno) {
                    document.getElementById('turno-alert').innerHTML = '<div class="alert alert-primary">Es tu turno</div>';
                } else {
                    document.getElementById('turno-alert').innerHTML = '<div class="alert alert-warning">Espera tu turno</div>';
                }
            });
    }

    // Polling cada 2 segundos
    setInterval(fetchEstado, 2000);
    
    // Prevenir abandono
    window.addEventListener('beforeunload', function() {
        navigator.sendBeacon('/hundirlaflota/abandonar', JSON.stringify({}));
    });

    renderMyBoard();
    renderEnemyBoard(enemyShotsReceived, false);
    fetchEstado();

function disparar(coordinate) {
    fetch('/hundirlaflota/shoot-ajax', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ coordinate: coordinate })
    })
    .then(response => response.json())
    .then(data => {
        if (data.error) {
            mostrarMensaje(data.error, 'danger');
            return;
        }
        
        // Mostrar resultado del disparo
        if (data.result === 'agua') mostrarMensaje('💧 Agua', 'info');
        else if (data.result === 'tocado') mostrarMensaje('💥 ¡Tocado!', 'warning');
        else if (data.result === 'hundido') mostrarMensaje('💀 ¡Hundido!', 'danger');
        
        if (data.game_over) {
            let msg = data.winner === 'you' ? '🎉 ¡HAS GANADO LA PARTIDA! 🎉' : '😭 HAS PERDIDO... 😭';
            mostrarMensaje(msg, 'success');
            // Deshabilitar clics en el tablero enemigo
            document.querySelectorAll('#enemy-board-table td').forEach(td => {
                td.style.pointerEvents = 'none';
                td.style.cursor = 'default';
            });
            return;
        }
        
        // Actualizar turno
        if (data.turno_actual == {{ $gamerId }}) {
            document.getElementById('turno-alert').innerHTML = '<div class="alert alert-primary">Es tu turno</div>';
        } else {
            document.getElementById('turno-alert').innerHTML = '<div class="alert alert-warning">Espera tu turno</div>';
        }
        
        // Refrescar estado (para actualizar tableros)
        fetchEstado();
    });
}

function mostrarMensaje(texto, tipo) {
    let alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${tipo} alert-dismissible fade show`;
    alertDiv.role = 'alert';
    alertDiv.innerHTML = `${texto} <button type="button" class="btn-close" data-bs-dismiss="alert"></button>`;
    document.getElementById('alert-area').appendChild(alertDiv);
    setTimeout(() => alertDiv.remove(), 3000);
}


</script>
@endsection