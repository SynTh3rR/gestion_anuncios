<?php
session_start();
include __DIR__ . '/encargado_be/taller_be.php';
include __DIR__ . '/encargado_be/estadisticas_be.php';

// Validaciones de sesión y rol
if (!isset($_SESSION['usuario']) || !isset($_SESSION['rol']) || $_SESSION['rol'] !== 'Encargado') {
    header("Location: encargado.php");
    exit;
}

$id_taller = intval($_GET['id'] ?? 0);
$nombre_encargado = $_SESSION['nombre'];

if ($id_taller <= 0) {
    header("Location: encargado.php");
    exit;
}

$taller = obtener_taller_encargado($conexion, $id_taller, $nombre_encargado);
if (!$taller) {
    header("Location: encargado.php");
    exit;
}
// Obtener datos desde el backend
$stats = obtener_estadisticas_taller($conexion, $id_taller);

// ESTA LÍNEA DEBE ESTAR ARRIBA PARA EVITAR EL WARNING:
$alumnos_stats = obtener_asistencia_por_alumno($conexion, $id_taller);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estadísticas | <?php echo htmlspecialchars($taller['nombre']); ?></title>
    
    <!-- Archivos CSS externos -->
    <link rel="stylesheet" href="css/asistencias.css">
    <link rel="stylesheet" href="css/estadisticas.css">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

    <!-- HEADER -->
    <header class="header-encargado">
        <div class="logo">
            <h2>Centro Comunitario</h2>
        </div>
        <div class="user-info">
            <span><strong><?php echo htmlspecialchars($_SESSION['nombre'] ?? $_SESSION['usuario']); ?></strong> 👤 <small>Encargado</small></span>
            <a href="../php/cerrar_sesion.php" class="btn-cerrar-sesion">Cerrar sesión</a>
        </div>
    </header>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="main-container">
        
        <!-- ENCABEZADO DE SECCIÓN -->
        <div class="encabezado">
            <a href="encargado.php" class="volver">← Volver a mis talleres</a>
            <h1>Estadísticas del Taller</h1>
            <p>Taller: <strong><?php echo htmlspecialchars($taller['nombre']); ?></strong></p>
        </div>

        <!-- TARJETAS DE RESUMEN (KPIs) -->
        <div class="grid-kpi">
            <div class="card-kpi">
                <span>Inscritos Aceptados</span>
                <strong><?php echo $stats['total_alumnos']; ?></strong>
            </div>
            <div class="card-kpi">
                <span>Clases Registradas</span>
                <strong><?php echo $stats['total_clases']; ?></strong>
            </div>
            <div class="card-kpi">
                <span>Promedio Asistencia</span>
                <strong class="kpi-destacado"><?php echo $stats['promedio_asistencia']; ?>%</strong>
            </div>
        </div>

        <!-- SECCIÓN DE GRÁFICOS -->
        <div class="charts-container">
            <div class="chart-card">
                <h3>📊 Distribución General de Asistencia</h3>
                <div class="chart-wrapper">
                    <canvas id="graficoAsistencia"></canvas>
                </div>
            </div>
        </div>

    </main>
<div class="tabla-card">
    <div class="tabla-header">
        <h3>👥 Rendimiento Individual de Asistencia</h3>
    </div>
    <div class="table-responsive">
        <table class="tabla-estadisticas">
            <thead>
                <tr>
                    <th>Participante</th>
                    <th>RUT</th>
                    <th>Asistencias</th>
                    <th>Inasistencias</th>
                    <th>% Asistencia</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($alumnos_stats)): ?>
                    <?php foreach ($alumnos_stats as $alumno): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($alumno['nombre'] . ' ' . $alumno['apellido']); ?></strong></td>
                            <td><?php echo htmlspecialchars($alumno['rut']); ?></td>
                            <td><span class="badge badge-success"><?php echo $alumno['presentes']; ?></span></td>
                            <td><span class="badge badge-danger"><?php echo $alumno['ausentes']; ?></span></td>
                            <td><strong><?php echo $alumno['porcentaje']; ?>%</strong></td>
                            <td>
                                <?php if ($alumno['porcentaje'] >= 75): ?>
                                    <span class="badge badge-alta">Óptimo</span>
                                <?php elseif ($alumno['porcentaje'] >= 50): ?>
                                    <span class="badge badge-media">Regular</span>
                                <?php else: ?>
                                    <span class="badge badge-baja">En Riesgo</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center; color: #64748b; padding: 20px;">
                            No hay participantes aceptados registrados en este taller.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
    <!-- SCRIPT DEL GRÁFICO -->
    <script>
        const ctx = document.getElementById('graficoAsistencia').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Presente', 'Ausente'],
                datasets: [{
                    data: [<?php echo $stats['presentes']; ?>, <?php echo $stats['ausentes']; ?>],
                    backgroundColor: ['#22c55e', '#ef4444']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    </script>
</body>
</html>