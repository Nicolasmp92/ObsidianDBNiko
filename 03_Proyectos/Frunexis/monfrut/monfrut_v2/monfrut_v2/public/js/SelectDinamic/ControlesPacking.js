//VARIEDADES
$(document).ready(function() {
    $('#especie_id').on('change', function() {
        var getStId = $(this).val();

        if (getStId) {
            $.ajax({
                url: '/Select/ControlesPacking/Variedades/'+getStId,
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
                url: '/Select/ControlesPacking/Variedades/'+getStId,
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





//EXPORTADORA CSG
$(document).ready(function() {
    $('#exportadora_id').on('change', function() {

        var exp        = $(this).val();
        if(exp){

            $.ajax({
                url: "/Select/ControlesPacking/ExportadoraCSG/"+exp,
                type: "GET",
                data: { "_token": "{{ csrf_token() }}" },
                dataType: "json",
                success: function(Response) {

                    // console.log(Response.csgData);

                    if(Response.csgData){
                        $('#csg').empty();
                        $('#csg').focus;
                        $('#csg').append('<option value="">-- CSG --</option>');
                        $.each(Response.csgData, function(key, value) {
                            $('#csg').append('<option value="' + value.id + '">' + value.csg + '</option>');
                        });
                    } else {
                        $('#csg').empty();
                    }


                }
            });

        } else {
            $('#csg').empty();
        }
    });
});






//DATOS POR CSG
$(document).ready(function() {
    $('#csg').on('change', function() {

        var csg        = $(this).val();

        if (csg) {
            $.ajax({
                url: "/Select/ControlesPacking/CSGData/"+csg,
                type: "GET",
                data: { "_token": "{{ csrf_token() }}" },
                dataType: "json",

                success:function(Response){

                    if(Response.csgFind){
                        $('#campo_id').empty();
                        $('#campo_id').focus;
                        $('#campo_id').append('<option value="' + Response.csgFind.id + '">' + Response.csgFind.nombre + '</option>');
                    } else {
                        $('#campo_id').empty();
                    }

                    if(Response.productorFind){
                        $('#productor_id').empty();
                        $('#productor_id').focus;
                        $('#productor_id').append('<option value="' + Response.productorFind.id + '">' + Response.productorFind.razon_social + '</option>');
                    } else {
                        $('#productor_id').empty();
                    }

                }
            });
        } else {
            $('#campo_id').empty();
            $('#productor_id').empty();
        }


    });
});



//DATOS EXPORTADORA - ESPECIE - EMBALAJES
$(document).ready(function() {
    $('#exportadora_id').on('change', function() {

        var exp        = $(this).val();
        var esp        = $('#especie_id').val();

        // console.log(exp);
        // console.log(esp);

        if (exp) {
            $.ajax({
                url: "/Select/ControlesPacking/ExportadoraEmbalaje/"+exp+"/"+esp,
                type: "GET",
                data: { "_token": "{{ csrf_token() }}" },
                dataType: "json",



                success:function(Response){

                    if(Response.embalajes){
                        $('#embalaje').empty();
                        $('#embalaje').focus;
                        $('#embalaje').append('<option value="">-- EMBALAJE --</option>');
                        $.each(Response.embalajes, function(key, value) {
                            $('#embalaje').append('<option value="' + value.id + '">' + value.embalaje + '</option>');
                        });
                    } else {
                        $('#embalaje').empty();
                    }

                }
            });
        } else {
            $('#embalaje').empty();
        }


    });
});




//Embalaje Etiqueta
$(document).ready(function() {
    $('#embalaje').on('change', function() {

        var id        = $(this).val();

        console.log(id);

        if (id) {
            $.ajax({
                url: "/Select/ControlesPacking/EmbalajeEtiqueta/"+id,
                type: "GET",
                data: { "_token": "{{ csrf_token() }}" },
                dataType: "json",

                success:function(Response){

                    // console.log(Response.etiqueta.etiqueta);

                    if(Response.etiqueta){
                        $('#etiqueta').empty();
                        $('#etiqueta').focus;
                        $("#etiqueta").val(Response.etiqueta.etiqueta);
                    } else {
                        $('#etiqueta').val('');
                    }

                }
            });
        } else {
            $('#etiqueta').val('');
        }


    });
});


