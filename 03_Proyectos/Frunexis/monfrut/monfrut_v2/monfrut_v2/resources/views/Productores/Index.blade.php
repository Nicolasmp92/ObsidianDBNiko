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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">PRODUCTORES</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('home') }}" class="text-muted text-hover-primary">Home</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Productores</li>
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

                        <!--Crear y buscar-->
                        <section>
                            <div class="row">
                                <div class="col-12 col-md-12 col-lg-12 col-xl-3 mb-5 d-flex align-items-center">
                                    <div>
                                        <button type="button" class="btn outline-2 no-border" data-bs-toggle="modal" data-bs-target="#agregarProductor">
                                            Agregar Productor
                                        </button>

                                        <!--Modal-->
                                        <div class="modal fade" tabindex="-1" id="agregarProductor">
                                            <div class="modal-dialog modal-xl">
                                                <div class="modal-content no-border">
                                                    <div style="height: 60px" class="modal-header no-border azul-tabla">
                                                        <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR NUEVO PRODUCTOR</h3>
                                                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                                            <i class="fa-solid fa-xmark"></i>
                                                        </div>
                                                    </div>

                                                    <div class="modal-body">

                                                        <!--Logo-->
                                                        @include('Includes.ImagenLogo')

                                                        <form action="{{ route('productores.save') }}" class="mt-2 Registro-guardar" method="POST">
                                                            @csrf

                                                            <div class="row">
                                                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-2">
                                                                    <div class="form-group">
                                                                        <label>Exportadora <span class="text-danger">*</span></label>
                                                                        <select class="form-select form-select-solid border-secondary" name="exportadora_id" aria-label="Select example" required="">
                                                                            <option></option>
                                                                            @foreach ($exportadoras as $item)
                                                                                <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>

                                                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-2">
                                                                    <div class="form-group">
                                                                        <label>Razón Social <span class="text-danger">*</span></label>
                                                                        <input type="text" name="razon_social" class="form-control form-control-solid border border-secondary text-uppercase"  required="">
                                                                    </div>
                                                                </div>

                                                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-2">
                                                                    <div class="form-group">
                                                                        <label>RUT</label>
                                                                        <input type="text" name="rut" id="rut_empresa" class="form-control form-control-solid border border-secondary">
                                                                    </div>
                                                                </div>

                                                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-2">
                                                                    <div class="form-group">
                                                                        <label>Dirección</label>
                                                                        <input type="text" name="direccion" class="form-control form-control-solid border border-secondary text-uppercase">
                                                                    </div>
                                                                </div>

                                                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-2">
                                                                    <div class="form-group">
                                                                        <label>Comuna</label>
                                                                        <input type="text" name="comuna" class="form-control form-control-solid border border-secondary text-uppercase">
                                                                    </div>
                                                                </div>

                                                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-2">
                                                                    <div class="form-group">
                                                                        <label>Provincia</label>
                                                                        <input type="text" name="provincia" class="form-control form-control-solid border border-secondary text-uppercase">
                                                                    </div>
                                                                </div>

                                                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-2">
                                                                    <div class="form-group">
                                                                        <label>Región</label>
                                                                        <select class="form-select form-select-solid border-secondary" name="region" aria-label="Select example">
                                                                            <option></option>
                                                                            @foreach ($regiones as $item)
                                                                                <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>

                                                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-2">
                                                                    <div class="form-group">
                                                                        <label>Nombre Contacto</label>
                                                                        <input type="text" name="persona_contacto" class="form-control form-control-solid border border-secondary text-uppercase">
                                                                    </div>
                                                                </div>

                                                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-2">
                                                                    <div class="form-group">
                                                                        <label>Teléfono Contacto</label>
                                                                        <input type="text" name="telefono_contacto" inputmode="numeric" class="form-control form-control-solid border border-secondary SPC">
                                                                    </div>
                                                                </div>

                                                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-2">
                                                                    <div class="form-group">
                                                                        <label>Email Contacto</label>
                                                                        <input type="email" name="email_contacto" class="form-control form-control-solid border border-secondary">
                                                                    </div>
                                                                </div>

                                                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-2">
                                                                    <div class="form-group">
                                                                        <label>Nota Segregación <span class="text-danger">*</span></label>
                                                                        <select class="form-select form-select-solid border-secondary" name="nota_segregacion" aria-label="Select example" required="">
                                                                            <option></option>
                                                                            <option value="SI">SI</option>
                                                                            <option value="NO">NO</option>
                                                                        </select>
                                                                    </div>
                                                                </div>

                                                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-2">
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

                                <div class="col-12 col-md-12 col-lg-12 col-xl-9 mb-5">
                                    <div>
                                        <form action="{{ route('productores') }}" method="GET">
                                            @csrf

                                            <div class="row d-flex justify-content-end d-flex align-items-center">
                                                <div class="col-12 col-md-6 col-lg-6 col-xl-5">
                                                    <div class="form-group">
                                                        <div class="input-group mb-3">
                                                            <div class="overflow-hidden flex-grow-1">
                                                                <select class="form-select" name="razon_social" data-control="select2" data-placeholder="Buscar Productor" data-allow-clear="true">
                                                                    <option></option>
                                                                    @foreach ($productoresList as $item)
                                                                        <option value="{{ $item->id }}">{{ $item->razon_social }}</option>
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
                                                                <select class="form-select rounded-end-0" name="exportadora" data-control="select2" data-placeholder="Buscar Exportadora" data-allow-clear="true">
                                                                    <option></option>
                                                                    @foreach ($exportadorasList as $item)
                                                                        <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                                    @endforeach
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
                            </div>


                            <!--Export Excel-->
                            <div class="row d-flex justify-content-end">
                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 d-flex justify-content-end">
                                    @if ($camposCount > 0)
                                        <a href="{{ route('productores.exportExcel') }}">
                                            <button class="btn btn-outline btn-outline-dashed btn-outline-success btn-active-light-success btn-sm">
                                                Descargar
                                                <img class="ml-1" src="{{ asset('img/svg/excel.png') }}" width="20px" alt="">
                                            </button>
                                        </a>
                                        @else
                                        <button class="btn btn-outline btn-outline-dashed btn-outline-success btn-active-light-success btn-sm" onclick="CamposCount();">
                                            Descargar
                                            <img class="ml-1" src="{{ asset('img/svg/excel.png') }}" width="20px" alt="">
                                        </button>
                                    @endif

                                </div>
                            </div>
                        </section>
                        <br>



                        <div class="table-responsive scroll-table">
                            <table class="table table-hover table-row-dashed no-wrap gy-1">
                                <thead style="border-bottom: 2px solid #1e1e2d">
                                    <tr class="fw-bold fs-6 text-gray-800">
                                        <th class="text-center">ID</th>
                                        <th>Exportadora</th>
                                        <th>Productor</th>
                                        <th>RUT</th>
                                        <th>Contacto</th>
                                        <th>Email</th>
                                        <th>Teléfono</th>
                                        <th>N.S.</th>
                                        <th>Estado</th>
                                        <th class="text-center">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($productores as $item)
                                        <tr>
                                            <td class="text-center">{{ $item->id }}</td>
                                            <td>{{ $item->Exportadora->nombre }}</td>
                                            <td>{{ $item->razon_social }}</td>
                                            <td>{{ $item->rut }}</td>
                                            <td>{{ $item->persona_contacto }}</td>
                                            <td>{{ $item->email_contacto }}</td>
                                            <td>{{ $item->telefono_contacto }}</td>

                                            <td>
                                                @if ($item->nota_segregacion == 'SI')
                                                    <span class="badge badge-circle badge-outline badge-success fs-9">{{ $item->nota_segregacion }}</span>
                                                    @else
                                                    <span class="badge badge-circle badge-outline badge-danger fs-9">{{ $item->nota_segregacion }}</span>
                                                @endif
                                            </td>

                                            <td>
                                                @if ($item->estado == 'Activo')
                                                    <span class="badge badge-success badge-sm">{{ $item->estado }}</span>
                                                    @else
                                                    <span class="badge badge-danger badge-sm">{{ $item->estado }}</span>
                                                @endif
                                            </td>

                                            <!--Acciones-->
                                            <td>
                                                <div class="d-flex justify-content-center">
                                                    <a href="{{ route('productores.campos.index', $item->id) }}">
                                                        <button class="btn btn-icon btn-light-linkedin btn-sm">
                                                            <span class="svg-icon svg-icon-2">
                                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="currentColor"/>
                                                                <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="currentColor"/>
                                                                </svg>
                                                            </span>
                                                        </button>
                                                    </a>

                                                     <!--Eliminar-->
                                                     @if(auth()->user()->rol == 'Super Admin')
                                                        <form  method="POST" class="Registro-delete ml-2" action="{{ route('productores.delete', $item->id) }}">
                                                            @csrf
                                                            @method('delete')
                                                            <button class="btn btn-icon btn-light-youtube btn-sm">
                                                                <i class="fa-solid fa-trash-can"></i>
                                                            </button>
                                                        </form>
                                                        @else
                                                        <button class="btn btn-icon btn-light-youtube btn-sm ml-2" onclick="Eliminar();">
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
                                    {{ $productores->withQueryString()->links() }}
                                </ul>
                            </div>
                        </section>
                        <br>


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
<!--Input Mask-->
<script src="{{ asset('js/tiposInputMask.js') }}"></script>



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
@if (session('ValidacionProductor') == 'ok')

<script>
    Swal.fire({
            text: "Lo sentimos ingresaste información que ya existe en el sistema, revisa tu información",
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



<!--Validación CamposCount-->
<script>
    function CamposCount(){
        Swal.fire({
            text: "Lo sentimos al menos debes tener 1 campo creado en tus productores para exportar información a excel, revisa tu información",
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
