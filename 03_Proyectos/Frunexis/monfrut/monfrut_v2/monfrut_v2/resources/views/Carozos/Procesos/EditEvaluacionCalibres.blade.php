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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-5 flex-column justify-content-center my-0">EDITAR EVALUACION CALIBRES | {{ $procesos->codigo }} | N° PROCESO: {{ $procesos->proceso }} | {{ $procesos->exportadora }} | {{ $procesos->productor }} | CSG: {{ $procesos->csg }} | {{ $procesos->especie }} | {{ $procesos->variedad }} | FECHA: {{ $procesos->fecha_proceso->format('d-m-Y') }} | {{ $procesos->planta }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('carozos.procesos.evaluacionCalibres.index', $procesos->id) }}" class="text-muted text-hover-primary">Informe</a>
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


                        <form action="{{ route('carozos.procesos.evaluacionCalibres.update', $muestras->id) }}" class="Registro-update" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-1">
                                    <div class="form-group">
                                        <label>Hora</label>
                                        <input type="time" name="hora" value="{{ $muestras->hora }}" class="form-control form-control-solid border border-secondary">
                                    </div>
                                </div>
                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-1">
                                    <div class="form-group">
                                        <label>Inspector <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border border-secondary" name="inspector" aria-label="Select example" required="">
                                            <option value="{{ $muestras->inspector }}">{{ $muestras->inspector }}</option>
                                            @foreach ($inspectores as $item)
                                                @if ($item->nombre != $muestras->inspector)
                                                    <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-1">
                                    <div class="form-group">
                                        <label>Calibre <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border border-secondary" name="calibre_id" id="calibre_id" aria-label="Select example" required="">
                                            <option value="{{ $muestras->calibre_id }}">{{ $muestras->calibre }}</option>
                                            @foreach ($calibres as $item)
                                                @if ($item->id != $muestras->calibre_id)
                                                    <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>Rango Mín <span class="text-danger">*</span></label>
                                        <input type="text" name="rango_min" value="{{ $muestras->rango_min }}" id="rango_min" inputmode="numeric" class="form-control form-control-solid border-secondary text-center font-weight-bold" required="">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>Rango Máx <span class="text-danger">*</span></label>
                                        <input type="text" name="rango_max" value="{{ $muestras->rango_max }}" id="rango_max" inputmode="numeric" class="form-control form-control-solid border-secondary text-center font-weight-bold" required="">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>Salida <span class="text-danger">*</span></label>
                                        <input type="text" name="salida" value="{{ $muestras->salida }}" id="salida" class="form-control form-control-solid border-secondary text-center font-weight-bold" required="">
                                    </div>
                                </div>

                                <!--Input Hidden-->
                                <input type="hidden" name="tipo_medicion" value="{{ $muestras->tipo_medicion }}" id="tipo_medicion">

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>Cant. Frutos </label>
                                        <input type="text" name="frutos_evaluados" value="{{ $muestras->frutos_evaluados }}" id="frutos_evaluados" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC" readonly>
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>Bajo Calibre </label>
                                        <input type="text" name="bajo_calibre_porcent" value="{{ $muestras->bajo_calibre_porcent }}" id="bajo_calibre_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SC" readonly>
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>Sobre Calibre </label>
                                        <input type="text" name="sobre_calibre_porcent" value="{{ $muestras->sobre_calibre_porcent }}" id="sobre_calibre_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SC" readonly>
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>% Aceptado</label>
                                        <input type="text" name="aceptado_porcent" value="{{ $muestras->aceptado_porcent }}" id="aceptado_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SC" readonly>
                                    </div>
                                </div>
                            </div>
                            <br>

                            <div class="row">
                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>1 </label>
                                        <input type="text" name="peso_1" value="{{ $muestras->peso_1 }}" id="peso_1" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>2 </label>
                                        <input type="text" name="peso_2" value="{{ $muestras->peso_2 }}" id="peso_2" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>3 </label>
                                        <input type="text" name="peso_3" value="{{ $muestras->peso_3 }}" id="peso_3" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>4 </label>
                                        <input type="text" name="peso_4" value="{{ $muestras->peso_4 }}" id="peso_4" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>5 </label>
                                        <input type="text" name="peso_5" value="{{ $muestras->peso_5 }}" id="peso_5" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>6 </label>
                                        <input type="text" name="peso_6" value="{{ $muestras->peso_6 }}" id="peso_6" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>7 </label>
                                        <input type="text" name="peso_7" value="{{ $muestras->peso_7 }}" id="peso_7" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>8 </label>
                                        <input type="text" name="peso_8" value="{{ $muestras->peso_8 }}" id="peso_8" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>9 </label>
                                        <input type="text" name="peso_9" value="{{ $muestras->peso_9 }}" id="peso_9" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>10 </label>
                                        <input type="text" name="peso_10" value="{{ $muestras->peso_10 }}" id="peso_10" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>11 </label>
                                        <input type="text" name="peso_11" value="{{ $muestras->peso_11 }}" id="peso_11" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>12 </label>
                                        <input type="text" name="peso_12" value="{{ $muestras->peso_12 }}" id="peso_12" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>13 </label>
                                        <input type="text" name="peso_13" value="{{ $muestras->peso_13 }}" id="peso_13" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>14 </label>
                                        <input type="text" name="peso_14" value="{{ $muestras->peso_14 }}" id="peso_14" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>15 </label>
                                        <input type="text" name="peso_15" value="{{ $muestras->peso_15 }}" id="peso_15" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>16 </label>
                                        <input type="text" name="peso_16" value="{{ $muestras->peso_16 }}" id="peso_16" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>17 </label>
                                        <input type="text" name="peso_17" value="{{ $muestras->peso_17 }}" id="peso_17" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>18 </label>
                                        <input type="text" name="peso_18" value="{{ $muestras->peso_18 }}" id="peso_18" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>19 </label>
                                        <input type="text" name="peso_19" value="{{ $muestras->peso_19 }}" id="peso_19" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>20 </label>
                                        <input type="text" name="peso_20" value="{{ $muestras->peso_20 }}" id="peso_20" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>21 </label>
                                        <input type="text" name="peso_21" value="{{ $muestras->peso_21 }}" id="peso_21" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>22 </label>
                                        <input type="text" name="peso_22" value="{{ $muestras->peso_22 }}" id="peso_22" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>23 </label>
                                        <input type="text" name="peso_23" value="{{ $muestras->peso_23 }}" id="peso_23" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>24 </label>
                                        <input type="text" name="peso_24" value="{{ $muestras->peso_24 }}" id="peso_24" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>25 </label>
                                        <input type="text" name="peso_25" value="{{ $muestras->peso_25 }}" id="peso_25" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>26 </label>
                                        <input type="text" name="peso_26" value="{{ $muestras->peso_26 }}" id="peso_26" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>27 </label>
                                        <input type="text" name="peso_27" value="{{ $muestras->peso_27 }}" id="peso_27" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>28 </label>
                                        <input type="text" name="peso_28" value="{{ $muestras->peso_28 }}" id="peso_28" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>29 </label>
                                        <input type="text" name="peso_29" value="{{ $muestras->peso_29 }}" id="peso_29" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>30 </label>
                                        <input type="text" name="peso_30" value="{{ $muestras->peso_30 }}" id="peso_30" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                    </div>
                                </div>

                                <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-1">
                                    <div class="form-group text-left">
                                        <label><strong>Observaciones</strong></label>
                                        <input type="text" name="observaciones" value="{{ $muestras->observaciones }}" id="observaciones"  class="form-control form-control-solid border border-secondary text-uppercase">
                                    </div>
                                </div>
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
                            <br>

                        </form>



                    </div>
                </div>

            </div>
        </div>




    </div>
</div>






<input type="hidden" id="exportadora_id" value="{{ $procesos->exportadora_id }}">
<input type="hidden" id="especie_id" value="{{ $procesos->especie_id }}">



@endsection



@section('js')
<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>


<!--Evaluacion Calibres-->
<script src="{{ asset('js/Carozos/ProcesosCarozosEvaluacionCalibres.js') }}"></script>
<script src="{{ asset('js/SelectDinamic/EvaluacionCalibresRedondas.js') }}"></script>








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
    window.onload=MuestraPesosCerezas();
</script>



@endsection

