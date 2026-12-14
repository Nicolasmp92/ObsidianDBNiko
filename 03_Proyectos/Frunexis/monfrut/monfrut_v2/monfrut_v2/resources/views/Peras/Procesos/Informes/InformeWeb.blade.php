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


    #graficaColores{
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
                        <h3 class="text-white fs-5">INFORME DE PROCESOS {{ Str::upper($procesos->especie) }}</h3>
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
                        <div><h4 class="text-uppercase fs-7">{{ $procesos->productor }}</h4></div>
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
                        <div><h4 class="text-uppercase fs-7">{{ $procesos->variedad }}</h4></div>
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
                        <div><h4 class="text-uppercase fs-7">{{ $procesos->exportadora }}</h4></div>
                        <div><h6 class="text-muted fs-8">EXPORTADOR</h6></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!--Nav Muestras-->
<section class="mx-2 mt-3">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                <ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-5 fw-bold mb-3">

                    @foreach ($embalajes as $emb)
                        <li class="nav-item">
                            @if (Request::url() == url('Peras/Procesos/InformeWeb', ['url' => $procesos->url, 'muestra' => $emb->numero ]) )
                                <a class="nav-link text-active-primary fs-7 ml-2 me-6 active"  href="{{ url('Peras/Procesos/InformeWeb', ['url' => $procesos->url, 'muestra' => $emb->numero ])  }}"> {{ Str::upper($emb->embalaje) }} | {{ Str::upper($emb->categoria) }} @if($emb->posee_plu == 'SI') | PLU: {{ $emb->numero_plu }}  @endif</a>
                                @else
                                <a class="nav-link text-active-primary fs-7 ml-2 me-6" href="{{ url('Peras/Procesos/InformeWeb', ['url' => $procesos->url, 'muestra' => $emb->numero ])  }}">{{ Str::upper($emb->embalaje) }} | {{ Str::upper($emb->categoria) }} @if($emb->posee_plu == 'SI') | PLU: {{ $emb->numero_plu }}  @endif</a>
                            @endif
                        </li>
                    @endforeach

                    @if ($muestrasCalibresCount > 0)
                        <li class="nav-item">
                            @if (Request::url() == route('peras.procesos.InformeCalibres', $procesos->id) )
                                <a class="nav-link text-active-primary fs-7 me-6 active"  href="{{ route('peras.procesos.InformeCalibres', $procesos->id)  }}">CALIBRES</a>
                                @else
                                <a class="nav-link text-active-primary fs-7 me-6" href="{{ route('peras.procesos.InformeCalibres', $procesos->id)  }}">CALIBRES</a>
                            @endif
                        </li>
                    @endif

                    <li class="nav-item">
                        @if (Request::url() == route('peras.procesos.informeDescarte', $procesos->id) )
                            <a class="nav-link text-active-primary fs-7 me-6 active"  href="{{ route('peras.procesos.informeDescarte', $procesos->id)  }}">DESCARTE</a>
                            @else
                            <a class="nav-link text-active-primary fs-7 me-6" href="{{ route('peras.procesos.informeDescarte', $procesos->id)  }}">DESCARTE</a>
                        @endif
                    </li>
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

                <div style="padding-top: 2px; padding-bottom: 2px;" class="card no-border shadow">
                    <div class="card-body">

                        <div class="row">

                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">

                                <div class="text-center"><h3 class="fs-7 text-muted"><b>NOTA INSPECCION</b></h3></div>

                                <!--Nota segregación-->
                                <div class="d-flex justify-content-center mt-5">

                                    <!--Calidad-->
                                    <div class="fw-bold text-center">
                                        <div><h3 class="fs-8">CALIDAD</h3></div>

                                        @if ($embalajeSelect->nota_calidad == 'A')
                                            <div style="font-size: 45px; color: #007000">{{ $embalajeSelect->nota_calidad }}</div>
                                        @elseif($embalajeSelect->nota_calidad == 'B')
                                            <div style="font-size: 45px; color: #f6d547">{{ $embalajeSelect->nota_calidad }}</div>
                                        @elseif($embalajeSelect->nota_calidad == 'C')
                                            <div style="font-size: 45px; color: #de5c1c">{{ $embalajeSelect->nota_calidad }}</div>
                                        @elseif($embalajeSelect->nota_calidad == '')
                                            <div style="font-size: 45px; color: #007000">A</div>
                                        @endif
                                    </div>

                                    <!--Condición-->
                                    <div class="fw-bold text-center ml-5">
                                        <div><h3 class="fs-8">CONDICION</h3></div>

                                        @if ($embalajeSelect->nota_condicion == '1')
                                            <div style="font-size: 45px; color: #007000">{{ $embalajeSelect->nota_condicion }}</div>
                                        @elseif($embalajeSelect->nota_condicion == '2')
                                            <div style="font-size: 45px; color: #f6d547">{{ $embalajeSelect->nota_condicion }}</div>
                                        @elseif($embalajeSelect->nota_condicion == '3')
                                            <div style="font-size: 45px; color: #de5c1c">{{ $embalajeSelect->nota_condicion }}</div>
                                        @elseif($embalajeSelect->nota_condicion == '')
                                            <div style="font-size: 45px; color: #007000">1</div>
                                        @endif
                                    </div>
                                </div>

                                <div class="text-center">
                                    @if ($embalajeSelect->nota_calidad != 'A' && $embalajeSelect->nota_calidad != NULL)
                                        <div class="mt-3">
                                            <div><h3 class="fs-8">{{ $embalajeSelect->causa_calidad }}</h3></div>
                                            <div><h3 class="fs-9 text-muted">CAUSA CALIDAD</h3></div>
                                        </div>
                                    @endif

                                    @if ($embalajeSelect->nota_condicion != '1' && $embalajeSelect->nota_condicion != NULL)
                                        <div class="mt-5">
                                            <div><h3 class="fs-8">{{ $embalajeSelect->causa_condicion }}</h3></div>
                                            <div><h3 class="fs-9 text-muted">CAUSA CONDICION</h3></div>
                                        </div>
                                    @endif
                                </div>
                                <br>

                                <div class="text-center border border-dashed border-primary py-4 rounded mt-2">
                                    <div><h3 class="fs-7">EMBALAJE</h3></div>
                                    <div class="mt-5"><h3 class="fs-7">{{ $embalajeSelect->embalaje }} | {{ $embalajeSelect->categoria }} @if($embalajeSelect->posee_plu == 'SI')| PLU: {{ $embalajeSelect->numero_plu }}  @endif</h3></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">

                                <!--° BRIX-->
                               <section class="mx-5">
                                    <div class="d-flex align-items-center">
                                        <div><img src="{{ asset('img/svg/brix.png') }}"  width="30px" alt=""></div>
                                        <div class="mt-3 ml-2"><h3 class="fs-7">SOLIDOS SOLUBLES (° BRIX)</h3></div>
                                    </div>
                                    <br>
                                    <div style="padding-left: 40px" class="d-flex">
                                        <div><h3 class="fs-7">MIN:</h3></div>
                                        <div style="padding-left: 20px"><h3 class="fs-7">@if($BrixAvgMin > 0) {{ number_format($BrixAvgMin, 1) }} @endif</h3></div>
                                    </div>
                                    <div style="padding-left: 40px" class="d-flex">
                                        <div><h3 class="fs-7">MAX:</h3></div>
                                        <div style="padding-left: 15px"><h3 class="fs-7">@if($BrixAvgMax > 0) {{ number_format($BrixAvgMax, 1) }} @endif</h3></div>
                                    </div>
                                    <div style="padding-left: 40px" class="d-flex">
                                        <div><h3 class="fs-7">AVG:</h3></div>
                                        <div style="padding-left: 18px"><h3 class="fs-7">@if($BrixAvg > 0) {{ number_format($BrixAvg, 1) }} @endif</h3></div>
                                    </div>
                               </section>

                                <!--FIRMEZAS-->
                                <section class="mx-5 mt-2">
                                    <div class="d-flex align-items-center">
                                        <div><img src="{{ asset('img/svg/presiones.png') }}"  width="26px" alt=""></div>
                                        <div class="mt-3 ml-2"><h3 class="fs-7">FIRMEZAS (PSI)</h3></div>
                                    </div>

                                    <div style="padding-left: 40px" class="d-flex mt-2">
                                        <div><h3 class="fs-7">MIN:</h3></div>
                                        <div style="padding-left: 20px"><h3 class="fs-7">@if($PSIMin > 0) {{ number_format($PSIMin, 1) }} @endif</h3></div>
                                    </div>
                                    <div style="padding-left: 40px" class="d-flex">
                                        <div><h3 class="fs-7">MAX:</h3></div>
                                        <div style="padding-left: 15px"><h3 class="fs-7">@if($PSIMax > 0) {{ number_format($PSIMax, 1) }} @endif</h3></div>
                                    </div>
                                    <div style="padding-left: 40px" class="d-flex">
                                        <div><h3 class="fs-7">AVG:</h3></div>
                                        <div style="padding-left: 18px"><h3 class="fs-7">@if($PSIAvg > 0) {{ number_format($PSIAvg, 1) }} @endif</h3></div>
                                    </div>
                                </section>

                                <!--INFO-->
                                <section class="mx-5 mt-2">
                                    <div class="d-flex align-items-center">
                                        <div><img src="{{ asset('img/svg/info.png') }}"  width="30px" alt=""></div>
                                        <div class="mt-3 ml-3"><h3 class="fs-7">INFORMACION EXTRA (%)</h3></div>
                                    </div>

                                    <div style="padding-left: 40px" class="d-flex mt-2">
                                        <div><h3 class="fs-8">PUDRICION: {{ number_format($Pudriciones, 1) }} %</h3></div>
                                        <div><h3 class="fs-7"></h3></div>
                                    </div>
                                    <div style="padding-left: 40px" class="d-flex">
                                        <div><h3 class="fs-8">SIN PLU: @if($embalajeSelect->posee_plu) {{ number_format($SinPLu, 1) }} % @else N/A @endif</h3></div>
                                        <div><h3 class="fs-7"></h3></div>
                                    </div>
                                    <div style="padding-left: 40px" class="d-flex">
                                        <div><h3 class="fs-8">CON PLU: @if($embalajeSelect->posee_plu) {{ number_format($ConPLu, 1) }} % @else N/A @endif</h3></div>
                                        <div><h3 class="fs-7"></h3></div>
                                    </div>
                               </section>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-12 col-md-12 col-lg-12 col-xl-6 mb-3">
                <div style="padding-top: 0px; padding-bottom: 0px;" class="card no-border shadow">
                    <div class="card-body">

                        <div class="row pt-7 pb-3">
                            <!--Información General-->
                            <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">N° PROCESO</h5></div>
                                    <div><h5 class="fs-8">{{ $procesos->proceso }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-5"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">CODIGO</h5></div>
                                    <div><h5 class="fs-8">{{ $procesos->codigo }}{{ $procesos->id }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-5"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">PRODUCTOR</h5></div>
                                    <div><h5 class="fs-8">{{ Str::limit($procesos->productor, 35) }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-5"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">CSG</h5></div>
                                    <div><h5 class="fs-8">{{ $procesos->csg }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-5"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">CAMPO</h5></div>
                                    <div><h5 class="fs-8">{{ $procesos->campo }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-5"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">EXPORTADOR</h5></div>
                                    <div><h5 class="fs-8">{{ $procesos->Exportadora->nombre }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-5"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">EMBALAJE</h5></div>
                                    <div><h5 class="fs-8">{{ $embalajeSelect->embalaje }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-5"></div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">TEMPORADA</h5></div>
                                    <div><h5 class="fs-8">{{ $procesos->temporada }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-5"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">ESPECIE</h5></div>
                                    <div><h5 class="fs-8">{{ $procesos->Especie->nombre }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-5"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">VARIEDAD</h5></div>
                                    <div><h5 class="fs-8">{{ $procesos->Variedad->nombre }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-5"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">FECHA PROCESO</h5></div>
                                    <div><h5 class="fs-8">{{ $procesos->fecha_proceso->format('d-m-Y') }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-5"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">PLANTA</h5></div>
                                    <div><h5 class="fs-8">{{ $procesos->planta }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-5"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">INSPECTOR</h5></div>
                                    <div><h5 class="fs-8">{{ $procesos->inspector }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-5"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">TURNO</h5></div>
                                    <div><h5 class="fs-8">{{ $procesos->turno }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-4"></div>

                                  <!--Descargar PDF-->
                                  <section class="d-flex justify-content-end pt-5">
                                    <a href="{{ url('Peras/Procesos/PDFInforme', ['url' => $procesos->url, 'muestra' => $embalajeSelect->numero ]) }}" target="_blank">
                                        <button class="btn btn-outline btn-outline-dashed btn-outline-danger btn-active-light-danger btn-sm">
                                            Descargar
                                            <img src="{{ asset('img/svg/pdf.png') }}" width="15px" alt="">
                                        </button>
                                    </a>
                                </section>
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
            <div class="col-12 col-md-12 col-lg-12 col-xl-6">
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
             <div class="col-12 col-md-12 col-lg-12 col-xl-6">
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


<!--OBSERVACIONES-->
<section class="mt-10">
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
                        <h5 class="fs-7 ml-2">OBSERVACIONES Y DEFECTOS</h5>
                    </div>
                    <div style="background-color: #293249; height:4px" class="separator my-1"></div>
                </div>
            </div>
        </div>

        <div class="card no-border shadow mt-3">
            <div class="card-body">
                <div class="row">

                    <!--Observaciones-->
                    <div class="col-12 col-md-6 col-lg-4 col-xl-4 mb-3">
                        <div class="row">
                            <!--Observaciones-->
                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                <div>
                                    @if ($procesos->observaciones != "")
                                        <h3 class="fs-7">{!! $procesos->observaciones !!}</h3>
                                    @endif

                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                @foreach ($CalidadDefectos as $defect=>$porcent)
                                    @if ($porcent == 0.0)
                                    @else
                                    <h3 class="fs-8">{{ Str::upper($defect) }}: {{ number_format($porcent, 2) }} %</h3>
                                    @endif
                                @endforeach

                                @foreach ($CondicionDefectos as $defect=>$porcent)
                                    @if ($porcent == 0.0)
                                    @else
                                    <h3 class="fs-8">{{ Str::upper($defect) }}: {{ number_format($porcent, 2) }} %</h3>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!--Calificaciones-->
                    <div class="col-12 col-md-6 col-lg-8 col-xl-8 mb-3">
                        <div class="row">

                        <!--Calidad-->
                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">

                            <div class="d-flex">
                                <span class="svg-icon svg-icon-5 svg-icon-success">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path opacity="0.5" d="M9.63433 11.4343L5.45001 7.25C5.0358 6.83579 5.0358 6.16421 5.45001 5.75C5.86423 5.33579 6.5358 5.33579 6.95001 5.75L12.4929 11.2929C12.8834 11.6834 12.8834 12.3166 12.4929 12.7071L6.95001 18.25C6.5358 18.6642 5.86423 18.6642 5.45001 18.25C5.0358 17.8358 5.0358 17.1642 5.45001 16.75L9.63433 12.5657C9.94675 12.2533 9.94675 11.7467 9.63433 11.4343Z" fill="currentColor"/>
                                    <path d="M15.6343 11.4343L11.45 7.25C11.0358 6.83579 11.0358 6.16421 11.45 5.75C11.8642 5.33579 12.5358 5.33579 12.95 5.75L18.4929 11.2929C18.8834 11.6834 18.8834 12.3166 18.4929 12.7071L12.95 18.25C12.5358 18.6642 11.8642 18.6642 11.45 18.25C11.0358 17.8358 11.0358 17.1642 11.45 16.75L15.6343 12.5657C15.9467 12.2533 15.9467 11.7467 15.6343 11.4343Z" fill="currentColor"/>
                                    </svg>
                                </span>
                                <h5 class="fs-8 ml-2">CALIFICACION | CALIDAD</h5>
                           </div>
                           <div style="width: 90%" class="separator separator-dotted border-secondary mb-5"></div>

                           <!--A-->
                           <div style="width: 90%; margin:auto" class="row mb-5 mt-3">
                               <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-between">
                                   <div><h5 style="color: #007000" class="fs-6">A</h5></div>
                                   <div><h5 class="fs-6">{{ number_format($PorACalidad, 1) }}%</h5></div>
                               </div>
                               <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex">
                                   <div style="height: 10px" class="w-100 bg-white bg-light-secondary">
                                       <div style="height: 10px; width:{{ number_format($PorACalidad, 1) }}%; background-color:#007000" class="progress" role="progressbar"  aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                   </div>
                               </div>
                           </div>

                            <!--B-->
                            <div style="width: 90%; margin:auto" class="row mb-5 mt-3">
                               <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-between">
                                   <div><h5 style="color: #f6d547" class="fs-6">B</h5></div>
                                   <div><h5 class="fs-6">{{ number_format($PorBCalidad, 1) }}%</h5></div>
                               </div>
                               <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex">
                                   <div style="height: 10px" class="w-100 bg-white bg-light-secondary">
                                       <div style="height: 10px; width:{{ number_format($PorBCalidad, 1) }}%; background-color:#f6d547" class="progress" role="progressbar"  aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                   </div>
                               </div>
                           </div>

                            <!--C-->
                            <div style="width: 90%; margin:auto" class="row mb-5 mt-3">
                               <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-between">
                                   <div><h5 style="color: #de5c1c" class="fs-6">C</h5></div>
                                   <div><h5 class="fs-6">{{ number_format($PorCCalidad, 1) }}%</h5></div>
                               </div>
                               <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex">
                                   <div style="height: 10px" class="w-100 bg-white bg-light-secondary">
                                       <div style="height: 10px; width:{{ number_format($PorCCalidad, 1) }}%; background-color:#de5c1c" class="progress" role="progressbar"  aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                   </div>
                               </div>
                           </div>
                       </div>


                        <!--Condición-->
                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">

                            <div class="d-flex">
                                <span class="svg-icon svg-icon-5 svg-icon-success">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path opacity="0.5" d="M9.63433 11.4343L5.45001 7.25C5.0358 6.83579 5.0358 6.16421 5.45001 5.75C5.86423 5.33579 6.5358 5.33579 6.95001 5.75L12.4929 11.2929C12.8834 11.6834 12.8834 12.3166 12.4929 12.7071L6.95001 18.25C6.5358 18.6642 5.86423 18.6642 5.45001 18.25C5.0358 17.8358 5.0358 17.1642 5.45001 16.75L9.63433 12.5657C9.94675 12.2533 9.94675 11.7467 9.63433 11.4343Z" fill="currentColor"/>
                                    <path d="M15.6343 11.4343L11.45 7.25C11.0358 6.83579 11.0358 6.16421 11.45 5.75C11.8642 5.33579 12.5358 5.33579 12.95 5.75L18.4929 11.2929C18.8834 11.6834 18.8834 12.3166 18.4929 12.7071L12.95 18.25C12.5358 18.6642 11.8642 18.6642 11.45 18.25C11.0358 17.8358 11.0358 17.1642 11.45 16.75L15.6343 12.5657C15.9467 12.2533 15.9467 11.7467 15.6343 11.4343Z" fill="currentColor"/>
                                    </svg>
                                </span>
                                <h5 class="fs-8 ml-2">CALIFICACION | CONDICION</h5>
                            </div>
                            <div style="width: 90%" class="separator separator-dotted border-secondary mb-5"></div>

                            <!--1-->
                            <div style="width: 90%; margin:auto" class="row mb-5 mt-3">
                               <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-between">
                                   <div><h5 style="color: #007000" class="fs-6">1</h5></div>
                                   <div><h5 class="fs-6">{{ number_format($PorUnoCondicion, 1) }}%</h5></div>
                               </div>
                               <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex">
                                   <div style="height: 10px" class="w-100 bg-white bg-light-secondary">
                                       <div style="height: 10px; width:{{ number_format($PorUnoCondicion, 1) }}%; background-color:#007000" class="progress" role="progressbar"  aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                   </div>
                               </div>
                           </div>

                            <!--2-->
                            <div style="width: 90%; margin:auto" class="row mb-5 mt-3">
                               <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-between">
                                   <div><h5 style="color: #f6d547" class="fs-6">2</h5></div>
                                   <div><h5 class="fs-6">{{ number_format($PorDosCondicion, 1) }}%</h5></div>
                               </div>
                               <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex">
                                   <div style="height: 10px" class="w-100 bg-white bg-light-secondary">
                                       <div style="height: 10px; width:{{ number_format($PorDosCondicion, 1) }}%; background-color:#f6d547" class="progress" role="progressbar"  aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                   </div>
                               </div>
                           </div>

                            <!--3-->
                            <div style="width: 90%; margin:auto" class="row mb-5 mt-3">
                               <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-between">
                                   <div><h5 style="color: #de5c1c" class="fs-6">3</h5></div>
                                   <div><h5 class="fs-6">{{ number_format($PorTresCondicion, 1) }}%</h5></div>
                               </div>
                               <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex">
                                   <div style="height: 10px" class="w-100 bg-white bg-light-secondary">
                                       <div style="height: 10px; width:{{ number_format($PorTresCondicion, 1) }}%; background-color:#de5c1c" class="progress" role="progressbar"  aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                   </div>
                               </div>
                           </div>
                          </div>
                       </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>


 <!--Pesos Envases-->
 @if ($pesosEnvasesCount > 0)
    <section class="mt-3">
        <div class="card no-border shadow">
            <div class="card-body">
                <div class="row">
                    <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-4">
                        <div class="d-flex">
                            <span class="svg-icon svg-icon-4 svg-icon-success">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                </svg>
                            </span>
                            <h5 class="ml-3 fs-7">PESOS ENVASES</h5>
                        </div>
                        <div style="width: 80%" class="separator separator-dotted border-secondary"></div>
                        <br>
                    </div>

                    <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-4 px-3">
                        <div class="d-flex align-items-center flex-column w-100">
                            <div class="d-flex justify-content-between w-100 mt-auto mb-2">
                                <span class="fw-bolder fs-8 text-dark"><span>% ACEPTADO</span></span>
                                <span class="fw-bold fs-7">{{ number_format($porcentPesosEnv, 1) }}%</span>
                            </div>
                            <div class="h-10px mx-3 w-100 border light-border-secondary rounded">
                                <div class="rounded h-10px progress" role="progressbar" style="width: {{ number_format($porcentPesosEnv, 1) }}%; background-color:#007000" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <br>

                <div class="table-responsive">
                    <table id="Generic-5"  class="table table-row-bordered text-center table-hover border  nowrap compact  gy-1 mb-5">
                        <thead  class="azul-tabla text-white">
                            <tr  class="fw-bold fs-7 text-center">
                                <th class="border text-center px-2"></th>
                                <th class="border text-center px-2">Hora</th>
                                <th class="border text-center px-2">Embalaje</th>
                                <th class="border text-center px-2">T. Envase</th>
                                <th class="border text-center px-2">% Aceptado</th>
                                <th class="border text-center px-2">Peso MÍN</th>
                                <th class="border text-center px-2">Peso 1</th>
                                <th class="border text-center px-2">Peso 2</th>
                                <th class="border text-center px-2">Peso 3</th>
                                <th class="border text-center px-2">Peso 4</th>
                                <th class="border text-center px-2">Peso 5</th>
                                <th class="border text-center px-2">Peso 6</th>
                                <th class="border text-center px-2">Peso 7</th>
                                <th class="border text-center px-2">Peso 8</th>
                                <th class="border text-center px-2">Peso 9</th>
                                <th class="border text-center px-2">Peso 10</th>
                                <th class="border text-center px-2">Observaciones</th>
                            </tr>
                        </thead>
                        <tbody class="fs-7 text-center">
                            @foreach ($pesosEnvases as $item)
                                <tr>
                                    <!--Info General-->
                                    <td><span style="display: none">{{ $item->id }}</span></td>
                                    <td>{{ $item->hora }}</td>
                                    <td>{{ $item->embalaje }}</td>
                                    <td>{{ $item->tipo_envase }}</td>
                                    <td><b>{{ $item->aceptado_porcent }}</b></td>
                                    <td>{{ $item->peso_min }}</td>
                                    <td>@if($item->peso_1  > 0) @if($item->peso_min > $item->peso_1 ) <span class="text-danger"><b>{{ number_format($item->peso_1) }}</b></span> @else {{ number_format($item->peso_1) }} @endif @endif </td>
                                    <td>@if($item->peso_2  > 0) @if($item->peso_min > $item->peso_2 ) <span class="text-danger"><b>{{ number_format($item->peso_2) }}</b></span> @else {{ number_format($item->peso_2) }} @endif @endif </td>
                                    <td>@if($item->peso_3  > 0) @if($item->peso_min > $item->peso_3 ) <span class="text-danger"><b>{{ number_format($item->peso_3) }}</b></span> @else {{ number_format($item->peso_3) }} @endif @endif </td>
                                    <td>@if($item->peso_4  > 0) @if($item->peso_min > $item->peso_4 ) <span class="text-danger"><b>{{ number_format($item->peso_4) }}</b></span> @else {{ number_format($item->peso_4) }} @endif @endif </td>
                                    <td>@if($item->peso_5  > 0) @if($item->peso_min > $item->peso_5 ) <span class="text-danger"><b>{{ number_format($item->peso_5) }}</b></span> @else {{ number_format($item->peso_5) }} @endif @endif </td>
                                    <td>@if($item->peso_6  > 0) @if($item->peso_min > $item->peso_6 ) <span class="text-danger"><b>{{ number_format($item->peso_6) }}</b></span> @else {{ number_format($item->peso_6) }} @endif @endif </td>
                                    <td>@if($item->peso_7  > 0) @if($item->peso_min > $item->peso_7 ) <span class="text-danger"><b>{{ number_format($item->peso_7) }}</b></span> @else {{ number_format($item->peso_7) }} @endif @endif </td>
                                    <td>@if($item->peso_8  > 0) @if($item->peso_min > $item->peso_8 ) <span class="text-danger"><b>{{ number_format($item->peso_8) }}</b></span> @else {{ number_format($item->peso_8) }} @endif @endif </td>
                                    <td>@if($item->peso_9  > 0) @if($item->peso_min > $item->peso_9 ) <span class="text-danger"><b>{{ number_format($item->peso_9) }}</b></span> @else {{ number_format($item->peso_9) }} @endif @endif </td>
                                    <td>@if($item->peso_10 > 0) @if($item->peso_min > $item->peso_10) <span class="text-danger"><b>{{ number_format($item->peso_10) }}</b></span> @else {{ number_format($item->peso_10) }} @endif @endif </td>
                                    <td>{{ $item->observaciones }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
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
                        <span style="color: #293249" class="svg-icon svg-icon-3">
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
                        <div class="scroll-table">
                            <table id="muestrasInformes" class="table table-row-bordered table-responsive text-center table-hover nowrap compact  gy-2 mb-5">
                                <thead class="azul-tabla text-white">
                                    <tr  class="fw-bold fs-7 text-center">

                                        <td class="text-center border px-2">N° Proceso</td>
                                        <td class="text-center border px-2">Calidad</td>
                                        <td class="text-center border px-2">Condición</td>
                                        <td class="text-center border px-2">Código</td>
                                        <td class="text-center border px-2">Exportadora</td>
                                        <td class="text-center border px-2">Productor</td>
                                        <td class="text-center border px-2">Temporada</td>
                                        <td class="text-center border px-2">Especie</td>
                                        <td class="text-center border px-2">Variedad</td>
                                        <td class="text-center border px-2">Fecha Proceso</td>
                                        <td class="text-center border px-2">Planta</td>

                                        <th class="text-center border px-2">Lote</th>
                                        <th class="text-center border px-2">Hora</th>
                                        <th class="text-center border px-2">Calibre</th>
                                        <th class="text-center border px-2">N° Frutos</th>
                                        <th class="text-center border px-2">Nota Apert.</th>
                                        <th class="text-center border px-2">Nota Emb.</th>
                                        <th class="text-center border px-2">Embalaje</th>
                                        <th class="text-center border px-2">Etiqueta</th>
                                        <th class="text-center border px-2">Categoría</th>
                                        <th class="text-center border px-2">T°</th>
                                        <th class="text-center border px-2">Peso (Grs)</th>
                                        <th class="text-center border px-2">Peso (KG)</th>
                                        <th class="text-center border px-2">N° Salida</th>
                                        <th class="text-center border px-2">N° PLU</th>

                                         <!--Calidad-->
                                         <th class="text-center border px-2">Sin PLU (%)</th>
                                         <th class="text-center border px-2">Con PLU (%)</th>

                                         <th class="text-center border px-2">Bajo Calibre (%)</th>
                                         <th class="text-center border px-2">Sobre Calibre (%)</th>
                                         <th class="text-center border px-2">Fondo Amarillo (%)</th>
                                         <th class="text-center border px-2">Falta Cubrimiento (%)</th>
                                         <th class="text-center border px-2">Manchas (%)</th>
                                         <th class="text-center border px-2">Roce (%)</th>
                                         <th class="text-center border px-2">Russet (%)</th>
                                         <th class="text-center border px-2">Coloración Severa (%)</th>
                                         <th class="text-center border px-2">Descalibre (%)</th>
                                         <th class="text-center border px-2">Golpe de Sol (%)</th>
                                         <th class="text-center border px-2">Ramaleo (%)</th>
                                         <th class="text-center border px-2">Deformes (%)</th>
                                         <th class="text-center border px-2">H. Cicatrizada (%)</th>
                                         <th class="text-center border px-2">Litiasis (%)</th>
                                         <th class="text-center border px-2">Cuello Curvo Severo (%)</th>
                                         <th class="text-center border px-2">Daño Heladas (%)</th>
                                         <th class="text-center border px-2">Daño Granizo (%)</th>
                                         <th class="text-center border px-2">Pedúnculo Cortado (%)</th>
                                         <th class="text-center border px-2">Sin Pedúnculo (%)</th>
                                         <th class="text-center border px-2">Presc. Insectos (%)</th>
                                         <th class="text-center border px-2">Venturia (%)</th>
                                         <th class="text-center border px-2">Cruce Categoría (%)</th>
                                         <th class="text-center border px-2">Otros Calidad (%)</th>
                                         <th class="text-center border px-2">Sum. Calidad (%)</th>
                                         <th class="text-center border px-2">Nota Calidad (%)</th>

                                         <!--Condición-->
                                         <th class="text-center border px-2">Chanchito Blanco (%)</th>
                                         <th class="text-center border px-2">Daño Polillas (%)</th>
                                         <th class="text-center border px-2">Desgarro Peduncular (%)</th>
                                         <th class="text-center border px-2">Deshidratación (%)</th>
                                         <th class="text-center border px-2">Escamas (%)</th>
                                         <th class="text-center border px-2">Grieta Crecimiento (%)</th>
                                         <th class="text-center border px-2">Herida Peduncular (%)</th>
                                         <th class="text-center border px-2">Heridas Abiertas (%)</th>
                                         <th class="text-center border px-2">Machucones (%)</th>
                                         <th class="text-center border px-2">Partiduras (%)</th>
                                         <th class="text-center border px-2">Pudriciones (%)</th>
                                         <th class="text-center border px-2">Quemado de Sol (%)</th>
                                         <th class="text-center border px-2">Residuos Químicos (%)</th>
                                         <th class="text-center border px-2">Sobremadurez (%)</th>
                                         <th class="text-center border px-2">Frutos Blandos (%)</th>
                                         <th class="text-center border px-2">Sobremadurez Interna (%)</th>
                                         <th class="text-center border px-2">Daño Mecánico (%)</th>
                                         <th class="text-center border px-2">Daño Químico (%)</th>
                                         <th class="text-center border px-2">Otros Condición (%)</th>
                                         <th class="text-center border px-2">Sum. Condición (%)</th>
                                         <th class="text-center border px-2">Nota Condición (%)</th>


                                         <!--Índices-->
                                         <td class="text-center border px-2">BRIX (%)</td>
                                         <td class="text-center border px-2">PSI MÍN</td>
                                         <td class="text-center border px-2">PSI MÁX</td>
                                         <th class="text-center border px-2">Observaciones</th>
                                    </tr>
                                </thead>
                                <tbody class="fs-7 text-center gy-4">
                                    @foreach ($muestras as $item)
                                        <tr>

                                            <td>{{ $item->proceso }}</td>

                                           <!--Nota Calidad y Condición-->
                                            <td>
                                                @if ($item->nota_calidad == 'A')
                                                    <span style="background-color: #007000" class="badge badge-circle text-white badge-sm">{{ $item->nota_calidad }}</span>
                                                    @elseif ($item->nota_calidad == 'B')
                                                    <span style="background-color: #f6d547" class="badge badge-circle text-dark badge-sm">{{ $item->nota_calidad }}</span>
                                                    @elseif ($item->nota_calidad == 'C')
                                                    <span style="background-color: #de5c1c" class="badge badge-circle text-white badge-sm">{{ $item->nota_calidad }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($item->nota_condicion == '1')
                                                    <span style="background-color: #007000" class="badge badge-circle text-white badge-sm">{{ $item->nota_condicion }}</span>
                                                    @elseif ($item->nota_condicion == '2')
                                                    <span style="background-color: #f6d547" class="badge badge-circle text-dark badge-sm">{{ $item->nota_condicion }}</span>
                                                    @elseif ($item->nota_condicion == '3')
                                                    <span style="background-color: #de5c1c" class="badge badge-circle text-white badge-sm">{{ $item->nota_condicion }}</span>
                                                @endif
                                            </td>

                                            <td>{{ $item->codigo }}</td>
                                            <td>{{ $item->exportadora }}</td>
                                            <td>{{ $item->productor }}</td>
                                            <td>{{ $item->temporada }}</td>
                                            <td>{{ $item->especie }}</td>
                                            <td>{{ $item->variedad }}</td>
                                            <td>{{ $item->fecha_proceso->format('d-m-Y') }}</td>
                                            <td>{{ $item->planta }}</td>

                                            <td>{{ $item->lote }}</td>
                                            <td>{{ $item->hora }}</td>
                                            <td>{{ $item->calibre }}</td>
                                            <td>{{ $item->numero_frutos }}</td>
                                            <td>{{ $item->nota_apertura }}</td>
                                            <td>{{ $item->nota_embalaje }}</td>
                                            <td>{{ $item->embalaje }}</td>
                                            <td>{{ $item->etiqueta }}</td>
                                            <td>{{ $item->categoria }}</td>
                                            <td>{{ $item->temperatura }}</td>
                                            <td>{{ $item->peso_neto }}</td>
                                            <td>@if($item->peso_neto != "") {{ number_format($item->peso_neto/1000, 2) }} @endif</td>
                                            <td>{{ $item->numero_salida }}</td>
                                            <td>{{ $item->Embalaje->numero_plu }}</td>

                                           <!--Calidad-->
                                           <td>@if($embalajeSelect->posee_plu == 'SI' || $item->sin_plu_porcent != NULL) {{ $item->sin_plu_porcent }} @else N/A @endif</td>
                                           <td>@if($embalajeSelect->posee_plu == 'SI' || $item->con_plu_porcent != NULL) {{ $item->con_plu_porcent }} @else N/A @endif</td>

                                           <td>{{ $item->bajo_calibre_porcent }}</td>
                                           <td>{{ $item->sobre_calibre_porcent }}</td>
                                           <td>{{ $item->fondo_amarillo_porcent }}</td>
                                           <td>{{ $item->falta_cubrimiento_porcent }}</td>
                                           <td>{{ $item->manchas_porcent }}</td>
                                           <td>{{ $item->roce_porcent }}</td>
                                           <td>{{ $item->russet_porcent }}</td>
                                           <td>{{ $item->coloracion_severa_porcent }}</td>
                                           <td>{{ $item->descalibre_porcent }}</td>
                                           <td>{{ $item->golpe_sol_porcent }}</td>
                                           <td>{{ $item->ramaleo_porcent }}</td>
                                           <td>{{ $item->deformes_porcent }}</td>
                                           <td>{{ $item->herida_cicatrizada_porcent }}</td>
                                           <td>{{ $item->litiasis_porcent }}</td>
                                           <td>{{ $item->cuello_curvo_severo_porcent }}</td>
                                           <td>{{ $item->dano_heladas_porcent }}</td>
                                           <td>{{ $item->dano_granizo_porcent }}</td>
                                           <td>{{ $item->pedunculo_cortado_porcent }}</td>
                                           <td>{{ $item->sin_pedunculo_porcent }}</td>
                                           <td>{{ $item->presencia_insecto_porcent }}</td>
                                           <td>{{ $item->venturia_porcent }}</td>
                                           <td>{{ $item->cruce_categoria_porcent }}</td>
                                           <td>{{ $item->otros_calidad_porcent }}</td>
                                           <td>{{ $item->sum_calidad_porcent }}</td>

                                           <!--Nota Calidad-->
                                           <td>
                                               @if ($item->nota_calidad == 'A')
                                                   <span style="background-color: #007000" class="badge badge-circle text-white badge-sm">{{ $item->nota_calidad }}</span>
                                                   @elseif ($item->nota_calidad == 'B')
                                                   <span style="background-color: #f6d547" class="badge badge-circle text-dark badge-sm">{{ $item->nota_calidad }}</span>
                                                   @elseif ($item->nota_calidad == 'C')
                                                   <span style="background-color: #de5c1c" class="badge badge-circle text-white badge-sm">{{ $item->nota_calidad }}</span>
                                               @endif
                                           </td>

                                           <!--Condición-->
                                           <td>{{ $item->chanchito_blanco_porcent }}</td>
                                           <td>{{ $item->dano_polilla_porcent }}</td>
                                           <td>{{ $item->desgarro_peduncular_porcent }}</td>
                                           <td>{{ $item->deshidratacion_porcent }}</td>
                                           <td>{{ $item->escamas_porcent }}</td>
                                           <td>{{ $item->grieta_crecimiento_porcent }}</td>
                                           <td>{{ $item->herida_peduncular_porcent }}</td>
                                           <td>{{ $item->heridas_porcent }}</td>
                                           <td>{{ $item->machucones_porcent }}</td>
                                           <td>{{ $item->partiduras_porcent }}</td>
                                           <td>{{ $item->pudriciones_porcent }}</td>
                                           <td>{{ $item->quemado_sol_porcent }}</td>
                                           <td>{{ $item->residuos_quimicos_porcent }}</td>
                                           <td>{{ $item->sobremadurez_porcent }}</td>
                                           <td>{{ $item->frutos_blandos_porcent }}</td>
                                           <td>{{ $item->sobremadurez_interno_porcent }}</td>
                                           <td>{{ $item->dano_mecanico_porcent }}</td>
                                           <td>{{ $item->dano_quimico_porcent }}</td>
                                           <td>{{ $item->otros_condicion_porcent }}</td>
                                           <td>{{ $item->sum_condicion_porcent }}</td>

                                           <!--Nota Condición-->
                                           <td>
                                               @if ($item->nota_condicion == '1')
                                                   <span style="background-color: #007000" class="badge badge-circle text-white badge-sm">{{ $item->nota_condicion }}</span>
                                                   @elseif ($item->nota_condicion == '2')
                                                   <span style="background-color: #f6d547" class="badge badge-circle text-dark badge-sm">{{ $item->nota_condicion }}</span>
                                                   @elseif ($item->nota_condicion == '3')
                                                   <span style="background-color: #de5c1c" class="badge badge-circle text-white badge-sm">{{ $item->nota_condicion }}</span>
                                               @endif
                                           </td>

                                           <!--Índices-->
                                           <td>{{ $item->brix }}</td>
                                           <td>{{ $item->psi_min }}</td>
                                           <td>{{ $item->psi_max }}</td>

                                           <td>{{ $item->observaciones }}</td>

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
<br>






@endsection

@section('js')


<script>
    AOS.init();
</script>

<script>
    $(function(){
     $('.circlechart').circlechart();
    });

</script>



















@endsection

