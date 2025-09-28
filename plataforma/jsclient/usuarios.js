$(document).ready(function() {
    mostrarUsuarios();
    verPermisos();
});

let todosUser = [];

function eliminarUser(id){
    Swal.fire({
        title: '¿Estás seguro?',
        text: "¡No podrás recuperar este Usuario!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, eliminarlo'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('./controller/user.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ idMov: 3, Id: id })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === "ok") {
                    Swal.fire('Eliminado', 'El usuario ha sido eliminado.', 'success');
                    mostrarUsuarios();
                } else {
                    Swal.fire('Error', 'No se pudo eliminar el usuario: ' + data.message, 'error');
                }
            })
            .catch(error => {
                console.error("Error:", error);
                Swal.fire('Error', 'Ocurrió un error al eliminar el usuario.', 'error');
            });
        }
    });
}

function abrirEditar(id) {
    const usuario = todosUser.find(user => user.Id === id);

    document.getElementById("idUsuario").value = usuario.Id;
    document.getElementById("nombreUP").value = usuario.Nombre;
    document.getElementById("userUP").value = usuario.Usuario;
    document.getElementById("passUP").value = usuario.Password;
    document.getElementById("activoUP").value = usuario.Activo;
    document.getElementById("fechaAltaUP").value = usuario.Fecha_alta;
    document.getElementById("tipoUsuarioUP").value = usuario.Id_tipo_usuario;

    $("#modalUpdateUsuario").modal('show');

    verPermisosUP().then(() => {
        if (usuario.Permisos && Array.isArray(usuario.Permisos)) {
            document.querySelectorAll('#todosPermisosUP input[type="checkbox"]').forEach(cb => cb.checked = false);

            usuario.Permisos.forEach(permiso => {
                const checkbox = document.getElementById('permisoUP_' + permiso.Id_menu);
                if (checkbox) checkbox.checked = true;
            });
        }
    });
}

function guardarEditar() {
    btncargar('btnUpdateUser');
    // Obtener texto del tipo usuario si lo necesitas
    const tipoUsuarioText = document.getElementById("tipoUsuarioUP").selectedOptions[0]?.text || '';

    // Obtener permisos marcados
    const permisosSeleccionados = Array.from(document.querySelectorAll('#todosPermisosUP input[type="checkbox"]:checked'))
        .map(checkbox => ({ Id_menu: checkbox.value }));

    let activoValue = document.getElementById("activoUP").value;
        activoValue = activoValue === "" ? null : parseInt(activoValue, 10);

    const datos = {
        idMov: 2,
        Id: document.getElementById("idUsuario").value,
        Nombre: document.getElementById("nombreUP").value,
        Usuario: document.getElementById("userUP").value,
        Password: document.getElementById("passUP").value,
        Activo: activoValue,
        fechaAlta: document.getElementById("fechaAltaUP").value,
        Id_tipo_usuario: document.getElementById("tipoUsuarioUP").value,
        Tipo_usuario_text: tipoUsuarioText,
        Ruta_foto: '',
        Permisos: permisosSeleccionados
    };

    fetch("controller/user.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(datos)
    })
    .then(response => response.json())
    .then(res => {
        if (res.status === "ok") {
            Swal.fire('Éxito', 'Usuario actualizado correctamente.', 'success');
            $("#modalUpdateUsuario").modal('hide');
            mostrarUsuarios();
        } else {
            console.error(res.message);
            Swal.fire('Error', 'Error al actualizar usuario:' + res.message, 'error');
        }
    })
    .catch(error => {
        console.error("Error en la solicitud:", error);
        Swal.fire('Error', 'Error en la solicitud.', 'error');
    })
    .finally(() => {
        btnNoCargar('btnUpdateUser');
    });
}

function selectCombos(){
    let tipoUsuario = document.getElementById("tipoUsuario");

    if (tipoUsuario) {
        document.querySelectorAll('#todosPermisos input[type="checkbox"]').forEach(cb => cb.checked = false);

        // Define los permisos por tipo de usuario
        const permisosPorTipo = {
            '1': [1, 5, 10, 11],                               //administrativo
            '2': [1, 4, 4],                                    //docente
            '3': [1, 2, 7, 13, 14],                            //alumno
            '4': [1, 3, 4, 5, 8, 9, 10, 11, 12],               //root 
            '5': [1, 2, 3, 4, 5, 6, 7, 9, 10, 11, 12, 13, 14], //todos
            '6': [1, 10],                                      //asesor
            '7': [1, 10]                                       //validacion                                       
        };

        const seleccionados = permisosPorTipo[tipoUsuario.value] || [];
        seleccionados.forEach(idPermiso => {
            const checkbox = document.getElementById('permiso_' + idPermiso);
            if (checkbox) checkbox.checked = true;
        });
    }
}

function selectCombosUP(){
    let tipoUsuario = document.getElementById("tipoUsuarioUP");

    if (tipoUsuario) {
        document.querySelectorAll('#todosPermisosUP input[type="checkbox"]').forEach(cb => cb.checked = false);

        // Define los permisos por tipo de usuario
        const permisosPorTipo = {
            '1': [1, 5, 10, 11],                               //administrativo
            '2': [1, 4, 4],                                    //docente
            '3': [1, 2, 7, 13, 14],                            //alumno
            '4': [1, 3, 4, 5, 8, 9, 10, 11, 12],               //root 
            '5': [1, 2, 3, 4, 5, 6, 7, 9, 10, 11, 12, 13, 14], //todos
            '6': [1, 10],                                      //asesor
            '7': [1, 10]                                       //validacion                                       
        };

        const seleccionados = permisosPorTipo[tipoUsuario.value] || [];
        seleccionados.forEach(idPermiso => {
            const checkbox = document.getElementById('permisoUP_' + idPermiso);
            if (checkbox) checkbox.checked = true;
        });
    }
}

function nuevoUsuario() {
    btncargar('btnNuevoUser');
    const permisosAplicados = Array.from(document.querySelectorAll('#todosPermisos input[type="checkbox"]:checked'))
        .map(checkbox => ({ Id_menu: checkbox.value }));

    const nuevoUsuario = {
        idMov:             1,
        Nombre:            document.getElementById("nombre").value.trim(),
        Usuario:           document.getElementById("user").value.trim(),
        Password:          document.getElementById("pass").value.trim(),
        Activo:            document.getElementById("activo").value.trim(),
        fechaAlta:         document.getElementById("fechaAlta").value.trim(),
        Id_tipo_usuario:   document.getElementById("tipoUsuario").value.trim(),
        Tipo_usuario_text: $('#tipoUsuario option:selected').text(),
        Ruta_foto:         "", 
        Permisos:          permisosAplicados
    };

    $.ajax({
        url: 'controller/user.php',
        type: 'POST',
        contentType: 'application/json', 
        data: JSON.stringify(nuevoUsuario),
        dataType: 'json',
        success: function(response) {
            btnNoCargar('btnNuevoUser');
            if (response.status === "ok") {
                Swal.fire('Éxito', 'Usuario registrado exitosamente.', 'success');
                $("#modalNuevoUsuario").modal('hide');
                mostrarUsuarios();
            } else {
                alert('Error al crear el usuario');
                Swal.fire('Error', 'Error al crear el usuario', 'error');
            }
        },
        error: function(jqXHR, textStatus, errorThrown) {
            btnNoCargar('btnNuevoUser');
            console.error('Error en la solicitud:', textStatus, errorThrown);
            Swal.fire('Error', 'Error en la solicitud', 'error');
        }
    });
}

async function mostrarUsuarios() {
    loadershow();

    // Eliminar DataTable si ya está inicializado
    if ($.fn.dataTable.isDataTable('#kt_datatable_usuarios')) {
        $('#kt_datatable_usuarios').DataTable().destroy();
    }

    try {
        const response = await fetch('controller/user.php', {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ idMov: 0 })
        });

        const data = await response.json();
        let html = [];
        let counter = 1;

        data.forEach(element => {
            html.push(`
                <tr>
                    <td>${counter++}</td>
                    <td>${element.Nombre}</td>
                    <td>${element.Usuario}</td>
                    <td>${element.Fecha_alta}</td>
                    <td>${element.Tipo_usuario}</td>
                    <td>${element.Activo == 1 ? '<span class="badge bg-success">Activo</span>' : '<span class="badge bg-secondary">Inactivo</span>'}</td>
                    <td>
                        <a href="javascript:;" onclick="abrirEditar(${element.Id})" class="btn btn-icon btn-bg-success btn-active-color-primary btn-sm me-1 btn-hover">
                            <i class="fas fa-edit" style="color: white"></i>
                        </a>
                        <a href="javascript:;" onclick="eliminarUser(${element.Id})" class="btn btn-icon btn-bg-danger btn-active-color-primary btn-sm me-1 btn-hover">
                            <i class="fas fa-trash" style="color: white"></i>
                        </a>
                    </td>
                </tr>
            `);
        });

        todosUser = data;
        document.getElementById("datos").innerHTML = html.join('');
        
        // Inicializar DataTable
        let table = $("#kt_datatable_usuarios").DataTable({
            language: {
                zeroRecords: "No se encontraron datos disponibles",
                info: "_TOTAL_ Registros",
                search: "Buscar:"
            },
            buttons: [
                {
                    extend: 'colvis', // Activar el botón para visibilidad de columnas (opcional)
                    text: 'Opciones', // Personaliza el texto del botón
                    className: 'btn btn-sm btn-primary' // Estilo del botón
                }
            ],
            lengthChange: false,
            responsive: true,
            dom: "<'row mb-2'" +
                   "<'col-sm-6 d-flex align-items-center justify-conten-start dt-toolbar'l>" +
                   "<'col-sm-6 d-flex align-items-center justify-content-end dt-toolbar'>" +
                   ">" + "<'table-responsive'tr>" + "<'row'" +
                   "<'col-sm-12 col-md-5 d-flex align-items-center justify-content-center justify-content-md-start'i>" +
                   "<'col-sm-12 col-md-7 d-flex align-items-center justify-content-center justify-content-md-end'p>" +
                   ">"
        });

        $('#miBuscador').on('keyup', function () {
            table.search(this.value).draw();
        });

    } catch (error) {
        document.getElementById("datos").innerHTML = "No es posible cargar los datos...";
        console.error("Error en la solicitud:", error);
    } finally {
        loaderhide();
    }
}

function verPermisos() {
    fetch('controller/user.php', {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ idMov: 5 })
    })
    .then(response => response.json())
    .then(permisos => {
        if (!Array.isArray(permisos)) {
            console.error("Error: Respuesta no es un array", permisos);
            return;
        }

        const contenedor = document.getElementById("todosPermisos");
        contenedor.innerHTML = "";

        permisos.forEach(permiso => {
            // 🔥 Div contenedor (Metronic)
            const div = document.createElement("div");
            div.classList.add("form-check", "form-check-sm", "form-check-custom", "mb-2");

            // 🔥 Checkbox con clases de Metronic
            const checkbox = document.createElement("input");
            checkbox.type = "checkbox";
            checkbox.id = "permiso_" + permiso.Id;
            checkbox.value = permiso.Id;
            checkbox.name = "permisos[]";
            checkbox.classList.add("form-check-input");

            // 🔥 Label con clases de Metronic
            const label = document.createElement("label");
            label.classList.add("form-check-label");
            label.htmlFor = checkbox.id;
            label.textContent = permiso.Seccion;

            // 🔥 Ensamblar y agregar al contenedor
            div.appendChild(checkbox);
            div.appendChild(label);
            contenedor.appendChild(div);
        });
    })
    .catch(error => {
        console.error("Error en la solicitud:", error);
    });
}

function verPermisosUP() {
    return fetch('controller/user.php', {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ idMov: 5 })
    })
    .then(response => response.json())
    .then(permisos => {
        if (!Array.isArray(permisos)) {
            console.error("Error: Respuesta no es un array", permisos);
            return;
        }

        const contenedor = document.getElementById("todosPermisosUP");
        contenedor.innerHTML = "";

        permisos.forEach(permiso => {
            // 🔥 contenedor de cada checkbox (Metronic)
            const div = document.createElement("div");
            div.classList.add("form-check", "form-check-sm", "form-check-custom", "mb-2");

            // 🔥 checkbox con clases de Metronic
            const checkbox = document.createElement("input");
            checkbox.type = "checkbox";
            checkbox.id = "permisoUP_" + permiso.Id;
            checkbox.value = permiso.Id;
            checkbox.name = "permisosUP[]";
            checkbox.classList.add("form-check-input");

            // 🔥 label con clases de Metronic
            const label = document.createElement("label");
            label.classList.add("form-check-label");
            label.htmlFor = checkbox.id;
            label.textContent = permiso.Seccion;

            // Ensamblar
            div.appendChild(checkbox);
            div.appendChild(label);
            contenedor.appendChild(div);
        });

        return true;
    });
}
