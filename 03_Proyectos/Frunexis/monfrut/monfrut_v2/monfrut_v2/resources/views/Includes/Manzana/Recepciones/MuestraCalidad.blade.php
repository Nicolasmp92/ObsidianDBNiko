<!--Muestra-->
<section class="mt-3">
    <div class="card no-border shadow">
        <div class="card-body">

            <!--Defectos Inspección-->
            <section>
                <form action="{{ route('manzana.recepciones.samples.update', $recepciones->id) }}" class="Registro-update" method="POST">
                    @csrf
                    @method('PUT')


                    <div class="row">
                        <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                            <div class="row">
                                <div class="col-12 col-md-4 col-lg-3 col-xl-3">
                                    <div class="form-group">
                                        <div class="d-flex">
                                            <h5 class="fs-6" id="label_frutos">N° Frutos de Muestra</h5>
                                        </div>
                                        <input type="text" name="frutos_muestra" id="frutos_muestra" inputmode="numeric" value="{{ $muestraFisrt->frutos_muestra }}"  class="form-control form-control-sm form-control-solid  SPC" onkeyup="MuestraRecepcionManzana();">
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
                                    <span class="svg-icon svg-icon-2 svg-icon-success">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                    <h5 class="ml-3 fs-6">Defectos de Calidad</h5>
                                </div>
                                <div style="width: 80%" class="separator separator-dotted border-secondary"></div>
                            </div>

                            <!--Defectos de Calidad-->
                            <section>
                                <div class="row mt-5 mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Coloración Blanca</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="coloracion_blanca" id="coloracion_blanca" value="{{ $muestraFisrt->coloracion_blanca }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold"  onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="coloracion_blanca_porcent" id="coloracion_blanca_porcent" value="{{ $muestraFisrt->coloracion_blanca_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Coloración Rojiza</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="coloracion_rojiza" id="coloracion_rojiza" value="{{ $muestraFisrt->coloracion_rojiza }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="coloracion_rojiza_porcent" id="coloracion_rojiza_porcent" value="{{ $muestraFisrt->coloracion_rojiza_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Corcho</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="corcho" id="corcho" value="{{ $muestraFisrt->corcho }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="corcho_porcent" id="corcho_porcent" value="{{ $muestraFisrt->corcho_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Daño Granizo</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="dano_granizo" id="dano_granizo" value="{{ $muestraFisrt->dano_granizo }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="dano_granizo_porcent" id="dano_granizo_porcent" value="{{ $muestraFisrt->dano_granizo_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Daño Helada</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="dano_helada" id="dano_helada" value="{{ $muestraFisrt->dano_helada }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="dano_helada_porcent" id="dano_helada_porcent" value="{{ $muestraFisrt->dano_helada_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Falta Color</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="falta_color" id="falta_color" value="{{ $muestraFisrt->falta_color }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="falta_color_porcent" id="falta_color_porcent" value="{{ $muestraFisrt->falta_color_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Deformes</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="deformes" id="deformes" value="{{ $muestraFisrt->deformes }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="deformes_porcent" id="deformes_porcent" value="{{ $muestraFisrt->deformes_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Golpe de Sol (Leve)</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="golpe_sol" id="golpe_sol" value="{{ $muestraFisrt->golpe_sol }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="golpe_sol_porcent" id="golpe_sol_porcent" value="{{ $muestraFisrt->golpe_sol_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Golpe de Sol (Severo)</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="golpe_sol_severo" id="golpe_sol_severo" value="{{ $muestraFisrt->golpe_sol_severo }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="golpe_sol_severo_porcent" id="golpe_sol_severo_porcent" value="{{ $muestraFisrt->golpe_sol_severo_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Infiltración</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="infiltracion" id="infiltracion" value="{{ $muestraFisrt->infiltracion }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="infiltracion_porcent" id="infiltracion_porcent" value="{{ $muestraFisrt->infiltracion_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Manchas</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="manchas" id="manchas" value="{{ $muestraFisrt->manchas }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="manchas_porcent" id="manchas_porcent" value="{{ $muestraFisrt->manchas_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Pre Calibre</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="precalibre" id="precalibre" value="{{ $muestraFisrt->precalibre }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="precalibre_porcent" id="precalibre_porcent" value="{{ $muestraFisrt->precalibre_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Ramaleo</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="ramaleo" id="ramaleo" value="{{ $muestraFisrt->ramaleo }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="ramaleo_porcent" id="ramaleo_porcent" value="{{ $muestraFisrt->ramaleo_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Roce</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="roce" id="roce" value="{{ $muestraFisrt->roce }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="roce_porcent" id="roce_porcent" value="{{ $muestraFisrt->roce_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Russet Peduncular</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="russet_peduncular" id="russet_peduncular" value="{{ $muestraFisrt->russet_peduncular }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="russet_peduncular_porcent" id="russet_peduncular_porcent" value="{{ $muestraFisrt->russet_peduncular_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Russet Superficial</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="russet_superficial" id="russet_superficial" value="{{ $muestraFisrt->russet_superficial }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="russet_superficial_porcent" id="russet_superficial_porcent" value="{{ $muestraFisrt->russet_superficial_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Venturia</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="venturia" id="venturia" value="{{ $muestraFisrt->venturia }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="venturia_porcent" id="venturia_porcent" value="{{ $muestraFisrt->venturia_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-4">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Otros Calidad</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="otros_calidad" id="otros_calidad" value="{{ $muestraFisrt->otros_calidad }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="otros_calidad_porcent" id="otros_calidad_porcent" value="{{ $muestraFisrt->otros_calidad_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>
                            </section>
                            <br>


                            <!--Categorías-->
                            <section class="mt-5">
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
                                        <h5 class="ml-3 fs-7"><b>Categorías Muestra</b></h5>
                                    </div>
                                    <div style="width: 80%" class="separator separator-dotted border-secondary"></div>
                                </div>
                                <br>


                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Choice</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="choice" id="choice" value="{{ $muestraFisrt->choice }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="choice_porcent" id="choice_porcent" value="{{ $muestraFisrt->choice_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Fancy</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="fancy" id="fancy" value="{{ $muestraFisrt->fancy }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="fancy_porcent" id="fancy_porcent" value="{{ $muestraFisrt->fancy_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Extra Fancy</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="extra_fancy" id="extra_fancy" value="{{ $muestraFisrt->extra_fancy }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="extra_fancy_porcent" id="extra_fancy_porcent" value="{{ $muestraFisrt->extra_fancy_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Premium</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="premium" id="premium" value="{{ $muestraFisrt->premium }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="premium_porcent" id="premium_porcent" value="{{ $muestraFisrt->premium_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Cripps Pink</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="cripps_pink" id="cripps_pink" value="{{ $muestraFisrt->cripps_pink }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="cripps_pink_porcent" id="cripps_pink_porcent" value="{{ $muestraFisrt->cripps_pink_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Pink Lady</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="pink_lady" id="pink_lady" value="{{ $muestraFisrt->pink_lady }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="pink_lady_porcent" id="pink_lady_porcent" value="{{ $muestraFisrt->pink_lady_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Totales Categorías</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="totales_categoria" id="totales_categoria" value="{{ $muestraFisrt->totales_categoria }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="totales_categoria_porcent" id="totales_categoria_porcent" value="{{ $muestraFisrt->totales_categoria_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>
                            </section>
                        </div>



                       <!--CONDICION-->
                       <div class="col-12 col-md-6 col-lg-6 col-xl-6">

                            <div class="row">
                                <div class="d-flex">
                                    <span class="svg-icon svg-icon-2 svg-icon-success">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                    <h5 class="ml-3 fs-6">Defectos de Condición</h5>
                                </div>
                                <div style="width: 80%" class="separator separator-dotted border-secondary"></div>
                            </div>



                            <section>
                                <div class="row mt-5 mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Bitter Pit</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="bitter_pit" id="bitter_pit" value="{{ $muestraFisrt->bitter_pit }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="bitter_pit_porcent" id="bitter_pit_porcent" value="{{ $muestraFisrt->bitter_pit_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Chanchito Blanco</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="chanchito_blanco" id="chanchito_blanco" value="{{ $muestraFisrt->chanchito_blanco }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="chanchito_blanco_porcent" id="chanchito_blanco_porcent" value="{{ $muestraFisrt->chanchito_blanco_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Corazon Acuoso</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="corazon_acuoso" id="corazon_acuoso" value="{{ $muestraFisrt->corazon_acuoso }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="corazon_acuoso_porcent" id="corazon_acuoso_porcent" value="{{ $muestraFisrt->corazon_acuoso_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Corazon Mohoso</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="corazon_mohoso" id="corazon_mohoso" value="{{ $muestraFisrt->corazon_mohoso }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="corazon_mohoso_porcent" id="corazon_mohoso_porcent" value="{{ $muestraFisrt->corazon_mohoso_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Daño Polilla</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="dano_polilla" id="dano_polilla" value="{{ $muestraFisrt->dano_polilla }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="dano_polilla_porcent" id="dano_polilla_porcent" value="{{ $muestraFisrt->dano_polilla_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Desgarro peduncular</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="desgarro_peduncular" id="desgarro_peduncular" value="{{ $muestraFisrt->desgarro_peduncular }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="desgarro_peduncular_porcent" id="desgarro_peduncular_porcent" value="{{ $muestraFisrt->desgarro_peduncular_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Fruto Deshidratado</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="deshidratacion_fruto" id="deshidratacion_fruto" value="{{ $muestraFisrt->deshidratacion_fruto }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="deshidratacion_fruto_porcent" id="deshidratacion_fruto_porcent" value="{{ $muestraFisrt->deshidratacion_fruto_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Escaldado Superficial</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="escaldado_superficial" id="escaldado_superficial" value="{{ $muestraFisrt->escaldado_superficial }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="escaldado_superficial_porcent" id="escaldado_superficial_porcent" value="{{ $muestraFisrt->escaldado_superficial_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Escama S. José</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="escama_san_jose" id="escama_san_jose" value="{{ $muestraFisrt->escama_san_jose }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="escama_san_jose_porcent" id="escama_san_jose_porcent" value="{{ $muestraFisrt->escama_san_jose_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Grietas Checking</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="grietas_checking" id="grietas_checking" value="{{ $muestraFisrt->grietas_checking }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="grietas_checking_porcent" id="grietas_checking_porcent" value="{{ $muestraFisrt->grietas_checking_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Grietas Cracking</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="grietas_cracking" id="grietas_cracking" value="{{ $muestraFisrt->grietas_cracking }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="grietas_cracking_porcent" id="grietas_cracking_porcent" value="{{ $muestraFisrt->grietas_cracking_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Grietas Flecking</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="grietas_flecking" id="grietas_flecking" value="{{ $muestraFisrt->grietas_flecking }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="grietas_flecking_porcent" id="grietas_flecking_porcent" value="{{ $muestraFisrt->grietas_flecking_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Heridas Peduncular</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="herida_peduncular" id="herida_peduncular" value="{{ $muestraFisrt->herida_peduncular }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="herida_peduncular_porcent" id="herida_peduncular_porcent" value="{{ $muestraFisrt->herida_peduncular_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Heridas Abiertas</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="herida_abierta" id="herida_abierta" value="{{ $muestraFisrt->herida_abierta }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="herida_abierta_porcent" id="herida_abierta_porcent" value="{{ $muestraFisrt->herida_abierta_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Herida Cicatrizada</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="herida_cicatrizada" id="herida_cicatrizada" value="{{ $muestraFisrt->herida_cicatrizada }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="herida_cicatrizada_porcent" id="herida_cicatrizada_porcent" value="{{ $muestraFisrt->herida_cicatrizada_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Machucones</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="machucon" id="machucon" value="{{ $muestraFisrt->machucon }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="machucon_porcent" id="machucon_porcent" value="{{ $muestraFisrt->machucon_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Lenticelosis</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="lenticelosis" id="lenticelosis" value="{{ $muestraFisrt->lenticelosis }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="lenticelosis_porcent" id="lenticelosis_porcent" value="{{ $muestraFisrt->lenticelosis_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Pardeamiento Interno</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="pardeamiento_interno" id="pardeamiento_interno" value="{{ $muestraFisrt->pardeamiento_interno }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="pardeamiento_interno_porcent" id="pardeamiento_interno_porcent" value="{{ $muestraFisrt->pardeamiento_interno_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Partidura Peduncular</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="partidura_peduncular" id="partidura_peduncular" value="{{ $muestraFisrt->partidura_peduncular }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="partidura_peduncular_porcent" id="partidura_peduncular_porcent" value="{{ $muestraFisrt->partidura_peduncular_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Pudrición</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="pudriciones" id="pudriciones" value="{{ $muestraFisrt->pudriciones }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="pudriciones_porcent" id="pudriciones_porcent" value="{{ $muestraFisrt->pudriciones_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Pulgon Lanigero</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="pulgon_lanigero" id="pulgon_lanigero" value="{{ $muestraFisrt->pulgon_lanigero }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="pulgon_lanigero_porcent" id="pulgon_lanigero_porcent" value="{{ $muestraFisrt->pulgon_lanigero_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Quemadura de Sol</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="quemadura_sol" id="quemadura_sol" value="{{ $muestraFisrt->quemadura_sol }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="quemadura_sol_porcent" id="quemadura_sol_porcent" value="{{ $muestraFisrt->quemadura_sol_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Residuos Quimicos</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="residuos_quimicos" id="residuos_quimicos" value="{{ $muestraFisrt->residuos_quimicos }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="residuos_quimicos_porcent" id="residuos_quimicos_porcent" value="{{ $muestraFisrt->residuos_quimicos_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Sobremadurez</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="sobremadurez" id="sobremadurez" value="{{ $muestraFisrt->sobremadurez }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="sobremadurez_porcent" id="sobremadurez_porcent" value="{{ $muestraFisrt->sobremadurez_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Daño Tijera</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="dano_tijera" id="dano_tijera" value="{{ $muestraFisrt->dano_tijera }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="dano_tijera_porcent" id="dano_tijera_porcent" value="{{ $muestraFisrt->dano_tijera_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Partidura Calicinal</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="partidura_calicinal" id="partidura_calicinal" value="{{ $muestraFisrt->partidura_calicinal }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="partidura_calicinal_porcent" id="partidura_calicinal_porcent" value="{{ $muestraFisrt->partidura_calicinal_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                                    </div>
                                </div>


                                <div class="row mb-7">
                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                        <h5 class="fs-7">Otros Condición</h5>
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="otros_condicion" id="otros_condicion" value="{{ $muestraFisrt->otros_condicion }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraRecepcionManzana();">
                                    </div>

                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                        <input type="text" name="otros_condicion_porcent" id="otros_condicion_porcent" value="{{ $muestraFisrt->otros_condicion_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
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
                                <h5 class="fs-6 text-center">Sum. Calidad (%)</h5>
                                <input type="text" name="sum_calidad" id="sum_calidad" value="{{ $muestraFisrt->sum_calidad }}"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                            </div>

                            <div class="col-12 col-md-3 col-lg-3 col-xl-3">
                                <h5 class="fs-6 text-center">Sum. Condición (%)</h5>
                                <input type="text" name="sum_condicion" id="sum_condicion" value="{{ $muestraFisrt->sum_condicion }}"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                            </div>

                            <div class="col-12 col-md-3 col-lg-3 col-xl-3">
                                <h5 class="fs-6 text-center">Exportable (%)</h5>
                                 <input type="text" name="exportable" id="exportable" value="{{ $muestraFisrt->exportable }}"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                            </div>

                            <div class="col-12 col-md-3 col-lg-3 col-xl-3">
                                <h5 class="fs-6 text-center">Comercial (%)</h5>
                                <input type="text" name="comercial" id="comercial" value="{{ $muestraFisrt->comercial }}"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraRecepcionManzana();">
                            </div>
                        </div>
                    </div>
                    <br>

                    <div class="row mt-3">
                        <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                            <div class="d-flex">
                                <span class="svg-icon svg-icon-2 svg-icon-success">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                    <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                    <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                    <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                    </svg>
                                </span>

                                <h5 class="ml-3 fs-6">Observaciones</h5>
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
                            <button type="submit" class="btn outline-2 mt-2" id="btnMuestrasRecepcion" onclick="return confirmForm(event), confirmCategorias(event);">
                                Guardar Información <i class="fa-solid fa-floppy-disk ml-1"></i>
                            </button>
                        </div>
                    </div>



                </form>
            </section>

        </div>
    </div>
</section>

