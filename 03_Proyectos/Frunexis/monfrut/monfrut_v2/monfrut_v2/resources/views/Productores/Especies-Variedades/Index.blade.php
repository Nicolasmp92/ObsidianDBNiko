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


<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
            <!--begin::Toolbar container-->
            <div id="kt_app_toolbar_container" class="app-container  d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">PRODUCTOR | {{ $productores->razon_social }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('productores') }}" class="text-muted text-hover-primary">Productores</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Especies/Variedades</li>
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
               @include('Includes.Productores.Header')


               <!--Tabla emails-->
               <section class="mt-3">
                    <div class="card no-border shadow">
                        <div class="card-body">

                            <div class="row">
                                 <!--Buscador tabla-->
                                 <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-3">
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
                                <div class="col-12 col-md-8 col-lg-8 col-xl-8 d-flex justify-content-end mb-3">
                                    <div>
                                        <button type="button" class="btn outline-2 no-border" data-bs-toggle="modal" data-bs-target="#agregarData">
                                            Agregar Especies/Variedades
                                        </button>
                                        <!--Modal-->
                                        <div class="modal fade" tabindex="-1" id="agregarData">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content no-border">
                                                    <div style="height: 60px" class="modal-header no-border azul-tabla">
                                                        <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR NUEVA ESPECIE/VARIEDAD | {{ Str::upper($productores->razon_social) }}</h3>
                                                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                                            <i class="fa-solid fa-xmark"></i>
                                                        </div>
                                                    </div>

                                                    <div class="modal-body">

                                                        <!--Logo-->
                                                        @include('Includes.ImagenLogo')

                                                        <form action="{{ route('productores.especieVariedad.save', $productores->id) }}" class="mt-2 Registro-guardar" method="POST">
                                                            @csrf

                                                            <div class="row">
                                                                <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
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

                                                                <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                                                    <div class="form-group">
                                                                        <label>Variedad <span class="text-danger">*</span></label>
                                                                        <select class="form-select form-select-solid border-secondary" name="variedad_id" id="variedad_id" aria-label="Select example" required="">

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
                            <br>


                            <div class="table-responsive">
                                <table  id="Generic" class="table table-row-bordered text-center table-hover nowrap compact  gy-1">
                                    <thead  class="text-white azul-tabla">
                                        <tr class="fw-bold fs-7 text-gray-800">
                                            <th class="text-center text-white border">ID</th>
                                            <th class="text-center text-white border">Especie</th>
                                            <th class="text-center text-white border">Variedad</th>
                                            <th class="text-center text-white border">Productor</th>
                                            <th class="text-center text-white border" style="width: 10%">Eliminar</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($especiesVariedades as $item)
                                            <tr class="text-center">
                                                <td>{{ $item->especie_id }}</td>
                                                <td>{{ $item->Especie->nombre }}</td>
                                                <td>{{ $item->variedad }}</td>
                                                <td>{{ $item->Productor->razon_social }}</td>

                                                <!--Acciones-->
                                                <td>

                                                    <div class="d-flex justify-content-center">
                                                         <!--Eliminar-->
                                                         @if(auth()->user()->rol == 'Super Admin')
                                                            <form  method="POST" class="Registro-delete" action="{{ route('productores.especieVariedad.delete', $item->id) }}">
                                                                @csrf
                                                                @method('delete')
                                                                <button class="btn btn-icon btn-light-youtube btn-sm">
                                                                    <i class="fa-solid fa-trash-can"></i>
                                                                </button>
                                                            </form>
                                                            @else
                                                            <button class="btn btn-icon btn-light-youtube btn-sm" onclick="Eliminar();">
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
                            <br>
                        </div>
                    </div>
               </section>
            </div>
        </div>



        <!--Ventana Update-->
        @include('Includes.Productores.VentanaUpdate')


    </div>
</div>



@endsection
@section('js')

<!--Input Mask-->
<script src="{{ asset('js/tiposInputMask.js') }}"></script>
<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>
<!--Dinamic Select-->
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



<!--ValidacionEmailCount-->
@if (session('ValidacionEmailCount') == 'ok')
<script>
    Swal.fire({
            text: "Lo sentimos ya no puedes ingresar más emails, solo puedes ingresar 5 emails por productor, para más información contacta a tu administrador del sistema",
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
