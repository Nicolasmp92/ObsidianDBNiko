function CalibresRecepcionCerezas(){

    var PesoMuestra       = Number(document.getElementById("peso_muestra").value);
    var PesoFrutos        = Number(document.getElementById("peso_frutos_calibres").value);

    if(PesoFrutos > 0 && PesoMuestra > 0){

        var porcentCalibre    = PesoFrutos*100/PesoMuestra;
        document.getElementById("porcentaje_calibres").value = porcentCalibre.toFixed(2);

    } else {
        document.getElementById("porcentaje_calibres").value = "";
    }


}




//Diametro Calibres
$(document).ready(function() {
    $('#calibre_id').on('change', function() {
        var getStId = $(this).val();

        if(getStId) {
                $.ajax({
                    url: '/Cerezas/Recepciones/Calibres/Diametros/'+getStId,
                    type: "GET",
                    data : {"_token":"{{ csrf_token() }}"},
                    dataType: "json",

                    success:function(Response) {



                    if(Response.calibreFind){
                        $("#diametro_min").val(Response.calibreFind.rango_min);
                        $("#diametro_max").val(Response.calibreFind.rango_max);
                    } else {
                        $('#diametro_min').val('');
                        $('#diametro_max').val('');
                    }

                    }
                });
            }else{
                $('#diametro_min').val('');
                $('#diametro_max').val('');
            }
    });
});












//AJAX CALIBRES
$(document).ready(function(){

    $(document).on('click', '#btnCalibres', function(e){

        e.preventDefault();

        var route = $('#form-Calibres').data('route');
        var form  = $("#form-Calibres").attr("action");
        var formValues = $(this).serialize();
        var dataString = $("#form-Calibres").serialize();

        //Validar Input
        var calibre        = $('#calibre_id').val();
        var pesoMuestra    = $('#peso_frutos_calibres').val();
        var porcentajeCal  = $('#porcentaje_calibres').val();


        if(calibre == '' || pesoMuestra == '' || porcentajeCal == ''){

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

                    $('#form-Calibres').trigger("reset");
                    $('#form-Calibres select').trigger("change");

                } else if(Response.status == 300){

                    Swal.fire({
                        html: "Lo sentimos, ya posees un registro con el <b>CALIBRE</b> indicado, <br> favor revisa tu información",
                        icon: "error",
                        buttonsStyling: false,
                        confirmButtonText: "Ok, Salir!",
                        customClass: {
                        confirmButton: "btn  btn-danger"
                        }
                    });

                } else if(Response.status == 320){

                    Swal.fire({
                        html: "Lo sentimos, la suma del peso de tus calibres supera al peso de tu muestra, favor revisa tu información",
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
            url: "/Cerezas/Recepciones/Calibres/Show/"+id+"/"+numero,
            dataType: "json",
            success:function(response){

                $('#tbodyListaRegistros').html("");
                $('#tbodyCalibres').html("");
                $.each(response.calibresMuestra, function(key, item){


                    $('#tbodyListaRegistros').append(
                        '<tr class="text-center">\
                            <td><div class="fs-7 text-uppercase">'+item.calibre+'</div></td>\
                            <td><div class="fs-7 text-uppercase">'+item.peso_frutos+'</div></td>\
                            <td><div class="fs-7 text-uppercase font-weight-bold">'+item.porcentaje+'</div></td>\
                            <td class="px-3"><button class="delete_RegistrosCalibres border border-danger rounded bg-white" value="'+item.id+'"><i class="fa-solid fa-trash-can text-danger"></i></button></td>\
                        </tr>'
                    );


                    $('#tbodyCalibres').append(
                        '<tr class="text-center">\
                            <td><div class="fs-7 text-uppercase">'+item.calibre+'</div></td>\
                            <td><div class="fs-7 text-uppercase">'+item.peso_frutos+'</div></td>\
                            <td><div class="fs-7 text-uppercase font-weight-bold">'+item.porcentaje+'</div></td>\
                        </tr>'
                    );


                });



                //RESULTADOS MUESTRA CALIBRES
                if(response.calibresCount > 0){
                    var PesoMuestra           = response.PesoMuestra;
                    document.getElementById("PesoMuestraCalibres").innerHTML="<h5 class='fs-7'>"+PesoMuestra+"</h5>";

                    if(response.PorcentEvaluado < 100){
                        var PesoMuestraEvaluada           = response.PesoMuestraEvaluada;
                        document.getElementById("PesoMuestraEvaluadaCalibre").innerHTML="<h5 class='fs-7 text-danger'>"+PesoMuestraEvaluada+"</h5>";

                        var PorcentEvaluado           = Number(response.PorcentEvaluado).toFixed(1);
                        document.getElementById("PorcentEvaluadoCalibre").innerHTML="<h5 class='fs-7 text-danger'>"+PorcentEvaluado+"</h5>";

                        document.getElementById("alertaPorcentajeCalibres").innerHTML="<h5 class='fs-7 text-danger'><i class='fa-solid fa-triangle-exclamation text-danger mr-2'></i> Tu porcentaje de muestra no está completo, revisa tu información</h5>";

                    } else {

                        var PesoMuestraEvaluada           = response.PesoMuestraEvaluada;
                        document.getElementById("PesoMuestraEvaluadaCalibre").innerHTML="<h5 class='fs-7'>"+PesoMuestraEvaluada+"</h5>";

                        var PorcentEvaluado           = Number(response.PorcentEvaluado).toFixed(1);
                        document.getElementById("PorcentEvaluadoCalibre").innerHTML="<h5 class='fs-7'>"+PorcentEvaluado+"</h5>";

                        document.getElementById("alertaPorcentajeCalibres").innerHTML="";

                    }


                } else {
                    document.getElementById("PesoMuestraCalibres").innerHTML = 0;
                    document.getElementById("PesoMuestraEvaluadaCalibre").innerHTML = 0;
                    document.getElementById("PorcentEvaluadoCalibre").innerHTML = 0;
                    document.getElementById("alertaPorcentajeCalibres").innerHTML="";
                }


                //COLORES PESO Y PORCENTAJES MUESTRAS
                if(PorcentEvaluado < 100){

                    var PesoMuestraNew      = '<th><div class="fs-7 text-uppercase font-weight-bold text-danger">'+PesoMuestraEvaluada+'</div></th>';
                    var PorcentEvaluadoNew  = '<th><div class="fs-7 text-uppercase font-weight-bold text-danger">'+PorcentEvaluado+'</div></th>';

                } else {
                    var PesoMuestraNew = '<th><div class="fs-7 text-uppercase font-weight-bold">'+PesoMuestraEvaluada+'</div></th>';
                    var PorcentEvaluadoNew  = '<th><div class="fs-7 text-uppercase font-weight-bold">'+PorcentEvaluado+'</div></th>';
                }



                //FOOTER TABLA CALIBRES
                $('#tfootCalibres').html(
                    '<tr style="border-top: 2px solid #04253a" class="text-center">\
                        <th><div class="fs-7 text-uppercase font-weight-bold"></div></th>\
                        '+PesoMuestraNew+'\
                        '+PorcentEvaluadoNew+'\
                    </tr>'
                );




                //RESULTADOS PRECALIBRE
                var Precalibre         = response.Precalibre;
                $('#precalibre').val(Precalibre);

                var PrecalibrePorcent  = response.PrecalibrePorcent;
                $('#precalibre_porcent').val(PrecalibrePorcent);

                if(Precalibre > 0){
                    $('#precalibre').css('border-color', 'green');
                    $('#precalibre_porcent').css('border-color', 'green');

                } else if(Precalibre == null){
                    $('#precalibre').css('border-color', '#e2e4e6');
                    $('#precalibre_porcent').css('border-color', '#e2e4e6');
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













                //SECTION CALIBRES
                if(response.calibresCount > 0){
                    document.getElementById("SectionCalibres").style.display = "block";
                } else {
                    document.getElementById("SectionCalibres").style.display = "none";
                }


                Highcharts.chart('containerCalibres', {
                    chart: {
                        type: 'column'
                    },
                    title: {
                        text: 'Gráfica de calibres en muestra',
                        align: 'left'
                    },
                    subtitle: {
                        text:'',
                        align: 'left'
                    },
                    xAxis: {
                        categories: response.dataCalibres.CalLabel,
                        crosshair: true,
                        accessibility: {
                            description: 'Countries'
                        },
                        labels: {
                            style: {
                                fontSize:'12px',
                                fontWeight: 'bold'
                            }
                        }
                    },
                    yAxis: {
                        min: 0,
                        title: {
                            text: 'Total Porcentaje'
                        },

                    },
                    tooltip: {
                        headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
                        pointFormat: '<span style="color:{point.color}">{point.name}</span><b>{point.y:.1f}%</b><br/>'
                    },
                    plotOptions: {
                        series: {
                            borderWidth: 0,
                            dataLabels: {
                                enabled: true,
                                format: '<span style="font-size:14px">{point.y:.1f}%</span>'
                            }
                        }
                    },

                    series: [
                        {
                            name: '<span style="font-size:10px">CALIBRES</span>',
                            color: '#28666e',
                            data: response.dataCalibres.CalPorcent,

                        },
                    ],

                });



            }
        });
    }





    //Eliminar Datos
    $(document).on('click', '.delete_RegistrosCalibres', function(e){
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
                    url: "/Cerezas/Recepciones/CalibresDelete/"+idReg+"/"+recep+"/"+muestra,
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
