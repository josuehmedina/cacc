$(document).ready(function() {
    mostrarCursos();
});

let todosCursos = [];

function abrirEditar(id) {
    const curso = todosCursos.filter(c => c.id === id);
    const cursoUno = todosCursos.find(c => c.id === id);
    document.getElementById("idCurso").value = id;
    document.getElementById("nombreA").value = cursoUno.nombre_escuelas;
    if (curso) {
        
        document.getElementById("datosCursosA").innerHTML = "";

        const tabla = document.getElementById("tabla_cursosA").getElementsByTagName("tbody")[0];
        tabla.innerHTML = "";

        curso.forEach(c => {
            const row = tabla.insertRow();
            row.innerHTML = `<td>${c.id_curso}</td>
                             <td contenteditable="true">${c.nombre_cursos || 'Sin nombre'}</td>
                             <td contenteditable="true">${c.precio ? c.precio : 'Sin precio'}</td>
                             <td><button type="button" class="btn btn-danger btn-sm" onclick="this.closest('tr').remove()"><i class="fas fa-times"></i></button></td>`;
        });

        abrirModal('modalEditarCurso');
    }
}

function guardarActualizarCurso(){
    btncargar('btnguardarcursoA');
    let nombreCurso = document.getElementById("nombreA").value.trim();
    let idCurso = document.getElementById("idCurso").value;

    const cursos = [];
    const tabla  = document.getElementById("tabla_cursosA").getElementsByTagName("tbody")[0];
    for (let row of tabla.rows) {
        cursos.push({
            id_curso: row.cells[0].textContent.trim(),
            nombre: row.cells[1].textContent.trim(),
            precio: row.cells[2].textContent.trim()
        });
    }

    fetch('./controller/courses.php', {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            idMov: 4,
            idEscuela: idCurso,
            nombre_escuelas: nombreCurso,
            cursos: cursos
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === "ok") {
            Swal.fire('Éxito', 'El curso se ha actualizado correctamente.', 'success').then(() => {
                mostrarCursos();
                $('#modalEditarCurso').modal('hide');
            });
        } else {
            Swal.fire('Error', data.message, 'error');
        }
    })
    .catch(error => {
        Swal.fire('Error', 'No es posible actualizar el curso. Intente nuevamente.', 'error');
        console.error("Error en la solicitud:", error);
    })
    .finally(() => {
        btnNoCargar('btnguardarcursoA');
    });
}

function abrirnuevoCurso() {
    document.getElementById("datosCursos").innerHTML = "";
    abrirModal('modalAgregarAlumnos', 'formcurso')
}

function eliminarEscuela(id) {
    Swal.fire({
        title: '¿Estás seguro?',
        text: "¡Esta acción no se puede deshacer!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, eliminar'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('./controller/courses.php', {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ idMov: 3, idCurso: id })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === "ok") {
                    Swal.fire('Éxito', 'La escuela ha sido eliminada correctamente.', 'success').then(() => {
                        mostrarCursos();
                    });
                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            })
            .catch(error => {
                Swal.fire('Error', 'No es posible eliminar la escuela. Intente nuevamente.', 'error');
                console.error("Error en la solicitud:", error);
            });
        }
    });
}

function guardarCurso(){
    btncargar('btnguardarcurso');
    let nombreCurso = document.getElementById("nombre").value.trim();

    const cursos = [];
    const tabla  = document.getElementById("tabla_cursos").getElementsByTagName("tbody")[0];
    for (let row of tabla.rows) {
        cursos.push({
            nombre: row.cells[0].textContent.trim(),
            precio: row.cells[1].textContent.trim()
        });
    }

    if (cursos.length === 0) {
        Swal.fire('Error', 'Debe agregar al menos un curso.', 'error');
        return;
    }

    fetch('./controller/courses.php', {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            idMov: 1,
            nombre_escuelas: nombreCurso,
            cursos: cursos
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === "ok") {
            Swal.fire('Éxito', 'El curso se ha guardado correctamente.', 'success').then(() => {
                mostrarCursos();
                $('#modalAgregarAlumnos').modal('hide');
            });
        } else {
            Swal.fire('Error', data.message, 'error');
        }
    })
    .catch(error => {
        Swal.fire('Error', 'No es posible guardar el curso. Intente nuevamente.', 'error');
        console.error("Error en la solicitud:", error);
    })
    .finally(() => {
        btnNoCargar('btnguardarcurso');
    });
}

function agregar_a_tabla(){
    let cursos = document.getElementById("cursos").value.trim();
    let precio = document.getElementById("precio").value.trim();
    if (!cursos) {
        Swal.fire('Error', 'Ingrese un curso válido.', 'error');
        return;
    }
    const tabla = document.getElementById("tabla_cursos").getElementsByTagName("tbody")[0];

    // Verifica si ya existe el curso en la tabla para evitar duplicados
    const existe = Array.from(tabla.rows).some(row => row.cells[0].textContent.trim() === cursos);
    if (existe) {
        Swal.fire('Atención', 'El curso ya fue agregado.', 'warning');
        return;
    }

    const row = tabla.insertRow();
    row.innerHTML = `<td>${cursos}</td>
                     <td>${precio}</td>
                     <td><button type="button" class="btn btn-danger btn-sm" onclick="this.closest('tr').remove()"><i class="fas fa-times"></i></button></td>`;

    document.getElementById("cursos").value = "";
    document.getElementById("precio").value = "";
}

function mostrarCursos() {
    loadershow();

    fetch('./controller/courses.php', {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ idMov: 2 })
    })
    .then(response => response.json())
    .then(data => {
        const contenedor = document.getElementById("contenedorCardsCursos");
        contenedor.innerHTML = "";

        // Agrupar cursos por escuela
        const escuelas = {};

        data.datos.forEach(item => {
            const escuela = item.nombre_escuelas || 'Sin escuela';
            if (!escuelas[escuela]) {
                escuelas[escuela] = [];
            }
            escuelas[escuela].push(item);
        });

        todosCursos = data.datos;

        // Crear una card por cada escuela
        Object.entries(escuelas).forEach(([nombreEscuela, cursos], index) => {
            const card = document.createElement("div");
            card.className = "col";

            let cursosHtml = cursos.map(curso => 
                `<li class="mb-1">${curso.nombre_cursos || 'Sin nombre'} <br> ${curso.precio ? `<b>$${curso.precio}.00</b>` : '<b>Sin precio</b>'}</li>`).join('');

            // Usamos el id de la primera entrada del grupo por si lo necesitas
            const idEscuela = cursos[0].id || 0;

            card.innerHTML = `
                <div class="card bgi-no-repeat card-xl-stretch mb-xl-8 sombra-elegante"
                    style="background-position: right top; background-size: 30% auto;">
                    <div class="card-body">
                        <h5 class="card-title fw-bold text-muted text-hover-primary fs-4">
                            ${nombreEscuela}
                        </h5>
                        <ul class="mt-4 fs-6">
                            ${cursosHtml}
                        </ul>
                    </div>
                    <div class="card-footer text-end">
                        <a href="javascript:;" onclick="abrirEditar(${idEscuela})"
                            class="btn btn-icon btn-bg-success btn-active-color-primary btn-sm me-1 btn-hover">
                            <i class="fas fa-edit" style="color: white"></i>
                        </a>
                        <a href="javascript:;" onclick="eliminarEscuela(${idEscuela})"
                            class="btn btn-icon btn-bg-danger btn-active-color-primary btn-sm me-1 btn-hover">
                            <i class="fas fa-trash" style="color: white"></i>
                        </a>
                    </div>
                </div>
            `;
            contenedor.appendChild(card);
        });

        document.getElementById("miBuscador").addEventListener("keyup", function() {
            const texto = this.value.toLowerCase();
            const cards = document.querySelectorAll("#contenedorCardsCursos .col");

            cards.forEach(card => {
                const contenido = card.innerText.toLowerCase();
                card.style.display = contenido.includes(texto) ? "" : "none";
            });
        });

        loaderhide();
    })
    .catch(error => {
        document.getElementById("contenedorCardsCursos").innerHTML = "No es posible cargar los datos...";
        loaderhide();
        console.error("Error en la solicitud:", error);
    });
}