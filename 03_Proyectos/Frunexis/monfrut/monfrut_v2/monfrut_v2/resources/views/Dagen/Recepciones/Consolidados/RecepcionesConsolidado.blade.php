@extends('plantillas.Plataforma')
@section('content')
@include('Spinner.Spinner')


@php
    use App\Models\Paltas\Recepciones\PaltasRecepcionCalibre;
    use App\Models\Exportadoras\ExportadoraCalibre;

    $calibresExportadoras = ExportadoraCalibre::where('exportadora_id', $exportadora->id)->where('especie_id', $especie->id)->orderBy('numero_orden')->get();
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
                                        <img src="{{ asset('img/logo/logoSF.png') }}" width="160px" height="55px" alt="">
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
                                        <form action="{{ route('paltas.recepciones.consolidados') }}" class="" method="GET">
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

                                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                    <div class="form-group text-input">
                                                        <label>Variedad</label>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="variedad_id"    data-placeholder="Seleccione Variedad" data-allow-clear="true" data-control="select2">
                                                            <option></option>
                                                            @foreach ($variedades as $item)
                                                                <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                            @endforeach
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
                        <br>


                         <!--Tabla-->
                         <section>
                            <div class="scroll-table">
                                <table id="Consolidados" class="table table-row-bordered text-center table-hover table-responsive no-wrap compact  gy-1 mb-5">
                                    <thead class="azul-tabla text-white">
                                        <tr  class="fw-bold fs-7 text-center">
                                            <td class="text-center border px-2">Temporada</td>
                                            <td class="text-center border px-2">Código</td>
                                            <td class="text-center border px-2">Calidad</td>
                                            <td class="text-center border px-2">Condición</td>
                                            <td class="text-center border px-2">Exportadora</td>
                                            <td class="text-center border px-2">Productor</td>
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
                                            <td class="text-center border px-2">Kilos</td>
                                            <td class="text-center border px-2">Peso Prom. Bins</td>
                                            <td class="text-center border px-2">T° Lote</td>
                                            <td class="text-center border px-2">Planta</td>
                                            <td class="text-center border px-2">Inspector</td>
                                            <td class="text-center border px-2">Frutos Muestra</td>

                                            <!--Calidad-->
                                            <th class="text-center border px-2">Pre Calibre (%)</th>
                                            <th class="text-center border px-2">Sobre Calibre (%)</th>
                                            <th class="text-center border px-2">Chanchito Blanco (%)</th>
                                            <th class="text-center border px-2">Deformes (%)</th>
                                            <th class="text-center border px-2">Heridas Cicatrizadas (%)</th>
                                            <th class="text-center border px-2">Manchas (%)</th>
                                            <th class="text-center border px-2">Russet (%)</th>
                                            <th class="text-center border px-2">Daño Roedor (%)</th>
                                            <th class="text-center border px-2">Daño Insectos (%)</th>
                                            <th class="text-center border px-2">Pedúnculo Largo (%)</th>
                                            <th class="text-center border px-2">Golpe de Sol (%)</th>
                                            <th class="text-center border px-2">Etiolado (%)</th>
                                            <th class="text-center border px-2">Lenticelosis (%)</th>
                                            <th class="text-center border px-2">Escamas (%)</th>
                                            <th class="text-center border px-2">Fumagina (%)</th>
                                            <th class="text-center border px-2">Otra Variedad (%)</th>
                                            <th class="text-center border px-2">Sin Pedun. Verde (%)</th>
                                            <th class="text-center border px-2">Sin Pedun. Seco (%)</th>
                                            <th class="text-center border px-2">Frutos Verdes (%)</th>
                                            <th class="text-center border px-2">Daño Trips (%)</th>
                                            <th class="text-center border px-2">Quimera (%)</th>
                                            <th class="text-center border px-2">Otros Calidad (%)</th>
                                            <th class="text-center border px-2">Sum. Calidad (%)</th>
                                            <th class="text-center border px-2">Nota Calidad (%)</th>

                                            <!--Condicion-->
                                            <th class="text-center border px-2">Pudrición (%)</th>
                                            <th class="text-center border px-2">Pudrición Peduncular (%)</th>
                                            <th class="text-center border px-2">Heridas Abiertas (%)</th>
                                            <th class="text-center border px-2">Machucones (%)</th>
                                            <th class="text-center border px-2">Quemado de Sol (%)</th>
                                            <th class="text-center border px-2">Sin Pedúnculo (%)</th>
                                            <th class="text-center border px-2">Sobremaduros (%)</th>
                                            <th class="text-center border px-2">Virados (%)</th>
                                            <th class="text-center border px-2">Desgarros (%)</th>
                                            <th class="text-center border px-2">Heridas Tijeras (%)</th>
                                            <th class="text-center border px-2">Deshidratación (%)</th>
                                            <th class="text-center border px-2">Daño Heladas (%)</th>
                                            <th class="text-center border px-2">Otros Condición (%)</th>
                                            <td class="text-center border px-2">Sum. Condicion (%)</td>
                                            <td class="text-center border px-2">Nota Condicion (%)</td>

                                            <!--Otros-->
                                            <td class="text-center border px-2">Exportable (%)</td>
                                            <td class="text-center border px-2">Comercial (%)</td>

                                             <!--Calibres-->
                                             @foreach ($calibresExportadoras as $cals)
                                                <td class="text-center border px-2">{{ $cals->nombre }} (%)</td>
                                             @endforeach

                                        </tr>
                                    </thead>
                                    <tbody class="fs-7 text-center gy-4">
                                        @foreach ($recepciones as $item)

                                            <tr>
                                                <td>{{ $item->temporada }}</td>
                                                <td>{{ $item->codigo }}</td>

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
                                                <td>{{ $item->sdp }}</td>
                                                <td>{{ $item->cuartel }}</td>
                                                <td>{{ $item->especie }}</td>
                                                <td>{{ $item->variedad }}</td>
                                                <td>{{ $item->fecha_cosecha->format('d-m-Y') }}</td>
                                                <td>{{ $item->fecha_recepcion->format('d-m-Y') }}</td>
                                                <td>{{ $item->fecha_inspeccion->format('d-m-Y') }}</td>
                                                <td>{{ $item->lote }}</td>
                                                <td>{{ $item->guia }}</td>
                                                <td>{{ $item->bins }}</td>
                                                <td>{{ $item->kilos }}</td>
                                                <td>{{ $item->peso_prom_bins }}</td>
                                                <td>{{ $item->temp_lote }}</td>
                                                <td>{{ $item->Planta->nombre }}</td>
                                                <td>{{ $item->inspector }}</td>
                                                <td>{{ $item->frutos_muestra }}</td>

                                                <!--Calidad-->
                                                <td>{{ $item->pre_calibre_porcent }}</td>
                                                <td>{{ $item->sobre_calibre_porcent }}</td>
                                                <td>{{ $item->chanchito_blanco_porcent }}</td>
                                                <td>{{ $item->deformes_porcent }}</td>
                                                <td>{{ $item->heridas_cicatrizadas_porcent }}</td>
                                                <td>{{ $item->manchas_porcent }}</td>
                                                <td>{{ $item->russet_porcent }}</td>
                                                <td>{{ $item->dano_roedor_porcent }}</td>
                                                <td>{{ $item->dano_insectos_porcent }}</td>
                                                <td>{{ $item->pedunculo_largo_porcent }}</td>
                                                <td>{{ $item->golpe_sol_porcent }}</td>
                                                <td>{{ $item->etiolado_porcent }}</td>
                                                <td>{{ $item->lenticelosis_porcent }}</td>
                                                <td>{{ $item->escamas_porcent }}</td>
                                                <td>{{ $item->fumagina_porcent }}</td>
                                                <td>{{ $item->otra_variedad_porcent }}</td>
                                                <td>{{ $item->sin_pedunculo_verde_porcent }}</td>
                                                <td>{{ $item->sin_pedunculo_seco_porcent }}</td>
                                                <td>{{ $item->frutos_verdes_porcent }}</td>
                                                <td>{{ $item->dano_trips_porcent }}</td>
                                                <td>{{ $item->quimera_porcent }}</td>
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
                                                <td>{{ $item->pudriciones_porcent }}</td>
                                                <td>{{ $item->pudricion_peduncular_porcent }}</td>
                                                <td>{{ $item->heridas_porcent }}</td>
                                                <td>{{ $item->machucones_porcent }}</td>
                                                <td>{{ $item->quemado_sol_porcent }}</td>
                                                <td>{{ $item->sin_pedunculo_porcent }}</td>
                                                <td>{{ $item->sobremaduros_porcent }}</td>
                                                <td>{{ $item->virado_porcent }}</td>
                                                <td>{{ $item->desgarros_porcent }}</td>
                                                <td>{{ $item->heridas_tijeras_porcent }}</td>
                                                <td>{{ $item->deshidratacion_porcent }}</td>
                                                <td>{{ $item->dano_heladas_porcent }}</td>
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

                                                <!--Otros-->
                                                <td>{{ $item->exportable }}</td>
                                                <td>{{ $item->comercial }}</td>

                                                <!--Calibres-->
                                                @foreach ($calibresExportadoras as $cals)

                                                    @php
                                                        if(PaltasRecepcionCalibre::where('recepcion_id', $item->recepcion_id)->where('numero', $item->numero)->where('calibre_id', $cals->id)->first()){
                                                            $calibresFindGet       = PaltasRecepcionCalibre::where('recepcion_id', $item->recepcion_id)->where('numero', $item->numero)->where('calibre_id', $cals->id)->first();
                                                            $calibrePorcent        = $calibresFindGet->porcentaje;
                                                        } else {
                                                            $calibrePorcent        = 0;
                                                        }

                                                    @endphp

                                                    <td>{{ $calibrePorcent }}</td>
                                                @endforeach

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

