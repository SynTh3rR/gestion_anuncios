<?php 
include 'php/conexion_be.php';
include 'php/mostrar_talleres_be.php';
include 'php/mi_perfil_be.php';
if (!isset($_SESSION['usuario'])) {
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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Talleres - Centro Comunitario</title>
    <link rel="stylesheet" href="css/estilo_header.css">
    <link rel="stylesheet" href="css/talleres.css">
</head>
<body>
    <header class="header">
    <div class="header-container">

        <!-- Logo -->
        <a href="Main.php" class="logo">
            <div class="logo-icon">🏘️</div>
            <div class="logo-text">
                <span>Centro</span>
                <strong>Comunitario</strong>
            </div>
        </a>

        <!-- Navegación -->
        <nav class="nav-menu">
            <a href="Main.php" class="nav-link active">
                Inicio
            </a>

            <a href="talleres.php" class="nav-link">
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
                    <span class="user-name"><?= htmlspecialchars($usuario['nombre_completo']) ?></span>
                    <small><?= htmlspecialchars($usuario['rol']) ?></small>
                </div>
            </a>
            <a href="php/cerrar_sesion.php" class="logout-btn"> Cerrar Sesion</a>
        </div>
    </div>
</header>
<main class="talleres-container">
    <section class="talleres-intro">
        <h1>Talleres disponibles</h1>
        <p>
            Conoce los talleres disponibles en nuestro Centro Comunitario
            y participa en las actividades que más te interesen.
        </p>
    </section>
    <section class="talleres-grid">
        <?php if ($mostrar_talleres && $mostrar_talleres->num_rows > 0): ?>
            <?php while ($taller = $mostrar_talleres->fetch_assoc()): ?>
                <article class="taller-card">
                    <div class="taller-top">
                        <span class="taller-categoria">
                            <?= htmlspecialchars($taller['categoria']) ?>
                        </span>
                        <span class="taller-estado">
                            Disponible
                        </span>
                    </div>
                    <h2>
                        <?= htmlspecialchars($taller['nombre']) ?>
                    </h2>
                    <p class="taller-descripcion">
                        <?= htmlspecialchars($taller['descripcion']) ?>
                    </p>
                    <div class="taller-info">
                        <div class="info-item">
                            <span class="info-label">Encargado</span>
                            <span>
                                <?= htmlspecialchars($taller['encargado']) ?>
                            </span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Día</span>
                            <span>
                                <?= htmlspecialchars($taller['dia']) ?>
                            </span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Horario</span>
                            <span>
                                <?= date('H:i', strtotime($taller['hora_inicio'])) ?>
                                -
                                <?= date('H:i', strtotime($taller['hora_fin'])) ?>
                            </span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Lugar</span>
                            <span>
                                <?= htmlspecialchars($taller['lugar']) ?>
                            </span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Cupos</span>
                            <span>
                                <?= htmlspecialchars($taller['cupos']) ?>
                            </span>
                        </div>
                    </div>
                <div class="taller-actions">

                    <a href="detalle_taller.php?id=<?= $taller['id_taller'] ?>" class="btn-detalle">
                    Ver detalles
                    </a>
                    <form action="php/inscripciones.php" method="POST" class="form-inscripcion">
                    <input
                        type="hidden"
                        name="id_taller"
                        value="<?= $taller['id_taller'] ?>"
                    >
                    <button type="submit" class="btn-detalle">
                     Inscribirme
                    </button>
                    </form>
                </div>
                </article>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="sin-talleres">
                <h2>No hay talleres disponibles</h2>
                <p>
                    Actualmente no existen talleres disponibles
                    para inscripción.
                </p>
            </div>
        <?php endif; ?>
    </section>
</main>
</body>
</html>