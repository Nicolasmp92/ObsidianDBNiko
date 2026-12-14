<!--MUESTRAS IZQUIERDA-->
<section>
    <div class="modal fade" tabindex="-1" id="agregarMuestrasIzquierda">
        <div class="modal-dialog modal-lg">
            <div class="modal-content no-border">
                <div style="height: 60px" class="modal-header no-border azul-tabla">
                    <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR MUESTRAS A INSPECCION | ZONA IZQUIERDA</h3>
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </div>
                </div>

                <div class="modal-body">

                    <form action="{{ route('sadema.preFrios.muestras.save', $preFrios->id) }}" class="mt-2 Registro-guardar" method="POST">
                        @csrf

                        <!--INPUT HIDDEN-->
                        <input type="hidden" name="tipo_transito" value="1">

                        <div class="row">
                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                <div class="form-group">
                                    <label>Orientación <span class="text-danger">*</span></label>
                                    <input type="text" name="orientacion" id="orientacionIzquierda" value="IZQUIERDA" class="form-control form-control-solid border-secondary" readonly  required="">
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                <div class="form-group">
                                    <label>Hora <span class="text-danger">*</span></label>
                                    <input type="time" name="hora_muestra" value="{{ $hora }}" class="form-control form-control-solid border-secondary"  required="">
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                <div class="form-group">
                                    <label>Posición <span class="text-danger">*</span></label>
                                    <input type="text" name="posicion" id="posicionIzquierda" inputmode="numeric" class="form-control form-control-solid border-secondary SPC text-center font-weight-bold"  required="">
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                <div class="form-group">
                                    <label>Folio <span class="text-danger">*</span></label>
                                    <input type="text" name="folio" id="folioIzquierda" class="form-control form-control-solid border-secondary text-center text-uppercase"  required="">
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                <div class="form-group">
                                    <label>T° Exterior Túnel <span class="text-danger">*</span></label>
                                    <input type="text" name="temp_exterior_tunel" id="temp_exterior_tunel_izquierdo" class="form-control form-control-solid text-center" oninput="this.value = this.value.replace(/,/g, '.')"  required="" onkeyup="NuestrasPreFrio();">
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-5">
                                <div class="form-group">
                                    <label>T° Interior Túnel <span class="text-danger">*</span></label>
                                    <input type="text" name="temp_interior_tunel" id="temp_interior_tunel_izquierdo" class="form-control form-control-solid" oninput="this.value = this.value.replace(/,/g, '.')"  required="" onkeyup="NuestrasPreFrio();">
                                </div>
                            </div>

                            <div id="alertaTemperaturas_izquierdo"></div>

                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-3">
                                <div class="form-group">
                                    <label>Observaciones</label>
                                    <input type="text" name="observaciones_muestra" id="observaciones_muestra_izquierdo" class="form-control form-control-solid border-secondary text-uppercase">
                                </div>
                            </div>
                        </div>
                        <br>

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




<!--MUESTRAS DERECHA-->
<section>
    <div class="modal fade" tabindex="-1" id="agregarMuestrasDerecha">
        <div class="modal-dialog modal-lg">
            <div class="modal-content no-border">
                <div style="height: 60px" class="modal-header no-border azul-tabla">
                    <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR MUESTRAS A INSPECCION | ZONA DERECHA</h3>
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </div>
                </div>

                <div class="modal-body">

                    <form action="{{ route('sadema.preFrios.muestras.save', $preFrios->id) }}" class="mt-2 Registro-guardar" method="POST">
                        @csrf

                         <!--INPUT HIDDEN-->
                         <input type="hidden" name="tipo_transito" value="1">

                        <div class="row">
                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                <div class="form-group">
                                    <label>Orientación <span class="text-danger">*</span></label>
                                    <input type="text" name="orientacion" id="orientacionDerecha" value="DERECHA" class="form-control form-control-solid border-secondary" readonly  required="">
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                <div class="form-group">
                                    <label>Hora <span class="text-danger">*</span></label>
                                    <input type="time" name="hora_muestra" value="{{ $hora }}" class="form-control form-control-solid border-secondary"  required="">
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                <div class="form-group">
                                    <label>Posición <span class="text-danger">*</span></label>
                                    <input type="text" name="posicion" id="posicionDerecha" inputmode="numeric" class="form-control form-control-solid border-secondary SPC text-center font-weight-bold"  required="">
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                <div class="form-group">
                                    <label>Folio <span class="text-danger">*</span></label>
                                    <input type="text" name="folio" id="folioDerecha" class="form-control form-control-solid border-secondary text-center text-uppercase"  required="">
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                <div class="form-group">
                                    <label>T° Exterior Túnel <span class="text-danger">*</span></label>
                                    <input type="text" name="temp_exterior_tunel" id="temp_exterior_tunel_derecha" class="form-control form-control-solid text-center" oninput="this.value = this.value.replace(/,/g, '.')"  required="" onkeyup="NuestrasPreFrio();">
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-5">
                                <div class="form-group">
                                    <label>T° Interior Túnel <span class="text-danger">*</span></label>
                                    <input type="text" name="temp_interior_tunel" id="temp_interior_tunel_derecha" class="form-control form-control-solid" oninput="this.value = this.value.replace(/,/g, '.')"  required="" onkeyup="NuestrasPreFrio();">
                                </div>
                            </div>

                            <div id="alertaTemperaturas_derecha"></div>

                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-3">
                                <div class="form-group">
                                    <label>Observaciones</label>
                                    <input type="text" name="observaciones_muestra" id="observaciones_muestra_derecha" class="form-control form-control-solid border-secondary text-uppercase">
                                </div>
                            </div>
                        </div>
                        <br>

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






<!--MUESTRAS TRANSITORIAS-->
<section>
    <div class="modal fade" tabindex="-1" id="agregarMuestrasTransitoria">
        <div class="modal-dialog modal-lg">
            <div class="modal-content no-border">
                <div style="height: 60px" class="modal-header no-border azul-tabla">
                    <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR MUESTRAS A INSPECCION | TRANSITORIOS</h3>
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </div>
                </div>

                <div class="modal-body">

                    <form action="{{ route('sadema.preFrios.muestras.save', $preFrios->id) }}" class="mt-2 Registro-guardar" method="POST">
                        @csrf

                         <!--INPUT HIDDEN-->
                         <input type="hidden" name="tipo_transito" value="2">

                         <div class="row">
                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                <div class="form-group">
                                    <label>Orientación <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid border-secondary" name="orientacion" id="orientacion" aria-label="Select example" required="">
                                        <option></option>
                                        <option value="IZQUIERDA">IZQUIERDA</option>
                                        <option value="DERECHA">DERECHA</option>
                                        <option value="NO APLICA">NO APLICA</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                <div class="form-group">
                                    <label>Hora <span class="text-danger">*</span></label>
                                    <input type="time" name="hora_muestra" value="{{ $hora }}" class="form-control form-control-solid border-secondary"  required="">
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                <div class="form-group">
                                    <label>Posición</label>
                                    <input type="text" name="posicion" inputmode="numeric" class="form-control form-control-solid border-secondary SPC text-center font-weight-bold">
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                <div class="form-group">
                                    <label>Folio <span class="text-danger">*</span></label>
                                    <input type="text" name="folio" id="folio" class="form-control form-control-solid border-secondary text-center text-uppercase"  required="">
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                <div class="form-group">
                                    <label>T° Exterior Túnel <span class="text-danger">*</span></label>
                                    <input type="text" name="temp_exterior_tunel" id="temp_exterior_tunel" class="form-control form-control-solid text-center" oninput="this.value = this.value.replace(/,/g, '.')"  required="" onkeyup="NuestrasPreFrio();">
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-5">
                                <div class="form-group">
                                    <label>T° Interior Túnel <span class="text-danger">*</span></label>
                                    <input type="text" name="temp_interior_tunel" id="temp_interior_tunel" class="form-control form-control-solid" oninput="this.value = this.value.replace(/,/g, '.')"  required="" onkeyup="NuestrasPreFrio();">
                                </div>
                            </div>

                            <div id="alertaTemperaturas"></div>

                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-3">
                                <div class="form-group">
                                    <label>Observaciones</label>
                                    <input type="text" name="observaciones_muestra" id="observaciones_muestra" class="form-control form-control-solid border-secondary text-uppercase">
                                </div>
                            </div>
                        </div>
                        <br>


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
