    <!--Muestra-->
    <section class="mt-3">
        <!--Defectos Inspección-->
        <section>
            <form action="{{ route('nueces.preEmbarques.samples.update', $preEmbarques->id) }}" class="Registro-update" method="POST">
                @csrf
                @method('PUT')


                <div class="row">
                    <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                        <div class="row">
                            <div class="col-6 col-sm-6 col-md-2 col-lg-3 col-xl-2 mb-2">
                                <div class="form-group">
                                    <div class="d-flex">
                                        <h5 class="fs-7" id="label_frutos_muestras">Frutos Muestra</h5>
                                    </div>
                                    <input type="text" name="frutos_muestras" id="frutos_muestras" inputmode="numeric" value="{{ $muestraFisrt->frutos_muestras }}"  class="form-control form-control-sm form-control-solid  SPC" onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-2 col-lg-3 col-xl-2 mb-2">
                                <div class="form-group">
                                    <div class="d-flex">
                                        <h5 class="fs-7">% Humedad</h5>
                                    </div>
                                    <input type="text" name="humedad_1" id="humedad_1" inputmode="numeric" value="{{ $muestraFisrt->humedad_1 }}"  class="form-control form-control-sm form-control-solid  SC" onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                            </div>

                             <div class="col-6 col-sm-6 col-md-2 col-lg-3 col-xl-2 mb-2">
                                <div class="form-group">
                                    <div class="d-flex">
                                        <h5 class="fs-7">Calibre</h5>
                                    </div>
                                    <select class="form-select form-select-sm form-select-solid border-secondary" name="calibre" id="calibre" aria-label="Select example" required="">
                                        <option value="{{ $muestraFisrt->calibre }}">{{ $muestraFisrt->calibre }}</option>
                                        @foreach ($calibres as $item)
                                            @if ($item->nombre != $muestraFisrt->calibre)
                                                <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-2 col-lg-3 col-xl-2 mb-2">
                                <div class="form-group">
                                    <div class="d-flex">
                                        <h5 class="fs-7">Peso Frutos</h5>
                                    </div>
                                    <input type="text" name="peso_muestra" id="peso_muestra" inputmode="numeric" value="{{ $muestraFisrt->peso_muestra }}"  class="form-control form-control-sm form-control-solid  SC" onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-2 col-lg-3 col-xl-2 mb-2">
                                <div class="form-group">
                                    <div class="d-flex">
                                        <h5 class="fs-7">Peso Semillas</h5>
                                    </div>
                                    <input type="text" name="peso_semillas" id="peso_semillas" inputmode="numeric" value="{{ $muestraFisrt->peso_semillas }}"  class="form-control form-control-sm form-control-solid  SC" onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-2 col-lg-3 col-xl-2 mb-2">
                                <div class="form-group">
                                    <div class="d-flex">
                                        {{-- <h5 class="fs-7">Peso M. Calibres</h5> --}}
                                    </div>
                                    <input type="hidden" name="peso_muestra_calibres" id="peso_muestra_calibres" inputmode="numeric" value="{{ $muestraFisrt->peso_muestra_calibres }}"  class="form-control form-control-sm form-control-solid  SC" onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                            </div>

                            <div class="col-6 col-sm-6 col-md-2 col-lg-3 col-xl-2 mb-2">
                                <div class="form-group">
                                    <div class="d-flex">
                                        {{-- <h5 class="fs-7">% Humedad 2</h5> --}}
                                    </div>
                                    <input type="hidden" name="humedad_2" id="humedad_2" inputmode="numeric" value="{{ $muestraFisrt->humedad_2 }}"  class="form-control form-control-sm form-control-solid  SC" onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <br>


                <!--Input Hidden-->
                <input type="hidden" name="muestra_id" value="{{ $muestraFisrt->id }}">


                <!--DEFECTOS-->
                <div class="row mt-2">

                    <!--EXTERNOS-->
                    <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-5">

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
                                <h5 class="ml-3 fs-8"><b>ANALISIS EXTERNO/SHELL DAMAGE (CÁSCARA)</b></h5>
                            </div>
                            <div style="width: 80%" class="separator separator-dotted border-secondary"></div>
                        </div>



                        <section>
                            <div class="row mb-3 mt-5">
                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 d-flex align-items-center">
                                    <h5 class="fs-7">Casco Abierto</h5>
                                </div>

                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="casco_abierto_externo" id="casco_abierto_externo" value="{{ $muestraFisrt->casco_abierto_externo }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="casco_abierto_externo_porcent" id="casco_abierto_externo_porcent" value="{{ $muestraFisrt->casco_abierto_externo_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly  onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 d-flex align-items-center">
                                    <h5 class="fs-7">Nuez Quebrada</h5>
                                </div>

                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="nuez_quebrada_externo" id="nuez_quebrada_externo" value="{{ $muestraFisrt->nuez_quebrada_externo }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="nuez_quebrada_externo_porcent" id="nuez_quebrada_externo_porcent" value="{{ $muestraFisrt->nuez_quebrada_externo_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly  onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 d-flex align-items-center">
                                    <h5 class="fs-7">Nuez Trizada</h5>
                                </div>

                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="nuez_trizada_externo" id="nuez_trizada_externo" value="{{ $muestraFisrt->nuez_trizada_externo }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="nuez_trizada_externo_porcent" id="nuez_trizada_externo_porcent" value="{{ $muestraFisrt->nuez_trizada_externo_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly  onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 d-flex align-items-center">
                                    <h5 class="fs-7">Nuez Partida</h5>
                                </div>

                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="nuez_partida_externo" id="nuez_partida_externo" value="{{ $muestraFisrt->nuez_partida_externo }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="nuez_partida_externo_porcent" id="nuez_partida_externo_porcent" value="{{ $muestraFisrt->nuez_partida_externo_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly  onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 d-flex align-items-center">
                                    <h5 class="fs-7">Pelón Adherido</h5>
                                </div>

                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="pelon_adherido_externo" id="pelon_adherido_externo" value="{{ $muestraFisrt->pelon_adherido_externo }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="pelon_adherido_externo_porcent" id="pelon_adherido_externo_porcent" value="{{ $muestraFisrt->pelon_adherido_externo_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly  onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 d-flex align-items-center">
                                    <h5 class="fs-7">Manchas Leves</h5>
                                </div>

                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="machas_leves_externo" id="machas_leves_externo" value="{{ $muestraFisrt->machas_leves_externo }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="machas_leves_externo_porcent" id="machas_leves_externo_porcent" value="{{ $muestraFisrt->machas_leves_externo_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly  onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 d-flex align-items-center">
                                    <h5 class="fs-7">Manchas Graves</h5>
                                </div>

                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="manchas_graves_externo" id="manchas_graves_externo" value="{{ $muestraFisrt->manchas_graves_externo }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="manchas_graves_externo_porcent" id="manchas_graves_externo_porcent" value="{{ $muestraFisrt->manchas_graves_externo_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly  onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 d-flex align-items-center">
                                    <h5 class="fs-7">Cáscara Imperfecta</h5>
                                </div>

                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="cascara_imperfecta_externo" id="cascara_imperfecta_externo" value="{{ $muestraFisrt->cascara_imperfecta_externo }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="cascara_imperfecta_externo_porcent" id="cascara_imperfecta_externo_porcent" value="{{ $muestraFisrt->cascara_imperfecta_externo_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly  onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 d-flex align-items-center">
                                    <h5 class="fs-7">Mancha Dorada Leve</h5>
                                </div>

                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="mancha_dorada_leve_externo" id="mancha_dorada_leve_externo" value="{{ $muestraFisrt->mancha_dorada_leve_externo }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="mancha_dorada_leve_externo_porcent" id="mancha_dorada_leve_externo_porcent" value="{{ $muestraFisrt->mancha_dorada_leve_externo_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly  onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 d-flex align-items-center">
                                    <h5 class="fs-7">Mancha Dorada Severo</h5>
                                </div>

                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="mancha_dorada_severo_externo" id="mancha_dorada_severo_externo" value="{{ $muestraFisrt->mancha_dorada_severo_externo }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="mancha_dorada_severo_externo_porcent" id="mancha_dorada_severo_externo_porcent" value="{{ $muestraFisrt->mancha_dorada_severo_externo_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly  onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 d-flex align-items-center">
                                    <h5 class="fs-7">Otros Externos</h5>
                                </div>

                                <div class="col-6 col-md-4 col-lg-3 col-xl-4">
                                    <input type="text" name="otros_externo" id="otros_externo" value="{{ $muestraFisrt->otros_externo }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="otros_externo_porcent" id="otros_externo_porcent" value="{{ $muestraFisrt->otros_externo_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly  onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 d-flex align-items-center">
                                    <h5 class="fs-7">Unidades NCC/KG</h5>
                                </div>

                                <div class="col-12 col-md-8 col-lg-8 col-xl-8">
                                    <input type="text" name="unidades_ncc_kg" id="unidades_ncc_kg" value="{{ $muestraFisrt->unidades_ncc_kg }}" inputmode="numeric"   class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                            </div>
                        </section>
                    </div>

                    <!--INTERNOS-->
                    <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-5">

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
                                <h5 class="ml-3 fs-8"><b>ANALISIS INTERNO/SEED DAMAGE (SEMILLA)</b></h5>
                            </div>
                            <div style="width: 80%" class="separator separator-dotted border-secondary"></div>
                        </div>



                        <section>
                            <div class="row mb-3 mt-5">
                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 d-flex align-items-center">
                                    <h5 class="fs-7">Daño Insectos</h5>
                                </div>

                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="dano_insectos_interno" id="dano_insectos_interno" value="{{ $muestraFisrt->dano_insectos_interno }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="dano_insectos_interno_porcent" id="dano_insectos_interno_porcent" value="{{ $muestraFisrt->dano_insectos_interno_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly  onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 d-flex align-items-center">
                                    <h5 class="fs-7">Hongo Activo</h5>
                                </div>

                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="hongo_activo_interno" id="hongo_activo_interno" value="{{ $muestraFisrt->hongo_activo_interno }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="hongo_activo_interno_porcent" id="hongo_activo_interno_porcent" value="{{ $muestraFisrt->hongo_activo_interno_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly  onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 d-flex align-items-center">
                                    <h5 class="fs-7">Hongo Inactivo</h5>
                                </div>

                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="hongo_inactivo_interno" id="hongo_inactivo_interno" value="{{ $muestraFisrt->hongo_inactivo_interno }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="hongo_inactivo_interno_porcent" id="hongo_inactivo_interno_porcent" value="{{ $muestraFisrt->hongo_inactivo_interno_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly  onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 d-flex align-items-center">
                                    <h5 class="fs-7">Resecas Leves</h5>
                                </div>

                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="resecas_leves_interno" id="resecas_leves_interno" value="{{ $muestraFisrt->resecas_leves_interno }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="resecas_leves_interno_porcent" id="resecas_leves_interno_porcent" value="{{ $muestraFisrt->resecas_leves_interno_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly  onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 d-flex align-items-center">
                                    <h5 class="fs-7">Resecas Graves</h5>
                                </div>

                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="resecas_graves_interno" id="resecas_graves_interno" value="{{ $muestraFisrt->resecas_graves_interno }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="resecas_graves_interno_porcent" id="resecas_graves_interno_porcent" value="{{ $muestraFisrt->resecas_graves_interno_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly  onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 d-flex align-items-center">
                                    <h5 class="fs-7">Manchas Leves</h5>
                                </div>

                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="manchas_leves_interno" id="manchas_leves_interno" value="{{ $muestraFisrt->manchas_leves_interno }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="manchas_leves_interno_porcent" id="manchas_leves_interno_porcent" value="{{ $muestraFisrt->manchas_leves_interno_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly  onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 d-flex align-items-center">
                                    <h5 class="fs-7">Manchas Graves</h5>
                                </div>

                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="manchas_graves_interno" id="manchas_graves_interno" value="{{ $muestraFisrt->manchas_graves_interno }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="manchas_graves_interno_porcent" id="manchas_graves_interno_porcent" value="{{ $muestraFisrt->manchas_graves_interno_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly  onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 d-flex align-items-center">
                                    <h5 class="fs-7">Vanas</h5>
                                </div>

                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="vanas_interno" id="vanas_interno" value="{{ $muestraFisrt->vanas_interno }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="vanas_interno_porcent" id="vanas_interno_porcent" value="{{ $muestraFisrt->vanas_interno_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly  onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 d-flex align-items-center">
                                    <h5 class="fs-7">Mancha Naranja</h5>
                                </div>

                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="mancha_naranja_interno" id="mancha_naranja_interno" value="{{ $muestraFisrt->mancha_naranja_interno }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="mancha_naranja_interno_porcent" id="mancha_naranja_interno_porcent" value="{{ $muestraFisrt->mancha_naranja_interno_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly  onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 d-flex align-items-center">
                                    <h5 class="fs-7">Rancidez- P. Cristalina</h5>
                                </div>

                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="rancidez_interno" id="rancidez_interno" value="{{ $muestraFisrt->rancidez_interno }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="rancidez_interno_porcent" id="rancidez_interno_porcent" value="{{ $muestraFisrt->rancidez_interno_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly  onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 d-flex align-items-center">
                                    <h5 class="fs-7">Membrana Adherida</h5>
                                </div>

                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="membrana_adherida_interno" id="membrana_adherida_interno" value="{{ $muestraFisrt->membrana_adherida_interno }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="membrana_adherida_interno_porcent" id="membrana_adherida_interno_porcent" value="{{ $muestraFisrt->membrana_adherida_interno_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly  onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 d-flex align-items-center">
                                    <h5 class="fs-7">Otros Interno</h5>
                                </div>

                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="otros_interno" id="otros_interno" value="{{ $muestraFisrt->otros_interno }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                                <div class="col-6 col-md-4 col-lg-4 col-xl-4">
                                    <input type="text" name="otros_interno_porcent" id="otros_interno_porcent" value="{{ $muestraFisrt->otros_interno_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" readonly  onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                            </div>
                        </section>
                    </div>
                </div>

                    <!--Sumatorias-->
                    <div class="row">
                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-4">
                        <div class="form-group  text-center border border-secondary rounded p-3">
                            <h5 class="fs-7 text-center">Total Externos</h5>
                            <div class="row mt-4">
                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                    <div><h3 class="fs-7 text-center"><b>N°</b></h3></div>
                                    <input type="text" name="total_extrenos" id="total_extrenos" value="{{ $muestraFisrt->total_extrenos }}" class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" placeholder="N°" readonly readonly onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                    <div><h3 class="fs-7 text-center"><b>%</b></h3></div>
                                    <input type="text" name="total_extrenos_porcent" id="total_extrenos_porcent" value="{{ $muestraFisrt->total_extrenos_porcent }}"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-4">
                        <div class="form-group  text-center border border-secondary rounded p-3">
                            <h5 class="fs-7 text-center">Cáscara Sana</h5>
                            <div class="row mt-4">
                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                    <div><h3 class="fs-7 text-center"><b>N°</b></h3></div>
                                    <input type="text" name="cascara_sana_externo" id="cascara_sana_externo" value="{{ $muestraFisrt->cascara_sana_externo }}" class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" placeholder="N°" readonly readonly onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                    <div><h3 class="fs-7 text-center"><b>%</b></h3></div>
                                    <input type="text" name="cascara_sana_externo_porcent" id="cascara_sana_externo_porcent" value="{{ $muestraFisrt->cascara_sana_externo_porcent }}"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-4">
                        <div class="form-group  text-center border border-secondary rounded p-3">
                            <h5 class="fs-7 text-center">Total Internos</h5>
                            <div class="row mt-4">
                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                    <div><h3 class="fs-7 text-center"><b>N°</b></h3></div>
                                    <input type="text" name="total_internos" id="total_internos" value="{{ $muestraFisrt->total_internos }}" class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" placeholder="N°" readonly readonly onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                    <div><h3 class="fs-7 text-center"><b>%</b></h3></div>
                                    <input type="text" name="total_internos_porcent" id="total_internos_porcent" value="{{ $muestraFisrt->total_internos_porcent }}"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-4">
                        <div class="form-group  text-center border border-secondary rounded p-3">
                            <h5 class="fs-7 text-center">Semilla Sana</h5>
                            <div class="row mt-4">
                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                    <div><h3 class="fs-7 text-center"><b>N°</b></h3></div>
                                    <input type="text" name="semilla_sana_interno" id="semilla_sana_interno" value="{{ $muestraFisrt->semilla_sana_interno }}" class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" placeholder="N°" readonly readonly onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                    <div><h3 class="fs-7 text-center"><b>%</b></h3></div>
                                    <input type="text" name="semilla_sana_interno_porcent" id="semilla_sana_interno_porcent" value="{{ $muestraFisrt->semilla_sana_interno_porcent }}"  class="form-control form-control-sm form-control-solid SC text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraPreEmbarquesNueces();">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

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


                <div class="row mt-4">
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
                        <button type="submit" class="btn outline-2 mt-2" id="btnMuestrasRecepcion" onclick="return confirmForm(event), confirmHumedad(event);">
                        {{-- <button type="submit" class="btn outline-2 mt-2" id="btnMuestrasRecepcion" onclick="return confirmHumedad(event);"> --}}
                            Guardar Información <i class="fa-solid fa-floppy-disk ml-1"></i>
                        </button>
                    </div>
                </div>
                <br>



            </form>
        </section>
    </section>


