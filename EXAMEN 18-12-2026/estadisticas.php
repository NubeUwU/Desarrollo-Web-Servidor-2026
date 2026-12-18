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
    <h1>Estadísticas - usuario: <?php echo $_SESSION['nombre']?></h1>
    <table>
        <tr>
            <th>Jugador</th>
            <th>Partidas</th>
            <th>Ganadas</th>
            <th>Empatadas</th>
            <th>Perdidas</th>
            <th>Puntos</th>
        </tr>
        <?php
            $estadisticas = verEstadisticas();

            foreach ($estadisticas as $jugador) {
                echo "<tr>";
                echo "<td>" . $jugador['nombre'] . "</td>";
                echo "<td>" . $jugador['partidas'] . "</td>";
                echo "<td>" . $jugador['ganadas'] . "</td>";
                echo "<td>" . $jugador['empatadas'] . "</td>";
                echo "<td>" . $jugador['perdidas'] . "</td>";
                echo "<td>" . $jugador['puntos'] . "</td>";
                echo "</tr>";
            }
        ?>
    </table>
    <br><br>
    <form action="jugar.php">
        <input type="submit" value="Volver a jugar"></input>
    </form>
</body>
</html>