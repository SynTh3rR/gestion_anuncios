<?php
// encargado_be/estadisticas_be.php

function obtener_estadisticas_taller($conexion, $id_taller) {
    $id_taller = intval($id_taller);

    // A) Total de Alumnos Aceptados
    $query_total_alumnos = "
        SELECT COUNT(*) as total 
        FROM inscripciones 
        WHERE id_taller = $id_taller AND estado = 'Aceptado'
    ";
    $res_total = mysqli_query($conexion, $query_total_alumnos);
    $total_alumnos = $res_total ? (mysqli_fetch_assoc($res_total)['total'] ?? 0) : 0;

    // B) Total de Clases Registradas
    $query_clases = "
        SELECT COUNT(DISTINCT a.fecha) as total 
        FROM asistencias a 
        INNER JOIN inscripciones i ON a.id_inscripcion = i.id_inscripcion 
        WHERE i.id_taller = $id_taller
    ";
    $res_clases = mysqli_query($conexion, $query_clases);
    $total_clases = $res_clases ? (mysqli_fetch_assoc($res_clases)['total'] ?? 0) : 0;

    // C) Desglose de Asistencia (Presente vs Ausente)
    $query_asistencia_gen = "
        SELECT a.estado, COUNT(*) as cantidad 
        FROM asistencias a 
        INNER JOIN inscripciones i ON a.id_inscripcion = i.id_inscripcion 
        WHERE i.id_taller = $id_taller 
        GROUP BY a.estado
    ";
    $res_asistencia_gen = mysqli_query($conexion, $query_asistencia_gen);

    $presentes = 0;
    $ausentes = 0;
    if ($res_asistencia_gen) {
        while ($row = mysqli_fetch_assoc($res_asistencia_gen)) {
            if ($row['estado'] === 'Presente') $presentes = (int)$row['cantidad'];
            if ($row['estado'] === 'Ausente') $ausentes = (int)$row['cantidad'];
        }
    }

    $total_registros = $presentes + $ausentes;
    $promedio_asistencia = $total_registros > 0 ? round(($presentes / $total_registros) * 100, 1) : 0;

    return [
        'total_alumnos'       => $total_alumnos,
        'total_clases'        => $total_clases,
        'presentes'           => $presentes,
        'ausentes'            => $ausentes,
        'promedio_asistencia' => $promedio_asistencia
    ];
}

function obtener_asistencia_por_alumno($conexion, $id_taller) {
    $id_taller = intval($id_taller);
    
    // 1. Traer inscripciones aceptadas
    $res_insc = mysqli_query($conexion, "SELECT * FROM inscripciones WHERE id_taller = $id_taller AND LOWER(estado) = 'aceptado'");
    $alumnos = array();

    if ($res_insc && mysqli_num_rows($res_insc) > 0) {
        while ($insc = mysqli_fetch_assoc($res_insc)) {
            $id_inscripcion = intval($insc['id_inscripcion']);
            
            // Buscar cualquier valor que parezca un ID o RUT en la tabla inscripciones
            $valor_busqueda = "";
            foreach ($insc as $clave => $valor) {
                if ($clave !== 'id_inscripcion' && $clave !== 'id_taller' && $clave !== 'estado' && !empty($valor)) {
                    $valor_busqueda = mysqli_real_escape_string($conexion, $valor);
                    break;
                }
            }

            $nombre = "Participante";
            $apellido = "#" . $id_inscripcion;
            $rut = "S/R";

            // 2. Buscar en la tabla usuarios de forma genérica
            if (!empty($valor_busqueda)) {
                // Obtenemos los nombres de las columnas de la tabla usuarios
                $res_cols = mysqli_query($conexion, "DESCRIBE usuarios");
                $where_clauses = array();
                if ($res_cols) {
                    while ($col = mysqli_fetch_assoc($res_cols)) {
                        $campo = $col['Field'];
                        $where_clauses[] = "`$campo` = '$valor_busqueda'";
                    }
                }

                if (!empty($where_clauses)) {
                    $sql_u = "SELECT * FROM usuarios WHERE " . implode(" OR ", $where_clauses) . " LIMIT 1";
                    $res_u = mysqli_query($conexion, $sql_u);
                    
                    if ($res_u && $u = mysqli_fetch_assoc($res_u)) {
                        // Extraer dinámicamente nombre, apellido y RUT de las filas encontradas
                        foreach ($u as $campo => $val) {
                            $campo_lower = strtolower($campo);
                            if (empty($val)) continue;

                            if (strpos($campo_lower, 'rut') !== false) {
                                $rut = $val;
                            } elseif (strpos($campo_lower, 'nombre') !== false || strpos($campo_lower, 'first') !== false) {
                                $nombre = $val;
                            } elseif (strpos($campo_lower, 'apellido') !== false || strpos($campo_lower, 'last') !== false) {
                                $apellido = $val;
                            }
                        }
                    }
                }
            }

            // 3. Consultar conteo de asistencias
            $res_asistencia = mysqli_query($conexion, "SELECT COUNT(CASE WHEN estado = 'Presente' THEN 1 END) as presentes, COUNT(CASE WHEN estado = 'Ausente' THEN 1 END) as ausentes, COUNT(*) as total_clases FROM asistencias WHERE id_inscripcion = $id_inscripcion");
            $datos = $res_asistencia ? mysqli_fetch_assoc($res_asistencia) : null;

            $presentes = (int)($datos['presentes'] ?? 0);
            $ausentes = (int)($datos['ausentes'] ?? 0);
            $total_clases = (int)($datos['total_clases'] ?? 0);

            $porcentaje = $total_clases > 0 ? round(($presentes / $total_clases) * 100, 1) : 0;

            $alumnos[] = array(
                'nombre'     => $nombre,
                'apellido'   => $apellido,
                'rut'        => $rut,
                'presentes'  => $presentes,
                'ausentes'   => $ausentes,
                'porcentaje' => $porcentaje
            );
        }
    }

    return $alumnos;
}