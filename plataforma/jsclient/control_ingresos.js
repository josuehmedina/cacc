$(document).ready(function() {
    mostrarIngresos();
    estadistica();
});

function abrirnuevopago(id){
    abrirModal('modalNuevoPago', 'formPago');
    document.getElementById("alumno").value = id;
    document.querySelector('.imagePreview').innerHTML = 'Sin Imagen';
    document.querySelector('.result-preview').innerHTML = '';
}

async function guardarPago() {
    btncargar('btnSubirpago');
    const ruta = await subirPago(); // Espera la subida del archivo
    const secondSlashIndex = ruta.indexOf("/", ruta.indexOf("/") + 1);
    const rutaDesdeSegundoSlash = ruta.substring(secondSlashIndex + 1);

    if (!ruta) {
        Swal.fire('Error', 'Error al subir el archivo de pago. Por favor, inténtelo de nuevo.', 'error');
        return;
    }
    let alumno = document.getElementById("alumno").value; 
    let idalumno = alumno.split("-")[0].trim(); 
    let idCurso = alumno.split("-")[1].trim(); 
    const datos = {
        idMov: 1,
        Id_alumnos: idalumno,
        Id_cursos: idCurso,
        Concepto: document.getElementById("concepto_pago").value,
        Monto: document.getElementById("monto_pago").value,
        FechaPago: document.getElementById("fecha_pago").value,
        Observaciones: document.getElementById("observaciones_pago").value,
        RutaPago: rutaDesdeSegundoSlash
    };

    fetch('./controller/pay.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(datos)
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'ok') {
            Swal.fire('Éxito', 'Dago guardado exitosamente.', 'success');
            mostrarIngresos();
        } else {
            Swal.fire('Error', 'Error al guardar el pago: ' + data.message, 'error');
        }
    })
    .catch(err => {
        Swal.fire('Error', 'Error de red al guardar el pago.', 'error');
    })
    .finally(() => {
        btnNoCargar('btnSubirpago');
        $("#modalNuevoPago").modal("hide");
    });
}

async function subirPago() {
    const inputFile = document.getElementById("ruta_pago");

    const formData = new FormData();
    formData.append("rutaPago", inputFile.files[0]);

    try {
        const res = await fetch('./elements/control_ingresos/upload.php', {
            method: 'POST',
            body: formData
        });

        const data = await res.json();

        if (data.status === 'ok') {
            return data.rutaGuardada; // la ruta que devuelve tu PHP
        } else {
            console.error(data.message);
            return null;
        }
    } catch (error) {
        console.error(error);
        return null;
    }
}

function abrirPagos(pagosString) {
    const pagos = JSON.parse(pagosString); // convertir de string a arreglo de objetos

    let html = "";

    if (pagos.length === 0) {
        html = `<tr><td colspan="5" class="text-center">No hay pagos registrados</td></tr>`;
    } else {
        pagos.forEach(element => {
            html += `
                <tr>
                    <td>${element.concepto}</td>
                    <td>${element.monto}</td>
                    <td>${element.fecha_pago}</td>
                    <td>${element.observaciones}</td>
                    <td>
                        <a href="elements/alumnos/${element.ruta_pago}" class="fancy3 btn btn-icon btn-bg-primary btn-active-color-primary btn-sm me-1 btn-hover">
                            <i class="fas fa-file-pdf" style="color: white"></i>
                        </a>
                        <a href="javascript:;" onclick="eliminarPago()" class="btn btn-icon btn-bg-danger btn-active-color-primary btn-sm me-1 btn-hover">
                            <i class="fas fa-trash" style="color: white"></i>
                        </a>
                    </td>
                </tr>
            `;
        });
    }

    document.getElementById("datosPagos").innerHTML = html;
    $(".fancy3").fancybox({
            'titlePosition': 'over','titleFormat': 'formatTitle','type': 'iframe',
            'width': '98%','height': '100%','hideOnOverlayClick': false,
            'hideOnContentClick': false,'overlayOpacity': 0.7,'enableEscapeButton': false,
            'openEffect': 'elastic','closeEffect': 'elastic',
            iframe: { preload: false }
        });

    $("#modalVerPago").modal("show");
}

function mostrarIngresos() {
    loadershow();

    if($.fn.dataTable.isDataTable('#kt_datatable_ingresos')) {
        $('#kt_datatable_ingresos').DataTable().destroy();
    }

    fetch('./controller/pay.php', {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ idMov: 2 })
    })
    .then(response => response.json())
    .then(data => {
        let html = "";
        let counter = 1;
        data.datos.forEach(element => {
            const pagosJSON = encodeURIComponent(JSON.stringify(element.pagos))
            html += `<tr>`;
            html += `  <td>${counter++}</td>`;
            html += `  <td>${element.nombre}</td>`;
            html += `  <td>${element.diplomado}</td>`;
            html += `  <td>${element.costo_diplomado}</td>`;
            html += `  <td>${element.total_pagado}</td>`;
            html += `  <td>${element.beca}</td>`;
            html += `  <td>${element.restante}</td>`;
            html += `  <td style="width: 90px">
                        <a href="javascript:;" onclick="abrirnuevopago('${element.id_alumno}-${element.id_curso}')" 
                        class="btn btn-icon btn-bg-success btn-active-color-primary btn-sm me-1 btn-hover">
                            <i class="fas fa-plus" style="color: white"></i>
                        </a>
                        <a href="javascript:;" onclick="abrirPagos(decodeURIComponent('${pagosJSON}'))"
                        class="btn btn-icon btn-bg-primary btn-active-color-primary btn-sm me-1 btn-hover">
                            <i class="fas fa-eye" style="color: white"></i>
                        </a>
                       </td>`;
            html += `</tr>`;
        });
        document.getElementById("datos").innerHTML = html;
        let table = $("#kt_datatable_ingresos").DataTable({
            "language": {
                "zeroRecords": "No se encontraron datos disponibles",
                "info": "_TOTAL_ Registros",
                "search": "Buscar:"
            },
            lengthChange: false,
            responsive: true,
            "dom":
                "<'row mb-2'" +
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
        
        loaderhide();
    })
    .catch(error => {
        document.getElementById("datos").innerHTML = '<tr><td colspan="6">No es posible cargar los datos</td></tr>';
        loaderhide();
        console.error("Error en la solicitud:", error);
    });
}

function estadistica(){
    fetch("./controller/totales.php")
    .then(response => response.json())
    .then(data => {
        const totalAno = isNaN(data.total_ano) ? 0 : parseFloat(data.total_ano).toFixed(2);
        const totalMes = isNaN(data.total_mes) ? 0 : parseFloat(data.total_mes).toFixed(2);
        const totalSemana = isNaN(data.total_semana) ? 0 : parseFloat(data.total_semana).toFixed(2);
        const totalDia = isNaN(data.total_dia) ? 0 : parseFloat(data.total_dia).toFixed(2);
        const comparativaMes = isNaN(data.comparativa_mes) ? 0 : parseFloat(data.comparativa_mes).toFixed(2);

        document.getElementById("total_ano").innerText       = "$" + totalAno;
        document.getElementById("total_mes").innerText       = "$" + totalMes;
        document.getElementById("total_semana").innerText    = "$" + totalSemana;
        document.getElementById("total_dia").innerText       = "$" + totalDia;
        // document.getElementById("comparativa_mes").innerText = "$" + comparativaMes;
    })
    .catch(error => {
        console.error("Error al obtener los datos:", error);
    });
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