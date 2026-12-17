<?php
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
    <title>Tragaperras - Acceso</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        label { display: inline-block; width: 70px; }
        p { margin: 10px 0; }
        .error { color: #c62828; }
    </style>
</head>
<body>
    <h1>Tragaperras – Acceso</h1>
    <form method="post" action="index.php">
        <p><label for="login">Login:</label> <input type="text" name="login" id="login"></p>
        <p><label for="clave">Clave:</label> <input type="password" name="clave" id="clave"></p>
        <p><label></label> <input type="submit" name="entrar" value="ENTRAR"></p>
    </form>
    <!-- Mensaje de error si el usuario o la clave no son correctos -->
    <?php if ($error): ?>
        <p class="error" style="color: red;"><?php echo $error; ?></p>
    <?php endif; ?>
</body>
</html>
