// =========================================
// ABRIR MODAL EDITAR
// =========================================

function abrirModalEditar() {

    const modal = document.getElementById("modalEditar");

    if (modal) {
        modal.style.display = "flex";
    }
}


// =========================================
// ABRIR MODAL ESTADO
// =========================================

function abrirModalEstado() {

    const modal = document.getElementById("modalEstado");

    if (modal) {
        modal.style.display = "flex";
    }
}


// =========================================
// CERRAR MODAL
// =========================================

function cerrarModal(idModal) {

    const modal = document.getElementById(idModal);

    if (modal) {
        modal.style.display = "none";
    }
}


// =========================================
// CERRAR AL HACER CLIC FUERA
// =========================================

document.addEventListener("DOMContentLoaded", function () {

    const modales = document.querySelectorAll(".modal");

    modales.forEach(function (modal) {

        modal.addEventListener("click", function (event) {

            if (event.target === modal) {

                modal.style.display = "none";
            }

        });

    });


    // =========================================
    // FORMULARIO EDITAR
    // =========================================

    const formEditar = document.getElementById("formEditar");

    if (formEditar) {

        formEditar.addEventListener(
            "submit",
            function (event) {

                event.preventDefault();


                const datos = new FormData(formEditar);

                datos.append(
                    "accion",
                    "editar"
                );


                fetch(
                    "encargado_be/taller_be.php",
                    {
                        method: "POST",
                        body: datos
                    }
                )

                .then(function (response) {

                    return response.json();

                })

                .then(function (data) {

                    alert(data.message);


                    if (data.success) {

                        cerrarModal(
                            "modalEditar"
                        );

                        window.location.reload();
                    }

                })

                .catch(function (error) {

                    console.error(
                        "Error:",
                        error
                    );

                    alert(
                        "Ocurrió un error al actualizar el taller."
                    );

                });

            }
        );

    }


    // =========================================
    // FORMULARIO ESTADO
    // =========================================

    const formEstado = document.getElementById("formEstado");

    if (formEstado) {

        formEstado.addEventListener(
            "submit",
            function (event) {

                event.preventDefault();


                const datos = new FormData(formEstado);

                datos.append(
                    "accion",
                    "estado"
                );


                fetch(
                    "encargado_be/taller_be.php",
                    {
                        method: "POST",
                        body: datos
                    }
                )

                .then(function (response) {

                    return response.json();

                })

                .then(function (data) {

                    alert(data.message);


                    if (data.success) {

                        cerrarModal(
                            "modalEstado"
                        );

                        window.location.reload();
                    }

                })

                .catch(function (error) {

                    console.error(
                        "Error:",
                        error
                    );

                    alert(
                        "Ocurrió un error al cambiar el estado."
                    );

                });

            }
        );

    }

});


// =========================================
// ELIMINAR TALLER
// =========================================

function eliminarTaller(idTaller) {

    const confirmar = confirm(
        "¿Estás seguro de que deseas eliminar este taller?\n\nEsta acción no se puede deshacer."
    );


    if (!confirmar) {
        return;
    }


    const datos = new FormData();

    datos.append(
        "accion",
        "eliminar"
    );

    datos.append(
        "id_taller",
        idTaller
    );


    fetch(
        "encargado_be/taller_be.php",
        {
            method: "POST",
            body: datos
        }
    )

    .then(function (response) {

        return response.json();

    })

    .then(function (data) {

        alert(data.message);


        if (data.success) {

            window.location.href =
                "encargado.php";
        }

    })

    .catch(function (error) {

        console.error(
            "Error:",
            error
        );

        alert(
            "Ocurrió un error al eliminar el taller."
        );

    });
}