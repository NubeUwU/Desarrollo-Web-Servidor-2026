
<?php
include_once "config.php";
include_once "bd.php";
session_start();

$premios = [
    "cereza" => 2,
    "limon" => 4,
    "uva" => 6,
    "sandia" => 10
];

$frutas = array_keys($premios);

$resultado = "";
$clase = "";

// Inicializar la partida si todavía no existe
if (!isset($_SESSION['creditos'])) {
    $_SESSION['creditos'] = CREDITOS_INICIALES;
    $_SESSION['tiradas'] = 0;
}

// Si se pulsa TIRAR
if (isset($_POST['tirar']) && $_SESSION['creditos'] > 0) {

    $_SESSION['creditos']--;
    $_SESSION['tiradas']++;

    // Generar las frutas aleatorias
    $rodillos = [];

    for ($i = 0; $i < NUM_RODILLOS; $i++) {
        $rodillos[$i] = $frutas[array_rand($frutas)];
    }

    // Calcular el premio
    $premio = calcularPremio($rodillos, $premios);
    $_SESSION['creditos'] += $premio;

    // Mostrar el resultado
    if ($rodillos[0] == $rodillos[1] && $rodillos[1] == $rodillos[2]) {
        $resultado = "¡TRES IGUALES! Ganas {$premio} créditos";
        $clase = "gana";
    } elseif ($premio > 0) {
        $resultado = "Dos iguales: recuperas 1 crédito";
        $clase = "pareja";
    } else {
        $resultado = "Sin premio";
        $clase = "nada";
    }
}
?>

<!DOCTYPE html>
<!--
  MAQUETA ESTÁTICA DE jugar.php (solo como referencia de diseño).
  En jugar.php:
   - El nombre del usuario (de la sesión), los créditos, las tiradas, las frutas,
     el mensaje de premio y la tabla de premios se generan con PHP.
   - La tabla de premios se genera con foreach a partir de un array asociativo
     (no se admite copiarla de esta maqueta).
   - Los créditos y las tiradas de la partida se guardan en variables de sesión.
   - Los rodillos solo se muestran después de tirar.
-->
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tragaperras - Partida</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .contenedor { display: flex; gap: 60px; align-items: flex-start; }
        .creditos { color: #1565c0; font-size: 20px; font-weight: bold; margin: 0; }
        .maquina { background: #263238; border-radius: 14px; padding: 16px; display: inline-flex; gap: 18px; }
        .rodillo { background: #fff; border-radius: 8px; width: 140px; height: 136px;
                   display: flex; align-items: center; justify-content: center; }
        .rodillo img { width: 110px; height: 110px; }
        .premios { border-collapse: collapse; }
        .premios td { border: 1px solid #888; padding: 4px 12px; }
        .premios img { width: 32px; height: 32px; }
        .gana { color: #2e7d32; } .pareja { color: #ef6c00; } .nada { color: #c62828; }
        form { display: inline; }
    </style>
</head>
<body>
    <div class="contenedor">
        <div>
            <h1>Bienvenido/a, <?php echo $_SESSION['nombre']; ?></h1>

            <!-- Se muestra la máquina tragaperras solo después de tirar -->
            <?php if (isset($rodillos)): ?>
            <div class="maquina">
                <?php foreach ($rodillos as $fruta): ?>
                    <div class="rodillo">
                        <img src="img/<?php echo $fruta; ?>.png" alt="<?php echo $fruta; ?>">
                    </div>
                <?php endforeach; ?>
            </div>

            <h2 class="<?php echo $clase; ?>"><?php echo $resultado; ?></h2>
            <?php endif; ?>

            <!-- Se muestra el boton de tirar solo si hay créditos -->
            <?php if ($_SESSION['creditos'] > 0): ?>
            <form method="post" action="jugar.php">
                <input type="submit" name="tirar" value="TIRAR">
            </form>
            <?php else: ?>
                <p class="nada">¡Te has quedado sin créditos! Fin de la partida.</p>
            <?php endif; ?>

            <form method="post" action="guardar.php">
                <input type="submit" name="cobrar" value="COBRAR">
            </form>
        </div>

        <div>
            <p class="creditos">Créditos: <?php echo $_SESSION['creditos']; ?></p>
            <p>Tiradas: <?php echo $_SESSION['tiradas']; ?></p>
            <h3>Tabla de premios</h3>
            <table class="premios">
                <?php
                foreach ($premios as $fruta => $premio) {
                    echo "<tr><td><img src='img/{$fruta}.png' alt='{$fruta}'> × 3</td><td>{$premio}</td></tr>";
                }
                ?>
                <tr>
                    <td>Dos iguales</td>
                    <td><?php echo PREMIO_PAREJA; ?></td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
