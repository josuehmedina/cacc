<div class="modal fade" id="modalAgregarAlumnos" tabindex="-1" role="dialog" aria-labelledby="exampleModalSizeXl" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-900px" role="document">
        <div class="modal-content">
            <form action="javascript:void(0);" id="formcurso" method="post" onsubmit="guardarCurso()" autocomplete="off">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Nuevo Curso</h5>
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                        <span class="svg-icon svg-icon-1"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="black" /><rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="black" /></svg></span>
                    </div>
                </div>
                <div class="modal-body">
                    <input hidden id="idGrupo" />
                    <div class="row fv-row">
                        <div class="col-lg-6 mb-5">
                            <label class="d-flex align-items-center fs-5 fw-bold mb-2">Nombre:</label>
                            <input type="text" id="nombre" class="form-control form-control-lg" placeholder="Ingrese el nombre del instituto" />
                        </div>
                        <div class="col-lg-6 mb-5">
                            <label class="d-flex align-items-center fs-5 fw-bold mb-2">Directivo:</label>
                            <select id="directivo" class="form-select form-select-lg" data-control="select2" data-placeholder="Seleccione una opción">
                                <option>Seleccione</option>
                                <?php
                                    $stmt = $conn->query("SELECT usuarios_id, nombre FROM direccion");
                                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                        echo '<option value="' . $row['usuarios_id'] . '">' . $row['nombre'] . '</option>';
                                    }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="row fv-row">
                        <div class="col-lg-5 mb-5">
                            <label class="d-flex align-items-center fs-5 fw-bold mb-2">Cursos:</label>
                            <input type="text" id="cursos" class="form-control form-control-lg" placeholder="Ingrese el nombre del curso" />
                        </div>
                        <div class="col-lg-5 mb-5">
                            <label class="d-flex align-items-center fs-5 fw-bold mb-2">Precio:</label>
                            <input type="text" id="precio" class="form-control form-control-lg" placeholder="Ingrese el nombre del curso" />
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
                            <table id="tabla_cursos" class="table table-row-bordered table-row-gray-400 align-middle gs-0 gy-3">
                                <thead>
                                    <tr class="fw-bold fs-6 text-gray-800">
                                        <th width="60%">Curso</th>
                                        <th width="20%">Precio</th>
                                        <th>Eliminar</th>
                                    </tr>
                                </thead>
                                <tbody id="datosCursos"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="submit" id="btnguardarcurso" class="btn btn-primary font-weight-bold" value="Guardar">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-bs-dismiss="modal">Cerrar</button> 
                </div>
            </form>
        </div>
    </div>
</div>