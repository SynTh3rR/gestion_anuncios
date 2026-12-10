<?php
session_start();
include __DIR__ . '/../../php/conexion_be.php';

// Desactivar notificaciones para evitar interferencias en el JSON
error_reporting(0);
ini_set('display_errors', 0);

function responder($success, $message, $datos = []) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'datos' => $datos
    ]);
    exit;
}

if (!isset($_SESSION['usuario']) || !isset($_SESSION['rol']) || $_SESSION['rol'] !== 'Encargado') {
    responder(false, "Sesión no válida.");
}

$accion = $_POST['accion'] ?? '';

// =====================================================
// OBTENER ASISTENCIA POR FECHA
// =====================================================
if ($accion === 'obtener') {
    $id_taller = intval($_POST['id_taller'] ?? 0);
    $fecha = $_POST['fecha'] ?? date('Y-m-d');

    if ($id_taller <= 0) {
        responder(false, "ID de taller no válido.");
    }

    // Consulta con el nombre de tabla 'asistencias' en plural
    $sql = "
        SELECT 
            i.id_inscripcion,
            u.nombre_completo,
            u.rut,
            u.correo,
            COALESCE(a.estado, 'Ausente') AS estado_asistencia
        FROM inscripciones i
        INNER JOIN usuarios u 
            ON i.id_usuario = u.id_usuario
        LEFT JOIN asistencias a 
            ON i.id_inscripcion = a.id_inscripcion 
            AND a.fecha = ?
        WHERE i.id_taller = ?
          AND i.estado = 'Aceptado'
        ORDER BY u.nombre_completo ASC
    ";

    $stmt = mysqli_prepare($conexion, $sql);
    
    if (!$stmt) {
        responder(false, "Error en la consulta SQL: " . mysqli_error($conexion));
    }

    mysqli_stmt_bind_param($stmt, "si", $fecha, $id_taller);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    $alumnos = [];
    while ($row = mysqli_fetch_assoc($resultado)) {
        $alumnos[] = $row;
    }

    mysqli_stmt_close($stmt);

    responder(true, "Asistencia cargada con éxito.", $alumnos);
}

// =====================================================
// GUARDAR / ACTUALIZAR ASISTENCIA
// =====================================================
if ($accion === 'guardar') {
    $id_taller = intval($_POST['id_taller'] ?? 0);
    $fecha = $_POST['fecha'] ?? '';
    $asistencias = json_decode($_POST['asistencias'] ?? '[]', true);

    if ($id_taller <= 0 || empty($fecha) || !is_array($asistencias)) {
        responder(false, "Datos incompletos.");
    }

    foreach ($asistencias as $item) {
        $id_inscripcion = intval($item['id_inscripcion']);
        $estado = ($item['estado'] === 'Presente') ? 'Presente' : 'Ausente';

        // Comprobar si ya existe registro en la tabla 'asistencias'
        $sql_check = "SELECT id_asistencia FROM asistencias WHERE id_inscripcion = ? AND fecha = ? LIMIT 1";
        $stmt_check = mysqli_prepare($conexion, $sql_check);
        mysqli_stmt_bind_param($stmt_check, "is", $id_inscripcion, $fecha);
        mysqli_stmt_execute($stmt_check);
        $res = mysqli_stmt_get_result($stmt_check);
        $existe = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt_check);

        if ($existe) {
            $sql_upd = "UPDATE asistencias SET estado = ? WHERE id_asistencia = ?";
            $stmt_upd = mysqli_prepare($conexion, $sql_upd);
            mysqli_stmt_bind_param($stmt_upd, "si", $estado, $existe['id_asistencia']);
            mysqli_stmt_execute($stmt_upd);
            mysqli_stmt_close($stmt_upd);
        } else {
            $sql_ins = "INSERT INTO asistencias (id_inscripcion, fecha, estado) VALUES (?, ?, ?)";
            $stmt_ins = mysqli_prepare($conexion, $sql_ins);
            mysqli_stmt_bind_param($stmt_ins, "iss", $id_inscripcion, $fecha, $estado);
            mysqli_stmt_execute($stmt_ins);
            mysqli_stmt_close($stmt_ins);
        }
    }

    responder(true, "Asistencia guardada correctamente.");
}

responder(false, "Acción no válida.");