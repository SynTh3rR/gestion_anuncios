<?php 
session_start();
include 'php/conexion_be.php';
include 'php/mis_talleres_be.php';
include 'php/usuarios_be.php';
if(!isset($_SESSION['usuario'])){
echo '
    <script>
        alert("Por favor debes iniciar sesión");
        window.location = "index.php";
    </script>
    ';
    session_destroy();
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
        Mis Talleres - Centro Comunitario
    </title>

    <link
        rel="stylesheet"
        href="css/estilo_header.css"
    >

    <link
        rel="stylesheet"
        href="css/mis_talleres.css"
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

            <a
                href="Main.php"
                class="nav-link"
            >
                Inicio
            </a>

            <a
                href="talleres.php"
                class="nav-link"
            >
                Talleres
            </a>

            <a
                href="mis_talleres.php"
                class="nav-link active"
            >
                Mis Talleres
            </a>

        </nav>


        <!-- Usuario -->

        <div class="user-section">

            <a
                href="perfil.php"
                class="user-profile"
            >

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
<main class="mis-talleres-container">
    <!-- INTRO -->
    <section class="mis-talleres-intro">
        <h1>
            Mis Talleres
        </h1>
        <p>
            Aquí puedes consultar los talleres en los que
            estás actualmente inscrito.
        </p>
    </section>
    <!-- TALLERES -->
    <section class="mis-talleres-grid">
        <?php if (mysqli_num_rows($resultado_talleres) > 0): ?>
            <?php while ($taller = mysqli_fetch_assoc($resultado_talleres)): ?>
                <article class="mi-taller-card">
                    <!-- CABECERA -->
                    <div class="mi-taller-top">
                        <span class="mi-taller-categoria">
                            <?= htmlspecialchars($taller['categoria']) ?>
                        </span>
                        <span class="mi-taller-inscrito">
                            ✓ Inscrito
                        </span>
                    </div>
                    <!-- NOMBRE -->
                    <h2>
                        <?= htmlspecialchars($taller['nombre']) ?>
                    </h2>
                    <!-- DESCRIPCIÓN -->
                    <p class="mi-taller-descripcion">
                        <?= htmlspecialchars($taller['descripcion']) ?>
                    </p>
                    <!-- INFORMACIÓN -->
                    <div class="mi-taller-info">
                        <div class="info-item">
                            <span class="info-label">
                                Encargado
                            </span>
                            <span>
                                <?= htmlspecialchars($taller['encargado']) ?>
                            </span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">
                                Día
                            </span>
                            <span>
                                <?= htmlspecialchars($taller['dia']) ?>
                            </span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">
                                Horario
                            </span>
                            <span>
                                <?= date(
                                    'H:i',
                                    strtotime($taller['hora_inicio'])
                                ) ?>
                                -
                                <?= date(
                                    'H:i',
                                    strtotime($taller['hora_fin'])
                                ) ?>
                            </span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">
                                Lugar
                            </span>
                            <span>
                                <?= htmlspecialchars($taller['lugar']) ?>
                            </span>
                        </div>
                    </div>
                    <!-- ACCIONES -->
                    <div class="mi-taller-actions">
                        <a
                            href="detalle_taller.php?id=<?= $taller['id_taller'] ?>"
                            class="btn-detalle"
                        >
                            Ver detalles
                        </a>
                        <form
                            action="php/cancelar_inscripcion.php"
                            method="POST"
                        >
                            <input
                                type="hidden"
                                name="id_inscripcion"
                                value="<?= $taller['id_inscripcion'] ?>"
                            >
                            <button
                                type="submit"
                                class="btn-cancelar"
                                onclick="return confirm('¿Estás seguro de cancelar esta inscripción?');"
                            >
                                Cancelar inscripción
                            </button>
                        </form>
                    </div>
                </article>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="sin-talleres">
                <div class="sin-talleres-icon">
                    📚
                </div>
                <h2>
                    No tienes talleres inscritos
                </h2>
                <p>
                    Actualmente no estás inscrito en ningún taller.
                    Explora los talleres disponibles y encuentra
                    uno que te interese.
                </p>
                <a
                    href="talleres.php"
                    class="btn-ver-talleres"
                >
                    Ver talleres disponibles
                </a>
            </div>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
</body>
</html>