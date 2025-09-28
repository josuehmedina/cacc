<!DOCTYPE html>
<html lang="es">
	<!--begin::Head-->
	<head>
		<title>CONECTA - CACC</title>
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<meta charset="utf-8" />
		<link rel="shortcut icon" href="assets/media/logos/favicon.ico" />
		<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
		<link href="assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
		<link href="assets/css/style.bundle.css" rel="stylesheet" type="text/css" />
		<style>
			.input-moderno {
			border: none;
			border-radius: 12px;
			background-color: #f8f9fa;
			box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
			transition: box-shadow 0.3s ease, border 0.3s ease;
			}

			.input-moderno:focus {
			box-shadow: 0 6px 12px rgba(0, 123, 255, 0.2);
			border: 1px solid #0d6efd;
			background-color: #fff;
			}

			.form-floating > label {
			color: #6c757d;
			transition: all 0.3s ease;
			}

			.input-moderno:focus + label {
			color: #0d6efd;
			}

			.icon-input {
			position: absolute;
			top: 50%;
			left: 1.25rem;
			transform: translateY(-50%);
			color: #6c757d;
			pointer-events: none;
			font-size: 1.2rem;
			}
		</style>
	</head>
	<!--end::Head-->
	<!--begin::Body-->
	<body id="kt_body" class="bg-body">
		<!--begin::Main-->
		<div class="d-flex flex-column flex-root">
			<!--begin::Authentication - Sign-in -->
			<div class="d-flex flex-column flex-column-fluid" 
                 style="background-image: url('assets/images/black-back.jpg'); background-size: auto">
				<!--begin::Content-->
				<div class="d-flex flex-center flex-column flex-column-fluid p-10 pb-lg-20">
					<!--begin::Wrapper-->
					<div class="w-lg-500px bg-body rounded shadow-sm p-10 p-lg-15 mx-auto">
						<!--begin::Form-->
						<form class="form w-100" novalidate="novalidate" id="loginForm" action="javascript:;" autocomplete="off">
							<div class="text-center mb-10">
								<h1 class="text-dark mb-3">Iniciar Sesión</h1>
								<div class="text-gray-400 fw-bold fs-4">Nuevo Aquí?
								    <a href="javascript:;" 
                                    class="link-primary fw-bolder">Crea una Cuenta</a>
                                </div>
							</div>
							<div class="form-floating mb-10 position-relative">
								<input type="text" class="form-control form-control-lg input-moderno ps-5" id="Usuario" placeholder="Usuario" />
								<label for="Usuario">Usuario</label>
								<!-- <i class="fa fa-user icon-input"></i> -->
							</div>
							<div class="form-floating mb-10 position-relative">
								<input type="password" class="form-control form-control-lg input-moderno ps-5" id="Password" placeholder="Contraseña" />
								<label for="Password">Contraseña</label>
								<!-- <i class="fa fa-lock icon-input"></i> -->
							</div>
							<div class="text-center">
								<!--begin::Submit button-->
								<button type="submit" id="kt_sign_in_submit" class="btn btn-lg btn-primary w-100 mb-5">
									<span class="indicator-label">Continuar</span>
									<span class="indicator-progress">Espere un momento...
									<span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
								</button>
							</div>
							<!--end::Actions-->
						</form>
						<!--end::Form-->
					</div>
					<!--end::Wrapper-->
				</div>
				<!--end::Content-->
			</div>
			<!--end::Authentication - Sign-in-->
		</div>
		<script>var hostUrl = "assets/";</script>
		<script src="assets/plugins/global/plugins.bundle.js"></script>
		<script src="assets/js/scripts.bundle.js"></script>
		<script src="jsclient/login.js"></script>
		<script>logeado()</script>
	</body>
	<!--end::Body-->
</html>