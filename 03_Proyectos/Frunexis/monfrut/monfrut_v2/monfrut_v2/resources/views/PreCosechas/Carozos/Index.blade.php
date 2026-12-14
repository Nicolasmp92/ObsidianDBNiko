@extends('plantillas.Plataforma')
@section('content')
@include('Spinner.Spinner')

@php
    use App\Models\PreCosechas\Carozos\PreCosechasCarozoMuestra;
@endphp




<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">

            <!--begin::Toolbar container-->
            <div id="kt_app_toolbar_container" class="app-container  d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">PRE COSECHAS DE CAROZOS</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('home') }}" class="text-muted text-hover-primary">Home</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Contramuestras</li>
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
                                <button type="button" id="ModalContramuestra" class="btn outline-2 no-border" data-bs-toggle="modal" data-bs-target="#preCosechaData">
                                    Crear Pre Cosecha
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
                            <div class="modal fade" tabindex="-1" id="preCosechaData">
                                <div class="modal-dialog modal-lg-2">
                                    <div class="modal-content no-border">
                                        <div style="height: 60px" class="modal-header no-border azul-tabla">
                                            <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR NUEVA PRE COSECHA DE CAROZOS</h3>
                                            <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                                <i class="fa-solid fa-xmark"></i>
                                            </div>
                                        </div>

                                        <div class="modal-body">

                                            <form action="{{ route('PreCosechas.Carozos.save') }}" class="mt-2 Registro-guardar" method="POST">
                                                @csrf

                                                <div class="row">
                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>Exportadora <span class="text-danger">*</span></label>
                                                            <select class="form-select form-select-solid border-secondary" name="exportadora_id" aria-label="Select example" required="">
                                                                <option value="{{ $exportadoras->id }}">{{ $exportadoras->nombre }}</option>
                                                            </select>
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
                                                            <label>CSG <span class="text-danger">*</span></label>
                                                            <select class="form-select form-select-solid border-secondary" name="csg" id="csg" aria-label="Select example" data-control="select2" data-placeholder="Seleccione CSG" data-dropdown-parent="#preCosechaData" data-allow-clear="true" required="">
                                                                <option></option>
                                                                @foreach ($csgList as $item)
                                                                    <option value="{{ $item->id }}">{{ $item->csg }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>Productor <span class="text-danger">*</span></label>
                                                            <select class="form-select form-select-solid border-secondary" name="productor_id" id="productor_id" data-control="select2" data-placeholder="Seleccione Productor" data-dropdown-parent="#preCosechaData" data-allow-clear="true" required="">

                                                            </select>
                                                        </div>
                                                    </div>



                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>Campo/Predio <span class="text-danger">*</span></label>
                                                            <select class="form-select form-select-solid border-secondary" name="campo_id" id="campo_id" aria-label="Select example" required="">

                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>Variedad <span class="text-danger">*</span></label>
                                                            <select class="form-select form-select-solid border-secondary" name="variedad_id" id="variedad_id" aria-label="Select example" required="">

                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>Fecha Inspección<span class="text-danger">*</span></label>
                                                            <input type="date" name="fecha" class="form-control form-control-solid border-secondary"  required="">
                                                        </div>
                                                    </div>
                                                </div>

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
                                        <form action="{{ route('PreCosechas.Carozos.index') }}" class="mt-5" method="GET">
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
                                                            <option value="{{ $exportadoras->id }}">{{ $exportadoras->nombre }}</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                    <div class="form-group text-input">
                                                        <label>Código</label>
                                                        <input type="text" name="codigo" class="form-control form-control-sm form-control-solid border-secondary" placeholder="Escriba Código">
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
                                        <h5 class="fs-7 ml-3">LISTADO DE PRE COSECHAS</h5>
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
                                            <th class="border text-center">PDF</th>
                                            <th class="border text-center">Código</th>
                                            <th class="border text-center">Fecha Inspección</th>
                                            <th class="border text-center">Exportadora</th>
                                            <th class="border text-center">CSG</th>
                                            <th class="border text-center">Productor</th>
                                            <th class="border text-center">Variedad</th>
                                            <th class="border text-center">Especie</th>
                                            <th class="border text-center px-2"></th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-center">
                                        @foreach ($precosechas as $item)

                                        @php
                                            $muestrasListPreC           = PreCosechasCarozoMuestra::where('precosecha_id', $item->id)->get();
                                        @endphp

                                            <tr>
                                                <!--Editar-->
                                                <td>
                                                    <div class="d-flex justify-content-center">
                                                        <!--Editar-->
                                                        <a href="{{ url('PreCosechas/Carozos/Muestra', ['id' => $item->id, 'muestra' => 1 ]) }}" class="btn btn-icon btn-light-linkedin btn-sm ">
                                                            <span class="svg-icon svg-icon-2">
                                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="currentColor"/>
                                                                <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="currentColor"/>
                                                                </svg>
                                                            </span>
                                                        </a>
                                                    </div>
                                                </td>

                                                <td>
                                                    <a style="cursor: pointer" data-bs-toggle="modal" data-bs-target="#informePreCosecha{{ $item->id }}">
                                                        <img src="{{ asset('img/svg/pdf.png') }}" width="17px" alt="">
                                                    </a>

                                                    <section>
                                                        <div class="modal fade" tabindex="-1" id="informePreCosecha{{ $item->id }}">
                                                            <div class="modal-dialog modal-lg">
                                                                <div class="modal-content no-border">
                                                                    <div style="height: 60px" class="modal-header no-border azul-tabla">
                                                                        <h3 style="font-size: 12px" class="modal-title text-white">INFORMES DE PRE COSECHA</h3>
                                                                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                                                            <i class="fa-solid fa-xmark"></i>
                                                                        </div>
                                                                    </div>

                                                                    <div class="modal-body">

                                                                        <div class="table-responsive">
                                                                            <table class="table table-hover table-row-bordered no-wrap gy-2">
                                                                                <thead style="border-bottom: 2px solid #1e1e2d">
                                                                                    <tr class="fw-bold fs-7 text-center">
                                                                                        <th>Informe</th>
                                                                                        <th>Fecha Pre Cosecha</th>
                                                                                        <th>ID Muestra</th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody class="fs-7 text-center">
                                                                                    @foreach ($muestrasListPreC as $listPreC)
                                                                                        <tr>
                                                                                            <!--Informe-->
                                                                                            <td>
                                                                                                <a href="{{ route('PreCosechas.Carozos.InformePDF', $listPreC->id) }}" target="_blank">
                                                                                                    <img src="{{ asset('img/svg/pdf.png') }}" width="17px" alt="">
                                                                                                </a>
                                                                                            </td>

                                                                                            <td>@if($listPreC->fecha_precosecha != "") {{ $listPreC->fecha_precosecha->format('d-m-Y') }} @else <b>SIN INFO</b> @endif</td>
                                                                                            <td>{{ $listPreC->nombre_muestra }}</td>
                                                                                        </tr>
                                                                                    @endforeach
                                                                                </tbody>
                                                                            </table>
                                                                        </div>

                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </section>
                                                </td>

                                                <td>{{ $item->codigo }}</td>
                                                <td>{{ $item->fecha->format('d-m-Y') }}</td>
                                                <td>{{ $item->exportadora }}</td>
                                                <td>{{ $item->csg }}</td>
                                                <td>{{ $item->productor }}</td>
                                                <td>{{ $item->variedad }}</td>
                                                <td>{{ $item->especie }}</td>



                                                <!--Acciones-->
                                                <td>
                                                    <div class="d-flex justify-content-between">
                                                        @if(auth()->user()->rol == 'Super Admin')
                                                            <form  method="POST" class="Registro-delete" action="{{ route('PreCosechas.Carozos.delete', $item->id) }}">
                                                                @csrf
                                                                @method('delete')
                                                                <button class="btn btn-icon btn-light-youtube btn-sm mr-2">
                                                                    <i class="fa-solid fa-trash-can"></i>
                                                                </button>
                                                            </form>
                                                            @else
                                                            <button class="btn btn-icon btn-light-youtube btn-sm mr-2" onclick="Eliminar();">
                                                                <i class="fa-solid fa-trash-can"></i>
                                                            </button>
                                                        @endif
                                                    </div>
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
                                        {{ $precosechas->withQueryString()->links() }}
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
<!--Select Dinamic Inspecciones-->
<script src="{{ asset('js/SelectDinamic/Inspecciones.js')}}"></script>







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



<!--PLU-->
<script>
    $(document).ready(function() {

    $('#posee_plu').on('change', function() {

        var poseePLU = $(this).val();

        if(poseePLU == 'NO'){
            $('#numero_plu').hide(400);
            $('#numero_plu_2').prop('required', false);
        } else{
            $('#numero_plu_2').prop('required', true);
            $('#numero_plu').show(400);
        }


    });
});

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





<!--ValidacionPreC-->
@if (session('ValidacionPreC') == 'ok')

<script>
    Swal.fire({
            html: "Lo sentimos! La fecha, especie, variedad y productor que indicas ya existe en un reporte <br> Favor revisa tu información",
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
