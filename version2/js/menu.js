document.addEventListener('DOMContentLoaded', function () {
    const token = localStorage.getItem('token');

    fetch('public/get_menu.php', {
        method: 'GET',
        headers: {
            'Authorization': 'Bearer ' + token
        }
    })
    .then(res => {
        if (!res.ok) throw new Error("No autorizado");
        return res.json();
    })
    .then(data => {
        console.log(data);

        const menuContainer = document.getElementById('menu');
        menuContainer.innerHTML = '';

        data.menu.forEach(item => {
            const spanLink = document.createElement('span');
            spanLink.classList.add('menu-link');

            const spanIcon = document.createElement('span');
            spanIcon.classList.add('menu-icon');
            spanIcon.innerHTML = '<i class="ki-duotone ki-black-right fs-2"></i>';

            const spanTitle = document.createElement('span');
            spanTitle.classList.add('menu-title');
            spanTitle.textContent = item.Seccion;

            spanLink.appendChild(spanIcon);
            spanLink.appendChild(spanTitle);
            menuContainer.appendChild(spanLink);
        });

    })
    .catch(err => {
        alert("Token inválido o expirado. Redirigiendo al login...");
        localStorage.removeItem('token');
        window.location.href = "../index.php";
    });
});