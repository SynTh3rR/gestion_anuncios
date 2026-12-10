<?php
// Ruta segura con 2 niveles arriba desde admin_be/
include __DIR__ . '/../../php/conexion_be.php';

if (!$conexion) {
    die("Error de conexión a la base de datos.");
}

// Función auxiliar para realizar consultas de forma segura
function ejecutar_consulta($conexion, $sql) {
    $res = $conexion->query($sql);
    if (!$res) {
        die("<b>Error en SQL:</b> " . $conexion->error . "<br><b>Consulta:</b> " . $sql);
    }
    return $res;
}

// 1. KPIs Generales
$total_usuarios = ejecutar_consulta($conexion, "SELECT COUNT(*) AS total FROM usuarios")->fetch_assoc()['total'] ?? 0;
// Conteo estricto de talleres que están realmente ACTIVOS/DISPONIBLES
$total_talleres = $conexion->query("SELECT COUNT(*) AS total FROM talleres WHERE LOWER(estado) IN ('activo', 'disponible')")->fetch_assoc()['total'] ?? 0;
$total_inscripciones = ejecutar_consulta($conexion, "SELECT COUNT(*) AS total FROM inscripciones")->fetch_assoc()['total'] ?? 0;

// Ocupación Global (% de cupos llenos)
$res_cupos = ejecutar_consulta($conexion, "SELECT SUM(cupos) AS total_cupos FROM talleres");
$total_cupos = $res_cupos->fetch_assoc()['total_cupos'] ?? 0;
$porcentaje_ocupacion = ($total_cupos > 0) ? round(($total_inscripciones / $total_cupos) * 100, 1) : 0;

// 2. Taller Más Popular y Menos Popular
$sql_mas_popular = "SELECT t.nombre, COUNT(i.id_inscripcion) AS total_ins 
                    FROM talleres t LEFT JOIN inscripciones i ON t.id_taller = i.id_taller 
                    GROUP BY t.id_taller ORDER BY total_ins DESC LIMIT 1";
$mas_popular = ejecutar_consulta($conexion, $sql_mas_popular)->fetch_assoc();

$sql_menos_popular = "SELECT t.nombre, COUNT(i.id_inscripcion) AS total_ins 
                      FROM talleres t LEFT JOIN inscripciones i ON t.id_taller = i.id_taller 
                      GROUP BY t.id_taller ORDER BY total_ins ASC LIMIT 1";
$menos_popular = ejecutar_consulta($conexion, $sql_menos_popular)->fetch_assoc();

// 3. Talleres con Alertas (Agotados y En Riesgo <20%)
$sql_alertas = "SELECT t.nombre, t.cupos, COUNT(i.id_inscripcion) AS inscritos 
                FROM talleres t LEFT JOIN inscripciones i ON t.id_taller = i.id_taller 
                GROUP BY t.id_taller";
$res_alertas = ejecutar_consulta($conexion, $sql_alertas);

$talleres_agotados = [];
$talleres_riesgo = [];

if ($res_alertas) {
    while ($row = $res_alertas->fetch_assoc()) {
        $cupos = (int)$row['cupos'];
        $inscritos = (int)$row['inscritos'];

        // CASO 1: Agotados (Si los cupos son 0 O si los inscritos alcanzaron/superaron los cupos)
        if ($cupos === 0 || ($cupos > 0 && $inscritos >= $cupos)) {
            $talleres_agotados[] = $row;
        } 
        // CASO 2: En Riesgo (Menos del 20% de ocupación en talleres que SÍ tienen cupos disponibles)
        else {
            $pct = ($inscritos / $cupos) * 100;
            if ($pct < 20) {
                $talleres_riesgo[] = array_merge($row, ['pct' => round($pct, 1)]);
            }
        }
    }
}

// 4. Últimas 5 Inscripciones
$sql_ultimas = "SELECT u.nombre_completo, t.nombre AS taller, i.fecha_inscripcion 
                FROM inscripciones i
                JOIN usuarios u ON i.id_usuario = u.id_usuario
                JOIN talleres t ON i.id_taller = t.id_taller
                ORDER BY i.fecha_inscripcion DESC LIMIT 5";
$res_ultimas = ejecutar_consulta($conexion, $sql_ultimas);

// 5. Estado general de todos los talleres
$sql_talleres = "SELECT t.*, COUNT(i.id_inscripcion) AS inscritos 
                 FROM talleres t LEFT JOIN inscripciones i ON t.id_taller = i.id_taller 
                 GROUP BY t.id_taller ORDER BY t.fecha_creacion DESC";
$res_talleres = ejecutar_consulta($conexion, $sql_talleres);
// Consulta para obtener inscripciones por categoría (Gráfico)
$sql_cat = "SELECT t.categoria, COUNT(i.id_inscripcion) AS total 
            FROM talleres t 
            LEFT JOIN inscripciones i ON t.id_taller = i.id_taller 
            GROUP BY t.categoria";
$res_cat = $conexion->query($sql_cat);

$categorias_labels = [];
$categorias_data = [];

if ($res_cat) {
    while ($r = $res_cat->fetch_assoc()) {
        $categorias_labels[] = $r['categoria'] ?: 'Sin categoría';
        $categorias_data[] = (int)$r['total'];
    }
}
?>
