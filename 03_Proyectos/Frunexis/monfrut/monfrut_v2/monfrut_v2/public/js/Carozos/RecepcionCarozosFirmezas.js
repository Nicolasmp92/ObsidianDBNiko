function confirmFormFirmezas(e){

    $(".validacionFirmezas").each(function() {

        var ValidacionFirmezas = $(this).val();


        if(ValidacionFirmezas != ""){

            if (ValidacionFirmezas < 30 && $.isNumeric(ValidacionFirmezas)) {

            $(this).css('border-color', 'green');
            return true;

            } else {

                Swal.fire({
                    icon: 'error',
                    html: '<b>Atención!</b> hay errores en tus datos, favor revisa tu información',
                })

                $(this).css('border-color', 'red');
                e.preventDefault();

            }

        } else {

            if (ValidacionFirmezas < 30) {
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



