<?php
    include_once "config.php";
    include_once "bd.php";
    session_start();

    $balance = "";
    $mensaje = "";




    /*ARREGLAR LO DE ABAJO, QUITAR ISSET*/



    if (isset($_SESSION['creditos']) && isset($_SESSION['tiradas'])) {
        $creditos = $_SESSION['creditos'];
        $tiradas = $_SESSION['tiradas'];
    }

    $balance = calcularBalance($_SESSION['creditos']);

    if ($balance < 0) {
        $mensaje = "Has perdido " . abs($balance) . " créditos.";
    } else if ($balance > 0) {
        $mensaje = "Has ganado " . $balance . " créditos.";
    } else {
        $mensaje = "No has ganado ni perdido créditos.";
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
    <h1>Has terminado la partida con <?php echo $_SESSION['creditos']; ?> créditos</h1>
    <p><?php echo $mensaje; ?></p>
    <?php
        guardarPartida($_SESSION['login'], $_SESSION['creditos'], $_SESSION['tiradas']);
        unset($_SESSION['creditos']);
        unset($_SESSION['tiradas']);
    ?>
    <a href="estadisticas.php">Ver estadísticas</a>
</body>
</html>