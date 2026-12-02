<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use Illuminate\Http\Request;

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


Route::get('operacion/formulario', function()
{
    return view('formulario');
});

Route::post('operacion/resultado', function(Request $request)
{
    $num1 = $request->input('num1');
    $num2 = $request->input('num2');
    $operacion = $request->input('operacion');
    return view('resultado', array(
        'num1' => $num1,
        'num2' => $num2,
        'operacion' => $operacion
    ));
})->name('operacion.resultado');