<?php

include 'conexion_be.php';


// Verificar sesión
if (!isset($_SESSION['usuario'])) {
    die("No hay una sesión iniciada.");
}


// Obtener correo
$correo = $_SESSION['usuario'];


// Buscar usuario
$consulta_usuario = mysqli_prepare(
    $conexion,
    "SELECT id_usuario
     FROM usuarios
     WHERE correo = ?"
);

if (!$consulta_usuario) {
    die("Error al buscar usuario: " . mysqli_error($conexion));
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

$id_usuario = $usuario['id_usuario'];


// Buscar talleres inscritos
$consulta_talleres = mysqli_prepare(
    $conexion,
    "SELECT
        i.id_inscripcion,
        i.fecha_inscripcion,
        t.id_taller,
        t.nombre,
        t.descripcion,
        t.categoria,
        t.encargado,
        t.dia,
        t.hora_inicio,
        t.hora_fin,
        t.lugar
     
     FROM inscripciones AS i
     
     INNER JOIN talleres AS t
        ON i.id_taller = t.id_taller
     
     WHERE i.id_usuario = ?
     
     ORDER BY i.fecha_inscripcion DESC"
);


// Comprobar si la consulta se pudo preparar
if (!$consulta_talleres) {
    die("Error en la consulta de talleres: " . mysqli_error($conexion));
}


mysqli_stmt_bind_param(
    $consulta_talleres,
    "i",
    $id_usuario
);


mysqli_stmt_execute($consulta_talleres);


$resultado_talleres = mysqli_stmt_get_result($consulta_talleres);

?>
