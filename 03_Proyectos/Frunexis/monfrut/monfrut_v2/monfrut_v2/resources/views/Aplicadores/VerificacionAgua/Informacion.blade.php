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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-5 flex-column justify-content-center my-0">INFORMACION | FECHA REVISION: {{ $verificaciones->fecha->format('d-m-Y') }} | EXPORTADORA: {{ $verificaciones->exportadora }} | ESPECIE: {{ $verificaciones->especie }} | VARIEDAD: {{ $verificaciones->variedad }} | TURNO: {{ $verificaciones->turno }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('aplicadores.verificacionAgua.index') }}" class="text-muted text-hover-primary">Volver</a>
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
               @include('Includes.Aplicadores.VerificacionAgua.HeaderInspeccion')



                <div class="card no-border shadow">
                    <div class="card-body">



                        <form action="{{ route('aplicadores.verificacionAgua.infoUpdate', $verificaciones->id) }}" class="mt-2 Registro-update" method="POST">
                            @csrf
                            @method('PUT')


                            <div class="row">
                                <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-3">
                                    <div class="form-group">
                                        <label>Fecha <span class="text-danger">*</span></label>
                                        <input type="date" name="fecha" value="{{ $verificaciones->fecha->format('Y-m-d') }}" class="form-control form-control-solid border-secondary"  required="">
                                    </div>
                                </div>

                                <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-3">
                                    <div class="form-group">
                                        <label>Exportadora <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="exportadora_id" id="exportadora_id" aria-label="Select example" required="">
                                            <option value="{{ $verificaciones->exportadora_id }}">{{ $verificaciones->exportadora }}</option>
                                            @foreach ($exportadoras as $item)
                                                @if ($item->id != $verificaciones->exportadora_id)
                                                    <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-3">
                                    <div class="form-group">
                                        <label>Especie <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="especie_id" id="especie_id" aria-label="Select example" required="">
                                            <option value="{{ $verificaciones->especie_id }}">{{ $verificaciones->especie }}</option>
                                            @foreach ($especies as $item)
                                                @if ($item->id != $verificaciones->especie_id)
                                                    <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                {{-- <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-3">
                                    <div class="form-group">
                                        <label>CSG <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="csg" id="csg"  data-control="select2" data-placeholder="Seleccione Productor" data-dropdown-parent="#registroData" data-allow-clear="true" required="">

                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-3">
                                    <div class="form-group">
                                        <label>Productor <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="productor_id" id="productor_id" data-control="select2" data-placeholder="Seleccione Productor" data-dropdown-parent="#registroData" data-allow-clear="true" required="">

                                        </select>
                                    </div>
                                </div>



                                <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-3">
                                    <div class="form-group">
                                        <label>Campo/Predio <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="campo_id" id="campo_id" aria-label="Select example" required="">

                                        </select>
                                    </div>
                                </div> --}}

                                <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-3">
                                    <div class="form-group">
                                        <label>Variedad <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="variedad_id" id="variedad_id" aria-label="Select example" required="">
                                            <option value="{{ $verificaciones->variedad_id }}">{{ $verificaciones->variedad }}</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-3">
                                    <div class="form-group">
                                        <label>Verificador <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="verificador" id="verificador" data-control="select2" data-placeholder="Seleccione Verificador" data-dropdown-parent="#registroData" data-allow-clear="true" required="">
                                            <option value="{{ $verificaciones->verificador }}">{{ $verificaciones->verificador }}</option>
                                            @foreach ($inspectores as $item)
                                                @if ($item->nombre != $verificaciones->verificador)
                                                    <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-3">
                                    <div class="form-group">
                                        <label>Turno <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="turno" required="">
                                            <option value="1" @if ($verificaciones->turno == "1") { Selected } @endif>1</option>
                                            <option value="2" @if ($verificaciones->turno == "2") { Selected } @endif>2</option>
                                            <option value="3" @if ($verificaciones->turno == "3") { Selected } @endif>3</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Estado Reporte <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="estado"  required="">
                                            <option value="{{ $verificaciones->estado }}">{{ $verificaciones->estado }}</option>
                                            @foreach ($estados as $item)
                                                @if ($item->estado != $verificaciones->estado)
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
                                        {{ $verificaciones->observaciones }}
                                    </textarea>
                                </div>
                            </div>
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




<!--Quimicos Pozos JS-->
<script src="{{ asset('js/Aplicadores/QuimicosPozos.js') }}"></script>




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
            html: "Lo sentimos la información que intentas agregar ya se encuentra <b>en sistema</b> <br> <b>Recomendamos revisar tu información</b>",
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



