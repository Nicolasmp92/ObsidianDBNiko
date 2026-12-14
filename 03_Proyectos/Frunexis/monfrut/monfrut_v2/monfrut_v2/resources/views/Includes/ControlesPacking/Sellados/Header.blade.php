<!--Nav Muestras-->
<ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-5 fw-bold mb-5">

    @foreach ($embalajes as $emb)
        <li class="nav-item">
            @if (Request::url() == url('Sellados/Embalaje', ['id' => $sellados->id, 'muestra' => $emb->numero ]) )
                <a class="nav-link text-active-primary fs-7 ml-2 me-6 active"  href="{{ url('Sellados/Embalaje', ['id' => $sellados->id, 'muestra' => $emb->numero ])  }}"> {{ Str::upper($emb->embalaje) }} / {{ Str::upper($emb->tipo) }}</a>
                @else
                <a class="nav-link text-active-primary fs-7 ml-2 me-6" href="{{ url('Sellados/Embalaje', ['id' => $sellados->id, 'muestra' => $emb->numero ])  }}">{{ Str::upper($emb->embalaje) }} / {{ Str::upper($emb->tipo) }}</a>
            @endif
        </li>
    @endforeach

</ul>

<!--end::Nav-->
<div class="separator separator-dotted border-secondary my-2"></div>
<br>

<div class="row">
    <div class="col-12 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center mb-2">
        <h4 class="fs-5 ml-2">
            <span class="svg-icon svg-icon-2 svg-icon-success">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                </svg>
            </span>
            <span class="ml-2">Información Sellados</span>
            <span style="cursor: pointer" class="svg-icon svg-icon-2 text-primary ml-2" data-bs-toggle="modal" data-bs-target="#actualizarInfoSellado">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="currentColor"/>
                <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="currentColor"/>
                </svg>
            </span>
        </h4>
    </div>

    <div class="col-12 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center d-flex justify-content-end">
        <button  class="btn btn-outline btn-outline-dashed btn-outline-primary btn-active-light-primary btn-sm" data-bs-toggle="modal" data-bs-target="#agregarEmbalajes">
            Agregar Embalaje <i class="fa-solid fa-circle-plus pl-1"></i>
        </button>
        <!--Modal-->
        <section>
            <div class="modal fade" tabindex="-1" id="agregarEmbalajes">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content no-border">
                        <div style="height: 60px" class="modal-header no-border azul-tabla">
                            <h3 style="font-size: 14px" class="modal-title text-white">Agregar nuevo embalaje</h3>
                            <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                <i class="fa-solid fa-xmark"></i>
                            </div>
                        </div>

                        <div class="modal-body">

                            <form action="{{ route('sellados.embalaje.save', $sellados->id) }}" class="mt-2 Registro-guardar" method="POST">
                                @csrf

                                <!--Embalaje-->
                                <div class="row">
                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                        <div class="d-flex">
                                            <span class="svg-icon svg-icon-2 svg-icon-success">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                                </svg>
                                            </span>
                                            <h5 class="fs-6 ml-3">Indíquenos un embalaje</h5>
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
                                            <label>Tipo <span class="text-danger">*</span></label>
                                            <select class="form-select form-select-solid border-secondary" name="tipo" id="tipo" aria-label="Select example" required="">
                                                <option></option>
                                                <option value="MARITIMO">MARITIMO</option>
                                                <option value="AEREO">AEREO</option>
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



<!--Modal Info Sellado-->
<section>
    <div class="modal fade" tabindex="-1" id="actualizarInfoSellado">
        <div class="modal-dialog modal-lg">
            <div class="modal-content no-border">
                <div style="height: 60px" class="modal-header no-border azul-tabla">
                    <h3 style="font-size: 14px" class="modal-title text-white">Información Sellado</h3>
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </div>
                </div>

                <div class="modal-body">

                    <form action="{{ route('sellados.update', $sellados->id) }}" class="mt-2 Registro-update" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                <div class="form-group">
                                    <label>Fecha <span class="text-danger">*</span></label>
                                    <input type="text" name="fecha" value="{{ $sellados->fecha->format('d-m-Y') }}" class="form-control form-control-solid border-secondary datepicker"  required="">
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                <div class="form-group">
                                    <label>Turno <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid border-secondary" name="turno" id="turno" required="">
                                        <option value="{{ $sellados->turno }}">{{ $sellados->turno }}</option>
                                        @if ($sellados->turno == 'DIA')
                                            <option value="NOCHE">NOCHE</option>
                                            @else
                                            <option value="DIA">DIA</option>
                                        @endif
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="separator separator-dotted border-secondary my-5"></div>
                        <div class="row">
                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                <button type="submit" class="btn outline-2 mt-2">
                                    Actualizar <i class="fa-solid fa-floppy-disk ml-1"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                    <br>


                    <!--Embalaje-->
                    <div class="row">
                        <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                            <div class="d-flex">
                                <span class="svg-icon svg-icon-2 svg-icon-success">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                    <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                    <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                    <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                    </svg>
                                </span>
                                <h5 class="fs-6 ml-3">Lista de Embalajes</h5>
                            </div>
                            <div class="separator separator-dotted border-secondary my-1"></div>
                        </div>
                    </div>
                    <br>



                    <div class="table-responsive">
                        <table class="table table-hover table-row-bordered gy-2">
                            <thead>
                                <tr style="border-bottom: solid 2px #04253a" class="fw-bold fs-6 text-gray-800">
                                    <th class="text-center">N°</th>
                                    <th class="text-center">Embalaje</th>
                                    <th class="text-center">Tipo</th>
                                    <th class="text-center"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($embalajes as $item)
                                    <tr class="text-center">
                                        <td>{{ $item->numero }}</td>
                                        <td>{{ $item->embalaje }}</td>
                                        <td>{{ $item->tipo }}</td>

                                        <td>
                                            @if($item->numero != 1)
                                                <a href="{{ url('Sellados/Embalaje/Delete', ['id' => $sellados->id, 'delete' => $item->id ]) }}" onclick="return confirm('Estas seguro de eliminar este registro? podrías estar eliminando datos importantes')">
                                                    <i class="fa-solid fa-trash-can text-danger"></i>
                                                </a>
                                                @else
                                                <i style="cursor: pointer" class="fa-solid fa-trash-can text-danger" onclick="Autorizacion();"></i>
                                            @endif

                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <br>

                </div>
            </div>
        </div>
    </div>
</section>











