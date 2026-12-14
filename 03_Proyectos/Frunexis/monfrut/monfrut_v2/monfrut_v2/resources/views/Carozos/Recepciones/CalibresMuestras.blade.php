@extends('plantillas.Plataforma')
@section('content')
@include('Spinner.Spinner')


@php
    use App\Models\Carozos\Recepciones\CarozosRecepcionCalibre;
@endphp


<style>
    #containerCalibres{
        height: 300px;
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
                            <a href="{{ url('Carozos/Recepciones/Muestra', ['id' => $recepciones->id, 'muestra' => $muestraFisrt->numero ]) }}" class="text-muted text-hover-primary">Muestra Inspección</a>
                        </li>

                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Pesos Frutos</li>
                    </ul>
                </div>
            </div>
            <!--end::Toolbar container-->
        </div>
        <!--end::Toolbar-->
        <!--begin::Content-->


        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container">

                <!--Muestras Brix-->
                <section>
                    <div class="card no-border shadow">
                        <div class="card-body">

                            <div class="row">
                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                    <div class="d-flex">
                                        <span class="svg-icon svg-icon-4 svg-icon-success">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                        <h5 class="ml-3 fs-7">MUESTRAS DE CALIBRES</h5>
                                    </div>
                                    <div style="width: 80%" class="separator separator-dotted border-secondary"></div>
                                    <br>
                                </div>

                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3 d-flex justify-content-end d-flex align-items-center">
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                        <button class="btn btn-outline btn-outline-dashed btn-outline-primary btn-active-light-primary btn-sm" data-bs-toggle="modal" data-bs-target="#agregarMuestras">
                                            Agregar Muestras
                                        </button>

                                        @if (Auth()->user()->rol == 'Super Admin')
                                            <form action="{{ route('carozos.recepciones.calibres.AllDelete') }}" class="Registro-delete" method="GET">
                                                @csrf

                                                <input type="hidden" name="recepcion_id" value="{{ $recepciones->id }}">

                                                <button style="submit" class="btn btn-outline btn-outline-dashed btn-outline-danger btn-active-light-danger btn-sm">
                                                    Eliminar Todo
                                                </button>
                                            </form>
                                            @else
                                            <button style="submit" class="btn btn-outline btn-outline-dashed btn-outline-danger btn-active-light-danger btn-sm" onclick="Autorizacion();">
                                                Eliminar Todo
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>

                             <!--mensaje calibres-->
                             @php
                                $calibreCountMuestra     = CarozosRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('calibre', '!=', null)->count();
                                $calibreCountMuestraNull = CarozosRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('calibre', '=', null)->count();
                            @endphp

                            @if($calibreCountMuestraNull > 0)
                            <section>
                                <div class="row">
                                    <div class="col-12">
                                        <h3 class="fs-8 text-danger">Atención! posees pesos sin calibre asignado, revisa tu información</h3>
                                    </div>
                                </div>
                            </section>
                            @endif
                            <br>

                            <!--Calibres-->
                            <section>
                                <div class="modal fade" tabindex="-1" id="agregarMuestras">
                                    <div class="modal-dialog default">
                                        <div class="modal-content no-border">
                                            <div style="height: 60px" class="modal-header no-border azul-tabla">
                                                <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR MUESTRAS CALIBRES | LOTE: {{ $recepciones->lote }} | ESPECIE: {{ $recepciones->especie }}</h3>
                                                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                                    <i class="fa-solid fa-xmark"></i>
                                                </div>
                                            </div>

                                            <div class="modal-body">

                                                <form action="{{ route('carozos.recepciones.calibres.save', $recepciones->id) }}" class="mt-2 Registro-guardar" method="POST">
                                                    @csrf

                                                    <!--Input Hidden-->
                                                    <input type="hidden" name="numero_muestra" value="{{ $muestraFisrt->numero }}">


                                                    <div class="row">
                                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                                            <div class="form-group">
                                                                <label>Indique un número de muestras <span class="text-danger">*</span></label>
                                                                <input type="text" name="muestras_calibres" id="muestras_calibres" placeholder="N°" inputmode="numeric" class="form-control form-control-solid border-secondary text-center font-weight-bold SPC"  required="">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <br>

                                                    <div class="separator separator-dotted border-secondary my-5"></div>
                                                    <div class="row">
                                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                                            <button type="submit" class="btn outline-2 mt-2" onclick="return confirFormMuestrasCalibres(event);">
                                                                Guardar <i class="fa-solid fa-floppy-disk ml-1"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>



                            <form action="{{ route('carozos.recepciones.calibres.update') }}" class="Registro-update" method="POST">
                                @csrf
                                @method('PUT')


                                <input type="hidden" name="recepcion_id" value="{{ $recepciones->id }}">
                                <input type="hidden" name="numero" value="{{ $muestraFisrt->numero }}">

                                @php $Num = 1; @endphp

                                <div class="row">
                                    @foreach ($calibres as $item)
                                        @php
                                            $NumDet = $Num++;
                                        @endphp

                                        <input type="hidden" name="muestra[]" value="{{ $item->id }}">
                                        <div class="col-6 col-md-2 col-lg-2 col-xl-2 mb-5">
                                            <div class="form-group">
                                                <div class="d-flex justify-content-between">
                                                    <div class="d-flex">
                                                        @if($item->calibre == null)
                                                            <h6 class="fs-8 text-danger">N°{{ $NumDet }} - Sin Cal.</h6>
                                                            @else
                                                            <h6 class="fs-8">N°{{ $NumDet }}</h6>
                                                        @endif
                                                        <div class="RevisarPesos"></div>
                                                    </div>
                                                    <div>

                                                        <a href="{{ route('carozos.recepciones.calibres.delete', $item->id) }}">
                                                            <i class="fa-solid fa-trash-can text-danger mr-2"></i>
                                                        </a>

                                                    </div>
                                                </div>


                                                @if ($item->peso_fruto != "")
                                                    <input type="text" name="peso_fruto[]" id="peso_fruto" data-item-id="{{ $item->id }}" value="{{ $item->peso_fruto }}" placeholder="GRS" inputmode="numeric" class="form-control form-control-sm form-control-solid border border-success text-center font-weight-bold SC">
                                                    @else

                                                    <input type="text" name="peso_fruto[]" id="peso_fruto" data-item-id="{{ $item->id }}" value="{{ $item->peso_fruto }}" placeholder="GRS" inputmode="numeric" class="form-control form-control-sm form-control-solid  text-center font-weight-bold SC">

                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>


                                <div class="separator separator-dotted border-secondary my-2"></div>
                                <div class="row">
                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                        <button type="submit" class="btn outline-2 mt-2" onclick="return confirmFormCalibres(event);">
                                            Actualizar <i class="fa-solid fa-floppy-disk ml-1"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>
                </section>



                <!--Resultados Calibres-->
                @if ($calibresCount > 0)
                    <section class="mt-3">
                        <div class="card no-border shadow">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12 col-md-7 col-lg-7 col-xl-7 mb-3">
                                        <div class="d-flex">
                                            <span class="svg-icon svg-icon-4 svg-icon-success">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                                </svg>
                                            </span>
                                            <h5 class="ml-3 fs-7">RESULTADOS MUESTRAS</h5>
                                        </div>
                                        <div style="width: 80%" class="separator separator-dotted border-secondary"></div>
                                        <br>
                                    </div>
                                </div>


                                <div class="row">
                                    <!--Calibres-->
                                    <div class="col-12 col-md-12 col-lg-12 col-xl-8 mb-3">
                                        <figure class="highcharts-figure">
                                            <div id="containerCalibres"></div>
                                        </figure>
                                    </div>

                                    <div class="col-12 col-md-12 col-lg-12 col-xl-4 mb-3">
                                        <div class="table-responsive">
                                            <table class="table table-hover table-row-bordered no-wrap gy-2">
                                                <thead>
                                                    <tr style="border-bottom: 2px solid #04253a" class="fw-bold fs-8">
                                                        <th class="text-center">CALIBRE</th>
                                                        <th class="text-center">CANTIDAD</th>
                                                        <th class="text-center">PORCENTAJE</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="tbodyCalibres">
                                                    @foreach ($calibresResult as $item)

                                                   @php
                                                        $calibresCountFind       = CarozosRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('calibre', $item->calibre)->count();

                                                        if($calibresCount > 0){
                                                            $porcentCalibre   = $calibresCountFind*100/$calibresCount;
                                                        } else {
                                                            $porcentCalibre   = 0;
                                                        }
                                                   @endphp

                                                        <tr class="text-center fs-7 font-weight-bold">
                                                            <td>{{ $item->calibre }}</td>
                                                            <td>{{ number_format($item->numero_calibres) }}</td>
                                                            <td>{{ number_format($porcentCalibre , 1) }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </section>
                @endif

            </div>
        </div>




    </div>
</div>





@endsection


@section('js')

<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>

<!--Calibres-->
<script src="{{ asset('js/Carozos/RecepcionCarozosCalibres.js') }}"></script>


<!--Grafica Calibres-->
<script>
    let cDataCalibres = JSON.parse(`<?php echo $dataCalibres; ?>`)

    console.log(cDataCalibres);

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



<!--Calculo Pesos-->
{{-- <script>
    $(document).ready(function() {
      $('#peso_fruto').on('input', function() {

        var valorPeso = parseFloat($('#peso_fruto').val());
        // var valorDolar = parseFloat($('#dolar').val());

        if(valorPeso > 20){
            alert("Valor mayor a 10");
        } else {

        }


      });
    });
</script> --}}

<!-- <script>
    $(document).ready(function() {
        $(".monto_pesoEdit").on("input", function() {

            var itemId = $(this).data("item-id");

            var montoPesoEdit = parseFloat($(".monto_pesoEdit[data-item-id="+itemId+"]").val()) || 0;

            if(montoPesoEdit > 200){
               alert("Favor revisa tus datos, tienes frutos con mas de 100 GRS")
            }

        });
    });
</script> -->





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


<script>
    function Autorizacion(){
        Swal.fire({
            html: "Lo sentimos, no estas  autorizado para esta operación <br> sólo un rol de <b>SUPER ADMIN</b> puede eliminar todas las muestras",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });
    }
</script>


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






<!--Delete Toast-->
@if (session('Delete-toats') == 'ok')
<script>
    toastr.error('Registro eliminado exitosamente!', 'Atención!', { "closeButton": true });
</script>
@endif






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
    html: 'Esta seguro de realizar esta operación? <br> Eliminará todas las muestras de calibre',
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











@endsection

