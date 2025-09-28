<div class="modal fade" id="modalDocenteActualizar" tabindex="-1" role="dialog" aria-labelledby="exampleModalSizeXl" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-900px" role="document">
        <div class="modal-content">
            <form action="javascript:void(0);" id="formDocenteActualizar" method="post" onsubmit="guardarActualizarDocente()" autocomplete="off">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Nuevo Docente</h5>
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                        <span class="svg-icon svg-icon-1"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="black" /><rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="black" /></svg></span>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="row fv-row">
                        <input type="hidden" id="idDocente" />
                        <div class="col-lg-6 mb-5">
                            <label class="d-flex align-items-center fs-5 fw-bold mb-2">Nombre:</label>
                            <input required id="nombreA" type="text" class="form-control form-control-lg"/>
                        </div>
                        <div class="col-lg-6 mb-5">
                            <label class="d-flex align-items-center fs-5 fw-bold mb-2">Correo:</label>
                            <input required id="correoA" type="text" class="form-control form-control-lg"/>
                        </div>
                    </div>
                    <div class="row fv-row">
                        <div class="col-lg-6 mb-5">
                            <div class="form-group">
                                <label class="d-flex align-items-center fs-5 fw-bold mb-2">Teléfono:</label>
                                <input required id="telefonoA" type="text" class="form-control form-control-lg"/>
                            </div>
                        </div> 
                        <div class="col-lg-6 mb-5">
                            <div class="form-group">
                                <label class="d-flex align-items-center fs-5 fw-bold mb-2">Lugar de Residencia:</label>
                                <input required id="residenciaA" type="text" class="form-control form-control-lg"/>
                            </div>
                        </div>                  
                    </div>
                    <div class="row fv-row">
                        <div class="col-lg-6 mb-5">
                            <div class="form-group">
                                <label class="d-flex align-items-center fs-5 fw-bold mb-2">Especialidad:</label>
                                <input required id="especialidadA" type="text" class="form-control form-control-lg"/>
                            </div>
                        </div> 
                        <div class="col-lg-6 mb-5">
                            <div class="form-group">
                                <label class="d-flex align-items-center fs-5 fw-bold mb-2">Fecha Ingreso:</label>
                                <input required id="fechaIngresoA" type="date" class="form-control form-control-lg"/>
                            </div>
                        </div> 
                    </div>
                    <div class="row fv-row">
                        <div class="col-lg-6 mb-5">
                        </div> 
                        <div class="col-lg-6 mb-5">
                            <div class="form-group">
                                <label class="d-flex align-items-center fs-5 fw-bold mb-2">Estatus:</label>
                                <select id="estatusA" class="form-select form-control-lg">
                                    <option value="1">Activo</option>
                                    <option value="0">Baja</option>
                                </select>
                            </div>
                        </div> 
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="submit" id="btnguardarDocenteA" class="btn btn-primary font-weight-bold" value="Guardar">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-bs-dismiss="modal">Cerrar</button> 
                </div>
            </form>
        </div>
    </div>
</div>