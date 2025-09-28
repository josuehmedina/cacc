<div class="modal fade" id="modalUpdateGrupo" tabindex="-1" role="dialog" aria-labelledby="exampleModalSizeXl" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-900px" role="document">
        <div class="modal-content">
            <form action="javascript:void(0);" method="post" onsubmit="actualizarGrupo()" autocomplete="off">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Actualizar Grupo</h5>
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                        <span class="svg-icon svg-icon-1"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="black" /><rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="black" /></svg></span>
                    </div>
                </div>
                <div class="modal-body">
                    <input hidden id="idGrupoUP" />
                    <div class="row fv-row">
                        <div class="col-lg-6 mb-5">
                            <label class="d-flex align-items-center fs-5 fw-bold mb-2">Periodo:</label>
                            <input required id="nombreUP" placeholder="A, B, C" type="text" class="form-control form-control-lg"/>
                        </div>
                        <div class="col-lg-6 mb-5">
                            <label class="d-flex align-items-center fs-5 fw-bold mb-2">Instituto:</label>
                            <select id="escuelaUP" class="form-select form-control-lg">
                                <option value="">Seleccione</option>
                                <?php
                                    $stmt = $conn->query("SELECT id, nombre_escuelas FROM catalogo_escuelas");
                                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                        echo '<option value="' . $row['id'] . '">' . $row['nombre_escuelas'] . '</option>';
                                    }
                                ?> 
                            </select>
                        </div>
                    </div>
                    <div class="row fv-row">
                        <div class="col-lg-6 mb-5">
                            <label class="d-flex align-items-center fs-5 fw-bold mb-2">Diplomado:</label>
                            <select id="diplomadoUP" class="form-select form-control-lg">
                                <option value="">Seleccione</option>
                                <?php
                                    $stmt = $conn->query("SELECT id, nombre_cursos FROM catalogo_cursos");
                                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                        echo '<option value="' . $row['id'] . '">' . $row['nombre_cursos'] . '</option>';
                                    }
                                ?> 
                            </select>
                        </div>
                        <div class="col-lg-6 mb-5">
                            <div class="form-group">
                                <label class="d-flex align-items-center fs-5 fw-bold mb-2">Fecha de Inicio:</label>
                                <input required id="fecha_inicioUP" type="date" class="form-control form-control-lg"/>
                            </div>
                        </div>                 
                    </div>
                    <div class="row fv-row">
                        <div class="col-lg-6 mb-5">
                            <div class="form-group">
                                <label class="d-flex align-items-center fs-5 fw-bold mb-2">Fecha de Cierre:</label>
                                <input required id="fecha_finUP" type="date" class="form-control form-control-lg"/>
                            </div>
                        </div>  
                        <div class="col-lg-6 mb-5">
                            <div class="form-group">
                                <label class="d-flex align-items-center fs-5 fw-bold mb-2">Estatus:</label>
                                <select id="estatusUP" class="form-select form-control-lg">
                                    <option value="">Seleccione</option>
                                    <option value="1">Activo</option>
                                    <option value="0">Pausado</option>
                                </select>
                            </div>
                        </div> 
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="submit" id="btnactualizargrupo" class="btn btn-primary font-weight-bold" value="Guardar">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-bs-dismiss="modal">Cerrar</button> 
                </div>
            </form>
        </div>
    </div>
</div>