<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use Illuminate\Http\Request;
use App\Http\Controllers\CalculadoraController;

// Ruta simple que devuelve un texto
Route::get('/', function () {
 return '¡Hola mundo desde Laravel!';
});

// Ruta con un dato variable en la URL (parámetro obligatorio)
Route::get('/saludo/{nombre}', function ($nombre) {
    return 'Hola ' . $nombre;
});

// Ruta con parámetro opcional (lleva un símbolo ?)
Route::get('/usuario/{nombre?}', function ($nombre = 'Invitado') {
 return 'Bienvenido ' . $nombre;
});

// Ruta conectada a un Controlador (la forma recomendada)
Route::get('/productos', [ProductoController::class, 'index'])
->name('productos.index');

Route::get('operacion/{num1}/{num2}/{operacion}', function($num1, $num2, $operacion)
{
    return view('primeravista', array(
        'num1' => $num1,
        'num2' => $num2,
        'operacion' => $operacion
    ));
});



// Ejercicio Calculadora
Route::get('operacion/formulario', function()
{
    return view('formulario');
});

Route::post('operacion/resultado', [CalculadoraController::class, 'operaciones_basicas']) -> name('operacion.resultado');


// Ejercicio Binario
Route::get('operacion/formularioBinario', function()
{
    return view('formularioBinario');
});

Route::post('operacion/resultadoBinario', [CalculadoraController::class, 'binario']) -> name('operacion.resultadoBinario');
