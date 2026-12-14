//VARIEDADES
$(document).ready(function() {
    $('#especie_id').on('change', function() {
        var getStId = $(this).val();

        if (getStId) {
            $.ajax({
                url: '/Select/General/Variedades/'+getStId,
                type: "GET",
                data: { "_token": "{{ csrf_token() }}" },
                dataType: "json",
                success: function(data) {
                    //console.log(data);
                    if (data) {
                        $('#variedad_id').empty();
                        $('#variedad_id').focus;
                        $('#variedad_id').append('<option value="">-- Variedad --</option>');
                        $.each(data, function(key, value) {
                            $('#variedad_id').append('<option value="' + value.id + '">' + value.nombre + '</option>');
                        });
                    } else {
                        $('#variedad_id').empty();
                    }

                }
            });
        } else {
            $('#variedad_id').empty();
        }
    });
});






function NuestrasCamaraMantencion(){


    //PULPA 1
    var Pulpa_1 = Number(document.getElementById("temp_pulpa_1").value);


    if(Pulpa_1 != "" && Pulpa_1 <= -1.5){

        document.getElementById("temp_pulpa_1").style.borderColor = "red";

    } else if(Pulpa_1 != "" && Pulpa_1 > -1.5){

        document.getElementById("temp_pulpa_1").style.borderColor = "green";

    } else if(Pulpa_1 == ""){

        document.getElementById("temp_pulpa_1").style.borderColor = "#e2e4e6";
    }






    //PULPA 2
    var Pulpa_2 = Number(document.getElementById("temp_pulpa_2").value);


    if(Pulpa_2 != "" && Pulpa_2 <= -1.5){

        document.getElementById("temp_pulpa_2").style.borderColor = "red";

    } else if(Pulpa_2 != "" && Pulpa_2 > -1.5){

        document.getElementById("temp_pulpa_2").style.borderColor = "green";

    } else if(Pulpa_2 == ""){

        document.getElementById("temp_pulpa_2").style.borderColor = "#e2e4e6";
    }



    //AMBIENTE
    var TempAmbiente = Number(document.getElementById("temp_ambiente").value);


    if(TempAmbiente != "" && TempAmbiente <= -1.5){

        document.getElementById("temp_ambiente").style.borderColor = "red";

    } else if(TempAmbiente != "" && TempAmbiente > -1.5){

        document.getElementById("temp_ambiente").style.borderColor = "green";

    } else if(TempAmbiente == ""){

        document.getElementById("temp_ambiente").style.borderColor = "#e2e4e6";
    }








    if(Pulpa_1 != "" && Pulpa_1 <= -1.5){

        document.getElementById("alertaTemperaturas").innerHTML="<h5 class='fs-7 text-danger py-5'><i class='fa-solid fa-triangle-exclamation text-danger mr-2'></i> Atención! registras temperaturas igual o menor a -1.5°C</h5>";
        document.getElementById("observaciones_muestra").value = 'MUESTRA REGISTRA TEMPERATURAS IGUAL O MENOR A -1.5°C';

    } else if(Pulpa_2 != "" && Pulpa_2 <= -1.5){

        document.getElementById("alertaTemperaturas").innerHTML="<h5 class='fs-7 text-danger py-5'><i class='fa-solid fa-triangle-exclamation text-danger mr-2'></i> Atención! registras temperaturas igual o menor a -1.5°C</h5>";
        document.getElementById("observaciones_muestra").value = 'MUESTRA REGISTRA TEMPERATURAS IGUAL O MENOR A -1.5°C';

    } else if(TempAmbiente != "" && TempAmbiente <= -1.5){

        document.getElementById("alertaTemperaturas").innerHTML="<h5 class='fs-7 text-danger py-5'><i class='fa-solid fa-triangle-exclamation text-danger mr-2'></i> Atención! registras temperaturas igual o menor a -1.5°C</h5>";
        document.getElementById("observaciones_muestra").value = 'MUESTRA REGISTRA TEMPERATURAS IGUAL O MENOR A -1.5°C';

    } else {

        document.getElementById("alertaTemperaturas").innerHTML="";
        document.getElementById("observaciones_muestra").value ="";

    }




}
