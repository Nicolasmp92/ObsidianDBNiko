//Diametro Calibres
$(document).ready(function() {
    $('#calibre_id').on('change', function() {

        var cal        = $(this).val();
        var exp        = $('#exportadora_id').val();
        var esp        = $('#especie_id').val();
        var vari       = $('#variedad_id').val();



        if(cal) {
                $.ajax({
                    url: '/FrutasRedondas/Evaluaciones/Calibres/Rangos/'+exp+"/"+esp+"/"+vari+"/"+cal,
                    type: "GET",
                    data : {"_token":"{{ csrf_token() }}"},
                    dataType: "json",

                    success:function(Response) {



                    if(Response.calibreFind){
                        $("#rango_min").val(Response.calibreFind.rango_min);
                        $("#rango_max").val(Response.calibreFind.rango_max);
                        $("#tipo_medicion").val(Response.calibreFind.tipo_medicion);
                    } else {
                        $('#rango_min').val('');
                        $('#rango_max').val('');
                        $('#tipo_medicion').val('');
                    }

                    }
                });
            }else{
                $('#rango_min').val('');
                $('#rango_max').val('');
                $('#tipo_medicion').val('');
            }
    });
});
