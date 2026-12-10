<?php

session_start();

include '../php/conexion_be.php';
include 'admin_be/usuarios_admin_be.php';


// Verificar sesión
if (!isset($_SESSION['usuario'])) {

    echo '
        <script>
            alert("Por favor debes iniciar sesión");
            window.location = "../index.php";
        </script>
    ';

    session_destroy();
    die();
}


$usuarios = obtener_todos_los_usuarios($conexion);

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Administración de Usuarios</title>

    <link rel="stylesheet"
          href="css/usuarios_admin.css?v=<?php echo time(); ?>">

</head>


<body>


<!-- =====================================================
     CONTENEDOR PRINCIPAL
====================================================== -->

<div class="admin-container">


    <!-- =================================================
         ENCABEZADO
    ================================================== -->

    <header class="admin-header">

        <div>

            <span class="admin-label">
                PANEL DE ADMINISTRACIÓN
            </span>

            <h1>
                👥 Gestión de Usuarios
            </h1>

            <p>
                Administra los usuarios registrados en el sistema.
            </p>

        </div>


        <div class="header-actions">

            <button
                type="button"
                class="btn-volver"
                onclick="window.location.href='index.php';">

                ← Volver al inicio

            </button>


            <button
                type="button"
                class="btn-nuevo"
                onclick="abrirCrearUsuarioUX();">

                ➕ Nuevo Usuario

            </button>


            <button
                type="button"
                class="btn-imprimir"
                onclick="window.print();">

                🖨️ Imprimir

            </button>

        </div>

    </header>



    <!-- =================================================
         BUSCADOR
    ================================================== -->

    <section class="search-box">

        <input
            type="text"
            id="searchUsuarios"
            placeholder="🔍 Buscar por nombre, RUT, correo, teléfono o rol..."
            onkeyup="filtrarUsuariosUX();">

    </section>



    <!-- =================================================
         TABLA
    ================================================== -->

    <section class="table-card">

        <div class="table-responsive">

            <table id="tablaUsuarios">

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>Nombre completo</th>

                        <th>Correo</th>

                        <th>RUT</th>

                        <th>Teléfono</th>

                        <th>Rol</th>

                        <th>Acciones</th>

                    </tr>

                </thead>


                <tbody>

                <?php if (empty($usuarios)): ?>

                    <tr>

                        <td colspan="7" class="sin-usuarios">

                            No hay usuarios registrados.

                        </td>

                    </tr>

                <?php else: ?>

                    <?php foreach ($usuarios as $usuario): ?>

                        <tr>

                            <td>
                                #<?= htmlspecialchars($usuario['id_usuario']) ?>
                            </td>


                            <td>

                                <strong>
                                    <?= htmlspecialchars($usuario['nombre_completo']) ?>
                                </strong>

                            </td>


                            <td>

                                <?= htmlspecialchars($usuario['correo']) ?>

                            </td>


                            <td>

                                <?= htmlspecialchars($usuario['rut']) ?>

                            </td>


                            <td>

                                <?= htmlspecialchars($usuario['telefono']) ?>

                            </td>


<td>
    <?php
    $rol = strtolower(trim($usuario['rol'] ?? ''));

    if ($rol === 'administrador') {
    ?>
        <span class="rol admin">🛡️ Administrador</span>
    <?php
    } elseif ($rol === 'encargado') {
    ?>
        <span class="rol encargado">🧑‍💼 Encargado</span>
    <?php
    } else {
    ?>
        <span class="rol usuario">👤 Usuario</span>
    <?php
    }
    ?>
</td>


                            <td>

                                <div class="acciones">

                                    <button
                                        type="button"
                                        class="btn-editar"
                                        onclick='editarUsuarioUX(
                                            <?= json_encode(
                                                $usuario,
                                                JSON_HEX_TAG |
                                                JSON_HEX_APOS |
                                                JSON_HEX_QUOT |
                                                JSON_HEX_AMP
                                            ) ?>
                                        );'>

                                        ✏️ Editar

                                    </button>


                                    <button
                                        type="button"
                                        class="btn-eliminar"
                                        onclick="eliminarUsuarioUX(
                                            <?= $usuario['id_usuario'] ?>
                                        );">

                                        🗑️ Eliminar

                                    </button>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>


</div>



<!-- =====================================================
     MODAL USUARIO
====================================================== -->

<div id="modalUsuarioUX" class="modal-overlay">


    <div class="modal-card">


        <div class="modal-header">

            <div>

                <span class="modal-label">
                    ADMINISTRACIÓN
                </span>

                <h2 id="modalUsuarioTitulo">
                    ➕ Crear Usuario
                </h2>

            </div>


            <button
                type="button"
                class="btn-cerrar-modal"
                onclick="cerrarModalUsuarioUX(); return false;">

                &times;

            </button>

        </div>



        <!-- FORMULARIO -->

        <form
            id="formUsuarioUX"
            onsubmit="guardarUsuarioUX(event);">


            <input
                type="hidden"
                name="id_usuario"
                id="ux_usuario_id">


            <div class="form-grid">


                <!-- Nombre -->

                <div class="form-group full">

                    <label for="ux_nombre_completo">
                        Nombre completo
                    </label>

                    <input
                        type="text"
                        name="nombre_completo"
                        id="ux_nombre_completo"
                        maxlength="100"
                        required>

                </div>


                <!-- Correo -->

                <div class="form-group">

                    <label for="ux_correo">
                        Correo
                    </label>

                    <input
                        type="email"
                        name="correo"
                        id="ux_correo"
                        maxlength="100"
                        required>

                </div>


                <!-- RUT -->

                <div class="form-group">

                    <label for="ux_rut">
                        RUT
                    </label>

                    <input
                        type="text"
                        name="rut"
                        id="ux_rut"
                        maxlength="12"
                        placeholder="12.345.678-9"
                        required>

                </div>


                <!-- Teléfono -->

                <div class="form-group">

                    <label for="ux_telefono">
                        Teléfono
                    </label>

                    <input
                        type="number"
                        name="telefono"
                        id="ux_telefono"
                        min="1"
                        required>

                </div>


                <!-- Rol -->

                <div class="form-group">

                    <label for="ux_rol">
                        Rol
                    </label>
<select
    name="rol"
    id="ux_rol"
    required>

    <option value="Usuario">
        👤 Usuario
    </option>

    <option value="Encargado">
        🧑‍💼 Encargado
    </option>

    <option value="Administrador">
        🛡️ Administrador
    </option>

</select>

                </div>


                <!-- Contraseña -->

                <div class="form-group full">

                    <label for="ux_clave">
                        Contraseña
                    </label>

                    <input
                        type="password"
                        name="clave"
                        id="ux_clave"
                        minlength="6"
                        placeholder="Contraseña">

                    <small id="ayudaClave">
                        En edición, déjalo vacío para conservar la contraseña actual.
                    </small>

                </div>


            </div>



            <!-- BOTONES -->

            <div class="modal-actions">

                <button
                    type="button"
                    class="btn-cancelar"
                    onclick="cerrarModalUsuarioUX(); return false;">

                    Cancelar

                </button>


                <button
                    type="submit"
                    class="btn-guardar">

                    💾 Guardar Usuario

                </button>

            </div>


        </form>

    </div>

</div>



<script src="js/usuarios_ux.js?v=<?php echo time(); ?>"></script>

</body>

</html>