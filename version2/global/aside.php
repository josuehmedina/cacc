<!--begin::Aside-->
<div id="kt_aside" class="aside py-9" data-kt-drawer="true" data-kt-drawer-name="aside" data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="{default:'200px', '300px': '250px'}" data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_aside_toggle">
    <!--begin::Brand-->
    <div class="aside-logo flex-column-auto px-9 mb-9" id="kt_aside_logo">
        <!--begin::Logo-->
        <a href="../../demo3/dist/index.html">
            <img alt="Logo" src="assets/media/logos/demo3.svg" class="h-20px logo theme-light-show" />
            <img alt="Logo" src="assets/media/logos/demo3-dark.svg" class="h-20px logo theme-dark-show" />
        </a>
        <!--end::Logo-->
    </div>
    <!--end::Brand-->
    <!--begin::Aside menu-->
    <div class="aside-menu flex-column-fluid ps-5 pe-3 mb-9" id="kt_aside_menu">
        <!--begin::Aside Menu-->
        <div class="w-100 hover-scroll-overlay-y d-flex pe-2" id="kt_aside_menu_wrapper" data-kt-scroll="true" data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-height="auto" data-kt-scroll-dependencies="#kt_aside_logo, #kt_aside_footer" data-kt-scroll-wrappers="#kt_aside, #kt_aside_menu, #kt_aside_menu_wrapper" data-kt-scroll-offset="100">
            <!--begin::Menu-->
            <div class="menu menu-column menu-rounded menu-sub-indention menu-active-bg fw-semibold my-auto" id="#kt_aside_menu" data-kt-menu="true">
                <!--begin:Menu item-->
                <?php
                    require_once __DIR__ . '/../public/get_menu.php';

                    $menuHtml = '';
                    function isActive($page) {
                        return (basename($_SERVER['SCRIPT_NAME']) == $page) ? 'active' : '';
                    }

                    if (!empty($response['menu'])) {
                        foreach ($response['menu'] as $item) {
                            $seccion = htmlspecialchars($item['Seccion'], ENT_QUOTES, 'UTF-8');
                            echo '
                                <div class="menu-item" id="menu">
                                    <span class="menu-link '. isActive($item['Url']) .'">
                                        <span class="menu-icon">
                                            <i class="ki-duotone ki-black-right fs-2"></i>
                                        </span>
                                        <span class="menu-title">' . $seccion . '</span>
                                    </span>
                                </div>
                            ';
                        }
                    }
                ?>
            </div>
            <!--end::Menu-->
        </div>
        <!--end::Aside Menu-->
    </div>
    <!--end::Aside menu-->
    <!--begin::Footer-->
    <div class="aside-footer flex-column-auto px-9" id="kt_aside_footer">
        <?php include 'global/perfil.php' ?>
    </div>
    <!--end::Footer-->
</div>
<!--end::Aside-->
<!-- <script src="../js/menu.js"></script> -->