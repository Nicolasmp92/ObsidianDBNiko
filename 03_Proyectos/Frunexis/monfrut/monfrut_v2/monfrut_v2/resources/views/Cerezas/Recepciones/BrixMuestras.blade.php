@extends('plantillas.Plataforma')
@section('content')
@include('Spinner.Spinner')

@php
    use App\Models\Cerezas\Recepciones\CerezasRecepcionBrix;
@endphp



<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">

            <!--begin::Toolbar container-->
            <div id="kt_app_toolbar_container" class="app-container  d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-5 flex-column justify-content-center my-0">MUESTRAS DE BRIX | {{ $recepciones->codigo }} | {{ $muestraFisrt->tipo }}: {{ $muestraFisrt->numero }} | {{ $recepciones->especie }} | {{ $recepciones->variedad }} | {{ $recepciones->planta }} | LOTE: {{ $recepciones->lote }} | {{ $recepciones->exportadora }} | {{ $recepciones->productor }} | F. RECEPCION: {{ $recepciones->fecha_recepcion->format('d-m-Y') }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ url('Cerezas/Recepciones/Muestra', ['id' => $recepciones->id, 'muestra' => $muestraFisrt->numero ]) }}" class="text-muted text-hover-primary">Muestra Inspección</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Sólidos Solubles</li>
                    </ul>
                </div>


            </div>
            <!--end::Toolbar container-->
        </div>
        <!--end::Toolbar-->
        <!--begin::Content-->

        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container">

                <!--Muestras Brix-->
                <section>
                    <div class="card no-border shadow">
                        <div class="card-body">

                            <div class="row">
                                <div class="col-12 col-md-7 col-lg-7 col-xl-7 mb-3">
                                    <div class="d-flex">
                                        <span class="svg-icon svg-icon-4 svg-icon-success">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                        <h5 class="ml-3 fs-7">MUESTRAS SOLIDOS SOLUBLES</h5>
                                    </div>
                                    <div style="width: 80%" class="separator separator-dotted border-secondary"></div>
                                    <br>
                                </div>

                                <div class="col-12 col-md-5 col-lg-5 col-xl-5 mb-3 d-flex justify-content-end d-flex align-items-center">
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                        <button class="btn btn-outline btn-outline-dashed btn-outline-primary btn-active-light-primary btn-sm" data-bs-toggle="modal" data-bs-target="#agregarBrix">
                                            Agregar Muestras
                                        </button>

                                        @if (Auth()->user()->rol == 'Super Admin')
                                            <form action="{{ route('cerezas.recepciones.brix.AllDelete') }}" class="Registro-delete" method="GET">
                                                @csrf

                                                <input type="hidden" name="recepcion_id" value="{{ $recepciones->id }}">

                                                <button style="submit" class="btn btn-outline btn-outline-dashed btn-outline-danger btn-active-light-danger btn-sm">
                                                    Eliminar Todo
                                                </button>
                                            </form>
                                            @else
                                            <button style="submit" class="btn btn-outline btn-outline-dashed btn-outline-danger btn-active-light-danger btn-sm" onclick="Autorizacion();">
                                                Eliminar Todo
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <br>

                            <!--Sólidos Solubles-->
                            <section>
                                <div class="modal fade" tabindex="-1" id="agregarBrix">
                                    <div class="modal-dialog default">
                                        <div class="modal-content no-border">
                                            <div style="height: 60px" class="modal-header no-border azul-tabla">
                                                <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR SOLIDOS SOLUBLES | LOTE: {{ $recepciones->lote }} | ESPECIE: {{ $recepciones->especie }}</h3>
                                                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                                    <i class="fa-solid fa-xmark"></i>
                                                </div>
                                            </div>

                                            <div class="modal-body">

                                                <form action="{{ route('cerezas.recepciones.brix.save', $recepciones->id) }}" class="mt-2 Registro-guardar" method="POST">
                                                    @csrf

                                                    <!--Input Hidden-->
                                                    <input type="hidden" name="numero_muestra" value="{{ $muestraFisrt->numero }}">

                                                    <div class="row">
                                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                                            <div class="form-group">
                                                                <label>Indique un número de muestras <span class="text-danger">*</span></label>
                                                                <input type="text" name="muestras_brix" id="muestras_brix" placeholder="N°" inputmode="numeric" class="form-control form-control-solid border-secondary text-center font-weight-bold SPC"  required="">
                                                            </div>
                                                        </div>

                                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                                            <div class="form-group">
                                                                <label>Desea agregar un color?</label>
                                                                <select class="form-select form-select-solid border-secondary" name="color_id" aria-label="Select example">
                                                                    <option></option>
                                                                    @foreach ($colores as $item)
                                                                        <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <br>
                                                    <div class="separator separator-dotted border-secondary my-5"></div>
                                                    <div class="row">
                                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                                            <button type="submit" class="btn outline-2 mt-2" onclick="return confirFormMuestrasBrix(event);">
                                                                Guardar <i class="fa-solid fa-floppy-disk ml-1"></i>
                                                            </button>
                                                        </div>
                                                    </div>

                                                </form>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>

                            <form action="{{ route('cerezas.recepciones.brix.update') }}" class="Registro-update" method="POST">
                                @csrf
                                @method('PUT')

                                <input type="hidden" name="recepcion_id" value="{{ $recepciones->id }}">
                                <input type="hidden" name="numero" value="{{ $muestraFisrt->numero }}">

                                @php $Num = 1; @endphp

                                <div class="row">
                                    @foreach ($solidos as $item)
                                        @php
                                            $NumDet = $Num++;
                                        @endphp

                                        <input type="hidden" name="muestra[]" value="{{ $item->id }}">
                                        <div class="col-6 col-md-2 col-lg-2 col-xl-2 mb-5">
                                            <div class="form-group">

                                                <div class="d-flex justify-content-between">
                                                    <div class="d-flex">
                                                        <div><h6 class="fs-8">N°{{ $NumDet }}</h6></div>
                                                        <div id="alertaBrix" style="margin-top: -3px;"></div>
                                                    </div>
                                                    <div>
                                                        <a href="{{ route('cerezas.recepciones.brix.delete', $item->id) }}">
                                                            <i class="fa-solid fa-trash-can text-danger mr-2"></i>
                                                        </a>
                                                    </div>
                                                </div>

                                                @if ($item->brix != "")
                                                    <input type="text" name="brix[]" id="brix" value="{{ $item->brix }}" placeholder="Brix" inputmode="numeric" class="form-control form-control-sm form-control-solid border border-success text-center font-weight-bold SC">
                                                    @else
                                                    <input type="text" name="brix[]" id="brix" value="{{ $item->brix }}" placeholder="Brix" inputmode="numeric" class="form-control form-control-sm form-control-solid  text-center font-weight-bold SC">
                                                @endif

                                                @if ($item->color != null)
                                                    <div><h6 class="fs-9 mt-1">COLOR: {{ Str::upper($item->color) }}</h6></div>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="separator separator-dotted border-secondary my-2"></div>
                                <div class="row">
                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                        <button type="submit" class="btn outline-2 mt-2" onclick="return confirmFormBrix(event);">
                                            Actualizar <i class="fa-solid fa-floppy-disk ml-1"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>


                        </div>
                    </div>
                </section>


                <!--Resultados-->
                <section class="mt-3">
                    <div class="card no-border shadow">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-md-7 col-lg-7 col-xl-7 mb-3">
                                    <div class="d-flex">
                                        <span class="svg-icon svg-icon-4 svg-icon-success">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                        <h5 class="ml-3 fs-7">RESULTADOS MUESTRAS</h5>
                                    </div>
                                    <div style="width: 80%" class="separator separator-dotted border-secondary"></div>
                                    <br>
                                </div>
                            </div>


                            <div class="row">
                                <div class="col-12">
                                    <div class="table-responsive">
                                        <table class="table table-hover table-row-dashed">
                                            <thead style="border-bottom: 1px solid #1e1e2d">
                                                <tr class="fw-bold fs-6 text-gray-800">
                                                    <th class="text-center">Promedio</th>
                                                    <th class="text-center">Máx</th>
                                                    <th class="text-center">Mín</th>
                                                    <th class="text-center">Color</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($muestrasBrix as $item)

                                                    @php
                                                        $avgBrix        = CerezasRecepcionBrix::where('recepcion_id', $item->recepcion_id)->where('numero', $muestraFisrt->numero)->where('color', $item->color)->avg('brix');
                                                        $brixList       = CerezasRecepcionBrix::where('recepcion_id', $item->recepcion_id)->where('numero', $muestraFisrt->numero)->where('color', $item->color)->select('brix')->get();
                                                        $maxBrix        = collect($brixList)->max();
                                                        $minBrix        = collect($brixList)->min();
                                                    @endphp

                                                    <tr class="text-center fs-6">
                                                        <td>{{ number_format($avgBrix, 1) }}</td>
                                                        <td>{{ $maxBrix->brix }}</td>
                                                        <td>{{ $minBrix->brix }}</td>

                                                        <td>
                                                            @if ($item->color != "")
                                                                <span>{{ $item->color }}</span>
                                                                @else
                                                                <span>NO APLICA</span>
                                                            @endif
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
                </section>

            </div>
        </div>


        <p id="demo"></p>
    </div>
</div>








@endsection

@section('js')
<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>
<!--Brix-->
<script src="{{ asset('js/Cerezas/RecepcionCerezasBrix.js') }}"></script>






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



<script>
    function Autorizacion(){
        Swal.fire({
            html: "Lo sentimos, no estas  autorizado para esta operación <br> sólo un rol de <b>SUPER ADMIN</b> puede eliminar todas las muestras",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });
    }
</script>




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




<!--Delete Toast-->
@if (session('Delete-toats') == 'ok')

<script>
    toastr.error('Registro eliminado exitosamente!', 'Atención!', { "closeButton": true });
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
    html: 'Esta seguro de realizar esta operación? <br> Eliminará todas las muestras de calibre',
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
