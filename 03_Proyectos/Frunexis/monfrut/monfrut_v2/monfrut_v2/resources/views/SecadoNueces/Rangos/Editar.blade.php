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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">EDITAR RANGO HUMEDAD SECADO | ID: {{ $muestras->id }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('secadoNueces.data.rangos.index') }}" class="text-muted text-hover-primary">Registros</a>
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


                        <form action="{{ route('secadoNueces.data.rangos.update', $muestras->id) }}" class="mt-2 Registro-guardar" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                    <div class="form-group text-input">
                                        <label>Tipo Secador <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="tipo_secador" aria-label="Select example" required="">
                                            <option value="SILO" @if ($muestras->tipo_secador == "SILO") { Selected } @endif>SILO</option>
                                            <option value="CAJON" @if ($muestras->tipo_secador == "CAJON") { Selected } @endif>CAJON</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                    <div class="form-group text-input">
                                        <label>Tipo Medición <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="tipo_medicion" aria-label="Select example" required="">
                                            <option value="CASCARA-SEMILLA" @if ($muestras->tipo_medicion == "CASCARA-SEMILLA") { Selected } @endif>CASCARA-SEMILLA</option>
                                            <option value="SEMILLA" @if ($muestras->tipo_medicion == "SEMILLA") { Selected } @endif>SEMILLA</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                    <div class="form-group text-input">
                                        <label>Calificación <span class="text-danger">*</span></label>
                                        <input type="text" name="calificacion" value="{{ $muestras->calificacion }}" class="form-control form-control-solid border-secondary text-uppercase" placeholder="Ejemplo: REGULAR"  required="">
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                    <div class="form-group text-input">
                                        <label class="d-flex">
                                            <div>Color Calificación <span class="text-danger">*</span></div>
                                            <div><span style="display: none" id="badgeColor" class="badge badge-circle ml-3"></span></div>
                                        </label>
                                        <select class="form-select form-select-solid border-secondary" name="color" id="color" aria-label="Select example" required="" onchange="CambiarColor();">
                                            <option value="#b88b5c" @if ($muestras->color == "#b88b5c") { Selected } @endif>CAFÉ</option>
                                            <option value="#255000" @if ($muestras->color == "#255000") { Selected } @endif>VERDE OSCURO</option>
                                            <option value="#4ea903" @if ($muestras->color == "#4ea903") { Selected } @endif>VERDE CLARO</option>
                                            <option value="#f8d547" @if ($muestras->color == "#f8d547") { Selected } @endif>AMARILLO</option>
                                            <option value="#ef763d" @if ($muestras->color == "#ef763d") { Selected } @endif>NARANJO</option>
                                            <option value="#c20000" @if ($muestras->color == "#c20000") { Selected } @endif>ROJO</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                    <div class="form-group text-input">
                                        <label>Rango Mín <span class="text-danger">*</span></label>
                                        <input type="text" name="rango_min" value="{{ $muestras->rango_min }}" id="rango_min" class="form-control form-control-solid border-secondary text-uppercase SC"  required="">
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                    <div class="form-group text-input">
                                        <label>Rango Máx <span class="text-danger">*</span></label>
                                        <input type="text" name="rango_max" value="{{ $muestras->rango_max }}" id="rango_max" class="form-control form-control-solid border-secondary text-uppercase SC"  required="">
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                    <div class="form-group text-input">
                                        <label>Estado <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="estado" aria-label="Select example" required="">
                                            <option value="{{ $muestras->estado }}">{{ $muestras->estado }}</option>
                                            @foreach ($estados as $item)
                                                @if ($item->estado != $muestras->estado)
                                                    <option value="{{ $item->estado }}">{{ $item->estado }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <br>


                            <div class="separator separator-dotted border-secondary my-5"></div>
                            <div class="row">
                                <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                    <button type="submit" class="btn outline-2 mt-2" onclick="return RangosValidate(event);">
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


<!--Badge Color-->
<script>
    function CambiarColor(){

        let inputColor = document.getElementById("color").value;

        console.log(inputColor);

        if(inputColor != ""){

            document.getElementById("badgeColor").style.display     = 'block';
            document.getElementById("badgeColor").style.background  = inputColor;

        }  else {
            document.getElementById("badgeColor").style.display     = 'none';
        }

    }
</script>




<!--Validar Rangos-->
<script>
    function RangosValidate(e){

        let RangoMin = Number(document.getElementById("rango_min").value);
        let RangoMax = Number(document.getElementById("rango_max").value);

        if(RangoMax < RangoMin){
            e.preventDefault();

            Swal.fire({
                text: "Lo sentimos el rango máximo que indicas es menor al rango mínimo, favor revisa tus datos",
                icon: "error",
                buttonsStyling: false,
                confirmButtonText: "Ok, Salir!",
                customClass: {
                confirmButton: "btn  btn-danger"
                }
            });



        } else if(RangoMin > RangoMax){
            e.preventDefault();

            Swal.fire({
                text: "Lo sentimos el rango mínimo que indicas es mayor al rango máximo, favor revisa tus datos",
                icon: "error",
                buttonsStyling: false,
                confirmButtonText: "Ok, Salir!",
                customClass: {
                confirmButton: "btn  btn-danger"
                }
            });


        }  else if(RangoMin == 0 || RangoMax == 0){
            e.preventDefault();

            Swal.fire({
                text: "Lo sentimos, tus rangos deben ser mayor a 0 ejemplo:0.1",
                icon: "error",
                buttonsStyling: false,
                confirmButtonText: "Ok, Salir!",
                customClass: {
                confirmButton: "btn  btn-danger"
                }
            });


        } else{

            return true;

        }



    }
</script>




<!--Validaciones-->
@if (session('validateCalificacion') == 'ok')

<script>
    Swal.fire({
            text: "Lo sentimos ya posees esta calificacion para este tipo de secador, favor revisa tu información",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });
</script>
@endif


@if (session('sumaValidateRangos') == 'ok')

<script>
    Swal.fire({
            html: "Lo sentimos <b>los rangos de pesos indicados ya se encuentran registrados</b> favor revisa los rangos de tus otras calificacionesen este tipo de secador",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });
</script>
@endif




<script>
    function Autorizacion(){

        Swal.fire({
            html: "Lo sentimos no estas autorizado para esta operación",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });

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


<script>
    window.onload=RangosValidate();
</script>

@endsection
