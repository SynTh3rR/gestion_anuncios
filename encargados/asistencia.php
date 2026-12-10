<?php

session_start();

include __DIR__ . '/encargado_be/taller_be.php';

// Verificar sesión
if (!isset($_SESSION['usuario'])) {
    echo '
        <script>
            alert("Por favor debes iniciar sesión");
            window.location = "encargado.php";
        </script>
    ';
    exit;
}

// Verificar rol
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'Encargado') {
    echo '
        <script>
            alert("No tienes permisos para acceder a esta sección");
            window.location = "encargado.php";
        </script>
    ';
    exit;
}

$nombre_encargado = $_SESSION['nombre'];
$id_taller = intval($_GET['id'] ?? 0);

if ($id_taller <= 0) {
    echo '
        <script>
            alert("Taller no válido");
            window.location = "encargado.php";
        </script>
    ';
    exit;
}

$taller = obtener_taller_encargado(
    $conexion,
    $id_taller,
    $nombre_encargado
);

if (!$taller) {
    echo '
        <script>
            alert("No tienes acceso a este taller");
            window.location = "encargado.php";
        </script>
    ';
    exit;
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asistencia | <?php echo htmlspecialchars($taller['nombre']); ?></title>
<!-- Librerías para exportar PDF -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>
    <!-- Hojas de Estilo CSS -->
    <link rel="stylesheet" href="css/asistencias.css">
    <link rel="stylesheet" href="css/postulantes.css">
</head>

<body>

    <!-- HEADER -->
    <header class="header-encargado" style="display: flex; justify-content: space-between; align-items: center; padding: 15px 30px; background-color: #ffffff; border-bottom: 1px solid #e5e7eb;">
        <div class="logo">
            <h2 style="margin:0; font-size: 1.25rem; font-weight: 700; color: #1e293b;">Centro Comunitario</h2>
        </div>
        <div class="user-info" style="display: flex; align-items: center; gap: 15px;">
            <span><strong><?php echo htmlspecialchars($_SESSION['nombre'] ?? $_SESSION['usuario']); ?></strong> 👤 <small>Encargado</small></span>
            <a href="../php/cerrar_sesion.php" class="btn-cerrar-sesion" style="background-color: #fee2e2; color: #dc2626; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 0.875rem;">Cerrar sesión</a>
        </div>
    </header>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="main-container">

        <div class="encabezado" style="margin-bottom: 20px;">
            <a href="encargado.php" class="volver" style="text-decoration: none; color: #4f46e5; font-weight: 600;">
                ← Volver a mis talleres
            </a>
            <h1 style="margin: 10px 0 5px 0; font-size: 1.8rem; color: #0f172a;">Asistencia</h1>
            <p style="margin: 0; color: #64748b;">
                Taller: <strong><?php echo htmlspecialchars($taller['nombre']); ?></strong>
            </p>
        </div>

        <!-- INFORMACIÓN DEL TALLER (CARD) -->
        <section class="taller-header-card">
            <div class="taller-info-grid">
                <div class="info-item">
                    <strong>Categoría</strong>
                    <span>📚 <?php echo htmlspecialchars($taller['categoria']); ?></span>
                </div>
                <div class="info-item">
                    <strong>Día</strong>
                    <span>📅 <?php echo htmlspecialchars($taller['dia']); ?></span>
                </div>
                <div class="info-item">
                    <strong>Horario</strong>
                    <span>🕐 <?php echo date('H:i', strtotime($taller['hora_inicio'])) . ' - ' . date('H:i', strtotime($taller['hora_fin'])); ?></span>
                </div>
                <div class="info-item">
                    <strong>Lugar</strong>
                    <span>📍 <?php echo htmlspecialchars($taller['lugar']); ?></span>
                </div>
            </div>
        </section>

        <!-- SECCIÓN TOMAR ASISTENCIA (CARD) -->
        <section class="asistencia-card">
            <input type="hidden" id="id_taller_oculto" value="<?php echo htmlspecialchars($id_taller); ?>">

            <form id="form-asistencia">
                <div class="titulo-seccion">
                    <h2 style="margin: 0 0 5px 0; font-size: 1.3rem;">Tomar asistencia</h2>
                    <p style="margin: 0 0 15px 0; color: #64748b; font-size: 0.9rem;">
                        Selecciona una fecha y registra la asistencia de los participantes.
                    </p>

                    <div class="fecha-selector-container">
                        <label for="fecha-asistencia" style="font-weight: 600;">Fecha:</label>
                        <input type="date" id="fecha-asistencia" name="fecha" value="<?php echo date('Y-m-d'); ?>">
                    </div>
                </div>

                <!-- TABLA DE ASISTENCIA -->
                <div style="overflow-x: auto; margin-top: 15px;">
                    <table class="tabla-asistencia">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>RUT</th>
                                <th>Nombre</th>
                                <th>Correo</th>
                                <th>Estado de Asistencia</th>
                            </tr>
                        </thead>
                        <tbody id="tabla-asistencia-body">
                            <!-- JS insertará las filas aquí -->
                        </tbody>
                    </table>
                </div>

<!-- BOTONES DE ACCIÓN PARA ASISTENCIA -->
<div style="margin-top: 20px; display: flex; gap: 12px; align-items: center;">
    <a href="encargado.php" style="text-decoration: none; color: #64748b; padding: 10px 18px; font-weight: 600;">
        Cancelar
    </a>
    
    <button type="submit" class="btn-guardar">
        💾 Guardar asistencia
    </button>

    <button type="button" id="btn-exportar-pdf" style="background-color: #dc2626; color: #ffffff; border: none; padding: 10px 18px; border-radius: 6px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px;">
        📄 Exportar PDF
    </button>
</div>
            </form>
        </section>

        <!-- SECCIÓN DE POSTULANTES Y PARTICIPANTES (CARD) -->
        <section class="postulantes-card">
            <h3>Postulantes y Participantes</h3>
            <div id="contenedor-postulantes">
                <!-- JS insertará la tabla de postulantes aquí -->
            </div>
        </section>

    </main>

    <!-- SCRIPTS -->
    <script src="js/asistencias.js"></script>
    <script src="js/postulantes.js"></script>

</body>
</html>