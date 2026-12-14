<!--Defectos Inspección-->
<section class="mt-3">
    <div class="card no-border shadow">
        <div class="card-body">
            <form action="{{ route('dagen.recepciones.samples.update', $recepciones->id) }}" class="Registro-update" method="POST">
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
                                    <input type="text" name="peso_muestra" id="peso_muestra" inputmode="numeric" value="{{ $muestraFisrt->peso_muestra }}"  class="form-control form-control-sm form-control-solid  SPC" onkeyup="MuestraRecepcionDagen();">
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
                                    <h5 class="fs-7">Fondo Verde</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="fondo_verde" id="fondo_verde" value="{{ $muestraFisrt->fondo_verde }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold"  onkeyup="MuestraRecepcionDagen();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="fondo_verde_porcent" id="fondo_verde_porcent" value="{{ $muestraFisrt->fondo_verde_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionDagen();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Cuerudo Severo</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="cuerudo_severo" id="cuerudo_severo" value="{{ $muestraFisrt->cuerudo_severo }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionDagen();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="cuerudo_severo_porcent" id="cuerudo_severo_porcent" value="{{ $muestraFisrt->cuerudo_severo_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionDagen();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Falta Cubrimiento</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="falta_cubrimiento" id="falta_cubrimiento" value="{{ $muestraFisrt->falta_cubrimiento }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionDagen();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="falta_cubrimiento_porcent" id="falta_cubrimiento_porcent" value="{{ $muestraFisrt->falta_cubrimiento_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionDagen();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Deformes</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="deformes" id="deformes" value="{{ $muestraFisrt->deformes }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionDagen();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="deformes_porcent" id="deformes_porcent" value="{{ $muestraFisrt->deformes_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionDagen();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Frutos Dobles</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="dobles" id="dobles" value="{{ $muestraFisrt->dobles }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionDagen();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="dobles_porcent" id="dobles_porcent" value="{{ $muestraFisrt->dobles_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionDagen();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Manchas</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="manchas" id="manchas" value="{{ $muestraFisrt->manchas }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionDagen();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="manchas_porcent" id="manchas_porcent" value="{{ $muestraFisrt->manchas_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionDagen();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Roce</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="roce" id="roce" value="{{ $muestraFisrt->roce }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionDagen();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="roce_porcent" id="roce_porcent" value="{{ $muestraFisrt->roce_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionDagen();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Golpe de Sol</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="golpe_sol" id="golpe_sol" value="{{ $muestraFisrt->golpe_sol }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionDagen();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="golpe_sol_porcent" id="golpe_sol_porcent" value="{{ $muestraFisrt->golpe_sol_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionDagen();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Russet</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="russet" id="russet" value="{{ $muestraFisrt->russet }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionDagen();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="russet_porcent" id="russet_porcent" value="{{ $muestraFisrt->russet_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionDagen();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Pre Calibre</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="pre_calibre" id="pre_calibre" value="{{ $muestraFisrt->pre_calibre }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionDagen();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="pre_calibre_porcent" id="pre_calibre_porcent" value="{{ $muestraFisrt->pre_calibre_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly readonly onkeyup="MuestraRecepcionDagen();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Goma Externa</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="goma_externa" id="goma_externa" value="{{ $muestraFisrt->goma_externa }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionDagen();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="goma_externa_porcent" id="goma_externa_porcent" value="{{ $muestraFisrt->goma_externa_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionDagen();">
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Otros Calidad</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="otros_calidad" id="otros_calidad" value="{{ $muestraFisrt->otros_calidad }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionDagen();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="otros_calidad_porcent" id="otros_calidad_porcent" value="{{ $muestraFisrt->otros_calidad_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionDagen();">
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Descuentos Extras</h5>
                                </div>
                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="descuento_extra" id="descuento_extra" value="{{ $muestraFisrt->descuento_extra }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionCarozos();">
                                </div>
                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="descuento_extra_porcent" id="descuento_extra_porcent" value="{{ $muestraFisrt->descuento_extra_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionCarozos();">
                                </div>
                            </div>


                            <div class="row mb-4">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6"> </div>
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                    <input type="text" name="descuento_extra_nombre" id="descuento_extra_nombre" value="{{ $muestraFisrt->descuento_extra_nombre }}"  class="form-control form-control-sm form-control-solid text-center text-uppercase" onkeyup="MuestraRecepcionCarozos();">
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
                                    <h5 class="fs-7">Ausencia Pedúnculo</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="ausencia_pedunculo" id="ausencia_pedunculo" value="{{ $muestraFisrt->ausencia_pedunculo }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionDagen();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="ausencia_pedunculo_porcent" id="ausencia_pedunculo_porcent" value="{{ $muestraFisrt->ausencia_pedunculo_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionDagen();">
                                </div>
                            </div>

                            <div class="row mt-5 mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Chanchito Blanco</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="chanchito_blanco" id="chanchito_blanco" value="{{ $muestraFisrt->chanchito_blanco }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionDagen();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="chanchito_blanco_porcent" id="chanchito_blanco_porcent" value="{{ $muestraFisrt->chanchito_blanco_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionDagen();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Daño Polilla</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="dano_polilla" id="dano_polilla" value="{{ $muestraFisrt->dano_polilla }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionDagen();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="dano_polilla_porcent" id="dano_polilla_porcent" value="{{ $muestraFisrt->dano_polilla_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionDagen();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Fruto Deshidratado</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="deshidratacion" id="deshidratacion" value="{{ $muestraFisrt->deshidratacion }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionDagen();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="deshidratacion_porcent" id="deshidratacion_porcent" value="{{ $muestraFisrt->deshidratacion_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionDagen();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Desgarro peduncular</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="desgarro_peduncular" id="desgarro_peduncular" value="{{ $muestraFisrt->desgarro_peduncular }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionDagen();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="desgarro_peduncular_porcent" id="desgarro_peduncular_porcent" value="{{ $muestraFisrt->desgarro_peduncular_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionDagen();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Escama S. José</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="escama_san_jose" id="escama_san_jose" value="{{ $muestraFisrt->escama_san_jose }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionDagen();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="escama_san_jose_porcent" id="escama_san_jose_porcent" value="{{ $muestraFisrt->escama_san_jose_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionDagen();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Sobremadurez</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="sobremadurez" id="sobremadurez" value="{{ $muestraFisrt->sobremadurez }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionDagen();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="sobremadurez_porcent" id="sobremadurez_porcent" value="{{ $muestraFisrt->sobremadurez_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionDagen();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Frutos Blandos</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="fruta_blanda" id="fruta_blanda" value="{{ $muestraFisrt->fruta_blanda }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionDagen();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="fruta_blanda_porcent" id="fruta_blanda_porcent" value="{{ $muestraFisrt->fruta_blanda_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionDagen();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Partiduras</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="partidura" id="partidura" value="{{ $muestraFisrt->partidura }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionDagen();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="partidura_porcent" id="partidura_porcent" value="{{ $muestraFisrt->partidura_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionDagen();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Sutura Abierta</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="sutura_abierta" id="sutura_abierta" value="{{ $muestraFisrt->sutura_abierta }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionDagen();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="sutura_abierta_porcent" id="sutura_abierta_porcent" value="{{ $muestraFisrt->sutura_abierta_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionDagen();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Heridas Abiertas</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="herida_abierta" id="herida_abierta" value="{{ $muestraFisrt->herida_abierta }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionDagen();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="herida_abierta_porcent" id="herida_abierta_porcent" value="{{ $muestraFisrt->herida_abierta_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionDagen();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Heridas Cicatrizada</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="herida_cicatrizada" id="herida_cicatrizada" value="{{ $muestraFisrt->herida_cicatrizada }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionDagen();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="herida_cicatrizada_porcent" id="herida_cicatrizada_porcent" value="{{ $muestraFisrt->herida_cicatrizada_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionDagen();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Machucones</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="machucon" id="machucon" value="{{ $muestraFisrt->machucon }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionDagen();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="machucon_porcent" id="machucon_porcent" value="{{ $muestraFisrt->machucon_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionDagen();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Pudrición</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="pudricion" id="pudricion" value="{{ $muestraFisrt->pudricion }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionDagen();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="pudricion_porcent" id="pudricion_porcent" value="{{ $muestraFisrt->pudricion_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionDagen();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Residuos</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="residuo" id="residuo" value="{{ $muestraFisrt->residuo }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionDagen();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="residuo_porcent" id="residuo_porcent" value="{{ $muestraFisrt->residuo_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionDagen();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Hombros Blandos</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="hombros_blandos" id="hombros_blandos" value="{{ $muestraFisrt->hombros_blandos }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionDagen();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="hombros_blandos_porcent" id="hombros_blandos_porcent" value="{{ $muestraFisrt->hombros_blandos_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionDagen();">
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Quemado de Sol</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="quemado_sol" id="quemado_sol" value="{{ $muestraFisrt->quemado_sol }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionDagen();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="quemado_sol_porcent" id="quemado_sol_porcent" value="{{ $muestraFisrt->quemado_sol_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionDagen();">
                                </div>
                            </div>


                            <div class="row mb-7">
                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                    <h5 class="fs-7">Otros Condición</h5>
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="otros_condicion" id="otros_condicion" value="{{ $muestraFisrt->otros_condicion }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionDagen();">
                                </div>

                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                    <input type="text" name="otros_condicion_porcent" id="otros_condicion_porcent" value="{{ $muestraFisrt->otros_condicion_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionDagen();">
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
                            <input type="hidden" name="sum_calidad" id="sum_calidad" value="{{ $muestraFisrt->sum_calidad }}"  onkeyup="MuestraRecepcionDagen();">
                            <input type="text" name="sum_calidad_porcent" id="sum_calidad_porcent" value="{{ $muestraFisrt->sum_calidad_porcent }}"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionDagen();">
                        </div>

                        <div class="col-12 col-md-3 col-lg-3 col-xl-3">
                            <h5 class="fs-7 text-center">Sum. Condición (%)</h5>
                            <input type="hidden" name="sum_condicion" id="sum_condicion" value="{{ $muestraFisrt->sum_condicion }}"  onkeyup="MuestraRecepcionDagen();">
                            <input type="text" name="sum_condicion_porcent" id="sum_condicion_porcent" value="{{ $muestraFisrt->sum_condicion_porcent }}"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionDagen();">
                        </div>

                        <div class="col-12 col-md-3 col-lg-3 col-xl-3">
                            <h5 class="fs-7 text-center">Exportable (%)</h5>
                            <input type="hidden" name="exportable" id="exportable" value="{{ $muestraFisrt->exportable }}"  onkeyup="MuestraRecepcionDagen();">
                            <input type="text" name="exportable_porcent" id="exportable_porcent" value="{{ $muestraFisrt->exportable_porcent }}"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionDagen();">
                        </div>

                        <div class="col-12 col-md-3 col-lg-3 col-xl-3">
                            <h5 class="fs-7 text-center">Comercial (%)</h5>
                            <input type="hidden" name="comercial" id="comercial" value="{{ $muestraFisrt->comercial }}"  onkeyup="MuestraRecepcionDagen();">
                            <input type="text" name="comercial_porcent" id="comercial_porcent" value="{{ $muestraFisrt->comercial_porcent }}"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionDagen();">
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


