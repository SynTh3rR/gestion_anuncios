
<?php

$consulta = mysqli_prepare(
    $conexion,
    "SELECT *
     FROM talleres
     WHERE id_taller = ?"
);

mysqli_stmt_bind_param($consulta, "i", $id_taller);

mysqli_stmt_execute($consulta);

$resultado = mysqli_stmt_get_result($consulta);

if (!$resultado) {
    die("Error en la consulta: " . mysqli_error($conexion));
}

if (mysqli_num_rows($resultado) == 0) {

    echo '
    <script>
        alert("El taller no existe. ID buscado: ' . $id_taller . '");
        window.location = "../talleres.php";
    </script>
    ';

    exit();
}

$taller = mysqli_fetch_assoc($resultado);

?>

