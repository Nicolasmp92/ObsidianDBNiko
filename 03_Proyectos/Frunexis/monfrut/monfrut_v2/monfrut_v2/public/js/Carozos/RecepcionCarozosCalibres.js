function confirFormMuestrasCalibres(e) {

    var confirmCantCalibres = Number(document.getElementById("muestras_calibres").value);

    // Verificamos
    if (confirmCantCalibres > 100 || confirmCantCalibres == 0 || confirmCantCalibres == "") {
        // Si no coinciden mostramos un mensaje

        Swal.fire({
            icon: 'error',
            html: '<b>Atención!</b> la cantidad de muestras indicada no es correcta, tu valor debe ser entre 1 a 100',
        })

        e.preventDefault();
    } else {

        return true;
    }



}




function confirmFormCalibres(e){

    $('input[name^="peso_fruto"]').each(function() {

        var valorCalibre = $(this).val();


        if(valorCalibre != ""){

            if (valorCalibre < 700 && $.isNumeric(valorCalibre)) {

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

            if (valorCalibre < 700) {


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
