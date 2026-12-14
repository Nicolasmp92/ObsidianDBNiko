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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-5 flex-column justify-content-center my-0">EDITAR MUESTRA PESO | {{ $procesos->codigo }} | N° PROCESO: {{ $procesos->proceso }} | {{ $procesos->exportadora }} | {{ $procesos->productor }} | CSG: {{ $procesos->csg }} | {{ $procesos->especie }} | {{ $procesos->variedad }} | FECHA: {{ $procesos->fecha_proceso->format('d-m-Y') }} | {{ $procesos->planta }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ url('Carozos/Procesos/Embalaje', ['id' => $procesos->id, 'muestra' => $muestras->Embalaje->numero ]) }}" class="text-muted text-hover-primary">Informe</a>
                        </li>

                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Muestra</li>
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


                        <form action="{{ route('carozos.procesos.pesosEnvases.update', $muestras->id) }}" class="mt-2 Registro-guardar" method="POST">
                            @csrf
                            @method('PUT')

                            <!--Input Hidden-->
                            <input type="hidden" name="embalaje_id" value="{{ $muestras->embalaje_id }}">

                            <div class="row">
                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-2">
                                    <div><h3 class="fs-6">{{ $muestras->embalaje }}</h3></div>
                                    <div><h3 class="fs-8 text-muted">EMBALAJE</h3></div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                    <div class="form-group">
                                        <label>Hora <span class="text-danger">*</span></label>
                                        <input type="time" name="hora" value="{{ $muestras->hora }}" class="form-control form-control-sm form-control-solid border border-secondary" required="">
                                    </div>
                                </div>
                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-2">
                                    <div class="form-group text-input">
                                        <label>Peso Mínimo (Grs)<span class="text-danger">*</span></label>
                                        <input type="text" name="peso_min" value="{{ $muestras->peso_min }}" id="peso_min" inputmode="numeric" class="form-control form-control-sm form-control-solid border border-secondary SPC" required="" onkeyup="MuestraPesosCarozos();">
                                    </div>
                                </div>
                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-2">
                                    <div class="form-group text-input">
                                        <label>Tipo Envase <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="tipo_envase" aria-label="Select example" required="">
                                            <option value="CAJA TERMINADA" @if ($muestras->tipo_envase  == "CAJA TERMINADA") { Selected } @endif>CAJA TERMINADA</option>
                                            <option value="BOLSA" @if ($muestras->tipo_envase  == "BOLSA") { Selected } @endif>BOLSA</option>
                                            <option value="CLAMSHELL" @if ($muestras->tipo_envase  == "CLAMSHELL") { Selected } @endif>CLAMSHELL</option>
                                        </select>
                                    </div>
                                </div>
                            </div>


                            <div class="row">
                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Peso <b>1</b> (Grs)<span class="text-danger">*</span></label>
                                        <input type="text" name="peso_1" value="{{ $muestras->peso_1 }}" id="peso_1" inputmode="numeric" class="form-control form-control-sm form-control-solid SPC" required="" onkeyup="MuestraPesosCarozos();">
                                    </div>
                                </div>
                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Peso <b>2</b> (Grs)<span class="text-danger">*</span></label>
                                        <input type="text" name="peso_2" value="{{ $muestras->peso_2 }}" id="peso_2" inputmode="numeric" class="form-control form-control-sm form-control-solid SPC" required="" onkeyup="MuestraPesosCarozos();">
                                    </div>
                                </div>
                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Peso <b>3</b> (Grs)<span class="text-danger">*</span></label>
                                        <input type="text" name="peso_3" value="{{ $muestras->peso_3 }}" id="peso_3" inputmode="numeric" class="form-control form-control-sm form-control-solid SPC" required="" onkeyup="MuestraPesosCarozos();">
                                    </div>
                                </div>
                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Peso <b>4</b> (Grs)</label>
                                        <input type="text" name="peso_4" value="{{ $muestras->peso_4 }}" id="peso_4" inputmode="numeric" class="form-control form-control-sm form-control-solid SPC" onkeyup="MuestraPesosCarozos();">
                                    </div>
                                </div>
                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Peso <b>5</b> (Grs)</label>
                                        <input type="text" name="peso_5" value="{{ $muestras->peso_5 }}" id="peso_5" inputmode="numeric" class="form-control form-control-sm form-control-solid SPC" onkeyup="MuestraPesosCarozos();">
                                    </div>
                                </div>
                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Peso <b>6</b> (Grs)</label>
                                        <input type="text" name="peso_6" value="{{ $muestras->peso_6 }}" id="peso_6" inputmode="numeric" class="form-control form-control-sm form-control-solid SPC" onkeyup="MuestraPesosCarozos();">
                                    </div>
                                </div>
                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Peso <b>7</b> (Grs)</label>
                                        <input type="text" name="peso_7" value="{{ $muestras->peso_7 }}" id="peso_7" inputmode="numeric" class="form-control form-control-sm form-control-solid SPC" onkeyup="MuestraPesosCarozos();">
                                    </div>
                                </div>
                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Peso <b>8</b> (Grs)</label>
                                        <input type="text" name="peso_8" value="{{ $muestras->peso_8 }}" id="peso_8" inputmode="numeric" class="form-control form-control-sm form-control-solid SPC" onkeyup="MuestraPesosCarozos();">
                                    </div>
                                </div>
                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Peso <b>9</b> (Grs)</label>
                                        <input type="text" name="peso_9" value="{{ $muestras->peso_9 }}" id="peso_9" inputmode="numeric" class="form-control form-control-sm form-control-solid SPC" onkeyup="MuestraPesosCarozos();">
                                    </div>
                                </div>
                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Peso <b>10</b> (Grs)</label>
                                        <input type="text" name="peso_10" value="{{ $muestras->peso_10 }}" id="peso_10" inputmode="numeric" class="form-control form-control-sm form-control-solid SPC" onkeyup="MuestraPesosCarozos();">
                                    </div>
                                </div>
                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group text-center">
                                        <label>% Pesos Aceptados</label>
                                        <input type="text" name="aceptado_porcent" value="{{ $muestras->aceptado_porcent }}" id="aceptado_porcent" class="form-control form-control-sm form-control-solid font-weight-bold text-center border border-secondary" readonly onkeyup="MuestraPesosCarozos();">
                                    </div>
                                </div>
                                <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                    <div class="form-group text-input">
                                        <label>Observaciones</label>
                                        <input type="text" name="observaciones" value="{{ $muestras->observaciones }}"  class="form-control form-control-sm form-control-solid border border-secondary text-uppercase">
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










@endsection



@section('js')
<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>
<!--Pesos Js-->
<script src="{{ asset('js/Carozos/ProcesosCarozosPesos.js') }}"></script>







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
@if (session('Validacion') == 'ok')

<script>
    Swal.fire({
            text: "Lo sentimos este email ya se encuentra en uso, intenta con otro",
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
    window.onload=MuestraPesosCarozos();
</script>



@endsection

