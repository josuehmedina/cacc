$(document).ready(function() {
    mostrarEstadoCuenta();
});

function mostrarEstadoCuenta() {
    const sesion             = JSON.parse(localStorage.getItem("usuario"));
    const escuelaEl          = document.getElementById("escuela");
    const movimientosListaEl = document.getElementById("movimientos-lista");
    const totalAbonadoEl     = document.getElementById("total-abonado");
    const totalCargosEl      = document.getElementById("total-cargos");
    const saldoPendienteEl   = document.getElementById("saldo-pendiente");
    const totalBecaEl        = document.getElementById("total-beca");

    fetch('./controller/estado_cuenta.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            idMov: 1,
            id_alumno: sesion.id_alumno
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status !== 'success') throw new Error('No se pudieron obtener los datos');

        const alumno = data.datos[0];

        // Mostrar nombre del curso/escuela
        escuelaEl.textContent = alumno.diplomado;

        // Mostrar movimientos
        movimientosListaEl.innerHTML = '';
        if (alumno.pagos && alumno.pagos.length > 0) {
            alumno.pagos.forEach(mov => {
                const movimientoHTML = `
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span>${mov.concepto} <small class="text-muted">(${mov.fecha_pago})</small></span>
                        <span class="text-success fw-bold">
                            $${parseFloat(mov.monto).toFixed(2)}
                        </span>
                    </div>
                `;
                movimientosListaEl.insertAdjacentHTML('beforeend', movimientoHTML);
            });
        } else {
            movimientosListaEl.innerHTML = `<div class="text-muted">No hay movimientos registrados.</div>`;
        }

        // Totales
        const totalAbonado   = parseFloat(alumno.total_pagado || 0);
        const totalCargos    = parseFloat(alumno.costo_diplomado || 0);
        const saldoPendiente = parseFloat(alumno.restante || 0);
        const totalBeca      = parseFloat(alumno.beca || 0);

        totalAbonadoEl.textContent   = `$${totalAbonado.toFixed(2)}`;
        totalCargosEl.textContent    = `$${totalCargos.toFixed(2)}`;
        saldoPendienteEl.textContent = `$${saldoPendiente.toFixed(2)}`;
        totalBecaEl.textContent      = `$${totalBeca.toFixed(2)}`;
    })
    .catch(err => {
        console.error('Error al cargar los datos:', err);
        movimientosListaEl.innerHTML = `<div class="text-danger">Error al cargar los movimientos</div>`;
    });
}