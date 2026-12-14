document.addEventListener('DOMContentLoaded', function() {
    // Reduje el tiempo para probar aquí
    setTimeout(prueba, 500);
});

function prueba() {
    // Ocultar spinner
    document.getElementById('mostrar').classList.add('ocultar');
    // Activar barras de desplazamiento del cuerpo de la página
    document.body.classList.add('activo');
}
