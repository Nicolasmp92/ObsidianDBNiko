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



//VARIEDADES 2
$(document).ready(function() {
    $('#especie_id_2').on('change', function() {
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
                        $('#variedad_id_2').empty();
                        $('#variedad_id_2').focus;
                        $('#variedad_id_2').append('<option value="">-- Variedad --</option>');
                        $.each(data, function(key, value) {
                            $('#variedad_id_2').append('<option value="' + value.id + '">' + value.nombre + '</option>');
                        });
                    } else {
                        $('#variedad_id_2').empty();
                    }

                }
            });
        } else {
            $('#variedad_id_2').empty();
        }
    });
});



//EXPORTADORAS ESPECIES CONSOLIDADOS
$(document).ready(function() {
    $('.especie_id_consolidados').on('change', function() {
        var getStId = $(this).val();

        console.log(getStId);

        if (getStId) {
            $.ajax({
                url: '/Select/Consolidados/EspeciesExportadora/'+getStId,
                type: "GET",
                data: { "_token": "{{ csrf_token() }}" },
                dataType: "json",
                success: function(data) {
                    //console.log(data);
                    if (data) {
                        $('.exportadora_id_consolidados').empty();
                        $('.exportadora_id_consolidados').focus;
                        $('.exportadora_id_consolidados').append('<option value="">-- Exportadora --</option>');
                        $.each(data, function(key, value) {
                            $('.exportadora_id_consolidados').append('<option value="' + value.exportadora_id + '">' + value.exportadora + '</option>');
                        });
                    } else {
                        $('.exportadora_id_consolidados').empty();
                    }

                }
            });
        } else {
            $('.exportadora_id_consolidados').empty();
        }
    });
});





//EXPORTADORAS VARIEDADES CONSOLIDADOS
$(document).ready(function() {
    $('.exportadora_id_consolidados').on('change', function() {
        var Exp = $(this).val();
        var id = $('.especie_id_consolidados').val();

        console.log(Exp);

        if(Exp) {
            $.ajax({
                url: '/Select/Consolidados/VariedadExportadora/'+Exp+'/'+id,
                type: "GET",
                data: { "_token": "{{ csrf_token() }}" },
                dataType: "json",

                success: function(Response) {

                    if(Response.variedadExportadoraCount > 0){

                        if(Response.variedadExportadora){

                            $('#BlockVariedad').show(400);
                            $('#alertaVariedadCalibres').show(400);
                            document.getElementById("alertaVariedadCalibres").innerHTML="<div class='border border-dashed border-warning rounded p-2 mt-5'><h5 class='fs-7 text-dark'>Atención! esta especie y exportadora poseen calibres por variedad. recomendamos filtar la variedad para tener datos correctos en los calibres</h5></div>";

                            $('.variedad_id_consolidados').empty();
                            $('.variedad_id_consolidados').focus;
                            $('.variedad_id_consolidados').append('<option value="">-- Variedad --</option>');
                            $.each(Response.variedadExportadora, function(key, value) {
                                $('.variedad_id_consolidados').append('<option value="' + value.variedad_id + '">' + value.variedad + '</option>');
                            });
                        } else {
                            $('.variedad_id_consolidados').empty();
                        }

                    } else {
                        $('#BlockVariedad').hide(400);
                        $('#alertaVariedadCalibres').hide(400);
                        document.getElementById("alertaVariedadCalibres").innerHTML="";
                    }




                }

            });
        } else {
            $('.variedad_id_consolidados').empty();
        }
    });
});

