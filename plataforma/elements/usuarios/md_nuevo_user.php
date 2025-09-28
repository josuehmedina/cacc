<?php include '././conn/conexion.php'; ?>

<div class="modal fade" id="modalNuevoUsuario" tabindex="-1" role="dialog" aria-labelledby="exampleModalSizeXl" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <form action="javascript:void(0);" id="formUsuario" method="post" onsubmit="nuevoUsuario()" autocomplete="off">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Nuevo Usuario</h5>
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                        <span class="svg-icon svg-icon-1"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="black" /><rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="black" /></svg></span>
                    </div>
                </div>
                <div class="modal-body">
                    <!--<input hidden id="idhora" />-->
                    <div class="row">
                        <div class="col-xl-6 mb-3">
                            <div class="form-group">
                                <label>Nombre:</label>
                                <input required id="nombre" type="text" class="form-control form-control-lg"/>
                            </div>
                        </div>
                        <div class="col-xl-3 mb-3">
                            <div class="form-group">
                                <label>Usuario:</label>
                                <input required id="user" type="text" class="form-control form-control-lg"/>
                            </div>
                        </div>
                        <div class="col-xl-3 mb-3">
                            <div class="form-group">
                                <label>Contraseña:</label>
                                <input required id="pass" type="text" class="form-control form-control-lg"/>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xl-4 mb-3">
                            <div class="form-group">
                                <label>Fecha de Alta:</label>
                                <input required id="fechaAlta" type="date" class="form-control form-control-lg"/>
                            </div>
                        </div>
                        <div class="col-xl-4 mb-3">
                            <div class="form-group">
                                <label>Tipo de Usuario:</label>
                                <select id="tipoUsuario" onchange="selectCombos()" class="form-select select2">
                                    <option value="">Seleccione Tipo de Usuario</option>
                                    <?php
                                        $stmt = $conn->query("SELECT id, Tipo_usuarios FROM catalogo_tipos_usuarios");
                                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                            echo '<option value="' . $row['id'] . '">' . $row['Tipo_usuarios'] . '</option>';
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>    
                        <div class="col-xl-4 mb-3">
                            <div class="form-group">
                                <label>Activo:</label>
                                <select id="activo" class="form-select select2">
                                    <option value="">Seleccione</option>
                                    <option value="1" selected>Si</option>
                                    <option value="0">No</option>
                                </select>
                            </div>
                        </div>                   
                    </div>
                    <div class="row mt-5">
                        <div id="todosPermisosContainer">
                            <label>Permisos:</label>
                            <div id="todosPermisos" class="permisos-grid"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="submit" id="btnNuevoUser" class="btn btn-primary font-weight-bold" value="Guardar">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-bs-dismiss="modal">Cerrar</button> 
                </div>
            </form>
        </div>
    </div>
</div>