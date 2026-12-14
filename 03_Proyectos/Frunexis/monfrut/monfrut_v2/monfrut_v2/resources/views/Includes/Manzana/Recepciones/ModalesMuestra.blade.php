        <!--Calibres-->
        <section>
            <div class="modal fade" tabindex="-1" id="agregarCalibres">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content no-border">
                        <div style="height: 60px" class="modal-header no-border azul-tabla">
                            <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR MUESTRAS DE CALIBRE | LOTE: {{ $recepciones->lote }}</h3>
                            <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                <i class="fa-solid fa-xmark"></i>
                            </div>
                        </div>

                        <div class="modal-body">

                            <form action="{{ route('manzana.recepciones.calibres.save', $recepciones->id) }}" class="mt-2 Registro-guardar" method="POST">
                                @csrf

                                <!--Input Hidden-->
                                <input type="hidden" name="numero_muestra" value="{{ $muestraFisrt->numero }}">

                                <div class="row">
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3"></div>
                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                        <div class="form-group">
                                            <label>Indique un número de muestras <span class="text-danger">*</span></label>
                                            <input type="text" name="muestras_calibres" id="muestras_calibres" placeholder="N°" inputmode="numeric" class="form-control form-control-solid border-secondary text-center font-weight-bold SPC"  required="">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3"></div>
                                </div>

                                <br>
                                <div class="separator separator-dotted border-secondary my-5"></div>
                                <div class="row">
                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                        <button type="submit" class="btn outline-2 mt-2" onclick="return confirFormMuestrasCalibres(event);">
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


         <!--Temperaturas-->
         <section>
            <div class="modal fade" tabindex="-1" id="agregarTemperaturas">
                <div class="modal-dialog default">
                    <div class="modal-content no-border">
                        <div style="height: 60px" class="modal-header no-border azul-tabla">
                            <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR MUESTRAS DE TEMPERATURAS | LOTE: {{ $recepciones->lote }}</h3>
                            <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                <i class="fa-solid fa-xmark"></i>
                            </div>
                        </div>

                        <div class="modal-body">

                            <form action="{{ route('manzana.recepciones.temperaturas.save', $recepciones->id) }}" class="mt-2 Registro-guardar" method="POST">
                                @csrf

                                <!--Input Hidden-->
                                <input type="hidden" name="numero_muestra" value="{{ $muestraFisrt->numero }}">

                                <div class="row">
                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                        <div class="form-group">
                                            <label>Indique un número de muestras <span class="text-danger">*</span></label>
                                            <input type="text" name="muestras_temperaturas" id="muestras_temperaturas" placeholder="N°" inputmode="numeric" class="form-control form-control-solid border-secondary text-center font-weight-bold SPC"  required="">
                                        </div>
                                    </div>
                                </div>

                                <br>
                                <div class="separator separator-dotted border-secondary my-5"></div>
                                <div class="row">
                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                        <button type="submit" class="btn outline-2 mt-2" onclick="return confirFormMuestrasTemperaturas(event);">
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
                            <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR IMAGENES A MUESTRA | LOTE: {{ $recepciones->lote }}</h3>
                            <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                <i class="fa-solid fa-xmark"></i>
                            </div>
                        </div>

                        <div class="modal-body">

                            <form action="{{ route('manzana.recepciones.imagenes.save', $recepciones->id) }}" class="mt-2 Registro-guardar" method="POST" enctype="multipart/form-data">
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
                            <h3 style="font-size: 12px" class="modal-title text-white">ELIMINAR IMAGENES | LOTE: {{ $recepciones->lote }}</h3>
                            <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                <i class="fa-solid fa-xmark"></i>
                            </div>
                        </div>

                        <div class="modal-body">

                            <form action="{{ route('manzana.recepciones.imagenes.delete') }}" method="POST" class="Registro-delete" enctype="multipart/form-data">
                                @csrf
                                @method('delete')

                                <div class="row">
                                    @foreach ($imagenes as $item)
                                    <input type="hidden" name="imagen[]" value="{{ $item->id }}">

                                    <div class="col-12 col-md-3 col-lg-4 col-xl-3  mb-10">
                                        <div class="d-flex justify-content-center">
                                            <img style="width: 85%; margin:auto" src="{{ $imgInspecciones }}{{ $item->imagen }}" alt=""/>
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
