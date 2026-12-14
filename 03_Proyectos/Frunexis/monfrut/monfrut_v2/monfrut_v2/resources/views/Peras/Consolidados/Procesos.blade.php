@extends('plantillas.Plataforma')
@section('content')


<link rel="stylesheet" href="{{ asset('css/SpinnerDescarga.css')}}">


<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">


            <!--begin::Toolbar container-->
            <div id="kt_app_toolbar_container" class="app-container  d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-5 flex-column justify-content-center my-0">CONSOLIDADO PRODUCTO TERMINADO | {{ $exportadora->nombre }} | {{ $especie->nombre }}</h1>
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

                                    <form action="{{ route('peras.procesos.consolidados.ExcelProcesos') }}" class="aviso-Descarga" method="GET" id="form-data">
                                        @csrf

                                        <!--Input Hidden-->
                                        <input type="hidden" name="url" value="{{ $DescargaConsolidadosPeras }}">
                                        <input type="hidden" name="exportadora_id" value="{{ $exportadora->id }}">
                                        <input type="hidden" name="especie_id" value="{{ $especie->id }}">
                                        <input type="hidden" name="start_date" value="{{ $fromDate }}">
                                        <input type="hidden" name="end_date" value="{{ $toDate }}">
                                        <input type="hidden" name="productor_id" value="{{ $RequestProductores }}">
                                        <input type="hidden" name="csg" value="{{ $RequestCsg }}">
                                        <input type="hidden" name="variedad_id" value="{{ $RequestVariedades }}">
                                        <input type="hidden" name="proceso" value="{{ $RequestProcesos }}">
                                        <input type="hidden" name="codigo" value="{{ $RequestCodigo }}">




                                        <button type="submit" class="btn btn-outline btn-outline-dashed btn-outline-success btn-active-light-success btn-sm ml-2">
                                            Descargar
                                            <img src="{{ asset('img/svg/excel.png') }}" width="18px" alt="">
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <br>

                        <!--Busqueda Filtro-->
                        <div class="row">
                            <div class="col-12">
                                <section style="display: none" id="SectionToggle">
                                    <form action="{{ route('peras.procesos.consolidados.procesos') }}" class="" method="GET">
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
                                                    <label>N° Proceso</label>
                                                    <input type="text" name="proceso" class="form-control form-control-sm form-control-solid border-secondary SPC" placeholder="Indique un N°">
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
                            <div class="table-responsive scroll-table">
                                <table class="table table-row-bordered text-center table-hover no-wrap compact gy-1 mb-5">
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
                                        @foreach ($procesos as $item)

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
                            <!--Pagination-->
                            <section class="d-flex justify-content-end mt-3">
                                <div class="row">
                                    <ul class="pagination pagination-circle">
                                        {{ $procesos->withQueryString()->links() }}
                                    </ul>
                                </div>
                            </section>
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

<!--Aviso Descarga-->
<script>
  $('.aviso-Descarga').submit(function(e){
    e.preventDefault();
    var form = $('.aviso-Descarga');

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
                        link.download = 'Consolidado Procesos Peras - QC MANAGER.xlsx';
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

