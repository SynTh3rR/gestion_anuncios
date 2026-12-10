<?php
session_start();
include 'conexion_be.php';


// Verificar sesión
if (!isset($_SESSION['usuario'])) {
    echo '
    <script>
        alert("Por favor debes iniciar sesión.");
        window.location = "../index.php";
    </script>
    ';
    exit();
}


// Verificar que llegó la inscripción
if (!isset($_POST['id_inscripcion'])) {
    echo '
    <script>
        alert("Inscripción no encontrada.");
        window.location = "../mis_talleres.php";
    </script>
    ';
    exit();
}


$id_inscripcion = $_POST['id_inscripcion'];


// Obtener el usuario mediante el correo de la sesión
$correo = $_SESSION['usuario'];

$consulta_usuario = mysqli_prepare(
    $conexion,
    "SELECT id_usuario
     FROM usuarios
     WHERE correo = ?"
);

mysqli_stmt_bind_param(
    $consulta_usuario,
    "s",
    $correo
);

mysqli_stmt_execute($consulta_usuario);

$resultado_usuario = mysqli_stmt_get_result($consulta_usuario);


if (mysqli_num_rows($resultado_usuario) == 0) {
    die("Usuario no encontrado.");
}


$usuario = mysqli_fetch_assoc($resultado_usuario);

$id_usuario = $usuario['id_usuario'];


// Buscar la inscripción
$consulta = mysqli_prepare(
    $conexion,
    "SELECT id_taller
     FROM inscripciones
     WHERE id_inscripcion = ?
     AND id_usuario = ?"
);

mysqli_stmt_bind_param(
    $consulta,
    "ii",
    $id_inscripcion,
    $id_usuario
);

mysqli_stmt_execute($consulta);

$resultado = mysqli_stmt_get_result($consulta);


if (mysqli_num_rows($resultado) == 0) {

    echo '
    <script>
        alert("La inscripción no existe o no te pertenece.");
        window.location = "../mis_talleres.php";
    </script>
    ';

    exit();
}


$inscripcion = mysqli_fetch_assoc($resultado);

$id_taller = $inscripcion['id_taller'];


// Eliminar inscripción
$eliminar = mysqli_prepare(
    $conexion,
    "DELETE FROM inscripciones
     WHERE id_inscripcion = ?
     AND id_usuario = ?"
);

mysqli_stmt_bind_param(
    $eliminar,
    "ii",
    $id_inscripcion,
    $id_usuario
);


if (!mysqli_stmt_execute($eliminar)) {
    die("Error al cancelar la inscripción: " . mysqli_stmt_error($eliminar));
}


// Devolver el cupo
$actualizar = mysqli_prepare(
    $conexion,
    "UPDATE talleres
     SET cupos = cupos + 1
     WHERE id_taller = ?"
);

mysqli_stmt_bind_param(
    $actualizar,
    "i",
    $id_taller
);

mysqli_stmt_execute($actualizar);


// Redirigir
echo '
<script>
    alert("La inscripción fue cancelada correctamente.");
    window.location = "../mis_talleres.php";
</script>
';

?>
