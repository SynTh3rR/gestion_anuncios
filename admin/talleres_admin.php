
<?php

session_start();

include '../php/conexion_be.php';
include 'admin_be/talleres_admin_be.php';


// =====================================================
// VERIFICAR SESIÓN
// =====================================================

if (!isset($_SESSION['usuario'])) {

    echo '
        <script>
            alert("Por favor debes iniciar sesión");
            window.location = "../index.php";
        </script>
    ';

    exit();
}


// =====================================================
// OBTENER TALLERES
// =====================================================

$talleres = obtener_todos_los_talleres($conexion);

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gestión de Talleres - Administración</title>

    <link rel="stylesheet" href="css/talleres_admin.css?v=<?php echo time(); ?>">


</head>


<body>

<div class="dashboard-container">


    <!-- =====================================================
         HEADER
    ====================================================== -->

    <header class="header">

        <div>

            <h1>🛠️ Administración de Talleres</h1>

            <p style="color: var(--text-muted); font-size: 0.9rem;">
                Gestión centralizada: Crear, Editar y Eliminar
            </p>

        </div>


        <div style="display:flex; gap:10px;">
            <button type="button" class="btn-volver" onclick="window.location.href='index.php';">
            ← Volver al inicio
            </button>
            <button
                onclick="abrirCrearUX()"
                class="btn-submit"
                style="background:#10b981;"
            >
                ➕ Nuevo Taller
            </button>


            <button
                onclick="window.print()"
                class="btn-export"
            >
                🖨️ Imprimir
            </button>

        </div>

    </header>



    <!-- =====================================================
         BUSCADOR
    ====================================================== -->

    <div class="search-container margin-bottom">

        <input
            type="text"
            id="searchInput"
            placeholder="🔍 Buscar por nombre, encargado, categoría o lugar..."
            onkeyup="filtrarTalleresUX()"
        >

    </div>



    <!-- =====================================================
         TABLA
    ====================================================== -->

    <section class="table-section">

        <h2>📋 Listado General de Talleres</h2>


        <table id="tablaTalleres">

            <thead>

                <tr>

                    <th>ID</th>

                    <th>Taller</th>

                    <th>Categoría</th>

                    <th>Encargado</th>

                    <th>Día</th>

                    <th>Horario</th>

                    <th>Lugar</th>

                    <th>Cupos</th>

                    <th>Estado</th>

                    <th>Acciones</th>

                </tr>

            </thead>


            <tbody>

            <?php if ($talleres && mysqli_num_rows($talleres) > 0): ?>

                <?php while ($taller = mysqli_fetch_assoc($talleres)): ?>

                    <tr>

                        <td>
                            <?= htmlspecialchars($taller['id_taller']) ?>
                        </td>


                        <td>
                            <strong>
                                <?= htmlspecialchars($taller['nombre']) ?>
                            </strong>
                        </td>


                        <td>
                            <?= htmlspecialchars($taller['categoria']) ?>
                        </td>


                        <td>
                            <?= htmlspecialchars($taller['encargado']) ?>
                        </td>


                        <td>
                            <?= htmlspecialchars($taller['dia']) ?>
                        </td>


                        <td>

                            <?= htmlspecialchars($taller['hora_inicio']) ?>

                            -

                            <?= htmlspecialchars($taller['hora_fin']) ?>

                        </td>


                        <td>
                            <?= htmlspecialchars($taller['lugar']) ?>
                        </td>


                        <td>
                            <?= htmlspecialchars($taller['cupos']) ?>
                        </td>


                        <td>

                            <span class="estado-taller <?= strtolower($taller['estado']) ?>">

                                <?= htmlspecialchars($taller['estado']) ?>

                            </span>

                        </td>


                        <td>

                            <div class="acciones-taller">

                                <button
                                    class="btn-editar"
                                    onclick='editarTallerUX(<?= json_encode($taller, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)'
                                >
                                    ✏️ Editar
                                </button>


                                <button
                                    class="btn-eliminar"
                                    onclick="eliminarTallerUX(<?= $taller['id_taller'] ?>)"
                                >
                                    🗑️ Eliminar
                                </button>

                            </div>

                        </td>

                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>

                    <td colspan="10" style="text-align:center; padding:30px;">

                        No hay talleres registrados.

                    </td>

                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </section>

</div>



<!-- =====================================================
     MODAL CREAR / EDITAR
====================================================== -->

<div id="modalUX" class="modal-overlay">

    <div class="modal-card">


        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">

            <h3 id="modalTitulo">
                ✏️ Formulario de Taller
            </h3>


            <span
                style="cursor:pointer; font-size:1.4rem;"
                onclick="cerrarModalUX()"
            >
                &times;
            </span>

        </div>



        <form
            id="formEditarUX"
            onsubmit="guardarTallerUX(event)"
            class="form-grid"
        >


            <input
                type="hidden"
                name="id_taller"
                id="ux_id"
            >



            <!-- NOMBRE -->

            <div class="form-group">

                <label>
                    Nombre del Taller:
                </label>

                <input
                    type="text"
                    name="nombre"
                    id="ux_nombre"
                    required
                >

            </div>



            <!-- DESCRIPCIÓN -->

            <div class="form-group">

                <label>
                    Descripción:
                </label>

                <textarea
                    name="descripcion"
                    id="ux_descripcion"
                    rows="3"
                    required
                ></textarea>

            </div>



            <!-- CATEGORÍA / ENCARGADO -->

            <div class="form-grid-2">

                <div class="form-group">

                    <label>
                        Categoría:
                    </label>

                    <input
                        type="text"
                        name="categoria"
                        id="ux_categoria"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>
                        Encargado:
                    </label>

                    <input
                        type="text"
                        name="encargado"
                        id="ux_encargado"
                        required
                    >

                </div>

            </div>



            <!-- DÍA -->

            <div class="form-group">

                <label>
                    Día:
                </label>

                <input
                    type="text"
                    name="dia"
                    id="ux_dia"
                    placeholder="Ej: Lunes"
                    required
                >

            </div>



            <!-- HORARIOS -->

            <div class="form-grid-2">

                <div class="form-group">

                    <label>
                        Hora de inicio:
                    </label>

                    <input
                        type="time"
                        name="hora_inicio"
                        id="ux_hora_inicio"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>
                        Hora de término:
                    </label>

                    <input
                        type="time"
                        name="hora_fin"
                        id="ux_hora_fin"
                        required
                    >

                </div>

            </div>



            <!-- LUGAR / CUPOS -->

            <div class="form-grid-2">

                <div class="form-group">

                    <label>
                        Lugar:
                    </label>

                    <input
                        type="text"
                        name="lugar"
                        id="ux_lugar"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>
                        Cupos Totales:
                    </label>

                    <input
                        type="number"
                        name="cupos"
                        id="ux_cupos"
                        min="1"
                        required
                    >

                </div>

            </div>



            <!-- ESTADO -->

            <div class="form-group">

                <label>
                    Estado:
                </label>

                <select
                    name="estado"
                    id="ux_estado"
                    required
                >

                    <option value="disponible">
                        Disponible
                    </option>

                    <option value="suspendido">
                        Suspendido
                    </option>

                    <option value="finalizado">
                        Finalizado
                    </option>

                </select>

            </div>



            <!-- BOTONES -->

            <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:15px;">

                <button
                    type="button"
                    class="btn-action"
                    onclick="cerrarModalUX()"
                    style="background:#e2e8f0; color:#1e293b;"
                >
                    Cancelar
                </button>


                <button
                    type="submit"
                    class="btn-submit"
                >
                    💾 Guardar
                </button>

            </div>


        </form>

    </div>

</div>



<!-- JS -->

<script src="js/talleres_ux.js?v=<?php echo time(); ?>"></script>


</body>

</html>

