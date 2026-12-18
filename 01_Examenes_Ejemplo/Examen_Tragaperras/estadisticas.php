<?php
    include_once "bd.php";
    include_once "config.php";
    session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
    table {
        border-collapse: collapse;
    }

    th, td {
        border: 1px solid black;
        padding: 8px 15px;
    }
</style>
</head>
<body>
    <h1>Estadísticas - usuario: <?php echo $_SESSION['login']; ?></h1>
    <table>
        <tr>
            <th>Jugador</th>
            <th>Partidas</th>
            <th>Tiradas</th>
            <th>Balance</th>
        </tr>
        <?php
            $estadisticas = verEstadisticas();

            foreach ($estadisticas as $jugador) {
                echo "<tr>";
                echo "<td>" . $jugador['nombre'] . "</td>";
                echo "<td>" . $jugador['partidas'] . "</td>";
                echo "<td>" . $jugador['tiradas'] . "</td>";
                echo "<td>" . $jugador['balance'] . "</td>";
                // echo "<td><div class='barra' style='width: {$ancho}px;'></div></td>"; <-- Esto es para un gráfico de barras -->
                echo "</tr>";
            }
        ?>
    </table>
</body>
</html>