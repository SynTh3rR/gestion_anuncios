<?php
include 'conexion_be.php';
$correo = $_SESSION['usuario'];

$consulta = mysqli_prepare(
    $conexion,
    "SELECT *
     FROM usuarios
     WHERE correo = ?"
);

if (!$consulta) {
    die("Error en la consulta: " . mysqli_error($conexion));
}

mysqli_stmt_bind_param(
    $consulta,
    "s",
    $correo
);

mysqli_stmt_execute($consulta);

$resultado = mysqli_stmt_get_result($consulta);

if (mysqli_num_rows($resultado) == 0) {
    die("No se encontró el usuario.");
}

$usuario = mysqli_fetch_assoc($resultado);

?>
