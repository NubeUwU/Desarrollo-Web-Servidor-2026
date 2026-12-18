<?PHP

/*FUNCIONES COMUNES PDO:*/

// 1. Conexión a la base de datos (ajusta tus credenciales)
function conectarBD() {
    $host = "localhost";
    $db   = "nombre_tu_bd";
    $user = "root";
    $pass = "";

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        die("Error de conexión: " . $e->getMessage());
    }
}


// 3. Registrar un nuevo usuario (devuelve true si va bien, false si el usuario ya existe)
function registrarUsuario($login, $password) {
    $pdo = conectarBD();

    // Comprobamos si el nombre de usuario ya existe
    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE login = ?");
    $stmt->execute([$login]);
    if ($stmt->fetch()) {
        return false; // Usuario duplicado
    }

    // --- OPCIÓN CON HASH (comentada por ahora) ---
    // $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    // $stmt = $pdo->prepare("INSERT INTO usuarios (login, password) VALUES (?, ?)");
    // return $stmt->execute([$login, $passwordHash]);

    // --- OPCIÓN SIN ENCRIPTAR (activa) ---
    $stmt = $pdo->prepare("INSERT INTO usuarios (login, password) VALUES (?, ?)");
    return $stmt->execute([$login, $password]);
}



// 4. Comprobar credenciales en el login
function comprobarLogin($login, $password) {
    $pdo = conectarBD();

    $stmt = $pdo->prepare("SELECT id, login, password FROM usuarios WHERE login = ?");
    $stmt->execute([$login]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    // --- OPCIÓN CON HASH (comentada por ahora) ---
    // if ($usuario && password_verify($password, $usuario['password'])) {

    // --- OPCIÓN SIN ENCRIPTAR (activa) ---
    if ($usuario && $password === $usuario['password']) {
        unset($usuario['password']);
        return $usuario;
    }

    return false;
}


// 1. INSERT sencillo (pasas dato1 y dato2 y los guarda)
function insertarDatos($dato1, $dato2) {
    $pdo = conectarBD();

    $stmt = $pdo->prepare("INSERT INTO tu_tabla (columna1, columna2) VALUES (?, ?)");
    return $stmt->execute([$dato1, $dato2]);
}

// 2. UPDATE sencillo (pasas el nuevo dato1, el nuevo dato2 y el id o login de a quién actualizar)
function actualizarDatos($dato1, $dato2, $identificador) {
    $pdo = conectarBD();

    $stmt = $pdo->prepare("UPDATE tu_tabla SET columna1 = ?, columna2 = ? WHERE id = ?");
    return $stmt->execute([$dato1, $dato2, $identificador]);
}

// 6. SELECT DE VARIAS FILAS (Para rellenar una <table> con foreach)
function obtenerTodosLosDatos() {
    $pdo = conectarBD();

    $stmt = $pdo->prepare("SELECT col1, col2, col3 FROM tabla");
    $stmt->execute();

    // Saca todas las filas de golpe en un array listo para el foreach
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// 7. DELETE sencillo (pasas el id o login de a quién borrar)
function borrarDatos($id) {
    $pdo = conectarBD();
    $stmt = $pdo->prepare("DELETE FROM tabla WHERE id = ?");
    return $stmt->execute([$id]);
}




// FUNCIONES CON $CON Y MYSQLI (procedimental):


// 1. CONEXIÓN A LA BASE DE DATOS
function conectarBD() {
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db   = "nombre_tu_bd";

    $con = mysqli_connect($host, $user, $pass, $db);

    if (!$con) {
        die("Error de conexión: " . mysqli_connect_error());
    }

    mysqli_set_charset($con, "utf8mb4");
    return $con;
}

// 2. REGISTRAR USUARIO (devuelve true si va bien, false si ya existe)
function registrarUsuario($login, $password) {
    $con = conectarBD();

    // Comprobamos si el usuario ya existe
    $stmt = mysqli_prepare($con, "SELECT id FROM usuarios WHERE login = ?");
    mysqli_stmt_bind_param($stmt, "s", $login);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    if (mysqli_fetch_assoc($resultado)) {
        mysqli_close($con);
        return false; // Usuario duplicado
    }

    // --- OPCIÓN CON HASH (comentada por si la necesitas) ---
    // $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    // $stmt = mysqli_prepare($con, "INSERT INTO usuarios (login, password) VALUES (?, ?)");
    // mysqli_stmt_bind_param($stmt, "ss", $login, $passwordHash);

    // --- OPCIÓN SIN ENCRIPTAR (activa) ---
    $stmt = mysqli_prepare($con, "INSERT INTO usuarios (login, password) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "ss", $login, $password);

    $ok = mysqli_stmt_execute($stmt);
    mysqli_close($con);
    return $ok; // true o false
}

// 3. COMPROBAR LOGIN (devuelve el array del usuario o false)
function comprobarLogin($login, $password) {
    $con = conectarBD();

    $stmt = mysqli_prepare($con, "SELECT id, login, password FROM usuarios WHERE login = ?");
    mysqli_stmt_bind_param($stmt, "s", $login);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $usuario = mysqli_fetch_assoc($resultado);

    mysqli_close($con);

    // --- OPCIÓN CON HASH (comentada) ---
    // if ($usuario && password_verify($password, $usuario['password'])) {

    // --- OPCIÓN SIN ENCRIPTAR (activa) ---
    if ($usuario && $password === $usuario['password']) {
        unset($usuario['password']);
        return $usuario;
    }

    return false;
}

// 4. INSERT GENÉRICO (2 datos de texto: "ss")
function insertarDatos($dato1, $dato2) {
    $con = conectarBD();

    $stmt = mysqli_prepare($con, "INSERT INTO tabla (col1, col2) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "ss", $dato1, $dato2);
    $ok = mysqli_stmt_execute($stmt);

    mysqli_close($con);
    return $ok; // true o false -> SI TRUE, SE HAN GUARDADO LOS DATOS EN LA BD
}

// 5. UPDATE GENÉRICO (2 datos de texto + 1 id entero: "ssi")
function actualizarDatos($dato1, $dato2, $id) {
    $con = conectarBD();

    $stmt = mysqli_prepare($con, "UPDATE tabla SET col1 = ?, col2 = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ssi", $dato1, $dato2, $id);
    $ok = mysqli_stmt_execute($stmt);

    mysqli_close($con);
    return $ok; // true o false -> SI TRUE, SE HAN ACTUALIZADO LOS DATOS EN LA BD
}

function obtenerTodosLosDatos() {
    $con = conectarBD();

    $stmt = mysqli_prepare($con, "SELECT col1, col2, col3 FROM tabla");
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    // Saca todas las filas de golpe en un array listo para el foreach
    $filas = mysqli_fetch_all($resultado, MYSQLI_ASSOC);

    mysqli_close($con);
    return $filas; 
}


/* TABLA QUE DEVUELVE TODOS LOS DATOS

<?php
require_once 'funciones.php';
$lista = obtenerTodosLosDatos(); // Recoges el array que devuelve la función
?>

<table border="1">
    <tr>
        <th>Columna 1</th>
        <th>Columna 2</th>
        <th>Columna 3</th>
    </tr>
    <?php foreach ($lista as $fila): ?>
        <tr>
            <td><?php echo $fila['col1']; ?></td>
            <td><?php echo $fila['col2']; ?></td>
            <td><?php echo $fila['col3']; ?></td>
        </tr>
    <?php endforeach; ?>
</table>

*/




?>