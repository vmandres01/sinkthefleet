@extends('layouts.main')

@section('content')

<div class="mt-4">

    <h1>Hundir la Flota</h1>

    <p>
        Introduce tu nombre para empezar a jugar.
    </p>

    <form method="POST" action="/hundirlaflota/insert">

        @csrf

        <div class="mb-3">

            <label for="name" class="form-label">
                Nombre del jugador
            </label>

            <input
                type="text"
                name="name"
                id="name"
                class="form-control"
                required
                maxlength="50"
                autofocus
            >

        </div>

        <button type="submit" class="btn btn-primary">
            Jugar
        </button>

    </form>

</div>

@endsection