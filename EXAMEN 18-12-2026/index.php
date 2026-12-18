<?php
// Ejercicio 1.a: comentario explicativo (RA1).
/* Al solicitar index.php, se envia una peticion a XAMPP, apache actua como servidor web e interprete
mientras que MySQL actua como el servidor de la base de datos, todo el codigo se ejecuta en el lado del
servidor, mientras que en el cliente solo se muestra la informacion, sin codigo php*/ 
// Ejercicio 1.c: lógica de acceso (validación, consulta preparada, sesión y redirección).

include_once "config.php";
include_once "bd.php";
session_start();

$resultado = "";
$error = "";

if (isset($_POST['entrar'])){
    
    if ($_POST['login'] == "" || $_POST['clave'] == ""){
        $error = "Debe rellenar ambos campos.";
    } else {
        $resultado = comprobarUsuario($_POST['login'], $_POST['clave']);
        if ($resultado){
            $_SESSION['login'] = $resultado['login'];
            $_SESSION['nombre'] = $resultado['nombre'];

            header("Location: jugar.php");
            exit();

        } else {
            $error = "Usuario o clave incorrectos. Vuelva a intentarlo.";
        }
    }
} 

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Piedra, papel o tijera - Acceso</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        label { display: inline-block; width: 70px; }
        p { margin: 10px 0; }
        .error { color: #c62828; }
    </style>
</head>
<body>
    <h1>Piedra, papel o tijera – Acceso</h1>
    <form method="post" action="">
        <p><label for="login">Login:</label> <input type="text" name="login" id="login"></p>
        <p><label for="clave">Clave:</label> <input type="password" name="clave" id="clave"></p>
        <p><label></label> <input type="submit" name="entrar" value="ENTRAR"></p>
    </form>
    <!-- Mensaje de error si el usuario o la clave no son correctos -->
    <p class="error"><?php echo $error?></p>
</body>
</html>
