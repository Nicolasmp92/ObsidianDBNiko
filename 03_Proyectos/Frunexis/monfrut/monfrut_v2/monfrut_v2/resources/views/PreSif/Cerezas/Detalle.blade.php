@extends('plantillas.Plataforma')
@section('content')
@include('Spinner.Spinner')


@php
    use App\Models\Cerezas\PreSif;
    use App\Models\Cerezas\PreSifDetalle;
    use App\Models\Cerezas\Recepciones\CerezasRecepcion;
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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">DETALLE DE LOTES DE CEREZAS</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('preSif.cerezas.registros') }}" class="text-muted text-hover-primary">Lotes</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Detalle</li>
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

                        <div class="row">
                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                <div class="d-flex">
                                    <span class="svg-icon svg-icon-4 svg-icon-success">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                    <h5 class="fs-7 ml-3">INFORMACION LOTES</h5>
                                </div>
                                <div class="separator separator-dotted border-secondary my-1"></div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3 d-flex justify-content-end">
                                <button class="btn btn-outline  btn-outline-success btn-active-light-primary btn-sm ml-2" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end" data-kt-menu-overflow="true">
                                    Acciones
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect opacity="0.5" x="11" y="18" width="13" height="2" rx="1" transform="rotate(-90 11 18)" fill="currentColor"/>
                                        <path d="M11.4343 15.4343L7.25 11.25C6.83579 10.8358 6.16421 10.8358 5.75 11.25C5.33579 11.6642 5.33579 12.3358 5.75 12.75L11.2929 18.2929C11.6834 18.6834 12.3166 18.6834 12.7071 18.2929L18.25 12.75C18.6642 12.3358 18.6642 11.6642 18.25 11.25C17.8358 10.8358 17.1642 10.8358 16.75 11.25L12.5657 15.4343C12.2533 15.7467 11.7467 15.7467 11.4343 15.4343Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </button>
                                <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg-light-primary fw-semibold w-200px" data-kt-menu="true">
                                    <div class="menu-item px-3 mt-3">
                                        <a href="{{ route('preSif.cerezas.exportExcel', $preSif->id) }}" class="menu-link px-3">
                                            Descargar  <img src="{{ asset('img/svg/excel.png') }}" class="ml-3" width="18px" alt="">
                                        </a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="{{ route('preSif.cerezas.exportPDF', $preSif->id) }}" target="_blank" class="menu-link px-3">
                                            Descargar  <img src="{{ asset('img/svg/pdf.png') }}" class="ml-3" width="15px" alt="">
                                        </a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a class="menu-link px-3" data-bs-toggle="modal" data-bs-target="#modalLotes">
                                            Agregar Lotes <i class="fa-solid fa-plus ml-2 text-primary"></i>
                                        </a>
                                    </div>
                                    <br>
                                </div>
                            </div>
                        </div>




                        <form action="{{ route('preSif.cerezas.detalle.update', $preSif->id) }}" class="Registro-update" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end mb-3">
                                    <div class="d-flex align-items-center position-relative my-1">
                                        <div class="form-group">
                                            <label>Fecha de Proceso</label>
                                            <input type="text" name="fecha_proceso" value="{{ $preSif->fecha_proceso->format('d-m-Y') }}" class="form-control form-control-sm form-control-solid w-250px ps-14 border-secondary datepicker" required=""/>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center position-relative my-1 ml-3">
                                        <div class="form-group">
                                            <label>Turno </label>
                                            <select class="form-select form-select-sm form-select-solid border-secondary" name="turno">
                                                <option value="{{ $preSif->turno }}">{{ $preSif->turno }}</option>
                                                <option value="DIA">DIA</option>
                                                <option value="NOCHE">NOCHE</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive scroll-table no-wrap">
                                <table class="table table-row-bordered gy-1">

                                    <thead class="azul-tabla">
                                        <tr class="fw-bold fs-7 text-gray-800">

                                            <th class="border text-center text-white px-3">
                                                <div>N° Orden</div>
                                            </th>

                                            <th class="border text-center text-white">
                                                <div>Especie</div>
                                            </th>

                                            <th class="border text-center text-white">
                                                <div>Variedad</div>
                                            </th>

                                            <th class="border text-center text-white">
                                                <div>Exportador</div>
                                            </th>

                                            <th class="border text-center text-white">
                                                <div>Productor</div>
                                            </th>

                                            <th class="border text-center text-white">
                                                <div>CSG</div>
                                            </th>

                                            <th class="border text-center text-white">
                                                <div>Lote</div>
                                            </th>

                                            <th class="border text-center text-white">
                                                <div>Estimado</div>
                                                <div>Exportación (%)</div>
                                            </th>

                                            <th class="border text-center text-white">
                                                <div>Light (%)</div>
                                            </th>

                                            <th class="border text-center text-white">
                                                <div>Dark (%)</div>
                                            </th>

                                            <th class="border text-center text-white">
                                                <div>Dark Dark (%)</div>
                                            </th>

                                            <th class="border text-center text-white">
                                                <div>Prec. (%)</div>
                                            </th>

                                            <th class="border text-center text-white">
                                                <div>L (%)</div>
                                            </th>

                                            <th class="border text-center text-white">
                                                <div>XL (%)</div>
                                            </th>

                                            <th class="border text-center text-white">
                                                <div>J (%)</div>
                                            </th>

                                            <th class="border text-center text-white">
                                                <div>2J (%)</div>
                                            </th>

                                            <th class="border text-center text-white">
                                                <div>3J (%)</div>
                                            </th>

                                            <th class="border text-center text-white">
                                                <div>4J (%)</div>
                                            </th>

                                            <th class="border text-center text-white">
                                                <div>5J (%)</div>
                                            </th>

                                            <!--Eliminar-->
                                            <th class="border text-center text-white px-5">
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="fs-7">
                                        @foreach ($presifDetalle as $key)

                                            @php
                                                $rojoClaro    = $key->rojo_claro+$key->rojo;
                                                $dark         = $key->rojo_caoba+$key->caoba;
                                                $darkDark     = $key->regina+$key->caoba_oscuro;
                                            @endphp

                                            <tr class="text-center">

                                                <input type="hidden" name="ids[]" value="{{ $key->id }}">

                                                <td>
                                                    <input type="text" name="destino[]" value="{{ $key->proceso }}" class="form-control form-control-sm form-control-solid border border-secondary SPC">
                                                </td>

                                                <td>
                                                    Cerezas
                                                </td>

                                                <td>
                                                    <div>{{ $key->variedad }}</div>
                                                    <input type="hidden" name="variedad[]" value="{{ $key->variedad }}">
                                                </td>


                                                <td>
                                                    <div>{{ $key->exportador }}</div>
                                                    <input type="hidden" name="exportador[]" value="{{ $key->exportador }}">
                                                </td>

                                                <td>
                                                    <div>{{ $key->productor }}</div>
                                                    <input type="hidden" name="productor[]" value="{{ $key->productor }}">
                                                </td>

                                                <td>
                                                    <div>{{ $key->csg }}</div>
                                                    <input type="hidden" name="csg[]" value="{{ $key->csg }}">
                                                </td>

                                                <td>
                                                    <div>{{ $key->lote }}</div>
                                                    <input type="hidden" name="lote[]" value="{{ $key->lote }}">
                                                </td>

                                                <td>
                                                    <div class="fs-6"><b>{{ number_format($key->exportable, 1) }}</b></div>
                                                    <input type="hidden" name="exportable[]" id="exportable" value="{{ number_format($key->exportable, 1) }}" class="exportable">
                                                </td>

                                                <td>
                                                    <div>{{ number_format($rojoClaro, 1) }}</div>
                                                </td>

                                                <td>
                                                    <div>{{ number_format($dark, 1) }}</div>
                                                </td>

                                                <td>
                                                    <div>{{ number_format($darkDark, 1) }}</div>
                                                </td>

                                                <td>
                                                    <div>{{ $key->precalibre }}</div>
                                                    <input type="hidden" name="precalibre[]" value="{{ $key->precalibre }}">
                                                </td>

                                                <td>
                                                    <div>{{ $key->cal_l }}</div>
                                                    <input type="hidden" name="cal_l[]" value="{{ $key->cal_l }}">
                                                </td>

                                                <td>
                                                    <div>{{ $key->cal_xl }}</div>
                                                    <input type="hidden" name="cal_xl[]" value="{{ $key->cal_xl }}">
                                                </td>

                                                <td>
                                                    <div>{{ $key->cal_j }}</div>
                                                    <input type="hidden" name="cal_j[]" value="{{ $key->cal_j }}">
                                                </td>

                                                <td>
                                                    <div>{{ $key->cal_2j }}</div>
                                                    <input type="hidden" name="cal_2j[]" value="{{ $key->cal_2j }}">
                                                </td>

                                                <td>
                                                    <div>{{ $key->cal_3j }}</div>
                                                    <input type="hidden" name="cal_3j[]" value="{{ $key->cal_3j }}">
                                                </td>

                                                <td>
                                                    <div>{{ $key->cal_4j }}</div>
                                                    <input type="hidden" name="cal_4j[]" value="{{ $key->cal_4j }}">
                                                </td>

                                                <td>
                                                    <div>{{ $key->cal_5j }}</div>
                                                    <input type="hidden" name="cal_5j[]" value="{{ $key->cal_5j }}">
                                                </td>

                                                <!--Eliminar-->
                                                <td>
                                                    <a href="{{ route('preSif.cerezas.detalle.delete', $key->id) }}" onclick="return confirm('Estas seguro de eliminar este registro? podrías estar eliminando datos importantes')">
                                                        <i class="fa-solid fa-trash-can text-danger"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>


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


                <!--Modales Lotes-->
                @include('Includes.PreSif.Cerezas.ModalLotes')

            </div>
        </div>



    </div>
</div>








@endsection

@section('js')
<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>


<!--Eliminado-->
@if (session('Delete-Toast') == 'ok')

<script>
    toastr.error('Registro eliminado exitosamente!', 'Eliminado!', { "closeButton": true });
</script>
@endif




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





<!--Validacion email-->
@if (session('Validacion') == 'ok')

<script>
    Swal.fire({
            text: "Lo sentimos estas ingresando lotes que ya existen en esta PRE SIF, intenta con otros o actualiza tu información",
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
