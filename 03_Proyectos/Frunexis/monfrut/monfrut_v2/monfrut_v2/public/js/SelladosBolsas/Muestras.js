//AJAX MUESTRAS
$(document).ready(function(){

    $(document).on('click', '#btnMuestras', function(e){
        e.preventDefault();

        var route = $('#form-Muestras').data('route');
        var form  = $("#form-Muestras").attr("action");
        var formValues = $(this).serialize();
        var dataString = $("#form-Muestras").serialize();

         //Validar Input
         var selladora            = $('#numero_selladora').val();
         var notaSellado          = $('#calificacion').val();

         var calificacion         = $('#calificacion').val();
         var observaciones        = $('#observaciones').val();


        if(selladora == '' || notaSellado == ''){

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


        if(calificacion == 'MALO' && observaciones == '' ){

            Swal.fire({
                html: "Lo sentimos, si declaras una nota en <b>MALO</b> es necesario que comentes una observación",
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
                    MuestrasDetalle();

                } else{
                    Swal.fire({
                        html: "<b>Lo sentimos, algo ha salido mal!</b> <br> intenta nuevamente por favor",
                        icon: "error",
                        buttonsStyling: false,
                        confirmButtonText: "Ok, Salir!",
                        customClass: {
                        confirmButton: "btn  btn-danger"
                        }
                    });

                }
                $("#form-Muestras")[0].reset(); //limpiar Formulario
            }
        });
    });

    //Mostar Datos
    MuestrasDetalle();
    function MuestrasDetalle(){

        var id           = $('#sellado_id').val();
        var num          = $('#embalaje_id').val();

        console.log(id);
        console.log(num);


        $.ajax({
            type: "GET",
            url: "/SelladosBolsas/Muestras/Show/"+id+"/"+num,
            dataType: "json",
            success:function(response){
                $('#tbodyListaRegistros').html("");
                $.each(response.muestrasList, function(key, item){

                    if(item.observaciones == null){
                        var observaciones = '';
                    } else {
                        var observaciones = item.observaciones;
                    }

                    $('#tbodyListaRegistros').append(
                    '<tr class="text-center">\
                        <td><div class="fs-7 text-uppercase">'+item.hora+'</div></td>\
                        <td><div class="fs-7 text-uppercase">'+item.numero_selladora+'</div></td>\
                        <td><div class="fs-7 text-uppercase">'+item.calificacion+'</div></td>\
                        <td><div class="fs-7 text-uppercase">'+observaciones+'</div></td>\
                        <td><button style="background-color:white" class="delete_Registros border border-danger" value="'+item.id+'"><i class="fa-solid fa-trash-can text-danger"></i></button></td>\
                    </tr>'
                    );


                    Highcharts.chart('containerChart', {
                        colors: ['#FFD700', '#C0C0C0', '#CD7F32'],
                        chart: {
                            type: 'column',
                            inverted: true,
                            polar: true
                        },
                        title: {
                            text: '',
                            align: 'left'
                        },
                        tooltip: {
                            outside: true
                        },
                        pane: {
                            size: '85%',
                            innerSize: '20%',
                            endAngle: 270
                        },
                        exporting: {
                                    enabled: false
                                  },
                        xAxis: {
                            tickInterval: 1,
                            labels: {
                                align: 'right',
                                useHTML: true,
                                allowOverlap: true,
                                step: 1,
                                y: 3,
                                style: {
                                    fontSize: '13px'
                                }
                            },
                            lineWidth: 0,
                            gridLineWidth: 0,
                            categories: [
                                '<span style="font-size:12px; padding-right:10px"><b>BUENO <br>'+response.PorcentBueno.toFixed(2)+' %</b></span><span class="f16"><span id="flag" class="flag no">' +
                                '</span></span>',
                                '<span style="font-size:12px; padding-right:10px"><b>MALO <br>'+response.PorcentMalo.toFixed(2)+' %</b></span><span class="f16"><span id="flag" class="flag no">' +
                                '</span></span>',
                            ]
                        },
                        yAxis: {
                            lineWidth: 0.5,
                            tickInterval: 5,
                            reversedStacks: false,
                            endOnTick: true,
                            showLastLabel: true,
                            gridLineWidth: 0.5
                        },
                        plotOptions: {
                            column: {
                                stacking: 'normal',
                                borderWidth: 0,
                                pointPadding: 0,
                                groupPadding: 0.15,
                                borderRadius: '10%'
                            }
                        },
                        series: [{
                            name: 'Sellado',
                            data: [
                                    { name: '<span style="font-size:12px"><b>BUENO</b></span>', y: response.PorcentBueno, color:'#348017' },
                                    { name: '<span style="font-size:12px"><b>MALO</b></span>', y: response.PorcentMalo, color:'#ffa500' },
                                ]
                        }]
                    });



                });


            }
        });
    }

    //Eliminar Datos
    $(document).on('click', '.delete_Registros', function(e){
        e.preventDefault();  //evita recargar la pagina

        var idReg           = $(this).val();
        var numReg          = $('#numero_embalaje').val();


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            type: "DELETE",
            url: "/SelladosBolsas/Muestras/Delete/"+idReg+"/"+numReg,
            success:function(response){
                // console.log(response);
                if(response.status == 200){
                    $('#message-success').addClass(toastr.error('Tu registro ha sido eliminado!', 'Atención'));
                    MuestrasDetalle();
                }
            }
        });

    });


});
