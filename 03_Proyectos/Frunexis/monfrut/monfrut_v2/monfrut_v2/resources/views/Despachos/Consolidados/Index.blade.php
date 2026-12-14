@extends('plantillas.Plataforma')
@section('content')
@include('Spinner.Spinner')



<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">

            <!--begin::Toolbar container-->
            <div id="kt_app_toolbar_container" class="app-container  d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">CONSOLIDADOS DE DESPACHOS</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('home') }}" class="text-muted text-hover-primary">Home</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Despachos</li>
                    </ul>
                </div>


            </div>
            <!--end::Toolbar container-->
        </div>
        <!--end::Toolbar-->
        <!--begin::Content-->

        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container">

                @include('Includes.Despachos.HeaderConsolidados')

                <div class="card no-border shadow">
                    <div class="card-body">

                        <!--Seccion primaria-->
                        <section>
                            <div class="row">
                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-5">
                                    <button type="button" class="btn outline-2 no-border" data-bs-toggle="modal" data-bs-target="#crearConsolidados">
                                        Crear Consolidado
                                    </button>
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


                             <!--Modal-->
                            <section>
                                <div class="modal fade" tabindex="-1" id="crearConsolidados">
                                    <div class="modal-dialog modal-xl">
                                        <div class="modal-content no-border">
                                            <div style="height: 60px" class="modal-header no-border azul-tabla">
                                                <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR NUEVO CONSOLIDADO DE DESPACHOS</h3>
                                                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                                    <i class="fa-solid fa-xmark"></i>
                                                </div>
                                            </div>

                                            <div class="modal-body">

                                                <form action="{{ route('despachos.consolidados.save') }}" class="mt-2 Registro-guardar" method="POST">
                                                    @csrf

                                                    <div class="row">
                                                        <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                            <div class="form-group">
                                                                <label>Fecha <span class="text-danger">*</span></label>
                                                                <input type="date" name="fecha" class="form-control form-control-solid border-secondary"  required="">
                                                            </div>
                                                        </div>

                                                        <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                            <div class="form-group">
                                                                <label>Exportadora <span class="text-danger">*</span></label>
                                                                <select class="form-select form-select-solid border-secondary" name="exportadora" id="exportadora" aria-label="Select example" required="">
                                                                    <option></option>
                                                                    @foreach ($exportadoras as $item)
                                                                        <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                            <div class="form-group">
                                                                <label>Naves</label>
                                                                <select class="form-select form-select-solid border-secondary" name="nave" id="nave" data-control="select2" data-placeholder="Seleccione Nave" data-dropdown-parent="#crearConsolidados" data-allow-clear="true">
                                                                    <option></option>
                                                                    @foreach ($naves as $item)
                                                                        <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                            <div class="form-group">
                                                                <label>Recibidor</label>
                                                                <select class="form-select form-select-solid border-secondary" name="recibidor" id="recibidor" data-control="select2" data-placeholder="Seleccione Recibidor" data-dropdown-parent="#crearConsolidados" data-allow-clear="true">
                                                                    <option></option>
                                                                    @foreach ($recibidores as $item)
                                                                        <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                            <div class="form-group">
                                                                <label>Especie <span class="text-danger">*</span></label>
                                                                <select class="form-select form-select-solid border-secondary" name="especie" id="especie" aria-label="Select example" required="">
                                                                    <option></option>
                                                                    @foreach ($especies as $item)
                                                                        <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                            <div class="form-group">
                                                                <label>Puerto Origen</label>
                                                                <select class="form-select form-select-solid border-secondary" name="puerto_salida" id="puerto_salida" aria-label="Select example">
                                                                    <option></option>
                                                                    @foreach ($puertosOrigen as $item)
                                                                        <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                            <div class="form-group">
                                                                <label>País Destino</label>
                                                                <select class="form-select form-select-solid border-secondary" name="pais_destino" id="pais_destino" data-control="select2" data-placeholder="Seleccione País" data-dropdown-parent="#crearConsolidados" data-allow-clear="true">
                                                                    <option></option>
                                                                    @foreach ($paisDestino as $item)
                                                                        <option value="{{ $item->destino }}">{{ $item->destino }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                            <div class="form-group">
                                                                <label>Puerto Destino</label>
                                                                <select class="form-select form-select-solid border-secondary" name="puerto_destino" id="puerto_destino">

                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                                            <div class="form-group">
                                                                <label>Hora Inicio</label>
                                                                <input type="time" name="hora_inicio" class="form-control form-control-solid border-secondary">
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                                            <div class="form-group">
                                                                <label>Hora Término</label>
                                                                <input type="time" name="hora_termino" class="form-control  form-control-solid border-secondary">
                                                            </div>
                                                        </div>

                                                        <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                                            <div class="form-group">
                                                                <label>N° Instructivo</label>
                                                                <input type="text" name="instructivo" class="form-control  form-control-solid border-secondary text-uppercase">
                                                            </div>
                                                        </div>

                                                        <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                                            <div class="form-group">
                                                                <label>#Booking</label>
                                                                <input type="text" name="booking"  class="form-control  form-control-solid border-secondary text-uppercase">
                                                            </div>
                                                        </div>

                                                        <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                                            <div class="form-group">
                                                                <label>Cant. Pallet</label>
                                                                <input type="number" name="cant_pallet" inputmode="numeric"  class="form-control  form-control-solid border-secondary">
                                                            </div>
                                                        </div>

                                                        <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                                            <div class="form-group">
                                                                <label>T° Seteo</label>
                                                                <input type="text" name="temperatura_seteo"  class="form-control  form-control-solid border-secondary SC">
                                                            </div>
                                                        </div>

                                                        <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                                            <div class="form-group">
                                                                <label>Tip. Termograf.</label>
                                                                <select class="form-select form-select-solid border-secondary" name="tipo_termografo" id="tipo_termografo" >
                                                                    <option></option>
                                                                    @foreach ($termografos as $item)
                                                                        <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                                            <div class="form-group">
                                                                <label>Tip. Termograf. 2</label>
                                                                <select class="form-select form-select-solid border-secondary" name="tipo_termografo_2" id="tipo_termografo_2" >
                                                                    <option></option>
                                                                    @foreach ($termografos as $item)
                                                                        <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                            <div class="form-group">
                                                                <label>Planta</label>
                                                                <select class="form-select form-select-solid border-secondary" name="planta" id="planta" data-control="select2" data-placeholder="Seleccione Planta"  data-dropdown-parent="#crearConsolidados" data-allow-clear="true">
                                                                    <option></option>
                                                                    @foreach ($plantas as $item)
                                                                        <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                                            <div class="form-group">
                                                                <label>N° Contenedor</label>
                                                                <input type="text" name="contenedor"  class="form-control  form-control-solid border-secondary text-uppercase">
                                                            </div>
                                                        </div>

                                                        <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                            <div class="form-group">
                                                                <label>Inspector</label>
                                                                <select class="form-select form-select-solid border-secondary" name="inspector" id="inspector" data-control="select2" data-placeholder="Seleccione Insp."  data-dropdown-parent="#crearConsolidados" data-allow-clear="true">
                                                                    <option></option>
                                                                    @foreach ($inspectores as $item)
                                                                        <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <br>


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

                            <!--Busqueda Filtro-->
                            <section>
                                <div class="row">
                                    <div class="col-12">
                                        <section style="display: none" id="SectionToggle">
                                            <form action="{{ route('despachos.consolidados.index') }}" class="mt-5" method="GET">
                                                @csrf

                                                <div class="row">
                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                        <div class="form-group text-input">
                                                            <label>Naviera</label>
                                                            <select class="form-select form-select-sm form-select-solid border-secondary" name="naviera"    data-placeholder="Seleccione Naviera" data-allow-clear="true" data-control="select2">
                                                                <option></option>
                                                                @foreach ($navieras as $item)
                                                                    <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                        <div class="form-group text-input">
                                                            <label>Nave</label>
                                                            <select class="form-select form-select-sm form-select-solid border-secondary" name="nave"    data-placeholder="Seleccione Nave" data-allow-clear="true" data-control="select2">
                                                                <option></option>
                                                                @foreach ($naves as $item)
                                                                    <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                        <div class="form-group text-input">
                                                            <label>Exportadora</label>
                                                            <select class="form-select form-select-sm form-select-solid border-secondary" name="exportadora"  data-placeholder="Seleccione Exportadora" data-allow-clear="true" data-control="select2">
                                                                <option></option>
                                                                @foreach ($exportadoras as $item)
                                                                        <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                                    @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                        <div class="form-group text-input">
                                                            <label>Recibidor</label>
                                                            <select class="form-select form-select-sm form-select-solid border-secondary" name="recibidor"  data-placeholder="Seleccione Recibidor" data-allow-clear="true" data-control="select2">
                                                                <option></option>
                                                                @foreach ($recibidores as $item)
                                                                    <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                        <div class="form-group text-input">
                                                            <label>Booking</label>
                                                            <input type="text" name="booking" class="form-control form-control-sm form-control-solid border-secondary" placeholder="Indique Booking">
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                        <div class="form-group text-input">
                                                            <label>N° Contendor</label>
                                                            <input type="text" name="contenedor" class="form-control form-control-sm form-control-solid border-secondary" placeholder="Indique N°">
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                        <div class="form-group text-input">
                                                            <label>N° Guía</label>
                                                            <input type="text" name="numero_guia" class="form-control form-control-sm form-control-solid border-secondary" placeholder="Indique N°">
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                        <div class="form-group text-input">
                                                            <label>N° Instructivo</label>
                                                            <input type="text" name="instructivo" class="form-control form-control-sm form-control-solid border-secondary" placeholder="Indique Instructivo">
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
                        </section>



                        <!--Tabla de Datos-->
                        <section>
                            <div class="table-responsive scroll-table">
                                <table class="table table-hover table-row-bordered no-wrap gy-1">
                                    <thead class="azul-tabla text-white">
                                        <tr class="fw-bold fs-6">
                                            <th style="width: 5%" class="border text-center"></th>
                                            <th class="border text-center">PDF</th>
                                            <th class="border text-center">Fecha</th>
                                            <th class="border text-center">N° Contenedor</th>
                                            <th class="border text-center">N° Guía</th>
                                            <th class="border text-center">N° Instructivo</th>
                                            <th class="border text-center">Destino</th>
                                            <th class="border text-center">Recibidor</th>
                                            <th class="border text-center">Exportadora</th>
                                            <th class="border text-center">Nave</th>
                                            <th class="border text-center">Booking</th>
                                            <th class="border text-center">Hora Inicio</th>
                                            <th class="border text-center">Cant. Pallet</th>
                                            <th class="border text-center">Especie</th>
                                            <th class="border text-center px-2">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-center">
                                        @foreach ($despachos as $item)

                                            <tr>
                                                <!--Editar-->
                                                <td>
                                                    <a href="{{ route('despachos.consolidados.edit', $item->id) }}" class="btn btn-icon btn-light-linkedin btn-sm ">
                                                        <span class="svg-icon svg-icon-2">
                                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="currentColor"/>
                                                            <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="currentColor"/>
                                                            </svg>
                                                        </span>
                                                    </a>
                                                </td>

                                                <!--Informe PDF-->
                                                <td>
                                                    <a href="{{ route('despachos.informe.PDF', $item->id) }}" target="_blank">
                                                    <img src="{{ asset('img/svg/pdf.png') }}" class="pt-2" width="19px" alt="">
                                                    </a>
                                                </td>

                                                <td>{{ $item->fecha->format('d-m-Y') }}</td>
                                                <td>{{ $item->contenedor }}</td>
                                                <td>@if($item->numero_guia != "") {{ $item->numero_guia }} @else SIN INFO @endif</td>
                                                <td>{{ $item->instructivo }}</td>
                                                <td>{{ $item->pais_destino }}</td>
                                                <td>{{ $item->recibidor }}</td>
                                                <td>{{ $item->exportadora }}</td>
                                                <td>{{ $item->nave }}</td>
                                                <td>{{ $item->booking }}</td>
                                                <td>{{ $item->hora_inicio }}</td>
                                                <td>{{ $item->cant_pallet }}</td>
                                                <td>{{ $item->especie }}</td>

                                                <td>
                                                @if(auth()->user()->rol == 'Super Admin')
                                                    <form  method="POST" class="Registro-delete" action="{{ route('despachos.consolidados.delete', $item->id) }}">
                                                        @csrf
                                                        @method('delete')
                                                        <button class="btn btn-icon btn-light-youtube btn-sm">
                                                            <i class="fa-solid fa-trash-can"></i>
                                                        </button>
                                                    </form>
                                                    @else
                                                    <button class="btn btn-icon btn-light-youtube btn-sm" onclick="Eliminar();">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                @endif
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
                                        {{ $despachos->withQueryString()->links() }}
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




<script>
$(document).ready(function() {
    $('#pais_destino').on('change', function() {

        var getStId   = $(this).val();

        if (getStId) {
            $.ajax({
                url: '/Select/PuertoDestino/'+getStId,
                type: "GET",
                data: { "_token": "{{ csrf_token() }}" },
                dataType: "json",
                success: function(data) {
                    //console.log(data);
                    if (data) {
                        $('#puerto_destino').empty();
                        $('#puerto_destino').focus;
                        $('#puerto_destino').append('<option value="">-- Seleccione Puerto --</option>');
                        $.each(data, function(key, value) {
                            $('#puerto_destino').append('<option value="' + value.puerto + '">' + value.puerto + '</option>');
                        });
                    } else {
                        $('#puerto_destino').empty();
                    }

                }
            });
        } else {
            $('#puerto_destino').empty();
        }
    });
});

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


<!--Validacion email-->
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
