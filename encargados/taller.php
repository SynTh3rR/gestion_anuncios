<?php

session_start();

include 'encargado_be/taller_be.php';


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
// OBTENER ID
// =========================================

$id_taller = intval($_GET['id'] ?? 0);

if ($id_taller <= 0) {

    echo '
        <script>
            alert("Taller no válido");
            window.location = "encargado.php";
        </script>
    ';

    die();
}


// =========================================
// DATOS DEL ENCARGADO
// =========================================

$nombre_encargado = $_SESSION['nombre'];


// =========================================
// OBTENER TALLER
// =========================================

$taller = obtener_taller_encargado(
    $conexion,
    $id_taller,
    $nombre_encargado
);


// =========================================
// COMPROBAR QUE EL TALLER SEA SUYO
// =========================================

if (!$taller) {

    echo '
        <script>
            alert("No tienes permiso para acceder a este taller");
            window.location = "encargado.php";
        </script>
    ';

    die();
}

?>

<!DOCTYPE html>

<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Gestionar <?= htmlspecialchars($taller['nombre']) ?>
    </title>

    <link
        rel="stylesheet"
        href="css/taller.css"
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
                Gestión del Taller
            </h1>

            <p>
                Administra la información de tu taller
            </p>

        </div>

    </div>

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
     CONTENIDO
     ========================================= -->

<main class="contenedor">


    <a
        href="encargado.php"
        class="btn-volver"
    >
        ← Volver a mis talleres
    </a>


    <!-- =========================================
         INFORMACIÓN DEL TALLER
         ========================================= -->

    <section class="panel-taller">

        <div class="cabecera-taller">

            <div>

                <span class="categoria">
                    <?= htmlspecialchars($taller['categoria']) ?>
                </span>

                <h2>
                    <?= htmlspecialchars($taller['nombre']) ?>
                </h2>

                <p class="descripcion-principal">

                    <?= htmlspecialchars(
                        $taller['descripcion'] ?: 'Sin descripción'
                    ) ?>

                </p>

            </div>


            <span
                class="estado <?= strtolower($taller['estado']) ?>"
            >

                <?= htmlspecialchars($taller['estado']) ?>

            </span>

        </div>


        <!-- =========================================
             DATOS
             ========================================= -->

        <div class="datos-taller">


            <div class="dato">

                <div class="dato-icono">
                    📅
                </div>

                <div>

                    <span>
                        Día
                    </span>

                    <strong>
                        <?= htmlspecialchars($taller['dia']) ?>
                    </strong>

                </div>

            </div>


            <div class="dato">

                <div class="dato-icono">
                    🕐
                </div>

                <div>

                    <span>
                        Horario
                    </span>

                    <strong>

                        <?= date(
                            'H:i',
                            strtotime($taller['hora_inicio'])
                        ) ?>

                        -

                        <?= date(
                            'H:i',
                            strtotime($taller['hora_fin'])
                        ) ?>

                    </strong>

                </div>

            </div>


            <div class="dato">

                <div class="dato-icono">
                    📍
                </div>

                <div>

                    <span>
                        Lugar
                    </span>

                    <strong>
                        <?= htmlspecialchars($taller['lugar']) ?>
                    </strong>

                </div>

            </div>


            <div class="dato">

                <div class="dato-icono">
                    👥
                </div>

                <div>

                    <span>
                        Cupos
                    </span>

                    <strong>
                        <?= htmlspecialchars($taller['cupos']) ?>
                    </strong>

                </div>

            </div>


        </div>


        <!-- =========================================
             ACCIONES
             ========================================= -->

        <div class="acciones-taller">

            <button
                type="button"
                class="btn-editar"
                onclick="abrirModalEditar()"
            >
                ✏️ Editar taller
            </button>


            <button
                type="button"
                class="btn-estado"
                onclick="abrirModalEstado()"
            >
                🔄 Cambiar estado
            </button>


            <button
                type="button"
                class="btn-eliminar"
                onclick="eliminarTaller(<?= $taller['id_taller'] ?>)"
            >
                🗑️ Eliminar taller
            </button>

        </div>

    </section>


    <!-- =========================================
         FUNCIONES
         ========================================= -->

    <section class="funciones">

    <h2>
        📋 Administración del taller
    </h2>

    <p class="subtitulo">
        Gestiona participantes, toma asistencia y revisa el rendimiento de este taller.
    </p>

    <div class="funciones-grid">
        <!-- 2. ASISTENCIA (Redirige al módulo de pase de lista) -->
<!-- la tarjeta de Asistencia -->
<a href="asistencia.php?id=<?php echo htmlspecialchars($id_taller); ?>" class="funcion" style="text-decoration: none; color: inherit;">
    <div class="funcion-icono">
        ✅
    </div>
    <h3 style="text-decoration: none;">
        Asistencia
    </h3>
    <p style="text-decoration: none;">
        Registra y consulta la asistencia diaria de los participantes.
    </p>
</a>
<!-- la tarjeta de Estadisticas -->
<a href="estadisticas.php?id=<?php echo htmlspecialchars($id_taller); ?>" class="funcion" style="text-decoration: none; color: inherit;">
    <div class="funcion-icono">
        📈
    </div>
    <h3 style="text-decoration: none;">
        Estadisticas
    </h3>
    <p style="text-decoration: none;">
        Revisa Las Estadisticas De Tu Taller.
    </p>
</a>

    </div>

</section>

</main>


<!-- =========================================
     MODAL EDITAR
     ========================================= -->

<div
    id="modalEditar"
    class="modal"
>

    <div class="modal-contenido">


        <div class="modal-header">

            <div>

                <h2>
                    ✏️ Editar taller
                </h2>

                <p>
                    Modifica la información del taller
                </p>

            </div>


            <button
                type="button"
                class="btn-cerrar"
                onclick="cerrarModal('modalEditar')"
            >
                &times;
            </button>

        </div>


        <form id="formEditar">

            <input
                type="hidden"
                name="id_taller"
                value="<?= $taller['id_taller'] ?>"
            >


            <div class="form-grid">


                <div class="campo campo-completo">

                    <label>
                        Nombre del taller
                    </label>

                    <input
                        type="text"
                        name="nombre"
                        value="<?= htmlspecialchars($taller['nombre']) ?>"
                        required
                    >

                </div>


                <div class="campo campo-completo">

                    <label>
                        Descripción
                    </label>

                    <textarea
                        name="descripcion"
                        rows="4"
                    ><?= htmlspecialchars($taller['descripcion']) ?></textarea>

                </div>


                <div class="campo">

                    <label>
                        Categoría
                    </label>

                    <select
                        name="categoria"
                        required
                    >

                        <option
                            value="Educativo"
                            <?= $taller['categoria'] === 'Educativo' ? 'selected' : '' ?>
                        >
                            📚 Educativo
                        </option>

                        <option
                            value="Cultural"
                            <?= $taller['categoria'] === 'Cultural' ? 'selected' : '' ?>
                        >
                            🎨 Cultural
                        </option>

                        <option
                            value="Recreativo"
                            <?= $taller['categoria'] === 'Recreativo' ? 'selected' : '' ?>
                        >
                            ⚽ Recreativo
                        </option>

                        <option
                            value="Deportivo"
                            <?= $taller['categoria'] === 'Deportivo' ? 'selected' : '' ?>
                        >
                            🏃 Deportivo
                        </option>

                    </select>

                </div>


                <div class="campo">

                    <label>
                        Día
                    </label>

                    <select
                        name="dia"
                        required
                    >

                        <?php

                        $dias = [
                            'Lunes',
                            'Martes',
                            'Miércoles',
                            'Jueves',
                            'Viernes',
                            'Sábado',
                            'Domingo'
                        ];

                        foreach ($dias as $dia):

                        ?>

                            <option
                                value="<?= $dia ?>"
                                <?= $taller['dia'] === $dia ? 'selected' : '' ?>
                            >
                                <?= $dia ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <div class="campo">

                    <label>
                        Hora de inicio
                    </label>

                    <input
                        type="time"
                        name="hora_inicio"
                        value="<?= substr($taller['hora_inicio'], 0, 5) ?>"
                        required
                    >

                </div>


                <div class="campo">

                    <label>
                        Hora de término
                    </label>

                    <input
                        type="time"
                        name="hora_fin"
                        value="<?= substr($taller['hora_fin'], 0, 5) ?>"
                        required
                    >

                </div>


                <div class="campo">

                    <label>
                        Lugar
                    </label>

                    <input
                        type="text"
                        name="lugar"
                        value="<?= htmlspecialchars($taller['lugar']) ?>"
                        required
                    >

                </div>


                <div class="campo">

                    <label>
                        Cupos
                    </label>

                    <input
                        type="number"
                        name="cupos"
                        min="1"
                        value="<?= htmlspecialchars($taller['cupos']) ?>"
                        required
                    >

                </div>


            </div>


            <div class="modal-acciones">

                <button
                    type="button"
                    class="btn-cancelar"
                    onclick="cerrarModal('modalEditar')"
                >
                    Cancelar
                </button>

                <button
                    type="submit"
                    class="btn-guardar"
                >
                    💾 Guardar cambios
                </button>

            </div>

        </form>

    </div>

</div>


<!-- =========================================
     MODAL ESTADO
     ========================================= -->

<div
    id="modalEstado"
    class="modal"
>

    <div class="modal-contenido modal-pequeno">


        <div class="modal-header">

            <div>

                <h2>
                    🔄 Cambiar estado
                </h2>

                <p>
                    Selecciona el nuevo estado
                </p>

            </div>


            <button
                type="button"
                class="btn-cerrar"
                onclick="cerrarModal('modalEstado')"
            >
                &times;
            </button>

        </div>


        <form id="formEstado">

            <input
                type="hidden"
                name="id_taller"
                value="<?= $taller['id_taller'] ?>"
            >


            <div class="campo">

                <label>
                    Estado del taller
                </label>

                <select
                    name="estado"
                    required
                >

                    <option
                        value="Disponible"
                        <?= $taller['estado'] === 'Disponible' ? 'selected' : '' ?>
                    >
                        🟢 Disponible
                    </option>

                    <option
                        value="Suspendido"
                        <?= $taller['estado'] === 'Suspendido' ? 'selected' : '' ?>
                    >
                        🟠 Suspendido
                    </option>

                    <option
                        value="Finalizado"
                        <?= $taller['estado'] === 'Finalizado' ? 'selected' : '' ?>
                    >
                        ⚫ Finalizado
                    </option>

                </select>

            </div>


            <div class="modal-acciones">

                <button
                    type="button"
                    class="btn-cancelar"
                    onclick="cerrarModal('modalEstado')"
                >
                    Cancelar
                </button>

                <button
                    type="submit"
                    class="btn-guardar"
                >
                    💾 Guardar estado
                </button>

            </div>

        </form>

    </div>

</div>


<script src="js/taller.js"></script>

</body>

</html>