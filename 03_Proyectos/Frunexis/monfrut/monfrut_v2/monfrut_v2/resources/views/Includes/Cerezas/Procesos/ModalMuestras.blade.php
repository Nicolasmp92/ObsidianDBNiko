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
<div class="modal fade" tabindex="-1" id="agregarMuestras">
    <div class="modal-dialog modal-xl">
        <div class="modal-content no-border">
            <div style="height: 60px" class="modal-header no-border azul-tabla">
                <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR MUESTRA DE INSPECCION | {{ Str::upper($procesos->especie) }} | {{ $procesos->variedad }}</h3>
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                    <i class="fa-solid fa-xmark"></i>
                </div>
            </div>

            <div class="modal-body">


                <section id="validation">
                    <div class="row">
                        <form action="{{ route('cerezas.procesos.muestras.save', $procesos->id) }}" class="steps-validation wizard-circle" class="Registro-guardar" method="POST">
                            @csrf

                            <!--Input Hidden-->
                            <input type="hidden" name="embalaje_id" value="{{ $embalajeSelect->id }}">

                            <!-- INFO -->
                            <h6>INFO</h6>
                            <fieldset>
                                <div class="row">
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group">
                                            <label>Lote</label>
                                            <input type="text" name="lote" inputmode="numeric" class="form-control form-control-solid border border-secondary SC">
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
                                            <label>Calibre <span class="text-danger">*</span></label>
                                            <select class="form-select form-select-solid border border-secondary required" name="calibre" aria-label="Select example" required="">
                                                <option></option>
                                                @foreach ($Calibres as $item)
                                                    <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group">
                                            <label>N° Frutos <span class="text-danger">*</span></label>
                                            <input type="text" name="numero_frutos" id="numero_frutos" inputmode="numeric" class="form-control required form-control-solid border border-secondary SPC" onkeyup="MuestraProcesosCerezas();">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group">
                                            <label>Temperatura</label>
                                            <input type="text" name="temperatura" id="temperatura" inputmode="numeric" class="form-control form-control-solid border border-secondary">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group">
                                            <label>Nota Apert.</label>
                                            <select class="form-select form-select-solid border border-secondary" name="nota_apertura" aria-label="Select example">
                                                <option value="BUENO">BUENO</option>
                                                <option value="REGULAR">REGULAR</option>
                                                <option value="MALO">MALO</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group">
                                            <label>Nota Embal.</label>
                                            <select class="form-select form-select-solid border border-secondary" name="nota_embalaje" aria-label="Select example">
                                                <option value="BUENO">BUENO</option>
                                                <option value="REGULAR">REGULAR</option>
                                                <option value="MALO">MALO</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group">
                                            <label>Embalaje</label>
                                            <input type="text" name="embalaje" id="embalaje" value="{{ $embalajeSelect->embalaje }}" class="form-control  form-control-solid border border-secondary SPC" readonly>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group">
                                            <label>Etiqueta</label>
                                            <input type="text" name="etiqueta" id="etiqueta" value="{{ $embalajeSelect->etiqueta }}" class="form-control  form-control-solid border border-secondary">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group">
                                            <label>Categoría <span class="text-danger">*</span></label>
                                            <input type="text" name="categoria" id="categoria" value="{{ $embalajeSelect->categoria }}" class="form-control  form-control-solid border border-secondary">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group">
                                            <label>Peso (Grs)</label>
                                            <input type="text" name="peso_neto" id="peso_neto" inputmode="numeric" class="form-control form-control-solid SPC" onkeyup="confirmPesoCaja();">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group">
                                            <label>N° Salida</label>
                                            <input type="text" name="numero_salida" inputmode="numeric" class="form-control form-control-solid border border-secondary">
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-3" id="avisoPesoNeto"></div>
                            </fieldset>

                            <!-- Calidad -->
                            <h6>CALIDAD</h6>
                            <fieldset>
                                <div class="row mt-4">
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>Manchas</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="manchas" id="manchas" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="manchas_porcent" id="manchas_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>Frutos Dobles</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dobles" id="dobles" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dobles_porcent" id="dobles_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>Heridas Cicatrizadas</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cicatrizadas" id="cicatrizadas" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cicatrizadas_porcent" id="cicatrizadas_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>Russet</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="russet" id="russet" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="russet_porcent" id="russet_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>Ausencia Pedicelo</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="ausencia_pedicelo" id="ausencia_pedicelo" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="ausencia_pedicelo_porcent" id="ausencia_pedicelo_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>Golpe de Sol</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="golpe_sol" id="golpe_sol" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="golpe_sol_porcent" id="golpe_sol_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>Deformes</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="deformes" id="deformes" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="deformes_porcent" id="deformes_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>Sutura Completa</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="sutura_completa" id="sutura_completa" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="sutura_completa_porcent" id="sutura_completa_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>Falta de Color</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="falta_color" id="falta_color" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="falta_color_porcent" id="falta_color_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>Bajo Calibre</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="precalibre" id="precalibre" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="precalibre_porcent" id="precalibre_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>Sobre Calibre</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="sobre_calibre" id="sobre_calibre" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="sobre_calibre_porcent" id="sobre_calibre_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>Otros Calidad</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="otros_calidad" id="otros_calidad" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="otros_calidad_porcent" id="otros_calidad_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group  text-center">
                                            <label><strong>Nota Calidad</strong></label>
                                            <input type="text" name="nota_calidad" id="nota_calidad" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" readonly onkeyup="MuestraProcesosCerezas();">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group  text-center">
                                            <label><strong>Sum. Calidad (N°)</strong></label>
                                            <input type="text" name="sum_calidad" id="sum_calidad" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" readonly onkeyup="MuestraProcesosCerezas();">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group  text-center">
                                            <label><strong>Sum. Calidad (%)</strong></label>
                                            <input type="text" name="sum_calidad_porcent" id="sum_calidad_porcent" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" readonly onkeyup="MuestraProcesosCerezas();">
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
                                            <label><strong>Desh. Pedicelo</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="deshidratacion_pedicelo" id="deshidratacion_pedicelo" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="deshidratacion_pedicelo_porcent" id="deshidratacion_pedicelo_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Desh. Pedicelo Severa</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="deshidratacion_pedicelo_severa" id="deshidratacion_pedicelo_severa" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="deshidratacion_pedicelo_severa_porcent" id="deshidratacion_pedicelo_severa_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosCerezas();">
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
                                                    <input type="text" name="blandos" id="blandos" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="blandos_porcent" id="blandos_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosCerezas();">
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
                                                    <input type="text" name="machucones" id="machucones" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="machucones_porcent" id="machucones_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Part. Logitudinal</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="partiduras_longitudinal" id="partiduras_longitudinal" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="partiduras_longitudinal_porcent" id="partiduras_longitudinal_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Part. Media Luna</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="partidura_media_luna" id="partidura_media_luna" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="partidura_media_luna_porcent" id="partidura_media_luna_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Part. Apical</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="partidura_apical" id="partidura_apical" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="partidura_apical_porcent" id="partidura_apical_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Pitting</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="pitting" id="pitting" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="pitting_porcent" id="pitting_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Deshi. Frutos</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="deshidratacion" id="deshidratacion" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="deshidratacion_porcent" id="deshidratacion_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosCerezas();">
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
                                                    <input type="text" name="pudriciones" id="pudriciones" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="pudriciones_porcent" id="pudriciones_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosCerezas();">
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
                                                    <input type="text" name="heridas" id="heridas" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="heridas_porcent" id="heridas_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Daño por Pájaros</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dano_pajaros" id="dano_pajaros" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dano_pajaros_porcent" id="dano_pajaros_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Daño Insectos</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dano_insectos" id="dano_insectos" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dano_insectos_porcent" id="dano_insectos_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Residuos</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="residuos" id="residuos" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="residuos_porcent" id="residuos_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Presencia Insectos</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="presencia_insectos" id="presencia_insectos" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="presencia_insectos_porcent" id="presencia_insectos_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Otros Condición</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="otros_condicion" id="otros_condicion" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="otros_condicion_porcent" id="otros_condicion_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group text-input text-center">
                                            <label><strong>Nota Condición</strong></label>
                                            <input type="text" name="nota_condicion" id="nota_condicion" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" readonly onkeyup="MuestraProcesosCerezas();">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group text-input text-center">
                                            <label><strong>Sum. Condición (N°)</strong></label>
                                            <input type="text" name="sum_condicion" id="sum_condicion" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraProcesosCerezas();">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group text-input text-center">
                                            <label><strong>Sum. Condición (%)</strong></label>
                                            <input type="text" name="sum_condicion_porcent" id="sum_condicion_porcent" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraProcesosCerezas();">
                                        </div>
                                    </div>
                                </div>
                            </fieldset>

                            <!-- Índices -->
                            <h6>INDICES</h6>
                            <fieldset>
                                <div class="row mt-10 mb-5">
                                    <div class="col-12 col-md-8 col-lg-8 col-xl-8 mb-1">
                                        <div class="form-group text-center">
                                            <label><strong>Nota Muestra</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <label><strong>Calidad</strong></label>
                                                    <input type="text" id="nota_calidad_2" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" readonly onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <label><strong>Condición</strong></label>
                                                    <input type="text" id="nota_condicion_2" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" readonly onkeyup="MuestraProcesosCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-1">
                                        <div class="form-group text-center mt-7">
                                            <label><strong>Brix</strong></label>
                                            <input type="text" name="brix" id="brix" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold SC">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-1">
                                        <div class="form-group text-left">
                                            <label><strong>Observaciones</strong></label>
                                            <input type="text" name="observaciones" id="observaciones"  class="form-control form-control-solid border border-secondary">
                                        </div>
                                    </div>
                                </div>

                                <div class="separator separator-dotted border-secondary my-5"></div>
                                <div class="row">
                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                        <button type="submit" class="btn outline-2 mt-2" onclick="return confirmBrix(event);">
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



