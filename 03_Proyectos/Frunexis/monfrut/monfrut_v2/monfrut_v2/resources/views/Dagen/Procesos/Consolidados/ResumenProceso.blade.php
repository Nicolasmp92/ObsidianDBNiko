@extends('plantillas.Plataforma')
@section('content')
@include('Spinner.Spinner')

@php

@endphp



<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">

            <!--begin::Toolbar container-->
            <div id="kt_app_toolbar_container" class="app-container  d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">CONSOLIDADO PT PROCESOS | {{ $exportadora->nombre }} | {{ $especie->nombre }}</h1>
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
                                        <img src="{{ asset('img/logo/logoSF.png') }}" width="90px" height="70px" alt="">
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3 d-flex justify-content-end d-flex align-items-center">
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                        <button class="btn btn-outline btn-outline btn-outline-primary btn-active-light-primary btn-sm" id="buttonToggle">
                                            Filtro avanzado
                                            <span class="svg-icon svg-icon-2">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M21.7 18.9L18.6 15.8C17.9 16.9 16.9 17.9 15.8 18.6L18.9 21.7C19.3 22.1 19.9 22.1 20.3 21.7L21.7 20.3C22.1 19.9 22.1 19.3 21.7 18.9Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M11 20C6 20 2 16 2 11C2 6 6 2 11 2C16 2 20 6 20 11C20 16 16 20 11 20ZM11 4C7.1 4 4 7.1 4 11C4 14.9 7.1 18 11 18C14.9 18 18 14.9 18 11C18 7.1 14.9 4 11 4ZM8 11C8 9.3 9.3 8 11 8C11.6 8 12 7.6 12 7C12 6.4 11.6 6 11 6C8.2 6 6 8.2 6 11C6 11.6 6.4 12 7 12C7.6 12 8 11.6 8 11Z" fill="currentColor"/>
                                                </svg>
                                            </span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <br>

                            <!--Busqueda Filtro-->
                            <div class="row">
                                <div class="col-12">
                                    <section style="display: none" id="SectionToggle">
                                        <form action="{{ route('citricos.procesos.consolidados.resumen') }}" class="" method="GET">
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

                                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                                    <div class="form-group text-input">
                                                        <label>Temporada</label>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="temporada">
                                                            <option></option>
                                                            @foreach ($temporadasList as $item)
                                                                <option value="{{ $item->id }}">{{ $item->temporada }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                    <div class="form-group text-input">
                                                        <label>Productor</label>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="productor_id"   data-placeholder="Seleccione Productor" data-allow-clear="true" data-control="select2">
                                                            <option></option>
                                                            @foreach ($productores as $item)
                                                                <option value="{{ $item->id }}">{{ $item->razon_social }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                    <div class="form-group text-input">
                                                        <label>CSG</label>
                                                        <input type="text" name="csg" class="form-control form-control-sm form-control-solid border-secondary SPC" placeholder="Escriba CSG">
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
                                                    <div class="form-group text-input">
                                                        <label>N° Proceso</label>
                                                        <input type="text" name="proceso" class="form-control form-control-sm form-control-solid border-secondary SPC" placeholder="Escriba N°">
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




                        <!--Tabla-->
                        <section>
                            <div class="scroll-table">
                                <table id="Consolidados" class="table table-row-bordered text-center table-hover nowrap compact  gy-1 mb-5 table-responsive">
                                    <thead class="azul-tabla text-white">
                                        <tr  class="fw-bold fs-7 text-center">

                                            <td class="text-center border px-2">N° Proceso</td>
                                            <td class="text-center border px-2">Calidad</td>
                                            <td class="text-center border px-2">Condición</td>
                                            <td class="text-center border px-2">Código</td>
                                            <td class="text-center border px-2">Exportadora</td>
                                            <td class="text-center border px-2">Productor</td>
                                            <td class="text-center border px-2">Campo</td>
                                            <td class="text-center border px-2">CSG</td>
                                            <td class="text-center border px-2">Temporada</td>
                                            <td class="text-center border px-2">Especie</td>
                                            <td class="text-center border px-2">Variedad</td>
                                            <td class="text-center border px-2">Fecha Proceso</td>
                                            <td class="text-center border px-2">Planta</td>
                                            <td class="text-center border px-2">Fecha Inspección</td>
                                            <td class="text-center border px-2">Embalaje</td>
                                            <td class="text-center border px-2">Etiqueta</td>
                                            <th class="text-center border px-2">PLU</th>
                                            <th class="text-center border px-2">N° PLU</th>

                                            <!--Calidad-->
                                            <th class="border">Sobre Calibre (%)</th>
                                            <th class="border">Bajo Calibre (%)</th>
                                            <th class="border">Ombligo Abierto (%)</th>
                                            <th class="border">Herida Cicatrizada (%)</th>
                                            <th class="border">Deformes (%)</th>
                                            <th class="border">Piquetes (%)</th>
                                            <th class="border">Rugosidad (%)</th>
                                            <th class="border">Marca de Compresión (%)</th>
                                            <th class="border">Bajo C. Cubrimiento (%)</th>
                                            <th class="border">Mancha Escama (%)</th>
                                            <th class="border">Fumagina (%)</th>
                                            <th class="border">Russet (%)</th>
                                            <th class="border">Ausencia Roseta (%)</th>
                                            <th class="border">Pedúnculo Largo (%)</th>
                                            <th class="border">Golpe de Sol (%)</th>
                                            <th class="border">Quimera (%)</th>
                                            <th class="border">Ramaleo (%)</th>
                                            <th class="border">Verdes (%)</th>
                                            <th class="border">Otros Calidad (%)</th>
                                            <th class="border">Sum. Calidad (%)</th>
                                            <th class="border">Nota Calidad (%)</th>

                                            <!--Condición-->
                                            <th class="border">Pudrición (%)</th>
                                            <th class="border">Deshidratación (%)</th>
                                            <th class="border">Residuos Químicos (%)</th>
                                            <th class="border">Presencia Insectos (%)</th>
                                            <th class="border">Herida Abierta (%)</th>
                                            <th class="border">Oeocelosis (%)</th>
                                            <th class="border">Creasing (%)</th>
                                            <th class="border">Bufados (%)</th>
                                            <th class="border">Granulación (%)</th>
                                            <th class="border">Machucones (%)</th>
                                            <th class="border">Rind Break Down (%)</th>
                                            <th class="border">Ombligo Rasgado (%)</th>
                                            <th class="border">Desgarros (%)</th>
                                            <th class="border">Herida de Tijeras (%)</th>
                                            <th class="border">Ombligo Expuesto (%)</th>
                                            <th class="border">Quemado de Sol (%)</th>
                                            <th class="border">Frutos con Barro (%)</th>
                                            <th class="border">Frutos Blandos (%)</th>
                                            <th class="border">Helada Externo (%)</th>
                                            <th class="border">Helada Interno (%)</th>
                                            <th class="border">Daño por Frío (%)</th>
                                            <th class="border">Otros Condición (%)</th>
                                            <th class="border">Sum. Condición (%)</th>
                                            <th class="border">Nota Condición (%)</th>
                                            <th class="border">BRIX</th>
                                        </tr>
                                    </thead>
                                    <tbody class="fs-7 text-center gy-4">
                                        @foreach ($procesosMuestras as $item)

                                            <tr>
                                                <td>{{ $item->Proceso->proceso }}</td>

                                                 <!--Nota Calidad-->
                                                <td>
                                                    @if ($item->Embalaje->nota_calidad == '1')
                                                        <span style="background-color: #005187" class="badge badge-circle text-white badge-sm">{{ $item->Embalaje->nota_calidad }}</span>
                                                    @elseif ($item->Embalaje->nota_calidad == '2')
                                                        <span style="background-color: #007000" class="badge badge-circle text-white badge-sm">{{ $item->Embalaje->nota_calidad }}</span>
                                                    @elseif ($item->Embalaje->nota_calidad == '3')
                                                        <span style="background-color: #f6d547" class="badge badge-circle text-white badge-sm">{{ $item->Embalaje->nota_calidad }}</span>
                                                    @elseif ($item->Embalaje->nota_calidad == '4')
                                                        <span style="background-color: #de5c1c" class="badge badge-circle text-white badge-sm">{{ $item->Embalaje->nota_calidad }}</span>
                                                    @elseif ($item->Embalaje->nota_calidad == '5')
                                                        <span style="background-color: #e00000" class="badge badge-circle text-white badge-sm">{{ $item->Embalaje->nota_calidad }}</span>
                                                    @endif
                                                </td>

                                                <!--Nota Condición-->
                                                <td>
                                                    @if ($item->Embalaje->nota_condicion == '1')
                                                        <span style="background-color: #005187" class="badge badge-circle text-white badge-sm">{{ $item->Embalaje->nota_condicion }}</span>
                                                    @elseif ($item->Embalaje->nota_condicion == '2')
                                                        <span style="background-color: #007000" class="badge badge-circle text-white badge-sm">{{ $item->Embalaje->nota_condicion }}</span>
                                                    @elseif ($item->Embalaje->nota_condicion == '3')
                                                        <span style="background-color: #f6d547" class="badge badge-circle text-white badge-sm">{{ $item->Embalaje->nota_condicion }}</span>
                                                    @elseif ($item->Embalaje->nota_condicion == '4')
                                                        <span style="background-color: #de5c1c" class="badge badge-circle text-white badge-sm">{{ $item->Embalaje->nota_condicion }}</span>
                                                    @elseif ($item->Embalaje->nota_condicion == '5')
                                                        <span style="background-color: #e00000" class="badge badge-circle text-white badge-sm">{{ $item->Embalaje->nota_condicion }}</span>
                                                    @endif
                                                </td>

                                                <td>{{ $item->Proceso->codigo }}{{ $item->proceso_id }}</td>
                                                <td>{{ $item->Proceso->Exportadora->nombre }}</td>
                                                <td>{{ $item->Proceso->Productor->razon_social }}</td>
                                                <td>{{ $item->Proceso->campo }}</td>
                                                <td>{{ $item->Proceso->csg }}</td>
                                                <td>{{ $item->Proceso->temporada }}</td>
                                                <td>{{ $item->Proceso->Especie->nombre }}</td>
                                                <td>{{ $item->Proceso->Variedad->nombre }}</td>
                                                <td>{{ $item->Proceso->fecha_proceso->format('d-m-Y') }}</td>
                                                <td>{{ $item->Proceso->planta }}</td>
                                                <td>{{ $item->Proceso->fecha_proceso->format('d-m-Y') }}</td>
                                                <td>{{ $item->Embalaje->embalaje }}</td>
                                                <td>{{ $item->Embalaje->etiqueta }}</td>
                                                <td>{{ $item->Embalaje->posee_plu }}</td>
                                                <td>{{ $item->Embalaje->numero_plu }}</td>


                                                <!--Calidad-->
                                                <td>{{ number_format($item->total_sobre_calibre_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_bajo_calibre_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_ombligo_abierto_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_herida_cicatrizada_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_deformes_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_piquete_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_rugosidad_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_marca_compresion_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_bajo_cubrimiento_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_mancha_escama_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_fumagina_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_russet_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_ausencia_roseta_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_pedunculo_largo_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_golpe_sol_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_quimera_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_ramaleo_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_frutos_verdes_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_otros_calidad_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_sum_calidad, 1, ".", "") }}</td>

                                                <!--Nota Calidad-->
                                                <td>
                                                    @if ($item->Embalaje->nota_calidad == '1')
                                                        <span style="background-color: #005187" class="badge badge-circle text-white badge-sm">{{ $item->Embalaje->nota_calidad }}</span>
                                                    @elseif ($item->Embalaje->nota_calidad == '2')
                                                        <span style="background-color: #007000" class="badge badge-circle text-white badge-sm">{{ $item->Embalaje->nota_calidad }}</span>
                                                    @elseif ($item->Embalaje->nota_calidad == '3')
                                                        <span style="background-color: #f6d547" class="badge badge-circle text-white badge-sm">{{ $item->Embalaje->nota_calidad }}</span>
                                                    @elseif ($item->Embalaje->nota_calidad == '4')
                                                        <span style="background-color: #de5c1c" class="badge badge-circle text-white badge-sm">{{ $item->Embalaje->nota_calidad }}</span>
                                                    @elseif ($item->Embalaje->nota_calidad == '5')
                                                        <span style="background-color: #e00000" class="badge badge-circle text-white badge-sm">{{ $item->Embalaje->nota_calidad }}</span>
                                                    @endif
                                                </td>

                                                <!--Condición-->
                                                <td>{{ number_format($item->total_pudricion_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_deshidratacion_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_residuos_quimicos_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_presencia_insectos_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_heridas_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_oleocelosis_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_creasing_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_bufados_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_granulacion_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_machucones_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_rind_break_down_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_ombligo_rasgado_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_desgarros_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_herida_tijeras_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_ombligo_expuesto_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_quemado_sol_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_frutos_barro_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_frutos_blandos_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_helada_externo_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_helada_interno_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_dano_frio_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_otros_condicion_porcent, 1, ".", "") }}</td>
                                                <td>{{ number_format($item->total_sum_condicion, 1, ".", "") }}</td>

                                                <!--Nota Condición-->
                                                <td>
                                                    @if ($item->Embalaje->nota_condicion == '1')
                                                        <span style="background-color: #005187" class="badge badge-circle text-white badge-sm">{{ $item->Embalaje->nota_condicion }}</span>
                                                    @elseif ($item->Embalaje->nota_condicion == '2')
                                                        <span style="background-color: #007000" class="badge badge-circle text-white badge-sm">{{ $item->Embalaje->nota_condicion }}</span>
                                                    @elseif ($item->Embalaje->nota_condicion == '3')
                                                        <span style="background-color: #f6d547" class="badge badge-circle text-white badge-sm">{{ $item->Embalaje->nota_condicion }}</span>
                                                    @elseif ($item->Embalaje->nota_condicion == '4')
                                                        <span style="background-color: #de5c1c" class="badge badge-circle text-white badge-sm">{{ $item->Embalaje->nota_condicion }}</span>
                                                    @elseif ($item->Embalaje->nota_condicion == '5')
                                                        <span style="background-color: #e00000" class="badge badge-circle text-white badge-sm">{{ $item->Embalaje->nota_condicion }}</span>
                                                    @endif
                                                </td>

                                                <td>{{ number_format($item->total_brix, 1, ".", "") }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </section>



                    </div>
                </div>
            </div>
        </div>



    </div>
</div>








@endsection

@section('js')
<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>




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
