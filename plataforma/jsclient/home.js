$(document).ready(function() {
    accesoDirecto();
});

function accesoDirecto(){
    let sesion = JSON.parse(localStorage.getItem("usuario"));

    let html = "";

    if( sesion.tipoUsuario === "Alumno"){
        html = `
            <div class="card card-xxl-stretch sombra-elegante">
                            <!--begin::Header-->
                <div class="card-header border-0 py-5" style="background-color:rgb(221, 221, 221)">
                    <h3 class="card-title fw-bolder text-black">Panel de Control</h3>
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body p-0">
                    <!--begin::Chart-->
                    <div class=" card-rounded-bottom" style="height: 100px"></div>
                    <!--end::Chart-->
                    <!--begin::Stats-->
                    <div class="card-p mt-n20 position-relative">
                        <div class="row g-0">
                            <div class="col px-6 py-8 rounded-2 me-7 mb-7" style="background-color:rgb(240, 152, 52)">
                                <a href="diplomados.php">
                                    <span class="svg-icon svg-icon-3x svg-icon-warning d-block my-2">
                                        <i class="fa fa-book fa-3x text-white"></i>
                                    </span>
                                    <a class="text-white fw-bold fs-6">Mis Diplomados</a>
                                </a>
                            </div>
                            <div class="col px-6 py-8 rounded-2 mb-7" style="background-color:rgb(66, 65, 151)">
                                <a href="cronograma.php">
                                    <span class="svg-icon svg-icon-3x svg-icon-primary d-block my-2">
                                        <i class="fa fa-calendar-alt fa-3x text-white"></i>
                                    </span>
                                    <a class="text-white fw-bold fs-6">Próximas clases</a>
                                </a>
                            </div>
                        </div>
                        <div class="row g-0">
                            <div class="col px-6 py-8 rounded-2 me-7" style="background-color:rgb(37, 177, 142)">
                                <a href="estado_cuenta.php">
                                    <span class="svg-icon svg-icon-3x svg-icon-danger d-block my-2">
                                        <i class="fa fa-credit-card fa-3x text-white"></i>
                                    </span>
                                    <a class="text-white fw-bold fs-6 mt-2">Estado de Cuenta</a>
                                </a>
                            </div>
                            <div class="col px-6 py-8 rounded-2" style="background-color:rgb(192, 62, 69)">
                                <a href="material.php">
                                    <span class="svg-icon svg-icon-3x svg-icon-success d-block my-2">
                                        <i class="fa fa-folder-open fa-3x text-white"></i>
                                    </span>
                                    <a class="text-white fw-bold fs-6 mt-2">Material de Apoyo</a>
                                </a>
                            </div>
                        </div>
                        <!--end::Row-->
                    </div>
                    <!--end::Stats-->
                </div>
                <!--end::Body-->
            </div>`;
        
    }
    document.getElementById("kt_content_container").innerHTML = html;
}