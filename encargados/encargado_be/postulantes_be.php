<?php

session_start();

include __DIR__ . '/../../php/conexion_be.php';


// =====================================================
// VERIFICAR SESIÓN
// =====================================================

if (!isset($_SESSION['usuario'])) {

    responder(false, "Debes iniciar sesión.");

}


// =====================================================
// VERIFICAR ROL
// =====================================================

if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'Encargado') {

    responder(false, "No tienes permisos para realizar esta acción.");

}


$nombre_encargado = $_SESSION['nombre'];


// =====================================================
// FUNCIÓN DE RESPUESTA JSON
// =====================================================

function responder($success, $message, $datos = [])
{
    header('Content-Type: application/json; charset=utf-8');

    echo json_encode([
        'success' => $success,
        'message' => $message,
        'datos' => $datos
    ]);

    exit;
}


// =====================================================
// OBTENER POSTULANTES
// =====================================================

function obtener_postulantes(
    $conexion,
    $id_taller,
    $nombre_encargado
) {

    $sql = "
        SELECT
            i.id_inscripcion,
            i.id_usuario,
            i.id_taller,
            i.fecha_inscripcion,
            i.estado,

            u.nombre_completo,
            u.correo,
            u.rut,
            u.telefono

        FROM inscripciones i

        INNER JOIN usuarios u
            ON i.id_usuario = u.id_usuario

        INNER JOIN talleres t
            ON i.id_taller = t.id_taller

        WHERE i.id_taller = ?
        AND t.encargado = ?

        ORDER BY
            CASE
                WHEN i.estado = 'Pendiente' THEN 1
                WHEN i.estado = 'Aceptado' THEN 2
                WHEN i.estado = 'Rechazado' THEN 3
            END,
            i.fecha_inscripcion ASC
    ";


    $stmt = mysqli_prepare($conexion, $sql);

    if (!$stmt) {

        return false;

    }


    mysqli_stmt_bind_param(
        $stmt,
        "is",
        $id_taller,
        $nombre_encargado
    );


    mysqli_stmt_execute($stmt);


    $resultado = mysqli_stmt_get_result($stmt);


    $postulantes = [];


    while ($fila = mysqli_fetch_assoc($resultado)) {

        $postulantes[] = $fila;

    }


    mysqli_stmt_close($stmt);


    return $postulantes;
}


// =====================================================
// CAMBIAR ESTADO DE INSCRIPCIÓN
// =====================================================

function cambiar_estado_postulante(
    $conexion,
    $id_inscripcion,
    $id_taller,
    $nuevo_estado,
    $nombre_encargado
) {

    // ---------------------------------------------
    // Verificar que la inscripción pertenece
    // al taller del encargado
    // ---------------------------------------------

    $sql_verificar = "
        SELECT i.id_inscripcion

        FROM inscripciones i

        INNER JOIN talleres t
            ON i.id_taller = t.id_taller

        WHERE i.id_inscripcion = ?
        AND i.id_taller = ?
        AND t.encargado = ?

        LIMIT 1
    ";


    $stmt = mysqli_prepare(
        $conexion,
        $sql_verificar
    );


    if (!$stmt) {

        return false;

    }


    mysqli_stmt_bind_param(
        $stmt,
        "iis",
        $id_inscripcion,
        $id_taller,
        $nombre_encargado
    );


    mysqli_stmt_execute($stmt);


    $resultado = mysqli_stmt_get_result($stmt);


    if (mysqli_num_rows($resultado) === 0) {

        mysqli_stmt_close($stmt);

        return false;

    }


    mysqli_stmt_close($stmt);


    // ---------------------------------------------
    // Cambiar estado
    // ---------------------------------------------

    $sql = "
        UPDATE inscripciones

        SET estado = ?

        WHERE id_inscripcion = ?
        AND id_taller = ?
    ";


    $stmt = mysqli_prepare(
        $conexion,
        $sql
    );


    if (!$stmt) {

        return false;

    }


    mysqli_stmt_bind_param(
        $stmt,
        "sii",
        $nuevo_estado,
        $id_inscripcion,
        $id_taller
    );


    $resultado = mysqli_stmt_execute($stmt);


    mysqli_stmt_close($stmt);


    return $resultado;
}


// =====================================================
// RECIBIR ACCIÓN
// =====================================================

$accion = $_POST['accion'] ?? '';


// =====================================================
// LISTAR POSTULANTES
// =====================================================

if ($accion === 'obtener') {

    $id_taller = intval($_POST['id_taller'] ?? 0);


    if ($id_taller <= 0) {

        responder(
            false,
            "ID del taller no válido."
        );

    }


    $postulantes = obtener_postulantes(
        $conexion,
        $id_taller,
        $nombre_encargado
    );


    if ($postulantes === false) {

        responder(
            false,
            "No se pudieron obtener los postulantes."
        );

    }


    responder(
        true,
        "Postulantes obtenidos correctamente.",
        $postulantes
    );
}


// =====================================================
// ACEPTAR POSTULANTE
// =====================================================

if ($accion === 'aceptar') {

    $id_inscripcion = intval(
        $_POST['id_inscripcion'] ?? 0
    );

    $id_taller = intval(
        $_POST['id_taller'] ?? 0
    );


    if ($id_inscripcion <= 0 || $id_taller <= 0) {

        responder(
            false,
            "Datos de inscripción no válidos."
        );

    }


    $resultado = cambiar_estado_postulante(
        $conexion,
        $id_inscripcion,
        $id_taller,
        'Aceptado',
        $nombre_encargado
    );


    if (!$resultado) {

        responder(
            false,
            "No se pudo aceptar al participante."
        );

    }


    responder(
        true,
        "Participante aceptado correctamente."
    );
}


// =====================================================
// RECHAZAR POSTULANTE
// =====================================================

if ($accion === 'rechazar') {

    $id_inscripcion = intval(
        $_POST['id_inscripcion'] ?? 0
    );

    $id_taller = intval(
        $_POST['id_taller'] ?? 0
    );


    if ($id_inscripcion <= 0 || $id_taller <= 0) {

        responder(
            false,
            "Datos de inscripción no válidos."
        );

    }


    $resultado = cambiar_estado_postulante(
        $conexion,
        $id_inscripcion,
        $id_taller,
        'Rechazado',
        $nombre_encargado
    );


    if (!$resultado) {

        responder(
            false,
            "No se pudo rechazar al participante."
        );

    }


    responder(
        true,
        "Participante rechazado correctamente."
    );
}


// =====================================================
// ACCIÓN NO VÁLIDA
// =====================================================

responder(
    false,
    "Acción no válida."
);