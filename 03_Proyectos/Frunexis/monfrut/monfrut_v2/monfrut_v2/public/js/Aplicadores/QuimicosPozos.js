//BUSCAR POZO
$(document).ready(function() {
    $('#nombre_pozo').on('change', function() {

        var getStId = $(this).val();

        var AguaEnPozo = $('#cant_agua_pozo').val();

        if (getStId) {
            $.ajax({
                url: '/Select/QuimicosPozos/BuscarPozos/'+getStId,
                type: "GET",
                data: { "_token": "{{ csrf_token() }}" },
                dataType: "json",
                success: function(Response) {

                    if(Response.pozos){
                        $('#capacidad_pozo').empty();
                        $('#capacidad_pozo').focus;
                        $("#capacidad_pozo").val(Response.pozos.capacidad);

                        if(AguaEnPozo > 0 && Response.pozos.capacidad > 0){

                            if(AguaEnPozo > Response.pozos.capacidad){

                                document.getElementById("alertaAguaEnPozo").innerHTML="<h5 class='fs-7 text-danger py-5'><i class='fa-solid fa-triangle-exclamation text-danger mr-2'></i> Atención! la cantidad de agua en este pozo supera su capacidad</h5>";

                            } else {
                                document.getElementById("alertaAguaEnPozo").innerHTML= "";
                            }

                        }


                    } else {
                        $('#capacidad_pozo').val('');
                        document.getElementById("alertaAguaEnPozo").innerHTML= "";
                    }

                }
            });
        } else {
            $('#capacidad_pozo').val('');
            document.getElementById("alertaAguaEnPozo").innerHTML= "";
        }
    });
});












//BUSCAR PRODUCTO POR ESPECIE
$(document).ready(function() {
    $('#especie_id').on('change', function() {

        var getStId = $(this).val();

        if (getStId) {
            $.ajax({
                url: '/Select/QuimicosPozos/ProductosEspecies/'+getStId,
                type: "GET",
                data: { "_token": "{{ csrf_token() }}" },
                dataType: "json",
                success: function(data) {

                    if (data) {
                        $('#producto_id').empty();
                        $('#producto_id').focus;
                        $('#producto_id').append('<option value="">-- Productos --</option>');
                        $.each(data, function(key, value) {
                            $('#producto_id').append('<option value="' + value.id + '">' + value.nombre + '</option>');
                        });


                    } else {
                        $('#producto_id').empty();
                    }

                }
            });

        } else {
            $('#producto_id').empty();
        }

    });
});




//PRODUCTO DATA
$(document).ready(function() {
    $('#producto_id').on('change', function() {

        var getStId          = $(this).val();


        if (getStId) {
            $.ajax({
                url: '/Select/QuimicosPozos/ProductoData/'+getStId,
                type: "GET",
                data: { "_token": "{{ csrf_token() }}" },
                dataType: "json",
                success: function(Response) {

                    if(Response.productos){
                        $('#unidad_medida').empty();
                        $('#unidad_medida').focus;
                        $("#unidad_medida").val(Response.productos.unidad_medida);



                    } else {
                        $('#unidad_medida').val('');

                    }

                }
            });

        } else {
            $('#unidad_medida').empty();
        }

    });
});






//CALIFICACION
$('#dosis_aplicada').on('keyup', function() {
    var dosisAplicada = parseFloat($(this).val()); // Convertir a número
    var ProductoID = $('#producto_id').val();

    $.ajax({
        url: '/Select/QuimicosPozos/ProductoData/' + ProductoID,
        type: "GET",
        data: { "_token": "{{ csrf_token() }}" },
        dataType: "json",
        success: function(Response) {
            if (!isNaN(dosisAplicada) && dosisAplicada > 0) { // Validar que sea un número válido
                console.log(Response.productos.rango_min);

                var rangoMin = parseFloat(Response.productos.rango_min);
                var rangoMax = parseFloat(Response.productos.rango_max);

                if (rangoMin > 0 && rangoMax > 0) {
                    if (dosisAplicada >= rangoMin && dosisAplicada <= rangoMax) {
                        $("#calificacion").css({ "borderColor": "green", "color": "green" }).val("DOSIS ACEPTADA");
                    } else if (dosisAplicada < rangoMin) {
                        $("#calificacion").css({ "borderColor": "red", "color": "red" }).val("DOSIS BAJA AL MÍNIMO");
                    } else if (dosisAplicada > rangoMax) {
                        $("#calificacion").css({ "borderColor": "red", "color": "red" }).val("DOSIS SOBRE EL MÁXIMO");
                    }
                } else {
                    $("#calificacion").css({ "borderColor": "orange", "color": "black" }).val("SIN RANGO DE DATOS");
                }
            } else {
                $("#calificacion").css("borderColor", "#e2e4e6").val("");
            }
        }
    });
});






//VALIDAR FORM
$(document).ready(function() {
    $('#ValidarInformacionMuestra').on('click', function() {

        var dosisAplicada    = parseFloat($('#dosis_aplicada').val());
        var calificacion     = $("#calificacion").val();



        if(dosisAplicada == "" || dosisAplicada == 0){

            Swal.fire({
                html: "Lo sentimos tu dosis aplicada no es correcta, <br> favor revisa tu información",
                icon: "error",
                buttonsStyling: false,
                confirmButtonText: "Ok, Salir!",
                customClass: {
                confirmButton: "btn  btn-danger"
                }
            });

            return false;

        } else if(calificacion == ""){

            Swal.fire({
                html: "Lo sentimos es necesario tener una clasificación por sistema para continuar, <br> favor revisa tu información",
                icon: "error",
                buttonsStyling: false,
                confirmButtonText: "Ok, Salir!",
                customClass: {
                confirmButton: "btn  btn-danger"
                }
            });

            return false;

        } else {
            return true;
        }

    });
});









