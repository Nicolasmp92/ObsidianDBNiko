function filtrarTabla() {
    // Obtener el valor del input y convertirlo a minúsculas
    let filtro = document.getElementById("buscar").value.toLowerCase();
    let tabla = document.getElementById("tablaBusqueda");
    let filas = tabla.getElementsByTagName("tr");

    // Iterar sobre las filas de la tabla (excepto la primera con los encabezados)
    for (let i = 1; i < filas.length; i++) {
        let celdas = filas[i].getElementsByTagName("td");
        let coincide = false;

        // Revisar cada celda de la fila
        for (let j = 0; j < celdas.length; j++) {
            if (celdas[j]) {
                let textoCelda = celdas[j].textContent.toLowerCase();
                if (textoCelda.includes(filtro)) {
                    coincide = true;
                    break;
                }
            }
        }

        // Mostrar u ocultar la fila según la coincidencia
        filas[i].style.display = coincide ? "" : "none";
    }
}
