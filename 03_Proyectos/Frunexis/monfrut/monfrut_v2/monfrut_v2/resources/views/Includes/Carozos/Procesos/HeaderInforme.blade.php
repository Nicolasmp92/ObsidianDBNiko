<!--Nav Muestras-->
<ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-5 fw-bold mb-5">

    @foreach ($embalajes as $emb)
        <li class="nav-item">
            @if (Request::url() == url('Carozos/Procesos/Embalaje', ['id' => $procesos->id, 'muestra' => $emb->numero ]) )
                <a class="nav-link text-active-primary fs-7 ml-2 me-6 active"  href="{{ url('Carozos/Procesos/Embalaje', ['id' => $procesos->id, 'muestra' => $emb->numero ])  }}"> {{ Str::upper($emb->embalaje) }} | {{ Str::upper($emb->categoria) }} @if($emb->posee_plu == 'SI') | PLU: {{ $emb->numero_plu }}  @endif</a>
                @else
                <a class="nav-link text-active-primary fs-7 ml-2 me-6" href="{{ url('Carozos/Procesos/Embalaje', ['id' => $procesos->id, 'muestra' => $emb->numero ])  }}">{{ Str::upper($emb->embalaje) }} | {{ Str::upper($emb->categoria) }} @if($emb->posee_plu == 'SI') | PLU: {{ $emb->numero_plu }}  @endif</a>
            @endif
        </li>
    @endforeach

    <li class="nav-item">
        @if (Request::url() == route('carozos.procesos.descarte', $procesos->id) )
            <a class="nav-link text-active-primary fs-7 me-6 active"  href="{{ route('carozos.procesos.descarte', $procesos->id)  }}">DESCARTE</a>
            @else
            <a class="nav-link text-active-primary fs-7 me-6" href="{{ route('carozos.procesos.descarte', $procesos->id)  }}">DESCARTE</a>
        @endif
    </li>

    <li class="nav-item">
        @if (Request::url() == route('carozos.procesos.evaluacionCalibres.index', $procesos->id) )
            <a class="nav-link text-active-primary fs-7 me-6 active"  href="{{ route('carozos.procesos.evaluacionCalibres.index', $procesos->id)  }}">CALIBRES</a>
            @else
            <a class="nav-link text-active-primary fs-7 me-6" href="{{ route('carozos.procesos.evaluacionCalibres.index', $procesos->id)  }}">CALIBRES</a>
        @endif
    </li>

    <li class="nav-item">
        @if (Request::url() == route('carozos.procesos.info', $procesos->id) )
            <a class="nav-link text-active-primary fs-7 me-6 active"  href="{{ route('carozos.procesos.info', $procesos->id)  }}">INFORMACIÓN</a>
            @else
            <a class="nav-link text-active-primary fs-7 me-6" href="{{ route('carozos.procesos.info', $procesos->id)  }}">INFORMACIÓN</a>
        @endif
    </li>
</ul>


<div class="row mt-5">
    <div class="col-12 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center mb-2">
        <h4 class="fs-5 ml-2">
            @if (Request::url() == route('carozos.procesos.info', $procesos->id))
                <span class="svg-icon svg-icon-4 svg-icon-success">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                    <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                    <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                    <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                    </svg>
                </span>
                <h3 class="fs-7 ml-3">INFORMACION PROCESO</h3>

                @elseif(Request::url() == route('carozos.procesos.descarte', $procesos->id))
                <span class="svg-icon svg-icon-4 svg-icon-success">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                    <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                    <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                    <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                    </svg>
                </span>
                <h3 class="fs-7 ml-3">DESCARTE PROCESO</h3>

                @elseif(Request::url() == route('carozos.procesos.evaluacionCalibres.index', $procesos->id))
                <span class="svg-icon svg-icon-4 svg-icon-success">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                    <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                    <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                    <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                    </svg>
                </span>
                <h3 class="fs-7 ml-3">CALIBRES PROCESO</h3>

                @else
                <span class="svg-icon svg-icon-4 svg-icon-success">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                    <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                    <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                    <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                    </svg>
                </span>
                <h3 class="fs-7 ml-3">PROCESO DE {{ Str::upper($procesos->especie) }}</h3>
            @endif
        </h4>
    </div>

    <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3 d-flex justify-content-end d-flex align-items-center">
        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
            @if (Request::url() != url('Carozos/Procesos/Descarte', $procesos->id) && Request::url() != url('Carozos/Procesos/EvaluacionCalibres/Index', $procesos->id))
                <button  class="btn btn-outline btn-outline-dashed btn-outline-primary btn-active-light-primary btn-sm" data-bs-toggle="modal" data-bs-target="#agregarEmbalajes">
                    Agregar Embalaje <i class="fa-solid fa-circle-plus pl-1"></i>
                </button>
                <!--Modal-->
                <section>
                    <div class="modal fade" tabindex="-1" id="agregarEmbalajes">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content no-border">
                                <div style="height: 60px" class="modal-header no-border azul-tabla">
                                    <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR NUEVO EMBALAJE</h3>
                                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                        <i class="fa-solid fa-xmark"></i>
                                    </div>
                                </div>

                                <div class="modal-body">

                                    <form action="{{ route('carozos.procesos.embalajes.save', $procesos->id) }}" class="mt-2 Registro-guardar" method="POST">
                                        @csrf

                                        <!--Embalaje-->
                                        <div class="row">
                                            <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                <div class="d-flex">
                                                    <span class="svg-icon svg-icon-4 svg-icon-success">
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                                        <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                                        <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                                        <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                                        </svg>
                                                    </span>
                                                    <h5 class="fs-7 ml-3">INDIQUENOS UN EMBALAJE</h5>
                                                </div>
                                                <div class="separator separator-dotted border-secondary my-1"></div>
                                            </div>
                                        </div>
                                        <br>

                                        <div class="row">
                                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                                <div class="form-group">
                                                    <label>Embalaje <span class="text-danger">*</span></label>
                                                    <select class="form-select form-select-solid border-secondary" name="embalaje_id" id="embalaje_id" aria-label="Select example" required="">
                                                        <option></option>
                                                        @foreach ($embalajesData as $item)
                                                            <option value="{{ $item->id }}">{{ $item->embalaje }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                                <div class="form-group">
                                                    <label>Categoría</label>
                                                    <input type="text" name="categoria" id="categoria" class="form-control form-control-solid border-secondary text-uppercase">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                                <div class="form-group">
                                                    <label>Etiqueta</label>
                                                    <input type="text" name="etiqueta" id="etiqueta" class="form-control form-control-solid border-secondary text-uppercase">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                                <div class="form-group">
                                                    <label>Posee PLU? <span class="text-danger">*</span></label>
                                                    <select class="form-select form-select-solid border-secondary" name="posee_plu" id="posee_plu" aria-label="Select example" required="">
                                                        <option></option>
                                                        <option value="NO">NO</option>
                                                        <option value="SI">SI</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div style="display: none" id="numero_plu" class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                                <div class="form-group">
                                                    <label>N° PLU <span class="text-danger">*</span></label>
                                                    <input type="text" name="numero_plu" id="numero_plu_2" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                                <div class="form-group">
                                                    <label>UPC/COD.BARRA</label>
                                                    <input type="text" name="upc" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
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
           @endif

           <button class="btn btn-outline btn-outline-dashed btn-outline-primary btn-active-light-primary btn-sm" id="buttonToggle">
                Normas Calidad
                <span class="svg-icon svg-icon-2">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M21.7 18.9L18.6 15.8C17.9 16.9 16.9 17.9 15.8 18.6L18.9 21.7C19.3 22.1 19.9 22.1 20.3 21.7L21.7 20.3C22.1 19.9 22.1 19.3 21.7 18.9Z" fill="currentColor"/>
                    <path opacity="0.3" d="M11 20C6 20 2 16 2 11C2 6 6 2 11 2C16 2 20 6 20 11C20 16 16 20 11 20ZM11 4C7.1 4 4 7.1 4 11C4 14.9 7.1 18 11 18C14.9 18 18 14.9 18 11C18 7.1 14.9 4 11 4ZM8 11C8 9.3 9.3 8 11 8C11.6 8 12 7.6 12 7C12 6.4 11.6 6 11 6C8.2 6 6 8.2 6 11C6 11.6 6.4 12 7 12C7.6 12 8 11.6 8 11Z" fill="currentColor"/>
                    </svg>
                </span>
           </button>
        </div>
    </div>
</div>

<!--Normas Calidad-->
<section style="display: none" id="sectionNormas" class="mt-5">
    <div class="row">
        @if ($normasCalidadCount > 0)
            @foreach ($normasCalidad as $item)
                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                    <button  class="btn btn-outline btn-outline-dashed btn-outline-success btn-active-light-primary btn-sm" data-bs-toggle="modal" data-bs-target="#ModalNormasCalidad{{ $item->id }}">
                        {{ $item->nombre }}
                    </button>
                    <!--Modal-->
                    <section>
                        <div class="modal fade" tabindex="-1" id="ModalNormasCalidad{{ $item->id }}">
                            <div class="modal-dialog modal-xl">
                                <div class="modal-content">
                                    <div style="height: 60px" class="modal-header no-border azul-tabla">
                                        <h3 style="font-size: 14px" class="modal-title  text-white">NORMA DE CALIDAD | {{ $item->Especie->nombre }} | {{ $item->Exportadora->nombre }}</h3>
                                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                            <i class="fa-solid fa-xmark"></i>
                                        </div>
                                    </div>

                                    <div class="modal-body">

                                        <!--Visor PDF-->
                                        <iframe src="{{ $imgInspecciones }}{{ $item->documento }}#toolbar=0&navpanes=0&scrollbar=0" style="width:100%; height:700px;" frameborder="0" ></iframe>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            @endforeach
            @else
            <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                <h3 class="fs-7 text-danger">Lo sentimos! no encontramos normas registradas para esta exportadora y especie</h3>
            </div>
        @endif

    </div>
</section>











