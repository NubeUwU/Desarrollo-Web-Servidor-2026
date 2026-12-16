@extends('layouts.master')

@section('content')
<div class="row">
    <div class="col-sm-4">
    <img src="{{ $pelicula['poster'] }}" class="img-fluid" style="max-height: 500px;">
</div>

    <div class="col-sm-8">
        <h1>{{ $pelicula['title'] }}</h1>

        <h3>Año:</h3>
        <p>{{ $pelicula['year'] }}</p>

        <h3>Director:</h3>
        <p>{{ $pelicula['director'] }}</p>

        <h3>Resumen:</h3>
        <p>{{ $pelicula['synopsis'] }}</p>

        <br>
        @if ($pelicula['rented'] == false)
            <p><b>Estado: Película disponible</b></p>
            <button class="btn btn-primary">Alquilar película</button>
        @elseif ($pelicula['rented'] == true)
            <p><b>Estado: Película actualmente alquilada</b></p>
            <button class="btn btn-danger">Devolver película</button>
        @endif

        <a href="{{ url('/catalog/edit/'.$id) }}" class="btn btn-warning">
            Editar película
        </a>   
             
        <a href="{{ url('/catalog') }}" class="btn btn-outline-secondary">
            Volver al listado
        </a>

    </div>
</div>
@endsection