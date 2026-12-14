

<!--MUESTRAS-->
<section>
    <div class="modal fade" tabindex="-1" id="agregarMuestras">
        <div class="modal-dialog modal-lg-2">
            <div class="modal-content no-border">
                <div style="height: 60px" class="modal-header no-border azul-tabla">
                    <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR MUESTRAS A INSPECCION</h3>
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </div>
                </div>

                <div class="modal-body">

                    <form action="{{ route('sadema.camaraMantencion.muestras.save', $camaras->id) }}" class="mt-2 Registro-guardar" method="POST">
                        @csrf


                         <div class="row">
                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                <div class="form-group">
                                    <label>Hora Inicio <span class="text-danger">*</span></label>
                                    <input type="time" name="hora" id="hora" value="{{ $hora }}" class="form-control form-control-solid border-secondary" required="">
                                </div>
                            </div>

                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                <div class="form-group">
                                    <label>Especie <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid border-secondary" name="especie_id" id="especie_id" aria-label="Select example" required="">
                                        <option></option>
                                       @foreach ($especies as $item)
                                           <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                       @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                <div class="form-group">
                                    <label>Variedad <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid border-secondary" name="variedad_id" id="variedad_id" aria-label="Select example" required="">

                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                <div class="form-group">
                                    <label>Envase <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid border-secondary" name="envase" id="envase" aria-label="Select example" required="">
                                        <option></option>
                                        <option value="PALLET">PALLET</option>
                                        <option value="BINS">BINS</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                <div class="form-group">
                                    <label>Fecha Emb/Recep <span class="text-danger">*</span></label>
                                    <input type="date" name="fecha_embalaje" id="fecha_embalaje" class="form-control form-control-solid border-secondary" required="">
                                </div>
                            </div>

                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                <div class="form-group">
                                    <label>Folio/Lote <span class="text-danger">*</span></label>
                                    <input type="text" name="folio_lote" id="folio_lote" class="form-control form-control-solid border-secondary text-uppercase" required="">
                                </div>
                            </div>

                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                <div class="form-group">
                                    <label>Deshielo <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid border-secondary" name="deshielo" id="deshielo" aria-label="Select example" required="">
                                        <option></option>
                                        <option value="SI">SI</option>
                                        <option value="NO">NO</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-3">
                                <div class="form-group">
                                    <label>T° Pulpa <span class="text-danger">*</span></label>
                                    <input type="text" name="temp_pulpa_1" id="temp_pulpa_1" class="form-control form-control-solid text-center" oninput="this.value = this.value.replace(/,/g, '.')"  required="" onkeyup="NuestrasCamaraMantencion();">
                                </div>
                            </div>

                            <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-3">
                                <div class="form-group">
                                    <label>T° Pulpa <span class="text-danger">*</span></label>
                                    <input type="text" name="temp_pulpa_2" id="temp_pulpa_2" class="form-control form-control-solid text-center" oninput="this.value = this.value.replace(/,/g, '.')"  required="" onkeyup="NuestrasCamaraMantencion();">
                                </div>
                            </div>

                            <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-3">
                                <div class="form-group">
                                    <label>T° Ambiente <span class="text-danger">*</span></label>
                                    <input type="text" name="temp_ambiente" id="temp_ambiente" class="form-control form-control-solid text-center" oninput="this.value = this.value.replace(/,/g, '.')"  required="" onkeyup="NuestrasCamaraMantencion();">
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
