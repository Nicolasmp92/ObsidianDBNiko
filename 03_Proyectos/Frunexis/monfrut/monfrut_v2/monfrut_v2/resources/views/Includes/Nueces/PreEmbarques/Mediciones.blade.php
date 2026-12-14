@if ($sumaCalibres > 0 || $sumaColores > 0)
    <section class="mt-3">
        <div class="card no-border shadow">
            <div class="card-body">


                <div class="row">

                    <!--Grafico Calibres-->
                    <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">

                        <div class="row">
                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-3">
                                <div class="d-flex">
                                    <span class="svg-icon svg-icon-3 svg-icon-success">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                    <h5 class="ml-3 fs-7">RESULTADOS CALIBRES</h5>
                                </div>

                                <div style="width: 80%" class="separator separator-dotted border-secondary"></div>
                            </div>
                        </div>

                        <section class="mt-3">
                            <figure class="highcharts-figure">
                                <div id="graficaCalibres"></div>
                            </figure>
                        </section>
                    </div>


                    <!--Grafico cOLORES-->
                    <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">

                        <div class="row">
                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-3">
                                <div class="d-flex">
                                    <span class="svg-icon svg-icon-3 svg-icon-success">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                    <h5 class="ml-3 fs-7">RESULTADOS COLORES</h5>
                                </div>

                                <div style="width: 80%" class="separator separator-dotted border-secondary"></div>
                            </div>
                        </div>

                        <section class="mt-3">
                            <figure class="highcharts-figure">
                                <div id="graficaColores"></div>
                            </figure>
                        </section>
                    </div>
                </div>


            </div>
    </div>
    </section>
@endif





<!--Imagenes-->
@if ($imagenCount > 0)
    <section class="mt-3">
        <div class="card no-border shadow">
            <div class="card-body">
                <div class="row">
                    <div class="col-10 col-md-7 col-lg-7 col-xl-7">
                        <div class="d-flex">
                            <span class="svg-icon svg-icon-4 svg-icon-success">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                </svg>
                            </span>
                            <h5 class="ml-3 fs-7">IMAGENES EN MUESTRA</h5>
                        </div>

                        <div style="width: 80%" class="separator separator-dotted border-secondary"></div>
                        <br>
                    </div>

                    <div class="col-2 col-md-5 col-lg-5 col-xl-5 d-flex justify-content-end d-flex align-items-center">
                        <button class="btn btn-icon btn-outline btn-outline-dashed btn-outline-danger btn-active-light-danger btn-sm" data-bs-toggle="modal" data-bs-target="#eliminarImagenes">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </div>
                </div>
                <br>

                <form action="{{ route('nueces.preEmbarques.imagenes.update') }}" class="Update-registro" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row mt-4">
                        @foreach ($imagenes as $item)
                            <div class="col-12 col-md-3 col-lg-2 col-xl-2 mb-5">
                                <div>
                                    <input type="hidden" name="imagen[]" value="{{ $item->id }}">
                                    <div class="text-center">

                                        <a href="{{ $imgInspecciones }}{{ $item->imagenes }}" data-caption="{{ $item->descripcion }}"  class="fancybox imagen" data-fancybox="gallery1">
                                            <img  src="{{ $imgInspecciones }}{{ $item->imagenes }}" class="shadow pull-up imagenes" alt="">
                                        </a>

                                        <input type="text" name="descripcion[]" value="{{ $item->descripcion }}" class="form-control form-control-solid text-center border-secondary text-uppercase mt-2">

                                        {{-- <select style="height: 40px" class="form-select form-select-solid border border-secondary mt-2 text-center" name="descripcion[]" data-control="select2" data-placeholder="Seleccione Nombre" data-allow-clear="true" required="">
                                            <option value="{{ $item->descripcion }}">{{ $item->descripcion }}</option>
                                            <option value="APPEARANCE">APARIENCIA</option>
                                            <option value="OPENING CONTAINER">APERTURA CONTENEDOR</option>
                                            <option value="CONTAINER NUMBER">NUMERO CONTENEDOR</option>
                                            <option value="HUMIDITY">HUMEDAD</option>
                                            <option value="ORDER">ORDEN</option>
                                            <option value="SAMPLE WEIGHT">PESO MUESTRA</option>
                                            <option value="SEED WEIGHT">PESO SEMILLAS</option>
                                            <option value="SEEDS">SEMILLAS</option>
                                            <option value="SAMPLE WEIGHT CALIBERS">PESO MUESTRA CALIBRES</option>

                                            <!--ENTERNOS-->
                                            <option value="OPEN SHELL">CASCO ABIERTO</option>
                                            <option value="BROKEN NUT">NUEZ QUEBRADA</option>
                                            <option value="CRACKED NUT">NUEZ TRIZADA</option>
                                            <option value="SPLIT NUT">NUEZ PARTIDA</option>
                                            <option value="ADHERED HUSK">PELON ADHERIDO</option>
                                            <option value="MILD STAINS">MANCHAS LEVES</option>
                                            <option value="SEVERE STAINS">MANCHAS GRAVES</option>
                                            <option value="IMPERFECT SHELL">CASCARA IMPERFECTA</option>
                                            <option value="LIGHT GOLDEN STAIN">MANCHA DORADA LEVE</option>
                                            <option value="SEVERE GOLDEN STAIN">MANCHA DORADA SEVERO</option>
                                            <option value="HEALTHY SHELL">CASCARA SANA</option>
                                            <option value="OTHER EXTERNAL">OTROS EXTERNOS</option>

                                            <!-- INTERNOS -->
                                            <option value="INSECT DAMAGE">DAÑO DE INSECTOS</option>
                                            <option value="ACTIVE MOLD">HONGO ACTIVO</option>
                                            <option value="INACTIVE MOLD">HONGO INACTIVO</option>
                                            <option value="MILD DRYNESS">RESECAS LEVES</option>
                                            <option value="SEVERE DRYNESS">RESECAS GRAVES</option>
                                            <option value="EMPTY NUTS">VANAS</option>
                                            <option value="ORANGE STAIN">MANCHA NARANJA</option>
                                            <option value="RANCIDITY">RANCIDEZ</option>
                                            <option value="ADHERED MEMBRANE">MEMBRANA ADHERIDA</option>
                                            <option value="HEALTHY SEED">SEMILLA SANA</option>
                                            <option value="OTHER INTERNAL">OTROS INTERNOS</option>
                                            <option value="SIZES">CALIBRES</option>
                                            <option value="COLORS">COLORES</option>
                                            <option value="PRE SIZE">PRECALIBRE</option>
                                            <option value="YELLOWISH">AMARILLAS</option>
                                        </select> --}}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <br>

                    <div class="separator separator-dotted border-secondary my-1"></div>
                    <div class="row">
                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                            <button type="submit" class="btn outline-2 mt-2">
                                Actualizar Imágenes <i class="fa-solid fa-floppy-disk ml-1"></i>
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </section>
@endif





















