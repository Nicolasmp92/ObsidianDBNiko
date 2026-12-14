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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">DESPACHO | {{ $despachos->recibidor }} | {{ $despachos->exportadora }} | {{ $despachos->especie }} | {{ $despachos->pais_destino }} | {{ $despachos->planta }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('despachos.consolidados.index') }}" class="text-muted text-hover-primary">Lista</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Despacho</li>
                    </ul>
                </div>


            </div>
            <!--end::Toolbar container-->
        </div>
        <!--end::Toolbar-->
        <!--begin::Content-->

        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container">

                <!--Header-->
                @include('Includes.Despachos.HeaderDespacho')

                <div class="card no-border shadow">
                    <div class="card-body">

                        <form action="{{ route('despachos.consolidados.update', $despachos->id) }}" class="mt-2 Registro-guardar" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-12 col-md-7 col-lg-7 col-xl-7">
                                    <div class="d-flex">
                                        <span class="svg-icon svg-icon-4 svg-icon-success">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                        <h3 class="fs-7 ml-3">DESCRIPCION</h3>
                                    </div>
                                    <div class="separator separator-dotted border-secondary my-1"></div>
                                </div>
                            </div>
                            <br>

                            <div class="row">
                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Fecha <span class="text-danger">*</span></label>
                                        <input type="text" name="fecha" value="{{ $despachos->fecha->format('d-m-Y') }}" class="form-control form-control-sm form-control-solid border-secondary datepicker"  required="">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Exportadora <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="exportadora" id="exportadora" aria-label="Select example" required="">
                                            <option value="{{ $despachos->exportadora }}">{{ $despachos->exportadora }}</option>
                                            @foreach ($exportadoras as $item)
                                                @if ($item->exportadora != $despachos->exportadora)
                                                    <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Naves</label>
                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="nave" id="nave" data-control="select2" data-placeholder="Seleccione Nave"  data-allow-clear="true">
                                            <option value="{{ $despachos->nave }}">{{ $despachos->nave }}</option>
                                            @foreach ($naves as $item)
                                                @if ($item->nombre != $despachos->nave)
                                                    <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Recibidor</label>
                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="recibidor" id="recibidor" data-control="select2" data-placeholder="Seleccione Recibidor"  data-allow-clear="true">
                                            <option value="{{ $despachos->recibidor }}">{{ $despachos->recibidor }}</option>
                                            @foreach ($recibidores as $item)
                                                @if ($item->nombre != $despachos->recibidor)
                                                    <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Especie <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="especie" id="especie" aria-label="Select example" required="">
                                            <option value="{{ $despachos->especie }}">{{ $despachos->especie }}</option>
                                            @foreach ($especies as $item)
                                                @if ($item->nombre != $despachos->especie)
                                                <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>


                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Puerto Origen</label>
                                        <select class="form-select  form-select-sm form-select-solid border-secondary" name="puerto_salida" id="puerto_salida" aria-label="Select example">
                                            <option value="{{ $despachos->puerto_salida }}">{{ $despachos->puerto_salida }}</option>
                                            @foreach ($puertosOrigen as $item)
                                                @if ($item->nombre != $despachos->puerto_salida)
                                                    <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>País Destino</label>
                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="pais_destino" id="pais_destino" data-control="select2" data-placeholder="Seleccione País"  data-allow-clear="true">
                                            <option value="{{ $despachos->pais_destino }}">{{ $despachos->pais_destino }}</option>
                                            @foreach ($paisDestino as $item)
                                                @if ($item->destino != $despachos->pais_destino)
                                                    <option value="{{ $item->destino }}">{{ $item->destino }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Puerto Destino</label>
                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="puerto_destino" id="puerto_destino">
                                            <option value="{{ $despachos->puerto_destino }}">{{ $despachos->puerto_destino }}</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Planta</label>
                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="planta" id="planta">
                                            <option value="{{ $despachos->planta }}">{{ $despachos->planta }}</option>
                                            @foreach ($plantas as $item)
                                                @if ($item->nombre != $despachos->planta)
                                                    <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                @endif
                                           @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>N° Contenedor</label>
                                        <input type="text" name="contenedor" value="{{ $despachos->contenedor }}"  class="form-control form-control-sm form-control-solid border-secondary text-uppercase">
                                    </div>
                                </div>
                            </div>
                            <br>

                            <div class="row">
                                <div class="col-12 col-md-7 col-lg-7 col-xl-7">
                                    <div class="d-flex">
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
                                    <div class="separator separator-dotted border-secondary my-1"></div>
                                </div>
                            </div>
                            <br>


                            <div class="row">
                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>Hora Inicio</label>
                                        <input type="time" name="hora_inicio" value="{{ $despachos->hora_inicio }}" class="form-control form-control-sm form-control-solid border-secondary">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>Hora Término</label>
                                        <input type="time" name="hora_termino" value="{{ $despachos->hora_termino }}" class="form-control form-control-sm form-control-solid border-secondary">
                                    </div>
                                </div>
                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>N° Instructivo</label>
                                        <input type="text" name="instructivo" value="{{ $despachos->instructivo }}" class="form-control form-control-sm form-control-solid border-secondary text-uppercase">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>#Booking</label>
                                        <input type="text" name="booking"  value="{{ $despachos->booking }}" class="form-control form-control-sm form-control-solid border-secondary text-uppercase">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>Cant. Pallet </label>
                                        <input type="number" name="cant_pallet" inputmode="numeric" value="{{ $despachos->cant_pallet }}" class="form-control form-control-sm form-control-solid border-secondary">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>T° Seteo</label>
                                        <input type="text" name="temperatura_seteo"  value="{{ $despachos->temperatura_seteo }}" class="form-control form-control-sm form-control-solid border-secondary SC">
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>Tip. Termograf. 1</label>
                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="tipo_termografo" id="tipo_termografo">
                                            <option value="{{ $despachos->tipo_termografo }}">{{ $despachos->tipo_termografo }}</option>
                                            @foreach ($termografos as $item)
                                                @if ($item->nombre != $despachos->tipo_termografo)
                                                <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>Tip. Termograf. 2</label>
                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="tipo_termografo_2" id="tipo_termografo_2">
                                            <option value="{{ $despachos->tipo_termografo }}">{{ $despachos->tipo_termografo }}</option>
                                            @foreach ($termografos as $item)
                                                @if ($item->nombre != $despachos->tipo_termografo)
                                                <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                                    <div class="form-group">
                                        <label>Inspector</label>
                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="inspector" id="inspector" data-control="select2" data-placeholder="Seleccione Insp."  data-allow-clear="true">
                                            <option value="{{ $despachos->inspector }}">{{ $despachos->inspector }}</option>
                                            @foreach ($inspectores as $item)
                                                @if ($item->nombre != $despachos->inspector)
                                                    <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>




                            </div>
                            <br>


                            <div class="row">
                                <div class="col-12 col-md-7 col-lg-7 col-xl-7">
                                    <div class="d-flex">
                                        <span class="svg-icon svg-icon-4 svg-icon-success">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                        <h3 class="fs-7 ml-3">SELLOS</h3>
                                    </div>
                                    <div class="separator separator-dotted border-secondary my-1"></div>
                                </div>
                            </div>
                            <br>

                            <div class="row">
                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Sello Naviera</label>
                                        <input type="text" name="sellos_naviera" value="{{ $despachos->sellos_naviera }}" class="form-control form-control-sm form-control-solid border-secondary text-uppercase">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Sello Planta</label>
                                        <input type="text" name="sellos_planta" inputmode="numeric" value="{{ $despachos->sellos_planta }}" class="form-control form-control-sm form-control-solid border-secondary SPC">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>SAG/USDA</label>
                                        <input type="text" name="sellos_sag_usda" value="{{ $despachos->sellos_sag_usda }}" class="form-control form-control-sm form-control-solid border-secondary text-uppercase">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Lavado</label>
                                        <input type="text" name="sellos_lavado" value="{{ $despachos->sellos_lavado }}" class="form-control form-control-sm form-control-solid border-secondary text-uppercase">
                                    </div>
                                </div>
                            </div>
                            <br>

                            <div class="row">
                                <div class="col-12 col-md-7 col-lg-7 col-xl-7">
                                    <div class="d-flex">
                                        <span class="svg-icon svg-icon-4 svg-icon-success">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                        <h3 class="fs-7 ml-3">TRANSPORTE</h3>
                                    </div>
                                    <div class="separator separator-dotted border-secondary my-1"></div>
                                </div>
                            </div>
                            <br>

                            <div class="row">
                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Despachador</label>
                                        <input type="text" name="despachador" value="{{ $despachos->despachador }}" class="form-control form-control-sm form-control-solid border-secondary text-uppercase">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Empresa</label>
                                        <input type="text" name="empresa_transporte" value="{{ $despachos->empresa_transporte }}" class="form-control form-control-sm form-control-solid border-secondary text-uppercase">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Placa Camión</label>
                                        <input type="text" name="patente_camimon" value="{{ $despachos->patente_camimon }}" class="form-control form-control-sm form-control-solid border-secondary text-uppercase">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Placa Carro</label>
                                        <input type="text" name="patente_carro" value="{{ $despachos->patente_carro }}" class="form-control form-control-sm form-control-solid border-secondary text-uppercase">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>N° Guía</label>
                                        <input type="text" name="numero_guia" inputmode="numeric" value="{{ $despachos->numero_guia }}" class="form-control form-control-sm form-control-solid border-secondary text-uppercase">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Chofer</label>
                                        <input type="text" name="chofer" value="{{ $despachos->chofer }}" class="form-control form-control-sm form-control-solid border-secondary text-uppercase">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>RUT Chofer</label>
                                        <input type="text" name="rut_chofer" id="rut_persona" value="{{ $despachos->rut_chofer }}" class="form-control form-control-sm form-control-solid border-secondary text-uppercase">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Celular</label>
                                        <input type="text" name="telefono_chofer" inputmode="numeric" value="{{ $despachos->telefono_chofer }}" class="form-control form-control-sm form-control-solid border-secondary SPC">
                                    </div>
                                </div>
                            </div>
                            <br>

                            <div class="row">
                                <div class="col-12 col-md-7 col-lg-7 col-xl-7">
                                    <div class="d-flex">
                                        <span class="svg-icon svg-icon-4 svg-icon-success">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                        <h3 class="fs-7 ml-3">COMENTARIOS Y RESOLUCIÓN</h3>
                                    </div>
                                    <div class="separator separator-dotted border-secondary my-1"></div>
                                </div>
                            </div>
                            <br>

                            <div class="row">
                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Resolución</label>
                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="resolucion" id="resolucion">
                                            <option value="{{ $despachos->resolucion }}">{{ $despachos->resolucion }}</option>
                                            @if ($despachos->resolucion == '')
                                                <option value="APROBADO">APROBADO</option>
                                                <option value="RECHAZADO">RECHAZADO</option>
                                                @elseif ($despachos->resolucion == 'APROBADO')
                                                <option value="RECHAZADO">RECHAZADO</option>
                                                @elseif($despachos->resolucion == 'RECHAZADO')
                                                <option value="APROBADO">APROBADO</option>
                                            @endif
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-9 col-lg-9 col-xl-9 mb-2">
                                    <div class="form-group">
                                        <label>Observaciones </label>
                                        <input type="text" name="observaciones" value="{{ $despachos->observaciones }}" class="form-control form-control-sm form-control-solid border-secondary text-uppercase">
                                    </div>
                                </div>
                            </div>
                            <br>

                            <div class="row">
                                <div class="col-12 col-md-7 col-lg-7 col-xl-7">
                                    <div class="d-flex">
                                        <span class="svg-icon svg-icon-4 svg-icon-success">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                        <h3 class="fs-7 ml-3">LISTAS Y COMPROBACION</h3>
                                    </div>
                                    <div class="separator separator-dotted border-secondary my-1"></div>
                                </div>
                            </div>
                            <br>

                            <div class="row">

                                <!--EXTERIOR CONTAINER-->
                                <div class="col-12 col-md-12 col-lg-12 col-xl-6 mb-3">
                                    <div class="table-responsive scroll-table">
                                        <table class="table table-hover table-row-dashed gy-1 no-wrap">
                                            <thead>
                                                <tr style="border-bottom: 1px solid #1e1e2d" class="fw-bold fs-7 text-gray-800">
                                                    <th style="width: 50%">EXTERIOR CONTAINER</th>
                                                    <th style="width: 50%"><span style="opacity: 0">Respuesta Form</span></th>
                                                </tr>
                                            </thead>
                                            <tbody class="fs-7">
                                                <tr>
                                                    <td>Verifica número de container impreso</td>
                                                    <td>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="numero_exterior_container" id="numero_exterior_container" >
                                                            <option value="{{ $despachos->numero_exterior_container }}">{{ $despachos->numero_exterior_container }}</option>
                                                            @if($despachos->numero_exterior_container == '')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->numero_exterior_container == 'SI')
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->numero_exterior_container == 'NO')
                                                                <option value="SI">SI</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->numero_exterior_container == 'N/A')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                            @endif
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Verifica y aprueba año de fabricación contenedor</td>
                                                    <td>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="fabricacion_exterior_container" id="fabricacion_exterior_container" >
                                                            <option value="{{ $despachos->fabricacion_exterior_container }}">{{ $despachos->fabricacion_exterior_container }}</option>
                                                            @if($despachos->fabricacion_exterior_container == '')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->fabricacion_exterior_container == 'SI')
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->fabricacion_exterior_container == 'NO')
                                                                <option value="SI">SI</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->fabricacion_exterior_container == 'N/A')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                            @endif
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Sin Agujeros ni roturas en paneles</td>
                                                    <td>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="agujeros_exterior_container" id="agujeros_exterior_container" >
                                                            <option value="{{ $despachos->agujeros_exterior_container }}">{{ $despachos->agujeros_exterior_container }}</option>
                                                            @if($despachos->agujeros_exterior_container == '')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->agujeros_exterior_container == 'SI')
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->agujeros_exterior_container == 'NO')
                                                                <option value="SI">SI</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->agujeros_exterior_container == 'N/A')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                            @endif
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Sin etiquetas de carga anterior</td>
                                                    <td>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="sin_etiquetas_exterior_container" id="sin_etiquetas_exterior_container" >
                                                            <option value="{{ $despachos->sin_etiquetas_exterior_container }}">{{ $despachos->sin_etiquetas_exterior_container }}</option>
                                                            @if($despachos->sin_etiquetas_exterior_container == '')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->sin_etiquetas_exterior_container == 'SI')
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->sin_etiquetas_exterior_container == 'NO')
                                                                <option value="SI">SI</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->sin_etiquetas_exterior_container == 'N/A')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                            @endif
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Verifica Sello Pre-Trip Vigente</td>
                                                    <td>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="sello_pretrip_exterior_container" id="sello_pretrip_exterior_container" >
                                                            <option value="{{ $despachos->sello_pretrip_exterior_container }}">{{ $despachos->sello_pretrip_exterior_container }}</option>
                                                            @if($despachos->sello_pretrip_exterior_container == '')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->sello_pretrip_exterior_container == 'SI')
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->sello_pretrip_exterior_container == 'NO')
                                                                <option value="SI">SI</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->sello_pretrip_exterior_container == 'N/A')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                            @endif
                                                        </select>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <!--INTERIOR CONTAINER-->
                                <div class="col-12 col-md-12 col-lg-12 col-xl-6 mb-3">
                                    <div class="table-responsive scroll-table">
                                        <table class="table table-hover table-row-dashed gy-1 no-wrap">
                                            <thead>
                                                <tr style="border-bottom: 1px solid #1e1e2d" class="fw-bold fs-7 text-gray-800">
                                                    <th style="width: 50%">INTERIOR CONTAINER</th>
                                                    <th style="width: 50%"><span style="opacity: 0">Respuesta Form</span></th>
                                                </tr>
                                            </thead>
                                            <tbody class="fs-7">
                                                <tr>
                                                    <td>Temperatura pre-enfriado en rango</td>
                                                    <td>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="pre_enfriado_interior_container" id="pre_enfriado_interior_container" >
                                                            <option value="{{ $despachos->pre_enfriado_interior_container }}">{{ $despachos->pre_enfriado_interior_container }}</option>
                                                            @if($despachos->pre_enfriado_interior_container == '')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->pre_enfriado_interior_container == 'SI')
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->pre_enfriado_interior_container == 'NO')
                                                                <option value="SI">SI</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->pre_enfriado_interior_container == 'N/A')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                            @endif
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Sin etiquetas de carga anterior</td>
                                                    <td>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="sin_etiqueta_interior_container" id="sin_etiqueta_interior_container" >
                                                            <option value="{{ $despachos->sin_etiqueta_interior_container }}">{{ $despachos->sin_etiqueta_interior_container }}</option>
                                                            @if($despachos->sin_etiqueta_interior_container == '')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->sin_etiqueta_interior_container == 'SI')
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->sin_etiqueta_interior_container == 'NO')
                                                                <option value="SI">SI</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->sin_etiqueta_interior_container == 'N/A')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                            @endif
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Sin suciedad, polvos o líquidos</td>
                                                    <td>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="suciedad_interior_container" id="suciedad_interior_container" >
                                                            <option value="{{ $despachos->suciedad_interior_container }}">{{ $despachos->suciedad_interior_container }}</option>
                                                            @if($despachos->suciedad_interior_container == '')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->suciedad_interior_container == 'SI')
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->suciedad_interior_container == 'NO')
                                                                <option value="SI">SI</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->suciedad_interior_container == 'N/A')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                            @endif
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Seco, libre de condensación o escarcha</td>
                                                    <td>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="seco_interior_container" id="seco_interior_container" >
                                                            <option value="{{ $despachos->seco_interior_container }}">{{ $despachos->seco_interior_container }}</option>
                                                            @if($despachos->seco_interior_container == '')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->seco_interior_container == 'SI')
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->seco_interior_container == 'NO')
                                                                <option value="SI">SI</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->seco_interior_container == 'N/A')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                            @endif
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Sin evidencias de pestes o plagas</td>
                                                    <td>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="plagas_interior_container" id="plagas_interior_container" >
                                                            <option value="{{ $despachos->plagas_interior_container }}">{{ $despachos->plagas_interior_container }}</option>
                                                            @if($despachos->plagas_interior_container == '')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->plagas_interior_container == 'SI')
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->plagas_interior_container == 'NO')
                                                                <option value="SI">SI</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->plagas_interior_container == 'N/A')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                            @endif
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Sin malos olores</td>
                                                    <td>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="olores_interior_container" id="olores_interior_container" >
                                                            <option value="{{ $despachos->olores_interior_container }}">{{ $despachos->olores_interior_container }}</option>
                                                            @if($despachos->olores_interior_container == '')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->olores_interior_container == 'SI')
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->olores_interior_container == 'NO')
                                                                <option value="SI">SI</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->olores_interior_container == 'N/A')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                            @endif
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Hermético, libre de puntos de filtración</td>
                                                    <td>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="hermetico_interior_container" id="hermetico_interior_container" >
                                                            <option value="{{ $despachos->hermetico_interior_container }}">{{ $despachos->hermetico_interior_container }}</option>
                                                            @if($despachos->hermetico_interior_container == '')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->hermetico_interior_container == 'SI')
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->hermetico_interior_container == 'NO')
                                                                <option value="SI">SI</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->hermetico_interior_container == 'N/A')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                            @endif
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Espacios libres cubiertos con cartón</td>
                                                    <td>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="espacios_libres_interior_container" id="espacios_libres_interior_container" >
                                                            <option value="{{ $despachos->espacios_libres_interior_container }}">{{ $despachos->espacios_libres_interior_container }}</option>
                                                            @if($despachos->espacios_libres_interior_container == '')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->espacios_libres_interior_container == 'SI')
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->espacios_libres_interior_container == 'NO')
                                                                <option value="SI">SI</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->espacios_libres_interior_container == 'N/A')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                            @endif
                                                        </select>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <br>

                            <div class="row">

                                <!--INSPECCION DE CARGA-->
                                <div class="col-12 col-md-12 col-lg-12 col-xl-6 mb-3">
                                    <div class="table-responsive scroll-table">
                                        <table class="table table-hover table-row-dashed gy-1 no-wrap">
                                            <thead>
                                                <tr style="border-bottom: 1px solid #1e1e2d" class="fw-bold fs-7 text-gray-800">
                                                    <th style="width: 50%">INSPECCION DE CARGA</th>
                                                    <th style="width: 50%"><span style="opacity: 0">Respuesta Form</span></th>
                                                </tr>
                                            </thead>
                                            <tbody class="fs-7">
                                                <tr>
                                                    <td>Packing list con detalle de folios</td>
                                                    <td>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="packing_list_inspeccion_carga" id="packing_list_inspeccion_carga" >
                                                            <option value="{{ $despachos->packing_list_inspeccion_carga }}">{{ $despachos->packing_list_inspeccion_carga }}</option>
                                                            @if($despachos->packing_list_inspeccion_carga == '')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->packing_list_inspeccion_carga == 'SI')
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->packing_list_inspeccion_carga == 'NO')
                                                                <option value="SI">SI</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->packing_list_inspeccion_carga == 'N/A')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                            @endif
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Refrigeración detenida durante consolidación</td>
                                                    <td>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="refigeracion_detenida_inspeccion_carga" id="refigeracion_detenida_inspeccion_carga" >
                                                            <option value="{{ $despachos->refigeracion_detenida_inspeccion_carga }}">{{ $despachos->refigeracion_detenida_inspeccion_carga }}</option>
                                                            @if($despachos->refigeracion_detenida_inspeccion_carga == '')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->refigeracion_detenida_inspeccion_carga == 'SI')
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->refigeracion_detenida_inspeccion_carga == 'NO')
                                                                <option value="SI">SI</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->refigeracion_detenida_inspeccion_carga == 'N/A')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                            @endif
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Registros temperaturas a cargo de la planta</td>
                                                    <td>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="temperaturas_inspeccion_carga" id="temperaturas_inspeccion_carga" >
                                                            <option value="{{ $despachos->temperaturas_inspeccion_carga }}">{{ $despachos->temperaturas_inspeccion_carga }}</option>
                                                            @if($despachos->temperaturas_inspeccion_carga == '')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->temperaturas_inspeccion_carga == 'SI')
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->temperaturas_inspeccion_carga == 'NO')
                                                                <option value="SI">SI</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->temperaturas_inspeccion_carga == 'N/A')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                            @endif
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Instalación de bufandas base</td>
                                                    <td>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="bufandas_inspeccion_carga" id="bufandas_inspeccion_carga" >
                                                            <option value="{{ $despachos->bufandas_inspeccion_carga }}">{{ $despachos->bufandas_inspeccion_carga }}</option>
                                                            @if($despachos->bufandas_inspeccion_carga == '')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->bufandas_inspeccion_carga == 'SI')
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->bufandas_inspeccion_carga == 'NO')
                                                                <option value="SI">SI</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->bufandas_inspeccion_carga == 'N/A')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                            @endif
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Verifica identificación de cajas y marcados</td>
                                                    <td>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="identificacion_cajas_inspeccion_carga" id="identificacion_cajas_inspeccion_carga" >
                                                            <option value="{{ $despachos->identificacion_cajas_inspeccion_carga }}">{{ $despachos->identificacion_cajas_inspeccion_carga }}</option>
                                                            @if($despachos->identificacion_cajas_inspeccion_carga == '')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->identificacion_cajas_inspeccion_carga == 'SI')
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->identificacion_cajas_inspeccion_carga == 'NO')
                                                                <option value="SI">SI</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->identificacion_cajas_inspeccion_carga == 'N/A')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                            @endif
                                                        </select>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>Verifica estado de cargas y paletizaje</td>
                                                    <td>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="estado_carga_inspeccion_carga" id="estado_carga_inspeccion_carga" >
                                                            <option value="{{ $despachos->estado_carga_inspeccion_carga }}">{{ $despachos->estado_carga_inspeccion_carga }}</option>
                                                            @if($despachos->estado_carga_inspeccion_carga == '')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->estado_carga_inspeccion_carga == 'SI')
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->estado_carga_inspeccion_carga == 'NO')
                                                                <option value="SI">SI</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->estado_carga_inspeccion_carga == 'N/A')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                            @endif
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Altura no sobrepasa demarcación límite</td>
                                                    <td>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="altura_inspeccion_carga" id="altura_inspeccion_carga" >
                                                            <option value="{{ $despachos->altura_inspeccion_carga }}">{{ $despachos->altura_inspeccion_carga }}</option>
                                                            @if($despachos->altura_inspeccion_carga == '')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->altura_inspeccion_carga == 'SI')
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->altura_inspeccion_carga == 'NO')
                                                                <option value="SI">SI</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->altura_inspeccion_carga == 'N/A')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                            @endif
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Registros de temperaturas en ambas caras</td>
                                                    <td>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="registro_temp_inspeccion_carga" id="registro_temp_inspeccion_carga" >
                                                            <option value="{{ $despachos->registro_temp_inspeccion_carga }}">{{ $despachos->registro_temp_inspeccion_carga }}</option>
                                                            @if($despachos->registro_temp_inspeccion_carga == '')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->registro_temp_inspeccion_carga == 'SI')
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->registro_temp_inspeccion_carga == 'NO')
                                                                <option value="SI">SI</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->registro_temp_inspeccion_carga == 'N/A')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                            @endif
                                                        </select>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <!--VERIFICACION DE CARGA-->
                                <div class="col-12 col-md-12 col-lg-12 col-xl-6 mb-3">
                                    <div class="table-responsive scroll-table">
                                        <table class="table table-hover table-row-dashed gy-1 no-wrap">
                                            <thead>
                                                <tr style="border-bottom: 1px solid #1e1e2d" class="fw-bold fs-7 text-gray-800">
                                                    <th style="width: 50%">VERIFICACION DE CARGA</th>
                                                    <th style="width: 50%"><span style="opacity: 0">Respuesta Form</span></th>
                                                </tr>
                                            </thead>
                                            <tbody class="fs-7">
                                                <tr>
                                                    <td>Verifica Temperatura de Seteo</td>
                                                    <td>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="verifica_temperatura_seteo" id="verifica_temperatura_seteo" >
                                                            <option value="{{ $despachos->verifica_temperatura_seteo }}">{{ $despachos->verifica_temperatura_seteo }}</option>
                                                            @if($despachos->termografos_verificacion_carga == '')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->verifica_temperatura_seteo == 'SI')
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->verifica_temperatura_seteo == 'NO')
                                                                <option value="SI">SI</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->verifica_temperatura_seteo == 'N/A')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                            @endif
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Verifica funcionamiento y postura termógrafos</td>
                                                    <td>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="termografos_verificacion_carga" id="termografos_verificacion_carga" >
                                                            <option value="{{ $despachos->termografos_verificacion_carga }}">{{ $despachos->termografos_verificacion_carga }}</option>
                                                            @if($despachos->termografos_verificacion_carga == '')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->termografos_verificacion_carga == 'SI')
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->termografos_verificacion_carga == 'NO')
                                                                <option value="SI">SI</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->termografos_verificacion_carga == 'N/A')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                            @endif
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Pallets ordenados según carga</td>
                                                    <td>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="pallets_ordenados_inspeccion_carga" id="pallets_ordenados_inspeccion_carga" >
                                                            <option value="{{ $despachos->pallets_ordenados_inspeccion_carga }}">{{ $despachos->pallets_ordenados_inspeccion_carga }}</option>
                                                            @if($despachos->pallets_ordenados_inspeccion_carga == '')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->pallets_ordenados_inspeccion_carga == 'SI')
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->pallets_ordenados_inspeccion_carga == 'NO')
                                                                <option value="SI">SI</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->pallets_ordenados_inspeccion_carga == 'N/A')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                            @endif
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Verifica correcto cierre de carga</td>
                                                    <td>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="cierre_carga_inspeccion_carga" id="cierre_carga_inspeccion_carga" >
                                                            <option value="{{ $despachos->cierre_carga_inspeccion_carga }}">{{ $despachos->cierre_carga_inspeccion_carga }}</option>
                                                            @if($despachos->cierre_carga_inspeccion_carga == '')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->cierre_carga_inspeccion_carga == 'SI')
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->cierre_carga_inspeccion_carga == 'NO')
                                                                <option value="SI">SI</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->cierre_carga_inspeccion_carga == 'N/A')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                            @endif
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Verifica información de sellos en documentación</td>
                                                    <td>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="sellos_doc_inspeccion_carga" id="sellos_doc_inspeccion_carga" >
                                                            <option value="{{ $despachos->sellos_doc_inspeccion_carga }}">{{ $despachos->sellos_doc_inspeccion_carga }}</option>
                                                            @if($despachos->sellos_doc_inspeccion_carga == '')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->sellos_doc_inspeccion_carga == 'SI')
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->sellos_doc_inspeccion_carga == 'NO')
                                                                <option value="SI">SI</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->sellos_doc_inspeccion_carga == 'N/A')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                            @endif
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Verifica postura de absorvedores de etileno</td>
                                                    <td>
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="etileno_inspeccion_carga" id="etileno_inspeccion_carga" >
                                                            <option value="{{ $despachos->etileno_inspeccion_carga }}">{{ $despachos->etileno_inspeccion_carga }}</option>
                                                            @if($despachos->etileno_inspeccion_carga == '')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->etileno_inspeccion_carga == 'SI')
                                                                <option value="NO">NO</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->etileno_inspeccion_carga == 'NO')
                                                                <option value="SI">SI</option>
                                                                <option value="N/A">N/A</option>
                                                                @elseif($despachos->etileno_inspeccion_carga == 'N/A')
                                                                <option value="SI">SI</option>
                                                                <option value="NO">NO</option>
                                                            @endif
                                                        </select>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>


                            <br>
                            <div class="separator separator-dotted border-secondary my-5"></div>
                            <div class="row">
                                <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end" onclick="return confirmAprobacion(event);">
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



    </div>
</div>








@endsection

@section('js')
<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>
<!--Input Mask-->
<script src="{{ asset('js/tiposInputMask.js') }}"></script>



<script>
    var rutPersona = document.getElementById("rut_persona");
    var inputRutPersona = new Inputmask({
        mask: '9{1,2}.9{3}.9{3}-(K|k|9)',
        numericInput: true,
        casing: 'upper',
        positionCaretOnClick: 'none'
    });
    inputRutPersona.mask(rutPersona);
</script>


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
    function confirmAprobacion(e) {

    //Seleccion de categorías
    var aprobacionCarga     = Number(document.getElementById("resolucion").value);

    if(aprobacionCarga == ""){

        var respuesta = confirm(
            'No tienes una resolución en: "COMENTARIOS Y RESOLUCIÓN" de despacho \n Desea Continuar?'
            );

            if(respuesta == true){
                return true;
            } else{
                return false;
            }

        }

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
