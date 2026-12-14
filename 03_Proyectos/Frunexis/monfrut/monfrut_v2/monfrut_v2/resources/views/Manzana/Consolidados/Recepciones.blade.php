@extends('plantillas.Plataforma')
@section('content')

@php
    use App\Models\Manzana\Recepciones\ManzanaRecepcionCalibre;
    use App\Models\Manzana\Recepciones\ManzanaRecepcionFirmeza;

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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-5 flex-column justify-content-center my-0">CONSOLIDADO RECEPCIONES | {{ $exportadora->nombre }} | {{ $especie->nombre }} | {{ $variedad->nombre }}</h1>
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

                                        <!--FIRMEZAS-->
                                        <div class="menu-item px-3">

                                            <form action="{{ route('manzana.recepciones.consolidados.RecepcionFirmezaExcel') }}" class="aviso-Descarga-Firmezas" method="GET">
                                                @csrf

                                                <!--Input Hidden-->
                                                <input type="hidden" name="url" value="{{ $DescargaConsolidadosManzanas }}">
                                                <input type="hidden" name="start_date" value="{{ $fromDate }}">
                                                <input type="hidden" name="end_date" value="{{ $toDate }}">
                                                <input type="hidden" name="exportadora_id" value="{{ $exportadora->id }}">
                                                <input type="hidden" name="especie_id" value="{{ $especie->id }}">
                                                <input type="hidden" name="variedad_id" value="{{ $variedad->id }}">
                                                <input type="hidden" name="guia" value="{{ $RequestGuia }}">
                                                <input type="hidden" name="lote" value="{{ $RequestLote }}">
                                                <input type="hidden" name="productor_id" value="{{ $RequestProductores }}">
                                                <input type="hidden" name="csg" value="{{ $RequestCSG }}">
                                                <input type="hidden" name="codigo" value="{{ $RequestCodigo }}">

                                                <button type="submit" class="btn btn-active-primary fs-7 px-3 btn-block text-left">
                                                    FIRMEZAS
                                                </button>
                                            </form>
                                        </div>


                                        <!--TEMPERATURAS-->
                                        <div class="menu-item px-3">

                                            <form action="{{ route('manzana.recepciones.consolidados.RecepcionTemperaturasExcel') }}" class="aviso-Descarga-Temperaturas" method="GET" id="form-data">
                                                @csrf

                                                <!--Input Hidden-->
                                                <input type="hidden" name="url" value="{{ $DescargaConsolidadosManzanas }}">
                                                <input type="hidden" name="start_date" value="{{ $fromDate }}">
                                                <input type="hidden" name="end_date" value="{{ $toDate }}">
                                                <input type="hidden" name="exportadora_id" value="{{ $exportadora->id }}">
                                                <input type="hidden" name="especie_id" value="{{ $especie->id }}">
                                                <input type="hidden" name="variedad_id" value="{{ $variedad->id }}">
                                                <input type="hidden" name="guia" value="{{ $RequestGuia }}">
                                                <input type="hidden" name="lote" value="{{ $RequestLote }}">
                                                <input type="hidden" name="productor_id" value="{{ $RequestProductores }}">
                                                <input type="hidden" name="csg" value="{{ $RequestCSG }}">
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
                                    <form action="{{ route('manzana.recepciones.consolidados') }}" class="" method="GET">
                                        @csrf

                                         <!--Input Hidden-->
                                         <input type="hidden" name="exportadora_id" value="{{ $exportadora->id }}">
                                         <input type="hidden" name="especie_id" value="{{ $especie->id }}">
                                         <input type="hidden" name="variedad_id" value="{{ $variedad->id }}">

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
                                            <td class="text-center border px-2">Cuartel</td>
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

                                            <!--Calibres-->
                                            @foreach ($calibres as $item)
                                                <td class="text-center border px-2">CAL {{ $item->calibre }} (%)</td>
                                            @endforeach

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
                                        @foreach ($recepciones as $item)


                                            @php
                                                $almidon     = ManzanaRecepcionFirmeza::where('recepcion_id', $item->recepcion_id)->where('numero', $item->numero)->avg('almidon');
                                                $PsiMinAvg   = ManzanaRecepcionFirmeza::where('recepcion_id', $item->recepcion_id)->where('numero', $item->numero)->avg('firmeza_min');
                                                $PsiMaxAvg   = ManzanaRecepcionFirmeza::where('recepcion_id', $item->recepcion_id)->where('numero', $item->numero)->avg('firmeza_max');
                                                $BrixAvg     = ManzanaRecepcionFirmeza::where('recepcion_id', $item->recepcion_id)->where('numero', $item->numero)->avg('brix');
                                            @endphp


                                            <tr>
                                                <td><span style="display: none">{{ $item->id }}</span></td>

                                                <td>{{ $item->temporada }}</td>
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

                                                <td>{{ $item->exportadora }}</td>
                                                <td>{{ $item->productor }}</td>
                                                <td>{{ $item->campo }}</td>
                                                <td>{{ $item->csg }}</td>
                                                <td>{{ $item->especie }}</td>
                                                <td>{{ $item->variedad }}</td>
                                                <td>{{ $item->Recepcion->fecha_cosecha->format('d-m-Y') }}</td>
                                                <td>{{ $item->fecha_recepcion->format('d-m-Y') }}</td>
                                                <td>{{ $item->Recepcion->fecha_inspeccion->format('d-m-Y') }}</td>
                                                <td>{{ $item->lote }}</td>
                                                <td>{{ $item->guia }}</td>
                                                <td>{{ $item->Recepcion->bins }}</td>
                                                <td>{{ $item->Recepcion->sdp }}</td>
                                                <td>{{ $item->Recepcion->cuartel }}</td>
                                                <td>{{ $item->planta }}</td>
                                                <td>{{ $item->Recepcion->hidrocooler }}</td>
                                                <td>{{ $item->Recepcion->prefrio }}</td>
                                                <td>{{ $item->frutos_muestra }}</td>

                                                <!--Calidad-->
                                                <td>{{ $item->coloracion_blanca_porcent }}</td>
                                                <td>{{ $item->coloracion_rojiza_porcent }}</td>
                                                <td>{{ $item->corcho_porcent }}</td>
                                                <td>{{ $item->dano_granizo_porcent }}</td>
                                                <td>{{ $item->dano_helada_porcent }}</td>
                                                <td>{{ $item->falta_color_porcent }}</td>
                                                <td>{{ $item->deformes_porcent }}</td>
                                                <td>{{ $item->golpe_sol_porcent }}</td>
                                                <td>{{ $item->golpe_sol_severo_porcent }}</td>
                                                <td>{{ $item->infiltracion_porcent }}</td>
                                                <td>{{ $item->manchas_porcent }}</td>
                                                <td>{{ $item->precalibre_porcent }}</td>
                                                <td>{{ $item->ramaleo_porcent }}</td>
                                                <td>{{ $item->roce_porcent }}</td>
                                                <td>{{ $item->russet_peduncular_porcent }}</td>
                                                <td>{{ $item->russet_superficial_porcent }}</td>
                                                <td>{{ $item->venturia_porcent }}</td>
                                                <td>{{ $item->otros_calidad_porcent }}</td>
                                                <td>{{ $item->sum_calidad }}</td>

                                                <!--Condición-->
                                                <td>{{ $item->bitter_pit_porcent }}</td>
                                                <td>{{ $item->chanchito_blanco_porcent }}</td>
                                                <td>{{ $item->corazon_acuoso_porcent }}</td>
                                                <td>{{ $item->corazon_mohoso_porcent }}</td>
                                                <td>{{ $item->dano_polilla_porcent }}</td>
                                                <td>{{ $item->desgarro_peduncular_porcent }}</td>
                                                <td>{{ $item->deshidratacion_fruto_porcent }}</td>
                                                <td>{{ $item->escaldado_superficial_porcent }}</td>
                                                <td>{{ $item->escama_san_jose_porcent }}</td>
                                                <td>{{ $item->grietas_checking_porcent }}</td>
                                                <td>{{ $item->grietas_cracking_porcent }}</td>
                                                <td>{{ $item->grietas_flecking_porcent }}</td>
                                                <td>{{ $item->herida_peduncular_porcent }}</td>
                                                <td>{{ $item->herida_abierta_porcent }}</td>
                                                <td>{{ $item->herida_cicatrizada_porcent }}</td>
                                                <td>{{ $item->machucon_porcent }}</td>
                                                <td>{{ $item->lenticelosis_porcent }}</td>
                                                <td>{{ $item->pardeamiento_interno_porcent }}</td>
                                                <td>{{ $item->partidura_peduncular_porcent }}</td>
                                                <td>{{ $item->pudriciones_porcent }}</td>
                                                <td>{{ $item->pulgon_lanigero_porcent }}</td>
                                                <td>{{ $item->quemadura_sol_porcent }}</td>
                                                <td>{{ $item->residuos_quimicos_porcent }}</td>
                                                <td>{{ $item->sobremadurez_porcent }}</td>
                                                <td>{{ $item->dano_tijera_porcent }}</td>
                                                <td>{{ $item->partidura_calicinal_porcent }}</td>
                                                <td>{{ $item->otros_condicion_porcent }}</td>
                                                <td>{{ $item->descuento_extra_porcent }}</td>
                                                <td>{{ $item->descuento_extra_nombre }}</td>
                                                <td>{{ $item->sum_condicion }}</td>

                                                <!--Otros-->
                                                <td>{{ $item->exportable }}</td>
                                                <td>{{ $item->comercial }}</td>


                                                <!--Calibres-->
                                                @foreach ($calibres as $cals)

                                                    @php
                                                    $calibresCount           = ManzanaRecepcionCalibre::where('recepcion_id', $item->recepcion_id)->where('numero', $item->numero)->where('variedad_id', $item->variedad_id)->where('peso_fruto', '>', 0)->count();
                                                    $calibresCountFind       = ManzanaRecepcionCalibre::where('recepcion_id', $item->recepcion_id)->where('numero', $item->numero)->where('variedad_id', $item->variedad_id)->where('calibre', $cals->calibre)->count();

                                                        if($calibresCount > 0){
                                                            $porcentCalibre   = $calibresCountFind*100/$calibresCount;
                                                        } else {
                                                            $porcentCalibre   = 0;
                                                        }

                                                    @endphp

                                                        <td>{{ number_format($porcentCalibre, 1, ".", "") }}</td>
                                                @endforeach

                                                <!--Categorías-->
                                                <td>@if($item->agregar_categoria == 'SI') {{ $item->choice_porcent }} @endif </td>
                                                <td>@if($item->agregar_categoria == 'SI') {{ $item->fancy_porcent }} @endif</td>
                                                <td>@if($item->agregar_categoria == 'SI') {{ $item->extra_fancy_porcent }} @endif</td>
                                                <td>@if($item->agregar_categoria == 'SI') {{ $item->premium_porcent }} @endif</td>
                                                <td>@if($item->agregar_categoria == 'SI') {{ $item->cripps_pink_porcent }} @endif</td>
                                                <td>@if($item->agregar_categoria == 'SI') {{ $item->pink_lady_porcent }} @endif</td>

                                                <!--Parametros de Madurez-->
                                                <td>@if($almidon > 0) {{ number_format($almidon, 1) }} @endif</td>
                                                <td>@if($PsiMinAvg > 0) {{ number_format($PsiMinAvg, 1) }} @endif</td>
                                                <td>@if($PsiMaxAvg > 0) {{ number_format($PsiMaxAvg, 1) }} @endif</td>
                                                <td>@if($BrixAvg > 0) {{ number_format($BrixAvg, 1) }} @endif</td>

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




<!--Aviso Descarga Firmezas-->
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
                          link.download = 'Consolidado Firmezas Recepciones Manzanas - QC MANAGER.xlsx';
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
                          link.download = 'Consolidado Temperaturas Recepciones Manzanas - QC MANAGER.xlsx';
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

