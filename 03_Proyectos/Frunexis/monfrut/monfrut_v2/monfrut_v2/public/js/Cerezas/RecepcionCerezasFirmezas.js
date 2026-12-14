function confirFormMuestrasFirmezas(e) {

    var confirmCantFirmezas = Number(document.getElementById("muestras_firmezas").value);

    // Verificamos
    if (confirmCantFirmezas > 50 || confirmCantFirmezas == 0 || confirmCantFirmezas == "") {
        // Si no coinciden mostramos un mensaje

        Swal.fire({
            icon: 'error',
            html: '<b>Atención!</b> la cantidad de muestras indicada no es correcta, tu valor debe ser entre 1 a 50',
        })

        e.preventDefault();
    } else {

        return true;
    }



}




function confirmFormFirmezas(e){

    $('input[name^="firmeza"]').each(function() {

        var valorFirmeza = $(this).val();


        if(valorFirmeza != ""){

            if (valorFirmeza < 120 && $.isNumeric(valorFirmeza)) {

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

            if (valorFirmeza < 120) {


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
