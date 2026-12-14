
<!--MODAL CASCARA + SEMILLA-->
<section>
    <div class="modal fade" tabindex="-1" id="muestraData">
        <div class="modal-dialog modal-lg">
            <div class="modal-content no-border">
                <div style="height: 60px" class="modal-header no-border azul-tabla">
                    <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR MUESTRA DE CONTROL DE HUMEDAD | CASCARA + SEMILLA</h3>
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </div>
                </div>

                <div class="modal-body">


                    <form action="{{ route('secadoNueces.controlHumedad.CascaraSemilla.save', $controles->id) }}" id="Form_1" class="mt-2 Registro-guardar" method="POST">
                        @csrf

                        <!--INPUT HIDDEN-->
                        <input type="hidden" name="tipo_muestra" value="CASCARA-SEMILLA">
                        <input type="hidden" name="color_calificacion" id="color_calificacion">


                        <div class="row">
                            <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-6 mb-2">
                                <div class="form-group">
                                    <label>Fecha Muestra <span class="text-danger">*</span></label>
                                    <input type="date" name="fecha_muestra" value="{{ $date->format('Y-m-d') }}" class="form-control form-control-solid border-secondary"  required="">
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-6 mb-2">
                                <div class="form-group">
                                    <label>Hora</label>
                                    <input type="time" name="hora" value="{{ $hora }}" class="form-control form-control-solid border border-secondary">
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-6 mb-2">
                                <div class="form-group">
                                    <label>% Humedad Arriba</label>
                                    <input type="text" name="humedad_arriba_cs" id="humedad_arriba_cs" inputmode="numeric" class="form-control form-control-solid border border-secondary SC" onkeyup="NotaCascaraSemilla();">
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-6 mb-2">
                                <div class="form-group">
                                    <label>% Humedad Abajo</label>
                                    <input type="text" name="humedad_abajo_cs" id="humedad_abajo_cs" inputmode="numeric" class="form-control form-control-solid border border-secondary SC" onkeyup="NotaCascaraSemilla();">
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-6 mb-2">
                                <div class="form-group">
                                    <label>% Humedad AVG</label>
                                    <input type="text" name="humedad_promedio_cs" id="humedad_promedio_cs" class="form-control form-control-solid SC" readonly required="" onkeyup="NotaCascaraSemilla();">
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-6 mb-2">
                                <div class="form-group">
                                    <label>Calificación</label>
                                    <input type="text" name="calificacion" id="calificacion_cs" class="form-control form-control-solid SC" readonly required="" onkeyup="NotaCascaraSemilla();">
                                </div>
                            </div>

                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                <div class="form-group">
                                    <label>Observaciones</label>
                                    <input type="text" name="observaciones" id="observaciones" class="form-control form-control-solid border border-secondary text-uppercase">
                                </div>
                            </div>

                            <div id="aviso_cs" class="mt-3"></div>


                        </div>
                        <br>

                        <br>
                        <div class="separator separator-dotted border-secondary my-5"></div>
                        <div class="row">
                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                <button type="submit" class="btn outline-2 mt-2" onclick="return ValidateCascaraSemilla(event)">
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



<!--MODAL SEMILLA-->
<section>
    <div class="modal fade" tabindex="-1" id="muestraDataSemilla">
        <div class="modal-dialog modal-lg">
            <div class="modal-content no-border">
                <div style="height: 60px" class="modal-header no-border azul-tabla">
                    <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR MUESTRA DE CONTROL DE HUMEDAD | SEMILLA</h3>
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </div>
                </div>

                <div class="modal-body">

                    <form action="{{ route('secadoNueces.controlHumedad.Semilla.save', $controles->id) }}" class="mt-2 Registro-guardar" method="POST">
                        @csrf

                        <!--INPUT HIDDEN-->
                        <input type="hidden" name="tipo_muestra" value="SEMILLA">
                        <input type="hidden" name="color_calificacion" id="color_calificacion_semilla">


                        <div class="row">
                            <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-6 mb-2">
                                <div class="form-group">
                                    <label>Fecha Muestra <span class="text-danger">*</span></label>
                                    <input type="date" name="fecha_muestra" value="{{ $date->format('Y-m-d') }}" class="form-control form-control-solid border-secondary"  required="">
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-6 mb-2">
                                <div class="form-group">
                                    <label>Hora</label>
                                    <input type="time" name="hora" value="{{ $hora }}" class="form-control form-control-solid border border-secondary">
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-6 mb-2">
                                <div class="form-group">
                                    <label>% Humedad</label>
                                    <input type="text" name="humedad_semilla" id="humedad_semilla" inputmode="numeric" class="form-control form-control-solid border border-secondary SC" onkeyup="NotaSemilla();">
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-6 mb-2">
                                <div class="form-group">
                                    <label>Calificación</label>
                                    <input type="text" name="calificacion" id="calificacion_semilla" class="form-control form-control-solid SC" readonly required="" onkeyup="NotaSemilla();">
                                </div>
                            </div>

                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                <div class="form-group">
                                    <label>Observaciones</label>
                                    <input type="text" name="observaciones" id="observaciones" class="form-control form-control-solid border border-secondary text-uppercase">
                                </div>
                            </div>

                            <div id="aviso_semilla" class="mt-3"></div>


                        </div>
                        <br>

                        <br>
                        <div class="separator separator-dotted border-secondary my-5"></div>
                        <div class="row">
                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                <button type="submit" class="btn outline-2 mt-2" onclick="return ValidateSemilla(event);">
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
