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

                    <form action="{{ route('aplicadores.quimicosPozo.muestras.save', $quimicosPozos->id) }}" class="mt-2 Registro-guardar" method="POST">
                        @csrf


                         <div class="row">
                            <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-3">
                                <div class="form-group">
                                    <label>Exportadora <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid border-secondary" name="exportadora_id" id="exportadora_id" aria-label="Select example" required="">
                                        <option></option>
                                        @foreach ($exportadoras as $item)
                                            <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-3">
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

                            <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-3">
                                <div class="form-group">
                                    <label>CSG <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid border-secondary" name="csg" id="csg"  data-control="select2" data-placeholder="Seleccione Productor" data-dropdown-parent="#agregarMuestras" data-allow-clear="true" required="">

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
                                    <label>Variedad <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid border-secondary" name="variedad_id" id="variedad_id" aria-label="Select example" required="">

                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-3">
                                <div class="form-group">
                                    <label>Fecha <span class="text-danger">*</span></label>
                                    <input type="date" name="fecha_muestra" value="{{ $quimicosPozos->fecha->format('Y-m-d') }}" class="form-control form-control-solid border-secondary"  required="">
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-3">
                                <div class="form-group">
                                    <label>Hora <span class="text-danger">*</span></label>
                                    <input type="time" name="hora" id="hora" value="{{ $hora }}" class="form-control form-control-solid border-secondary" required="">
                                </div>
                            </div>

                            <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-3">
                                <div class="form-group">
                                    <label>Producto <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid border-secondary" name="producto_id" id="producto_id" aria-label="Select example" required="">

                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-3">
                                <div class="form-group">
                                    <label>Unid. Medida</label>
                                    <input type="text" name="unidad_medida" id="unidad_medida" class="form-control form-control-solid border-secondary text-uppercase" readonly>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-2">
                                <div class="form-group">
                                    <label>Dosis Aplicada <span class="text-danger">*</span></label>
                                    <input type="text" name="dosis_aplicada" id="dosis_aplicada" inputmode="numeric" class="form-control form-control-solid border-secondary SPC" required="">
                                </div>
                            </div>

                            <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-2">
                                <div class="form-group">
                                    <label>Calificación <span class="text-danger">*</span></label>
                                    <input type="text" name="calificacion" id="calificacion" class="form-control form-control-solid text-uppercase" readonly required="">
                                </div>
                            </div>

                            <div id="alertaTemperaturas"></div>

                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-3">
                                <div class="form-group">
                                    <label>Acción Correctiva</label>
                                    <input type="text" name="observaciones_muestra" id="observaciones_muestra" class="form-control form-control-solid border-secondary text-uppercase">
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
