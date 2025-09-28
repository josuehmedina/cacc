$(document).ready(function() {
    mostrarGrupos();
});

let arrTodos = [];

function nuevoGrupo(){
    btncargar('btnguardarnuevo');
    const datos = {
        idMov: 1,
        Nombre_grupo: document.getElementById("nombre").value.trim(),
        Id_cursos: document.getElementById("diplomado").value.trim(),
        Id_escuelas: document.getElementById("escuela").value.trim(),
        Fecha_inicio: document.getElementById("fecha_inicio").value.trim(),
        Fecha_fin: document.getElementById("fecha_fin").value.trim(),
        Id_estatus: document.getElementById("estatus").value.trim()
    }

    fetch("./controller/groups.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(datos)
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'ok') {
            Swal.fire('Grupo creado', 'El grupo se ha creado correctamente.', 'success');
            $('#modalNuevoGrupo').modal('hide');
            mostrarGrupos();
        } else {
            Swal.fire('Error', data.message || 'No se pudo crear el grupo.', 'error');
        }
    })
    .catch(error => {
        Swal.fire('Error', 'Ocurrió un error al crear el grupo.', 'error');
        console.error('Error al crear grupo:', error);
    })
    .finally(() => {
        btnNoCargar('btnguardaralumn');
    });
}

function editar(id){
    const grupo = arrTodos.find(grupo => grupo.Id === id);
    document.getElementById("idGrupoUP").value      = grupo.Id;
    document.getElementById("nombreUP").value       = grupo.Nombre_grupo;
    document.getElementById("escuelaUP").value      = grupo.Id_escuelas;
    document.getElementById("diplomadoUP").value    = grupo.Id_cursos;
    document.getElementById("fecha_inicioUP").value = grupo.Fecha_inicio;
    document.getElementById("fecha_finUP").value    = grupo.Fecha_fin;
    document.getElementById("estatusUP").value      = grupo.Id_estatus;

    abrirModal('modalUpdateGrupo');
}

function actualizarGrupo(){
    btncargar('btnactualizargrupo');
    const datos = {
        idMov: 7,
        Id: document.getElementById("idGrupoUP").value.trim(),
        Nombre_grupo: document.getElementById("nombreUP").value.trim(),
        Id_cursos: document.getElementById("diplomadoUP").value.trim(),
        Id_escuelas: document.getElementById("escuelaUP").value.trim(),
        Fecha_inicio: document.getElementById("fecha_inicioUP").value.trim(),
        Fecha_fin: document.getElementById("fecha_finUP").value.trim(),
        Id_estatus: document.getElementById("estatusUP").value.trim()
    }
    fetch("./controller/groups.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(datos)
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'ok') {
            Swal.fire('Grupo actualizado', 'El grupo se ha actualizado correctamente.', 'success');
            $('#modalUpdateGrupo').modal('hide');
            mostrarGrupos();
        } else {
            Swal.fire('Error', data.message || 'No se pudo actualizar el grupo.', 'error');
        }
    })
    .catch(error => {
        Swal.fire('Error', 'Ocurrió un error al actualizar el grupo.', 'error');
        console.error('Error al actualizar grupo:', error);
    })
    .finally(() => {
        btnNoCargar('btnactualizargrupo');
    });
}

function eliminar(id){
    Swal.fire({
        title: '¿Estás seguro?',
        text: "Esta acción no se puede deshacer.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            loadershow();

            fetch('./controller/groups.php', {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ idMov: 6, idGrupo: id })
            })
            .then(response => response.json())
            .then(data => {
                loaderhide();
                if (data.status === 'success') {
                    Swal.fire('Eliminado', 'El grupo ha sido eliminado.', 'success');
                    mostrarGrupos();
                } else {
                    Swal.fire('Error', data.message || 'No se pudo eliminar el grupo.', 'error');
                }
            })
            .catch(error => {
                Swal.fire(
                    'Error',
                    'Ocurrió un error al eliminar el grupo.',
                    'error'

                );
                console.error('Error al eliminar grupo:', error);
            });
        }
    });
}

// ============= GUARDAR LOS ALUMNOS DE UN GRUPO
function guardarAlumnos_enGrupo(){
    btncargar('btnguardaralumn');
    const tbody = document.getElementById("kt_datatable_agalumn").getElementsByTagName("tbody")[0];
    const alumnos = [];

    Array.from(tbody.rows).forEach(row => {
        alumnos.push({
            id: row.cells[0].textContent.trim(),
            nombre: row.cells[1].textContent.trim()
        });
    });

    const idGrupo = document.getElementById("idGrupo").value;

    fetch("./controller/groups.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            idMov: 4,
            idGrupo: idGrupo,
            alumnos: alumnos
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            Swal.fire({
                icon: 'success',
                title: 'Alumnos guardados',
                text: 'Los alumnos se han guardado correctamente',
                confirmButtonText: 'Aceptar'
            });
            $('#modalAgregarAlumnos').modal('hide');
            mostrarGrupos();
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: data.message || 'No se pudieron guardar los alumnos',
                confirmButtonText: 'Aceptar'
            });
        }
    })
    .catch(error => {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Ocurrió un error al guardar los alumnos',
            confirmButtonText: 'Aceptar'
        });
        console.error('Error al guardar alumnos:', error);
    })
    .finally(() => {
        btnNoCargar('btnguardaralumn');
    });
}

// ============ FUNCION PARA HACER EL LISTADO DE ALUMNOS DEL GRUPO
function agregar_a_tabla(){
    const select = document.getElementById("alumno");
    const tbody = document.getElementById("kt_datatable_agalumn").getElementsByTagName("tbody")[0];

    if (select && tbody) {
        const selectedOption = select.options[select.selectedIndex];
        const id = selectedOption.value; 
        const nombre = selectedOption.text;

        // Evitar agregar duplicados
        const exists = Array.from(tbody.rows).some(row => row.dataset.id === id);
        if (!exists && id !== "" && id !== "Seleccione") {
            const row = tbody.insertRow();
            row.dataset.id = id;
            row.innerHTML = `
                <td>${id}</td>
                <td>${nombre}</td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('tr').remove()">
                        <i class="fas fa-times"></i>
                    </button>
                </td>
            `;
        } else{
            Swal.fire({
                icon: 'warning',
                title: 'Información',
                text: 'Este alumno ya se encuentra en la lista',
                confirmButtonText: 'Aceptar'
            });
        }
    }
}

// ============= SELECT DE LOS DIPLOMADOS
function cargarDip() {
    const datos = {
        idMov: 3,
        idEscuela: document.getElementById("escuela").value.trim()
    };

    fetch("./controller/groups.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(datos)
      })
    .then(response => response.json())
    .then(data => {
        let html = "";
        html += `<option>Seleccione</option>`;
        data.datos.forEach(item => {
            html += `<option value="${item.id}">${item.nombre_cursos}</option>`;
        });
        document.getElementById("diplomado").innerHTML = html;
    })
    .catch(error => console.error('Error al obtener productos:', error));
}

// =========== ABRIR EL MODAL PARA AGREGAR LOS ALUMNOS
function agregarAlumnos(id){
    document.getElementById("alumno").selectedIndex = 0;
    document.getElementById("datos").innerHTML = "";
    document.getElementById("idGrupo").value = id;

    fetch('./controller/groups.php', {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ idMov: 5, idGrupo: id })
    })
    .then(response => response.json())
    .then(data => {
        let html = "";
        data.datos.forEach(item => {
            html += `
            <tr data-id="${item.Id_alumnos}">
                <td>${item.Id_alumnos}</td>
                <td>${item.Nombre_alumno}</td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('tr').remove()">
                        <i class="fas fa-times"></i>
                    </button>
                </td>
            </tr>
            `;
        })
        document.getElementById("datos").innerHTML = html;
    });

    abrirModal('modalAgregarAlumnos');
    $('#alumno').select2({ 
        dropdownParent: $('#modalAgregarAlumnos')
    });
}

// =========== LISTADO DE TODOS LOS ALUMNOS
function mostrarGrupos() {
    loadershow();
    fetch('./controller/groups.php', {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ idMov: 2 })
    })
    .then(response => response.json())
    .then(data => {
        const contenedor = document.getElementById("contenedorCards");
        contenedor.innerHTML = "";

        let counter = 1;
        data.datos.forEach(item => {
            const card = document.createElement("div");
            card.className = "col";
            card.innerHTML = `
                <div class="card bgi-no-repeat card-xl-stretch mb-xl-8 sombra-elegante"  
                    style="background-position: right top; background-size: 30% auto;">
                    <div class="card-body">
                        <h5 class="card-title fw-bold text-muted text-hover-primary fs-4 name">
                           PERIODO - ${item.Nombre_grupo || ''}
                        </h5>
                        <br>
                        <p class="card-text fs-5 m-0 escuela">
                            <b>Escuela:</b> ${item.nombre_escuelas || ''}
                        </p>
                        <p class="card-text fs-5 m-0 curso">
                            <b>Diplomado:</b> ${item.nombre_cursos || ''}
                        </p>
                        <p class="card-text fs-5 m-0 fechaInicio">
                            <b>Fecha de Inicio:</b> ${item.Fecha_inicio || ''}
                        </p>
                        <p class="card-text fs-5 m-0 fechaFin">
                            <b>Fecha Fin:</b> ${item.Fecha_fin || ''}
                        </p>
                    </div>
                    <div class="card-footer text-end">
                        <a href="javascript:;" onclick="agregarAlumnos(${item.Id})" 
                        class="btn btn-icon btn-bg-primary btn-active-color-primary btn-sm me-1 btn-hover">
                            <i class="fas fa-plus" style="color: white"></i> 
                        </a>
                        <a href="javascript:;" onclick="editar(${item.Id})" 
                        class="btn btn-icon btn-bg-success btn-active-color-primary btn-sm me-1 btn-hover">
                            <i class="fas fa-edit" style="color: white"></i>
                        </a>
                        <a href="javascript:;" onclick="eliminar(${item.Id})" 
                        class="btn btn-icon btn-bg-danger btn-active-color-primary btn-sm me-1 btn-hover">
                            <i class="fas fa-trash" style="color: white"></i>
                        </a>
                    </div>
                </div>
            `;
            contenedor.appendChild(card);
        });

        arrTodos = data.datos;

        // Inicializa List.js (debes hacerlo después de agregar las cards)
        new List('usuariosList', {
            valueNames: ['name', 'escuela', 'curso', 'fechaInicio', 'fechaFin'],
            page: 6,
            pagination: true
        });

        document.getElementById("miBuscador").addEventListener("keyup", function() {
            const texto = this.value.toLowerCase();
            const cards = document.querySelectorAll("#contenedorCards .col");

            cards.forEach(card => {
                const contenido = card.innerText.toLowerCase();
                card.style.display = contenido.includes(texto) ? "" : "none";
            });
        });

        loaderhide();
    })
    .catch(error => {
        document.getElementById("contenedorCards").innerHTML = "No es posible cargar los datos...";
        loaderhide();
        console.error("Error en la solicitud:", error);
    });
}
