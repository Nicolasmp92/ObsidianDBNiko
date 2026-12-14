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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-5 flex-column justify-content-center my-0">{{ $recepciones->codigo }} | {{ $muestraFisrt->tipo }}: {{ $muestraFisrt->numero }} | {{ $recepciones->especie }} | {{ $recepciones->variedad }} | {{ $recepciones->planta }} | LOTE: {{ $recepciones->lote }} | {{ $recepciones->exportadora }} | {{ $recepciones->productor }} | F. RECEPCION: {{ $recepciones->fecha_recepcion->format('d-m-Y') }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ url('Peras/Recepciones/Muestra', ['id' => $recepciones->id, 'muestra' => $muestraFisrt->numero ]) }}" class="text-muted text-hover-primary">Muestra Inspección</a>
                        </li>

                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Firmezas / Brix</li>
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


                            <!--Form Firmezas-->
                            <section>
                                <form action="{{ route('peras.recepciones.firmezas.save', $recepciones->id) }}" class="Registro-guardar"  method="POST" id="form-Firmezas">
                                    @csrf

                                    <input type="hidden" name="muestra_numero" value="{{ $muestraFisrt->numero }}">

                                    <div class="row">
                                        <div class="col-6 col-md-2 col-lg-2 col-xl-2 mb-3">
                                            <div class="form-group">
                                                <div>
                                                    <div><h3 class="fs-8"> Color Cubrimiento<span class="text-danger">*</span></h3></div>
                                                </div>
                                                <input type="text" name="color_cubrimiento" id="color_cubrimiento" inputmode="numeric" class="form-control form-control-sm form-control-solid SPC" required="">
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-2 col-lg-2 col-xl-2 mb-3">
                                            <div class="form-group">
                                                <div>
                                                    <div><h3 class="fs-8">PSI 1<span class="text-danger">*</span></h3></div>
                                                </div>
                                                <input type="text" name="psi_1" id="psi_1" inputmode="numeric" class="form-control form-control-sm form-control-solid validacionFirmezas SC" required="">
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-2 col-lg-2 col-xl-2 mb-3">
                                            <div class="form-group">
                                                <div>
                                                    <div><h3 class="fs-8">PSI 2<span class="text-danger">*</span></h3></div>
                                                </div>
                                                <input type="text" name="psi_2" id="psi_2" inputmode="numeric" class="form-control form-control-sm form-control-solid validacionFirmezas SC" required="">
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-2 col-lg-2 col-xl-2">
                                            <div class="form-group">
                                                <div>
                                                    <div><h3 class="fs-8">Brix<span class="text-danger">*</span></h3></div>
                                                </div>
                                                <input type="text" name="brix" id="brix" inputmode="numeric" class="form-control form-control-sm form-control-solid validacionFirmezas SC" required="">
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-2 col-lg-2 col-xl-2">
                                            <div>
                                                <div><span style="opacity: 0">Button</span></div>
                                                 <button type="submit" class="btn btn-icon btn-light-linkedin btn-sm" onclick="return confirmFormFirmezas(event);">
                                                     <i class="fa-solid fa-floppy-disk"></i>
                                                 </button>
                                            </div>
                                         </div>

                                    </div>
                                </form>
                            </section>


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
                                        <span class="svg-icon svg-icon-2 svg-icon-success">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                        <h5 class="ml-3 fs-7">RESULTADOS MEDICIONES</h5>
                                    </div>
                                    <div style="width: 80%" class="separator separator-dotted border-secondary"></div>
                                    <br>
                                </div>
                            </div>

                            <form action="{{ route('peras.recepciones.firmezas.update') }}" class="" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="row">
                                    <div class="col-12 col-md-12 col-lg-9 col-xl-9 mb-4">
                                        <div class="table-responsive">
                                            <table class="table table-hover table-row-dashed no-wrap gy-2">
                                                <thead style="border-bottom: 1px solid black">
                                                    <tr class="fw-bold fs-7 text-gray-800">

                                                        <th class="text-center">N°</th>
                                                        <th class="text-center">
                                                            <div>Color Cubrimiento</div>
                                                        </th>
                                                        <th class="text-center">
                                                            <div>PSI MÍN</div>
                                                        </th>
                                                        <th class="text-center">
                                                            <div>PSI MÁX</div>
                                                        </th>
                                                        <th class="text-center">Brix</th>
                                                        <th class="text-center"></th>
                                                    </tr>
                                                </thead>

                                                <tbody id="tbodyListaFirmezas">
                                                    @foreach ($firmezas as $item)

                                                        <input type="hidden" name="info[]" value="{{ $item->id }}">


                                                        <tr class="text-center">

                                                            <td class="px-3">{{ $item->muestra }}</td>

                                                            <td class="px-3" style="width: 20%">
                                                                @if ($item->color_cubrimiento > 0)
                                                                    <input type="text"   name="color_cubrimiento[]" inputmode="numeric" class="form-control form-control-sm SC" value="{{ $item->color_cubrimiento }}">
                                                                    @else
                                                                    <input type="text"   name="color_cubrimiento[]" inputmode="numeric" class="form-control form-control-sm border border-danger validacionFirmezas SC" value="{{ $item->color_cubrimiento }}">
                                                                @endif
                                                            </td>

                                                            <td class="px-3" style="width: 20%">
                                                                @if ($item->firmeza_min > 0)
                                                                    <input type="text"   name="psi_1[]" inputmode="numeric" class="form-control form-control-sm validacionFirmezas SC" value="{{ $item->firmeza_min }}">
                                                                    @else
                                                                    <input type="text"   name="psi_1[]" inputmode="numeric" class="form-control form-control-sm border border-danger validacionFirmezas SC" value="{{ $item->firmeza_min }}">
                                                                @endif
                                                            </td>

                                                            <td class="px-3" style="width: 20%">
                                                                @if ($item->firmeza_max > 0)
                                                                    <input type="text"   name="psi_2[]" inputmode="numeric" class="form-control form-control-sm validacionFirmezas SC" value="{{ $item->firmeza_max }}">
                                                                    @else
                                                                    <input type="text"   name="psi_2[]" inputmode="numeric" class="form-control form-control-sm border border-danger validacionFirmezas SC" value="{{ $item->firmeza_max }}">
                                                                @endif
                                                            </td>

                                                            <td class="px-3" style="width: 20%">
                                                                @if ($item->brix > 0)
                                                                    <input type="text"   name="brix[]" inputmode="numeric" class="form-control form-control-sm SC" value="{{ $item->brix }}">
                                                                    @else
                                                                    <input type="text"   name="brix[]" inputmode="numeric" class="form-control form-control-sm border border-danger SC" value="{{ $item->brix }}">
                                                                @endif
                                                            </td>

                                                            <td class="px-3">
                                                                <a href="{{ route('peras.recepciones.firmezas.delete', $item->id) }}" onclick="return confirm('Estas seguro de eliminar este registro? podrías estar eliminando datos importantes')">
                                                                    <i style="cursor: pointer" class="fa-solid fa-trash-can text-danger"></i>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                        <br>

                                        <div class="row">
                                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                                <button type="submit" class="btn outline-2 mt-2 btn-sm" onclick="return confirmFormFirmezas(event);">
                                                    Actualizar <i class="fa-solid fa-floppy-disk ml-1"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="separator separator-dotted border-secondary mt-5"></div>
                                        <br>
                                    </div>

                                    <!--Trajetas Promedios-->
                                    <div class="col-12 col-md-12 col-lg-3 col-xl-3 mb-4">
                                        <div class="row">
                                            <div class="col-12 col-md-6 col-lg-12 col-xl-12">
                                                <div class="d-flex justify-content-between mb-1">
                                                    <div class="symbol symbol-35px me-5 border border-primary">
                                                        <span class="symbol-label bg-white">
                                                            <span class="svg-icon svg-icon-2 svg-icon-primary">
                                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path opacity="0.3" d="M21.25 18.525L13.05 21.825C12.35 22.125 11.65 22.125 10.95 21.825L2.75 18.525C1.75 18.125 1.75 16.725 2.75 16.325L4.04999 15.825L10.25 18.325C10.85 18.525 11.45 18.625 12.05 18.625C12.65 18.625 13.25 18.525 13.85 18.325L20.05 15.825L21.35 16.325C22.35 16.725 22.35 18.125 21.25 18.525ZM13.05 16.425L21.25 13.125C22.25 12.725 22.25 11.325 21.25 10.925L13.05 7.62502C12.35 7.32502 11.65 7.32502 10.95 7.62502L2.75 10.925C1.75 11.325 1.75 12.725 2.75 13.125L10.95 16.425C11.65 16.725 12.45 16.725 13.05 16.425Z" fill="currentColor" />
                                                                    <path d="M11.05 11.025L2.84998 7.725C1.84998 7.325 1.84998 5.925 2.84998 5.525L11.05 2.225C11.75 1.925 12.45 1.925 13.15 2.225L21.35 5.525C22.35 5.925 22.35 7.325 21.35 7.725L13.05 11.025C12.45 11.325 11.65 11.325 11.05 11.025Z" fill="currentColor" />
                                                                </svg>
                                                            </span>
                                                        </span>
                                                    </div>

                                                    <div class="d-flex flex-column text-right">
                                                        <span class="text-dark text-hover-primary fs-7 fw-bold">{{ number_format($colorCubrimiento) }} AVG </span>
                                                        <span class="text-muted fw-bold fs-8">COLOR CUBRI. </span>
                                                    </div>
                                                </div>
                                                <div class="separator separator-dotted border-secondary"></div>
                                                <br>
                                            </div>

                                            <div class="col-12 col-md-6 col-lg-12 col-xl-12">
                                                <div class="d-flex justify-content-between mb-1">
                                                    <div class="symbol symbol-35px me-5 border border-primary">
                                                        <span class="symbol-label bg-white">
                                                            <span class="svg-icon svg-icon-2 svg-icon-primary">
                                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path opacity="0.3" d="M21.25 18.525L13.05 21.825C12.35 22.125 11.65 22.125 10.95 21.825L2.75 18.525C1.75 18.125 1.75 16.725 2.75 16.325L4.04999 15.825L10.25 18.325C10.85 18.525 11.45 18.625 12.05 18.625C12.65 18.625 13.25 18.525 13.85 18.325L20.05 15.825L21.35 16.325C22.35 16.725 22.35 18.125 21.25 18.525ZM13.05 16.425L21.25 13.125C22.25 12.725 22.25 11.325 21.25 10.925L13.05 7.62502C12.35 7.32502 11.65 7.32502 10.95 7.62502L2.75 10.925C1.75 11.325 1.75 12.725 2.75 13.125L10.95 16.425C11.65 16.725 12.45 16.725 13.05 16.425Z" fill="currentColor" />
                                                                    <path d="M11.05 11.025L2.84998 7.725C1.84998 7.325 1.84998 5.925 2.84998 5.525L11.05 2.225C11.75 1.925 12.45 1.925 13.15 2.225L21.35 5.525C22.35 5.925 22.35 7.325 21.35 7.725L13.05 11.025C12.45 11.325 11.65 11.325 11.05 11.025Z" fill="currentColor" />
                                                                </svg>
                                                            </span>
                                                        </span>
                                                    </div>

                                                    <div class="d-flex flex-column text-right">
                                                        <span class="text-dark text-hover-primary fs-7 fw-bold">{{ number_format($PsiMinAvg, 1) }} AVG </span>
                                                        <span class="text-muted fw-bold fs-8">PSI MÍN </span>
                                                    </div>
                                                </div>
                                                <div class="separator separator-dotted border-secondary"></div>
                                                <br>
                                            </div>

                                            <div class="col-12 col-md-6 col-lg-12 col-xl-12">
                                                <div class="d-flex justify-content-between mb-1">
                                                    <div class="symbol symbol-35px me-5 border border-primary">
                                                        <span class="symbol-label bg-white">
                                                            <span class="svg-icon svg-icon-2 svg-icon-primary">
                                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path opacity="0.3" d="M21.25 18.525L13.05 21.825C12.35 22.125 11.65 22.125 10.95 21.825L2.75 18.525C1.75 18.125 1.75 16.725 2.75 16.325L4.04999 15.825L10.25 18.325C10.85 18.525 11.45 18.625 12.05 18.625C12.65 18.625 13.25 18.525 13.85 18.325L20.05 15.825L21.35 16.325C22.35 16.725 22.35 18.125 21.25 18.525ZM13.05 16.425L21.25 13.125C22.25 12.725 22.25 11.325 21.25 10.925L13.05 7.62502C12.35 7.32502 11.65 7.32502 10.95 7.62502L2.75 10.925C1.75 11.325 1.75 12.725 2.75 13.125L10.95 16.425C11.65 16.725 12.45 16.725 13.05 16.425Z" fill="currentColor" />
                                                                    <path d="M11.05 11.025L2.84998 7.725C1.84998 7.325 1.84998 5.925 2.84998 5.525L11.05 2.225C11.75 1.925 12.45 1.925 13.15 2.225L21.35 5.525C22.35 5.925 22.35 7.325 21.35 7.725L13.05 11.025C12.45 11.325 11.65 11.325 11.05 11.025Z" fill="currentColor" />
                                                                </svg>
                                                            </span>
                                                        </span>
                                                    </div>

                                                    <div class="d-flex flex-column text-right">
                                                        <span class="text-dark text-hover-primary fs-7 fw-bold">{{ number_format($PsiMaxAvg, 1) }} AVG </span>
                                                        <span class="text-muted fw-bold fs-8">PSI MÁX </span>
                                                    </div>
                                                </div>
                                                <div class="separator separator-dotted border-secondary"></div>
                                                <br>
                                            </div>

                                            <div class="col-12 col-md-6 col-lg-12 col-xl-12">
                                                <div class="d-flex justify-content-between mb-1">
                                                    <div class="symbol symbol-35px me-5 border border-primary">
                                                        <span class="symbol-label bg-white">
                                                            <span class="svg-icon svg-icon-2 svg-icon-primary">
                                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path opacity="0.3" d="M21.25 18.525L13.05 21.825C12.35 22.125 11.65 22.125 10.95 21.825L2.75 18.525C1.75 18.125 1.75 16.725 2.75 16.325L4.04999 15.825L10.25 18.325C10.85 18.525 11.45 18.625 12.05 18.625C12.65 18.625 13.25 18.525 13.85 18.325L20.05 15.825L21.35 16.325C22.35 16.725 22.35 18.125 21.25 18.525ZM13.05 16.425L21.25 13.125C22.25 12.725 22.25 11.325 21.25 10.925L13.05 7.62502C12.35 7.32502 11.65 7.32502 10.95 7.62502L2.75 10.925C1.75 11.325 1.75 12.725 2.75 13.125L10.95 16.425C11.65 16.725 12.45 16.725 13.05 16.425Z" fill="currentColor" />
                                                                    <path d="M11.05 11.025L2.84998 7.725C1.84998 7.325 1.84998 5.925 2.84998 5.525L11.05 2.225C11.75 1.925 12.45 1.925 13.15 2.225L21.35 5.525C22.35 5.925 22.35 7.325 21.35 7.725L13.05 11.025C12.45 11.325 11.65 11.325 11.05 11.025Z" fill="currentColor" />
                                                                </svg>
                                                            </span>
                                                        </span>
                                                    </div>

                                                    <div class="d-flex flex-column text-right">
                                                        <span class="text-dark text-hover-primary fs-7 fw-bold">{{ number_format($BrixAvg, 1) }} AVG </span>
                                                        <span class="text-muted fw-bold fs-8">BRIX </span>
                                                    </div>
                                                </div>
                                                <div class="separator separator-dotted border-secondary"></div>
                                                <br>
                                            </div>
                                        </div>
                                    </div>
                                </div>



                            </form>


                        </div>
                    </div>
                </section>

            </div>
        </div>





    </div>

</div>






<input type="hidden" id="recepcion_id" value="{{ $recepciones->id }}">
<input type="hidden" id="numero_muestra" value="{{ $muestraFisrt->numero }}">



@endsection



@section('js')
<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>


<!--Firmezas-->
<script src="{{ asset('js/Peras/RecepcionPerasFirmezas.js') }}"></script>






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

