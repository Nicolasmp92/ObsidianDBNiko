
<!--CALIBRES-->
<section class="mt-3" id="SectionCalibres">
    <div class="card shadow no-border">
        <div class="card-body">

            <div class="row">
                <div class="col-10 col-md-7 col-lg-7 col-xl-7">
                    <div class="d-flex">
                        <span class="svg-icon svg-icon-5 svg-icon-success">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                            </svg>
                        </span>
                        <h5 class="ml-3 fs-8">CALIBRES</h5>
                    </div>

                    <div style="width: 80%" class="separator separator-dotted border-secondary"></div>
                    <br>
                </div>
            </div>

            <div class="row">
                <div class="col-12 col-md-12 col-lg-12 col-xl-8 mb-3">
                    <figure class="highcharts-figure">
                        <div id="containerCalibres"></div>
                    </figure>
                </div>

                <div class="col-12 col-md-12 col-lg-12 col-xl-4 mb-3">

                    <div class="table-responsive">
                        <table class="table table-hover table-row-bordered no-wrap gy-2">
                            <thead>
                                <tr style="border-bottom: 2px solid #04253a" class="fw-bold fs-8">
                                    <th class="text-center">CALIBRE</th>
                                    <th class="text-center">PESO (GRS)</th>
                                    <th class="text-center">PORCENTAJE</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyCalibres">

                            </tbody>
                            <tfoot id="tfootCalibres">

                            </tfoot>
                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<!--COLORES-->
<section class="mt-3" id="SectionColores">
    <div class="card shadow no-border">
        <div class="card-body">

            <div class="row">
                <div class="col-10 col-md-7 col-lg-7 col-xl-7">
                    <div class="d-flex">
                        <span class="svg-icon svg-icon-5 svg-icon-success">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                            </svg>
                        </span>
                        <h5 class="ml-3 fs-8">COLORES</h5>
                    </div>

                    <div style="width: 80%" class="separator separator-dotted border-secondary"></div>
                    <br>
                </div>
            </div>

            <div class="row">
                <div class="col-12 col-md-12 col-lg-6 col-xl-6 mb-3">

                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 px-5">
                        <div id="GraficoColores"></div>
                    </div>

                </div>

                <div class="col-12 col-md-12 col-lg-6 col-xl-6 mb-3">

                    <div class="table-responsive">
                        <table class="table table-hover table-row-bordered no-wrap gy-2">
                            <thead>
                                <tr style="border-bottom: 2px solid #04253a" class="fw-bold fs-8">
                                    <th class="text-center">COLOR</th>
                                    <th class="text-center">PESO (GRS)</th>
                                    <th class="text-center">PORCENTAJE</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyColores">

                            </tbody>
                            <tfoot id="tfootColores">

                            </tfoot>
                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>


<!--OTRAS MEDICIONES-->
<section class="mt-3">
    <div class="row">
        <div class="col-12 col-md-12 col-lg-12 col-xl-12">

            @if ($brixSampleCount > 0 || $FirmezasSampleCount > 0 || $TemperaturasSampleCount > 0)
                <div class="card no-border shadow">
                    <div class="card-body">
                        <div class="row">

                            <!--SOLIDOS SOLUBLES-->
                            <div class="col-12 col-md-6 col-lg-6 col-xl-4 mb-4">
                                <section>
                                    <div class="row">
                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex">
                                            <div class="d-flex">
                                                <span class="svg-icon svg-icon-5 svg-icon-success">
                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                                    <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                                    <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                                    <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                                    </svg>
                                                </span>
                                                <h5 class="ml-3 fs-8">SOLIDOS SOLUBLES</h5>
                                            </div>

                                            <div class="ml-4">
                                                <a style="margin-top: -13px"  href="{{ url('Cerezas/Recepciones/Brix/Muestras', ['id' => $recepciones->id, 'muestra' => $muestraFisrt->numero ]) }}" class="btn btn-icon btn-light-linkedin btn-sm">
                                                    <span class="svg-icon svg-icon-2">
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M21.7 18.9L18.6 15.8C17.9 16.9 16.9 17.9 15.8 18.6L18.9 21.7C19.3 22.1 19.9 22.1 20.3 21.7L21.7 20.3C22.1 19.9 22.1 19.3 21.7 18.9Z" fill="currentColor"/>
                                                        <path opacity="0.3" d="M11 20C6 20 2 16 2 11C2 6 6 2 11 2C16 2 20 6 20 11C20 16 16 20 11 20ZM11 4C7.1 4 4 7.1 4 11C4 14.9 7.1 18 11 18C14.9 18 18 14.9 18 11C18 7.1 14.9 4 11 4ZM8 11C8 9.3 9.3 8 11 8C11.6 8 12 7.6 12 7C12 6.4 11.6 6 11 6C8.2 6 6 8.2 6 11C6 11.6 6.4 12 7 12C7.6 12 8 11.6 8 11Z" fill="currentColor"/>
                                                        </svg>
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <br>

                                    @if ($brixIncompletos > 0)
                                        <div class="mb-4"><h3 class="fs-9 text-danger">ATENCION! INFORMACION INCOMPLETA</h3></div>
                                    @endif

                                    <div class="row">
                                        <div class="col-12">
                                            <div class="table-responsive">
                                                <table class="table table-hover table-row-dashed table-row-bordered gy-1 no-wrap table-hover">
                                                    <thead style="border-bottom: 1px solid #1e1e2d">
                                                        <tr class="fw-bold fs-7 text-gray-800">
                                                            <th class="text-center">AVG</th>
                                                            <th class="text-center">MIN</th>
                                                            <th class="text-center">MAX</th>
                                                            <th class="text-center">COLOR</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($muestrasBrix as $item)

                                                            <tr class="text-center fs-7">
                                                                <td>{{ number_format($item->avg_brix, 1) }}</td>
                                                                <td>{{ number_format($item->min_brix, 1) }}</td>
                                                                <td>{{ number_format($item->max_brix, 1) }}</td>

                                                                <td>
                                                                    @if ($item->color != "")
                                                                        <span>{{ $item->color }}</span>
                                                                        @else
                                                                        <span>N/A</span>
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            </div>

                             <!--FIRMEZAS-->
                             <div class="col-12 col-md-6 col-lg-6 col-xl-4 mb-4">
                                <section>
                                    <div class="row">
                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex">
                                            <div class="d-flex">
                                                <span class="svg-icon svg-icon-5 svg-icon-success">
                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                                    <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                                    <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                                    <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                                    </svg>
                                                </span>
                                                <h5 class="ml-3 fs-8">FIRMEZAS</h5>
                                            </div>

                                            <div class="ml-4">
                                                <a style="margin-top: -13px"  href="{{ url('Cerezas/Recepciones/Firmezas/Muestras', ['id' => $recepciones->id, 'muestra' => $muestraFisrt->numero ]) }}" class="btn btn-icon btn-light-linkedin btn-sm">
                                                    <span class="svg-icon svg-icon-2">
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M21.7 18.9L18.6 15.8C17.9 16.9 16.9 17.9 15.8 18.6L18.9 21.7C19.3 22.1 19.9 22.1 20.3 21.7L21.7 20.3C22.1 19.9 22.1 19.3 21.7 18.9Z" fill="currentColor"/>
                                                        <path opacity="0.3" d="M11 20C6 20 2 16 2 11C2 6 6 2 11 2C16 2 20 6 20 11C20 16 16 20 11 20ZM11 4C7.1 4 4 7.1 4 11C4 14.9 7.1 18 11 18C14.9 18 18 14.9 18 11C18 7.1 14.9 4 11 4ZM8 11C8 9.3 9.3 8 11 8C11.6 8 12 7.6 12 7C12 6.4 11.6 6 11 6C8.2 6 6 8.2 6 11C6 11.6 6.4 12 7 12C7.6 12 8 11.6 8 11Z" fill="currentColor"/>
                                                        </svg>
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <br>

                                    @if ($FirmezasIncompletos > 0)
                                        <div class="mb-4"><h3 class="fs-9 text-danger">ATENCION! INFORMACION INCOMPLETA</h3></div>
                                    @endif

                                    <div class="row">
                                        <div class="col-12">
                                            <div class="table-responsive">
                                                <table class="table table-hover table-row-dashed table-row-bordered gy-1 no-wrap table-hover">
                                                    <thead style="border-bottom: 1px solid #1e1e2d">
                                                        <tr class="fw-bold fs-7 text-gray-800">
                                                            <th class="text-center">AVG</th>
                                                            <th class="text-center">MIN</th>
                                                            <th class="text-center">MAX</th>
                                                            <th class="text-center">COLOR</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($muestrasFirmezas as $item)

                                                            <tr class="text-center fs-7">
                                                                <td>{{ number_format($item->avg_firmeza, 1) }}</td>
                                                                <td>{{ number_format($item->min_firmeza, 1) }}</td>
                                                                <td>{{ number_format($item->max_firmeza, 1) }}</td>

                                                                <td>
                                                                    @if ($item->color != "")
                                                                        <span>{{ $item->color }}</span>
                                                                        @else
                                                                        <span>N/A</span>
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                             </div>


                              <!--TEMPERATURAS-->
                              <div class="col-12 col-md-6 col-lg-6 col-xl-4 mb-4">
                                <section>
                                    <div class="row">
                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex">
                                            <div class="d-flex">
                                                <span class="svg-icon svg-icon-5 svg-icon-success">
                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                                    <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                                    <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                                    <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                                    </svg>
                                                </span>
                                                <h5 class="ml-3 fs-8">TEMPERATURAS</h5>
                                            </div>

                                            <div class="ml-4">
                                                <a style="margin-top: -13px"  href="{{ url('Cerezas/Recepciones/Temperaturas/Muestras', ['id' => $recepciones->id, 'muestra' => $muestraFisrt->numero ]) }}" class="btn btn-icon btn-light-linkedin btn-sm">
                                                    <span class="svg-icon svg-icon-2">
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M21.7 18.9L18.6 15.8C17.9 16.9 16.9 17.9 15.8 18.6L18.9 21.7C19.3 22.1 19.9 22.1 20.3 21.7L21.7 20.3C22.1 19.9 22.1 19.3 21.7 18.9Z" fill="currentColor"/>
                                                        <path opacity="0.3" d="M11 20C6 20 2 16 2 11C2 6 6 2 11 2C16 2 20 6 20 11C20 16 16 20 11 20ZM11 4C7.1 4 4 7.1 4 11C4 14.9 7.1 18 11 18C14.9 18 18 14.9 18 11C18 7.1 14.9 4 11 4ZM8 11C8 9.3 9.3 8 11 8C11.6 8 12 7.6 12 7C12 6.4 11.6 6 11 6C8.2 6 6 8.2 6 11C6 11.6 6.4 12 7 12C7.6 12 8 11.6 8 11Z" fill="currentColor"/>
                                                        </svg>
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <br>

                                    @if ($TemperaturasIncompletos > 0)
                                        <div class="mb-4"><h3 class="fs-9 text-danger">ATENCION! INFORMACION INCOMPLETA</h3></div>
                                    @endif

                                    <div class="row">
                                        <div class="col-12">
                                            <div class="table-responsive">
                                                <table class="table table-hover table-row-dashed table-row-bordered gy-1 no-wrap table-hover">
                                                    <thead style="border-bottom: 1px solid #1e1e2d">
                                                        <tr class="fw-bold fs-7 text-gray-800">
                                                            <th class="text-center">AVG</th>
                                                            <th class="text-center">MIN</th>
                                                            <th class="text-center">MAX</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($muestrasTemperaturas as $item)

                                                            <tr class="text-center fs-7">
                                                                <td>{{ number_format($item->avg_temperatura, 1) }}</td>
                                                                <td>{{ number_format($item->min_temperatura, 1) }}</td>
                                                                <td>{{ number_format($item->max_temperatura, 1) }}</td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                             </div>

                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>



<!--Imagenes-->
@if ($imagenCount > 0)
    <section class="mt-3">
        <div class="card no-border shadow">
            <div class="card-body">
                <div class="row">
                    <div class="col-10 col-md-7 col-lg-7 col-xl-7">
                        <div class="d-flex">
                            <span class="svg-icon svg-icon-5 svg-icon-success">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                </svg>
                            </span>
                            <h5 class="ml-3 fs-8">IMAGENES EN MUESTRA</h5>
                        </div>

                        <div style="width: 80%" class="separator separator-dotted border-secondary"></div>
                        <br>
                    </div>

                    <div class="col-2 col-md-5 col-lg-5 col-xl-5 d-flex justify-content-end d-flex align-items-center">
                        <button class="btn btn-icon btn-outline btn-outline-dashed btn-outline-danger btn-active-light-danger btn-sm" data-bs-toggle="modal" data-bs-target="#eliminarImagenes">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </div>
                </div>
                <br>

                <form action="{{ route('cerezas.recepciones.imagenes.update') }}" class="Update-registro" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row mt-4">
                        @foreach ($imagenes as $item)
                            <div class="col-12 col-md-3 col-lg-3 col-xl-2 mb-5">
                                <div>
                                    <input type="hidden" name="imagen[]" value="{{ $item->id }}">

                                    <div class="text-center">

                                        <a href="{{ $imgInspecciones }}{{ $item->imagenes }}" data-caption="{{ $item->descripcion }}"  class="fancybox imagen" data-fancybox="gallery1">
                                            <img  src="{{ $imgInspecciones }}{{ $item->imagenes }}" class="shadow pull-up imagenes" alt="">
                                        </a>

                                        <select style="height: 40px" class="form-select form-select-solid border border-secondary mt-2 text-center" name="descripcion[]" data-control="select2" data-placeholder="Seleccione Nombre" data-allow-clear="true">
                                            <option value="{{ $item->descripcion }}">{{ $item->descripcion }}</option>
                                            <option value="ESPONJAS">ESPONJAS</option>
                                            <option value="APARIENCIA DE BINS">APARIENCIA DE BINS</option>
                                            <option value="TEMPERATURAS">TEMPERATURAS</option>
                                            <option value="ETIQUETA DE CAMPO">ETIQUETA DE CAMPO</option>
                                            <option value="GUÍA">GUÍA</option>
                                            <!--Calidad-->
                                            <option value="FALTA DE COLOR">FALTA DE COLOR</option>
                                            <option value="FRUTOS DEFORMES">FRUTOS DEFORMES</option>
                                            <option value="FRUTOS DOBLES">FRUTOS DOBLES</option>
                                            <option value="GOLPE DE SOL">GOLPE DE SOL</option>
                                            <option value="MANCHAS">MANCHAS</option>
                                            <option value="PRECALIBRE">PRECALIBRE</option>
                                            <option value="RUSSET">RUSSET</option>
                                            <option value="SUTURA COMPLETA">SUTURA COMPLETA</option>
                                            <option value="OTROS CALIDAD">OTROS CALIDAD</option>
                                            <!--Condición-->
                                            <option value="AUSENCIA DE PEDICELO">AUSENCIA DE PEDICELO</option>
                                            <option value="CHANCHITO BLANCO">CHANCHITO BLANCO</option>
                                            <option value="DAÑO POR INSECTOS">DAÑO POR INSECTOS</option>
                                            <option value="DAÑO POR PÁJAROS">DAÑO POR PÁJAROS</option>
                                            <option value="DAÑO POR POLILLAS">DAÑO POR POLILLAS</option>
                                            <option value="DAÑO POR TIJERETAS">DAÑO POR TIJERETAS</option>
                                            <option value="DAÑO POR TRIPS">DAÑO POR TRIPS</option>
                                            <option value="DAÑO DROSOPHILA">DAÑO DROSOPHILA</option>
                                            <option value="DESHIDRATACIÓN">DESHIDRATACIÓN</option>
                                            <option value="DESHIDRATACIÓN PEDICELO">DESHIDRATACIÓN PEDICELO</option>
                                            <option value="ESCAMAS">ESCAMAS</option>
                                            <option value="FRUTOS BLANDOS">FRUTOS BLANDOS</option>
                                            <option value="HERIDAS ABIERTAS">HERIDAS ABIERTAS</option>
                                            <option value="SUTURA ABIERTA">SUTURA ABIERTA</option>
                                            <option value="HERIDAS CICATRIZADAS">HERIDAS CICATRIZADAS</option>
                                            <option value="MACHUCONES">MACHUCONES</option>
                                            <option value="PARTIDURAS">PARTIDURAS</option>
                                            <option value="PIEL DE LAGARTO">PIEL DE LAGARTO</option>
                                            <option value="PITTING">PITTING</option>
                                            <option value="PUDRICIONES">PUDRICIONES</option>
                                            <option value="RESIDUOS">RESIDUOS</option>
                                            <option value="OTROS CONDICIÓN">OTROS CONDICIÓN</option>
                                            <!--Otros-->
                                            <option value="BRIX">BRIX</option>
                                            <option value="FIRMEZAS">FIRMEZAS</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <br>

                    <div class="separator separator-dotted border-secondary my-1"></div>
                    <div class="row">
                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                            <button type="submit" class="btn outline-2 mt-2">
                                Actualizar Imágenes <i class="fa-solid fa-floppy-disk ml-1"></i>
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </section>
@endif


















