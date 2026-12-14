<!--Defectos Inspección-->
<section class="mt-3">
    <div class="card no-border shadow">
        <div class="card-body">
            <form action="{{ route('cerezas.recepciones.samples.update', $recepciones->id) }}" class="Registro-update" method="POST">
                @csrf
                @method('PUT')


                <div class="row">
                    <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                        <div class="row">
                            <div class="col-12 col-md-4 col-lg-3 col-xl-3">
                                <div class="form-group">
                                    <div class="d-flex">
                                        <h5 class="fs-7" id="label_frutos">Peso Muestra</h5>
                                    </div>
                                    <input type="text" name="peso_muestra" id="peso_muestra" inputmode="numeric" value="{{ $muestraFisrt->peso_muestra }}"  class="form-control form-control-sm form-control-solid  SPC" onkeyup="MuestraRecepcionCerezas();">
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
                            <div class="row mt-5 mb-5">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Falta de Color</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="falta_color" id="falta_color"  inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly  onkeyup="MuestraRecepcionCerezas();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="falta_color_porcent" id="falta_color_porcent"  placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionCerezas();">
                                </div>
                            </div>

                            <div class="row mb-5">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Deformes</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="deformes" id="deformes" value="{{ $muestraFisrt->deformes }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold"  onkeyup="MuestraRecepcionCerezas();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="deformes_porcent" id="deformes_porcent" value="{{ $muestraFisrt->deformes_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionCerezas();">
                                </div>
                            </div>

                            <div class="row mb-5">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Frutos Dobles</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="frutos_dobles" id="frutos_dobles" value="{{ $muestraFisrt->frutos_dobles }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold"  onkeyup="MuestraRecepcionCerezas();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="frutos_dobles_porcent" id="frutos_dobles_porcent" value="{{ $muestraFisrt->frutos_dobles_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionCerezas();">
                                </div>
                            </div>

                            <div class="row mb-5">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Golpe de Sol</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="golpe_sol" id="golpe_sol" value="{{ $muestraFisrt->golpe_sol }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold"  onkeyup="MuestraRecepcionCerezas();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="golpe_sol_porcent" id="golpe_sol_porcent" value="{{ $muestraFisrt->golpe_sol_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionCerezas();">
                                </div>
                            </div>

                            <div class="row mb-5">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Manchas</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="manchas" id="manchas" value="{{ $muestraFisrt->manchas }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold"  onkeyup="MuestraRecepcionCerezas();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="manchas_porcent" id="manchas_porcent" value="{{ $muestraFisrt->manchas_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionCerezas();">
                                </div>
                            </div>

                            <div class="row mb-5">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Precalibre</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="precalibre" id="precalibre"  inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly  onkeyup="MuestraRecepcionCerezas();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="precalibre_porcent" id="precalibre_porcent"  placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionCerezas();">
                                </div>
                            </div>

                            <div class="row mb-5">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Russet</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="russet" id="russet" value="{{ $muestraFisrt->russet }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold"  onkeyup="MuestraRecepcionCerezas();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="russet_porcent" id="russet_porcent" value="{{ $muestraFisrt->russet_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionCerezas();">
                                </div>
                            </div>

                            <div class="row mb-5">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Sutura Completa</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="sutura_completa" id="sutura_completa" value="{{ $muestraFisrt->sutura_completa }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold"  onkeyup="MuestraRecepcionCerezas();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="sutura_completa_porcent" id="sutura_completa_porcent" value="{{ $muestraFisrt->sutura_completa_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionCerezas();">
                                </div>
                            </div>

                            <div class="row mb-5">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Otros Calidad</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="otros_calidad" id="otros_calidad" value="{{ $muestraFisrt->otros_calidad }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold"  onkeyup="MuestraRecepcionCerezas();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="otros_calidad_porcent" id="otros_calidad_porcent" value="{{ $muestraFisrt->otros_calidad_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionCerezas();">
                                </div>
                            </div>

                            <div class="row mb-5">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Descuentos Extras</h5>
                                </div>
                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="descuento_extra" id="descuento_extra" value="{{ $muestraFisrt->descuento_extra }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" onkeyup="MuestraRecepcionCerezas();">
                                </div>
                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="descuento_extra_porcent" id="descuento_extra_porcent" value="{{ $muestraFisrt->descuento_extra_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionCerezas();">
                                </div>
                            </div>

                            <div class="row mb-5">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6"> </div>
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                    <select class="form-select form-select-sm form-select-solid border-secondary" name="descuento_extra_nombre" id="descuento_extra_nombre" aria-label="Select example" onkeyup="MuestraRecepcionCerezas();">
                                        <option value="{{ $muestraFisrt->descuento_extra_nombre }}">{{ $muestraFisrt->descuento_extra_nombre }}</option>
                                        <option value="CALIBRE L" @if ($muestraFisrt->descuento_extra_nombre  == "CALIBRE L") { Selected } @endif>CALIBRE L</option>
                                    </select>
                                </div>
                            </div>


                        </section>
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



                        <section>
                            <div class="row mt-5 mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Ausencia Pedicelo</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="ausencia_pedicelo" id="ausencia_pedicelo" value="{{ $muestraFisrt->ausencia_pedicelo }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold"  onkeyup="MuestraRecepcionCerezas();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="ausencia_pedicelo_porcent" id="ausencia_pedicelo_porcent" value="{{ $muestraFisrt->ausencia_pedicelo_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionCerezas();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Chanchito Blanco</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="chanchito_blanco" id="chanchito_blanco" value="{{ $muestraFisrt->chanchito_blanco }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold"  onkeyup="MuestraRecepcionCerezas();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="chanchito_blanco_porcent" id="chanchito_blanco_porcent" value="{{ $muestraFisrt->chanchito_blanco_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionCerezas();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Daño Insectos</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="dano_insecto" id="dano_insecto" value="{{ $muestraFisrt->dano_insecto }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold"  onkeyup="MuestraRecepcionCerezas();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="dano_insecto_porcent" id="dano_insecto_porcent" value="{{ $muestraFisrt->dano_insecto_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionCerezas();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Daño Pájaros</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="dano_pajaro" id="dano_pajaro" value="{{ $muestraFisrt->dano_pajaro }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold"  onkeyup="MuestraRecepcionCerezas();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="dano_pajaro_porcent" id="dano_pajaro_porcent" value="{{ $muestraFisrt->dano_pajaro_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionCerezas();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Daño Polillas</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="dano_polilla" id="dano_polilla" value="{{ $muestraFisrt->dano_polilla }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold"  onkeyup="MuestraRecepcionCerezas();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="dano_polilla_porcent" id="dano_polilla_porcent" value="{{ $muestraFisrt->dano_polilla_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionCerezas();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Daño Tijeretas</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="dano_tijereta" id="dano_tijereta" value="{{ $muestraFisrt->dano_tijereta }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold"  onkeyup="MuestraRecepcionCerezas();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="dano_tijereta_porcent" id="dano_tijereta_porcent" value="{{ $muestraFisrt->dano_tijereta_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionCerezas();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Daño Trips</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="dano_trips" id="dano_trips" value="{{ $muestraFisrt->dano_trips }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold"  onkeyup="MuestraRecepcionCerezas();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="dano_trips_porcent" id="dano_trips_porcent" value="{{ $muestraFisrt->dano_trips_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionCerezas();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Daño Drosophila</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="dano_drosophila" id="dano_drosophila" value="{{ $muestraFisrt->dano_drosophila }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold"  onkeyup="MuestraRecepcionCerezas();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="dano_drosophila_porcent" id="dano_drosophila_porcent" value="{{ $muestraFisrt->dano_drosophila_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionCerezas();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Deshidratación</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="deshidratacion" id="deshidratacion" value="{{ $muestraFisrt->deshidratacion }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold"  onkeyup="MuestraRecepcionCerezas();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="deshidratacion_porcent" id="deshidratacion_porcent" value="{{ $muestraFisrt->deshidratacion_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionCerezas();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Deshi. Pedicelo</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="deshidratacion_pedicelo" id="deshidratacion_pedicelo" value="{{ $muestraFisrt->deshidratacion_pedicelo }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold"  onkeyup="MuestraRecepcionCerezas();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="deshidratacion_pedicelo_porcent" id="deshidratacion_pedicelo_porcent" value="{{ $muestraFisrt->deshidratacion_pedicelo_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionCerezas();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Escamas</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="escama" id="escama" value="{{ $muestraFisrt->escama }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold"  onkeyup="MuestraRecepcionCerezas();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="escama_porcent" id="escama_porcent" value="{{ $muestraFisrt->escama_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionCerezas();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Blandos</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="blandos" id="blandos" value="{{ $muestraFisrt->blandos }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold"  onkeyup="MuestraRecepcionCerezas();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="blandos_porcent" id="blandos_porcent" value="{{ $muestraFisrt->blandos_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionCerezas();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Heridas Abiertas</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="heridas" id="heridas" value="{{ $muestraFisrt->heridas }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold"  onkeyup="MuestraRecepcionCerezas();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="heridas_porcent" id="heridas_porcent" value="{{ $muestraFisrt->heridas_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionCerezas();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Heridas Cicatrizadas</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="herida_cicatrizada" id="herida_cicatrizada" value="{{ $muestraFisrt->herida_cicatrizada }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold"  onkeyup="MuestraRecepcionCerezas();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="herida_cicatrizada_porcent" id="herida_cicatrizada_porcent" value="{{ $muestraFisrt->herida_cicatrizada_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionCerezas();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Machucones</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="machucon" id="machucon" value="{{ $muestraFisrt->machucon }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold"  onkeyup="MuestraRecepcionCerezas();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="machucon_porcent" id="machucon_porcent" value="{{ $muestraFisrt->machucon_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionCerezas();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Partiduras</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="partiduras" id="partiduras" value="{{ $muestraFisrt->partiduras }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold"  onkeyup="MuestraRecepcionCerezas();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="partiduras_porcent" id="partiduras_porcent" value="{{ $muestraFisrt->partiduras_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionCerezas();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Piel de Lagarto</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="piel_lagarto" id="piel_lagarto" value="{{ $muestraFisrt->piel_lagarto }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold"  onkeyup="MuestraRecepcionCerezas();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="piel_lagarto_porcent" id="piel_lagarto_porcent" value="{{ $muestraFisrt->piel_lagarto_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionCerezas();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Pitting</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="pitting" id="pitting" value="{{ $muestraFisrt->pitting }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold"  onkeyup="MuestraRecepcionCerezas();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="pitting_porcent" id="pitting_porcent" value="{{ $muestraFisrt->pitting_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionCerezas();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Pudrición</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="pudricion" id="pudricion" value="{{ $muestraFisrt->pudricion }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold"  onkeyup="MuestraRecepcionCerezas();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="pudricion_porcent" id="pudricion_porcent" value="{{ $muestraFisrt->pudricion_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionCerezas();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Residuos</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="residuos" id="residuos" value="{{ $muestraFisrt->residuos }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold"  onkeyup="MuestraRecepcionCerezas();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="residuos_porcent" id="residuos_porcent" value="{{ $muestraFisrt->residuos_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionCerezas();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Otros Condición</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="otros_condicion" id="otros_condicion" value="{{ $muestraFisrt->otros_condicion }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold"  onkeyup="MuestraRecepcionCerezas();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="otros_condicion_porcent" id="otros_condicion_porcent" value="{{ $muestraFisrt->otros_condicion_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionCerezas();">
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
                            <input type="hidden" name="sum_calidad" id="sum_calidad" value="{{ $muestraFisrt->sum_calidad }}"  onkeyup="MuestraRecepcionCerezas();">
                            <input type="text" name="sum_calidad_porcent" id="sum_calidad_porcent" value="{{ $muestraFisrt->sum_calidad_porcent }}"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionCerezas();">
                        </div>

                        <div class="col-12 col-md-3 col-lg-3 col-xl-3">
                            <h5 class="fs-7 text-center">Sum. Condición (%)</h5>
                            <input type="hidden" name="sum_condicion" id="sum_condicion" value="{{ $muestraFisrt->sum_condicion }}"  onkeyup="MuestraRecepcionCerezas();">
                            <input type="text" name="sum_condicion_porcent" id="sum_condicion_porcent" value="{{ $muestraFisrt->sum_condicion_porcent }}"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionCerezas();">
                        </div>

                        <div class="col-12 col-md-3 col-lg-3 col-xl-3">
                            <h5 class="fs-7 text-center">Exportable (%)</h5>
                            <input type="hidden" name="exportable" id="exportable" value="{{ $muestraFisrt->exportable }}"  onkeyup="MuestraRecepcionCerezas();">
                            <input type="text" name="exportable_porcent" id="exportable_porcent" value="{{ $muestraFisrt->exportable_porcent }}"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionCerezas();">
                        </div>

                        <div class="col-12 col-md-3 col-lg-3 col-xl-3">
                            <h5 class="fs-7 text-center">Comercial (%)</h5>
                            <input type="hidden" name="comercial" id="comercial" value="{{ $muestraFisrt->comercial }}"  onkeyup="MuestraRecepcionCerezas();">
                            <input type="text" name="comercial_porcent" id="comercial_porcent" value="{{ $muestraFisrt->comercial_porcent }}"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionCerezas();">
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
                        <button type="submit" class="btn outline-2 mt-2" id="btnMuestrasRecepcion" onclick="return confirmForm(event), ValidarComercial(event);">
                            Guardar Información <i class="fa-solid fa-floppy-disk ml-1"></i>
                        </button>
                    </div>
                </div>



            </form>
        </div>
    </div>

</section>


