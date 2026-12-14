@extends('plantillas.Plataforma')
@section('content')
@include('Spinner.Spinner')

@php
   use App\Models\Cerezas\Recepciones\CerezasRecepcionMuestra;
@endphp



<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">

            <!--begin::Toolbar container-->
            <div id="kt_app_toolbar_container" class="app-container  d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">LOTES RECEPCIONADOS | CEREZAS</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('home') }}" class="text-muted text-hover-primary">Home</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Lotes</li>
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

                <div class="card no-border shadow scroll h-700px">
                    <div class="card-body">


                    <!--Listado de lotes-->
                    <form action="{{ route('preSif.cerezas.save') }}" method="POST">
                        @csrf

                        <section>
                            <div class="row">
                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                    <div class="animate__animated animate__fadeInLeft">
                                        <img src="{{ asset('img/logo/logoSF.png') }}" width="110px"  alt="">
                                    </div>
                                </div>


                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3 d-flex justify-content-end d-flex align-items-center">
                                    <a class="btn outline-2 no-border text-white" id="Enviar" data-bs-toggle="modal" data-bs-target="#modalLotesPreSif">
                                        CREAR LOTES
                                    </a>
                                </div>
                                <!--Modal-->
                                <section>
                                    <div class="modal fade" tabindex="-1" id="modalLotesPreSif">
                                        <div class="modal-dialog modal-lg-2">
                                            <div class="modal-content no-border">
                                                <div style="height: 60px" class="modal-header no-border azul-tabla">
                                                    <h3 style="font-size: 12px" class="modal-title text-white">LISTADO DE LOTES</h3>
                                                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                                        <i class="fa-solid fa-xmark"></i>
                                                    </div>
                                                </div>

                                                <div class="modal-body">

                                                    <div class="row">
                                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                            <div class="d-flex">
                                                                <span class="svg-icon svg-icon-4 svg-icon-success">
                                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                                                    <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                                                    <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                                                    <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                                                    </svg>
                                                                </span>
                                                                <h3 class="fs-7 ml-3">Estas apunto de crear un listado de lotes con la siguiente información, si es correcto presiona aceptar</h3>
                                                            </div>
                                                        </div>
                                                        {{-- <div class="col-12 col-md-6 col-lg-6 col-xl-6 d-flex justify-content-end">
                                                            <div class="d-flex align-items-center position-relative my-1 mr-3">
                                                                <div class="form-group">
                                                                    <label>Fecha de Proceso <span class="text-danger">*</span></label>
                                                                    <input type="date" name="fecha_proceso" class="form-control form-control-sm form-control-solid w-250px ps-14 border-secondary" required=""/>
                                                                </div>
                                                            </div>
                                                            <div class="d-flex align-items-center position-relative my-1">
                                                                <div class="form-group">
                                                                    <label>Turno <span class="text-danger">*</span></label>
                                                                    <select class="form-select form-select-sm form-select-solid border-secondary" name="turno" required="">
                                                                        <option></option>
                                                                        <option value="DIA">DIA</option>
                                                                        <option value="NOCHE">NOCHE</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div> --}}
                                                    </div>
                                                    <br>

                                                    <!-- Tabla -->
                                                    <table id="myTable"class="table table-hover table-row-bordered no-wrap gy-1" style="width: 100%">
                                                        <thead style="border-bottom: 2px solid #04253a">
                                                            <tr class="fw-bold fs-6">
                                                                <th class="text-center">Exportador</th>
                                                                <th class="text-center">Lote</th>
                                                                <th class="text-center">Fecha Recepción</th>
                                                                <th class="text-center">Totes</th>
                                                                <th class="text-center">Productor</th>
                                                                <th class="text-center">CSG</th>
                                                                <th class="text-center">ID</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="text-center">

                                                        </tbody>
                                                    </table>

                                                </div>

                                                <div class="modal-footer">
                                                    <button style="border: 1px solid #04253a; color:#04253a" type="button" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
                                                    <button  type="submit" class="btn outline-2">
                                                        <span class="indicator-label">
                                                            Aceptar
                                                        </span>
                                                        {{-- <span class="indicator-progress">
                                                            Espere por favor... <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                                        </span> --}}
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            </div>


                            <!--Buscador tabla-->
                            <div class="row mt-3">
                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 d-flex justify-content-start">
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
                            </div>
                            <br>



                            <div class="table-responsive">
                                <table id="PreSif" class="table table-row-bordered table-hover nowrap compact  gy-1  mb-5" style="width: 100%">
                                    <thead class="azul-tabla text-white">
                                        <tr style="border-bottom: 2px solid #1e1e2d" class="fw-bold fs-7 text-center">
                                            <th style="width: 1%" class="border"></th>
                                            <th style="width: 1%" class="border px-5"></th>
                                            <th class="text-center border">Exportador</th>
                                            <th class="text-center border">Lote</th>
                                            <th class="text-center border">Bins</th>
                                            <th class="text-center border">
                                                <div>Totes</div>
                                                <div>Recepción</div>
                                            </th>
                                            <th class="text-center border">Variedad</th>
                                            <th class="text-center border">Clasif.</th>
                                            <th class="text-center border">Fecha Recepción</th>
                                            <th class="text-center border">Productor</th>
                                            <th class="text-center border">Predio/Campo</th>
                                            <th class="text-center border">CSG</th>
                                        </tr>
                                    </thead>
                                    <tbody class="fs-7 text-center gy-2">
                                        @foreach ($recepciones as $item)

                                        @php
                                            //Clasificacion
                                            if(CerezasRecepcionMuestra::whereBetween('fecha_recepcion', [$fromDate, $toDate])->where('recepcion_id', $item->id)->where('numero', 1)->first()){
                                                    $recepcionMuestra = CerezasRecepcionMuestra::whereBetween('fecha_recepcion', [$fromDate, $toDate])->where('recepcion_id', $item->id)->where('numero', 1)->first();
                                                    $clasificacion    = $recepcionMuestra->nota_segregacion;
                                                } else {
                                                    $clasificacion    = null;
                                                }
                                        @endphp

                                        <tr>
                                            <td><span style="display: none">{{ $item->lote }}</span></td>

                                            <!--Checkbox-->
                                            <td>
                                                <input class="check-box" id="checkLotes" type="checkbox"  value="{{ $item->id }}" name="pre_sif[]">
                                            </td>

                                            <td>{{ $item->Exportadora->nombre }}</td>
                                            <td class="fs-6"><b>{{ $item->lote }}</b></td>
                                            <td>{{ number_format($item->bins) }}</td>
                                            <td>{{ number_format($item->totes) }}</td>

                                            <td>{{ $item->Variedad->nombre }}</td>
                                            <td> @if($clasificacion != null) <b>{{ $clasificacion }}</b> @else <b>Sin Info.</b> @endif </td>
                                            <td>{{ $item->fecha_recepcion->format('d-m-Y') }}</td>
                                            <td>{{ $item->Productor->razon_social }}</td>
                                            <td>{{ $item->campo }}</td>
                                            <td>{{ $item->csg }}</td>
                                        </tr>

                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </section>

                    </form>

                    </div>

                </div>
        </div>



    </div>
</div>








@endsection

@section('js')
<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>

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

<script>
    const checkboxes = document.querySelectorAll('.check-box');
    const tableBody = document.querySelector('#myTable tbody');

    checkboxes.forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {

            const id = this.value;

            const exportador       = this.parentElement.nextElementSibling.textContent;
            const loteExportadora  = this.parentElement.nextElementSibling.nextElementSibling.textContent;
            const fechaRecepcion   = this.parentElement.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.textContent;
            const Totes            = this.parentElement.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.textContent;
            const Productor        = this.parentElement.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.textContent;
            const Csg              = this.parentElement.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.textContent;


            // const loteExportadora  = this.parentElement.nextElementSibling.nextElementSibling.textContent;
            // const fechaRecepcion   = this.parentElement.nextElementSibling.nextElementSibling.nextElementSibling.textContent;
            // const Bins             = this.parentElement.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.textContent;
            // const Totes            = this.parentElement.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.textContent;
            // const Exportador       = this.parentElement.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.textContent;
            // const Productor        = this.parentElement.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.textContent;
            // const Csg              = this.parentElement.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.nextElementSibling.textContent;

            if (this.checked) {

                const row = tableBody.insertRow(-1);
                const cell1 = row.insertCell(0);
                const cell2 = row.insertCell(1);
                const cell3 = row.insertCell(2);
                const cell4 = row.insertCell(3);
                const cell5 = row.insertCell(4);
                const cell6 = row.insertCell(5);
                const cell7 = row.insertCell(6);
                const cell8 = row.insertCell(7);
                const cell9 = row.insertCell(8);

                cell1.innerHTML = exportador;
                cell2.innerHTML = loteExportadora;
                cell3.innerHTML = fechaRecepcion;
                cell4.innerHTML = Totes;
                cell5.innerHTML = Productor;
                cell6.innerHTML = Csg;
                cell7.innerHTML = id;

            } else {

                const rows = tableBody.getElementsByTagName('tr');

                for (let i = 0; i < rows.length; i++) {

                    const rowEmail = rows[i].cells[8].innerHTML;

                    if (rowEmail === id) {
                        tableBody.deleteRow(i);
                        break;
                    }

                }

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


<!--Validacion email-->
@if (session('Validacion') == 'ok')

<script>
   Swal.fire({
                text: "Lo sentimos para crear un PRE SIF debes seleccionar a lo menos 1 registro",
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
