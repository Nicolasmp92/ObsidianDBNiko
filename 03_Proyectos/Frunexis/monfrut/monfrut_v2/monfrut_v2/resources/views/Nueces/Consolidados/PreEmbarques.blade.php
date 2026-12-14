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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-5 flex-column justify-content-center my-0">CONSOLIDADO DE PRE EMBARQUES | {{ $exportadora->nombre }} | {{ $especie->nombre }}</h1>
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
                                        <img src="{{ asset('img/logo/logoSF.png') }}" width="120px" height="70px" alt="">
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

                                        <form action="{{ route('nueces.preEmbarques.consolidados.ExcelPreEmbarques') }}" class="aviso-Descarga" method="GET" id="form-data">
                                            @csrf

                                             <!--Input Hidden-->
                                             <input type="hidden" name="url" value="{{ $DescargaConsolidadosNueces }}">
                                             <input type="hidden" name="exportadora_id" value="{{ $exportadora->id }}">
                                             <input type="hidden" name="especie_id" value="{{ $especie->id }}">
                                             <input type="hidden" name="start_date" value="{{ $fromDate }}">
                                             <input type="hidden" name="end_date" value="{{ $toDate }}">
                                             <input type="hidden" name="variedad_id" value="{{ $RequestVariedades }}">
                                             <input type="hidden" name="contenedor" value="{{ $RequestContenedores }}">
                                             <input type="hidden" name="nave" value="{{ $RequestNaves }}">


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
                                        <form action="{{ route('nueces.preEmbarques.consolidados.preEmbarques') }}" class="" method="GET">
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
                                                        <label>N° Contenedor</label>
                                                        <input type="text" name="contenedor" class="form-control form-control-sm form-control-solid border-secondary">
                                                    </div>
                                                </div>

                                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                    <div class="form-group text-input">
                                                        <label>Variedad</label>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="variedad_id"  data-placeholder="Seleccione Variedad" data-allow-clear="true" data-control="select2">
                                                            <option></option>
                                                            @foreach ($variedades as $item)
                                                                <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                                  <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                    <div class="form-group text-input">
                                                        <label>Nave</label>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="nave"  data-placeholder="Seleccione Nave" data-allow-clear="true" data-control="select2">
                                                            <option></option>
                                                            @foreach ($naves as $item)
                                                                <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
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
                        <br>


                         <!--Tabla-->
                         <section>
                            <div class="table-responsive scroll-table">
                                <table class="table table-row-bordered text-center table-hover no-wrap compact gy-1 mb-5">
                                    <thead class="azul-tabla text-white">
                                        <tr  class="fw-bold fs-7 text-center">
                                            <td class="text-center border px-2">Inspection Date</td>
                                            <td class="text-center border px-2">Exporter</td>
                                            <td class="text-center border px-2">Order</td>
                                            <td class="text-center border px-2">Specie</td>
                                            <td class="text-center border px-2">Variety</td>
                                            <td class="text-center border px-2">Container</td>
                                            <td class="text-center border px-2">Dispatch Date</td>
                                            <td class="text-center border px-2">Vessel</td>
                                            <td class="text-center border px-2">Storage</td>

                                            <!--EXTERNOS-->
                                            <th class="text-center border px-2">Open shell (%)</th>
                                            <th class="text-center border px-2">Broken walnut (%)</th>
                                            <th class="text-center border px-2">Cracked walnut (%)</th>
                                            <th class="text-center border px-2">Split walnut (%)</th>
                                            <th class="text-center border px-2">Adhering hull presence (%)</th>
                                            <th class="text-center border px-2">Slight stains (%)</th>
                                            <th class="text-center border px-2">Serius stains (%)</th>
                                            <th class="text-center border px-2">Imperfect shell (%)</th>
                                            <th class="text-center border px-2">Slight stain golden (%)</th>
                                            <th class="text-center border px-2">Serius stain golden (%)</th>
                                            <th class="text-center border px-2">Other defects (%)</th>
                                            <th class="text-center border px-2">Healthy shell (%)</th>
                                            <th class="text-center border px-2">Total External</th>
                                            <th class="text-center border px-2">Score External</th>


                                            <!--INTERNOS-->
                                            <th class="text-center border px-2">Insects damage (%)</th>
                                            <th class="text-center border px-2">Active fungus (%)</th>
                                            <th class="text-center border px-2">Inactive fungus (%)</th>
                                            <th class="text-center border px-2">Slight shriveling (%)</th>
                                            <th class="text-center border px-2">Slight shriveling (%)</th>
                                            <th class="text-center border px-2">Slight stains (%)</th>
                                            <th class="text-center border px-2">Serius stains (%)</th>
                                            <th class="text-center border px-2">Empty nuts (%)</th>
                                            <th class="text-center border px-2">Orange spot (%)</th>
                                            <th class="text-center border px-2">Rancidity (%)</th>
                                            <th class="text-center border px-2">attached membrane (%)</th>
                                            <th class="text-center border px-2">Other defects (%)</th>
                                            <th class="text-center border px-2">Healthy seed (%)</th>
                                            <th class="text-center border px-2">Total Internal (%)</th>
                                            <th class="text-center border px-2">Score Internal</th>

                                            <!--Calibres-->
                                            <th class="text-center border px-2">Pre Caliber (%)</th>
                                            <th class="text-center border px-2">Size < 26 (%)</th>
                                            <th class="text-center border px-2">Size 26-28 (%)</th>
                                            <th class="text-center border px-2">Size 28-30 (%)</th>
                                            <th class="text-center border px-2">Size 30-32 (%)</th>
                                            <th class="text-center border px-2">Size 32-34 (%)</th>
                                            <th class="text-center border px-2">Size 34-36 (%)</th>
                                            <th class="text-center border px-2">Size > 36 (%)</th>

                                            <!--Colores-->
                                            <th class="text-center border px-2">Extra Light (%)</th>
                                            <th class="text-center border px-2">Light (%)</th>
                                            <th class="text-center border px-2">Light Ambar (%)</th>
                                            <th class="text-center border px-2">Ambar (%)</th>
                                            <th class="text-center border px-2">Yellow (%)</th>

                                            <!--Rendimiento-->
                                            <th class="text-center border px-2">Cracking Out Yield (%)</th>
                                            <th class="text-center border px-2">Edible Cracking Out Yield (%)</th>
                                        </tr>
                                    </thead>
                                    <tbody class="fs-7 text-center gy-4">
                                        @foreach ($preEmbarques as $item)

                                            <tr>
                                                <td>{{ $item->fecha->format('Y-m-d') }}</td>
                                                <td>{{ $item->exportadora }}</td>
                                                <td>{{ $item->orden }}</td>
                                                <td>{{ $item->especie }}</td>
                                                <td>{{ $item->variedad }}</td>
                                                <td>{{ $item->contenedor }}</td>
                                                <td>@if($item->fecha_despacho != "") {{ $item->fecha_despacho->format('Y-m-d') }} @endif</td>
                                                <td>{{ $item->nave }}</td>
                                                <td>{{ $item->planta }}</td>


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
                                                <td>{{ $item->nota_externos }}</td>

                                                <!--Externos-->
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
                                                <td>{{ $item->nota_internos }}</td>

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

                                                <!--Rendimiento-->
                                                <td>{{ $item->rendimiento_porcent }}</td>
                                                <td>{{ $item->rendimiento_comestible_porcent }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <!--Pagination-->
                            <section class="d-flex justify-content-end mt-3">
                                <div class="row">
                                    <ul class="pagination pagination-circle">
                                        {{ $preEmbarques->withQueryString()->links() }}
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
                        link.download = 'Consolidado Pre Embarques de Nueces - QC MANAGER.xlsx';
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

