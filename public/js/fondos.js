// Fondos rotativos con fade suave
const fondos = document.querySelectorAll(".fondo-slider");
let actual = 0;

// El primero ya tiene clase 'activo' desde el layout

setInterval(() => {
  fondos[actual].classList.remove("activo");
  actual = (actual + 1) % fondos.length;
  fondos[actual].classList.add("activo");
}, 5000); // 5000ms = 5 segundos por imagen
