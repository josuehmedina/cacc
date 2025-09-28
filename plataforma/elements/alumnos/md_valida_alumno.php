
<div class="modal fade" id="modalValidaAlumno" tabindex="-1" role="dialog" aria-labelledby="exampleModalSizeXl" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-900px" role="document">
        <div class="modal-content">
            <form action="javascript:void(0);" method="post" onsubmit="validaAlumno()" autocomplete="off">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Validar Datos del Alumno</h5>
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                        <span class="svg-icon svg-icon-1"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="black" /><rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="black" /></svg></span>
                    </div>
                </div>
                <div class="modal-body">
                    <input hidden id="idAlum" />
                    <input hidden id="idCurso" />
                    <div class="row">
                        <div class="col-xl-6 mb-3">
                            <div class="form-group">
                                <label>Nombre:</label>
                                <input disabled id="nombreV" type="text" class="form-control form-control-lg"/>
                            </div>
                        </div>
                        <div class="col-xl-3 mb-3">
                            <div class="form-group">
                                <label>Correo:</label>
                                <input disabled id="correoV" type="text" class="form-control form-control-lg"/>
                            </div>
                        </div>
                        <div class="col-xl-3 mb-3">
                            <div class="form-group">
                                <label>Celular:</label>
                                <input disabled id="celularV" type="text" class="form-control form-control-lg"/>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xl-6 mb-3">
                            <div class="form-group">
                                <label>Dirección:</label>
                                <input disabled id="direccionV" type="text" class="form-control form-control-lg"/>
                            </div>
                        </div>
                        <div class="col-xl-3 mb-3">
                            <div class="form-group">
                                <label>Ciudad:</label>
                                <input disabled id="ciudadV" type="text" class="form-control form-control-lg">
                            </div>
                        </div>    
                        <div class="col-xl-3 mb-3">
                            <div class="form-group">
                                <label>Estado:</label>
                                <input disabled id="estadoV" type="text" class="form-control form-control-lg">
                            </div>
                        </div>                   
                    </div>
                    <div class="row">
                        <div class="col-xl-6 mb-3">
                            <div class="form-group">
                                <label>Número de Referencia 1:</label>
                                <input disabled id="ref1V" type="text" class="form-control form-control-lg">
                            </div>
                        </div>  
                        <div class="col-xl-6 mb-3">
                            <div class="form-group">
                                <label>Número de Referencia 2:</label>
                                <input disabled id="ref2V" type="text" class="form-control form-control-lg">
                            </div>
                        </div>  
                    </div>
                    <div class="row">
                        <div class="col-xl-12 mb-3">
                            <div class="form-group">
                                <label>Diplomado a aplicar:</label>
                                <!-- <input disabled id="cursoV" type="text" class="form-control form-control-lg"> -->
                                <select id="cursoV" class="form-select form-control-lg">
                                        <?php
                                            $stmt = $conn->query("SELECT * FROM catalogo_cursos");
                                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                                echo '<option value="' . $row['id'] . '">' . $row['nombre_cursos'] . '</option>';
                                            }
                                        ?>
                                </select>
                            </div>
                        </div> 
                    </div>
                    <div class="row">
                        <div class="col-xl-4 mb-3">
                            <div class="form-group">
                                <label>Concepto:</label>
                                <input disabled id="concepto_pagoV" type="text" class="form-control form-control-lg">
                            </div>
                        </div>
                        <div class="col-xl-4 mb-3">
                            <div class="form-group">
                                <label>Monto:</label>
                                <input disabled id="monto_pagoV" type="text" class="form-control form-control-lg">
                            </div>
                        </div>
                        <div class="col-xl-4 mb-3">
                            <div class="form-group">
                                <label>Fecha de Pago:</label>
                                <input disabled id="fecha_pagoV" type="date" class="form-control form-control-lg">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="table-responsive">
                            <table class="table table-striped border rounded gy-5 gs-7">
                                <thead>
                                    <tr class="fw-bolder fs-6 text-gray-800 px-7">
                                        <th style="text-align: center">Id</th>
                                        <th>Documento</th>
                                        <th>Ver</th>
                                    </tr>
                                </thead>
                                <tbody id="docs"></tbody>
                            </table>
                        </div>
                    </div>
                    <div class="row">
                    <div class="col-xl-12 mb-3">
                            <label class="d-flex align-items-center fs-5 fw-bold mb-2">Observaciones:</label>
                            <textarea id="observaciones_pagoV" rows="6" type="text" class="form-control form-control-lg"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" id="btnvalida" class="btn btn-lg btn-success" data-kt-stepper-action="submit">
                        <span class="indicator-label">Validar
                            <span class="svg-icon svg-icon-3 ms-2 me-0">
                                <i class="fas fa-arrow-right"></i>
                            </span>
                        </span>
                        <span class="indicator-progress">Procesando...
                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                    </button>
                    <button type="button" id="btncorrecion" onclick="correccion()" class="btn btn-lg btn-danger">
                        <span class="indicator-label">Mandar a Corrección
                            <span class="svg-icon svg-icon-3 ms-2 me-0">
                                <i class="fas fa-arrow-left"></i>
                            </span>
                        </span>
                        <span class="indicator-progress">Procesando...
                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                    </button>
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-bs-dismiss="modal">Cancelar</button> 
                </div>
            </form>
        </div>
    </div>
</div>