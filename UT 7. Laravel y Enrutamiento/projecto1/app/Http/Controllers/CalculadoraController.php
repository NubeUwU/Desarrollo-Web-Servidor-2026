<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


class CalculadoraController extends Controller
{
    public function operaciones_basicas(Request $request){
        
        // Datos de la operación
        $resultado = 0;
        $num1 = $request->input('num1');
        $num2 = $request->input('num2');
        $operacion = $request->input('operacion');


        // Switch para la solucion
        $resultado = match ($operacion) {
            'suma' => $num1 + $num2,
            'resta' => $num1 - $num2,
            'multiplicacion' => $num1 * $num2,
            'division' => $num2 != 0 ? $num1 / $num2 : "Error: División por cero",
            default => "Operación no válida"
        };

        // Devuelve la vista con el resultado
        return view('resultado', [
            'num1' => $num1,
            'num2' => $num2,
            'operacion' => $operacion,
            'resultado' => $resultado
        ]);
    }

    public function binario(Request $request){
        $num1 = $request->input('num1');
        $resultado = decbin($num1);

        return view('resultadoBinario', [
            'num1' => $num1,
            'resultado' => $resultado
        ]);
    }
}
