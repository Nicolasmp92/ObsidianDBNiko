<!--Informacion-->
<div class="card no-border shadow">
    <div class="card-body">

        <div class="row">
            <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                <div class="d-flex">
                    <span  class="svg-icon svg-icon-3 mr-2 svg-icon-success">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10 4L18 12L10 20H14L21.3 12.7C21.7 12.3 21.7 11.7 21.3 11.3L14 4H10Z" fill="currentColor"/>
                        <path opacity="0.3" d="M3 4L11 12L3 20H7L14.3 12.7C14.7 12.3 14.7 11.7 14.3 11.3L7 4H3Z" fill="currentColor"/>
                        </svg>
                    </span>
                    <h5 class="fs-7 ml-2">INFORMACION DE ESPECIE</h5>
                    <span style="cursor: pointer" class="svg-icon svg-icon-2 svg-icon-primary ml-3" data-bs-toggle="modal" data-bs-target="#updateEspecie">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="currentColor"/>
                        <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="currentColor"/>
                        </svg>
                    </span>
                </div>
            </div>
        </div>
        <br>



        <div class="row">
            <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                <div class="row mb-5">
                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                        <h4 class="fs-7 text-muted">FAMILIA</h4>
                    </div>
                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                        <h4 class="fs-7">{{ Str::upper($especies->familia) }}</h4>
                    </div>
                    <div style="width: 90%" class="separator separator-dotted border-secondary"></div>
                </div>



                <div class="row mb-5">
                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                        <h4 class="fs-7 text-muted">NOMBRE</h4>
                    </div>
                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                        <h4 class="fs-7">{{ Str::upper($especies->nombre) }}</h4>
                    </div>
                    <div style="width: 90%" class="separator separator-dotted border-secondary"></div>
                </div>
            </div>



            <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                <div class="row mb-5">
                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                        <h4 class="fs-7 text-muted">ID ESPECIE</h4>
                    </div>
                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                        <h4 class="fs-7">{{ $especies->id }}</h4>
                    </div>
                    <div style="width: 90%" class="separator separator-dotted border-secondary"></div>
                </div>



                <div class="row mb-5">
                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                        <h4 class="fs-7 text-muted">ESTADO</h4>
                    </div>
                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                        <h4 class="fs-7">@if($especies->estado == 'Activo') <span class="badge badge-success badge-sm">{{ $especies->estado }}</span> @else <span class="badge badge-danger badge-sm">{{ $especies->estado }}</span> @endif</h4>
                    </div>
                    <div style="width: 90%" class="separator separator-dotted border-secondary"></div>
                </div>
            </div>
        </div>



        <!--Navs-->
        <section class="mt-1">
            <!--begin::Nav-->
            <ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-5 fw-bold">

                <!--VARIEDADES-->
                <li class="nav-item">
                    @if (Request::url() == route('especies.variedades', $especies->id))
                        <a class="nav-link text-active-primary fs-7 me-6 active" href="{{ route('especies.variedades', $especies->id) }}">VARIEDADES</a>
                        @else
                        <a class="nav-link text-active-primary fs-7 me-6" href="{{ route('especies.variedades', $especies->id) }}">VARIEDADES</a>
                    @endif
                </li>

                <!--CALIBRES-->
                @if ($especies->id == 1 || $especies->id == 5)
                    <li class="nav-item">
                        @if (Request::url() == route('especies.calibres', $especies->id))
                            <a class="nav-link text-active-primary fs-7 me-6 active" href="{{ route('especies.calibres', $especies->id) }}">CALIBRES</a>
                            @else
                            <a class="nav-link text-active-primary fs-7 me-6" href="{{ route('especies.calibres', $especies->id) }}">CALIBRES</a>
                        @endif
                    </li>
                @endif

                @if ($especies->id == 1)
                    <li class="nav-item">
                        @if (Request::url() == route('especies.colores', $especies->id))
                            <a class="nav-link text-active-primary fs-7 me-6 active" href="{{ route('especies.colores', $especies->id) }}">COLORES</a>
                            @else
                            <a class="nav-link text-active-primary fs-7 me-6" href="{{ route('especies.colores', $especies->id) }}">COLORES</a>
                        @endif
                    </li>
                @endif


            </ul>
        </section>
    </div>
</div>



<!--Update Especie-->
<!--Modal-->
<div class="modal fade" tabindex="-1" id="updateEspecie">
    <div class="modal-dialog default">
        <div class="modal-content no-border">
            <div style="height: 60px" class="modal-header no-border azul-tabla">
                <h3 style="font-size: 12px" class="modal-title text-white">ACTUALIZAR ESPECIE | {{ Str::upper($especies->nombre) }}</h3>
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                    <i class="fa-solid fa-xmark"></i>
                </div>
            </div>

            <div class="modal-body">

                <!--Logo-->
                @include('Includes.ImagenLogo')

                <form action="{{ route('especies.update', $especies->id) }}" class="mt-2 Registro-guardar" method="POST">
                    @csrf
                    @method('PUT')


                    <div class="row">
                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-1">
                            <div class="form-group">
                                <label>Especie <span class="text-danger">*</span></label>
                                <input type="text" name="nombre" value="{{ $especies->nombre }}" class="form-control form-control-solid border-secondary text-uppercase"  required="">
                            </div>
                        </div>


                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                            <div class="form-group">
                                <label>Estado <span class="text-danger">*</span></label>
                                <select class="form-select form-select-solid border-secondary" name="estado" aria-label="Select example" required="">
                                    <option value="{{ $especies->estado }}">{{ $especies->estado }}</option>
                                    @foreach ($estados as $item)
                                        @if ($item->estado != $especies->estado)
                                            <option value="{{ $item->estado }}">{{ $item->estado }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <br>

                    <div class="separator separator-dotted border-secondary my-5"></div>
                    <div class="row">
                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                            <button type="submit" class="btn outline-2 mt-2">
                                Actualizar <i class="fa-solid fa-floppy-disk ml-1"></i>
                            </button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>






