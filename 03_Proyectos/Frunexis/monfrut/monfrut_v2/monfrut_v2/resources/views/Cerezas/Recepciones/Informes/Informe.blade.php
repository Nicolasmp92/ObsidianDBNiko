@extends('plantillas.Informes')
@section('content')

{{-- @php
    use App\Models\Paltas\Recepciones\PaltasRecepcionCalibre;
@endphp --}}


<style>
    .progress{
    animation: progress 2s ease-in-out forwards;
    }

    @keyframes progress {
    0%{
        width: 0;
        opacity: 1;
    }
    100%{
        opacity: 1;
    }
}


#containerCalibres{
        height: 300px;
    }

</style>



<!--Nav Informe-->
<section>
    <header class="fixed-top">
        <div style="background-color: #293249;" class="container-fluid" id="sidebar">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex align-items-center d-flex justify-content-between py-1">
                    <div class="d-flex">
                        <div>
                            <img  src="{{ asset('img/logo/logoNew.png') }}" class="ml-2 d-none d-sm-block d-sm-none d-md-block" width="130px" height="65px" />
                            <img  src="{{ asset('img/logo/logoNewSmall.png') }}" class="ml-2 d-md-none d-lg-block d-lg-none d-xl-block d-xl-none" width="75px" height="70px" />
                        </div>
                    </div>
                    <div>
                        <h3 class="text-white fs-5">INFORME RECEPCION DE {{ Str::upper($recepciones->especie) }}</h3>
                    </div>
                    <div></div>
                </div>
            </div>
        </div>
    </header>
</section>


<!--Cabecera Reporte-->
<section style="padding-top: 110px" >
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 col-md-12 col-lg-4 col-xl-4 mb-2">
                <div class="bg-white shadow p-3 d-flex justify-content-between">
                    <div class="d-flex align-items-center">
                        <span  class="svg-icon svg-icon-1 svg-icon-success">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="2" y="2" width="9" height="9" rx="2" fill="currentColor"/>
                            <rect opacity="0.3" x="13" y="2" width="9" height="9" rx="2" fill="currentColor"/>
                            <rect opacity="0.3" x="13" y="13" width="9" height="9" rx="2" fill="currentColor"/>
                            <rect opacity="0.3" x="2" y="13" width="9" height="9" rx="2" fill="currentColor"/>
                            </svg>
                        </span>
                    </div>

                    <div class="text-right">
                        <div><h4 class="text-uppercase fs-7">{{ Str::limit($recepciones->productor, '35') }}</h4></div>
                        <div><h6 class="text-muted fs-8">PRODUCTOR</h6></div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-4 col-xl-4 mb-2">
                <div class="bg-white shadow p-3 d-flex justify-content-between">
                    <div class="d-flex align-items-center">
                        <span  class="svg-icon svg-icon-1 svg-icon-success">
                            <svg  width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect x="2" y="2" width="9" height="9" rx="2" fill="currentColor"/>
                                <rect opacity="0.3" x="13" y="2" width="9" height="9" rx="2" fill="currentColor"/>
                                <rect opacity="0.3" x="13" y="13" width="9" height="9" rx="2" fill="currentColor"/>
                                <rect opacity="0.3" x="2" y="13" width="9" height="9" rx="2" fill="currentColor"/>
                            </svg>
                        </span>
                    </div>

                    <div class="text-right">
                        <div><h4 class="text-uppercase fs-7">{{ $recepciones->variedad }}</h4></div>
                        <div><h6 class="text-muted fs-8">VARIEDAD</h6></div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-4 col-xl-4 mb-2">
                <div class="bg-white shadow p-3 d-flex justify-content-between">
                    <div class="d-flex align-items-center">
                        <span  class="svg-icon svg-icon-1 svg-icon-success">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="2" y="2" width="9" height="9" rx="2" fill="currentColor"/>
                            <rect opacity="0.3" x="13" y="2" width="9" height="9" rx="2" fill="currentColor"/>
                            <rect opacity="0.3" x="13" y="13" width="9" height="9" rx="2" fill="currentColor"/>
                            <rect opacity="0.3" x="2" y="13" width="9" height="9" rx="2" fill="currentColor"/>
                            </svg>
                        </span>
                    </div>

                    <div class="text-right">
                        <div><h4 class="text-uppercase fs-7">{{ $recepciones->exportadora }}</h4></div>
                        <div><h6 class="text-muted fs-8">EXPORTADOR</h6></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!--Nav Muestras-->
<section class="mx-2 mt-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                <ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-5 fw-bold mb-3">

                    @foreach ($muestras as $mues)
                        <li class="nav-item">
                            @if (Request::url() == url('Cerezas/Recepciones/Informe', ['id' => $recepciones->id, 'muestra' => $mues->numero ]) )
                                <a class="nav-link text-active-primary fs-7 me-6 active"  href="{{ url('Cerezas/Recepciones/Informe', ['id' => $recepciones->id, 'muestra' => $mues->numero ])  }}"> {{ $mues->tipo }}  N°{{ $mues->numero }}</a>
                                @else
                                <a class="nav-link text-active-primary fs-7 me-6" href="{{ url('Cerezas/Recepciones/Informe', ['id' => $recepciones->id, 'muestra' => $mues->numero ])  }}"> {{ $mues->tipo }}  N°{{ $mues->numero }}</a>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>



<!--Información General-->
<section class="mt-5">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                <div >
                    <div class="d-flex">
                        <span style="color: #293249" class="svg-icon svg-icon-3">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path opacity="0.5" d="M9.63433 11.4343L5.45001 7.25C5.0358 6.83579 5.0358 6.16421 5.45001 5.75C5.86423 5.33579 6.5358 5.33579 6.95001 5.75L12.4929 11.2929C12.8834 11.6834 12.8834 12.3166 12.4929 12.7071L6.95001 18.25C6.5358 18.6642 5.86423 18.6642 5.45001 18.25C5.0358 17.8358 5.0358 17.1642 5.45001 16.75L9.63433 12.5657C9.94675 12.2533 9.94675 11.7467 9.63433 11.4343Z" fill="currentColor"/>
                            <path d="M15.6343 11.4343L11.45 7.25C11.0358 6.83579 11.0358 6.16421 11.45 5.75C11.8642 5.33579 12.5358 5.33579 12.95 5.75L18.4929 11.2929C18.8834 11.6834 18.8834 12.3166 18.4929 12.7071L12.95 18.25C12.5358 18.6642 11.8642 18.6642 11.45 18.25C11.0358 17.8358 11.0358 17.1642 11.45 16.75L15.6343 12.5657C15.9467 12.2533 15.9467 11.7467 15.6343 11.4343Z" fill="currentColor"/>
                            </svg>
                        </span>
                        <h5 class="fs-7 ml-2">INFORMACION GENERAL</h5>
                    </div>
                    <div style="background-color: #293249; height:4px" class="separator my-1"></div>
                </div>
            </div>
        </div>

        <div class="row mt-3">

            <div class="col-12 col-md-12 col-lg-12 col-xl-6 mb-3">

                <div style="padding-top: 5px; padding-bottom: 5px;" class="card no-border shadow">
                    <div class="card-body">

                        <div class="row">
                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">

                                <div class="text-center">
                                    <h5 class="fs-7">% ESTIMADO EXPORTACION</h5>
                                    <div style="margin-top: 20px;"  class="circlechart text-center" data-percentage="{{ number_format($muestraFisrt->exportable_porcent, 1) }}"></div>
                                </div>
                                <br>
                                <br>


                                <div style="border: 3px solid #006600; width:80%; margin:auto" class="rounded p-4 text-center">
                                    <div><h3 class="fs-7">NOTA DE SEGREGACION</h3></div>
                                    <div><h5 class="fs-3 pt-2 font-weight-bold" style="color:#006600">{{ $muestraFisrt->nota_segregacion }}</h5></div>
                                </div>

                                <!--Descargar PDF-->
                                <section class="d-flex justify-content-center mt-10">
                                    <a href="{{ url('Cerezas/Recepciones/Informe/PDF', ['id' => $recepciones->id, 'muestra' => $muestraFisrt->numero ]) }}" target="_blank">
                                        <button class="btn btn-outline btn-outline-dashed btn-outline-danger btn-active-light-danger btn-sm">
                                            Descargar
                                            <img src="{{ asset('img/svg/pdf.png') }}" width="15px" alt="">
                                        </button>
                                    </a>
                                </section>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">

                                <!--° BRIX-->
                               <section class="mx-5">
                                    <div class="d-flex align-items-center">
                                        <div><img src="{{ asset('img/svg/brix.png') }}"  width="23px" alt=""></div>
                                        <div class="mt-3 ml-2"><h3 class="fs-7">SOLIDOS SOLUBLES (° BRIX)</h3></div>
                                    </div>

                                    @foreach ($muestrasBrix as $item)
                                        <div style="padding-left: 40px" class="d-flex mt-2">
                                            <div><h3 class="fs-7">MIN:</h3></div>
                                            <div style="padding-left: 20px"><h3 class="fs-7">@if($item->min_brix > 0) {{ number_format($item->min_brix, 1) }} @endif</h3></div>
                                        </div>
                                        <div style="padding-left: 40px" class="d-flex mt-1">
                                            <div><h3 class="fs-7">MAX:</h3></div>
                                            <div style="padding-left: 15px"><h3 class="fs-7">@if($item->max_brix > 0) {{ number_format($item->max_brix, 1) }} @endif</h3></div>
                                        </div>
                                        <div style="padding-left: 40px" class="d-flex mt-1">
                                            <div><h3 class="fs-7">AVG:</h3></div>
                                            <div style="padding-left: 18px"><h3 class="fs-7">@if($item->avg_brix > 0) {{ number_format($item->avg_brix, 1) }} @endif</h3></div>
                                        </div>
                                    @endforeach
                               </section>


                                 <!--FIRMEZAS-->
                                <section class="mx-5 mt-2">
                                    <div class="d-flex align-items-center">
                                        <div><img src="{{ asset('img/svg/presiones.png') }}"  width="26px" alt=""></div>
                                        <div class="mt-3 ml-2"><h3 class="fs-7">FIRMEZAS (DUROFEL)</h3></div>
                                    </div>

                                    @foreach ($muestrasFirmezas as $item)
                                        <div style="padding-left: 40px" class="d-flex mt-2">
                                            <div><h3 class="fs-7">MIN:</h3></div>
                                            <div style="padding-left: 20px"><h3 class="fs-7">@if($item->min_firmeza > 0) {{ number_format($item->min_firmeza, 1) }} @endif</h3></div>
                                        </div>
                                        <div style="padding-left: 40px" class="d-flex">
                                            <div><h3 class="fs-7">MAX:</h3></div>
                                            <div style="padding-left: 15px"><h3 class="fs-7">@if($item->max_firmeza > 0) {{ number_format($item->max_firmeza, 1) }} @endif</h3></div>
                                        </div>
                                        <div style="padding-left: 40px" class="d-flex">
                                            <div><h3 class="fs-7">AVG:</h3></div>
                                            <div style="padding-left: 18px"><h3 class="fs-7">@if($item->avg_firmeza > 0) {{ number_format($item->avg_firmeza, 1) }} @endif</h3></div>
                                        </div>
                                    @endforeach
                                </section>

                                <!--TEMPERATURAS-->
                                <section class="mx-5 mt-2">
                                    <div class="d-flex align-items-center">
                                        <div><img src="{{ asset('img/svg/thermometer.png') }}"  width="23px" alt=""></div>
                                        <div class="mt-3 ml-2"><h3 class="fs-7">TEMPERATURAS (°C)</h3></div>
                                    </div>

                                    @foreach ($muestrasTemperaturas as $item)
                                        <div style="padding-left: 40px" class="d-flex mt-2">
                                            <div><h3 class="fs-7">MIN:</h3></div>
                                            <div style="padding-left: 20px"><h3 class="fs-7">@if($item->min_temperatura > 0) {{ number_format($item->min_temperatura, 1) }} @endif</h3></div>
                                        </div>
                                        <div style="padding-left: 40px" class="d-flex">
                                            <div><h3 class="fs-7">MAX:</h3></div>
                                            <div style="padding-left: 15px"><h3 class="fs-7">@if($item->max_temperatura > 0) {{ number_format($item->max_temperatura, 1) }} @endif</h3></div>
                                        </div>
                                        <div style="padding-left: 40px" class="d-flex">
                                            <div><h3 class="fs-7">AVG:</h3></div>
                                            <div style="padding-left: 18px"><h3 class="fs-7">@if($item->avg_temperatura > 0) {{ number_format($item->avg_temperatura, 1) }} @endif</h3></div>
                                        </div>
                                    @endforeach
                                </section>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-12 col-md-12 col-lg-12 col-xl-6 mb-3">
                <div style="padding-top: 12px; padding-bottom: 12px;" class="card no-border shadow">
                    <div class="card-body">

                        <div class="row pt-7 pb-3">
                            <!--Información General-->
                            <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">CAMPO</h5></div>
                                    <div><h5 class="fs-8">{{ $recepciones->campo }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-6"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">CSG</h5></div>
                                    <div><h5 class="fs-8">{{ $recepciones->csg }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-6"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">ESPECIE</h5></div>
                                    <div><h5 class="fs-8">{{ $recepciones->especie }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-6"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">VARIEDAD</h5></div>
                                    <div><h5 class="fs-8">{{ $recepciones->variedad }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-6"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">FECHA COSECHA</h5></div>
                                    <div><h5 class="fs-8">{{ $recepciones->fecha_cosecha->format('d-m-Y') }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-6"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">FECHA RECEPCION</h5></div>
                                    <div><h5 class="fs-8">{{ $recepciones->fecha_recepcion->format('d-m-Y') }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-6"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">FECHA INSPECCION</h5></div>
                                    <div><h5 class="fs-8">{{ $recepciones->fecha_inspeccion->format('d-m-Y') }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-6"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">LOTE</h5></div>
                                    <div><h5 class="fs-8">{{ $recepciones->lote }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-6"></div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">N° GUIA</h5></div>
                                    <div><h5 class="fs-8">{{ $recepciones->guia }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-6"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">N° BINS</h5></div>
                                    <div><h5 class="fs-8">{{ $recepciones->bins }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-6"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">N° TOTES</h5></div>
                                    <div><h5 class="fs-8">@if($recepciones->totes > 0) {{ number_format($recepciones->totes) }} @endif</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-6"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">SDP</h5></div>
                                    <div><h5 class="fs-8">{{ $recepciones->sdp }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-6"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">CUARTEL</h5></div>
                                    <div><h5 class="fs-8">{{ $recepciones->cuartel }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-6"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">HIDROCOOLER</h5></div>
                                    <div><h5 class="fs-8">{{ $recepciones->hidrocooler }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-6"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">PLANTA</h5></div>
                                    <div><h5 class="fs-8">{{ $recepciones->planta }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-6"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">INSPECTOR</h5></div>
                                    <div><h5 class="fs-8">{{ $recepciones->inspector }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-6"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!--PUNTOS CRITICOS-->
<section class="mt-10">
    <div class="container-fluid">
        <div class="row">

            <!--DEFECTOS DE CALIDAD-->
            <div class="col-12 col-md-12 col-lg-12 col-xl-6 mb-3">
                <div class="row">
                    <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                        <div >
                            <div class="d-flex">
                                <span style="color: #293249" class="svg-icon svg-icon-3">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path opacity="0.5" d="M9.63433 11.4343L5.45001 7.25C5.0358 6.83579 5.0358 6.16421 5.45001 5.75C5.86423 5.33579 6.5358 5.33579 6.95001 5.75L12.4929 11.2929C12.8834 11.6834 12.8834 12.3166 12.4929 12.7071L6.95001 18.25C6.5358 18.6642 5.86423 18.6642 5.45001 18.25C5.0358 17.8358 5.0358 17.1642 5.45001 16.75L9.63433 12.5657C9.94675 12.2533 9.94675 11.7467 9.63433 11.4343Z" fill="currentColor"/>
                                    <path d="M15.6343 11.4343L11.45 7.25C11.0358 6.83579 11.0358 6.16421 11.45 5.75C11.8642 5.33579 12.5358 5.33579 12.95 5.75L18.4929 11.2929C18.8834 11.6834 18.8834 12.3166 18.4929 12.7071L12.95 18.25C12.5358 18.6642 11.8642 18.6642 11.45 18.25C11.0358 17.8358 11.0358 17.1642 11.45 16.75L15.6343 12.5657C15.9467 12.2533 15.9467 11.7467 15.6343 11.4343Z" fill="currentColor"/>
                                    </svg>
                                </span>
                                <h5 class="fs-7 ml-2">DEFECTOS DE CALIDAD</h5>
                            </div>
                            <div style="background-color: #293249; height:4px" class="separator my-1"></div>
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    @if ($SumaDefectosCalidad > 0)
                        @foreach ($QualityCriticalPoints as $defect=>$porcent)
                            @if ($porcent == 0.0)
                            @else
                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                    <div class="card shadow no-border">
                                        <div class="">

                                            <div class="d-flex justify-content-between d-flex align-items-center">
                                                <div class="pl-4">
                                                    <h5 class="fs-7">{{ Str::upper($defect) }}</h5>
                                                    <h5 class="fs-9 text-muted">DEFECTO DE CALIDAD</h5>
                                                </div>

                                                <div>
                                                    <div>
                                                        <!--begin::Item-->
                                                        <div class="d-flex flex-column flex-center h-100px w-100px h-lg-100px w-lg-100px m-3 bg-white rounded-circle shadow">
                                                            <!--begin::Symbol-->
                                                            <span class="svg-icon svg-icon-1 svg-icon-primary mb-4">
                                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path d="M13.0021 10.9128V3.01281C13.0021 2.41281 13.5021 1.91281 14.1021 2.01281C16.1021 2.21281 17.9021 3.11284 19.3021 4.61284C20.7021 6.01284 21.6021 7.91285 21.9021 9.81285C22.0021 10.4129 21.5021 10.9128 20.9021 10.9128H13.0021Z" fill="currentColor"/>
                                                                <path opacity="0.3" d="M11.0021 13.7128V4.91283C11.0021 4.31283 10.5021 3.81283 9.90208 3.91283C5.40208 4.51283 1.90209 8.41284 2.00209 13.1128C2.10209 18.0128 6.40208 22.0128 11.3021 21.9128C13.1021 21.8128 14.7021 21.3128 16.0021 20.4128C16.5021 20.1128 16.6021 19.3128 16.1021 18.9128L11.0021 13.7128Z" fill="currentColor"/>
                                                                <path opacity="0.3" d="M21.9021 14.0128C21.7021 15.6128 21.1021 17.1128 20.1021 18.4128C19.7021 18.9128 19.0021 18.9128 18.6021 18.5128L13.0021 12.9128H20.9021C21.5021 12.9128 22.0021 13.4128 21.9021 14.0128Z" fill="currentColor"/>
                                                                </svg>
                                                            </span>
                                                            <!--end::Symbol-->

                                                            <!--begin::Info-->
                                                            <div class="mb-0">
                                                                <h3 class="fs-4" data-kt-countup="true" data-kt-countup-value="{{ number_format($porcent, 1) }}" data-kt-countup-suffix="%" data-kt-countup-decimal-places="1">0</h3>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                        @else
                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-3">
                            <div class="card shadow no-border">
                                <div class="">

                                    <div class="d-flex justify-content-between d-flex align-items-center">
                                        <div class="pl-4">
                                            <h5 class="fs-7">NO SE ENCONTRARON DEFECTOS</h5>
                                        </div>

                                        <div>
                                            <div>
                                                <!--begin::Item-->
                                                <div class="d-flex flex-column flex-center h-100px w-100px h-lg-100px w-lg-100px m-3 bg-white rounded-circle shadow">
                                                    <!--begin::Symbol-->
                                                    <span class="svg-icon svg-icon-2qx svg-icon-success mb-4">
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path opacity="0.5" d="M12.8956 13.4982L10.7949 11.2651C10.2697 10.7068 9.38251 10.7068 8.85731 11.2651C8.37559 11.7772 8.37559 12.5757 8.85731 13.0878L12.7499 17.2257C13.1448 17.6455 13.8118 17.6455 14.2066 17.2257L21.1427 9.85252C21.6244 9.34044 21.6244 8.54191 21.1427 8.02984C20.6175 7.47154 19.7303 7.47154 19.2051 8.02984L14.061 13.4982C13.7451 13.834 13.2115 13.834 12.8956 13.4982Z" fill="currentColor"/>
                                                        <path d="M7.89557 13.4982L5.79487 11.2651C5.26967 10.7068 4.38251 10.7068 3.85731 11.2651C3.37559 11.7772 3.37559 12.5757 3.85731 13.0878L7.74989 17.2257C8.14476 17.6455 8.81176 17.6455 9.20663 17.2257L16.1427 9.85252C16.6244 9.34044 16.6244 8.54191 16.1427 8.02984C15.6175 7.47154 14.7303 7.47154 14.2051 8.02984L9.06096 13.4982C8.74506 13.834 8.21146 13.834 7.89557 13.4982Z" fill="currentColor"/>
                                                        </svg>
                                                    </span>
                                                    <!--end::Symbol-->

                                                    <!--begin::Info-->
                                                    <div class="mb-0">
                                                        <h3 class="fs-4" data-kt-countup="true" data-kt-countup-value="0" data-kt-countup-suffix="%">0</h3>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>


             <!--DEFECTOS DE CONDICION-->
             <div class="col-12 col-md-12 col-lg-12 col-xl-6 mb-3">
                <div class="row">
                    <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                        <div >
                            <div class="d-flex">
                                <span style="color: #293249" class="svg-icon svg-icon-3">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path opacity="0.5" d="M9.63433 11.4343L5.45001 7.25C5.0358 6.83579 5.0358 6.16421 5.45001 5.75C5.86423 5.33579 6.5358 5.33579 6.95001 5.75L12.4929 11.2929C12.8834 11.6834 12.8834 12.3166 12.4929 12.7071L6.95001 18.25C6.5358 18.6642 5.86423 18.6642 5.45001 18.25C5.0358 17.8358 5.0358 17.1642 5.45001 16.75L9.63433 12.5657C9.94675 12.2533 9.94675 11.7467 9.63433 11.4343Z" fill="currentColor"/>
                                    <path d="M15.6343 11.4343L11.45 7.25C11.0358 6.83579 11.0358 6.16421 11.45 5.75C11.8642 5.33579 12.5358 5.33579 12.95 5.75L18.4929 11.2929C18.8834 11.6834 18.8834 12.3166 18.4929 12.7071L12.95 18.25C12.5358 18.6642 11.8642 18.6642 11.45 18.25C11.0358 17.8358 11.0358 17.1642 11.45 16.75L15.6343 12.5657C15.9467 12.2533 15.9467 11.7467 15.6343 11.4343Z" fill="currentColor"/>
                                    </svg>
                                </span>
                                <h5 class="fs-7 ml-2">DEFECTOS DE CONDICION</h5>
                            </div>
                            <div style="background-color: #293249; height:4px" class="separator my-1"></div>
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    @if ($SumaDefectosCondicion > 0)
                        @foreach ($ConditionCriticalPoints as $defect=>$porcent)
                            @if ($porcent == 0.0)
                            @else
                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                    <div class="card shadow no-border">
                                        <div class="">

                                            <div class="d-flex justify-content-between d-flex align-items-center">
                                                <div class="pl-4">
                                                    <h5 class="fs-7">{{ Str::upper($defect) }}</h5>
                                                    <h5 class="fs-9 text-muted">DEFECTO DE CONDICION</h5>
                                                </div>

                                                <div>
                                                    <div>
                                                        <!--begin::Item-->
                                                        <div class="d-flex flex-column flex-center h-100px w-100px h-lg-100px w-lg-100px m-3 bg-white rounded-circle shadow">
                                                            <!--begin::Symbol-->
                                                            <span class="svg-icon svg-icon-1 svg-icon-primary mb-4">
                                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path d="M13.0021 10.9128V3.01281C13.0021 2.41281 13.5021 1.91281 14.1021 2.01281C16.1021 2.21281 17.9021 3.11284 19.3021 4.61284C20.7021 6.01284 21.6021 7.91285 21.9021 9.81285C22.0021 10.4129 21.5021 10.9128 20.9021 10.9128H13.0021Z" fill="currentColor"/>
                                                                <path opacity="0.3" d="M11.0021 13.7128V4.91283C11.0021 4.31283 10.5021 3.81283 9.90208 3.91283C5.40208 4.51283 1.90209 8.41284 2.00209 13.1128C2.10209 18.0128 6.40208 22.0128 11.3021 21.9128C13.1021 21.8128 14.7021 21.3128 16.0021 20.4128C16.5021 20.1128 16.6021 19.3128 16.1021 18.9128L11.0021 13.7128Z" fill="currentColor"/>
                                                                <path opacity="0.3" d="M21.9021 14.0128C21.7021 15.6128 21.1021 17.1128 20.1021 18.4128C19.7021 18.9128 19.0021 18.9128 18.6021 18.5128L13.0021 12.9128H20.9021C21.5021 12.9128 22.0021 13.4128 21.9021 14.0128Z" fill="currentColor"/>
                                                                </svg>
                                                            </span>
                                                            <!--end::Symbol-->

                                                            <!--begin::Info-->
                                                            <div class="mb-0">
                                                                <h3 class="fs-4" data-kt-countup="true" data-kt-countup-value="{{ number_format($porcent, 1) }}" data-kt-countup-suffix="%" data-kt-countup-decimal-places="1">0</h3>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                        @else
                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-3">
                            <div class="card shadow no-border">
                                <div class="">

                                    <div class="d-flex justify-content-between d-flex align-items-center">
                                        <div class="pl-4">
                                            <h5 class="fs-7">NO SE ENCONTRARON DEFECTOS</h5>
                                        </div>

                                        <div>
                                            <div>
                                                <!--begin::Item-->
                                                <div class="d-flex flex-column flex-center h-100px w-100px h-lg-100px w-lg-100px m-3 bg-white rounded-circle shadow">
                                                    <!--begin::Symbol-->
                                                    <span class="svg-icon svg-icon-2qx svg-icon-success mb-4">
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path opacity="0.5" d="M12.8956 13.4982L10.7949 11.2651C10.2697 10.7068 9.38251 10.7068 8.85731 11.2651C8.37559 11.7772 8.37559 12.5757 8.85731 13.0878L12.7499 17.2257C13.1448 17.6455 13.8118 17.6455 14.2066 17.2257L21.1427 9.85252C21.6244 9.34044 21.6244 8.54191 21.1427 8.02984C20.6175 7.47154 19.7303 7.47154 19.2051 8.02984L14.061 13.4982C13.7451 13.834 13.2115 13.834 12.8956 13.4982Z" fill="currentColor"/>
                                                        <path d="M7.89557 13.4982L5.79487 11.2651C5.26967 10.7068 4.38251 10.7068 3.85731 11.2651C3.37559 11.7772 3.37559 12.5757 3.85731 13.0878L7.74989 17.2257C8.14476 17.6455 8.81176 17.6455 9.20663 17.2257L16.1427 9.85252C16.6244 9.34044 16.6244 8.54191 16.1427 8.02984C15.6175 7.47154 14.7303 7.47154 14.2051 8.02984L9.06096 13.4982C8.74506 13.834 8.21146 13.834 7.89557 13.4982Z" fill="currentColor"/>
                                                        </svg>
                                                    </span>
                                                    <!--end::Symbol-->

                                                    <!--begin::Info-->
                                                    <div class="mb-0">
                                                        <h3 class="fs-4" data-kt-countup="true" data-kt-countup-value="0" data-kt-countup-suffix="%">0</h3>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</section>




<!--Calibres-->
<section class="mt-5">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                <div >
                    <div class="d-flex">
                        <span style="color: #293249" class="svg-icon svg-icon-3">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path opacity="0.5" d="M9.63433 11.4343L5.45001 7.25C5.0358 6.83579 5.0358 6.16421 5.45001 5.75C5.86423 5.33579 6.5358 5.33579 6.95001 5.75L12.4929 11.2929C12.8834 11.6834 12.8834 12.3166 12.4929 12.7071L6.95001 18.25C6.5358 18.6642 5.86423 18.6642 5.45001 18.25C5.0358 17.8358 5.0358 17.1642 5.45001 16.75L9.63433 12.5657C9.94675 12.2533 9.94675 11.7467 9.63433 11.4343Z" fill="currentColor"/>
                            <path d="M15.6343 11.4343L11.45 7.25C11.0358 6.83579 11.0358 6.16421 11.45 5.75C11.8642 5.33579 12.5358 5.33579 12.95 5.75L18.4929 11.2929C18.8834 11.6834 18.8834 12.3166 18.4929 12.7071L12.95 18.25C12.5358 18.6642 11.8642 18.6642 11.45 18.25C11.0358 17.8358 11.0358 17.1642 11.45 16.75L15.6343 12.5657C15.9467 12.2533 15.9467 11.7467 15.6343 11.4343Z" fill="currentColor"/>
                            </svg>
                        </span>
                        <h5 class="fs-7 ml-2">RESULTADOS CALIBRES</h5>
                    </div>
                    <div style="background-color: #293249; height:4px" class="separator my-1"></div>
                </div>
            </div>
        </div>

        <section class="mt-3">
            <div class="card shadow no-border">
                <div class="card-body">

                    <div class="row">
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
                                            <th class="text-center">PESO (GRS)</th>
                                            <th class="text-center">PORCENTAJE</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-center fs-7">
                                        @foreach ($calibresMuestra as $item)
                                            <tr>
                                                <td>{{ $item->calibre }}</td>
                                                <td>{{ $item->peso_frutos }}</td>
                                                <td>{{ number_format($item->porcentaje, 1) }}</td>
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
    </div>
</section>



<!--Colores-->
<section class="mt-7">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                <div >
                    <div class="d-flex">
                        <span style="color: #293249" class="svg-icon svg-icon-3">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path opacity="0.5" d="M9.63433 11.4343L5.45001 7.25C5.0358 6.83579 5.0358 6.16421 5.45001 5.75C5.86423 5.33579 6.5358 5.33579 6.95001 5.75L12.4929 11.2929C12.8834 11.6834 12.8834 12.3166 12.4929 12.7071L6.95001 18.25C6.5358 18.6642 5.86423 18.6642 5.45001 18.25C5.0358 17.8358 5.0358 17.1642 5.45001 16.75L9.63433 12.5657C9.94675 12.2533 9.94675 11.7467 9.63433 11.4343Z" fill="currentColor"/>
                            <path d="M15.6343 11.4343L11.45 7.25C11.0358 6.83579 11.0358 6.16421 11.45 5.75C11.8642 5.33579 12.5358 5.33579 12.95 5.75L18.4929 11.2929C18.8834 11.6834 18.8834 12.3166 18.4929 12.7071L12.95 18.25C12.5358 18.6642 11.8642 18.6642 11.45 18.25C11.0358 17.8358 11.0358 17.1642 11.45 16.75L15.6343 12.5657C15.9467 12.2533 15.9467 11.7467 15.6343 11.4343Z" fill="currentColor"/>
                            </svg>
                        </span>
                        <h5 class="fs-7 ml-2">RESULTADOS COLORES</h5>
                    </div>
                    <div style="background-color: #293249; height:4px" class="separator my-1"></div>
                </div>
            </div>
        </div>

        <section class="mt-3">
            <div class="card shadow no-border">
                <div class="card-body">


                    <div class="row">
                        <div class="col-12 col-md-12 col-lg-6 col-xl-6 mb-3">

                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 px-5">
                                @foreach ($coloresMuestra as $item)
                                    <div class="d-flex justify-content-between">
                                        <div><h5 class="fs-7">{{ $item->color }}</h5></div>
                                        <div><h5 class="fs-7">{{ number_format($item->porcentaje, 1) }} %</h5></div>
                                    </div>
                                    <div style="height: 20px" class="w-100 bg-white bg-light-secondary">
                                        @if ($item->color == 'FALTA DE COLOR')
                                            <div style="height: 20px; width:{{ $item->porcentaje }}%; background-color:#f3dbc3" class="progress" role="progressbar"  aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                            @elseif($item->color == 'NEGRO')
                                            <div style="height: 20px; width:{{ $item->porcentaje }}%; background-color:#19191a" class="progress" role="progressbar"  aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                            @else
                                            <div style="height: 20px; width:{{ $item->porcentaje }}%; background-color:#92232c" class="progress" role="progressbar"  aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                        @endif
                                    </div>
                                    <br>
                                 @endforeach
                            </div>

                        </div>

                        <div class="col-12 col-md-12 col-lg-6 col-xl-6 mb-3">

                            <div class="table-responsive">
                                <table class="table table-hover table-row-bordered no-wrap gy-2">
                                    <thead>
                                        <tr style="border-bottom: 2px solid #04253a" class="fw-bold fs-8">
                                            <th class="text-center">COLOR</th>
                                            <th class="text-center">N° COLOR</th>
                                            <th class="text-center">PESO (GRS)</th>
                                            <th class="text-center">PORCENTAJE</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-center fs-7">
                                        @foreach ($coloresMuestra as $item)
                                            <tr>
                                                <td>{{ $item->color }}</td>
                                                <td>{{ $item->numero_color }}</td>
                                                <td>{{ $item->peso_frutos }}</td>
                                                <td>{{ number_format($item->porcentaje, 1) }}</td>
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
    </div>
</section>

<!--Otras Mediciones-->
<section class="mt-7">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                <div >
                    <div class="d-flex">
                        <span style="color: #293249" class="svg-icon svg-icon-3">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path opacity="0.5" d="M9.63433 11.4343L5.45001 7.25C5.0358 6.83579 5.0358 6.16421 5.45001 5.75C5.86423 5.33579 6.5358 5.33579 6.95001 5.75L12.4929 11.2929C12.8834 11.6834 12.8834 12.3166 12.4929 12.7071L6.95001 18.25C6.5358 18.6642 5.86423 18.6642 5.45001 18.25C5.0358 17.8358 5.0358 17.1642 5.45001 16.75L9.63433 12.5657C9.94675 12.2533 9.94675 11.7467 9.63433 11.4343Z" fill="currentColor"/>
                            <path d="M15.6343 11.4343L11.45 7.25C11.0358 6.83579 11.0358 6.16421 11.45 5.75C11.8642 5.33579 12.5358 5.33579 12.95 5.75L18.4929 11.2929C18.8834 11.6834 18.8834 12.3166 18.4929 12.7071L12.95 18.25C12.5358 18.6642 11.8642 18.6642 11.45 18.25C11.0358 17.8358 11.0358 17.1642 11.45 16.75L15.6343 12.5657C15.9467 12.2533 15.9467 11.7467 15.6343 11.4343Z" fill="currentColor"/>
                            </svg>
                        </span>
                        <h5 class="fs-7 ml-2">RESULTADOS MEDICIONES</h5>
                    </div>
                    <div style="background-color: #293249; height:4px" class="separator my-1"></div>
                </div>
            </div>
        </div>

        <section class="mt-3">
            <div class="card shadow no-border">
                <div class="card-body">

                    <div class="row">

                        <!--SOLIDOS SOLUBLES-->
                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-6">
                            <section>
                                <div class="row">
                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-between">
                                        <div class="d-flex">
                                            <span class="svg-icon svg-icon-5 svg-icon-success">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                                </svg>
                                            </span>
                                            <h5 class="ml-3 fs-8">SOLIDOS SOLUBLES</h5>
                                        </div>

                                        <div>
                                            <form style="padding: 1px; border-radius:2px" action="{{ url('Cerezas/Recepciones/Informe/BrixExportExcel', ['id' => $recepciones->id, 'muestra' => $muestraFisrt->numero ]) }}" method="GET" class="Aviso-Descarga border border-dashed border-success">
                                                @csrf

                                                <button style="background-color: white; border:none" type="submit">
                                                    <img src="{{ asset('img/svg/excel.png') }}" width="24px" alt="">
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <br>

                                <div class="row">
                                    <div class="col-12">
                                        <div class="table-responsive">
                                            <table class="table table-hover table-row-dashed table-row-bordered gy-1 no-wrap table-hover">
                                                <thead style="border-bottom: 1px solid #1e1e2d">
                                                    <tr class="fw-bold fs-7 text-gray-800">
                                                        <th class="text-center">AVG</th>
                                                        <th class="text-center">MIN</th>
                                                        <th class="text-center">MAX</th>
                                                        <th class="text-center">COLOR</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($muestrasBrixGroup as $item)

                                                        <tr class="text-center fs-7">
                                                            <td>{{ number_format($item->avg_brix, 1) }}</td>
                                                            <td>{{ number_format($item->min_brix, 1) }}</td>
                                                            <td>{{ number_format($item->max_brix, 1) }}</td>

                                                            <td>
                                                                @if ($item->color != "")
                                                                    <span>{{ $item->color }}</span>
                                                                    @else
                                                                    <span>N/A</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </div>

                        <!--FIRMEZAS-->
                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-6">
                            <section>
                                <div class="row">
                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-between">
                                        <div class="d-flex">
                                            <span class="svg-icon svg-icon-5 svg-icon-success">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                                </svg>
                                            </span>
                                            <h5 class="ml-3 fs-8">FIRMEZAS</h5>
                                        </div>

                                        <div>
                                            <form style="padding: 1px; border-radius:2px" action="{{ url('Cerezas/Recepciones/Informe/FirmExportExcel', ['id' => $recepciones->id, 'muestra' => $muestraFisrt->numero ]) }}" method="GET" class="Aviso-Descarga border border-dashed border-success">
                                                @csrf

                                                <button style="background-color: white; border:none" type="submit">
                                                    <img src="{{ asset('img/svg/excel.png') }}" width="24px" alt="">
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <br>

                                <div class="row">
                                    <div class="col-12">
                                        <div class="table-responsive">
                                            <table class="table table-hover table-row-dashed table-row-bordered gy-1 no-wrap table-hover">
                                                <thead style="border-bottom: 1px solid #1e1e2d">
                                                    <tr class="fw-bold fs-7 text-gray-800">
                                                        <th class="text-center">AVG</th>
                                                        <th class="text-center">MIN</th>
                                                        <th class="text-center">MAX</th>
                                                        <th class="text-center">COLOR</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($muestrasFirmezasGroup as $item)

                                                        <tr class="text-center fs-7">
                                                            <td>{{ number_format($item->avg_firmeza, 1) }}</td>
                                                            <td>{{ number_format($item->min_firmeza, 1) }}</td>
                                                            <td>{{ number_format($item->max_firmeza, 1) }}</td>

                                                            <td>
                                                                @if ($item->color != "")
                                                                    <span>{{ $item->color }}</span>
                                                                    @else
                                                                    <span>N/A</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </div>

                    </div>


                </div>
            </div>
        </section>
    </div>
</section>



<!--OBSERVACIONES-->
@if ($muestraFisrt->observaciones != "")
    <section class="mt-7">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                    <div >
                        <div class="d-flex">
                            <span style="color: #293249" class="svg-icon svg-icon-3">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path opacity="0.5" d="M9.63433 11.4343L5.45001 7.25C5.0358 6.83579 5.0358 6.16421 5.45001 5.75C5.86423 5.33579 6.5358 5.33579 6.95001 5.75L12.4929 11.2929C12.8834 11.6834 12.8834 12.3166 12.4929 12.7071L6.95001 18.25C6.5358 18.6642 5.86423 18.6642 5.45001 18.25C5.0358 17.8358 5.0358 17.1642 5.45001 16.75L9.63433 12.5657C9.94675 12.2533 9.94675 11.7467 9.63433 11.4343Z" fill="currentColor"/>
                                <path d="M15.6343 11.4343L11.45 7.25C11.0358 6.83579 11.0358 6.16421 11.45 5.75C11.8642 5.33579 12.5358 5.33579 12.95 5.75L18.4929 11.2929C18.8834 11.6834 18.8834 12.3166 18.4929 12.7071L12.95 18.25C12.5358 18.6642 11.8642 18.6642 11.45 18.25C11.0358 17.8358 11.0358 17.1642 11.45 16.75L15.6343 12.5657C15.9467 12.2533 15.9467 11.7467 15.6343 11.4343Z" fill="currentColor"/>
                                </svg>
                            </span>
                            <h5 class="fs-7 ml-2">OBSERVACIONES</h5>
                        </div>
                        <div style="background-color: #293249; height:4px" class="separator my-1"></div>
                    </div>
                </div>
            </div>

            <div class="card no-border shadow mt-3">
                <div class="card-body">
                    <div class="row">

                        <!--OBSERVACIONES-->
                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-3">

                            <div class="px-3">
                                @if ($muestraFisrt->observaciones != "")
                                    <h3 class="fs-7">{!! $muestraFisrt->observaciones !!}</h3>
                                    @else
                                    <h3 class="fs-7">SIN OBSERVACIONES</h3>
                                @endif

                            </div>
                        </div>



                    </div>
                </div>
            </div>
        </div>
    </section>
@endif



<!--Imágenes-->
@if ($imagenesCount > 0)
    <section class="mt-7">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                    <div >
                        <div class="d-flex">
                            <span style="color: #293249" class="svg-icon svg-icon-3">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path opacity="0.5" d="M9.63433 11.4343L5.45001 7.25C5.0358 6.83579 5.0358 6.16421 5.45001 5.75C5.86423 5.33579 6.5358 5.33579 6.95001 5.75L12.4929 11.2929C12.8834 11.6834 12.8834 12.3166 12.4929 12.7071L6.95001 18.25C6.5358 18.6642 5.86423 18.6642 5.45001 18.25C5.0358 17.8358 5.0358 17.1642 5.45001 16.75L9.63433 12.5657C9.94675 12.2533 9.94675 11.7467 9.63433 11.4343Z" fill="currentColor"/>
                                <path d="M15.6343 11.4343L11.45 7.25C11.0358 6.83579 11.0358 6.16421 11.45 5.75C11.8642 5.33579 12.5358 5.33579 12.95 5.75L18.4929 11.2929C18.8834 11.6834 18.8834 12.3166 18.4929 12.7071L12.95 18.25C12.5358 18.6642 11.8642 18.6642 11.45 18.25C11.0358 17.8358 11.0358 17.1642 11.45 16.75L15.6343 12.5657C15.9467 12.2533 15.9467 11.7467 15.6343 11.4343Z" fill="currentColor"/>
                                </svg>
                            </span>
                            <h5 class="fs-7 ml-2">IMAGENES</h5>
                        </div>
                        <div style="background-color: #293249; height:4px" class="separator my-1"></div>
                    </div>
                </div>
            </div>
            <br>

            <div class="row mt-4">
                @foreach ($imagenes as $item)
                    <div class="col-12 col-md-3 col-lg-3 col-xl-2 mb-5">
                        <div>
                            <div class="text-center">
                                <a href="{{ $imgInspecciones }}{{ $item->imagenes }}" data-caption="{{ $item->descripcion }}"  class="fancybox imagen" data-fancybox="gallery1">
                                    <img  src="{{ $imgInspecciones }}{{ $item->imagenes }}" class="shadow pull-up imagenes" alt="">
                                </a>
                                <div><h5 class="fs-7 pt-3">{{ $item->descripcion }}</h5></div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif





<!--Planilla Digital-->
<section class="mt-7">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                <div >
                    <div class="d-flex">
                        <span style="color: #293249" class="svg-icon svg-icon-1">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path opacity="0.5" d="M9.63433 11.4343L5.45001 7.25C5.0358 6.83579 5.0358 6.16421 5.45001 5.75C5.86423 5.33579 6.5358 5.33579 6.95001 5.75L12.4929 11.2929C12.8834 11.6834 12.8834 12.3166 12.4929 12.7071L6.95001 18.25C6.5358 18.6642 5.86423 18.6642 5.45001 18.25C5.0358 17.8358 5.0358 17.1642 5.45001 16.75L9.63433 12.5657C9.94675 12.2533 9.94675 11.7467 9.63433 11.4343Z" fill="currentColor"/>
                            <path d="M15.6343 11.4343L11.45 7.25C11.0358 6.83579 11.0358 6.16421 11.45 5.75C11.8642 5.33579 12.5358 5.33579 12.95 5.75L18.4929 11.2929C18.8834 11.6834 18.8834 12.3166 18.4929 12.7071L12.95 18.25C12.5358 18.6642 11.8642 18.6642 11.45 18.25C11.0358 17.8358 11.0358 17.1642 11.45 16.75L15.6343 12.5657C15.9467 12.2533 15.9467 11.7467 15.6343 11.4343Z" fill="currentColor"/>
                            </svg>
                        </span>
                        <h5 class="fs-7 ml-2">PLANILLA DIGITAL</h5>
                    </div>
                    <div style="background-color: #293249; height:4px" class="separator my-1"></div>
                </div>
            </div>
        </div>
        <br>

        <div class="row">
            <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                <div class="card no-border shadow">
                    <div class="card-body">
                        <div class="table-responsive scroll-table">
                            <table id="muestrasRecepcion" class="table table-row-bordered text-center table-hover nowrap compact  gy-2 mb-5">
                                <thead class="azul-tabla text-white">
                                    <tr  class="fw-bold fs-7 text-center">
                                        <td class="text-center border px-2">Nota S.</td>
                                        <td class="text-center border px-2">Exportadora</td>
                                        <td class="text-center border px-2">Productor</td>
                                        <td class="text-center border px-2">Campo</td>
                                        <td class="text-center border px-2">CSG</td>
                                        <td class="text-center border px-2">Especie</td>
                                        <td class="text-center border px-2">Variedad</td>
                                        <td class="text-center border px-2">Fecha Cosecha</td>
                                        <td class="text-center border px-2">Fecha Recepción</td>
                                        <td class="text-center border px-2">Fecha Inspección</td>
                                        <td class="text-center border px-2">Lote</td>
                                        <td class="text-center border px-2">Guía</td>
                                        <td class="text-center border px-2">Bins</td>
                                        <td class="text-center border px-2">Totes</td>
                                        <td class="text-center border px-2">SDP</td>
                                        <td class="text-center border px-2">Planta</td>
                                        <td class="text-center border px-2">Peso Muestra (Grs)</td>

                                        <!--Calidad-->
                                        <th class="text-center border px-2">Falta de Color (%)</th>
                                        <th class="text-center border px-2">Deformes (%)</th>
                                        <th class="text-center border px-2">Frutos Dobles (%)</th>
                                        <th class="text-center border px-2">Golpe de Sol (%)</th>
                                        <th class="text-center border px-2">Manchas (%)</th>
                                        <th class="text-center border px-2">Precalibre (%)</th>
                                        <th class="text-center border px-2">Russet (%)</th>
                                        <th class="text-center border px-2">Sutura Completa (%)</th>
                                        <th class="text-center border px-2">Dto. Extra (%)</th>
                                        <th class="text-center border px-2">Dto. Extra Nombre</th>
                                        <th class="text-center border px-2">Otros Calidad (%)</th>
                                        <th class="text-center border px-2">Sum. Calidad (%)</th>

                                        <!--Condicion-->
                                        <th class="text-center border px-2">Ausencia Pedicelo (%)</th>
                                        <th class="text-center border px-2">Chanchito Blanco (%)</th>
                                        <th class="text-center border px-2">Daño Insectos (%)</th>
                                        <th class="text-center border px-2">Daño Pájaros (%)</th>
                                        <th class="text-center border px-2">Daño Polillas (%)</th>
                                        <th class="text-center border px-2">Daño Tijeretas (%)</th>
                                        <th class="text-center border px-2">Daño Trips (%)</th>
                                        <th class="text-center border px-2">Daño Drosophila (%)</th>
                                        <th class="text-center border px-2">Deshidratación (%)</th>
                                        <th class="text-center border px-2">Desh. Pedicelo (%)</th>
                                        <th class="text-center border px-2">Escamas (%)</th>
                                        <th class="text-center border px-2">Blandos (%)</th>
                                        <th class="text-center border px-2">Heridas Abiertas (%)</th>
                                        <th class="text-center border px-2">Heridas Cicatrizadas (%)</th>
                                        <th class="text-center border px-2">Machucones (%)</th>
                                        <th class="text-center border px-2">Partiduras (%)</th>
                                        <th class="text-center border px-2">Piel de Lagarto (%)</th>
                                        <th class="text-center border px-2">Pitting (%)</th>
                                        <th class="text-center border px-2">Pudriciones (%)</th>
                                        <th class="text-center border px-2">Residuos (%)</th>
                                        <th class="text-center border px-2">Otros Condición (%)</th>
                                        <td class="text-center border px-2">Sum. Condicion (%)</td>

                                        <!--Otros-->
                                        <td class="text-center border px-2">Exportable (%)</td>
                                        <td class="text-center border px-2">Comercial (%)</td>
                                    </tr>
                                </thead>
                                <tbody class="fs-7 text-center gy-4">
                                    <tr>
                                        <td>{{ $muestraFisrt->nota_segregacion }}</td>
                                        <td>{{ $muestraFisrt->exportadora }}</td>
                                        <td>{{ $muestraFisrt->productor }}</td>
                                        <td>{{ $muestraFisrt->campo }}</td>
                                        <td>{{ $muestraFisrt->csg }}</td>
                                        <td>{{ $muestraFisrt->especie }}</td>
                                        <td>{{ $muestraFisrt->variedad }}</td>
                                        <td>{{ $muestraFisrt->fecha_cosecha->format('d-m-Y') }}</td>
                                        <td>{{ $muestraFisrt->fecha_recepcion->format('d-m-Y') }}</td>
                                        <td>{{ $muestraFisrt->fecha_inspeccion->format('d-m-Y') }}</td>
                                        <td>{{ $muestraFisrt->lote }}</td>
                                        <td>{{ $muestraFisrt->guia }}</td>
                                        <td>{{ $muestraFisrt->bins }}</td>
                                        <td>{{ $muestraFisrt->totes }}</td>
                                        <td>{{ $muestraFisrt->sdp }}</td>
                                        <td>{{ $muestraFisrt->planta }}</td>
                                        <td>{{ $muestraFisrt->peso_muestra }}</td>

                                        <!--Calidad-->
                                        <td>{{ $muestraFisrt->falta_color_porcent }}</td>
                                        <td>{{ $muestraFisrt->deformes_porcent }}</td>
                                        <td>{{ $muestraFisrt->frutos_dobles_porcent }}</td>
                                        <td>{{ $muestraFisrt->golpe_sol_porcent }}</td>
                                        <td>{{ $muestraFisrt->manchas_porcent }}</td>
                                        <td>{{ $muestraFisrt->precalibre_porcent }}</td>
                                        <td>{{ $muestraFisrt->russet_porcent }}</td>
                                        <td>{{ $muestraFisrt->sutura_completa_porcent }}</td>
                                        <td>{{ $muestraFisrt->descuento_extra_porcent }}</td>
                                        <td>{{ $muestraFisrt->descuento_extra_nombre }}</td>
                                        <td>{{ $muestraFisrt->otros_calidad_porcent }}</td>
                                        <td>{{ $muestraFisrt->sum_calidad_porcent }}</td>

                                        <!--Condición-->
                                        <td>{{ $muestraFisrt->ausencia_pedicelo_porcent }}</td>
                                        <td>{{ $muestraFisrt->chanchito_blanco_porcent }}</td>
                                        <td>{{ $muestraFisrt->dano_insecto_porcent }}</td>
                                        <td>{{ $muestraFisrt->dano_pajaro_porcent }}</td>
                                        <td>{{ $muestraFisrt->dano_polilla_porcent }}</td>
                                        <td>{{ $muestraFisrt->dano_tijereta_porcent }}</td>
                                        <td>{{ $muestraFisrt->dano_trips_porcent }}</td>
                                        <td>{{ $muestraFisrt->dano_drosophila_porcent }}</td>
                                        <td>{{ $muestraFisrt->deshidratacion_porcent }}</td>
                                        <td>{{ $muestraFisrt->deshidratacion_pedicelo_porcent }}</td>
                                        <td>{{ $muestraFisrt->escama_porcent }}</td>
                                        <td>{{ $muestraFisrt->blandos_porcent }}</td>
                                        <td>{{ $muestraFisrt->heridas_porcent }}</td>
                                        <td>{{ $muestraFisrt->herida_cicatrizada_porcent }}</td>
                                        <td>{{ $muestraFisrt->machucon_porcent }}</td>
                                        <td>{{ $muestraFisrt->partiduras_porcent }}</td>
                                        <td>{{ $muestraFisrt->piel_lagarto_porcent }}</td>
                                        <td>{{ $muestraFisrt->pitting_porcent }}</td>
                                        <td>{{ $muestraFisrt->pudricion_porcent }}</td>
                                        <td>{{ $muestraFisrt->residuos_porcent }}</td>
                                        <td>{{ $muestraFisrt->otros_condicion_porcent }}</td>
                                        <td>{{ $muestraFisrt->sum_condicion_porcent }}</td>

                                        <!--Otros-->
                                        <td>{{ $muestraFisrt->exportable_porcent }}</td>
                                        <td>{{ $muestraFisrt->comercial_porcent }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<br>


@endsection




@section('js')


{{-- <script>
    AOS.init();
</script> --}}

<script>
    $(function(){
     $('.circlechart').circlechart();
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
            text: 'Gráfica de calibres en muestra',
            align: 'left'
        },
        subtitle: {
            text:'',
            align: 'left'
        },
        xAxis: {
            categories: cDataCalibres.CalLabel,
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
                data: cDataCalibres.CalPorcent,

            },
        ],

    });
</script>





<!-------------Aviso Descarga----------->
<script>

    $('.Aviso-Descarga').submit(function(e){
      e.preventDefault();

      Swal.fire({
      html: 'Es posible que por la descarga masiva de datos demore un momento, <br> <b>favor sea paciente, espere y no cierre la página</b>',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#00796b',
      cancelButtonColor: '#83151a',
      cancelButtonText:'Cancelar',
      confirmButtonText: 'Si, Continuar!'
      }).then((result) => {
      if (result.isConfirmed) {
      /**/

          this.submit();


      }
      })

    });
  </script>










@endsection

