@extends('plantillas.Plataforma')
@section('content')

<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">


            <!--begin::Toolbar container-->
            <div id="kt_app_toolbar_container" class="app-container  d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">EDITAR CALIBRE - {{ $colores->nombre }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('especies.colores', $colores->especie_id) }}" class="text-muted text-hover-primary">Colores</a>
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
                <div class="card no-border shadow">
                    <div class="card-body">

                        <!--Logo-->
                        @include('Includes.ImagenLogo')


                        <div class="row">
                            <div class="col-12 col-md-1 col-lg-2 col-xl-2"></div>
                            <div class="col-12 col-md-10 col-lg-8 col-xl-8">


                                <form action="{{ route('especies.colores.update', $colores->id) }}" class="mt-2 Registro-update" method="POST">
                                    @csrf
                                    @method('PUT')



                                    <div class="row">
                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-1">
                                            <div class="form-group">
                                                <label>Nombre<span class="text-danger">*</span></label>
                                                <input type="text" name="nombre" value="{{ $colores->nombre }}" class="form-control form-control-solid border-secondary text-uppercase"  required="">
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-1">
                                            <div class="form-group">
                                                <label>Numero de Color</label>
                                                <input type="text" name="numero_color" value="{{ $colores->numero_color }}" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-1">
                                            <div class="form-group">
                                                <label>Estado <span class="text-danger">*</span></label>
                                                <select class="form-select form-select-solid border-secondary" name="estado" aria-label="Select example" required="">
                                                    <option value="{{ $colores->estado }}">{{ $colores->estado }}</option>
                                                    @foreach ($estados as $item)
                                                        @if ($item->estado != $colores->estado)
                                                            <option value="{{ $item->estado }}">{{ $item->estado }}</option>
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
                            <div class="col-12 col-md-1 col-lg-2 col-xl-2"></div>
                        </div>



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

<!--main Js-->

<script src="{{ asset('js/main.js') }}"></script>





<!--Editar-->

<script>

    $('.Registro-update').submit(function(g){

         g.preventDefault();



       this.submit();



       });

</script>







<!--Validacion-->
@if (session('Validacion') == 'ok')


<script>

    Swal.fire({

            text: "Lo sentimos los datos ingresados ya se encuentran registrados",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"

            }
        });
</script>
@endif








@endsection

