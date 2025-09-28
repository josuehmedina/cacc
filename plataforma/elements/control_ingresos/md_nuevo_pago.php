<?php include '././conn/conexion.php'; ?>

<div class="modal fade" id="modalNuevoPago" tabindex="-1" role="dialog" aria-labelledby="exampleModalSizeXl" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-900px" role="document">
        <div class="modal-content">
            <form action="javascript:void(0);" id="formPago" method="post" onsubmit="guardarPago()" autocomplete="off">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Subir Clase</h5>
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                        <span class="svg-icon svg-icon-1"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="black" /><rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="black" /></svg></span>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="row fv-row">
                        <div class="col-lg-6 mb-5">
                            <label class="d-flex align-items-center fs-5 fw-bold mb-2">Alumno:</label>
                            <select id="alumno" class="form-select form-control-lg" disabled="disabled">
                                <option value="">Seleccione</option>
                                <?php
                                    $stmt = $conn->query("SELECT a.Id, a.Nombre, ip.Id_cursos FROM alumnos AS a INNER JOIN inscritos_pagos AS ip ON a.Id = ip.Id_alumnos ");
                                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                        $id_curso_alumno = $row['Id'] . '-' . $row['Id_cursos'];
                                        echo '<option value="' . $id_curso_alumno . '">' . $row['Nombre'] . '</option>';
                                    }
                                ?> 
                            </select>
                        </div>
                        <div class="col-lg-6 mb-5">
                            <label class="d-flex align-items-center fs-5 fw-bold mb-2">Concepto:</label>
                            <select id="concepto_pago" class="form-select form-control-lg">
                                <option value="Sin concepto">Seleccione</option>
                                <option>Pago único</option>
                                <option>Parcialidad</option>
                            </select>
                        </div>
                        <div class="col-lg-6 mb-5">
                            <div class="form-group">
                                <label class="d-flex align-items-center fs-5 fw-bold mb-2">Monto:</label>
                                <input id="monto_pago" type="text" class="form-control form-control-lg" />
                            </div>
                        </div>
                        <div class="col-lg-6 mb-5">
                            <label class="d-flex align-items-center fs-5 fw-bold mb-2">Fecha de Pago:</label>
                            <input id="fecha_pago" type="date" class="form-control form-control-lg" />
                        </div>
                    </div>
                    <div class="row fv-row">
                        <div class="col-lg-6 mb-5">
                            <label class="d-flex align-items-center fs-5 fw-bold mb-2">Comprobante de Pago:</label>
                            <input type="file" id="ruta_pago" name="ruta_pago" class="file-input form-control" accept="image/*">
                            <div class="imagePreview">Sin Imagen</div>
                            <div class="result-preview"></div>
                        </div>
                        <div class="col-lg-6 mb-5">
                            <label class="d-flex align-items-center fs-5 fw-bold mb-2">Observaciones:</label>
                            <textarea id="observaciones_pago" rows="10" type="text" class="form-control form-control-lg"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="submit" id="btnSubirpago"  class="btn btn-primary font-weight-bold" value="Guardar">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-bs-dismiss="modal">Cerrar</button> 
                </div>
            </form>
        </div>
    </div>
</div>