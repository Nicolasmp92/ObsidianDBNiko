@extends('plantillas.Plataforma')
@section('content')
@include('Spinner.Spinner')


<style>
    .button-Imagenes{
            width: 60%;
        }

     @media(max-width: 920px) {
        .button-Imagenes{
            width: 80%;
        }
    }


    @media(max-width: 520px) {
        .button-Imagenes{
            width: 100%;
        }
    }

    @media(max-width: 320px) {
        .button-Imagenes{
            width: 100%;
        }
    }
</style>

<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->

        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
            <!--begin::Toolbar container-->
            <div id="kt_app_toolbar_container" class="app-container  d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">CONTRAMUESTRA CEREZAS | {{ $contramuestras->Variedad->nombre }} | {{ $contramuestras->Exportadora->nombre }} | {{ $contramuestras->Productor->razon_social }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('contramuestras.cerezas.index') }}" class="text-muted text-hover-primary">Contramuestras</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Editar</li>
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
                @include('Includes.Contramuestras.Cerezas.Header')

                <form action="{{ route('contramuestras.cerezas.update', $contramuestras->id) }}" class="Registro-update" method="POST">
                    @csrf
                    @method('PUT')

                    <!--Muestra-->
                    <section>
                        <div class="card no-border shadow">
                            <div class="card-body">

                            <!--Datos Primarios-->
                            <section>
                                <div class="row">
                                    <div class="col-6 col-md-3 col-lg-2 col-xl-2 mb-2">
                                        <div class="form-group">
                                            <label>Embalaje <span class="text-danger">*</span></label>
                                            <select class="form-select form-select-sm form-select-solid border-secondary" name="embalaje" id="embalaje" required="">
                                                @if ($contramuestras->embalaje != "")
                                                    <option value="{{ $contramuestras->embalaje }}">{{ $contramuestras->embalaje }}</option>
                                                    @else
                                                    <option></option>
                                                @endif

                                                @foreach ($embalajes as $item)
                                                    <option value="{{ $item->embalaje }}">{{ $item->embalaje }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-6 col-md-3 col-lg-2 col-xl-2 mb-2">
                                        <div class="form-group">
                                            <label>Calibre <span class="text-danger">*</span></label>
                                            <select class="form-select form-select-sm form-select-solid border-secondary" name="calibre" id="calibre" required="">
                                                <option value="{{ $contramuestras->calibre }}">{{ $contramuestras->calibre }}</option>
                                                @foreach ($calibres as $item)
                                                    <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-6 col-md-3 col-lg-2 col-xl-2 mb-2">
                                        <div class="form-group">
                                            <label>T°</label>
                                            <input type="text" inputmode="numeric" name="temperatura" value="{{ $contramuestras->temperatura }}" class="form-control form-control-sm form-control-solid border-secondary SC">
                                        </div>
                                    </div>

                                    <div class="col-6 col-md-3 col-lg-2 col-xl-2 mb-2">
                                        <div class="form-group">
                                            <label>° Brix</label>
                                            <input type="text" inputmode="numeric" name="brix" value="{{ $contramuestras->brix }}" class="form-control form-control-sm form-control-solid border-secondary SC">
                                        </div>
                                    </div>

                                    <div class="col-6 col-md-3 col-lg-2 col-xl-2 mb-2">
                                        <div class="form-group">
                                            <label id="label_frutos">Frutos Muestra <span class="text-danger">*</span></label>
                                            <input type="text" inputmode="numeric" name="frutos_muestra" id="frutos_muestra" value="{{ $contramuestras->frutos_muestra }}" class="form-control form-control-solid form-control-sm SC" onkeyup="ContramuestrasCerezas();"  required="">
                                        </div>
                                    </div>

                                    <div class="col-6 col-md-3 col-lg-2 col-xl-2 mb-2">
                                        <div class="form-group">
                                            <label>Peso Proceso</label>
                                            <input type="text" inputmode="numeric" name="peso_proceso" id="peso_proceso" value="{{ $contramuestras->peso_proceso }}" class="form-control form-control-sm form-control-solid border-secondary SC">
                                        </div>
                                    </div>

                                    <div class="col-6 col-md-3 col-lg-2 col-xl-2 mb-2">
                                        <div class="form-group">
                                            <label>Peso Inspección</label>
                                            <input type="text" inputmode="numeric" name="peso_inspeccion" id="peso_inspeccion" value="{{ $contramuestras->peso_inspeccion }}" class="form-control form-control-sm form-control-solid border-secondary SC">
                                        </div>
                                    </div>

                                    <div class="col-6 col-md-3 col-lg-2 col-xl-2 mb-2">
                                        <div class="form-group">
                                            <label>Apertura <span class="text-danger">*</span></label>
                                            <select class="form-select form-select-sm form-select-solid border-secondary" name="apariencia_apertura" id="apariencia_apertura" required="">
                                                <option value="{{ $contramuestras->apariencia_apertura }}">{{ $contramuestras->apariencia_apertura }}</option>

                                                @if ($contramuestras->apariencia_apertura == "")
                                                <option value="BUENO">BUENO</option>
                                                <option value="REGULAR">REGULAR</option>
                                                <option value="MALO">MALO</option>
                                                @else
                                                <option value="BUENO" @if ($contramuestras->apariencia_apertura  == "BUENO") { Selected } @endif>BUENO</option>
                                                <option value="REGULAR" @if ($contramuestras->apariencia_apertura  == "REGULAR") { Selected } @endif>REGULAR</option>
                                                <option value="MALO" @if ($contramuestras->apariencia_apertura  == "MALO") { Selected } @endif>MALO</option>
                                                @endif
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-6 col-md-3 col-lg-2 col-xl-2 mb-2">
                                        <div class="form-group">
                                            <label>C. Pedicelar</label>
                                            <select class="form-select form-select-sm form-select-solid border-secondary" name="condicion_pedicelar" id="condicion_pedicelar">
                                                <option value="{{ $contramuestras->condicion_pedicelar }}">{{ $contramuestras->condicion_pedicelar }}</option>

                                                @if ($contramuestras->condicion_pedicelar == "")
                                                <option value="BUENO">BUENO</option>
                                                <option value="REGULAR">REGULAR</option>
                                                <option value="MALO">MALO</option>
                                                @else
                                                <option value="BUENO" @if ($contramuestras->condicion_pedicelar  == "BUENO") { Selected } @endif>BUENO</option>
                                                <option value="REGULAR" @if ($contramuestras->condicion_pedicelar  == "REGULAR") { Selected } @endif>REGULAR</option>
                                                <option value="MALO" @if ($contramuestras->condicion_pedicelar  == "MALO") { Selected } @endif>MALO</option>
                                                @endif
                                            </select>
                                        </div>
                                    </div>

                                </div>
                            </section>

                            <!--Muestra-->
                            <section>
                                <div class="row">
                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                        <div class="d-flex pt-4">
                                            <span class="svg-icon svg-icon-2 svg-icon-success">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                                </svg>
                                            </span>
                                            <h3 class="fs-6 ml-2">Inspección de contramuestra</h3>
                                        </div>
                                        <div class="separator separator-dotted border-secondary my-1"></div>
                                    </div>

                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                        <div class="pt-4 text-center">
                                            <a style="cursor: pointer; border: 2px solid #293249" class="btn rounded btn-sm btn-block text-left fs-6 menu-title-gray-700 text-hover-primary button-Imagenes" data-bs-toggle="modal" data-bs-target="#agregarImagenes">
                                                <i style="color: #293249" class="fa-solid fa-camera-retro"></i>
                                                Agregar Imágenes
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <br>



                                <!--DEFECTOS CALIDAD Y CONDICION-->
                                <div class="row">
                                    <!--CALIDAD-->
                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                        <div class="row">
                                            <div class="d-flex">
                                                <span class="svg-icon svg-icon-6 svg-icon-success">
                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                                    <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                                    <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                                    <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                                    </svg>
                                                </span>
                                                <h5 class="ml-3 fs-7">Defectos de Calidad</h5>
                                            </div>
                                            <div style="width: 80%" class="separator separator-dotted border-secondary"></div>
                                        </div>

                                        <section>
                                            <div class="row mt-5 mb-10">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                    <h5 class="fs-7">Sobrecalibre</h5>
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="sobre_calibre" id="sobre_calibre" value="{{ $contramuestras->sobre_calibre }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasCerezas();">
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="sobre_calibre_porcent" id="sobre_calibre_porcent" value="{{ $contramuestras->sobre_calibre_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                                </div>
                                            </div>

                                            <div class="row mb-10">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                    <h5 class="fs-7">Bajo Calibre</h5>
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="bajo_calibre" id="bajo_calibre" value="{{ $contramuestras->bajo_calibre }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasCerezas();">
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="bajo_calibre_porcent" id="bajo_calibre_porcent" value="{{ $contramuestras->bajo_calibre_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                                </div>
                                            </div>
                                            <div class="row mb-10">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                    <h5 class="fs-7">Calibre OK</h5>
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="calibre_ok" id="calibre_ok" value="{{ $contramuestras->calibre_ok }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="calibre_ok_porcent" id="calibre_ok_porcent" value="{{ $contramuestras->calibre_ok_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                                </div>
                                            </div>
                                            <div class="row mb-10">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                    <h5 class="fs-7">Falta de Color</h5>
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="falta_color" id="falta_color" value="{{ $contramuestras->falta_color }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasCerezas();">
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="falta_color_porcent" id="falta_color_porcent" value="{{ $contramuestras->falta_color_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                                </div>
                                            </div>
                                            <div class="row mb-10">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                    <h5 class="fs-7">Deformes</h5>
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="deformes" id="deformes" value="{{ $contramuestras->deformes }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasCerezas();">
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="deformes_porcent" id="deformes_porcent" value="{{ $contramuestras->deformes_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                                </div>
                                            </div>
                                            <div class="row mb-10">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                    <h5 class="fs-7">Frutos Dobles</h5>
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="dobles" id="dobles" value="{{ $contramuestras->dobles }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasCerezas();">
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="dobles_porcent" id="dobles_porcent" value="{{ $contramuestras->dobles_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                                </div>
                                            </div>
                                            <div class="row mb-10">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                    <h5 class="fs-7">Manchas</h5>
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="manchas" id="manchas" value="{{ $contramuestras->manchas }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasCerezas();">
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="manchas_porcent" id="manchas_porcent" value="{{ $contramuestras->manchas_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                                </div>
                                            </div>
                                            <div class="row mb-10">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                    <h5 class="fs-7">Golpe de Sol</h5>
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="golpe_sol" id="golpe_sol" value="{{ $contramuestras->golpe_sol }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasCerezas();">
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="golpe_sol_porcent" id="golpe_sol_porcent" value="{{ $contramuestras->golpe_sol_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                                </div>
                                            </div>
                                            <div class="row mb-10">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                    <h5 class="fs-7">Russet</h5>
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="russet" id="russet" value="{{ $contramuestras->russet }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasCerezas();">
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="russet_porcent" id="russet_porcent" value="{{ $contramuestras->russet_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                                </div>
                                            </div>
                                            <div class="row mb-10">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                    <h5 class="fs-7">Sutura Completa</h5>
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="sutura_completa" id="sutura_completa" value="{{ $contramuestras->sutura_completa }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasCerezas();">
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="sutura_completa_porcent" id="sutura_completa_porcent" value="{{ $contramuestras->sutura_completa_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                                </div>
                                            </div>
                                            <div class="row mb-10">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                    <h5 class="fs-7">Virosis</h5>
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="virosis" id="virosis" value="{{ $contramuestras->virosis }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasCerezas();">
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="virosis_porcent" id="virosis_porcent" value="{{ $contramuestras->virosis_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                                </div>
                                            </div>
                                            <div class="row mb-10">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                    <h5 class="fs-7">Otros Calidad</h5>
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="otros_calidad" id="otros_calidad" value="{{ $contramuestras->otros_calidad }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasCerezas();">
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="otros_calidad_porcent" id="otros_calidad_porcent" value="{{ $contramuestras->otros_calidad_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                                </div>
                                            </div>
                                        </section>
                                    </div>



                                    <!--CONDICION-->
                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                            <div class="row">
                                                <div class="d-flex">
                                                    <span class="svg-icon svg-icon-6 svg-icon-success">
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                                        <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                                        <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                                        <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                                        </svg>
                                                    </span>
                                                    <h5 class="ml-3 fs-7">Defectos de Condición</h5>
                                                </div>
                                                <div style="width: 80%" class="separator separator-dotted border-secondary"></div>
                                            </div>



                                            <section>
                                                <div class="row mt-5 mb-2">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Ausencia Pedicelo</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="ausencia_pedicelo" id="ausencia_pedicelo" value="{{ $contramuestras->ausencia_pedicelo }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasCerezas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="ausencia_pedicelo_porcent" id="ausencia_pedicelo_porcent" value="{{ $contramuestras->ausencia_pedicelo_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Deshidratación F.</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="deshidratacion" id="deshidratacion" value="{{ $contramuestras->deshidratacion }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasCerezas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="deshidratacion_porcent" id="deshidratacion_porcent" value="{{ $contramuestras->deshidratacion_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Deshi. Pedicelo Leve</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="deshidratacion_pedicelo_leve" id="deshidratacion_pedicelo_leve" value="{{ $contramuestras->deshidratacion_pedicelo_leve }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasCerezas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="deshidratacion_pedicelo_leve_porcent" id="deshidratacion_pedicelo_leve_porcent" value="{{ $contramuestras->deshidratacion_pedicelo_leve_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Deshi. Pedicelo Severo</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="deshidratacion_pedicelo_severo" id="deshidratacion_pedicelo_severo" value="{{ $contramuestras->deshidratacion_pedicelo_severo }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasCerezas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="deshidratacion_pedicelo_severo_porcent" id="deshidratacion_pedicelo_severo_porcent" value="{{ $contramuestras->deshidratacion_pedicelo_severo_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Frutos Blandos</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="blandos" id="blandos" value="{{ $contramuestras->blandos }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasCerezas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="blandos_porcent" id="blandos_porcent" value="{{ $contramuestras->blandos_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Heridas Abiertas</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="heridas" id="heridas" value="{{ $contramuestras->heridas }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasCerezas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="heridas_porcent" id="heridas_porcent" value="{{ $contramuestras->heridas_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">H. Cicatrizadas</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="cicatrizadas" id="cicatrizadas" value="{{ $contramuestras->cicatrizadas }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasCerezas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="cicatrizadas_porcent" id="cicatrizadas_porcent" value="{{ $contramuestras->cicatrizadas_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Machucones</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="machucones" id="machucones" value="{{ $contramuestras->machucones }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasCerezas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="machucones_porcent" id="machucones_porcent" value="{{ $contramuestras->machucones_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Partiduras</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="partiduras" id="partiduras" value="{{ $contramuestras->partiduras }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasCerezas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="partiduras_porcent" id="partiduras_porcent" value="{{ $contramuestras->partiduras_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Partidura Apical</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="partidura_apical" id="partidura_apical" value="{{ $contramuestras->partidura_apical }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasCerezas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="partidura_apical_porcent" id="partidura_apical_porcent" value="{{ $contramuestras->partidura_apical_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Partidura Estrella</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="partidura_estrella" id="partidura_estrella" value="{{ $contramuestras->partidura_estrella }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasCerezas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="partidura_estrella_porcent" id="partidura_estrella_porcent" value="{{ $contramuestras->partidura_estrella_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Pitting Leve</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="pitting_leve" id="pitting_leve" value="{{ $contramuestras->pitting_leve }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasCerezas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="pitting_leve_porcent" id="pitting_leve_porcent" value="{{ $contramuestras->pitting_leve_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Pitting Severo</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="pitting_severo" id="pitting_severo" value="{{ $contramuestras->pitting_severo }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasCerezas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="pitting_severo_porcent" id="pitting_severo_porcent" value="{{ $contramuestras->pitting_severo_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Piel de Lagarto</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="piel_lagarto" id="piel_lagarto" value="{{ $contramuestras->piel_lagarto }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasCerezas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="piel_lagarto_porcent" id="piel_lagarto_porcent" value="{{ $contramuestras->piel_lagarto_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Daño Insectos</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="dano_insecto" id="dano_insecto" value="{{ $contramuestras->dano_insecto }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasCerezas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="dano_insecto_porcent" id="dano_insecto_porcent" value="{{ $contramuestras->dano_insecto_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Pudriciones</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="pudricion" id="pudricion" value="{{ $contramuestras->pudricion }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasCerezas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="pudricion_porcent" id="pudricion_porcent" value="{{ $contramuestras->pudricion_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Daño por Pájaros</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="dano_pajaros" id="dano_pajaros" value="{{ $contramuestras->dano_pajaros }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasCerezas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="dano_pajaros_porcent" id="dano_pajaros_porcent" value="{{ $contramuestras->dano_pajaros_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Residuos Productos</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="residuos" id="residuos" value="{{ $contramuestras->residuos }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasCerezas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="residuos_porcent" id="residuos_porcent" value="{{ $contramuestras->residuos_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Sobremadurez</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="sobremadurez" id="sobremadurez" value="{{ $contramuestras->sobremadurez }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasCerezas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="sobremadurez_porcent" id="sobremadurez_porcent" value="{{ $contramuestras->sobremadurez_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Sutura Abierta</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="sutura_abierta" id="sutura_abierta" value="{{ $contramuestras->sutura_abierta }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasCerezas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="sutura_abierta_porcent" id="sutura_abierta_porcent" value="{{ $contramuestras->sutura_abierta_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Pardeamiento Interno</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="dano_quimico" id="dano_quimico" value="{{ $contramuestras->dano_quimico }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasCerezas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="dano_quimico_porcent" id="dano_quimico_porcent" value="{{ $contramuestras->dano_quimico_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Otros Condición</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="otros_condicion" id="otros_condicion" value="{{ $contramuestras->otros_condicion }}" inputmode="numeric" placeholder="Grs"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasCerezas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="otros_condicion_porcent" id="otros_condicion_porcent" value="{{ $contramuestras->otros_condicion_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                                    </div>
                                                </div>
                                            </section>

                                    </div>
                                </div>
                                <br>

                                <!--Sumatorias-->
                                <div class="row mt-1">
                                    <div class="row mb-4">
                                        <div class="col-12 col-md-3 col-lg-3 col-xl-3">
                                            <h5 class="fs-7 text-center">Sum. Calidad (%)</h5>
                                            <input type="text" name="sum_calidad" id="sum_calidad" value="{{ $contramuestras->sum_calidad }}"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                        </div>

                                        <div class="col-12 col-md-3 col-lg-3 col-xl-3">
                                            <h5 class="fs-7 text-center">Sum. Condición (%)</h5>
                                            <input type="text" name="sum_condicion" id="sum_condicion" value="{{ $contramuestras->sum_condicion }}"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                        </div>

                                        <div class="col-12 col-md-3 col-lg-3 col-xl-3">
                                            <h5 class="fs-7 text-center">Total Defectos (%)</h5>
                                            <input type="text" name="total_defectos" id="total_defectos" value="{{ $contramuestras->total_defectos }}"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                        </div>

                                        <div class="col-12 col-md-3 col-lg-3 col-xl-3">
                                            <h5 class="fs-7 text-center">Frutos Sanos (%)</h5>
                                            <input type="text" name="frutos_sanos_porcent" id="frutos_sanos_porcent" value="{{ $contramuestras->frutos_sanos_porcent }}"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasCerezas();">
                                        </div>
                                    </div>
                                </div>
                                <br>

                                <div class="row">
                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                                        <textarea id="editor" name="observaciones" cols="30" rows="3">
                                            {{ $contramuestras->observaciones }}
                                        </textarea>
                                    </div>
                                </div>

                                <!--Submit-->
                                <br>
                                <div class="separator separator-dotted border-secondary my-1"></div>
                                <div class="row">
                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                        <button type="submit" class="btn outline-2 mt-2" id="btnMuestrasRecepcion" onclick="return confirmForm(event);">
                                            Guardar Información <i class="fa-solid fa-floppy-disk ml-1"></i>
                                        </button>
                                    </div>
                                </div>
                            </section>

                            </div>
                        </div>
                    </section>

                </form>




                <!--Seccion Imagenes-->
                @include('Includes.Contramuestras.Cerezas.ImgSection')


                <!--Modal Imagenes-->
                @include('Includes.Contramuestras.Cerezas.ModalesImagenes')

            </div>

        </div>
    </div>
</div>


@endsection

@section('js')

<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>
<!--Script-->
<script src="{{ asset('js/Contramuestras/ContraCerezas.js') }}"></script>


<!--N° Frutos-->
<script type="text/javascript">
    document.getElementById("frutos_muestra").addEventListener("keyup", myFunction);
    document.getElementById("label_frutos").addEventListener("keyup", myFunction);

    function myFunction() {
        var campo = document.getElementById("frutos_muestra");
        var label = document.getElementById("label_frutos");
        if (campo.value == '') {
            campo.style.borderColor = "red";
            label.style.color = "red";
                Swal.fire({
                html: "Recuerda que debes declarar el <b>N° de frutos en tu muestra</b> para poder tener resultados en tus defectos",
                icon: "info",
                buttonsStyling: false,
                confirmButtonText: "Ok, Salir!",
                customClass: {
                confirmButton: "btn btn-danger"
                }
            });
        }
        else {
        campo.style.borderColor = "#089000";
        label.style.color = "BLACK";
        }
    }
</script>




<script>
    function confirmForm(e) {

        //Conformar frutos muestra
        var confirmFrutos = document.getElementById("frutos_muestra").value;
        // Verificamos
        if (confirmFrutos == '' || confirmFrutos == 0) {
            // Si no coinciden mostramos un mensaje
            Swal.fire({
                icon: 'error',
                html: 'Detectamos que no tienes un N° de frutos en tu muestra, debes completarlo para continuar',
            })

            e.preventDefault();
        } else {

            return true;
        }

    }
</script>


<!--Editor Texto-->
<script>
    ClassicEditor
    .create( document.querySelector( '#editor' ), {

    } )
    .catch( error => {
        console.log( error );
    } );

</script>



<script>
    $( "#buttonMediciones" ).on( "click", function() {
       $( "#sectionMediciones" ).toggle(300);
    } );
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
    window.onload=myFunction();
</script>

<script>
    window.onload=ContramuestrasCerezas();
</script>

@endsection
