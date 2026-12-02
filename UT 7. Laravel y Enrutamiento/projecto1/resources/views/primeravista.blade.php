<?php
    $resultado = 0;
    switch ($operacion) {
        case 'suma':
            $resultado = $num1 + $num2;
            break;
        case 'resta':
            $resultado = $num1 - $num2;
            break;
        case 'multiplicacion':
            $resultado = $num1 * $num2;
            break;
        case 'division':
            if ($num2 != 0) {
                $resultado = $num1 / $num2;
            } else {
                echo "Error: División por cero no permitida.";
                exit;
            }
            break;
        default:
            echo "Operación no válida.";
            exit;
    }
    echo "El resultado de la operación $operacion entre $num1 y $num2 es: $resultado";
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>