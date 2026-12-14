@extends('plantillas.Plataforma')
@section('content')
@include('Spinner.Spinner')

<style>
    .highcharts-figure,

    #containerChart{
        width: 100%;
        margin: auto;
        padding: 0;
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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">SELLADO DE BOLSAS | {{ $sellados->especie }} | {{ $sellados->exportadora }} | {{ $sellados->planta }} | {{ $sellados->fecha->format('d-m-Y') }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('selladosBolsas.index') }}" class="text-muted text-hover-primary">Sellados</a>
                        </li>

                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Embalaje</li>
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
                @include('Includes.SelladosBolsas.Header')

                <div class="card no-border shadow mt-3">
                    <div class="card-body">

                        <!--Guardar Muestras-->
                        <form action="{{ route('selladosBolsas.muestras.save', $sellados->id) }}" class="" method="POST" id="form-Muestras">
                            @csrf

                            <!--Input Hidden-->
                            <input type="hidden" name="embalaje_id" value="{{ $embalajeSelect->id }}">

                            <div class="row">
                                <div class="col-6 col-md-2 col-lg-2 col-xl-2">
                                    <div class="form-group">
                                        <label>Hora <span class="text-danger">*</span></label>
                                        <input type="time" name="hora" value="{{ $hora }}" class="form-control form-control-solid border border-secondary">
                                    </div>
                                </div>
                                <div class="col-6 col-md-2 col-lg-2 col-xl-2">
                                    <div class="form-group">
                                        <label>N° Selladora <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="numero_selladora" id="numero_selladora" aria-label="Select example" required="">
                                           <option></option>
                                           <option value="1">1</option>
                                           <option value="2">2</option>
                                           <option value="3">3</option>
                                           <option value="4">4</option>
                                           <option value="5">5</option>
                                           <option value="6">6</option>
                                           <option value="7">7</option>
                                           <option value="8">8</option>
                                           <option value="9">9</option>
                                           <option value="10">10</option>
                                           <option value="11">11</option>
                                           <option value="12">12</option>
                                           <option value="13">13</option>
                                           <option value="14">14</option>
                                           <option value="15">15</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 col-md-2 col-lg-2 col-xl-2">
                                    <div class="form-group">
                                        <label>Nota <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="calificacion" id="calificacion" aria-label="Select example" required="">
                                           <option></option>
                                           <option value="BUENO">BUENO</option>
                                           <option value="MALO">MALO</option>
                                        </select>
                                    </div>
                                </div>
                                <div id="SectionObservaciones" style="display: none" class="col-12 col-md-5 col-lg-5 col-xl-5">
                                    <div class="form-group">
                                        <label>Observaciones</label>
                                        <select class="form-select form-select-solid border-secondary" name="observaciones" id="observaciones" aria-label="Select example">
                                            <option></option>
                                            <option value="FALLA DE OPERADORA">FALLA DE OPERADORA</option>
                                            <option value="FALLA DE MAQUINA">FALLA DE MAQUINA</option>
                                            <option value="BOLSA ROTA">BOLSA ROTA</option>
                                            <option value="EXCESO DE AIRE">EXCESO DE AIRE</option>
                                         </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-1 col-lg-1 col-xl-1 d-flex justify-content-end">
                                    <div class="form-group">
                                        <div style="opacity: 0; margin-top:5px">Button</div>
                                        <button type="submit" class="btn btn-icon btn-light-linkedin me-5" id="btnMuestras">
                                            <i class="fa-solid fa-floppy-disk"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <br>


                        <!--Tabla y gráfico sellados-->
                        <div class="row">
                            <div class="col-12 col-md-8 col-lg-8 col-xl-8 mb-6">
                                <section>
                                    <div class="table-responsive">
                                        <table class="table table-hover table-row-dashed no-wrap gy-2">
                                            <thead class="text-white azul-tabla">
                                                <tr class="fw-bold fs-7">
                                                    <th class="text-center border">HORA</th>
                                                    <th class="text-center border">N° SELLADORA</th>
                                                    <th class="text-center border">NOTA</th>
                                                    <th class="text-center border">OBSERVACIONES</th>
                                                    <th class="text-center border"></th>
                                                </tr>
                                            </thead>

                                            <tbody  id="tbodyListaRegistros">

                                            </tbody>
                                        </table>
                                    </div>
                                </section>
                            </div>


                            <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-4">
                                <div class="text-center mt-5"><h3 class="fs-8">EFECTIVIDAD SELLADO EN EMBALAJE | <b>{{ Str::upper($embalajeSelect->embalaje) }}</b></h3></div>

                                <div>
                                    <figure class="highcharts-figure">
                                        <div id="containerChart"></div>
                                    </figure>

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
                                        <h5 class="ml-3 fs-7">IMAGENES EN SELLADO</h5>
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

                            <form action="{{ route('selladosBolsas.imagenes.update') }}" class="Update-registro" method="POST" enctype="multipart/form-data">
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

                                                    <select style="height: 40px" class="form-select form-select-solid border border-secondary mt-2 text-center" name="descripcion[]" data-control="select2" data-placeholder="Seleccione Nombre" data-allow-clear="true" required="">
                                                        <option value="{{ $item->descripcion }}">{{ $item->descripcion }}</option>
                                                        <option value="APARIENCIA BOLSA">APARIENCIA BOLSA</option>
                                                        <option value="APARIENCIA SELLADO">APARIENCIA SELLADO</option>
                                                        <option value="CORRECTO SELLADO">CORRECTO SELLADO</option>
                                                        <option value="MAL SELLADO">MAL SELLADO</option>
                                                        <option value="BOLSA ABIERTA">BOLSA ABIERTA</option>
                                                        <option value="N° MAQUINA">N° MAQUINA</option>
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
            </div>
        </div>




    </div>
</div>








@endsection


<!--Input Hidden-->
<input type="hidden" id="sellado_id" value="{{ $sellados->id }}">
<input type="hidden" id="embalaje_id" value="{{ $embalajeSelect->id }}">



@section('js')
<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>

<!--Muestras Sellados-->
<script src="{{ asset('js/SelladosBolsas/Muestras.js') }}"></script>



<!--OBSERVACIONES-->
<script>
    $(document).ready(function() {

        $('#calificacion').on('change', function() {

            var calificacion = $(this).val();

                if(calificacion == 'MALO'){
                    $('#SectionObservaciones').show(400);
                    $('#observaciones').prop('required', true);
                } else{
                    $('#SectionObservaciones').hide(400);
                    $('#observaciones').prop('required', false);

                }

            });
    });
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




<!--Validacion-->
@if (session('Validacion') == 'ok')

<script>
    Swal.fire({
            text: "Lo sentimos esta especie ya se encuentra en uso, intenta con otra",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });
</script>
@endif




<!--ValidarImagenes-->
@if (session('ValidarImagenes') == 'ok')

<script>
    Swal.fire({
            text: "Lo sentimos, exediste el máximo de imágenes por embalaje. Sólo puedes ingresar hasta 4 imágenes",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });
</script>
@endif





<!--ValidacionEmbalaje-->
@if (session('ValidacionEmbalaje') == 'ok')

<script>
    Swal.fire({
            text: "Lo sentimos este embalaje ya se encuentra registrado en este informe",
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

