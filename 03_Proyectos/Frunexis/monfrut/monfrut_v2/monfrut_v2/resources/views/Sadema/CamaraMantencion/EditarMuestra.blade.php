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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-5 flex-column justify-content-center my-0">EDITAR MUESTRA DE T° PARA CAMARA DE MANTENCION</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('sadema.camaraMantencion.edit', $camaras->id) }}" class="text-muted text-hover-primary">Volver</a>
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




                        <div class="row">
                            <div class="col-12 col-md-1 col-lg-1 col-xl-1"></div>
                            <div class="col-12 col-md-12 col-lg-12 col-xl-10">


                                <form action="{{ route('sadema.camaraMantencion.muestras.update', $muestras->id) }}" class="mt-2 Registro-update" method="POST">
                                    @csrf
                                    @method('PUT')


                                        <div class="row">
                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                <div class="form-group">
                                                    <label>Hora Inicio <span class="text-danger">*</span></label>
                                                    <input type="time" name="hora" id="hora" value="{{ $muestras->hora }}" class="form-control form-control-solid border-secondary" required="">
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                <div class="form-group">
                                                    <label>Especie <span class="text-danger">*</span></label>
                                                    <select class="form-select form-select-solid border-secondary" name="especie_id" id="especie_id" aria-label="Select example" required="">
                                                        <option value="{{ $muestras->especie_id }}">{{ $muestras->especie }}</option>
                                                       @foreach ($especies as $item)
                                                        @if ($item->id != $muestras->especie_id)
                                                            <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                        @endif
                                                       @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                <div class="form-group">
                                                    <label>Variedad <span class="text-danger">*</span></label>
                                                    <select class="form-select form-select-solid border-secondary" name="variedad_id" id="variedad_id" aria-label="Select example" required="">
                                                        <option value="{{ $muestras->variedad_id }}">{{ $muestras->variedad }}</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                <div class="form-group">
                                                    <label>Envase <span class="text-danger">*</span></label>
                                                    <select class="form-select form-select-solid border-secondary" name="envase" id="envase" aria-label="Select example" required="">
                                                        <option value="PALLET" @if ($muestras->envase == "PALLET") { Selected } @endif>PALLET</option>
                                                        <option value="BINS" @if ($muestras->envase == "BINS") { Selected } @endif>BINS</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                <div class="form-group">
                                                    <label>Fecha Emb/Recep <span class="text-danger">*</span></label>
                                                    <input type="date" name="fecha_embalaje" value="{{ $muestras->fecha_embalaje->format('Y-m-d') }}" id="fecha_embalaje" class="form-control form-control-solid border-secondary" required="">
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                <div class="form-group">
                                                    <label>Folio/Lote <span class="text-danger">*</span></label>
                                                    <input type="text" name="folio_lote" value="{{ $muestras->folio_lote }}" id="folio_lote" class="form-control form-control-solid border-secondary text-uppercase" required="">
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                <div class="form-group">
                                                    <label>Deshielo <span class="text-danger">*</span></label>
                                                    <select class="form-select form-select-solid border-secondary" name="deshielo" id="deshielo" aria-label="Select example" required="">
                                                        <option value="SI" @if ($muestras->deshielo == "SI") { Selected } @endif>SI</option>
                                                        <option value="NO" @if ($muestras->deshielo == "NO") { Selected } @endif>NO</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-3">
                                                <div class="form-group">
                                                    <label>T° Pulpa <span class="text-danger">*</span></label>
                                                    <input type="text" name="temp_pulpa_1" value="{{ $muestras->temp_pulpa_1 }}" id="temp_pulpa_1"  class="form-control form-control-solid text-center" oninput="this.value = this.value.replace(/,/g, '.')"  required="" onkeyup="NuestrasCamaraMantencion();">
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-3">
                                                <div class="form-group">
                                                    <label>T° Pulpa <span class="text-danger">*</span></label>
                                                    <input type="text" name="temp_pulpa_2" value="{{ $muestras->temp_pulpa_2 }}" id="temp_pulpa_2"  class="form-control form-control-solid text-center" oninput="this.value = this.value.replace(/,/g, '.')"  required="" onkeyup="NuestrasCamaraMantencion();">
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-3">
                                                <div class="form-group">
                                                    <label>T° Ambiente <span class="text-danger">*</span></label>
                                                    <input type="text" name="temp_ambiente" value="{{ $muestras->temp_ambiente }}" id="temp_ambiente"  class="form-control form-control-solid text-center" oninput="this.value = this.value.replace(/,/g, '.')"  required="" onkeyup="NuestrasCamaraMantencion();">
                                                </div>
                                            </div>

                                            <div id="alertaTemperaturas"></div>

                                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-3">
                                                <div class="form-group">
                                                    <label>Observaciones</label>
                                                    <input type="text" name="observaciones_muestra" value="{{ $muestras->observaciones_muestra }}" id="observaciones_muestra" class="form-control form-control-solid border-secondary text-uppercase">
                                                </div>
                                            </div>
                                        </div>
                                        <br>


                                    <br>
                                    <div class="separator separator-dotted border-secondary my-5"></div>
                                    <div class="row">
                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                            <button type="submit" class="btn outline-2 mt-2">
                                                Actualizar <i class="fa-solid fa-floppy-disk ml-1"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <br>
                                </form>


                            </div>
                            <div class="col-12 col-md-1 col-lg-1 col-xl-1"></div>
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


<!--MUESTRAS JS-->
<script src="{{ asset('js/Sadema/MuestrasCamaraMantencion.js') }}"></script>





<!--ValidacionMuestra-->
@if (session('ValidacionMuestra') == 'ok')

<script>
    Swal.fire({
            text: "Lo sentimos la muestra que intentas registrar ya se encuentra en este informe, favor revisa tu información",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });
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





<script>
    window.onload=NuestrasCamaraMantencion();
</script>












@endsection



