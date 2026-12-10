<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['usuario'])) {
    die("No hay una sesión iniciada.");
}

$correo = $_SESSION['usuario'];

$consulta_usuario = mysqli_prepare(
    $conexion,
    "SELECT id_usuario, nombre_completo, rol
     FROM usuarios
     WHERE correo = ?"
);

if (!$consulta_usuario) {
    die("Error en la consulta del usuario: " . mysqli_error($conexion));
}

mysqli_stmt_bind_param(
    $consulta_usuario,
    "s",
    $correo
);

mysqli_stmt_execute($consulta_usuario);

$resultado_usuario = mysqli_stmt_get_result($consulta_usuario);

if (mysqli_num_rows($resultado_usuario) == 0) {
    die("No se encontró el usuario.");
}

$usuario = mysqli_fetch_assoc($resultado_usuario);
