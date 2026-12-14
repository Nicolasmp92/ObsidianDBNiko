    <!--Calibres-->
    <section>
        <div class="modal fade" tabindex="-1" id="agregarCalibres">
            <div class="modal-dialog modal-lg-2">
                <div class="modal-content no-border">
                    <div style="height: 60px" class="modal-header no-border azul-tabla">
                        <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR CALIBRES A MUESTRA | LOTE: {{ $recepciones->lote }} | ESPECIE: {{ $recepciones->especie }}</h3>
                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa-solid fa-xmark"></i>
                        </div>
                    </div>

                    <div class="modal-body">

                        <form action="{{ route('cerezas.recepciones.calibres.save', $recepciones->id) }}" class="mt-2 Registro-guardar" method="POST" id="form-Calibres">
                            @csrf

                            <!--Input Hidden-->
                            <input type="hidden" name="numero_muestra" value="{{ $muestraFisrt->numero }}">

                            <div class="row">
                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>Calibre <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="calibre_id" id="calibre_id" aria-label="Select example" required="" onkeyup="CalibresRecepcionCerezas();">
                                            <option></option>
                                            @foreach ($calibres as $item)
                                                <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>Diam. Mín <span class="text-danger">*</span></label>
                                        <input type="text" id="diametro_min" class="form-control form-control-solid border-secondary text-center font-weight-bold" readonly>
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>Diam. Máx <span class="text-danger">*</span></label>
                                        <input type="text" id="diametro_max" class="form-control form-control-solid border-secondary text-center font-weight-bold" readonly>
                                    </div>
                                </div>

                                <div class="col-6 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>Peso Frutos <span class="text-danger">*</span></label>
                                        <input type="text" name="peso_frutos_calibres_formateado" id="peso_frutos_calibres_formateado" inputmode="numeric" placeholder="Grs" class="form-control form-control-solid border-secondary text-center font-weight-bold"  required="" onkeyup="CalibresRecepcionCerezas();">
                                        <input type="hidden" name="peso_frutos" id="peso_frutos_calibres">
                                    </div>
                                </div>

                                <div class="col-6 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>Porcentaje <span class="text-danger">*</span></label>
                                        <input type="text" name="porcentaje" id="porcentaje_calibres" inputmode="numeric" placeholder="%" class="form-control form-control-solid border-secondary text-center font-weight-bold SC" readonly  required="" onkeyup="CalibresRecepcionCerezas();">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 d-flex align-items-center d-flex justify-content-start mb-2">
                                    <div class="form-group">
                                        <div class="text-white">Button</div>
                                        <button type="submit" class="btn btn-icon btn-light-linkedin" id="btnCalibres">
                                            <i class="fa-solid fa-floppy-disk"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                        </form>
                        <br>

                        <div class="row">
                            <div class="col-12 col-md-12 col-lg-12 col-xl-12">

                                <div class="table-responsive">
                                    <table class="table table-hover table-row-bordered no-wrap gy-2">
                                        <thead>
                                            <tr style="border-bottom: 2px solid #04253a" class="fw-bold fs-8">
                                                <th class="text-center">CALIBRE</th>
                                                <th class="text-center">PESO FRUTOS (GRS)</th>
                                                <th class="text-center">PORCENTAJE</th>
                                                <th class="text-center"></th>
                                            </tr>
                                        </thead>
                                        <tbody id="tbodyListaRegistros">

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <br>
                        <br>

                        <div class="row">
                            <div class="col-12 col-md-12 col-lg-12 col-xl-4"></div>
                            <div class="col-12 col-md-6 col-lg-6 col-xl-4"></div>
                            <div class="col-12 col-md-6 col-lg-6 col-xl-4">
                                <div class="d-flex justify-content-between">
                                    <div class="d-flex">
                                        <span class="svg-icon svg-icon-5 svg-icon-success">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                        <h5 class="fs-8 ml-3">PESO MUESTRA (GRS)</h5>
                                    </div>
                                    <div id="PesoMuestraCalibres"></div>
                                </div>
                                <div class="separator separator-dotted border-secondary my-1"></div>
                                <br>

                                <div class="d-flex justify-content-between">
                                    <div class="d-flex">
                                        <span class="svg-icon svg-icon-5 svg-icon-success">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                        <h5 class="fs-8 ml-3">PESO EVALUADO (GRS)</h5>
                                    </div>
                                    <div id="PesoMuestraEvaluadaCalibre"></div>
                                </div>
                                <div class="separator separator-dotted border-secondary my-1"></div>
                                <br>

                                <div class="d-flex justify-content-between">
                                    <div class="d-flex">
                                        <span class="svg-icon svg-icon-5 svg-icon-success">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                        <h5 class="fs-8 ml-3">PORCENTAJE (%)</h5>
                                    </div>
                                    <div id="PorcentEvaluadoCalibre"></div>
                                </div>
                                <div class="separator separator-dotted border-secondary my-1"></div>
                                <br>

                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div id="alertaPorcentajeCalibres"></div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--Colores-->
    <section>
        <div class="modal fade" tabindex="-1" id="agregarColores">
            <div class="modal-dialog modal-lg-2">
                <div class="modal-content no-border">
                    <div style="height: 60px" class="modal-header no-border azul-tabla">
                        <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR COLORES A MUESTRA | LOTE: {{ $recepciones->lote }} | ESPECIE: {{ $recepciones->especie }}</h3>
                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa-solid fa-xmark"></i>
                        </div>
                    </div>

                    <div class="modal-body">

                        <form action="{{ route('cerezas.recepciones.colores.save', $recepciones->id) }}" class="mt-2 Registro-guardar" method="POST" id="form-Colores">
                            @csrf

                            <!--Input Hidden-->
                            <input type="hidden" name="numero_muestra" value="{{ $muestraFisrt->numero }}">

                            <div class="row">
                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Color <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="color_id" id="color_id" aria-label="Select example" required="" onkeyup="ColoresRecepcionCerezas();">
                                            <option></option>
                                            @foreach ($colores as $item)
                                                <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Peso Frutos <span class="text-danger">*</span></label>
                                        <input type="text" name="ppeso_frutos_colores_formateado" id="peso_frutos_colores_formateado" inputmode="numeric" placeholder="Grs" class="form-control form-control-solid border-secondary text-center font-weight-bold"  required="" onkeyup="ColoresRecepcionCerezas();">
                                        <input type="hidden" name="peso_frutos" id="peso_frutos_colores">
                                    </div>
                                </div>

                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Porcentaje <span class="text-danger">*</span></label>
                                        <input type="text" name="porcentaje" id="porcentaje_colores" inputmode="numeric" placeholder="%" class="form-control form-control-solid border-secondary text-center font-weight-bold SC" readonly  required="" onkeyup="ColoresRecepcionCerezas();">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 d-flex align-items-center d-flex justify-content-start mb-2">
                                    <div class="form-group">
                                        <div class="text-white">Button</div>
                                        <button type="submit" class="btn btn-icon btn-light-linkedin" id="btnColores">
                                            <i class="fa-solid fa-floppy-disk"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                        </form>
                        <br>

                        <div class="row">
                            <div class="col-12 col-md-12 col-lg-12 col-xl-12">

                                <div class="table-responsive">
                                    <table class="table table-hover table-row-bordered no-wrap gy-2">
                                        <thead>
                                            <tr style="border-bottom: 2px solid #04253a" class="fw-bold fs-8">
                                                <th class="text-center">COLOR</th>
                                                <th class="text-center">PESO FRUTOS (GRS)</th>
                                                <th class="text-center">PORCENTAJE</th>
                                                <th class="text-center"></th>
                                            </tr>
                                        </thead>
                                        <tbody id="tbodyListaRegistrosColores">

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <br>
                        <br>

                        <div class="row">
                            <div class="col-12 col-md-12 col-lg-12 col-xl-4"></div>
                            <div class="col-12 col-md-6 col-lg-6 col-xl-4"></div>
                            <div class="col-12 col-md-6 col-lg-6 col-xl-4">
                                <div class="d-flex justify-content-between">
                                    <div class="d-flex">
                                        <span class="svg-icon svg-icon-5 svg-icon-success">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                        <h5 class="fs-8 ml-3">PESO MUESTRA (GRS)</h5>
                                    </div>
                                    <div id="PesoMuestraColor"></div>
                                </div>
                                <div class="separator separator-dotted border-secondary my-1"></div>
                                <br>

                                <div class="d-flex justify-content-between">
                                    <div class="d-flex">
                                        <span class="svg-icon svg-icon-5 svg-icon-success">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                        <h5 class="fs-8 ml-3">PESO EVALUADO (GRS)</h5>
                                    </div>
                                    <div id="PesoMuestraEvaluadaColor"></div>
                                </div>
                                <div class="separator separator-dotted border-secondary my-1"></div>
                                <br>

                                <div class="d-flex justify-content-between">
                                    <div class="d-flex">
                                        <span class="svg-icon svg-icon-5 svg-icon-success">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                        <h5 class="fs-8 ml-3">PORCENTAJE (%)</h5>
                                    </div>
                                    <div id="PorcentEvaluadoColor"></div>
                                </div>
                                <div class="separator separator-dotted border-secondary my-1"></div>
                                <br>

                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div id="alertaPorcentajeColores"></div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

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

    <!--Firmezas-->
    <section>
        <div class="modal fade" tabindex="-1" id="agregarFirmezas">
            <div class="modal-dialog default">
                <div class="modal-content no-border">
                    <div style="height: 60px" class="modal-header no-border azul-tabla">
                        <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR MUESTRAS DE FIRMEZAS | LOTE: {{ $recepciones->lote }} | ESPECIE: {{ $recepciones->especie }}</h3>
                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa-solid fa-xmark"></i>
                        </div>
                    </div>

                    <div class="modal-body">

                        <form action="{{ route('cerezas.recepciones.firmezas.save', $recepciones->id) }}" class="mt-2 Registro-guardar" method="POST">
                            @csrf

                            <!--Input Hidden-->
                            <input type="hidden" name="numero_muestra" value="{{ $muestraFisrt->numero }}">

                            <div class="row">
                                <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                    <div class="form-group">
                                        <label>Indique un número de muestras <span class="text-danger">*</span></label>
                                        <input type="text" name="muestras_firmezas" id="muestras_firmezas" placeholder="N°" inputmode="numeric" class="form-control form-control-solid border-secondary text-center font-weight-bold SPC"  required="">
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
                                    <button type="submit" class="btn outline-2 mt-2" onclick="return confirFormMuestrasFirmezas(event);">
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


    <!--Temperaturas-->
    <section>
        <div class="modal fade" tabindex="-1" id="agregarTemperaturas">
            <div class="modal-dialog default">
                <div class="modal-content no-border">
                    <div style="height: 60px" class="modal-header no-border azul-tabla">
                        <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR MUESTRAS DE T° | LOTE: {{ $recepciones->lote }} | ESPECIE: {{ $recepciones->especie }}</h3>
                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa-solid fa-xmark"></i>
                        </div>
                    </div>

                    <div class="modal-body">

                        <form action="{{ route('cerezas.recepciones.temperaturas.save', $recepciones->id) }}" class="mt-2 Registro-guardar" method="POST">
                            @csrf

                            <!--Input Hidden-->
                            <input type="hidden" name="numero_muestra" value="{{ $muestraFisrt->numero }}">

                            <div class="row">
                                <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                    <div class="form-group">
                                        <label>Indique un número de muestras <span class="text-danger">*</span></label>
                                        <input type="text" name="muestras_temperaturas" id="muestras_temperaturas" placeholder="N°" inputmode="numeric" class="form-control form-control-solid border-secondary text-center font-weight-bold SPC"  required="">
                                    </div>
                                </div>
                            </div>

                            <br>
                            <div class="separator separator-dotted border-secondary my-5"></div>
                            <div class="row">
                                <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                    <button type="submit" class="btn outline-2 mt-2" onclick="return confirFormMuestrasTemperaturas(event);">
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


    <!--Imagenes-->
    <section>
        <div class="modal fade" tabindex="-1" id="agregarImagenes">
            <div class="modal-dialog modal-lg">
                <div class="modal-content no-border">
                    <div style="height: 60px" class="modal-header no-border azul-tabla">
                        <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR IMAGENES A MUESTRA | LOTE: {{ $recepciones->lote }} | ESPECIE: {{ $recepciones->especie }}</h3>
                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa-solid fa-xmark"></i>
                        </div>
                    </div>

                    <div class="modal-body">

                        <form action="{{ route('cerezas.recepciones.imagenes.save', $recepciones->id) }}" class="mt-2 Registro-guardar" method="POST" enctype="multipart/form-data">
                            @csrf

                            <!--Input Hidden-->
                            <input type="hidden" name="numero_muestra" value="{{ $muestraFisrt->numero }}">

                            <div class="row">
                                <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                    <div class="form-group text-input">
                                        <label>Agregar Imágenes <span class="text-danger">*</span></label>
                                        <input type="file" name="destino[]" accept="image/*" multiple class="form-control form-control-solid border border-secondary" required="">
                                    </div>
                                </div>
                            </div>

                            <br>
                            <div class="separator separator-dotted border-secondary my-5"></div>
                            <div class="row">
                                <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                    <button type="submit" class="btn outline-2 mt-2">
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


    <!--Eliminar Imagenes-->
    <section>
        <div class="modal fade" tabindex="-1" id="eliminarImagenes">
            <div class="modal-dialog modal-lg-2">
                <div class="modal-content no-border">
                    <div style="height: 60px" class="modal-header no-border azul-tabla">
                        <h3 style="font-size: 12px" class="modal-title text-white">ELIMINAR IMAGENES | LOTE: {{ $recepciones->lote }} | ESPECIE: {{ $recepciones->especie }}</h3>
                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa-solid fa-xmark"></i>
                        </div>
                    </div>

                    <div class="modal-body">

                        <form action="{{ route('cerezas.recepciones.imagenes.delete') }}" method="POST" class="Registro-delete" enctype="multipart/form-data">
                            @csrf
                            @method('delete')

                            <div class="row">
                                @foreach ($imagenes as $item)
                                <input type="hidden" name="imagen[]" value="{{ $item->id }}">

                                <div class="col-12 col-md-3 col-lg-4 col-xl-3  mb-10">
                                    <div class="d-flex justify-content-center">
                                        <img style="width: 85%; margin:auto" src="{{ $imgInspecciones }}{{ $item->imagenes }}" alt=""/>
                                        <input style="position: absolute; width: 19px; height:19px; right: 0;" class="check-box-reporte mr-4 border border-success" id="DeleteMultipleCheck" type="checkbox"  value="{{ $item->id }}" name="borrarRegistros[]">
                                    </div>
                                </div>
                                @endforeach
                            </div>

                            <br>
                            @if ($imagenCount > 0)
                                <div class="separator separator-dotted border-secondary my-5"></div>
                                <div class="row">
                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                        <button type="submit" class="btn btn-outline btn-outline-dashed btn-outline-danger btn-active-light-danger mt-2">
                                            Eliminar <i class="fa-solid fa-floppy-disk ml-1"></i>
                                        </button>
                                    </div>
                                </div>
                                <br>
                            @endif
                        </form>

                    </div>
                </div>
            </div>
        </div>

    </section>



