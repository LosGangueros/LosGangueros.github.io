function mostrarSeccion(id) {
    const secciones = document.querySelectorAll("section");
    secciones.forEach(sec => sec.classList.remove("active"));
    document.getElementById(id).classList.add("active");
  }
  
  /* LOGIN */
  document.getElementById("loginForm").addEventListener("submit", function(e) {
    e.preventDefault();
    alert("Inicio de sesión exitoso (simulado)");
  });
  
  /* AFILIACIÓN */
  document.getElementById("afiliacionForm").addEventListener("submit", function(e) {
    e.preventDefault();
    alert("Afiliación registrada correctamente");
  });
  
  /* CRÉDITO */
  document.getElementById("creditoForm").addEventListener("submit", function(e) {
    e.preventDefault();
    alert("Solicitud de crédito enviada");
  });
  
  /* PAGO */
  document.getElementById("pagoForm").addEventListener("submit", function(e) {
    e.preventDefault();
    alert("Pago realizado con éxito");
  });
  