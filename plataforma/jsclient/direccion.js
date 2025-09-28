$(document).ready(function() {
    mostrarDirectivos();
    traerUsuarios();
});

let directivoData = [];

async function traerUsuarios() {
    const response = await fetch('controller/user.php', {
        method: "POST", headers: { "Content-Type": "application/json" }, body: JSON.stringify({ idMov: 0 })
    });
    
    const data = await response.json();
    let options = '<option value="" disabled selected>Seleccione un usuario</option>';
    data.forEach(user => {
        options += `<option value="${user.Id}">${user.Nombre}</option>`;
    });
    document.getElementById("nombre").innerHTML = options;
    document.getElementById("nombreA").innerHTML = options;

    $('#nombre').select2({ dropdownParent: $('#modalDirectivo') });
}

// NUEVO DIRECTIVO
function nuevoDirectivo(){
    btncargar('btnguardarDirectivo');
    const datos = {
        idMov: 1,
        Usuarios_id:   document.getElementById("nombre").value.trim(),
        Nombre:        $("#nombre option:selected").text().trim(),
        Telefono:      document.getElementById("telefono").value.trim(),
        Activo:        document.getElementById("estatus").value.trim(),
        Fecha_ingreso: document.getElementById("fechaIngreso").value.trim(),
    }

    fetch("./controller/direct.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify(datos)
    })
        .then(response => response.json())
        .then(data => {
            if (data.status === "ok") {
                Swal.fire('Éxito', 'Directivo registrado exitosamente.', 'success');
                mostrarDirectivos();
            } else {
                Swal.fire('Error', 'No se pudo registrar el Directivo: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error("Error:", error);
            Swal.fire('Error', 'Ocurrió un error al registrar el Directivo: ' + data.message, 'error');
        })
        .finally(() => {
            $('#modalDirectivo').modal('hide');
            btnNoCargar('btnguardarDirectivo');
        });
}

// MOSTRAR DIRECTIVOS
function mostrarDirectivos() {
    loadershow();

    // Eliminar DataTable si ya está inicializado
    if ($.fn.dataTable.isDataTable('#kt_datatable_direccion')) {
        $('#kt_datatable_direccion').DataTable().destroy();
    }

    fetch('./controller/direct.php',{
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
                if(item.activo == 1) {
                    status = `<span class="badge bg-success text-white">Activo</span>`;
                } else {
                    status = `<span class="badge bg-danger text-white">Baja</span>`;
                }

                const fecha = new Date(item.fecha_alta);
                const dia = String(fecha.getDate()).padStart(2, '0');
                const mes = String(fecha.getMonth() + 1).padStart(2, '0');
                const anio = fecha.getFullYear();

                html += `
                        <tr>
                            <td>${item.id}</td>
                            <td>${item.nombre}</td>
                            <td>${item.telefono}</td>
                            <td>${dia}-${mes}-${anio}</td>
                            <td>${status}</td>
                            <td>
                                <a href="javascript:;" onclick="actualizarDirectivos(${item.id})" class="btn btn-icon btn-bg-primary btn-active-color-primary btn-sm me-1 btn-hover">
                                    <i class="fas fa-edit" style="color: white"></i>
                                </a>
                                <a href="javascript:;" onclick="eliminar(${item.id})" class="btn btn-icon btn-bg-danger btn-active-color-primary btn-sm me-1 btn-hover">
                                    <i class="fas fa-trash" style="color: white"></i>
                                </a>
                            </td>
                        </tr>
                    `;
            });

            directivoData = data.datos;
            document.getElementById("datos").innerHTML = html;

            // Inicializar DataTable después de actualizar los datos
            let table = $("#kt_datatable_direccion").DataTable({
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

// ACTUALIZAR DIRECTIVO
function actualizarDirectivos(id) {
    const directivo = directivoData.find(doc => doc.id === id);
    
    if (directivo) {
        document.getElementById("idDirectivo").value   = directivo.id;
        document.getElementById("nombreA").value       = directivo.usuarios_id;
        document.getElementById("telefonoA").value     = directivo.telefono;
        document.getElementById("estatusA").value      = directivo.activo;

        const fecha = new Date(directivo.fecha_alta);
                const dia = String(fecha.getDate()).padStart(2, '0');
                const mes = String(fecha.getMonth() + 1).padStart(2, '0');
                const anio = fecha.getFullYear();

        document.getElementById("fechaIngresoA").value = `${anio}-${mes}-${dia}`;
    }

    $('#modalDirectivoActualizar').modal('show');
    $('#nombreA').select2({ dropdownParent: $('#modalDirectivoActualizar') });
}

function guardarActualizarDirectivo(){
    btncargar('btnActualizarDirectivo');
    const datos = {
        idMov: 4,
        idDirectivo:   document.getElementById("idDirectivo").value.trim(),
        Usuarios_id:   document.getElementById("nombreA").value.trim(),
        Nombre:        $("#nombreA option:selected").text().trim(),
        Telefono:      document.getElementById("telefonoA").value.trim(),
        Activo:        document.getElementById("estatusA").value.trim(),
        Fecha_ingreso: document.getElementById("fechaIngresoA").value.trim(),
    }

    fetch("./controller/direct.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify(datos)
    })
        .then(response => response.json())
        .then(data => {
            if (data.status === "ok") {
                Swal.fire('Éxito', 'Directivo actualizado exitosamente.', 'success');
                mostrarDirectivos();
            } else {
                Swal.fire('Error', 'No se pudo actualizar el Directivo: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error("Error:", error);
            Swal.fire('Error', 'Ocurrió un error al actualizar el Directivo.', 'error');
        })
        .finally(() => {
            $('#modalDirectivoActualizar').modal('hide');
            btnNoCargar('btnActualizarDirectivo');
        });
}

// ELIMINAR DIRECTIVO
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
            fetch('./controller/direct.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ idMov: 3, idDirectivo: id })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === "success") {
                    Swal.fire('Eliminado', 'El Directivo ha sido eliminado.', 'success');
                    mostrarDirectivos();
                } else {
                    Swal.fire('Error', 'No se pudo eliminar el Directivo: ' + data.message, 'error');
                }
            })
            .catch(error => {
                console.error("Error:", error);
                Swal.fire('Error', 'Ocurrió un error al eliminar el Directivo.', 'error');
            });
        }
    });
}



