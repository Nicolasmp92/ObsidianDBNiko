@extends('plantillas.Plataforma')
@section('content')
@include('Spinner.Spinner')


@php
    use App\Models\Nueces\Recepciones\NuecesRecepcion;
@endphp


<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">


            <!--begin::Toolbar container-->
            <div id="kt_app_toolbar_container" class="app-container  d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">CONSOLIDADO RECEPCIONES | {{ $exportadora->nombre }} | {{ $especie->nombre }}</h1>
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
                                        <img src="{{ asset('img/logo/logoSF.png') }}" width="110px" height="60px" alt="">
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
                                        <form action="{{ route('nueces.recepciones.consolidados') }}" class="" method="GET">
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
                                                        <label>CSG</label>
                                                        <input type="text" name="csg" class="form-control form-control-sm form-control-solid border-secondary SPC" placeholder="Escriba CSG">
                                                    </div>
                                                </div>

                                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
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

                                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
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
                         <section class="mt-3">
                            <div class="scroll-table">
                                <table id="Consolidados" class="table table-row-bordered text-center table-responsive table-hover no-wrap compact  gy-1 mb-5">
                                    <thead class="azul-tabla text-white">
                                        <tr  class="fw-bold fs-7 text-center">
                                            <td class="text-center border px-2"></td>
                                            <td class="text-center border px-2">Externos</td>
                                            <td class="text-center border px-2">Internos</td>
                                            <td class="text-center border px-2">Temporada</td>
                                            <td class="text-center border px-2">Código</td>
                                            <td class="text-center border px-2">Exportadora</td>
                                            <td class="text-center border px-2">Productor</td>
                                            <td class="text-center border px-2">Campo</td>
                                            <td class="text-center border px-2">CSG</td>
                                            <td class="text-center border px-2">Especie</td>
                                            <td class="text-center border px-2">Variedad</td>
                                            <td class="text-center border px-2">Fecha Inicio Secador</td>
                                            <td class="text-center border px-2">Fecha Término Secador</td>
                                            <td class="text-center border px-2">Fecha Inspección</td>
                                            <td class="text-center border px-2">Lote Seco</td>
                                            <td class="text-center border px-2">N° Secador</td>
                                            <td class="text-center border px-2">Planta</td>
                                            <td class="text-center border px-2">Inspector</td>
                                            <td class="text-center border px-2">Frutos Muestra</td>
                                            <td class="text-center border px-2">Peso Frutos</td>
                                            <td class="text-center border px-2">Peso Semillas</td>
                                            <td class="text-center border px-2">Peso M. Calibres</td>
                                            <td class="text-center border px-2">% Humedad 1</td>
                                            <td class="text-center border px-2">% Humedad 2</td>
                                            <td class="text-center border px-2">Unidades NCC/KG</td>
                                            <td class="text-center border px-2">% Rendimiento</td>

                                            <!--EXTERNOS-->
                                            <th class="text-center border px-2">Casco Abierto (Open shell) (%)</th>
                                            <th class="text-center border px-2">Nuez Quebrada (Broken walnut) (%)</th>
                                            <th class="text-center border px-2">Nuez Trizada (Cracked walnut) (%)</th>
                                            <th class="text-center border px-2">Nuez Partida (Split walnut) (%)</th>
                                            <th class="text-center border px-2">Pelón Adherido (Adhering hull presence) (%)</th>
                                            <th class="text-center border px-2">Manchas Leves (Slight stains) (%)</th>
                                            <th class="text-center border px-2">Manchas Graves (Serius stains) (%)</th>
                                            <th class="text-center border px-2">Cáscara Imperfecta (Imperfect shell) (%)</th>
                                            <th class="text-center border px-2">Mancha Dorada Leve (Slight stain golden) (%)</th>
                                            <th class="text-center border px-2">Mancha Dorada Severa (Serius stain golden) (%)</th>
                                            <th class="text-center border px-2">Otros Defectos (Other defects) (%)</th>
                                            <th class="text-center border px-2">Cáscara Sana (Healthy shell) (%)</th>
                                            <th class="text-center border px-2">Total Externos (%)</th>
                                            <th class="text-center border px-2">Nota Externos</th>

                                            <!--INTERNOS-->
                                            <th class="text-center border px-2">Daño Insectos (Insects damage) (%)</th>
                                            <th class="text-center border px-2">Hongo Activo (Active fungus) (%)</th>
                                            <th class="text-center border px-2">Hongo Inactivo (Inactive fungus) (%)</th>
                                            <th class="text-center border px-2">Resecas Leves (Slight shriveling) (%)</th>
                                            <th class="text-center border px-2">Resecas Graves (Slight shriveling) (%)</th>
                                            <th class="text-center border px-2">Manchas Leves (Slight stains) (%)</th>
                                            <th class="text-center border px-2">Manchas Graves (Serius stains) (%)</th>
                                            <th class="text-center border px-2">Vanas (Empty nuts) (%)</th>
                                            <th class="text-center border px-2">Mancha Naranja (Orange spot) (%)</th>
                                            <th class="text-center border px-2">Rancidez (Rancidity) (%)</th>
                                            <th class="text-center border px-2">Membrana Adherida (attached membrane) (%)</th>
                                            <th class="text-center border px-2">Otros (Other defects) (%)</th>
                                            <th class="text-center border px-2">Semilla Sana (Healthy seed) (%)</th>
                                            <th class="text-center border px-2">Total Internos (%)</th>
                                            <th class="text-center border px-2">Nota Internos</th>

                                             <!--Calibres-->
                                            <th class="text-center border px-2">Precalibre (%)</th>
                                            <th class="text-center border px-2">Cal < 26 (%)</th>
                                            <th class="text-center border px-2">Cal 26-28 (%)</th>
                                            <th class="text-center border px-2">Cal 28-30 (%)</th>
                                            <th class="text-center border px-2">Cal 30-32 (%)</th>
                                            <th class="text-center border px-2">Cal 32-34 (%)</th>
                                            <th class="text-center border px-2">Cal 34-36 (%)</th>
                                            <th class="text-center border px-2">Cal > 36 (%)</th>

                                            <!--Colores-->
                                            <th class="text-center border px-2">Extra Light (%)</th>
                                            <th class="text-center border px-2">Light (%)</th>
                                            <th class="text-center border px-2">Light Ambar (%)</th>
                                            <th class="text-center border px-2">Ambar (%)</th>
                                            <th class="text-center border px-2">Amarillas (%)</th>
                                        </tr>
                                    </thead>
                                    <tbody class="fs-7 text-center gy-4">
                                        @foreach ($recepciones as $item)

                                        @php
                                            $recepcionFind = NuecesRecepcion::find($item->recepcion_id);

                                            if ($recepcionFind) {
                                                // Solo accedes a la propiedad si $recepcionFind no es null
                                                if ($recepcionFind->fecha_inicio_secador != "") {
                                                    $fechaInicio = $recepcionFind->fecha_inicio_secador->format('d-m-Y');
                                                } else {
                                                    $fechaInicio = "";
                                                }
                                            } else {
                                                // Si no se encuentra el registro, puedes manejar el caso de forma adecuada
                                                $fechaInicio = "";
                                            }



                                            if ($recepcionFind) {
                                                // Solo accedes a la propiedad si $recepcionFind no es null
                                                if ($recepcionFind->fecha_termino_secador != "") {
                                                    $fechaTermino = $recepcionFind->fecha_termino_secador->format('d-m-Y');
                                                } else {
                                                    $fechaTermino = "";
                                                }
                                            } else {
                                                // Si no se encuentra el registro, puedes manejar el caso de forma adecuada
                                                $fechaTermino = "";
                                            }


                                            if ($recepcionFind) {
                                                // Solo accedes a la propiedad si $recepcionFind no es null
                                                if ($recepcionFind->fecha_inspeccion != "") {
                                                    $fechaInspeccion = $recepcionFind->fecha_inspeccion->format('d-m-Y');
                                                } else {
                                                    $fechaInspeccion = "";
                                                }
                                            } else {
                                                // Si no se encuentra el registro, puedes manejar el caso de forma adecuada
                                                $fechaInspeccion = "";
                                            }


                                        @endphp

                                        <tr>
                                            <td><span style="display: none">{{ $item->id }}</span></td>
                                                <!--Nota Internos y externos-->
                                                <td>
                                                @if ($item->nota_externos == 'A')
                                                    <span style="background-color: #007000" class="badge badge-circle text-white badge-sm">{{ $item->nota_externos }}</span>
                                                    @elseif ($item->nota_externos == 'B')
                                                    <span style="background-color: #f6d547" class="badge badge-circle text-dark badge-sm">{{ $item->nota_externos }}</span>
                                                    @elseif ($item->nota_externos == 'C')
                                                    <span style="background-color: #de5c1c" class="badge badge-circle text-white badge-sm">{{ $item->nota_externos }}</span>
                                                @endif
                                            </td>

                                            <td>
                                                @if ($item->nota_internos == '1')
                                                    <span style="background-color: #007000" class="badge badge-circle text-white badge-sm">{{ $item->nota_internos }}</span>
                                                    @elseif ($item->nota_internos == '2')
                                                    <span style="background-color: #f6d547" class="badge badge-circle text-dark badge-sm">{{ $item->nota_internos }}</span>
                                                    @elseif ($item->nota_internos == '3')
                                                    <span style="background-color: #de5c1c" class="badge badge-circle text-white badge-sm">{{ $item->nota_internos }}</span>
                                                @endif
                                            </td>


                                            <td>{{ $item->temporada }}</td>
                                            <td>{{ $item->codigo }}</td>
                                            <td>{{ $item->exportadora }}</td>
                                            <td>{{ $item->productor }}</td>
                                            <td>{{ $item->campo }}</td>
                                            <td>{{ $item->csg }}</td>
                                            <td>{{ $item->especie }}</td>
                                            <td>{{ $item->variedad }}</td>
                                            <td>{{ $fechaInicio }}</td>
                                            <td>{{ $fechaTermino }}</td>
                                            <td>{{ $fechaInspeccion }}</td>
                                            <td>{{ $item->Recepcion->lote_seco }}</td>
                                            <td>{{ $item->Recepcion->numero_secador }}</td>
                                            <td>{{ $item->Recepcion->planta }}</td>
                                            <td>{{ $item->Recepcion->inspector }}</td>
                                            <td>{{ $item->frutos_muestras }}</td>
                                            <td>{{ $item->peso_muestra }}</td>
                                            <td>{{ $item->peso_semillas }}</td>
                                            <td>{{ $item->peso_muestra_calibres }}</td>
                                            <td>{{ $item->humedad_1 }}</td>
                                            <td>{{ $item->humedad_2 }}</td>
                                            <td>{{ $item->unidades_ncc_kg }}</td>
                                            <td><b>{{ $item->rendimiento_porcent }}</b></td>

                                            <!--Externos-->
                                            <td>{{ $item->casco_abierto_externo_porcent }}</td>
                                            <td>{{ $item->nuez_quebrada_externo_porcent }}</td>
                                            <td>{{ $item->nuez_trizada_externo_porcent }}</td>
                                            <td>{{ $item->nuez_partida_externo_porcent }}</td>
                                            <td>{{ $item->pelon_adherido_externo_porcent }}</td>
                                            <td>{{ $item->machas_leves_externo_porcent }}</td>
                                            <td>{{ $item->manchas_graves_externo_porcent }}</td>
                                            <td>{{ $item->cascara_imperfecta_externo_porcent }}</td>
                                            <td>{{ $item->mancha_dorada_leve_externo_porcent }}</td>
                                            <td>{{ $item->mancha_dorada_severo_externo_porcent }}</td>
                                            <td>{{ $item->otros_externo_porcent }}</td>
                                            <td>{{ $item->cascara_sana_externo_porcent }}</td>
                                            <td>{{ $item->total_extrenos_porcent }}</td>

                                            <!--Nota Externos-->
                                            <td>
                                                @if ($item->nota_externos == 'A')
                                                    <span style="background-color: #007000" class="badge badge-circle text-white badge-sm">{{ $item->nota_externos }}</span>
                                                    @elseif ($item->nota_externos == 'B')
                                                    <span style="background-color: #f6d547" class="badge badge-circle text-dark badge-sm">{{ $item->nota_externos }}</span>
                                                    @elseif ($item->nota_externos == 'C')
                                                    <span style="background-color: #de5c1c" class="badge badge-circle text-white badge-sm">{{ $item->nota_externos }}</span>
                                                @endif
                                            </td>

                                             <!--Internos-->
                                            <td>{{ $item->dano_insectos_interno_porcent }}</td>
                                            <td>{{ $item->hongo_activo_interno_porcent }}</td>
                                            <td>{{ $item->hongo_inactivo_interno_porcent }}</td>
                                            <td>{{ $item->resecas_leves_interno_porcent }}</td>
                                            <td>{{ $item->resecas_graves_interno_porcent }}</td>
                                            <td>{{ $item->manchas_leves_interno_porcent }}</td>
                                            <td>{{ $item->manchas_graves_interno_porcent }}</td>
                                            <td>{{ $item->vanas_interno_porcent }}</td>
                                            <td>{{ $item->mancha_naranja_interno_porcent }}</td>
                                            <td>{{ $item->rancidez_interno_porcent }}</td>
                                            <td>{{ $item->membrana_adherida_interno_porcent }}</td>
                                            <td>{{ $item->otros_interno_porcent }}</td>
                                            <td>{{ $item->semilla_sana_interno_porcent }}</td>
                                            <td>{{ $item->total_internos_porcent }}</td>

                                            <!--Nota Condición-->
                                            <td>
                                                @if ($item->nota_internos == '1')
                                                    <span style="background-color: #007000" class="badge badge-circle text-white badge-sm">{{ $item->nota_internos }}</span>
                                                    @elseif ($item->nota_internos == '2')
                                                    <span style="background-color: #f6d547" class="badge badge-circle text-dark badge-sm">{{ $item->nota_internos }}</span>
                                                    @elseif ($item->nota_internos == '3')
                                                    <span style="background-color: #de5c1c" class="badge badge-circle text-white badge-sm">{{ $item->nota_internos }}</span>
                                                @endif
                                            </td>

                                            <!--Calibres-->
                                            <td>{{ $item->precalibre_porcent }}</td>
                                            <td>{{ $item->cal_menor_26_porcent }}</td>
                                            <td>{{ $item->cal_26_28_porcent }}</td>
                                            <td>{{ $item->cal_28_30_porcent }}</td>
                                            <td>{{ $item->cal_30_32_porcent }}</td>
                                            <td>{{ $item->cal_32_34_porcent }}</td>
                                            <td>{{ $item->cal_34_36_porcent }}</td>
                                            <td>{{ $item->cal_mayor_36_porcent }}</td>

                                                <!--Colores-->
                                            <td>{{ $item->extra_light_porcent }}</td>
                                            <td>{{ $item->light_porcent }}</td>
                                            <td>{{ $item->light_ambar_porcent }}</td>
                                            <td>{{ $item->ambar_porcent }}</td>
                                            <td>{{ $item->amarillas_porcent }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                             <!--Pagination-->
                             {{-- <section class="d-flex justify-content-end mt-3">
                                <div class="row">
                                    <ul class="pagination pagination-circle">
                                        {{ $recepciones->withQueryString()->links() }}
                                    </ul>
                                </div>
                            </section> --}}
                            <br>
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






<!-------------ExportacionesExcel----------->
@if (session('ExportacionesExcel') == 'ok')

<script>
    toastr.success('Tu exportación se ha realizado exitosamente!', 'Datos Exportados!', { "closeButton": true });
</script>
@endif


<script>

  $('.aviso-Descarga').submit(function(e){
    e.preventDefault();

    Swal.fire({
    html: 'Es posible que por la descarga masiva de datos esto demore un momento, <br> <b>favor sea paciente, espere y no cierre la página</b>',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#00796b',
    cancelButtonColor: '#83151a',
    cancelButtonText:'Cancelar',
    confirmButtonText: 'Si, Acepto!'
    }).then((result) => {
    if (result.isConfirmed) {
    /**/

        this.submit();


    }
    })

    });
</script>











@endsection

