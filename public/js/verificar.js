// verificar.js — lógica del formulario de verificación de código
function verificarCodigo() {
  const codigo  = document.getElementById("codigo").value.trim();
  const valor   = sessionStorage.getItem("recuperar_valor");
  const metodo  = sessionStorage.getItem("recuperar_metodo");

  if (codigo.length !== 6 || isNaN(codigo)) {
    alert("El código debe tener exactamente 6 dígitos.");
    return;
  }

  if (!valor || !metodo) {
    alert("Sesión expirada. Volvé a ingresar tu correo o teléfono.");
    window.location.href = "/recuperar";
    return;
  }

  const btn = document.querySelector(".btn");
  btn.disabled = true;
  btn.textContent = "Verificando...";

  fetch(RUTA_VERIFICAR_POST, {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded",
      "X-CSRF-TOKEN": CSRF_TOKEN,
    },
    body: `codigo=${codigo}&valor=${encodeURIComponent(valor)}&metodo=${metodo}`,
  })
    .then((res) => res.json())
    .then((data) => {
      if (data.ok) {
        sessionStorage.removeItem("recuperar_metodo");
        sessionStorage.removeItem("recuperar_valor");
        window.location.href = RUTA_NUEVA;
      } else {
        alert(data.msg);
        btn.disabled = false;
        btn.textContent = "Verificar código";
      }
    })
    .catch(() => {
      alert("Error de conexión. Intentá de nuevo.");
      btn.disabled = false;
      btn.textContent = "Verificar código";
    });
}
