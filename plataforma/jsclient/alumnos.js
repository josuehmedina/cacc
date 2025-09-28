$(document).ready(function() {
    mostrarAlumnos();
});

let AlumnData = [];

function cargarGrupos(idGrupo){
    const datos = {
        idMov: 8,
        id_curso: idGrupo.value
    };

    fetch('./controller/groups.php', {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(datos)
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === "success") {
            let html = "";
            data.datos.forEach(element => {
                html += `<option value ="${element.Id}">${element.Nombre_grupo}</option`
            });
            document.getElementById("grupo_asignado").innerHTML = html;
        } else {
            throw new Error("Primero debe de asignar un grupo a este curso");
        }
    })
    .catch(error => {
        console.error("Error en la solicitud:", error);

        Swal.fire({
            text: "Primero debe de asignar un grupo a este curso.",
            icon: "error",
            confirmButtonText: "Ok"
        });
    })
}

function abrirValida(id){
    
    let alumno = AlumnData.find(alumno => alumno.Id === id);
    let html = "";

    document.getElementById("idAlum").value = alumno.Id;
    document.getElementById("nombreV").value = alumno.Nombre;
    document.getElementById("correoV").value = alumno.Correo;
    document.getElementById("celularV").value = alumno.Celular;
    document.getElementById("direccionV").value = alumno.Direccion;
    document.getElementById("ciudadV").value = alumno.CIudad;
    document.getElementById("estadoV").value = alumno.Estado;
    document.getElementById("ref1V").value = alumno.Num_ref1;
    document.getElementById("ref2V").value = alumno.Num_ref2;
    document.getElementById("cursoV").value = alumno.IdCurso;
    document.getElementById("concepto_pagoV").value = alumno.Concepto;
    document.getElementById("monto_pagoV").value = alumno.Monto;
    document.getElementById("fecha_pagoV").value = alumno.FechaPago;
    document.getElementById("observaciones_pagoV").value = alumno.Observaciones;
    
    html += `<tr>
                <td>1</td>
                <td>Identificación Oficial</td>
                <td><a href="./elements/alumnos/${alumno.Iden_oficial}" class="fancy2 btn btn-icon btn-bg-success btn-active-color-primary btn-sm me-1 btn-hover">
                <i class="fas fa-eye" style="color: white"></i></a></td>
            </tr>`;
    html += `<tr>
                <td>2</td>
                <td>CURP</td>
                <td><a href="./elements/alumnos/${alumno.Curp}" class="fancy2 btn btn-icon btn-bg-success btn-active-color-primary btn-sm me-1 btn-hover">
                <i class="fas fa-eye" style="color: white"></i></a></td>
            </tr>`;
    html += `<tr>
                <td>3</td>
                <td>Comprobante de Pago</td>
                <td><a href="./elements/alumnos/${alumno.RutaPago}" class="fancy2 btn btn-icon btn-bg-success btn-active-color-primary btn-sm me-1 btn-hover">
                <i class="fas fa-eye" style="color: white"></i></a></td>
            </tr>`;
    
    document.getElementById("docs").innerHTML = html;

    $(".fancy2").fancybox({
        'titlePosition': 'over','titleFormat': 'formatTitle','type': 'iframe',
        'width': '98%','height': '100%','hideOnOverlayClick': false,
        'hideOnContentClick': false,'overlayOpacity': 0.7,'enableEscapeButton': false,
        'openEffect': 'elastic','closeEffect': 'elastic',
        iframe: { preload: false }
    });

    $('#modalValidaAlumno').modal('show');
}

function validaAlumno() {
    btncargar('btnvalida');
    const datos = {
        idMov: 5,
        Id_estatus: 1,
        Id_alumnos: document.getElementById("idAlum").value.trim(),
        Id_cursos: document.getElementById("cursoV").value.trim(),
        Observaciones: document.getElementById("observaciones_pagoV").value.trim(),
    };

    fetch('./controller/alum.php', {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(datos)
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === "ok") {
            Swal.fire({
                title: "¡Éxito!",
                text: "El alumno ha sido validado correctamente.",
                icon: "success",
                confirmButtonText: "Ok"
            }).then(() => {
                $('#modalValidaAlumno').modal('hide');
                mostrarAlumnos();
            });
        } else {
            throw new Error("Error en la validación del alumno");
        }
    })
    .catch(error => {
        console.error("Error en la solicitud:", error);

        Swal.fire({
            text: "No se pudo validar el alumno.",
            icon: "error",
            confirmButtonText: "Ok"
        });
    })
    .finally(() =>{
        btnNoCargar('btnvalida');
    });

}

function correccion(){
    btncargar('btncorrecion');
    const datos = {
        idMov: 6,
        Id_estatus: 5,
        Id_alumnos: document.getElementById("idAlum").value.trim(),
        Observaciones: document.getElementById("observaciones_pagoV").value.trim(),
    };

    fetch('./controller/alum.php', {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(datos)
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === "ok") {
            Swal.fire({
                title: "¡Éxito!",
                text: "Alumno mandado a corrección.",
                icon: "success",
                confirmButtonText: "Ok"
            }).then(() => {
                $('#modalValidaAlumno').modal('hide');
                mostrarAlumnos();
            });
        } else {
            throw new Error("Error en la validación del alumno");
        }
    })
    .catch(error => {
        console.error("Error en la solicitud:", error);

        Swal.fire({
            text: "No se pudo validar el alumno.",
            icon: "error",
            confirmButtonText: "Ok"
        });
    })
    .finally(() =>{
        btnNoCargar('btncorrecion');
    });
}

function abrirModificar(id) {
    let alumno = AlumnData.find(alumno => alumno.Id === id);
    let html = "";

    document.getElementById("idEmp").value = alumno.Id;
    document.getElementById("nombreM").value = alumno.Nombre;
    document.getElementById("correoM").value = alumno.Correo;
    document.getElementById("celularM").value = alumno.Celular;
    document.getElementById("direccionM").value = alumno.Direccion;
    document.getElementById("ciudadM").value = alumno.CIudad;
    document.getElementById("estadoM").value = alumno.Estado;
    document.getElementById("ref1M").value = alumno.Num_ref1;
    document.getElementById("ref2M").value = alumno.Num_ref2;
    document.getElementById("cursoM").value = alumno.IdCurso;
    document.getElementById("concepto_pagoM").value = alumno.Concepto;
    document.getElementById("monto_pagoM").value = alumno.Monto;
    document.getElementById("fecha_pagoM").value = alumno.FechaPago;
    document.getElementById("observaciones_pagoM").value = alumno.Observaciones;
    
    html += `<tr>
                <td>1</td>
                <td>Identificación Oficial</td>
                <td><input type="file" id="ineM" class="file-input" data-type="Iden_oficial" style="margin-top: 2px;"></td>
                <td>
                    <a id="tmine" href="./elements/alumnos/${alumno.Iden_oficial}" class="fancy2 btn btn-icon btn-bg-success btn-active-color-primary btn-sm me-1 btn-hover">
                        <i class="fas fa-eye" style="color: white"></i>
                    </a> 
                </td>
            </tr>`;
    html += `<tr>
                <td>2</td>
                <td>CURP</td>
                <td><input type="file" id="curpM" class="file-input" data-type="Curp" style="margin-top: 2px;"></td>
                <td>
                    <a id="tmcurp" href="./elements/alumnos/${alumno.Curp}" class="fancy2 btn btn-icon btn-bg-success btn-active-color-primary btn-sm me-1 btn-hover">
                        <i class="fas fa-eye" style="color: white"></i>
                    </a>
                </td>
            </tr>`;
    html += `<tr>
                <td>3</td>
                <td>Comprobante de Pago</td>
                <td><input type="file" id="ruta_pagoM" class="file-input" data-type="RutaPago" style="margin-top: 2px;"></td>
                <td>
                    <a id="tmpago" href="./elements/alumnos/${alumno.RutaPago}" class="fancy2 btn btn-icon btn-bg-success btn-active-color-primary btn-sm me-1 btn-hover">
                        <i class="fas fa-eye" style="color: white"></i>
                    </a>
                </td>
            </tr>`;
    
    document.getElementById("docsM").innerHTML = html;

    $(".fancy2").fancybox({
        'titlePosition': 'over','titleFormat': 'formatTitle','type': 'iframe',
        'width': '98%','height': '100%','hideOnOverlayClick': false,
        'hideOnContentClick': false,'overlayOpacity': 0.7,'enableEscapeButton': false,
        'openEffect': 'elastic','closeEffect': 'elastic',
        iframe: { preload: false }
    });

    $('#modalModificarAlumno').modal('show');
}

function guardarModificar() {
    btncargar('btnmodificaralum');
    const sesion = JSON.parse(localStorage.getItem("usuario"));

    const formData = new FormData();
    formData.append("ruta_ine", document.getElementById("ineM").files[0]);
    formData.append("ruta_curp", document.getElementById("curpM").files[0]);
    formData.append("ruta_pago", document.getElementById("ruta_pagoM").files[0]);

    let rutaIne = "";
    let rutaCurp = "";
    let rutaPago = "";

    let pDocumento = document.getElementById("tmine").href.split("/").slice(5).join("/");
    let sDocumento = document.getElementById("tmcurp").href.split("/").slice(5).join("/");
    let tDocumento = document.getElementById("tmpago").href.split("/").slice(5).join("/");

    fetch("./elements/alumnos/uploads.php", {
        method: "POST",
        body: formData
    }).then(response => response.json())
    .then(fileData => {

        if (document.getElementById("ineM").files.length !== 0) {
            rutaIne = fileData.ruta_ine.ruta;
        } else{
            rutaIne = pDocumento;
        }

        if (document.getElementById("curpM").files.length !== 0) {
            rutaCurp = fileData.ruta_curp.ruta;
        } else{
            rutaCurp = sDocumento;
        }

        if (document.getElementById("ruta_pagoM").files.length !== 0) {
            rutaPago = fileData.ruta_pago.ruta;
        } else{
            rutaPago = tDocumento;
        }

        const datosMd = {
            idMov: 3,
            Id: document.getElementById("idEmp").value.trim(),
            Nombre: document.getElementById("nombreM").value.trim(),
            Correo: document.getElementById("correoM").value.trim(),
            Celular: document.getElementById("celularM").value.trim(),
            Direccion: document.getElementById("direccionM").value.trim(),
            Ciudad: document.getElementById("ciudadM").value.trim(),
            Estado: document.getElementById("estadoM").value.trim(),
    
            Num_ref1: document.getElementById("ref1M").value.trim(),
            Num_ref2: document.getElementById("ref2M").value.trim(),
            Iden_oficial: rutaIne,
            Curp: rutaCurp,
            Id_asesor: sesion.idUsuario,
    
            Id_cursos: document.getElementById("cursoM").value.trim(),
            Concepto: document.getElementById("concepto_pagoM").value.trim(),
            Monto: document.getElementById("monto_pagoM").value.trim(),
            FechaPago: document.getElementById("fecha_pagoM").value.trim(), 
            RutaPago: rutaPago,
            Observaciones: document.getElementById("observaciones_pagoM").value.trim(),
        };

        return fetch("./controller/alum.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(datosMd)
        });
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === "ok") {
            Swal.fire({
                title: "¡Éxito!",
                text: "El formulario se envió correctamente.",
                icon: "success",
                confirmButtonText: "Ok"
            }).then(() => {
                stepper.goTo(1);
                toggleSubmitButton();
            });
            $('#modalModificarAlumno').modal('hide');
            mostrarAlumnos();
        } else {
            throw new Error("Error en la base de datos");
        }
    })
    .catch(error => {
        console.error("Error en la solicitud:", error);

        Swal.fire({
            text: "No se pudo guardar el cambio.",
            icon: "error",
            confirmButtonText: "Ok"
        });
    })
    .finally(() =>{
        btnNoCargar('btnmodificaralum');
    });
}

function eliminar(id) {
    Swal.fire({
        title: "¿Está seguro de eliminar el registro?",
        text: "¡No podrás revertir esto!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "Cancelar",
    }).then((result) => {
        if (result.isConfirmed) {
            loadershow();
            fetch('./controller/alum.php', {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ idMov: 4, Id: id })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status) {
                    // mostrarAlumnos();
                    var table = $('#kt_datatable_alumno').DataTable();
                    table.row($("#" + id)).remove().draw(false);
                    Swal.fire("Eliminado!", "Registro eliminado con éxito", "success");
                    loaderhide();
                } else {
                    Swal.fire("Error!", "No se pudo eliminar el registro", "error");
                    loaderhide();
                }
            })
            .catch(error => {
                console.error("Error en la solicitud:", error);
                Swal.fire("Error!", "No se pudo eliminar el registro", "error");
                loaderhide();
            });
        }
    });
}

async function mostrarAlumnos() {
    const sesion = JSON.parse(localStorage.getItem("usuario"));
    let idUser = sesion.tipoUsuario === "Asesor" ? sesion.idUsuario : 0;

    loadershow();

    // Eliminar DataTable si ya está inicializado
    if ($.fn.dataTable.isDataTable('#kt_datatable_alumno')) {
        $('#kt_datatable_alumno').DataTable().destroy();
    }

    try {
        const response = await fetch('./controller/alum.php', {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ idMov: 2, idAsesor: idUser })
        });

        const data = await response.json();

        const html = data.datos.map((element, index) => {
            const { Id, Nombre, Celular, nombre_cursos, Observaciones, Color, Nom, EstatusNombre } = element;
            const counter = index + 1;
            const userRole = sesion.tipoUsuario;
            let buttons = '';

            // Lógica de botones según el tipo de usuario
            if (userRole === "Validación") {
                buttons = `<a href="javascript:;" onclick="abrirValida(${Id})" class="btn btn-icon btn-bg-primary btn-active-color-primary btn-sm me-1 btn-hover">
                            <i class="fas fa-check" style="color: white"></i>
                          </a>`;
            } else if (userRole === "Asesor") {
                buttons = `<a href="javascript:;" onclick="abrirModificar(${Id})" class="btn btn-icon btn-bg-success btn-active-color-primary btn-sm me-1 btn-hover">
                            <i class="fas fa-edit" style="color: white"></i>
                          </a>
                          <a href="javascript:;" onclick="eliminar(${Id})" class="btn btn-icon btn-bg-danger btn-active-color-primary btn-sm me-1 btn-hover">
                            <i class="fas fa-trash" style="color: white"></i>
                          </a>`;
            } else if (["Administrativo", "ROOT"].includes(userRole)) {
                buttons = `<a href="javascript:;" onclick="abrirValida(${Id})" class="btn btn-icon btn-bg-primary btn-active-color-primary btn-sm me-1 btn-hover">
                            <i class="fas fa-check" style="color: white"></i>
                          </a>
                          <a href="javascript:;" onclick="abrirModificar(${Id})" class="btn btn-icon btn-bg-success btn-active-color-primary btn-sm me-1 btn-hover">
                            <i class="fas fa-edit" style="color: white"></i>
                          </a>
                          <a href="javascript:;" onclick="eliminar(${Id})" class="btn btn-icon btn-bg-danger btn-active-color-primary btn-sm me-1 btn-hover">
                            <i class="fas fa-trash" style="color: white"></i>
                          </a>`;
            }

            return `<tr id="${Id}">
                        <td>${counter}</td>
                        <td><b>Nombre:</b> ${Nombre || ''} <br>
                            <b>Celular:</b> ${Celular || ''} 
                        </td>
                        <td>${nombre_cursos || ''}</td>
                        <td>${Observaciones || ''}</td>
                        <td><span style="background-color: ${Color}; color: white; border-radius: 5px; padding: 2px 5px; font-size: 16px;"><b>${EstatusNombre || ''}</b></span></td>
                        <td style="width: 150px">${buttons}</td>
                    </tr>`;
        }).join(""); // Concatenar todo el HTML generado en un solo string

        AlumnData = data.datos;
        document.getElementById("datos").innerHTML = html;

        // Inicializar DataTable después de actualizar los datos
        let table = $("#kt_datatable_alumno").DataTable({
            language: {
                zeroRecords: "No se encontraron datos disponibles",
                emptyTable: "No hay registros en la tabla", 
                info: "_TOTAL_ Registros",
                infoEmpty: "0 Registros"
            },
            lengthChange: false,
            responsive: true,
            dom: "<'row mb-2'<'col-sm-6 d-flex align-items-center justify-conten-start dt-toolbar'l>" +
                 "<'col-sm-6 d-flex align-items-center justify-content-end dt-toolbar'>>" +
                 "<'table-responsive'tr>" +
                 "<'row'<'col-sm-12 col-md-5 d-flex align-items-center justify-content-center justify-content-md-start'i>" +
                 "<'col-sm-12 col-md-7 d-flex align-items-center justify-content-center justify-content-md-end'p>>"
        });

        $('#miBuscador').on('keyup', function () {
            table.search(this.value).draw();
        });

        loaderhide();

    } catch (error) {
        document.getElementById("datos").innerHTML = '<tr><td colspan="6">No es posible cargar los datos</td></tr>';
        loaderhide();
        console.error("Error en la solicitud:", error);
    }
}

document.addEventListener("change", function (event) {
    if (event.target.classList.contains("file-input")) {
        let fileInput = event.target;
        let file = fileInput.files[0];

        if (file) {
            let reader = new FileReader();
            reader.onload = function (e) {
                let previewContainer = fileInput.nextElementSibling;
                let resultContainer = previewContainer.nextElementSibling;
                previewContainer.innerHTML = `<img src="${e.target.result}" alt="Imagen" style="max-width: 100px; max-height: 100px;">`;
                resultContainer.innerHTML = `<p>Nombre: ${file.name}</p><p>Tamaño: ${(file.size / 1024).toFixed(2)} KB</p>`;
            };
            reader.readAsDataURL(file);
        }
    }
});