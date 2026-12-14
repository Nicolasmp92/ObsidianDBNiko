@extends('plantillas.Plataforma')
@section('content')
@include('Spinner.Spinner')


@php
    use App\Models\Carozos\Recepciones\CarozosRecepcionTemperatura;
@endphp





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
                            <a href="{{ url('Carozos/Recepciones/Muestra', ['id' => $recepciones->id, 'muestra' => $muestraFisrt->numero ]) }}" class="text-muted text-hover-primary">Muestra Inspección</a>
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
                                <form action="{{ route('carozos.recepciones.firmezas.save', $recepciones->id) }}" class="Registro-guardar"  method="POST" id="form-Firmezas">
                                    @csrf

                                    <input type="hidden" name="muestra_numero" value="{{ $muestraFisrt->numero }}">

                                    <div class="row">
                                        <div class="col-6 col-md-2 col-lg-2 col-xl-2 mb-3">
                                            <div class="form-group">
                                                <div>
                                                    <div><h3 class="fs-8">Color Cubrim.</h3></div>
                                                </div>
                                                <input type="text" name="color_cubrimiento" id="color_cubrimiento" inputmode="numeric" class="form-control form-control-sm form-control-solid border-secondary SC">
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-2 col-lg-2 col-xl-2 mb-3">
                                            <div class="form-group">
                                                <div>
                                                    <div><h3 class="fs-8">PSI Hombros</h3></div>
                                                </div>
                                                <input type="text" name="firmeza_hombros" id="firmeza_hombros" inputmode="numeric" class="form-control form-control-sm form-control-solid SC validacionFirmezas">
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-2 col-lg-2 col-xl-2 mb-3">
                                            <div class="form-group">
                                                <div>
                                                    <div><h3 class="fs-8">PSI Mejilla 1</h3></div>
                                                </div>
                                                <input type="text" name="mejilla_1" id="mejilla_1" inputmode="numeric" class="form-control form-control-sm form-control-solid SC validacionFirmezas">
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-2 col-lg-2 col-xl-2 mb-3">
                                            <div class="form-group">
                                                <div>
                                                    <div><h3 class="fs-8">PSI Mejilla 2</h3></div>
                                                </div>
                                                <input type="text" name="mejilla_2" id="mejilla_2" inputmode="numeric" class="form-control form-control-sm form-control-solid SC validacionFirmezas">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-6 col-md-2 col-lg-2 col-xl-2 mb-3">
                                            <div class="form-group">
                                                <div>
                                                    <div><h3 class="fs-8">PSI Punta</h3></div>
                                                </div>
                                                <input type="text" name="firmeza_punta" id="firmeza_punta" inputmode="numeric" class="form-control form-control-sm form-control-solid SC validacionFirmezas">
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-2 col-lg-2 col-xl-2">
                                            <div class="form-group">
                                                <div>
                                                    <div><h3 class="fs-8">PSI Sutura</h3></div>
                                                </div>
                                                <input type="text" name="firmeza_sutura" id="firmeza_sutura" inputmode="numeric" class="form-control form-control-sm form-control-solid SC validacionFirmezas">
                                            </div>
                                        </div>
                                        <div class="col-6 col-md-2 col-lg-2 col-xl-2">
                                            <div class="form-group">
                                                <div>
                                                    <div><h3 class="fs-8">Brix</h3></div>
                                                </div>
                                                <input type="text" name="brix" id="brix" inputmode="numeric" class="form-control form-control-sm form-control-solid SC validacionFirmezas">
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
                                        <span class="svg-icon svg-icon-4 svg-icon-success">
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


                            <div class="row">
                                <div class="col-12 col-md-9 col-lg-9 col-xl-9 mb-4">
                                    <div class="table-responsive">
                                        <table class="table table-hover table-row-dashed no-wrap gy-2">
                                            <thead style="border-bottom: 1px solid black">
                                                <tr class="fw-bold fs-7 text-gray-800">
                                                    <th class="text-center"></th>
                                                    <th class="text-center">N°</th>
                                                    <th class="text-center">
                                                        <div>Color</div>
                                                        <div>Cubrimiento</div>
                                                    </th>
                                                     <th class="text-center">
                                                        <div>Firmeza</div>
                                                        <div>Hombros</div>
                                                     </th>
                                                     <th class="text-center">
                                                        <div>PSI</div>
                                                        <div>Mejilla 1</div>
                                                     </th>
                                                     <th class="text-center">
                                                        <div>PSI</div>
                                                        <div>Mejilla 2</div>
                                                     </th>
                                                     <th class="text-center">
                                                        <div>Firmeza</div>
                                                        <div>Punta</div>
                                                     </th>
                                                     <th class="text-center">
                                                        <div>Firmeza</div>
                                                        <div>Sutura</div>
                                                     </th>
                                                    <th class="text-center">Brix</th>
                                                    <th class="text-center"></th>
                                                </tr>
                                            </thead>

                                            <tbody id="tbodyListaFirmezas">
                                                @foreach ($firmezas as $item)
                                                    <tr class="text-center">
                                                        <td class="text-center">
                                                            <span style="cursor: pointer" class="svg-icon svg-icon-2 svg-icon-primary" data-bs-toggle="modal" data-bs-target="#actualizarFirmezas{{ $item->id }}">
                                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="currentColor"/>
                                                                <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="currentColor"/>
                                                                </svg>
                                                            </span>
                                                            <section>
                                                                <div class="modal fade" tabindex="-1" id="actualizarFirmezas{{ $item->id }}">
                                                                    <div class="modal-dialog modal-lg">
                                                                        <div class="modal-content no-border">
                                                                            <div style="height: 60px" class="modal-header no-border azul-tabla">
                                                                                <h3 style="font-size: 14px" class="modal-title text-white">Muestra Firmezas N° {{ $item->numero_muestra }}</h3>
                                                                                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                                                                    <i class="fa-solid fa-xmark"></i>
                                                                                </div>
                                                                            </div>

                                                                            <div class="modal-body">

                                                                                <form action="{{ route('carozos.recepciones.firmezas.update', $item->id) }}" class="mt-2 Registro-update" method="POST">
                                                                                    @csrf
                                                                                    @method('PUT')


                                                                                    <div class="row">
                                                                                        <div class="col-6 col-md-6 col-lg-6 col-xl-6 mb-3">
                                                                                            <div class="form-group">
                                                                                                <div>
                                                                                                    <div><h3 class="fs-8">Color Cubrim.<span class="text-danger">*</span></h3></div>
                                                                                                </div>
                                                                                                <input type="text" name="color_cubrimiento" value="{{ $item->color_cubrimiento }}" inputmode="numeric" class="form-control form-control-sm form-control-solid border-secondary SC" required="">
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-6 col-md-6 col-lg-6 col-xl-6 mb-3">
                                                                                            <div class="form-group">
                                                                                                <div>
                                                                                                    <div><h3 class="fs-8">PSI Hombros<span class="text-danger">*</span></h3></div>
                                                                                                </div>
                                                                                                <input type="text" name="firmeza_hombros" value="{{ $item->firmeza_hombros }}" inputmode="numeric" class="form-control form-control-sm form-control-solid SC validacionFirmezas" required="">
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-6 col-md-6 col-lg-6 col-xl-6 mb-3">
                                                                                            <div class="form-group">
                                                                                                <div>
                                                                                                    <div><h3 class="fs-8">PSI Mejilla 1<span class="text-danger">*</span></h3></div>
                                                                                                </div>
                                                                                                <input type="text" name="mejilla_1" value="{{ $item->mejilla_1 }}" inputmode="numeric" class="form-control form-control-sm form-control-solid SC validacionFirmezas" required="">
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-6 col-md-6 col-lg-6 col-xl-6 mb-3">
                                                                                            <div class="form-group">
                                                                                                <div>
                                                                                                    <div><h3 class="fs-8">PSI Mejilla 2<span class="text-danger">*</span></h3></div>
                                                                                                </div>
                                                                                                <input type="text" name="mejilla_2" value="{{ $item->mejilla_2 }}" inputmode="numeric" class="form-control form-control-sm form-control-solid SC validacionFirmezas" required="">
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-6 col-md-6 col-lg-6 col-xl-6 mb-3">
                                                                                            <div class="form-group">
                                                                                                <div>
                                                                                                    <div><h3 class="fs-8">PSI Punta<span class="text-danger">*</span></h3></div>
                                                                                                </div>
                                                                                                <input type="text" name="firmeza_punta" value="{{ $item->firmeza_punta }}" inputmode="numeric" class="form-control form-control-sm form-control-solid SC validacionFirmezas" required="">
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                                                            <div class="form-group">
                                                                                                <div>
                                                                                                    <div><h3 class="fs-8">PSI Sutura</h3></div>
                                                                                                </div>
                                                                                                <input type="text" name="firmeza_sutura" value="{{ $item->firmeza_sutura }}" inputmode="numeric" class="form-control form-control-sm form-control-solid SC validacionFirmezas">
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                                                            <div class="form-group">
                                                                                                <div>
                                                                                                    <div><h3 class="fs-8">Brix<span class="text-danger">*</span></h3></div>
                                                                                                </div>
                                                                                                <input type="text" name="brix" value="{{ $item->brix }}" inputmode="numeric" class="form-control form-control-sm form-control-solid SC validacionFirmezas" required="">
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>

                                                                                    <br>
                                                                                    <div class="separator separator-dotted border-secondary my-5"></div>
                                                                                    <div class="row">
                                                                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                                                                            <button type="submit" class="btn outline-2 mt-2" onclick="return confirmFormFirmezas(event);">
                                                                                                Actualizar <i class="fa-solid fa-floppy-disk ml-1"></i>
                                                                                            </button>
                                                                                        </div>
                                                                                    </div>
                                                                                </form>

                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </section>
                                                        </td>
                                                        <td>{{ $item->muestra }}</td>
                                                        <td>{{ $item->color_cubrimiento }}</td>
                                                        <td>{{ $item->firmeza_hombros }}</td>
                                                        <td>{{ $item->mejilla_1 }}</td>
                                                        <td>{{ $item->mejilla_2 }}</td>
                                                        <td>{{ $item->firmeza_punta }}</td>
                                                        <td>{{ $item->firmeza_sutura }}</td>
                                                        <td>{{ $item->brix }}</td>
                                                        <td>
                                                            <a href="{{ route('carozos.recepciones.firmezas.delete', $item->id) }}" onclick="return confirm('Estas seguro de eliminar este registro? podrías estar eliminando datos importantes')">
                                                                <i style="cursor: pointer" class="fa-solid fa-trash-can text-danger"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-4">
                                    <div class="d-flex justify-content-between">
                                        <div><h3 class="fs-8">Color Cubrim.</h3></div>
                                        <div><h3 class="fs-8">{{ number_format($colorCubrimiento) }} <span class="text-primary ml-2">AVG</span></h3></div>
                                    </div>
                                    <div class="separator separator-dotted border-secondary"></div>
                                    <br>

                                    <div class="d-flex justify-content-between">
                                        <div><h3 class="fs-8">Firm. Hombro</h3></div>
                                        <div><h3 class="fs-8">{{ number_format($FirmezaHombros, 1) }} <span class="text-primary ml-2">AVG</span></h3></div>
                                    </div>
                                    <div class="separator separator-dotted border-secondary"></div>
                                    <br>

                                    <div class="d-flex justify-content-between">
                                        <div><h3 class="fs-8">PSI Mejilla 1</h3></div>
                                        <div><h3 class="fs-8">{{ number_format($Mejilla_1, 1) }} <span class="text-primary ml-2">AVG</span></h3></div>
                                    </div>
                                    <div class="separator separator-dotted border-secondary"></div>
                                    <br>

                                    <div class="d-flex justify-content-between">
                                        <div><h3 class="fs-8">PSI Mejilla 2</h3></div>
                                        <div><h3 class="fs-8">{{ number_format($Mejilla_2, 1) }} <span class="text-primary ml-2">AVG</span></h3></div>
                                    </div>
                                    <div class="separator separator-dotted border-secondary"></div>
                                    <br>

                                    <div class="d-flex justify-content-between">
                                        <div><h3 class="fs-8">Firm. Punta</h3></div>
                                        <div><h3 class="fs-8">{{ number_format($FirmezaPunta, 1) }} <span class="text-primary ml-2">AVG</span></h3></div>
                                    </div>
                                    <div class="separator separator-dotted border-secondary"></div>
                                    <br>

                                    <div class="d-flex justify-content-between">
                                        <div><h3 class="fs-8">Firm. Sutura</h3></div>
                                        <div><h3 class="fs-8">{{ number_format($FirmezaSutura, 1) }} <span class="text-primary ml-2">AVG</span></h3></div>
                                    </div>
                                    <div class="separator separator-dotted border-secondary"></div>
                                    <br>

                                    <div class="d-flex justify-content-between">
                                        <div><h3 class="fs-8">Brix</h3></div>
                                        <div><h3 class="fs-8">{{ number_format($BrixAvg, 1) }} <span class="text-primary ml-2">AVG</span></h3></div>
                                    </div>
                                    <div class="separator separator-dotted border-secondary"></div>
                                    <br>
                                </div>
                            </div>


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
<script src="{{ asset('js/Carozos/RecepcionCarozosFirmezas.js') }}"></script>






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

