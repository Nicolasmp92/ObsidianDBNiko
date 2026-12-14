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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-5 flex-column justify-content-center my-0">AGREGAR PRODUCTOS QUIMICOS A ESPECIE {{ $especies->nombre }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('aplicadores.productosEspecies.index') }}" class="text-muted text-hover-primary">Volver</a>
                        </li>

                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Productos</li>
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
                                    <input type="text" id="buscar" class="form-control form-control-solid w-250px ps-14 border-secondary" onkeyup="filtrarTabla()" placeholder="Buscar" />
                                </div>
                            </div>

                            <!--Modal usuarios-->
                            <div class="col-12 col-md-8 col-lg-8 col-xl-8">
                                <div class="card-toolbar">
                                    <div class="d-flex justify-content-end">
                                        <button type="button" class="btn outline-2 no-border" data-bs-toggle="modal" data-bs-target="#agregarData">
                                            Agregar Producto/s
                                        </button>

                                        <!--Modal-->
                                        <div class="modal fade" tabindex="-1" id="agregarData">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content no-border">
                                                    <div style="height: 60px" class="modal-header no-border azul-tabla">
                                                        <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR NUEVOS PRODUCTOS</h3>
                                                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                                            <i class="fa-solid fa-xmark"></i>
                                                        </div>
                                                    </div>

                                                    <div class="modal-body">

                                                        <!--Logo-->
                                                        @include('Includes.ImagenLogo')



                                                        <form action="{{ route('aplicadores.productosEspecies.save', $especies->id) }}" class="mt-2 Registro-guardar" method="POST">
                                                            @csrf


                                                            <div class="row">
                                                                <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                                                    <div class="form-group">
                                                                        <label>Nombre<span class="text-danger">*</span></label>
                                                                        <select class="form-select form-select-lg form-select-solid border-secondary" name="destino[]" data-control="select2" data-close-on-select="false" data-placeholder="Select an option" data-dropdown-parent="#agregarData" data-allow-clear="true" multiple="multiple"  required="">
                                                                            <option></option>
                                                                            @foreach ($productos as $item)
                                                                                <option value="{{ $item->id }}">{{ $item->nombre }}</option>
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
                    <br>




                <!--Tabla-->
                <form action="{{ route('aplicadores.productosEspecies.update') }}" class="Update-registro" method="POST">
                    @csrf
                    @method('PUT')


                   <div class="table-responsive">
                    <table id="tablaBusqueda" class="table table-row-bordered border table-striped table-rounded text-center table-hover no-wrap compact  gy-1">
                        <thead  class="text-white azul-tabla">
                            <tr>
                                <th class="text-center border">Nombre</th>
                                <th class="text-center border">Unidad medida</th>
                                <th class="text-center border">Rango Mín</th>
                                <th class="text-center border">Rango Máx</th>
                                <th class="text-center border">Estado</th>
                                <th style="width: 5%" class="text-center border">Eliminar</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach ($productosEspecies as $item)

                            <tr>

                                <input type="hidden" name="destino[]" value="{{ $item->id }}">

                                <td>{{ $item->nombre }}</td>
                                <td>{{ $item->unidad_medida }}</td>

                               <td> <input style="width: 60px;margin:auto" type="text" name="rango_min[]" value="{{ $item->rango_min }}" inputmode="decimal" oninput="this.value = this.value.replace(/,/g, '.')" class="form-control form-control-sm form-control-solid text-center @if($item->rango_min > 0) border-success @else border-warning @endif"></td>

                                <td><input style="width: 60px;margin:auto" type="text" name="rango_max[]" value="{{ $item->rango_max }}" inputmode="decimal" oninput="this.value = this.value.replace(/,/g, '.')" class="form-control form-control-sm form-control-solid text-center @if($item->rango_max > 0) border-success @else border-warning @endif"></td>



                                <td>
                                    <select style="width: 100px; margin:auto" class="form-select form-select-sm form-select-solid @if($item->estado == 'Activo') border-success text-center @else border-danger @endif" name="estado[]"  required="">
                                        <option value="{{ $item->estado }}">{{ $item->estado }}</option>
                                        @foreach ($estados as $est)
                                            @if ($est->estado != $item->estado)
                                                <option value="{{ $est->estado }}">{{ $est->estado }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </td>

                                <td>
                                    <div class="d-flex justify-content-center">

                                        <!--Eliminar-->
                                        @if (Auth()->user()->rol == 'Super Admin')
                                            <a href="{{ route('aplicadores.productosEspecies.delete', $item->id) }}" class="btn btn-icon btn-light-youtube me-5 btn-sm" onclick="return confirm('Estas seguro de eliminar este registro? podrías estar eliminando datos importantes')">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </a>
                                            @else
                                            <a onclick="Autorizacion();" class="btn btn-icon btn-light-youtube me-5 btn-sm">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </a>
                                        @endif

                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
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




    </div>
</div>








@endsection





@section('js')

<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>



<script src="{{ asset('js/BuscadorTablas.js') }}"></script>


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





@if(session('Validacion'))
    <script>
        Swal.fire({
            icon: 'warning',
            title: 'Atención!',
            text: 'Lo sentimos estas agregando productos que ya se encuentran registradas a esta especie, favor revisa tu información',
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







<!--Eliminado-->
@if (session('Delete-Toast') == 'ok')

<script>
    toastr.error('Registro eliminado exitosamente!', 'Eliminado!', { "closeButton": true });
</script>
@endif










@endsection



