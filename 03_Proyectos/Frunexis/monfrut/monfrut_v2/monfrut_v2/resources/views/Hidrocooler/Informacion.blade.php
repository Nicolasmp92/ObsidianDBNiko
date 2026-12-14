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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">INSPECCION DE HIDROCOOLER | FECHA REVISION: {{ $hidrocooler->fecha_revision->format('d-m-Y') }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('v2.Hidrocooler.index') }}" class="text-muted text-hover-primary">Volver</a>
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


                <!--Header-->
                @include('Hidrocooler.Header')


                <div class="card no-border shadow">
                    <div class="card-body">


                        <form action="{{ route('v2.Hidrocooler.InfoUpdate', $hidrocooler->id) }}" class="mt-2 Registro-update" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Fecha <span class="text-danger">*</span></label>
                                        <input type="date" name="fecha" value="{{ $hidrocooler->fecha->format('Y-m-d') }}" class="form-control form-control-solid border-secondary"  required="">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Responsable <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="responsable" id="responsable" aria-label="Select example" required="">
                                            <option value="{{ $hidrocooler->responsable }}">{{ $hidrocooler->responsable }}</option>
                                            @foreach ($inspectores as $item)
                                                @if ($item->nombre != $hidrocooler->responsable)
                                                    <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Fecha Revisión<span class="text-danger">*</span></label>
                                        <input type="date" name="fecha_revision" value="{{ $hidrocooler->fecha_revision->format('Y-m-d') }}" class="form-control form-control-solid border-secondary"  required="">
                                    </div>
                                </div>
                            </div>

                            <!--CLORO-->
                            <div class="row">
                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                    <div class="form-group">
                                        <label>Cloro - P. Comercial</label>
                                        <input type="text" name="producto_cloro" value="{{ $hidrocooler->producto_cloro }}" value="Hipoclorito de calcio 65%" class="form-control form-control-solid border-secondary text-uppercase">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Dosis Inicial</label>
                                        <input type="text" name="producto_cloro_gasto" value="{{ $hidrocooler->producto_cloro_gasto }}" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                    </div>
                                </div>
                            </div>

                            <!--ACIDO-->
                            <div class="row">
                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                    <div class="form-group">
                                        <label>Ácido - P. Comercial</label>
                                        <input type="text" name="producto_acido" value="{{ $hidrocooler->producto_acido }}" value="Ácido Fosfórico" class="form-control form-control-solid border-secondary text-uppercase">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Dosis Inicial</label>
                                        <input type="text" name="producto_acido_gasto" value="{{ $hidrocooler->producto_acido_gasto }}" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                    </div>
                                </div>
                            </div>

                             <!--FUNGICIDA-->
                             <div class="row">
                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                    <div class="form-group">
                                        <label>Fungicida - P. Comercial</label>
                                        <input type="text" name="producto_fungicida" value="{{ $hidrocooler->producto_fungicida }}" class="form-control form-control-solid border-secondary text-uppercase">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Dosis Inicial</label>
                                        <input type="text" name="producto_fungicida_gasto" value="{{ $hidrocooler->producto_fungicida_gasto }}" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                    </div>
                                </div>
                            </div>


                            <div class="row">
                                <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                    <div class="form-group">
                                        <label>Observaciones</label>
                                        <input type="text" name="observaciones" value="{{ $hidrocooler->observaciones }}" class="form-control form-control-solid border-secondary text-uppercase">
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
            html: "Lo sentimos! los datos ingresados ya se encuentran registrados <br> Favor revisa tu información",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });
</script>
@endif




<!--Delete Toast-->
@if (session('Delete-toats') == 'ok')

<script>
    toastr.error('Registro eliminado exitosamente!', 'Atención!', { "closeButton": true });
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
    title: 'Esta a seguro de eliminar este registro?',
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
