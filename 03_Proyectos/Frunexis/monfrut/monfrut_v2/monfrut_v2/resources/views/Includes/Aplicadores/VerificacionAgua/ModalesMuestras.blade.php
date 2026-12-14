<!--MUESTRAS-->
<section>
    <div class="modal fade" tabindex="-1" id="agregarMuestras">
        <div class="modal-dialog modal-lg-2">
            <div class="modal-content no-border">
                <div style="height: 60px" class="modal-header no-border azul-tabla">
                    <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR MUESTRAS A INSPECCIONS</h3>
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </div>
                </div>

                <div class="modal-body">

                    <form action="{{ route('aplicadores.verificacionAgua.muestras.save', $verificaciones->id) }}" class="mt-2 Registro-guardar" method="POST">
                        @csrf


                        <input type="hidden" id="especie_id" value="{{ $verificaciones->especie_id }}">

                         <div class="row">

                            <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-3">
                                <div class="form-group">
                                    <label>CSG <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid border-secondary" name="csg" id="csg"  data-control="select2" data-placeholder="Seleccione Productor" data-dropdown-parent="#agregarMuestras" data-allow-clear="true" required="">
                                        <option></option>
                                        @foreach ($csgList as $item)
                                            <option value="{{ $item->id }}">{{ $item->csg }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-3">
                                <div class="form-group">
                                    <label>Productor <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid border-secondary" name="productor_id" id="productor_id" data-control="select2" data-placeholder="Seleccione Productor" data-dropdown-parent="#agregarMuestras" data-allow-clear="true" required="">

                                    </select>
                                </div>
                            </div>



                            <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-3">
                                <div class="form-group">
                                    <label>Campo/Predio <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid border-secondary" name="campo_id" id="campo_id" aria-label="Select example" required="">

                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-3">
                                <div class="form-group">
                                    <label>Fecha <span class="text-danger">*</span></label>
                                    <input type="date" name="fecha_muestra" value="{{ $verificaciones->fecha->format('Y-m-d') }}" class="form-control form-control-solid border-secondary"  required="">
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-3">
                                <div class="form-group">
                                    <label>Hora <span class="text-danger">*</span></label>
                                    <input type="time" name="hora" id="hora" value="{{ $hora }}" class="form-control form-control-solid border-secondary" required="">
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-3">
                                <div class="form-group">
                                    <label>Punto <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid border-secondary" name="punto" id="punto" aria-label="Select example" required="">
                                        <option></option>
                                        <option value="1. FILTRO PACKING">1. FILTRO PACKING</option>
                                        <option value="2. LLAVE POZO VACIADO MAFF">2. LLAVE POZO VACIADO MAFF</option>
                                        <option value="3. ESTANQUE HIT">3. ESTANQUE HIT</option>
                                        <option value="4. BAÑOS">4. BAÑOS</option>
                                        <option value="5. DUCHA LAVADO LINEA MAFF">5. DUCHA LAVADO LINEA MAFF</option>
                                        <option value="6. POZO VACIADO LINEA MAFF">6. POZO VACIADO LINEA MAFF</option>
                                        <option value="7. HIDROCOOLER">7. HIDROCOOLER</option>
                                        <option value="8. POZO VACIADO LINEA 1 UNITEC">8. POZO VACIADO LINEA 1 UNITEC</option>
                                        <option value="9. POZO VACIADO LINEA 2 UNITEC">9. POZO VACIADO LINEA 2 UNITEC</option>
                                        <option value="10. POZO FUNGICIDA">10. POZO FUNGICIDA</option>
                                        <option value="11. LAVADORA DE NUECES">11. LAVADORA DE NUECES</option>
                                        <option value="12. DESPELONADO 1">12. DESPELONADO 1</option>
                                        <option value="13. DESPELONADO 2">13. DESPELONADO 2</option>
                                        <option value="14. DESPELONADO 3">14. DESPELONADO 3</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-3 col-lg-3 col-xl-3 mb-3">
                                <div class="form-group">
                                    <label>PPM Cloro</label>
                                    <input type="text" name="ppm_cloro" id="ppm_cloro" inputmode="decimal" class="form-control form-control-solid border-secondary" oninput="this.value = this.value.replace(/,/g, '.')">
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-3 col-lg-3 col-xl-3 mb-3">
                                <div class="form-group">
                                    <label>T°</label>
                                    <input type="text" name="temperatura" id="temperatura" inputmode="decimal" class="form-control form-control-solid border-secondary" oninput="this.value = this.value.replace(/,/g, '.')">
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-3 col-lg-3 col-xl-3 mb-3">
                                <div class="form-group">
                                    <label>PPM Ácido Peracético</label>
                                    <input type="text" name="ppm_acido_peracetico" id="ppm_acido_peracetico" inputmode="decimal" class="form-control form-control-solid border-secondary" oninput="this.value = this.value.replace(/,/g, '.')">
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-3 col-lg-3 col-xl-3 mb-3">
                                <div class="form-group">
                                    <label>Turbidez NTU</label>
                                    <input type="text" name="turbidez_ntu" id="turbidez_ntu" inputmode="decimal" class="form-control form-control-solid border-secondary" oninput="this.value = this.value.replace(/,/g, '.')">
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-3 col-lg-3 col-xl-3 mb-3">
                                <div class="form-group">
                                    <label>PH</label>
                                    <input type="text" name="ph" id="ph" inputmode="decimal" class="form-control form-control-solid border-secondary" oninput="this.value = this.value.replace(/,/g, '.')">
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-3 col-lg-3 col-xl-3 mb-3">
                                <div class="form-group">
                                    <label>MV</label>
                                    <input type="text" name="mv" id="mv" inputmode="decimal" class="form-control form-control-solid border-secondary" oninput="this.value = this.value.replace(/,/g, '.')">
                                </div>
                            </div>

                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-3">
                                <div class="form-group">
                                    <label>Acción Correctiva</label>
                                    <input type="text" name="accion_correctiva" id="accion_correctiva" class="form-control form-control-solid border-secondary text-uppercase">
                                </div>
                            </div>
                        </div>
                        <br>


                        <br>
                        <div class="separator separator-dotted border-secondary my-5"></div>
                        <div class="row">
                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                <button type="submit" class="btn outline-2 mt-2" id="ValidarInformacionMuestra">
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
