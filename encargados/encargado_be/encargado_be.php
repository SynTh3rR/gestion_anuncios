<?php

include __DIR__ . '/../../php/conexion_be.php';


/* =========================================
   OBTENER TALLERES DEL ENCARGADO
   ========================================= */

function obtener_talleres_encargado($conexion, $nombre_encargado)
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
            WHERE encargado = ?
            ORDER BY id_taller DESC";

    $stmt = mysqli_prepare($conexion, $sql);

    if (!$stmt) {
        return [];
    }

    $stmt->bind_param("s", $nombre_encargado);
    $stmt->execute();

    $resultado = $stmt->get_result();

    $talleres = [];

    while ($fila = $resultado->fetch_assoc()) {
        $talleres[] = $fila;
    }

    $stmt->close();

    return $talleres;
}


/* =========================================
   CREAR TALLER
   ========================================= */

function crear_taller_encargado(
    $conexion,
    $nombre,
    $descripcion,
    $categoria,
    $dia,
    $hora_inicio,
    $hora_fin,
    $lugar,
    $cupos,
    $estado,
    $encargado
) {

    $sql = "INSERT INTO talleres
            (
                nombre,
                descripcion,
                categoria,
                encargado,
                dia,
                hora_inicio,
                hora_fin,
                lugar,
                cupos,
                estado
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conexion, $sql);

    if (!$stmt) {
        return [
            "success" => false,
            "message" => "No se pudo preparar la consulta."
        ];
    }

    /*
     * 8 strings + 1 entero + 1 string
     */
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

    if ($stmt->execute()) {

        $stmt->close();

        return [
            "success" => true,
            "message" => "Taller creado correctamente."
        ];
    }

    $stmt->close();

    return [
        "success" => false,
        "message" => "No se pudo crear el taller."
    ];
}


/* =========================================
   PROCESAR CREACIÓN
   ========================================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    header('Content-Type: application/json; charset=utf-8');

    /*
     * Verificar sesión
     */
    session_start();

    if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'Encargado') {

        echo json_encode([
            "success" => false,
            "message" => "No tienes permisos para realizar esta acción."
        ]);

        exit;
    }


    $accion = $_POST['accion'] ?? '';


    if ($accion === 'crear') {

        $nombre = trim($_POST['nombre'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $categoria = trim($_POST['categoria'] ?? '');
        $dia = trim($_POST['dia'] ?? '');
        $hora_inicio = trim($_POST['hora_inicio'] ?? '');
        $hora_fin = trim($_POST['hora_fin'] ?? '');
        $lugar = trim($_POST['lugar'] ?? '');
        $cupos = intval($_POST['cupos'] ?? 0);

        /*
         * El encargado se obtiene SIEMPRE desde la sesión.
         * No se recibe desde el formulario.
         */
        $encargado = $_SESSION['nombre'];

        /*
         * Estado inicial
         */
        $estado = 'Disponible';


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
                "success" => false,
                "message" => "Completa todos los campos obligatorios."
            ]);

            exit;
        }


        $resultado = crear_taller_encargado(
            $conexion,
            $nombre,
            $descripcion,
            $categoria,
            $dia,
            $hora_inicio,
            $hora_fin,
            $lugar,
            $cupos,
            $estado,
            $encargado
        );


        echo json_encode($resultado);

        exit;
    }


    echo json_encode([
        "success" => false,
        "message" => "Acción no válida."
    ]);

    exit;
}

?>
