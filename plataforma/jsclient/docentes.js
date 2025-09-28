$(document).ready(function() {
    mostrarDocentes();
});

let docenteData = [];

function actualizarDocente(id) {
    const docente = docenteData.find(doc => doc.Id === id);
    
    if (docente) {
        document.getElementById("idDocente").value = docente.Id;
        document.getElementById("nombreA").value = docente.Nombre;
        document.getElementById("correoA").value = docente.Correo;
        document.getElementById("telefonoA").value = docente.Telefono;
        document.getElementById("residenciaA").value = docente.Residencia;
        document.getElementById("especialidadA").value = docente.Especialidad;   
        document.getElementById("fechaIngresoA").value = docente.Fecha_ingreso;
        document.getElementById("estatusA").value = docente.Id_estatus;
    }

    $('#modalDocenteActualizar').modal('show');
}

function guardarActualizarDocente(){
    btncargar('btnguardarDocenteA');
    const datos = {
        idMov: 4,
        idDocente: document.getElementById("idDocente").value.trim(),
        Nombre: document.getElementById("nombreA").value.trim(),
        Correo: document.getElementById("correoA").value.trim(),
        Telefono: document.getElementById("telefonoA").value.trim(),
        Residencia: document.getElementById("residenciaA").value.trim(),
        Especialidad: document.getElementById("especialidadA").value.trim(),
        Fecha_ingreso: document.getElementById("fechaIngresoA").value.trim(),
        Id_estatus: document.getElementById("estatusA").value.trim()
    }

    fetch("./controller/teachers.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify(datos)
    })
        .then(response => response.json())
        .then(data => {
            if (data.status === "ok") {
                Swal.fire('Éxito', 'Docente actualizado exitosamente.', 'success');
                mostrarDocentes();
            } else {
                Swal.fire('Error', 'No se pudo actualizar el docente: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error("Error:", error);
            Swal.fire('Error', 'Ocurrió un error al actualizar el docente.', 'error');
        })
        .finally(() => {
            $('#modalDocenteActualizar').modal('hide');
            btnNoCargar('btnguardarDocenteA');
        });
}

function eliminar(id) {
    Swal.fire({
        title: '¿Estás seguro?',
        text: "¡No podrás recuperar este docente!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, eliminarlo'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('./controller/teachers.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ idMov: 3, idDocente: id })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === "success") {
                    Swal.fire('Eliminado', 'El docente ha sido eliminado.', 'success');
                    mostrarDocentes();
                } else {
                    Swal.fire('Error', 'No se pudo eliminar el docente: ' + data.message, 'error');
                }
            })
            .catch(error => {
                console.error("Error:", error);
                Swal.fire('Error', 'Ocurrió un error al eliminar el docente.', 'error');
            });
        }
    });
}

function nuevoDocente(){
    btncargar('btnguardarDocente');
    const datos = {
        idMov: 1,
        Nombre: document.getElementById("nombre").value.trim(),
        Correo: document.getElementById("correo").value.trim(),
        Telefono: document.getElementById("telefono").value.trim(),
        Residencia: document.getElementById("residencia").value.trim(),
        Especialidad: document.getElementById("especialidad").value.trim(),
        Fecha_ingreso: document.getElementById("fechaIngreso").value.trim(),
        Id_estatus: document.getElementById("estatus").value.trim()
    }

    fetch("./controller/teachers.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify(datos)
    })
        .then(response => response.json())
        .then(data => {
            if (data.status === "ok") {
                Swal.fire('Éxito', 'Docente registrado exitosamente.', 'success');
                mostrarDocentes();
            } else {
                Swal.fire('Error', 'No se pudo registrar el docente: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error("Error:", error);
            Swal.fire('Error', 'Ocurrió un error al registrar el docente: ' + data.message, 'error');
        })
        .finally(() => {
            $('#modalDocente').modal('hide');
            btnNoCargar('btnguardarDocente');
        });
}

function mostrarDocentes() {
    loadershow();

    // Eliminar DataTable si ya está inicializado
    if ($.fn.dataTable.isDataTable('#kt_datatable_docentes')) {
        $('#kt_datatable_docentes').DataTable().destroy();
    }

    fetch('./controller/teachers.php',{
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ idMov: 2})
    })
        .then(response => response.json())
        .then(data => {
            let html = '';
            let status = '';

            data.datos.forEach(item => {
                if(item.Id_estatus == 1) {
                    status = `<span class="badge bg-success">Activo</span>`;
                } else {
                    status = `<span class="badge bg-danger">Baja</span>`;
                }

                const fecha = new Date(item.Fecha_ingreso);
                const dia = String(fecha.getDate()).padStart(2, '0');
                const mes = String(fecha.getMonth() + 1).padStart(2, '0');
                const anio = fecha.getFullYear();

                html += `
                        <tr>
                            <td>${item.Id}</td>
                            <td>${item.Nombre}</td>
                            <td>${item.Telefono}</td>
                            <td>${item.Residencia}</td>
                            <td>${item.Especialidad}</td>
                            <td>${dia}-${mes}-${anio}</td>
                            <td>${status}</td>
                            <td>
                                <a href="javascript:;" onclick="actualizarDocente(${item.Id})" class="btn btn-icon btn-bg-primary btn-active-color-primary btn-sm me-1 btn-hover">
                                    <i class="fas fa-edit" style="color: white"></i>
                                </a>
                                <a href="javascript:;" onclick="eliminar(${item.Id})" class="btn btn-icon btn-bg-danger btn-active-color-primary btn-sm me-1 btn-hover">
                                    <i class="fas fa-trash" style="color: white"></i>
                                </a>
                            </td>
                        </tr>
                    `;
            });

            docenteData = data.datos;
            document.getElementById("datos").innerHTML = html;

            // Inicializar DataTable después de actualizar los datos
            let table = $("#kt_datatable_docentes").DataTable({
                language: {
                    zeroRecords: "No se encontraron datos disponibles",
                    info: "_TOTAL_ Registros",
                    search: "Buscar:"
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
        })
        .catch(error => {
            loaderhide();
            document.getElementById("datos").innerHTML = '<tr><td colspan="7">No es posible cargar los datos</td></tr>';
            console.error('Error al cargar las clases:', error);
        });
}