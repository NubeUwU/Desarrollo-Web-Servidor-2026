<?php
/**
 * bd.php - Funciones de acceso a la base de datos PIEDRAPAPEL.
 * Se facilita la función conectar(). El alumno añadirá guardarPartida()
 * (ejercicio 3) y las funciones que necesite.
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
    $sql = "SELECT nombre FROM jugadores WHERE login = ? AND clave = ?";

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

function calcularResultados($ganadas, $empatadas){
    return ($ganadas * PUNTOS_VICTORIA + $empatadas * PUNTOS_EMPATE);
}

function guardarPartida($login, $ganadas, $empatadas, $perdidas, $puntos) {
    $con = conectar();

    $sql = "UPDATE jugadores SET partidas = partidas + 1, ganadas = ganadas + ?, empatadas = empatadas + ?, perdidas = perdidas + ?, puntos = puntos + ? WHERE login = ?";

    $stmt = $con->prepare($sql);
    $stmt->bind_param("iiiis", $ganadas, $empatadas, $perdidas, $puntos, $login);

    return $stmt->execute();
}

function verEstadisticas() {
    $con = conectar();

    $sql = "SELECT nombre, partidas, ganadas, empatadas, perdidas, puntos FROM jugadores ORDER BY puntos DESC;";

    $stmt = $con->prepare($sql);
    $stmt->execute();

    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}