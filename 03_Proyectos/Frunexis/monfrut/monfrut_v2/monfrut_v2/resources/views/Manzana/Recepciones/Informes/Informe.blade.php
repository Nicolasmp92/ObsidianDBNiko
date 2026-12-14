@extends('plantillas.Informes')
@section('content')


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


    /* #graficaCategorias{
        height: 300px;
    } */

</style>

@php
    use App\Models\Manzana\Recepciones\ManzanaRecepcionCalibre;
@endphp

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
                            @if (Request::url() == url('Manzana/Recepciones/Informe', ['url' => $recepciones->url, 'muestra' => $mues->numero ]) )
                                <a class="nav-link text-active-primary fs-7 me-6 active"  href="{{ url('Manzana/Recepciones/Informe', ['url' => $recepciones->url, 'muestra' => $mues->numero ])  }}"> {{ $mues->tipo }}  N°{{ $mues->numero }}</a>
                                @else
                                <a class="nav-link text-active-primary fs-7 me-6" href="{{ url('Manzana/Recepciones/Informe', ['url' => $recepciones->url, 'muestra' => $mues->numero ])  }}"> {{ $mues->tipo }}  N°{{ $mues->numero }}</a>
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

                <div style="padding-top: 0px; padding-bottom: 0px;" class="card no-border shadow">
                    <div class="card-body">

                        <div class="row">
                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">

                                <div class="text-center">
                                    <h5 class="fs-7">% ESTIMADO EXPORTACION</h5>
                                    <div style="margin-top: 20px;"  class="circlechart text-center" data-percentage="{{ number_format($muestraFisrt->exportable, 1) }}"></div>
                                </div>
                                <br>

                                <div class="d-flex justify-content-center">
                                    <!--Calidad-->
                                    <div class="fw-bold text-center">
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
                                                <div><span class="fs-9 text-muted">CAUSAL</span></div>
                                            </div>
                                            @else
                                            <div class="mt-3">
                                                <div><span class="fs-8">NOTA ALTA</span></div>
                                            </div>
                                        @endif
                                    </div>

                                    <!--Condición-->
                                    <div style="margin-left: 50px" class="fw-bold text-center">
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
                                                    <div><span class="fs-9 text-muted">CAUSAL</span></div>
                                                </div>
                                                @else
                                                <div class="mt-3">
                                                    <div><span class="fs-8">NOTA ALTA</span></div>
                                                </div>
                                            @endif
                                    </div>
                                </div>

                                <!--Descargar PDF-->
                                <section class="d-flex justify-content-center mt-10">
                                    <a href="{{ url('Manzana/Recepciones/Informe/PDF', ['url' => $recepciones->url, 'muestra' => $muestraFisrt->numero ]) }}" target="_blank">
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

                                    <div style="padding-left: 40px" class="d-flex mt-2">
                                        <div><h3 class="fs-7">MIN:</h3></div>
                                        <div style="padding-left: 20px"><h3 class="fs-7">@if($minBrix > 0) {{ number_format($minBrix, 1) }} @endif</h3></div>
                                    </div>
                                    <div style="padding-left: 40px" class="d-flex mt-1">
                                        <div><h3 class="fs-7">MAX:</h3></div>
                                        <div style="padding-left: 15px"><h3 class="fs-7">@if($maxBrix > 0) {{ number_format($maxBrix, 1) }} @endif</h3></div>
                                    </div>
                                    <div style="padding-left: 40px" class="d-flex mt-1">
                                        <div><h3 class="fs-7">AVG:</h3></div>
                                        <div style="padding-left: 18px"><h3 class="fs-7">@if($BrixAvg > 0) {{ number_format($BrixAvg, 1) }} @endif</h3></div>
                                    </div>
                               </section>

                                <!--FIRMEZAS-->
                                <section class="mx-5 mt-2">
                                    <div class="d-flex align-items-center">
                                        <div><img src="{{ asset('img/svg/presiones.png') }}"  width="25px" alt=""></div>
                                        <div class="mt-3 ml-2"><h3 class="fs-7">FIRMEZAS</h3></div>
                                    </div>

                                    <div style="padding-left: 40px" class="d-flex mt-2">
                                        <div><h3 class="fs-7">ALMIDON:</h3></div>
                                        <div style="padding-left: 20px"><h3 class="fs-7">@if($almidon > 0) {{ number_format($almidon, 1) }} @endif</h3></div>
                                    </div>
                                    <div style="padding-left: 40px" class="d-flex">
                                        <div><h3 class="fs-7">PSI MAX:</h3></div>
                                        <div style="padding-left: 26px"><h3 class="fs-7">@if($PsiMaxAvg > 0) {{ number_format($PsiMaxAvg, 1) }} @endif</h3></div>
                                    </div>
                                    <div style="padding-left: 40px" class="d-flex">
                                        <div><h3 class="fs-7">PSI MIN:</h3></div>
                                        <div style="padding-left: 31px"><h3 class="fs-7">@if($PsiMinAvg > 0) {{ number_format($PsiMinAvg, 1) }} @endif</h3></div>
                                    </div>
                                </section>

                                <!--TEMPERATURAS-->
                                <section class="mx-5 mt-2">
                                    <div class="d-flex align-items-center">
                                        <div><img src="{{ asset('img/svg/thermometer.png') }}"  width="23px" alt=""></div>
                                        <div class="mt-3 ml-2"><h3 class="fs-7">TEMPERATURAS</h3></div>
                                    </div>

                                    @foreach ($muestrasTemperaturas as $item)
                                        <div style="padding-left: 40px" class="d-flex mt-2">
                                            <div><h3 class="fs-7">AVG:</h3></div>
                                            <div style="padding-left: 28px"><h3 class="fs-7">@if($item->avg_temperatura > 0) {{ number_format($item->avg_temperatura, 1) }} @endif</h3></div>
                                        </div>
                                        <div style="padding-left: 40px" class="d-flex">
                                            <div><h3 class="fs-7">MAX:</h3></div>
                                            <div style="padding-left: 26px"><h3 class="fs-7">@if($item->max_temperatura > 0) {{ number_format($item->max_temperatura, 1) }} @endif</h3></div>
                                        </div>
                                        <div style="padding-left: 40px" class="d-flex">
                                            <div><h3 class="fs-7">MIN:</h3></div>
                                            <div style="padding-left: 31px"><h3 class="fs-7">@if($item->min_temperatura > 0) {{ number_format($item->min_temperatura, 1) }} @endif</h3></div>
                                        </div>
                                    @endforeach
                                </section>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-12 col-md-12 col-lg-12 col-xl-6 mb-3">
                <div style="padding-top: 21px; padding-bottom: 21px;" class="card no-border shadow">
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
                                    <div><h5 class="fs-8 text-muted">PRE FRIO</h5></div>
                                    <div><h5 class="fs-8">{{ $recepciones->prefrio }}</h5></div>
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


 <!--Resultados Calibres-->
 @if ($calibresCount > 0)
    <section class="mt-3">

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

            <div class="card no-border shadow mt-3">
                <div class="card-body">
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
                                            $calibresCountFind       = ManzanaRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('calibre', $item->calibre)->count();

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
        </div>



    </section>
@endif




<!--Observaciones y Categorias-->
<section class="mt-10">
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
                        <h5 class="fs-7 ml-2">OBSERVACIONES Y CATEGORIAS</h5>
                    </div>
                    <div style="background-color: #293249; height:4px" class="separator my-1"></div>
                </div>
            </div>
        </div>


        <div class="row mt-3">
            <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                <div class="card no-border shadow">
                    <div class="card-body">

                        <!--Observaciones-->
                        <div class="row">

                            @if ($muestraFisrt->agregar_categoria == 'SI')
                            <div class="col-12 col-md-12 col-lg-12 col-xl-6 mb-3">
                            @else
                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-3">
                            @endif

                                <div class="row">
                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                        <div class="p-3">
                                            <div class="mt-3"><h3 class="fs-7">Temperaturas: @foreach($TemperaturasGet as  $value) {{ number_format($value->temperatura, 1) }}°C / @endforeach</h3></div>
                                            <div><h3 class="fs-7">Pudriciones: {{ number_format($Pudriciones, 2) }} %</h3></div>
                                            <div><h3 class="fs-7">Hora Llegada: {{ $recepciones->hora }} </h3></div>
                                            <div><h3 class="fs-7">Bins: {{ number_format($recepciones->bins) }} </h3></div>
                                            <h3 class="fs-7">{!! $muestraFisrt->observaciones !!}</h3>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                        @foreach ($CalidadDefectos as $defect=>$porcent)
                                            @if ($porcent == 0.0)
                                            @else
                                            <div><h3 class="fs-7">{{ Str::upper($defect) }}: {{ number_format($porcent, 2) }} %</h3></div>
                                            @endif
                                        @endforeach

                                        @foreach ($CondicionDefectos as $defect=>$porcent)
                                            @if ($porcent == 0.0)
                                            @else
                                            <div><h3 class="fs-7">{{ Str::upper($defect) }}: {{ number_format($porcent, 2) }} %</h3></div>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            @if ($muestraFisrt->agregar_categoria == 'SI')
                                <div class="col-12 col-md-12 col-lg-12 col-xl-6 mb-3">
                                    <div class="row">
                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">

                                            <figure class="highcharts-figure">
                                                <div id="containerGraficCat"></div>
                                            </figure>

                                        </div>

                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">

                                            <div class="table-responsive">
                                                <table class="table table-row-bordered no-wrap table-hover gy-2">
                                                    <thead>
                                                        <tr style="border-bottom: 2px solid #04253a" class="fw-bold fs-8">
                                                            <th class="text-center font-weight-bold">TIPO</th>
                                                            <th class="text-center font-weight-bold">FRUTOS</th>
                                                            <th class="text-center font-weight-bold">%</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="text-center fs-7">
                                                        @if ($muestraFisrt->choice >  0)
                                                            <tr>
                                                                <td>CHOICE</td>
                                                                <td>{{ $muestraFisrt->choice }}</td>
                                                                <td>{{ $muestraFisrt->choice_porcent }}</td>
                                                            </tr>
                                                        @endif

                                                        @if ($muestraFisrt->fancy >  0)
                                                            <tr>
                                                                <td>FANCY</td>
                                                                <td>{{ $muestraFisrt->fancy }}</td>
                                                                <td>{{ $muestraFisrt->fancy_porcent }}</td>
                                                            </tr>
                                                        @endif

                                                        @if ($muestraFisrt->extra_fancy >  0)
                                                            <tr>
                                                                <td>EXTRA FANCY</td>
                                                                <td>{{ $muestraFisrt->extra_fancy }}</td>
                                                                <td>{{ $muestraFisrt->extra_fancy_porcent }}</td>
                                                            </tr>
                                                        @endif

                                                        @if ($muestraFisrt->premium >  0)
                                                            <tr>
                                                                <td>PREMIUM</td>
                                                                <td>{{ $muestraFisrt->premium }}</td>
                                                                <td>{{ $muestraFisrt->premium_porcent }}</td>
                                                            </tr>
                                                        @endif

                                                        @if ($muestraFisrt->cripps_pink >  0)
                                                            <tr>
                                                                <td>CRIPPS PINK</td>
                                                                <td>{{ $muestraFisrt->cripps_pink }}</td>
                                                                <td>{{ $muestraFisrt->cripps_pink_porcent }}</td>
                                                            </tr>
                                                        @endif

                                                        @if ($muestraFisrt->pink_lady >  0)
                                                        <tr>
                                                            <td>PINK LADY</td>
                                                            <td>{{ $muestraFisrt->pink_lady }}</td>
                                                            <td>{{ $muestraFisrt->pink_lady_porcent }}</td>
                                                        </tr>
                                                        @endif

                                                        @if ($muestraFisrt->pink_lady >  0)
                                                        <tr>
                                                            <td>PINK LADY</td>
                                                            <td>{{ $muestraFisrt->pink_lady }}</td>
                                                            <td>{{ $muestraFisrt->pink_lady_porcent }}</td>
                                                        </tr>
                                                        @endif
                                                    </tbody>
                                                </table>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



 <!--Resultados Firmezas-->
 @if ($firmezasCount > 0)
    <section class="mt-3">
        <div class="card no-border shadow">
            <div class="card-body">
                <div class="row">
                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex ">
                        <div class="d-flex">
                            <span class="svg-icon svg-icon-5 svg-icon-success">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                </svg>
                            </span>
                            <h5 class="ml-3 fs-8">MUESTRAS DE FIRMEZAS</h5>
                        </div>

                        <div style="margin-left: 20px; margin-top:-12px">
                            <form style="padding: 1px; border-radius:2px" action="{{ url('Manzana/Recepciones/Informe/FirmezaExportExcel', ['id' => $recepciones->id, 'muestra' => $muestraFisrt->numero ]) }}" method="GET" class="Aviso-Descarga border border-dashed border-success">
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
                    <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                        <div class="table-responsive">
                            <table class="table table-hover table-row-bordered no-wrap gy-1">
                                <thead>
                                    <tr style="border-bottom: 2px solid #04253a" class="fw-bold fs-8">
                                        <th class="text-center"></th>
                                        <th class="text-center">ALMIDON</th>
                                        <th class="text-center">FIRMEZA MIN</th>
                                        <th class="text-center">FIRMEZA MAX</th>
                                        <th class="text-center">BRIX</th>
                                    </tr>
                                </thead>
                                <tbody id="tbodyCalibres">
                                @foreach ($firmezas as $item)
                                    <tr class="text-center fs-7">
                                        <td></td>
                                        <td>{{ number_format($item->almidon, 1) }}</td>
                                        <td>{{ number_format($item->firmeza_min, 1) }}</td>
                                        <td>{{ number_format($item->firmeza_max, 1) }}</td>
                                        <td>{{ number_format($item->brix, 1) }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                                <tfoot class="text-center fs-7 font-weight-bold">
                                    <tr style="border-top: #04253a 1px solid">
                                        <th><b>AVG</b></th>
                                        <th>{{ number_format($almidon, 1) }}</th>
                                        <th>{{ number_format($PsiMinAvg, 1) }}</th>
                                        <th>{{ number_format($PsiMaxAvg, 1) }}</th>
                                        <th>{{ number_format($BrixAvg, 1) }}</th>
                                    </tr>
                                </tfoot>
                            </table>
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
                                <a href="{{ $imgInspecciones }}{{ $item->imagen }}" data-caption="{{ $item->descripcion }}"  class="fancybox imagen" data-fancybox="gallery1">
                                    <img  src="{{ $imgInspecciones }}{{ $item->imagen }}" class="shadow pull-up imagenes" alt="">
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
                                        <td class="text-center border px-2">Calidad</td>
                                        <td class="text-center border px-2">Condición</td>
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
                                        <td class="text-center border px-2">SDP</td>
                                        <td class="text-center border px-2">Planta</td>
                                        <td class="text-center border px-2">Hidrocooler</td>
                                        <td class="text-center border px-2">Pre Frío</td>
                                        <td class="text-center border px-2">Frutos Muestra</td>

                                        <!--Calidad-->
                                        <th class="text-center border px-2">Coloración Blanca (%)</th>
                                        <th class="text-center border px-2">Coloración Rojiza (%)</th>
                                        <th class="text-center border px-2">Corcho (%)</th>
                                        <th class="text-center border px-2">Daño por Granizo (%)</th>
                                        <th class="text-center border px-2">Daño por Helada (%)</th>
                                        <th class="text-center border px-2">Falta de Color Cubrimiento (%)</th>
                                        <th class="text-center border px-2">Frutos Deformes (%)</th>
                                        <th class="text-center border px-2">Golpe de Sol Leve (%)</th>
                                        <th class="text-center border px-2">Golpe de Sol Severo (%)</th>
                                        <th class="text-center border px-2">Infiltración (%)</th>
                                        <th class="text-center border px-2">Manchas (%)</th>
                                        <th class="text-center border px-2">Precalibre (%)</th>
                                        <th class="text-center border px-2">Ramaleo (%)</th>
                                        <th class="text-center border px-2">Roce (%)</th>
                                        <th class="text-center border px-2">Russet Peduncular (%)</th>
                                        <th class="text-center border px-2">Russet Superficial (%)</th>
                                        <th class="text-center border px-2">Venturia (%)</th>
                                        <td class="text-center border px-2">Otros Calidad (%)</td>
                                        <td class="text-center border px-2">Sum. Calidad (%)</td>

                                        <!--Condicion-->
                                        <th class="text-center border px-2">Bitter Pit (%)</th>
                                        <th class="text-center border px-2">Chanchito Blanco (%)</th>
                                        <th class="text-center border px-2">Corazón Acuoso (%)</th>
                                        <th class="text-center border px-2">Corazón Mohoso (%)</th>
                                        <th class="text-center border px-2">Daño por Polilla (%)</th>
                                        <th class="text-center border px-2">Desgarro Peduncular (%)</th>
                                        <th class="text-center border px-2">Deshidratación Fruto (%)</th>
                                        <th class="text-center border px-2">Escaldado Superficial (%)</th>
                                        <th class="text-center border px-2">Escama de San José (%)</th>
                                        <th class="text-center border px-2">Grietas Checking (%)</th>
                                        <th class="text-center border px-2">Grietas Cracking (%)</th>
                                        <th class="text-center border px-2">Grietas Flecking (%)</th>
                                        <th class="text-center border px-2">Herida Peduncular (%)</th>
                                        <th class="text-center border px-2">Herida Abierta (%)</th>
                                        <th class="text-center border px-2">Herida Cicatrizada (%)</th>
                                        <th class="text-center border px-2">Machucones (%)</th>
                                        <th class="text-center border px-2">Lenticelosis (%)</th>
                                        <th class="text-center border px-2">Pardeamiento Interno (%)</th>
                                        <th class="text-center border px-2">Partidura Peduncular (%)</th>
                                        <th class="text-center border px-2">Pudriciones (%)</th>
                                        <th class="text-center border px-2">Pulgón Lanigero (%)</th>
                                        <th class="text-center border px-2">Quemadura de Sol (%)</th>
                                        <th class="text-center border px-2">Residuos Químicos (%)</th>
                                        <th class="text-center border px-2">Sobremadurez (%)</th>
                                        <th class="text-center border px-2">Daño por Tijeras (%)</th>
                                        <th class="text-center border px-2">Partidura Calicinal (%)</th>
                                        <td class="text-center border px-2">Otros Condición (%)</td>
                                        <td class="text-center border px-2">Dto. Extra (%)</td>
                                        <td class="text-center border px-2">Nombre Dto. Extra</td>
                                        <td class="text-center border px-2">Sum. Condicion (%)</td>

                                        <!--Otros-->
                                        <td class="text-center border px-2">Exportable (%)</td>
                                        <td class="text-center border px-2">Comercial (%)</td>

                                        <!--Categorías-->
                                        <td class="text-center border px-2">Choice (%)</td>
                                        <td class="text-center border px-2">Fancy (%)</td>
                                        <td class="text-center border px-2">Extra Fancy (%)</td>
                                        <td class="text-center border px-2">Premium (%)</td>
                                        <td class="text-center border px-2">Cripps Pink (%)</td>
                                        <td class="text-center border px-2">Pink Lady (%)</td>

                                        <!--Parametros de Madurez-->
                                        <td class="text-center border px-2">Almidón AVG</td>
                                        <td class="text-center border px-2">PSI MÍN AVG</td>
                                        <td class="text-center border px-2">PSI MÁX AVG</td>
                                        <td class="text-center border px-2">BRIX AVG</td>

                                    </tr>
                                </thead>
                                <tbody class="fs-7 text-center gy-4">
                                    <tr>
                                        <!--Nota Calidad y Condición-->
                                        <td>
                                            @if ($muestraFisrt->nota_calidad == 'A')
                                                <span style="background-color: #007000" class="badge badge-circle text-white badge-sm">{{ $muestraFisrt->nota_calidad }}</span>
                                                @elseif ($muestraFisrt->nota_calidad == 'B')
                                                <span style="background-color: #f6d547" class="badge badge-circle text-dark badge-sm">{{ $muestraFisrt->nota_calidad }}</span>
                                                @elseif ($muestraFisrt->nota_calidad == 'C')
                                                <span style="background-color: #de5c1c" class="badge badge-circle text-white badge-sm">{{ $muestraFisrt->nota_calidad }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($muestraFisrt->nota_condicion == '1')
                                                <span style="background-color: #007000" class="badge badge-circle text-white badge-sm">{{ $muestraFisrt->nota_condicion }}</span>
                                                @elseif ($muestraFisrt->nota_condicion == '2')
                                                <span style="background-color: #f6d547" class="badge badge-circle text-dark badge-sm">{{ $muestraFisrt->nota_condicion }}</span>
                                                @elseif ($muestraFisrt->nota_condicion == '3')
                                                <span style="background-color: #de5c1c" class="badge badge-circle text-white badge-sm">{{ $muestraFisrt->nota_condicion }}</span>
                                            @endif
                                        </td>

                                        <td>{{ $muestraFisrt->exportadora }}</td>
                                        <td>{{ $muestraFisrt->productor }}</td>
                                        <td>{{ $muestraFisrt->campo }}</td>
                                        <td>{{ $muestraFisrt->csg }}</td>
                                        <td>{{ $muestraFisrt->especie }}</td>
                                        <td>{{ $muestraFisrt->variedad }}</td>
                                        <td>{{ $muestraFisrt->Recepcion->fecha_cosecha->format('d-m-Y') }}</td>
                                        <td>{{ $muestraFisrt->fecha_recepcion->format('d-m-Y') }}</td>
                                        <td>{{ $muestraFisrt->Recepcion->fecha_inspeccion->format('d-m-Y') }}</td>
                                        <td>{{ $muestraFisrt->lote }}</td>
                                        <td>{{ $muestraFisrt->guia }}</td>
                                        <td>{{ $muestraFisrt->bins }}</td>
                                        <td>{{ $muestraFisrt->sdp }}</td>
                                        <td>{{ $muestraFisrt->planta }}</td>
                                        <td>{{ $muestraFisrt->hidrocooler }}</td>
                                        <td>{{ $muestraFisrt->prefrio }}</td>
                                        <td>{{ $muestraFisrt->frutos_muestra }}</td>

                                       <!--Calidad-->
                                       <td>{{ $muestraFisrt->coloracion_blanca_porcent }}</td>
                                       <td>{{ $muestraFisrt->coloracion_rojiza_porcent }}</td>
                                       <td>{{ $muestraFisrt->corcho_porcent }}</td>
                                       <td>{{ $muestraFisrt->dano_granizo_porcent }}</td>
                                       <td>{{ $muestraFisrt->dano_helada_porcent }}</td>
                                       <td>{{ $muestraFisrt->falta_color_porcent }}</td>
                                       <td>{{ $muestraFisrt->deformes_porcent }}</td>
                                       <td>{{ $muestraFisrt->golpe_sol_porcent }}</td>
                                       <td>{{ $muestraFisrt->golpe_sol_severo_porcent }}</td>
                                       <td>{{ $muestraFisrt->infiltracion_porcent }}</td>
                                       <td>{{ $muestraFisrt->manchas_porcent }}</td>
                                       <td>{{ $muestraFisrt->precalibre_porcent }}</td>
                                       <td>{{ $muestraFisrt->ramaleo_porcent }}</td>
                                       <td>{{ $muestraFisrt->roce_porcent }}</td>
                                       <td>{{ $muestraFisrt->russet_peduncular_porcent }}</td>
                                       <td>{{ $muestraFisrt->russet_superficial_porcent }}</td>
                                       <td>{{ $muestraFisrt->venturia_porcent }}</td>
                                       <td>{{ $muestraFisrt->otros_calidad_porcent }}</td>
                                       <td>{{ $muestraFisrt->sum_calidad }}</td>

                                       <!--Condición-->
                                       <td>{{ $muestraFisrt->bitter_pit_porcent }}</td>
                                       <td>{{ $muestraFisrt->chanchito_blanco_porcent }}</td>
                                       <td>{{ $muestraFisrt->corazon_acuoso_porcent }}</td>
                                       <td>{{ $muestraFisrt->corazon_mohoso_porcent }}</td>
                                       <td>{{ $muestraFisrt->dano_polilla_porcent }}</td>
                                       <td>{{ $muestraFisrt->desgarro_peduncular_porcent }}</td>
                                       <td>{{ $muestraFisrt->deshidratacion_fruto_porcent }}</td>
                                       <td>{{ $muestraFisrt->escaldado_superficial_porcent }}</td>
                                       <td>{{ $muestraFisrt->escama_san_jose_porcent }}</td>
                                       <td>{{ $muestraFisrt->grietas_checking_porcent }}</td>
                                       <td>{{ $muestraFisrt->grietas_cracking_porcent }}</td>
                                       <td>{{ $muestraFisrt->grietas_flecking_porcent }}</td>
                                       <td>{{ $muestraFisrt->herida_peduncular_porcent }}</td>
                                       <td>{{ $muestraFisrt->herida_abierta_porcent }}</td>
                                       <td>{{ $muestraFisrt->herida_cicatrizada_porcent }}</td>
                                       <td>{{ $muestraFisrt->machucon_porcent }}</td>
                                       <td>{{ $muestraFisrt->lenticelosis_porcent }}</td>
                                       <td>{{ $muestraFisrt->pardeamiento_interno_porcent }}</td>
                                       <td>{{ $muestraFisrt->partidura_peduncular_porcent }}</td>
                                       <td>{{ $muestraFisrt->pudriciones_porcent }}</td>
                                       <td>{{ $muestraFisrt->pulgon_lanigero_porcent }}</td>
                                       <td>{{ $muestraFisrt->quemadura_sol_porcent }}</td>
                                       <td>{{ $muestraFisrt->residuos_quimicos_porcent }}</td>
                                       <td>{{ $muestraFisrt->sobremadurez_porcent }}</td>
                                       <td>{{ $muestraFisrt->dano_tijera_porcent }}</td>
                                       <td>{{ $muestraFisrt->partidura_calicinal_porcent }}</td>
                                       <td>{{ $muestraFisrt->otros_condicion_porcent }}</td>
                                       <td>{{ $muestraFisrt->descuento_extra_porcent }}</td>
                                       <td>{{ $muestraFisrt->descuento_extra_nombre }}</td>
                                       <td>{{ $muestraFisrt->sum_condicion }}</td>

                                       <!--Otros-->
                                       <td>{{ $muestraFisrt->exportable }}</td>
                                       <td>{{ $muestraFisrt->comercial }}</td>

                                        <!--Categorías-->
                                        <td>@if($muestraFisrt->agregar_categoria == 'SI') {{ $muestraFisrt->choice_porcent }} @endif </td>
                                        <td>@if($muestraFisrt->agregar_categoria == 'SI') {{ $muestraFisrt->fancy_porcent }} @endif</td>
                                        <td>@if($muestraFisrt->agregar_categoria == 'SI') {{ $muestraFisrt->extra_fancy_porcent }} @endif</td>
                                        <td>@if($muestraFisrt->agregar_categoria == 'SI') {{ $muestraFisrt->premium_porcent }} @endif</td>
                                        <td>@if($muestraFisrt->agregar_categoria == 'SI') {{ $muestraFisrt->cripps_pink_porcent }} @endif</td>
                                        <td>@if($muestraFisrt->agregar_categoria == 'SI') {{ $muestraFisrt->pink_lady_porcent }} @endif</td>

                                        <!--Parametros de Madurez-->
                                        <td>@if($almidon > 0) {{ number_format($almidon, 1) }} @endif</td>
                                        <td>@if($PsiMinAvg > 0) {{ number_format($PsiMinAvg, 1) }} @endif</td>
                                        <td>@if($PsiMaxAvg > 0) {{ number_format($PsiMaxAvg, 1) }} @endif</td>
                                        <td>@if($BrixAvg > 0) {{ number_format($BrixAvg, 1) }} @endif</td>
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










<!--Input Hidden Grafic Categorias-->
@if ($muestraFisrt->choice_porcent > 0)
    <input type="hidden" id="Cat_ChoiceLabel"   value="CHOICE">
    <input type="hidden" id="Cat_ChoicePorcent" value="{{ $muestraFisrt->choice_porcent }}">
    @else
    <input type="hidden" id="Cat_ChoiceLabel"   value="null">
    <input type="hidden" id="Cat_ChoicePorcent" value="null">
@endif

@if ($muestraFisrt->fancy_porcent > 0)
    <input type="hidden" id="Cat_FancyLabel"   value="FANCY">
    <input type="hidden" id="Cat_FancyPorcent" value="{{ $muestraFisrt->fancy_porcent }}">
    @else
    <input type="hidden" id="Cat_FancyLabel"   value="null">
    <input type="hidden" id="Cat_FancyPorcent" value="null">
@endif

@if ($muestraFisrt->extra_fancy_porcent > 0)
    <input type="hidden" id="Cat_ExtraFancyLabel"   value="EXTRA FANCY">
    <input type="hidden" id="Cat_ExtraFancyPorcent" value="{{ $muestraFisrt->extra_fancy_porcent }}">
    @else
    <input type="hidden" id="Cat_ExtraFancyLabel"   value="null">
    <input type="hidden" id="Cat_ExtraFancyPorcent" value="null">
@endif

@if ($muestraFisrt->premium_porcent > 0)
    <input type="hidden" id="Cat_PremiumLabel"   value="PREMIUM">
    <input type="hidden" id="Cat_PremiumPorcent" value="{{ $muestraFisrt->premium_porcent }}">
    @else
    <input type="hidden" id="Cat_PremiumLabel"   value="null">
    <input type="hidden" id="Cat_PremiumPorcent" value="null">
@endif

@if ($muestraFisrt->cripps_pink_porcent > 0)
    <input type="hidden" id="Cat_CrippsPinkLabel"   value="CRIPPS PINK">
    <input type="hidden" id="Cat_CrippsPinkPorcent" value="{{ $muestraFisrt->cripps_pink_porcent }}">
    @else
    <input type="hidden" id="Cat_CrippsPinkLabel"   value="null">
    <input type="hidden" id="Cat_CrippsPinkPorcent" value="null">
@endif

@if ($muestraFisrt->pink_lady_porcent > 0)
    <input type="hidden" id="Cat_PinkLadyLabel"   value="PINK LADY">
    <input type="hidden" id="Cat_PinkLadyPorcent" value="{{ $muestraFisrt->pink_lady_porcent }}">
    @else
    <input type="hidden" id="Cat_PinkLadyLabel"   value="null">
    <input type="hidden" id="Cat_PinkLadyPorcent" value="null">
@endif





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





<!--Gráfica de Calibres-->
<script>

var ChoicePor           = Number(document.getElementById("Cat_ChoicePorcent").value);
var ChoiceLabel         = document.getElementById("Cat_ChoiceLabel").value;

var FancyPor            = Number(document.getElementById("Cat_FancyPorcent").value);
var FancyLabel          = document.getElementById("Cat_FancyLabel").value;

var ExtraFancyPor       = Number(document.getElementById("Cat_ExtraFancyPorcent").value);
var ExtraFancyLabel     = document.getElementById("Cat_ExtraFancyLabel").value;

var PremiumPor          = Number(document.getElementById("Cat_PremiumPorcent").value);
var PremiumLabel        = document.getElementById("Cat_PremiumLabel").value;

var CrippsPinkPor       = Number(document.getElementById("Cat_CrippsPinkPorcent").value);
var CrippsPinkLabel     = document.getElementById("Cat_CrippsPinkLabel").value;

var PinkLadyPor         = Number(document.getElementById("Cat_PinkLadyPorcent").value);
var PinkLadyLabel       = document.getElementById("Cat_PinkLadyLabel").value;




const colors = Highcharts.getOptions().colors.map((c, i) =>
        // Start out with a darkened base color (negative brighten), and end
        // up with a much brighter color
        Highcharts.color(Highcharts.getOptions().colors[0])
            .brighten((i - 3) / 7)
            .get()
    );


    // Build the chart
    Highcharts.chart('containerGraficCat', {
        chart: {
            plotBackgroundColor: null,
            plotBorderWidth: null,
            plotShadow: false,
            type: 'pie'
        },
        title: {
            text: '<span style="font-size:12px">Categorías registradas en muestra</span>',
        },
        tooltip: {
            pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
        },
        accessibility: {
            point: {
                valueSuffix: '%'
            }
        },
        plotOptions: {
            pie: {
                allowPointSelect: true,
                cursor: 'pointer',
                colors,
                borderRadius: 5,
                dataLabels: {
                    enabled: true,
                    format: '<span style="font-size: 1.2em"><b>{point.name}</b></span><br>' +
                            '<span style="font-size: 14px">{point.percentage:.1f} %</span>',
                    distance: -50,
                    filter: {
                        property: 'percentage',
                        operator: '>',
                        value: 4
                    }
                }
            }
        },
        series: [{
            name: '%',
            data: [
                { name: ChoiceLabel, y: ChoicePor, color: "#fcb447" },
                { name: FancyLabel,  y: FancyPor, color: "#e1ddbf" },
                { name: ExtraFancyLabel,  y: ExtraFancyPor, color: "#4c837a" },
                { name: PremiumLabel,  y: PremiumPor, color: "#04253a" },
                { name: CrippsPinkLabel,  y: CrippsPinkPor, color: "#647143" },
                { name: PinkLadyLabel,  y: PinkLadyPor, color: "#b66286" },
            ]
        }]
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

