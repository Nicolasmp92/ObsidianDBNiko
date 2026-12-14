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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-5 flex-column justify-content-center my-0">INFORMACION | FECHA INICIO: {{ $controles->fecha_inicio->format('d-m-Y') }} | CSG: {{ $controles->csg }} | PROD: {{ $controles->productor }} | LOTE V.: {{ $controles->lote_verde }} | {{ $controles->exportadora }} | COD: {{ $controles->codigo }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('secadoNueces.controlHumedad.index') }}" class="text-muted text-hover-primary">Registros</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Control Humedad</li>
                    </ul>
                </div>
            </div>
            <!--end::Toolbar container-->
        </div>


        <!--end::Toolbar-->
        <!--begin::Content-->
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container">

                <!--HEADER-->
                @include('Includes.SecadoNueces.ControlHumedad.Header')

                <div class="card no-border shadow">
                    <div class="card-body">

                        <form action="{{ route('secadoNueces.controlHumedad.infoUpdate', $controles->id) }}" class="mt-2 Registro-update" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Exportadora <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="exportadora_id" id="exportadora_id" aria-label="Select example" required="">
                                            <option value="{{ $controles->exportadora_id }}">{{ $controles->exportadora }}</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Especie <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="especie_id" id="especie_id" aria-label="Select example" required="">
                                            <option value="{{ $controles->especie_id }}">{{ $controles->especie }}</option>
                                        </select>
                                    </div>
                                </div>


                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>CSG <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="csg" id="csg" data-control="select2" data-placeholder="Seleccione CSG"  data-allow-clear="true" required="">
                                            <option value="{{ $controles->campo_id }}">{{ $controles->csg }}</option>
                                            @foreach ($csgList as $item)
                                                @if ($item->id != $controles->campo_id)
                                                    <option value="{{ $item->id }}">{{ $item->csg }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Productor <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="productor_id" id="productor_id" data-control="select2" data-placeholder="Seleccione Productor"  data-allow-clear="true" required="">
                                            <option value="{{ $controles->productor_id }}">{{ $controles->productor }}</option>
                                        </select>
                                    </div>
                                </div>


                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Campo/Predio <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="campo_id" id="campo_id" aria-label="Select example" required="">
                                            <option value="{{ $controles->campo_id }}">{{ $controles->campo }}</option>
                                        </select>
                                    </div>
                                </div>


                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Variedad <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="variedad_id" id="variedad_id" aria-label="Select example" required="">
                                            <option value="{{ $controles->variedad_id }}">{{ $controles->variedad }}</option>
                                            @foreach ($variedades as $item)
                                                @if ($item->id != $controles->variedad_id)
                                                    <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>


                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Fecha Inicio <span class="text-danger">*</span></label>
                                        <input type="date" name="fecha_inicio" id="fecha_inicio" value="{{ $controles->fecha_inicio->format('Y-m-d') }}" class="form-control form-control-solid border-secondary"  required="">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Hora Inicio <span class="text-danger">*</span></label>
                                        <input type="time" name="hora_inicio" value="{{ $controles->hora_inicio }}" class="form-control form-control-solid border border-secondary" required="">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Fecha Termino </label>
                                        <input type="date" name="fecha_termino" id="fecha_termino" @if($controles->fecha_termino != "") value="{{ $controles->fecha_termino->format('Y-m-d') }}" @endif class="form-control form-control-solid border-secondary">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Hora Término</label>
                                        <input type="time" name="hora_termino" id="hora_termino" value="{{ $controles->hora_termino }}" class="form-control form-control-solid border border-secondary">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Secador <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="secador_id"  required="">
                                            <option value="{{ $controles->secador_id }}">{{ $controles->secador }}</option>
                                            @foreach ($secadores as $item)
                                                @if ($item->id != $controles->secador_id)
                                                    <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Cuartel </label>
                                        <input type="text" name="cuartel" value="{{ $controles->cuartel }}" class="form-control form-control-solid border-secondary text-uppercase">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Lote Verde</label>
                                        <input type="text" name="lote_verde" value="{{ $controles->lote_verde }}" class="form-control form-control-solid border-secondary text-uppercase">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Lote Seco</label>
                                        <input type="text" name="lote_seco" value="{{ $controles->lote_seco }}" class="form-control form-control-solid border-secondary text-uppercase">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Inspector <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="inspector"  required="">
                                            <option value="{{ $controles->inspector }}">{{ $controles->inspector }}</option>
                                            @foreach ($inspectores as $item)
                                                @if ($item->nombre != $controles->inspector)
                                                    <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Estado <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="estado" id="estado"  required="">
                                            <option value="{{ $controles->estado }}">{{ $controles->estado }}</option>
                                            @foreach ($estados as $item)
                                                @if ($item->estado != $controles->estado)
                                                    <option value="{{ $item->estado }}">{{ $item->estado }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Planta </label>
                                        <select class="form-select form-select-solid border-secondary" name="planta" required="">
                                            <option value="{{ $controles->planta }}">{{ $controles->planta }}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <br>

                            <br>
                            <div class="separator separator-dotted border-secondary my-5"></div>
                            <div class="row">
                                <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                    <button type="submit" class="btn outline-2 mt-2" onclick="return VerificarFechaTermino(event);">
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

<!--Select Dinamic Procesos-->
<script src="{{ asset('js/SelectDinamic/Inspecciones.js') }}"></script>


<!--Verificar fecha termino-->
<script>
    function VerificarFechaTermino(e){

        let fechaTermino     = document.getElementById("fecha_termino").value;
        let horaTermino      = document.getElementById("hora_termino").value;
        let fechaInicio      = document.getElementById("fecha_inicio").value;
        let estado           = document.getElementById("estado").value;

        if(estado == 'Inactivo'){

            if(fechaTermino == "" || horaTermino == ""){

                e.preventDefault();
                Swal.fire({
                    html: "Lo sentimos, para cambiar tu estado a <b>Inactivo</b> debes indicar una fecha y hora de termino para tu secador",
                    icon: "error",
                    buttonsStyling: false,
                    confirmButtonText: "Ok, Salir!",
                    customClass: {
                    confirmButton: "btn  btn-danger"
                    }
                });

            }

        }

        if(fechaTermino != "" && fechaTermino < fechaInicio){

            e.preventDefault();
            Swal.fire({
                html: "Lo sentimos, tu <b>fecha de término</b> no puede ser menor a tu fecha de inicio",
                icon: "error",
                buttonsStyling: false,
                confirmButtonText: "Ok, Salir!",
                customClass: {
                confirmButton: "btn  btn-danger"
                }
            });

        }

    }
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
