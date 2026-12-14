function ColoresRecepcionCerezas(){

    var PesoMuestra       = Number(document.getElementById("peso_muestra").value);
    var PesoFrutos        = Number(document.getElementById("peso_frutos_colores").value);

    if(PesoFrutos > 0 && PesoMuestra > 0){

        var porcentCalibre    = PesoFrutos*100/PesoMuestra;
        document.getElementById("porcentaje_colores").value = porcentCalibre.toFixed(2);

    } else {
        document.getElementById("porcentaje_colores").value = "";
    }


}









//AJAX CALIBRES
$(document).ready(function(){

    $(document).on('click', '#btnColores', function(e){

        e.preventDefault();

        var route = $('#form-Colores').data('route');
        var form  = $("#form-Colores").attr("action");
        var formValues = $(this).serialize();
        var dataString = $("#form-Colores").serialize();

        //Validar Input
        var color          = $('#color_id').val();
        var pesoMuestra    = $('#peso_frutos_colores').val();
        var porcentajeCal  = $('#porcentaje_colores').val();


        if(color == '' || pesoMuestra == '' || porcentajeCal == ''){

            Swal.fire({
                html: "Lo sentimos, tienes campos obligatorios que estan vacíos. <br>Recuerda que los campos con <span class='text-danger'>*</span> Rojo son requeridos",
                icon: "info",
                buttonsStyling: false,
                confirmButtonText: "Ok, Salir!",
                customClass: {
                confirmButton: "btn  btn-danger"
                }
            });

            return false;

        }


        //Total Cero
        if(pesoMuestra == 0){

            Swal.fire({
                html: "Lo sentimos, la <b>cantidad</b> declarada no es correcta, recomendamos revisar tu información",
                icon: "info",
                buttonsStyling: false,
                confirmButtonText: "Ok, Salir!",
                customClass: {
                confirmButton: "btn  btn-danger"
                }
            });

            return false;
        }



         //Porcentaje Calibre
         if(porcentajeCal > 100){

            Swal.fire({
                html: "Lo sentimos, tu <b>porcentaje</b> declarado no es correcto, recomendamos revisar tu información",
                icon: "info",
                buttonsStyling: false,
                confirmButtonText: "Ok, Salir!",
                customClass: {
                confirmButton: "btn  btn-danger"
                }
            });

            return false;
        }






        $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
        });

        $.ajax({
            type:'POST',
            url:form,
            data:dataString,
            success:function(Response){

                if(Response.status == 200){
                    $('#message-success').addClass(toastr.success('Registro creado exitosamente!', 'Guardado'));
                    RegistrosDetalle();

                    $('#form-Colores').trigger("reset");
                    $('#form-Colores select').trigger("change");

                } else if(Response.status == 300){

                    Swal.fire({
                        html: "Lo sentimos, ya posees un registro con el <b>COLOR</b> indicado, <br> favor revisa tu información",
                        icon: "error",
                        buttonsStyling: false,
                        confirmButtonText: "Ok, Salir!",
                        customClass: {
                        confirmButton: "btn  btn-danger"
                        }
                    });

                } else if(Response.status == 320){

                    Swal.fire({
                        html: "Lo sentimos, la suma del peso de tus colores supera al peso de tu muestra, favor revisa tu información",
                        icon: "error",
                        buttonsStyling: false,
                        confirmButtonText: "Ok, Salir!",
                        customClass: {
                        confirmButton: "btn  btn-danger"
                        }
                    });

                }


            }
        });
    });


    //Mostar Datos
    RegistrosDetalle();
    function RegistrosDetalle(){

        var id       = $('#recepcion_id').val();
        var numero   = $('#numero_muestra').val();



        // console.log(id);
        $.ajax({
            type: "GET",
            url: "/Cerezas/Recepciones/Colores/Show/"+id+"/"+numero,
            dataType: "json",
            success:function(response){

                $('#tbodyListaRegistrosColores').html("");
                $('#tbodyColores').html("");
                $('#GraficoColores').html("");
                $.each(response.coloresMuestra, function(key, item){

                    var PorcentFormat = Number(item.porcentaje).toFixed(1);

                    $('#tbodyListaRegistrosColores').append(
                        '<tr class="text-center">\
                            <td><div class="fs-7 text-uppercase">'+item.color+'</div></td>\
                            <td><div class="fs-7 text-uppercase">'+item.peso_frutos+'</div></td>\
                            <td><div class="fs-7 text-uppercase font-weight-bold">'+item.porcentaje+'</div></td>\
                            <td class="px-3"><button class="delete_RegistrosColores border border-danger rounded bg-white" value="'+item.id+'"><i class="fa-solid fa-trash-can text-danger"></i></button></td>\
                        </tr>'
                    );


                    $('#tbodyColores').append(
                    '<tr class="text-center">\
                        <td><div class="fs-7 text-uppercase">'+item.color+'</div></td>\
                        <td><div class="fs-7 text-uppercase">'+item.peso_frutos+'</div></td>\
                        <td><div class="fs-7 text-uppercase font-weight-bold">'+PorcentFormat+'</div></td>\
                    </tr>'
                    );

                    if(item.color == 'FALTA DE COLOR'){
                        var tipoColor = '#f3dbc3';

                    } else if(item.color == 'NEGRO'){
                        var tipoColor = '#19191a';

                    } else {
                        var tipoColor = '#92232c';
                    }



                    //GRAFICACION DE COLORES
                    $('#GraficoColores').append(
                        '<div class="d-flex justify-content-between">\
                            <div><h5 class="fs-7">'+item.color+'</h5></div>\
                            <div><h5 class="fs-7">'+PorcentFormat+' %</h5></div>\
                         </div>\
                         <div style="height: 20px" class="w-100 bg-white bg-light-secondary">\
                            <div style="height: 20px; width:'+item.porcentaje+'%; background-color:'+tipoColor+'" class="progress" role="progressbar"  aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>\
                         </div>\
                         <br>'
                    );

                });


                //RESULTADOS MUESTRA CALIBRES
                if(response.coloresCount > 0){
                    var PesoMuestra           = response.PesoMuestra;
                    document.getElementById("PesoMuestraColor").innerHTML="<h5 class='fs-7'>"+PesoMuestra+"</h5>";

                    if(response.PorcentEvaluado < 100){
                        var PesoMuestraEvaluada           = response.PesoMuestraEvaluada;
                        document.getElementById("PesoMuestraEvaluadaColor").innerHTML="<h5 class='fs-7 text-danger'>"+PesoMuestraEvaluada+"</h5>";

                        var PorcentEvaluado           = Number(response.PorcentEvaluado).toFixed(1);
                        document.getElementById("PorcentEvaluadoColor").innerHTML="<h5 class='fs-7 text-danger'>"+PorcentEvaluado+"</h5>";

                        document.getElementById("alertaPorcentajeColores").innerHTML="<h5 class='fs-7 text-danger'><i class='fa-solid fa-triangle-exclamation text-danger mr-2'></i> Tu porcentaje de muestra no está completo, revisa tu información</h5>";

                    } else {
                        var PesoMuestraEvaluada           = response.PesoMuestraEvaluada;
                        document.getElementById("PesoMuestraEvaluadaColor").innerHTML="<h5 class='fs-7'>"+PesoMuestraEvaluada+"</h5>";

                        var PorcentEvaluado           = Number(response.PorcentEvaluado).toFixed(1);
                        document.getElementById("PorcentEvaluadoColor").innerHTML="<h5 class='fs-7'>"+PorcentEvaluado+"</h5>";

                        document.getElementById("alertaPorcentajeColores").innerHTML="";

                    }


                } else {
                    document.getElementById("PesoMuestraColor").innerHTML = 0;
                    document.getElementById("PesoMuestraEvaluadaColor").innerHTML = 0;
                    document.getElementById("PorcentEvaluadoColor").innerHTML = 0;
                    document.getElementById("alertaPorcentajeColores").innerHTML="";
                }



                //COLORES PESO Y PORCENTAJES MUESTRAS
                if(PorcentEvaluado < 100){

                    var PesoMuestraNew      = '<th><div class="fs-7 text-uppercase font-weight-bold text-danger">'+PesoMuestraEvaluada+'</div></th>';
                    var PorcentEvaluadoNew  = '<th><div class="fs-7 text-uppercase font-weight-bold text-danger">'+PorcentEvaluado+'</div></th>';

                } else {
                    var PesoMuestraNew      = '<th><div class="fs-7 text-uppercase font-weight-bold">'+PesoMuestraEvaluada+'</div></th>';
                    var PorcentEvaluadoNew  = '<th><div class="fs-7 text-uppercase font-weight-bold">'+PorcentEvaluado+'</div></th>';
                }



                //FOOTER TABLA CALIBRES
                $('#tfootColores').html(
                    '<tr style="border-top: 2px solid #04253a" class="text-center">\
                        <th><div class="fs-7 text-uppercase font-weight-bold"></div></th>\
                        '+PesoMuestraNew+'\
                        '+PorcentEvaluadoNew+'\
                    </tr>'
                );






                //NOTA DE SEGREGACION
                var NotaSegregacion = response.notaSegregacion;
                var EstimadoExport  = Number(response.estimadoExportacion).toFixed(2);

                 //GRAFICACION DE EXPORTACION
                 $('#ExpoprtacionMuestra').html(
                    '<div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-between mb-1">\
                        <div><h5 class="fs-7">ESTIMADO EXPORTACION</h5></div>\
                        <div><h5 class="fs-6">'+EstimadoExport+'</h5></div>\
                    </div>\
                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex mt-2">\
                        <div style="height: 14px" class="w-100 bg-white bg-light-secondary">\
                            <div style="height: 14px; width:'+EstimadoExport+'%; background-color:#007000" class="progress" role="progressbar"  aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>\
                        </div>\
                    </div>'
                );


                //NOTA SEGREGACION
                if(NotaSegregacion == '1 PLUS'){

                    $('#NotaSegregacion').html(
                        '<div style="border: 3px solid #006600" class="rounded p-4">\
                            <div><h5 class="fs-7">NOTA DE SEGREGACION</h5></div>\
                            <div><h5 class="fs-3 pt-2 font-weight-bold" style="color:#006600">'+NotaSegregacion+'</h5></div>\
                        </div>'
                    );

                } else if(NotaSegregacion == '1'){

                    $('#NotaSegregacion').html(
                        '<div style="border: 3px solid #4ea93b" class="rounded p-4">\
                            <div><h5 class="fs-7">NOTA DE SEGREGACION</h5></div>\
                            <div><h5 class="fs-3 pt-2 font-weight-bold" style="color:#4ea93b">'+NotaSegregacion+'</h5></div>\
                        </div>'
                    );

                } else if(NotaSegregacion == '2'){

                    $('#NotaSegregacion').html(
                        '<div style="border: 3px solid #f7d547" class="rounded p-4">\
                            <div><h5 class="fs-7">NOTA DE SEGREGACION</h5></div>\
                            <div><h5 class="fs-3 pt-2 font-weight-bold" style="color:#f7d547">'+NotaSegregacion+'</h5></div>\
                        </div>'
                    );

                } else if(NotaSegregacion == '3'){

                    $('#NotaSegregacion').html(
                        '<div style="border: 3px solid #e48200" class="rounded p-4">\
                            <div><h5 class="fs-7">NOTA DE SEGREGACION</h5></div>\
                            <div><h5 class="fs-3 pt-2 font-weight-bold" style="color:#e48200">'+NotaSegregacion+'</h5></div>\
                        </div>'
                    );

                } else if(NotaSegregacion == '4'){

                    $('#NotaSegregacion').html(
                        '<div style="border: 3px solid #962a33" class="rounded p-4">\
                            <div><h5 class="fs-7">NOTA DE SEGREGACION</h5></div>\
                            <div><h5 class="fs-3 pt-2 font-weight-bold" style="color:#962a33">'+NotaSegregacion+'</h5></div>\
                        </div>'
                    );

                } else if(NotaSegregacion == 'NO APLICA'){

                    $('#NotaSegregacion').html(
                        '<div style="border: 3px solid #4ea93b" class="rounded p-4">\
                            <div><h5 class="fs-7">NOTA DE SEGREGACION</h5></div>\
                            <div><h5 class="fs-3 pt-2 font-weight-bold" style="color:#4ea93b">'+NotaSegregacion+'</h5></div>\
                        </div>'
                    );

                }


                 //RESULTADOS FALTA DE COLOR
                 var FaltaColor     = response.FaltaColor;
                 $('#falta_color').val(FaltaColor);

                 var FaltaColorPorcent  = response.FaltaColorPorcent;
                 $('#falta_color_porcent').val(FaltaColorPorcent);

                 if(FaltaColor > 0){
                     $('#falta_color').css('border-color', 'green');
                     $('#falta_color_porcent').css('border-color', 'green');

                 } else if(FaltaColor == null){
                     $('#falta_color').css('border-color', '#e2e4e6');
                     $('#falta_color_porcent').css('border-color', '#e2e4e6');
                 }


                 //RESULTADOS SUMA CALIDAD
                var SumaCalidadPorcent = response.SumaCalidadPorcent;
                $('#sum_calidad_porcent').val(SumaCalidadPorcent);

                //RESULTADOS SUMA EXPORTABLE
                var ExportablePorcent = response.ExportablePorcent;
                $('#exportable_porcent').val(ExportablePorcent);

                //RESULTADOS SUMA COMERCIAL
                var ComercialPorcent = response.ComercialPorcent;
                $('#comercial_porcent').val(ComercialPorcent);






                //SECTION CALIBRES
                if(response.coloresCount > 0){
                    document.getElementById("SectionColores").style.display = "block";
                } else {
                    document.getElementById("SectionColores").style.display = "none";
                }








            }
        });
    }





    //Eliminar Datos
    $(document).on('click', '.delete_RegistrosColores', function(e){
        e.preventDefault();  //evita recargar la pagina

        var idReg           = $(this).val();
        var recep           = $("#recepcion_id").val();
        var muestra         = $("#numero_muestra").val();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });


        Swal.fire({

            title: 'Esta seguro de eliminar este registro?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#00796b',
            cancelButtonColor: '#83151a',
            cancelButtonText:'Cancelar',
            confirmButtonText: 'Si, Eliminar!'
            }).then((result) => {

            if (result.isConfirmed) {

            /**/

                $.ajax({
                    type: "DELETE",
                    url: "/Cerezas/Recepciones/Colores/Delete/"+idReg+"/"+recep+"/"+muestra,
                    success:function(response){

                        if(response.status == 200){
                            $('#message-success').addClass(toastr.error('Tu registro ha sido eliminado!', 'Atención'));
                            RegistrosDetalle();

                        }
                    }
                });

                this.submit();


            }
            })



    });



});



