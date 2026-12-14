@extends('plantillas.Plataforma')
@section('content')
@include('Spinner.Spinner')


@php
    use App\Models\Citricos\Recepciones\CitricosRecepcionCalibre;
@endphp






<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">


            <!--begin::Toolbar container-->
            <div id="kt_app_toolbar_container" class="app-container  d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">{{ $recepciones->codigo }}{{ $recepciones->id }} | MUESTRA: {{ $muestraFisrt->numero }} | {{ $recepciones->Especie->nombre }} | {{ $recepciones->Variedad->nombre }} | {{ $recepciones->Planta->nombre }} | LOTE: {{ $recepciones->lote }} | {{ $recepciones->Exportadora->nombre }} | {{ $recepciones->Productor->nombre }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ url('Citricos/Recepciones/Muestra', ['id' => $recepciones->id, 'muestra' => $muestraFisrt->numero ]) }}" class="text-muted text-hover-primary">Muestra Inspección</a>
                        </li>

                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Calibres</li>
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
                                <div class="col-12 col-md-7 col-lg-7 col-xl-7 mb-3">
                                    <div class="d-flex">
                                        <span class="svg-icon svg-icon-3 svg-icon-success">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                        <h5 class="ml-3 fs-7">MUESTRA DE CALIBRES</h5>
                                    </div>
                                    <div style="width: 80%" class="separator separator-dotted border-secondary"></div>
                                    <br>
                                </div>

                                <div class="col-12 col-md-5 col-lg-5 col-xl-5 mb-3 d-flex justify-content-end d-flex align-items-center">
                                    <button class="btn btn-outline btn-outline-dashed btn-outline-primary btn-active-light-primary btn-sm" data-bs-toggle="modal" data-bs-target="#agregarMuestras">
                                        Agregar Muestras
                                    </button>
                                </div>
                            </div>
                            <!--mensaje calibres-->
                            @php
                                $calibreCountMuestra     = CitricosRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('calibre', '!=', null)->count();
                                $calibreCountMuestraNull = CitricosRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('calibre', '=', null)->count();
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

                            <!--Firmezas-->
                            <section>
                                <div class="modal fade" tabindex="-1" id="agregarMuestras">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content no-border">
                                            <div style="height: 60px" class="modal-header no-border azul-tabla">
                                                <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR MUESTRAS DE CALIBRES | LOTE: {{ $recepciones->lote }}</h3>
                                                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                                    <i class="fa-solid fa-xmark"></i>
                                                </div>
                                            </div>

                                            <div class="modal-body">

                                                <form action="{{ route('citricos.recepciones.calibres.save', $recepciones->id) }}" class="mt-2 Registro-guardar" method="POST">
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
                                                            <button type="submit" class="btn outline-2 mt-2">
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







                            <form action="{{ route('citricos.recepciones.calibres.update') }}" class="Registro-update" method="POST">
                                @csrf
                                @method('PUT')


                                <input type="hidden" name="recepcion_id" value="{{ $recepciones->id }}">
                                <input type="hidden" name="numero" value="{{ $muestraFisrt->numero }}">

                                @php $Num = 1; @endphp

                                <div class="row">
                                    @foreach ($calibresMuestra as $item)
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

                                                        <a href="{{ route('citricos.recepciones.calibres.delete', $item->id) }}">
                                                            <i class="fa-solid fa-trash-can text-danger mr-2"></i>
                                                        </a>

                                                    </div>
                                                </div>

                                                @if($item->peso_fruto != "")
                                                    <input type="text" name="peso_fruto[]" id="peso_fruto" data-item-id="{{ $item->id }}" value="{{ $item->peso_fruto }}" placeholder="MM" inputmode="numeric" class="form-control form-control-sm form-control-solid  border border-success text-center font-weight-bold SC monto_pesoEdit">
                                                    @elseif($item->peso_fruto == "")
                                                    <input type="text" name="peso_fruto[]" id="peso_fruto" data-item-id="{{ $item->id }}" value="{{ $item->peso_fruto }}" placeholder="MM" inputmode="numeric" class="form-control form-control-sm form-control-solid  border border-secondary text-center font-weight-bold SC monto_pesoEdit">
                                                @endif

                                            </div>
                                        </div>
                                    @endforeach
                                </div>


                                <div class="separator separator-dotted border-secondary my-2"></div>
                                <div class="row">
                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                        <button type="submit" class="btn outline-2 mt-2">
                                            Actualizar <i class="fa-solid fa-floppy-disk ml-1"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>
                </section>



                <!--Resultados-->
                <section class="mt-3">
                    <div class="card no-border shadow">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-md-7 col-lg-7 col-xl-7 mb-3">
                                    <div class="d-flex">
                                        <span class="svg-icon svg-icon-2 svg-icon-success">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                        <h5 class="ml-3 fs-6">Resultados de Calibres</h5>
                                    </div>

                                    <div style="width: 80%" class="separator separator-dotted border-secondary"></div>
                                    <br>
                                </div>
                            </div>

                            <div class="row">
                                <!--Calibres-->
                                <div class="col-12 col-md-2 col-lg-2 col-xl-2"></div>
                                <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-5">

                                <section class="mt-3">
                                    <div>
                                        <canvas style="height: 350px" id="CalibresSection"></canvas>
                                    </div>
                                </section>

                                </div>
                                <div class="col-12 col-md-2 col-lg-2 col-xl-2"></div>
                            </div>
                            <br>

                            <!--Promedios-->
                            <div class="row">
                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-3">
                                    <div style="width: 80%; margin:auto">
                                        <div class="d-flex justify-content-between">
                                            <div><h3 class="fs-7">PESO MÁX</h3></div>
                                            <div class="d-flex">
                                                <h3 class="fs-7 mr-2">@if($maxCalibres != null) {{ number_format($maxCalibres, 1) }} @else Sin Info. @endif</h3>
                                                <div>
                                                    <span class="svg-icon svg-icon-2 svg-icon-success">
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <rect opacity="0.5" x="13" y="6" width="13" height="2" rx="1" transform="rotate(90 13 6)" fill="currentColor"/>
                                                        <path d="M12.5657 8.56569L16.75 12.75C17.1642 13.1642 17.8358 13.1642 18.25 12.75C18.6642 12.3358 18.6642 11.6642 18.25 11.25L12.7071 5.70711C12.3166 5.31658 11.6834 5.31658 11.2929 5.70711L5.75 11.25C5.33579 11.6642 5.33579 12.3358 5.75 12.75C6.16421 13.1642 6.83579 13.1642 7.25 12.75L11.4343 8.56569C11.7467 8.25327 12.2533 8.25327 12.5657 8.56569Z" fill="currentColor"/>
                                                        </svg>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="separator separator-dotted border-secondary"></div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-3">
                                    <div style="width: 80%; margin:auto">
                                        <div class="d-flex justify-content-between">
                                            <div><h3 class="fs-7">PESO MÍN</h3></div>
                                            <div class="d-flex">
                                                <h3 class="fs-7 mr-2">@if($minCalibres != null) {{ number_format($minCalibres, 1) }} @else Sin Info. @endif</h3>
                                                <div>
                                                    <span class="svg-icon svg-icon-2 svg-icon-success">
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <rect opacity="0.5" x="11" y="18" width="13" height="2" rx="1" transform="rotate(-90 11 18)" fill="currentColor"/>
                                                        <path d="M11.4343 15.4343L7.25 11.25C6.83579 10.8358 6.16421 10.8358 5.75 11.25C5.33579 11.6642 5.33579 12.3358 5.75 12.75L11.2929 18.2929C11.6834 18.6834 12.3166 18.6834 12.7071 18.2929L18.25 12.75C18.6642 12.3358 18.6642 11.6642 18.25 11.25C17.8358 10.8358 17.1642 10.8358 16.75 11.25L12.5657 15.4343C12.2533 15.7467 11.7467 15.7467 11.4343 15.4343Z" fill="currentColor"/>
                                                        </svg>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="separator separator-dotted border-secondary"></div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-3">
                                    <div style="width: 80%; margin:auto">
                                        <div class="d-flex justify-content-between">
                                            <div><h3 class="fs-7">PESO AVG</h3></div>
                                            <div class="d-flex">
                                                <h3 class="fs-7 mr-2">@if($avgCalibres != null) {{ number_format($avgCalibres, 1) }} @else Sin Info. @endif</h3>
                                                <div>
                                                    <span class="svg-icon svg-icon-2 svg-icon-primary">
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M17.4 7H4C3.4 7 3 7.4 3 8C3 8.6 3.4 9 4 9H17.4V7ZM6.60001 15H20C20.6 15 21 15.4 21 16C21 16.6 20.6 17 20 17H6.60001V15Z" fill="currentColor"/>
                                                        <path opacity="0.3" d="M17.4 3V13L21.7 8.70001C22.1 8.30001 22.1 7.69999 21.7 7.29999L17.4 3ZM6.6 11V21L2.3 16.7C1.9 16.3 1.9 15.7 2.3 15.3L6.6 11Z" fill="currentColor"/>
                                                        </svg>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="separator separator-dotted border-secondary"></div>
                                    </div>
                                </div>
                            </div>
                            <br>
                        </div>
                    </div>
                </section>

            </div>
        </div>




    </div>
</div>





@endsection


@section('js')

<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>

<script>
    $(document).ready(function(){
        let cDataCalibres = JSON.parse(`<?php echo $dataCalibres; ?>`)

        console.log(cDataCalibres)

        const ctx = document.getElementById('CalibresSection');

        new Chart(ctx, {
        type: 'bar',
        data: {
            labels:cDataCalibres.labelCal,
            datasets: [{
            data:cDataCalibres.dataCal,
            label: '% Calibre',
            borderWidth: 1,
            backgroundColor: [
            "#5b86b3",
            ],
            }]
        },
        options: {
            maintainAspectRatio: false,
            scales: {
            y: {
                beginAtZero: true
            }
            }
        }
        });


    });
</script>





{{-- <script>

        let cDataCalibres = JSON.parse(`<?php echo $dataCalibres; ?>`)

        console.log(cDataCalibres)



    //     Highcharts.chart('graficaCalibres', {
    //     chart: {
    //         type: 'column'
    //     },
    //     title: {
    //         align: 'left',
    //         text: '<span style="font-size:13px">Gráfica de rendimientos en muestra</span>'
    //     },
    //     subtitle: {
    //         align: 'left',
    //         text: ''
    //     },
    //     accessibility: {
    //         announceNewData: {
    //             enabled: true
    //         }
    //     },
    //     xAxis: {
    //         type: 'category'
    //     },
    //     yAxis: {
    //         title: {
    //             text: 'Total porcentaje'
    //         }

    //     },
    //     legend: {
    //         enabled: false
    //     },
    //     plotOptions: {
    //         series: {
    //             borderWidth: 0,
    //             dataLabels: {
    //                 enabled: true,
    //                 format: '<span style="font-size:14px">{point.y:.1f}%</span>'
    //             }
    //         }
    //     },

    //     tooltip: {
    //         headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
    //         pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y:.1f}%</b><br/>'
    //     },

    //     series: [
    //         {
    //             // name: cDataNov.labelCal,
    //             colorByPoint: true,
    //             data:cDataNov.dataCal
    //             // [

    //             //     {
    //             //         name: '<span style="font-size:13px"><b>Cáscara</b></span>',
    //             //         y: calibresResult.calibre,
    //             //         color: '#5b86b3',
    //             //     },
    //             //     // {
    //             //     //     name: '<span style="font-size:13px"><b>Pepa</b></span>',
    //             //     //     y: porcentPepaRendimiento,
    //             //     //     color: '#5b86b3',
    //             //     // },
    //             //     // {
    //             //     //     name: '<span style="font-size:13px"><b>Mermas</b></span>',
    //             //     //     y: porcentMermaRendimiento,
    //             //     //     color: '#5b86b3',
    //             //     // },
    //             // ]
    //         }
    //     ],
    // });
</script> --}}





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











@endsection

