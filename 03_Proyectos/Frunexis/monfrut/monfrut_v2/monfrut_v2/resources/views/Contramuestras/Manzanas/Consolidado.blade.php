@extends('plantillas.Plataforma')
@section('content')
@include('Spinner.Spinner')

<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->

        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
            <!--begin::Toolbar container-->
            <div id="kt_app_toolbar_container" class="app-container  d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">CONSOLIDADO CONTRAMUESTRAS MANZANAS | {{ $exportadora->nombre }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('contramuestras.manzanas.index') }}" class="text-muted text-hover-primary">Contramuestras</a>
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

                        <div class="row">
                            <div class="row">
                                <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                    <div class="animate__animated animate__fadeInLeft">
                                        <img src="{{ asset('img/logo/logoSF.png') }}" width="110px" height="55px" alt="">
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3 d-flex justify-content-end d-flex align-items-center">
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                        <button class="btn btn-outline btn-outline-dashed btn-outline-primary btn-active-light-primary btn-sm mr-3" id="buttonToggle">
                                            Filtro avanzado
                                            <span class="svg-icon svg-icon-2">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M21.7 18.9L18.6 15.8C17.9 16.9 16.9 17.9 15.8 18.6L18.9 21.7C19.3 22.1 19.9 22.1 20.3 21.7L21.7 20.3C22.1 19.9 22.1 19.3 21.7 18.9Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M11 20C6 20 2 16 2 11C2 6 6 2 11 2C16 2 20 6 20 11C20 16 16 20 11 20ZM11 4C7.1 4 4 7.1 4 11C4 14.9 7.1 18 11 18C14.9 18 18 14.9 18 11C18 7.1 14.9 4 11 4ZM8 11C8 9.3 9.3 8 11 8C11.6 8 12 7.6 12 7C12 6.4 11.6 6 11 6C8.2 6 6 8.2 6 11C6 11.6 6.4 12 7 12C7.6 12 8 11.6 8 11Z" fill="currentColor"/>
                                                </svg>
                                            </span>
                                        </button>

                                        <!--Descargar Excel-->
                                        {{-- <form action="{{ route('contramuestras.carozos.ExportExcel') }}" class="aviso-Descarga" method="GET">
                                            @csrf

                                            <input type="hidden" name="exportadora_id" value="{{ $exportadora->id }}">
                                            <input type="hidden" name="productor_id" value="{{ $RequestProductores }}">
                                            <input type="hidden" name="csg" value="{{ $RequestCSG }}">
                                            <input type="hidden" name="variedad_id" value="{{ $RequestVariedades }}">

                                            <button type="submit" class="btn btn-outline btn-outline-dashed btn-outline-success btn-active-light-success btn-sm" id="buttonToggle">
                                                Descargar
                                                <img src="{{ asset('img/svg/excel.png') }}" width="19px" alt="">
                                           </button>
                                        </form> --}}

                                    </div>
                                </div>
                            </div>
                        </div>
                        <br>


                         <!--Busqueda Filtro-->
                         <section>
                            <div class="row">
                                <div class="col-12">
                                    <section style="display: none" id="SectionToggle">
                                        <form action="{{ route('contramuestras.manzanas.consolidado') }}" class="mt-5" method="GET">
                                            @csrf

                                            <input type="hidden" name="exportadora_id" value="{{ $exportadora->id }}">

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
                                                        <input type="text" name="csg" class="form-control form-control-sm form-control-solid border-secondary SPC" placeholder="Indique CSG">
                                                    </div>
                                                </div>

                                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                    <div class="form-group text-input">
                                                        <label>Productor</label>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="productor_id" id="productor_id_2"   data-placeholder="Seleccione Productor" data-allow-clear="true" data-control="select2">
                                                            <option></option>
                                                            @foreach ($productores as $item)
                                                                <option value="{{ $item->id }}">{{ $item->razon_social }}</option>
                                                            @endforeach
                                                        </select>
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
                            <br>
                        </section>
                        <br>



                         <!--Tablas-->
                         <section>
                            <div class="scroll-table">
                                <table id="Consolidados" class="table table-hover table-row-bordered table-responsive no-wrap gy-1">
                                    <thead class="azul-tabla text-white">
                                        <tr class="fw-bold fs-7">
                                            <th class="border text-center px-2">ID</th>
                                            <th class="border text-center">Exportadora</th>
                                            <th class="border text-center">Productor</th>
                                            <th class="border text-center">CSG</th>
                                            <th class="border text-center">Campo</th>
                                            <th class="border text-center">Especie</th>
                                            <th class="border text-center">Variedad</th>
                                            <th class="border text-center">Embalaje</th>
                                            <th class="border text-center">Etiqueta</th>
                                            <th class="border text-center">Peso STD</th>
                                            <th class="border text-center">Inspector</th>
                                            <th class="border text-center">Fecha Proceso</th>
                                            <th class="border text-center">Fecha Inspección</th>
                                            <th class="border text-center">Planta</th>
                                            <th class="border text-center">Temporada</th>
                                            <th class="border text-center">T°</th>
                                            <th class="border text-center">Frutos Muestra</th>
                                            <th class="border text-center">Lote</th>
                                            <th class="border text-center">Peso Proceso</th>
                                            <th class="border text-center">Peso Inspección</th>
                                            <th class="border text-center">Apariencia Apertura</th>
                                            <th class="border text-center">N° PLU</th>
                                            <th class="border text-center">Calibre</th>
                                            <th class="border text-center">Categoría</th>

                                            <th class="border text-center">Sin PLU</th>
                                            <th class="border text-center">Con PLU</th>
                                            <th class="border text-center">Sobre Calibre</th>
                                            <th class="border text-center">Bajo Calibre</th>
                                            <th class="border text-center">Calibre OK</th>


                                             <!--Calidad-->
                                            <th class="border text-center">Coloración Blanca (%)</th>
                                            <th class="border text-center">Coloración Rojiza (%)</th>
                                            <th class="border text-center">Corcho (%)</th>
                                            <th class="border text-center">Daño Por Granizo (%)</th>
                                            <th class="border text-center">Daño Por Helada (%)</th>
                                            <th class="border text-center">Falta De Color De Cubrimiento (%)</th>
                                            <th class="border text-center">Deformes (%)</th>
                                            <th class="border text-center">Golpe De Sol (Leve / Severo) (%)</th>
                                            <th class="border text-center">Infiltración (%)</th>
                                            <th class="border text-center">Manchas (%)</th>
                                            <th class="border text-center">Bajo Calibre (%)</th>
                                            <th class="border text-center">Sobre Calibre (%)</th>
                                            <th class="border text-center">Ramaleo (%)</th>
                                            <th class="border text-center">Roce (%)</th>
                                            <th class="border text-center">Russet Peduncular (%)</th>
                                            <th class="border text-center">Russet Superficial (%)</th>
                                            <th class="border text-center">Venturia (%)</th>
                                            <th class="border text-center">Cruce Categoría (%)</th>
                                            <th class="border text-center">Otros Calidad (%)</th>
                                            <th class="border text-center">Sum. Calidad (%)</th>


                                             <!--Condición-->
                                            <th class="border text-center">Bitter Pit (%)</th>
                                            <th class="border text-center">Chanchito Blanco (%)</th>
                                            <th class="border text-center">Corazón Acuoso (%)</th>
                                            <th class="border text-center">Corazón Mohoso (%)</th>
                                            <th class="border text-center">Daño De Polilla (%)</th>
                                            <th class="border text-center">Desgarro Peduncular (%)</th>
                                            <th class="border text-center">Deshidratación De Fruto (%)</th>
                                            <th class="border text-center">Escaldado Superficial (%)</th>
                                            <th class="border text-center">Escama De San Jose (%)</th>
                                            <th class="border text-center">Grietas Cheking (%)</th>
                                            <th class="border text-center">Grietas Cracking (%)</th>
                                            <th class="border text-center">Grietas Flecking (%)</th>
                                            <th class="border text-center">Herida Peduncular (%)</th>
                                            <th class="border text-center">Herida Abierta (%)</th>
                                            <th class="border text-center">Herida Cicatrizada (%)</th>
                                            <th class="border text-center">Machucón (%)</th>
                                            <th class="border text-center">Lenticelosis (%)</th>
                                            <th class="border text-center">Pardeamiento Interno (%)</th>
                                            <th class="border text-center">Partidura Peduncular (%)</th>
                                            <th class="border text-center">Pudriciones (%)</th>
                                            <th class="border text-center">Pulgón Lanígero (%)</th>
                                            <th class="border text-center">Quemadura De Sol (%)</th>
                                            <th class="border text-center">Residuos Quimicos (%)</th>
                                            <th class="border text-center">Sobremadurez (%)</th>
                                            <th class="border text-center">Daño Por Tijera (%)</th>
                                            <th class="border text-center">Otros Condicion (%)</th>
                                            <th class="border text-center">Sum. Condición (%)</th>
                                            <th class="border text-center">PSI 1</th>
                                            <th class="border text-center">PSI 2</th>
                                            <th class="border text-center">PSI 3</th>
                                            <th class="border text-center">PSI 4</th>
                                            <th class="border text-center">PSI 5</th>
                                            <th class="border text-center">PSI 6</th>
                                            <th class="border text-center">PSI 7</th>
                                            <th class="border text-center">PSI 8</th>
                                            <th class="border text-center">PSI 9</th>
                                            <th class="border text-center">PSI 10</th>
                                            <th class="border text-center">PSI 11</th>
                                            <th class="border text-center">PSI 12</th>
                                            <th class="border text-center">BRIX 1</th>
                                            <th class="border text-center">BRIX 2</th>
                                            <th class="border text-center">BRIX 3</th>
                                            <th class="border text-center">BRIX 4</th>
                                            <th class="border text-center">BRIX 5</th>
                                            <th class="border text-center">BRIX 6</th>
                                            <th class="border text-center">Frutos Sanos</th>
                                            <th class="border text-center px-3">Total Defectos</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-center">
                                        @foreach ($contramuestras as $item)

                                            <tr>
                                                <td>{{ $item->id }}</td>
                                                <td>{{ $item->Exportadora->nombre }}</td>
                                                <td>{{ $item->Productor->razon_social }}</td>
                                                <td>{{ $item->Campo->csg }}</td>
                                                <td>{{ $item->Campo->nombre }}</td>
                                                <td>{{ $item->Especie->familia }}</td>
                                                <td>{{ $item->Variedad->nombre }}</td>
                                                <td>{{ $item->embalaje }}</td>
                                                <td>{{ $item->etiqueta }}</td>
                                                <td>{{ $item->peso_std }}</td>
                                                <td>{{ $item->inspector }}</td>
                                                <td>{{ $item->fecha_proceso->format('d-m-Y') }}</td>
                                                <td>{{ $item->fecha_inspeccion->format('d-m-Y') }}</td>
                                                <td>{{ $item->planta }}</td>
                                                <td>{{ $item->temporada }}</td>
                                                <td>{{ $item->temperatura }}</td>
                                                <td>{{ $item->frutos_muestra }}</td>
                                                <td>{{ $item->lote }}</td>
                                                <td>{{ $item->peso_proceso }}</td>
                                                <td>{{ $item->peso_inspeccion }}</td>
                                                <td>{{ $item->apariencia_apertura }}</td>
                                                <td>{{ $item->plu_numero }}</td>
                                                <td>{{ $item->calibre }}</td>
                                                <td>{{ $item->categoria }}</td>
                                                <td>{{ $item->sin_plu_porcent }}</td>
                                                <td>{{ $item->con_plu_porcent }}</td>
                                                <td>{{ $item->sobre_calibre_porcent }}</td>
                                                <td>{{ $item->bajo_calibre_porcent }}</td>
                                                <td>{{ $item->calibre_ok_porcent}}</td>


                                                 <!--Calidad-->
                                                <td>{{ $item->coloracion_blanca_porcent }}</td>
                                                <td>{{ $item->coloracion_rojiza_porcent }}</td>
                                                <td>{{ $item->corcho_porcent }}</td>
                                                <td>{{ $item->dano_granizo_porcent }}</td>
                                                <td>{{ $item->dano_helada_porcent }}</td>
                                                <td>{{ $item->falta_color_porcent }}</td>
                                                <td>{{ $item->deformes_porcent }}</td>
                                                <td>{{ $item->golpe_sol_porcent }}</td>
                                                <td>{{ $item->infiltracion_porcent }}</td>
                                                <td>{{ $item->manchas_porcent }}</td>
                                                <td>{{ $item->bajo_calibre_porcent }}</td>
                                                <td>{{ $item->sobre_calibre_porcent }}</td>
                                                <td>{{ $item->ramaleo_porcent }}</td>
                                                <td>{{ $item->roce_porcent }}</td>
                                                <td>{{ $item->russet_peduncular_porcent }}</td>
                                                <td>{{ $item->russet_superficial_porcent }}</td>
                                                <td>{{ $item->venturia_porcent }}</td>
                                                <td>{{ $item->cruce_categoria_porcent }}</td>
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
                                                <td>{{ $item->otros_condicion_porcent }}</td>
                                                <td>{{ $item->sum_condicion }}</td>

                                                <td>{{ $item->psi_1 }}</td>
                                                <td>{{ $item->psi_2 }}</td>
                                                <td>{{ $item->psi_3 }}</td>
                                                <td>{{ $item->psi_4 }}</td>
                                                <td>{{ $item->psi_5 }}</td>
                                                <td>{{ $item->psi_6 }}</td>
                                                <td>{{ $item->psi_7 }}</td>
                                                <td>{{ $item->psi_8 }}</td>
                                                <td>{{ $item->psi_9 }}</td>
                                                <td>{{ $item->psi_10 }}</td>
                                                <td>{{ $item->psi_11 }}</td>
                                                <td>{{ $item->psi_12 }}</td>
                                                <td>{{ $item->brix_1 }}</td>
                                                <td>{{ $item->brix_2 }}</td>
                                                <td>{{ $item->brix_3 }}</td>
                                                <td>{{ $item->brix_4 }}</td>
                                                <td>{{ $item->brix_5 }}</td>
                                                <td>{{ $item->brix_6 }}</td>
                                                <td>{{ $item->frutos_sanos_porcent }}</td>
                                                <td>{{ $item->total_defectos }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                             <!--Pagination-->
                            {{-- <section class="d-flex justify-content-end mt-3">
                                <div class="row">
                                    <ul class="pagination pagination-circle">
                                        {{ $contramuestras->withQueryString()->links() }}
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


<!--Validaciones Filtros-->
<script>
    $(document).ready(function() {
        $('#buttonFilter').click(function() {
            var fechaDesde = $('#start_date').val();

            if(fechaDesde != ""){
                $('#end_date').prop('required', true);
            } else{
                $('#end_date').prop('required', false);
            }

        });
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
