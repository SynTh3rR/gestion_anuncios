<?php

// =====================================================
// CONEXIÓN
// =====================================================

include __DIR__ . '/../../php/conexion_be.php';

// =====================================================
// OBTENER TODOS LOS USUARIOS
// =====================================================

function obtener_todos_los_usuarios($conexion)
{
    $sql = "SELECT 
                id_usuario,
                nombre_completo,
                correo,
                rut,
                telefono,
                rol
            FROM usuarios
            ORDER BY id_usuario DESC";

    $resultado = mysqli_query($conexion, $sql);

    if (!$resultado) {
        return [];
    }

    $usuarios = [];

    while ($fila = mysqli_fetch_assoc($resultado)) {
        $usuarios[] = $fila;
    }

    return $usuarios;
}


// =====================================================
// OBTENER USUARIO POR ID
// =====================================================

function obtener_usuario_por_id($conexion, $id_usuario)
{
    $sql = "SELECT 
                id_usuario,
                nombre_completo,
                correo,
                rut,
                telefono,
                rol
            FROM usuarios
            WHERE id_usuario = ?";

    $stmt = mysqli_prepare($conexion, $sql);

    if (!$stmt) {
        return null;
    }

    $stmt->bind_param("i", $id_usuario);
    $stmt->execute();

    $resultado = $stmt->get_result();

    return $resultado->fetch_assoc();
}


// =====================================================
// CREAR USUARIO
// =====================================================

function crear_usuario(
    $conexion,
    $nombre_completo,
    $correo,
    $rut,
    $telefono,
    $clave,
    $rol
) {
    // Verificar correo
    $sql = "SELECT id_usuario FROM usuarios WHERE correo = ?";

    $stmt = mysqli_prepare($conexion, $sql);
    $stmt->bind_param("s", $correo);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        return [
            "success" => false,
            "message" => "El correo ya está registrado."
        ];
    }


    // Verificar RUT
    $sql = "SELECT id_usuario FROM usuarios WHERE rut = ?";

    $stmt = mysqli_prepare($conexion, $sql);
    $stmt->bind_param("s", $rut);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        return [
            "success" => false,
            "message" => "El RUT ya está registrado."
        ];
    }


    // Verificar teléfono
    $sql = "SELECT id_usuario FROM usuarios WHERE telefono = ?";

    $stmt = mysqli_prepare($conexion, $sql);
    $stmt->bind_param("i", $telefono);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        return [
            "success" => false,
            "message" => "El teléfono ya está registrado."
        ];
    }


    // Encriptar contraseña
    $clave = hash('sha512', $clave);


    // Insertar
    $sql = "INSERT INTO usuarios
            (nombre_completo, correo, rut, telefono, clave, rol)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conexion, $sql);

    if (!$stmt) {
        return [
            "success" => false,
            "message" => "No se pudo preparar la consulta."
        ];
    }

    $stmt->bind_param(
        "sssiss",
        $nombre_completo,
        $correo,
        $rut,
        $telefono,
        $clave,
        $rol
    );

    if ($stmt->execute()) {
        return [
            "success" => true,
            "message" => "Usuario creado correctamente."
        ];
    }

    return [
        "success" => false,
        "message" => "No se pudo crear el usuario."
    ];
}


// =====================================================
// EDITAR USUARIO
// =====================================================

function editar_usuario(
    $conexion,
    $id_usuario,
    $nombre_completo,
    $correo,
    $rut,
    $telefono,
    $clave,
    $rol
) {

    // Verificar correo de otro usuario
    $sql = "SELECT id_usuario
            FROM usuarios
            WHERE correo = ?
            AND id_usuario != ?";

    $stmt = mysqli_prepare($conexion, $sql);
    $stmt->bind_param("si", $correo, $id_usuario);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        return [
            "success" => false,
            "message" => "El correo ya está utilizado por otro usuario."
        ];
    }


    // Verificar RUT
    $sql = "SELECT id_usuario
            FROM usuarios
            WHERE rut = ?
            AND id_usuario != ?";

    $stmt = mysqli_prepare($conexion, $sql);
    $stmt->bind_param("si", $rut, $id_usuario);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        return [
            "success" => false,
            "message" => "El RUT ya está utilizado por otro usuario."
        ];
    }


    // Verificar teléfono
    $sql = "SELECT id_usuario
            FROM usuarios
            WHERE telefono = ?
            AND id_usuario != ?";

    $stmt = mysqli_prepare($conexion, $sql);
    $stmt->bind_param("ii", $telefono, $id_usuario);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        return [
            "success" => false,
            "message" => "El teléfono ya está utilizado por otro usuario."
        ];
    }


    // Si se ingresó una nueva contraseña
    if (!empty($clave)) {

        $clave = hash('sha512', $clave);

        $sql = "UPDATE usuarios SET
                    nombre_completo = ?,
                    correo = ?,
                    rut = ?,
                    telefono = ?,
                    clave = ?,
                    rol = ?
                WHERE id_usuario = ?";

        $stmt = mysqli_prepare($conexion, $sql);

        $stmt->bind_param(
            "sssissi",
            $nombre_completo,
            $correo,
            $rut,
            $telefono,
            $clave,
            $rol,
            $id_usuario
        );

    } else {

        $sql = "UPDATE usuarios SET
                    nombre_completo = ?,
                    correo = ?,
                    rut = ?,
                    telefono = ?,
                    rol = ?
                WHERE id_usuario = ?";

        $stmt = mysqli_prepare($conexion, $sql);

        $stmt->bind_param(
            "sssisi",
            $nombre_completo,
            $correo,
            $rut,
            $telefono,
            $rol,
            $id_usuario
        );
    }


    if ($stmt->execute()) {
        return [
            "success" => true,
            "message" => "Usuario actualizado correctamente."
        ];
    }

    return [
        "success" => false,
        "message" => "No se pudo actualizar el usuario."
    ];
}


// =====================================================
// ELIMINAR USUARIO
// =====================================================

function eliminar_usuario($conexion, $id_usuario)
{
    $sql = "DELETE FROM usuarios WHERE id_usuario = ?";

    $stmt = mysqli_prepare($conexion, $sql);

    if (!$stmt) {
        return [
            "success" => false,
            "message" => "No se pudo preparar la eliminación."
        ];
    }

    $stmt->bind_param("i", $id_usuario);

    if ($stmt->execute()) {
        return [
            "success" => true,
            "message" => "Usuario eliminado correctamente."
        ];
    }

    return [
        "success" => false,
        "message" => "No se pudo eliminar el usuario."
    ];
}


// =====================================================
// PROCESAR PETICIONES POST
// =====================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    header('Content-Type: application/json; charset=utf-8');

    $accion = $_POST['accion'] ?? '';


    // =================================================
    // CREAR
    // =================================================

    if ($accion === 'crear') {

        $nombre_completo = trim($_POST['nombre_completo'] ?? '');
        $correo = trim($_POST['correo'] ?? '');
        $rut = trim($_POST['rut'] ?? '');
        $telefono = intval($_POST['telefono'] ?? 0);
        $clave = $_POST['clave'] ?? '';
        $rol = trim($_POST['rol'] ?? 'Usuario');


        if (
            empty($nombre_completo) ||
            empty($correo) ||
            empty($rut) ||
            empty($telefono) ||
            empty($clave)
        ) {
            echo json_encode([
                "success" => false,
                "message" => "Completa todos los campos obligatorios."
            ]);
            exit;
        }


        $resultado = crear_usuario(
            $conexion,
            $nombre_completo,
            $correo,
            $rut,
            $telefono,
            $clave,
            $rol
        );

        echo json_encode($resultado);
        exit;
    }


    // =================================================
    // EDITAR
    // =================================================

    if ($accion === 'editar') {

        $id_usuario = intval($_POST['id_usuario'] ?? 0);

        $nombre_completo = trim($_POST['nombre_completo'] ?? '');
        $correo = trim($_POST['correo'] ?? '');
        $rut = trim($_POST['rut'] ?? '');
        $telefono = intval($_POST['telefono'] ?? 0);
        $clave = $_POST['clave'] ?? '';
        $rol = trim($_POST['rol'] ?? 'Usuario');


        if (
            $id_usuario <= 0 ||
            empty($nombre_completo) ||
            empty($correo) ||
            empty($rut) ||
            empty($telefono)
        ) {
            echo json_encode([
                "success" => false,
                "message" => "Los datos enviados no son válidos."
            ]);
            exit;
        }


        $resultado = editar_usuario(
            $conexion,
            $id_usuario,
            $nombre_completo,
            $correo,
            $rut,
            $telefono,
            $clave,
            $rol
        );

        echo json_encode($resultado);
        exit;
    }


    // =================================================
    // ELIMINAR
    // =================================================

    if ($accion === 'eliminar') {

        $id_usuario = intval($_POST['id_usuario'] ?? 0);

        if ($id_usuario <= 0) {
            echo json_encode([
                "success" => false,
                "message" => "ID de usuario inválido."
            ]);
            exit;
        }


        $resultado = eliminar_usuario(
            $conexion,
            $id_usuario
        );

        echo json_encode($resultado);
        exit;
    }


    // =================================================
    // ACCIÓN DESCONOCIDA
    // =================================================

    echo json_encode([
        "success" => false,
        "message" => "Acción no válida."
    ]);

    exit;
}