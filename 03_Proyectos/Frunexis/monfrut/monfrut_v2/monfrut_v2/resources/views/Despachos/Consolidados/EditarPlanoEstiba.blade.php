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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">DESPACHO | {{ $despachos->Recibidor->nombre }} | {{ $despachos->pais_destino }} | {{ $despachos->planta }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('despachos.planoEstiba', $despachos->id) }}" class="text-muted text-hover-primary">Plano Estiba</a>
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

                        <form action="{{ route('despachos.planoEstiba.update', $planos->id) }}" class="Registro-update" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>N° Pallet <span class="text-danger">*</span></label>
                                        <input type="text" name="numero_pallet" value="{{ $planos->numero_pallet }}" inputmode="numeric" class="form-control form-control-sm form-control-solid border-secondary SPC" required="">
                                    </div>
                                </div>

                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>N° Termógrafo</label>
                                        <input type="text" name="termografo" value="{{ $planos->termografo }}" class="form-control form-control-sm form-control-solid border-secondary text-uppercase">
                                    </div>
                                </div>

                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Cajas <span class="text-danger">*</span></label>
                                        <input type="text" name="cajas" value="{{ $planos->cajas }}" inputmode="numeric" class="form-control form-control-sm form-control-solid border-secondary SPC" required="">
                                    </div>
                                </div>

                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>T° 1 <span class="text-danger">*</span></label>
                                        <input type="text" name="temperatura_1" value="{{ $planos->temperatura_1 }}" class="form-control form-control-sm form-control-solid border-secondary SC" required="">
                                    </div>
                                </div>

                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>T° 2 <span class="text-danger">*</span></label>
                                        <input type="text" name="temperatura_2" value="{{ $planos->temperatura_2 }}" class="form-control form-control-sm form-control-solid border-secondary SC" required="">
                                    </div>
                                </div>

                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Orientación</label>
                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="orientacion" id="orientacion">
                                            @if ($planos->orientacion == "")
                                                <option></option>
                                                <option value="IZQUIERDO">IZQUIERDO</option>
                                                <option value="DERECHO">DERECHO</option>
                                                @elseif ($planos->orientacion == "IZQUIERDO")
                                                <option value="{{ $planos->orientacion }}">{{ $planos->orientacion }}</option>
                                                <option value="DERECHO">DERECHO</option>
                                                @elseif ($planos->orientacion == "DERECHO")
                                                <option value="{{ $planos->orientacion }}">{{ $planos->orientacion }}</option>
                                                <option value="IZQUIERDO">IZQUIERDO</option>
                                            @endif

                                        </select>
                                    </div>
                                </div>

                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>N° de Orden</label>
                                        <input type="text" name="numero_orden" value="{{ $planos->numero_orden }}" inputmode="numeric" class="form-control form-control-sm form-control-solid border-secondary SPC">
                                    </div>
                                </div>
                            </div>
                            <br>

                            <div class="separator separator-dotted border-secondary my-1"></div>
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





@endsection
