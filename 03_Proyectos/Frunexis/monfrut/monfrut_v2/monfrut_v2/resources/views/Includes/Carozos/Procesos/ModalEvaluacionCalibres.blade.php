<!--Modal-->
<div class="modal fade" tabindex="-1" id="agregarEvaluacionCalibres">
    <div class="modal-dialog modal-xl">
        <div class="modal-content no-border">
            <div style="height: 60px" class="modal-header no-border azul-tabla">
                <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR MUESTRA EVALUACION DE CALIBRES</h3>
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                    <i class="fa-solid fa-xmark"></i>
                </div>
            </div>

            <div class="modal-body">


                <div class="row ">
                    <form action="{{ route('carozos.procesos.evaluacionCalibres.save', $procesos->id) }}" class="Registro-guardar" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-1">
                                <div class="form-group">
                                    <label>Hora</label>
                                    <input type="time" name="hora" value="{{ $hora }}" class="form-control form-control-solid border border-secondary">
                                </div>
                            </div>
                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-1">
                                <div class="form-group">
                                    <label>Inspector <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid border border-secondary" name="inspector" aria-label="Select example" required="">
                                        <option></option>
                                        @foreach ($inspectores as $item)
                                            <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-1">
                                <div class="form-group">
                                    <label>Calibre <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid border border-secondary" name="calibre_id" id="calibre_id" aria-label="Select example" required="">
                                        <option></option>
                                        @foreach ($calibres as $item)
                                            <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                <div class="form-group">
                                    <label>Rango Mín <span class="text-danger">*</span></label>
                                    <input type="text" name="rango_min" id="rango_min" inputmode="numeric" class="form-control form-control-solid border-secondary text-center font-weight-bold" required="">
                                </div>
                            </div>

                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                <div class="form-group">
                                    <label>Rango Máx <span class="text-danger">*</span></label>
                                    <input type="text" name="rango_max" id="rango_max" inputmode="numeric" class="form-control form-control-solid border-secondary text-center font-weight-bold" required="">
                                </div>
                            </div>

                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                <div class="form-group">
                                    <label>Salida <span class="text-danger">*</span></label>
                                    <input type="text" name="salida" id="salida" class="form-control form-control-solid border-secondary text-center font-weight-bold" required="">
                                </div>
                            </div>

                            <!--Input Hidden-->
                            <input type="hidden" name="tipo_medicion" id="tipo_medicion">

                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                <div class="form-group">
                                    <label>Cant. Frutos </label>
                                    <input type="text" name="frutos_evaluados" id="frutos_evaluados" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC" readonly>
                                </div>
                            </div>

                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                <div class="form-group">
                                    <label>Bajo Calibre </label>
                                    <input type="text" name="bajo_calibre_porcent" id="bajo_calibre_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SC" readonly>
                                </div>
                            </div>

                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                <div class="form-group">
                                    <label>Sobre Calibre </label>
                                    <input type="text" name="sobre_calibre_porcent" id="sobre_calibre_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SC" readonly>
                                </div>
                            </div>

                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                <div class="form-group">
                                    <label>% Aceptado</label>
                                    <input type="text" name="aceptado_porcent" id="aceptado_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SC" readonly>
                                </div>
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                <div class="form-group">
                                    <label>1 </label>
                                    <input type="text" name="peso_1" id="peso_1" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                </div>
                            </div>

                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                <div class="form-group">
                                    <label>2 </label>
                                    <input type="text" name="peso_2" id="peso_2" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                </div>
                            </div>

                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                <div class="form-group">
                                    <label>3 </label>
                                    <input type="text" name="peso_3" id="peso_3" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                </div>
                            </div>

                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                <div class="form-group">
                                    <label>4 </label>
                                    <input type="text" name="peso_4" id="peso_4" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                </div>
                            </div>

                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                <div class="form-group">
                                    <label>5 </label>
                                    <input type="text" name="peso_5" id="peso_5" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                </div>
                            </div>

                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                <div class="form-group">
                                    <label>6 </label>
                                    <input type="text" name="peso_6" id="peso_6" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                </div>
                            </div>

                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                <div class="form-group">
                                    <label>7 </label>
                                    <input type="text" name="peso_7" id="peso_7" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                </div>
                            </div>

                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                <div class="form-group">
                                    <label>8 </label>
                                    <input type="text" name="peso_8" id="peso_8" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                </div>
                            </div>

                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                <div class="form-group">
                                    <label>9 </label>
                                    <input type="text" name="peso_9" id="peso_9" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                </div>
                            </div>

                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                <div class="form-group">
                                    <label>10 </label>
                                    <input type="text" name="peso_10" id="peso_10" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                </div>
                            </div>

                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                <div class="form-group">
                                    <label>11 </label>
                                    <input type="text" name="peso_11" id="peso_11" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                </div>
                            </div>

                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                <div class="form-group">
                                    <label>12 </label>
                                    <input type="text" name="peso_12" id="peso_12" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                </div>
                            </div>

                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                <div class="form-group">
                                    <label>13 </label>
                                    <input type="text" name="peso_13" id="peso_13" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                </div>
                            </div>

                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                <div class="form-group">
                                    <label>14 </label>
                                    <input type="text" name="peso_14" id="peso_14" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                </div>
                            </div>

                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                <div class="form-group">
                                    <label>15 </label>
                                    <input type="text" name="peso_15" id="peso_15" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                </div>
                            </div>

                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                <div class="form-group">
                                    <label>16 </label>
                                    <input type="text" name="peso_16" id="peso_16" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                </div>
                            </div>

                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                <div class="form-group">
                                    <label>17 </label>
                                    <input type="text" name="peso_17" id="peso_17" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                </div>
                            </div>

                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                <div class="form-group">
                                    <label>18 </label>
                                    <input type="text" name="peso_18" id="peso_18" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                </div>
                            </div>

                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                <div class="form-group">
                                    <label>19 </label>
                                    <input type="text" name="peso_19" id="peso_19" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                </div>
                            </div>

                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                <div class="form-group">
                                    <label>20 </label>
                                    <input type="text" name="peso_20" id="peso_20" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                </div>
                            </div>

                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                <div class="form-group">
                                    <label>21 </label>
                                    <input type="text" name="peso_21" id="peso_21" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                </div>
                            </div>

                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                <div class="form-group">
                                    <label>22 </label>
                                    <input type="text" name="peso_22" id="peso_22" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                </div>
                            </div>

                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                <div class="form-group">
                                    <label>23 </label>
                                    <input type="text" name="peso_23" id="peso_23" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                </div>
                            </div>

                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                <div class="form-group">
                                    <label>24 </label>
                                    <input type="text" name="peso_24" id="peso_24" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                </div>
                            </div>

                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                <div class="form-group">
                                    <label>25 </label>
                                    <input type="text" name="peso_25" id="peso_25" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                </div>
                            </div>

                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                <div class="form-group">
                                    <label>26 </label>
                                    <input type="text" name="peso_26" id="peso_26" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                </div>
                            </div>

                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                <div class="form-group">
                                    <label>27 </label>
                                    <input type="text" name="peso_27" id="peso_27" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                </div>
                            </div>

                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                <div class="form-group">
                                    <label>28 </label>
                                    <input type="text" name="peso_28" id="peso_28" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                </div>
                            </div>

                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                <div class="form-group">
                                    <label>29 </label>
                                    <input type="text" name="peso_29" id="peso_29" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                </div>
                            </div>

                            <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                <div class="form-group">
                                    <label>30 </label>
                                    <input type="text" name="peso_30" id="peso_30" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold SPC resultadosCalibresPesos">
                                </div>
                            </div>

                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-1">
                                <div class="form-group text-left">
                                    <label><strong>Observaciones</strong></label>
                                    <input type="text" name="observaciones" id="observaciones"  class="form-control form-control-solid border border-secondary text-uppercase">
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
                        <br>

                    </form>
                </div>


            </div>
        </div>
    </div>
</div>
