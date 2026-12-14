     <!--Calibres-->
     <section>
        <div class="modal fade" tabindex="-1" id="agregarCalibres">
            <div class="modal-dialog modal-lg-2">
                <div class="modal-content no-border">
                    <div style="height: 60px" class="modal-header no-border azul-tabla">
                        <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR CALIBRES</h3>
                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa-solid fa-xmark"></i>
                        </div>
                    </div>

                    <div class="modal-body">

                        <form action="{{ route('PreCosechas.Dagen.calibres.update', $muestraFisrt->id) }}" class="mt-2 Registro-guardar" method="POST">
                            @csrf
                            @method('PUT')


                            <!--Input Hidden-->
                            {{-- <input type="hidden" name="numero_muestra" value="{{ $muestraFisrt->numero }}"> --}}

                            <div class="row">
                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group text-input">
                                        <label>Peso/Frutos <span class="text-danger">*</span></label>
                                        <input type="text" name="muestra_calibres" value="{{ $muestraFisrt->muestra_calibres }}" id="muestra_calibres" inputmode="numeric" class="form-control form-control-solid border-secondary SPC" required="" onkeyup="PreCosechaDagen();">
                                    </div>
                                </div>
                            </div>
                            <br>

                            <div class="row">
                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                    <div class="form-group  text-center">
                                        <label><strong>Precalibre</strong></label>
                                       <div>
                                        <div class="row">
                                            <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                <input type="text" name="cal_precalibre" value="{{ $muestraFisrt->cal_precalibre }}" id="cal_precalibre" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" onkeyup="PreCosechaDagen();">
                                            </div>
                                            <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                <input type="text" name="cal_precalibre_porcent" value="{{ $muestraFisrt->cal_precalibre_porcent }}" id="cal_precalibre_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="PreCosechaDagen();">
                                            </div>
                                        </div>
                                       </div>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                    <div class="form-group  text-center">
                                        <label><strong>XL</strong></label>
                                       <div>
                                        <div class="row">
                                            <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                <input type="text" name="cal_xl" value="{{ $muestraFisrt->cal_xl }}" id="cal_xl" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" onkeyup="PreCosechaDagen();">
                                            </div>
                                            <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                <input type="text" name="cal_xl_porcent" value="{{ $muestraFisrt->cal_xl_porcent }}" id="cal_xl_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="PreCosechaDagen();">
                                            </div>
                                        </div>
                                       </div>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                    <div class="form-group  text-center">
                                        <label><strong>J</strong></label>
                                       <div>
                                        <div class="row">
                                            <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                <input type="text" name="cal_j" value="{{ $muestraFisrt->cal_j }}" id="cal_j" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" onkeyup="PreCosechaDagen();">
                                            </div>
                                            <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                <input type="text" name="cal_j_porcent" value="{{ $muestraFisrt->cal_j_porcent }}" id="cal_j_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="PreCosechaDagen();">
                                            </div>
                                        </div>
                                       </div>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                    <div class="form-group  text-center">
                                        <label><strong>2J</strong></label>
                                       <div>
                                        <div class="row">
                                            <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                <input type="text" name="cal_2j" value="{{ $muestraFisrt->cal_2j }}" id="cal_2j" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" onkeyup="PreCosechaDagen();">
                                            </div>
                                            <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                <input type="text" name="cal_2j_porcent" value="{{ $muestraFisrt->cal_2j_porcent }}" id="cal_2j_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="PreCosechaDagen();">
                                            </div>
                                        </div>
                                       </div>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                    <div class="form-group  text-center">
                                        <label><strong>3J</strong></label>
                                       <div>
                                        <div class="row">
                                            <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                <input type="text" name="cal_3j" value="{{ $muestraFisrt->cal_3j }}" id="cal_3j" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" onkeyup="PreCosechaDagen();">
                                            </div>
                                            <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                <input type="text" name="cal_3j_porcent" value="{{ $muestraFisrt->cal_3j_porcent }}" id="cal_3j_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="PreCosechaDagen();">
                                            </div>
                                        </div>
                                       </div>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                    <div class="form-group  text-center">
                                        <label><strong>4J</strong></label>
                                       <div>
                                        <div class="row">
                                            <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                <input type="text" name="cal_4j" value="{{ $muestraFisrt->cal_4j }}" id="cal_4j" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" onkeyup="PreCosechaDagen();">
                                            </div>
                                            <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                <input type="text" name="cal_4j_porcent" value="{{ $muestraFisrt->cal_4j_porcent }}" id="cal_4j_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="PreCosechaDagen();">
                                            </div>
                                        </div>
                                       </div>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                    <div class="form-group  text-center">
                                        <label><strong>Total %</strong></label>
                                       <div>
                                        <div class="row">
                                            <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                                                <input type="text" id="total_calibres_porcent" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="PreCosechaDagen();">
                                            </div>
                                        </div>
                                       </div>
                                    </div>
                                </div>
                            </div>
                            <br>

                            <div id="AvisoResultadosCalibres"></div>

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


    <!--Colores-->
    <section>
        <div class="modal fade" tabindex="-1" id="agregarColores">
            <div class="modal-dialog modal-lg-2">
                <div class="modal-content no-border">
                    <div style="height: 60px" class="modal-header no-border azul-tabla">
                        <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR COLORES</h3>
                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa-solid fa-xmark"></i>
                        </div>
                    </div>

                    <div class="modal-body">

                        <form action="{{ route('PreCosechas.Dagen.colores.update', $muestraFisrt->id) }}" class="mt-2 Registro-guardar" method="POST">
                            @csrf
                            @method('PUT')


                            <!--Input Hidden-->
                            {{-- <input type="hidden" name="numero_muestra" value="{{ $muestraFisrt->numero }}"> --}}

                            <div class="row">
                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group text-input">
                                        <label>Peso/Frutos <span class="text-danger">*</span></label>
                                        <input type="text" name="muestra_colores" value="{{ $muestraFisrt->muestra_colores }}" id="muestra_colores" inputmode="numeric" class="form-control form-control-solid border-secondary SPC" required="" onkeyup="PreCosechaDagen();">
                                    </div>
                                </div>
                            </div>
                            <br>

                            <div class="row">
                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                    <div class="form-group  text-center">
                                        <label><strong>< 30%</strong></label>
                                       <div>
                                        <div class="row">
                                            <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                <input type="text" name="color_menos_30" value="{{ $muestraFisrt->color_menos_30 }}" id="color_menos_30" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" onkeyup="PreCosechaDagen();">
                                            </div>
                                            <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                <input type="text" name="color_menos_30_porcent" value="{{ $muestraFisrt->color_menos_30_porcent }}" id="color_menos_30_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="PreCosechaDagen();">
                                            </div>
                                        </div>
                                       </div>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                    <div class="form-group  text-center">
                                        <label><strong>30% - 50%</strong></label>
                                       <div>
                                        <div class="row">
                                            <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                <input type="text" name="color_30_50" value="{{ $muestraFisrt->color_30_50 }}" id="color_30_50" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" onkeyup="PreCosechaDagen();">
                                            </div>
                                            <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                <input type="text" name="color_30_50_porcent" value="{{ $muestraFisrt->color_30_50_porcent }}" id="color_30_50_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="PreCosechaDagen();">
                                            </div>
                                        </div>
                                       </div>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                    <div class="form-group  text-center">
                                        <label><strong>50% - 70%</strong></label>
                                       <div>
                                        <div class="row">
                                            <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                <input type="text" name="color_50_70" value="{{ $muestraFisrt->color_50_70 }}" id="color_50_70" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" onkeyup="PreCosechaDagen();">
                                            </div>
                                            <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                <input type="text" name="color_50_70_porcent" value="{{ $muestraFisrt->color_50_70_porcent }}" id="color_50_70_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="PreCosechaDagen();">
                                            </div>
                                        </div>
                                       </div>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                    <div class="form-group  text-center">
                                        <label><strong>> 70%</strong></label>
                                       <div>
                                        <div class="row">
                                            <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                <input type="text" name="color_mayor_70" value="{{ $muestraFisrt->color_mayor_70 }}" id="color_mayor_70" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" onkeyup="PreCosechaDagen();">
                                            </div>
                                            <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                <input type="text" name="color_mayor_70_porcent" value="{{ $muestraFisrt->color_mayor_70_porcent }}" id="color_mayor_70_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="PreCosechaDagen();">
                                            </div>
                                        </div>
                                       </div>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                    <div class="form-group  text-center">
                                        <label><strong>Total %</strong></label>
                                       <div>
                                        <div class="row">
                                            <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                                                <input type="text" id="total_colores_porcent" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="PreCosechaDagen();">
                                            </div>
                                        </div>
                                       </div>
                                    </div>
                                </div>
                            </div>
                            <br>

                            <div id="AvisoResultadosColores"></div>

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



    <!--Imagenes-->
    <section>
        <div class="modal fade" tabindex="-1" id="agregarImagenes">
            <div class="modal-dialog modal-lg">
                <div class="modal-content no-border">
                    <div style="height: 60px" class="modal-header no-border azul-tabla">
                        <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR IMAGENES A MUESTRA</h3>
                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa-solid fa-xmark"></i>
                        </div>
                    </div>

                    <div class="modal-body">

                        <form action="{{ route('PreCosechas.Dagen.imagenes.save', $precosechas->id) }}" class="mt-2 Registro-guardar" method="POST" enctype="multipart/form-data">
                            @csrf

                            <!--Input Hidden-->
                            <input type="hidden" name="numero_muestra" value="{{ $muestraFisrt->numero }}">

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
                        <h3 style="font-size: 12px" class="modal-title text-white">ELIMINAR IMAGENES</h3>
                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa-solid fa-xmark"></i>
                        </div>
                    </div>

                    <div class="modal-body">

                        <form action="{{ route('PreCosechas.Dagen.imagenes.delete') }}" method="POST" class="Registro-delete" enctype="multipart/form-data">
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



