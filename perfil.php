<?php
session_start();
include 'php/conexion_be.php';
include 'php/mi_perfil_be.php';
if (!isset($_SESSION['usuario'])) {
    echo '
    <script>
        alert("Por favor debes iniciar sesión.");
        window.location = "index.php";
    </script>
    ';
    exit();
}

include 'php/mi_perfil_be.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil - Centro Comunitario</title>
    <link rel="stylesheet" href="css/perfil.css">
    <link rel="stylesheet" href="css/estilo_header.css">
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
    <main class="perfil-container">
    <!-- TÍTULO -->
    <section class="perfil-intro">
        <h1>
            Mi Perfil
        </h1>
        <p>
            Consulta la información de tu cuenta en el
            Centro Comunitario.
        </p>
    </section>
    <!-- TARJETA DEL PERFIL -->
    <section class="perfil-card">
        <!-- CABECERA DEL PERFIL -->
        <div class="perfil-header">
            <div class="perfil-avatar">
                👤
            </div>
            <div class="perfil-header-info">
                <h2>
                <?= htmlspecialchars($usuario['nombre_completo']) ?>
                </h2>
                <span>
                    Usuario del Centro Comunitario
                </span>
            </div>
        </div>
        <!-- INFORMACIÓN DEL USUARIO -->
        <div class="perfil-info">
            <div class="perfil-item">
                <span class="perfil-label">
                    Nombre Completo
                </span>
                <strong>
                    <?= htmlspecialchars($usuario['nombre_completo']) ?>
                </strong>
            </div>
            <div class="perfil-item">
                <span class="perfil-label">
                    Correo electrónico
                </span>
                <strong>
                    <?= htmlspecialchars($usuario['correo']) ?>
                </strong>
            </div>
            <div class="perfil-item">
                <span class="perfil-label">
                    RUT
                </span>
                <strong>
                    <?= !empty($usuario['rut'])
                        ? htmlspecialchars($usuario['rut'])
                        : 'No registrado'
                    ?>
                </strong>
            </div>
            <div class="perfil-item">
                <span class="perfil-label">
                    Telefono
                </span>
                <strong>
                    <?= !empty($usuario['telefono'])
                        ? htmlspecialchars($usuario['telefono'])
                        : 'No registrado'
                    ?>
                </strong>
            </div>
        </div>
        <!-- BOTONES -->
        <div class="perfil-actions">
            <a
                href="mis_talleres.php"
                class="btn-principal"
            >
                Mis Talleres
            </a>
            <a
                href="talleres.php"
                class="btn-secundario"
            >
                Ver Talleres
            </a>
        </div>
    </section>
</main>
</body>
</html>