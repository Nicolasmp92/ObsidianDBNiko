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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">CONTROLES DE PRE FRIO</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('home') }}" class="text-muted text-hover-primary">Home</a>
                        </li>

                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Pre Frío</li>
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
                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-5">
                                <button type="button" class="btn outline-2 no-border" data-bs-toggle="modal" data-bs-target="#registroData">
                                    Crear Registro
                                </button>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 d-flex justify-content-end d-flex align-items-center mb-5">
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

                        <!--Modal Recepcion-->
                        <section>
                            <div class="modal fade" tabindex="-1" id="registroData">
                                <div class="modal-dialog modal-lg-2">
                                    <div class="modal-content no-border">
                                        <div style="height: 60px" class="modal-header no-border azul-tabla">
                                            <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR NUEVO REGISTRO DE PRE FRIO</h3>
                                            <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                                <i class="fa-solid fa-xmark"></i>
                                            </div>
                                        </div>

                                        <div class="modal-body">

                                            <form action="{{ route('sadema.preFrios.save') }}" class="mt-2 Registro-guardar" method="POST">
                                                @csrf

                                                <div class="row">
                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>Fecha <span class="text-danger">*</span></label>
                                                            <input type="date" name="fecha" class="form-control form-control-solid border-secondary"  required="">
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>Especie <span class="text-danger">*</span></label>
                                                            <select class="form-select form-select-solid border-secondary" name="especie_id" id="especie_id" aria-label="Select example" required="">
                                                                <option></option>
                                                                @foreach ($especies as $item)
                                                                    <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>Tipo Embalaje <span class="text-danger">*</span></label>
                                                            <input type="text" name="tipo_embalaje" class="form-control form-control-solid border-secondary text-uppercase" placeholder="Ej. PLASTICO-CARTON-MADERA"  required="">
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>Tipo Ingreso <span class="text-danger">*</span></label>
                                                            <select class="form-select form-select-solid border-secondary" name="tipo_ingreso" id="tipo_ingreso" aria-label="Select example" required="">
                                                                <option></option>
                                                                <option value="PALLET">PALLET</option>
                                                                <option value="BINS">BINS</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div style="display: none" id="sectionPallet" class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>Cantidad Pallet </label>
                                                            <input type="text" inputmode="numeric" name="cant_pallets" id="cant_pallets" class="form-control form-control-solid border-secondary SPC">
                                                        </div>
                                                    </div>

                                                    <div style="display: none" id="sectionBins" class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>Cantidad Bins </label>
                                                            <input type="text" inputmode="numeric" name="cant_bins" id="cant_bins" class="form-control form-control-solid border-secondary SPC">
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>Hora Inicio <span class="text-danger">*</span></label>
                                                            <input type="time" name="hora_inicio" id="hora_inicio" value="{{ $hora }}" class="form-control form-control-solid border-secondary" required="">
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>Hora Inversión 1</label>
                                                            <input type="time" name="hora_inversion_1" id="hora_inversion_1" class="form-control form-control-solid border-secondary">
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>Hora Reanudación 1</label>
                                                            <input type="time" name="hora_reanudacion_1" id="hora_reanudacion_1" class="form-control form-control-solid border-secondary">
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>Hora Término</label>
                                                            <input type="time" name="hora_termino" id="hora_termino" class="form-control form-control-solid border-secondary">
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>N° Pre Frío <span class="text-danger">*</span></label>
                                                            <input type="text" name="numero_prefrio" id="numero_prefrio" class="form-control form-control-solid border-secondary text-uppercase" required="">
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>Hora Inversión 2</label>
                                                            <input type="time" name="hora_inversion_2" id="hora_inversion_2" class="form-control form-control-solid border-secondary">
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>Hora Reanudación 2</label>
                                                            <input type="time" name="hora_reanudacion_2" id="hora_reanudacion_2" class="form-control form-control-solid border-secondary">
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>Operador Inicio <span class="text-danger">*</span></label>
                                                            <select class="form-select form-select-solid border-secondary" name="operador_inicio" id="operador_inicio" data-control="select2" data-placeholder="Seleccione Operador" data-dropdown-parent="#registroData" data-allow-clear="true" required="">
                                                                <option></option>
                                                                @foreach ($inspectores as $item)
                                                                    <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <br>

                                                <br>
                                                <div class="separator separator-dotted border-secondary my-5"></div>
                                                <div class="row">
                                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                                        <button type="submit" class="btn outline-2 mt-2">
                                                            Guardar <i class="fa-solid fa-floppy-disk ml-1"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <!--Busqueda Filtro-->
                        <section>
                            <div class="row">
                                <div class="col-12">
                                    <section style="display: none" id="SectionToggle">
                                        <form action="{{ route('sadema.preFrios.index') }}" class="mt-5" method="GET">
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
                                                        <label>N° Pre Frío</label>
                                                        <input type="text" name="numero_prefrio" class="form-control form-control-sm form-control-solid border-secondary text-uppercase" placeholder="Indique un Pre Frío">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                    <div class="form-group text-input">
                                                        <label>Código</label>
                                                        <input type="text" name="codigo" class="form-control form-control-sm form-control-solid border-secondary text-uppercase" placeholder="Indique un Código">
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


                        <!--Filtro de Busqueda-->
                        <section class="mt-5">
                            <div class="row">
                                <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                    <div class="d-flex">
                                        <span class="svg-icon svg-icon-3 svg-icon-success">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                        <h5 class="fs-7 ml-3">LISTADO DE REGISTROS</h5>
                                    </div>
                                    <div class="separator separator-dotted border-secondary my-1"></div>
                                </div>
                            </div>
                        </section>
                        <br>



                        <!--Tablas-->
                        <section>
                            <div class="table-responsive scroll-table">
                                <table class="table table-hover table-row-bordered no-wrap gy-1">
                                    <thead class="azul-tabla text-white">
                                        <tr class="fw-bold fs-7">
                                            <th style="width: 5%" class="border text-center"></th>
                                            <th class="border text-center">Estado</th>
                                            <th class="border text-center">N° Pre Frío</th>
                                            <th class="border text-center">Fecha</th>
                                            <th class="border text-center">Código</th>
                                            <th class="border text-center">Especie</th>
                                            <th class="border text-center">Tipo Embalaje</th>
                                            <th class="border text-center">Cant. Pallet</th>
                                            <th class="border text-center">Cant. Bins</th>
                                            <th class="border text-center">Hora Inicio</th>
                                            <th class="border text-center">Hora Término</th>
                                            <th class="border text-center">Fecha Término</th>
                                            {{-- <th class="border text-center">Horas Activo</th> --}}
                                            <th class="border text-center">Acciones</th>
                                            <th style="width: 5%" class="border text-center">Eliminar</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-center">
                                        @foreach ($preFrios as $item)

                                            <tr>
                                                <!--Editar-->
                                                <td>
                                                    <a href="{{ route('sadema.preFrios.edit', $item->id) }}" class="btn btn-icon btn-light-linkedin btn-sm ">
                                                        <span class="svg-icon svg-icon-2">
                                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="currentColor"/>
                                                            <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="currentColor"/>
                                                            </svg>
                                                        </span>
                                                    </a>
                                                </td>

                                                <!--Estado-->
                                                <td>
                                                    @if ($item->estado == 'Activo')
                                                        <span class="badge badge-outline badge-success">{{ $item->estado }}</span>
                                                        @else
                                                        <span class="badge badge-outline badge-danger">{{ $item->estado }}</span>
                                                    @endif
                                                </td>



                                                <!--Numero Pre Frio-->
                                                <td>
                                                    <b style="font-size: 15px">{{ $item->numero_prefrio }}</b>
                                                </td>

                                                <td>{{ $item->fecha->format('d-m-Y') }}</td>
                                                <td>{{ $item->codigo }}</td>
                                                <td>{{ $item->especie }}</td>
                                                <td>{{ $item->tipo_embalaje }}</td>
                                                <td>{{ $item->cant_pallets }}</td>
                                                <td>{{ $item->cant_bins }}</td>
                                                <td>{{ $item->hora_inicio }}</td>
                                                <td>@if($item->hora_termino != "") {{ $item->hora_termino }} @else <i style="font-size: 17px" class="fa-solid fa-triangle-exclamation text-danger"></i> @endif</td>
                                                <td>@if($item->fecha_termino != "") {{ $item->fecha_termino->format('d-m-Y') }} @else <i style="font-size: 17px" class="fa-solid fa-triangle-exclamation text-danger"></i> @endif</td>
                                                {{-- <td>{{ $item->horas_activo }}</td> --}}

                                                 <!--Descarga Excel y PDF-->
                                                 <td style="width: 7%">
                                                    <a href="{{ route('sadema.preFrios.muestras.excel', $item->id) }}">
                                                        <img src="{{ asset('img/svg/excel.png') }}" width="25px" alt="">
                                                    </a>

                                                    <a href="{{ route('sadema.preFrios.muestras.PDF', $item->id) }}" target="_blank" class="ml-4">
                                                        <img src="{{ asset('img/svg/pdf.png') }}" width="19px" alt="">
                                                    </a>
                                                </td>

                                                 <!--Eliminar-->
                                                 <td>
                                                    <form  method="POST" class="Registro-delete" action="{{ route('sadema.preFrios.delete', $item->id) }}">
                                                        @csrf
                                                        @method('delete')
                                                        <button class="btn btn-icon btn-light-youtube btn-sm  mr-2">
                                                            <i class="fa-solid fa-trash-can"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                             <!--Pagination-->
                            <section class="d-flex justify-content-end mt-3">
                                <div class="row">
                                    <ul class="pagination pagination-circle">
                                        {{ $preFrios->withQueryString()->links() }}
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




<!--PALLET/BINS-->
<script>
    $(document).ready(function() {

        $('#tipo_ingreso').on('change', function() {

            var tipoIngreso = $(this).val();

            if(tipoIngreso == 'PALLET'){

                $('#sectionPallet').show(400);
                $('#cant_pallets').prop('required', true);

                $('#sectionBins').hide(400);
                $('#cant_bins').prop('required', false);
                $('#cant_bins').val('');

            } else if(tipoIngreso == 'BINS'){

                $('#sectionBins').show(400);
                $('#cant_bins').prop('required', true);

                $('#sectionPallet').hide(400);
                $('#cant_pallets').prop('required', false);
                $('#cant_pallets').val('');

            } else {

                $('#sectionBins').hide(400);
                $('#cant_bins').prop('required', false);
                $('#cant_bins').val('');

                $('#sectionPallet').hide(400);
                $('#cant_pallets').prop('required', false);
                $('#cant_pallets').val('');

            }


        });
    });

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
            html: "Lo sentimos el pre frío que intentas agregar ya se encuentra como <br> <b>ACTIVO</b> <br> <b>Recomendamos revisar tu N° de Pre Frío o cambiar su estado a Inactivo si ya no esta en uso</b>",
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
<script>
    $('.Registro-update').submit(function(g){
         g.preventDefault();

       this.submit();

       });
</script>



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



