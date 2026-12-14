<!--Mediciones Parámetros-->
@if ($muestraFisrt->fecha_precosecha != "" && $muestraFisrt->nombre_muestra != "")
    <section class="mt-3">
        <div class="card no-border shadow">
            <div class="card-body">

                <form action="{{ route('PreCosechas.Dagen.Mediciones.save', $muestraFisrt->id) }}" class="Registro-guardar" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                            <div class="row">
                                <div class="table-responsive">
                                    <table class="table table-row-bordered gy-1 table-hover no-wrap">
                                        <thead >
                                            <tr style="border-bottom: 1px solid #1e1e2d" class="fw-bold fs-7 text-gray-800">
                                                <th>Tipo</th>
                                                <th>Cant.</th>
                                                <th>Mejilla (AVG)</th>
                                                <th>Brix (AVG)</th>
                                            </tr>
                                        </thead>
                                        <tbody class="fs-7">
                                           @foreach ($medicionesResultados as $item)
                                            <tr>
                                                <td><b>{{ $item->tipo }}</b></td>
                                                <td>{{ $item->sum_id }}</td>
                                                <td>{{ Number_format($item->avg_mejilla_1, 1) }}</td>
                                                <td>{{ Number_format($item->avg_brix, 1) }}</td>
                                            </tr>
                                           @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                            <div class="row">
                                <div class="col-5 col-md-4 col-lg-4 col-xl-4">
                                    <div class="form-group">
                                        <label>N° Muestras <span class="text-danger">*</span></label>
                                        <input type="text" name="numero_muestras" id="numero_muestras" class="form-control form-control-sm form-control-solid border-secondary SPC" inputmode="numeric" required="">
                                    </div>
                                </div>

                                <div class="col-5 col-md-6 col-lg-6 col-xl-6">
                                    <div class="form-group">
                                        <label>Tipo <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="tipo" required="">
                                            <option></option>
                                            <option value="< 30%">< 30%</option>
                                            <option value="30% - 50%">30% - 50%</option>
                                            <option value="50% - 70%">50% - 70%</option>
                                            <option value="> 70%">> 70%</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-2 col-md-2 col-lg-2 col-xl-2">
                                    <div class="form-group">
                                        <button style="margin-top:25px" type="submit" class="btn btn-icon btn-light-linkedin me-5 btn-sm" onclick="return confirFormMuestras(event);">
                                            <i class="fa-solid fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <br>

                <!--Tabla-->
                <form action="{{ route('PreCosechas.Dagen.Mediciones.update') }}" class="Update-registro" method="POST">
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="precosecha_id" value="{{ $precosechas->id }}">

                    @php $Num = 1; @endphp


                     <!--begin::Nav-->
                     <ul class="nav nav-pills nav-pills-custom mb-3">
                        <li class="nav-item mb-3 me-3 me-lg-6">
                            <a class="nav-link btn btn-outline btn-flex btn-color-muted btn-active-color-success flex-column overflow-hidden w-150px h-60px pt-2 pb-2 active" id="kt_stats_widget_16_tab_link_1" data-bs-toggle="pill" href="#kt_stats_widget_16_tab_1">
                                <span class="nav-text fw-bold fs-5 lh-1 text-hover-success pt-3"><b>< 30%</b></span>
                                <span class="bullet-custom position-absolute bottom-0 w-100 h-8px bg-success"></span>
                            </a>
                        </li>
                        <li class="nav-item mb-3 me-3 me-lg-6">
                            <a class="nav-link btn btn-outline btn-flex btn-color-muted btn-active-color-success flex-column overflow-hidden w-150px h-60px pt-2 pb-2" id="kt_stats_widget_16_tab_link_2" data-bs-toggle="pill" href="#kt_stats_widget_16_tab_2">
                                <span class="nav-text fw-bold fs-5 lh-1 text-hover-success pt-3"><b>30% - 50%</b></span>
                                <span class="bullet-custom position-absolute bottom-0 w-100 h-8px bg-success"></span>
                            </a>
                        </li>
                        <li class="nav-item mb-3 me-3 me-lg-6">
                            <a class="nav-link btn btn-outline btn-flex btn-color-muted btn-active-color-success flex-column overflow-hidden w-150px h-60px pt-2 pb-2" id="kt_stats_widget_16_tab_link_3" data-bs-toggle="pill" href="#kt_stats_widget_16_tab_3">
                                <span class="nav-text fw-bold fs-5 lh-1 text-hover-success pt-3"><b>50% - 70%</b></span>
                                <span class="bullet-custom position-absolute bottom-0 w-100 h-8px bg-success"></span>
                            </a>
                        </li>
                        <li class="nav-item mb-3 me-3 me-lg-6">
                            <a class="nav-link btn btn-outline btn-flex btn-color-muted btn-active-color-success flex-column overflow-hidden w-150px h-60px pt-2 pb-2" id="kt_stats_widget_16_tab_link_4" data-bs-toggle="pill" href="#kt_stats_widget_16_tab_4">
                                <span class="nav-text fw-bold fs-5 lh-1 text-hover-success pt-3"><b>> 70%</b></span>
                                <span class="bullet-custom position-absolute bottom-0 w-100 h-8px bg-success"></span>
                            </a>
                        </li>
                    </ul>

                    <div class="tab-content">

                        <!--< 30%-->
                        <div class="tab-pane fade show active" id="kt_stats_widget_16_tab_1">
                            <div class="table-responsive">
                                <table class="table table-hover table-row-bordered gy-1 no-wrap">
                                    <thead>
                                        <tr style="border-bottom: 2px solid #1e1e2d" class="fw-bold fs-7 text-gray-800 text-center">
                                            <th style="width: 100px">N°</th>
                                            <th style="width: 150px">Tipo</th>
                                            <th style="width: 150px">Mejilla</th>
                                            <th style="width: 150px">Brix</th>
                                            <th style="width: 300px">Observaciones</th>
                                            <th style="width: 50px"></th>
                                        </tr>
                                    </thead>
                                    <tbody class="fs-7 text-center">
                                        @foreach ($medicionesMenos30 as $item)

                                            @php
                                                $NumDet = $Num++;
                                            @endphp

                                            <input type="hidden" name="muestra[]" value="{{ $item->id }}">
                                            <tr>

                                                <td style="width: 100px">{{ $NumDet }}</td>

                                                <td>
                                                    <select style="width: 150px" class="form-select form-select-sm form-select-solid border-secondary" name="tipo[]" id="tipo" aria-label="Select example">
                                                        <option value="< 30%" @if ($item->tipo == "< 30%") { Selected } @endif>< 30%</option>
                                                        <option value="30% - 50%" @if ($item->tipo == "30% - 50%") { Selected } @endif>30% - 50%</option>
                                                        <option value="50% - 70%" @if ($item->tipo == "50% - 70%") { Selected } @endif>50% - 70%</option>
                                                        <option value="> 70%" @if ($item->tipo == "> 70%") { Selected } @endif>> 70%</option>
                                                    </select>
                                                </td>

                                                <td><input style="width: 150px" type="text" name="mejilla_1[]" value="{{ $item->mejilla_1 }}" id="mejilla_1" class="form-control form-control-sm form-control-solid  SC valoresMuestras" inputmode="numeric"></td>
                                                <td><input style="width: 150px" type="text" name="brix[]" value="{{ $item->brix }}" id="brix" class="form-control form-control-sm form-control-solid  SC valoresMuestras" inputmode="numeric"></td>
                                                <td><input style="width: 300px" type="text" name="observaciones[]" value="{{ $item->observaciones }}" id="observaciones" class="form-control form-control-sm form-control-solid  text-uppercase"></td>

                                                <!--Eliminar-->
                                                <td style="width: 50px">
                                                    <a href="{{ route('PreCosechas.Dagen.Mediciones.delete', $item->id) }}" onclick="return confirm('Estas seguro de eliminar este registro?')">
                                                        <span style="cursor: pointer" class="svg-icon svg-icon-2 svg-icon-danger">
                                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M5 9C5 8.44772 5.44772 8 6 8H18C18.5523 8 19 8.44772 19 9V18C19 19.6569 17.6569 21 16 21H8C6.34315 21 5 19.6569 5 18V9Z" fill="currentColor"/>
                                                            <path opacity="0.5" d="M5 5C5 4.44772 5.44772 4 6 4H18C18.5523 4 19 4.44772 19 5V5C19 5.55228 18.5523 6 18 6H6C5.44772 6 5 5.55228 5 5V5Z" fill="currentColor"/>
                                                            <path opacity="0.5" d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V4H9V4Z" fill="currentColor"/>
                                                            </svg>
                                                        </span>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach

                                        {{-- <tr style="border-top: 1px solid #1e1e2d">
                                            <td></td>
                                            <td class="font-weight-bold">PROMEDIOS</td>
                                            <td class="font-weight-bold">{{ number_format($CubrimientoAVG, 1) }}</td>
                                            <td class="font-weight-bold">{{ number_format($HombroAVG, 1) }}</td>
                                            <td class="font-weight-bold">{{ number_format($M_1_AVG, 1) }}</td>
                                            <td class="font-weight-bold">{{ number_format($M_2_AVG, 1) }}</td>
                                            <td class="font-weight-bold">{{ number_format($PuntaAVG, 1) }}</td>
                                            <td class="font-weight-bold">{{ number_format($QuillaAVG, 1) }}</td>
                                            <td class="font-weight-bold">{{ number_format($SolSolAVG, 1) }}</td>
                                            <td class="font-weight-bold">{{ number_format($DiametroAVG, 1) }}</td>
                                            <td></td>
                                            <td></td>
                                        </tr> --}}
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!--Mediciones 30_50-->
                        <div class="tab-pane fade" id="kt_stats_widget_16_tab_2">
                            <div class="table-responsive">
                                <table class="table table-hover table-row-bordered gy-1 no-wrap">
                                    <thead>
                                        <tr style="border-bottom: 2px solid #1e1e2d" class="fw-bold fs-7 text-gray-800 text-center">
                                            <th style="width: 100px">N°</th>
                                            <th style="width: 150px">Tipo</th>
                                            <th style="width: 150px">Mejilla</th>
                                            <th style="width: 150px">Brix</th>
                                            <th style="width: 300px">Observaciones</th>
                                            <th style="width: 50px"></th>
                                        </tr>
                                    </thead>
                                    <tbody class="fs-7 text-center">
                                        @foreach ($mediciones30_50 as $item)

                                            @php
                                                $NumDet = $Num++;
                                            @endphp

                                            <input type="hidden" name="muestra[]" value="{{ $item->id }}">
                                            <tr>

                                                <td style="width: 100px">{{ $NumDet }}</td>

                                                <td>
                                                    <select style="width: 150px" class="form-select form-select-sm form-select-solid border-secondary" name="tipo[]" id="tipo" aria-label="Select example">
                                                        <option value="< 30%" @if ($item->tipo == "< 30%") { Selected } @endif>< 30%</option>
                                                        <option value="30% - 50%" @if ($item->tipo == "30% - 50%") { Selected } @endif>30% - 50%</option>
                                                        <option value="50% - 70%" @if ($item->tipo == "50% - 70%") { Selected } @endif>50% - 70%</option>
                                                        <option value="> 70%" @if ($item->tipo == "> 70%") { Selected } @endif>> 70%</option>
                                                    </select>
                                                </td>

                                                <td><input style="width: 150px" type="text" name="mejilla_1[]" value="{{ $item->mejilla_1 }}" id="mejilla_1" class="form-control form-control-sm form-control-solid  SC valoresMuestras" inputmode="numeric"></td>
                                                <td><input style="width: 150px" type="text" name="brix[]" value="{{ $item->brix }}" id="brix" class="form-control form-control-sm form-control-solid  SC valoresMuestras" inputmode="numeric"></td>
                                                <td><input style="width: 300px" type="text" name="observaciones[]" value="{{ $item->observaciones }}" id="observaciones" class="form-control form-control-sm form-control-solid  text-uppercase"></td>

                                                <!--Eliminar-->
                                                <td style="width: 50px">
                                                    <a href="{{ route('PreCosechas.Dagen.Mediciones.delete', $item->id) }}" onclick="return confirm('Estas seguro de eliminar este registro?')">
                                                        <span style="cursor: pointer" class="svg-icon svg-icon-2 svg-icon-danger">
                                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M5 9C5 8.44772 5.44772 8 6 8H18C18.5523 8 19 8.44772 19 9V18C19 19.6569 17.6569 21 16 21H8C6.34315 21 5 19.6569 5 18V9Z" fill="currentColor"/>
                                                            <path opacity="0.5" d="M5 5C5 4.44772 5.44772 4 6 4H18C18.5523 4 19 4.44772 19 5V5C19 5.55228 18.5523 6 18 6H6C5.44772 6 5 5.55228 5 5V5Z" fill="currentColor"/>
                                                            <path opacity="0.5" d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V4H9V4Z" fill="currentColor"/>
                                                            </svg>
                                                        </span>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!--Mediciones 70_50-->
                        <div class="tab-pane fade" id="kt_stats_widget_16_tab_3">
                            <div class="table-responsive">
                                <table class="table table-hover table-row-bordered gy-1 no-wrap">
                                    <thead>
                                        <tr style="border-bottom: 2px solid #1e1e2d" class="fw-bold fs-7 text-gray-800 text-center">
                                            <th style="width: 100px">N°</th>
                                            <th style="width: 150px">Tipo</th>
                                            <th style="width: 150px">Mejilla</th>
                                            <th style="width: 150px">Brix</th>
                                            <th style="width: 300px">Observaciones</th>
                                            <th style="width: 50px"></th>
                                        </tr>
                                    </thead>
                                    <tbody class="fs-7 text-center">
                                        @foreach ($mediciones70_50 as $item)

                                            @php
                                                $NumDet = $Num++;
                                            @endphp

                                            <input type="hidden" name="muestra[]" value="{{ $item->id }}">
                                            <tr>

                                                <td style="width: 100px">{{ $NumDet }}</td>

                                                <td>
                                                    <select style="width: 150px" class="form-select form-select-sm form-select-solid border-secondary" name="tipo[]" id="tipo" aria-label="Select example">
                                                        <option value="< 30%" @if ($item->tipo == "< 30%") { Selected } @endif>< 30%</option>
                                                        <option value="30% - 50%" @if ($item->tipo == "30% - 50%") { Selected } @endif>30% - 50%</option>
                                                        <option value="50% - 70%" @if ($item->tipo == "50% - 70%") { Selected } @endif>50% - 70%</option>
                                                        <option value="> 70%" @if ($item->tipo == "> 70%") { Selected } @endif>> 70%</option>
                                                    </select>
                                                </td>

                                                <td><input style="width: 150px" type="text" name="mejilla_1[]" value="{{ $item->mejilla_1 }}" id="mejilla_1" class="form-control form-control-sm form-control-solid  SC valoresMuestras" inputmode="numeric"></td>
                                                <td><input style="width: 150px" type="text" name="brix[]" value="{{ $item->brix }}" id="brix" class="form-control form-control-sm form-control-solid  SC valoresMuestras" inputmode="numeric"></td>
                                                <td><input style="width: 300px" type="text" name="observaciones[]" value="{{ $item->observaciones }}" id="observaciones" class="form-control form-control-sm form-control-solid  text-uppercase"></td>

                                                <!--Eliminar-->
                                                <td style="width: 50px">
                                                    <a href="{{ route('PreCosechas.Dagen.Mediciones.delete', $item->id) }}" onclick="return confirm('Estas seguro de eliminar este registro?')">
                                                        <span style="cursor: pointer" class="svg-icon svg-icon-2 svg-icon-danger">
                                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M5 9C5 8.44772 5.44772 8 6 8H18C18.5523 8 19 8.44772 19 9V18C19 19.6569 17.6569 21 16 21H8C6.34315 21 5 19.6569 5 18V9Z" fill="currentColor"/>
                                                            <path opacity="0.5" d="M5 5C5 4.44772 5.44772 4 6 4H18C18.5523 4 19 4.44772 19 5V5C19 5.55228 18.5523 6 18 6H6C5.44772 6 5 5.55228 5 5V5Z" fill="currentColor"/>
                                                            <path opacity="0.5" d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V4H9V4Z" fill="currentColor"/>
                                                            </svg>
                                                        </span>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                         <!--Mas 70-->
                         <div class="tab-pane fade" id="kt_stats_widget_16_tab_4">
                            <div class="table-responsive">
                                <table class="table table-hover table-row-bordered gy-1 no-wrap">
                                    <thead>
                                        <tr style="border-bottom: 2px solid #1e1e2d" class="fw-bold fs-7 text-gray-800 text-center">
                                            <th style="width: 100px">N°</th>
                                            <th style="width: 150px">Tipo</th>
                                            <th style="width: 150px">Mejilla</th>
                                            <th style="width: 150px">Brix</th>
                                            <th style="width: 300px">Observaciones</th>
                                            <th style="width: 50px"></th>
                                        </tr>
                                    </thead>
                                    <tbody class="fs-7 text-center">
                                        @foreach ($medicionesMas70 as $item)

                                            @php
                                                $NumDet = $Num++;
                                            @endphp

                                            <input type="hidden" name="muestra[]" value="{{ $item->id }}">
                                            <tr>

                                                <td style="width: 100px">{{ $NumDet }}</td>

                                                <td>
                                                    <select style="width: 150px" class="form-select form-select-sm form-select-solid border-secondary" name="tipo[]" id="tipo" aria-label="Select example">
                                                        <option value="< 30%" @if ($item->tipo == "< 30%") { Selected } @endif>< 30%</option>
                                                        <option value="30% - 50%" @if ($item->tipo == "30% - 50%") { Selected } @endif>30% - 50%</option>
                                                        <option value="50% - 70%" @if ($item->tipo == "50% - 70%") { Selected } @endif>50% - 70%</option>
                                                        <option value="> 70%" @if ($item->tipo == "> 70%") { Selected } @endif>> 70%</option>
                                                    </select>
                                                </td>

                                                <td><input style="width: 150px" type="text" name="mejilla_1[]" value="{{ $item->mejilla_1 }}" id="mejilla_1" class="form-control form-control-sm form-control-solid  SC valoresMuestras" inputmode="numeric"></td>
                                                <td><input style="width: 150px" type="text" name="brix[]" value="{{ $item->brix }}" id="brix" class="form-control form-control-sm form-control-solid  SC valoresMuestras" inputmode="numeric"></td>
                                                <td><input style="width: 300px" type="text" name="observaciones[]" value="{{ $item->observaciones }}" id="observaciones" class="form-control form-control-sm form-control-solid  text-uppercase"></td>

                                                <!--Eliminar-->
                                                <td style="width: 50px">
                                                    <a href="{{ route('PreCosechas.Dagen.Mediciones.delete', $item->id) }}" onclick="return confirm('Estas seguro de eliminar este registro?')">
                                                        <span style="cursor: pointer" class="svg-icon svg-icon-2 svg-icon-danger">
                                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M5 9C5 8.44772 5.44772 8 6 8H18C18.5523 8 19 8.44772 19 9V18C19 19.6569 17.6569 21 16 21H8C6.34315 21 5 19.6569 5 18V9Z" fill="currentColor"/>
                                                            <path opacity="0.5" d="M5 5C5 4.44772 5.44772 4 6 4H18C18.5523 4 19 4.44772 19 5V5C19 5.55228 18.5523 6 18 6H6C5.44772 6 5 5.55228 5 5V5Z" fill="currentColor"/>
                                                            <path opacity="0.5" d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V4H9V4Z" fill="currentColor"/>
                                                            </svg>
                                                        </span>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>


                    <div class="row">
                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2 d-flex justify-content-end">
                            <div class="form-group">
                                <button type="submit" class="btn outline-2 mt-8 btn-sm" onclick="return confirmFormValor(event);">
                                    Guardar <i class="fa-solid fa-floppy-disk ml-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                </form>

            </div>
        </div>
    </section>
@endif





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

                <form action="{{ route('PreCosechas.Dagen.imagenes.update') }}" class="Update-registro" method="POST" enctype="multipart/form-data">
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

                                        <input type="text" name="descripcion[]" value="{{ $item->descripcion }}"  class="form-control form-control-sm form-control-solid border-secondary text-uppercase mt-2">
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


















