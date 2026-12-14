@extends('plantillas.Plataforma')
@section('content')

@php
    use App\Models\Cerezas\Recepciones\CerezasRecepcionBrix;
    use App\Models\Cerezas\Recepciones\CerezasRecepcionCalibre;
    use App\Models\Cerezas\Recepciones\CerezasRecepcionColor;
    use App\Models\Cerezas\Recepciones\CerezasRecepcionFirmeza;
    use App\Models\Cerezas\Recepciones\CerezasRecepcionTemperatura;
@endphp

<link rel="stylesheet" href="{{ asset('css/SpinnerDescarga.css')}}">


<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">


            <!--begin::Toolbar container-->
            <div id="kt_app_toolbar_container" class="app-container  d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-5 flex-column justify-content-center my-0">CONSOLIDADO RECEPCIONES | {{ $exportadora->nombre }} | {{ $especie->nombre }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('home') }}" class="text-muted text-hover-primary">Home</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Consolidado</li>
                    </ul>
                </div>
            </div>

            <!--end::Toolbar container-->
        </div>

        <!--end::Toolbar-->
        <!--begin::Content-->



        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container">

                <div class="card no-border shadow">
                    <div class="card-body">


                       <!--Busqueda avanzada-->
                       <section>
                        <div class="row">
                            <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                <div class="animate__animated animate__fadeInLeft">
                                    <img src="{{ asset('img/logo/logo.png') }}" width="120px" height="70px" alt="">
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3 d-flex justify-content-end d-flex align-items-center">
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <button class="btn btn-outline btn-outline-dashed btn-outline-primary btn-active-light-primary btn-sm" id="buttonToggle">
                                        Filtro avanzado
                                        <span class="svg-icon svg-icon-2">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M21.7 18.9L18.6 15.8C17.9 16.9 16.9 17.9 15.8 18.6L18.9 21.7C19.3 22.1 19.9 22.1 20.3 21.7L21.7 20.3C22.1 19.9 22.1 19.3 21.7 18.9Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M11 20C6 20 2 16 2 11C2 6 6 2 11 2C16 2 20 6 20 11C20 16 16 20 11 20ZM11 4C7.1 4 4 7.1 4 11C4 14.9 7.1 18 11 18C14.9 18 18 14.9 18 11C18 7.1 14.9 4 11 4ZM8 11C8 9.3 9.3 8 11 8C11.6 8 12 7.6 12 7C12 6.4 11.6 6 11 6C8.2 6 6 8.2 6 11C6 11.6 6.4 12 7 12C7.6 12 8 11.6 8 11Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                    </button>


                                    <button class="btn btn-outline btn-outline-dashed btn-outline-success btn-active-light-success btn-sm" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                        Otras Descargas
                                        <img src="{{ asset('img/svg/excel.png') }}" width="18px" alt="">
                                    </button>
                                    <!--begin::Menu 3-->
                                    <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg-light-primary fw-semibold w-200px py-3" data-kt-menu="true">
                                        <!--begin::Heading-->
                                        <div class="menu-item px-3">
                                            <div class="menu-content text-muted pb-2 px-3 fs-7 text-uppercase">DESCARGAS</div>
                                        </div>

                                        <!--SOLIDOS SOLUBLES-->
                                        <div class="menu-item px-3">

                                            <form action="{{ route('cerezas.recepciones.consolidados.RecepcionBrixExcel') }}" class="aviso-Descarga-Brix" method="GET" id="form-data">
                                                @csrf

                                                <!--Input Hidden-->
                                                <input type="hidden" name="url" value="{{ $DescargaConsolidadosCerezas }}">
                                                <input type="hidden" name="start_date" value="{{ $fromDate }}">
                                                <input type="hidden" name="end_date" value="{{ $toDate }}">
                                                <input type="hidden" name="exportadora_id" value="{{ $exportadora->id }}">
                                                <input type="hidden" name="especie_id" value="{{ $especie->id }}">
                                                <input type="hidden" name="guia" value="{{ $RequestGuia }}">
                                                <input type="hidden" name="lote" value="{{ $RequestLote }}">
                                                <input type="hidden" name="productor_id" value="{{ $RequestProductores }}">
                                                <input type="hidden" name="csg" value="{{ $RequestCsg }}">
                                                <input type="hidden" name="variedad_id" value="{{ $RequestVariedades }}">
                                                <input type="hidden" name="codigo" value="{{ $RequestCodigo }}">

                                                <button type="submit" class="btn btn-active-primary fs-7 px-3 btn-block text-left">
                                                    SOLIDOS SOLUBLES
                                                </button>
                                            </form>
                                        </div>

                                        <!--FIRMEZAS-->
                                        <div class="menu-item px-3">

                                            <form action="{{ route('cerezas.recepciones.consolidados.RecepcionFirmezaExcel') }}" class="aviso-Descarga-Firmezas" method="GET" id="form-data">
                                                @csrf

                                                <!--Input Hidden-->
                                                <input type="hidden" name="url" value="{{ $DescargaConsolidadosCerezas }}">
                                                <input type="hidden" name="start_date" value="{{ $fromDate }}">
                                                <input type="hidden" name="end_date" value="{{ $toDate }}">
                                                <input type="hidden" name="exportadora_id" value="{{ $exportadora->id }}">
                                                <input type="hidden" name="especie_id" value="{{ $especie->id }}">
                                                <input type="hidden" name="guia" value="{{ $RequestGuia }}">
                                                <input type="hidden" name="lote" value="{{ $RequestLote }}">
                                                <input type="hidden" name="productor_id" value="{{ $RequestProductores }}">
                                                <input type="hidden" name="csg" value="{{ $RequestCsg }}">
                                                <input type="hidden" name="variedad_id" value="{{ $RequestVariedades }}">
                                                <input type="hidden" name="codigo" value="{{ $RequestCodigo }}">

                                                <button type="submit" class="btn btn-active-primary fs-7 px-3 btn-block text-left">
                                                    FIRMEZAS
                                                </button>
                                            </form>
                                        </div>

                                        <!--TEMPERATURAS-->
                                        <div class="menu-item px-3">

                                            <form action="{{ route('cerezas.recepciones.consolidados.RecepcionTemperaturasExcel') }}" class="aviso-Descarga-Temperaturas" method="GET" id="form-data">
                                                @csrf

                                                <!--Input Hidden-->
                                                <input type="hidden" name="url" value="{{ $DescargaConsolidadosCerezas }}">
                                                <input type="hidden" name="start_date" value="{{ $fromDate }}">
                                                <input type="hidden" name="end_date" value="{{ $toDate }}">
                                                <input type="hidden" name="exportadora_id" value="{{ $exportadora->id }}">
                                                <input type="hidden" name="especie_id" value="{{ $especie->id }}">
                                                <input type="hidden" name="guia" value="{{ $RequestGuia }}">
                                                <input type="hidden" name="lote" value="{{ $RequestLote }}">
                                                <input type="hidden" name="productor_id" value="{{ $RequestProductores }}">
                                                <input type="hidden" name="csg" value="{{ $RequestCsg }}">
                                                <input type="hidden" name="variedad_id" value="{{ $RequestVariedades }}">
                                                <input type="hidden" name="codigo" value="{{ $RequestCodigo }}">

                                                <button type="submit" class="btn btn-active-primary fs-7 px-3 btn-block text-left">
                                                    TEMPERATURAS
                                                </button>
                                            </form>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <br>

                        <!--Busqueda Filtro-->
                        <div class="row">
                            <div class="col-12">
                                <section style="display: none" id="SectionToggle">
                                    <form action="{{ route('cerezas.recepciones.consolidados') }}" class="" method="GET">
                                        @csrf

                                         <!--Input Hidden-->
                                         <input type="hidden" name="exportadora_id" value="{{ $exportadora->id }}">
                                         <input type="hidden" name="especie_id" value="{{ $especie->id }}">

                                         <div class="row">
                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                <div class="form-group text-input">
                                                    <label>Desde</label>
                                                    <input type="date" name="start_date" id="start_date" class="form-control form-control-sm form-control-solid border-secondary">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                <div class="form-group text-input">
                                                    <label>Hasta</label>
                                                    <input type="date" name="end_date" id="end_date" class="form-control form-control-sm form-control-solid border-secondary">
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                <div class="form-group text-input">
                                                    <label>N° Guía</label>
                                                    <input type="text" name="guia" class="form-control form-control-sm form-control-solid border-secondary SPC" placeholder="Indique un N°">
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                <div class="form-group text-input">
                                                    <label>N° Lote</label>
                                                    <input type="text" name="lote" class="form-control form-control-sm form-control-solid border-secondary SPC" placeholder="Indique un N°">
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                <div class="form-group text-input">
                                                    <label>Productor</label>
                                                    <select class="form-select form-select-sm form-select-solid border-secondary" name="productor_id" id="productor_id_2"   data-placeholder="Seleccione Productor" data-allow-clear="true" data-control="select2">
                                                        <option></option>
                                                        @foreach ($productores as $item)
                                                            <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                <div class="form-group text-input">
                                                    <label>CSG</label>
                                                    <input type="text" name="csg" class="form-control form-control-sm form-control-solid border-secondary" placeholder="Indique CSG">
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                <div class="form-group text-input">
                                                    <label>Variedad</label>
                                                    <select class="form-select form-select-sm form-select-solid border-secondary" name="variedad_id"   data-placeholder="Seleccione Variedad" data-allow-clear="true" data-control="select2">
                                                        <option></option>
                                                        @foreach ($variedades as $item)
                                                            <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                <div class="form-group">
                                                    <label>Exportadora</label>
                                                    <select class="form-select form-select-sm form-select-solid border-secondary" name="exportadora_id"  aria-label="Select example" required="">
                                                        <option value="{{ $exportadora->id }}">{{ $exportadora->nombre }}</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                <div class="form-group text-input">
                                                    <label>Código</label>
                                                    <input type="text" name="codigo" class="form-control form-control-sm form-control-solid border-secondary" placeholder="Indique Código">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="separator separator-dotted border-secondary my-5"></div>
                                        <div class="row">
                                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                                <button type="submit" class="btn outline-2 mt-2 btn-sm" id="buttonFilter">
                                                    Buscar
                                                    <span class="svg-icon svg-icon-2">
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M21.7 18.9L18.6 15.8C17.9 16.9 16.9 17.9 15.8 18.6L18.9 21.7C19.3 22.1 19.9 22.1 20.3 21.7L21.7 20.3C22.1 19.9 22.1 19.3 21.7 18.9Z" fill="currentColor"/>
                                                        <path opacity="0.3" d="M11 20C6 20 2 16 2 11C2 6 6 2 11 2C16 2 20 6 20 11C20 16 16 20 11 20ZM11 4C7.1 4 4 7.1 4 11C4 14.9 7.1 18 11 18C14.9 18 18 14.9 18 11C18 7.1 14.9 4 11 4ZM8 11C8 9.3 9.3 8 11 8C11.6 8 12 7.6 12 7C12 6.4 11.6 6 11 6C8.2 6 6 8.2 6 11C6 11.6 6.4 12 7 12C7.6 12 8 11.6 8 11Z" fill="currentColor"/>
                                                        </svg>
                                                    </span>
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </section>
                            </div>
                        </div>
                    </section>
                        <br>


                         <!--Tabla-->
                         <section>
                            <div class="scroll-table">
                                <table id="Consolidados" class="table table-row-bordered text-center table-hover table-responsive no-wrap compact  gy-1 mb-5">
                                    <thead class="azul-tabla text-white">
                                        <tr  class="fw-bold fs-7 text-center">
                                            <td class="text-center border px-2"><span style="display: none">ID</span></td>
                                            <td class="text-center border px-2">Temporada</td>
                                            <td class="text-center border px-2">Nota Segregación</td>
                                            <td class="text-center border px-2">Código</td>
                                            <td class="text-center border px-2">Tipo</td>
                                            <td class="text-center border px-2">Exportadora</td>
                                            <td class="text-center border px-2">Productor</td>
                                            <td class="text-center border px-2">Campo</td>
                                            <td class="text-center border px-2">CSG</td>
                                            <td class="text-center border px-2">SDP</td>
                                            <td class="text-center border px-2">Cuartel</td>
                                            <td class="text-center border px-2">Especie</td>
                                            <td class="text-center border px-2">Variedad</td>
                                            <td class="text-center border px-2">Fecha Cosecha</td>
                                            <td class="text-center border px-2">Fecha Recepción</td>
                                            <td class="text-center border px-2">Fecha Inspección</td>
                                            <td class="text-center border px-2">Lote</td>
                                            <td class="text-center border px-2">Guía</td>
                                            <td class="text-center border px-2">Bins</td>
                                            <td class="text-center border px-2">Totes</td>
                                            <td class="text-center border px-2">Planta</td>
                                            <td class="text-center border px-2">Hidrocooler</td>
                                            <td class="text-center border px-2">Inspector</td>

                                            <!--Calidad-->
                                            <td class="text-center border px-2">Peso Muestra (Grs)</td>
                                            <td class="text-center border px-2">Falta de Color (%)</td>
                                            <td class="text-center border px-2">Deformes (%)</td>
                                            <td class="text-center border px-2">Frutos Dobles (%)</td>
                                            <td class="text-center border px-2">Golpe de Sol (%)</td>
                                            <td class="text-center border px-2">Manchas (%)</td>
                                            <td class="text-center border px-2">Precalibre (%)</td>
                                            <td class="text-center border px-2">Russet (%)</td>
                                            <td class="text-center border px-2">Sutura Completa (%)</td>
                                            <td class="text-center border px-2">Dto. Extra (%)</td>
                                            <td class="text-center border px-2">Nombre Dto. Extra</td>
                                            <td class="text-center border px-2">Otros Calidad (%)</td>
                                            <td class="text-center border px-2">Sum. Calidad (%)</td>

                                            <!--Condicion-->
                                            <td class="text-center border px-2">Ausencia Pedicelo (%)</td>
                                            <td class="text-center border px-2">Chanchito Blanco (%)</td>
                                            <td class="text-center border px-2">Daño Insectos (%)</td>
                                            <td class="text-center border px-2">Daño Pájaros (%)</td>
                                            <td class="text-center border px-2">Daño Polillas (%)</td>
                                            <td class="text-center border px-2">Daño Tijeretas (%)</td>
                                            <td class="text-center border px-2">Daño por Trips (%)</td>
                                            <td class="text-center border px-2">Drosophila (%)</td>
                                            <td class="text-center border px-2">Deshidratación (%)</td>
                                            <td class="text-center border px-2">Deshi. Pedicelo (%)</td>
                                            <td class="text-center border px-2">Escamas (%)</td>
                                            <td class="text-center border px-2">Frutos Blandos (%)</td>
                                            <td class="text-center border px-2">Heridas Abiertas (%)</td>
                                            <td class="text-center border px-2">Heridas Cicatrizadas (%)</td>
                                            <td class="text-center border px-2">Machucones (%)</td>
                                            <td class="text-center border px-2">Partiduras (%)</td>
                                            <td class="text-center border px-2">Piel de Lagarto (%)</td>
                                            <td class="text-center border px-2">Pitting (%)</td>
                                            <td class="text-center border px-2">Pudrición (%)</td>
                                            <td class="text-center border px-2">Residuos (%)</td>
                                            <td class="text-center border px-2">Otros Condición (%)</td>
                                            <td class="text-center border px-2">Sum. Condicion (%)</td>

                                            <!--Otros-->
                                            <td class="text-center border px-2">Exportable (%)</td>
                                            <td class="text-center border px-2">Comercial (%)</td>

                                            <!--Calibres-->
                                            @foreach ($calibres as $item)
                                                <td class="text-center border px-2">{{ $item->nombre }} - (%)</td>
                                            @endforeach

                                             <!--Colores-->
                                             @foreach ($colores as $item)
                                                <td class="text-center border px-2">{{ $item->nombre }} - (%)</td>
                                             @endforeach

                                             <!--Parametros-->
                                             <td class="text-center border px-2">AVG Brix</td>
                                             <td class="text-center border px-2">MÁX Brix</td>
                                             <td class="text-center border px-2">MÍN Brix</td>
                                             <td class="text-center border px-2">AVG Firmezas</td>
                                             <td class="text-center border px-2">MÁX Firmezas</td>
                                             <td class="text-center border px-2">MÍN Firmezas</td>
                                             <td class="text-center border px-2">AVG T°</td>
                                             <td class="text-center border px-2">MÁX T°</td>
                                             <td class="text-center border px-2">MÍN T°</td>
                                        </tr>
                                    </thead>
                                    <tbody class="fs-7 text-center gy-4">
                                        @foreach ($recepciones as $item)

                                        @php
                                            //Brix
                                            $avgBrix            = CerezasRecepcionBrix::where('recepcion_id', $item->recepcion_id)->where('numero', $item->numero)->where('brix', '>', 0)->avg('brix');
                                            $minBrix            = CerezasRecepcionBrix::where('recepcion_id', $item->recepcion_id)->where('numero', $item->numero)->where('brix', '>', 0)->min('brix');
                                            $maxBrix            = CerezasRecepcionBrix::where('recepcion_id', $item->recepcion_id)->where('numero', $item->numero)->where('brix', '>', 0)->max('brix');

                                            //Firmezas
                                            $avgFirmezas        = CerezasRecepcionFirmeza::where('recepcion_id', $item->recepcion_id)->where('numero', $item->numero)->where('firmeza', '>', 0)->avg('firmeza');
                                            $minFirmezas        = CerezasRecepcionFirmeza::where('recepcion_id', $item->recepcion_id)->where('numero', $item->numero)->where('firmeza', '>', 0)->min('firmeza');
                                            $maxFirmezas        = CerezasRecepcionFirmeza::where('recepcion_id', $item->recepcion_id)->where('numero', $item->numero)->where('firmeza', '>', 0)->max('firmeza');

                                            //Temperaturas
                                            $avgTemperaturas    = CerezasRecepcionTemperatura::where('recepcion_id', $item->recepcion_id)->where('numero', $item->numero)->where('temperatura', '>', 0)->avg('temperatura');
                                            $minTemperatura     = CerezasRecepcionTemperatura::where('recepcion_id', $item->recepcion_id)->where('numero', $item->numero)->where('temperatura', '>', 0)->min('temperatura');
                                            $maxTemperatura     = CerezasRecepcionTemperatura::where('recepcion_id', $item->recepcion_id)->where('numero', $item->numero)->where('temperatura', '>', 0)->max('temperatura');
                                        @endphp

                                            <tr>
                                                <td><span style="display: none">{{ $item->id }}</span></td>
                                                <td>{{ $item->temporada }}</td>
                                                <td>{{ $item->nota_segregacion }}</td>
                                                <td>{{ $item->codigo }}</td>
                                                <td>{{ $item->tipo }}</td>
                                                <td>{{ $item->exportadora }}</td>
                                                <td>{{ $item->productor }}</td>
                                                <td>{{ $item->campo }}</td>
                                                <td>{{ $item->csg }}</td>
                                                <td>{{ $item->sdp }}</td>
                                                <td>{{ $item->Recepcion->cuartel }}</td>
                                                <td>{{ $item->especie }}</td>
                                                <td>{{ $item->variedad }}</td>
                                                <td>{{ $item->fecha_cosecha->format('d-m-Y') }}</td>
                                                <td>{{ $item->fecha_recepcion->format('d-m-Y') }}</td>
                                                <td>{{ $item->fecha_inspeccion->format('d-m-Y') }}</td>
                                                <td>{{ $item->lote }}</td>
                                                <td>{{ $item->guia }}</td>
                                                <td>{{ $item->bins }}</td>
                                                <td>{{ $item->totes }}</td>
                                                <td>{{ $item->planta }}</td>
                                                <td>{{ $item->Recepcion->hidrocooler }}</td>
                                                <td>{{ $item->Recepcion->inspector }}</td>

                                                <!--Calidad-->
                                                <td>{{ $item->peso_muestra }}</td>
                                                <td>{{ $item->falta_color_porcent }}</td>
                                                <td>{{ $item->deformes_porcent }}</td>
                                                <td>{{ $item->frutos_dobles_porcent }}</td>
                                                <td>{{ $item->golpe_sol_porcent }}</td>
                                                <td>{{ $item->manchas_porcent }}</td>
                                                <td>{{ $item->precalibre_porcent }}</td>
                                                <td>{{ $item->russet_porcent }}</td>
                                                <td>{{ $item->sutura_completa_porcent }}</td>
                                                <td>{{ $item->descuento_extra_porcent }}</td>
                                                <td>{{ $item->descuento_extra_nombre }}</td>
                                                <td>{{ $item->otros_calidad_porcent }}</td>
                                                <td>{{ $item->sum_calidad_porcent }}</td>

                                                <!--Condición-->
                                                <td>{{ $item->ausencia_pedicelo_porcent }}</td>
                                                <td>{{ $item->chanchito_blanco_porcent }}</td>
                                                <td>{{ $item->dano_insecto_porcent }}</td>
                                                <td>{{ $item->dano_pajaro_porcent }}</td>
                                                <td>{{ $item->dano_polilla_porcent }}</td>
                                                <td>{{ $item->dano_tijereta_porcent }}</td>
                                                <td>{{ $item->dano_trips_porcent }}</td>
                                                <td>{{ $item->dano_drosophila_porcent }}</td>
                                                <td>{{ $item->deshidratacion_porcent }}</td>
                                                <td>{{ $item->deshidratacion_pedicelo_porcent }}</td>
                                                <td>{{ $item->escama_porcent }}</td>
                                                <td>{{ $item->blandos_porcent }}</td>
                                                <td>{{ $item->heridas_porcent }}</td>
                                                <td>{{ $item->herida_cicatrizada_porcent }}</td>
                                                <td>{{ $item->machucon_porcent }}</td>
                                                <td>{{ $item->partiduras_porcent }}</td>
                                                <td>{{ $item->piel_lagarto_porcent }}</td>
                                                <td>{{ $item->pitting_porcent }}</td>
                                                <td>{{ $item->pudricion_porcent }}</td>
                                                <td>{{ $item->residuos_porcent }}</td>
                                                <td>{{ $item->otros_condicion_porcent }}</td>
                                                <td>{{ $item->sum_condicion_porcent }}</td>

                                                <!--Otros-->
                                                <td>{{ number_format($item->exportable_porcent, 1) }}</td>
                                                <td>{{ number_format($item->comercial_porcent, 1) }}</td>



                                               <!--Calibres-->
                                               @foreach ($calibres as $cals)

                                                    @php
                                                        if(CerezasRecepcionCalibre::where('recepcion_id', $item->recepcion_id)->where('numero', $item->numero)->where('calibre_id', $cals->id)->first()){
                                                            $calibresFindGet       = CerezasRecepcionCalibre::where('recepcion_id', $item->recepcion_id)->where('numero', $item->numero)->where('calibre_id', $cals->id)->first();
                                                            $calibrePorcent        = $calibresFindGet->porcentaje;
                                                        } else {
                                                            $calibrePorcent        = 0;
                                                        }

                                                    @endphp

                                                    <td>{{ $calibrePorcent }}</td>
                                                @endforeach



                                                <!--Colores-->
                                                @foreach ($colores as $color)

                                                    @php
                                                        if(CerezasRecepcionColor::where('recepcion_id', $item->recepcion_id)->where('numero', $item->numero)->where('color_id', $color->id)->first()){
                                                            $coloresMuestra        = CerezasRecepcionColor::where('recepcion_id', $item->recepcion_id)->where('numero', $item->numero)->where('color_id', $color->id)->first();
                                                            $colorMuestraPorcent  = $coloresMuestra->porcentaje;
                                                        } else {
                                                            $coloresMuestra         = null;
                                                            $colorMuestraPorcent   = 0;
                                                        }
                                                    @endphp

                                                    <td>{{ number_format($colorMuestraPorcent, 1) }}</td>
                                                @endforeach

                                                <!--Parametros-->
                                                <td>{{ number_format($avgBrix, 1) }}</td>
                                                <td>{{ number_format($maxBrix, 1) }}</td>
                                                <td>{{ number_format($minBrix, 1) }}</td>
                                                <td>{{ number_format($avgFirmezas, 1) }}</td>
                                                <td>{{ number_format($maxFirmezas, 1) }}</td>
                                                <td>{{ number_format($minFirmezas, 1) }}</td>
                                                <td>{{ number_format($avgTemperaturas, 1) }}</td>
                                                <td>{{ number_format($maxTemperatura, 1) }}</td>
                                                <td>{{ number_format($minTemperatura, 1) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <br>
                        </section>






                    </div>
                </div>


            </div>
        </div>





    </div>
</div>

<!--Spinner-->
@include('Spinner.SpinnerDescarga')





@endsection

@section('js')


<script>
    $( "#buttonToggle" ).on( "click", function() {
       $( "#SectionToggle" ).toggle(300);
    } );
</script>




<script>
    $("#buttonFilter").on("click", function(){
        $starDate =  $("#start_date").val();

        if($starDate != ''){
            $('#end_date').prop('required', true);
        } else{
            $('#end_date').prop('required', false);
        }

    });
</script>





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





<!--Update-->
@if (session('Update-registro') == 'ok')
<script>
    toastr.success('Registro actualizado exitosamente!', 'Actualizado!', { "closeButton": true });
</script>
@endif






<!-------------ExportacionesExcel----------->
@if (session('ExportacionesExcel') == 'ok')

<script>
    toastr.success('Tu exportación se ha realizado exitosamente!', 'Datos Exportados!', { "closeButton": true });
</script>
@endif

<!--Aviso Descarga Brix-->
<script>
  $('.aviso-Descarga-Brix').submit(function(e){
    e.preventDefault();
    var form = $('.aviso-Descarga-Brix');

    Swal.fire({
    html: 'Es posible que por la descarga masiva de datos demore un momento, <br> <b>favor sea paciente, espere y no cierre la página</b>',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#00796b',
    cancelButtonColor: '#83151a',
    cancelButtonText:'Cancelar',
    confirmButtonText: 'Si, Acepto!'
    }).then((result) => {
        if (result.isConfirmed) {

        $('#spinner').show();

            $.ajax({
                type: 'GET',
                url: form.attr('action'),
                data: form.serialize(),
                headers: {
                    "_token":"{{ csrf_token() }}",
                },
                success: function (response) {
                    if(response.status === 'success'){

                        $('#spinner').hide();
                        $('#message-success').addClass(toastr.success('Descarga realizada exitosamente!', 'Descarga Exitosa'));

                        var link = document.createElement('a');
                        link.href = response.url;
                        link.download = 'Consolidado Brix Recepciones Cerezas - QC MANAGER.xlsx';
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                    } else {

                        $('#spinner').hide();
                        Swal.fire({
                            html: "Lo sentimos, se ha superado el limite de registros para descargas, te recomendamos descargar parcialmente el consolidado",
                            icon: "error",
                            buttonsStyling: false,
                            confirmButtonText: "Ok, Salir!",
                            customClass: {
                            confirmButton: "btn  btn-danger"
                            }
                        });
                    }
                },
            });

        }
    })

    });
</script>


<!--Aviso Descarga Brix-->
<script>
    $('.aviso-Descarga-Firmezas').submit(function(e){
      e.preventDefault();
      var form = $('.aviso-Descarga-Firmezas');

      Swal.fire({
      html: 'Es posible que por la descarga masiva de datos demore un momento, <br> <b>favor sea paciente, espere y no cierre la página</b>',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#00796b',
      cancelButtonColor: '#83151a',
      cancelButtonText:'Cancelar',
      confirmButtonText: 'Si, Acepto!'
      }).then((result) => {
          if (result.isConfirmed) {

          $('#spinner').show();

              $.ajax({
                  type: 'GET',
                  url: form.attr('action'),
                  data: form.serialize(),
                  headers: {
                      "_token":"{{ csrf_token() }}",
                  },
                  success: function (response) {
                      if(response.status === 'success'){

                          $('#spinner').hide();
                          $('#message-success').addClass(toastr.success('Descarga realizada exitosamente!', 'Descarga Exitosa'));

                          var link = document.createElement('a');
                          link.href = response.url;
                          link.download = 'Consolidado Firmezas Recepciones Cerezas - QC MANAGER.xlsx';
                          document.body.appendChild(link);
                          link.click();
                          document.body.removeChild(link);
                      } else {

                          $('#spinner').hide();
                          Swal.fire({
                              html: "Lo sentimos, se ha superado el limite de registros para descargas, te recomendamos descargar parcialmente el consolidado",
                              icon: "error",
                              buttonsStyling: false,
                              confirmButtonText: "Ok, Salir!",
                              customClass: {
                              confirmButton: "btn  btn-danger"
                              }
                          });
                      }
                  },
              });

          }
      })

      });
</script>



<!--Aviso Descarga Temperaturas-->
<script>
    $('.aviso-Descarga-Temperaturas').submit(function(e){
      e.preventDefault();
      var form = $('.aviso-Descarga-Temperaturas');

      Swal.fire({
      html: 'Es posible que por la descarga masiva de datos demore un momento, <br> <b>favor sea paciente, espere y no cierre la página</b>',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#00796b',
      cancelButtonColor: '#83151a',
      cancelButtonText:'Cancelar',
      confirmButtonText: 'Si, Acepto!'
      }).then((result) => {
          if (result.isConfirmed) {

          $('#spinner').show();

              $.ajax({
                  type: 'GET',
                  url: form.attr('action'),
                  data: form.serialize(),
                  headers: {
                      "_token":"{{ csrf_token() }}",
                  },
                  success: function (response) {
                      if(response.status === 'success'){

                          $('#spinner').hide();
                          $('#message-success').addClass(toastr.success('Descarga realizada exitosamente!', 'Descarga Exitosa'));

                          var link = document.createElement('a');
                          link.href = response.url;
                          link.download = 'Consolidado Temperaturas Recepciones Cerezas - QC MANAGER.xlsx';
                          document.body.appendChild(link);
                          link.click();
                          document.body.removeChild(link);
                      } else {

                          $('#spinner').hide();
                          Swal.fire({
                              html: "Lo sentimos, se ha superado el limite de registros para descargas, te recomendamos descargar parcialmente el consolidado",
                              icon: "error",
                              buttonsStyling: false,
                              confirmButtonText: "Ok, Salir!",
                              customClass: {
                              confirmButton: "btn  btn-danger"
                              }
                          });
                      }
                  },
              });

          }
      })

      });
</script>











@endsection

