@extends('plantillas.Plataforma')
@section('content')
@include('Spinner.Spinner')

<link rel="stylesheet" href="{{ asset('css/SpinnerDescarga.css')}}">


<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">

            <!--begin::Toolbar container-->
            <div id="kt_app_toolbar_container" class="app-container  d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">TEMPERATURAS | CONTROL PACKING</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('home') }}" class="text-muted text-hover-primary">Home</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Control Temperaturas</li>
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

                    <!--Sección primaria-->
                    <section>
                        <div class="row">

                            <!--Crear-->
                            <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-3">
                                <div class="card-toolbar">
                                    <div class="d-flex">
                                        <button type="button" class="btn outline-2 no-border" data-bs-toggle="modal" data-bs-target="#agregarMuestras">
                                            Agregar Control
                                        </button>

                                        <!--Modal-->
                                        <div class="modal fade" tabindex="-1" id="agregarMuestras">
                                            <div class="modal-dialog modal-xl">
                                                <div class="modal-content no-border">
                                                    <div style="height: 60px" class="modal-header no-border azul-tabla">
                                                        <h3 style="font-size: 12px" class="modal-title text-white">NUEVO CONTROL DE T° EN VACIADO</h3>
                                                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                                            <i class="fa-solid fa-xmark"></i>
                                                        </div>
                                                    </div>

                                                    <div class="modal-body">

                                                        <!--Logo-->
                                                        @include('Includes.ImagenLogo')

                                                        <form action="{{ route('temperaturasControlPacking.save') }}" class="mt-2 Registro-guardar" method="POST">
                                                            @csrf

                                                            <div class="row">
                                                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                                    <div class="form-group text-input">
                                                                        <label>Especie <span class="text-danger">*</span></label>
                                                                        <select class="form-select form-select-solid border-secondary" name="especie_id" id="especie_id" aria-label="Select example" required="">
                                                                            <option></option>
                                                                            @foreach ($especies as $item)
                                                                                <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>

                                                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                                    <div class="form-group text-input">
                                                                        <label>Fecha <span class="text-danger">*</span></label>
                                                                        <input type="date" name="fecha" class="form-control form-control-solid border-secondary"  required="">
                                                                    </div>
                                                                </div>

                                                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                                    <div class="form-group">
                                                                        <label>Exportadora <span class="text-danger">*</span></label>
                                                                        <select class="form-select form-select-solid border-secondary" name="exportadora_id" id="exportadora_id" aria-label="Select example" required="">
                                                                            <option></option>
                                                                            @foreach ($exportadoras as $item)
                                                                                <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>

                                                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                                    <div class="form-group">
                                                                        <label>CSG <span class="text-danger">*</span></label>
                                                                        <select class="form-select form-select-solid border-secondary" name="csg" id="csg" aria-label="Select example" data-control="select2" data-placeholder="Seleccione CSG" data-dropdown-parent="#agregarMuestras" data-allow-clear="true" required="">

                                                                        </select>
                                                                    </div>
                                                                </div>


                                                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                                    <div class="form-group">
                                                                        <label>Campo/Predio <span class="text-danger">*</span></label>
                                                                        <select class="form-select form-select-solid border-secondary" name="campo_id" id="campo_id" aria-label="Select example" required="">

                                                                        </select>
                                                                    </div>
                                                                </div>

                                                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                                    <div class="form-group">
                                                                        <label>Productor <span class="text-danger">*</span></label>
                                                                        <select class="form-select form-select-solid border-secondary" name="productor_id" id="productor_id" data-control="select2" data-placeholder="Seleccione Productor" data-dropdown-parent="#agregarMuestras" data-allow-clear="true" required="">

                                                                        </select>
                                                                    </div>
                                                                </div>

                                                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                                    <div class="form-group text-input">
                                                                        <label>Variedad <span class="text-danger">*</span></label>
                                                                        <select class="form-select form-select-solid border-secondary" name="variedad_id" id="variedad_id" aria-label="Select example" required="">

                                                                        </select>
                                                                    </div>
                                                                </div>

                                                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                                    <div class="form-group text-input">
                                                                        <label>Hora</label>
                                                                        <input type="time" name="hora" value="{{ $hora }}"  class="form-control form-control-solid border-secondary">
                                                                    </div>
                                                                </div>

                                                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                                    <div class="form-group text-input">
                                                                        <label>
                                                                            <div style="opacity: 0">Lote</div>
                                                                            <div>Lote</div>
                                                                        </label>
                                                                        <input type="text" name="lote" class="form-control form-control-solid border-secondary">
                                                                    </div>
                                                                </div>

                                                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                                    <div class="form-group text-input">
                                                                        <label>
                                                                            <div>T° Ambiente</div>
                                                                            <div>Packing</div>
                                                                        </label>
                                                                        <input type="text" inputmode="numeric" pattern="[0-9.-]*"  name="temp_ambiente_packing" class="form-control form-control-solid border-secondary SC">
                                                                    </div>
                                                                </div>

                                                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                                    <div class="form-group text-input">
                                                                        <label>
                                                                            <div>T° Agua</div>
                                                                            <div>Vaciado</div>
                                                                        </label>
                                                                        <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="temp_agua_vaciado" class="form-control form-control-solid border-secondary SC">
                                                                    </div>
                                                                </div>

                                                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                                    <div class="form-group text-input">
                                                                        <label>
                                                                            <div>T° Agua</div>
                                                                            <div>Corta Pedicelo</div>
                                                                        </label>
                                                                        <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="temp_agua_corta_pedicelo" class="form-control form-control-solid border-secondary SC">
                                                                    </div>
                                                                </div>

                                                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                                    <div class="form-group text-input">
                                                                        <label>
                                                                            <div>T° Agua</div>
                                                                            <div>Fungicida</div>
                                                                        </label>
                                                                        <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="temp_agua_fungicida" class="form-control form-control-solid border-secondary SC">
                                                                    </div>
                                                                </div>

                                                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                                    <div class="form-group text-input">
                                                                        <label>
                                                                            <div>T° 1 - Pulpa</div>
                                                                            <div>Try Pack</div>
                                                                        </label>
                                                                        <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="temp_pulpa_trypack_1" class="form-control form-control-solid border-secondary SC">
                                                                    </div>
                                                                </div>

                                                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                                    <div class="form-group text-input">
                                                                        <label>
                                                                            <div>T° 2 - Pulpa</div>
                                                                            <div>Try Pack</div>
                                                                        </label>
                                                                        <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="temp_pulpa_trypack_2" class="form-control form-control-solid border-secondary SC">
                                                                    </div>
                                                                </div>

                                                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                                    <div class="form-group text-input">
                                                                        <label>
                                                                            <div>T° 3 - Pulpa</div>
                                                                            <div>Try Pack</div>
                                                                        </label>
                                                                        <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="temp_pulpa_trypack_3" class="form-control form-control-solid border-secondary SC">
                                                                    </div>
                                                                </div>

                                                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                                    <div class="form-group text-input">
                                                                        <label>
                                                                            <div>T° 4 - Pulpa</div>
                                                                            <div>Try Pack</div>
                                                                        </label>
                                                                        <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="temp_pulpa_trypack_4" class="form-control form-control-solid border-secondary SC">
                                                                    </div>
                                                                </div>

                                                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                                    <div class="form-group text-input">
                                                                        <label>
                                                                            <div>T° 5 - Pulpa</div>
                                                                            <div>Try Pack</div>
                                                                        </label>
                                                                        <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="temp_pulpa_trypack_5" class="form-control form-control-solid border-secondary SC">
                                                                    </div>
                                                                </div>

                                                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                                    <div class="form-group text-input">
                                                                        <label>
                                                                            <div>T° 6 - Pulpa</div>
                                                                            <div>Try Pack</div>
                                                                        </label>
                                                                        <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="temp_pulpa_trypack_6" class="form-control form-control-solid border-secondary SC">
                                                                    </div>
                                                                </div>

                                                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                                    <div class="form-group text-input">
                                                                        <label>
                                                                            <div>T° 1 - Pulpa</div>
                                                                            <div>Sellado</div>
                                                                        </label>
                                                                        <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="temp_pulpa_sellado_1" class="form-control form-control-solid border-secondary SC">
                                                                    </div>
                                                                </div>

                                                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                                    <div class="form-group text-input">
                                                                        <label>
                                                                            <div>T° 2 - Pulpa</div>
                                                                            <div>Sellado</div>
                                                                        </label>
                                                                        <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="temp_pulpa_sellado_2" class="form-control form-control-solid border-secondary SC">
                                                                    </div>
                                                                </div>

                                                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                                    <div class="form-group text-input">
                                                                        <label>
                                                                            <div>T° 3 - Pulpa</div>
                                                                            <div>Sellado</div>
                                                                        </label>
                                                                        <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="temp_pulpa_sellado_3" class="form-control form-control-solid border-secondary SC">
                                                                    </div>
                                                                </div>

                                                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                                    <div class="form-group text-input">
                                                                        <label>
                                                                            <div>T° 4 - Pulpa</div>
                                                                            <div>Sellado</div>
                                                                        </label>
                                                                        <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="temp_pulpa_sellado_4" class="form-control form-control-solid border-secondary SC">
                                                                    </div>
                                                                </div>

                                                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                                    <div class="form-group text-input">
                                                                        <label>
                                                                            <div>T° 5 - Pulpa</div>
                                                                            <div>Sellado</div>
                                                                        </label>
                                                                        <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="temp_pulpa_sellado_5" class="form-control form-control-solid border-secondary SC">
                                                                    </div>
                                                                </div>

                                                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                                    <div class="form-group text-input">
                                                                        <label>
                                                                            <div>T° Ambiente</div>
                                                                            <div>Sellado</div>
                                                                        </label>
                                                                        <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="temp_ambiente_sellado" class="form-control form-control-solid border-secondary SC">
                                                                    </div>
                                                                </div>

                                                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                                    <div class="form-group text-input">
                                                                        <label>
                                                                            <div>T° Ambiente</div>
                                                                            <div>Paletizado</div>
                                                                        </label>
                                                                        <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="temp_ambiente_paletizado" class="form-control form-control-solid border-secondary SC">
                                                                    </div>
                                                                </div>

                                                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                                    <div class="form-group text-input">
                                                                        <label>
                                                                            <div>H. Relativa</div>
                                                                            <div>Paletizado</div>
                                                                        </label>
                                                                        <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="humedad_relativa_paletizado" class="form-control form-control-solid border-secondary SC">
                                                                    </div>
                                                                </div>

                                                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                                    <div class="form-group text-input">
                                                                        <label>
                                                                            <div>T° 1 - Pulpa</div>
                                                                            <div>Paletizado</div>
                                                                        </label>
                                                                        <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="temp_pulpa_paletizado_1" class="form-control form-control-solid border-secondary SC">
                                                                    </div>
                                                                </div>

                                                                <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                                    <div class="form-group text-input">
                                                                        <label>
                                                                            <div>T° 2 - Pulpa</div>
                                                                            <div>Paletizado</div>
                                                                        </label>
                                                                        <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="temp_pulpa_paletizado_2" class="form-control form-control-solid border-secondary SC">
                                                                    </div>
                                                                </div>

                                                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                                    <div class="form-group">
                                                                        <label>
                                                                            <div style="opacity: 0">Planta</div>
                                                                            <div>Planta <span class="text-danger">*</span></div></label>
                                                                            <select class="form-select form-select-solid border-secondary" name="planta" id="planta" aria-label="Select example" required="">
                                                                                @if ($plantasCount == 1)
                                                                                    @foreach ($plantas as $item)
                                                                                        <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                                                    @endforeach
                                                                                    @else
                                                                                    <option></option>
                                                                                    @foreach ($plantas as $item)
                                                                                        <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                                                    @endforeach
                                                                                @endif
                                                                            </select>
                                                                    </div>
                                                                </div>

                                                                <div class="col-12 col-md-9 col-lg-9 col-xl-9 mb-2">
                                                                    <div class="form-group text-input">
                                                                        <label>Observaciones</label>
                                                                        <input type="text" name="observaciones" class="form-control form-control-solid border-secondary text-uppercase">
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
                                    </div>
                                </div>
                            </div>

                            <!--Filtro-->
                            <div class="col-12 col-md-8 col-lg-8 col-xl-8 mb-3">
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <button class="btn btn-outline btn-outline-dashed btn-outline-primary btn-active-light-primary btn-sm" id="buttonToggle">
                                        Filtro avanzado
                                        <span class="svg-icon svg-icon-2">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M21.7 18.9L18.6 15.8C17.9 16.9 16.9 17.9 15.8 18.6L18.9 21.7C19.3 22.1 19.9 22.1 20.3 21.7L21.7 20.3C22.1 19.9 22.1 19.3 21.7 18.9Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M11 20C6 20 2 16 2 11C2 6 6 2 11 2C16 2 20 6 20 11C20 16 16 20 11 20ZM11 4C7.1 4 4 7.1 4 11C4 14.9 7.1 18 11 18C14.9 18 18 14.9 18 11C18 7.1 14.9 4 11 4ZM8 11C8 9.3 9.3 8 11 8C11.6 8 12 7.6 12 7C12 6.4 11.6 6 11 6C8.2 6 6 8.2 6 11C6 11.6 6.4 12 7 12C7.6 12 8 11.6 8 11Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                    </button>


                                    <form action="{{ route('temperaturasControlPacking.ExportExcel') }}" class="aviso-Descarga" method="GET">
                                        @csrf

                                        <!--Input Hidden-->
                                        <input type="hidden" name="url" value="{{ $controlesPacking }}">

                                        <input type="hidden" name="start_date" value="{{ $fromDate }}">
                                        <input type="hidden" name="end_date" value="{{ $toDate }}">
                                        <input type="hidden" name="especie_id" value="{{ $RequestEspecies }}">
                                        <input type="hidden" name="variedad_id" value="{{ $RequestVariedades }}">
                                        <input type="hidden" name="exportadora_id" value="{{ $RequestExportadoras }}">
                                        <input type="hidden" name="productor_id" value="{{ $RequestProductores }}">
                                        <input type="hidden" name="csg" value="{{ $RequestCSG }}">

                                        @if (Auth()->user()->rol != 'Inspector')
                                            <button type="submit" class="btn btn-outline btn-outline-dashed btn-outline-success btn-active-light-success btn-sm">
                                                Descargar
                                                <img src="{{ asset('img/svg/excel.png') }}" width="18px" alt="">
                                            </button>
                                        @endif
                                    </form>
                                </div>
                            </div>
                        </div>
                        <br>


                        <!--Busqueda Filtro-->
                        <div class="row">
                            <div class="col-12">
                                <section style="display: none" id="SectionToggle">
                                    <form action="{{ route('temperaturasControlPacking.index') }}" class="" method="GET">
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

                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                                <div class="form-group text-input">
                                                    <label>Especie</label>
                                                    <select class="form-select form-select-sm form-select-solid border-secondary" name="especie_id" id="especie_id_2">
                                                        <option></option>
                                                        @foreach ($especies as $item)
                                                            <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                                <div class="form-group text-input">
                                                    <label>Variedad</label>
                                                    <select class="form-select form-select-sm form-select-solid border-secondary" name="variedad_id" id="variedad_id_2">

                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                                <div class="form-group text-input">
                                                    <label>Exportadora</label>
                                                    <select class="form-select form-select-sm form-select-solid border-secondary" name="exportadora_id" id="exportadora_id_2">
                                                        <option></option>
                                                        @foreach ($exportadoras as $item)
                                                            <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                                <div class="form-group text-input">
                                                    <label>Productores</label>
                                                    <select class="form-select form-select-sm form-select-solid border-secondary" name="productor_id" data-control="select2" data-placeholder="Seleccione Productor" data-allow-clear="true">
                                                        <option></option>
                                                        @foreach ($productores as $item)
                                                            <option value="{{ $item->id }}">{{ $item->razon_social }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                <div class="form-group text-input">
                                                    <label>CSG</label>
                                                    <input type="text" name="csg" inputmode="numeric" class="form-control form-control-sm form-control-solid border-secondary" placeholder="Escriba CSG">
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
                    </section>
                    <br>
                    <br>


                    <!--Tabla-->
                    <div class="scroll-table table-responsive">
                        <table class="table table-row-bordered text-center table-hover no-wrap compact  gy-1">
                            <thead  class="text-input text-white azul-tabla fs-7">
                                <tr>
                                    <th class="text-center border px-2">ID</th>
                                    <th class="text-center border px-2"></th>
                                    <th class="text-center border px-2">Fecha</th>
                                    <th class="text-center border px-2">Especie</th>
                                    <th class="text-center border px-2">Variedad</th>
                                    <th class="text-center border px-2">Expotador</th>
                                    <th class="text-center border px-2">CSG</th>
                                    <th class="text-center border px-2">Campo/Predio</th>
                                    <th class="text-center border px-2">Productor</th>
                                    <th class="text-center border px-2">Planta</th>
                                    <th class="text-center border px-2">Hora</th>
                                    <th class="text-center border px-2">Lote</th>
                                    <th class="text-center border px-2">
                                        <div>T° Ambiente</div>
                                        <div>Packing</div>
                                    </th>
                                    <th class="text-center border px-2">
                                        <div>T° Agua </div>
                                        <div>Vaciado</div>
                                    </th>
                                    <th class="text-center border px-2">
                                        <div>T° Agua </div>
                                        <div>Corta Pedicelo</div>
                                    </th>
                                    <th class="text-center border px-2">
                                        <div>T° Agua </div>
                                        <div>Fungicida</div>
                                    </th>
                                    <th class="text-center border px-2">
                                        <div>T° 1 - Pulpa </div>
                                        <div>Try Pack</div>
                                    </th>
                                    <th class="text-center border px-2">
                                        <div>T° 2 - Pulpa </div>
                                        <div>Try Pack</div>
                                    </th>
                                    <th class="text-center border px-2">
                                        <div>T° 3 - Pulpa </div>
                                        <div>Try Pack</div>
                                    </th>
                                    <th class="text-center border px-2">
                                        <div>T° 4 - Pulpa </div>
                                        <div>Try Pack</div>
                                    </th>
                                    <th class="text-center border px-2">
                                        <div>T° 5 - Pulpa </div>
                                        <div>Try Pack</div>
                                    </th>
                                    <th class="text-center border px-2">
                                        <div>T° 6 - Pulpa </div>
                                        <div>Try Pack</div>
                                    </th>
                                    <th class="text-center border px-2">
                                        <div>T° 1 - Pulpa </div>
                                        <div>Sellado</div>
                                    </th>
                                    <th class="text-center border px-2">
                                        <div>T° 2 - Pulpa </div>
                                        <div>Sellado</div>
                                    </th>
                                    <th class="text-center border px-2">
                                        <div>T° 3 - Pulpa </div>
                                        <div>Sellado</div>
                                    </th>
                                    <th class="text-center border px-2">
                                        <div>T° 4 - Pulpa </div>
                                        <div>Sellado</div>
                                    </th>
                                    <th class="text-center border px-2">
                                        <div>T° 5 - Pulpa </div>
                                        <div>Sellado</div>
                                    </th>
                                    <th class="text-center border px-2">
                                        <div>T° Ambiente </div>
                                        <div>Sellado</div>
                                    </th>
                                    <th class="text-center border px-2">
                                        <div>T° Ambiente </div>
                                        <div>Paletizado </div>
                                    </th>
                                    <th class="text-center border px-2">
                                        <div>H. Relativa </div>
                                        <div>Paletizado </div>
                                    </th>
                                    <th class="text-center border px-2">
                                        <div>T° 1 - Pulpa </div>
                                        <div>Paletizado </div>
                                    </th>
                                    <th class="text-center border px-2">
                                        <div>T° 2 - Pulpa </div>
                                        <div>Paletizado </div>
                                    </th>

                                    <th class="text-center border px-2">Observaciones</th>
                                    <th style="width: 5%" class="text-center border"></th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach ($controles as $item)
                                <tr>
                                    <td>{{ $item->id }}</td>

                                    <td>
                                        <a href="{{ route('temperaturasControlPacking.edit', $item->id) }}" class="btn btn-icon btn-light-linkedin btn-sm ">
                                            <span class="svg-icon svg-icon-2">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="currentColor"/>
                                                <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="currentColor"/>
                                                </svg>
                                            </span>
                                        </a>
                                    </td>


                                    <td>{{ $item->fecha->format('d-m-Y') }}</td>
                                    <td>{{ $item->especie }}</td>
                                    <td>{{ $item->variedad }}</td>
                                    <td>{{ $item->exportadora }}</td>
                                    <td>{{ $item->csg }}</td>
                                    <td>{{ $item->campo }}</td>
                                    <td>{{ $item->productor }}</td>
                                    <td>{{ $item->planta }}</td>
                                    <td>{{ $item->hora }}</td>
                                    <td>{{ $item->lote }}</td>

                                    <td>{{ $item->temp_ambiente_packing }}</td>
                                    <td>{{ $item->temp_agua_vaciado }}</td>
                                    <td>{{ $item->temp_agua_corta_pedicelo }}</td>
                                    <td>{{ $item->temp_agua_fungicida }}</td>
                                    <td>{{ $item->temp_pulpa_trypack_1 }}</td>
                                    <td>{{ $item->temp_pulpa_trypack_2 }}</td>
                                    <td>{{ $item->temp_pulpa_trypack_3 }}</td>
                                    <td>{{ $item->temp_pulpa_trypack_4 }}</td>
                                    <td>{{ $item->temp_pulpa_trypack_5 }}</td>
                                    <td>{{ $item->temp_pulpa_trypack_6 }}</td>
                                    <td>{{ $item->temp_pulpa_sellado_1 }}</td>
                                    <td>{{ $item->temp_pulpa_sellado_2 }}</td>
                                    <td>{{ $item->temp_pulpa_sellado_3 }}</td>
                                    <td>{{ $item->temp_pulpa_sellado_4 }}</td>
                                    <td>{{ $item->temp_pulpa_sellado_5 }}</td>
                                    <td>{{ $item->temp_ambiente_sellado }}</td>
                                    <td>{{ $item->temp_ambiente_paletizado }}</td>
                                    <td>{{ $item->humedad_relativa_paletizado }}</td>
                                    <td>{{ $item->temp_pulpa_paletizado_1 }}</td>
                                    <td>{{ $item->temp_pulpa_paletizado_2 }}</td>

                                    <td>{{ $item->observaciones }}</td>

                                    <td>
                                        <!--Eliminar-->
                                        <form  method="POST" class="Registro-delete" action="{{ route('temperaturasControlPacking.delete', $item->id) }}">
                                            @csrf
                                            @method('delete')
                                            <button class="btn btn-icon btn-light-youtube me-5 btn-sm">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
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
                                {{ $controles->withQueryString()->links() }}
                            </ul>
                        </div>
                    </section>
                    <br>


                    </div>
                </div>



            </div>
        </div>



    </div>
</div>


<!--Spinner-->
@include('Spinner.SpinnerDescarga')





@endsection

@section('js')
<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>
<!--Select Controller Packing-->
<script src="{{ asset('js/SelectDinamic/ControlesPacking.js') }}"></script>


<script>
    $( "#buttonToggle" ).on( "click", function() {
       $( "#SectionToggle" ).toggle(300);
    } );
</script>




<script>
    $("#buttonFilter").on("click", function(){
        $starDate =  $("#start_date").val();

        if($starDate != ''){
            $('#end_date').prop('required', true);
        } else{
            $('#end_date').prop('required', false);
        }

    });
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





<!-------------ExportacionesExcel----------->
@if (session('ExportacionesExcel') == 'ok')

    <script>
        toastr.success('Tu exportación se ha realizado exitosamente!', 'Datos Exportados!', { "closeButton": true });
    </script>
    @endif


<script>

  $('.aviso-Descarga').submit(function(e){
    e.preventDefault();
    var form = $('.aviso-Descarga');

    Swal.fire({
    html: 'Es posible que por la descarga masiva de datos demore un momento, <br> <b>favor sea paciente, espere y no cierre la página</b>',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#00796b',
    cancelButtonColor: '#83151a',
    cancelButtonText:'Cancelar',
    confirmButtonText: 'Si, Acepto!'
    }).then((result) => {
        if (result.isConfirmed) {

        $('#spinner').show();

            $.ajax({
                type: 'GET',
                url: form.attr('action'),
                data: form.serialize(),
                headers: {
                    "_token":"{{ csrf_token() }}",
                },
                success: function (response) {
                    if(response.status === 'success'){

                        $('#spinner').hide();
                        $('#message-success').addClass(toastr.success('Descarga realizada exitosamente!', 'Descarga Exitosa'));

                        var link = document.createElement('a');
                        link.href = response.url;
                        link.download = 'Temperaturas Control Packing - QC MANAGER.xlsx';
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                    } else {

                        $('#spinner').hide();
                        Swal.fire({
                            html: "Lo sentimos, se ha superado el limite de registros para descargas, te recomendamos descargar parcialmente el consolidado",
                            icon: "error",
                            buttonsStyling: false,
                            confirmButtonText: "Ok, Salir!",
                            customClass: {
                            confirmButton: "btn  btn-danger"
                            }
                        });
                    }
                },
            });

        }
    })

    });
</script>









@endsection
