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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">EDITAR MUESTRA DE HIDROCOOLER</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('v2.Hidrocooler.edit', $hidrocooler->id) }}" class="text-muted text-hover-primary">Volver</a>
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

                        <form action="{{ route('v2.Hidrocooler.samples.update', $muestras->id) }}" class="mt-2 Registro-update" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Exportadora <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="exportadora_id" id="exportadora_id" aria-label="Select example" required="">
                                            <option value="{{ $muestras->exportadora_id }}">{{ $muestras->exportadora }}</option>
                                            @foreach ($exportadoras as $item)
                                                @if ($item->id != $muestras->exportadora_id)
                                                    <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Lote</label>
                                        <input type="text" name="lote" value="{{ $muestras->lote }}" inputmode="numeric" class="form-control form-control-solid border-secondary SPC">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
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

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Variedad <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="variedad_id" id="variedad_id" aria-label="Select example" required="">
                                            <option value="{{ $muestras->variedad_id }}">{{ $muestras->variedad }}</option>
                                            {{-- <option></option>
                                            @foreach ($variedades as $item)
                                                <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                            @endforeach --}}
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Hora Recepción</label>
                                        <input type="time" name="hora_recepcion" value="{{ $muestras->hora_recepcion }}" class="form-control form-control-solid border-secondary">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Hora Inicio</label>
                                        <input type="time" name="hora_inicio" value="{{ $muestras->hora_inicio }}" class="form-control form-control-solid border-secondary">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Velocidad  Cadena</label>
                                        <select class="form-select form-select-solid border-secondary" name="velocidad_cadena" id="velocidad_cadena" aria-label="Select example">
                                            @if ($muestras->velocidad_cadena == "")
                                                <option></option>
                                                <option value="1">1</option>
                                                <option value="2">2</option>
                                                <option value="3">3</option>
                                                @elseif ($muestras->velocidad_cadena == "1")
                                                <option value="{{ $muestras->velocidad_cadena }}">{{ $muestras->velocidad_cadena }}</option>
                                                <option value="2">2</option>
                                                <option value="3">3</option>
                                                @elseif ($muestras->velocidad_cadena == "2")
                                                <option value="{{ $muestras->velocidad_cadena }}">{{ $muestras->velocidad_cadena }}</option>
                                                <option value="1">1</option>
                                                <option value="3">3</option>
                                                @elseif ($muestras->velocidad_cadena == "3")
                                                <option value="{{ $muestras->velocidad_cadena }}">{{ $muestras->velocidad_cadena }}</option>
                                                <option value="1">1</option>
                                                <option value="2">2</option>
                                            @endif
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Tiempo (Min)<span class="text-danger">*</span></label>
                                        <input type="text" name="tiempo" value="{{ $muestras->tiempo }}" id="tiempo" class="form-control form-control-solid border-secondary"  required="">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>T° Agua</label>
                                        <input type="text" name="temp_agua" value="{{ $muestras->temp_agua }}" id="temp_agua" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>T° Pulpa Entrada</label>
                                        <input type="text" name="temp_pulpa_entrada" value="{{ $muestras->temp_pulpa_entrada }}" id="temp_pulpa_entrada" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>T° P. Salida <b>A</b></label>
                                        <input type="text" name="temp_pulpa_salida_alto" value="{{ $muestras->temp_pulpa_salida_alto }}" id="temp_pulpa_salida_alto" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>T° P. Salida <b>M</b></label>
                                        <input type="text" name="temp_pulpa_salida_medio" value="{{ $muestras->temp_pulpa_salida_medio }}" id="temp_pulpa_salida_medio" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>T° P. Salida <b>B</b></label>
                                        <input type="text" name="temp_pulpa_salida_bajo" value="{{ $muestras->temp_pulpa_salida_bajo }}" id="temp_pulpa_salida_bajo" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label><b>PPM</b></label>
                                        <input type="text" name="cloro_ppm" value="{{ $muestras->cloro_ppm }}" id="cloro_ppm" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label><b>PH</b></label>
                                        <input type="text" name="cloro_ph" value="{{ $muestras->cloro_ph }}" id="cloro_ph" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label><b>MV</b></label>
                                        <input type="text" name="cloro_mv" value="{{ $muestras->cloro_mv }}" id="cloro_mv" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Turbidez NTU</label>
                                        <input type="text" name="turbidez_ntu" value="{{ $muestras->turbidez_ntu }}" inputmode="numeric" id="turbidez_ntu" class="form-control form-control-solid border-secondary">
                                    </div>
                                </div>

                                <div class="col-12 col-md-9 col-lg-9 col-xl-9 mb-2">
                                    <div class="form-group">
                                        <label>Acción Correctiva</label>
                                        <input type="text" name="accion_correctiva" value="{{ $muestras->accion_correctiva }}" id="accion_correctiva" class="form-control form-control-solid border-secondary text-uppercase">
                                    </div>
                                </div>

                            </div>
                            <br>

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

<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>

<script src="{{ asset('js/SelectDinamic/ControlesPacking.js') }}"></script>

<script src="{{ asset('js/SelectDinamic/Inspecciones.js') }}"></script>

<script src="{{ asset('js/SelectDinamic/Generales.js') }}"></script>

<script>
    $(document).ready(function() {
        $('#velocidad_cadena').on('change', function() {

            var velocidad = $(this).val();

            if(velocidad == 1){
                $('#tiempo').val('5');
            } else if(velocidad == 2){
                $('#tiempo').val('3');
            } else if(velocidad == 3){
                $('#tiempo').val('1');
            } else if(velocidad == ""){
                $('#tiempo').val('');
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
