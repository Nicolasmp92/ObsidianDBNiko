@extends('plantillas.Plataforma')
@section('content')
@include('Spinner.Spinner')

@php
    use App\Models\Despachos\Consolidados\NombreImagenDespacho;
    use App\Models\Despachos\Consolidados\ImagenesConsolidado;
@endphp



<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">

            <!--begin::Toolbar container-->
            <div id="kt_app_toolbar_container" class="app-container  d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">DESPACHO | {{ $despachos->recibidor }} | {{ $despachos->exportadora }} | {{ $despachos->especie }} | {{ $despachos->pais_destino }} | {{ $despachos->planta }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('despachos.consolidados.index') }}" class="text-muted text-hover-primary">Lista</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Imágenes</li>
                    </ul>
                </div>


            </div>
            <!--end::Toolbar container-->
        </div>
        <!--end::Toolbar-->
        <!--begin::Content-->

        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container">

                 <!--Header-->
                 @include('Includes.Despachos.HeaderDespacho')

                <div class="card no-border shadow">
                    <div class="card-body">

                        <div class="row">
                            <div class="col-12 col-md-12 col-lg-6 col-xl-6 mb-10">
                                <div class="d-flex">
                                    <span class="svg-icon svg-icon-4 svg-icon-success">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                    <h3 class="fs-7 ml-2">IMAGENES EN DESPACHO</h3>
                                </div>
                                <div class="separator separator-dotted border-secondary my-1"></div>
                                <br>

                                <form action="{{ route('despachos.imagenes.save', $despachos->id) }}" class="mt-2 Registro-guardar" method="POST" enctype="multipart/form-data">
                                    @csrf

                                    <div class="row">
                                        <div class="col-12 col-md-7 col-lg-6 col-xl-6 mb-2">
                                            <div class="form-group">
                                                <label>Agregar Imágenes <span class="text-danger">*</span></label>
                                                <input type="file" name="destino[]"  accept="image/*"  class="form-control form-control-solid border border-secondary" multiple required="">
                                            </div>
                                        </div>
                                    </div>

                                    {{-- <div class="row">
                                        <div class="col-12 col-md-7 col-lg-6 col-xl-6 mb-2">
                                            <div class="form-group">
                                                <select style="height: 40px" class="form-select form-select-solid border border-secondary mt-2 text-center" name="descripcion" data-control="select2" data-placeholder="NOMBRE DE IMAGEN" data-allow-clear="true" required="">
                                                    <option></option>
                                                    @foreach ($nombreImagenes as $name)
                                                        <option value="{{ $name->nombre }}">{{ $name->nombre }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div> --}}

                                    <div class="row">
                                        <div class="col-12 col-md-12 col-lg-6 col-xl-6">
                                            <div class="separator separator-dotted border-secondary mt-5"></div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-12 col-md-12 col-lg-6 col-xl-6 d-flex justify-content-end">
                                            <button type="submit" class="btn outline-2 mt-2">
                                                Guardar <i class="fa-solid fa-floppy-disk ml-1"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="col-12 col-md-12 col-lg-6 col-xl-6 mb-10">
                                <div class="d-flex justify-content-between">
                                    <div class="d-flex">
                                        <span class="svg-icon svg-icon-4 svg-icon-success">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                        <h3 class="fs-8 ml-2">LISTA DE IMAGENES</h3>
                                    </div>

                                    <div id="verSinAsignar" style="cursor: pointer" class="d-flex">
                                        <h3 class="fs-8 mr-2 text-danger">FOTOS RECOMENDADAS</h3>
                                        <span class="svg-icon svg-icon-2 text-danger">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M21.7 18.9L18.6 15.8C17.9 16.9 16.9 17.9 15.8 18.6L18.9 21.7C19.3 22.1 19.9 22.1 20.3 21.7L21.7 20.3C22.1 19.9 22.1 19.3 21.7 18.9Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M11 20C6 20 2 16 2 11C2 6 6 2 11 2C16 2 20 6 20 11C20 16 16 20 11 20ZM11 4C7.1 4 4 7.1 4 11C4 14.9 7.1 18 11 18C14.9 18 18 14.9 18 11C18 7.1 14.9 4 11 4ZM8 11C8 9.3 9.3 8 11 8C11.6 8 12 7.6 12 7C12 6.4 11.6 6 11 6C8.2 6 6 8.2 6 11C6 11.6 6.4 12 7 12C7.6 12 8 11.6 8 11Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                    </div>
                                </div>
                                <div class="separator separator-dotted border-secondary my-1"></div>

                                <!--Imagenes sin asignar-->
                                <section style="display: none" id="sinAsignar" class="mt-5">
                                    <div class="row">

                                        @foreach ($imagenesSinAsignar as $item)

                                            @php
                                                $imagenesConsolidado = ImagenesConsolidado::where('descripcion', $item->nombre)->where('consolidado_id', $despachos->id)->count();
                                            @endphp

                                            @if($imagenesConsolidado > 0)
                                            @else
                                                <div class="col-6 col-md-4 col-lg-4 col-xl-4 mb-2">
                                                    <div class="d-flex">
                                                        <i class="fa-regular fa-circle-xmark text-danger"></i>
                                                        <h3 class="fs-9 ml-2">{{ $item->nombre }}</h3>
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach

                                    </div>
                                    <div class="separator separator-dotted border-secondary my-1"></div>
                                </section>
                                <br>

                                <div class="row">
                                    @foreach ($imagenes as $item)
                                        @if ($item->descripcion != "")
                                            <div class="col-6 col-md-4 col-lg-4 col-xl-4 mb-2">
                                                <div class="d-flex">
                                                    <i class="fa-regular fa-circle-check text-success"></i>
                                                    <h3 class="fs-9 ml-2">{{ $item->descripcion }}</h3>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                 <!--Imagenes-->
                 @if ($imagenCount > 0)
                    <section class="mt-3">
                        <div class="card no-border shadow">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-10 col-md-7 col-lg-7 col-xl-7">
                                        <div class="d-flex">
                                            <span class="svg-icon svg-icon-4 svg-icon-success">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                                </svg>
                                            </span>
                                            <h5 class="ml-3 fs-7">IMAGENES EN DESPACHO</h5>
                                        </div>
                                        <div style="width: 80%" class="separator separator-dotted border-secondary"></div>
                                        <br>
                                    </div>

                                    <div class="col-2 col-md-5 col-lg-5 col-xl-5 d-flex justify-content-end d-flex align-items-center">
                                        <button class="btn btn-icon btn-outline btn-outline-dashed btn-outline-danger btn-active-light-danger btn-sm" data-bs-toggle="modal" data-bs-target="#eliminarImagenes">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </div>
                                </div>
                                <br>

                                <form action="{{ route('despachos.imagenes.update') }}" class="Registro-update" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')

                                    <div class="row mt-4">
                                        @foreach ($imagenes as $item)
                                            <div class="col-12 col-md-3 col-lg-2 col-xl-2 mb-5">

                                                <div>
                                                    <input type="hidden" name="imagen[]" value="{{ $item->id }}">

                                                    <div class="text-center">
                                                        <a href="{{ $imgInspecciones }}{{ $item->imagenes }}" data-caption="{{ $item->descripcion }}"  class="fancybox imagen" data-fancybox="gallery1">
                                                            <img  src="{{ $imgInspecciones }}{{ $item->imagenes }}" class="shadow pull-up imagenes" alt="">
                                                        </a>

                                                        <select style="height: 40px" class="form-select form-select-solid border border-secondary mt-2 text-center" name="descripcion[]" data-control="select2" data-placeholder="NOMBRE DE IMAGEN" data-allow-clear="true">
                                                            <option value="{{ $item->descripcion }}">{{ $item->descripcion }}</option>

                                                            @if ($item->descripcion != "")
                                                                <option></option>
                                                                @foreach ($nombreImagenes as $nom)
                                                                    @if ($nom->nombre != $item->descripcion)
                                                                        <option value="{{ $nom->nombre }}">{{ $nom->nombre }}</option>
                                                                    @endif
                                                                @endforeach
                                                                @else
                                                                @foreach ($nombreImagenes as $nom)
                                                                    <option value="{{ $nom->nombre }}">{{ $nom->nombre }}</option>
                                                                @endforeach
                                                            @endif

                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <br>
                                    <div class="separator separator-dotted border-secondary my-1"></div>

                                    <div class="row">
                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                            <button type="submit" class="btn outline-2 mt-2">
                                                Actualizar Imágenes <i class="fa-solid fa-floppy-disk ml-1"></i>
                                            </button>
                                        </div>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </section>
                 @endif



                 <!--Eliminar Imagenes-->
                <section>
                    <div class="modal fade" tabindex="-1" id="eliminarImagenes">
                        <div class="modal-dialog modal-lg-2">
                            <div class="modal-content no-border">
                                <div style="height: 60px" class="modal-header no-border azul-tabla">
                                    <h3 style="font-size: 14px" class="modal-title text-white">Elminar Imágenes</h3>
                                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                        <i class="fa-solid fa-xmark"></i>
                                    </div>
                                </div>

                                <div class="modal-body">

                                    <form action="{{ route('despachos.imagenes.delete') }}" method="POST" class="Registro-delete" enctype="multipart/form-data">
                                        @csrf
                                        @method('delete')

                                        <div class="row">
                                            @foreach ($imagenes as $item)

                                                <input type="hidden" name="imagen[]" value="{{ $item->id }}">

                                                <div class="col-12 col-md-3 col-lg-4 col-xl-3  mb-10">
                                                    <div class="d-flex justify-content-center">
                                                        <img style="width: 85%; margin:auto" src="{{ $imgInspecciones }}{{ $item->imagenes }}" alt=""/>
                                                        <input style="position: absolute; width: 19px; height:19px; right: 0;" class="check-box-reporte mr-4 border border-success" id="DeleteMultipleCheck" type="checkbox"  value="{{ $item->id }}" name="borrarRegistros[]">
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>

                                        <br>
                                        @if ($imagenCount > 0)
                                            <div class="separator separator-dotted border-secondary my-5"></div>
                                            <div class="row">
                                                <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                                    <button type="submit" class="btn btn-outline btn-outline-dashed btn-outline-danger btn-active-light-danger mt-2">
                                                        Eliminar <i class="fa-solid fa-floppy-disk ml-1"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <br>
                                        @endif
                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>

                </section>

            </div>
        </div>



    </div>
</div>








@endsection

@section('js')
<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>


<script>
    $( "#verSinAsignar" ).on( "click", function() {
       $( "#sinAsignar" ).toggle(300);
    } );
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


<!--Validacion email-->
@if (session('ValidacionImagen') == 'ok')

<script>
    Swal.fire({
            text: "Lo sentimos la imagen que estas ingresando ya se encuentra registrada, revisa tus imágenes sin asignar",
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
