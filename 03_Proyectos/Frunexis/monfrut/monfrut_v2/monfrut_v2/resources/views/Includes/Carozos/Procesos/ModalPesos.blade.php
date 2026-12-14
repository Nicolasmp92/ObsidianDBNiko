<!--PESOS EMBALAJE-->
<section>
    <div class="modal fade" tabindex="-1" id="agregarPesos">
        <div class="modal-dialog modal-lg-2">
            <div class="modal-content no-border">
                <div style="height: 60px" class="modal-header no-border azul-tabla">
                    <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR CONTROL DE PESOS | EMBALAJE: {{ $embalajeSelect->embalaje }}</h3>
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </div>
                </div>

                <div class="modal-body">

                    <form action="{{ route('carozos.procesos.pesosEnvases.save', $procesos->id) }}" class="mt-2 Registro-guardar" method="POST">
                        @csrf

                        <!--Input Hidden-->
                        <input type="hidden" name="embalaje_id" value="{{ $embalajeSelect->id }}">

                        <div class="row">
                            <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-2">
                                <div><h3 class="fs-6">{{ $embalajeSelect->embalaje }}</h3></div>
                                <div><h3 class="fs-8 text-muted">EMBALAJE</h3></div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                <div class="form-group">
                                    <label>Hora <span class="text-danger">*</span></label>
                                    <input type="time" name="hora" value="{{ $hora }}" class="form-control form-control-sm form-control-solid border border-secondary" required="">
                                </div>
                            </div>
                            <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-2">
                                <div class="form-group text-input">
                                    <label>Peso Mínimo (Grs)<span class="text-danger">*</span></label>
                                    <input type="text" name="peso_min" id="peso_min" inputmode="numeric" class="form-control form-control-sm form-control-solid border border-secondary SPC" required="" onkeyup="MuestraPesosCarozos();">
                                </div>
                            </div>
                            <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-2">
                                <div class="form-group text-input">
                                    <label>Tipo Envase <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-sm form-select-solid border-secondary" name="tipo_envase" aria-label="Select example" required="">
                                        <option></option>
                                        <option value="CAJA TERMINADA">CAJA TERMINADA</option>
                                        <option value="BOLSA">BOLSA</option>
                                        <option value="CLAMSHELL">CLAMSHELL</option>
                                    </select>
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                <div class="form-group">
                                    <label>Peso <b>1</b> (Grs)<span class="text-danger">*</span></label>
                                    <input type="text" name="peso_1" id="peso_1" inputmode="numeric" class="form-control form-control-sm form-control-solid SPC" required="" onkeyup="MuestraPesosCarozos();">
                                </div>
                            </div>
                            <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                <div class="form-group">
                                    <label>Peso <b>2</b> (Grs)<span class="text-danger">*</span></label>
                                    <input type="text" name="peso_2" id="peso_2" inputmode="numeric" class="form-control form-control-sm form-control-solid SPC" required="" onkeyup="MuestraPesosCarozos();">
                                </div>
                            </div>
                            <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                <div class="form-group">
                                    <label>Peso <b>3</b> (Grs)<span class="text-danger">*</span></label>
                                    <input type="text" name="peso_3" id="peso_3" inputmode="numeric" class="form-control form-control-sm form-control-solid SPC" required="" onkeyup="MuestraPesosCarozos();">
                                </div>
                            </div>
                            <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                <div class="form-group">
                                    <label>Peso <b>4</b> (Grs)</label>
                                    <input type="text" name="peso_4" id="peso_4" inputmode="numeric" class="form-control form-control-sm form-control-solid SPC" onkeyup="MuestraPesosCarozos();">
                                </div>
                            </div>
                            <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                <div class="form-group">
                                    <label>Peso <b>5</b> (Grs)</label>
                                    <input type="text" name="peso_5" id="peso_5" inputmode="numeric" class="form-control form-control-sm form-control-solid SPC" onkeyup="MuestraPesosCarozos();">
                                </div>
                            </div>
                            <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                <div class="form-group">
                                    <label>Peso <b>6</b> (Grs)</label>
                                    <input type="text" name="peso_6" id="peso_6" inputmode="numeric" class="form-control form-control-sm form-control-solid SPC" onkeyup="MuestraPesosCarozos();">
                                </div>
                            </div>
                            <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                <div class="form-group">
                                    <label>Peso <b>7</b> (Grs)</label>
                                    <input type="text" name="peso_7" id="peso_7" inputmode="numeric" class="form-control form-control-sm form-control-solid SPC" onkeyup="MuestraPesosCarozos();">
                                </div>
                            </div>
                            <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                <div class="form-group">
                                    <label>Peso <b>8</b> (Grs)</label>
                                    <input type="text" name="peso_8" id="peso_8" inputmode="numeric" class="form-control form-control-sm form-control-solid SPC" onkeyup="MuestraPesosCarozos();">
                                </div>
                            </div>
                            <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                <div class="form-group">
                                    <label>Peso <b>9</b> (Grs)</label>
                                    <input type="text" name="peso_9" id="peso_9" inputmode="numeric" class="form-control form-control-sm form-control-solid SPC" onkeyup="MuestraPesosCarozos();">
                                </div>
                            </div>
                            <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                <div class="form-group">
                                    <label>Peso <b>10</b> (Grs)</label>
                                    <input type="text" name="peso_10" id="peso_10" inputmode="numeric" class="form-control form-control-sm form-control-solid SPC" onkeyup="MuestraPesosCarozos();">
                                </div>
                            </div>
                            <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                <div class="form-group text-center">
                                    <label>% Pesos Aceptados</label>
                                    <input type="text" name="aceptado_porcent" id="aceptado_porcent" class="form-control form-control-sm form-control-solid font-weight-bold text-center border border-secondary" readonly onkeyup="MuestraPesosCarozos();">
                                </div>
                            </div>
                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                <div class="form-group text-input">
                                    <label>Observaciones</label>
                                    <input type="text" name="observaciones"  class="form-control form-control-sm form-control-solid border border-secondary text-uppercase">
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
