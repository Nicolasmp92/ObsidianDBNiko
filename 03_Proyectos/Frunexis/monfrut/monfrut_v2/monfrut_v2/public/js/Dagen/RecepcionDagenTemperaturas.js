function confirFormMuestrasTemperaturas(e) {

    var confirmCantTemperaturas = Number(document.getElementById("muestras_temperaturas").value);

    // Verificamos
    if (confirmCantTemperaturas > 10 || confirmCantTemperaturas == 0 || confirmCantTemperaturas == "") {
        // Si no coinciden mostramos un mensaje

        Swal.fire({
            icon: 'error',
            html: '<b>Atención!</b> la cantidad de muestras indicada no es correcta, tu valor debe ser entre 1 a 10',
        })

        e.preventDefault();
    } else {

        return true;
    }



}




function confirmFormTemperaturas(e){

    $('input[name^="temperatura"]').each(function() {

        var valorTemperatura = $(this).val();


        if(valorTemperatura != ""){

            if (valorTemperatura < 40 && $.isNumeric(valorTemperatura)) {

            $(this).css('border-color', 'green');
            return true;

            } else {

                Swal.fire({
                    icon: 'error',
                    html: '<b>Atención!</b> hay errores en tus datos, favor revisa tu información',
                })

                $(this).css('border-color', 'red');
                // $("#alertaBrix").innerHTML("<i style='font-size:18px' class='fa-solid fa-triangle-exclamation ml-3 text-danger'></i>");

                e.preventDefault();

            }

        } else {

            if (valorTemperatura < 40) {


            return true;

            } else {

                Swal.fire({
                    icon: 'error',
                    html: '<b>Atención!</b> hay errores en tus datos, favor revisa tu información',
                })

                $(this).css('border-color', 'red');

                e.preventDefault();

            }

        }





    });

}
