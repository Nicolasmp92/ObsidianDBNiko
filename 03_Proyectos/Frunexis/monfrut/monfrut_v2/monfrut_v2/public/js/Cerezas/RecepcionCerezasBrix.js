function confirFormMuestrasBrix(e) {

    var confirmCantBrix = Number(document.getElementById("muestras_brix").value);

    // Verificamos
    if (confirmCantBrix > 50 || confirmCantBrix == 0 || confirmCantBrix == "") {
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




function confirmFormBrix(e){

    $('input[name^="brix"]').each(function() {

        var valorBrix = $(this).val();


        if(valorBrix != ""){

            if (valorBrix < 30 && $.isNumeric(valorBrix)) {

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

            if (valorBrix < 30) {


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
