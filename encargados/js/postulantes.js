document.addEventListener("DOMContentLoaded", () => {
    // Intentar obtener el ID del taller desde la URL o desde un input oculto
    const urlParams = new URLSearchParams(window.location.search);
    const idTaller = urlParams.get('id') || document.getElementById('id_taller_oculto')?.value;

    if (idTaller) {
        cargarPostulantes(idTaller);
    }
});

/**
 * Carga la lista de postulantes mediante AJAX/Fetch
 */
function cargarPostulantes(idTaller) {
    const contenedor = document.getElementById("contenedor-postulantes");
    if (!contenedor) return;

    const formData = new FormData();
    formData.append("accion", "obtener");
    formData.append("id_taller", idTaller);

    fetch("encargado_be/postulantes_be.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(res => {
        if (!res.success) {
            contenedor.innerHTML = `<p class="postulantes-mensaje error">${res.message}</p>`;
            return;
        }

        renderizarPostulantes(res.datos, idTaller);
    })
    .catch(err => {
        console.error("Error al obtener postulantes:", err);
        contenedor.innerHTML = `<p class="postulantes-mensaje error">Error al conectar con el servidor.</p>`;
    });
}

/**
 * Genera la tabla HTML con los postulantes
 */
function renderizarPostulantes(postulantes, idTaller) {
    const contenedor = document.getElementById("contenedor-postulantes");

    if (postulantes.length === 0) {
        contenedor.innerHTML = `<p class="postulantes-vacio">No hay participantes ni postulantes registrados en este taller.</p>`;
        return;
    }

    let html = `
        <div class="tabla-postulantes-wrapper">
            <table class="tabla-postulantes">
                <thead>
                    <tr>
                        <th>RUT</th>
                        <th>Nombre Completo</th>
                        <th>Correo</th>
                        <th>Teléfono</th>
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
    `;

    postulantes.forEach(p => {
        let badgeClass = "badge-pendiente";
        if (p.estado === 'Aceptado') badgeClass = "badge-aceptado";
        if (p.estado === 'Rechazado') badgeClass = "badge-rechazado";

        html += `
            <tr>
                <td>${p.rut || 'N/A'}</td>
                <td>${p.nombre_completo}</td>
                <td>${p.correo}</td>
                <td>${p.telefono || 'N/A'}</td>
                <td><span class="badge ${badgeClass}">${p.estado}</span></td>
                <td class="acciones-postulante">
        `;

        if (p.estado === 'Pendiente') {
            html += `
                <button class="btn-accion btn-aceptar" onclick="cambiarEstadoPostulante(${p.id_inscripcion}, ${idTaller}, 'aceptar')">
                    ✓ Aceptar
                </button>
                <button class="btn-accion btn-rechazar" onclick="cambiarEstadoPostulante(${p.id_inscripcion}, ${idTaller}, 'rechazar')">
                    ✕ Rechazar
                </button>
            `;
        } else if (p.estado === 'Aceptado') {
            html += `
                <button class="btn-accion btn-rechazar" onclick="cambiarEstadoPostulante(${p.id_inscripcion}, ${idTaller}, 'rechazar')">
                    Rechazar
                </button>
            `;
        } else {
            html += `
                <button class="btn-accion btn-aceptar" onclick="cambiarEstadoPostulante(${p.id_inscripcion}, ${idTaller}, 'aceptar')">
                    Re-Aceptar
                </button>
            `;
        }

        html += `
                </td>
            </tr>
        `;
    });

    html += `
                </tbody>
            </table>
        </div>
    `;

    contenedor.innerHTML = html;
}

/**
 * Cambia el estado de un postulante (Aceptar/Rechazar)
 */
function cambiarEstadoPostulante(idInscripcion, idTaller, accion) {
    const formData = new FormData();
    formData.append("accion", accion);
    formData.append("id_inscripcion", idInscripcion);
    formData.append("id_taller", idTaller);

    fetch("encargado_be/postulantes_be.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(res => {
        if (res.success) {
            cargarPostulantes(idTaller); // Recargar la lista para reflejar los cambios
        } else {
            alert(res.message);
        }
    })
    .catch(err => {
        console.error("Error al cambiar estado:", err);
        alert("Ocurrió un error al procesar la solicitud.");
    });
}