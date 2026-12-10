
<?php

session_start();

include 'encargado_be/encargado_be.php';

// =========================================
// VERIFICAR SESIÓN
// =========================================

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

// =========================================
// VERIFICAR ROL
// =========================================

if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'Encargado') {

    echo '
        <script>
            alert("No tienes permisos para acceder a esta sección");
            window.location = "../index.php";
        </script>
    ';

    die();
}

// =========================================
// DATOS DEL ENCARGADO
// =========================================

$nombre_encargado = $_SESSION['nombre'];

// =========================================
// OBTENER TALLERES DEL ENCARGADO
// =========================================

$talleres = obtener_talleres_encargado(
    $conexion,
    $nombre_encargado
);

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Panel del Encargado</title>

    <link
        rel="stylesheet"
        href="css/encargado.css"
    >

</head>

<body>

<!-- =========================================
     HEADER
     ========================================= -->

<header class="encabezado">

    <div class="titulo">

        <span class="icono">
            🧑‍💼
        </span>

        <div>

            <h1>
                Panel del Encargado
            </h1>

            <p>
                Gestión de tus talleres
            </p>

        </div>

    </div>


    <!-- USUARIO A LA DERECHA -->

    <div class="usuario-header">

        <span class="nombre-usuario">
            👤 <?= htmlspecialchars($nombre_encargado) ?>
        </span>

        <span class="rol-usuario">
            🧑‍💼 Encargado
        </span>

        <a
            href="../php/cerrar_sesion.php"
            class="btn-salir"
        >
            🚪 Cerrar sesión
        </a>

    </div>

</header>


<!-- =========================================
     CONTENIDO PRINCIPAL
     ========================================= -->

<main class="contenedor">


    <!-- =========================================
         BIENVENIDA
         ========================================= -->

    <section class="bienvenida">

        <h2>
            ¡Bienvenido, <?= htmlspecialchars($nombre_encargado) ?>! 👋
        </h2>

        <p>
            Desde aquí puedes administrar los talleres que tienes asignados.
        </p>

    </section>


    <!-- =========================================
         ESTADÍSTICAS
         ========================================= -->

    <section class="estadisticas">

        <div class="tarjeta">

            <div class="tarjeta-icono">
                📚
            </div>

            <div>

                <span class="tarjeta-titulo">
                    Mis talleres
                </span>

                <strong>
                    <?= count($talleres) ?>
                </strong>

            </div>

        </div>


        <div class="tarjeta">

            <div class="tarjeta-icono">
                👥
            </div>

            <div>

                <span class="tarjeta-titulo">
                    Participantes
                </span>

                <strong>
                    0
                </strong>

            </div>

        </div>


        <div class="tarjeta">

            <div class="tarjeta-icono">
                ✅
            </div>

            <div>

                <span class="tarjeta-titulo">
                    Asistencia
                </span>

                <strong>
                    0%
                </strong>

            </div>

        </div>

    </section>


    <!-- =========================================
         MIS TALLERES
         ========================================= -->

    <section class="seccion-talleres">


        <!-- ENCABEZADO DE LA SECCIÓN -->

        <div class="seccion-header">

            <div>

                <h2>
                    📚 Mis talleres
                </h2>

                <p>
                    Estos son los talleres que tienes asignados.
                </p>

            </div>


            <!-- BOTÓN CREAR TALLER -->

            <button
                type="button"
                class="btn-crear"
                onclick="abrirModalTaller()"
            >
                ➕ Crear mi taller
            </button>

        </div>


        <!-- =========================================
             TALLERES
             ========================================= -->

        <?php if (count($talleres) > 0): ?>

            <div class="grid-talleres">

                <?php foreach ($talleres as $taller): ?>

                    <article class="tarjeta-taller">


                        <!-- PARTE SUPERIOR -->

                        <div class="taller-superior">

                            <span class="categoria">

                                <?= htmlspecialchars(
                                    $taller['categoria']
                                ) ?>

                            </span>


                            <span
                                class="estado <?= strtolower(
                                    $taller['estado']
                                ) ?>"
                            >

                                <?= htmlspecialchars(
                                    $taller['estado']
                                ) ?>

                            </span>

                        </div>


                        <!-- NOMBRE -->

                        <h3>

                            <?= htmlspecialchars(
                                $taller['nombre']
                            ) ?>

                        </h3>


                        <!-- DESCRIPCIÓN -->

                        <p class="descripcion">

                            <?= htmlspecialchars(
                                $taller['descripcion']
                                ?: 'Sin descripción'
                            ) ?>

                        </p>


                        <!-- DATOS -->

                        <div class="datos-taller">


                            <div>

                                📅

                                <span>

                                    <?= htmlspecialchars(
                                        $taller['dia']
                                    ) ?>

                                </span>

                            </div>


                            <div>

                                🕐

                                <span>

                                    <?= date(
                                        'H:i',
                                        strtotime(
                                            $taller['hora_inicio']
                                        )
                                    ) ?>

                                    -

                                    <?= date(
                                        'H:i',
                                        strtotime(
                                            $taller['hora_fin']
                                        )
                                    ) ?>

                                </span>

                            </div>


                            <div>

                                📍

                                <span>

                                    <?= htmlspecialchars(
                                        $taller['lugar']
                                    ) ?>

                                </span>

                            </div>


                            <div>

                                👥

                                <span>

                                    <?= htmlspecialchars(
                                        $taller['cupos']
                                    ) ?>

                                    cupos

                                </span>

                            </div>


                        </div>


                        <!-- =========================================
                             ACCIONES
                             ========================================= -->

                        <div class="acciones-taller">


                            <button
                                type="button"
                                class="btn-gestionar"
                                onclick="window.location.href='taller.php?id=<?= $taller['id_taller'] ?>'"
                            >

                                ⚙️ Gestionar taller

                            </button>


                            <button
                                type="button"
                                class="btn-asistencia"
                                onclick="window.location.href='asistencia.php?id=<?= $taller['id_taller'] ?>'"
                            >

                                ✅ Asistencia

                            </button>


                        </div>


                    </article>

                <?php endforeach; ?>

            </div>


        <?php else: ?>


            <!-- =========================================
                 SIN TALLERES
                 ========================================= -->

            <div class="sin-talleres">

                <div class="sin-icono">
                    📭
                </div>

                <h3>
                    No tienes talleres asignados
                </h3>

                <p>
                    Actualmente no tienes ningún taller asociado
                    a tu cuenta.
                </p>

                <button
                    type="button"
                    class="btn-crear btn-crear-vacio"
                    onclick="abrirModalTaller()"
                >
                    ➕ Crear mi primer taller
                </button>

            </div>


        <?php endif; ?>


    </section>


</main>


<!-- =========================================
     MODAL CREAR TALLER
     ========================================= -->

<div
    id="modalTaller"
    class="modal-taller"
>

    <div class="modal-contenido">


        <!-- CABECERA MODAL -->

        <div class="modal-header">

            <div>

                <h2>
                    ➕ Crear mi taller
                </h2>

                <p>
                    Completa la información del nuevo taller
                </p>

            </div>


            <button
                type="button"
                class="btn-cerrar"
                onclick="cerrarModalTaller()"
            >

                &times;

            </button>

        </div>


        <!-- FORMULARIO -->

        <form id="formCrearTaller">

            <div class="form-grid">


                <!-- NOMBRE -->

                <div class="campo campo-completo">

                    <label>
                        Nombre del taller
                    </label>

                    <input
                        type="text"
                        name="nombre"
                        placeholder="Ej: Taller de Fútbol"
                        required
                    >

                </div>


                <!-- DESCRIPCIÓN -->

                <div class="campo campo-completo">

                    <label>
                        Descripción
                    </label>

                    <textarea
                        name="descripcion"
                        rows="4"
                        placeholder="Describe brevemente el taller..."
                    ></textarea>

                </div>


                <!-- CATEGORÍA -->

                <div class="campo">

                    <label>
                        Categoría
                    </label>

                    <select
                        name="categoria"
                        required
                    >

                        <option value="">
                            Seleccionar categoría
                        </option>

                        <option value="Educativo">
                            📚 Educativo
                        </option>

                        <option value="Cultural">
                            🎨 Cultural
                        </option>

                        <option value="Recreativo">
                            ⚽ Recreativo
                        </option>

                        <option value="Deportivo">
                            🏃 Deportivo
                        </option>

                    </select>

                </div>


                <!-- DÍA -->

                <div class="campo">

                    <label>
                        Día
                    </label>

                    <select
                        name="dia"
                        required
                    >

                        <option value="">
                            Seleccionar día
                        </option>

                        <option value="Lunes">
                            Lunes
                        </option>

                        <option value="Martes">
                            Martes
                        </option>

                        <option value="Miércoles">
                            Miércoles
                        </option>

                        <option value="Jueves">
                            Jueves
                        </option>

                        <option value="Viernes">
                            Viernes
                        </option>

                        <option value="Sábado">
                            Sábado
                        </option>

                        <option value="Domingo">
                            Domingo
                        </option>

                    </select>

                </div>


                <!-- HORA INICIO -->

                <div class="campo">

                    <label>
                        Hora de inicio
                    </label>

                    <input
                        type="time"
                        name="hora_inicio"
                        required
                    >

                </div>


                <!-- HORA TÉRMINO -->

                <div class="campo">

                    <label>
                        Hora de término
                    </label>

                    <input
                        type="time"
                        name="hora_fin"
                        required
                    >

                </div>


                <!-- LUGAR -->

                <div class="campo">

                    <label>
                        Lugar
                    </label>

                    <input
                        type="text"
                        name="lugar"
                        placeholder="Ej: Gimnasio municipal"
                        required
                    >

                </div>


                <!-- CUPOS -->

                <div class="campo">

                    <label>
                        Cupos disponibles
                    </label>

                    <input
                        type="number"
                        name="cupos"
                        min="1"
                        placeholder="Ej: 20"
                        required
                    >

                </div>


            </div>


            <!-- BOTONES -->

            <div class="modal-acciones">

                <button
                    type="button"
                    class="btn-cancelar"
                    onclick="cerrarModalTaller()"
                >

                    Cancelar

                </button>


                <button
                    type="submit"
                    class="btn-guardar"
                >

                    💾 Crear taller

                </button>

            </div>


        </form>

    </div>

</div>


<!-- =========================================
     JAVASCRIPT
     ========================================= -->

<script src="js/asistencias.js"></script>

</body>

</html>

