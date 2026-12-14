<div class="card no-border shadow">
    <div class="p-5">

        <!--Nav Muestras-->
        <ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-5 fw-bold">

            @foreach ($embalajes as $emb)
                <li class="nav-item">
                    @if (Request::url() == url('SelladosBolsas/Embalaje', ['id' => $sellados->id, 'muestra' => $emb->numero ]) )
                        <a class="nav-link text-active-primary fs-7 me-6 active"  href="{{ url('SelladosBolsas/Embalaje', ['id' => $sellados->id, 'muestra' => $emb->numero ])  }}"> {{ Str::upper($emb->embalaje) }} | {{ Str::upper($emb->tipo_transporte) }} </a>
                        @else
                        <a class="nav-link text-active-primary fs-7 me-6" href="{{ url('SelladosBolsas/Embalaje', ['id' => $sellados->id, 'muestra' => $emb->numero ])  }}">{{ Str::upper($emb->embalaje) }} | {{ Str::upper($emb->tipo_transporte) }} </a>
                    @endif
                </li>
            @endforeach

            <li class="nav-item">
                @if (Request::url() == route('selladosBolsas.info', $sellados->id) )
                    <a class="nav-link text-active-primary fs-7 active"  href="{{ route('selladosBolsas.info', $sellados->id)  }}">INFORMACION</a>
                    @else
                    <a class="nav-link text-active-primary fs-7" href="{{ route('selladosBolsas.info', $sellados->id)  }}">INFORMACION</a>
                @endif
            </li>
        </ul>


        <div class="row mt-5">
            <div class="col-12 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center mb-2">
                <h4 class="fs-5 ml-2">
                    @if (Request::url() == route('selladosBolsas.info', $sellados->id))
                        <span class="svg-icon svg-icon-4 svg-icon-success">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                            </svg>
                        </span>
                        <h3 class="fs-7 ml-3">INFORMACION INSPECCION</h3>

                        @else
                        <span class="svg-icon svg-icon-4 svg-icon-success">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                            </svg>
                        </span>
                        <h3 class="fs-7 ml-3">SELLADO DE BOLSAS | {{ Str::upper($sellados->especie) }}</h3>
                    @endif
                </h4>
            </div>

            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3 d-flex justify-content-end d-flex align-items-center">
                <div class="d-flex">

                    @if (Request::url() != route('selladosBolsas.info', $sellados->id))
                        <button  class="btn btn-outline btn-outline-dashed btn-outline-info btn-active-light-info btn-sm mb-3 mr-3" data-bs-toggle="modal" data-bs-target="#agregarImagenes">
                            Imágenes <i class="fa-solid fa-circle-plus pl-1"></i>
                        </button>
                        @include('Includes.SelladosBolsas.ModalesImagenes')
                    @endif

                    <button  class="btn btn-outline btn-outline-dashed btn-outline-primary btn-active-light-primary btn-sm mb-3" data-bs-toggle="modal" data-bs-target="#agregarEmbalajes">
                        Embalaje <i class="fa-solid fa-circle-plus pl-1"></i>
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

                                        <form action="{{ route('selladosBolsas.embalaje.save', $sellados->id) }}" class="mt-2 Registro-guardar" method="POST">
                                            @csrf


                                            <div class="row">
                                                <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                    <div class="form-group">
                                                        <label>Embalaje <span class="text-danger">*</span></label>
                                                        <select class="form-select form-select-solid border-secondary" name="embalaje_id" aria-label="Select example" required="">
                                                            <option></option>
                                                            @foreach ($embalajesData as $item)
                                                                <option value="{{ $item->id }}">{{ $item->embalaje }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                    <div class="form-group">
                                                        <label>Tipo <span class="text-danger">*</span></label>
                                                        <select class="form-select form-select-solid border-secondary" name="tipo_transporte" id="tipo_transporte" aria-label="Select example" required="">
                                                            <option></option>
                                                            <option value="AEREO">AEREO</option>
                                                            <option value="MARITIMO">MARITIMO</option>
                                                        </select>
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
                </div>
            </div>
        </div>
    </div>
</div>










