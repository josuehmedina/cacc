document.addEventListener("DOMContentLoaded", function () {
    let modal = document.querySelector("#kt_modal_create_app");
    let stepperElement = document.querySelector("#kt_modal_create_app_stepper");
    let form = document.querySelector("#kt_modal_create_app_form");
    let submitButton = stepperElement.querySelector('[data-kt-stepper-action="submit"]');
    let nextButton = stepperElement.querySelector('[data-kt-stepper-action="next"]');
    let stepper = new KTStepper(stepperElement);

    const totalSteps = stepperElement.querySelectorAll("[data-kt-stepper-element='nav']").length;

    stepper.on("kt.stepper.next", function (e) {
        let currentStep = e.getCurrentStepIndex() - 1;

        if (validateStep(currentStep)) {
            e.goNext();
            KTUtil.scrollTop();
            toggleSubmitButton();
        } else {
            Swal.fire({
                text: "Por favor, completa correctamente todos los campos antes de continuar.",
                icon: "error",
                confirmButtonText: "Entendido",
                customClass: { confirmButton: "btn btn-light" },
            });
        }
    });

    stepper.on("kt.stepper.previous", function (e) {
        e.goPrevious();
        KTUtil.scrollTop();
        toggleSubmitButton();
    });

    submitButton.addEventListener("click", function (e) {
        e.preventDefault();
        const sesion = JSON.parse(localStorage.getItem("usuario"));

        if (validateStep(totalSteps - 1)) {
            submitButton.disabled = true;
            submitButton.setAttribute("data-kt-indicator", "on");
        
            const formData = new FormData();
            formData.append("ruta_ine", document.getElementById("ruta_ine").files[0]);
            // formData.append("ruta_curp", document.getElementById("ruta_curp").files[0]);
            formData.append("ruta_pago", document.getElementById("ruta_pago").files[0]);
        
            // Primero subimos los archivos
            fetch("././elements/alumnos/uploads.php", {
                method: "POST",
                body: formData
            })
            .then(response => response.json())
            .then(fileData => {
                if (fileData.ruta_ine.status !== "ok" || 
                    // fileData.ruta_curp.status !== "ok" || 
                    fileData.ruta_pago.status !== "ok") {
                    throw new Error("Error al subir archivos");
                }
        
                // Ahora usamos las rutas devueltas por el servidor
                const datos = {
                    idMov: 1,
                    Nombre:    document.getElementById("nombre").value.trim(),
                    Correo:    document.getElementById("correo").value.trim(),
                    Celular:   document.getElementById("celular").value.trim(),
                    Direccion: document.getElementById("direccion").value.trim(),
                    Ciudad:    document.getElementById("ciudad").value.trim(),
                    Estado:    document.getElementById("estado").value.trim(),
        
                    Num_ref1:     document.getElementById("ref1").value.trim(),
                    Num_ref2:     document.getElementById("ref2").value.trim(),
                    Iden_oficial: fileData.ruta_ine.ruta,
                    Curp:         document.getElementById("ruta_curp").value.trim(),
                    Id_asesor:    sesion.idUsuario,
        
                    Id_cursos:     document.getElementById("curso_pago").value.trim(),
                    Id_grupos:     document.getElementById("grupo_asignado").value.trim(),
                    Concepto:      document.getElementById("concepto_pago").value.trim(),
                    Monto:         document.getElementById("monto_pago").value.trim(),
                    Beca:          document.getElementById("monto_beca").value.trim(),
                    FechaPago:     document.getElementById("fecha_pago").value.trim(),
                    RutaPago:      fileData.ruta_pago.ruta,
                    Observaciones: document.getElementById("observaciones_pago").value.trim()
                };
        
                return fetch("././controller/alum.php", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify(datos)
                });
            })
            .then(response => response.json())
            .then(data => {
                submitButton.removeAttribute("data-kt-indicator");
                submitButton.disabled = false;
        
                if (data.status === "ok") {
                    Swal.fire({
                        title: "¡Éxito!",
                        text: "El formulario se envió correctamente.",
                        icon: "success",
                        confirmButtonText: "Ok"
                    }).then(() => {
                        form.reset();
                        stepper.goTo(1);
                        toggleSubmitButton();
                    });
                    $(modal).modal('hide');
                    mostrarAlumnos();
                } else {
                    throw new Error("Error en la base de datos");
                }
            })
            .catch(error => {
                console.error("Error en la solicitud:", error);
                submitButton.removeAttribute("data-kt-indicator");
                submitButton.disabled = false;
                Swal.fire({
                    text: "Ocurrió un error inesperado. Inténtalo más tarde.",
                    icon: "error",
                    confirmButtonText: "Entendido"
                });
            });
        } else {
            Swal.fire({
                text: "Asegúrate de llenar correctamente todos los campos antes de enviar.",
                icon: "error",
                confirmButtonText: "Ok, entendido"
            });
        }
        
    });

    function toggleSubmitButton() {
        let isLastStep = stepper.getCurrentStepIndex() === totalSteps;
        submitButton.style.display = isLastStep ? "inline-block" : "none";
        nextButton.style.display = isLastStep ? "none" : "inline-block";
    }

    function validateStep(stepIndex) {
        switch (stepIndex) {
            case 0: return validateStep1();
            case 1: return validateStep2();
            case 2: return validateStep3();
            case 3: return true;
            default: return false;
        }
    }

    function validateStep1() {
        return (
            validateField("#nombre") &&
            validateEmail("#correo") &&
            validatePhone("#celular")
            // validateField("#direccion") &&
            // validateField("#ciudad") &&
            // validateField("#estado")
        );
    }

    function validateStep2() {
        return (
            validateField("#ref1") &&
            validateField("#ref2")
        );
    }

    function validateStep3() {
        return (
            validateSelect("#curso_pago") &&
            validateSelect("#concepto_pago") &&
            validateField("#monto_pago") &&
            validateField("#fecha_pago")
        );
    }

    function validateField(selector) {
        let field = document.querySelector(selector);
        if (!field || field.value.trim() === "") {
            field.classList.add("is-invalid");
            return false;
        }
        field.classList.remove("is-invalid");
        return true;
    }

    function validateEmail(selector) {
        let field = document.querySelector(selector);
        let regex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        if (!field || !regex.test(field.value.trim())) {
            field.classList.add("is-invalid");
            return false;
        }
        field.classList.remove("is-invalid");
        return true;
    }

    function validatePhone(selector) {
        let field = document.querySelector(selector);
        let regex = /^[0-9]{10}$/;
        if (!field || !regex.test(field.value.trim())) {
            field.classList.add("is-invalid");
            return false;
        }
        field.classList.remove("is-invalid");
        return true;
    }

    function validateSelect(selector) {
        let field = document.querySelector(selector);
        if (!field || field.value === "0" || field.value === "Seleccione") {
            field.classList.add("is-invalid");
            return false;
        }
        field.classList.remove("is-invalid");
        return true;
    }

    function validateFileInput(selector) {
        let fields = document.querySelectorAll(selector);
        for (let field of fields) {
            if (!field.files.length) {
                field.classList.add("is-invalid");
                return false;
            }
            field.classList.remove("is-invalid");
        }
        return true;
    }

    toggleSubmitButton();
});
