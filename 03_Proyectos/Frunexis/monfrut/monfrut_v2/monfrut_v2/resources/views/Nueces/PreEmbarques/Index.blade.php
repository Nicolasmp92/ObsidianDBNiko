@extends('plantillas.Plataforma')
@section('content')
@include('Spinner.Spinner')

@php
    use App\Models\Nueces\PreEmbarque\NuecesPreEmbarqueMuestra;
@endphp


<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">

            <!--begin::Toolbar container-->
            <div id="kt_app_toolbar_container" class="app-container  d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">PRE EMBARQUES DE NUECES</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('home') }}" class="text-muted text-hover-primary">Home</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Pre Embarques</li>
                    </ul>
                </div>


            </div>
            <!--end::Toolbar container-->
        </div>
        <!--end::Toolbar-->
        <!--begin::Content-->

        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container">
                <div class="card no-border shadow">
                    <div class="card-body">

                        <div class="row">
                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-5">
                                @if (Auth()->user()->rol != 'Asesor')
                                    <button type="button" class="btn outline-2 no-border" data-bs-toggle="modal" data-bs-target="#infoData">
                                        Crear Pre Embarque
                                    </button>
                                @endif
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 d-flex justify-content-end d-flex align-items-center mb-5">
                                <button class="btn btn-outline btn-outline-dashed btn-outline-primary btn-active-light-primary btn-sm mr-3" id="buttonToggle">
                                    Filtro avanzado
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M21.7 18.9L18.6 15.8C17.9 16.9 16.9 17.9 15.8 18.6L18.9 21.7C19.3 22.1 19.9 22.1 20.3 21.7L21.7 20.3C22.1 19.9 22.1 19.3 21.7 18.9Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M11 20C6 20 2 16 2 11C2 6 6 2 11 2C16 2 20 6 20 11C20 16 16 20 11 20ZM11 4C7.1 4 4 7.1 4 11C4 14.9 7.1 18 11 18C14.9 18 18 14.9 18 11C18 7.1 14.9 4 11 4ZM8 11C8 9.3 9.3 8 11 8C11.6 8 12 7.6 12 7C12 6.4 11.6 6 11 6C8.2 6 6 8.2 6 11C6 11.6 6.4 12 7 12C7.6 12 8 11.6 8 11Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </button>
                            </div>
                        </div>

                        <!--Modal Recepcion-->
                        <section>
                            <div class="modal fade" tabindex="-1" id="infoData">
                                <div class="modal-dialog modal-xl">
                                    <div class="modal-content no-border">
                                        <div style="height: 60px" class="modal-header no-border azul-tabla">
                                            <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR NUEVO PRE EMBARQUE PARA NUECES</h3>
                                            <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                                <i class="fa-solid fa-xmark"></i>
                                            </div>
                                        </div>

                                        <div class="modal-body">

                                            <form action="{{ route('nueces.preEmbarques.save') }}" class="mt-2 Registro-guardar" method="POST">
                                                @csrf

                                                <div class="row">
                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>Fecha Inspección</label>
                                                            <input type="date" name="fecha" id="fecha" class="form-control form-control-solid border-secondary" required="">
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>Exportadora <span class="text-danger">*</span></label>
                                                            <select class="form-select form-select-solid border-secondary" name="exportadora_id" aria-label="Select example" required="">
                                                                <option></option>
                                                                @foreach ($exportadoras as $item)
                                                                    <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>

                                                     <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>N° Orden</label>
                                                            <input type="text" name="orden" class="form-control form-control-solid border-secondary text-uppercase">
                                                        </div>
                                                    </div>

                                                     <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>Especie <span class="text-danger">*</span></label>
                                                            <select class="form-select form-select-solid border-secondary" name="especie_id" id="especie_id" aria-label="Select example" required="">
                                                                <option value="{{ $especies->id }}">{{ $especies->nombre }}</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                     <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>Variedad <span class="text-danger">*</span></label>
                                                            <select class="form-select form-select-solid border-secondary" name="variedad_id" id="variedad_id" aria-label="Select example" required="">
                                                                 <option></option>
                                                                @foreach ($variedades as $item)
                                                                    <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>

                                                     <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>N° Contenedor <span class="text-danger">*</span></label>
                                                            <input type="text" name="contenedor" class="form-control form-control-solid border-secondary text-uppercase" required="">
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>Fecha Despacho</label>
                                                            <input type="date" name="fecha_despacho" id="fecha_despacho" class="form-control form-control-solid border-secondary">
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>Nave</label>
                                                            <select class="form-select form-select-solid border-secondary" name="nave" id="nave" aria-label="Select example" data-control="select2" data-placeholder="Seleccione Nave" data-dropdown-parent="#infoData" data-allow-clear="true">
                                                                <option></option>
                                                                @foreach ($naves as $item)
                                                                    <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>

                                                     <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>Planta <span class="text-danger">*</span></label>
                                                            <select class="form-select form-select-solid border-secondary" name="planta" id="planta" required="">
                                                                @foreach ($plantas as $item)
                                                                    <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>


                                                <br>
                                                <div class="separator separator-dotted border-secondary my-5"></div>
                                                <div class="row">
                                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                                        <button type="submit" class="btn outline-2 mt-2" onclick="return FechasPreEmbarques(event);">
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

                        <!--Busqueda Filtro-->
                        <section>
                            <div class="row">
                                <div class="col-12">
                                    <section style="display: none" id="SectionToggle">
                                        <form action="{{ route('nueces.preEmbarques.index') }}" class="mt-5" method="GET">
                                            @csrf

                                            <div class="row">
                                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                    <div class="form-group text-input">
                                                        <label>Desde</label>
                                                        <input type="date" name="start_date" id="start_date" class="form-control form-control-sm form-control-solid border-secondary">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                    <div class="form-group text-input">
                                                        <label>Hasta</label>
                                                        <input type="date" name="end_date" id="end_date" class="form-control form-control-sm form-control-solid border-secondary">
                                                    </div>
                                                </div>

                                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                    <div class="form-group text-input">
                                                        <label>N° Contenedor</label>
                                                        <input type="text" name="contenedor" class="form-control form-control-sm form-control-solid border-secondary">
                                                    </div>
                                                </div>

                                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                    <div class="form-group text-input">
                                                        <label>Variedad</label>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="variedad_id"  data-placeholder="Seleccione Variedad" data-allow-clear="true" data-control="select2">
                                                            <option></option>
                                                            @foreach ($variedades as $item)
                                                                <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                                  <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                    <div class="form-group text-input">
                                                        <label>Nave</label>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="nave"  data-placeholder="Seleccione Nave" data-allow-clear="true" data-control="select2">
                                                            <option></option>
                                                            @foreach ($naves as $item)
                                                                <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                    <div class="form-group">
                                                        <label>Exportadora</label>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="exportadora_id" aria-label="Select example">
                                                             <option></option>
                                                            @foreach ($exportadoras as $item)
                                                                <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="separator separator-dotted border-secondary my-5"></div>
                                            <div class="row">
                                                <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                                    <button type="submit" class="btn outline-2 mt-2 btn-sm" id="buttonFilter">
                                                        Buscar
                                                        <span class="svg-icon svg-icon-2">
                                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M21.7 18.9L18.6 15.8C17.9 16.9 16.9 17.9 15.8 18.6L18.9 21.7C19.3 22.1 19.9 22.1 20.3 21.7L21.7 20.3C22.1 19.9 22.1 19.3 21.7 18.9Z" fill="currentColor"/>
                                                            <path opacity="0.3" d="M11 20C6 20 2 16 2 11C2 6 6 2 11 2C16 2 20 6 20 11C20 16 16 20 11 20ZM11 4C7.1 4 4 7.1 4 11C4 14.9 7.1 18 11 18C14.9 18 18 14.9 18 11C18 7.1 14.9 4 11 4ZM8 11C8 9.3 9.3 8 11 8C11.6 8 12 7.6 12 7C12 6.4 11.6 6 11 6C8.2 6 6 8.2 6 11C6 11.6 6.4 12 7 12C7.6 12 8 11.6 8 11Z" fill="currentColor"/>
                                                            </svg>
                                                        </span>
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </section>
                                </div>
                            </div>
                            <br>
                        </section>


                        <!--LISTADO DE PRE EMBARQUES-->
                        <section class="mt-5">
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
                                        <h5 class="fs-7 ml-3">LISTADO DE PRE EMBARQUES</h5>
                                    </div>
                                    <div class="separator separator-dotted border-secondary my-1"></div>
                                </div>
                            </div>
                        </section>
                        <br>



                        <!--Tablas-->
                        <section>
                            <div class="table-responsive scroll-table">
                                <table class="table table-hover table-row-bordered no-wrap gy-1">
                                    <thead class="azul-tabla text-white">
                                        <tr class="fw-bold fs-7">
                                            <th style="width: 5%" class="border text-center"></th>
                                            <th class="border text-center">Email</th>
                                            <th class="border text-center">Estado</th>
                                            <th class="border text-center">Fecha Inspección</th>
                                            <th class="border text-center">N° Orden</th>
                                            <th class="border text-center">N° Contenedor</th>
                                            <th class="border text-center">Nave</th>
                                            <th class="border text-center">Fecha Despacho</th>
                                            <th class="border text-center">Especie</th>
                                            <th class="border text-center">Variedad</th>
                                            <th class="border text-center">Exportadora</th>
                                            <th style="width: 5%" class="border text-center px-2">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-center">
                                        @foreach ($preEmbarques as $item)


                                          @php
                                            $muestraFirst   = NuecesPreEmbarqueMuestra::orderBy('id', 'asc')->where('pre_embarque_id', $item->id)->first();
                                            $listaMuestras  = NuecesPreEmbarqueMuestra::orderBy('id', 'asc')->where('pre_embarque_id', $item->id)->get();
                                        @endphp

                                            <tr>
                                                <!--Editar-->
                                                <td>
                                                    <div class="d-flex justify-content-center">
                                                        <!--Editar-->
                                                        @if (Auth()->user()->rol != 'Asesor')
                                                            @if ($item->estado == 'Inactivo' && auth()->user()->rol == 'Inspector')
                                                                <button class="btn btn-icon btn-light-linkedin btn-sm " onclick="Estadoinspector();">
                                                                    <span class="svg-icon svg-icon-2">
                                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="currentColor"/>
                                                                        <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="currentColor"/>
                                                                        </svg>
                                                                    </span>
                                                                </button>
                                                                @else
                                                                <a href="{{ url('Nueces/PreEmbarques/Muestra', ['id' => $item->id, 'number' => $muestraFirst->id ]) }}" class="btn btn-icon btn-light-linkedin btn-sm ">
                                                                    <span class="svg-icon svg-icon-2">
                                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="currentColor"/>
                                                                        <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="currentColor"/>
                                                                        </svg>
                                                                    </span>
                                                                </a>
                                                            @endif

                                                        @else
                                                        <button class="btn btn-icon btn-light-linkedin btn-sm " onclick="Autorizacion();">
                                                            <span class="svg-icon svg-icon-2">
                                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="currentColor"/>
                                                                <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="currentColor"/>
                                                                </svg>
                                                            </span>
                                                        </button>
                                                        @endif
                                                    </div>
                                                </td>

                                                <!--Estado Email-->
                                                <td>
                                                    @if ($item->estado_email == "")
                                                        <i style="font-size: 20px;" class="fa-regular fa-circle-xmark pt-1 text-danger"></i>
                                                        @else
                                                        <i style="font-size: 20px;" class="fa-regular fa-circle-check pt-1 text-success"></i>
                                                    @endif
                                                </td>

                                                <!--Estado Reporte-->
                                                <td>
                                                    @if ($item->estado == 'Activo')
                                                        <span class="badge badge-success badge-sm">{{ $item->estado }}</span>
                                                        @else
                                                        <span class="badge badge-danger badge-sm">{{ $item->estado }}</span>
                                                    @endif
                                                </td>

                                                <td>{{ $item->fecha->format('d-m-Y') }}</td>
                                                <td>{{ $item->orden }}</td>
                                                <td>{{ $item->contenedor }}</td>
                                                <td>@if($item->nave != "") {{ $item->nave }} @else <i style="font-size: 17px" class="fa-solid fa-triangle-exclamation text-danger"></i> @endif</td>
                                                <td>@if($item->fecha_despacho != "") {{ $item->fecha_despacho->format('d-m-Y') }} @else <i style="font-size: 17px" class="fa-solid fa-triangle-exclamation text-danger"></i> @endif</td>
                                                <td>{{ $item->especie }}</td>
                                                <td>{{ $item->variedad }}</td>
                                                <td>{{ $item->exportadora }}</td>

                                                <!--Acciones-->
                                                <td>
                                                    <div class="d-flex justify-content-between">
                                                        <!--Reporte-->
                                                        <div class="me-4">
                                                            <a target="_blank" href="{{ url('Nueces/PreEmbarques/Informe', ['url' => $item->url, 'number' => $muestraFirst->id, 'id' => $item->id ]) }}">
                                                                <button class="btn btn-icon btn-light-linkedin btn-sm border border-secondary">
                                                                    <span class="svg-icon svg-icon-2">
                                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path opacity="0.3" d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22ZM11.7 17.7L16 14C16.4 13.6 16.4 12.9 16 12.5C15.6 12.1 15.4 12.6 15 13L11 16L9 15C8.6 14.6 8.4 14.1 8 14.5C7.6 14.9 8.1 15.6 8.5 16L10.3 17.7C10.5 17.9 10.8 18 11 18C11.2 18 11.5 17.9 11.7 17.7Z" fill="currentColor"/>
                                                                        <path d="M10.4343 15.4343L9.25 14.25C8.83579 13.8358 8.16421 13.8358 7.75 14.25C7.33579 14.6642 7.33579 15.3358 7.75 15.75L10.2929 18.2929C10.6834 18.6834 11.3166 18.6834 11.7071 18.2929L16.25 13.75C16.6642 13.3358 16.6642 12.6642 16.25 12.25C15.8358 11.8358 15.1642 11.8358 14.75 12.25L11.5657 15.4343C11.2533 15.7467 10.7467 15.7467 10.4343 15.4343Z" fill="currentColor"/>
                                                                        <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z" fill="currentColor"/>
                                                                        </svg>
                                                                    </span>
                                                                </button>
                                                            </a>
                                                        </div>

                                                        <div class="me-4">
                                                            <button class="btn btn-icon btn-light-google btn-sm border border-secondary" data-bs-toggle="modal" data-bs-target="#informesPDFList{{ $item->id }}">
                                                                <span class="svg-icon svg-icon-2">
                                                                   <i style="font-size: 20px" class="fa-regular fa-file-pdf"></i>
                                                                </span>
                                                            </button>

                                                            <!--MODAL INFORMES PDF-->
                                                            <div class="modal fade" tabindex="-1" id="informesPDFList{{ $item->id }}">
                                                                <div class="modal-dialog modal-lg">
                                                                    <div class="modal-content">
                                                                        <div style="height: 60px" class="modal-header no-border azul-tabla">
                                                                            <h3 style="font-size: 12px" class="modal-title  text-white">LISTA DE INFORMES EN PDF</h3>
                                                                            <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                                                                <i class="fa-solid fa-xmark"></i>
                                                                            </div>
                                                                        </div>

                                                                        <div class="modal-body">

                                                                            <div class="table-responsive">
                                                                                <table class="table table-row-bordered gy-3 table-hover">
                                                                                    <thead style="border-bottom: 2px solid #04253a">
                                                                                        <tr  class="fw-bold fs-6 text-gray-800">
                                                                                            <th>N° MUESTRA</th>
                                                                                            <th>RENDIMIENTO</th>
                                                                                            <th>REND. COMESTIBLE</th>
                                                                                            <th>INFORME</th>
                                                                                        </tr>
                                                                                    </thead>
                                                                                    <tbody>
                                                                                      @foreach ($listaMuestras as $key)
                                                                                        <tr>
                                                                                            <td>{{ $key->numero }}</td>
                                                                                            <td><b>{{ $key->rendimiento_porcent }}</b></td>
                                                                                            <td><b>{{ $key->rendimiento_comestible_porcent }}</b></td>
                                                                                            <td>
                                                                                               <a href="{{ url('Nueces/PreEmbarques/Informe/PDF', ['url' => $key->PreEmbarques->url, 'number' => $key->id, 'id' => $key->pre_embarque_id ]) }}" target="_blank">
                                                                                                <button class="btn btn-icon btn-light-linkedin btn-sm">
                                                                                                     <span class="svg-icon svg-icon-primary svg-icon-2">
                                                                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                                                        <path opacity="0.3" d="M4.425 20.525C2.525 18.625 2.525 15.525 4.425 13.525L14.825 3.125C16.325 1.625 18.825 1.625 20.425 3.125C20.825 3.525 20.825 4.12502 20.425 4.52502C20.025 4.92502 19.425 4.92502 19.025 4.52502C18.225 3.72502 17.025 3.72502 16.225 4.52502L5.82499 14.925C4.62499 16.125 4.62499 17.925 5.82499 19.125C7.02499 20.325 8.82501 20.325 10.025 19.125L18.425 10.725C18.825 10.325 19.425 10.325 19.825 10.725C20.225 11.125 20.225 11.725 19.825 12.125L11.425 20.525C9.525 22.425 6.425 22.425 4.425 20.525Z" fill="currentColor"/>
                                                                                                        <path d="M9.32499 15.625C8.12499 14.425 8.12499 12.625 9.32499 11.425L14.225 6.52498C14.625 6.12498 15.225 6.12498 15.625 6.52498C16.025 6.92498 16.025 7.525 15.625 7.925L10.725 12.8249C10.325 13.2249 10.325 13.8249 10.725 14.2249C11.125 14.6249 11.725 14.6249 12.125 14.2249L19.125 7.22493C19.525 6.82493 19.725 6.425 19.725 5.925C19.725 5.325 19.525 4.825 19.125 4.425C18.725 4.025 18.725 3.42498 19.125 3.02498C19.525 2.62498 20.125 2.62498 20.525 3.02498C21.325 3.82498 21.725 4.825 21.725 5.925C21.725 6.925 21.325 7.82498 20.525 8.52498L13.525 15.525C12.325 16.725 10.525 16.725 9.32499 15.625Z" fill="currentColor"/>
                                                                                                        </svg>
                                                                                                    </span>
                                                                                                </button>
                                                                                               </a>
                                                                                            </td>
                                                                                        </tr>
                                                                                      @endforeach
                                                                                    </tbody>
                                                                                </table>
                                                                            </div>

                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        @if (auth()->user()->rol == 'Super Admin' || auth()->user()->rol == 'Administrador')
                                                            <!--Enviar Email-->
                                                            <div class="me-4">
                                                                <button class="btn btn-icon btn-light-linkedin btn-sm border border-secondary" data-bs-toggle="modal" data-bs-target="#EmailInforme{{ $item->id }}">
                                                                    <span class="svg-icon svg-icon-2">
                                                                        <i class="fa-solid fa-envelope-circle-check"></i>
                                                                    </span>
                                                                </button>
                                                            </div>
                                                             <!--Modal Email-->
                                                            @include('Includes.Nueces.PreEmbarques.ModalEmail')


                                                            <!--Eliminar-->
                                                            <div class="me-4">
                                                                @if(auth()->user()->rol == 'Super Admin')
                                                                    <form  method="POST" class="Registro-delete" action="{{ route('nueces.preEmbarques.delete', $item->id) }}">
                                                                        @csrf
                                                                        @method('delete')
                                                                        <button class="btn btn-icon btn-light-youtube btn-sm border border-secondary">
                                                                            <i class="fa-solid fa-trash-can"></i>
                                                                        </button>
                                                                    </form>
                                                                    @else
                                                                    <button class="btn btn-icon btn-light-youtube btn-sm border border-secondary" onclick="Eliminar();">
                                                                        <i class="fa-solid fa-trash-can"></i>
                                                                    </button>
                                                                @endif
                                                            </div>
                                                        @endif
                                                    </div>
                                                </td>

                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                             <!--Pagination-->
                            <section class="d-flex justify-content-end mt-3">
                                <div class="row">
                                    <ul class="pagination pagination-circle">
                                        {{ $preEmbarques->withQueryString()->links() }}
                                    </ul>
                                </div>
                            </section>
                            <br>
                        </section>





                    </div>
                </div>
            </div>
        </div>



    </div>
</div>








@endsection

@section('js')
<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>

<!--Select Dinamic Inspecciones-->
<script src="{{ asset('js/SelectDinamic/Inspecciones.js')}}"></script>





<!--FECHA DESPACHO E INSPECCION-->
<script>
    function FechasPreEmbarques(e){

        var fechaInspeccion      = document.getElementById("fecha").value;
        var fechaDespacho        = document.getElementById("fecha_despacho").value;

        if(fechaInspeccion > fechaDespacho){

            Swal.fire({
                text: "Lo sentimos tu fecha de inspección no puede ser mayor a la de despacho",
                icon: "error",
                buttonsStyling: false,
                confirmButtonText: "Ok, Salir!",
                customClass: {
                confirmButton: "btn  btn-danger"
                }
            });

            return false;

        }

        return true;

    }
</script>



<script>
    $( "#buttonToggle" ).on( "click", function() {
       $( "#SectionToggle" ).toggle(300);
    } );
</script>


<!--Validaciones Filtros-->
<script>
    $(document).ready(function() {
        $('#buttonFilter').click(function() {
            var fechaDesde = $('#start_date').val();

            if(fechaDesde != ""){
                $('#end_date').prop('required', true);
            } else{
                $('#end_date').prop('required', false);
            }

        });
    });

</script>


<!--Validación eliminar-->
<script>
    function Eliminar(){
        Swal.fire({
            text: "Lo sentimos no estas autorizado para esta operación",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });
    }
</script>



<!--Autorizacion-->
<script>
    function Autorizacion(){
        Swal.fire({
            html: "Lo sentimos no estas autorizado para esta operación",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });
    }
</script>



<!--Estado Inspector-->
<script>
    function Estadoinspector(){
        Swal.fire({
            html: "Lo sentimos este reporte esta inactivo para <b>inspectores</b>, consulta con tu administrador del sistema",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });
    }
</script>


<!--Enviar email-->
<script>
    $('.Email-enviar').submit(function(g){
         g.preventDefault();

       this.submit();

       });
</script>
@if (session('Enviar-email') == 'ok')

<script>
    toastr.success('Email enviado exitosamente!', 'Bien Hecho!', { "closeButton": true });
</script>
@endif




<!--Guardar-->
<script>
    $('.Registro-guardar').submit(function(g){
         g.preventDefault();

       this.submit();

       });
</script>
@if (session('Guardar-registro') == 'ok')

<script>
    toastr.success('Registro creado exitosamente!', 'Guardado!', { "closeButton": true });
</script>
@endif





<!--Validacion-->
@if (session('Validacion') == 'ok')

<script>
    Swal.fire({
            text: "Lo sentimos este email ya se encuentra en uso, intenta con otro",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });
</script>
@endif


<!--Update-->
@if (session('Update-registro') == 'ok')

<script>
    toastr.success('Registro actualizado exitosamente!', 'Actualizado!', { "closeButton": true });
</script>
@endif





<!-------------Eliminar----------->
@if (session('Delete-registro') == 'ok')
<script>
  Swal.fire(
    'Operación exitosa!',
    '',
    'success')

</script>

@endif

<script>

  $('.Registro-delete').submit(function(e){
    e.preventDefault();

    Swal.fire({
title: 'Esta seguro de eliminar este registro?',
icon: 'warning',
showCancelButton: true,
confirmButtonColor: '#00796b',
cancelButtonColor: '#83151a',
cancelButtonText:'Cancelar',
confirmButtonText: 'Si, Eliminar!'
}).then((result) => {
if (result.isConfirmed) {
  /**/

    this.submit();


}
})

  });
</script>





@endsection
