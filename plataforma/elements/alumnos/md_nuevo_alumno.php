<?php include '././conn/conexion.php'; ?>

<style>
    .imagePreview {
        width: 100%;
        height: 200px;
        border: 2px solid #dddddd;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 16px;
        color: #cccccc;
    }
    .imagePreview img {
        max-width: 100%;
        max-height: 100%;
    }
</style>

<!-- aria-hidden="true" -->
<div class="modal fade" id="kt_modal_create_app" tabindex="-1">
    <!--begin::Modal dialog-->
    <div class="modal-dialog modal-dialog-centered mw-900px">
        <!--begin::Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h2>Nuevo Alumno</h2>
                <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                    <span class="svg-icon svg-icon-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="black" /><rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="black" /></svg>
                    </span>
                </div>
            </div>
            <div class="modal-body py-lg-10 px-lg-10">
                <div class="stepper stepper-pills stepper-column d-flex flex-column flex-xl-row flex-row-fluid" id="kt_modal_create_app_stepper">
                    <div class="d-flex justify-content-center justify-content-xl-start flex-row-auto w-100 w-xl-300px">
                        <div class="stepper-nav">
                            <div class="stepper-item current" data-kt-stepper-element="nav">
                                <div class="stepper-wrapper">
                                    <div class="stepper-icon w-40px h-40px">
                                        <i class="ki-duotone ki-check fs-2 stepper-check"></i>
                                        <span class="stepper-number">1</span>
                                    </div>
                                    <div class="stepper-label">
                                        <h3 class="stepper-title">Datos</h3>
                                        <div class="stepper-desc fw-semibold">ingrese los datos del alumno</div>
                                    </div>
                                </div>
                                <div class="stepper-line h-40px"></div>
                            </div>
                            <div class="stepper-item" data-kt-stepper-element="nav">
                                <div class="stepper-wrapper">
                                    <div class="stepper-icon w-40px h-40px">
                                        <i class="ki-duotone ki-check fs-2 stepper-check"></i>
                                        <span class="stepper-number">2</span>
                                    </div>
                                    <div class="stepper-label">
                                        <h3 class="stepper-title">Documentos</h3>
                                        <div class="stepper-desc fw-semibold">Subir los documentos</div>
                                    </div>
                                </div>
                                <div class="stepper-line h-40px"></div>
                            </div>
                            <div class="stepper-item" data-kt-stepper-element="nav">
                                <div class="stepper-wrapper">
                                    <div class="stepper-icon w-40px h-40px">
                                        <i class="ki-duotone ki-check fs-2 stepper-check"></i>
                                        <span class="stepper-number">3</span>
                                    </div>
                                    <div class="stepper-label">
                                        <h3 class="stepper-title">Inscripción</h3>
                                        <div class="stepper-desc fw-semibold">Registrar pago inicial</div>
                                    </div>
                                </div>
                                <div class="stepper-line h-40px"></div>
                            </div>
                            <div class="stepper-item" data-kt-stepper-element="nav">
                                <div class="stepper-wrapper">
                                    <div class="stepper-icon w-40px h-40px">
                                        <i class="ki-duotone ki-check fs-2 stepper-check"></i>
                                        <span class="stepper-number">4</span>
                                    </div>
                                    <div class="stepper-label">
                                        <h3 class="stepper-title">Terminado</h3>
                                        <div class="stepper-desc fw-semibold">Revisar y enviar</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- ====================== -->
                    <div class="flex-row-fluid py-lg-5 px-lg-15">
                        <!--begin::Form-->
                        <form class="form" novalidate="novalidate" id="kt_modal_create_app_form">
                            <!--begin::Step 1-->
                            <div class="current" data-kt-stepper-element="content">
                                <div class="w-100">
                                    <div class="row fv-row">
                                        <div class="col-lg-12 mb-5">
                                            <label class="d-flex align-items-center fs-5 fw-bold mb-2">Nombre:</label>
                                            <input id="nombre" type="text" class="form-control form-control-lg" />
                                        </div>
                                    </div>
                                    <div class="row fv-row">
                                        <div class="col-lg-6 mb-5">
                                            <label class="d-flex align-items-center fs-5 fw-bold mb-2">Correo:</label>
                                            <input id="correo" type="text" class="form-control form-control-lg" />
                                        </div>
                                        <div class="col-lg-6 mb-5">
                                            <label class="d-flex align-items-center fs-5 fw-bold mb-2">Celular:</label>
                                            <input id="celular" type="text" class="form-control form-control-lg" />
                                        </div>
                                    </div>
                                    <div class="row fv-row mb-5">
                                        <div class="col-lg-12">
                                            <label class="d-flex align-items-center fs-5 fw-bold mb-2">Dirección:</label>
                                            <input id="direccion" type="text" class="form-control form-control-lg" />
                                        </div>
                                    </div>
                                    <div class="row fv-row">
                                        <div class="col-lg-6 mb-5">
                                            <label class="d-flex align-items-center fs-5 fw-bold mb-2">Ciudad:</label>
                                            <input id="ciudad" type="text" class="form-control form-control-lg" />
                                        </div>
                                        <div class="col-lg-6 mb-5">
                                            <label class="d-flex align-items-center fs-5 fw-bold mb-2">Estado:</label>
                                            <input id="estado" type="text" class="form-control form-control-lg" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--end::Step 1-->
                            <!--begin::Step 2-->
                            <div data-kt-stepper-element="content">
                                <div class="w-100">
                                    <div class="row fv-row">
                                        <div class="col-lg-6 mb-5">
                                            <label class="d-flex align-items-center fs-5 fw-bold mb-2">Num. 1 Referencia:</label>
                                            <input id="ref1" type="text" class="form-control form-control-lg" />
                                        </div>
                                        <div class="col-lg-6 mb-5">
                                            <label class="d-flex align-items-center fs-5 fw-bold mb-2">Num. 2 Referencia:</label>
                                            <input id="ref2" type="text" class="form-control form-control-lg" />
                                        </div>
                                    </div>
                                    <div class="row fv-row">
                                        <div class="col-lg-6 mb-5">
                                            <label class="d-flex align-items-center fs-5 fw-bold mb-2">Identificación Oficial:</label>
                                            <input type="file" id="ruta_ine" name="ruta_ine" class="file-input form-control" accept="image/*">
                                            <div class="imagePreview">Sin Imagen</div>
                                            <div class="result-preview"></div>
                                        </div>
                                        <div class="col-lg-6 mb-5">
                                            <label class="d-flex align-items-center fs-5 fw-bold mb-2">CURP:</label>
                                            <input type="text" id="ruta_curp" name="ruta_curp" class="form-control form-control-lg">
                                            <br>
                                            <label class="d-flex align-items-center fs-5 fw-bold mb-2">Aplicar beca:</label>
                                            <input type="number" id="monto_beca" name="monto_beca" class="form-control form-control-lg">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--end::Step 2-->
                            <!--begin::Step 3-->
                            <div data-kt-stepper-element="content">
                                <div class="w-100">
                                    <div class="row fv-row">
                                        <div class="col-lg-6 mb-5">
                                            <label class="d-flex align-items-center fs-5 fw-bold mb-2">Seleccione un curso:</label>
                                            <select id="curso_pago" onchange="cargarGrupos(this)" class="form-select form-control-lg">
                                                <option>Seleccione</option>
                                                <?php
                                                    $stmt = $conn->query("SELECT * FROM catalogo_cursos");
                                                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                                        echo '<option value="' . $row['id'] . '">' . $row['nombre_cursos'] . '</option>';
                                                    }
                                                ?>
                                            </select> 
                                        </div>
                                        <div class="col-lg-6 mb-5">
                                            <label class="d-flex align-items-center fs-5 fw-bold mb-2">Asignar Grupo:</label>
                                            <select id="grupo_asignado" class="form-select form-control-lg">
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row fv-row">
                                        <div class="col-lg-6 mb-5">
                                            <label class="d-flex align-items-center fs-5 fw-bold mb-2">Concepto:</label>
                                            <select id="concepto_pago" class="form-select form-control-lg">
                                                <option value="Sin concepto">Seleccione</option>
                                                <option>Inscripción</option>
                                                <option>Pago único</option>
                                                <option>Parcialidad</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-6 mb-5">
                                            <label class="d-flex align-items-center fs-5 fw-bold mb-2">Monto:</label>
                                            <input id="monto_pago" type="number" class="form-control form-control-lg" />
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
                                            <label class="d-flex align-items-center fs-5 fw-bold mb-2">Fecha de Pago:</label>
                                            <input id="fecha_pago" type="date" class="form-control form-control-lg" />
                                            <br>
                                            <label class="d-flex align-items-center fs-5 fw-bold mb-2">Observaciones:</label>
                                            <textarea id="observaciones_pago" rows="6" type="text" class="form-control form-control-lg"></textarea>
                                        </div>
                                    </div>
                                    <div class="row fv-row mb-5">
                                        <div class="col-lg-6">
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--end::Step 3-->
                            <!--begin::Step 5-->
                            <div data-kt-stepper-element="content">
                                <div class="w-100 text-center">
                                    <h1 class="fw-bolder text-dark mb-3">Registro Completo</h1>
                                    <div class="text-muted fw-bold fs-3">Enviar datos a validación</div>
                                    <div class="text-center px-4 py-15">
                                        <img src="assets/media/illustrations/sigma-1/4.png" alt="" class="w-100 mh-300px" />
                                    </div>
                                </div>
                            </div>
                            <!--end::Step 5-->
                            <!--begin::Actions-->
                            <div class="d-flex flex-stack pt-10">
                                <!--begin::Wrapper-->
                                <div class="me-2">
                                    <button type="button" class="btn btn-lg btn-light-primary me-3" data-kt-stepper-action="previous">
                                    <!--begin::Svg Icon | path: icons/duotune/arrows/arr063.svg-->
                                    <span class="svg-icon svg-icon-3 me-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <rect opacity="0.5" x="6" y="11" width="13" height="2" rx="1" fill="black" />
                                            <path d="M8.56569 11.4343L12.75 7.25C13.1642 6.83579 13.1642 6.16421 12.75 5.75C12.3358 5.33579 11.6642 5.33579 11.25 5.75L5.70711 11.2929C5.31658 11.6834 5.31658 12.3166 5.70711 12.7071L11.25 18.25C11.6642 18.6642 12.3358 18.6642 12.75 18.25C13.1642 17.8358 13.1642 17.1642 12.75 16.75L8.56569 12.5657C8.25327 12.2533 8.25327 11.7467 8.56569 11.4343Z" fill="black" />
                                        </svg>
                                    </span>
                                    <!--end::Svg Icon-->Atrás</button>
                                </div>
                                <!--end::Wrapper-->
                                <!--begin::Wrapper-->
                                <div>
                                    <button type="button" class="btn btn-lg btn-primary" data-kt-stepper-action="submit">
                                        <span class="indicator-label">Enviar
                                            <span class="svg-icon svg-icon-3 ms-2 me-0">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                    <rect opacity="0.5" x="18" y="13" width="13" height="2" rx="1" transform="rotate(-180 18 13)" fill="black" />
                                                    <path d="M15.4343 12.5657L11.25 16.75C10.8358 17.1642 10.8358 17.8358 11.25 18.25C11.6642 18.6642 12.3358 18.6642 12.75 18.25L18.2929 12.7071C18.6834 12.3166 18.6834 11.6834 18.2929 11.2929L12.75 5.75C12.3358 5.33579 11.6642 5.33579 11.25 5.75C10.8358 6.16421 10.8358 6.83579 11.25 7.25L15.4343 11.4343C15.7467 11.7467 15.7467 12.2533 15.4343 12.5657Z" fill="black" />
                                                </svg>
                                            </span>
                                        </span>
                                        <span class="indicator-progress">Procesando...
                                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                    </button>
                                    <button type="button" class="btn btn-lg btn-primary" data-kt-stepper-action="next">Continuar
                                        <span class="svg-icon svg-icon-3 ms-1 me-0">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                <rect opacity="0.5" x="18" y="13" width="13" height="2" rx="1" transform="rotate(-180 18 13)" fill="black" />
                                                <path d="M15.4343 12.5657L11.25 16.75C10.8358 17.1642 10.8358 17.8358 11.25 18.25C11.6642 18.6642 12.3358 18.6642 12.75 18.25L18.2929 12.7071C18.6834 12.3166 18.6834 11.6834 18.2929 11.2929L12.75 5.75C12.3358 5.33579 11.6642 5.33579 11.25 5.75C10.8358 6.16421 10.8358 6.83579 11.25 7.25L15.4343 11.4343C15.7467 11.7467 15.7467 12.2533 15.4343 12.5657Z" fill="black" />
                                            </svg>
                                        </span>
                                    </button>
                                </div>
                                <!--end::Wrapper-->
                            </div>
                            <!--end::Actions-->
                        </form>
                        <!--end::Form-->
                    </div>
                    <!--end::Content-->
                </div>
                <!--end::Stepper-->
            </div>
            <!--end::Modal body-->
        </div>
        <!--end::Modal content-->
    </div>
    <!--end::Modal dialog-->
</div>