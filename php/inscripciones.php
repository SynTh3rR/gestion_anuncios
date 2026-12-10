<?php
session_start();

include 'conexion_be.php';


// Verificar que exista la sesión
if (!isset($_SESSION['usuario'])) {

    echo '
    <script>
        alert("Por favor debes iniciar sesión.");
        window.location = "../index.php";
    </script>
    ';

    exit();
}


// Obtener correo desde la sesión
$correo = $_SESSION['usuario'];


// Buscar el ID del usuario
$consulta = mysqli_prepare(
    $conexion,
    "SELECT id_usuario
     FROM usuarios
     WHERE correo = ?"
);

mysqli_stmt_bind_param(
    $consulta,
    "s",
    $correo
);

mysqli_stmt_execute($consulta);

$resultado = mysqli_stmt_get_result($consulta);


// Comprobar que el usuario exista
if (mysqli_num_rows($resultado) == 0) {

    echo '
    <script>
        alert("El usuario no existe en la base de datos.");
        window.location = "../index.php";
    </script>
    ';

    exit();
}


// Obtener id_usuario
$usuario = mysqli_fetch_assoc($resultado);

$id_usuario = $usuario['id_usuario'];


// Obtener ID del taller mediante POST
$id_taller = $_POST['id_taller'] ?? null;


// Comprobar que llegó el ID
if (!$id_taller) {

    echo '
    <script>
        alert("No se recibió el taller.");
        window.location = "../talleres.php";
    </script>
    ';

    exit();
}


// Buscar el taller
$consulta = mysqli_prepare(
    $conexion,
    "SELECT cupos
     FROM talleres
     WHERE id_taller = ?"
);

mysqli_stmt_bind_param(
    $consulta,
    "i",
    $id_taller
);

mysqli_stmt_execute($consulta);

$resultado = mysqli_stmt_get_result($consulta);


// Comprobar que exista el taller
if (mysqli_num_rows($resultado) == 0) {

    echo '
    <script>
        alert("El taller no existe.");
        window.location = "../talleres.php";
    </script>
    ';

    exit();
}


$taller = mysqli_fetch_assoc($resultado);


// Comprobar cupos
if ($taller['cupos'] <= 0) {

    echo '
    <script>
        alert("Este taller no tiene cupos disponibles.");
        window.location = "../talleres.php";
    </script>
    ';

    exit();
}


// Comprobar si ya está inscrito
$consulta = mysqli_prepare(
    $conexion,
    "SELECT id_inscripcion
     FROM inscripciones
     WHERE id_usuario = ?
     AND id_taller = ?"
);

mysqli_stmt_bind_param(
    $consulta,
    "ii",
    $id_usuario,
    $id_taller
);

mysqli_stmt_execute($consulta);

$resultado = mysqli_stmt_get_result($consulta);


if (mysqli_num_rows($resultado) > 0) {

    echo '
    <script>
        alert("Ya estás inscrito en este taller.");
        window.location = "../talleres.php";
    </script>
    ';

    exit();
}


// Registrar inscripción
$consulta = mysqli_prepare(
    $conexion,
    "INSERT INTO inscripciones
    (id_usuario, id_taller)
    VALUES (?, ?)"
);

mysqli_stmt_bind_param(
    $consulta,
    "ii",
    $id_usuario,
    $id_taller
);


if (!mysqli_stmt_execute($consulta)) {

    die("ERROR AL INSERTAR: " . mysqli_stmt_error($consulta));

}


// Restar un cupo
$consulta = mysqli_prepare(
    $conexion,
    "UPDATE talleres
     SET cupos = cupos - 1
     WHERE id_taller = ?
     AND cupos > 0"
);

mysqli_stmt_bind_param(
    $consulta,
    "i",
    $id_taller
);

mysqli_stmt_execute($consulta);


// Inscripción exitosa
echo '
<script>
    alert("Te has inscrito correctamente.");
    window.location = "../mis_talleres.php";
</script>
';

?>
