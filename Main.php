<?php 
session_start();
include 'php/mi_perfil_be.php';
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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Centro Comunitario</title>
    <link rel="stylesheet" href="css/estilo_header.css">
    <link rel="stylesheet" href="css/main.css">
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
<main class="main-container">

    <!-- Bienvenida -->

    <section class="hero">

        <div class="hero-content">

            <span class="hero-tag">
                CENTRO COMUNITARIO
            </span>

            <h1>
                Bienvenido al Centro Comunitario
            </h1>

            <p>
                Un espacio para participar, aprender y disfrutar
                de las actividades disponibles para nuestra comunidad.
            </p>

            <div class="hero-buttons">

                <a href="talleres.php" class="btn-primary">
                    Ver talleres
                </a>

                <a href="mis_talleres.php" class="btn-secondary">
                    Mis talleres
                </a>

            </div>

        </div>

        <div class="hero-icon">
            🏘️
        </div>

    </section>


    <!-- Accesos rápidos -->

    <section class="quick-section">

        <div class="section-title">

            <h2>
                ¿Qué quieres hacer?
            </h2>

            <p>
                Accede rápidamente a las principales funciones.
            </p>

        </div>


        <div class="quick-grid">


            <a href="talleres.php" class="quick-card">

                <div class="quick-icon">
                    📚
                </div>

                <div>

                    <h3>
                        Explorar talleres
                    </h3>

                    <p>
                        Conoce los talleres disponibles
                        e inscríbete en los que más te interesen.
                    </p>

                </div>

                <span class="quick-arrow">
                    →
                </span>

            </a>


            <a href="mis_talleres.php" class="quick-card">

                <div class="quick-icon">
                    📝
                </div>

                <div>

                    <h3>
                        Mis talleres
                    </h3>

                    <p>
                        Consulta los talleres en los que
                        estás actualmente inscrito.
                    </p>

                </div>

                <span class="quick-arrow">
                    →
                </span>

            </a>


            <a href="perfil.php" class="quick-card">

                <div class="quick-icon">
                    👤
                </div>

                <div>

                    <h3>
                        Mi perfil
                    </h3>

                    <p>
                        Consulta la información de tu
                        cuenta y tus datos personales.
                    </p>

                </div>

                <span class="quick-arrow">
                    →
                </span>

            </a>


        </div>

    </section>


    <!-- Información del centro -->

    <section class="about-section">

        <div class="about-content">

            <span class="about-tag">
                NUESTRA COMUNIDAD
            </span>

            <h2>
                Un espacio para todos
            </h2>

            <p>
                El Centro Comunitario es un espacio dedicado
                a promover la participación, el aprendizaje
                y la convivencia de niños, jóvenes y adultos
                mayores de nuestra comunidad.
            </p>

            <p>
                A través de nuestros talleres y actividades
                buscamos entregar nuevas oportunidades para
                aprender, compartir y desarrollar habilidades.
            </p>

        </div>


        <div class="about-cards">

            <div class="about-card">

                <span>
                    🎓
                </span>

                <h3>
                    Aprendizaje
                </h3>

                <p>
                    Desarrolla nuevas habilidades mediante
                    nuestros talleres.
                </p>

            </div>


            <div class="about-card">

                <span>
                    🤝
                </span>

                <h3>
                    Comunidad
                </h3>

                <p>
                    Participa y comparte con otras personas
                    de nuestra comunidad.
                </p>

            </div>


            <div class="about-card">

                <span>
                    🌱
                </span>

                <h3>
                    Participación
                </h3>

                <p>
                    Sé parte de las actividades y proyectos
                    del Centro Comunitario.
                </p>

            </div>

        </div>

    </section>


    <!-- Llamado a la acción -->

    <section class="cta-section">

        <div>

            <h2>
                ¿Listo para participar?
            </h2>

            <p>
                Revisa nuestros talleres y encuentra
                una actividad para ti.
            </p>

        </div>

        <a href="talleres.php" class="cta-button">
            Ver talleres disponibles
        </a>

    </section>

</main>

</body>
</html>