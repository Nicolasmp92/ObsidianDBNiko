@extends('plantillas.Plataforma')
@section('content')
@include('Spinner.Spinner')

<link rel="stylesheet" href="{{ asset('css/SpinnerDescarga.css')}}">



<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">

            <!--begin::Toolbar container-->
            <div id="kt_app_toolbar_container" class="app-container  d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">CONSOLIDADO DESPACHOS | PLANTA: {{ $planta }} | ESPECIE: {{ $especie }}</h1>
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
                                       @include('Includes.ImagenLogoSF')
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

                                        <form action="{{ route('despachos.consolidados.despachos.ExportExcel') }}" class="aviso-Descarga" method="GET" id="form-data">
                                            @csrf

                                            <!--Input Hidden-->
                                            <input type="hidden" name="url" value="{{ $DescargaConsolidadosDespachos }}">

                                            <input type="hidden" name="planta" value="{{ $planta }}">
                                            <input type="hidden" name="especie" value="{{ $especie }}">
                                            <input type="hidden" name="start_date" value="{{ $fromDate }}">
                                            <input type="hidden" name="end_date" value="{{ $toDate }}">
                                            <input type="hidden" name="temporada" value="{{ $RequestTemporadas }}">
                                            <input type="hidden" name="nave" value="{{ $RequestNaves }}">
                                            <input type="hidden" name="exportadora" value="{{ $RequestExportadoras }}">
                                            <input type="hidden" name="recibidor" value="{{ $RequestRecibidores }}">
                                            <input type="hidden" name="booking" value="{{ $RequestBooking }}">
                                            <input type="hidden" name="contenedor" value="{{ $RequestContenedor }}">



                                            <button type="submit" class="btn btn-outline  btn-outline-success btn-active-light-primary btn-sm ml-2">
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
                                        <form action="{{ route('despachos.consolidados.despachos') }}" class="" method="GET">
                                            @csrf

                                             <!--Input Hidden-->
                                             <input type="hidden" name="planta" value="{{ $planta }}">
                                             <input type="hidden" name="especie" value="{{ $especie }}">

                                             <div class="row">
                                                <div class="col-12 col-md-3 col-lg-3 col-xl-2 mb-3">
                                                    <div class="form-group text-input">
                                                        <label>Desde</label>
                                                        <input type="date" name="start_date" id="start_date" class="form-control form-control-sm form-control-solid border-secondary">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-3 col-lg-3 col-xl-2 mb-3">
                                                    <div class="form-group text-input">
                                                        <label>Hasta</label>
                                                        <input type="date" name="end_date" id="end_date" class="form-control form-control-sm form-control-solid border-secondary">
                                                    </div>
                                                </div>

                                                <div class="col-12 col-md-3 col-lg-3 col-xl-2 mb-1">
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
                                                <div class="col-12 col-md-3 col-lg-3 col-xl-2 mb-1">
                                                    <div class="form-group text-input">
                                                        <label>Naves</label>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="nave" data-control="select2" data-placeholder="Seleccione Nave" data-allow-clear="true">
                                                            <option></option>
                                                            @foreach ($naves as $item)
                                                                <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-3 col-lg-3 col-xl-2 mb-1">
                                                    <div class="form-group text-input">
                                                        <label>Exportadora</label>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="exportadora">
                                                            <option></option>
                                                            @foreach ($exportadoras as $item)
                                                                <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-3 col-lg-3 col-xl-2 mb-1">
                                                    <div class="form-group text-input">
                                                        <label>Recibidor</label>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="recibidor">
                                                            <option></option>
                                                            @foreach ($recibidores as $item)
                                                                <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-3 col-lg-3 col-xl-2 mb-3">
                                                    <div class="form-group text-input">
                                                        <label>N° Contenedor</label>
                                                        <input type="text" name="contenedor" class="form-control form-control-sm form-control-solid border-secondary text-uppercase" placeholder="Indique un N°">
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
                                            <br>
                                        </form>
                                    </section>
                                </div>
                            </div>
                        </section>




                        <!--Tabla-->
                        <section>
                            <div class="table-responsive scroll-table">
                                <table class="table table-row-bordered text-center table-hover no-wrap compact  gy-1 mb-2">
                                    <thead class="azul-tabla text-white">
                                        <tr  class="fw-bold fs-7 text-center">

                                            <td class="text-center border px-2">Fecha</td>
                                            <td class="text-center border px-2">Código</td>
                                            <td class="text-center border px-2">Nave</td>
                                            <td class="text-center border px-2">Exportadora</td>
                                            <td class="text-center border px-2">Recibidor</td>
                                            <td class="text-center border px-2">Especie</td>
                                            <td class="text-center border px-2">Puerto Salida</td>
                                            <td class="text-center border px-2">País Destino</td>
                                            <td class="text-center border px-2">Puerto Destino</td>
                                            <td class="text-center border px-2">Planta</td>
                                            <td class="text-center border px-2">N° Contenedor</td>
                                            <td class="text-center border px-2">Hora Inicio</td>
                                            <td class="text-center border px-2">Hora Término</td>
                                            <td class="text-center border px-2">Instructivo</td>
                                            <td class="text-center border px-2">Booking</td>
                                            <td class="text-center border px-2">Cant. Pallet</td>
                                            <td class="text-center border px-2">T° Seteo</td>
                                            <td class="text-center border px-2">Termógrafo 1</td>
                                            <td class="text-center border px-2">Termógrafo 2</td>
                                            <td class="text-center border px-2">Inspector</td>
                                            <td class="text-center border px-2">Sello Naviera</td>
                                            <td class="text-center border px-2">Sello Planta</td>
                                            <td class="text-center border px-2">Sello SAG</td>
                                            <td class="text-center border px-2">Sello Lavado</td>
                                            <td class="text-center border px-2">Despachador</td>
                                            <td class="text-center border px-2">Empresa Transporte</td>
                                            <td class="text-center border px-2">Patente Camión</td>
                                            <td class="text-center border px-2">Patente Carro</td>
                                            <td class="text-center border px-2">N° Guía</td>
                                            <td class="text-center border px-2">Chofer</td>
                                            <td class="text-center border px-2">Rut Chofer</td>
                                            <td class="text-center border px-2">Fono Chofer</td>
                                            <td class="text-center border px-2">Resolución</td>
                                            <td class="text-center border px-2">Observaciones</td>

                                            <td class="text-center border px-2">N° Container</td>
                                            <td class="text-center border px-2">Fabricacion</td>
                                            <td class="text-center border px-2">Agujeros</td>
                                            <td class="text-center border px-2">Sin Etiquetas</td>
                                            <td class="text-center border px-2">Sello Pretrip</td>
                                            <td class="text-center border px-2">Pre Enfriado</td>
                                            <td class="text-center border px-2">Sin Etiqueta</td>
                                            <td class="text-center border px-2">Suciedad</td>
                                            <td class="text-center border px-2">Seco</td>
                                            <td class="text-center border px-2">Plagas</td>
                                            <td class="text-center border px-2">Olores</td>
                                            <td class="text-center border px-2">Hermetico</td>
                                            <td class="text-center border px-2">Espacios</td>
                                            <td class="text-center border px-2">Packing List</td>
                                            <td class="text-center border px-2">Refigeracion Detenida</td>
                                            <td class="text-center border px-2">T°</td>
                                            <td class="text-center border px-2">Bufandas</td>
                                            <td class="text-center border px-2">Identificacion Cajas</td>
                                            <td class="text-center border px-2">Estado Carga</td>
                                            <td class="text-center border px-2">Altura</td>
                                            <td class="text-center border px-2">Registro T°</td>
                                            <td class="text-center border px-2">Termografos</td>
                                            <td class="text-center border px-2">Pallets Ordenados</td>
                                            <td class="text-center border px-2">Cierre Carga</td>
                                            <td class="text-center border px-2">Sellos Doc.</td>
                                            <td class="text-center border px-2">Etileno</td>
                                            <td class="text-center border px-2">Verifica T° Seteo</td>
                                        </tr>
                                    </thead>
                                    <tbody class="fs-7 text-center gy-4">
                                        @foreach ($muestras as $item)

                                            <tr>
                                                <td>{{ $item->fecha->format('d-m-Y') }}</td>
                                                <td>{{ $item->codigo }}</td>
                                                <td>{{ $item->nave }}</td>
                                                <td>{{ $item->exportadora }}</td>
                                                <td>{{ $item->recibidor }}</td>
                                                <td>{{ $item->especie }}</td>
                                                <td>{{ $item->puerto_salida }}</td>
                                                <td>{{ $item->pais_destino }}</td>
                                                <td>{{ $item->puerto_destino }}</td>
                                                <td>{{ $item->planta }}</td>
                                                <td>{{ $item->contenedor }}</td>
                                                <td>{{ $item->hora_inicio }}</td>
                                                <td>{{ $item->hora_termino }}</td>
                                                <td>{{ $item->instructivo }}</td>
                                                <td>{{ $item->booking }}</td>
                                                <td>{{ $item->cant_pallet }}</td>
                                                <td>{{ $item->temperatura_seteo }}</td>
                                                <td>{{ $item->tipo_termografo }}</td>
                                                <td>{{ $item->tipo_termografo_2 }}</td>
                                                <td>{{ $item->inspector }}</td>
                                                <td>{{ $item->sellos_naviera }}</td>
                                                <td>{{ $item->sellos_planta }}</td>
                                                <td>{{ $item->sellos_sag_usda }}</td>
                                                <td>{{ $item->sellos_lavado }}</td>
                                                <td>{{ $item->despachador }}</td>
                                                <td>{{ $item->empresa_transporte }}</td>
                                                <td>{{ $item->patente_camimon }}</td>
                                                <td>{{ $item->patente_carro }}</td>
                                                <td>{{ $item->numero_guia }}</td>
                                                <td>{{ $item->chofer }}</td>
                                                <td>{{ $item->rut_chofer }}</td>
                                                <td>{{ $item->telefono_chofer }}</td>
                                                <td>{{ $item->resolucion }}</td>
                                                <td>{{ $item->observaciones }}</td>
                                                <td>{{ $item->numero_exterior_container }}</td>
                                                <td>{{ $item->fabricacion_exterior_container }}</td>
                                                <td>{{ $item->agujeros_exterior_container }}</td>
                                                <td>{{ $item->sin_etiquetas_exterior_container }}</td>
                                                <td>{{ $item->sello_pretrip_exterior_container }}</td>
                                                <td>{{ $item->pre_enfriado_interior_container }}</td>
                                                <td>{{ $item->sin_etiqueta_interior_container }}</td>
                                                <td>{{ $item->suciedad_interior_container }}</td>
                                                <td>{{ $item->seco_interior_container }}</td>
                                                <td>{{ $item->plagas_interior_container }}</td>
                                                <td>{{ $item->olores_interior_container }}</td>
                                                <td>{{ $item->hermetico_interior_container }}</td>
                                                <td>{{ $item->espacios_libres_interior_container }}</td>
                                                <td>{{ $item->packing_list_inspeccion_carga }}</td>
                                                <td>{{ $item->refigeracion_detenida_inspeccion_carga }}</td>
                                                <td>{{ $item->temperaturas_inspeccion_carga }}</td>
                                                <td>{{ $item->bufandas_inspeccion_carga }}</td>
                                                <td>{{ $item->identificacion_cajas_inspeccion_carga }}</td>
                                                <td>{{ $item->estado_carga_inspeccion_carga }}</td>
                                                <td>{{ $item->altura_inspeccion_carga }}</td>
                                                <td>{{ $item->registro_temp_inspeccion_carga }}</td>
                                                <td>{{ $item->termografos_verificacion_carga }}</td>
                                                <td>{{ $item->pallets_ordenados_inspeccion_carga }}</td>
                                                <td>{{ $item->cierre_carga_inspeccion_carga }}</td>
                                                <td>{{ $item->sellos_doc_inspeccion_carga }}</td>
                                                <td>{{ $item->etileno_inspeccion_carga }}</td>
                                                <td>{{ $item->verifica_temperatura_seteo }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                              <!--Pagination-->
                              <section class="d-flex justify-content-end mt-3">
                                <div class="row">
                                    <ul class="pagination pagination-circle">
                                        {{ $muestras->withQueryString()->links() }}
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






<!-------------ExportacionesExcel----------->
@if (session('ExportacionesExcel') == 'ok')

    <script>
        toastr.success('Tu exportación se ha realizado exitosamente!', 'Datos Exportados!', { "closeButton": true });
    </script>
    @endif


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
                        link.download = 'Consolidado Despachos - QC MANAGER.xlsx';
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
