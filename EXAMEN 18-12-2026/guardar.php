<?php
include_once "config.php";
include_once "bd.php";
session_start();


/*DATOS FICTICIOS*/

$ganadas = 3;
$empatadas = 2;
$perdidas = 1;


$puntos = calcularResultados($ganadas, $empatadas);

if (isset($_POST['estadisticas'])){
    guardarPartida($_SESSION['login'], $ganadas, $empatadas, $perdidas, $puntos);
   
    header("Location:estadisticas.php");
    exit;
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p><?php echo "Has ganado un total de ". $puntos . " puntos" ?>
    <p><?php echo "Has ganado " .  $ganadas . " Has empatado: " . $empatadas . " Has perdido: ". $perdidas ?><p>
    <form method ="post" action ="guardar.php">
        <input type= "submit" name ="estadisticas" value ="Ver estadisticas"></input>
    </form> 
</body>
</html>