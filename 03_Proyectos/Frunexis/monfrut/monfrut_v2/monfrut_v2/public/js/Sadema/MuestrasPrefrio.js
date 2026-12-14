//SADEMA MUESTRAS IZQUIERDA
$(document).ready(function() {
    $('#modalMuestraIzquierda').on('click', function() {

        var registroID     = $("#registroID").val();
        var orientacion    = $("#orientacionIzquierda").val();

        // console.log(registroID);
        // console.log(orientacion);


        if (registroID && orientacion) {
            $.ajax({
                url: "/Select/Sadema/MuestrasPreFrio/"+registroID+"/"+orientacion,
                type: "GET",
                data: { "_token": "{{ csrf_token() }}" },
                dataType: "json",

                success:function(Response){

                    console.log(Response.nuevaPosicion);

                    if(Response.nuevaPosicion){
                        $('#posicionIzquierda').empty();
                        $('#posicionIzquierda').focus;
                        $("#posicionIzquierda").val(Response.nuevaPosicion);

                    } else {
                        $('#posicionIzquierda').val('');
                    }

                }
            });
        } else {
            $('#posicionIzquierda').val('');
        }


    });
});






//SADEMA MUESTRAS DERECHA
$(document).ready(function() {
    $('#modalMuestraDerecha').on('click', function() {

        var registroID     = $("#registroID").val();
        var orientacion    = $("#orientacionDerecha").val();

        // console.log(registroID);
        // console.log(orientacion);


        if (registroID && orientacion) {
            $.ajax({
                url: "/Select/Sadema/MuestrasPreFrio/"+registroID+"/"+orientacion,
                type: "GET",
                data: { "_token": "{{ csrf_token() }}" },
                dataType: "json",

                success:function(Response){

                    console.log(Response.nuevaPosicion);

                    if(Response.nuevaPosicion){
                        $('#posicionDerecha').empty();
                        $('#posicionDerecha').focus;
                        $("#posicionDerecha").val(Response.nuevaPosicion);

                    } else {
                        $('#posicionDerecha').val('');
                    }

                }
            });
        } else {
            $('#posicionDerecha').val('');
        }


    });
});











//MUESTRAS PRE FRIO
function NuestrasPreFrio(){



    //**************************IZQUIERDO****************************** */

    //EXTERIOR TUNEL
    var ExteriorTunelIzquierdo = Number(document.getElementById("temp_exterior_tunel_izquierdo").value);


    if(ExteriorTunelIzquierdo != "" && ExteriorTunelIzquierdo <= -1.5){

        document.getElementById("temp_exterior_tunel_izquierdo").style.borderColor = "red";

    } else if(ExteriorTunelIzquierdo != "" && ExteriorTunelIzquierdo > -1.5){

        document.getElementById("temp_exterior_tunel_izquierdo").style.borderColor = "green";

    } else if(ExteriorTunelIzquierdo == ""){

        document.getElementById("temp_exterior_tunel_izquierdo").style.borderColor = "#e2e4e6";
    }



    //INTERIOR TUNEL
    var InteriorTunelIzquierdo = Number(document.getElementById("temp_interior_tunel_izquierdo").value);


    if(InteriorTunelIzquierdo != "" && InteriorTunelIzquierdo <= -1.5){

        document.getElementById("temp_interior_tunel_izquierdo").style.borderColor = "red";

    } else if(InteriorTunelIzquierdo != "" && InteriorTunelIzquierdo > -1.5){

        document.getElementById("temp_interior_tunel_izquierdo").style.borderColor = "green";

    } else if(InteriorTunelIzquierdo == ""){

        document.getElementById("temp_interior_tunel_izquierdo").style.borderColor = "#e2e4e6";
    }






    if(ExteriorTunelIzquierdo != 0 && ExteriorTunelIzquierdo <= -1.5){

        document.getElementById("alertaTemperaturas_izquierdo").innerHTML="<h5 class='fs-7 text-danger py-5'><i class='fa-solid fa-triangle-exclamation text-danger mr-2'></i> Atención! registras temperaturas igual o menor a -1.5°C</h5>";
        document.getElementById("observaciones_muestra_izquierdo").value = 'MUESTRA REGISTRA TEMPERATURAS IGUAL O MENOR A -1.5°C';

    } else if(InteriorTunelIzquierdo != 0 && InteriorTunelIzquierdo <= -1.5){

        document.getElementById("alertaTemperaturas_izquierdo").innerHTML="<h5 class='fs-7 text-danger py-5'><i class='fa-solid fa-triangle-exclamation text-danger mr-2'></i> Atención! registras temperaturas igual o menor a -1.5°C</h5>";
        document.getElementById("observaciones_muestra_izquierdo").value = 'MUESTRA REGISTRA TEMPERATURAS IGUAL O MENOR A -1.5°C';

    } else {

        document.getElementById("alertaTemperaturas_izquierdo").innerHTML="";
        document.getElementById("observaciones_muestra_izquierdo").value ="";

    }



















    //**************************DERECHA****************************** */

    //EXTERIOR TUNEL
    var ExteriorTunelDerecha = Number(document.getElementById("temp_exterior_tunel_derecha").value);


    if(ExteriorTunelDerecha != "" && ExteriorTunelDerecha <= -1.5){

        document.getElementById("temp_exterior_tunel_derecha").style.borderColor = "red";

    } else if(ExteriorTunelDerecha != "" && ExteriorTunelDerecha > -1.5){

        document.getElementById("temp_exterior_tunel_derecha").style.borderColor = "green";

    } else if(ExteriorTunelDerecha == ""){

        document.getElementById("temp_exterior_tunel_derecha").style.borderColor = "#e2e4e6";
    }



    //INTERIOR TUNEL
    var InteriorTunelDerecha = Number(document.getElementById("temp_interior_tunel_derecha").value);


    if(InteriorTunelDerecha != "" && InteriorTunelDerecha <= -1.5){

        document.getElementById("temp_interior_tunel_derecha").style.borderColor = "red";

    } else if(InteriorTunelDerecha != "" && InteriorTunelDerecha > -1.5){

        document.getElementById("temp_interior_tunel_derecha").style.borderColor = "green";

    } else if(InteriorTunelDerecha == ""){

        document.getElementById("temp_interior_tunel_derecha").style.borderColor = "#e2e4e6";
    }






    if(ExteriorTunelDerecha != 0 && ExteriorTunelDerecha <= -1.5){

        document.getElementById("alertaTemperaturas_derecha").innerHTML="<h5 class='fs-7 text-danger py-5'><i class='fa-solid fa-triangle-exclamation text-danger mr-2'></i> Atención! registras temperaturas igual o menor a 1.5°C</h5>";
        document.getElementById("observaciones_muestra_derecha").value = 'MUESTRA REGISTRA TEMPERATURAS IGUAL O MENOR A 1.5°C';

    } else if(InteriorTunelDerecha != 0 && InteriorTunelDerecha <= -1.5){

        document.getElementById("alertaTemperaturas_derecha").innerHTML="<h5 class='fs-7 text-danger py-5'><i class='fa-solid fa-triangle-exclamation text-danger mr-2'></i> Atención! registras temperaturas igual o menor a 1.5°C</h5>";
        document.getElementById("observaciones_muestra_derecha").value = 'MUESTRA REGISTRA TEMPERATURAS IGUAL O MENOR A 1.5°C';

    } else {

        document.getElementById("alertaTemperaturas_derecha").innerHTML="";
        document.getElementById("observaciones_muestra_derecha").value ="";

    }








}
