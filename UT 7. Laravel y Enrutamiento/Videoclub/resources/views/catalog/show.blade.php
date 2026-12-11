@extends('layouts.master')

@section('content')
<div class="row">
    <div class="col-sm-4">
        <img src="{{ $pelicula['poster'] }}" class="img-fluid">
    </div>

    <div class="col-sm-8">
        <h1>{{ $pelicula['title'] }}</h1>

        <p><strong>Año:</strong> {{ $pelicula['year'] }}</p>
        <p><strong>Director:</strong> {{ $pelicula['director'] }}</p>
        <p><strong>Resumen:</strong> {{ $pelicula['synopsis'] }}</p>

        @if ($pelicula['rented'] == false)
            <p>Película disponible</p>
            <button class="btn btn-primary">Alquilar película</button>
        @endif
    </div>
</div>
@endsection