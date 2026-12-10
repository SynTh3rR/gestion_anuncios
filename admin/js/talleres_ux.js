
// =====================================================
// GESTIÓN DE TALLERES - JAVASCRIPT
// =====================================================

document.addEventListener("DOMContentLoaded", function () {

    const modal = document.getElementById("modalUX");
    const form = document.getElementById("formEditarUX");

    // =====================================================
    // VALIDAR HORARIOS
    // =====================================================

    const horaInicio = document.getElementById("ux_hora_inicio");
    const horaFin = document.getElementById("ux_hora_fin");

    if (horaInicio && horaFin) {

        horaInicio.addEventListener("change", validarHorario);
        horaFin.addEventListener("change", validarHorario);

    }

    function validarHorario() {

        if (
            horaInicio.value !== "" &&
            horaFin.value !== ""
        ) {

            if (horaFin.value <= horaInicio.value) {

                mostrarMensaje(
                    "La hora de término debe ser posterior a la hora de inicio.",
                    "error"
                );

                horaFin.value = "";
            }
        }
    }

});



// =====================================================
// ABRIR MODAL - NUEVO TALLER
// =====================================================

function abrirCrearUX() {

    console.log("Botón Nuevo Taller funcionando");

    const modal = document.getElementById("modalUX");
    const form = document.getElementById("formEditarUX");

    if (!modal) {
        alert("ERROR: No se encontró el elemento modalUX");
        console.error("No existe #modalUX");
        return;
    }

    if (!form) {
        alert("ERROR: No se encontró el formulario");
        console.error("No existe #formEditarUX");
        return;
    }

    // Limpiar formulario
    form.reset();

    // ID vacío = crear
    document.getElementById("ux_id").value = "";

    // Cambiar título
    document.getElementById("modalTitulo").innerHTML =
        "➕ Crear Nuevo Taller";

    // =================================================
    // MOSTRAR MODAL DIRECTAMENTE
    // =================================================

    modal.style.display = "flex";
    modal.style.opacity = "1";
    modal.style.visibility = "visible";

    // Bloquear scroll
    document.body.style.overflow = "hidden";

    // Animación
    setTimeout(function () {
        const tarjeta = modal.querySelector(".modal-card");

        if (tarjeta) {
            tarjeta.style.opacity = "1";
            tarjeta.style.transform = "translateY(0) scale(1)";
        }
    }, 10);

    // Enfocar nombre
    setTimeout(function () {

        const nombre =
            document.getElementById("ux_nombre");

        if (nombre) {
            nombre.focus();
        }

    }, 200);
}


// =====================================================
// ABRIR MODAL - EDITAR TALLER
// =====================================================

function editarTallerUX(taller) {

    console.log("Botón Editar funcionando");
    console.log("Datos del taller:", taller);

    const modal = document.getElementById("modalUX");

    if (!modal) {
        alert("ERROR: No se encontró modalUX");
        return;
    }

    // =================================================
    // CARGAR DATOS
    // =================================================

    document.getElementById("ux_id").value =
        taller.id_taller || "";

    document.getElementById("ux_nombre").value =
        taller.nombre || "";

    document.getElementById("ux_descripcion").value =
        taller.descripcion || "";

    document.getElementById("ux_categoria").value =
        taller.categoria || "";

    document.getElementById("ux_encargado").value =
        taller.encargado || "";

    document.getElementById("ux_dia").value =
        taller.dia || "";

    document.getElementById("ux_hora_inicio").value =
        taller.hora_inicio || "";

    document.getElementById("ux_hora_fin").value =
        taller.hora_fin || "";

    document.getElementById("ux_lugar").value =
        taller.lugar || "";

    document.getElementById("ux_cupos").value =
        taller.cupos || "";

    document.getElementById("ux_estado").value =
        taller.estado || "disponible";


    // =================================================
    // CAMBIAR TÍTULO
    // =================================================

    document.getElementById("modalTitulo").innerHTML =
        "✏️ Editar Taller";


    // =================================================
    // MOSTRAR MODAL
    // =================================================

    modal.style.display = "flex";
    modal.style.opacity = "1";
    modal.style.visibility = "visible";

    document.body.style.overflow = "hidden";


    // Animación
    setTimeout(function () {

        const tarjeta =
            modal.querySelector(".modal-card");

        if (tarjeta) {

            tarjeta.style.opacity = "1";

            tarjeta.style.transform =
                "translateY(0) scale(1)";
        }

    }, 10);
}


// =====================================================
// CERRAR MODAL
// =====================================================

function cerrarModalUX() {

    const modal = document.getElementById("modalUX");

    if (!modal) {
        console.error("No se encontró #modalUX");
        return;
    }

    // Ocultar completamente el modal
    modal.style.display = "none";
    modal.style.opacity = "0";
    modal.style.visibility = "hidden";

    // Restaurar scroll de la página
    document.body.style.overflow = "";

    console.log("Modal cerrado correctamente");
}

// =====================================================
// GUARDAR TALLER
// =====================================================

function guardarTallerUX(event) {

    event.preventDefault();

    const form = document.getElementById("formEditarUX");

    if (!form) {
        console.error("No se encontró el formulario.");
        return;
    }

    const id = document.getElementById("ux_id").value;

    // =================================================
    // VALIDACIONES
    // =================================================

    const nombre =
        document.getElementById("ux_nombre").value.trim();

    const descripcion =
        document.getElementById("ux_descripcion").value.trim();

    const categoria =
        document.getElementById("ux_categoria").value.trim();

    const encargado =
        document.getElementById("ux_encargado").value.trim();

    const dia =
        document.getElementById("ux_dia").value.trim();

    const horaInicio =
        document.getElementById("ux_hora_inicio").value;

    const horaFin =
        document.getElementById("ux_hora_fin").value;

    const lugar =
        document.getElementById("ux_lugar").value.trim();

    const cupos =
        document.getElementById("ux_cupos").value;

    const estado =
        document.getElementById("ux_estado").value;


    if (!nombre ||
        !descripcion ||
        !categoria ||
        !encargado ||
        !dia ||
        !horaInicio ||
        !horaFin ||
        !lugar ||
        !cupos ||
        !estado) {

        mostrarMensaje(
            "Por favor completa todos los campos.",
            "error"
        );

        return;
    }


    // =================================================
    // VALIDAR HORARIO
    // =================================================

    if (horaFin <= horaInicio) {

        mostrarMensaje(
            "La hora de término debe ser posterior a la hora de inicio.",
            "error"
        );

        return;
    }


    // =================================================
    // VALIDAR CUPOS
    // =================================================

    if (parseInt(cupos) < 1) {

        mostrarMensaje(
            "El taller debe tener al menos 1 cupo.",
            "error"
        );

        return;
    }


    // =================================================
    // CONFIRMACIÓN
    // =================================================

    const mensaje = id
        ? "¿Estás seguro de guardar los cambios realizados?"
        : "¿Quieres crear este nuevo taller?";


    if (!confirm(mensaje)) {
        return;
    }


    // =================================================
    // ENVIAR DATOS
    // =================================================

    const datos = new FormData(form);
if (id) {
    datos.append("accion", "editar");
} else {
    datos.append("accion", "crear");
}

    // =================================================
    // RUTA DEL PHP
    // =================================================

    fetch("admin_be/talleres_admin_be.php", {

        method: "POST",

        body: datos

    })

    .then(response => {

        if (!response.ok) {
            throw new Error(
                "Error HTTP: " + response.status
            );
        }

        return response.text();

    })

    .then(data => {

        console.log("Respuesta PHP:", data);

        // Intentar interpretar JSON
        let respuesta;

        try {
            respuesta = JSON.parse(data);
        } catch (error) {

            console.error(
                "El PHP no devolvió JSON válido:",
                data
            );

            mostrarMensaje(
                "El servidor respondió de una forma inesperada.",
                "error"
            );

            return;
        }


        // =================================================
        // RESPUESTA EXITOSA
        // =================================================

        if (respuesta.success) {

            mostrarMensaje(
                respuesta.message ||
                "Taller guardado correctamente.",
                "success"
            );

            setTimeout(function () {
                location.reload();
            }, 1200);

        } else {

            mostrarMensaje(
                respuesta.message ||
                "No fue posible guardar el taller.",
                "error"
            );

        }

    })

    .catch(error => {

        console.error("Error:", error);

        mostrarMensaje(
            "Ocurrió un error de conexión con el servidor.",
            "error"
        );

    });

}


// =====================================================
// ELIMINAR TALLER
// =====================================================

function eliminarTallerUX(id) {

    if (!id) {

        mostrarMensaje(
            "ID del taller no válido.",
            "error"
        );

        return;
    }


    // =================================================
    // CONFIRMACIÓN
    // =================================================

    const confirmar = confirm(
        "⚠️ ¿Estás seguro de eliminar este taller?\n\n" +
        "Esta acción no se puede deshacer."
    );


    if (!confirmar) {
        return;
    }


    // =================================================
    // CREAR FORM DATA
    // =================================================

    const datos = new FormData();

    datos.append("accion", "eliminar");
    datos.append("id_taller", id);


    // =================================================
    // ENVIAR AL PHP
    // =================================================

    fetch("admin_be/talleres_admin_be.php", {

        method: "POST",

        body: datos

    })

    .then(response => {

        if (!response.ok) {
            throw new Error(
                "Error HTTP: " + response.status
            );
        }

        return response.text();

    })

    .then(data => {

        console.log("Respuesta eliminación:", data);

        let respuesta;

        try {

            respuesta = JSON.parse(data);

        } catch (error) {

            console.error(
                "Respuesta PHP inválida:",
                data
            );

            mostrarMensaje(
                "El servidor devolvió una respuesta inválida.",
                "error"
            );

            return;
        }


        if (respuesta.success) {

            mostrarMensaje(
                respuesta.message ||
                "Taller eliminado correctamente.",
                "success"
            );

            setTimeout(function () {
                location.reload();
            }, 1200);

        } else {

            mostrarMensaje(
                respuesta.message ||
                "No se pudo eliminar el taller.",
                "error"
            );

        }

    })

    .catch(error => {

        console.error("Error:", error);

        mostrarMensaje(
            "No se pudo conectar con el servidor.",
            "error"
        );

    });

}


// =====================================================
// BUSCAR / FILTRAR TALLERES
// =====================================================

function filtrarTalleresUX() {

    const input =
        document.getElementById("searchInput");

    const tabla =
        document.getElementById("tablaTalleres");

    if (!input || !tabla) return;


    const texto =
        input.value.toLowerCase().trim();

    const filas =
        tabla.querySelectorAll("tbody tr");


    let resultados = 0;


    filas.forEach(function (fila) {

        const contenido =
            fila.textContent.toLowerCase();

        if (contenido.includes(texto)) {

            fila.style.display = "";

            resultados++;

        } else {

            fila.style.display = "none";

        }

    });


    console.log(
        "Talleres encontrados:",
        resultados
    );

}


// =====================================================
// MENSAJES VISUALES
// =====================================================

function mostrarMensaje(texto, tipo = "success") {

    // Eliminar mensaje anterior
    const anterior =
        document.querySelector(".mensaje-ux");

    if (anterior) {
        anterior.remove();
    }


    // Crear mensaje
    const mensaje =
        document.createElement("div");

    mensaje.className =
        "mensaje-ux " + tipo;


    const icono =
        tipo === "success"
            ? "✓"
            : "⚠";


    mensaje.innerHTML = `
        <div class="mensaje-icono">
            ${icono}
        </div>

        <div class="mensaje-texto">
            ${texto}
        </div>

        <button onclick="this.parentElement.remove()">
            ×
        </button>
    `;


    document.body.appendChild(mensaje);


    // Animación
    setTimeout(function () {

        mensaje.classList.add("mostrar");

    }, 20);


    // Eliminar automáticamente
    setTimeout(function () {

        if (mensaje) {

            mensaje.classList.remove("mostrar");

            setTimeout(function () {
                mensaje.remove();
            }, 300);

        }

    }, 4000);

}


// =====================================================
// AGREGAR ESTILOS VISUALES DESDE JS
// =====================================================

const estilosUX = document.createElement("style");

estilosUX.innerHTML = `

/* ==========================================
   MODAL
========================================== */

.modal-overlay {
    opacity: 0;
    visibility: hidden;
    transition:
        opacity .25s ease,
        visibility .25s ease;
}

.modal-overlay.active {
    opacity: 1;
    visibility: visible;
}


/* ==========================================
   TARJETA MODAL
========================================== */

.modal-card {
    transform: translateY(20px) scale(.97);
    opacity: 0;

    transition:
        transform .3s ease,
        opacity .3s ease;
}

.modal-overlay.active .modal-card {
    transform: translateY(0) scale(1);
    opacity: 1;
}


/* ==========================================
   BLOQUEAR SCROLL
========================================== */

body.modal-open {
    overflow: hidden;
}


/* ==========================================
   MENSAJES
========================================== */

.mensaje-ux {

    position: fixed;

    top: 25px;
    right: 25px;

    z-index: 99999;

    min-width: 320px;
    max-width: 450px;

    display: flex;
    align-items: center;

    gap: 13px;

    padding: 16px 18px;

    border-radius: 14px;

    background: #ffffff;

    box-shadow:
        0 15px 40px rgba(0,0,0,.18);

    transform:
        translateX(120%);

    opacity: 0;

    transition:
        transform .35s ease,
        opacity .35s ease;

    font-family:
        Arial,
        sans-serif;
}


.mensaje-ux.mostrar {

    transform:
        translateX(0);

    opacity: 1;
}


/* ==========================================
   ICONO
========================================== */

.mensaje-icono {

    width: 38px;
    height: 38px;

    min-width: 38px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 50%;

    font-size: 20px;
    font-weight: bold;
}


.mensaje-ux.success {
    border-left: 5px solid #10b981;
}

.mensaje-ux.success
.mensaje-icono {

    background: #d1fae5;
    color: #059669;
}


.mensaje-ux.error {
    border-left: 5px solid #ef4444;
}

.mensaje-ux.error
.mensaje-icono {

    background: #fee2e2;
    color: #dc2626;
}


/* ==========================================
   TEXTO
========================================== */

.mensaje-texto {

    flex: 1;

    color: #1e293b;

    font-size: 14px;
    font-weight: 600;

    line-height: 1.4;
}


/* ==========================================
   BOTÓN CERRAR
========================================== */

.mensaje-ux button {

    border: none;

    background: transparent;

    color: #64748b;

    font-size: 23px;

    cursor: pointer;

    padding: 3px;

    transition:
        color .2s ease,
        transform .2s ease;
}


.mensaje-ux button:hover {

    color: #ef4444;

    transform:
        scale(1.15);
}


/* ==========================================
   INPUTS
========================================== */

.form-group input,
.form-group textarea,
.form-group select {

    transition:
        border-color .2s ease,
        box-shadow .2s ease,
        transform .2s ease;
}


.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus {

    outline: none;

    border-color: #6366f1;

    box-shadow:
        0 0 0 3px rgba(99,102,241,.12);

    transform:
        translateY(-1px);
}


/* ==========================================
   BOTONES
========================================== */

.btn-editar,
.btn-eliminar,
.btn-submit,
.btn-export,
.btn-action {

    transition:
        transform .2s ease,
        box-shadow .2s ease,
        filter .2s ease;
}


.btn-editar:hover,
.btn-eliminar:hover,
.btn-submit:hover,
.btn-export:hover,
.btn-action:hover {

    transform:
        translateY(-2px);

    filter:
        brightness(1.05);

    box-shadow:
        0 7px 18px rgba(0,0,0,.12);
}


.btn-editar:active,
.btn-eliminar:active,
.btn-submit:active {

    transform:
        translateY(0);
}


/* ==========================================
   TABLA
========================================== */

#tablaTalleres tbody tr {

    transition:
        background .2s ease,
        transform .2s ease;
}


#tablaTalleres tbody tr:hover {

    background:
        rgba(99,102,241,.04);

}


`;


document.head.appendChild(estilosUX);

