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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-5 flex-column justify-content-center my-0">INFORMACION | FECHA REVISION: {{ $camaras->fecha->format('d-m-Y') }} | CAMARA: {{ $camaras->camara }} | HORA INICIO: {{ $camaras->hora_inicio }} | ESTADO: {{ Str::upper($camaras->estado) }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('sadema.camaraMantencion.index') }}" class="text-muted text-hover-primary">Volver</a>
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
                @include('Includes.Sadema.CamaraMantencion.HeaderInspeccion')

                <div class="card no-border shadow">
                    <div class="card-body">



                        <form action="{{ route('sadema.camaraMantencion.infoUpdate', $camaras->id) }}" class="mt-2 Registro-update" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                    <div class="form-group">
                                        <label>Fecha <span class="text-danger">*</span></label>
                                        <input type="date" name="fecha" value="{{ $camaras->fecha->format('Y-m-d') }}" class="form-control form-control-solid border-secondary"  required="">
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                    <div class="form-group">
                                        <label>Hora Inicio <span class="text-danger">*</span></label>
                                        <input type="time" name="hora_inicio" value="{{ $camaras->hora_inicio }}" id="hora_inicio" class="form-control form-control-solid border-secondary" required="">
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                    <div class="form-group">
                                        <label>Cámara <span class="text-danger">*</span> </label>
                                        <input type="text" name="camara" value="{{ $camaras->camara }}" id="camara" class="form-control form-control-solid border-secondary text-uppercase" placeholder="Indique un N° o Nombre" required="">
                                    </div>
                                </div>


                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                    <div class="form-group">
                                        <label>Operador Inicio <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="operador_inicio" id="operador_inicio" data-control="select2" data-placeholder="Seleccione Operador"  data-allow-clear="true" required="">
                                            <option value="{{ $camaras->operador_inicio }}">{{ $camaras->operador_inicio }}</option>
                                            @foreach ($inspectores as $item)
                                                @if ($item->nombre != $camaras->operador_inicio)
                                                    <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>


                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                    <div class="form-group">
                                        <label>Operador Término <small class="ml-2 text-muted">No Obligatorio</small></label>
                                        <select class="form-select form-select-solid border-secondary" name="operador_termino" id="operador_termino" data-control="select2" data-placeholder="Seleccione Operador"  data-allow-clear="true">
                                            <option value="{{ $camaras->operador_termino }}">{{ $camaras->operador_termino }}</option>
                                            @foreach ($inspectores as $item)
                                                @if ($item->nombre != $camaras->operador_termino)
                                                    <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                    <div class="form-group">
                                        <label>Estado Reporte <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="estado" id="estado"  required="">
                                            <option value="{{ $camaras->estado }}">{{ $camaras->estado }}</option>
                                            @foreach ($estados as $item)
                                                @if ($item->estado != $camaras->estado)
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
                                        {{ $camaras->observaciones }}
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
            html: "Lo sentimos la <b>Fecha y Cámara</b> que indicas ya se encuentra registrada en un informe <br> <b>Recomendamos revisar tu información</b>",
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



