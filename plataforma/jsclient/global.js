$(document).ready(function() {
    validarSesion();
    window.history.pushState(null, "", window.location.href);
    window.onpopstate = function () {
        window.history.pushState(null, "", window.location.href);
    };
});

// Ocultar el spinner si el usuario regresa con el botón de retroceso
window.addEventListener("pageshow", function(event) {
    if (event.persisted) {
        loaderhide();
    }
});

// ========== BOTON CARGANDO ==========
function btncargar(idBtn){
    const btnGuardar = document.getElementById(`${idBtn}`);
    btnGuardar.disabled = true;
    btnGuardar.value = "Cargando...";
}

function btnNoCargar(idBtn){
    const btnGuardar = document.getElementById(`${idBtn}`);
    btnGuardar.disabled = false;
    btnGuardar.value = "Guardar";
}

// ========== SPINNER ==========
function loadershow() {
    const overlay = document.getElementById('overlay');
    overlay.classList.add('show');  // Muestra el spinner con un fade-in
}

function loaderhide() {
    const overlay = document.getElementById('overlay');
    overlay.classList.remove('show');  // Oculta el spinner con un fade-out
}

// function loadershow(){
//     $('#spinner').addClass('show');
// }
// function loaderhide(){
//     $('#spinner').removeClass('show');
// }

//============ ABRIR UN MODAL
function abrirModal(id, form){
    if ($(`#${form}`).length && $(`#${form}`)[0].elements.length > 0) {
        $(`#${form}`)[0].reset();
    }
    $(`#${id}`).modal({ backdrop: 'static', keyboard: false });
    $(`#${id}`).modal('show');
}

// =========== FUNCION PARA VALIDAR UNA SESION
function validarSesion() {
    const sesion = JSON.parse(localStorage.getItem("usuario"));

    if (!sesion || !sesion.idUsuario) {
        window.location.href = "index.php";
    } else{
        menu(sesion);
        perfil(sesion);
    }
}

// =========== CARGAR EL MENÚ PRINCIPAL
async function menu(sesion) {
    const { idUsuario, nombre } = sesion;
    const storageKey = "menu";
    const container = document.getElementById("kt_aside_menu_container");

    const getCurrentPage = () => window.location.pathname.split("/").pop();

    const createElement = (tag, options = {}) => {
        const el = document.createElement(tag);
        Object.entries(options).forEach(([key, value]) => {
            if (key === "html") el.innerHTML = value;
            else if (key === "text") el.textContent = value;
            else if (key === "attributes") {
                Object.entries(value).forEach(([attr, val]) => el.setAttribute(attr, val));
            } else {
                el[key] = value;
            }
        });
        return el;
    };

    const renderMenu = (menuData) => {
        const currentPage = getCurrentPage();
        const fragment = document.createDocumentFragment();

        const wrapper = createElement("div", {
            className: "w-100 hover-scroll-overlay-y d-flex pe-2", // Eliminamos la clase fade-in
            id: "kt_aside_menu_wrapper",
            attributes: {
                "data-kt-scroll": "true",
                "data-kt-scroll-activate": "{default: false, lg: true}",
                "data-kt-scroll-height": "auto",
                "data-kt-scroll-dependencies": "#kt_aside_logo, #kt_aside_footer",
                "data-kt-scroll-wrappers": "#kt_aside, #kt_aside_menu, #kt_aside_menu_wrapper",
                "data-kt-scroll-offset": "100"
            }
        });

        const menuDiv = createElement("div", {
            className: "menu menu-column menu-rounded menu-sub-indention menu-active-bg fw-semibold my-auto",
            id: "kt_aside_menu",
            attributes: { "data-kt-menu": "true" }
        });

        menuData.forEach(({ Url, Seccion }) => {
            const menuItem = createElement("div", { className: "menu-item" });

            const a = createElement("a", {
                className: `menu-link ${currentPage === Url ? " active" : ""}`,
                href: Url
            });

            const iconSpan = createElement("span", {
                className: "menu-icon",
                html: `
                    <span class="menu-icon">
                        <i class="ki-duotone ki-black-right fs-2"></i>
                    </span>
                `
            });

            const titleSpan = createElement("span", {
                className: "menu-title",
                text: Seccion
            });

            a.append(iconSpan, titleSpan);
            menuItem.appendChild(a);
            menuDiv.appendChild(menuItem);
        });

        wrapper.appendChild(menuDiv);
        container.innerHTML = "";
        container.appendChild(wrapper);

        // Agregar evento de carga de spinner al hacer clic en cualquier enlace del menú
        const menuLinks = menuDiv.querySelectorAll("a");
        menuLinks.forEach(link => {
            link.addEventListener("click", function(event) {
                event.preventDefault();
                // loadershow();
                window.location.href = link.href;
            });
        });
    };

    const loadMenuFromCache = () => {
        const cachedMenu = localStorage.getItem(storageKey);
        if (cachedMenu) {
            try {
                renderMenu(JSON.parse(cachedMenu));
            } catch (e) {
                console.warn("Error al parsear menú en cache:", e);
            }
        }
    };

    const fetchMenuFromServer = async () => {
        try {
            const response = await fetch("./global/menu.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded",
                },
                body: new URLSearchParams({ Id: idUsuario, Usuario: nombre })
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const result = await response.json();

            if (result.status === "ok") {
                localStorage.setItem(storageKey, JSON.stringify(result.menu));
                renderMenu(result.menu);
            } else {
                console.error("Error:", result.message);
            }
        } catch (error) {
            console.error("Error de conexión:", error);
        }
    };

    loadMenuFromCache();
    await fetchMenuFromServer();
}


function cerrarSesion() {
    localStorage.removeItem("usuario");
    window.location.href = "index.php";
}

// ============= INFORMACIÓN DEL PERFIL 
function perfil(sesion){
    let NombreUser = `
        <div class="d-flex align-items-center">
            <div class="symbol symbol-circle symbol-40px">
                <img src="${sesion.rutaFoto ? sesion.rutaFoto : 'assets/images/blank.png'}"/>
            </div>
            <div class="ms-2">
                <a href="#" class="nombre-cortado text-gray-800 text-hover-primary fs-6 fw-bolder lh-1">
                    ${obtenerNombreApellido(sesion.nombreCompleto)}
                </a>
                <span class="text-muted fw-bold d-block fs-7 lh-1">${sesion.tipoUsuario}</span>
            </div>
        </div>
    `;
    let perfil = `
        <div class="menu-item px-3">
            <div class="menu-content d-flex align-items-center px-3">
                <div class="symbol symbol-50px me-5">
                    <img src="${sesion.rutaFoto ? sesion.rutaFoto : 'assets/images/blank.png'}"/>
                </div>
                <div class="d-flex flex-column">
                    <div class="fw-bolder d-flex align-items-center fs-5">${sesion.nombre}</div>
                </div>
            </div>
        </div>
        <div class="separator my-2"></div>
        <div class="menu-item px-5">
            <a href="../../demo3/dist/account/overview.html" class="menu-link px-5">Mi Perfil</a>
        </div>
        <div class="separator my-2"></div>
        <div class="menu-item px-5">
            <a href="javascript:;" onclick="cerrarSesion()" class="menu-link px-5">Cerrar Sesión</a>
        </div>
    `;
    document.getElementById("nombrePerfil").innerHTML = NombreUser;
    document.getElementById("divMenuP").innerHTML = perfil;
}

function obtenerNombreApellido(nombreCompleto) {
    let partes = nombreCompleto.trim().split(/\s+/); 
    if (partes.length < 2) return nombreCompleto;

    let apellidoMaterno = partes.pop(); 
    let apellidoPaterno = partes.pop();
    let primerNombre = partes[0];
    
    return `${nombreCompleto}`;
}