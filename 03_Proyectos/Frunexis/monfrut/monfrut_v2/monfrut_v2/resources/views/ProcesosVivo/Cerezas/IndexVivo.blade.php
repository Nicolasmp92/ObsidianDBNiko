@extends('plantillas.PlantillaVivo')

@php
    use App\Models\Cerezas\Procesos\CerezasProcesoMuestra;
    use App\Models\Cerezas\Procesos\CerezasProcesoEmbalaje;
@endphp



<section class="px-2 pt-2 bg-white">
    <div style="height: 98vh" class="container-fluid px-4 py-4">
        <h1 class="page-heading d-flex text-dark fw-bold fs-6 flex-column justify-content-center my-0">PROCESO N° {{ $procesos->proceso }} | VARIEDAD: {{ $procesos->variedad }} | CSG: {{ $procesos->csg }} | PRODUCTOR: {{ $procesos->productor }} | EXPORTADORA: {{ $procesos->exportadora }} | FECHA: {{ $procesos->fecha_proceso->format('d-m-Y') }}</h1>
        <br>
        <br>

        <div class="row">
            <div class="col-12 col-md-12 col-lg-12 col-xl-12">

                <div class="row">

                    <!--DEFECTOS Y SUMATORIAS-->
                    <div class="col-12 col-md-12 col-lg-9 col-xl-6 mb-3">

                        <div class="row">
                            <!--DEFECTOS DE CALIDAD-->
                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                <div class="d-flex">
                                    <span class="svg-icon svg-icon-5 svg-icon-success">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                    <h3 class="fs-7 ml-2">DEFECTOS DE CALIDAD</h3>
                                </div>

                                <!--TARJETAS CALIDAD-->
                                <section class="mt-2">
                                    <div class="row">
                                        @foreach ($CalidadDefectosTotal as $defect=>$porcent)
                                            @if ($porcent == 0.0)
                                            @else
                                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                                    <div style="background-color: #293249" class="shadow rounded p-3">
                                                        <div class="text-center">
                                                            @if ($porcent >= 0 && $porcent <= 10.0)
                                                                <div><h3 style="color: white" class="fs-5"><b>{{ number_format($porcent, 1) }}</b> %</h3></div>
                                                                @elseif ($porcent >= 10.0001)
                                                                <div><h3 style="color: #fb8500" class="fs-5"><b>{{ number_format($porcent, 1) }}</b> %</h3></div>
                                                            @endif

                                                            <div><h3 style="color: white" class="fs-7">{{ Str::upper($defect) }}</h3></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>

                                    <hr style="margin-top:-3px">
                                    <!--SUMA CALIDAD Y NOTA-->
                                    <div style="margin-top: -4px" class="row">
                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                            <div class="shadow rounded p-3">
                                                <div class="text-center">
                                                    @if ($sumCalidadTotal >= 0 && $sumCalidadTotal <= 5.0)
                                                        <div><h3 style="color: #4ea93b;" class="fs-5"><b>{{ number_format($sumCalidadTotal, 1) }}</b> %</h3></div>
                                                        @elseif ($sumCalidadTotal >= 5.0001 && $sumCalidadTotal <= 10.0)
                                                        <div><h3 style="color: #f7f700;" class="fs-5"><b>{{ number_format($sumCalidadTotal, 1) }}</b> %</h3></div>
                                                        @elseif ($sumCalidadTotal >= 10.0001)
                                                        <div><h3 style="color: #fb8500;" class="fs-5"><b>{{ number_format($sumCalidadTotal, 1) }}</b> %</h3></div>
                                                    @endif

                                                    <div><h3 style="color: black" class="fs-7">SUM. CALIDAD</h3></div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                            <div class="shadow rounded p-3 border">
                                            <div style="padding-bottom:2px" class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <div class="d-flex justify-content-center d-flex align-items-center">
                                                        @if ($notaCalidad == 'A')
                                                            <h3 style="color: #4ea93b" class="fs-1 mt-1"><b>{{ $notaCalidad }}</b></h3>
                                                            @elseif ($notaCalidad == 'B')
                                                            <h3 style="color: #f7f700" class="fs-1 mt-1"><b>{{ $notaCalidad }}</b></h3>
                                                            @elseif ($notaCalidad == 'C')
                                                            <h3 style="color: #fb8500" class="fs-1 mt-1"><b>{{ $notaCalidad }}</b></h3>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <div class="text-center">
                                                        <div><h3 style="color: black" class="fs-7">NOTA</h3></div>
                                                        <div><h3 style="color: black" class="fs-7">CALIDAD</h3></div>
                                                    </div>
                                                </div>
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            </div>


                            <!--DEFECTOS DE CONDICION-->
                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                <div class="d-flex">
                                    <span class="svg-icon svg-icon-5 svg-icon-success">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                    <h3 class="fs-7 ml-2">DEFECTOS DE CONDICION</h3>
                                </div>

                                <!--TARJETAS CONDICION-->
                                <section class="mt-2">
                                    <div class="row">
                                        @foreach ($CondicionDefectosTotal as $defect=>$porcent)
                                            @if ($porcent == 0.0)
                                            @else
                                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                                    <div style="background-color: #293249" class="shadow rounded p-3">

                                                        <div class="text-center">
                                                            @if ($porcent >= 0 && $porcent <= 6.0)
                                                                <div><h3 style="color: white" class="fs-5"><b>{{ number_format($porcent, 1) }}</b>%</h3></div>
                                                                @elseif ($porcent >= 6.0001)
                                                                <div><h3 style="color: #fb8500" class="fs-5"><b>{{ number_format($porcent, 1) }}</b>%</h3></div>
                                                            @endif
                                                            <div><h3 style="color: white" class="fs-7">{{ Str::upper($defect) }}</h3></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>

                                    <hr style="margin-top:-3px">
                                    <!--SUMA CONDICION Y NOTA-->
                                    <div style="margin-top: -4px" class="row">
                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                            <div class="shadow rounded p-3">
                                                <div class="text-center">
                                                    @if ($sumaCondicionTotal >= 0 && $sumaCondicionTotal <= 3.0)
                                                        <div><h3 style="color: #4ea93b;" class="fs-5"><b>{{ number_format($sumaCondicionTotal, 1) }}</b> %</h3></div>
                                                        @elseif ($sumaCondicionTotal >= 3.0001 && $sumaCondicionTotal <= 6.0)
                                                        <div><h3 style="color: #ffb703;" class="fs-5"><b>{{ number_format($sumaCondicionTotal, 1) }}</b> %</h3></div>
                                                        @elseif ($sumaCondicionTotal >= 6.0001)
                                                        <div><h3 style="color: #fb8500;" class="fs-5"><b>{{ number_format($sumaCondicionTotal, 1) }}</b> %</h3></div>
                                                    @endif

                                                    <div><h3 style="color: black" class="fs-7">SUM. CONDICION</h3></div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                            <div class="shadow rounded p-3 border">
                                            <div style="padding-bottom:2px" class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <div class="d-flex justify-content-center d-flex align-items-center">
                                                        @if ($notaCondicion == '1')
                                                            <h3 style="color: #4ea93b" class="fs-1 mt-1"><b>{{ $notaCondicion }}</b></h3>
                                                            @elseif ($notaCondicion == '2')
                                                            <h3 style="color: #ffb703" class="fs-1 mt-1"><b>{{ $notaCondicion }}</b></h3>
                                                            @elseif ($notaCondicion == '3')
                                                            <h3 style="color: #fb8500" class="fs-1 mt-1"><b>{{ $notaCondicion }}</b></h3>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <div class="text-center">
                                                        <div><h3 style="color: black" class="fs-7">NOTA</h3></div>
                                                        <div><h3 style="color: black" class="fs-7">CALIDAD</h3></div>
                                                    </div>
                                                </div>
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            </div>

                        </div>

                        <!--ANALISIS PUDRICIONES y HERIDAS-->
                        {{-- <div class="row mt-2">
                            <div class="col-12 col-md-6 col-lg-6 col-xl-6">

                                <!--% PUDRICION-->
                                <div class="d-flex justify-content-between">
                                    <div class="d-flex">
                                        <span class="svg-icon svg-icon-8 svg-icon-success">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                        <h3 class="fs-7 ml-2">PUDRICION</h3>
                                    </div>
                                    <div><h3 class="fs-6 ml-2">{{ number_format($Pudriciones, 1) }} %</h3></div>
                                </div>

                                <!--PUDRICIONES POR CAJA-->
                                <div class="d-flex justify-content-between">
                                    <div class="d-flex">
                                        <span class="svg-icon svg-icon-8 svg-icon-success">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                        <h3 class="fs-7 ml-2">N° PUDRICIONES POR CAJA</h3>
                                    </div>
                                    <div><h3 style="margin-right: 17px" class="fs-6 ml-2">{{ number_format($pudricionesCaja, 1) }}</h3></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 col-xl-6">

                                <!--% HERIDAS ABIERTAS-->
                                <div class="d-flex justify-content-between">
                                    <div class="d-flex">
                                        <span class="svg-icon svg-icon-8 svg-icon-success">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                        <h3 class="fs-7 ml-2">HERIDAS ABIERTAS (H.A+D.P)</h3>
                                    </div>
                                    <div><h3 class="fs-6 ml-2">{{ number_format($TotalHeridas, 1) }} %</h3></div>
                                </div>

                                <!--HERIDAS ABIERTAS POR CAJA-->
                                <div class="d-flex justify-content-between">
                                    <div class="d-flex">
                                        <span class="svg-icon svg-icon-8 svg-icon-success">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                        <h3 class="fs-7 ml-2">N° HERIDAS ABIERTAS POR CAJA (H.A+D.P)</h3>
                                    </div>
                                    <div><h3 style="margin-right: 17px" class="fs-6 ml-2">{{ number_format($heridasAbiertasCaja, 1) }}</h3></div>
                                </div>

                                <!--PARTIDURAS-->
                                <div class="d-flex justify-content-between">
                                    <div class="d-flex">
                                        <span class="svg-icon svg-icon-8 svg-icon-success">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                        <h3 class="fs-7 ml-2">PARTIDURAS (TODAS)</h3>
                                    </div>
                                    <div><h3 class="fs-6 ml-2">{{ number_format($TotalPartiduras, 1) }} %</h3></div>
                                </div>
                            </div>
                        </div> --}}

                    </div>

                    <div class="col-12 col-md-12 col-lg-3 col-xl-2 mb-3">

                         <!--% PUDRICION-->
                         <div class="d-flex justify-content-between mt-5 mb-5">
                            <div class="d-flex">
                                <span class="svg-icon svg-icon-8 svg-icon-success">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                    <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                    <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                    <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                    </svg>
                                </span>
                                <h3 class="fs-7 ml-2">PUDRICION</h3>
                            </div>
                            <div><h3 class="fs-6 ml-2">{{ number_format($Pudriciones, 1) }} %</h3></div>
                        </div>

                        <!--PUDRICIONES POR CAJA-->
                        <div class="d-flex justify-content-between mb-5">
                            <div class="d-flex">
                                <span class="svg-icon svg-icon-8 svg-icon-success">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                    <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                    <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                    <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                    </svg>
                                </span>
                                <h3 class="fs-7 ml-2">N° PUDRICIONES POR CAJA</h3>
                            </div>
                            <div><h3 style="margin-right: 17px" class="fs-6 ml-2">{{ number_format($pudricionesCaja, 1) }}</h3></div>
                        </div>

                          <!--% HERIDAS ABIERTAS-->
                          <div class="d-flex justify-content-between mb-5">
                            <div class="d-flex">
                                <span class="svg-icon svg-icon-8 svg-icon-success">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                    <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                    <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                    <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                    </svg>
                                </span>
                                <h3 class="fs-7 ml-2">HERIDAS ABIERTAS (H.A+D.P)</h3>
                            </div>
                            <div><h3 class="fs-6 ml-2">{{ number_format($TotalHeridas, 1) }} %</h3></div>
                        </div>

                        <!--HERIDAS ABIERTAS POR CAJA-->
                        <div class="d-flex justify-content-between mb-5">
                            <div class="d-flex">
                                <span class="svg-icon svg-icon-8 svg-icon-success">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                    <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                    <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                    <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                    </svg>
                                </span>
                                <h3 class="fs-7 ml-2">N° HERIDAS ABIERTAS POR CAJA (H.A+D.P)</h3>
                            </div>
                            <div><h3 style="margin-right: 17px" class="fs-6 ml-2">{{ number_format($heridasAbiertasCaja, 1) }}</h3></div>
                        </div>

                        <!--PARTIDURAS-->
                        <div class="d-flex justify-content-between mb-5">
                            <div class="d-flex">
                                <span class="svg-icon svg-icon-8 svg-icon-success">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                    <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                    <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                    <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                    </svg>
                                </span>
                                <h3 class="fs-7 ml-2">PARTIDURAS (TODAS)</h3>
                            </div>
                            <div><h3 class="fs-6 ml-2">{{ number_format($TotalPartiduras, 1) }} %</h3></div>
                        </div>
                    </div>


                    <!--COMERCIAL DESCARTE-->
                    <div class="col-12 col-md-12 col-lg-12 col-xl-4 mb-3">

                        <div class="card shadow">
                            <div class="card-body">
                                <div class="row">

                                    <!--DEFECTOS DE CALIDAD-->
                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                        <div class="d-flex">
                                            <span class="svg-icon svg-icon-5 svg-icon-success">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                                </svg>
                                            </span>
                                            <h3 class="fs-7 ml-2">COMERCIAL DESCARTE</h3>
                                        </div>

                                        <!--TARJETAS EXPORTABLE DESCARTE-->
                                        <section class="mt-2">
                                            @foreach ($promExportDescarte as $item)
                                                <div class="row mb-4">
                                                    <div class="shadow rounded py-5 border border-primary border-dotted">
                                                        <div class="d-flex justify-content-between">
                                                            <div>
                                                                <h3 class="fs-7">{{ $item->tipo_descarte }}</h3>
                                                                <h3 class="fs-8 text-muted">TIPO COMERCIAL</h3>
                                                            </div>

                                                            <div class="text-right">
                                                                <h3 class="fs-5">{{ number_format($item->total_exportable_porcent, 1) }} %</h3>
                                                                <h3 class="fs-8 text-muted">EXPORTABLE</h3>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </section>
                                    </div>


                                    <!--DEFECTOS-->
                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                        <div class="row">
                                            @foreach ($DescarteDefectosTotal as $defect=>$porcent)
                                                @if ($porcent == 0.0)
                                                @else
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 mb-10 mt-5">
                                                        <div class="text-center">
                                                            <h3 class="fs-5">{{ number_format($porcent, 1) }} %</h3>
                                                            <h3 class="fs-8">{{ Str::upper($defect) }}</h3>
                                                        </div>
                                                    </div>
                                                @endif
                                            @endforeach
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>


        <!--EMBALAJES-->
        <div class="row">
            <div class="col-12 col-md-12 col-lg-12 col-xl-12">


                @if ($embalajesCount >= 2)
                    <div class="row">

                        @foreach ($embalajes as $item)

                            @php
                                $EmbMuestrasCount                 = CerezasProcesoMuestra::where('proceso_id', $item->proceso_id)->where('embalaje_id', $item->id)->count();

                                $EmbManchas                       = CerezasProcesoMuestra::where('proceso_id', $item->proceso_id)->where('embalaje_id', $item->id)->avg('manchas_porcent');
                                $EmbFrutosDobles                  = CerezasProcesoMuestra::where('proceso_id', $item->proceso_id)->where('embalaje_id', $item->id)->avg('dobles_porcent');
                                $EmbHeridasCicatrizadas           = CerezasProcesoMuestra::where('proceso_id', $item->proceso_id)->where('embalaje_id', $item->id)->avg('cicatrizadas_porcent');
                                $EmbRusset                        = CerezasProcesoMuestra::where('proceso_id', $item->proceso_id)->where('embalaje_id', $item->id)->avg('russet_porcent');
                                $EmbAusenciaPedicelo              = CerezasProcesoMuestra::where('proceso_id', $item->proceso_id)->where('embalaje_id', $item->id)->avg('ausencia_pedicelo_porcent');
                                $EmbGolpeSol                      = CerezasProcesoMuestra::where('proceso_id', $item->proceso_id)->where('embalaje_id', $item->id)->avg('golpe_sol_porcent');
                                $EmbDeformes                      = CerezasProcesoMuestra::where('proceso_id', $item->proceso_id)->where('embalaje_id', $item->id)->avg('deformes_porcent');
                                $EmbSuturaCompleta                = CerezasProcesoMuestra::where('proceso_id', $item->proceso_id)->where('embalaje_id', $item->id)->avg('sutura_completa_porcent');
                                $EmbFaltaColor                    = CerezasProcesoMuestra::where('proceso_id', $item->proceso_id)->where('embalaje_id', $item->id)->avg('falta_color_porcent');
                                $EmbPrecalibre                    = CerezasProcesoMuestra::where('proceso_id', $item->proceso_id)->where('embalaje_id', $item->id)->avg('precalibre_porcent');
                                $EmbSobreCalibre                  = CerezasProcesoMuestra::where('proceso_id', $item->proceso_id)->where('embalaje_id', $item->id)->avg('sobre_calibre_porcent');
                                $EmbOtrosCalidad                  = CerezasProcesoMuestra::where('proceso_id', $item->proceso_id)->where('embalaje_id', $item->id)->avg('otros_calidad_porcent');
                                $EmbSumCalidad                    = CerezasProcesoMuestra::where('proceso_id', $item->proceso_id)->where('embalaje_id', $item->id)->avg('sum_calidad_porcent');

                                $EmbalajeQualityChunkTotal = collect(
                                [
                                    'Manchas'                => $EmbManchas,
                                    'Frutos Dobles'          => $EmbFrutosDobles,
                                    'Heridas Cicatrizadas'   => $EmbHeridasCicatrizadas,
                                    'Russet'                 => $EmbRusset,
                                    'Ausencia Pedicelo'      => $EmbAusenciaPedicelo,
                                    'Golpe de Sol'           => $EmbGolpeSol,
                                    'Deformes'               => $EmbDeformes,
                                    'Sutura Completa'        => $EmbSuturaCompleta,
                                    'Falta de Color'         => $EmbFaltaColor,
                                    'Precalibre'             => $EmbPrecalibre,
                                    'Sobre Calibre'          => $EmbSobreCalibre,
                                    'Otros Calidad'          => $EmbOtrosCalidad,

                                    ]
                                );

                                $EmbsumCalidadTotal = $EmbManchas+$EmbFrutosDobles+$EmbHeridasCicatrizadas+$EmbRusset+$EmbAusenciaPedicelo+$EmbGolpeSol+$EmbDeformes+$EmbSuturaCompleta+$EmbFaltaColor+$EmbPrecalibre+
                                    $EmbSobreCalibre+$EmbOtrosCalidad;




                                //RESULTADOS CONDICION
                                $EmbDeshPedicelo                  = CerezasProcesoMuestra::where('proceso_id', $item->proceso_id)->where('embalaje_id', $item->id)->avg('deshidratacion_pedicelo_porcent');
                                $EmbDeshPediceloSevera            = CerezasProcesoMuestra::where('proceso_id', $item->proceso_id)->where('embalaje_id', $item->id)->avg('deshidratacion_pedicelo_severa_porcent');
                                $EmbFrutosBlandos                 = CerezasProcesoMuestra::where('proceso_id', $item->proceso_id)->where('embalaje_id', $item->id)->avg('blandos_porcent');
                                $EmbMachucones                    = CerezasProcesoMuestra::where('proceso_id', $item->proceso_id)->where('embalaje_id', $item->id)->avg('machucones_porcent');
                                $EmbPartiduraLongitudinal         = CerezasProcesoMuestra::where('proceso_id', $item->proceso_id)->where('embalaje_id', $item->id)->avg('partiduras_longitudinal_porcent');
                                $EmbPartiduraMediaLuna            = CerezasProcesoMuestra::where('proceso_id', $item->proceso_id)->where('embalaje_id', $item->id)->avg('partidura_media_luna_porcent');
                                $EmbPartiduraApical               = CerezasProcesoMuestra::where('proceso_id', $item->proceso_id)->where('embalaje_id', $item->id)->avg('partidura_apical_porcent');
                                $EmbPitting                       = CerezasProcesoMuestra::where('proceso_id', $item->proceso_id)->where('embalaje_id', $item->id)->avg('pitting_porcent');
                                $EmbDeshFrutos                    = CerezasProcesoMuestra::where('proceso_id', $item->proceso_id)->where('embalaje_id', $item->id)->avg('deshidratacion_porcent');
                                $EmbPudriciones                   = CerezasProcesoMuestra::where('proceso_id', $item->proceso_id)->where('embalaje_id', $item->id)->avg('pudriciones_porcent');
                                $EmbHeridasAbiertas               = CerezasProcesoMuestra::where('proceso_id', $item->proceso_id)->where('embalaje_id', $item->id)->avg('heridas_porcent');
                                $EmbDanoPajaros                   = CerezasProcesoMuestra::where('proceso_id', $item->proceso_id)->where('embalaje_id', $item->id)->avg('dano_pajaros_porcent');
                                $EmbDanoInsectos                  = CerezasProcesoMuestra::where('proceso_id', $item->proceso_id)->where('embalaje_id', $item->id)->avg('dano_insectos_porcent');
                                $EmbResiduos                      = CerezasProcesoMuestra::where('proceso_id', $item->proceso_id)->where('embalaje_id', $item->id)->avg('residuos_porcent');
                                $EmbPresenciaInsectos             = CerezasProcesoMuestra::where('proceso_id', $item->proceso_id)->where('embalaje_id', $item->id)->avg('presencia_insectos_porcent');
                                $EmbOtrosCondicion                = CerezasProcesoMuestra::where('proceso_id', $item->proceso_id)->where('embalaje_id', $item->id)->avg('otros_condicion_porcent');
                                $EmbSumCondicion                  = CerezasProcesoMuestra::where('proceso_id', $item->proceso_id)->where('embalaje_id', $item->id)->avg('sum_condicion_porcent');


                                $EmbalajeConditionChunkTotal = collect(
                                [
                                    //CONDICION
                                    'Deshi. Pedicelo'           => $EmbDeshPedicelo,
                                    'Deshi. Pedicelo Severa'    => $EmbDeshPediceloSevera,
                                    'Frutos Blandos'            => $EmbFrutosBlandos,
                                    'Machucones'                => $EmbMachucones,
                                    'Part. Longitudinal'        => $EmbPartiduraLongitudinal,
                                    'Part. Media Luna'          => $EmbPartiduraMediaLuna,
                                    'Part. Apical'              => $EmbPartiduraApical,
                                    'Pitting'                   => $EmbPitting,
                                    'Deshi. Frutos'             => $EmbDeshFrutos,
                                    'Pudriciones'               => $EmbPudriciones,
                                    'Heridas Abiertas'          => $EmbHeridasAbiertas,
                                    'Daño Pajaros'              => $EmbDanoPajaros,
                                    'Daño Insectos'             => $EmbDanoInsectos,
                                    'Residuos'                  => $EmbResiduos,
                                    'Presencia de Insectos'     => $EmbPresenciaInsectos,
                                    'Otros Condicion'           => $EmbOtrosCondicion,

                                ]
                                );

                                $EmbsumaCondicionTotal = $EmbDeshPedicelo+$EmbDeshPediceloSevera+$EmbFrutosBlandos+$EmbMachucones+$EmbPartiduraLongitudinal+$EmbPartiduraMediaLuna+$EmbPartiduraApical+
                                    $EmbPitting+$EmbDeshFrutos+$EmbPudriciones+$EmbHeridasAbiertas+$EmbDanoPajaros+$EmbDanoInsectos+$EmbResiduos+$EmbPresenciaInsectos+$EmbOtrosCondicion;

                                    $EmbCalidadDefectosTotal         = $EmbalajeQualityChunkTotal->sortDesc()->take(3);
                                    $EmbCondicionDefectosTotal       = $EmbalajeConditionChunkTotal->sortDesc()->take(3);
                            @endphp

                            @if ($EmbMuestrasCount > 0)
                                <div class="col-12 col-md-6 col-lg-6 col-xl-6">

                                    <div class="card shadow">
                                        <div class="card-body">

                                            <div class="d-flex">
                                                <span class="svg-icon svg-icon-5 svg-icon-success">
                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                                    <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                                    <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                                    <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                                    </svg>
                                                </span>
                                                <h3 class="fs-7 ml-2">EMBALAJE {{ $item->embalaje }}</h3>
                                            </div>

                                            <div class="row">

                                                <div class="row">
                                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                        @foreach ($EmbCalidadDefectosTotal as $defect=>$porcent)
                                                            @if ($porcent == 0.0)
                                                            @else
                                                                <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-3">
                                                                    <div class="shadow rounded p-3">
                                                                        <div class="text-center">
                                                                            @if ($porcent >= 0 && $porcent <= 10.0)
                                                                                <div><h3 class="fs-5"><b>{{ number_format($porcent, 1) }}</b> %</h3></div>
                                                                                @elseif ($porcent >= 10.0001)
                                                                                <div><h3 style="color: #fb8500" class="fs-5"><b>{{ number_format($porcent, 1) }}</b> %</h3></div>
                                                                            @endif

                                                                            <div><h3 class="fs-7">{{ Str::upper($defect) }}</h3></div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        @endforeach
                                                    </div>

                                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                        @foreach ($EmbCondicionDefectosTotal as $defect=>$porcent)
                                                            @if ($porcent == 0.0)
                                                            @else
                                                                <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-3">
                                                                    <div class="shadow rounded p-3">
                                                                        <div class="text-center">
                                                                            @if ($porcent >= 0 && $porcent <= 10.0)
                                                                                <div><h3 class="fs-5"><b>{{ number_format($porcent, 1) }}</b> %</h3></div>
                                                                                @elseif ($porcent >= 10.0001)
                                                                                <div><h3 style="color: #fb8500" class="fs-5"><b>{{ number_format($porcent, 1) }}</b> %</h3></div>
                                                                            @endif

                                                                            <div><h3 class="fs-7">{{ Str::upper($defect) }}</h3></div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                </div>


                                            </div>

                                        </div>
                                    </div>

                                </div>
                            @endif
                        @endforeach

                    </div>
                @endif

            </div>
        </div>


    </div>
</section>




<!--Input Hidden-->
<input type="hidden" id="proceso_id" value="{{ $procesos->id }}">



@section('js')

<!--JS Proceso Vivo-->
<script src="{{ asset('js/ProcesosVivo/Cerezas/ProcesoCerezas.js') }}"></script>


<!--ACTUALIZAR PAGINA-->
{{-- <script>
    $(document).ready(function(){
      setTimeout(refrescar, 3000);
    });
    function refrescar(){
      location.reload();
    }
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




<!--Validacion-->
@if (session('Validacion') == 'ok')

<script>
    Swal.fire({
            text: "Lo sentimos esta especie ya se encuentra en uso, intenta con otra",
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

