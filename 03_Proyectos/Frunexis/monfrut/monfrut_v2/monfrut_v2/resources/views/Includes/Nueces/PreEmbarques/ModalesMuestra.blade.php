        <!--Calibres-->
        <section>
            <div class="modal fade" tabindex="-1" id="agregarCalibres">
                <div class="modal-dialog modal-lg-2">
                    <div class="modal-content no-border">
                        <div style="height: 60px" class="modal-header no-border azul-tabla">
                            <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR MUESTRA DE CALIBRES A PRE EMBARQUE | {{ $preEmbarques->especie }}</h3>
                            <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                <i class="fa-solid fa-xmark"></i>
                            </div>
                        </div>

                        <div class="modal-body">

                            <form action="{{ route('nueces.preEmbarques.calibres.update', $preEmbarques->id) }}" class="mt-2 Registro-guardar" method="POST">
                                @csrf
                                @method('PUT')

                                <!--Input Hidden-->
                                <input type="hidden" name="muestra_id" value="{{ $muestraFisrt->id }}">

                                <div class="row">
                                    <div class="col-12 col-md-6 col-lg-3 col-xl-3 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>> 36</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cal_mayor_36" id="cal_mayor_36" value="{{ $muestraFisrt->cal_mayor_36 }}" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="Grs" onkeyup="MuestraPreEmbarquesNueces();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cal_mayor_36_porcent" id="cal_mayor_36_porcent" value="{{ $muestraFisrt->cal_mayor_36_porcent }}" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraPreEmbarquesNueces();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6 col-lg-3 col-xl-3 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>34-36</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cal_34_36" id="cal_34_36" value="{{ $muestraFisrt->cal_34_36 }}" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="Grs" onkeyup="MuestraPreEmbarquesNueces();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cal_34_36_porcent" id="cal_34_36_porcent" value="{{ $muestraFisrt->cal_34_36_porcent }}" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraPreEmbarquesNueces();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6 col-lg-3 col-xl-3 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>32-34</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cal_32_34" id="cal_32_34" value="{{ $muestraFisrt->cal_32_34 }}" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="Grs" onkeyup="MuestraPreEmbarquesNueces();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cal_32_34_porcent" id="cal_32_34_porcent" value="{{ $muestraFisrt->cal_32_34_porcent }}" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraPreEmbarquesNueces();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6 col-lg-3 col-xl-3 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>30-32</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cal_30_32" id="cal_30_32" value="{{ $muestraFisrt->cal_30_32 }}" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="Grs" onkeyup="MuestraPreEmbarquesNueces();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cal_30_32_porcent" id="cal_30_32_porcent" value="{{ $muestraFisrt->cal_30_32_porcent }}" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraPreEmbarquesNueces();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6 col-lg-3 col-xl-3 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>28-30</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cal_28_30" id="cal_28_30" value="{{ $muestraFisrt->cal_28_30 }}" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="Grs" onkeyup="MuestraPreEmbarquesNueces();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cal_28_30_porcent" id="cal_28_30_porcent" value="{{ $muestraFisrt->cal_28_30_porcent }}" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraPreEmbarquesNueces();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6 col-lg-3 col-xl-3 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>26-28</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cal_26_28" id="cal_26_28" value="{{ $muestraFisrt->cal_26_28 }}" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="Grs" onkeyup="MuestraPreEmbarquesNueces();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cal_26_28_porcent" id="cal_26_28_porcent" value="{{ $muestraFisrt->cal_26_28_porcent }}" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraPreEmbarquesNueces();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6 col-lg-3 col-xl-3 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>< 26</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cal_menor_26" id="cal_menor_26" value="{{ $muestraFisrt->cal_menor_26 }}" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="Grs" onkeyup="MuestraPreEmbarquesNueces();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cal_menor_26_porcent" id="cal_menor_26_porcent" value="{{ $muestraFisrt->cal_menor_26_porcent }}" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraPreEmbarquesNueces();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6 col-lg-3 col-xl-3 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>Precalibre</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="precalibre" id="precalibre" value="{{ $muestraFisrt->precalibre }}" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="Grs" readonly onkeyup="MuestraPreEmbarquesNueces();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="precalibre_porcent" id="precalibre_porcent" value="{{ $muestraFisrt->precalibre_porcent }}" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraPreEmbarquesNueces();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>
                                </div>
                                <br>

                                <div class="row">
                                    <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>Frutos Muestra</strong></label>
                                            <input type="text" id="total_muestra_calibres" inputmode="numeric" class="form-control form-control-solid  SC text-center font-weight-bold" readonly placeholder="Grs" onkeyup="MuestraPreEmbarquesNueces();">
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>Frutos Evaluación</strong></label>
                                            <input type="text" id="total_gramos_calibres" inputmode="numeric" class="form-control form-control-solid  SC text-center font-weight-bold" readonly placeholder="Grs" onkeyup="MuestraPreEmbarquesNueces();">
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>Total %</strong></label>
                                            <input type="text" id="total_porcentaje_calibres" inputmode="numeric" class="form-control form-control-solid  SP text-center font-weight-bold" readonly placeholder="%" onkeyup="MuestraPreEmbarquesNueces();">
                                        </div>
                                    </div>
                                </div>
                                <br>

                                <div id="alerta_evaluacion_calibres"></div>

                                <br>
                                <div class="separator separator-dotted border-secondary my-5"></div>
                                <div class="row">
                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end" onclick="return confirmPorcentCalibres(event);">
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


         <!--Colores-->
         <section>
            <div class="modal fade" tabindex="-1" id="agregarColores">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content no-border">
                        <div style="height: 60px" class="modal-header no-border azul-tabla">
                            <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR MUESTRA DE COLORES A PRE EMBARQUE | {{ $preEmbarques->especie }}</h3>
                            <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                <i class="fa-solid fa-xmark"></i>
                            </div>
                        </div>

                        <div class="modal-body">

                            <form action="{{ route('nueces.preEmbarques.colores.update', $preEmbarques->id) }}" class="mt-2 Registro-guardar" method="POST">
                                @csrf
                                @method('PUT')

                                <!--Input Hidden-->
                                 <input type="hidden" name="muestra_id" value="{{ $muestraFisrt->id }}">

                                <div class="row">
                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>Extra Light</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="extra_light" id="extra_light" value="{{ $muestraFisrt->extra_light }}" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraPreEmbarquesNueces();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="extra_light_porcent" id="extra_light_porcent" value="{{ $muestraFisrt->extra_light_porcent }}" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraPreEmbarquesNueces();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>Light</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="light" id="light" value="{{ $muestraFisrt->light }}" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraPreEmbarquesNueces();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="light_porcent" id="light_porcent" value="{{ $muestraFisrt->light_porcent }}" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraPreEmbarquesNueces();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>Light Ambar</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="light_ambar" id="light_ambar" value="{{ $muestraFisrt->light_ambar }}" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraPreEmbarquesNueces();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="light_ambar_porcent" id="light_ambar_porcent" value="{{ $muestraFisrt->light_ambar_porcent }}" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraPreEmbarquesNueces();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>Ambar</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="ambar" id="ambar" value="{{ $muestraFisrt->ambar }}" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraPreEmbarquesNueces();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="ambar_porcent" id="ambar_porcent" value="{{ $muestraFisrt->ambar_porcent }}" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraPreEmbarquesNueces();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>Amarillas</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="amarillas" id="amarillas" value="{{ $muestraFisrt->amarillas }}" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraPreEmbarquesNueces();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="amarillas_porcent" id="amarillas_porcent" value="{{ $muestraFisrt->amarillas_porcent }}" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraPreEmbarquesNueces();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>
                                </div>
                                <br>

                                <div class="row">
                                    <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>Frutos Muestra</strong></label>
                                            <input type="text" id="total_frutos_muestra" inputmode="numeric" class="form-control form-control-solid  SC text-center font-weight-bold" readonly placeholder="N°" onkeyup="MuestraPreEmbarquesNueces();">
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>Frutos Evaluación</strong></label>
                                            <input type="text" id="total_frutos_colores" inputmode="numeric" class="form-control form-control-solid  SC text-center font-weight-bold" readonly placeholder="N°" onkeyup="MuestraPreEmbarquesNueces();">
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>Total %</strong></label>
                                            <input type="text" id="total_porcentaje_colores" inputmode="numeric" class="form-control form-control-solid  SP text-center font-weight-bold" readonly placeholder="%" onkeyup="MuestraPreEmbarquesNueces();">
                                        </div>
                                    </div>
                                </div>
                                <br>

                                <div id="alerta_evaluacion_colores"></div>
                                <br>

                                <div class="separator separator-dotted border-secondary my-5"></div>
                                <div class="row">
                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end" onclick="return confirmPorcentColores(event);">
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


        <!--Imagenes-->
        <section>
            <div class="modal fade" tabindex="-1" id="agregarImagenes">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content no-border">
                        <div style="height: 60px" class="modal-header no-border azul-tabla">
                            <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR IMAGENES A PRE EMBARQUE | {{ $preEmbarques->especie }}</h3>
                            <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                <i class="fa-solid fa-xmark"></i>
                            </div>
                        </div>

                        <div class="modal-body">

                            <form action="{{ route('nueces.preEmbarques.imagenes.save', $preEmbarques->id) }}" class="mt-2 Registro-guardar" method="POST" enctype="multipart/form-data">
                                @csrf

                                <!--Input Hidden-->
                                 <input type="hidden" name="muestra_id" value="{{ $muestraFisrt->id }}">

                                <div class="row">
                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                        <div class="form-group text-input">
                                            <label>Agregar Imágenes <span class="text-danger">*</span></label>
                                            <input type="file" name="destino[]" accept="image/*" multiple class="form-control form-control-solid border border-secondary" required="">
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


        <!--Eliminar Imagenes-->
        <section>
            <div class="modal fade" tabindex="-1" id="eliminarImagenes">
                <div class="modal-dialog modal-lg-2">
                    <div class="modal-content no-border">
                        <div style="height: 60px" class="modal-header no-border azul-tabla">
                            <h3 style="font-size: 12px" class="modal-title text-white">ELIMINAR IMAGENES DE PRE EMBARQUE | {{ $preEmbarques->especie }}</h3>
                            <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                <i class="fa-solid fa-xmark"></i>
                            </div>
                        </div>

                        <div class="modal-body">

                            <form action="{{ route('nueces.preEmbarques.imagenes.delete') }}" method="POST" class="Registro-delete" enctype="multipart/form-data">
                                @csrf
                                @method('delete')

                                <div class="row">
                                    @foreach ($imagenes as $item)
                                    <input type="hidden" name="imagen[]" value="{{ $item->id }}">

                                    <div class="col-12 col-md-3 col-lg-4 col-xl-3  mb-10">
                                        <div class="d-flex justify-content-center">
                                            <img style="width: 85%; margin:auto" src="{{ $imgInspecciones }}{{ $item->imagenes }}" alt=""/>
                                            <input style="position: absolute; width: 19px; height:19px; right: 0;" class="check-box-reporte mr-4 border border-success" id="DeleteMultipleCheck" type="checkbox"  value="{{ $item->id }}" name="borrarRegistros[]">
                                        </div>
                                    </div>
                                    @endforeach
                                </div>

                                <br>
                                @if ($imagenCount > 0)
                                    <div class="separator separator-dotted border-secondary my-5"></div>
                                    <div class="row">
                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                            <button type="submit" class="btn btn-outline btn-outline-dashed btn-outline-danger btn-active-light-danger mt-2">
                                                Eliminar <i class="fa-solid fa-floppy-disk ml-1"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <br>
                                @endif
                            </form>

                        </div>
                    </div>
                </div>
            </div>

        </section>
        <!--Fin Modales-->
