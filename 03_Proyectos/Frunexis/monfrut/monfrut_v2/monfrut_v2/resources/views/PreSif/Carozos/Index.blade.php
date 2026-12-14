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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">RECEPCIONES DE CAROZOS</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('home') }}" class="text-muted text-hover-primary">Home</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Recepciones</li>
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
                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                <div class="d-flex">
                                    <span class="svg-icon svg-icon-2 svg-icon-success">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                    <h5 class="fs-7 ml-3">LISTA DE RECEPCIONES</h5>
                                </div>
                                <div class="separator separator-dotted border-secondary my-1"></div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-5 d-flex justify-content-end mb-3">
                                <button class="btn btn-outline btn-outline-dashed btn-outline-primary btn-active-light-primary btn-sm mr-3" id="buttonToggle">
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



                        <!--Busqueda Filtro-->
                        <section>
                            <div class="row">
                                <div class="col-12">
                                    <section style="display: none" id="SectionToggle">
                                        <form action="{{ route('preSif.carozos.index') }}" class="mt-5" method="GET">
                                            @csrf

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
                                                        <input type="text" name="lote" id="lote" class="form-control form-control-sm form-control-solid border-secondary SPC" placeholder="Indique un N°">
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
                                                        <label>CSG</label>
                                                        <input type="text" name="csg" inputmode="numeric" class="form-control form-control-sm form-control-solid border-secondary" placeholder="Escriba CSG">
                                                    </div>
                                                </div>

                                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                    <div class="form-group text-input">
                                                        <label>Especie</label>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="especie_id"   data-placeholder="Seleccione Especie" data-allow-clear="true" data-control="select2">
                                                            <option></option>
                                                            @foreach ($especies as $item)
                                                                <option value="{{ $item->id }}">{{ $item->nombre }}</option>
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

                                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                    <div class="form-group">
                                                        <label>Exportadora</label>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="exportadora_id" aria-label="Select example">
                                                            <option></option>
                                                            @foreach ($exportadoras as $item)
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
                            <div class="table-responsive scroll-table">
                                <table class="table table-hover table-row-bordered no-wrap gy-2">
                                    <thead class="azul-tabla text-white">
                                        <tr class="fw-bold fs-7">
                                            <th class="border text-center">Informe</th>
                                            <th class="border text-center">Fecha Recepción</th>
                                            <th class="border text-center">% Exportable</th>
                                            <th class="border text-center">Lote</th>
                                            <th class="border text-center">Guía</th>
                                            <th class="border text-center">Especie</th>
                                            <th class="border text-center">Variedad</th>
                                            <th class="border text-center">Exportadora</th>
                                            <th class="border text-center">CSG</th>
                                            <th class="border text-center">Productor</th>
                                            <th class="border text-center">Campo/Predio</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-center">
                                        @foreach ($recepciones as $item)

                                            <tr>
                                                <td>
                                                    <a href="{{ route('preSif.carozos.InformePDF', $item->id) }}" target="_blank">
                                                        <img src="{{ asset('img/svg/pdf.png') }}" width="19px" alt="">
                                                    </a>
                                                </td>

                                                <td>{{ $item->fecha_recepcion->format('d-m-Y') }}</td>
                                                <td><b>{{ $item->exportable_porcent }}</b></td>
                                                <td>@if($item->lote != "") {{ $item->lote }} @else <i style="font-size: 17px" class="fa-solid fa-triangle-exclamation text-danger"></i> @endif</td>
                                                <td>@if($item->guia != "") {{ $item->guia }} @else <i style="font-size: 17px" class="fa-solid fa-triangle-exclamation text-danger"></i> @endif</td>
                                                <td>{{ $item->especie }}</td>
                                                <td>{{ $item->variedad }}</td>
                                                <td>{{ $item->exportadora }}</td>
                                                <td>{{ $item->csg }}</td>
                                                <td>{{ $item->productor }}</td>
                                                <td>{{ $item->campo }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                             <!--Pagination-->
                            <section class="d-flex justify-content-end mt-3">
                                <div class="row">
                                    <ul class="pagination pagination-circle">
                                        {{ $recepciones->withQueryString()->links() }}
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


<!--Validación eliminar-->
<script>
    function Eliminar(){
        Swal.fire({
            text: "Lo sentimos no estas autorizado para esta operación",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });
    }
</script>




<!--VALIDACION SIN LOTE-->
<script>
    $( "#submitRecepcion" ).on( "click", function() {

        var LoteRecepcion    = $('#lote').val();

        if(LoteRecepcion == ""){

            var alertSinLote = confirm(
                'Tu recepción no tiene un lote asignado, esta seguro de guardar los datos? \n Si desea continuar apriete Aceptar'
                );

            if(alertSinLote == true){
                return true;
            } else{
                return false;
            }

        }

    } );
</script>






<!--Estado Inspector-->
<script>
    function Estadoinspector(){
        Swal.fire({
            html: "Lo sentimos este reporte esta inactivo para <b>inspectores</b>, consulta con tu administrador del sistema",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });
    }
</script>


<!--Enviar email-->
<script>
    $('.Email-enviar').submit(function(g){
         g.preventDefault();

       this.submit();

       });
</script>
@if (session('Enviar-email') == 'ok')

<script>
    toastr.success('Email enviado exitosamente!', 'Bien Hecho!', { "closeButton": true });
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





<!--Validacion-->
@if (session('Validacion') == 'ok')

<script>
    Swal.fire({
            text: "Lo sentimos, este lote ya se encuentra registrado en esta temporada, favor revisa tu información",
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
