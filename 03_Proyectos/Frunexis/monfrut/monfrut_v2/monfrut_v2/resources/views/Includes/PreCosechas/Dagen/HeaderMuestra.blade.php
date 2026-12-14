<!--Nav Muestras-->
<ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-5 fw-bold mb-5">

    @foreach ($muestras as $mues)
        <li class="nav-item">
            @if (Request::url() == url('PreCosechas/Dagen/Muestra', ['id' => $precosechas->id, 'muestra' => $mues->numero ]) )
                <a class="nav-link text-active-primary fs-7 ml-2 me-6 active"  href="{{ url('PreCosechas/Dagen/Muestra', ['id' => $precosechas->id, 'muestra' => $mues->numero ])  }}">N° MUESTRA: {{ $mues->numero }}</a>
                @else
                <a class="nav-link text-active-primary fs-7 ml-2 me-6" href="{{ url('PreCosechas/Dagen/Muestra', ['id' => $precosechas->id, 'muestra' => $mues->numero ])  }}">N° MUESTRA: {{ $mues->numero }}</a>
            @endif
        </li>
    @endforeach

    <li class="nav-item">
        @if (Request::url() == route('PreCosechas.Dagen.info', $precosechas->id) )
            <a class="nav-link text-active-primary fs-7 me-6 active"  href="{{ route('PreCosechas.Dagen.info', $precosechas->id)  }}">INFORMACION</a>
            @else
            <a class="nav-link text-active-primary fs-7 me-6" href="{{ route('PreCosechas.Dagen.info', $precosechas->id)  }}">INFORMACION</a>
        @endif
    </li>
</ul>
<!--end::Nav-->


<div class="row">
    <div class="col-12 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center mb-2">
        @if (Request::url() == route('PreCosechas.Dagen.info', $precosechas->id))
            <div class="d-flex pt-2">
                <span class="svg-icon svg-icon-4 svg-icon-success">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                    <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                    <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                    <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                    </svg>
                </span>
                <h3 class="fs-7 ml-3">INFORMACION</h3>
            </div>

            @else
            <div class="d-flex pt-2">
                <span class="svg-icon svg-icon-4 svg-icon-success">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                    <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                    <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                    <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                    </svg>
                </span>
                <h3 class="fs-7 ml-3">PRE COSECHA {{ $precosechas->especie }}</h3>
            </div>
        @endif
    </div>


    @if (Request::url() != route('PreCosechas.Dagen.info', $precosechas->id))
        <div class="col-12 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center d-flex justify-content-end">
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <form action="{{ route('PreCosechas.Dagen.samples.new', $precosechas->id) }}" class="Muestra-new" method="POST">
                    @csrf


                    <button  class="btn btn-outline btn-outline-dashed btn-outline-primary btn-active-light-primary btn-sm">
                        Agregar Muestra <i class="fa-solid fa-circle-plus pl-1"></i>
                    </button>
                </form>

                <!--Accesos Rápidos-->


                    <button class="btn btn-outline btn-outline-dashed btn-outline-info btn-active-light-info btn-sm" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end" data-kt-menu-overflow="true">
                        Acciones
                        <span class="svg-icon svg-icon-2">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect opacity="0.5" x="11" y="18" width="13" height="2" rx="1" transform="rotate(-90 11 18)" fill="currentColor"/>
                            <path d="M11.4343 15.4343L7.25 11.25C6.83579 10.8358 6.16421 10.8358 5.75 11.25C5.33579 11.6642 5.33579 12.3358 5.75 12.75L11.2929 18.2929C11.6834 18.6834 12.3166 18.6834 12.7071 18.2929L18.25 12.75C18.6642 12.3358 18.6642 11.6642 18.25 11.25C17.8358 10.8358 17.1642 10.8358 16.75 11.25L12.5657 15.4343C12.2533 15.7467 11.7467 15.7467 11.4343 15.4343Z" fill="currentColor"/>
                            </svg>
                        </span>
                    </button>

                    <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg-light-primary fw-semibold w-200px py-3" data-kt-menu="true">
                        <!--begin::Heading-->
                        <div class="menu-item px-3">
                            <div class="menu-content text-muted pb-2 px-3 fs-8 text-uppercase">ACCIONES EN INFORME</div>
                        </div>
                        <!--end::Heading-->
                        <!--begin::Menu item-->
                        <div class="menu-item px-3">
                            <a class="menu-link px-3" data-bs-toggle="modal" data-bs-target="#agregarImagenes">ADD IMAGENES</a>
                        </div>

                        @if ($muestraFisrt->fecha_precosecha != "" && $muestraFisrt->nombre_muestra != "")
                            <div class="menu-item px-3">
                                <a class="menu-link px-3" data-bs-toggle="modal" data-bs-target="#agregarCalibres" onclick="PreCosechaDagen();">CALIBRES</a>
                            </div>

                            <div class="menu-item px-3">
                                <a class="menu-link px-3" data-bs-toggle="modal" data-bs-target="#agregarColores" onclick="PreCosechaDagen();">COLORES</a>
                            </div>
                            @else
                            <div class="menu-item px-3">
                                <a class="menu-link px-3" onclick="CalibreColorAviso();">CALIBRES</a>
                            </div>

                            <div class="menu-item px-3">
                                <a class="menu-link px-3" onclick="CalibreColorAviso();">COLORES</a>
                            </div>
                        @endif
                    </div>
            </div>

        </div>
    @endif
</div>
<br>

@if (Request::url() != route('PreCosechas.Dagen.info', $precosechas->id))
    <form action="{{ route('PreCosechas.Dagen.samples.update', $precosechas->id) }}" class="Registro-update" method="POST">
        @csrf
        @method('PUT')

        <!--Input Hidden-->
        <input type="hidden" name="numero_muestra" value="{{ $muestraFisrt->numero }}">

        <div class="row">
            <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                <div class="row">

                    <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-2">
                        <div class="form-group">
                            <label>Fecha Pre Cosecha <span class="text-danger">*</span></label>
                            @if ($muestraFisrt->fecha_precosecha == "")
                                <input type="date" name="fecha_precosecha" class="form-control form-control-sm form-control-solid border-secondary"  required="">
                                @else
                                <input type="date" name="fecha_precosecha" value="{{ $muestraFisrt->fecha_precosecha->format('Y-m-d') }}" class="form-control form-control-sm form-control-solid border-secondary"  required="">
                            @endif

                        </div>
                    </div>

                    <div class="col-12 col-md-7 col-lg-7 col-xl-7 mb-2">
                        <div class="form-group">
                            <label>ID Muestra <span class="text-danger">*</span></label>
                            <input type="text" name="nombre_muestra" value="{{ $muestraFisrt->nombre_muestra }}" id="nombre_muestra" class="form-control form-control-sm form-control-solid border-secondary text-uppercase" placeholder="Ej: CUARTEL 28 / MUESTRA INTERIOR / 2001" required="">
                        </div>
                    </div>

                    <div class="col-12 col-md-1 col-lg-1 col-xl-1 mb-2 d-flex justify-content-end">
                        <div class="form-group">
                            <button style="margin-top:25px" type="submit" class="btn btn-icon btn-light-linkedin me-5 btn-sm">
                                <i class="fa-solid fa-floppy-disk"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endif











