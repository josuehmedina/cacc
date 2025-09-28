<div class="modal fade" id="modalAgregarAlumnos" tabindex="-1" role="dialog" aria-labelledby="exampleModalSizeXl" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-900px" role="document">
        <div class="modal-content">
            <form action="javascript:void(0);" autocomplete="off">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Alumnos inscritos al Grupo</h5>
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                        <span class="svg-icon svg-icon-1"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="black" /><rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="black" /></svg></span>
                    </div>
                </div>
                <div class="modal-body">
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
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-bs-dismiss="modal">Cerrar</button> 
                </div>
            </form>
        </div>
    </div>
</div>