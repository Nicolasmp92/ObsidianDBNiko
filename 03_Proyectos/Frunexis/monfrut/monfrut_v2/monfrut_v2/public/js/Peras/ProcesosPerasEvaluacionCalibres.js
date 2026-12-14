
document.addEventListener("input", function() {

    let total              = 0;
    let cantidadFrutos     = 0;
    let totalDentroRango   = 0;
    let totalBajoRango     = 0;
    let totalSobreRango    = 0;


    var rangoMin      = Number(document.getElementById("rango_min").value);
    var rangoMax      = Number(document.getElementById("rango_max").value);

    document.querySelectorAll(".resultadosCalibresPesos").forEach(input => {

        let valorCampo    = parseFloat(input.value) || 0;


        if(valorCampo > 0){
            cantidadFrutos++;

            //BAJO RANGO
            if(valorCampo < rangoMin){
                var contadorBajoRango  = 1;

                input.style.borderColor = "#de5c1c";
            } else{
                var contadorBajoRango = 0;
            }

            //SOBRE RANGO
            if(valorCampo > rangoMax){
                var contadorSobreRango  = 1;

                input.style.borderColor = "#de5c1c";
            } else{
                var contadorSobreRango = 0;
            }


            //CONTADOR DENTRO DE RANGOS
            if(valorCampo >= rangoMin && valorCampo <= rangoMax){
                var contadorDentroRango  = 1;

                input.style.borderColor = "green";
            } else{
                var contadorDentroRango = 0;
            }


        } else {
            input.style.borderColor = "#e2e4e6";
        }

        //TOTALES RANGOS
        totalBajoRango       += parseFloat(contadorBajoRango) || 0;
        porcentBajoRango      =  totalBajoRango*100/cantidadFrutos || 0;

        totalSobreRango       += parseFloat(contadorSobreRango) || 0;
        porcentSobreRango      =  totalSobreRango*100/cantidadFrutos || 0;

        totalDentroRango      += parseFloat(contadorDentroRango) || 0;
        porcentDentroRango     =  totalDentroRango*100/cantidadFrutos || 0;


        total += parseFloat(input.value) || 0;



    });


    document.getElementById("frutos_evaluados").value = cantidadFrutos.toFixed(0);
    if(cantidadFrutos > 0){
        document.getElementById("frutos_evaluados").style.borderColor = "green";
    } else {
        document.getElementById("frutos_evaluados").style.borderColor = "#e2e4e6";
    }


    document.getElementById("bajo_calibre_porcent").value = porcentBajoRango.toFixed(1);
    if(porcentBajoRango > 0){
        document.getElementById("bajo_calibre_porcent").style.borderColor = "#de5c1c";
    } else {
        document.getElementById("bajo_calibre_porcent").style.borderColor = "#e2e4e6";
    }


    document.getElementById("sobre_calibre_porcent").value = porcentSobreRango.toFixed(1);
    if(porcentSobreRango > 0){
        document.getElementById("sobre_calibre_porcent").style.borderColor = "#de5c1c";
    } else {
        document.getElementById("sobre_calibre_porcent").style.borderColor = "#e2e4e6";
    }


    document.getElementById("aceptado_porcent").value = porcentDentroRango.toFixed(1);
    if(porcentDentroRango > 0){
        document.getElementById("aceptado_porcent").style.borderColor = "green";
    } else {
        document.getElementById("aceptado_porcent").style.borderColor = "#e2e4e6";
    }




});




