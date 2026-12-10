
<?php

include 'php/conexion_be.php';
include 'php/usuarios_be.php';

// Verificar sesión
if (!isset($_SESSION['usuario'])) {

    echo '
    <script>
        alert("Por favor debes iniciar sesión.");
        window.location = "index.php";
    </script>
    ';

    exit();
}

// Obtener ID enviado desde talleres.php
$id_taller = $_GET['id'] ?? null;

// Verificar ID
if (!$id_taller) {

    echo '
    <script>
        alert("Taller no encontrado.");
        window.location = "talleres.php";
    </script>
    ';

    exit();
}

// Buscar taller
include 'php/buscar_taller.php';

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
        <?= htmlspecialchars($taller['nombre']) ?> - Centro Comunitario
    </title>
    <link
        rel="stylesheet"
        href="css/estilo_header.css"
    >
    <link
        rel="stylesheet"
        href="css/estilo_detalle_taller.css"
    >
</head>
<body>
<header class="header">
    <div class="header-container">
        <!-- Logo -->
        <a href="Main.php" class="logo">
            <div class="logo-icon">
                🏘️
            </div>
            <div class="logo-text">
                <span>
                    Centro
                </span>
                <strong>
                    Comunitario
                </strong>
            </div>
        </a>
        <!-- Navegación -->
        <nav class="nav-menu">
            <a href="Main.php" class="nav-link">
                Inicio
            </a>
            <a href="talleres.php" class="nav-link active">
                Talleres
            </a>
            <a href="mis_talleres.php" class="nav-link">
                Mis Talleres
            </a>
        </nav>
        <!-- Usuario -->
        <div class="user-section">
            <a href="perfil.php" class="user-profile">
                <div class="user-avatar">
                    👤
                </div>
                <div class="user-info">
                    <span class="user-name">
                        <?= htmlspecialchars($usuario['nombre_completo']) ?>
                    </span>
                    <small>
                        <?= htmlspecialchars($usuario['rol']) ?>
                    </small>
                </div>
            </a>
            <a
                href="php/cerrar_sesion.php"
                class="logout-btn"
            >
                Cerrar Sesión
            </a>
        </div>
    </div>
</header>


<main class="detalle-container">


    <!-- Volver -->

    <a
        href="talleres.php"
        class="volver"
    >
        ← Volver a talleres
    </a>


    <!-- Detalle -->

    <section class="detalle-card">


        <div class="detalle-header">

            <div>

                <span class="detalle-categoria">
                    <?= htmlspecialchars($taller['categoria']) ?>
                </span>

                <h1>
                    <?= htmlspecialchars($taller['nombre']) ?>
                </h1>

            </div>


            <span class="detalle-estado">
                <?= htmlspecialchars($taller['estado'] ?? 'Disponible') ?>
            </span>

        </div>


        <!-- Descripción -->

        <div class="detalle-seccion">

            <h2>
                Descripción
            </h2>

            <p>
                <?= nl2br(htmlspecialchars($taller['descripcion'])) ?>
            </p>

        </div>


        <!-- Información -->
        <div class="detalle-seccion">
            <h2>
                Información del taller
            </h2>
            <div class="detalle-grid">
                <div class="detalle-item">
                    <span class="detalle-label">
                        👤 Encargado
                    </span>
                    <strong>
                        <?= htmlspecialchars($taller['encargado']) ?>
                    </strong>
                </div>
                <div class="detalle-item">
                    <span class="detalle-label">
                        📅 Día
                    </span>
                    <strong>
                        <?= htmlspecialchars($taller['dia']) ?>
                    </strong>
                </div>
                <div class="detalle-item">
                    <span class="detalle-label">
                        🕐 Horario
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
                <div class="detalle-item">
                    <span class="detalle-label">
                        📍 Lugar
                    </span>
                    <strong>
                        <?= htmlspecialchars($taller['lugar']) ?>
                    </strong>
                </div>
                <div class="detalle-item">
                    <span class="detalle-label">
                        👥 Cupos disponibles
                    </span>
                    <strong class="cupos">
                        <?= htmlspecialchars($taller['cupos']) ?>
                    </strong>
                </div>
            </div>
        </div>
        <!-- Acción -->
        <div class="detalle-acciones">
            <form
                action="php/inscripciones.php"
                method="POST"
                class="form-inscripcion"
            >
                <input
                    type="hidden"
                    name="id_taller"
                    value="<?= $taller['id_taller'] ?>"
                >
                <?php if ($taller['cupos'] > 0): ?>
                    <button
                        type="submit"
                        class="btn-inscribirse"
                    >
                        Inscribirme en este taller
                    </button>
                <?php else: ?>
                    <button
                        type="button"
                        class="btn-sin-cupos"
                        disabled
                    >
                        Taller sin cupos
                    </button>
                <?php endif; ?>
            </form>
        </div>
    </section>
</main>
</body>
</html>
