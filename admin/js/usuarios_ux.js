// =====================================================
// MODAL CREAR USUARIO
// =====================================================

function abrirCrearUsuarioUX() {

    console.log("Botón Nuevo Usuario funcionando");

    const modal = document.getElementById("modalUsuarioUX");
    const form = document.getElementById("formUsuarioUX");

    if (!modal) {
        alert("ERROR: No se encontró el modal de usuarios.");
        return;
    }

    if (!form) {
        alert("ERROR: No se encontró el formulario de usuarios.");
        return;
    }

    form.reset();

    document.getElementById("ux_usuario_id").value = "";

    document.getElementById("modalUsuarioTitulo").innerHTML =
        "➕ Crear Usuario";

    document.getElementById("ayudaClave").innerHTML =
        "La contraseña es obligatoria para crear un usuario.";

    modal.style.setProperty("display", "flex", "important");
    modal.style.opacity = "1";
    modal.style.visibility = "visible";

    document.body.style.overflow = "hidden";

    setTimeout(() => {

        document.getElementById("ux_nombre_completo")?.focus();

    }, 200);
}


// =====================================================
// EDITAR USUARIO
// =====================================================

function editarUsuarioUX(usuario) {

    console.log("Botón Editar Usuario funcionando");
    console.log("Datos del usuario:", usuario);

    const modal = document.getElementById("modalUsuarioUX");

    if (!modal) {
        alert("ERROR: No se encontró el modal.");
        return;
    }


    document.getElementById("ux_usuario_id").value =
        usuario.id_usuario || "";

    document.getElementById("ux_nombre_completo").value =
        usuario.nombre_completo || "";

    document.getElementById("ux_correo").value =
        usuario.correo || "";

    document.getElementById("ux_rut").value =
        usuario.rut || "";

    document.getElementById("ux_telefono").value =
        usuario.telefono || "";

    document.getElementById("ux_rol").value =
        usuario.rol || "Usuario";

    document.getElementById("ux_clave").value = "";

    document.getElementById("modalUsuarioTitulo").innerHTML =
        "✏️ Editar Usuario";

    document.getElementById("ayudaClave").innerHTML =
        "Déjalo vacío para conservar la contraseña actual.";


    modal.style.setProperty("display", "flex", "important");
    modal.style.opacity = "1";
    modal.style.visibility = "visible";

    document.body.style.overflow = "hidden";

}


// =====================================================
// CERRAR MODAL
// =====================================================

function cerrarModalUsuarioUX() {

    const modal = document.getElementById("modalUsuarioUX");

    if (!modal) {
        return;
    }

    modal.style.setProperty("display", "none", "important");

    modal.style.opacity = "0";
    modal.style.visibility = "hidden";

    document.body.style.overflow = "";

    console.log("Modal de usuario cerrado correctamente");
}


// =====================================================
// GUARDAR USUARIO
// =====================================================

async function guardarUsuarioUX(event) {

    event.preventDefault();

    const form = document.getElementById("formUsuarioUX");

    const datos = new FormData(form);

    const id = document.getElementById("ux_usuario_id").value;


    if (id) {

        datos.append("accion", "editar");

    } else {

        datos.append("accion", "crear");

    }


    try {

        const respuesta = await fetch(
            "admin_be/usuarios_admin_be.php",
            {
                method: "POST",
                body: datos
            }
        );


        const texto = await respuesta.text();

        console.log("Respuesta PHP:", texto);


        let resultado;

        try {

            resultado = JSON.parse(texto);

        } catch (error) {

            console.error(
                "El PHP no devolvió JSON válido:",
                texto
            );

            alert(
                "El servidor respondió con un formato incorrecto."
            );

            return;
        }


        if (resultado.success) {

            alert(resultado.message);

            cerrarModalUsuarioUX();

            setTimeout(() => {

                window.location.reload();

            }, 300);

        } else {

            alert(
                resultado.message ||
                "Ocurrió un error."
            );

        }

    } catch (error) {

        console.error(
            "Error al guardar usuario:",
            error
        );

        alert(
            "No se pudo conectar con el servidor."
        );

    }

}


// =====================================================
// ELIMINAR USUARIO
// =====================================================

async function eliminarUsuarioUX(id_usuario) {

    const confirmar = confirm(
        "¿Estás seguro de que deseas eliminar este usuario?"
    );


    if (!confirmar) {
        return;
    }


    const datos = new FormData();

    datos.append("accion", "eliminar");

    datos.append("id_usuario", id_usuario);


    try {

        const respuesta = await fetch(
            "admin_be/usuarios_admin_be.php",
            {
                method: "POST",
                body: datos
            }
        );


        const texto = await respuesta.text();

        console.log(
            "Respuesta eliminar:",
            texto
        );


        let resultado;

        try {

            resultado = JSON.parse(texto);

        } catch (error) {

            console.error(
                "JSON inválido:",
                texto
            );

            alert(
                "El servidor respondió con un formato incorrecto."
            );

            return;
        }


        if (resultado.success) {

            alert(resultado.message);

            window.location.reload();

        } else {

            alert(
                resultado.message ||
                "No se pudo eliminar el usuario."
            );

        }

    } catch (error) {

        console.error(
            "Error al eliminar:",
            error
        );

        alert(
            "No se pudo conectar con el servidor."
        );

    }

}


// =====================================================
// BUSCADOR
// =====================================================

function filtrarUsuariosUX() {

    const input =
        document.getElementById("searchUsuarios");

    const filtro =
        input.value.toLowerCase().trim();

    const filas =
        document.querySelectorAll(
            "#tablaUsuarios tbody tr"
        );


    filas.forEach(fila => {

        const texto =
            fila.textContent.toLowerCase();

        if (texto.includes(filtro)) {

            fila.style.display = "";

        } else {

            fila.style.display = "none";

        }

    });

}


// =====================================================
// CERRAR HACIENDO CLICK FUERA
// =====================================================

document.addEventListener("click", function(event) {

    const modal =
        document.getElementById("modalUsuarioUX");


    if (
        modal &&
        event.target === modal
    ) {

        cerrarModalUsuarioUX();

    }

});


// =====================================================
// ESC PARA CERRAR
// =====================================================

document.addEventListener("keydown", function(event) {

    if (event.key === "Escape") {

        cerrarModalUsuarioUX();

    }

});