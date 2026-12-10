document.addEventListener("DOMContentLoaded", () => {
    const selectorFecha = document.getElementById("fecha-asistencia");
    const inputOculto = document.getElementById("id_taller_oculto");

    const params = new URLSearchParams(window.location.search);
    const idTaller = params.get("id") || (inputOculto ? inputOculto.value : null);

    if (!idTaller || idTaller === "0") {
        console.error("No se detectó un ID de taller válido.");
        return;
    }

    if (selectorFecha && !selectorFecha.value) {
        selectorFecha.value = new Date().toISOString().split("T")[0];
    }

    cargarAsistencia(idTaller, selectorFecha.value);

    selectorFecha.addEventListener("change", () => {
        cargarAsistencia(idTaller, selectorFecha.value);
    });

    const formAsistencia = document.getElementById("form-asistencia");
    if (formAsistencia) {
        formAsistencia.addEventListener("submit", (e) => {
            e.preventDefault();
            guardarAsistencia(idTaller, selectorFecha.value);
        });
    }
});

function cargarAsistencia(idTaller, fecha) {
    const contenedor = document.getElementById("tabla-asistencia-body");
    if (!contenedor) return;

    const formData = new FormData();
    formData.append("accion", "obtener");
    formData.append("id_taller", idTaller);
    formData.append("fecha", fecha);

    fetch("encargado_be/asistencias_be.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(res => {
        if (!res.success) {
            contenedor.innerHTML = `<tr><td colspan="5" style="text-align:center; color:red; padding:15px;">${res.message}</td></tr>`;
            return;
        }
        renderizarTablaAsistencia(res.datos);
    })
    .catch(err => {
        console.error("Error al cargar asistencia:", err);
        contenedor.innerHTML = `<tr><td colspan="5" style="text-align:center; color:red; padding:15px;">Error de conexión con el servidor.</td></tr>`;
    });
}

function renderizarTablaAsistencia(alumnos) {
    const contenedor = document.getElementById("tabla-asistencia-body");

    if (alumnos.length === 0) {
        contenedor.innerHTML = `<tr><td colspan="5" style="text-align:center; padding:20px; color:#666;">No hay participantes aceptados en este taller.</td></tr>`;
        return;
    }

    let html = "";
    alumnos.forEach((a, index) => {
        const esPresente = a.estado_asistencia === "Presente";

        html += `
            <tr>
                <td style="padding:12px; border-bottom:1px solid #eee;">${index + 1}</td>
                <td style="padding:12px; border-bottom:1px solid #eee;">${a.rut || 'N/A'}</td>
                <td style="padding:12px; border-bottom:1px solid #eee;">${a.nombre_completo}</td>
                <td style="padding:12px; border-bottom:1px solid #eee;">${a.correo}</td>
                <td style="padding:12px; border-bottom:1px solid #eee;">
                    <input type="hidden" name="inscripcion_id" value="${a.id_inscripcion}">
                    <div style="display:flex; gap:10px;">
                        <label style="cursor:pointer; padding:6px 12px; border-radius:4px; font-weight:bold; ${esPresente ? 'background:#28a745; color:white;' : 'background:#e0e0e0; color:#333;'}">
                            <input type="radio" name="estado_${a.id_inscripcion}" value="Presente" ${esPresente ? 'checked' : ''} style="display:none;" onchange="actualizarBotonRadio(this)">
                            Presente
                        </label>
                        <label style="cursor:pointer; padding:6px 12px; border-radius:4px; font-weight:bold; ${!esPresente ? 'background:#dc3545; color:white;' : 'background:#e0e0e0; color:#333;'}">
                            <input type="radio" name="estado_${a.id_inscripcion}" value="Ausente" ${!esPresente ? 'checked' : ''} style="display:none;" onchange="actualizarBotonRadio(this)">
                            Ausente
                        </label>
                    </div>
                </td>
            </tr>
        `;
    });

    contenedor.innerHTML = html;
}

function actualizarBotonRadio(radio) {
    const parentContainer = radio.closest('td');
    const labels = parentContainer.querySelectorAll('label');
    
    labels.forEach(lbl => {
        const inp = lbl.querySelector('input');
        if (inp.checked) {
            lbl.style.background = inp.value === 'Presente' ? '#28a745' : '#dc3545';
            lbl.style.color = 'white';
        } else {
            lbl.style.background = '#e0e0e0';
            lbl.style.color = '#333';
        }
    });
}

function guardarAsistencia(idTaller, fecha) {
    const filas = document.querySelectorAll("#tabla-asistencia-body tr");
    const datosAsistencia = [];

    filas.forEach(row => {
        const inputId = row.querySelector("input[name='inscripcion_id']");
        if (!inputId) return;

        const idInscripcion = inputId.value;
        const estadoSeleccionado = row.querySelector(`input[name='estado_${idInscripcion}']:checked`)?.value || "Ausente";

        datosAsistencia.push({
            id_inscripcion: idInscripcion,
            estado: estadoSeleccionado
        });
    });

    const formData = new FormData();
    formData.append("accion", "guardar");
    formData.append("id_taller", idTaller);
    formData.append("fecha", fecha);
    formData.append("asistencias", JSON.stringify(datosAsistencia));

    fetch("encargado_be/asistencias_be.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(res => {
        alert(res.message);
        if (res.success) {
            cargarAsistencia(idTaller, fecha);
        }
    })
    .catch(err => {
        console.error("Error al guardar asistencia:", err);
        alert("Ocurrió un error al guardar la asistencia.");
    });
}
// Listener para el botón de exportación
document.addEventListener("DOMContentLoaded", () => {
    const btnPdf = document.getElementById("btn-exportar-pdf");
    if (btnPdf) {
        btnPdf.addEventListener("click", generarPDFAsistencia);
    }
});

function generarPDFAsistencia() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    // Obtener información del taller y fecha
    const nombreTaller = document.querySelector(".encabezado p strong")?.innerText || "Taller";
    const fechaSeleccionada = document.getElementById("fecha-asistencia")?.value || new Date().toISOString().split("T")[0];
    
    // Obtener datos de la tabla de asistencia
    const filasTabla = document.querySelectorAll("#tabla-asistencia-body tr");
    const filasPDF = [];

    filasTabla.forEach((fila, index) => {
        const celdas = fila.querySelectorAll("td");
        if (celdas.length < 5) return; // Ignora filas vacías o mensajes de error

        const rut = celdas[1].innerText.trim();
        const nombre = celdas[2].innerText.trim();
        const correo = celdas[3].innerText.trim();
        
        // Obtener la opción de asistencia marcada (Presente / Ausente)
        const estadoCheck = fila.querySelector("input[type='radio']:checked")?.value || "Ausente";

        filasPDF.push([index + 1, rut, nombre, correo, estadoCheck]);
    });

    if (filasPDF.length === 0) {
        alert("No hay registros de asistencia para exportar.");
        return;
    }

    // ENCABEZADO DEL PDF
    doc.setFontSize(16);
    doc.setTextColor(30, 41, 59);
    doc.text("Centro Comunitario - Reporte de Asistencia", 14, 20);

    doc.setFontSize(11);
    doc.setTextColor(100, 116, 139);
    doc.text(`Taller: ${nombreTaller}`, 14, 28);
    doc.text(`Fecha del Reporte: ${fechaSeleccionada}`, 14, 34);

    // TABLA DE ASISTENCIA EN EL PDF
    doc.autoTable({
        startY: 42,
        head: [['#', 'RUT', 'Nombre Completo', 'Correo Electrónico', 'Estado']],
        body: filasPDF,
        headStyles: {
            fillColor: [79, 70, 229], // Color Índigo (#4f46e5)
            textColor: [255, 255, 255],
            fontStyle: 'bold'
        },
        alternateRowStyles: {
            fillColor: [248, 250, 252]
        },
        columnStyles: {
            0: { cellWidth: 10 },
            1: { cellWidth: 35 },
            2: { cellWidth: 60 },
            3: { cellWidth: 55 },
            4: { cellWidth: 25, fontStyle: 'bold' }
        },
        didParseCell: function (data) {
            // Colorear el texto de 'Presente' en verde y 'Ausente' en rojo dentro del PDF
            if (data.section === 'body' && data.column.index === 4) {
                if (data.cell.raw === 'Presente') {
                    data.cell.styles.textColor = [21, 128, 61];
                } else {
                    data.cell.styles.textColor = [185, 28, 28];
                }
            }
        }
    });

    // Guardar el documento PDF
    const nombreArchivo = `Reporte_Asistencia_${nombreTaller.replace(/\s+/g, '_')}_${fechaSeleccionada}.pdf`;
    doc.save(nombreArchivo);
}