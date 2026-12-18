<?php
include_once "config.php";
include_once "bd.php";
session_start();

$error = "";

$jugadas =[
    "img1" => 'Piedra',
    "img2" => 'Papel',
    "img3" => 'Tijera'
];



if(!isset($_POST['jugar'])){
    $_SESSION['ronda'] = 1;
    $_SESSION['ganadas'] = 0;
    $_SESSION['empatadas'] = 0;
    $_SESSION['perdidas'] = 0;

}

if (isset($_POST['jugar'])){
    if(!isset($_POST[$imagen])){
        $seleccionada = $_POST['$imagen'];
        $_SESSION['ronda']++;
    }else{
        $error = "Debes elegir una jugada";
    }
}

if (isset($_POST['finalizar'])){
    header("Location:guardar.php");
    exit;
}

?>

<!DOCTYPE html>
<!--
  MAQUETA ESTÁTICA DE jugar.php (solo como referencia de diseño).
  En jugar.php:
   - El nombre del usuario (de la sesión), la ronda, las jugadas, el resultado y el marcador se generan con PHP.
   - Las tres opciones del formulario se han de generar con un bucle foreach
     a partir de un array asociativo (no se admite copiar estas tres opciones a mano).
   - El estado de la partida se variables de sesion.
-->
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Piedra, papel o tijera - Partida</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .ronda { color: #1565c0; font-weight: bold; }
        .opcion { display: inline-block; text-align: center; margin-right: 40px; }
        .opcion img, .jugada img { width: 100px; height: 100px; }
        .jugada { display: inline-block; text-align: center; margin-right: 20px; }
        .gana { color: #2e7d32; } .pierde { color: #c62828; } .empate { color: #ef6c00; }
    </style>
</head>
<body>
    <h1>Bienvenido/a, <?php echo $_SESSION['nombre']?></h1>
    <p class="ronda">Ronda <?php echo $_SESSION['ronda'] . " de " . NUM_RONDAS?></p>

    <?php if ($_SESSION['ronda'] <= NUM_RONDAS): ?>
    <form method="post" action="jugar.php">
        <p>Elige tu jugada:</p>
            <?php foreach ($jugadas as $imagen): ?>
                    <div class="opcion">
                        <img src="img/<?php echo $imagen; ?>.png" alt="<?php echo $imagen; ?>">
                        <input type="radio" name="jugada" value="$imagen" id="$imagen"> <label for="$imagen"><?php echo $imagen?></label>
                    </div>
                <?php endforeach; ?>
            </div>
        <!-- Campos ocultos con el estado de la partida -->
        <p><input type="submit" name="jugar" value="Jugar"></p>
        <?php else :?>
        <form method="post" action="guardar.php">
        <p><input type="submit" name="finalizar" value="Guardar Resultados"></p>
        <?php endif; ?>
    </form>
    <p class="error"><?php echo $error?></p>

    <hr>
    <h3>Última ronda:</h3>
    <div class="jugada">Tú<br><img src="img/papel.png" alt="papel"></div>
    <div class="jugada"><strong>vs</strong></div>
    <div class="jugada">Máquina<br><img src="img/piedra.png" alt="piedra"></div>
    <h2 class="gana">¡GANAS la ronda!</h2>

    <p><strong>Marcador:</strong><?php echo "Ganadas: ". $_SESSION['ganadas']. " Empatadas: " . $_SESSION['empatadas']. " Perdidas: " . $_SESSION['perdidas']?></p>
</body>
</html>
