"use strict";
var KTSigninGeneral = (function () {
  var e, t, i;
  return {
    init: function () {
      (e = document.querySelector("#kt_sign_in_form")),
        (t = document.querySelector("#kt_sign_in_submit")),
        (i = FormValidation.formValidation(e, {
          fields: {
            email: {
              validators: { notEmpty: { message: "El usuario es requerido" },},
            },
            password: {
              validators: { notEmpty: { message: "La contraseña es requerida" } },
            },
          },
          plugins: {
            trigger: new FormValidation.plugins.Trigger(),
            bootstrap: new FormValidation.plugins.Bootstrap5({
              rowSelector: ".fv-row",
              eleInvalidClass: "",
              eleValidClass: "",
            }),
          },
        })),
        t.addEventListener("click", function (n) {
          n.preventDefault(),
            i.validate().then(function (i) {
              "Valid" == i
                ? (t.setAttribute("data-kt-indicator", "on"),
                  (t.disabled = !0),
                    (function () {
                        const email = e.querySelector('[name="email"]').value;
                        const password = e.querySelector('[name="password"]').value;

                        fetch("public/login.php", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/x-www-form-urlencoded",
                        },
                        body: new URLSearchParams({
                            usuario: email,
                            contrasena: password,
                        }),
                        })
                        .then((res) => res.json())
                        .then((data) => {
                            t.removeAttribute("data-kt-indicator");
                            t.disabled = false;

                            if (data.status === "ok") {
                                // Guardar token JWT
                                localStorage.setItem("token", data.token);
                                localStorage.setItem("usuario", JSON.stringify(data.usuario));

                                // Guardar el token como cookie con duración de 10 años
                                const diezAnios = 60 * 60 * 24 * 365 * 10; // en segundos
                                document.cookie = `token=${data.token}; path=/; max-age=${diezAnios}`;

                                Swal.fire({
                                    icon: 'success',
                                    title: '¡Has iniciado sesión exitosamente!',
                                    showConfirmButton: false,
                                    timer: 2000,
                                    timerProgressBar: true,
                                    didClose: () => {
                                        e.querySelector('[name="email"]').value = "";
                                        e.querySelector('[name="password"]').value = "";
                                        $("#kt_body").fadeOut(400, function () {
                                            window.location.href = "home.php";
                                        });
                                    }
                                });

                            } else {
                                Swal.fire({
                                    text: data.message || "Credenciales incorrectas",
                                    icon: "error",
                                    buttonsStyling: !1,
                                    confirmButtonText: "¡Ok, lo tengo!",
                                    customClass: { confirmButton: "btn btn-primary" },
                                });
                            }
                        })
                        .catch((error) => {
                            t.removeAttribute("data-kt-indicator");
                            t.disabled = false;
                            Swal.fire({
                                text: "Ocurrió un error al intentar iniciar sesión.",
                                icon: "error",
                                buttonsStyling: !1,
                                confirmButtonText: "¡Ok, lo tengo!",
                                customClass: { confirmButton: "btn btn-primary" },
                            });
                            console.error("Login error:", error);
                        });

                    })()
                )
                : Swal.fire({
                    text: "Lo sentimos, parece que se detectaron algunos errores, por favor inténtalo de nuevo.",
                    icon: "error",
                    buttonsStyling: !1,
                    confirmButtonText: "¡Ok, lo tengo!",
                    customClass: { confirmButton: "btn btn-primary" },
                  });
            });
        });
    },
  };
})();
KTUtil.onDOMContentLoaded(function () {
  KTSigninGeneral.init();
});
