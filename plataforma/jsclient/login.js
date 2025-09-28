function logeado() {
    const sesion = JSON.parse(localStorage.getItem("usuario"));

    if (sesion && sesion.idUsuario) {
        window.location.href = "home.php";
    }
}

$("#loginForm").submit(function(event) {
    event.preventDefault();
    let button = document.getElementById("kt_sign_in_submit");
    button.querySelector(".indicator-label").style.display    = "none";
    button.querySelector(".indicator-progress").style.display = "inline-block";
    button.disabled = true;

    var usuario  = document.getElementById("Usuario").value.trim();
    var password = document.getElementById("Password").value.trim();

    $.post("controller/login.php", { Usuario: usuario, Password: password }, async function(response) {
        if (response.status === "ok") {

            localStorage.setItem("usuario", JSON.stringify({ 
                idUsuario: response.Id, 
                nombre: response.Usuario, 
                nombreCompleto: response.Nombre,
                tipoUsuario: response.Tipo_usuario,
                rutaFoto: response.Ruta_foto,
                id_alumno: response.Id_alumno
             }));

            if ("serviceWorker" in navigator && "PushManager" in window) {
                try {
                    const registration = await navigator.serviceWorker.register("sw.js");
                    console.log("Service Worker registrado:", registration);

                    // Solicitar permisos de notificación
                    const permission = await Notification.requestPermission();
                    if (permission === "granted") {
                        console.log("Notificaciones activadas.");

                        // Obtener la suscripción del usuario
                        const subscription = await registration.pushManager.subscribe({
                            userVisibleOnly: true,
                            applicationServerKey: "TU_PUBLIC_KEY"
                        });

                        // Guardar la suscripción en la base de datos
                        await fetch("guardar_suscripcion.php", {
                            method: "POST",
                            body: JSON.stringify({ 
                                idUsuario: response.Id, 
                                subscription 
                            }),
                            headers: { "Content-Type": "application/json" }
                        });

                        console.log("Suscripción enviada al servidor.");
                    } else {
                        console.warn("El usuario no permitió notificaciones.");
                    }
                } catch (error) {
                    console.error("Error al registrar el Service Worker:", error);
                }
            }

            $("#kt_body").fadeOut(400, function() {
                window.location.href = "home.php";
            });
        } else {
            button.querySelector(".indicator-label").style.display = "block";
            button.querySelector(".indicator-progress").style.display = "none";
            button.disabled = false;
        }
    }, "json")
    .fail(function(jqXHR, textStatus, errorThrown) {
        console.error("Error:", errorThrown);
        button.querySelector(".indicator-label").style.display = "block";
        button.querySelector(".indicator-progress").style.display = "none";
        button.disabled = false;
    });
});
