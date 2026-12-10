<?php 

include 'admin_be/estadisticas_admin_be.php'
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Control de Talleres</title>
    <link rel="stylesheet" href="css/admin.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

    <div class="dashboard-container">
        <!-- Encabezado / Navegación -->
        <header class="header">
            <h1>Panel de Administración</h1>
            <nav>
                <!-- Buscador en Tiempo Real -->
<div class="search-container margin-bottom">
    <input type="text" id="searchInput" onkeyup="filtrarTalleres()" placeholder="🔍 Buscar taller por nombre, encargado o lugar...">
</div>
                <a href="index.php" class="active">Inicio</a>
                <a href="talleres_admin.php">Talleres</a>
                <a href="usuarios_admin.php">Usuarios</a>
            </nav>
        </header>

        <!-- Tarjetas de Métricas Rápidas (KPIs) -->
        <section class="cards-grid">
            <div class="card">
                <h3>Total Usuarios</h3>
                <p class="number"><?php echo $total_usuarios; ?></p>
            </div>
            <div class="card">
                <h3>Talleres Activos</h3>
                <p class="number"><?php echo $total_talleres; ?></p>
            </div>
            <div class="card">
                <h3>Total Inscripciones</h3>
                <p class="number"><?php echo $total_inscripciones; ?></p>
            </div>
            <div class="card">
                <h3>Ocupación General</h3>
                <p class="number"><?php echo $porcentaje_ocupacion; ?>%</p>
                <small><?php echo $total_inscripciones; ?> / <?php echo $total_cupos; ?> cupos ocupados</small>
            </div>
        </section>
<section class="table-section margin-bottom">
    <h2>📊 Inscritos por Categoría</h2>
    <div style="max-height: 300px; position: relative;">
        <canvas id="chartCategorias" 
                data-labels='<?php echo json_encode($categorias_labels); ?>' 
                data-values='<?php echo json_encode($categorias_data); ?>'>
        </canvas>
    </div>
</section>
        <!-- Popularidad y Métricas Clave -->
        <section class="insights-grid">
            <div class="card highlight-green">
                <h3>🔥 Taller Más Popular</h3>
                <p><strong><?php echo htmlspecialchars($mas_popular['nombre'] ?? 'Sin datos'); ?></strong></p>
                <span><?php echo $mas_popular['total_ins'] ?? 0; ?> Inscritos</span>
            </div>
            <div class="card highlight-red">
                <h3>📉 Taller Menos Popular</h3>
                <p><strong><?php echo htmlspecialchars($menos_popular['nombre'] ?? 'Sin datos'); ?></strong></p>
                <span><?php echo $menos_popular['total_ins'] ?? 0; ?> Inscritos</span>
            </div>
        </section>

        <!-- Panel de Alertas y Decisiones -->
        <section class="insights-grid">
            <!-- Talleres Agotados -->
            <div class="card alert-box warning">
                <h3>🚫 Talleres Agotados (Sin Cupo)</h3>
                <?php if (!empty($talleres_agotados)): ?>
                    <ul>
                        <?php foreach ($talleres_agotados as $t): ?>
                            <li><strong><?php echo htmlspecialchars($t['nombre']); ?></strong> (<?php echo $t['inscritos']; ?>/<?php echo $t['cupos']; ?>)</li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="empty-msg">No hay talleres sin cupo en este momento.</p>
                <?php endif; ?>
            </div>

            <!-- Talleres en Riesgo -->
            <div class="card alert-box danger">
                <h3>⚠️ Talleres en Riesgo (<20% Cupos)</h3>
                <?php if (!empty($talleres_riesgo)): ?>
                    <ul>
                        <?php foreach ($talleres_riesgo as $t): ?>
                            <li><strong><?php echo htmlspecialchars($t['nombre']); ?></strong> - Ocupación: <?php echo $t['pct']; ?>%</li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="empty-msg">Todos los talleres tienen buena demanda.</p>
                <?php endif; ?>
            </div>
        </section>

        <!-- Tabla de Actividad Reciente -->
        <section class="table-section margin-bottom">
            <h2>⚡ Últimas Inscripciones Realizadas</h2>
            <table>
                <thead>
                    <tr>
                        <th>Usuario</th>
                        <th>Taller</th>
                        <th>Fecha de Inscripción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($res_ultimas && $res_ultimas->num_rows > 0): ?>
                        <?php while ($row = $res_ultimas->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['nombre_completo']); ?></td>
                                <td><?php echo htmlspecialchars($row['taller']); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($row['fecha_inscripcion'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="3">No se registran inscripciones aún.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>

        <!-- Tabla General de Talleres -->
<!-- Sección de Tablas por Estado (Tabs) -->
<section class="table-section">
    <h2>Gestión de Talleres por Estado</h2>
    
    <!-- Botones de Pestañas -->
    <div class="tabs-header">
        <button class="tab-btn active" onclick="openTab(event, 'tab-disponibles')">
            Disponibles 🟢
        </button>
        <button class="tab-btn" onclick="openTab(event, 'tab-suspendidos')">
            Suspendidos 🟠
        </button>
        <button class="tab-btn" onclick="openTab(event, 'tab-finalizados')">
            Finalizados 🔴
        </button>
    </div>

    <?php
    // Separar talleres por estado en arrays
    $disponibles = [];
    $suspendidos = [];
    $finalizados = [];

    if ($res_talleres && $res_talleres->num_rows > 0) {
        while ($row = $res_talleres->fetch_assoc()) {
            $e = strtolower($row['estado']);
            if ($e === 'disponible' || $e === 'activo') {
                $disponibles[] = $row;
            } elseif ($e === 'suspendido') {
                $suspendidos[] = $row;
            } elseif ($e === 'finalizado' || $e === 'inactivo') {
                $finalizados[] = $row;
            }
        }
    }

    // Función auxiliar para renderizar la tabla de cada estado
    function renderTablaTalleres($lista, $estado_clase) {
        if (empty($lista)) {
            echo "<table><tbody><tr><td colspan='7'>No hay talleres registrados en este estado.</td></tr></tbody></table>";
            return;
        }
        ?>
        <table>
            <thead>
                <tr>
                    <th>Taller</th>
                    <th>Categoría</th>
                    <th>Encargado</th>
                    <th>Horario / Día</th>
                    <th>Lugar</th>
                    <th>Inscritos / Cupos</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lista as $row): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($row['categoria']); ?></td>
                        <td><?php echo htmlspecialchars($row['encargado']); ?></td>
                        <td><?php echo htmlspecialchars($row['dia']) . ' (' . $row['hora_inicio'] . ' - ' . $row['hora_fin'] . ')'; ?></td>
                        <td><?php echo htmlspecialchars($row['lugar']); ?></td>
                        <td><strong><?php echo $row['inscritos']; ?></strong> / <?php echo $row['cupos']; ?></td>
                        <td>
                            <span class="badge <?php echo $estado_clase; ?>">
                                <?php echo ucfirst($row['estado']); ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php
    }
    ?>

    <!-- Contenido de cada pestaña -->
    <div id="tab-disponibles" class="tab-content active">
        <?php renderTablaTalleres($disponibles, 'disponible'); ?>
    </div>

    <div id="tab-suspendidos" class="tab-content">
        <?php renderTablaTalleres($suspendidos, 'suspendido'); ?>
    </div>

    <div id="tab-finalizados" class="tab-content">
        <?php renderTablaTalleres($finalizados, 'finalizado'); ?>
    </div>
</section>
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
    <button onclick="window.print()" class="btn-export">🖨️ Exportar / Imprimir</button>
</div>

<!-- Script para alternar entre pestañas -->
<script>
function openTab(evt, tabName) {
    let contents = document.getElementsByClassName("tab-content");
    for (let i = 0; i < contents.length; i++) {
        contents[i].classList.remove("active");
    }

    let buttons = document.getElementsByClassName("tab-btn");
    for (let i = 0; i < buttons.length; i++) {
        buttons[i].classList.remove("active");
    }

    document.getElementById(tabName).classList.add("active");
    evt.currentTarget.classList.add("active");
}
function filtrarTalleres() {
    let input = document.getElementById("searchInput").value.toLowerCase();
    let tables = document.querySelectorAll(".tab-content.active table");

    tables.forEach(table => {
        let rows = table.getElementsByTagName("tr");
        for (let i = 1; i < rows.length; i++) {
            let text = rows[i].textContent.toLowerCase();
            rows[i].style.display = text.includes(input) ? "" : "none";
        }
    });
}
</script>
</div>
<!-- Librería Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Scripts Propios -->
    <script src="js/dashboard_ui.js?v=<?php echo time(); ?>"></script>
    <script src="js/dashboard_chart.js?v=<?php echo time(); ?>"></script>
</body>
</html>