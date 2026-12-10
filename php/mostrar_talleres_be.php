<?php

session_start();

include 'conexion_be.php';

$mostrar_talleres = mysqli_query($conexion, "SELECT * FROM talleres");

if (!$mostrar_talleres) {
    die("Error en la consulta: " . mysqli_error($conexion));
}

if (mysqli_num_rows($mostrar_talleres) == 0) {
    echo '
    <script>
        alert("No hay talleres disponibles en este momento.");
        window.location = "../Main.php";
    </script>
    ';
}

?>
