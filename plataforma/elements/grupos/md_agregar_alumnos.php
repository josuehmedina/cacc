<div class="modal fade" id="modalAgregarAlumnos" tabindex="-1" role="dialog" aria-labelledby="exampleModalSizeXl" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-900px" role="document">
        <div class="modal-content">
            <form action="javascript:void(0);" method="post" onsubmit="guardarAlumnos_enGrupo()" autocomplete="off">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Agregar Alumnos al Grupo</h5>
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                        <span class="svg-icon svg-icon-1"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="black" /><rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="black" /></svg></span>
                    </div>
                </div>
                <div class="modal-body">
                    <input hidden id="idGrupo" />
                    <div class="row fv-row">
                        <div class="col-lg-10 mb-5">
                            <label class="d-flex align-items-center fs-5 fw-bold mb-2">Alumno:</label>
                            <select id="alumno" onchange="cargarDip()" class="form-select form-control-lg">
                                <option value="">Seleccione</option>
                                <?php
                                    $stmt = $conn->query("SELECT A.Id, A.Nombre FROM alumnos A INNER JOIN inscritos_pagos IP ON A.Id=IP.Id_alumnos");
                                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                        echo '<option value="' . $row['Id'] . '">' . $row['Nombre'] . '</option>';
                                    }
                                ?> 
                            </select>
                        </div>
                        <div class="col-lg-2 mb-5">
                            <label class="d-flex align-items-center fs-5 fw-bold mb-2">Agregar:</label>
                            <button id="agregarlista" type="button" onclick="agregar_a_tabla()" class="btn btn-lg btn-primary">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="row fv-row">
                        <div class="table-responsive">
                            <table id="kt_datatable_agalumn" class="table table-row-bordered table-row-gray-400 align-middle gs-0 gy-3">
                                <thead>
                                    <tr class="fw-bold fs-6 text-gray-800">
                                        <th>Id</th>
                                        <th>Nombre Alumno</th>
                                        <th>Eliminar</th>
                                    </tr>
                                </thead>
                                <tbody id="datos"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="submit" id="btnguardaralumn" class="btn btn-primary font-weight-bold" value="Guardar">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-bs-dismiss="modal">Cerrar</button> 
                </div>
            </form>
        </div>
    </div>
</div>