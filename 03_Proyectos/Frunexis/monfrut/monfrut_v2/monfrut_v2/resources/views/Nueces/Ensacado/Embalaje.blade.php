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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">{{ $procesos->codigo }} | N° PROCESO: {{ $procesos->proceso }} | {{ $procesos->productor }} | CSG: {{ $procesos->csg }} | {{ $procesos->especie }} | {{ $procesos->variedad }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('nueces.ensacado.index') }}" class="text-muted text-hover-primary">Procesos</a>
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
                    @include('Includes.Nueces.Ensacado.HeaderInforme')
               </div>


                <section class="mt-3">
                    <div class="card no-border shadow">
                        <div class="card-body">


                         <!--Botones y notas-->
                        <section>
                            <div class="row">
                                <!--Botones-->
                                <div class="col-12 col-md-5 col-lg-5 col-xl-5 mb-4">

                                    <div class="row">
                                        <!--Crear Muestra-->
                                        <div class="col-5 col-md-6 col-lg-6 col-xl-4">
                                            <div style="cursor: pointer" class="text-center pt-6 pb-6 text-input button-informes Form-Muestras mt-2" data-bs-toggle="modal" data-bs-target="#agregarMuestras" onclick="MuestraProcesosNueces();">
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
                                                    <div style="cursor: pointer; padding-top:10px; padding-bottom:10px" class="text-center text-input button-informes-2" data-bs-toggle="modal" data-bs-target="#agregarImagenes">
                                                        <div class="d-flex justify-content-center d-flex align-items-center">
                                                            <div><img src="{{ asset('img/svg/add_image.png') }}" width="24px" alt=""></div>
                                                            <div class="ms-3"><h3 class="fs-8">IMAGENES</h3></div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-12 col-md-12 col-lg-12 col-xl-12 mt-2">
                                                    <div style="cursor: pointer; padding-top:10px; padding-bottom:10px" class="text-center text-input button-informes-2" data-bs-toggle="modal" data-bs-target="#agregarPesos">
                                                        <div class="d-flex justify-content-center d-flex align-items-center">
                                                            <div><img src="{{ asset('img/svg/pesos_3.png') }}" width="25px"  alt=""></div>
                                                            <div class="ms-3"><h3 class="fs-8">CONTROL PESOS</h3></div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-12 col-md-12 col-lg-12 col-xl-12 mt-2">
                                                    <div style="cursor: pointer; padding-top:10px; padding-bottom:10px" class="text-center text-input button-informes-2" data-bs-toggle="modal" data-bs-target="#modalAnalisisSemilla">
                                                        <div class="d-flex justify-content-center d-flex align-items-center">
                                                            <div><img src="{{ asset('img/svg/nuez.png') }}" width="25px" alt=""></div>
                                                            <div class="ms-3"><h3 class="fs-8">ANALISIS SEMILLA</h3></div>
                                                        </div>
                                                    </div>
                                                </div>

                                                  <!--Modal Pesos-->
                                                 @include('Includes.Nueces.Ensacado.ModalPesos')

                                            </div>
                                        </div>
                                    </div>
                                </div>

                                 <!--MODAL ANALISIS SEMILLA-->
                                 @include('Includes.Nueces.Ensacado.modalAnalisisSemilla')

                                <!--Modal Muestras-->
                                @include('Includes.Nueces.Ensacado.ModalMuestras')


                                <!--Nota Inspección-->
                                <div class="col-12 col-md-7 col-lg-7 col-xl-7">

                                    <div class="row">
                                        <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-3">
                                            <div class="text-center">
                                                <div class="d-flex justify-content-center">
                                                    <div  class="text-gray-800 text-hover-primary fs-7 fw-bold">NOTA INSPECCION</div>
                                                </div>

                                                <div class="d-flex justify-content-center flex-column">

                                                    <div class="fw-bold text-center animate__animated animate__fadeInUp">
                                                        @if ($embalajeSelect->nota_muestra == 'A')
                                                            <div style="font-size: 45px; color: #007000">{{ $embalajeSelect->nota_muestra }}</div>
                                                        @elseif($embalajeSelect->nota_muestra == 'B')
                                                            <div style="font-size: 45px; color: #f6d547">{{ $embalajeSelect->nota_muestra }}</div>
                                                        @elseif($embalajeSelect->nota_muestra == 'C')
                                                            <div style="font-size: 45px; color: #de5c1c">{{ $embalajeSelect->nota_muestra }}</div>
                                                        @elseif($embalajeSelect->nota_muestra == '')
                                                            <div style="font-size: 45px; color: #007000">A</div>
                                                        @endif
                                                    </div>


                                                    @if ($embalajeSelect->nota_muestra != '')
                                                        <div class="mt-3">
                                                            <div><h3 class="fs-8">{{ $embalajeSelect->causal_muestra }}</h3></div>
                                                            <div><h3 class="fs-9 text-muted">CAUSA NOTA</h3></div>
                                                        </div>
                                                        @else
                                                        <div class="mt-3">
                                                            <div><h3 class="fs-8">NOTA ALTA</h3></div>
                                                            <div><h3 class="fs-9 text-muted">CAUSA NOTA</h3></div>
                                                        </div>
                                                    @endif

                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-8 col-lg-8 col-xl-8">

                                            <!--Tabs grafico notas-->
                                            <section >

                                                <h3 class="fs-7">CALIFICACIONES MUESTRAS</h3>
                                                <div class="separator separator-dotted border-secondary mb-3"></div>

                                               <!--Nota A-->
                                               @if ($PorACalidad > 0)
                                                <div class="d-flex align-items-center flex-column w-100 mb-5">
                                                        <div class="d-flex justify-content-between w-100 mt-auto">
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
                                                    <div class="d-flex align-items-center flex-column mt-2 w-100 mb-5">
                                                        <div class="d-flex justify-content-between w-100 mt-auto">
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
                                                        <div class="d-flex justify-content-between w-100 mt-auto">
                                                            <span class="fw-bolder fs-6 text-dark"><span style="color: #de5c1c">C</span></span>
                                                            <span class="fw-bold fs-7">{{ number_format($PorCCalidad, 1) }}%</span>
                                                        </div>
                                                        <div  class="h-10px mx-3 w-100 rounded border light-border-secondary">
                                                            <div class="rounded h-10px progress" role="progressbar" style="width: {{ number_format($PorCCalidad, 1) }}%; background-color:#de5c1c" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                                        </div>
                                                    </div>
                                                @endif
                                            </section>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </section>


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


                                 <!--Resumen Defectos-->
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
                                                            @foreach ($DefectsCriticalPoints as $defect=>$porcent)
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
                                                                    @foreach ($nombreInglesDefectos as $defect_2=>$defectoIngles)
                                                                        @if($defect_2 == $defect)
                                                                        <h5 class="fs-8 text-muted">{{ Str::upper($defectoIngles) }}</h5>
                                                                        @endif
                                                                    @endforeach
                                                                    {{-- <div><h3 class="fs-9 text-muted">DEFECTO DE CALIDAD</h3></div> --}}
                                                                </div>
                                                            @endif
                                                            @endforeach
                                                        </div>
                                                        <br>
                                                        <br>


                                                        <div class="row">

                                                            <!--TODOS LOS DEFECTOS-->
                                                            <div class="col-12 col-md-12 col-lg-6 col-xl-6">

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
                                                                        <h5 class="fs-8 ml-3">TODOS LOS DEFECTOS</h5>
                                                                    </div>
                                                                    <div class="separator separator-dotted border-secondary my-1"></div>
                                                                </div>
                                                                <br>

                                                                @foreach ($AllDefectos as $defect=>$porcent)
                                                                @if ($porcent == 0.0)
                                                                @else

                                                                <div class="d-flex justify-content-between px-3 mb-3">
                                                                    <div>
                                                                        <h3 class="fs-7">{{ Str::upper($defect) }}</h3>
                                                                        @foreach ($nombreInglesDefectos as $defect_2=>$defectoIngles)
                                                                            @if($defect_2 == $defect)
                                                                            <h5 class="fs-8 text-muted">{{ Str::upper($defectoIngles) }}</h5>
                                                                            @endif
                                                                        @endforeach
                                                                    </div>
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
                                        <th class="border"></th>
                                        <th class="border">Nota</th>
                                        <th class="border">Lote</th>
                                        <th class="border">Hora</th>
                                        <th class="border">Calibre</th>
                                        <th class="border">N° Frutos</th>
                                        <th class="border">Nota Apert.</th>
                                        <th class="border">Nota Emb.</th>
                                        <th class="border">Embalaje</th>
                                        <th class="border">Etiqueta</th>
                                        <th class="border">Categoría</th>
                                        <th class="border">N° Salida</th>
                                        <th class="border">Peso (Gr)</th>

                                        <!--Defectos-->
                                        <th class="border">Casco Abierto (%)</th>
                                        <th class="border">Nuez Quebrada (%)</th>
                                        <th class="border">Nuez Trizada (%)</th>
                                        <th class="border">Nuez Partida (%)</th>
                                        <th class="border">Mancha Leve (%)</th>
                                        <th class="border">Mancha Severa (%)</th>
                                        <th class="border">Pelón Adherido (%)</th>
                                        <th class="border">Cáscara Imperfecta (%)</th>
                                        <th class="border">Manchas Humedad (%)</th>
                                        <th class="border">Hongos (%)</th>
                                        <th class="border">Mancha Dorada Leve (%)</th>
                                        <th class="border">Mancha Dorada Severa (%)</th>
                                        <th class="border">Sobre Calibre (%)</th>
                                        <th class="border">Bajo Calibre (%)</th>
                                        <th class="border">Otros Defectos (%)</th>
                                        <th class="border">Sum. Defectos (%)</th>
                                        <th class="border">Observaciones</th>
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
                                                <a href="{{ route('nueces.ensacado.muestras.edit', $item->id) }}" class="d-flex justify-content-center">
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

                                            <!--Nota Muestra-->
                                            <td>
                                                @if ($item->nota_muestra == 'A')
                                                    <span style="background-color: #007000" class="badge badge-circle text-white badge-sm">{{ $item->nota_muestra }}</span>
                                                    @elseif ($item->nota_muestra == 'B')
                                                    <span style="background-color: #f6d547" class="badge badge-circle text-dark badge-sm">{{ $item->nota_muestra }}</span>
                                                    @elseif ($item->nota_muestra == 'C')
                                                    <span style="background-color: #de5c1c" class="badge badge-circle text-white badge-sm">{{ $item->nota_muestra }}</span>
                                                @endif
                                            </td>

                                            <td>{{ $item->lote }}</td>
                                            <td>{{ $item->hora }}</td>
                                            <td>{{ $item->calibre }}</td>
                                            <td>{{ $item->numero_frutos }}</td>
                                            <td>{{ Str::upper($item->nota_apertura) }}</td>
                                            <td>{{ Str::upper($item->nota_embalaje) }}</td>
                                            <td>{{ $item->embalaje }}</td>
                                            <td>{{ $item->etiqueta }}</td>
                                            <td>{{ $item->categoria }}</td>
                                            <td>{{ $item->numero_salida }}</td>
                                            <td>@if($item->peso_neto > 0) {{ number_format($item->peso_neto)}} @endif</td>

                                            <!--Defectos-->
                                            <td>{{ $item->casco_abierto_porcent }}</td>
                                            <td>{{ $item->nuez_quebrada_porcent }}</td>
                                            <td>{{ $item->nuez_trizada_porcent }}</td>
                                            <td>{{ $item->nuez_partida_porcent }}</td>
                                            <td>{{ $item->mancha_leve_porcent }}</td>
                                            <td>{{ $item->mancha_severa_porcent }}</td>
                                            <td>{{ $item->pelon_adherido_porcent }}</td>
                                            <td>{{ $item->cascara_imperfecta_porcent }}</td>
                                            <td>{{ $item->manchas_humedad_porcent }}</td>
                                            <td>{{ $item->hongos_porcent }}</td>
                                            <td>{{ $item->mancha_dorada_leve_porcent }}</td>
                                            <td>{{ $item->mancha_dorada_severa_porcent }}</td>
                                            <td>{{ $item->sobre_calibre_porcent }}</td>
                                            <td>{{ $item->bajo_calibre_porcent }}</td>
                                            <td>{{ $item->otros_defectos_porcent }}</td>
                                            <td>{{ $item->sum_defectos }}</td>
                                            <td>{{ $item->observaciones }}</td>

                                            <!--Eliminar-->
                                            <td class="px-3">
                                                <!--Eliminar-->
                                                <form  method="POST" class="Registro-delete" action="{{ route('nueces.ensacado.muestras.delete', $item->id) }}">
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


                <!--MUESTRAS ANALISIS SEMILLA-->
                @if ($analisisSemillasCount > 0)
                  <section class="mt-3">
                      <div class="card no-border shadow">
                          <div class="card-body">
                              <div class="row">
                                  <div class="col-12 col-sm-12 col-md-4 col-lg-4 col-xl-4 mb-4">
                                      <div class="d-flex">
                                          <span class="svg-icon svg-icon-4 svg-icon-success">
                                              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                              <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                              <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                              <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                              <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                              </svg>
                                          </span>
                                          <h5 class="ml-3 fs-7">MUESTRAS ANALISIS SEMILLA</h5>
                                      </div>
                                      <div style="width: 80%" class="separator separator-dotted border-secondary"></div>
                                      <br>
                                  </div>

                                  <div class="col-6 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-4">

                                    <div class="text-center">

                                        <div class="d-flex justify-content-center d-flex align-items-center">

                                            <div class="fw-bold text-center animate__animated animate__fadeInUp">
                                                @if ($embalajeSelect->calificacion_semillas == 'A')
                                                    <div style="font-size: 45px; color: #007000">{{ $embalajeSelect->calificacion_semillas }}</div>
                                                    <div><h3 class="fs-9 text-muted">NOTA SEMILLA</h3></div>
                                                @elseif($embalajeSelect->calificacion_semillas == 'C')
                                                    <div style="font-size: 45px; color: #de5c1c">{{ $embalajeSelect->calificacion_semillas }}</div>
                                                    <div><h3 class="fs-9 text-muted">NOTA SEMILLA</h3></div>
                                                @elseif($embalajeSelect->calificacion_semillas == '')
                                                    <div style="font-size: 45px; color: #007000">A</div>
                                                    <div><h3 class="fs-9 text-muted">NOTA SEMILLA</h3></div>
                                                @endif
                                            </div>


                                            @if ($embalajeSelect->calificacion_semillas != '')
                                                <div class="mt-3 ms-5">
                                                    <div><h3 class="fs-8">{{ $embalajeSelect->causal_calificacion_semillas }}</h3></div>
                                                    <div><h3 class="fs-9 text-muted">CAUSA NOTA</h3></div>
                                                </div>
                                            @endif

                                        </div>
                                    </div>
                                  </div>

                                  <div class="col-6 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-4 px-3 d-flex justify-content-end d-flex align-items-center">
                                      <button  class="btn btn-outline btn-outline-dashed btn-outline-info btn-active-light-info btn-sm" data-bs-toggle="modal" data-bs-target="#resumenDefectosSemillas">
                                          Resumen Semilla <i class="fa-solid fa-eye ml-2"></i>
                                      </button>
                                        <!--Modal-->
                                      <section>
                                          <div class="modal fade" tabindex="-1" id="resumenDefectosSemillas">
                                              <div class="modal-dialog modal-lg-2">
                                                  <div class="modal-content no-border">
                                                      <div style="height: 60px" class="modal-header no-border azul-tabla">
                                                          <h3 style="font-size: 12px" class="modal-title text-white">RESUMEN INSPECCION DE ANALISIS DE SEMILLA</h3>
                                                          <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                                              <i class="fa-solid fa-xmark"></i>
                                                          </div>
                                                      </div>

                                                      <div class="modal-body">


                                                          @foreach ($resumenAnalisisSemilla as $item)

                                                              <!--CALCULOS-->
                                                              @php

                                                              if($item->sum_peso_muestra > 0){
                                                                  $cascaraPorcentResum           =  $item->sum_peso_cascara*100/$item->sum_peso_muestra;
                                                                  $semillaPorcentResum           =  $item->sum_peso_semilla*100/$item->sum_peso_muestra;
                                                                  $mermaPorcentResum             =  $item->sum_peso_merma*100/$item->sum_peso_muestra;
                                                                  $totalMuestrasPorcentResum     =  $item->sum_peso_total*100/$item->sum_peso_muestra;


                                                              } else {
                                                                  $cascaraPorcentResum           =  0;
                                                                  $semillaPorcentResum           =  0;
                                                                  $mermaPorcentResum             =  0;
                                                                  $totalMuestrasPorcentResum     =  0;

                                                              }


                                                              //COLORES
                                                              if($item->sum_peso_semilla > 0){
                                                                  $extraLightPorcentResum      =  $item->sum_extra_light*100/$item->sum_numero_frutos;
                                                                  $LightPorcentResum           =  $item->sum_light*100/$item->sum_numero_frutos;
                                                                  $LightAmbarPorcentResum      =  $item->sum_light_ambar*100/$item->sum_numero_frutos;
                                                                  $AmbarPorcentResum           =  $item->sum_ambar*100/$item->sum_numero_frutos;
                                                                  $AmarillasPorcentResum       =  $item->sum_amarillas*100/$item->sum_numero_frutos;
                                                                  $totalColorPorcentResum      =  $item->sum_total_colores*100/$item->sum_numero_frutos;
                                                              } else {
                                                                  $extraLightPorcentResum      =  0;
                                                                  $LightPorcentResum           =  0;
                                                                  $LightAmbarPorcentResum      =  0;
                                                                  $AmbarPorcentResum           =  0;
                                                                  $AmarillasPorcentResum       =  0;
                                                                  $totalColorPorcentResum      =  0;
                                                              }

                                                              @endphp

                                                              <!--RESUMEN MUESTRAS-->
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
                                                                          <h5 class="fs-7 ml-3">RESUMEN MUESTRAS</h5>
                                                                      </div>
                                                                      <div class="separator separator-dotted border-secondary my-1"></div>
                                                                  </div>
                                                              </div>


                                                              <div class="row">

                                                                  <!--MUESTRAS-->
                                                                  <div class="col-6 col-md-3 col-lg-3 col-xl-3 text-center">
                                                                      <!--begin::Item-->
                                                                      <div class="d-flex justify-content-center">
                                                                          <div style="border: 2px solid #293249" class="d-flex flex-column flex-center h-100px w-100px h-lg-100px w-lg-100px m-3 bg-white rounded-circle shadow">
                                                                              <!--begin::Info-->
                                                                              <div class="mb-0">
                                                                                  <h3 class="fs-3">{{ number_format($cascaraPorcentResum, 1) }}%</h3>
                                                                              </div>
                                                                          </div>
                                                                      </div>
                                                                      <div class="mt-2"><h3 class="fs-7">CASCARA</h3></div>
                                                                      <div><h3 class="fs-9 text-muted">MUESTRAS</h3></div>
                                                                  </div>

                                                                  <div class="col-6 col-md-3 col-lg-3 col-xl-3 text-center">
                                                                      <!--begin::Item-->
                                                                      <div class="d-flex justify-content-center">
                                                                          <div style="border: 2px solid #293249" class="d-flex flex-column flex-center h-100px w-100px h-lg-100px w-lg-100px m-3 bg-white rounded-circle shadow">
                                                                              <!--begin::Info-->
                                                                              <div class="mb-0">
                                                                                  <h3 class="fs-3">{{ number_format($semillaPorcentResum, 1) }}%</h3>
                                                                              </div>
                                                                          </div>
                                                                      </div>
                                                                      <div class="mt-2"><h3 class="fs-7">SEMILLA</h3></div>
                                                                      <div><h3 class="fs-9 text-muted">MUESTRAS</h3></div>
                                                                  </div>

                                                                  <div class="col-6 col-md-3 col-lg-3 col-xl-3 text-center">
                                                                      <!--begin::Item-->
                                                                      <div class="d-flex justify-content-center">
                                                                          <div style="border: 2px solid #293249" class="d-flex flex-column flex-center h-100px w-100px h-lg-100px w-lg-100px m-3 bg-white rounded-circle shadow">
                                                                              <!--begin::Info-->
                                                                              <div class="mb-0">
                                                                                  <h3 class="fs-3">{{ number_format($mermaPorcentResum, 1) }}%</h3>
                                                                              </div>
                                                                          </div>
                                                                      </div>
                                                                      <div class="mt-2"><h3 class="fs-7">MERMA</h3></div>
                                                                      <div><h3 class="fs-9 text-muted">MUESTRAS</h3></div>
                                                                  </div>

                                                                  <div class="col-6 col-md-3 col-lg-3 col-xl-3 text-center">
                                                                      <!--begin::Item-->
                                                                      <div class="d-flex justify-content-center">
                                                                          <div style="border: 2px solid #293249" class="d-flex flex-column flex-center h-100px w-100px h-lg-100px w-lg-100px m-3 bg-white rounded-circle shadow">
                                                                              <!--begin::Info-->
                                                                              <div class="mb-0">
                                                                                  <h3 class="fs-3">{{ number_format($totalMuestrasPorcentResum, 1) }}%</h3>
                                                                              </div>
                                                                          </div>
                                                                      </div>
                                                                      <div class="mt-2"><h3 class="fs-7">TOTAL</h3></div>
                                                                      <div><h3 class="fs-9 text-muted">MUESTRAS</h3></div>
                                                                  </div>

                                                              </div>
                                                              <br>
                                                              <br>

                                                              <!--RESUMEN COLORES-->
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
                                                                          <h5 class="fs-7 ml-3">RESUMEN COLORES</h5>
                                                                      </div>
                                                                      <div class="separator separator-dotted border-secondary my-1"></div>
                                                                  </div>
                                                              </div>


                                                              <div class="row">

                                                                  <!--MUESTRAS-->
                                                                  <div class="col-6 col-md-3 col-lg-3 col-xl-3 text-center mb-4">
                                                                      <!--begin::Item-->
                                                                      <div class="d-flex justify-content-center">
                                                                          <div style="border: 2px solid #293249" class="d-flex flex-column flex-center h-100px w-100px h-lg-100px w-lg-100px m-3 bg-white rounded-circle shadow">
                                                                              <!--begin::Info-->
                                                                              <div class="mb-0">
                                                                                  <h3 class="fs-3">{{ number_format($extraLightPorcentResum, 1) }}%</h3>
                                                                              </div>
                                                                          </div>
                                                                      </div>
                                                                      <div class="mt-2"><h3 class="fs-7">EXTRA LIGHT</h3></div>
                                                                      <div><h3 class="fs-9 text-muted">COLORES</h3></div>
                                                                  </div>

                                                                  <div class="col-6 col-md-3 col-lg-3 col-xl-3 text-center mb-4">
                                                                      <!--begin::Item-->
                                                                      <div class="d-flex justify-content-center">
                                                                          <div style="border: 2px solid #293249" class="d-flex flex-column flex-center h-100px w-100px h-lg-100px w-lg-100px m-3 bg-white rounded-circle shadow">
                                                                              <!--begin::Info-->
                                                                              <div class="mb-0">
                                                                                  <h3 class="fs-3">{{ number_format($LightPorcentResum, 1) }}%</h3>
                                                                              </div>
                                                                          </div>
                                                                      </div>
                                                                      <div class="mt-2"><h3 class="fs-7">LIGHT</h3></div>
                                                                      <div><h3 class="fs-9 text-muted">COLORES</h3></div>
                                                                  </div>

                                                                  <div class="col-6 col-md-3 col-lg-3 col-xl-3 text-center mb-4">
                                                                      <!--begin::Item-->
                                                                      <div class="d-flex justify-content-center">
                                                                          <div style="border: 2px solid #293249" class="d-flex flex-column flex-center h-100px w-100px h-lg-100px w-lg-100px m-3 bg-white rounded-circle shadow">
                                                                              <!--begin::Info-->
                                                                              <div class="mb-0">
                                                                                  <h3 class="fs-3">{{ number_format($LightAmbarPorcentResum, 1) }}%</h3>
                                                                              </div>
                                                                          </div>
                                                                      </div>
                                                                      <div class="mt-2"><h3 class="fs-7">LIGHT AMBAR</h3></div>
                                                                      <div><h3 class="fs-9 text-muted">COLORES</h3></div>
                                                                  </div>

                                                                  <div class="col-6 col-md-3 col-lg-3 col-xl-3 text-center mb-4">
                                                                      <!--begin::Item-->
                                                                      <div class="d-flex justify-content-center">
                                                                          <div style="border: 2px solid #293249" class="d-flex flex-column flex-center h-100px w-100px h-lg-100px w-lg-100px m-3 bg-white rounded-circle shadow">
                                                                              <!--begin::Info-->
                                                                              <div class="mb-0">
                                                                                  <h3 class="fs-3">{{ number_format($AmbarPorcentResum, 1) }}%</h3>
                                                                              </div>
                                                                          </div>
                                                                      </div>
                                                                      <div class="mt-2"><h3 class="fs-7">AMBAR</h3></div>
                                                                      <div><h3 class="fs-9 text-muted">COLORES</h3></div>
                                                                  </div>

                                                                  <div class="col-6 col-md-3 col-lg-3 col-xl-3 text-center mb-4">
                                                                      <!--begin::Item-->
                                                                      <div class="d-flex justify-content-center">
                                                                          <div style="border: 2px solid #293249" class="d-flex flex-column flex-center h-100px w-100px h-lg-100px w-lg-100px m-3 bg-white rounded-circle shadow">
                                                                              <!--begin::Info-->
                                                                              <div class="mb-0">
                                                                                  <h3 class="fs-3">{{ number_format($AmarillasPorcentResum, 1) }}%</h3>
                                                                              </div>
                                                                          </div>
                                                                      </div>
                                                                      <div class="mt-2"><h3 class="fs-7">AMARILLAS</h3></div>
                                                                      <div><h3 class="fs-9 text-muted">COLORES</h3></div>
                                                                  </div>

                                                                  <div class="col-6 col-md-3 col-lg-3 col-xl-3 text-center mb-4">
                                                                      <!--begin::Item-->
                                                                      <div class="d-flex justify-content-center">
                                                                          <div style="border: 2px solid #293249" class="d-flex flex-column flex-center h-100px w-100px h-lg-100px w-lg-100px m-3 bg-white rounded-circle shadow">
                                                                              <!--begin::Info-->
                                                                              <div class="mb-0">
                                                                                  <h3 class="fs-3">{{ number_format($totalColorPorcentResum, 1) }}%</h3>
                                                                              </div>
                                                                          </div>
                                                                      </div>
                                                                      <div class="mt-2"><h3 class="fs-7">TOTAL</h3></div>
                                                                      <div><h3 class="fs-9 text-muted">COLORES</h3></div>
                                                                  </div>

                                                              </div>
                                                          @endforeach

                                                          <br>
                                                          <br>

                                                          <div class="row">

                                                            <!--TODOS LOS DEFECTOS-->
                                                            <div class="col-12 col-md-12 col-lg-6 col-xl-6">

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
                                                                        <h5 class="fs-8 ml-3">TODOS LOS DEFECTOS</h5>
                                                                    </div>
                                                                    <div class="separator separator-dotted border-secondary my-1"></div>
                                                                </div>
                                                                <br>

                                                                @foreach ($AllDefectosSemillas as $defect=>$porcent)
                                                                    @if ($porcent == 0.0)
                                                                    @else

                                                                    <div class="d-flex justify-content-between px-3 mb-3">
                                                                        <div>
                                                                            <h3 class="fs-7">{{ Str::upper($defect) }}</h3>
                                                                        </div>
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
                              <br>

                              <div class="table-responsive">
                                      <table id="Generic-4"  class="table table-row-bordered text-center table-hover border  no-wrap compact  gy-1 mb-5">
                                          <thead  class="azul-tabla text-white">
                                              <tr  class="fw-bold fs-7 text-center">
                                                  <th class="border"></th>
                                                  <th class="border"></th>
                                                  <th class="border">Hora</th>
                                                  <th class="border">Peso Muestra (Gr)</th>
                                                  <th class="border">N° Frutos</th>
                                                  <th class="border">Lote</th>
                                                  <th class="border">Salida</th>
                                                  <th class="border">Cáscara (%)</th>
                                                  <th class="border">Semilla (%)</th>
                                                  <th class="border">Merma (%)</th>
                                                  <th class="border">Total (%)</th>

                                                  <!--Defectos-->
                                                  <th class="border">Daño Insectos (%)</th>
                                                  <th class="border">Hongo Activo (%)</th>
                                                  <th class="border">Hongo Inactivo (%)</th>
                                                  <th class="border">Resecas Leves (%)</th>
                                                  <th class="border">Resecas Graves (%)</th>
                                                  <th class="border">Vanas (%)</th>
                                                  <th class="border">Manchas Leves (%)</th>
                                                  <th class="border">Manchas Graves (%)</th>
                                                  <th class="border">Mancha Naranja (%)</th>
                                                  <th class="border">Rancidez (%)</th>
                                                  <th class="border">Membrana Adherida (%)</th>
                                                  <th class="border">Total Defectos (%)</th>

                                                  <!--Colores-->
                                                  <th class="border">Extra Light (%)</th>
                                                  <th class="border">Light (%)</th>
                                                  <th class="border">Light Ámbar (%)</th>
                                                  <th class="border">Ámbar (%)</th>
                                                  <th class="border">Amarillas (%)</th>
                                                  <th class="border">Total Color (%)</th>
                                                  <th class="border">Observaciones</th>
                                                  <th class="border px-3"></th>
                                              </tr>
                                          </thead>
                                          <tbody class="fs-7 text-center">
                                              @foreach ($analisisSemillasGet as $item)
                                                  <tr>
                                                      <!--Info General-->
                                                      <td><span style="display: none">{{ $item->id }}</span></td>

                                                      <!--Editar Muestra-->
                                                      <td>
                                                          <a href="{{ route('nueces.ensacado.analisisSemilla.edit', $item->id) }}" class="d-flex justify-content-center">
                                                              <span class="svg-icon svg-icon-2 svg-icon-primary">
                                                                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                  <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="currentColor"/>
                                                                  <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="currentColor"/>
                                                                  </svg>
                                                              </span>
                                                          </a>
                                                      </td>

                                                      <td>{{ $item->hora }}</td>
                                                      <td>{{ number_format($item->peso_muestra, 1) }}</td>
                                                      <td>{{ number_format($item->numero_frutos) }}</td>
                                                      <td>{{ $item->lote }}</td>
                                                      <td>{{ $item->numero_salida }}</td>
                                                      <td>{{ $item->peso_cascara_porcent }}</td>
                                                      <td>{{ $item->peso_semilla_porcent }}</td>
                                                      <td>{{ $item->peso_merma_porcent }}</td>
                                                      <td>{{ $item->peso_total_porcent }}</td>

                                                      <!--Defectos-->
                                                      <td>{{ $item->dano_insectos_porcent }}</td>
                                                      <td>{{ $item->hongo_activo_porcent }}</td>
                                                      <td>{{ $item->hongo_inactivo_porcent }}</td>
                                                      <td>{{ $item->resecas_leves_porcent }}</td>
                                                      <td>{{ $item->resecas_graves_porcent }}</td>
                                                      <td>{{ $item->vanas_porcent }}</td>
                                                      <td>{{ $item->manchas_leves_semilla_porcent }}</td>
                                                      <td>{{ $item->manchas_graves_porcent }}</td>
                                                      <td>{{ $item->mancha_naranja_porcent }}</td>
                                                      <td>{{ $item->rancidez_porcent }}</td>
                                                      <td>{{ $item->membrana_adherida_porcent }}</td>
                                                      <td>{{ $item->total_defectos_porcent }}</td>

                                                      <!--Colores-->
                                                      <td>{{ $item->extra_light_porcent }}</td>
                                                      <td>{{ $item->light_porcent }}</td>
                                                      <td>{{ $item->light_ambar_porcent }}</td>
                                                      <td>{{ $item->ambar_porcent }}</td>
                                                      <td>{{ $item->amarillas_porcent }}</td>
                                                      <td>{{ $item->total_colores_porcent }}</td>
                                                      <td>{{ $item->observaciones }}</td>

                                                      <!--Eliminar-->
                                                      <td class="px-3">
                                                          <!--Eliminar-->
                                                          <form  method="POST" class="Registro-delete" action="{{ route('nueces.ensacado.analisisSemilla.delete', $item->id) }}">
                                                              @csrf
                                                              @method('delete')

                                                              <!--Input Hideen-->
                                                            <input type="hidden" name="proceso_id" value="{{ $procesos->id }}">
                                                            <input type="hidden" name="embalaje_id" value="{{ $embalajeSelect->id }}">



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
                                                        <a href="{{ route('nueces.ensacado.pesosEnvases.edit', $item->id) }}" class="d-flex justify-content-center">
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
                                                        <form  method="POST" class="Registro-delete" action="{{ route('nueces.ensacado.pesosEnvases.delete', $item->id) }}">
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
                                            <span class="svg-icon svg-icon-2 svg-icon-success">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                                </svg>
                                            </span>
                                            <h5 class="ml-3 fs-6">IMAGENES EN PROCESO</h5>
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

                                <form action="{{ route('nueces.ensacado.imagenes.update') }}" class="Update-registro" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')

                                    <div class="row mt-4">
                                        @foreach ($imagenes as $item)
                                            <div class="col-12 col-md-3 col-lg-2 col-xl-2 mb-5">

                                                <div>
                                                    <input type="hidden" name="imagen[]" value="{{ $item->id }}">

                                                    <div class="text-center">
                                                        <a href="{{ $imgInspecciones }}{{ $item->imagenes }}" data-caption="{{ $item->descripcion }}"  class="fancybox imagen" data-fancybox="gallery1">
                                                            <img  src="{{ $imgInspecciones }}{{ $item->imagenes }}" class="shadow pull-up imagenes" alt="">
                                                        </a>

                                                        <select style="height: 40px" class="form-select form-select-solid border border-secondary mt-2 text-center" name="descripcion[]" data-control="select2" data-placeholder="Seleccione Nombre" data-allow-clear="true" required="">
                                                            <option value="{{ $item->descripcion }}">{{ $item->descripcion }}</option>
                                                            <option value="APARIENCIA PALLET">APARIENCIA PALLET</option>
                                                            <option value="TRAZABILIDAD">TRAZABILIDAD</option>
                                                            <option value="APARIENCIA DE APERTURA">APARIENCIA DE APERTURA</option>
                                                            <option value="PESO NETO">PESO NETO</option>
                                                            <option value="APARIENCIA">APARIENCIA</option>

                                                            <!--DEFECTOS-->
                                                            <option value="CASCO ABIERTO">CASCO ABIERTO</option>
                                                            <option value="NUEZ QUEBRADA">NUEZ QUEBRADA</option>
                                                            <option value="NUEZ TRIZADA">NUEZ TRIZADA</option>
                                                            <option value="NUEZ PARTIDA">NUEZ PARTIDA</option>
                                                            <option value="MANCHAS LEVES">MANCHAS LEVES</option>
                                                            <option value="MANCHAS GRAVES">MANCHAS GRAVES</option>
                                                            <option value="PELON ADHERIDO">PELON ADHERIDO</option>
                                                            <option value="CASCARA IMPERFECTA">CASCARA IMPERFECTA</option>
                                                            <option value="MANCHAS HUMEDAD">MANCHAS HUMEDAD</option>
                                                            <option value="HONGOS">HONGOS</option>
                                                            <option value="MANCHA DORADA LEVE">MANCHA DORADA LEVE</option>
                                                            <option value="MANCHA DORADA SEVERA">MANCHA DORADA SEVERA</option>
                                                            <option value="SOBRE CALIBRE">SOBRE CALIBRE</option>
                                                            <option value="BAJO CALIBRE">BAJO CALIBRE</option>
                                                            <option value="OTROS DEFECTOS">OTROS DEFECTOS</option>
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
                  @include('Includes.Nueces.Ensacado.ModalesImagenes')

            </div>
        </div>



    </div>
</div>

















@endsection


@section('js')
<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>
<!--Proceso JS-->
<script src="{{ asset('js/Nueces/ProcesoNueces.js') }}"></script>

<!--Pesos Js-->
<script src="{{ asset('js/Nueces/ProcesosNuecesPesos.js') }}"></script>

<!--ANALISIS SEMILLAS JS-->
<script src="{{ asset('js/Nueces/ProcesoAnalisisSemilla.js') }}?v=2.0.2"></script>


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
    $( "#buttonToggle" ).on( "click", function() {
       $( "#sectionNormas" ).toggle(300);
    } );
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
            text: "Lo sentimos este embalaje ya se encuentra registrado en tu informe, revisa tu información",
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
    window.onload=MuestraProcesosNueces();
</script>

<script>
    window.onload=MuestraPesosNueces();
</script>

<script>
    window.onload=MuestraAnalisisSemillas();
</script>



@endsection

