<?php
/**
 * bd.php - Funciones de acceso a la base de datos TRAGAPERRAS.
 * Se facilita la función conectar(). El alumno añadirá validarUsuario(),
 * guardarPartida() y obtenerEstadisticas().
 */
require_once 'config.php';

/**
 * Abre una conexión con la base de datos usando las constantes de config.php.
 *
 * @return mysqli Conexión abierta con juego de caracteres utf8mb4.
 */
function conectar(): mysqli
{
    $con = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if (!$con) {
        die('Error de conexión: ' . mysqli_connect_error());
    }
    mysqli_set_charset($con, 'utf8mb4');
    return $con;
}

function comprobarUsuario($login, $clave){
    $con = conectar();
    $sql = "SELECT login, nombre FROM jugadores WHERE login = ? AND clave = ?";

    $stmt = $con->prepare($sql);
    $stmt->bind_param("ss", $login, $clave);
    $stmt->execute();

    $resultado = $stmt->get_result()->fetch_assoc();

    if ($resultado) {
        return [
            'login' => $resultado['login'],
            'nombre' => $resultado['nombre']
        ];
    } else {
        return false;
    }
}

function calcularPremio(array $tirada, array $premios): int {
    return match (true) {
        $tirada[0] == $tirada[1] && $tirada[1] == $tirada[2] => $premios[$tirada[0]],
        $tirada[0] == $tirada[1] || $tirada[0] == $tirada[2] || $tirada[1] == $tirada[2] => PREMIO_PAREJA,
        default => 0
    };
}

function calcularBalance(int $creditos): int {
    return $creditos - CREDITOS_INICIALES;
}


function guardarPartida($login, $creditos, $tiradas) {
    $con = conectar();

    $sql = "UPDATE jugadores SET partidas = partidas + 1, tiradas = tiradas + ?, balance = ? WHERE login = ?";

    $stmt = $con->prepare($sql);
    $stmt->bind_param("iis", $tiradas, $creditos, $login);

    return $stmt->execute();
}

function verEstadisticas() {
    $con = conectar();

    $sql = "SELECT nombre, partidas, tiradas, balance FROM jugadores ORDER BY balance DESC;";

    $stmt = $con->prepare($sql);
    $stmt->execute();

    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
