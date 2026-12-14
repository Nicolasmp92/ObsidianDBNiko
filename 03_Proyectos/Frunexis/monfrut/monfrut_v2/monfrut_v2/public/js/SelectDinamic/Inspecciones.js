//CAMPOS
$(document).ready(function() {
    $('#csg').on('change', function() {

        var getStId   = $(this).val();
        var especie   = $('#especie_id').val();

        if (getStId) {
            $.ajax({
                url: "/Select/CSGData/"+getStId+"/"+especie,
                type: "GET",
                data: { "_token": "{{ csrf_token() }}" },
                dataType: "json",

                success:function(Response){

                    if(Response.Productor){
                        $('#productor_id').empty();
                        $('#productor_id').focus;
                        $('#productor_id').append('<option value="' + Response.Productor.id + '">' + Response.Productor.razon_social + '</option>');
                        // console.log(Response.Productor.id);
                    } else {
                        $('#productor_id').empty();
                    }

                    if(Response.csgId){
                        $('#campo_id').empty();
                        $('#campo_id').focus;
                        $('#campo_id').append('<option value="' + Response.csgId.id + '">' + Response.csgId.nombre + '</option>');
                    } else {
                        $('#campo_id').empty();
                    }

                    if(Response.variedades){
                        $('#variedad_id').empty();
                        $('#variedad_id').focus;
                        $('#variedad_id').append('<option value="">-- Variedades --</option>');
                        $.each(Response.variedades, function(key, value) {
                            $('#variedad_id').append('<option value="' + value.variedad_id + '">' + value.variedad + '</option>');
                        });
                    } else {
                        $('#variedad_id').empty();
                    }

                }
            });
        } else {
            $('#productor_id').empty();
            $('#campo_id').empty();
            $('#variedad_id').empty();
        }


    });
});




//EXPORTADORA - CSG
$(document).ready(function() {
    $('#exportadora_id').on('change', function() {
        var getStId = $(this).val();

        if (getStId) {
            $.ajax({
                url: '/Select/ExportadoraCSG/'+getStId,
                type: "GET",
                data: { "_token": "{{ csrf_token() }}" },
                dataType: "json",
                success: function(data) {
                    //console.log(data);
                    if (data) {
                        $('#csg').empty();
                        $('#csg').focus;
                        $('#csg').append('<option value="">-- CSG --</option>');
                        $.each(data, function(key, value) {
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




//*******************************FILTROS DE BUSQUEDA*********************************************** */
//CAMPOS 2
$(document).ready(function() {
    $('#productor_id_2').on('change', function() {
        var getStId = $(this).val();
        if (getStId) {
            $.ajax({
                url: '/Select/Filter/ProductorCampo/' + getStId,
                type: "GET",
                data: { "_token": "{{ csrf_token() }}" },
                dataType: "json",
                success: function(data) {
                    //console.log(data);
                    if (data) {
                        $('#campo_id_2').empty();
                        $('#campo_id_2').focus;
                        $('#campo_id_2').append('<option value="">-- Campo/Predio --</option>');
                        $.each(data, function(key, value) {
                            $('#campo_id_2').append('<option value="' + value.id + '">' + value.nombre + '</option>');
                        });
                    } else {
                        $('#campo_id_2').empty();
                    }

                }
            });
        } else {
            $('#campo_id_2').empty();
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
                url: "/Select/ExportadoraEmbalaje/"+exp+"/"+esp,
                type: "GET",
                data: { "_token": "{{ csrf_token() }}" },
                dataType: "json",



                success:function(Response){

                    if(Response.embalajes){
                        $('#embalaje_id').empty();
                        $('#embalaje_id').focus;
                        $('#embalaje_id').append('<option value="">-- EMBALAJE --</option>');
                        $.each(Response.embalajes, function(key, value) {
                            $('#embalaje_id').append('<option value="' + value.id + '">' + value.embalaje + '</option>');
                        });
                    } else {
                        $('#embalaje_id').empty();
                    }

                }
            });
        } else {
            $('#embalaje_id').empty();
        }


    });
});




//Embalaje Etiqueta
$(document).ready(function() {
    $('#embalaje_id').on('change', function() {

        var id        = $(this).val();

        console.log(id);

        if (id) {
            $.ajax({
                url: "/Select/EmbalajeEtiqueta/"+id,
                type: "GET",
                data: { "_token": "{{ csrf_token() }}" },
                dataType: "json",

                success:function(Response){

                    // console.log(Response.etiqueta.etiqueta);

                    if(Response.embalajeFind){
                        $('#categoria').empty();
                        $('#categoria').focus;
                        $("#categoria").val(Response.embalajeFind.categoria);

                        $('#etiqueta').empty();
                        $('#etiqueta').focus;
                        $("#etiqueta").val(Response.embalajeFind.etiqueta);
                    } else {
                        $('#categoria').val('');
                        $('#etiqueta').val('');
                    }

                }
            });
        } else {
            $('#categoria').val('');
            $('#etiqueta').val('');
        }


    });
});






//Embalaje Etiqueta 2
$(document).ready(function() {
    $('#embalaje_id_2').on('change', function() {

        var id        = $(this).val();

        console.log(id);

        if (id) {
            $.ajax({
                url: "/Select/EmbalajeEtiqueta/"+id,
                type: "GET",
                data: { "_token": "{{ csrf_token() }}" },
                dataType: "json",

                success:function(Response){

                    // console.log(Response.etiqueta.etiqueta);

                    if(Response.embalajeFind){
                        $('#categoria_2').empty();
                        $('#categoria_2').focus;
                        $("#categoria_2").val(Response.embalajeFind.categoria);

                        $('#etiqueta_2').empty();
                        $('#etiqueta_2').focus;
                        $("#etiqueta_2").val(Response.embalajeFind.etiqueta);
                    } else {
                        $('#categoria_2').val('');
                        $('#etiqueta_2').val('');
                    }

                }
            });
        } else {
            $('#categoria_2').val('');
            $('#etiqueta_2').val('');
        }


    });
});













// //INFO POR EXPORTADORA DINAMICO
// $(document).ready(function() {
//     $('#exportadora_id').on('change', function() {

//         var exp        = $(this).val();
//         var csg        = $('#especie_id').val();
//         var especie    = $('#especie_id').val();

//         if (exp) {
//             $.ajax({
//                 url: "/Select/CSGData/"+getStId+"/"+especie,
//                 type: "GET",
//                 data: { "_token": "{{ csrf_token() }}" },
//                 dataType: "json",

//                 success:function(Response){

//                     if(Response.csgId){
//                         $('#csg').empty();
//                         $('#csg').focus;
//                         $('#csg').append('<option value="">-- Variedades --</option>');
//                         $.each(Response.variedades, function(key, value) {
//                             $('#csg').append('<option value="' + value.csgId.csg + '">' + value.csgId.csg + '</option>');
//                         });
//                     } else {
//                         $('#csg').empty();
//                     }

//                     if(Response.Productor){
//                         $('#productor_id').empty();
//                         $('#productor_id').focus;
//                         $('#productor_id').append('<option value="' + Response.Productor.id + '">' + Response.Productor.razon_social + '</option>');
//                         // console.log(Response.Productor.id);
//                     } else {
//                         $('#productor_id').empty();
//                     }

//                     if(Response.csgId){
//                         $('#campo_id').empty();
//                         $('#campo_id').focus;
//                         $('#campo_id').append('<option value="' + Response.csgId.id + '">' + Response.csgId.nombre + '</option>');
//                     } else {
//                         $('#campo_id').empty();
//                     }

//                     if(Response.variedades){
//                         $('#variedad_id').empty();
//                         $('#variedad_id').focus;
//                         $('#variedad_id').append('<option value="">-- Variedades --</option>');
//                         $.each(Response.variedades, function(key, value) {
//                             $('#variedad_id').append('<option value="' + value.variedad_id + '">' + value.variedad + '</option>');
//                         });
//                     } else {
//                         $('#variedad_id').empty();
//                     }

//                 }
//             });
//         } else {
//             $('#productor_id').empty();
//             $('#campo_id').empty();
//             $('#variedad_id').empty();
//         }


//     });
// });







