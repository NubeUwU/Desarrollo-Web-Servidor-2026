@extends('layouts.master')
   
   @section('content')
    <div class="container">
        <h1>Añadir película</h1>

        <form>
            <div class="mb-3">
                <label for="title" class="form-label">Título</label>
                <input type="text" name="title" id="title" class="form-control">
            </div>

            <div class="mb-3">
                <label for="year" class="form-label">Año</label>
                <input type="text" name="year" id="year" class="form-control">
            </div>

            <div class="mb-3">
                <label for="director" class="form-label">Director</label>
                <input type="text" name="director" id="director" class="form-control">
            </div>

            <div class="mb-3">
                <label for="poster" class="form-label">Poster</label>
                <input type="text" name="poster" id="poster" class="form-control">
            </div>

            <div class="mb-3">
                <label for="synopsis" class="form-label">Resumen</label>
                <textarea name="synopsis" id="synopsis" class="form-control"></textarea>
            </div>

            <br><br>
            <button type="button" class="btn btn-primary">Añadir película</button>

            <a href="{{ url('/catalog') }}" class="btn btn-outline-secondary">
                Volver al listado
            </a>
        </form>
    </div>
@endsection