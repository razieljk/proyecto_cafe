// recuperar.js — lógica del formulario de recuperación de contraseña
let metodoActual = "email";

function seleccionarMetodo(metodo) {
  metodoActual = metodo;

  // Ocultar ambos campos
  document.getElementById("campo-email").classList.add("d-none");
  document.getElementById("campo-telefono").classList.add("d-none");

  // Resetear estilos de botones
  const btnEmail    = document.getElementById("btn-email");
  const btnTelefono = document.getElementById("btn-telefono");

  btnEmail.classList.remove("activo", "btn-outline-secondary");
  btnTelefono.classList.remove("activo", "btn-outline-secondary");

  // Activar el seleccionado
  if (metodo === "email") {
    document.getElementById("campo-email").classList.remove("d-none");
    btnEmail.classList.add("activo");
    btnTelefono.classList.add("btn-outline-secondary");
  } else {
    document.getElementById("campo-telefono").classList.remove("d-none");
    btnTelefono.classList.add("activo");
    btnEmail.classList.add("btn-outline-secondary");
  }
}

function enviarCodigo() {
  const valor =
    metodoActual === "email"
      ? document.getElementById("email").value.trim()
      : document.getElementById("telefono").value.trim();

  if (!valor) {
    alert(
      metodoActual === "email"
        ? "Ingresá tu correo electrónico."
        : "Ingresá tu número de celular."
    );
    return;
  }

  const btn = document.getElementById("btn-enviar");
  btn.disabled = true;
  btn.textContent = "Enviando...";

  fetch(RUTA_ENVIAR, {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded",
      "X-CSRF-TOKEN": CSRF_TOKEN,
    },
    body: `metodo=${metodoActual}&valor=${encodeURIComponent(valor)}`,
  })
    .then((res) => res.json())
    .then((data) => {
      if (data.ok) {
        // Guardar en sessionStorage para la siguiente pantalla
        sessionStorage.setItem("recuperar_metodo", metodoActual);
        sessionStorage.setItem("recuperar_valor", valor);
        window.location.href = RUTA_VERIFICAR;
      } else {
        alert(data.msg);
        btn.disabled = false;
        btn.textContent = "Enviar código";
      }
    })
    .catch(() => {
      alert("Error de conexión. Intentá de nuevo.");
      btn.disabled = false;
      btn.textContent = "Enviar código";
    });
}
