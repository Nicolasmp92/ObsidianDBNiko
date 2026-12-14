@extends('plantillas.Plataforma')
@section('content')
@include('Spinner.Spinner')

@php
    use App\Models\Cerezas\PreSifDetalle;
@endphp



<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">

            <!--begin::Toolbar container-->
            <div id="kt_app_toolbar_container" class="app-container  d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">LISTA DE LOTES CREADOS</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('preSif.cerezas.index') }}" class="text-muted text-hover-primary">Lotes</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Lotes Creados</li>
                    </ul>
                </div>


            </div>
            <!--end::Toolbar container-->
        </div>
        <!--end::Toolbar-->
        <!--begin::Content-->

        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container">

                @include('Includes.PreSif.Cerezas.Header')

                <div class="card no-border shadow">
                    <div class="card-body">

                        <div class="row">
                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                <div class="d-flex align-items-center position-relative my-1">
                                    <span class="svg-icon svg-icon-1 position-absolute ms-6">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1" transform="rotate(45 17.0365 15.1223)" fill="currentColor" />
                                            <path d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z" fill="currentColor" />
                                        </svg>
                                    </span>
                                    <input type="text" id="myInput" class="form-control form-control-solid w-250px ps-14 border-secondary" placeholder="Buscar" />
                                </div>
                            </div>
                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3 d-flex justify-content-end">
                                <div class="animate__animated animate__fadeInLeft">
                                    <img src="{{ asset('img/logo/logoSF.png') }}" width="110px"  alt="">
                                </div>
                            </div>
                        </div>


                        <!--Tabla-->
                       <div class="table-responsive">
                        <table  id="Consolidados" class="table table-row-bordered text-center table-hover border  nowrap compact  gy-1">
                            <thead  class="text-input text-white azul-tabla">
                                <tr>
                                    <th class="text-center border"></th>
                                    <th style="width: 5%" class="text-center border"></th>
                                    <th style="width: 5%" class="text-center border">Excel</th>
                                    <th style="width: 5%" class="text-center border">PDF</th>
                                    <th class="text-center border">ID</th>
                                    <th class="text-center border">Fecha Proceso</th>
                                    <th class="text-center border">Turno</th>
                                    <th style="width: 5%" class="text-center border"></th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach ($preSif as $item)

                                <tr>
                                    <td><span style="display: none">{{ $item->fecha_proceso->format('Y-m-d') }}</span></td>

                                    <!--Editar-->
                                    <td>
                                        <a href="{{ route('preSif.cerezas.detalle', $item->id) }}" class="btn btn-icon btn-light-linkedin btn-sm">
                                            <i class="fa-solid fa-pencil"></i>
                                        </a>
                                    </td>

                                    <!--Excel-->
                                    <td>
                                        <a href="{{ route('preSif.cerezas.exportExcel', $item->id) }}">
                                            <img src="{{ asset('img/svg/excel.png') }}" class="ml-3" width="25px" alt="">
                                        </a>
                                    </td>

                                    <!--PDF-->
                                    <td>
                                        <a href="{{ route('preSif.cerezas.exportPDF', $item->id) }}" target="_blank">
                                            <img src="{{ asset('img/svg/pdf.png') }}" class="ml-3" width="20px" alt="">
                                        </a>
                                    </td>


                                    <td>{{ $item->id }}</td>
                                    <td class="fs-6"><b>{{ $item->fecha_proceso->format('d-m-Y') }}</b></td>
                                    <td>
                                        @if ($item->turno != "")
                                            <span>{{ $item->turno }}</span>
                                            @else
                                            <span>Sin Info.</span>
                                        @endif
                                    </td>


                                    <td>
                                        <!--Eliminar-->
                                        <form  method="POST" class="Registro-delete" action="{{ route('preSif.cerezas.registros.delete', $item->id) }}">
                                            @csrf
                                            @method('delete')
                                            <button class="btn btn-icon btn-light-youtube  btn-sm">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                   </div>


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



<!--Indicador de carga-->
<script>
    // Element to indecate
        var button = document.querySelector("#kt_button_1");

        // Handle button click event
        button.addEventListener("click", function() {
            // Activate indicator
            button.setAttribute("data-kt-indicator", "on");

            // Disable indicator after 3 seconds
            setTimeout(function() {
                button.removeAttribute("data-kt-indicator");
            }, 7000);
        });
</script>




<!--Enviar email-->
<script>
    $('.Email-enviar').submit(function(g){
         g.preventDefault();

       this.submit();

       });
</script>
@if (session('Enviar-email') == 'ok')

<script>
    toastr.success('Email enviado exitosamente!', 'Bien Hecho!', { "closeButton": true });
</script>
@endif




<!--Update-->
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
