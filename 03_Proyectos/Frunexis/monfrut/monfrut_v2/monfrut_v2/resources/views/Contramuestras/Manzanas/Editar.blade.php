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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">CONTRAMUESTRA MANZANAS | {{ $contramuestras->Variedad->nombre }} | {{ $contramuestras->Exportadora->nombre }} | {{ $contramuestras->Productor->razon_social }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('contramuestras.manzanas.index') }}" class="text-muted text-hover-primary">Contramuestras</a>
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
                @include('Includes.Contramuestras.Manzanas.Header')

                <form action="{{ route('contramuestras.manzanas.update', $contramuestras->id) }}" class="Registro-update" method="POST">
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
                                            <label id="label_frutos">Frutos Muestra <span class="text-danger">*</span></label>
                                            <input type="text" inputmode="numeric" name="frutos_muestra" id="frutos_muestra" value="{{ $contramuestras->frutos_muestra }}" class="form-control form-control-solid form-control-sm SC" onkeyup="ContramuestrasManzanas();"  required="">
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
                                            <label>N° PLU</label>
                                            <input type="text" inputmode="numeric" name="plu_numero" id="plu_numero" value="{{ $contramuestras->plu_numero }}" class="form-control form-control-sm form-control-solid border-secondary SC">
                                        </div>
                                    </div>

                                    <div class="col-6 col-md-3 col-lg-2 col-xl-2 mb-2">
                                        <div class="form-group">
                                            <label>Categoría <span class="text-danger">*</span></label>
                                            <select class="form-select form-select-sm form-select-solid border-secondary" name="categoria" id="categoria" required="">
                                                <option value="{{ $contramuestras->categoria }}">{{ $contramuestras->categoria }}</option>

                                                @if ($contramuestras->categoria == "")
                                                    <option value="CHOICE">CHOICE</option>
                                                    <option value="FANCY">FANCY</option>
                                                    <option value="EXTRA FANCY">EXTRA FANCY</option>
                                                    <option value="PREMIUM">PREMIUM</option>
                                                    <option value="CRIPPS PINK">CRIPPS PINK</option>
                                                    <option value="PINK LADY">PINK LADY</option>
                                                @else
                                                <option value="CHOICE" @if ($contramuestras->categoria  == "CHOICE") { Selected } @endif>CHOICE</option>
                                                <option value="FANCY" @if ($contramuestras->categoria  == "FANCY") { Selected } @endif>FANCY</option>
                                                <option value="EXTRA FANCY" @if ($contramuestras->categoria  == "EXTRA FANCY") { Selected } @endif>EXTRA FANCY</option>
                                                <option value="PREMIUM" @if ($contramuestras->categoria  == "PREMIUM") { Selected } @endif>PREMIUM</option>
                                                <option value="CRIPPS PINK" @if ($contramuestras->categoria  == "CRIPPS PINK") { Selected } @endif>CRIPPS PINK</option>
                                                <option value="PINK LADY" @if ($contramuestras->categoria  == "PINK LADY") { Selected } @endif>PINK LADY</option>
                                                @endif
                                            </select>
                                        </div>
                                    </div>



                                </div>

                                <div class="row">
                                    <div class="col-2 col-md-3 col-lg-2 col-xl-2 mb-2">
                                        <div class="form-group">
                                            <label>PSI 1</label>
                                            <input type="text" inputmode="numeric" name="psi_1" value="{{ $contramuestras->psi_1 }}" class="form-control form-control-sm form-control-solid border-secondary SC">
                                        </div>
                                    </div>
                                    <div class="col-2 col-md-3 col-lg-2 col-xl-2 mb-2">
                                        <div class="form-group">
                                            <label>PSI 2</label>
                                            <input type="text" inputmode="numeric" name="psi_2" value="{{ $contramuestras->psi_2 }}" class="form-control form-control-sm form-control-solid border-secondary SC">
                                        </div>
                                    </div>
                                    <div class="col-2 col-md-3 col-lg-2 col-xl-2 mb-2">
                                        <div class="form-group">
                                            <label>BRIX</label>
                                            <input type="text" inputmode="numeric" name="brix_1" value="{{ $contramuestras->brix_1 }}" class="form-control form-control-sm form-control-solid border-secondary SC">
                                        </div>
                                    </div>
                                    <div class="col-2 col-md-3 col-lg-2 col-xl-2 mb-2">
                                        <div class="form-group">
                                            <label>PSI 1</label>
                                            <input type="text" inputmode="numeric" name="psi_3" value="{{ $contramuestras->psi_3 }}" class="form-control form-control-sm form-control-solid border-secondary SC">
                                        </div>
                                    </div>
                                    <div class="col-2 col-md-3 col-lg-2 col-xl-2 mb-2">
                                        <div class="form-group">
                                            <label>PSI 2</label>
                                            <input type="text" inputmode="numeric" name="psi_4" value="{{ $contramuestras->psi_4 }}" class="form-control form-control-sm form-control-solid border-secondary SC">
                                        </div>
                                    </div>
                                    <div class="col-2 col-md-3 col-lg-2 col-xl-2 mb-2">
                                        <div class="form-group">
                                            <label>BRIX</label>
                                            <input type="text" inputmode="numeric" name="brix_2" value="{{ $contramuestras->brix_2 }}" class="form-control form-control-sm form-control-solid border-secondary SC">
                                        </div>
                                    </div>



                                    <div class="col-2 col-md-3 col-lg-2 col-xl-2 mb-2">
                                        <div class="form-group">
                                            <label>PSI 1</label>
                                            <input type="text" inputmode="numeric" name="psi_5" value="{{ $contramuestras->psi_5 }}" class="form-control form-control-sm form-control-solid border-secondary SC">
                                        </div>
                                    </div>
                                    <div class="col-2 col-md-3 col-lg-2 col-xl-2 mb-2">
                                        <div class="form-group">
                                            <label>PSI 2</label>
                                            <input type="text" inputmode="numeric" name="psi_6" value="{{ $contramuestras->psi_6 }}" class="form-control form-control-sm form-control-solid border-secondary SC">
                                        </div>
                                    </div>
                                    <div class="col-2 col-md-3 col-lg-2 col-xl-2 mb-2">
                                        <div class="form-group">
                                            <label>BRIX</label>
                                            <input type="text" inputmode="numeric" name="brix_3" value="{{ $contramuestras->brix_3 }}" class="form-control form-control-sm form-control-solid border-secondary SC">
                                        </div>
                                    </div>
                                    <div class="col-2 col-md-3 col-lg-2 col-xl-2 mb-2">
                                        <div class="form-group">
                                            <label>PSI 1</label>
                                            <input type="text" inputmode="numeric" name="psi_7" value="{{ $contramuestras->psi_7 }}" class="form-control form-control-sm form-control-solid border-secondary SC">
                                        </div>
                                    </div>
                                    <div class="col-2 col-md-3 col-lg-2 col-xl-2 mb-2">
                                        <div class="form-group">
                                            <label>PSI 2</label>
                                            <input type="text" inputmode="numeric" name="psi_8" value="{{ $contramuestras->psi_8 }}" class="form-control form-control-sm form-control-solid border-secondary SC">
                                        </div>
                                    </div>
                                    <div class="col-2 col-md-3 col-lg-2 col-xl-2 mb-2">
                                        <div class="form-group">
                                            <label>BRIX</label>
                                            <input type="text" inputmode="numeric" name="brix_4" value="{{ $contramuestras->brix_4 }}" class="form-control form-control-sm form-control-solid border-secondary SC">
                                        </div>
                                    </div>


                                    <div class="col-2 col-md-3 col-lg-2 col-xl-2 mb-2">
                                        <div class="form-group">
                                            <label>PSI 1</label>
                                            <input type="text" inputmode="numeric" name="psi_9" value="{{ $contramuestras->psi_9 }}" class="form-control form-control-sm form-control-solid border-secondary SC">
                                        </div>
                                    </div>
                                    <div class="col-2 col-md-3 col-lg-2 col-xl-2 mb-2">
                                        <div class="form-group">
                                            <label>PSI 2</label>
                                            <input type="text" inputmode="numeric" name="psi_10" value="{{ $contramuestras->psi_10 }}" class="form-control form-control-sm form-control-solid border-secondary SC">
                                        </div>
                                    </div>
                                    <div class="col-2 col-md-3 col-lg-2 col-xl-2 mb-2">
                                        <div class="form-group">
                                            <label>BRIX</label>
                                            <input type="text" inputmode="numeric" name="brix_5" value="{{ $contramuestras->brix_5 }}" class="form-control form-control-sm form-control-solid border-secondary SC">
                                        </div>
                                    </div>
                                    <div class="col-2 col-md-3 col-lg-2 col-xl-2 mb-2">
                                        <div class="form-group">
                                            <label>PSI 1</label>
                                            <input type="text" inputmode="numeric" name="psi_11" value="{{ $contramuestras->psi_11 }}" class="form-control form-control-sm form-control-solid border-secondary SC">
                                        </div>
                                    </div>
                                    <div class="col-2 col-md-3 col-lg-2 col-xl-2 mb-2">
                                        <div class="form-group">
                                            <label>PSI 2</label>
                                            <input type="text" inputmode="numeric" name="psi_12" value="{{ $contramuestras->psi_12 }}" class="form-control form-control-sm form-control-solid border-secondary SC">
                                        </div>
                                    </div>
                                    <div class="col-2 col-md-3 col-lg-2 col-xl-2 mb-2">
                                        <div class="form-group">
                                            <label>BRIX</label>
                                            <input type="text" inputmode="numeric" name="brix_6" value="{{ $contramuestras->brix_6 }}" class="form-control form-control-sm form-control-solid border-secondary SC">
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
                                            <div class="row mt-5 mb-5">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                    <h5 class="fs-7">Sin PLU</h5>
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="sin_plu" id="sin_plu" value="{{ $contramuestras->sin_plu }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="sin_plu_porcent" id="sin_plu_porcent" value="{{ $contramuestras->sin_plu_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                </div>
                                            </div>

                                            <div class="row mb-5">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                    <h5 class="fs-7">Con PLU</h5>
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="con_plu" id="con_plu" value="{{ $contramuestras->con_plu }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="con_plu_porcent" id="con_plu_porcent" value="{{ $contramuestras->con_plu_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly readonly onkeyup="ContramuestrasManzanas();">
                                                </div>
                                            </div>

                                            <div class="row mb-5">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                    <h5 class="fs-7">Sobrecalibre</h5>
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="sobre_calibre" id="sobre_calibre" value="{{ $contramuestras->sobre_calibre }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="sobre_calibre_porcent" id="sobre_calibre_porcent" value="{{ $contramuestras->sobre_calibre_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                </div>
                                            </div>

                                            <div class="row mb-5">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                    <h5 class="fs-7">Bajo Calibre</h5>
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="bajo_calibre" id="bajo_calibre" value="{{ $contramuestras->bajo_calibre }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="bajo_calibre_porcent" id="bajo_calibre_porcent" value="{{ $contramuestras->bajo_calibre_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                </div>
                                            </div>
                                            <div class="row mb-5">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                    <h5 class="fs-7">Calibre OK</h5>
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="calibre_ok" id="calibre_ok" value="{{ $contramuestras->calibre_ok }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="calibre_ok_porcent" id="calibre_ok_porcent" value="{{ $contramuestras->calibre_ok_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                </div>
                                            </div>

                                            <div class="row mb-5">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                    <h5 class="fs-7">Coloracion Blanca</h5>
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="coloracion_blanca" id="coloracion_blanca" value="{{ $contramuestras->coloracion_blanca }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="coloracion_blanca_porcent" id="coloracion_blanca_porcent" value="{{ $contramuestras->coloracion_blanca_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                </div>
                                            </div>

                                            <div class="row mb-5">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                    <h5 class="fs-7">Coloracion Rojiza</h5>
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="coloracion_rojiza" id="coloracion_rojiza" value="{{ $contramuestras->coloracion_rojiza }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="coloracion_rojiza_porcent" id="coloracion_rojiza_porcent" value="{{ $contramuestras->coloracion_rojiza_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                </div>
                                            </div>

                                            <div class="row mb-5">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                    <h5 class="fs-7">Corcho</h5>
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="corcho" id="corcho" value="{{ $contramuestras->corcho }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="corcho_porcent" id="corcho_porcent" value="{{ $contramuestras->corcho_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                </div>
                                            </div>

                                            <div class="row mb-5">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                    <h5 class="fs-7">Daño Granizo</h5>
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="dano_granizo" id="dano_granizo" value="{{ $contramuestras->dano_granizo }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="dano_granizo_porcent" id="dano_granizo_porcent" value="{{ $contramuestras->dano_granizo_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                </div>
                                            </div>

                                            <div class="row mb-5">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                    <h5 class="fs-7">Daño Helada</h5>
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="dano_helada" id="dano_helada" value="{{ $contramuestras->dano_helada }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="dano_helada_porcent" id="dano_helada_porcent" value="{{ $contramuestras->dano_helada_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                </div>
                                            </div>

                                            <div class="row mb-5">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                    <h5 class="fs-7">Falta de Color</h5>
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="falta_color" id="falta_color" value="{{ $contramuestras->falta_color }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="falta_color_porcent" id="falta_color_porcent" value="{{ $contramuestras->falta_color_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                </div>
                                            </div>

                                            <div class="row mb-5">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                    <h5 class="fs-7">Deformes</h5>
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="deformes" id="deformes" value="{{ $contramuestras->deformes }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="deformes_porcent" id="deformes_porcent" value="{{ $contramuestras->deformes_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                </div>
                                            </div>

                                            <div class="row mb-5">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                    <h5 class="fs-7">Golpe de Sol</h5>
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="golpe_sol" id="golpe_sol" value="{{ $contramuestras->golpe_sol }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="golpe_sol_porcent" id="golpe_sol_porcent" value="{{ $contramuestras->golpe_sol_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                </div>
                                            </div>

                                            <div class="row mb-5">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                    <h5 class="fs-7">Infiltración</h5>
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="infiltracion" id="infiltracion" value="{{ $contramuestras->infiltracion }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="infiltracion_porcent" id="infiltracion_porcent" value="{{ $contramuestras->infiltracion_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                </div>
                                            </div>

                                            <div class="row mb-5">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                    <h5 class="fs-7">Manchas</h5>
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="manchas" id="manchas" value="{{ $contramuestras->manchas }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="manchas_porcent" id="manchas_porcent" value="{{ $contramuestras->manchas_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                </div>
                                            </div>

                                            <div class="row mb-5">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                    <h5 class="fs-7">ramaleo</h5>
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="ramaleo" id="ramaleo" value="{{ $contramuestras->ramaleo }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="ramaleo_porcent" id="ramaleo_porcent" value="{{ $contramuestras->ramaleo_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                </div>
                                            </div>

                                            <div class="row mb-5">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                    <h5 class="fs-7">Roce</h5>
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="roce" id="roce" value="{{ $contramuestras->roce }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="roce_porcent" id="roce_porcent" value="{{ $contramuestras->roce_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                </div>
                                            </div>

                                            <div class="row mb-5">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                    <h5 class="fs-7">Russet Peduncular</h5>
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="russet_peduncular" id="russet_peduncular" value="{{ $contramuestras->russet_peduncular }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="russet_peduncular_porcent" id="russet_peduncular_porcent" value="{{ $contramuestras->russet_peduncular_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                </div>
                                            </div>

                                            <div class="row mb-5">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                    <h5 class="fs-7">Russet Superficial</h5>
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="russet_superficial" id="russet_superficial" value="{{ $contramuestras->russet_superficial }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="russet_superficial_porcent" id="russet_superficial_porcent" value="{{ $contramuestras->russet_superficial_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                </div>
                                            </div>

                                            <div class="row mb-5">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                    <h5 class="fs-7">Venturia</h5>
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="venturia" id="venturia" value="{{ $contramuestras->venturia }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="venturia_porcent" id="venturia_porcent" value="{{ $contramuestras->venturia_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                </div>
                                            </div>

                                            <div class="row mb-5">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                    <h5 class="fs-7">Cruce Categoría</h5>
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="cruce_categoria" id="cruce_categoria" value="{{ $contramuestras->cruce_categoria }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="cruce_categoria_porcent" id="cruce_categoria_porcent" value="{{ $contramuestras->cruce_categoria_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                </div>
                                            </div>

                                            <div class="row mb-5">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                    <h5 class="fs-7">Otros Calidad</h5>
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="otros_calidad" id="otros_calidad" value="{{ $contramuestras->otros_calidad }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                </div>

                                                <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                    <input type="text" name="otros_calidad_porcent" id="otros_calidad_porcent" value="{{ $contramuestras->otros_calidad_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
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
                                                <div class="row mt-5 mb-5">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Bitter Pit</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="bitter_pit" id="bitter_pit" value="{{ $contramuestras->bitter_pit }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="bitter_pit_porcent" id="bitter_pit_porcent" value="{{ $contramuestras->bitter_pit_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                    </div>
                                                </div>

                                                <div class="row mb-5">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Chanchito Blanco</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="chanchito_blanco" id="chanchito_blanco" value="{{ $contramuestras->chanchito_blanco }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="chanchito_blanco_porcent" id="chanchito_blanco_porcent" value="{{ $contramuestras->chanchito_blanco_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                    </div>
                                                </div>

                                                <div class="row mb-5">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Corazon Acuoso</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="corazon_acuoso" id="corazon_acuoso" value="{{ $contramuestras->corazon_acuoso }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="corazon_acuoso_porcent" id="corazon_acuoso_porcent" value="{{ $contramuestras->corazon_acuoso_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                    </div>
                                                </div>

                                                <div class="row mb-5">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Corazon Mohoso</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="corazon_mohoso" id="corazon_mohoso" value="{{ $contramuestras->corazon_mohoso }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="corazon_mohoso_porcent" id="corazon_mohoso_porcent" value="{{ $contramuestras->corazon_mohoso_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                    </div>
                                                </div>

                                                <div class="row mb-5">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Dano Polilla</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="dano_polilla" id="dano_polilla" value="{{ $contramuestras->dano_polilla }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="dano_polilla_porcent" id="dano_polilla_porcent" value="{{ $contramuestras->dano_polilla_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                    </div>
                                                </div>

                                                <div class="row mb-5">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Desgarro Peduncular</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="desgarro_peduncular" id="desgarro_peduncular" value="{{ $contramuestras->desgarro_peduncular }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="desgarro_peduncular_porcent" id="desgarro_peduncular_porcent" value="{{ $contramuestras->desgarro_peduncular_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                    </div>
                                                </div>

                                                <div class="row mb-5">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Deshidratación Fruto</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="deshidratacion_fruto" id="deshidratacion_fruto" value="{{ $contramuestras->deshidratacion_fruto }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="deshidratacion_fruto_porcent" id="deshidratacion_fruto_porcent" value="{{ $contramuestras->deshidratacion_fruto_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                    </div>
                                                </div>

                                                <div class="row mb-5">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Escaldado Superficial</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="escaldado_superficial" id="escaldado_superficial" value="{{ $contramuestras->escaldado_superficial }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="escaldado_superficial_porcent" id="escaldado_superficial_porcent" value="{{ $contramuestras->escaldado_superficial_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                    </div>
                                                </div>

                                                <div class="row mb-5">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Escama San José</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="escama_san_jose" id="escama_san_jose" value="{{ $contramuestras->escama_san_jose }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="escama_san_jose_porcent" id="escama_san_jose_porcent" value="{{ $contramuestras->escama_san_jose_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                    </div>
                                                </div>

                                                <div class="row mb-5">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Grietas Checking</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="grietas_checking" id="grietas_checking" value="{{ $contramuestras->grietas_checking }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="grietas_checking_porcent" id="grietas_checking_porcent" value="{{ $contramuestras->grietas_checking_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                    </div>
                                                </div>

                                                <div class="row mb-5">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Grietas Cracking</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="grietas_cracking" id="grietas_cracking" value="{{ $contramuestras->grietas_cracking }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="grietas_cracking_porcent" id="grietas_cracking_porcent" value="{{ $contramuestras->grietas_cracking_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                    </div>
                                                </div>

                                                <div class="row mb-5">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Grietas Flecking</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="grietas_flecking" id="grietas_flecking" value="{{ $contramuestras->grietas_flecking }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="grietas_flecking_porcent" id="grietas_flecking_porcent" value="{{ $contramuestras->grietas_flecking_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                    </div>
                                                </div>

                                                <div class="row mb-5">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Herida Peduncular</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="herida_peduncular" id="herida_peduncular" value="{{ $contramuestras->herida_peduncular }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="herida_peduncular_porcent" id="herida_peduncular_porcent" value="{{ $contramuestras->herida_peduncular_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                    </div>
                                                </div>

                                                <div class="row mb-5">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Herida Abierta</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="herida_abierta" id="herida_abierta" value="{{ $contramuestras->herida_abierta }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="herida_abierta_porcent" id="herida_abierta_porcent" value="{{ $contramuestras->herida_abierta_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                    </div>
                                                </div>

                                                <div class="row mb-5">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Herida Cicatrizada</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="herida_cicatrizada" id="herida_cicatrizada" value="{{ $contramuestras->herida_cicatrizada }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="herida_cicatrizada_porcent" id="herida_cicatrizada_porcent" value="{{ $contramuestras->herida_cicatrizada_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                    </div>
                                                </div>

                                                <div class="row mb-5">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Machucón</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="machucon" id="machucon" value="{{ $contramuestras->machucon }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="machucon_porcent" id="machucon_porcent" value="{{ $contramuestras->machucon_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                    </div>
                                                </div>

                                                <div class="row mb-5">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Lenticelosis</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="lenticelosis" id="lenticelosis" value="{{ $contramuestras->lenticelosis }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="lenticelosis_porcent" id="lenticelosis_porcent" value="{{ $contramuestras->lenticelosis_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                    </div>
                                                </div>

                                                <div class="row mb-5">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Pardeamiento Interno</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="pardeamiento_interno" id="pardeamiento_interno" value="{{ $contramuestras->pardeamiento_interno }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="pardeamiento_interno_porcent" id="pardeamiento_interno_porcent" value="{{ $contramuestras->pardeamiento_interno_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                    </div>
                                                </div>

                                                <div class="row mb-5">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Partidura Peduncular</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="partidura_peduncular" id="partidura_peduncular" value="{{ $contramuestras->partidura_peduncular }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="partidura_peduncular_porcent" id="partidura_peduncular_porcent" value="{{ $contramuestras->partidura_peduncular_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                    </div>
                                                </div>

                                                <div class="row mb-5">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Pudriciones</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="pudriciones" id="pudriciones" value="{{ $contramuestras->pudriciones }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="pudriciones_porcent" id="pudriciones_porcent" value="{{ $contramuestras->pudriciones_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                    </div>
                                                </div>

                                                <div class="row mb-5">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Pulgon Lanigero</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="pulgon_lanigero" id="pulgon_lanigero" value="{{ $contramuestras->pulgon_lanigero }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="pulgon_lanigero_porcent" id="pulgon_lanigero_porcent" value="{{ $contramuestras->pulgon_lanigero_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                    </div>
                                                </div>

                                                <div class="row mb-5">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Quemadura Sol</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="quemadura_sol" id="quemadura_sol" value="{{ $contramuestras->quemadura_sol }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="quemadura_sol_porcent" id="quemadura_sol_porcent" value="{{ $contramuestras->quemadura_sol_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                    </div>
                                                </div>

                                                <div class="row mb-5">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Residuos Quimicos</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="residuos_quimicos" id="residuos_quimicos" value="{{ $contramuestras->residuos_quimicos }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="residuos_quimicos_porcent" id="residuos_quimicos_porcent" value="{{ $contramuestras->residuos_quimicos_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                    </div>
                                                </div>

                                                <div class="row mb-5">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Sobremadurez</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="sobremadurez" id="sobremadurez" value="{{ $contramuestras->sobremadurez }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="sobremadurez_porcent" id="sobremadurez_porcent" value="{{ $contramuestras->sobremadurez_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                    </div>
                                                </div>

                                                <div class="row mb-5">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Daño Tijera</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="dano_tijera" id="dano_tijera" value="{{ $contramuestras->dano_tijera }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="dano_tijera_porcent" id="dano_tijera_porcent" value="{{ $contramuestras->dano_tijera_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                                    </div>
                                                </div>

                                                <div class="row mb-2">
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center">
                                                        <h5 class="fs-7">Otros Condición</h5>
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="otros_condicion" id="otros_condicion" value="{{ $contramuestras->otros_condicion }}" inputmode="numeric" placeholder="N°"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" onkeyup="ContramuestrasManzanas();">
                                                    </div>

                                                    <div class="col-3 col-md-3 col-lg-3 col-xl-3">
                                                        <input type="text" name="otros_condicion_porcent" id="otros_condicion_porcent" value="{{ $contramuestras->otros_condicion_porcent }}" placeholder="%"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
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
                                            <input type="text" name="sum_calidad" id="sum_calidad" value="{{ $contramuestras->sum_calidad }}"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                        </div>

                                        <div class="col-12 col-md-3 col-lg-3 col-xl-3">
                                            <h5 class="fs-7 text-center">Sum. Condición (%)</h5>
                                            <input type="text" name="sum_condicion" id="sum_condicion" value="{{ $contramuestras->sum_condicion }}"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                        </div>

                                        <div class="col-12 col-md-3 col-lg-3 col-xl-3">
                                            <h5 class="fs-7 text-center">Total Defectos (%)</h5>
                                            <input type="text" name="total_defectos" id="total_defectos" value="{{ $contramuestras->total_defectos }}"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
                                        </div>

                                        <div class="col-12 col-md-3 col-lg-3 col-xl-3">
                                            <h5 class="fs-7 text-center">Frutos Sanos (%)</h5>
                                            <input type="text" name="frutos_sanos_porcent" id="frutos_sanos_porcent" value="{{ $contramuestras->frutos_sanos_porcent }}"  class="form-control form-control-sm form-control-solid SPC text-center font-weight-bold" readonly onkeyup="ContramuestrasManzanas();">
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
                @include('Includes.Contramuestras.Manzanas.ImgSection')


                <!--Modal Imagenes-->
                @include('Includes.Contramuestras.Manzanas.ModalesImagenes')

            </div>

        </div>
    </div>
</div>


@endsection

@section('js')

<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>
<!--Script-->
<script src="{{ asset('js/Contramuestras/ContraManzanas.js') }}"></script>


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
    window.onload=ContramuestrasManzanas();
</script>

@endsection
