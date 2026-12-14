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
<div class="modal fade" tabindex="-1" id="agregarDescarte">
    <div class="modal-dialog modal-lg-2">
        <div class="modal-content no-border">
            <div style="height: 60px" class="modal-header no-border azul-tabla">
                <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR MUESTRA DE DESCARTE - {{ $procesos->Especie->nombre }}</h3>
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                    <i class="fa-solid fa-xmark"></i>
                </div>
            </div>

            <div class="modal-body">


                <section id="validation">
                    <div class="row">
                        <form action="{{ route('peras.procesos.descarte.save', $procesos->id) }}" class="steps-validation wizard-circle" class="Registro-guardar" method="POST">
                            @csrf


                            <!-- INFO -->
                            <h6>INFO</h6>
                            <fieldset>
                                <div class="row">
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group">
                                            <label>N° Frutos <span class="text-danger">*</span></label>
                                            <input type="text" name="numero_frutos" id="numero_frutos" inputmode="numeric" class="form-control required form-control-solid border border-secondary SPC" onkeyup="MuestraDescartePeras();">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group">
                                            <label>N° Lote</label>
                                            <input type="text" name="lote" class="form-control form-control-solid border border-secondary SC">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group">
                                            <label>Hora</label>
                                            <input type="time" name="hora" value="{{ $hora }}" class="form-control form-control-solid border border-secondary">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group">
                                            <label>Tipo Descarte <span class="text-danger">*</span></label>
                                            <select class="form-select form-select-solid border border-secondary required" name="tipo_descarte" aria-label="Select example">
                                                <option></option>
                                                <option value="COMERCIAL EMBALADORA">COMERCIAL EMBALADORA</option>
                                                <option value="COMERCIAL SELECTOR">COMERCIAL SELECTOR</option>
                                                <option value="PRECALIBRE">PRECALIBRE</option>
                                                <option value="SOBRE CALIBRE">SOBRE CALIBRE</option>
                                                <option value="COMERCIAL TRYPACK">COMERCIAL TRYPACK</option>
                                                <option value="COMERCIAL MESA">COMERCIAL MESA</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <br>
                            </fieldset>

                            <!-- Calidad -->
                            <h6>CALIDAD</h6>
                            <fieldset>
                                <div class="row mt-4">
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Bajo Calibre</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="bajo_calibre" id="bajo_calibre" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="bajo_calibre_porcent" id="bajo_calibre_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Sobre Calibre</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="sobre_calibre" id="sobre_calibre" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="sobre_calibre_porcent" id="sobre_calibre_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Fondo Amarillo</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="fondo_amarillo" id="fondo_amarillo" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="fondo_amarillo_porcent" id="fondo_amarillo_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Falta Cubrimiento</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="falta_cubrimiento" id="falta_cubrimiento" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="falta_cubrimiento_porcent" id="falta_cubrimiento_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Manchas</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="manchas" id="manchas" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="manchas_porcent" id="manchas_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Roce</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="roce" id="roce" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="roce_porcent" id="roce_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Russet</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="russet" id="russet" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="russet_porcent" id="russet_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Coloración Severa</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="coloracion_severa" id="coloracion_severa" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="coloracion_severa_porcent" id="coloracion_severa_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Descalibre</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="descalibre" id="descalibre" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="descalibre_porcent" id="descalibre_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Golpe de Sol</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="golpe_sol" id="golpe_sol" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="golpe_sol_porcent" id="golpe_sol_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Ramaleo</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="ramaleo" id="ramaleo" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="ramaleo_porcent" id="ramaleo_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Deformes</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="deformes" id="deformes" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="deformes_porcent" id="deformes_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Heridas Cicatrizadas</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="herida_cicatrizada" id="herida_cicatrizada" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="herida_cicatrizada_porcent" id="herida_cicatrizada_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Litiasis</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="litiasis" id="litiasis" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="litiasis_porcent" id="litiasis_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Cuello Curvo Severo</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cuello_curvo_severo" id="cuello_curvo_severo" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cuello_curvo_severo_porcent" id="cuello_curvo_severo_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Daño Heladas</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dano_heladas" id="dano_heladas" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dano_heladas_porcent" id="dano_heladas_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Daño Granizo</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dano_granizo" id="dano_granizo" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dano_granizo_porcent" id="dano_granizo_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Pedúnculo Cortado</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="pedunculo_cortado" id="pedunculo_cortado" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="pedunculo_cortado_porcent" id="pedunculo_cortado_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Sin Pedúnculo</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="sin_pedunculo" id="sin_pedunculo" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="sin_pedunculo_porcent" id="sin_pedunculo_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Presencia Insectos</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="presencia_insecto" id="presencia_insecto" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="presencia_insecto_porcent" id="presencia_insecto_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Venturia</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="venturia" id="venturia" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="venturia_porcent" id="venturia_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Otros Calidad</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="otros_calidad" id="otros_calidad" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="otros_calidad_porcent" id="otros_calidad_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group  text-center">
                                            <label><strong>Sum. Calidad (N°)</strong></label>
                                            <input type="text" name="sum_calidad" id="sum_calidad" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" readonly onkeyup="MuestraDescartePeras();">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group  text-center">
                                            <label><strong>Sum. Calidad (%)</strong></label>
                                            <input type="text" name="sum_calidad_porcent" id="sum_calidad_porcent" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" readonly onkeyup="MuestraDescartePeras();">
                                        </div>
                                    </div>
                                </div>
                            </fieldset>

                            <!-- Condición -->
                            <h6>CONDICION</h6>
                            <fieldset>
                                <div class="row mt-4">
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Chanchito Blanco</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="chanchito_blanco" id="chanchito_blanco" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="chanchito_blanco_porcent" id="chanchito_blanco_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Daño Polillas</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dano_polilla" id="dano_polilla" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dano_polilla_porcent" id="dano_polilla_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Desgarro Peduncular</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="desgarro_peduncular" id="desgarro_peduncular" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="desgarro_peduncular_porcent" id="desgarro_peduncular_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Deshidratación</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="deshidratacion" id="deshidratacion" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="deshidratacion_porcent" id="deshidratacion_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Escamas</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="escamas" id="escamas" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="escamas_porcent" id="escamas_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Grieta Crecimiento</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="grieta_crecimiento" id="grieta_crecimiento" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="grieta_crecimiento_porcent" id="grieta_crecimiento_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Herida Peduncular</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="herida_peduncular" id="herida_peduncular" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="herida_peduncular_porcent" id="herida_peduncular_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Heridas Abiertas</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="heridas" id="heridas" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="heridas_porcent" id="heridas_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Machucones</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="machucones" id="machucones" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="machucones_porcent" id="machucones_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Partiduras</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="partiduras" id="partiduras" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="partiduras_porcent" id="partiduras_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Pudriciones</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="pudriciones" id="pudriciones" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="pudriciones_porcent" id="pudriciones_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Quemado de Sol</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="quemado_sol" id="quemado_sol" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="quemado_sol_porcent" id="quemado_sol_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Residuos Químicos</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="residuos_quimicos" id="residuos_quimicos" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="residuos_quimicos_porcent" id="residuos_quimicos_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Sobremadurez</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="sobremadurez" id="sobremadurez" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="sobremadurez_porcent" id="sobremadurez_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Frutos Blandos</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="frutos_blandos" id="frutos_blandos" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="frutos_blandos_porcent" id="frutos_blandos_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Sobremadurez Interna</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="sobremadurez_interno" id="sobremadurez_interno" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="sobremadurez_interno_porcent" id="sobremadurez_interno_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Daño Mecánico</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dano_mecanico" id="dano_mecanico" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dano_mecanico_porcent" id="dano_mecanico_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Daño Químico</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dano_quimico" id="dano_quimico" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dano_quimico_porcent" id="dano_quimico_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-input text-center">
                                            <label><strong>Otros Condición</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="otros_condicion" id="otros_condicion" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold SPC" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="otros_condicion_porcent" id="otros_condicion_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold"  placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group text-input text-center">
                                            <label><strong>Sum. Condición (N°)</strong></label>
                                            <input type="text" name="sum_condicion" id="sum_condicion" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraDescartePeras();">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group text-input text-center">
                                            <label><strong>Sum. Condición (%)</strong></label>
                                            <input type="text" name="sum_condicion_porcent" id="sum_condicion_porcent" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraDescartePeras();">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-input text-center">
                                            <label><strong>Frutos Exportables</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="exportable" id="exportable" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold SPC required" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="exportable_porcent" id="exportable_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold required"  placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group text-input text-center">
                                            <label><strong>Total Muestra (%)</strong></label>
                                            <input type="text" name="total_muestra" id="total_muestra" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraDescartePeras();">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-1">
                                        <div class="form-group text-left">
                                            <label><strong>Observaciones</strong></label>
                                            <input type="text" name="observaciones" id="observaciones"  class="form-control form-control-solid border border-secondary text-uppercase">
                                        </div>
                                    </div>
                                </div>


                                <div class="separator separator-dotted border-secondary my-5"></div>
                                <div class="row">
                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end" onclick="return ValidarMuestra(event);">
                                        <button type="submit" class="btn outline-2 mt-2">
                                            Guardar <i class="fa-solid fa-floppy-disk ml-1"></i>
                                        </button>
                                    </div>
                                </div>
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



