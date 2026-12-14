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

                <form action="{{ route('nueces.recepciones.imagenes.update') }}" class="Update-registro" method="POST" enctype="multipart/form-data">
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

                                        <select style="height: 40px" class="form-select form-select-solid border border-secondary mt-2 text-center" name="descripcion[]" data-control="select2" data-placeholder="Seleccione Nombre" data-allow-clear="true" required="">
                                            <option value="{{ $item->descripcion }}">{{ $item->descripcion }}</option>
                                            <option value="APARIENCIA">APARIENCIA</option>
                                            <option value="APARIENCIA DE BINS">APARIENCIA DE BINS</option>
                                            <option value="TEMPERATURAS">TEMPERATURAS</option>
                                            <option value="ETIQUETA DE CAMPO">ETIQUETA DE CAMPO</option>
                                            <option value="GUÍA">GUÍA</option>
                                            <option value="TARJA DE PLANTA">TARJA DE PLANTA</option>
                                            <option value="N° LOTE">N° LOTE</option>
                                            <option value="HUMEDAD">HUMEDAD</option>
                                            <option value="PESO MUESTRA">PESO MUESTRA</option>
                                            <option value="PESO SEMILLAS">PESO SEMILLAS</option>
                                            <option value="SEMILLAS">SEMILLAS</option>
                                            <option value="PESO MUESTRA CALIBRES">PESO MUESTRA CALIBRES</option>

                                            <!--ENTERNOS-->
                                            <option value="CASCO ABIERTO">CASCO ABIERTO</option>
                                            <option value="NUEZ QUEBRADA">NUEZ QUEBRADA</option>
                                            <option value="NUEZ TRIZADA">NUEZ TRIZADA</option>
                                            <option value="NUEZ PARTIDA">NUEZ PARTIDA</option>
                                            <option value="PELON ADHERIDO">PELON ADHERIDO</option>
                                            <option value="MANCHAS LEVES">MANCHAS LEVES</option>
                                            <option value="MANCHAS GRAVES">MANCHAS GRAVES</option>
                                            <option value="CASCARA IMPERFECTA">CASCARA IMPERFECTA</option>
                                            <option value="MANCHA DORADA LEVE">MANCHA DORADA LEVE</option>
                                            <option value="MANCHA DORADA SEVERO">MANCHA DORADA SEVERO</option>
                                            <option value="CASCARA SANA">CASCARA SANA</option>
                                            <option value="OTROS EXTERNOS">OTROS EXTERNOS</option>

                                            <!--INTERNOS-->
                                            <option value="DAÑO DE INSECTOS">DAÑO DE INSECTOS</option>
                                            <option value="HONGO ACTIVO">HONGO ACTIVO</option>
                                            <option value="HONGO INACTIVO">HONGO INACTIVO</option>
                                            <option value="RESECAS LEVES">RESECAS LEVES</option>
                                            <option value="RESECAS GRAVES">RESECAS GRAVES</option>
                                            <option value="VANAS">VANAS</option>
                                            <option value="MANCHA NARANJA">MANCHA NARANJA</option>
                                            <option value="RANCIDEZ">RANCIDEZ</option>
                                            <option value="MEMBRANA ADHERIDA">MEMBRANA ADHERIDA</option>
                                            <option value="SEMILLA SANA">SEMILLA SANA</option>
                                            <option value="OTROS INTERNOS">OTROS INTERNOS</option>
                                            <option value="CALIBRES">CALIBRES</option>
                                            <option value="COLORES">COLORES</option>
                                            <option value="PRECALIBRE">PRECALIBRE</option>
                                            <option value="AMARILLAS">AMARILLAS</option>
                                        </select>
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





















