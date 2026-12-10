
<?php

include 'conexion_be.php';


/* =====================================================
   DATOS DEL FORMULARIO
   ===================================================== */

$nombre_completo = $_POST['nombre_completo'];
$correo = $_POST['correo'];
$rut = $_POST['rut'];
$clave = $_POST['clave'];
$telefono = $_POST['telefono'];


/* =====================================================
   FORMATEAR RUT
   ===================================================== */

function formatearRut($rut) {

    // Quitar puntos, guiones, espacios y otros caracteres
    $rut = preg_replace('/[^0-9kK]/', '', $rut);

    // Comprobar longitud
    if (strlen($rut) < 2 || strlen($rut) > 9) {
        return false;
    }

    // Separar dígito verificador
    $dv = strtoupper(substr($rut, -1));

    // Obtener cuerpo del RUT
    $cuerpo = substr($rut, 0, -1);

    // Agregar puntos
    $cuerpo = number_format((int)$cuerpo, 0, '', '.');

    // Devolver RUT formateado
    return $cuerpo . '-' . $dv;
}


/* =====================================================
   FORMATEAR RUT
   ===================================================== */

$rut = formatearRut($rut);

if ($rut === false) {

    echo '
        <script>
            alert("El RUT ingresado no es válido");
            window.location = "../index.php";
        </script>
    ';

    exit();
}


/* =====================================================
   VALIDAR TELEFONO
   ===================================================== */

// Eliminar espacios, guiones, paréntesis, etc.
$telefono = preg_replace('/[^0-9]/', '', $telefono);


// Si escribe 8 dígitos, agregar el 9 automáticamente
if (strlen($telefono) == 8) {

    $telefono = '9' . $telefono;

}


// Si escribe 9 dígitos y comienza con 9, está correcto
else if (strlen($telefono) == 9 && substr($telefono, 0, 1) == '9') {

    // No hacer nada


}


// Cualquier otro formato es inválido
else {

    echo '
        <script>
            alert("Ingrese un número telefónico válido. Ejemplo: 912345678 o 12345678");
            window.location = "../index.php";
        </script>
    ';

    exit();
}


/* =====================================================
   ENCRIPTAR CONTRASEÑA
   ===================================================== */

$clave = hash('sha512', $clave);


/* =====================================================
   VERIFICAR CORREO
   ===================================================== */

$verificar_correo = mysqli_query(
    $conexion,
    "SELECT * FROM usuarios WHERE correo = '$correo'"
);

if (mysqli_num_rows($verificar_correo) > 0) {

    echo '
        <script>
            alert("El correo ya está registrado, por favor ingrese otro");
            window.location = "../index.php";
        </script>
    ';

    exit();
}


/* =====================================================
   VERIFICAR RUT
   ===================================================== */

$verificar_rut = mysqli_query(
    $conexion,
    "SELECT * FROM usuarios WHERE rut = '$rut'"
);

if (mysqli_num_rows($verificar_rut) > 0) {

    echo '
        <script>
            alert("El RUT ya está registrado, por favor ingrese otro");
            window.location = "../index.php";
        </script>
    ';

    exit();
}


/* =====================================================
   VERIFICAR TELEFONO
   ===================================================== */

$verificar_telefono = mysqli_query(
    $conexion,
    "SELECT * FROM usuarios WHERE telefono = '$telefono'"
);

if (mysqli_num_rows($verificar_telefono) > 0) {

    echo '
        <script>
            alert("El número telefónico ya está registrado, por favor ingrese otro");
            window.location = "../index.php";
        </script>
    ';

    exit();
}


/* =====================================================
   INSERTAR USUARIO
   ===================================================== */

$query = "INSERT INTO usuarios
(nombre_completo, correo, rut, telefono, clave, rol)
VALUES
('$nombre_completo', '$correo', '$rut', '$telefono', '$clave', 'Usuario')";


$ejecutar = mysqli_query($conexion, $query);


/* =====================================================
   RESULTADO
   ===================================================== */

if ($ejecutar) {

    echo '
        <script>
            alert("Usuario registrado exitosamente");
            window.location = "../index.php";
        </script>
    ';

} else {

    echo "ERROR DE MYSQL: " . mysqli_error($conexion);

}


mysqli_close($conexion);

?>


