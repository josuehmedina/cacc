<!DOCTYPE html>
<html lang="es">
	<!--begin::Head-->
	<head>
		<title>CONECTA - CACC</title>
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<meta charset="utf-8" />
		<link rel="shortcut icon" href="assets/images/Corportativo CACC 2.png" />
		<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
		<link href="assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
		<link href="assets/css/style.bundle.css" rel="stylesheet" type="text/css" />
        <link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css"/>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flaticon@1.0.0/flaticon.css">
        <link href="assets/css/fancybox.css" rel="stylesheet" type="text/css"/>
		<link rel="stylesheet" href="assets/css/general.css" />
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
	</head>
	<!--end::Head-->
	<!--begin::Body-->
	<body id="kt_body">
		<?php include 'global/cargando.php'; ?>
		<!--begin::Main-->
		<!--begin::Root-->
		<div class="d-flex flex-column flex-root">
			<!--begin::Page-->
			<div class="page d-flex flex-row flex-column-fluid">
				<!--begin::Aside-->
				<div id="kt_aside" class="aside py-9 sombra-elegante" data-kt-drawer="true" data-kt-drawer-name="aside" data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="{default:'200px', '300px': '250px'}" data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_aside_toggle">
					<!--begin::Brand-->
					<div class="aside-logo flex-column-auto px-9 mb-9" id="kt_aside_logo">
						<!--begin::Logo-->
						<!--end::Logo-->
					</div>
					<!--end::Brand-->
					<!-- =================== MENU GENERAL ==================== -->
					<div class="aside-menu flex-column-fluid ps-5 pe-3 mb-9" id="kt_aside_menu_container"></div>
					<div class="aside-footer flex-column-auto px-9" id="kt_aside_footer">
						<div id="nombrePerfil"></div>
					</div>
				</div>
				<!--end::Aside-->
				<!--begin::Wrapper-->
				<div class="wrapper d-flex flex-column flex-row-fluid" id="kt_wrapper">
					<!--begin::Header-->
					<div id="kt_header" class="header">
						<!--begin::Container-->
						<div class="container d-flex align-items-center justify-content-between" id="kt_header_container">
							<!--begin::Page title-->
							<div class="page-title d-flex flex-column align-items-start justify-content-center flex-wrap me-lg-2 pb-10 pb-lg-0" data-kt-swapper="true" data-kt-swapper-mode="prepend" data-kt-swapper-parent="{default: '#kt_content_container', lg: '#kt_header_container'}">
								<!--begin::Heading-->
								<h1 class="d-flex flex-column text-dark fw-bold my-0 fs-1">Control de Ingresos
								<small class="text-muted fs-6 fw-semibold ms-1 pt-1">Totales</small></h1>
								<!--end::Heading-->
							</div>
							<!--end::Page title=-->
							<div class="d-flex d-lg-none align-items-center ms-n2 me-2">
								<div class="btn btn-icon btn-active-icon-primary" id="kt_aside_toggle">
									<span class="svg-icon svg-icon-1 svg-icon-primary mt-1">
										<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" 
											viewBox="0 0 24 24" fill="none">
											<path d="M21 7H3C2.4 7 2 6.6 2 6V4C2 3.4 2.4 3 3 3H21C21.6 3 22 3.4 22 4V6C22 6.6 21.6 7 21 7Z" fill="currentColor" />
											<path opacity="0.3" d="M21 14H3C2.4 14 2 13.6 2 13V11C2 10.4 2.4 10 3 10H21C21.6 10 22 10.4 22 11V13C22 13.6 21.6 14 21 14ZM22 20V18C22 17.4 21.6 17 21 17H3C2.4 17 2 17.4 2 18V20C2 20.6 2.4 21 3 21H21C21.6 21 22 20.6 22 21Z" fill="currentColor" />
										</svg>
									</span>
								</div>
								<!-- <a href="home.php" class="d-flex align-items-center">
									<img src="assets/images/Corportativo CACC 3.png" class="h-20px" />
								</a> -->
							</div>
							<!-- ================== OPCIONES DE PERFIL INI ================== -->
							<div class="d-flex flex-stack">
								<div id="menu">
									<div class="ms-3">
										<div class="btn btn-icon btn-color-primary btn-active-light-primary btn-outline w-40px h-40px" data-kt-menu-trigger="click" data-kt-menu-overflow="true" data-kt-menu-placement="top-end">
											<span class="svg-icon svg-icon-2x text-gray-800 dark:text-gray-200">
												<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
													<path opacity="0.3" d="M22.1 11.5V12.6C22.1 13.2 21.7 13.6 21.2 13.7L19.9 13.9C19.7 14.7 19.4 15.5 18.9 16.2L19.7 17.2999C20 17.6999 20 18.3999 19.6 18.7999L18.8 19.6C18.4 20 17.8 20 17.3 19.7L16.2 18.9C15.5 19.3 14.7 19.7 13.9 19.9L13.7 21.2C13.6 21.7 13.1 22.1 12.6 22.1H11.5C10.9 22.1 10.5 21.7 10.4 21.2L10.2 19.9C9.4 19.7 8.6 19.4 7.9 18.9L6.8 19.7C6.4 20 5.7 20 5.3 19.6L4.5 18.7999C4.1 18.3999 4.1 17.7999 4.4 17.2999L5.2 16.2C4.8 15.5 4.4 14.7 4.2 13.9L2.9 13.7C2.4 13.6 2 13.1 2 12.6V11.5C2 10.9 2.4 10.5 2.9 10.4L4.2 10.2C4.4 9.39995 4.7 8.60002 5.2 7.90002L4.4 6.79993C4.1 6.39993 4.1 5.69993 4.5 5.29993L5.3 4.5C5.7 4.1 6.3 4.10002 6.8 4.40002L7.9 5.19995C8.6 4.79995 9.4 4.39995 10.2 4.19995L10.4 2.90002C10.5 2.40002 11 2 11.5 2H12.6C13.2 2 13.6 2.40002 13.7 2.90002L13.9 4.19995C14.7 4.39995 15.5 4.69995 16.2 5.19995L17.3 4.40002C17.7 4.10002 18.4 4.1 18.8 4.5L19.6 5.29993C20 5.69993 20 6.29993 19.7 6.79993L18.9 7.90002C19.3 8.60002 19.7 9.39995 19.9 10.2L21.2 10.4C21.7 10.5 22.1 11 22.1 11.5ZM12.1 8.59998C10.2 8.59998 8.6 10.2 8.6 12.1C8.6 14 10.2 15.6 12.1 15.6C14 15.6 15.6 14 15.6 12.1C15.6 10.2 14 8.59998 12.1 8.59998Z" fill="currentColor"/>
													<path d="M17.1 12.1C17.1 14.9 14.9 17.1 12.1 17.1C9.30001 17.1 7.10001 14.9 7.10001 12.1C7.10001 9.29998 9.30001 7.09998 12.1 7.09998C14.9 7.09998 17.1 9.29998 17.1 12.1ZM12.1 10.1C11 10.1 10.1 11 10.1 12.1C10.1 13.2 11 14.1 12.1 14.1C13.2 14.1 14.1 13.2 14.1 12.1C14.1 11 13.2 10.1 12.1 10.1Z" fill="currentColor"/>
												</svg>
											</span>
										</div>
										<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg menu-state-primary fw-bold py-4 fs-6 w-275px" data-kt-menu="true">
											<div id="divMenuP"></div>
										</div>
									</div>
								</div>
								<!--end::Chat-->
								<?php include 'global/modo_oscuro.php' ?>
							</div>
							<!-- ================== OPCIONES DE PERFIL FIN ================== -->
						</div>
						<!--end::Container-->
					</div>
					<!--end::Header-->
					<?php include 'elements/control_ingresos/md_nuevo_pago.php'; ?>
					<?php include 'elements/control_ingresos/md_ver_pago.php'; ?>
					<!--begin::Content-->
					<!-- <div class="content d-flex flex-column flex-column-fluid" id="kt_content"> -->
						<!--begin::Container-->
						<div class="container-xxl" id="kt_content_container">
                            <div class="row g-5 g-xl-8">
                                <div class="col-xl-3">
									<!--begin::Statistics Widget 5-->
									<a href="#" class="card bg-body hoverable card-xl-stretch mb-xl-8">
										<!--begin::Body-->
										<div class="card-body">
											<div id="total_ano" class="text-gray-900 fw-bolder fs-2 mb-2 mt-5"></div>
											<div class="fw-bold text-gray-400">Ingreso Anual</div>
										</div>
										<!--end::Body-->
									</a>
									<!--end::Statistics Widget 5-->
								</div>
								<div class="col-xl-3">
									<!--begin::Statistics Widget 5-->
									<a href="#" class="card bg-success hoverable card-xl-stretch mb-xl-8">
										<!--begin::Body-->
										<div class="card-body">
											<div id="total_mes" class="text-gray-100 fw-bolder fs-2 mb-2 mt-5"></div>
											<div class="fw-bold text-gray-100">Ingreso Mensual</div>
										</div>
										<!--end::Body-->
									</a>
									<!--end::Statistics Widget 5-->
								</div>
								<div class="col-xl-3">
									<!--begin::Statistics Widget 5-->
									<a href="#" class="card bg-warning hoverable card-xl-stretch mb-xl-8">
										<!--begin::Body-->
										<div class="card-body">
											<div id="total_semana" class="text-white fw-bolder fs-2 mb-2 mt-5"></div>
											<div class="fw-bold text-white">Ingreso Semanal</div>
										</div>
										<!--end::Body-->
									</a>
									<!--end::Statistics Widget 5-->
								</div>
								<div class="col-xl-3">
									<!--begin::Statistics Widget 5-->
									<a href="#" class="card bg-info hoverable card-xl-stretch mb-5 mb-xl-8">
										<!--begin::Body-->
										<div class="card-body">
											<div id="total_dia" class="text-white fw-bolder fs-2 mb-2 mt-5"></div>
											<div class="fw-bold text-white">Ingreso del Día</div>
										</div>
										<!--end::Body-->
									</a>
									<!--end::Statistics Widget 5-->
								</div>
                            </div>
                            <div class="card card-xl-stretch mb-5 mb-xl-8 sombra-elegante">
                                <div class="card-body py-3">
									<div class="d-flex align-items-center w-100 mb-2 mb-lg-0 position-relative">
										<i class="ki-duotone ki-magnifier fs-2 text-gray-700 position-absolute top-50 translate-middle-y ms-4">
											<span class="path1"></span><span class="path2"></span>
										</i>
										<input id="miBuscador" type="text" class="form-control bg-transparent ps-13 fs-7 h-40px me-3" name="search" placeholder="Buscar" data-kt-search-element="input" autocomplete="off" />
									</div>
                                    <div class="table-responsive">
                                        <table id="kt_datatable_ingresos" class="table table-row-bordered table-row-gray-400 align-middle gs-0 gy-3">
                                            <thead>
                                                <tr class="fw-bolder fs-6 text-gray-800 px-7">
                                                    <th>Id</th>
                                                    <th>Nombre</th>
                                                    <th>Diplomado</th>
                                                    <th>Costo</th>
                                                    <th>Total Pagado</th>
													<th>Beca</th>
                                                    <th>Restante</th>
                                                    <th>Opciones</th>
                                                </tr>
                                            </thead>
                                            <tbody id="datos"></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
						</div>
						<!--end::Container-->
					<!-- </div> -->
					<!--end::Content-->
					<!--begin::Footer-->
					<div class="footer py-4 d-flex flex-lg-column" id="kt_footer">
						<!--begin::Container-->
						<div class="container d-flex flex-column flex-md-row flex-stack">
							<!--begin::Copyright-->
							<div class="text-dark order-2 order-md-1">
								<span class="text-gray-400 fw-bold me-1">Created by</span>
								<a href="https://idsoft.mx.nf/index.html" target="_blank" class="text-muted text-hover-primary fw-bold me-2 fs-6">Idsoft</a>
							</div>
							<!--end::Copyright-->
						</div>
						<!--end::Container-->
					</div>
					<!--end::Footer-->
				</div>
				<!--end::Wrapper-->
			</div>
			<!--end::Page-->
		</div>
		<!--end::Root-->

		<div id="kt_scrolltop" class="scrolltop" data-kt-scrolltop="true">
			<span class="svg-icon">
				<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
					<rect opacity="0.5" x="13" y="6" width="13" height="2" rx="1" transform="rotate(90 13 6)" fill="black" />
					<path d="M12.5657 8.56569L16.75 12.75C17.1642 13.1642 17.8358 13.1642 18.25 12.75C18.6642 12.3358 18.6642 11.6642 18.25 11.25L12.7071 5.70711C12.3166 5.31658 11.6834 5.31658 11.2929 5.70711L5.75 11.25C5.33579 11.6642 5.33579 12.3358 5.75 12.75C6.16421 13.1642 6.83579 13.1642 7.25 12.75L11.4343 8.56569C11.7467 8.25327 12.2533 8.25327 12.5657 8.56569Z" fill="black" />
				</svg>
			</span>
		</div>
		<script>var hostUrl = "assets/";</script>
		<script src="assets/plugins/global/plugins.bundle.js"></script>
		<script src="assets/js/scripts.bundle.js"></script>
        <script src="assets/plugins/custom/datatables/datatables.bundle.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script src="assets/js/fancybox.js"></script>
		<script src="jsclient/global.js"></script>
        <script src="jsclient/control_ingresos.js"></script>
	</body>
</html>