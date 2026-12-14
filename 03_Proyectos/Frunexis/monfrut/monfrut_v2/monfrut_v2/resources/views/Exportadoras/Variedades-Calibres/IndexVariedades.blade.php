@extends('plantillas.Plataforma')
@section('content')



<style>
    .widht-cajon{
        padding-left: 10%;
        padding-right: 10%
    }


    @media(max-width: 920px) {
        .widht-cajon{
        padding-left: 5%;
        padding-right: 5%


      }


    }



    @media(max-width: 520px) {
        .widht-cajon{
        padding-left: 2%;
        padding-right: 2%
       }


    }

</style>

@php
    use App\Models\Exportadoras\ExportadoraCalibreVariedad;
@endphp




<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">


            <!--begin::Toolbar container-->

            <div id="kt_app_toolbar_container" class="app-container  d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">VARIEDADES | {{ $exportadoras->nombre }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('exportadoras') }}" class="text-muted text-hover-primary">Exportadoras</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Editar</li>
                    </ul>
                </div>

            </div>
            <!--end::Toolbar container-->
        </div>

        <!--end::Toolbar-->
        <!--begin::Content-->



        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container">


                 <!--Info Exportadora-->
                 @include('Includes.Exportadoras.Header')


               <!--Tabla-->
               <section class="mt-3">
                    {{-- <div class="card no-border shadow">
                        <div class="card-body"> --}}


                            <!--Sección primaria-->
                            <section class="mt-5">
                                <div class="row">

                                     <!--Buscador Especie-->
                                     <div class="col-12 col-md-8 col-lg-8 col-xl-8 mb-3">
                                        <div>
                                            <form action="{{ route('exportadoras.variedades.index', $exportadoras->id) }}" method="GET">
                                                @csrf

                                                <div class="row">
                                                    <div class="col-12 col-md-6 col-lg-6 col-xl-5">
                                                        <div class="form-group">
                                                            <div class="input-group mb-3">
                                                                <div class="overflow-hidden flex-grow-1">
                                                                    <select class="form-select" name="especie_id" id="especie_id_2" data-control="select2" data-placeholder="Buscar Especie" data-allow-clear="true">
                                                                        <option></option>
                                                                        @foreach ($especies as $item)
                                                                            <option value="{{ $item->especie_id }}">{{ $item->especie }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-6 col-lg-6 col-xl-5">
                                                        <div class="form-group">
                                                            <div class="input-group mb-3">
                                                                <div class="overflow-hidden flex-grow-1">
                                                                    <select class="form-select rounded-end-0" name="variedad_id" id="variedad_id_2" data-control="select2" data-placeholder="Buscar Variedad" data-allow-clear="true">

                                                                    </select>
                                                                </div>
                                                                <div class="input-group-append">
                                                                  <button type="submit" class="btn btn-icon btn-light-linkedin px-8" type="button">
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
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>

                                    <!--Agregar Variedad-->
                                    <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-3">
                                        <div class="card-toolbar">
                                            <div class="d-flex justify-content-end">
                                                <button type="button" class="btn outline-2 no-border" data-bs-toggle="modal" data-bs-target="#agregarData">
                                                    Agregar Variedad
                                                </button>

                                                <!--Modal-->
                                                <div class="modal fade" tabindex="-1" id="agregarData">
                                                    <div class="modal-dialog modal-lg">
                                                        <div class="modal-content no-border">
                                                            <div style="height: 60px" class="modal-header no-border azul-tabla">
                                                                <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR NUEVA VARIEDAD A EXPORTADORA</h3>
                                                                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                                                    <i class="fa-solid fa-xmark"></i>
                                                                </div>
                                                            </div>


                                                            <div class="modal-body">


                                                                <!--Logo-->
                                                                @include('Includes.ImagenLogo')


                                                                <form action="{{ route('exportadoras.variedades.save', $exportadoras->id) }}" class="mt-2 Registro-guardar" method="POST">
                                                                    @csrf


                                                                    <div class="row">
                                                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                                                            <div class="form-group">
                                                                                <label>Especie <span class="text-danger">*</span></label>
                                                                                <select class="form-select form-select-solid border-secondary" name="especie_id" id="especie_id" aria-label="Select example" required="">
                                                                                    <option></option>
                                                                                    @foreach ($especies as $item)
                                                                                        <option value="{{ $item->especie_id }}">{{ $item->especie }}</option>
                                                                                    @endforeach
                                                                                </select>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                                                            <div class="form-group">
                                                                                <label>Variedad <span class="text-danger">*</span></label>
                                                                                <select class="form-select form-select-solid border-secondary" name="variedad_id" id="variedad_id" aria-label="Select example" required="">

                                                                                </select>
                                                                            </div>
                                                                        </div>


                                                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                                                            <div class="form-group">
                                                                                <label>Estado <span class="text-danger">*</span></label>
                                                                                <select class="form-select form-select-solid border-secondary" name="estado" aria-label="Select example" required="">
                                                                                    <option></option>
                                                                                    @foreach ($estados as $item)
                                                                                        <option value="{{ $item->estado }}">{{ $item->estado }}</option>
                                                                                    @endforeach
                                                                                </select>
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
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <br>



                            <!--Especies-->
                            <section>
                                <div class="row">
                                    @foreach ($variedadesExport as $item)

                                    @php
                                        $calibresExport = ExportadoraCalibreVariedad::orderBy('numero_orden')->where('especie_id', $item->especie_id)->where('variedad_id', $item->variedad_id)->where('exportadora_id', $item->exportadora_id)->get();
                                    @endphp

                                    <div class="col-12 col-md-4 col-lg-4 col-xl-3 mb-5">
                                        <div class="card shadow rounded">
                                            <div class="d-flex justify-content-between">

                                                <!--Acciones-->
                                                <div>
                                                    <button style="height:25px" class="btn btn-outline btn-outline-dashed btn-outline-primary btn-active-light-primary btn-sm mt-1 ml-1 d-flex align-items-center" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end" data-kt-menu-overflow="true">
                                                        Acciones
                                                        <span class="svg-icon svg-icon-2 ml-2">
                                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <rect opacity="0.5" x="11" y="18" width="13" height="2" rx="1" transform="rotate(-90 11 18)" fill="currentColor"/>
                                                            <path d="M11.4343 15.4343L7.25 11.25C6.83579 10.8358 6.16421 10.8358 5.75 11.25C5.33579 11.6642 5.33579 12.3358 5.75 12.75L11.2929 18.2929C11.6834 18.6834 12.3166 18.6834 12.7071 18.2929L18.25 12.75C18.6642 12.3358 18.6642 11.6642 18.25 11.25C17.8358 10.8358 17.1642 10.8358 16.75 11.25L12.5657 15.4343C12.2533 15.7467 11.7467 15.7467 11.4343 15.4343Z" fill="currentColor"/>
                                                            </svg>
                                                        </span>
                                                        <!--end::Svg Icon-->
                                                    </button>
                                                    <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg-light-primary fw-semibold w-200px" data-kt-menu="true">
                                                        <div class="menu-item px-3">
                                                            <div class="menu-content fs-6 text-dark fw-bold px-3 py-4">Accesos Rápidos</div>
                                                        </div>

                                                        <div class="separator mb-3 opacity-75"></div>
                                                        <div class="menu-item px-3">
                                                            <a href="{{ url('Exportadoras/Variedades/Calibres', ['id' => $item->exportadora_id, 'es' => $item->especie_id, 'var' => $item->variedad_id ]) }}" class="menu-link px-3 fs-7">AGREGAR CALIBRES</a>
                                                        </div>

                                                        {{-- <div class="menu-item px-3">
                                                            <div class="menu-link px-3 fs-7" data-bs-toggle="modal" data-bs-target="#editarVariedad{{ $item->id }}">EDITAR ESTADO</div>
                                                        </div> --}}

                                                        <div class="menu-item px-3">
                                                            <div class="menu-link px-3 fs-7" data-bs-toggle="modal" data-bs-target="#verCalibres{{ $item->id }}">VER CALIBRES</div>
                                                        </div>
                                                        <br>
                                                    </div>
                                                </div>

                                                <!--Modales-->
                                                <!--Editar Variedad-->
                                                <section>
                                                    <div class="modal fade" tabindex="-1" id="editarVariedad{{ $item->id }}" data-bs-backdrop="static">
                                                        <div class="modal-dialog default">
                                                            <div class="modal-content no-border">
                                                                <div style="height: 60px" class="modal-header no-border azul-tabla">
                                                                    <h3 style="font-size: 12px" class="modal-title text-white">EDITAR ESTADO | {{ $item->variedad }} | {{ $item->especie }}</h3>
                                                                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                                                        <i class="fa-solid fa-xmark"></i>
                                                                    </div>
                                                                </div>

                                                                <div class="modal-body">

                                                                    <form action="{{ route('exportadoras.variedades.update', $item->id) }}" class="mt-2 Estado-update" method="POST">
                                                                        @csrf
                                                                        @method('PUT')

                                                                        <div class="row">
                                                                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                                                                <div class="form-group">
                                                                                    <label>Estado <span class="text-danger">*</span></label>
                                                                                    <select class="form-select form-select-solid border-secondary" name="estado" aria-label="Select example" required="">
                                                                                        <option value="{{ $item->estado }}">{{ $item->estado }}</option>
                                                                                        @foreach ($estados as $est)
                                                                                            @if ($est->estado != $item->estado)
                                                                                                <option value="{{ $est->estado }}">{{ $est->estado }}</option>
                                                                                            @endif
                                                                                        @endforeach
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <br>

                                                                        <div class="separator separator-dotted border-secondary my-5"></div>
                                                                        <div class="row">
                                                                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                                                                <button type="submit" class="btn outline-2 mt-2">
                                                                                    Actualizar <i class="fa-solid fa-floppy-disk ml-1"></i>
                                                                                </button>
                                                                            </div>
                                                                        </div>
                                                                    </form>

                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </section>

                                                   <!--Ver Calibres-->
                                                   <section>
                                                    <div class="modal fade" tabindex="-1" id="verCalibres{{ $item->id }}" data-bs-backdrop="static">
                                                        <div class="modal-dialog modal-lg-2">
                                                            <div class="modal-content no-border">
                                                                <div style="height: 60px" class="modal-header no-border azul-tabla">
                                                                    <h3 style="font-size: 12px" class="modal-title text-white">REGISTRO DE CALIBRES | {{ $item->variedad }} | {{ $item->especie }}</h3>
                                                                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                                                        <i class="fa-solid fa-xmark"></i>
                                                                    </div>
                                                                </div>

                                                                <div class="modal-body">

                                                                    <div class="table-responsive">
                                                                        <table class="table table-row-bordered text-center table-hover no-wrap compact  gy-1">
                                                                            <thead class="fs-7 text-uppercase">
                                                                                <tr style="border-bottom: 2px solid #1e1e2d">
                                                                                    <th class="text-center">Calibre</th>
                                                                                    <th class="text-center">Serie</th>
                                                                                    <th class="text-center">Color</th>
                                                                                    <th class="text-center">Rango Mín</th>
                                                                                    <th class="text-center">Rango Máx</th>
                                                                                    <th class="text-center">PC</th>
                                                                                    <th class="text-center">Tipo Medición</th>
                                                                                    <th class="text-center">N° Orden</th>
                                                                                </tr>

                                                                            </thead>
                                                                            <tbody>
                                                                                @foreach ($calibresExport as $cals)
                                                                                    <tr>
                                                                                        <td>{{ $cals->nombre }}</td>
                                                                                        <td>{{ $cals->serie }}</td>
                                                                                        <td>{{ $cals->color }}</td>
                                                                                        <td>{{ $cals->rango_min }}</td>
                                                                                        <td>{{ $cals->rango_max }}</td>
                                                                                        <!--Precalibre-->
                                                                                        <td>
                                                                                            @if ($cals->precalibre == 1)
                                                                                                <span class="badge badge-circle badge-sm badge-outline badge-success"><b>SI</b></span>
                                                                                            @endif
                                                                                        </td>
                                                                                        <td>{{ $cals->tipo_medicion }}</td>
                                                                                        <td>{{ $cals->numero_orden }}</td>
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

                                                <!--Eliminar-->
                                                <div>
                                                     <!--Eliminar-->
                                                     @if (auth()->user()->email == 'esuarez@qcagrez.com')
                                                        <form  method="POST" class="Registro-delete d-flex justify-content-end" action="{{ route('exportadoras.variedades.delete', $item->id) }}">
                                                            @csrf
                                                            @method('delete')
                                                            <button style="border: none" class="bg-transparent">
                                                                <span class="svg-icon svg-icon-2 text-danger d-flex justify-content-end pr-1 pt-1">
                                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path d="M5 9C5 8.44772 5.44772 8 6 8H18C18.5523 8 19 8.44772 19 9V18C19 19.6569 17.6569 21 16 21H8C6.34315 21 5 19.6569 5 18V9Z" fill="currentColor"/>
                                                                    <path opacity="0.5" d="M5 5C5 4.44772 5.44772 4 6 4H18C18.5523 4 19 4.44772 19 5V5C19 5.55228 18.5523 6 18 6H6C5.44772 6 5 5.55228 5 5V5Z" fill="currentColor"/>
                                                                    <path opacity="0.5" d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V4H9V4Z" fill="currentColor"/>
                                                                    </svg>
                                                                </span>
                                                            </button>
                                                        </form>
                                                        @else
                                                        <button style="border: none" class="bg-transparent" onclick="Eliminar()">
                                                            <span class="svg-icon svg-icon-2 text-danger d-flex justify-content-end pr-1 pt-1">
                                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path d="M5 9C5 8.44772 5.44772 8 6 8H18C18.5523 8 19 8.44772 19 9V18C19 19.6569 17.6569 21 16 21H8C6.34315 21 5 19.6569 5 18V9Z" fill="currentColor"/>
                                                                <path opacity="0.5" d="M5 5C5 4.44772 5.44772 4 6 4H18C18.5523 4 19 4.44772 19 5V5C19 5.55228 18.5523 6 18 6H6C5.44772 6 5 5.55228 5 5V5Z" fill="currentColor"/>
                                                                <path opacity="0.5" d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V4H9V4Z" fill="currentColor"/>
                                                                </svg>
                                                            </span>
                                                        </button>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="hover-elevate-up">
                                                <div class="d-flex justify-content-center">
                                                    <img src="{{ asset('img/svg/calibres.png') }}" width="70px" alt="">
                                                </div>

                                                <a href="{{ url('Exportadoras/Variedades/Calibres', ['id' => $item->exportadora_id, 'es' => $item->especie_id, 'var' => $item->variedad_id ]) }}">
                                                    <div class="text-center mt-8 mb-10">
                                                        <div><h3 class="fs-5 text-hover-primary">{{ $item->variedad }}</h3></div>
                                                        <div><h3 class="fs-8 text-hover-primary">{{ $item->especie }}</h3></div>
                                                        <div class="mt-4">
                                                            @if ($item->estado == 'Activo')
                                                                <span class="badge badge-outline badge-success">{{ Str::upper($item->estado) }}</span>
                                                                @else
                                                                <span class="badge badge-outline badge-danger">{{ Str::upper($item->estado) }}</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>


                                    @endforeach
                                </div>
                            </section>
                              <!--Pagination-->
                              <section class="d-flex justify-content-end mt-3">
                                <div class="row">
                                    <ul class="pagination pagination-circle">
                                        {{ $variedadesExport->withQueryString()->links() }}
                                    </ul>
                                </div>
                            </section>
                            <br>

               </section>
            </div>
        </div>


        <!--Ventana Update-->
        @include('Includes.Exportadoras.VentanaUpdate')





    </div>

</div>

















@endsection



@section('js')



<!--Input Mask-->
<script src="{{ asset('js/tiposInputMask.js') }}"></script>
<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>
<!--Select Generales-->
<script src="{{ asset('js/SelectDinamic/Generales.js') }}"></script>


<!--Editar-->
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





<!--ValidacionVariedad-->
@if (session('ValidacionVariedad') == 'ok')

<script>

    Swal.fire({
            text: "Lo sentimos esta variedad ya se encuentra registrada en esta exportadora y especie",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });

</script>

@endif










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






<!-------------Eliminar----------->
@if (session('Update-estado') == 'ok')
<script>
  Swal.fire(
    'Operación exitosa!',
    '',
    'success')

</script>

@endif


<script>

  $('.Estado-update').submit(function(e){
    e.preventDefault();

    Swal.fire({
    html: 'Al actualizar el estado de esta variedad se modificará el estado de sus calibres <br> <b>Si desea continuar apriete aceptar</b>',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#00796b',
    cancelButtonColor: '#83151a',
    cancelButtonText:'Cancelar',
    confirmButtonText: 'Si, Aceptar!'
    }).then((result) => {

    if (result.isConfirmed) {

    /**/

        this.submit();
    }

    })


  });

</script>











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

