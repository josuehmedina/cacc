$(document).ready(function() {
    mostrarTodos();
});

function abrirClase(){
    let html = `
        <tr class="text-center">
            <td><input id="videoFile" type="file" accept="video/*" class="form-control form-control-lg"/></td>
            <td>
                <div style="width: 100%; background-color: #eee; border-radius: 4px;">
                    <div id="progressBar" style="width: 0%; height: 20px; background-color: #4caf50; border-radius: 4px;"></div>
                </div>
                <div id="progressText">0%</div>
            </td>
            <td id="output"></td>
            <td>
                <a href="javascript:void(0);" onclick="uploadVideo()" class="btn btn-success" title="Subir Video">
                    <i class="fas fa-upload"></i>
                </a>
            </td>
        </tr>
    `;
    // document.getElementById("datosVideo").innerHTML = html;
    $('#formSubirClase')[0].reset();
    $('#modalSubirClase').modal('show');
}

function eliminar(id){
    Swal.fire({
        title: '¿Estás seguro?',
        text: "¡No podrás recuperar este registro!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, eliminarlo'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('./controller/class.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ idMov: 3, idClase: id })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === "success") {
                    Swal.fire('Eliminado', 'La clase ha sido eliminada.', 'success');
                    mostrarTodos();
                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            })
            .catch(error => {
                Swal.fire('Error', error.message, 'error');
            });
        }
    });
}

function guardarClase(){
    const datos = {
        idMov: 1,
        titulo: document.getElementById("title").value.trim(),
        descripcion: document.getElementById("description").value.trim(),
        privacidad: document.getElementById("privacy").value,
        idGrupo: document.getElementById("escuela").value,
        grupo: $("#escuela option:selected").text(),
        url: document.getElementById("url").value
    }

    fetch('./controller/class.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(datos)
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === "ok") {
            Swal.fire('Éxito', 'La clase se guardó correctamente.', 'success');
            $('#modalSubirClase').modal('hide');
            mostrarTodos();
        }
    })
    .catch(error => {
        Swal.fire('Error', error.message, 'error');
    });
}

function mostrarTodos(){
    loadershow();

    fetch('./controller/class.php',{
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ idMov: 2})
    })
        .then(response => response.json())
        .then(data => {
            let html = '';
            data.datos.forEach(clase => {
                html += `
                    <tr>
                        <td>${clase.Id}</td>
                        <td>${clase.Titulo}</td>
                        <td>${clase.Descripcion}</td>
                        <td>${clase.Privacidad}</td>
                        <td>${clase.Nombre_grupo}</td>
                        <td>
                            <a href="https://www.youtube.com/watch?v=${clase.Url}" target="_blank" class="btn btn-icon btn-bg-primary btn-active-color-primary btn-sm me-1 btn-hover">
                                <i class="fas fa-eye" style="color: white"></i>
                            </a>
                            <a href="javascript:;" onclick="eliminar(${clase.Id})" class="btn btn-icon btn-bg-danger btn-active-color-primary btn-sm me-1 btn-hover">
                                <i class="fas fa-trash" style="color: white"></i>
                            </a>
                        </td>
                    </tr>
                `;
            });
            document.getElementById("datosClase").innerHTML = html;

            document.getElementById("miBuscador").addEventListener("keyup", function () {
                const texto = this.value.toLowerCase();
                const filas = document.querySelectorAll("#kt_datatable_alumno tbody tr");

                filas.forEach(fila => {
                    const contenido = fila.innerText.toLowerCase();
                    fila.style.display = contenido.includes(texto) ? "" : "none";
                });
            });

            loaderhide();
        })
        .catch(error => {
            loaderhide();
            document.getElementById("datosClase").innerHTML = '<tr><td colspan="7">No es posible cargar los datos</td></tr>';
            console.error('Error al cargar las clases:', error);
        });
}