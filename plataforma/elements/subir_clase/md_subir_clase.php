<?php include '././conn/conexion.php'; ?>

<div class="modal fade" id="modalSubirClase" tabindex="-1" role="dialog" aria-labelledby="exampleModalSizeXl" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-900px" role="document">
        <div class="modal-content">
            <form action="javascript:void(0);" id="formSubirClase" method="post" onsubmit="guardarClase()" autocomplete="off">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Subir Clase</h5>
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                        <span class="svg-icon svg-icon-1"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="black" /><rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="black" /></svg></span>
                    </div>
                </div>
                <div class="modal-body">
                    <!-- <div class="row fv-row">
                        <div class="col-lg-12 mb-5 text-center">
                            <button type="button" class="btn btn-danger" id="loginBtn">
                                <i class="fab fa-google"></i> Iniciar sesión con Google
                            </button>
                        </div>
                    </div> -->
                    <div class="row fv-row" id="formularioSubirClase">
                        <div class="col-lg-6 mb-5">
                            <label class="d-flex align-items-center fs-5 fw-bold mb-2">Nombre del Video:</label>
                            <input required id="title" placeholder="Tílulo del video" type="text" class="form-control form-control-lg"/>
                        </div>
                        <div class="col-lg-6 mb-5">
                            <label class="d-flex align-items-center fs-5 fw-bold mb-2">Descripción:</label>
                            <input required id="description" placeholder="Breve descripción del Video" type="text" class="form-control form-control-lg"/>
                        </div>
                        <div class="col-lg-6 mb-5">
                            <div class="form-group">
                                <label class="d-flex align-items-center fs-5 fw-bold mb-2">Privacidad:</label>
                                <select id="privacy" class="form-select form-control-lg" disabled="enabled">
                                    <option value="public">Público</option>
                                    <option value="unlisted" selected>No listado</option>
                                    <option value="private">Privado</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6 mb-5">
                            <label class="d-flex align-items-center fs-5 fw-bold mb-2">Grupo:</label>
                            <select id="escuela" class="form-select form-control-lg">
                                <option value="">Seleccione</option>
                                <?php
                                    $stmt = $conn->query("SELECT Id, Nombre_grupo FROM grupos");
                                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                        echo '<option value="' . $row['Id'] . '">' . $row['Nombre_grupo'] . '</option>';
                                    }
                                ?> 
                            </select>
                        </div>
                        <div class="col-lg-6 mb-5">
                            <div class="form-group">
                                <label class="d-flex align-items-center fs-5 fw-bold mb-2">Url:</label>
                                <input required id="url" placeholder="" type="text" class="form-control form-control-lg"/>
                            </div>
                        </div>
                        <!-- <div class="col-lg-12 mb-5">
                            <div class="table-responsive">
                                <table class="table table-row-bordered table-row-gray-400 align-middle gs-0 gy-3">
                                    <thead>
                                        <tr class="fw-bold fs-6 text-gray-800 text-center">
                                            <th style="width: 50%;">Elegir Video</th>
                                            <th>Progreso</th>
                                            <th>Ver</th>
                                            <th>Subir</th>
                                        </tr>
                                    </thead>
                                    <tbody id="datosVideo"></tbody>
                                </table>
                            </div>
                        </div> -->
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="submit" class="btn btn-primary font-weight-bold" value="Guardar">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-bs-dismiss="modal">Cerrar</button> 
                </div>
            </form>
        </div>
    </div>
</div>