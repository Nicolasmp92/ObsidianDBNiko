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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-5 flex-column justify-content-center my-0">INFORMACION | FECHA REVISION: {{ $preFrios->fecha->format('d-m-Y') }} | N° PRE FRIO: {{ $preFrios->numero_prefrio }} | ESPECIE: {{ $preFrios->especie }} | HORA INICIO: {{ $preFrios->hora_inicio }} | ESTADO: {{ Str::upper($preFrios->estado) }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('sadema.preFrios.index') }}" class="text-muted text-hover-primary">Volver</a>
                        </li>

                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Inspección</li>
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
                 @include('Includes.Sadema.PreFrios.HeaderInspeccion')

                <div class="card no-border shadow">
                    <div class="card-body">



                        <form action="{{ route('sadema.preFrios.infoUpdate', $preFrios->id) }}" class="mt-2 Registro-update" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Fecha <span class="text-danger">*</span></label>
                                        <input type="date" name="fecha" value="{{ $preFrios->fecha->format('Y-m-d') }}" class="form-control form-control-solid border-secondary"  required="">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Especie <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="especie_id" id="especie_id" aria-label="Select example" required="">
                                            <option value="{{ $preFrios->especie_id }}">{{ $preFrios->especie }}</option>
                                            @foreach ($especies as $item)
                                                @if ($item->id != $preFrios->especie_id)
                                                    <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Tipo Embalaje <span class="text-danger">*</span></label>
                                        <input type="text" name="tipo_embalaje" value="{{ $preFrios->tipo_embalaje }}" class="form-control form-control-solid border-secondary text-uppercase" placeholder="Ej. PLASTICO-CARTON-MADERA"  required="">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Tipo Ingreso <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="tipo_ingreso" id="tipo_ingreso" aria-label="Select example" required="">
                                            <option value="PALLET" @if ($preFrios->tipo_ingreso == "PALLET") { Selected } @endif>PALLET</option>
                                            <option value="BINS" @if ($preFrios->tipo_ingreso == "BINS") { Selected } @endif>BINS</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Cantidad Pallet </label>
                                        <input type="text" inputmode="numeric" name="cant_pallets" value="{{ $preFrios->cant_pallets }}" id="cant_pallets" class="form-control form-control-solid border-secondary SPC">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Cantidad Bins </label>
                                        <input type="text" inputmode="numeric" name="cant_bins" value="{{ $preFrios->cant_bins }}" id="cant_bins" class="form-control form-control-solid border-secondary SPC">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Hora Inicio <span class="text-danger">*</span></label>
                                        <input type="time" name="hora_inicio" id="hora_inicio" value="{{ $preFrios->hora_inicio }}" class="form-control form-control-solid border-secondary" required="">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Hora Inversión 1</label>
                                        <input type="time" name="hora_inversion_1" value="{{ $preFrios->hora_inversion_1 }}" id="hora_inversion_1" class="form-control form-control-solid border-secondary">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Hora Reanudación 1</label>
                                        <input type="time" name="hora_reanudacion_1" value="{{ $preFrios->hora_reanudacion_1 }}" id="hora_reanudacion_1" class="form-control form-control-solid border-secondary">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Hora Término</label>
                                        <input type="time" name="hora_termino" value="{{ $preFrios->hora_termino }}" id="hora_termino" class="form-control form-control-solid border-secondary">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Fecha Termino </label>
                                        <input type="date" name="fecha_termino" id="fecha_termino" @if($preFrios->fecha_termino != "") value="{{ $preFrios->fecha_termino->format('Y-m-d') }}" @endif class="form-control form-control-solid border-secondary">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>N° Pre Frío <span class="text-danger">*</span></label>
                                        <input type="text" name="numero_prefrio" value="{{ $preFrios->numero_prefrio }}" id="numero_prefrio" class="form-control form-control-solid border-secondary text-uppercase" required="">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Hora Inversión 2</label>
                                        <input type="time" name="hora_inversion_2" value="{{ $preFrios->hora_inversion_2 }}" id="hora_inversion_2" class="form-control form-control-solid border-secondary">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Hora Reanudación 2</label>
                                        <input type="time" name="hora_reanudacion_2" value="{{ $preFrios->hora_reanudacion_2 }}" id="hora_reanudacion_2" class="form-control form-control-solid border-secondary">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Operador Inicio <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="operador_inicio" id="operador_inicio" data-control="select2" data-placeholder="Seleccione Operador"  data-allow-clear="true" required="">
                                            <option value="{{ $preFrios->operador_inicio }}">{{ $preFrios->operador_inicio }}</option>
                                            @foreach ($inspectores as $item)
                                                @if ($item->nombre != $preFrios->operador_inicio)
                                                    <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Operador Término <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="operador_termino" id="operador_termino" data-control="select2" data-placeholder="Seleccione Operador" data-allow-clear="true">
                                            <option value="{{ $preFrios->operador_termino }}">{{ $preFrios->operador_termino }}</option>
                                            @foreach ($inspectores as $item)
                                                @if ($item->nombre != $preFrios->operador_termino)
                                                    <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Estado Pre Frío <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="estado" id="estado"  required="">
                                            <option value="{{ $preFrios->estado }}">{{ $preFrios->estado }}</option>
                                            @foreach ($estados as $item)
                                                @if ($item->estado != $preFrios->estado)
                                                    <option value="{{ $item->estado }}">{{ $item->estado }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <br>

                            <div class="row">
                                <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                                    <label>Observaciones</label>
                                    <textarea id="editor" name="observaciones" cols="30" rows="3">
                                        {{ $preFrios->observaciones }}
                                    </textarea>
                                </div>
                            </div>
                            <br>

                            <br>
                            <div class="separator separator-dotted border-secondary my-5"></div>
                            <div class="row">
                                <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                    <button type="submit" class="btn outline-2 mt-2" id="ValidarInformacion">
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



<!--Editor Texto-->
<script>
    ClassicEditor
    .create( document.querySelector( '#editor' ), {

    } )
    .catch( error => {
        console.log( error );
    } );

</script>



<!--VALIDAR CIERRE-->
<script>
    $(document).ready(function() {
        $('#ValidarInformacion').on('click', function() {


            var fechaTermino     = $("#fecha_termino").val();
            var horaTermino      = $("#hora_termino").val();
            var estado           = $("#estado").val();

            if(horaTermino != "" && fechaTermino == ""){

                Swal.fire({
                    html: "Lo sentimos si tienes una <b>hora de termino</b> debes poner una <b>fecha de termino</b>, <br> favor revisa tu información",
                    icon: "error",
                    buttonsStyling: false,
                    confirmButtonText: "Ok, Salir!",
                    customClass: {
                    confirmButton: "btn  btn-danger"
                    }
                });

                return false;

            } else if(fechaTermino != "" && horaTermino == ""){

                Swal.fire({
                    html: "Lo sentimos si tienes una <b>fecha de termino</b> debes poner una <b>hora de termino</b>, <br> favor revisa tu información",
                    icon: "error",
                    buttonsStyling: false,
                    confirmButtonText: "Ok, Salir!",
                    customClass: {
                    confirmButton: "btn  btn-danger"
                    }
                });

                return false;

            } else if(estado == 'Inactivo'){

                if(fechaTermino == "" || horaTermino == ""){

                    Swal.fire({
                        html: "Lo sentimos para cambiar tu estado a <b>Inactivo</b> debes poner una <b>hora de término y fecha de término</b>, <br> favor revisa tu información",
                        icon: "error",
                        buttonsStyling: false,
                        confirmButtonText: "Ok, Salir!",
                        customClass: {
                        confirmButton: "btn  btn-danger"
                        }
                    });

                    return false;

                }


            } else {
                return true;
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
            html: "Lo sentimos el pre frío que intentas agregar ya se encuentra como <br> <b>ACTIVO</b> <br> <b>Recomendamos revisar tu N° de Pre Frío o cambiar su estado a Inactivo si ya no esta en uso</b>",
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



