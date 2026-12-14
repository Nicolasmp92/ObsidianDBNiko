<!--Defectos Inspección-->
<section class="mt-3">
    <div class="card no-border shadow">
        <div class="card-body">
            <form action="{{ route('peras.recepciones.samples.update', $recepciones->id) }}" class="Registro-update" method="POST">
                @csrf
                @method('PUT')


                <div class="row">
                    <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                        <div class="row">
                            <div class="col-12 col-md-4 col-lg-3 col-xl-3">
                                <div class="form-group">
                                    <div class="d-flex">
                                        <h5 class="fs-7" id="label_frutos">Frutos Muestra</h5>
                                    </div>
                                    <input type="text" name="frutos_muestra" id="frutos_muestra" inputmode="numeric" value="{{ $muestraFisrt->frutos_muestra }}"  class="form-control form-control-sm form-control-solid  SPC" onkeyup="MuestraRecepcionPeras();">
                                </div>
                            </div>

                            <div class="col-12 col-md-4 col-lg-3 col-xl-3">
                                <div class="form-group">
                                    <div class="d-flex">
                                        <h5 class="fs-7" id="label_frutos">Desea Agregar Categorías <span class="text-danger">*</span></h5>
                                    </div>
                                    <select class="form-select form-select-sm form-select-solid border-secondary" name="agregar_categoria" id="agregar_categoria" aria-label="Select example" required="">
                                        <option value="{{ $muestraFisrt->agregar_categoria }}">{{ $muestraFisrt->agregar_categoria }}</option>
                                        @if ($muestraFisrt->agregar_categoria == "")
                                            <option value="SI">SI</option>
                                            <option value="NO">NO</option>
                                            @elseif ($muestraFisrt->agregar_categoria == "SI")
                                            <option value="NO">NO</option>
                                            @elseif ($muestraFisrt->agregar_categoria == "NO")
                                            <option value="SI">SI</option>
                                        @endif
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <br>


                <!--Input Hidden-->
                <input type="hidden" name="numero_muestra" value="{{ $muestraFisrt->numero }}">


                <!--DEFECTOS CALIDAD Y CONDICION-->
                <div class="row">
                    <!--CALIDAD-->
                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                        <div class="row">
                            <div class="d-flex">
                                <span class="svg-icon svg-icon-5 svg-icon-success">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                    <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                    <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                    <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                    </svg>
                                </span>
                                <h5 class="ml-3 fs-8">DEFECTOS DE CALIDAD</h5>
                            </div>
                            <div style="width: 80%" class="separator separator-dotted border-secondary"></div>
                        </div>

                        <!--Defectos de Calidad-->
                        <section>
                            <div class="row mt-5 mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Sobre Calibre</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="sobre_calibre" id="sobre_calibre" value="{{ $muestraFisrt->sobre_calibre }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold"  onkeyup="MuestraRecepcionPeras();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="sobre_calibre_porcent" id="sobre_calibre_porcent" value="{{ $muestraFisrt->sobre_calibre_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Pre Calibre</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="precalibre" id="precalibre" value="{{ $muestraFisrt->precalibre }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionPeras();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="precalibre_porcent" id="precalibre_porcent" value="{{ $muestraFisrt->precalibre_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Color Fondo Amarillo</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="color_fondo_amarillo" id="color_fondo_amarillo" value="{{ $muestraFisrt->color_fondo_amarillo }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionPeras();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="color_fondo_amarillo_porcent" id="color_fondo_amarillo_porcent" value="{{ $muestraFisrt->color_fondo_amarillo_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Daño por Granizo</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="dano_granizo" id="dano_granizo" value="{{ $muestraFisrt->dano_granizo }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionPeras();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="dano_granizo_porcent" id="dano_granizo_porcent" value="{{ $muestraFisrt->dano_granizo_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Daño por Helada</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="dano_helada" id="dano_helada" value="{{ $muestraFisrt->dano_helada }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionPeras();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="dano_helada_porcent" id="dano_helada_porcent" value="{{ $muestraFisrt->dano_helada_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Falta Color Cubrimiento</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="falta_color_cubrimiento" id="falta_color_cubrimiento" value="{{ $muestraFisrt->falta_color_cubrimiento }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionPeras();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="falta_color_cubrimiento_porcent" id="falta_color_cubrimiento_porcent" value="{{ $muestraFisrt->falta_color_cubrimiento_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Deformes</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="deformes" id="deformes" value="{{ $muestraFisrt->deformes }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionPeras();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="deformes_porcent" id="deformes_porcent" value="{{ $muestraFisrt->deformes_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Golpe de Sol</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="golpe_sol" id="golpe_sol" value="{{ $muestraFisrt->golpe_sol }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionPeras();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="golpe_sol_porcent" id="golpe_sol_porcent" value="{{ $muestraFisrt->golpe_sol_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Litiasis</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="litiasis" id="litiasis" value="{{ $muestraFisrt->litiasis }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionPeras();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="litiasis_porcent" id="litiasis_porcent" value="{{ $muestraFisrt->litiasis_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Manchas</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="manchas" id="manchas" value="{{ $muestraFisrt->manchas }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionPeras();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="manchas_porcent" id="manchas_porcent" value="{{ $muestraFisrt->manchas_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Ramaleo</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="ramaleo" id="ramaleo" value="{{ $muestraFisrt->ramaleo }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionPeras();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="ramaleo_porcent" id="ramaleo_porcent" value="{{ $muestraFisrt->ramaleo_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Roce</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="roce" id="roce" value="{{ $muestraFisrt->roce }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionPeras();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="roce_porcent" id="roce_porcent" value="{{ $muestraFisrt->roce_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Russet</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="russet" id="russet" value="{{ $muestraFisrt->russet }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionPeras();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="russet_porcent" id="russet_porcent" value="{{ $muestraFisrt->russet_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Otros Calidad</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="otros_calidad" id="otros_calidad" value="{{ $muestraFisrt->otros_calidad }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionPeras();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="otros_calidad_porcent" id="otros_calidad_porcent" value="{{ $muestraFisrt->otros_calidad_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                </div>
                            </div>


                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Extras Calidad</h5>
                                </div>
                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="extra_calidad" id="extra_calidad" value="{{ $muestraFisrt->extra_calidad }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionPeras();">
                                </div>
                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="extra_calidad_porcent" id="extra_calidad_porcent" value="{{ $muestraFisrt->extra_calidad_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                </div>
                            </div>


                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6"> </div>
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                    <input type="text" name="extra_calidad_nombre" id="extra_calidad_nombre" value="{{ $muestraFisrt->extra_calidad_nombre }}"  class="form-control form-control-sm form-control-solid text-center text-uppercase" placeholder="Nombre del Defecto" onkeyup="MuestraRecepcionPeras();">
                                </div>
                            </div>
                        </section>
                        <br>


                        <!--Categorías-->
                        @if ($muestraFisrt->agregar_categoria == 'SI')
                            <section>
                                <div class="row">
                                    <div class="row">
                                        <div class="d-flex">
                                            <span class="svg-icon svg-icon-5 svg-icon-success">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                                </svg>
                                            </span>
                                            <h5 class="ml-3 fs-8"><b>CATEGORIAS MUESTRA</b></h5>
                                        </div>
                                        <div style="width: 80%" class="separator separator-dotted border-secondary"></div>
                                    </div>
                                    <br>
                                    <div id="avisoSumaCategorias"></div>

                                    <div class="row mt-5 mb-2">
                                        <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                            <h5 class="fs-7">Categoría 1</h5>
                                        </div>

                                        <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                            <input type="text" name="categoria_1" id="categoria_1" value="{{ $muestraFisrt->categoria_1 }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold"  onkeyup="MuestraRecepcionPeras();">
                                        </div>

                                        <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                            <input type="text" name="categoria_1_porcent" id="categoria_1_porcent" value="{{ $muestraFisrt->categoria_1_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                        </div>
                                    </div>

                                    <div class="row mb-2">
                                        <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                            <h5 class="fs-7">Categoría 2</h5>
                                        </div>

                                        <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                            <input type="text" name="categoria_2" id="categoria_2" value="{{ $muestraFisrt->categoria_2 }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold"  onkeyup="MuestraRecepcionPeras();">
                                        </div>

                                        <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                            <input type="text" name="categoria_2_porcent" id="categoria_2_porcent" value="{{ $muestraFisrt->categoria_2_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                        </div>
                                    </div>

                                    <div class="row mb-2">
                                        <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                            <h5 class="fs-7">Categoría Golden</h5>
                                        </div>

                                        <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                            <input type="text" name="categoria_golden" id="categoria_golden" value="{{ $muestraFisrt->categoria_golden }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold"  onkeyup="MuestraRecepcionPeras();">
                                        </div>

                                        <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                            <input type="text" name="categoria_golden_porcent" id="categoria_golden_porcent" value="{{ $muestraFisrt->categoria_golden_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                        </div>
                                    </div>

                                    <div class="row mb-2">
                                        <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                            <h5 class="fs-7">Categoría Bosc</h5>
                                        </div>

                                        <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                            <input type="text" name="categoria_bosc" id="categoria_bosc" value="{{ $muestraFisrt->categoria_bosc }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold"  onkeyup="MuestraRecepcionPeras();">
                                        </div>

                                        <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                            <input type="text" name="categoria_bosc_porcent" id="categoria_bosc_porcent" value="{{ $muestraFisrt->categoria_bosc_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                        </div>
                                    </div>

                                    <div class="row mb-2">
                                        <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                            <h5 class="fs-7">Total Defectos</h5>
                                        </div>

                                        <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                            <input type="text" name="total_defectos_frutos" id="total_defectos_frutos" value="{{ $muestraFisrt->total_defectos_frutos }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold"  onkeyup="MuestraRecepcionPeras();">
                                        </div>

                                        <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                            <input type="text" name="total_defectos_frutos_porcent" id="total_defectos_frutos_porcent" value="{{ $muestraFisrt->total_defectos_frutos_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                        </div>
                                    </div>

                                    <div class="row mb-2">
                                        <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                            <h5 class="fs-7">Suma Totales</h5>
                                        </div>

                                        <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                            <input type="text" id="suma_totales_frutos"  inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold"  onkeyup="MuestraRecepcionPeras();">
                                        </div>

                                        <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                            <input type="text" id="suma_totales_frutos_porcent" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                        </div>
                                    </div>
                                </div>
                                <br>
                            </section>
                        @endif
                    </div>



                    <!--CONDICION-->
                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">

                        <div class="row">
                            <div class="d-flex">
                                <span class="svg-icon svg-icon-5 svg-icon-success">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                    <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                    <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                    <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                    </svg>
                                </span>
                                <h5 class="ml-3 fs-8">DEFECTOS DE CONDICION</h5>
                            </div>
                            <div style="width: 80%" class="separator separator-dotted border-secondary"></div>
                        </div>



                        <!--Defectos Condición-->
                        <section>
                            <div class="row mt-5 mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Chanchito Blanco</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="chanchito_blanco" id="chanchito_blanco" value="{{ $muestraFisrt->chanchito_blanco }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionPeras();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="chanchito_blanco_porcent" id="chanchito_blanco_porcent" value="{{ $muestraFisrt->chanchito_blanco_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Daño por Polilla</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="dano_polilla" id="dano_polilla" value="{{ $muestraFisrt->dano_polilla }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionPeras();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="dano_polilla_porcent" id="dano_polilla_porcent" value="{{ $muestraFisrt->dano_polilla_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Desgarro Peduncular</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="desgarro_peduncular" id="desgarro_peduncular" value="{{ $muestraFisrt->desgarro_peduncular }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionPeras();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="desgarro_peduncular_porcent" id="desgarro_peduncular_porcent" value="{{ $muestraFisrt->desgarro_peduncular_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Deshidratación</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="deshidratacion" id="deshidratacion" value="{{ $muestraFisrt->deshidratacion }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionPeras();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="deshidratacion_porcent" id="deshidratacion_porcent" value="{{ $muestraFisrt->deshidratacion_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Escama de S. José</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="escamas" id="escamas" value="{{ $muestraFisrt->escamas }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionPeras();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="escamas_porcent" id="escamas_porcent" value="{{ $muestraFisrt->escamas_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Grieta de Crecimiento</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="grieta_crecimiento" id="grieta_crecimiento" value="{{ $muestraFisrt->grieta_crecimiento }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionPeras();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="grieta_crecimiento_porcent" id="grieta_crecimiento_porcent" value="{{ $muestraFisrt->grieta_crecimiento_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Herida Peduncular</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="herida_peduncular" id="herida_peduncular" value="{{ $muestraFisrt->herida_peduncular }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionPeras();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="herida_peduncular_porcent" id="herida_peduncular_porcent" value="{{ $muestraFisrt->herida_peduncular_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Heridas Abiertas</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="herida_abierta" id="herida_abierta" value="{{ $muestraFisrt->herida_abierta }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionPeras();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="herida_abierta_porcent" id="herida_abierta_porcent" value="{{ $muestraFisrt->herida_abierta_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Heridas Cicatrizadas</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="herida_cicatrizada" id="herida_cicatrizada" value="{{ $muestraFisrt->herida_cicatrizada }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionPeras();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="herida_cicatrizada_porcent" id="herida_cicatrizada_porcent" value="{{ $muestraFisrt->herida_cicatrizada_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Machucones</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="machucones" id="machucones" value="{{ $muestraFisrt->machucones }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionPeras();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="machucones_porcent" id="machucones_porcent" value="{{ $muestraFisrt->machucones_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Partiduras</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="partiduras" id="partiduras" value="{{ $muestraFisrt->partiduras }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionPeras();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="partiduras_porcent" id="partiduras_porcent" value="{{ $muestraFisrt->partiduras_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Pudriciones</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="pudriciones" id="pudriciones" value="{{ $muestraFisrt->pudriciones }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionPeras();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="pudriciones_porcent" id="pudriciones_porcent" value="{{ $muestraFisrt->pudriciones_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Quemadura de Sol</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="quemadura_sol" id="quemadura_sol" value="{{ $muestraFisrt->quemadura_sol }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionPeras();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="quemadura_sol_porcent" id="quemadura_sol_porcent" value="{{ $muestraFisrt->quemadura_sol_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Residuos Químicos</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="residuos_quimicos" id="residuos_quimicos" value="{{ $muestraFisrt->residuos_quimicos }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionPeras();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="residuos_quimicos_porcent" id="residuos_quimicos_porcent" value="{{ $muestraFisrt->residuos_quimicos_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Sobremadurez</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="sobremadurez" id="sobremadurez" value="{{ $muestraFisrt->sobremadurez }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionPeras();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="sobremadurez_porcent" id="sobremadurez_porcent" value="{{ $muestraFisrt->sobremadurez_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Daño Químico</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="dano_quimico" id="dano_quimico" value="{{ $muestraFisrt->dano_quimico }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionPeras();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="dano_quimico_porcent" id="dano_quimico_porcent" value="{{ $muestraFisrt->dano_quimico_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Otros Condición</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="otros_condicion" id="otros_condicion" value="{{ $muestraFisrt->otros_condicion }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionPeras();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="otros_condicion_porcent" id="otros_condicion_porcent" value="{{ $muestraFisrt->otros_condicion_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Extras Condición</h5>
                                </div>
                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="extra_condicion" id="extra_condicion" value="{{ $muestraFisrt->extra_condicion }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionPeras();">
                                </div>
                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="extra_condicion_porcent" id="extra_condicion_porcent" value="{{ $muestraFisrt->extra_condicion_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                                </div>
                            </div>


                            <div class="row">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6"> </div>
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                    <input type="text" name="extra_condicion_nombre" id="extra_condicion_nombre" value="{{ $muestraFisrt->extra_condicion_nombre }}"  class="form-control form-control-sm form-control-solid text-center text-uppercase" placeholder="Nombre del Defecto" onkeyup="MuestraRecepcionPeras();">
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
                <br>


                <!--Sumatorias-->
                <div class="row mt-4">
                    <div class="row mb-4">
                        <div class="col-12 col-md-3 col-lg-3 col-xl-3">
                            <h5 class="fs-7 text-center">Sum. Calidad (%)</h5>
                            <input type="hidden" name="sum_calidad" id="sum_calidad" value="{{ $muestraFisrt->sum_calidad }}"  onkeyup="MuestraRecepcionCarozos();">
                            <input type="text" name="sum_calidad_porcent" id="sum_calidad_porcent" value="{{ $muestraFisrt->sum_calidad_porcent }}"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                        </div>

                        <div class="col-12 col-md-3 col-lg-3 col-xl-3">
                            <h5 class="fs-7 text-center">Sum. Condición (%)</h5>
                            <input type="hidden" name="sum_condicion" id="sum_condicion" value="{{ $muestraFisrt->sum_condicion }}"  onkeyup="MuestraRecepcionCarozos();">
                            <input type="text" name="sum_condicion_porcent" id="sum_condicion_porcent" value="{{ $muestraFisrt->sum_condicion_porcent }}"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                        </div>

                        <div class="col-12 col-md-3 col-lg-3 col-xl-3">
                            <h5 class="fs-7 text-center">Exportable (%)</h5>
                            <input type="hidden" name="exportable" id="exportable" value="{{ $muestraFisrt->exportable }}"  onkeyup="MuestraRecepcionCarozos();">
                            <input type="text" name="exportable_porcent" id="exportable_porcent" value="{{ $muestraFisrt->exportable_porcent }}"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                        </div>

                        <div class="col-12 col-md-3 col-lg-3 col-xl-3">
                            <h5 class="fs-7 text-center">Comercial (%)</h5>
                            <input type="hidden" name="comercial" id="comercial" value="{{ $muestraFisrt->comercial }}"  onkeyup="MuestraRecepcionCarozos();">
                            <input type="text" name="comercial_porcent" id="comercial_porcent" value="{{ $muestraFisrt->comercial_porcent }}"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionPeras();">
                        </div>
                    </div>
                </div>
                <br>

                <div class="row mt-3">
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

                            <h5 class="ml-3 fs-7">OBSERVACIONES</h5>
                        </div>
                    </div>
                </div>


                <div class="row">
                    <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                        <textarea id="editor" name="observaciones" cols="30" rows="3">
                            {{ $muestraFisrt->observaciones }}
                        </textarea>
                    </div>
                </div>


                <!--Submit-->
                <br>

                <div class="separator separator-dotted border-secondary my-1"></div>
                <div class="row">
                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                        <button type="submit" class="btn outline-2 mt-2" id="btnMuestrasRecepcion" onclick="return confirmForm(event), ValidarComercial(event), confirmCategorias(event);">
                            Guardar Información <i class="fa-solid fa-floppy-disk ml-1"></i>
                        </button>
                    </div>
                </div>



            </form>
        </div>
    </div>

</section>


