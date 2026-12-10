
<?php

// =====================================================
// OBTENER TODOS LOS TALLERES
// =====================================================

function obtener_todos_los_talleres($conexion)
{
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
            ORDER BY id_taller DESC";

    return mysqli_query($conexion, $sql);
}


// =====================================================
// OBTENER UN TALLER POR ID
// =====================================================

function obtener_taller_por_id($conexion, $id_taller)
{
    $sql = "SELECT *
            FROM talleres
            WHERE id_taller = ?";

    $stmt = mysqli_prepare($conexion, $sql);

    if (!$stmt) {
        return null;
    }

    mysqli_stmt_bind_param($stmt, "i", $id_taller);
    mysqli_stmt_execute($stmt);

    $resultado = mysqli_stmt_get_result($stmt);

    return mysqli_fetch_assoc($resultado);
}


// =====================================================
// CREAR TALLER
// =====================================================

function crear_taller(
    $conexion,
    $nombre,
    $descripcion,
    $categoria,
    $encargado,
    $dia,
    $hora_inicio,
    $hora_fin,
    $lugar,
    $cupos,
    $estado
) {
    $sql = "INSERT INTO talleres
            (nombre, descripcion, categoria, encargado, dia, hora_inicio, hora_fin, lugar, cupos, estado)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conexion, $sql);

    if (!$stmt) {
        return false;
    }

    $stmt->bind_param(
        "ssssssssis",
        $nombre,
        $descripcion,
        $categoria,
        $encargado,
        $dia,
        $hora_inicio,
        $hora_fin,
        $lugar,
        $cupos,
        $estado
    );

    return $stmt->execute();
}


// =====================================================
// EDITAR TALLER
// =====================================================

function editar_taller(
    $conexion,
    $id_taller,
    $nombre,
    $descripcion,
    $categoria,
    $encargado,
    $dia,
    $hora_inicio,
    $hora_fin,
    $lugar,
    $cupos,
    $estado
) {

    $sql = "UPDATE talleres
            SET
                nombre = ?,
                descripcion = ?,
                categoria = ?,
                encargado = ?,
                dia = ?,
                hora_inicio = ?,
                hora_fin = ?,
                lugar = ?,
                cupos = ?,
                estado = ?
            WHERE id_taller = ?";

    $stmt = mysqli_prepare($conexion, $sql);

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param(
        $stmt,
        "ssssssssisi",
        $nombre,
        $descripcion,
        $categoria,
        $encargado,
        $dia,
        $hora_inicio,
        $hora_fin,
        $lugar,
        $cupos,
        $estado,
        $id_taller
    );

    return mysqli_stmt_execute($stmt);
}


// =====================================================
// ELIMINAR TALLER
// =====================================================

function eliminar_taller($conexion, $id_taller)
{
    $sql = "DELETE FROM talleres
            WHERE id_taller = ?";

    $stmt = mysqli_prepare($conexion, $sql);

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "i", $id_taller);

    return mysqli_stmt_execute($stmt);
}


// =====================================================
// PROCESAR PETICIONES POST
// =====================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Necesitamos la conexión solamente cuando
    // este archivo recibe una petición POST.
    include '../../php/conexion_be.php';

    header('Content-Type: application/json; charset=utf-8');

    $accion = $_POST['accion'] ?? '';

    // =================================================
    // CREAR / EDITAR
    // =================================================

    if ($accion === 'crear' || $accion === 'editar') {

        $id_taller = intval($_POST['id_taller'] ?? 0);

        $nombre = trim($_POST['nombre'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $categoria = trim($_POST['categoria'] ?? '');
        $encargado = trim($_POST['encargado'] ?? '');
        $dia = trim($_POST['dia'] ?? '');
        $hora_inicio = $_POST['hora_inicio'] ?? '';
        $hora_fin = $_POST['hora_fin'] ?? '';
        $lugar = trim($_POST['lugar'] ?? '');
        $cupos = intval($_POST['cupos'] ?? 0);
        $estado = trim($_POST['estado'] ?? 'disponible');


        // =============================================
        // VALIDAR CAMPOS
        // =============================================

        if (
            $nombre === '' ||
            $descripcion === '' ||
            $categoria === '' ||
            $encargado === '' ||
            $dia === '' ||
            $hora_inicio === '' ||
            $hora_fin === '' ||
            $lugar === '' ||
            $cupos < 1 ||
            $estado === ''
        ) {

            echo json_encode([
                'success' => false,
                'message' => 'Todos los campos son obligatorios.'
            ]);

            exit();
        }


        // =============================================
        // VALIDAR HORARIO
        // =============================================

        if ($hora_fin <= $hora_inicio) {

            echo json_encode([
                'success' => false,
                'message' => 'La hora de término debe ser posterior a la hora de inicio.'
            ]);

            exit();
        }


        // =============================================
        // CREAR
        // =============================================

        if ($accion === 'crear') {

            $resultado = crear_taller(
                $conexion,
                $nombre,
                $descripcion,
                $categoria,
                $encargado,
                $dia,
                $hora_inicio,
                $hora_fin,
                $lugar,
                $cupos,
                $estado
            );

            if ($resultado) {

                echo json_encode([
                    'success' => true,
                    'message' => 'Taller creado correctamente.'
                ]);

            } else {

                echo json_encode([
                    'success' => false,
                    'message' => 'No se pudo crear el taller: ' . mysqli_error($conexion)
                ]);
            }

            exit();
        }


        // =============================================
        // EDITAR
        // =============================================

        if ($accion === 'editar') {

            if ($id_taller <= 0) {

                echo json_encode([
                    'success' => false,
                    'message' => 'ID del taller inválido.'
                ]);

                exit();
            }


            $resultado = editar_taller(
                $conexion,
                $id_taller,
                $nombre,
                $descripcion,
                $categoria,
                $encargado,
                $dia,
                $hora_inicio,
                $hora_fin,
                $lugar,
                $cupos,
                $estado
            );


            if ($resultado) {

                echo json_encode([
                    'success' => true,
                    'message' => 'Taller actualizado correctamente.'
                ]);

            } else {

                echo json_encode([
                    'success' => false,
                    'message' => 'No se pudo actualizar el taller: ' . mysqli_error($conexion)
                ]);
            }

            exit();
        }
    }


    // =================================================
    // ELIMINAR
    // =================================================

    if ($accion === 'eliminar') {

        $id_taller = intval($_POST['id_taller'] ?? 0);


        if ($id_taller <= 0) {

            echo json_encode([
                'success' => false,
                'message' => 'ID del taller inválido.'
            ]);

            exit();
        }


        $resultado = eliminar_taller(
            $conexion,
            $id_taller
        );


        if ($resultado) {

            echo json_encode([
                'success' => true,
                'message' => 'Taller eliminado correctamente.'
            ]);

        } else {

            echo json_encode([
                'success' => false,
                'message' => 'No se pudo eliminar el taller: ' . mysqli_error($conexion)
            ]);
        }

        exit();
    }


    // =================================================
    // ACCIÓN DESCONOCIDA
    // =================================================

 echo json_encode([
    "success" => true,
    "message" => "Taller actualizado correctamente."
]);
exit;
}

?>
