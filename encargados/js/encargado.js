// =========================================
// ABRIR MODAL
// =========================================

function abrirModalTaller() {

    const modal = document.getElementById("modalTaller");

    if (modal) {
        modal.style.display = "flex";
    }

}


// =========================================
// CERRAR MODAL
// =========================================

function cerrarModalTaller() {

    const modal = document.getElementById("modalTaller");

    if (modal) {
        modal.style.display = "none";
    }

}


// =========================================
// CUANDO CARGA LA PÁGINA
// =========================================

document.addEventListener("DOMContentLoaded", function () {


    // =========================================
    // CERRAR MODAL AL HACER CLICK AFUERA
    // =========================================

    const modal = document.getElementById("modalTaller");

    if (modal) {

        modal.addEventListener("click", function (event) {

            if (event.target === modal) {

                cerrarModalTaller();

            }

        });

    }


    // =========================================
    // FORMULARIO CREAR TALLER
    // =========================================

    const formulario = document.getElementById("formCrearTaller");

    if (formulario) {

        formulario.addEventListener("submit", function (event) {

            event.preventDefault();


            // Obtener datos del formulario

            const datos = new FormData(formulario);

            datos.append("accion", "crear");


            // Desactivar botón mientras se procesa

            const boton = formulario.querySelector(
                'button[type="submit"]'
            );

            if (boton) {

                boton.disabled = true;

                boton.textContent = "⏳ Creando...";

            }


            // Enviar datos al backend

            fetch("encargado_be/encargado_be.php", {

                method: "POST",

                body: datos

            })


            // Convertir respuesta a JSON

            .then(function (response) {

                if (!response.ok) {

                    throw new Error(
                        "El servidor respondió con error " +
                        response.status
                    );

                }

                return response.json();

            })


            // Procesar respuesta

            .then(function (data) {

                alert(data.message);


                if (data.success) {

                    formulario.reset();

                    cerrarModalTaller();

                    window.location.reload();

                }

            })


            // Error

            .catch(function (error) {

                console.error(
                    "Error al crear el taller:",
                    error
                );

                alert(
                    "Ocurrió un error al crear el taller. " +
                    "Revisa la consola del navegador."
                );

            })


            // Volver a activar botón

            .finally(function () {

                if (boton) {

                    boton.disabled = false;

                    boton.textContent = "💾 Crear taller";

                }

            });

        });

    }


    // =========================================
    // ESC PARA CERRAR EL MODAL
    // =========================================

    document.addEventListener("keydown", function (event) {

        if (event.key === "Escape") {

            cerrarModalTaller();

        }

    });

});
