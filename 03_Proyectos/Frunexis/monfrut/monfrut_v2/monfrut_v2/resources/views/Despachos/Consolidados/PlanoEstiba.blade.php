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
                        <li class="breadcrumb-item text-muted">Plano Estiba</li>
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

                        <div class="row">
                            <div class="col-12 col-md-7 col-lg-7 col-xl-7 mb-3">
                                <div class="d-flex">
                                    <span class="svg-icon svg-icon-4 svg-icon-success">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                    <h3 class="fs-7 ml-3">PLANO DE ESTIBA @if($despachos->tipo_orden != "")| TIPO: {{ $despachos->tipo_orden }} @endif</h3>
                                </div>
                                <div class="separator separator-dotted border-secondary my-1"></div>
                            </div>

                            <div class="col-12 col-md-5 col-lg-5 col-xl-5 mb-3 d-flex align-item-center d-flex justify-content-end">
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <button class="btn btn-outline btn-outline-dashed btn-outline-primary btn-active-light-primary btn-sm" data-bs-toggle="modal" data-bs-target="#agregarMuestras" onclick="muestrasDespacho();">
                                        Agregar Pallet <i class="fa-solid fa-plus ml-2"></i>
                                    </button>

                                    @if (auth()->user()->rol == 'Super Admin')
                                        <button class="btn btn-outline btn-outline-dashed btn-outline-danger btn-active-light-danger btn-sm" data-bs-toggle="modal" data-bs-target="#eliminarMuestras">
                                            Eliminar Pallet <i class="fa-solid fa-trash-can ml-2"></i>
                                        </button>
                                        @else
                                        <button class="btn btn-outline btn-outline-dashed btn-outline-danger btn-active-light-danger btn-sm" onclick="Autorizacion();">
                                            Eliminar Pallet <i class="fa-solid fa-trash-can ml-2"></i>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!--MODAL PALLET ESTIBA-->
                        <section>
                            <div class="modal fade" tabindex="-1" id="agregarMuestras">
                                <div class="modal-dialog default">
                                    <div class="modal-content no-border">
                                        <div style="height: 60px" class="modal-header no-border azul-tabla">
                                            <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR PALLET A ESTIBA DE DESPACHO</h3>
                                            <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                                <i class="fa-solid fa-xmark"></i>
                                            </div>
                                        </div>

                                        <div class="modal-body">

                                            <form action="{{ route('despachos.planoEstiba.save', $despachos->id) }}" class="Registro-guardar" method="POST">
                                                @csrf

                                                <div class="row">
                                                    <div class="col-6 col-md-12 col-lg-12 col-xl-12 mb-2">
                                                        <div class="form-group">
                                                            <label>Orden automático o manual? <span class="text-danger">*</span></label>
                                                            <select class="form-select form-select-solid border-secondary" name="tipo_orden" aria-label="Select example" required="">
                                                                @if ($despachos->tipo_orden == "" || $planoCount == 0)
                                                                    <option></option>
                                                                    <option value="AUTOMATICO">AUTOMATICO</option>
                                                                    <option value="MANUAL">MANUAL</option>
                                                                    @elseif ($despachos->tipo_orden == 'AUTOMATICO')
                                                                    <option value="AUTOMATICO">AUTOMATICO</option>
                                                                    @elseif ($despachos->tipo_orden == 'MANUAL')
                                                                    <option value="MANUAL">MANUAL</option>
                                                                @endif

                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-6 col-md-12 col-lg-12 col-xl-12 mb-2">
                                                        <div class="form-group">
                                                            <label>Cantidad de Pallet <span class="text-danger">*</span></label>
                                                            <input type="number"  name="muestras_despachos" id="muestras_despachos" inputmode="numeric" class="form-control form-control-solid SPC" required="" onkeyup="muestrasDespacho();">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div id="AvisoExcesoPallet" class="mt-3"></div>
                                                <br>

                                                <div class="separator separator-dotted border-secondary my-1"></div>
                                                <div class="row">
                                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end" onclick="return confirmForm(event);">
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

                         <!--MODAL ELIMINAR PALLET-->
                         <section>
                            <div class="modal fade" tabindex="-1" id="eliminarMuestras">
                                <div class="modal-dialog modal-lg-2">
                                    <div class="modal-content no-border">
                                        <div style="height: 60px" class="modal-header no-border azul-tabla">
                                            <h3 style="font-size: 12px" class="modal-title text-white">ELIMINAR PALLET DE DESPACHOS</h3>
                                            <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                                <i class="fa-solid fa-xmark"></i>
                                            </div>
                                        </div>

                                        <div class="modal-body">

                                            <form action="{{ route('despachos.planoEstiba.delete') }}" class="Registro-delete" method="POST">
                                                @csrf
                                                @method('delete')

                                                <!--Input Hidden-->
                                                <input type="hidden" name="despacho_id" value="{{ $despachos->id }}">

                                                @if($planolEstibaCount > 0)

                                                    <div class="row">
                                                        @foreach ($planolEstiba as $item)

                                                        <input type="hidden" name="muestra_id[]" value="{{ $item->id }}">

                                                        <div class="col-16 col-md-6 col-lg-6 col-xl-6  mb-7">
                                                            <div class="d-flex">
                                                                <div><input style="width: 19px; height:19px; right: 0;" class="check-box-reporte mr-4 border border-success" id="DeleteMultipleCheck" type="checkbox"  value="{{ $item->id }}" name="borrarRegistros[]"></div>
                                                                <div><span class="badge badge-sm  badge-circle badge-primary"><b>{{ $item->numero_orden }}</b></span></div>
                                                                <div>
                                                                    <h3 class="fs-7 ml-3">{{ $item->numero_pallet }}</h3>
                                                                    <small class="text-muted ml-3">N° FOLIO</small>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        @endforeach
                                                    </div>
                                                    <br>

                                                    <div class="separator separator-dotted border-secondary my-5"></div>
                                                    <div class="row">
                                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                                            <button type="submit" class="btn btn-outline btn-outline-dashed btn-outline-danger btn-active-light-danger">
                                                                Eliminar Pallet <i class="fa-solid fa-trash-can ml-2"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <br>

                                                    @else

                                                    <div class="py-5"><h3 class="fs-7 text-center text-danger">LO SENTIMOS, NO SE ENCONTRARON REGISTROS</h3></div>

                                                @endif

                                            </form>


                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>

                         <!--PLANO DE ESTIBA-->
                         @if ($planolEstibaCount > 0)
                            <section>
                                <form action="{{ route('despachos.planoEstiba.update') }}" class="Registro-update" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <!--begin::Nav-->
                                    <ul class="nav nav-pills nav-pills-custom mb-3">
                                        <li class="nav-item mb-3 me-3 me-lg-6">
                                            <a class="nav-link btn btn-outline btn-flex btn-color-muted btn-active-color-success flex-column overflow-hidden w-150px h-80px pt-2 pb-2 active" id="kt_stats_widget_16_tab_link_1" data-bs-toggle="pill" href="#kt_stats_widget_16_tab_1">
                                                <div class="nav-icon mb-3">
                                                    <span class="svg-icon">
                                                        <svg class="h-25px w-25px" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M14.6 4L6.6 12L14.6 20H10.6L3.3 12.7C2.9 12.3 2.9 11.7 3.3 11.3L10.6 4H14.6Z" fill="currentColor"/>
                                                        <path opacity="0.3" d="M21.6 4L13.6 12L21.6 20H17.6L10.3 12.7C9.9 12.3 9.9 11.7 10.3 11.3L17.6 4H21.6Z" fill="currentColor"/>
                                                        </svg>
                                                    </span>
                                                </div>
                                                <span class="nav-text fw-bold fs-7 lh-1 text-hover-success">IZQUIERDO | <span class="fs-7 text-muted text-hover-success">ESTIBA</span></span>
                                                <span class="bullet-custom position-absolute bottom-0 w-100 h-8px bg-success"></span>
                                            </a>
                                        </li>
                                        <li class="nav-item mb-3 me-3 me-lg-6">
                                            <a class="nav-link btn btn-outline btn-flex btn-color-muted btn-active-color-info flex-column overflow-hidden w-150px h-80px pt-2 pb-2" id="kt_stats_widget_16_tab_link_2" data-bs-toggle="pill" href="#kt_stats_widget_16_tab_2">
                                                <div class="nav-icon mb-3">
                                                    <span class="svg-icon">
                                                        <svg class="h-25px w-25px" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M10 4L18 12L10 20H14L21.3 12.7C21.7 12.3 21.7 11.7 21.3 11.3L14 4H10Z" fill="currentColor"/>
                                                        <path opacity="0.3" d="M3 4L11 12L3 20H7L14.3 12.7C14.7 12.3 14.7 11.7 14.3 11.3L7 4H3Z" fill="currentColor"/>
                                                        </svg>
                                                    </span>
                                                </div>
                                                <span class="nav-text text-hover-info fw-bold fs-7 lh-1">DERECHO | <span class="fs-7 text-muted text-hover-info">ESTIBA</span></span>
                                                <span class="bullet-custom position-absolute bottom-0 w-100 h-8px bg-info"></span>
                                            </a>
                                        </li>
                                    </ul>
                                    <div class="tab-content">

                                        <!--TAB ESTIBA IZQUIERDA-->
                                        <div class="tab-pane fade show active" id="kt_stats_widget_16_tab_1">
                                            <div class="table-responsive scroll-table mt-5">
                                                <table class="table table-hover table-row-bordered no-wrap gy-1">
                                                    <thead>
                                                        <tr style="border-bottom: 2px solid #1e1e2d" class="fw-bold fs-7 text-gray-800">
                                                            <th style="width: 45px">N° ORDEN</th>
                                                            <th style="width: 200px">N° FOLIO</th>
                                                            <th style="width: 100px">CAJAS</th>
                                                            <th style="width: 100px">T° 1</th>
                                                            <th style="width: 100px">T° 2</th>
                                                            <th style="width: 100px">SENTIDO</th>
                                                            <th style="width: 100px">CUMPLE</th>
                                                            <th style="width: 200px">TERMOGRAFO</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="text-center fs-7">
                                                        @foreach ($planolEstiba as $item)
                                                            @if ($item->numero_orden == 1 || $item->numero_orden == 3 || $item->numero_orden == 5 || $item->numero_orden == 7 || $item->numero_orden == 9 || $item->numero_orden == 11 || $item->numero_orden == 13 || $item->numero_orden == 15 || $item->numero_orden == 17 || $item->numero_orden == 19 || $item->numero_orden == 21 || $item->numero_orden == 23 || $item->numero_orden == 25 ||  $item->numero_orden == 27 ||  $item->numero_orden == 29)
                                                                <!--Input Hidden-->
                                                                <input type="hidden" value="{{ $item->id }}" name="muestra_id[]">

                                                                <tr>
                                                                    <td>
                                                                        <span class="badge badge-circle badge-success">{{ $item->numero_orden }}</span>
                                                                    </td>
                                                                    <td><input style="width: 200px" type="text" name="numero_pallet[]" value="{{ $item->numero_pallet }}"  class="form-control form-control-sm form-control-solid border-secondary text-uppercase"></td>
                                                                    <td><input style="width: 100px" type="text" name="cajas[]" value="{{ $item->cajas }}" inputmode="numeric"  class="form-control form-control-sm form-control-solid border-secondary SPC text-center"></td>
                                                                    <td><input style="width: 100px" type="text" name="temperatura_1[]" value="{{ $item->temperatura_1 }}" inputmode="numeric"  class="form-control form-control-sm form-control-solid border-secondary SC"></td>
                                                                    <td><input style="width: 100px" type="text" name="temperatura_2[]" value="{{ $item->temperatura_2 }}" inputmode="numeric"  class="form-control form-control-sm form-control-solid border-secondary SC"></td>
                                                                    <td>
                                                                        <select style="width: 100px" class="form-select form-select-solid form-select-sm border-secondary" name="sentido[]">
                                                                            @if ($item->sentido == "")
                                                                                <option value="{{ $item->sentido }}">{{ $item->sentido }}</option>
                                                                                <option value="E">E</option>
                                                                                <option value="P">P</option>
                                                                                @else
                                                                                <option value="E" @if ($item->sentido == "E") { Selected } @endif>E</option>
                                                                                <option value="P" @if ($item->sentido == "P") { Selected } @endif>P</option>
                                                                            @endif
                                                                        </select>
                                                                    </td>

                                                                    <td>
                                                                        <select style="width: 100px" class="form-select form-select-solid form-select-sm border-secondary" name="cumple[]">
                                                                            @if ($item->cumple == "")
                                                                                <option value="{{ $item->cumple }}">{{ $item->cumple }}</option>
                                                                                <option value="SI">SI</option>
                                                                                <option value="NO">NO</option>
                                                                                @else
                                                                                <option value="SI" @if ($item->cumple == "SI") { Selected } @endif>SI</option>
                                                                                <option value="NO" @if ($item->cumple == "NO") { Selected } @endif>NO</option>
                                                                            @endif
                                                                        </select>
                                                                    </td>

                                                                    <td><input style="width: 200px" type="text" name="termografo[]" value="{{ $item->termografo }}"  class="form-control form-control-sm form-control-solid border-secondary text-uppercase"></td>
                                                                </tr>
                                                            @endif
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                        <!--TAB ESTIBA DERECHA-->
                                        <div class="tab-pane fade" id="kt_stats_widget_16_tab_2">

                                            <div class="table-responsive scroll-table mt-5">
                                                <table class="table table-hover table-row-bordered no-wrap gy-1">
                                                    <thead>
                                                        <tr style="border-bottom: 2px solid #1e1e2d" class="fw-bold fs-7 text-gray-800">
                                                            <th style="width: 45px">N° ORDEN</th>
                                                            <th style="width: 200px">N° FOLIO</th>
                                                            <th style="width: 100px">CAJAS</th>
                                                            <th style="width: 100px">T° 1</th>
                                                            <th style="width: 100px">T° 2</th>
                                                            <th style="width: 100px">SENTIDO</th>
                                                            <th style="width: 100px">CUMPLE</th>
                                                            <th style="width: 200px">TERMOGRAFO</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="text-center fs-7">
                                                        @foreach ($planolEstiba as $item)
                                                        @if ($item->numero_orden == 2 || $item->numero_orden == 4 || $item->numero_orden == 6 || $item->numero_orden == 8 || $item->numero_orden == 10 || $item->numero_orden == 12 || $item->numero_orden == 14 || $item->numero_orden == 16 || $item->numero_orden == 18 || $item->numero_orden == 20 || $item->numero_orden == 22 || $item->numero_orden == 24 || $item->numero_orden == 26 ||  $item->numero_orden == 28 ||  $item->numero_orden == 30)
                                                                <!--Input Hidden-->
                                                                <input type="hidden" value="{{ $item->id }}" name="muestra_id[]">

                                                                <tr>
                                                                    <td>
                                                                        <span class="badge badge-circle badge-success">{{ $item->numero_orden }}</span>
                                                                    </td>
                                                                    <td><input style="width: 200px" type="text" name="numero_pallet[]" value="{{ $item->numero_pallet }}"  class="form-control form-control-sm form-control-solid border-secondary text-uppercase"></td>
                                                                    <td><input style="width: 100px" type="text" name="cajas[]" value="{{ $item->cajas }}" inputmode="numeric"  class="form-control form-control-sm form-control-solid border-secondary SPC text-center"></td>
                                                                    <td><input style="width: 100px" type="text" name="temperatura_1[]" value="{{ $item->temperatura_1 }}" inputmode="numeric"  class="form-control form-control-sm form-control-solid border-secondary SC"></td>
                                                                    <td><input style="width: 100px" type="text" name="temperatura_2[]" value="{{ $item->temperatura_2 }}" inputmode="numeric"  class="form-control form-control-sm form-control-solid border-secondary SC"></td>
                                                                    <td>
                                                                        <select style="width: 100px" class="form-select form-select-solid form-select-sm border-secondary" name="sentido[]">
                                                                            @if ($item->sentido == "")
                                                                                <option value="{{ $item->sentido }}">{{ $item->sentido }}</option>
                                                                                <option value="E">E</option>
                                                                                <option value="P">P</option>
                                                                                @else
                                                                                <option value="E" @if ($item->sentido == "E") { Selected } @endif>E</option>
                                                                                <option value="P" @if ($item->sentido == "P") { Selected } @endif>P</option>
                                                                            @endif
                                                                        </select>
                                                                    </td>

                                                                    <td>
                                                                        <select style="width: 100px" class="form-select form-select-solid form-select-sm border-secondary" name="cumple[]">
                                                                            @if ($item->cumple == "")
                                                                                <option value="{{ $item->cumple }}">{{ $item->cumple }}</option>
                                                                                <option value="SI">SI</option>
                                                                                <option value="NO">NO</option>
                                                                                @else
                                                                                <option value="SI" @if ($item->cumple == "SI") { Selected } @endif>SI</option>
                                                                                <option value="NO" @if ($item->cumple == "NO") { Selected } @endif>NO</option>
                                                                            @endif
                                                                        </select>
                                                                    </td>

                                                                    <td><input style="width: 200px" type="text" name="termografo[]" value="{{ $item->termografo }}"  class="form-control form-control-sm form-control-solid border-secondary text-uppercase"></td>
                                                                </tr>
                                                            @endif
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                            <button type="submit" class="btn outline-2 mt-2">
                                                Actualizar <i class="fa-solid fa-floppy-disk ml-1"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </section>
                        @endif
                    </div>
                </div>

                @if ($planolEstibaCountSAsig > 0)
                    <div class="card no-border shadow mt-3">
                        <div class="card-body">

                            <!--PLANO DE ESTIBA SIN A SIGNAR-->
                                <section>

                                    <!--Lista Sin Asignar-->
                                    <section>
                                        <div class="row">
                                            <div class="col-12 col-md-7 col-lg-7 col-xl-7 mb-3">
                                                <div class="d-flex">
                                                    <span class="svg-icon svg-icon-4 svg-icon-success">
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                                        <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                                        <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                                        <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                                        </svg>
                                                    </span>
                                                    <h3 class="fs-7 ml-3">LISTA DE PALLET SIN ASIGNAR</h3>
                                                </div>
                                            </div>
                                        </div>
                                    </section>

                                    @php $Num = 1; @endphp

                                    <form action="{{ route('despachos.planoEstiba.SinAsigUpdate') }}" class="Registro-update" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div class="row">

                                            <div class="table-responsive scroll-table mt-5">
                                                <table class="table table-hover table-row-bordered no-wrap gy-1">
                                                    <thead>
                                                        <tr style="border-bottom: 2px solid #1e1e2d" class="fw-bold fs-7 text-gray-800">
                                                            <th style="width: 65px">N° ORDEN</th>
                                                            <th style="width: 200px">N° FOLIO</th>
                                                            <th style="width: 100px">CAJAS</th>
                                                            <th style="width: 100px">T° 1</th>
                                                            <th style="width: 100px">T° 2</th>
                                                            <th style="width: 100px">SENTIDO</th>
                                                            <th style="width: 100px">CUMPLE</th>
                                                            <th style="width: 200px">TERMOGRAFO</th>
                                                            <th style="width: 45px"></th>

                                                        </tr>
                                                    </thead>
                                                    <tbody class="text-center">
                                                        @foreach ($planolEstibaSAsig as $item)

                                                            <input type="hidden" value="{{ $item->id }}" name="muestra_id[]">
                                                            <input type="hidden" value="{{ $despachos->id }}" name="despacho_id">

                                                            <tr>
                                                                <td>
                                                                    <select style="width: 65px" name="numero_orden[]" class="form-select form-select-sm form-select-solid border-secondary">
                                                                        <option></option>
                                                                        <option value="1">1</option>
                                                                        <option value="2">2</option>
                                                                        <option value="3">3</option>
                                                                        <option value="4">4</option>
                                                                        <option value="5">5</option>
                                                                        <option value="6">6</option>
                                                                        <option value="7">7</option>
                                                                        <option value="8">8</option>
                                                                        <option value="9">9</option>
                                                                        <option value="10">10</option>
                                                                        <option value="11">11</option>
                                                                        <option value="12">12</option>
                                                                        <option value="13">13</option>
                                                                        <option value="14">14</option>
                                                                        <option value="15">15</option>
                                                                        <option value="16">16</option>
                                                                        <option value="17">17</option>
                                                                        <option value="18">18</option>
                                                                        <option value="19">19</option>
                                                                        <option value="20">20</option>
                                                                        <option value="21">21</option>
                                                                        <option value="22">22</option>
                                                                        <option value="23">23</option>
                                                                        <option value="24">24</option>
                                                                        <option value="25">25</option>
                                                                        <option value="26">26</option>
                                                                        <option value="27">27</option>
                                                                        <option value="28">28</option>
                                                                        <option value="29">29</option>
                                                                        <option value="30">30</option>
                                                                    </select>
                                                                </td>

                                                                <td><input style="width: 200px" type="text" name="numero_pallet[]" value="{{ $item->numero_pallet }}"  class="form-control form-control-sm form-control-solid border-secondary text-uppercase"></td>
                                                                <td><input style="width: 100px" type="text" name="cajas[]" value="{{ $item->cajas }}" inputmode="numeric"  class="form-control form-control-sm form-control-solid border-secondary SPC text-center"></td>
                                                                <td><input style="width: 100px" type="text" name="temperatura_1[]" value="{{ $item->temperatura_1 }}" inputmode="numeric"  class="form-control form-control-sm form-control-solid border-secondary SC"></td>
                                                                <td><input style="width: 100px" type="text" name="temperatura_2[]" value="{{ $item->temperatura_2 }}" inputmode="numeric"  class="form-control form-control-sm form-control-solid border-secondary SC"></td>


                                                                <td>
                                                                    <select style="width: 100px" class="form-select form-select-solid form-select-sm border-secondary" name="sentido[]">
                                                                        @if ($item->sentido == "")
                                                                            <option value="{{ $item->sentido }}">{{ $item->sentido }}</option>
                                                                            <option value="E">E</option>
                                                                            <option value="P">P</option>
                                                                            @else
                                                                            <option value="E" @if ($item->sentido == "E") { Selected } @endif>E</option>
                                                                            <option value="P" @if ($item->sentido == "P") { Selected } @endif>P</option>
                                                                        @endif
                                                                    </select>
                                                                </td>

                                                                <td>
                                                                    <select style="width: 100px" class="form-select form-select-solid form-select-sm border-secondary" name="cumple[]">
                                                                        @if ($item->cumple == "")
                                                                            <option value="{{ $item->cumple }}">{{ $item->cumple }}</option>
                                                                            <option value="SI">SI</option>
                                                                            <option value="NO">NO</option>
                                                                            @else
                                                                            <option value="SI" @if ($item->cumple == "SI") { Selected } @endif>SI</option>
                                                                            <option value="NO" @if ($item->cumple == "NO") { Selected } @endif>NO</option>
                                                                        @endif
                                                                    </select>
                                                                </td>

                                                                <td><input style="width: 200px" type="text" name="termografo[]" value="{{ $item->termografo }}"  class="form-control form-control-sm form-control-solid border-secondary text-uppercase"></td>

                                                                <!--Eliminar-->
                                                                <td style="width: 45px">
                                                                    <a href="{{ route('despachos.planoEstiba.SinAsigDelete', $item->id) }}" class="btn btn-icon btn-light-youtube btn-sm">
                                                                        <i class="fa-solid fa-trash-can"></i>
                                                                    </a>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                                <button type="submit" class="btn outline-2 mt-2">
                                                    Actualizar <i class="fa-solid fa-floppy-disk ml-1"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </form>

                                </section>

                        </div>
                    </div>
                @endif





            </div>
        </div>



    </div>
</div>








@endsection

@section('js')
<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>


<!--Validad Cant. Pallet-->
<script>
    function muestrasDespacho(e){

        var cantPallet = Number(document.getElementById("muestras_despachos").value);

        if(cantPallet > 30){

            document.getElementById("muestras_despachos").style.borderColor = "red";

        } else {

            document.getElementById("muestras_despachos").style.borderColor = "#e2e4e6";

        }

    }
</script>


<script>
    function confirmForm(e) {

        var confirmCantPallet = Number(document.getElementById("muestras_despachos").value);

        // Verificamos
        if (confirmCantPallet > 30) {
            // Si no coinciden mostramos un mensaje
            Swal.fire({
                icon: 'error',
                html: '<b>Atención!</b> la cantidad de pallet que estas indicado no está correcta, favor revisa información',
            })

            e.preventDefault();
        } else {

            return true;
        }

    }
</script>




<!--Eliminado-->
@if (session('Delete-Toast') == 'ok')

<script>
    toastr.error('Registro eliminado exitosamente!', 'Eliminado!', { "closeButton": true });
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



<!--ValidacionNumeroOrden-->
@if (session('ValidacionNumeroOrden') == 'ok')

<script>
    Swal.fire({
            text: "Lo sentimos, 1 o mas numeros de orden que asignaste ya se encuentran registrados",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });
</script>
@endif



<!--Validacion-->
@if (session('Validacion') == 'ok')

<script>
    Swal.fire({
            text: "Lo sentimos este numero de pallet ya se encuentra registrado, intenta con otro",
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
<script>
    $('.Registro-update').submit(function(g){
         g.preventDefault();

       this.submit();

       });
</script>
@if (session('Update-registro') == 'ok')

<script>
    toastr.success('Registro actualizado exitosamente!', 'Actualizado!', { "closeButton": true });
</script>
@endif



<!--Validacion-->
@if (session('Validacion-MuestrasDespachos') == 'ok')
<script>
    Swal.fire({
            text: "Lo sentimos para crear muestras debes ingresar un valor mayor a 0",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });
</script>
@endif



<!--Validacion-CountEstibas-->
@if (session('Validacion-CountEstibas') == 'ok')
<script>
    Swal.fire({
            html: "Lo sentimos, superaste el limite máximo de <b>30 Pallet</b>",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });
</script>
@endif




<script>
    function Autorizacion(){
        Swal.fire({
            html: "Lo sentimos, sólo el rol de <b>Super Admin</b> puede eliminar el plano de estiba <br> Recomendamos no realizar esta operación, solo actualiza tus datos",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });
    }
</script>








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

<script>
    window.onload=muestrasDespacho();
</script>




@endsection
