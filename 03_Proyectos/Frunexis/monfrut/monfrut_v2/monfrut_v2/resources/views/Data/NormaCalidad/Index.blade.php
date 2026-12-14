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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">NORMAS DE CALIDAD</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('home') }}" class="text-muted text-hover-primary">Home</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Normas</li>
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

                           <!--Sección primaria-->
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
                                                <button type="button" class="btn outline-2 no-border" data-bs-toggle="modal" data-bs-target="#agregarNormaCalidad">
                                                    Agregar Norma
                                                </button>

                                                <!--Modal-->
                                                <div class="modal fade" tabindex="-1" id="agregarNormaCalidad">
                                                    <div class="modal-dialog modal-lg">
                                                        <div class="modal-content no-border">
                                                            <div style="height: 60px" class="modal-header no-border azul-tabla">
                                                                <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR NUEVA NORMA DE CALIDAD</h3>
                                                                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                                                    <i class="fa-solid fa-xmark"></i>
                                                                </div>
                                                            </div>

                                                            <div class="modal-body">

                                                                <!--Logo-->
                                                                @include('Includes.ImagenLogo')


                                                                <form action="{{ route('data.normasCalidad.save') }}" class="mt-2 Registro-guardar" method="POST" enctype="multipart/form-data">
                                                                    @csrf
                                                                    <div class="row">
                                                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                                                            <div class="form-group text-input">
                                                                                <label>Nombre Norma <span class="text-danger">*</span></label>
                                                                                <input type="text" name="nombre" class="form-control form-control-solid border-secondary text-uppercase"  required="">
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                                                            <div class="form-group text-input">
                                                                                <label>Especie <span class="text-danger">*</span></label>
                                                                                <select class="form-select form-select-solid border-secondary" name="especie_id" id="especie_id" aria-label="Select example" required="">
                                                                                    <option></option>
                                                                                    @foreach ($especies as $item)
                                                                                        <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                                                    @endforeach
                                                                                </select>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                                                            <div class="form-group text-input">
                                                                                <label>Exportadora <span class="text-danger">*</span></label>
                                                                                <select class="form-select form-select-solid border-secondary" name="exportadora_id" id="exportadora_id" aria-label="Select example" required="">
                                                                                    <option></option>
                                                                                    @foreach ($exportadoras as $item)
                                                                                        <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                                                    @endforeach
                                                                                </select>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                                                            <div class="form-group text-input">
                                                                                <label>Embalaje <small class="text-muted">Opcional</small></label>
                                                                                <select class="form-select form-select-solid border-secondary" name="embalaje_id" id="embalaje_id" aria-label="Select example">

                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                                                            <div class="form-group text-input">
                                                                                <label>Archivo PDF <span class="text-danger">*</span></label>
                                                                                <input type="file" name="documento" accept="application/pdf" class="form-control form-control-solid border-secondary"  required="">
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
                          <br>


                          <!--Validación archivo excel-->
                            <section>
                                @error('documento')
                                <!--begin::Alert-->
                                    <div class="alert alert-danger d-flex align-items-center p-5 animate__animated animate__fadeInDown">
                                        <i style="font-size: 20px" class="fa-solid fa-triangle-exclamation text-danger"></i>
                                        <div class="d-flex flex-column pl-4">
                                            <h4 class="mb-1 text-danger">Atención!</h4>
                                            <span><strong class="mr-1">Lo Sentimos!</strong> El Archivo debe tener un formato <strong>PDF</strong></span>
                                        </div>
                                    </div>
                                @enderror
                            </section>


                           <!--Tabla-->
                            <div class="table-responsive">
                                    <table  id="Generic-3" class="table table-row-bordered text-center table-hover nowrap compact  gy-1">
                                        <thead  class="text-input text-white azul-tabla">
                                            <tr>
                                                <th style="width: 5%" class="text-center border">ID</th>
                                                <th class="text-center border">Nombre</th>
                                                <th class="text-center border">Embalaje</th>
                                                <th class="text-center border">Especie</th>
                                                <th class="text-center border">Exportadora</th>
                                                <th style="width: 10%" class="text-center border">Documento</th>
                                                <th style="width: 10%" class="text-center border">Eliminar</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        @foreach ($normas as $item)
                                            <tr>
                                                <td>{{ $item->id }}</td>
                                                <td>{{ $item->nombre }}</td>
                                                <td>{{ $item->embalaje }}</td>
                                                <td>{{ $item->especie }}</td>
                                                <td>{{ $item->exportadora }}</td>
                                                @if (auth()->user()->rol == 'Super Admin' || auth()->user()->rol == 'Administrador')
                                                    <td>
                                                        <a href="{{ route('data.normasCalidad.download', $item->id) }}" target="_blank">
                                                            <img width="20px" src="{{ asset('img/svg/pdf.png') }}" alt="">
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <!--Eliminar-->
                                                        <form  method="POST" class="Registro-delete" action="{{ route('data.normasCalidad.delete', $item->id) }}">
                                                            @csrf
                                                            @method('delete')
                                                            <button class="btn btn-icon btn-light-youtube  btn-sm">
                                                                <i class="fa-solid fa-trash-can"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                    @else
                                                    <td>
                                                        <a onclick="Eliminar();" style="cursor: pointer">
                                                            <img width="20px" src="{{ asset('img/svg/pdf.png') }}" alt="">
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-icon btn-light-youtube  btn-sm"  onclick="Eliminar();">
                                                            <i class="fa-solid fa-trash-can"></i>
                                                        </button>
                                                    </td>
                                                @endif
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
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

<!--Select Inspecciones-->
<script src="{{ asset('js/SelectDinamic/Inspecciones.js') }}"></script>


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



<!--Validacion-->
@if (session('Validacion') == 'ok')
<script>
    Swal.fire({
            text: "Lo sentimos los datos que estas guardando ya existen, intenta con otros",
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
