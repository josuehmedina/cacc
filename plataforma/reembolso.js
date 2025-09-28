$(document).ready(function() {
    listarReembolsos();
});

function listarReembolsos() {
    if ($.fn.dataTable.isDataTable('#tabla_reembolso')) {
      $('#tabla_reembolso').DataTable().destroy();
    }

    const tbody = document.getElementById('tbody_reembolsos');
    fetch("../controller/reembolso_controller.php", {
        headers: {
            "Content-Type": "application/json"
        },
        method: "POST",
        body: JSON.stringify({ idMov: 2 })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === "ok") {
            
            tbody.innerHTML = ''; // Limpiar contenido previo

            data.data.forEach(reembolso => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${reembolso.id}</td>
                    <td>${reembolso.reembolso_gasto}</td>
                    <td>${reembolso.numero_clc}</td>
                    <td>${reembolso.orden_traslado}</td>
                    <td>${reembolso.fecha_alta}</td>
                    <td>
                        <a href="reportes/reporte_hev.php?id=${reembolso.id}" target="_blank" class="btn btn-icon btn-bg-primary btn-active-color-primary btn-sm me-1 btn-hover"><i class="fas fa-file-excel" style="color: white"></i></a>
                    </td>
                    <td>
                        <a href="../reportes/reporte_reembolso.php?id=${reembolso.id}" target="_blank" class="btn btn-icon btn-bg-primary btn-active-color-primary btn-sm me-1 btn-hover"><i class="fas fa-file-excel" style="color: white"></i></a>
                    </td>
                    <td>
                        <a href="javascript:;" onclick="modificar(${reembolso.idd})" class="btn btn-icon btn-bg-success btn-active-color-primary btn-sm me-1 btn-hover"><i class="fas fa-edit" style="color: white"></i></a>
                        <a href="javascript:;" onclick="eliminar(${reembolso.id})" class="btn btn-icon btn-bg-danger btn-active-color-primary btn-sm me-1 btn-hover"><i class="fas fa-trash" style="color: white"></i></a>
                    </td>
                `;
                tbody.appendChild(row);
            });

            dt_tablas('tabla_reembolso');
        } else {
            Swal.fire({
                title: "Error",
                text: data.message,
                icon: "error"
            });
        }
    })
    .catch(error => {
        console.error("Error:", error);
        tbody.innerHTML = '<tr><td colspan="6">Ocurrió un error al cargar los reembolsos.</td</tr>';
    });
}

function enviar(){
    const formulario = document.getElementById('form_nuevo_reembolso');

    // Validar formulario con HTML5
    if (!formulario.checkValidity()) {
        formulario.reportValidity(); // Muestra errores en los campos
        return;
    }

    btncargar("btnNuevoReem");

    const datos = {
        idMov: 1,
        nombre:            document.getElementById('nombre_paciente').value.trim(),
        telefono1:         document.getElementById('telefono1').value.trim(),
        telefono2:         document.getElementById('telefono2').value.trim(),
        reembolso_gasto:   document.getElementById('reembolso_gasto').value.trim(),
        numero_clc:        document.getElementById('numero_clc').value.trim(),
        orden_traslado:    document.getElementById('orden_traslado').value.trim(),
        hospital:          document.getElementById('hospital').value.trim(),
        periodo_inicio:    document.getElementById('periodo_desde').value.trim(),
        periodo_fin:       document.getElementById('periodo_hasta').value.trim(),
        dias_por_estancia: document.getElementById('dias_por_estancia').value.trim(),
        dias_por_traslado: document.getElementById('dias_por_traslado').value.trim(),
        tipo_transporte:   document.getElementById('tipo_transporte').value.trim(),
        pases_abordar:     document.getElementById('pases_abordar').value.trim(),
        precio_abordar:    document.getElementById('precio_abordar').value.trim(),
        pases_avion:       document.getElementById('pases_avion').value.trim(),
        precio_avion:      document.getElementById('precio_avion').value.trim(),
        gastos_medicos:    document.getElementById('gastos_medicos').value.trim(),
        subtotal:          document.getElementById('subtotal').value.trim(),
        menos_ajustes:     document.getElementById('menos_ajustes').value.trim(),
        total_monto:       document.getElementById('total_monto').value.trim(),
        observaciones:     document.getElementById('observaciones').value.trim()
    };

    fetch("../controller/reembolso_controller.php", {
        headers: {
            "Content-Type": "application/json"
        },
        method: "POST",
        body: JSON.stringify(datos) // ✅ Convertir a JSON
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === "ok") {
            Swal.fire({
                title: "Éxito",
                text: "Reembolso guardado correctamente.",
                icon: "success"
            }).then(() => {
                location.reload();
            });
        } else {
            Swal.fire({
                title: "Error",
                text: data.message,
                icon: "error"
            });
        }
    })
    .catch(error => {
        console.error("Error:", error);
        Swal.fire({
            title: "Error",
            text: "Ocurrió un error al guardar el reembolso.",
            icon: "error"
        });
    })
    .finally(() => {
        btnNoCargar("btnNuevoReem");
    });
}

function mostrarCamposTransporte() {
    const tipo = document.getElementById('tipo_transporte').value;
    document.getElementById('transporte_terrestre').style.display = (tipo === 'terrestre') ? 'block' : 'none';
    document.getElementById('transporte_aereo').style.display = (tipo === 'aereo') ? 'block' : 'none';
}

function calcularMonto() {
  let dias_estancia = 0;
  let dias_traslado = 0;
  let monto_transporte = 0;
  let diferencia = 0;
  let total_terrestre = 0;

  // Asegura que los campos estén llenos o usa 0 por defecto
  dias_estancia = parseInt(document.getElementById('dias_por_estancia').value) || 0;
  dias_traslado = parseInt(document.getElementById('dias_por_traslado').value) || 0;

  // Multiplica días por 60
  dias_estancia *= 60;
  dias_traslado *= 60;

  const tipo = document.getElementById('tipo_transporte').value;

  if (tipo === 'aereo') {
    const pases_avion = parseFloat(document.getElementById('pases_avion').value) || 0;
    const precio_avion = parseFloat(document.getElementById('precio_avion').value) || 0;
    monto_transporte = pases_avion * precio_avion;
  } else if (tipo === 'terrestre') {
    const pases_abordar = parseFloat(document.getElementById('pases_abordar').value) || 0;
    const precio_abordar = parseFloat(document.getElementById('precio_abordar').value) || 0;
    total_terrestre = precio_abordar * pases_abordar;

    if (precio_abordar > 1117) {
      diferencia = (precio_abordar - 1117) * pases_abordar;
    }
  }

  // Subtotal antes de gastos y ajustes
  const subtotal = dias_estancia + dias_traslado + monto_transporte + total_terrestre;
  // Gastos Médicos y Ajustes
  const gastos_medicos = parseFloat(document.getElementById('gastos_medicos').value) || 0;
  document.getElementById('menos_ajustes').value = diferencia;
  const menos_ajustes = parseFloat(document.getElementById('menos_ajustes').value) || 0;
  // Total final
  const total = subtotal + gastos_medicos - menos_ajustes;

  // Mostrar valores
  document.getElementById('subtotal').value = subtotal.toFixed(2);
  document.getElementById('total_monto').value = total.toFixed(2);
}