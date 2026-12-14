<style>
    .flex-wrap-1{
        flex-wrap: nowrap;
    }

    @media(max-width: 760px) {
    .flex-wrap-1 {
        flex-wrap: wrap;
    }
  }

  @media(max-width: 460px) {
    .flex-wrap-1 {
        flex-wrap: wrap;
    }
  }
</style>


<!--Modal-->
<div class="modal fade" tabindex="-1" id="modalAnalisisSemilla">
    <div class="modal-dialog modal-xl">
        <div class="modal-content no-border">
            <div style="height: 60px" class="modal-header no-border azul-tabla">
                <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR ANALISIS DE SEMILLA</h3>
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                    <i class="fa-solid fa-xmark"></i>
                </div>
            </div>

            <div class="modal-body">


                <section id="validation">
                    <div class="row">
                        <form action="{{ route('nueces.ensacado.analisisSemilla.save', $procesos->id) }}" class="steps-validation wizard-circle" class="Registro-guardar" method="POST">
                            @csrf

                            <!--Input Hidden-->
                            <input type="hidden" name="embalaje_id" value="{{ $embalajeSelect->id }}">

                            <!-- INFO -->
                            <h6>Info</h6>
                            <fieldset>
                                <div class="row">
                                    <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-3 mb-2">
                                        <div class="form-group">
                                            <label>Lote</label>
                                            <input type="text" name="lote" inputmode="numeric" class="form-control form-control-solid border border-secondary SC">
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-3 mb-2">
                                        <div class="form-group">
                                            <label>Hora</label>
                                            <input type="time" name="hora" value="{{ $hora }}" class="form-control form-control-solid border border-secondary">
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-3 mb-2">
                                        <div class="form-group">
                                            <label>Peso Muestra (Gr) <span class="text-danger">*</span></label>
                                            <input type="text" name="peso_muestra" id="peso_muestra" inputmode="numeric" class="form-control required form-control-solid border border-secondary SPC" onkeyup="MuestraAnalisisSemillas();">
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-3 mb-2">
                                        <div class="form-group">
                                            <label>Número Frutos <span class="text-danger">*</span></label>
                                            <input type="text" name="numero_frutos" id="numero_frutos" value="100" inputmode="numeric" class="form-control required form-control-solid border border-secondary SPC" onkeyup="MuestraAnalisisSemillas();">
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-3 mb-2">
                                        <div class="form-group">
                                            <label>Embalaje</label>
                                            <input type="text" name="embalaje" id="embalaje" value="{{ $embalajeSelect->embalaje }}" class="form-control  form-control-solid border border-secondary" readonly>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-3 mb-2">
                                        <div class="form-group">
                                            <label>N° Salida</label>
                                            <input type="text" name="numero_salida" inputmode="numeric" class="form-control form-control-solid border border-secondary">
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-3 mb-2">
                                        <div class="form-group">
                                            <label>Calibre <span class="text-danger">*</span></label>
                                            <select class="form-select form-select-solid border border-secondary required" name="calibre" aria-label="Select example">
                                                <option></option>
                                                @foreach ($calibres as $item)
                                                    <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <br>

                                <div class="row mt-4">
                                    <div class="col-12 col-sm-6 col-md-6 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Peso Cáscara</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="peso_cascara" id="peso_cascara" inputmode="numeric" class="form-control form-control-solid required  SPC text-center font-weight-bold" placeholder="Gr" onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="peso_cascara_porcent" id="peso_cascara_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-6 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Peso Semilla</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="peso_semilla" id="peso_semilla" inputmode="numeric" class="form-control form-control-solid required  SPC text-center font-weight-bold" placeholder="Gr" onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="peso_semilla_porcent" id="peso_semilla_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-6 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Peso Merma</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="peso_merma" id="peso_merma" inputmode="numeric" class="form-control form-control-solid required  SPC text-center font-weight-bold" placeholder="Gr" onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="peso_merma_porcent" id="peso_merma_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-6 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Peso Total</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="peso_total" id="peso_total" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="Gr" readonly onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="peso_total_porcent" id="peso_total_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    {{-- <div class="col-12 col-sm-6 col-md-6 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>LLenado</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="llenado" id="llenado" inputmode="numeric" class="form-control form-control-solid required  SPC text-center font-weight-bold" placeholder="Gr" onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="llenado_porcent" id="llenado_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div> --}}
                                </div>

                                <div class="row">
                                    <div id="alerta_peso_total_muestra"></div>
                                </div>
                            </fieldset>


                              <!-- Calibres -->
                              {{-- <h6>Calibres</h6> --}}
                              {{-- <fieldset>
                                  <div class="row mt-4">
                                      <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-3 mb-5">
                                          <div class="form-group  text-center">
                                              <label><strong> > 36</strong></label>
                                             <div>
                                              <div class="row">
                                                  <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                      <input type="text" name="cal_mayor_36" id="cal_mayor_36" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="Gr" onkeyup="MuestraAnalisisSemillas();">
                                                  </div>
                                                  <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                      <input type="text" name="cal_mayor_36_porcent" id="cal_mayor_36_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraAnalisisSemillas();">
                                                  </div>
                                              </div>
                                             </div>
                                          </div>
                                      </div>

                                      <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>34 - 36</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cal_34_36" id="cal_34_36" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="Gr" onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cal_34_36_porcent" id="cal_34_36_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>32 - 34</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cal_32_34" id="cal_32_34" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="Gr" onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cal_32_34_porcent" id="cal_32_34_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>30 - 34</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cal_30_34" id="cal_30_34" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="Gr" onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cal_30_34_porcent" id="cal_30_34_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>30 - 32</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cal_30_32" id="cal_30_32" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="Gr" onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cal_30_32_porcent" id="cal_30_32_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>28 - 30</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cal_28_30" id="cal_28_30" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="Gr" onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cal_28_30_porcent" id="cal_28_30_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>26 - 28</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cal_26_28" id="cal_26_28" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="Gr" onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cal_26_28_porcent" id="cal_26_28_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong> < 26</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cal_menor_26" id="cal_menor_26" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="Gr" onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cal_menor_26_porcent" id="cal_menor_26_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Precalibre</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="precalibre" id="precalibre" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="Gr" onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="precalibre_porcent" id="precalibre_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>


                                  </div>

                                  <div class="row">
                                      <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-3 mb-5">
                                          <div class="form-group  text-center">
                                              <label><strong>Total Calibres</strong></label>
                                             <div>
                                              <div class="row">
                                                  <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                      <div class="form-group">
                                                          <label>Peso Gr</label>
                                                          <input type="text" name="total_calibres" id="total_calibres" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="Gr" onkeyup="MuestraAnalisisSemillas();">
                                                      </div>
                                                  </div>
                                                  <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                      <div class="form-group">
                                                          <label>Porcentaje</label>
                                                          <input type="text" name="total_calibres_porcent" id="total_calibres_porcent" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="Gr" onkeyup="MuestraAnalisisSemillas();">
                                                      </div>
                                                  </div>
                                              </div>
                                             </div>
                                          </div>
                                      </div>
                                      <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-3 mb-5">
                                          <div class="form-group  text-center">
                                              <label><strong>Total Muestra</strong></label>
                                             <div>
                                              <div class="row">
                                                  <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                                                      <div class="form-group">
                                                          <label>Peso Gr</label>
                                                          <input type="text" id="peso_muestra_total" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="Gr" onkeyup="MuestraAnalisisSemillas();">
                                                      </div>
                                                  </div>
                                              </div>
                                             </div>
                                          </div>
                                      </div>
                                  </div>
                                  <br>

                                  <div id="alerta_total_calibres_muestras"></div>
                                  <br>
                                  <br>
                              </fieldset> --}}


                            <!-- Semilla -->
                            <h6>Semilla</h6>
                            <fieldset>
                                <div class="row mt-4">
                                    <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Daño Insectos</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dano_insectos" id="dano_insectos" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dano_insectos_porcent" id="dano_insectos_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Hongo Activo</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="hongo_activo" id="hongo_activo" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="hongo_activo_porcent" id="hongo_activo_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Hongo Inactivo</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="hongo_inactivo" id="hongo_inactivo" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="hongo_inactivo_porcent" id="hongo_inactivo_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Resecas Leves</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="resecas_leves" id="resecas_leves" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="resecas_leves_porcent" id="resecas_leves_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Resecas Graves</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="resecas_graves" id="resecas_graves" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="resecas_graves_porcent" id="resecas_graves_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Vanas</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="vanas" id="vanas" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="vanas_porcent" id="vanas_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Manchas Leves</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="manchas_leves_semilla" id="manchas_leves_semilla" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="manchas_leves_semilla_porcent" id="manchas_leves_semilla_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Manchas Graves</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="manchas_graves" id="manchas_graves" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="manchas_graves_porcent" id="manchas_graves_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Mancha Naranja</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="mancha_naranja" id="mancha_naranja" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="mancha_naranja_porcent" id="mancha_naranja_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Rancidez</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="rancidez" id="rancidez" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="rancidez_porcent" id="rancidez_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Membrana Adherida</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="membrana_adherida" id="membrana_adherida" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="membrana_adherida_porcent" id="membrana_adherida_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Nota Muestra</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                                                    <div class="form-group">
                                                        <label>Calificación</label>
                                                        <input type="text" name="calificacion" id="calificacion" class="form-control form-control-solid text-center font-weight-bold" onkeyup="MuestraAnalisisSemillas();" readonly>
                                                    </div>
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Causa Nota</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                                                    <div class="form-group">
                                                        <label>Calificación</label>
                                                        <input type="text" name="causal_calificacion" id="causal_calificacion" class="form-control form-control-solid text-center font-weight-bold" onkeyup="MuestraAnalisisSemillas();" readonly>
                                                    </div>
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Total Defectos</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <div class="form-group">
                                                        <label>Peso Gr</label>
                                                        <input type="text" name="total_defectos" id="total_defectos" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraAnalisisSemillas();">
                                                    </div>
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <div class="form-group">
                                                        <label>Porcentaje</label>
                                                        <input type="text" name="total_defectos_porcent" id="total_defectos_porcent" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="%" onkeyup="MuestraAnalisisSemillas();">
                                                    </div>
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Semilla Sana</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <div class="form-group">
                                                        <label>Peso Gr</label>
                                                        <input type="text" name="semilla_sana" id="semilla_sana" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraAnalisisSemillas();">
                                                    </div>
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <div class="form-group">
                                                        <label>Porcentaje</label>
                                                        <input type="text" name="semilla_sana_porcent" id="semilla_sana_porcent" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="%" onkeyup="MuestraAnalisisSemillas();">
                                                    </div>
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>
                                </div>
                                <br>
                            </fieldset>

                            <!-- Colores -->
                            <h6>Colores</h6>
                            <fieldset>
                                <div class="row mt-4">
                                    <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Extra Light</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="extra_light" id="extra_light" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="extra_light_porcent" id="extra_light_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Light</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="light" id="light" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="light_porcent" id="light_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Light Ambar</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="light_ambar" id="light_ambar" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="light_ambar_porcent" id="light_ambar_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Ambar</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="ambar" id="ambar" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="ambar_porcent" id="ambar_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Amarillas</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="amarillas" id="amarillas" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="amarillas_porcent" id="amarillas_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraAnalisisSemillas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Total Colores</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <div class="form-group">
                                                        <label>N° Frutos</label>
                                                        <input type="text" name="total_colores" id="total_colores" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraAnalisisSemillas();">
                                                    </div>
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <div class="form-group">
                                                        <label>Porcentaje</label>
                                                        <input type="text" name="total_colores_porcent" id="total_colores_porcent" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="%" onkeyup="MuestraAnalisisSemillas();">
                                                    </div>
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Colores + Defectos</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <div class="form-group">
                                                        <label>N° Frutos</label>
                                                        <input type="text" id="total_defectos_colores"  inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" readonly onkeyup="MuestraAnalisisSemillas();">
                                                    </div>
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <div class="form-group">
                                                        <label>Porcentaje</label>
                                                        <input type="text"  id="total_colores_defectos_porcent"  inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraAnalisisSemillas();">
                                                    </div>
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Total Semilla</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <div class="form-group">
                                                        <label>N° Frutos</label>
                                                        <input type="text" id="peso_semilla_total" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraAnalisisSemillas();">
                                                    </div>
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <div class="form-group">
                                                        <label>Porcentaje</label>
                                                        <input type="text" id="peso_semilla_porcent_total" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="%" onkeyup="MuestraAnalisisSemillas();">
                                                    </div>
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>
                                </div>
                                <br>

                                <div id="alerta_total_colores_semillas"></div>
                                <br>

                                <div class="row">
                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-1">
                                        <div class="form-group text-left">
                                            <label><strong>Observaciones</strong></label>
                                            <input type="text" name="observaciones" id="observaciones"  class="form-control form-control-solid border border-secondary">
                                        </div>
                                    </div>
                                </div>


                                <div class="separator separator-dotted border-secondary my-2"></div>
                                <div class="row">
                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                        <button type="submit" class="btn outline-2 mt-2">
                                            Guardar <i class="fa-solid fa-floppy-disk ml-1"></i>
                                        </button>
                                    </div>
                                </div>
                                <br>
                                <br>
                                <br>
                            </fieldset>
                        </form>
                    </div>
                </section>


                </div>
            </div>
        </div>
        </div>



