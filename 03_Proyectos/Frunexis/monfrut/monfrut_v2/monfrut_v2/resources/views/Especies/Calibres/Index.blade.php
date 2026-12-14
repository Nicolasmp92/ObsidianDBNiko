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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">CALIBRES | {{ Str::upper($especies->nombre) }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('especies') }}" class="text-muted text-hover-primary">Especies</a>
                        </li>

                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>

                        <li class="breadcrumb-item text-muted">Calibres</li>
                    </ul>
                </div>


            </div>
            <!--end::Toolbar container-->
        </div>

        <!--end::Toolbar-->
        <!--begin::Content-->


        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container">

                @include('Includes.Especies.HeaderSection')



                <!--Variedades-->
                <section class="p-5 shadow bg-white mt-3">

                    <!--Modal y buscador-->
                    <section>
                        <div class="row">

                            <!--Buscador tabla-->
                            <div class="col-12 col-md-4 col-lg-4 col-xl-4">
                                <div class="d-flex align-items-center position-relative my-1">
                                    <span class="svg-icon svg-icon-1 position-absolute ms-6">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1" transform="rotate(45 17.0365 15.1223)" fill="currentColor" />
                                            <path d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z" fill="currentColor" />
                                        </svg>
                                    </span>
                                    <input type="text" id="myInput" class="form-control form-control-solid w-250px ps-14 border-secondary" placeholder="Buscar" />
                                </div>
                            </div>

                            <!--Modal-->
                            <div class="col-12 col-md-8 col-lg-8 col-xl-8">
                                <div class="card-toolbar">
                                    <div class="d-flex justify-content-end">
                                        <button type="button" class="btn outline-2 no-border" data-bs-toggle="modal" data-bs-target="#agregarCalibres">
                                            Agregar Calibres
                                        </button>



                                        <!--Modal-->
                                        <div class="modal fade" tabindex="-1" id="agregarCalibres">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content no-border">
                                                    <div style="height: 60px" class="modal-header no-border azul-tabla">
                                                        <h3 style="font-size: 12px" class="modal-title  text-white">AGREGAR NUEVO CALIBRE</h3>
                                                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                                            <i class="fa-solid fa-xmark"></i>
                                                        </div>
                                                    </div>



                                                    <div class="modal-body">

                                                        <!--Logo-->
                                                        @include('Includes.ImagenLogo')


                                                        <form action="{{ route('especies.calibres.save', $especies->id) }}" class="mt-2 Registro-guardar" method="POST">
                                                            @csrf

                                                            <div class="row">
                                                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-1">
                                                                    <div class="form-group">
                                                                        <label>Nombre <span class="text-danger">*</span></label>
                                                                        <input type="text" name="nombre" class="form-control form-control-solid border-secondary text-uppercase"  required="">
                                                                    </div>
                                                                </div>


                                                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-1">
                                                                    <div class="form-group">
                                                                        <label>Serie <span class="text-danger">*</span></label>
                                                                        <input type="text" name="serie" class="form-control form-control-solid border-secondary text-uppercase"  required="">
                                                                    </div>
                                                                </div>


                                                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-1">
                                                                    <div class="form-group">
                                                                        <label>Color <span class="text-danger">*</span></label>
                                                                        <select class="form-select form-select-solid border-secondary" name="color" aria-label="Select example" required="">
                                                                            <option></option>
                                                                            <option value="LIGHT">LIGHT</option>
                                                                            <option value="DARK">DARK</option>
                                                                            <option value="NO APLICA">NO APLICA</option>
                                                                        </select>
                                                                    </div>
                                                                </div>

                                                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-1">
                                                                    <div class="form-group">
                                                                        <label>Número Orden</label>
                                                                        <input type="number" name="numero_orden" class="form-control form-control-solid border-secondary text-uppercase SC">
                                                                    </div>
                                                                </div>



                                                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-1">
                                                                    <div class="form-group">
                                                                        <label>Rango Mín <span class="text-danger">*</span></label>
                                                                        <input type="text" name="rango_min" class="form-control form-control-solid border-secondary text-uppercase SC"  required="">
                                                                    </div>
                                                                </div>

                                                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-1">
                                                                    <div class="form-group">
                                                                        <label>Rango Máx <span class="text-danger">*</span></label>
                                                                        <input type="text" name="rango_max" class="form-control form-control-solid border-secondary text-uppercase SC"  required="">
                                                                    </div>
                                                                </div>


                                                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-1">
                                                                    <div class="form-group">
                                                                        <label>Tipo Medición <span class="text-danger">*</span></label>
                                                                        <select class="form-select form-select-solid border-secondary" name="tipo_medicion" aria-label="Select example" required="">
                                                                            <option></option>
                                                                            <option value="MM">MM</option>
                                                                            <option value="GRS">GRS</option>
                                                                        </select>
                                                                    </div>
                                                                </div>



                                                                <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-1">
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



                    <!--Tabla Datos-->
                    <section>
                        <div class="table-responsive">
                            <table  id="Generic" class="table table-row-bordered text-center table-hover  nowrap compact  gy-1">
                                <thead  class="text-input text-white azul-tabla">
                                    <tr>
                                        <th class="text-center border pl-2">Id</th>
                                        <th class="text-center border">Calibre</th>
                                        <th class="text-center border">Serie</th>
                                        <th class="text-center border">Color</th>
                                        <th class="text-center border">Rango Mín</th>
                                        <th class="text-center border">Rango Máx</th>
                                        <th class="text-center border">N° Orden</th>
                                        <th class="text-center border">Tipo Medición</th>
                                        <th class="text-center border">Especie</th>
                                        <th class="text-center border">Estado</th>
                                        <th style="width: 10%" class="text-center border">Acciones</th>
                                    </tr>
                                </thead>

                                <tbody>

                                @foreach ($calibres as $item)

                                    <tr>
                                        <td>{{ $item->id }}</td>
                                        <td>{{ $item->nombre }}</td>
                                        <td>{{ $item->serie }}</td>
                                        <td>{{ $item->color }}</td>
                                        <td>{{ $item->rango_min }}</td>
                                        <td>{{ $item->rango_max }}</td>
                                        <td>{{ $item->numero_orden }}</td>
                                        <td>{{ $item->tipo_medicion }}</td>
                                        <td>{{ $item->Especie->nombre }}</td>


                                        <td>
                                            @if ($item->estado == 'Activo')
                                                <span style="padding:6px" class="badge badge-success">{{ $item->estado }}</span>
                                                @else
                                                <span style="padding:6px" class="badge badge-warning">{{ $item->estado }}</span>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="d-flex justify-content-center">
                                                <!--Editar-->
                                                <a href="{{ route('especies.calibres.edit', $item->id) }}" class="btn btn-icon btn-light-linkedin me-5 btn-sm">
                                                    <i class="fa-solid fa-pencil"></i>
                                                </a>


                                                <!--Eliminar-->
                                                @if (auth()->user()->rol == 'Super Admin')
                                                    <form  method="POST" class="Registro-delete" action="{{ route('especies.calibres.delete', $item->id) }}">
                                                        @csrf
                                                        @method('delete')
                                                        <button class="btn btn-icon btn-light-youtube me-5 btn-sm">
                                                            <i class="fa-solid fa-trash-can"></i>
                                                        </button>
                                                    </form>

                                                    @else

                                                    <button class="btn btn-icon btn-light-youtube me-5 btn-sm" onclick="Eliminar()">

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
                    </section>
                </section>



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

