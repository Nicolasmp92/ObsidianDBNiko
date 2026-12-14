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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">TEMPORADAS EN SISTEMA</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('home') }}" class="text-muted text-hover-primary">Home</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Temporadas</li>
                    </ul>
                </div>
            </div>
            <!--end::Toolbar container-->
        </div>
        <!--end::Toolbar-->
        <!--begin::Content-->



        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container">

                <!--Datos Temporada-->
                <div class="row">
                    <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                        <div class="card no-border shadow">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12 col-md-4 col-lg-4 col-xl-4">
                                         <!--Logo Section-->
                                         <div class="d-flex justify-content-center">
                                            @include('Includes.ImagenLogo')
                                         </div>

                                        <!--Actualizar temporada-->
                                        <section class="mt-5">
                                            <form action="{{ route('temporadas.update') }}" class="mt-2 Registro-update" method="POST">
                                                @csrf
                                                @method('PUT')

                                                <div class="row">
                                                    <div class="col-12 col-md-1 col-lg-1 col-xl-2"></div>
                                                    <div class="col-12 col-md-10 col-lg-10 col-xl-8">
                                                        <div class="row">
                                                            <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                                                                <div class="form-group ">
                                                                    <label>Actualizar Temporada</label>
                                                                    <select class="form-select form-select-solid border-secondary" name="temporada" aria-label="Select example" required="">
                                                                        <option></option>
                                                                        @foreach ($rangoTemporada as $item)
                                                                            <option value="{{ $item->id }}">{{ $item->temporada }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                                                                <div  class="form-group text-right">
                                                                    <button type="submit" class="btn outline-2 mt-2 btn-sm">
                                                                        Actualizar <i class="fa-solid fa-floppy-disk ml-1"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-md-1 col-lg-1 col-xl-2"></div>
                                                </div>

                                            </form>
                                        </section>

                                    </div>

                                    <div class="col-12 col-md-8 col-lg-8 col-xl-8">
                                        <div class="row mt-10">
                                            <div class="col-12 col-md-2 col-lg-2 col-xl-3"></div>
                                            <div class="col-12 col-md-8 col-lg-8 col-xl-6">

                                                <div class="d-flex justify-content-between">
                                                    <div><h3 class="fs-8">ID TEMPORADA:</h3></div>
                                                    <div><h3 class="fs-7">{{ $usoTemporada->id }}</h3></div>
                                                </div>
                                                <div class="separator separator-dotted border-secondary"></div>
                                                <br>

                                                <div class="d-flex justify-content-between">
                                                    <div><h3 class="fs-8">TEMPORADA EN USO:</h3></div>
                                                    <div><h3 class="fs-7">{{ $usoTemporada->temporada }}</h3></div>
                                                </div>
                                                <div class="separator separator-dotted border-secondary"></div>
                                                <br>

                                                <div class="d-flex justify-content-between">
                                                    <div><h3 class="fs-8">INICIO DE DATOS:</h3></div>
                                                    <div><h3 class="fs-7">{{ $usoTemporada->fecha_inicio->format('d-m-Y') }}</h3></div>
                                                </div>
                                                <div class="separator separator-dotted border-secondary"></div>
                                                <br>

                                                <div class="d-flex justify-content-between">
                                                    <div><h3 class="fs-8">TERMINO DE DATOS:</h3></div>
                                                    <div><h3 class="fs-7">{{ $usoTemporada->fecha_termino->format('d-m-Y') }}</h3></div>
                                                </div>
                                                <div class="separator separator-dotted border-secondary"></div>

                                            </div>
                                            <div class="col-12 col-md-2 col-lg-2 col-xl-3"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <!--Tabla Temporadas-->
                <div class="row mt-3">
                    <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                        <div class="card no-border shadow">
                            <div class="card-body">

                                  <!--Modal-->
                                  <section>
                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                                        <div class="card-toolbar">
                                            <div class="d-flex justify-content-end">
                                                <button type="button" class="btn outline-2 no-border" data-bs-toggle="modal" data-bs-target="#agregarTemporada">
                                                    Agregar Temporada
                                                </button>

                                                <!--Modal-->
                                                <div class="modal fade" tabindex="-1" id="agregarTemporada">
                                                    <div class="modal-dialog modal-lg">
                                                        <div class="modal-content no-border">
                                                            <div style="height: 60px" class="modal-header no-border azul-tabla">
                                                                <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR NUEVA TEMPORADA</h3>
                                                                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                                                    <i class="fa-solid fa-xmark"></i>
                                                                </div>
                                                            </div>

                                                            <div class="modal-body">

                                                                <!--Logo-->
                                                                @include('Includes.ImagenLogo')


                                                                <form action="{{ route('temporadas.save') }}" class="mt-2 Registro-guardar" method="POST">
                                                                    @csrf

                                                                    <div class="row">
                                                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                                                                            <div class="form-group">
                                                                                <label>Inicio de datos <span class="text-danger">*</span></label>
                                                                                <input type="date" name="fecha_inicio" class="form-control form-control-solid border-secondary" required="">
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                                                                            <div class="form-group mt-2">
                                                                                <label>Término de datos <span class="text-danger">*</span></label>
                                                                                <input type="date" name="fecha_termino" class="form-control form-control-solid border-secondary" required="">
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
                                  </section>

                                  <!--Tabla-->
                                  <section class="mt-10">
                                    <div class="table-responsive">
                                        <table class="table table-hover table-row-dashed no-wrap gy-2">
                                            <thead style="border-bottom: 1px solid #1e1e2d">
                                                <tr class="fw-bold fs-6 text-gray-800">
                                                    <th>Temporada</th>
                                                    <th>Inicio Datos</th>
                                                    <th>Término Datos</th>
                                                    <th class="text-center">Eliminar</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @foreach ($rangoTemporada as $item)
                                                    <tr>
                                                        <td>{{ $item->temporada }}</td>
                                                        <td>{{ $item->fecha_inicio->format('d-m-Y') }}</td>
                                                        <td>{{ $item->fecha_termino->format('d-m-Y') }}</td>

                                                        <td>
                                                            <div class="d-flex justify-content-center">
                                                                @if (auth()->user()->rol == 'Super Admin')
                                                                    <div class="d-flex">
                                                                        <!--Eliminar-->
                                                                        <form  method="POST" class="Registro-delete" action="{{ route('temporadas.delete', $item->id) }}">
                                                                            @csrf
                                                                            @method('delete')
                                                                            <button class="btn btn-icon btn-light-youtube me-5 btn-sm">
                                                                                <i class="fa-solid fa-trash-can"></i>
                                                                            </button>
                                                                        </form>
                                                                    </div>

                                                                    @else
                                                                    <div class="d-flex">
                                                                        <!--Validación-->
                                                                        <button class="btn btn-icon btn-light-youtube me-5 btn-sm" onclick="Eliminar()">
                                                                            <i class="fa-solid fa-trash-can"></i>
                                                                        </button>
                                                                    </div>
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
                                                {{ $rangoTemporada->withQueryString()->links() }}
                                            </ul>
                                        </div>
                                    </section>
                                  </section>
                            </div>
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







<!--Guardar-->

<script>

    $('.Registro-guardar').submit(function(g){

         g.preventDefault();



       this.submit();



       });

</script>

@if (session('Guardar-registro') == 'ok')



<script>

    toastr.success('Usuario creado exitosamente!', 'Guardado!', { "closeButton": true });

</script>

@endif





<!--Validacion email-->

@if (session('Validacion') == 'ok')



<script>

    Swal.fire({

            text: "Lo sentimos este grupo ya se encuentra en uso, intenta con otro",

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

