@extends('layouts.main')

@section('content')

<div class="mt-4">

    <h1>Esperando al segundo jugador</h1>

    <p>
        La partida empezará automáticamente
        cuando entre otro jugador.
    </p>

    <div class="alert alert-info">
        Esperando jugador...
    </div>

    <p>
        Jugador: {{ $gamerId }}
    </p>

</div>

<script>
    setTimeout(function () {
        window.location.reload();
    }, 2000);
</script>

@endsection