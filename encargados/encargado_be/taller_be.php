<?php

include __DIR__ . '/../../php/conexion_be.php';


// =========================================
// OBTENER TALLER DEL ENCARGADO
// =========================================

function obtener_taller_encargado(
    $conexion,
    $id_taller,
    $nombre_encargado
) {

    $sql = "SELECT
                id_taller,
                nombre,
                descripcion,
                categoria,
                encargado,
                dia,
                hora_inicio,
                hora_fin,
                lugar,
                cupos,
                estado,
                fecha_creacion
            FROM talleres
            WHERE id_taller = ?
            AND encargado = ?
            LIMIT 1";

    $stmt = mysqli_prepare(
        $conexion,
        $sql
    );

    if (!$stmt) {
        return null;
    }

    $stmt->bind_param(
        "is",
        $id_taller,
        $nombre_encargado
    );

    $stmt->execute();

    $resultado = $stmt->get_result();

    $taller = $resultado->fetch_assoc();

    $stmt->close();

    return $taller ?: null;
}


// =========================================
// EDITAR TALLER
// =========================================

function editar_taller(
    $conexion,
    $id_taller,
    $nombre_encargado,
    $nombre,
    $descripcion,
    $categoria,
    $dia,
    $hora_inicio,
    $hora_fin,
    $lugar,
    $cupos
) {

    $sql = "UPDATE talleres SET

                nombre = ?,
                descripcion = ?,
                categoria = ?,
                dia = ?,
                hora_inicio = ?,
                hora_fin = ?,
                lugar = ?,
                cupos = ?

            WHERE id_taller = ?
            AND encargado = ?";


    $stmt = mysqli_prepare(
        $conexion,
        $sql
    );


    if (!$stmt) {

        return [
            'success' => false,
            'message' => 'No se pudo preparar la consulta.'
        ];
    }


    $stmt->bind_param(
        "sssssssiss",
        $nombre,
        $descripcion,
        $categoria,
        $dia,
        $hora_inicio,
        $hora_fin,
        $lugar,
        $cupos,
        $id_taller,
        $nombre_encargado
    );


    if ($stmt->execute()) {

        $stmt->close();

        return [
            'success' => true,
            'message' => 'Taller actualizado correctamente.'
        ];
    }


    $stmt->close();


    return [
        'success' => false,
        'message' => 'No se pudo actualizar el taller.'
    ];
}


// =========================================
// CAMBIAR ESTADO
// =========================================

function cambiar_estado_taller(
    $conexion,
    $id_taller,
    $nombre_encargado,
    $estado
) {

    $sql = "UPDATE talleres

            SET estado = ?

            WHERE id_taller = ?
            AND encargado = ?";


    $stmt = mysqli_prepare(
        $conexion,
        $sql
    );


    if (!$stmt) {

        return [
            'success' => false,
            'message' => 'No se pudo preparar la consulta.'
        ];
    }


    $stmt->bind_param(
        "sis",
        $estado,
        $id_taller,
        $nombre_encargado
    );


    if ($stmt->execute()) {

        $stmt->close();

        return [
            'success' => true,
            'message' => 'Estado actualizado correctamente.'
        ];
    }


    $stmt->close();


    return [
        'success' => false,
        'message' => 'No se pudo cambiar el estado.'
    ];
}


// =========================================
// ELIMINAR TALLER
// =========================================

function eliminar_taller(
    $conexion,
    $id_taller,
    $nombre_encargado
) {

    $sql = "DELETE FROM talleres

            WHERE id_taller = ?
            AND encargado = ?";


    $stmt = mysqli_prepare(
        $conexion,
        $sql
    );


    if (!$stmt) {

        return [
            'success' => false,
            'message' => 'No se pudo preparar la consulta.'
        ];
    }


    $stmt->bind_param(
        "is",
        $id_taller,
        $nombre_encargado
    );


    if ($stmt->execute()) {

        $stmt->close();

        return [
            'success' => true,
            'message' => 'Taller eliminado correctamente.'
        ];
    }


    $stmt->close();


    return [
        'success' => false,
        'message' => 'No se pudo eliminar el taller.'
    ];
}


// =========================================
// PROCESAR PETICIONES AJAX
// =========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    header(
        'Content-Type: application/json; charset=utf-8'
    );


    session_start();


    // =========================================
    // SEGURIDAD
    // =========================================

    if (
        !isset($_SESSION['usuario']) ||
        !isset($_SESSION['rol']) ||
        $_SESSION['rol'] !== 'Encargado'
    ) {

        echo json_encode([
            'success' => false,
            'message' => 'No tienes permisos para realizar esta acción.'
        ]);

        exit;
    }


    $accion = $_POST['accion'] ?? '';

    $id_taller = intval(
        $_POST['id_taller'] ?? 0
    );

    $nombre_encargado = $_SESSION['nombre'];


    if ($id_taller <= 0) {

        echo json_encode([
            'success' => false,
            'message' => 'Taller no válido.'
        ]);

        exit;
    }


    // =========================================
    // VERIFICAR PROPIEDAD
    // =========================================

    $taller = obtener_taller_encargado(
        $conexion,
        $id_taller,
        $nombre_encargado
    );


    if (!$taller) {

        echo json_encode([
            'success' => false,
            'message' => 'No tienes permiso para modificar este taller.'
        ]);

        exit;
    }


    // =========================================
    // EDITAR
    // =========================================

    if ($accion === 'editar') {

        $nombre = trim(
            $_POST['nombre'] ?? ''
        );

        $descripcion = trim(
            $_POST['descripcion'] ?? ''
        );

        $categoria = trim(
            $_POST['categoria'] ?? ''
        );

        $dia = trim(
            $_POST['dia'] ?? ''
        );

        $hora_inicio = trim(
            $_POST['hora_inicio'] ?? ''
        );

        $hora_fin = trim(
            $_POST['hora_fin'] ?? ''
        );

        $lugar = trim(
            $_POST['lugar'] ?? ''
        );

        $cupos = intval(
            $_POST['cupos'] ?? 0
        );


        if (
            empty($nombre) ||
            empty($categoria) ||
            empty($dia) ||
            empty($hora_inicio) ||
            empty($hora_fin) ||
            empty($lugar) ||
            $cupos <= 0
        ) {

            echo json_encode([
                'success' => false,
                'message' => 'Completa todos los campos obligatorios.'
            ]);

            exit;
        }


        $respuesta = editar_taller(
            $conexion,
            $id_taller,
            $nombre_encargado,
            $nombre,
            $descripcion,
            $categoria,
            $dia,
            $hora_inicio,
            $hora_fin,
            $lugar,
            $cupos
        );


        echo json_encode($respuesta);

        exit;
    }


    // =========================================
    // CAMBIAR ESTADO
    // =========================================

    if ($accion === 'estado') {

        $estado = $_POST['estado'] ?? '';


        $estados_validos = [
            'Disponible',
            'Suspendido',
            'Finalizado'
        ];


        if (
            !in_array(
                $estado,
                $estados_validos,
                true
            )
        ) {

            echo json_encode([
                'success' => false,
                'message' => 'Estado no válido.'
            ]);

            exit;
        }


        $respuesta = cambiar_estado_taller(
            $conexion,
            $id_taller,
            $nombre_encargado,
            $estado
        );


        echo json_encode($respuesta);

        exit;
    }


    // =========================================
    // ELIMINAR
    // =========================================

    if ($accion === 'eliminar') {

        $respuesta = eliminar_taller(
            $conexion,
            $id_taller,
            $nombre_encargado
        );


        echo json_encode($respuesta);

        exit;
    }


    echo json_encode([
        'success' => false,
        'message' => 'Acción no válida.'
    ]);

    exit;
}

?>