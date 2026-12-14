@extends('plantillas.Plataforma')
@section('content')
@include('Spinner.Spinner')


@php
    use App\Models\Manzana\Recepciones\ManzanaRecepcionBrix;
    use App\Models\Manzana\Recepciones\ManzanaRecepcionFirmeza;
    use App\Models\Manzana\Recepciones\ManzanaRecepcionCalibre;
@endphp


<style>
    .estimado-export{
        width: 100%
    }


    @media(max-width: 920px) {
        .estimado-export{
            width: 100%
        }
    }


    @media(max-width: 520px) {
        .estimado-export{
            width: 100%
        }
    }

    @media(max-width: 320px) {
        .estimado-export{
            width: 100%
        }
    }
</style>




<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">

            <!--begin::Toolbar container-->
            <div id="kt_app_toolbar_container" class="app-container  d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-5 flex-column justify-content-center my-0">{{ $recepciones->codigo }} | {{ $muestraFisrt->tipo }}: {{ $muestraFisrt->numero }} | {{ $recepciones->especie }} | {{ $recepciones->variedad }} | {{ $recepciones->planta }} | LOTE: {{ $recepciones->lote }} | {{ $recepciones->exportadora }} | {{ $recepciones->productor }} | F. RECEPCION: {{ $recepciones->fecha_recepcion->format('d-m-Y') }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            @if ($recepciones->exportadora_id == 1)
                                <a href="{{ route('manzana.recepciones.monfrut') }}" class="text-muted text-hover-primary">Recepciones</a>
                            @else
                                <a href="{{ route('manzana.recepciones.clientes') }}" class="text-muted text-hover-primary">Recepciones</a>
                            @endif
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Muestra</li>
                    </ul>
                </div>


            </div>
            <!--end::Toolbar container-->
        </div>
        <!--end::Toolbar-->
        <!--begin::Content-->

        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container">


                 <!--Encabezado-->
                 <div class="card no-border shadow p-4">
                     <!--Header-->
                     @include('Includes.Manzana.Recepciones.HeaderMuestra')
                </div>

                <section class="mt-3">
                    <div class="card no-border shadow">
                        <div class="card-body">
                            <!--Nota y Botones-->
                            <div class="row">

                                <!--Estimado Exportación-->
                                <div class="col-12 col-md-12 col-lg-4 col-xl-4 mb-8">
                                    <div class="row">
                                        <div class="estimado-export">
                                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-between mb-1">
                                                <div><h5 class="fs-6">Estimado Exportación</h5></div>
                                                <div><h5 class="fs-5">{{ number_format($muestraFisrt->exportable, 1) }} %</h5></div>
                                                {{-- <div id="estimado_exportacion_number"></div> --}}
                                            </div>
                                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex">
                                                <div style="height: 17px" class="w-100 bg-white bg-light-secondary">
                                                    <div style="width: {{ $muestraFisrt->exportable }}%; background-color:#007000" class="progress" role="progressbar"  aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <!--Nota Segregación-->
                                <div class="col-12 col-md-6 col-lg-4 col-xl-4 mb-5">

                                    <div class="d-flex justify-content-center">
                                        <!--Calidad-->
                                        <div class="fw-bold text-center animate__animated animate__fadeInUp">
                                            <div><span class="fs-8">CALIDAD</span></div>
                                            @if($muestraFisrt->nota_calidad != "")
                                                @if ($muestraFisrt->nota_calidad == 'A')
                                                    <div style="font-size: 45px; color: #007000">{{ $muestraFisrt->nota_calidad }}</div>
                                                    @elseif($muestraFisrt->nota_calidad == 'B')
                                                    <div style="font-size: 45px; color: #f6d547">{{ $muestraFisrt->nota_calidad }}</div>
                                                    @elseif($muestraFisrt->nota_calidad == 'C')
                                                    <div style="font-size: 45px; color: #de5c1c">{{ $muestraFisrt->nota_calidad }}</div>
                                                @endif
                                            @else
                                            <div style="font-size: 45px; color: #007000">A</div>
                                            @endif

                                            @if ($muestraFisrt->nota_calidad != 'A')
                                                <div class="mt-3">
                                                    <div><span class="fs-8">{{ $muestraFisrt->causa_calidad }}</span></div>
                                                    <div><span class="fs-9 text-muted">CAUSA CALIDAD</span></div>
                                                </div>
                                                @else
                                                <div class="mt-3">
                                                    <div><span class="fs-8">NOTA ALTA</span></div>
                                                </div>
                                            @endif
                                        </div>

                                        <!--Condición-->
                                        <div style="margin-left: 30px" class="fw-bold text-center animate__animated animate__fadeInUp">
                                            <div><span class="fs-8">CONDICION</span></div>
                                            @if($muestraFisrt->nota_condicion != "")
                                                @if ($muestraFisrt->nota_condicion == '1')
                                                    <div style="font-size: 45px; color: #007000">{{ $muestraFisrt->nota_condicion }}</div>
                                                    @elseif($muestraFisrt->nota_condicion == '2')
                                                    <div style="font-size: 45px; color: #f6d547">{{ $muestraFisrt->nota_condicion }}</div>
                                                    @elseif($muestraFisrt->nota_condicion == '3')
                                                    <div style="font-size: 45px; color: #de5c1c">{{ $muestraFisrt->nota_condicion }}</div>
                                                @endif
                                            @else
                                            <div style="font-size: 45px; color: #007000">1</div>
                                            @endif

                                            @if ($muestraFisrt->nota_condicion != '1')
                                                <div class="mt-3">
                                                    <div><span class="fs-8">{{ $muestraFisrt->causa_condicion }}</span></div>
                                                    <div><span class="fs-9 text-muted">CAUSA CONDICION</span></div>
                                                </div>
                                                @else
                                                <div class="mt-3">
                                                    <div><span class="fs-8">NOTA ALTA</span></div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                </div>

                                <!--Mediciones Muestra-->
                                <div class="col-12 col-md-6 col-lg-4 col-xl-4 mb-5 px-4">
                                    <div>
                                        <button style="background-color: #293249" class="btn rounded btn-sm btn-block text-left fs-6 menu-title-gray-700 text-white text-hover-primary" id="buttonMediciones">
                                            <span class="svg-icon svg-icon-2 svg-icon-white">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect x="10" y="10" width="4" height="4" rx="2" fill="currentColor"/>
                                                <rect x="10" y="3" width="4" height="4" rx="2" fill="currentColor"/>
                                                <rect x="10" y="17" width="4" height="4" rx="2" fill="currentColor"/>
                                                </svg>
                                            </span>
                                            Mediciones Muestra
                                        </button>
                                        <!--Mediciones-->
                                        <section style="display: none" id="sectionMediciones">
                                            <br>
                                            <div class="row">
                                                <!--Calibres-->
                                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-5 text-center">
                                                    <button style="width: 90%;" class="btn btn-outline btn-outline-dashed btn-outline-primary btn-active-light-primary btn-sm" data-bs-toggle="modal" data-bs-target="#agregarCalibres" onclick="CalibresRecepcionManzana();">Calibres</button>
                                                </div>
                                                 <!--Firmezas-->
                                                 <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-5 text-center">
                                                    <a href="{{ url('Manzana/Recepciones/Firmezas', ['id' => $recepciones->id, 'muestra' => $muestraFisrt->numero ]) }}">
                                                        <button style="width: 90%;" class="btn btn-outline btn-outline-dashed btn-outline-primary btn-active-light-primary btn-sm">Firmezas</button>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <!--Temperaturas-->
                                               <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-5 text-center">
                                                   <button style="width: 90%;" class="btn btn-outline btn-outline-dashed btn-outline-primary btn-active-light-primary btn-sm" data-bs-toggle="modal" data-bs-target="#agregarTemperaturas">Temperaturas</button>
                                               </div>
                                           </div>
                                        </section>
                                    </div>

                                    <div class="pt-4">
                                        <button style="border: 2px solid #293249" class="btn rounded btn-sm btn-block text-left fs-6 menu-title-gray-700 text-hover-primary" data-bs-toggle="modal" data-bs-target="#agregarImagenes">
                                            <i style="color: #293249" class="fa-solid fa-camera-retro"></i>
                                            Agregar Imágenes
                                        </button>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!--Modales Mediciones-->
                @include('Includes.Manzana.Recepciones.ModalesMuestra')


                <!--Muestra Calidad-->
                @include('Includes.Manzana.Recepciones.MuestraCalidad')


                <!--Mediciones-->
                @include('Includes.Manzana.Recepciones.Mediciones')

            </div>
        </div>



    </div>
</div>


<!--Input Hidden-->
<input type="hidden" id="recepcion_id" value="{{ $recepciones->id }}">
<input type="hidden" id="numero_muestra" value="{{ $muestraFisrt->numero }}">




@endsection

@section('js')
<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>
<!--Recepcion JS-->
<script src="{{ asset('js/Manzana/RecepcionManzana.js') }}?v=1.0.3"></script>

<!--Calibres-->
<script src="{{ asset('js/Manzana/RecepcionManzanasCalibres.js') }}?v=1.0.3"></script>
<!--Temperaturas-->
<script src="{{ asset('js/Manzana/RecepcionManzanasTemp.js') }}?v=1.0.3"></script>



<!--Sección Categorías-->
<script>
    $(document).ready(function() {
    $('#agregar_categoria').on('change', function() {

        var agregarCategoria = document.getElementById("agregar_categoria").value;



        if(agregarCategoria == 'SI'){

            $('#SectionCategorias').show(400);

            } else {

            $('#SectionCategorias').hide(400);
        }

    });
});
</script>



<!--Grafica Calibres-->
<script>
    let cDataCalibres = JSON.parse(`<?php echo $dataCalibres; ?>`)

    Highcharts.chart('containerCalibres', {
        chart: {
            type: 'column'
        },
        title: {
            text: '<span style="font-size:13px">Gráfica de calibres en muestra</span>',
            align: 'left'
        },
        subtitle: {
            text:'',
            align: 'left'
        },
        xAxis: {
            categories: cDataCalibres.labelCal,
            crosshair: true,
            accessibility: {
                description: 'Countries'
            },
            labels: {
			style: {
				fontSize: '12px',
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
                    format: '<span style="font-size:12px">{point.y:.1f}%</span>'
                },
            }
        },

        series: [
            {
                name: '<span style="font-size:10px">CALIBRES</span>',
                color: '#28666e',
                data: cDataCalibres.dataCal,


            },
        ],

    });
</script>





<!--Editor Texto-->
<script>
    ClassicEditor
    .create( document.querySelector( '#editor' ), {

    } )
    .catch( error => {
        console.log( error );
    } );

</script>



<script>
    $( "#buttonMediciones" ).on( "click", function() {
       $( "#sectionMediciones" ).toggle(300);
    } );
</script>



<!--N° Frutos-->
<script type="text/javascript">
    document.getElementById("frutos_muestra").addEventListener("keyup", myFunction);
    document.getElementById("label_frutos").addEventListener("keyup", myFunction);

    function myFunction() {
        var campo = document.getElementById("frutos_muestra");
        var label = document.getElementById("label_frutos");
        if (campo.value == '') {
            campo.style.borderColor = "red";
            label.style.color = "red";
                Swal.fire({
                html: "Recuerda que debes declarar el <b>N° de frutos tu muestra</b> para poder tener resultados en tus defectos",
                icon: "info",
                buttonsStyling: false,
                confirmButtonText: "Ok, Salir!",
                customClass: {
                confirmButton: "btn btn-danger"
                }
            });
        }
        else {
        campo.style.borderColor = "#089000";
        label.style.color = "BLACK";
        }
    }
</script>



<script>
    function confirmForm(e) {

        //Conformar frutos muestra
        var confirmFrutos = document.getElementById("frutos_muestra").value;
        // Verificamos
        if (confirmFrutos == '' || confirmFrutos == 0) {
            // Si no coinciden mostramos un mensaje
            Swal.fire({
                icon: 'error',
                html: 'Detectamos que no tienes un N° de frutos, debes completarlo para continuar',
            })

            e.preventDefault();
        } else {

            return true;
        }

    }
</script>



<script>
    function confirmCategorias(e) {

    //Seleccion de categorías
    var totalesCategoriasPorcent     = Number(document.getElementById("totales_categoria_porcent").value);

    if(totalesCategoriasPorcent > 100.09 || totalesCategoriasPorcent < 100){
        var respuesta = confirm(
            'Detectamos que la suma de tus % en tus categorias no corresponde a un 100%, favor revisa tu informacion \n Desea Continuar?'
            );

            if(respuesta == true){
                return true;
            } else{
                return false;
            }

        }

    }
</script>



<!--Descuentos Extras-->
<script>
        $(document).ready(function() {
        $('#extra_calidad').on('change', function() {

            var dctoExtraCalidad = $(this).val();

            if(dctoExtraCalidad > 0){
                $('#extra_calidad_nombre').prop('required', true);
            } else{
                $('#extra_calidad_nombre').prop('required', false);
            }

        });
    });

</script>


<script>
    $(document).ready(function() {
    $('#extra_condicion').on('change', function() {

        var dctoExtraCondicion = $(this).val();

        if(dctoExtraCondicion > 0){
            $('#extra_condicion_nombre').prop('required', true);
        } else{
            $('#extra_condicion_nombre').prop('required', false);
        }

    });
});

</script>



<!--Validacion-->
@if (session('Validacion-NumeroMuestras') == 'ok')
<script>
    Swal.fire({
            text: "Lo sentimos para crear muestras debes ingresar un valor mayor a 0",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });
</script>
@endif



<!--Validacion-Calibres-->
@if (session('Validacion-Calibres') == 'ok')

<script>
    Swal.fire({
            text: "Lo sentimos el calibre que estas ingresando ya se encuentra registrado en esta muestra, intenta con otro",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });
</script>
@endif




<!--Validacion Colores-->
@if (session('Validacion-Colores') == 'ok')

<script>
    Swal.fire({
            html: "Lo sentimos el <b>color</b> que estas ingresando ya se encuentra registrado en esta muestra, intenta con otro",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });
</script>
@endif







<!--Guardar-->
<script>
    $('.Registro-guardar').submit(function(g){
         g.preventDefault();

       this.submit();

       });
</script>
@if (session('Guardar-registro') == 'ok')

<script>
    toastr.success('Registro creado exitosamente!', 'Guardado!', { "closeButton": true });
</script>
@endif




<!--Validacion email-->
@if (session('Validacion') == 'ok')

<script>
    Swal.fire({
            text: "Lo sentimos este email ya se encuentra en uso, intenta con otro",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });
</script>
@endif


<!--Update-->
<script>
    $('.Registro-update').submit(function(g){
         g.preventDefault();

       this.submit();

       });
</script>
@if (session('Update-registro') == 'ok')

<script>
    toastr.success('Registro actualizado exitosamente!', 'Actualizado!', { "closeButton": true });
</script>
@endif





<!-------------Crear Muestra----------->
@if (session('New-muestra') == 'ok')
<script>
  Swal.fire(
    'Operación exitosa!',
    '',
    'success')

</script>

@endif

<script>

  $('.Muestra-new').submit(function(e){
    e.preventDefault();

    Swal.fire({
title: 'Esta seguro de crear una nueva muestra de recepción?',
icon: 'warning',
showCancelButton: true,
confirmButtonColor: '#00796b',
cancelButtonColor: '#83151a',
cancelButtonText:'Cancelar',
confirmButtonText: 'Si, Crear!'
}).then((result) => {
if (result.isConfirmed) {
  /**/

    this.submit();


}
})

  });
</script>








<!-------------Eliminar----------->
@if (session('Delete-registro') == 'ok')
<script>
  Swal.fire(
    'Operación exitosa!',
    '',
    'success')

</script>

@endif

<script>

  $('.Registro-delete').submit(function(e){
    e.preventDefault();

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

    this.submit();


}
})

  });
</script>





<script>
    window.onload=MuestraRecepcionManzana();
</script>

{{-- <script>
    window.onload=CalibresRecepcionCerezas();
</script> --}}


<script>
    window.onload=myFunction();
</script>






@endsection
