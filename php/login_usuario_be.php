<?php

session_start();

include 'conexion_be.php';

$correo = $_POST['correo'];
$clave = $_POST['clave'];

$clave = hash('sha512', $clave);

$validar_login = mysqli_query(
    $conexion,
    "SELECT * FROM usuarios WHERE correo='$correo' AND clave='$clave'"
);

if (mysqli_num_rows($validar_login) > 0) {

    // Obtener los datos del usuario
    $usuario = mysqli_fetch_assoc($validar_login);

    // Guardar información en la sesión
    $_SESSION['usuario'] = $usuario['correo'];
    $_SESSION['nombre'] = $usuario['nombre_completo'];
    $_SESSION['rol'] = $usuario['rol'];

    // Redirección según el rol
    switch ($usuario['rol']) {

        case 'Administrador':
            header("Location: ../admin/index.php");
            break;

        case 'Encargado':
            header("Location: ../encargados/encargado.php");
            break;

        case 'Usuario':
            header("Location: ../Main.php");
            break;

        default:
            session_destroy();

            echo '
            <script>
                alert("El usuario no tiene un rol válido.");
                window.location = "../index.php";
            </script>
            ';
            break;
    }

    exit();

} else {

    echo '
    <script>
        alert("Usuario no existe, por favor verifique los datos ingresados o regístrese.");
        window.location = "../index.php";
    </script>
    ';

    exit();
}

?>