@extends('plantillas.Plataforma')
@section('content')
@include('Spinner.Spinner')


<style>
    .button-informes{
        background-color: #293249;
        border: 2px solid #293249;
        border-radius: 5px;
        color: white;
    }

    .button-informes-2{
        background-color: white;
        border: 2px solid #293249;
        border-radius: 5px;
        color: #293249;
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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-5 flex-column justify-content-center my-0">{{ $procesos->codigo }} | N° PROCESO: {{ $procesos->proceso }} | {{ $procesos->exportadora }} | {{ $procesos->productor }} | CSG: {{ $procesos->csg }} | {{ $procesos->especie }} | {{ $procesos->variedad }} | FECHA: {{ $procesos->fecha_proceso->format('d-m-Y') }} | {{ $procesos->planta }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('peras.procesos.index') }}" class="text-muted text-hover-primary">Procesos</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Informe</li>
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
                    @include('Includes.Peras.Procesos.HeaderInforme')
               </div>


                <section class="mt-3">
                    <div class="card no-border shadow">
                        <div class="card-body">


                         <!--Botones y notas-->
                        <section>
                            <div class="row">
                                <!--Botones-->
                                <div class="col-12 col-md-5 col-lg-5 col-xl-4 mb-4">

                                    <div class="row">
                                        <!--Crear Muestra-->
                                        <div class="col-5 col-md-6 col-lg-6 col-xl-4">
                                            <div style="cursor: pointer" class="text-center pt-6 pb-6 text-input button-informes Form-Muestras mt-2" data-bs-toggle="modal" data-bs-target="#agregarMuestras" onclick="MuestraProcesosPeras();">
                                                <div>
                                                    <span class="svg-icon svg-icon-white svg-icon-2hx">
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M21.7 18.9L18.6 15.8C17.9 16.9 16.9 17.9 15.8 18.6L18.9 21.7C19.3 22.1 19.9 22.1 20.3 21.7L21.7 20.3C22.1 19.9 22.1 19.3 21.7 18.9Z" fill="currentColor"/>
                                                        <path opacity="0.3" d="M11 20C6 20 2 16 2 11C2 6 6 2 11 2C16 2 20 6 20 11C20 16 16 20 11 20ZM11 4C7.1 4 4 7.1 4 11C4 14.9 7.1 18 11 18C14.9 18 18 14.9 18 11C18 7.1 14.9 4 11 4ZM8 11C8 9.3 9.3 8 11 8C11.6 8 12 7.6 12 7C12 6.4 11.6 6 11 6C8.2 6 6 8.2 6 11C6 11.6 6.4 12 7 12C7.6 12 8 11.6 8 11Z" fill="currentColor"/>
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="pt-3"><h3 class="fs-7 text-white">CREAR</h3></div>
                                                <div><h3 class="fs-7 text-white">MUESTRA</h3></div>
                                            </div>
                                        </div>

                                        <div class="col-7 col-md-6 col-lg-6 col-xl-8">
                                            <div class="row">
                                                <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                                                    <div style="cursor: pointer; padding-top:5px; padding-bottom:5px" class="text-center text-input button-informes-2" data-bs-toggle="modal" data-bs-target="#agregarImagenes">
                                                        <div>
                                                            <div>
                                                               <img src="{{ asset('img/svg/add_image.png') }}" width="26px" alt="">
                                                            </div>
                                                            <div style="margin-top: 6px"><h3 class="fs-8">IMAGENES</h3></div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-12 col-md-12 col-lg-12 col-xl-12 mt-2">
                                                    <div style="cursor: pointer; padding-top:5px; padding-bottom:5px" class="text-center text-input button-informes-2" data-bs-toggle="modal" data-bs-target="#agregarPesos">
                                                        <div>
                                                            <div>
                                                                <img src="{{ asset('img/svg/pesos_3.png') }}" width="28px" alt="">
                                                            </div>
                                                            <div style="margin-top: 6px"><h3 class="fs-8">CONTROL PESOS</h3></div>
                                                        </div>
                                                    </div>
                                                </div>

                                                  <!--Modal Pesos-->
                                                 @include('Includes.Peras.Procesos.ModalPesos')

                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!--Modal Muestras-->
                                @include('Includes.Peras.Procesos.ModalMuestras')


                                <!--NOTA DE INSPECCION-->
                                <div class="col-12 col-md-7 col-lg-7 col-xl-8">
                                    <div class="row">
                                        <div class="col-12 col-md-5 col-lg-5 col-xl-5 mb-5">
                                            <div class="text-center">
                                                {{-- <div class="d-flex justify-content-center">
                                                    <div  class="text-gray-800 text-hover-primary fs-8 fw-bold">NOTA INSPECCION</div>
                                                </div> --}}

                                                <div class="d-flex justify-content-center">

                                                    <!--Calidad-->
                                                    <div class="fw-bold text-center animate__animated animate__fadeInUp">
                                                        <div><span class="fs-8">CALIDAD</span></div>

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
                                                    <div style="margin-left: 30px" class="fw-bold text-center ml-3 animate__animated animate__fadeInUp">
                                                        <div><span class="fs-8">CONDICION</span></div>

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
                                        </div>

                                        <div class="col-12 col-md-7 col-lg-7 col-xl-7">

                                            <!--Tabs grafico notas-->
                                            <section >
                                                <div class="d-flex flex-column justify-content-between pb-5 px-0">
                                                    <ul class="nav nav-pills nav-pills-custom mb-3 mx-9 d-flex">
                                                        <li class="nav-item mb-3 lg-6">
                                                            <a class="nav-link btn btn-outline btn-flex btn-active-color-primary flex-column overflow-hidden w-75px h-35px pt-2 active" data-bs-toggle="pill" id="kt_charts_widget_10_tab_1" href="#kt_charts_widget_10_tab_content_1">
                                                                <span class="nav-text text-gray-800 fw-bold fs-8 lh-1">CALIDAD</span>
                                                                <span class="bullet-custom position-absolute bottom-0 w-100 h-4px bg-primary"></span>
                                                            </a>
                                                        </li>
                                                        <li class="nav-item mb-3 lg-6">
                                                            <a class="nav-link btn btn-outline btn-flex btn-active-color-primary flex-column overflow-hidden w-75px h-35px pt-2" data-bs-toggle="pill" id="kt_charts_widget_10_tab_2" href="#kt_charts_widget_10_tab_content_2">
                                                                <span class="nav-text text-gray-800 fw-bold fs-8 lh-1">CONDICION</span>
                                                                <span class="bullet-custom position-absolute bottom-0 w-100 h-4px bg-primary"></span>
                                                            </a>
                                                        </li>
                                                    </ul>

                                                    <div class="tab-content ps-4 pe-6">

                                                        <!--Gráfico Calidad-->
                                                        <div class="tab-pane fade active show" id="kt_charts_widget_10_tab_content_1">
                                                            <!--Nota A-->
                                                            @if ($PorACalidad > 0)
                                                                <div class="d-flex align-items-center flex-column w-100">
                                                                    <div class="d-flex justify-content-between w-100 mt-auto mb-2">
                                                                        <span class="fw-bolder fs-6 text-dark"><span style="color: #007000">A</span></span>
                                                                        <span class="fw-bold fs-7">{{ number_format($PorACalidad, 1) }}%</span>
                                                                    </div>
                                                                    <div class="h-10px mx-3 w-100 border light-border-secondary rounded">
                                                                        <div class="rounded h-10px progress" role="progressbar" style="width: {{ number_format($PorACalidad, 1) }}%; background-color:#007000" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                                                    </div>
                                                                </div>
                                                            @endif

                                                            <!--Nota B-->
                                                            @if ($PorBCalidad > 0)
                                                                <div class="d-flex align-items-center flex-column mt-2 w-100">
                                                                    <div class="d-flex justify-content-between w-100 mt-auto mb-2">
                                                                        <span class="fw-bolder fs-6 text-dark"><span style="color: #f6d547">B</span></span>
                                                                        <span class="fw-bold fs-7">{{ number_format($PorBCalidad, 1) }}%</span>
                                                                    </div>
                                                                    <div class="h-10px mx-3 w-100 border light-border-secondary rounded">
                                                                        <div class="rounded h-10px progress" role="progressbar" style="width: {{ number_format($PorBCalidad, 1) }}%; background-color:#f6d547" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                                                    </div>
                                                                </div>
                                                            @endif

                                                            <!--Nota C-->
                                                            @if ($PorCCalidad > 0)
                                                                <div class="d-flex align-items-center flex-column mt-2 w-100">
                                                                    <div class="d-flex justify-content-between w-100 mt-auto mb-2">
                                                                        <span class="fw-bolder fs-6 text-dark"><span style="color: #de5c1c">C</span></span>
                                                                        <span class="fw-bold fs-7">{{ number_format($PorCCalidad, 1) }}%</span>
                                                                    </div>
                                                                    <div  class="h-10px mx-3 w-100 rounded border light-border-secondary">
                                                                        <div class="rounded h-10px progress" role="progressbar" style="width: {{ number_format($PorCCalidad, 1) }}%; background-color:#de5c1c" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        </div>

                                                        <!--Gráfico Condición-->
                                                        <div class="tab-pane fade" id="kt_charts_widget_10_tab_content_2">

                                                            <!--Nota 1-->
                                                            @if ($PorUnoCondicion > 0)
                                                                <div class="d-flex align-items-center flex-column mt-2 w-100">
                                                                    <div class="d-flex justify-content-between w-100 mt-auto mb-2">
                                                                        <span class="fw-bolder fs-6 text-dark"><span style="color: #007000">1</span></span>
                                                                        <span class="fw-bold fs-7">{{ number_format($PorUnoCondicion, 1) }}%</span>
                                                                    </div>
                                                                    <div class="h-10px mx-3 w-100 border light-border-secondary rounded">
                                                                        <div class="rounded h-10px progress" role="progressbar" style="width: {{ number_format($PorUnoCondicion, 1) }}%; background-color:#007000" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                                                    </div>
                                                                </div>
                                                            @endif

                                                            <!--Nota 2-->
                                                            @if ($PorDosCondicion > 0)
                                                                <div class="d-flex align-items-center flex-column mt-2 w-100">
                                                                    <div class="d-flex justify-content-between w-100 mt-auto mb-2">
                                                                        <span class="fw-bolder fs-6 text-dark"><span style="color: #f6d547">2</span></span>
                                                                        <span class="fw-bold fs-7">{{ number_format($PorDosCondicion, 1) }}%</span>
                                                                    </div>
                                                                    <div class="h-10px mx-3 w-100 border light-border-secondary rounded">
                                                                        <div class="rounded h-10px progress" role="progressbar" style="width: {{ number_format($PorDosCondicion, 1) }}%; background-color:#f6d547" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                                                    </div>
                                                                </div>
                                                            @endif

                                                            <!--Nota 3-->
                                                            @if ($PorTresCondicion > 0)
                                                                <div class="d-flex align-items-center flex-column mt-2 w-100">
                                                                    <div class="d-flex justify-content-between w-100 mt-auto mb-2">
                                                                        <span class="fw-bolder fs-6 text-dark"><span style="color: #de5c1c">3</span></span>
                                                                        <span class="fw-bold fs-7">{{ number_format($PorTresCondicion, 1) }}%</span>
                                                                    </div>
                                                                    <div class="h-10px mx-3 w-100 border light-border-secondary rounded">
                                                                        <div class="rounded h-10px progress" role="progressbar" style="width: {{ number_format($PorTresCondicion, 1) }}%; background-color:#de5c1c" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <!--end::Tab Content-->
                                                </div>
                                            </section>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </section>
                        <br>


                        <!--Tabla de Muestras-->
                        <section>
                            <!--Buscador-->
                            <div class="row mb-2">
                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 d-flex justify-content-start mb-2">
                                    <div class="d-flex align-items-center position-relative my-1">
                                        <span class="svg-icon svg-icon-1 position-absolute ms-6">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1" transform="rotate(45 17.0365 15.1223)" fill="currentColor" />
                                                <path d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z" fill="currentColor" />
                                            </svg>
                                        </span>
                                        <input type="text" id="myInput" class="form-control form-control-solid w-250px ps-14 border-secondary" placeholder="Buscar" />
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 d-flex justify-content-end d-flex align-items-center mb-2">
                                    <button  class="btn btn-outline btn-outline-dashed btn-outline-info btn-active-light-info btn-sm" data-bs-toggle="modal" data-bs-target="#resumenDefectos">
                                        Resumen Defectos <i class="fa-solid fa-eye ml-2"></i>
                                    </button>
                                     <!--Modal-->
                                    <section>
                                        <div class="modal fade" tabindex="-1" id="resumenDefectos">
                                            <div class="modal-dialog modal-lg-2">
                                                <div class="modal-content no-border">
                                                    <div style="height: 60px" class="modal-header no-border azul-tabla">
                                                        <h3 style="font-size: 12px" class="modal-title text-white">RESUMEN DEFECTOS EN INSPECCION | {{ $procesos->especie }} | {{ $procesos->variedad }} | PROCESO: {{ $procesos->proceso }}</h3>
                                                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                                            <i class="fa-solid fa-xmark"></i>
                                                        </div>
                                                    </div>

                                                    <div class="modal-body">

                                                        <div class="row">
                                                            <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                                                                <div class="d-flex">
                                                                    <span class="svg-icon svg-icon-4 svg-icon-success">
                                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                                                        <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                                                        <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                                                        <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                                                        </svg>
                                                                    </span>
                                                                    <h5 class="fs-7 ml-3">PUNTOS CRITICOS</h5>
                                                                </div>
                                                                <div class="separator separator-dotted border-secondary my-1"></div>
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            @foreach ($QualityCriticalPoints as $defect=>$porcent)
                                                            @if ($porcent == 0.0)
                                                            @else
                                                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 text-center">
                                                                    <!--begin::Item-->
                                                                    <div class="d-flex justify-content-center">
                                                                        <div style="border: 2px solid #293249" class="d-flex flex-column flex-center h-100px w-100px h-lg-100px w-lg-100px m-3 bg-white rounded-circle shadow">
                                                                            <!--begin::Info-->
                                                                            <div class="mb-0">
                                                                                <h3 class="fs-3">{{ number_format($porcent, 2) }}%</h3>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="mt-2"><h3 class="fs-8">{{ Str::upper($defect) }}</h3></div>
                                                                    <div><h3 class="fs-9 text-muted">DEFECTO DE CALIDAD</h3></div>
                                                                </div>
                                                            @endif
                                                            @endforeach

                                                            @foreach ($ConditionCriticalPoints as $defect=>$porcent)
                                                            @if ($porcent == 0.0)
                                                            @else
                                                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 text-center">
                                                                    <!--begin::Item-->
                                                                    <div class="d-flex justify-content-center">
                                                                        <div style="border: 2px solid #293249" class="d-flex flex-column flex-center h-100px w-100px h-lg-100px w-lg-100px m-3 bg-white rounded-circle shadow">
                                                                            <!--begin::Info-->
                                                                            <div class="mb-0">
                                                                                <h3 class="fs-3">{{ number_format($porcent, 2) }}%</h3>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="mt-2"><h3 class="fs-8">{{ Str::upper($defect) }}</h3></div>
                                                                    <div><h3 class="fs-9 text-muted">DEFECTO DE CONDICION</h3></div>
                                                                </div>
                                                            @endif
                                                            @endforeach
                                                        </div>
                                                        <br>
                                                        <br>


                                                        <div class="row">

                                                            <!--Defectos de Calidad-->
                                                            <div class="col-12 col-md-6 col-lg-6 col-xl-6">

                                                                <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                                                                    <div class="d-flex">
                                                                        <span class="svg-icon svg-icon-4 svg-icon-success">
                                                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                                                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                                                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                                                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                                                            </svg>
                                                                        </span>
                                                                        <h5 class="fs-8 ml-3">DEFECTOS DE CALIDAD</h5>
                                                                    </div>
                                                                    <div class="separator separator-dotted border-secondary my-1"></div>
                                                                </div>
                                                                <br>

                                                                @foreach ($CalidadDefectos as $defect=>$porcent)
                                                                @if ($porcent == 0.0)
                                                                @else

                                                                <div class="d-flex justify-content-between px-3 mb-3">
                                                                    <div><h3 class="fs-8">{{ Str::upper($defect) }}</h3></div>
                                                                    <div><h3 class="fs-7">{{ number_format($porcent, 2) }}%</h3></div>
                                                                </div>

                                                                @endif
                                                                @endforeach
                                                            </div>


                                                             <!--Defectos de CONDICION-->
                                                             <div class="col-12 col-md-6 col-lg-6 col-xl-6">

                                                                <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                                                                    <div class="d-flex">
                                                                        <span class="svg-icon svg-icon-4 svg-icon-success">
                                                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                                                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                                                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                                                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                                                            </svg>
                                                                        </span>
                                                                        <h5 class="fs-8 ml-3">DEFECTOS DE CONDICION</h5>
                                                                    </div>
                                                                    <div class="separator separator-dotted border-secondary my-1"></div>
                                                                </div>
                                                                <br>

                                                                @foreach ($CondicionDefectos as $defect=>$porcent)
                                                                @if ($porcent == 0.0)
                                                                @else

                                                                <div class="d-flex justify-content-between px-3 mb-3">
                                                                    <div><h3 class="fs-8">{{ Str::upper($defect) }}</h3></div>
                                                                    <div><h3 class="fs-7">{{ number_format($porcent, 2) }}%</h3></div>
                                                                </div>

                                                                @endif
                                                                @endforeach
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </section>
                                </div>
                            </div>

                            <table id="MuestrasProcesos" class="table table-row-bordered text-center table-hover border  nowrap compact  gy-1 table-responsive mb-5">
                                <thead  class="azul-tabla text-white">

                                    <tr  class="fw-bold fs-7 text-center">
                                        <th class="border"></th>
                                        <!--Editar Muestra-->
                                        <th class="text-center border px-2"></th>
                                        <th class="text-center border px-2">Calidad</th>
                                        <th class="text-center border px-2">Condición</th>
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
                                        <th class="border px-3"></th>
                                    </tr>
                                </thead>
                                <tbody class="fs-7 text-center">
                                    @foreach ($muestras as $item)
                                        <tr>
                                            <!--Info General-->
                                            <td><span style="display: none">{{ $item->id }}</span></td>

                                            <!--Editar Muestra-->
                                            <td>
                                                <a href="{{ route('peras.procesos.muestras.edit', $item->id) }}" class="d-flex justify-content-center">
                                                    <button class="btn btn-icon btn-light-linkedin btn-sm">
                                                        <span class="svg-icon svg-icon-2">
                                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="currentColor"/>
                                                            <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="currentColor"/>
                                                            </svg>
                                                        </span>
                                                    </button>
                                                </a>
                                            </td>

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

                                            <!--Eliminar-->
                                            <td class="px-3">
                                                <!--Eliminar-->
                                                <form  method="POST" class="Registro-delete" action="{{ route('peras.procesos.muestras.delete', $item->id) }}">
                                                    @csrf
                                                    @method('delete')

                                                     <!--Input Hideen-->
                                                     <input type="hidden" name="proceso_id" value="{{ $procesos->id }}">
                                                     <input type="hidden" name="embalaje_id" value="{{ $embalajeSelect->id }}">


                                                    <button class="btn btn-icon btn-light-youtube btn-sm">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </section>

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
                                <table id="Generic-4"  class="table table-row-bordered text-center table-hover border  nowrap compact  gy-1 mb-5">
                                    <thead  class="azul-tabla text-white">
                                        <tr  class="fw-bold fs-7 text-center">
                                            <th class="border"></th>
                                            <th class="border"></th>
                                            <th class="border">Hora</th>
                                            <th class="border">Embalaje</th>
                                            <th class="border">T. Envase</th>
                                            <th class="border">% Aceptado</th>
                                            <th class="border">Peso MÍN</th>
                                            <th class="border">Peso 1</th>
                                            <th class="border">Peso 2</th>
                                            <th class="border">Peso 3</th>
                                            <th class="border">Peso 4</th>
                                            <th class="border">Peso 5</th>
                                            <th class="border">Peso 6</th>
                                            <th class="border">Peso 7</th>
                                            <th class="border">Peso 8</th>
                                            <th class="border">Peso 9</th>
                                            <th class="border">Peso 10</th>
                                            <th class="border">Observaciones</th>
                                            <th class="border px-3"></th>
                                        </tr>
                                    </thead>
                                    <tbody class="fs-7 text-center">
                                        @foreach ($pesosEnvases as $item)
                                            <tr>
                                                <!--Info General-->
                                                <td><span style="display: none">{{ $item->id }}</span></td>

                                                <!--Editar Muestra-->
                                                <td>
                                                    <a href="{{ route('peras.procesos.pesosEnvases.edit', $item->id) }}" class="d-flex justify-content-center">
                                                        <span class="svg-icon svg-icon-2 svg-icon-primary">
                                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="currentColor"/>
                                                            <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="currentColor"/>
                                                            </svg>
                                                        </span>
                                                    </a>
                                                </td>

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

                                                <!--Eliminar-->
                                                <td class="px-3">
                                                    <!--Eliminar-->
                                                    <form  method="POST" class="Registro-delete" action="{{ route('peras.procesos.pesosEnvases.delete', $item->id) }}">
                                                        @csrf
                                                        @method('delete')

                                                        <button class="border border-danger bg-white">
                                                            <i class="fa-solid fa-trash-can text-danger"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                           </div>


                        </div>
                    </div>
                </section>
             @endif




                 <!--Imagenes-->
                 @if ($imagenCount > 0)
                    <section class="mt-3">
                        <div class="card no-border shadow">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-10 col-md-7 col-lg-7 col-xl-7">
                                        <div class="d-flex">
                                            <span class="svg-icon svg-icon-4 svg-icon-success">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                                </svg>
                                            </span>
                                            <h5 class="ml-3 fs-7">IMAGENES EN PROCESO</h5>
                                        </div>
                                        <div style="width: 80%" class="separator separator-dotted border-secondary"></div>
                                        <br>
                                    </div>

                                    <div class="col-2 col-md-5 col-lg-5 col-xl-5 d-flex justify-content-end d-flex align-items-center">
                                        <button class="btn btn-icon btn-outline btn-outline-dashed btn-outline-danger btn-active-light-danger btn-sm" data-bs-toggle="modal" data-bs-target="#eliminarImagenes">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </div>
                                </div>
                                <br>

                                <form action="{{ route('peras.procesos.imagenes.update') }}" class="Update-registro" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')

                                    <div class="row mt-4">
                                        @foreach ($imagenes as $item)
                                            <div class="col-12 col-md-3 col-lg-3 col-xl-2 mb-5">

                                                <div>
                                                    <input type="hidden" name="imagen[]" value="{{ $item->id }}">

                                                    <div class="text-center">
                                                        <a href="{{ $imgInspecciones }}{{ $item->imagenes }}" data-caption="{{ $item->descripcion }}"  class="fancybox imagen" data-fancybox="gallery1">
                                                            <img  src="{{ $imgInspecciones }}{{ $item->imagenes }}" class="shadow pull-up imagenes" alt="">
                                                        </a>

                                                        <select style="height: 40px" class="form-select form-select-solid border border-secondary mt-2 text-center" name="descripcion[]" data-control="select2" data-placeholder="Seleccione Nombre" data-allow-clear="true" required="">
                                                            <option value="{{ $item->descripcion }}">{{ $item->descripcion }}</option>
                                                            <option value="APARIENCIA PALLET">APARIENCIA PALLET</option>
                                                            <option value="ETIQUETA CAJA">ETIQUETA CAJA</option>
                                                            <option value="TRAZABILIDAD">TRAZABILIDAD</option>
                                                            <option value="APARIENCIA DE APERTURA">APARIENCIA DE APERTURA</option>
                                                            <option value="PESO NETO">PESO NETO</option>
                                                            <option value="PESO CLAMSHELL">PESO CLAMSHELL</option>
                                                            <option value="TEMPERATURA PULPA">TEMPERATURA PULPA</option>
                                                            <option value="PLU">PLU</option>
                                                            <option value="SIN PLU">SIN PLU</option>

                                                            <!--Calidad-->
                                                            <option value="FRUTOS SIN PLU">FRUTOS SIN PLU</option>
                                                            <option value="BAJO CALIBRE">BAJO CALIBRE</option>
                                                            <option value="SOBRE CALIBRE">SOBRE CALIBRE</option>
                                                            <option value="PRE CALIBRE">PRE CALIBRE</option>
                                                            <option value="COLOR FONDO AMARILLO">COLOR FONDO AMARILLO</option>
                                                            <option value="DAÑO POR GRANIZO">DAÑO POR GRANIZO</option>
                                                            <option value="DAÑO POR HELADA">DAÑO POR HELADA</option>
                                                            <option value="FALTA C. CUBRIMIENTO">FALTA C. CUBRIMIENTO</option>
                                                            <option value="DEFORMES">DEFORMES</option>
                                                            <option value="GOLPE DE SOL">GOLPE DE SOL</option>
                                                            <option value="LITIASIS">LITIASIS</option>
                                                            <option value="MANCHAS">MANCHAS</option>
                                                            <option value="MANCHA ROCE">MANCHA ROCE</option>
                                                            <option value="RAMALEO">RAMALEO</option>
                                                            <option value="ROCE">ROCE</option>
                                                            <option value="RUSSET">RUSSET</option>
                                                            <option value="OTROS CALIDAD">OTROS CALIDAD</option>

                                                            <!--Condición-->
                                                            <option value="CHANCHITO BLANCO">CHANCHITO BLANCO</option>
                                                            <option value="DAÑO POR POLILLAS">DAÑO POR POLILLAS</option>
                                                            <option value="DESGARRO PEDUNCULAR">DESGARRO PEDUNCULAR</option>
                                                            <option value="DESHIDRATACION">DESHIDRATACION</option>
                                                            <option value="ESCAMAS">ESCAMAS</option>
                                                            <option value="GRIETA DE CRECIMIENTO">GRIETA DE CRECIMIENTO</option>
                                                            <option value="HERIDA PEDUNCULAR">HERIDA PEDUNCULAR</option>
                                                            <option value="HERIDA ABIERTA">HERIDA ABIERTA</option>
                                                            <option value="HERIDA CICATRIZADA">HERIDA CICATRIZADA</option>
                                                            <option value="MACHUCONES">MACHUCONES</option>
                                                            <option value="PARTIDURAS">PARTIDURAS</option>
                                                            <option value="PUDRICIONES">PUDRICIONES</option>
                                                            <option value="QUEMADO DE SOL">QUEMADO DE SOL</option>
                                                            <option value="RESIDUOS QUIMICOS">RESIDUOS QUIMICOS</option>
                                                            <option value="SOBREMADUREZ">SOBREMADUREZ</option>
                                                            <option value="SOBREMADUREZ INTERNA">SOBREMADUREZ INTERNA</option>
                                                            <option value="DAÑO MECANICO">DAÑO MECANICO</option>
                                                            <option value="DAÑO QUIMICO">DAÑO QUIMICO</option>
                                                            <option value="OTROS CONDICIÓN">OTROS CONDICIÓN</option>

                                                            <!--Otros-->
                                                            <option value="BRIX">BRIX</option>
                                                            <option value="PRESIONES">PRESIONES</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <br>
                                    <div class="separator separator-dotted border-secondary my-1"></div>

                                    <div class="row">
                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                            <button type="submit" class="btn outline-2 mt-2">
                                                Actualizar Imágenes <i class="fa-solid fa-floppy-disk ml-1"></i>
                                            </button>
                                        </div>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </section>
                 @endif

                  <!--Modal Imágenes-->
                  @include('Includes.Peras.Procesos.ModalesImagenes')

            </div>
        </div>



    </div>
</div>

















@endsection


@section('js')
<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>

<!--Select Dinamic Procesos-->
<script src="{{ asset('js/SelectDinamic/Inspecciones.js') }}"></script>

<!--Proceso JS-->
<script src="{{ asset('js/Peras/ProcesosPeras.js') }}"></script>

<!--Pesos Js-->
<script src="{{ asset('js/Peras/ProcesosPerasPesos.js') }}"></script>







<script>
    $( "#buttonToggle" ).on( "click", function() {
       $( "#sectionNormas" ).toggle(300);
    } );
</script>


<script>
    function confirmPesoCaja(e) {

        let pesoNeto = parseInt(document.getElementById("peso_neto").value);
        let contador = 0;
        while(pesoNeto >= 1){
            contador = contador+1;
            pesoNeto = pesoNeto/10;
        }


        if(contador < 4 || contador < 0){
            document.getElementById("avisoPesoNeto").innerHTML="<h5 class='fs-8 text-danger'>Atención! tu peso neto no es correcto, favor revisa tu información</h5>";
            document.getElementById("peso_neto").style.borderColor = "red";
        } else if(contador >= 4) {
            document.getElementById("avisoPesoNeto").innerHTML="";
            document.getElementById("peso_neto").style.borderColor = "green";
        } else if(contador == 0) {
            document.getElementById("avisoPesoNeto").innerHTML="";
            document.getElementById("peso_neto").style.borderColor = "green";
        }

    }
</script>


<script>
    function confirmIndicesMadurez(e){
        $('.indicesMadurez').each(function() {

            var valorIndicesMadurez = $(this).val();

            if(valorIndicesMadurez != ""){

                if (valorIndicesMadurez < 30 && $.isNumeric(valorIndicesMadurez)) {

                $(this).css('border-color', 'green');
                return true;

                } else {

                    Swal.fire({
                        icon: 'error',
                        html: '<b>Atención!</b> tus presiones o brix ingresados estan con errores, favor revisa tu información',
                    })

                    $(this).css('border-color', 'red');
                    e.preventDefault();

                }

            } else {

                if (valorIndicesMadurez < 30) {
                return true;

                } else {

                    Swal.fire({
                        icon: 'error',
                        html: '<b>Atención!</b> tus presiones o brix ingresados estan con errores, favor revisa tu información',
                    })

                    $(this).css('border-color', 'red');
                    e.preventDefault();
                }

            }

        });

    }
</script>




<!--PLU-->
<script>
    $(document).ready(function() {

    $('#posee_plu').on('change', function() {

        var poseePLU = $(this).val();

        if(poseePLU == 'NO'){
            $('#numero_plu').hide(400);
            $('#numero_plu_2').prop('required', false);
        } else{
            $('#numero_plu_2').prop('required', true);
            $('#numero_plu').show(400);
        }


    });
});

</script>



<script>
    $("#kt_datepicker_3").flatpickr({
        enableTime: true,
    });
</script>





<!--Validacion-->
@if (session('ValidacionEmbalaje') == 'ok')

<script>
    Swal.fire({
            text: "Lo sentimos, el embalaje que estan indicando ya existe revisa tu información",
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
    window.onload=MuestraProcesosPeras();
</script>


<script>
    window.onload=MuestraPesosPeras();
</script>





@endsection

