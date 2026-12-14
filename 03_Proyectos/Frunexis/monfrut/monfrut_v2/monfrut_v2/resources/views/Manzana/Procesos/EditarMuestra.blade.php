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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-5 flex-column justify-content-center my-0">EDITAR MUESTRA | {{ $procesos->codigo }} | N° PROCESO: {{ $procesos->proceso }} | {{ $procesos->exportadora }} | {{ $procesos->productor }} | CSG: {{ $procesos->csg }} | {{ $procesos->especie }} | {{ $procesos->variedad }} | FECHA: {{ $procesos->fecha_proceso->format('d-m-Y') }} | {{ $procesos->planta }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ url('Manzanas/Procesos/Embalaje', ['id' => $procesos->id, 'muestra' => $muestras->Embalaje->numero ]) }}" class="text-muted text-hover-primary">Informe</a>
                        </li>

                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Muestra</li>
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


                       <form action="{{ route('manzanas.procesos.muestras.update', $muestras->id) }}" class="Registro-update" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-12 col-md-7 col-lg-7 col-xl-7">
                                    <div class="d-flex">
                                        <span class="svg-icon svg-icon-3 svg-icon-success">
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

                            <!--Informacion Muestra-->
                            <section>
                                <div class="row">
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group">
                                            <label>Lote</label>
                                            <input type="text" name="lote" value="{{ $muestras->lote }}" inputmode="numeric" class="form-control form-control-solid border border-secondary SC">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group">
                                            <label>Hora</label>
                                            <input type="time" name="hora" value="{{ $muestras->hora }}" class="form-control form-control-solid border border-secondary">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group">
                                            <label>Calibre <span class="text-danger">*</span></label>
                                            <input type="text" name="calibre" value="{{ $muestras->calibre }}" inputmode="numeric" class="form-control form-control-solid border border-secondary SC text-uppercase" required="">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group">
                                            <label>N° Frutos <span class="text-danger">*</span></label>
                                            <input type="text" name="numero_frutos" id="numero_frutos" value="{{ $muestras->numero_frutos }}" inputmode="numeric" class="form-control required form-control-solid border border-secondary SPC" onkeyup="MuestraProcesosManzanas();">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group">
                                            <label>Temperatura</label>
                                            <input type="text" name="temperatura" id="temperatura" value="{{ $muestras->temperatura }}" inputmode="numeric" class="form-control required form-control-solid border border-secondary">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group">
                                            <label>Nota Apert.</label>
                                            <select class="form-select form-select-solid border border-secondary" name="nota_apertura" aria-label="Select example">
                                                <option value="BUENO">BUENO</option>
                                                <option value="REGULAR">REGULAR</option>
                                                <option value="MALO">MALO</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group">
                                            <label>Nota Embal.</label>
                                            <select class="form-select form-select-solid border border-secondary" name="nota_embalaje" aria-label="Select example">
                                                <option value="BUENO" @if ($muestras->nota_embalaje  == "BUENO") { Selected } @endif>BUENO</option>
                                                <option value="REGULAR" @if ($muestras->nota_embalaje  == "REGULAR") { Selected } @endif>REGULAR</option>
                                                <option value="MALO" @if ($muestras->nota_embalaje  == "MALO") { Selected } @endif>MALO</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group">
                                            <label>Embalaje</label>
                                            <input type="text" name="embalaje" id="embalaje" value="{{ $muestras->embalaje }}" class="form-control  form-control-solid border border-secondary SPC" readonly>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group">
                                            <label>Etiqueta</label>
                                            <input type="text" name="etiqueta" id="etiqueta" value="{{ $muestras->etiqueta }}" class="form-control  form-control-solid border border-secondary">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group">
                                            <label>Categoría <span class="text-danger">*</span></label>
                                            <select class="form-select form-select-solid border border-secondary required" name="categoria" aria-label="Select example" required="">
                                                <option value="CHOICE" @if ($muestras->categoria  == "CHOICE") { Selected } @endif>CHOICE</option>
                                                <option value="FANCY" @if ($muestras->categoria  == "FANCY") { Selected } @endif>FANCY</option>
                                                <option value="EXTRA FANCY" @if ($muestras->categoria  == "EXTRA FANCY") { Selected } @endif>EXTRA FANCY</option>
                                                <option value="PREMIUM" @if ($muestras->categoria  == "PREMIUM") { Selected } @endif>PREMIUM</option>
                                                <option value="CRISPPS PINK" @if ($muestras->categoria  == "CRISPPS PINK") { Selected } @endif>CRISPPS PINK</option>
                                                <option value="PINK LADY" @if ($muestras->categoria  == "PINK LADY") { Selected } @endif>PINK LADY</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group">
                                            <label>Peso (Grs)</label>
                                            <input type="text" name="peso_neto" value="{{ $muestras->peso_neto }}" id="peso_neto" inputmode="numeric" class="form-control form-control-solid SPC" onkeyup="confirmPesoCaja();">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group">
                                            <label>N° Salida</label>
                                            <input type="text" name="numero_salida" value="{{ $muestras->numero_salida }}" inputmode="numeric" class="form-control form-control-solid border border-secondary">
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <br>
                            <div class="mt-3" id="avisoPesoNeto"></div>
                            <br>


                            <div class="row">
                                <div class="col-12 col-md-7 col-lg-7 col-xl-7">
                                    <div class="d-flex">
                                        <span class="svg-icon svg-icon-3 svg-icon-success">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                        <h3 class="fs-7 ml-3">DEFECTOS DE CALIDAD</h3>
                                    </div>
                                    <div class="separator separator-dotted border-secondary my-1"></div>
                                </div>
                            </div>
                            <br>




                            <!--DEFECTOS DE CALIDAD-->
                            <section>
                                <div class="row">
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Sin PLU</strong></label>
                                           <div>
                                            <div class="row">
                                                @if ($embalajeSelect->posee_plu == 'SI')
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                        <input type="text" name="sin_plu" value="{{ $muestras->sin_plu }}" id="sin_plu" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                    </div>
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                        <input type="text" name="sin_plu_porcent" value="{{ $muestras->sin_plu_porcent }}" id="sin_plu_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                    </div>
                                                    @else
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                        <input type="text" name="sin_plu" id="sin_plu" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" readonly onkeyup="MuestraProcesosManzanas();">
                                                    </div>
                                                    <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                        <input type="text" name="sin_plu_porcent" id="sin_plu_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                    </div>
                                                @endif
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Coloración Blanca</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="coloracion_blanca" value="{{ $muestras->coloracion_blanca }}" id="coloracion_blanca" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="coloracion_blanca_porcent" value="{{ $muestras->coloracion_blanca_porcent }}" id="coloracion_blanca_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Coloración Rojiza</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="coloracion_rojiza" value="{{ $muestras->coloracion_rojiza }}" id="coloracion_rojiza" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="coloracion_rojiza_porcent" value="{{ $muestras->coloracion_rojiza_porcent }}" id="coloracion_rojiza_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Corcho</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="corcho" id="corcho" value="{{ $muestras->corcho }}" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="corcho_porcent" value="{{ $muestras->corcho_porcent }}" id="corcho_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Daño Por Granizo</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dano_granizo" value="{{ $muestras->dano_granizo }}" id="dano_granizo" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dano_granizo_porcent" value="{{ $muestras->dano_granizo_porcent }}" id="dano_granizo_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Daño Por Helada</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dano_helada" value="{{ $muestras->dano_helada }}" id="dano_helada" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dano_helada_porcent" value="{{ $muestras->dano_helada_porcent }}" id="dano_helada_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>F. Color Cubrimiento</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="falta_color" value="{{ $muestras->falta_color }}" id="falta_color" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="falta_color_porcent" value="{{ $muestras->falta_color_porcent }}" id="falta_color_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Deformes</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="deformes" value="{{ $muestras->deformes }}" id="deformes" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="deformes_porcent" value="{{ $muestras->deformes_porcent }}" id="deformes_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Golpe de Sol</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="golpe_sol" value="{{ $muestras->golpe_sol }}" id="golpe_sol" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="golpe_sol_porcent" value="{{ $muestras->golpe_sol_porcent }}" id="golpe_sol_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Infiltración</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="infiltracion" value="{{ $muestras->infiltracion }}" id="infiltracion" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="infiltracion_porcent" value="{{ $muestras->infiltracion_porcent }}" id="infiltracion_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Manchas</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="manchas" value="{{ $muestras->manchas }}" id="manchas" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="manchas_porcent" value="{{ $muestras->manchas_porcent }}" id="manchas_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Bajo Calibre</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="bajo_calibre" value="{{ $muestras->bajo_calibre }}" id="bajo_calibre" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="bajo_calibre_porcent" value="{{ $muestras->bajo_calibre_porcent }}" id="bajo_calibre_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Sobre Calibre</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="sobre_calibre" value="{{ $muestras->sobre_calibre }}" id="sobre_calibre" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="sobre_calibre_porcent" value="{{ $muestras->sobre_calibre_porcent }}" id="sobre_calibre_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Ramaleo</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="ramaleo" value="{{ $muestras->ramaleo }}" id="ramaleo" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="ramaleo_porcent" value="{{ $muestras->ramaleo_porcent }}" id="ramaleo_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Roce</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="roce" value="{{ $muestras->roce }}" id="roce" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="roce_porcent" value="{{ $muestras->roce_porcent }}" id="roce_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Russet Peduncular</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="russet_peduncular" value="{{ $muestras->russet_peduncular }}" id="russet_peduncular" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="russet_peduncular_porcent" value="{{ $muestras->russet_peduncular_porcent }}" id="russet_peduncular_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Russet Superficial</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="russet_superficial" value="{{ $muestras->russet_superficial }}" id="russet_superficial" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="russet_superficial_porcent" value="{{ $muestras->russet_superficial_porcent }}" id="russet_superficial_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Venturia</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="venturia" value="{{ $muestras->venturia }}" id="venturia" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="venturia_porcent" value="{{ $muestras->venturia_porcent }}" id="venturia_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Cruce Categoría</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cruce_categoria" value="{{ $muestras->cruce_categoria }}" id="cruce_categoria" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cruce_categoria_porcent" value="{{ $muestras->cruce_categoria_porcent }}" id="cruce_categoria_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Otros Calidad</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="otros_calidad" value="{{ $muestras->otros_calidad }}" id="otros_calidad" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="otros_calidad_porcent" value="{{ $muestras->otros_calidad_porcent }}" id="otros_calidad_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group  text-center">
                                            <label><strong>Nota Calidad</strong></label>
                                            <input type="text" name="nota_calidad" value="{{ $muestras->nota_calidad }}" id="nota_calidad" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" readonly onkeyup="MuestraProcesosManzanas();">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group  text-center">
                                            <label><strong>Sum. Calidad (N°)</strong></label>
                                            <input type="text" name="sum_calidad" value="{{ $muestras->sum_calidad }}" id="sum_calidad" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" readonly onkeyup="MuestraProcesosManzanas();">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group  text-center">
                                            <label><strong>Sum. Calidad (%)</strong></label>
                                            <input type="text" name="sum_calidad_porcent" value="{{ $muestras->sum_calidad_porcent }}" id="sum_calidad_porcent" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" readonly onkeyup="MuestraProcesosManzanas();">
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <br>
                            <br>


                            <div class="row">
                                <div class="col-12 col-md-7 col-lg-7 col-xl-7">
                                    <div class="d-flex">
                                        <span class="svg-icon svg-icon-3 svg-icon-success">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                        <h3 class="fs-7 ml-3">DEFECTOS DE CONDICION</h3>
                                    </div>
                                    <div class="separator separator-dotted border-secondary my-1"></div>
                                </div>
                            </div>
                            <br>

                            <!--DEFECTOS DE CONDICION-->
                            <section>
                                <div class="row mt-4">
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Bitter Pit</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="bitter_pit" value="{{ $muestras->bitter_pit }}" id="bitter_pit" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="bitter_pit_porcent" value="{{ $muestras->bitter_pit_porcent }}" id="bitter_pit_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Chanchito Blanco</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="chanchito_blanco" value="{{ $muestras->chanchito_blanco }}" id="chanchito_blanco" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="chanchito_blanco_porcent" value="{{ $muestras->chanchito_blanco_porcent }}" id="chanchito_blanco_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Corazon Acuoso</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="corazon_acuoso" value="{{ $muestras->corazon_acuoso }}" id="corazon_acuoso" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="corazon_acuoso_porcent" value="{{ $muestras->corazon_acuoso_porcent }}" id="corazon_acuoso_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Corazon Mohoso</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="corazon_mohoso" value="{{ $muestras->corazon_mohoso }}" id="corazon_mohoso" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="corazon_mohoso_porcent" value="{{ $muestras->corazon_mohoso_porcent }}" id="corazon_mohoso_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Daño Polillas</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dano_polilla" value="{{ $muestras->dano_polilla }}" id="dano_polilla" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dano_polilla_porcent" value="{{ $muestras->dano_polilla_porcent }}" id="dano_polilla_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Desgarro Pedundular</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="desgarro_peduncular" value="{{ $muestras->desgarro_peduncular }}" id="desgarro_peduncular" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="desgarro_peduncular_porcent" value="{{ $muestras->desgarro_peduncular_porcent }}" id="desgarro_peduncular_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Deshidratación Fruto</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="deshidratacion_fruto" value="{{ $muestras->deshidratacion_fruto }}" id="deshidratacion_fruto" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="deshidratacion_fruto_porcent" value="{{ $muestras->deshidratacion_fruto_porcent }}" id="deshidratacion_fruto_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Escaldado Superficial</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="escaldado_superficial" value="{{ $muestras->escaldado_superficial }}" id="escaldado_superficial" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="escaldado_superficial_porcent" value="{{ $muestras->escaldado_superficial_porcent }}" id="escaldado_superficial_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Escama San Jose</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="escama_san_jose" value="{{ $muestras->escama_san_jose }}" id="escama_san_jose" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="escama_san_jose_porcent" value="{{ $muestras->escama_san_jose_porcent }}" id="escama_san_jose_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Grietas Checking</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="grietas_checking" value="{{ $muestras->grietas_checking }}" id="grietas_checking" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="grietas_checking_porcent" value="{{ $muestras->grietas_checking_porcent }}" id="grietas_checking_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Grietas Cracking</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="grietas_cracking" value="{{ $muestras->grietas_cracking }}" id="grietas_cracking" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="grietas_cracking_porcent" value="{{ $muestras->grietas_cracking_porcent }}" id="grietas_cracking_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Grietas Flecking</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="grietas_flecking" value="{{ $muestras->grietas_flecking }}" id="grietas_flecking" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="grietas_flecking_porcent" value="{{ $muestras->grietas_flecking_porcent }}" id="grietas_flecking_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Herida Peduncular</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="herida_peduncular" value="{{ $muestras->herida_peduncular }}" id="herida_peduncular" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="herida_peduncular_porcent" value="{{ $muestras->herida_peduncular_porcent }}" id="herida_peduncular_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Herida Abierta</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="herida_abierta" value="{{ $muestras->herida_abierta }}" id="herida_abierta" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="herida_abierta_porcent" value="{{ $muestras->herida_abierta_porcent }}" id="herida_abierta_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Herida Cicatrizada</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="herida_cicatrizada" value="{{ $muestras->herida_cicatrizada }}" id="herida_cicatrizada" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="herida_cicatrizada_porcent" value="{{ $muestras->herida_cicatrizada_porcent }}" id="herida_cicatrizada_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Machucon</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="machucon" value="{{ $muestras->machucon }}" id="machucon" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="machucon_porcent" value="{{ $muestras->machucon_porcent }}" id="machucon_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Lenticelosis</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="lenticelosis" value="{{ $muestras->lenticelosis }}" id="lenticelosis" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="lenticelosis_porcent" value="{{ $muestras->lenticelosis_porcent }}" id="lenticelosis_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Pardeamiento Interno</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="pardeamiento_interno" value="{{ $muestras->pardeamiento_interno }}" id="pardeamiento_interno" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="pardeamiento_interno_porcent" value="{{ $muestras->pardeamiento_interno_porcent }}" id="pardeamiento_interno_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Partidura Peduncular</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="partidura_peduncular" value="{{ $muestras->partidura_peduncular }}" id="partidura_peduncular" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="partidura_peduncular_porcent" value="{{ $muestras->partidura_peduncular_porcent }}" id="partidura_peduncular_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Pudriciones</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="pudriciones" value="{{ $muestras->pudriciones }}" id="pudriciones" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="pudriciones_porcent" value="{{ $muestras->pudriciones_porcent }}" id="pudriciones_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Pulgon Lanigero</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="pulgon_lanigero" value="{{ $muestras->pulgon_lanigero }}" id="pulgon_lanigero" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="pulgon_lanigero_porcent" value="{{ $muestras->pulgon_lanigero_porcent }}" id="pulgon_lanigero_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Quemadura Sol</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="quemadura_sol" value="{{ $muestras->quemadura_sol }}" id="quemadura_sol" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="quemadura_sol_porcent" value="{{ $muestras->quemadura_sol_porcent }}" id="quemadura_sol_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Residuos Químicos</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="residuos_quimicos" value="{{ $muestras->residuos_quimicos }}" id="residuos_quimicos" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="residuos_quimicos_porcent" value="{{ $muestras->residuos_quimicos_porcent }}" id="residuos_quimicos_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Sobremadurez</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="sobremadurez" value="{{ $muestras->sobremadurez }}" id="sobremadurez" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="sobremadurez_porcent" value="{{ $muestras->sobremadurez_porcent }}" id="sobremadurez_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Daño Tijera</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dano_tijera" value="{{ $muestras->dano_tijera }}" id="dano_tijera" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dano_tijera_porcent" value="{{ $muestras->dano_tijera_porcent }}" id="dano_tijera_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Partidura Calicinal</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="partidura_calicinal" value="{{ $muestras->partidura_calicinal }}" id="partidura_calicinal" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="partidura_calicinal_porcent" value="{{ $muestras->partidura_calicinal_porcent }}" id="partidura_calicinal_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-input text-center">
                                            <label><strong>Otros Condición</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="otros_condicion" value="{{ $muestras->otros_condicion }}" id="otros_condicion" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold SPC" placeholder="N°" onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="otros_condicion_porcent" value="{{ $muestras->otros_condicion_porcent }}" id="otros_condicion_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold"  placeholder="%" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group text-input text-center">
                                            <label><strong>Nota Condición</strong></label>
                                            <input type="text" name="nota_condicion" value="{{ $muestras->nota_condicion }}" id="nota_condicion" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" readonly onkeyup="MuestraProcesosManzanas();">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group text-input text-center">
                                            <label><strong>Sum. Condición (N°)</strong></label>
                                            <input type="text" name="sum_condicion" value="{{ $muestras->sum_condicion }}" id="sum_condicion" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraProcesosManzanas();">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group text-input text-center">
                                            <label><strong>Sum. Condición (%)</strong></label>
                                            <input type="text" name="sum_condicion_porcent" value="{{ $muestras->sum_condicion_porcent }}" id="sum_condicion_porcent" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraProcesosManzanas();">
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <br>
                            <br>


                            <div class="row">
                                <div class="col-12 col-md-7 col-lg-7 col-xl-7">
                                    <div class="d-flex">
                                        <span class="svg-icon svg-icon-3 svg-icon-success">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                        <h3 class="fs-7 ml-3">OTROS DATOS</h3>
                                    </div>
                                    <div class="separator separator-dotted border-secondary my-1"></div>
                                </div>
                            </div>
                            <br>

                            <!--Otros Datos-->
                            <section>
                                <div class="row">
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group text-center">
                                            <label><strong>Nota Muestra</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <label><strong>Calidad</strong></label>
                                                    <input type="text" id="nota_calidad_2" inputmode="numeric" class="form-control bg-white text-center font-weight-bold" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <label><strong>Condición</strong></label>
                                                    <input type="text" id="nota_condicion_2" inputmode="numeric" class="form-control bg-white text-center font-weight-bold" readonly onkeyup="MuestraProcesosManzanas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group text-center mt-7">
                                            <label><strong>Brix</strong></label>
                                            <input type="text" name="brix" value="{{ $muestras->brix }}" id="brix" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold SC indicesMadurez">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group text-center mt-7">
                                            <label><strong>PSI</strong></label>
                                            <input type="text" name="psi_1" value="{{ $muestras->psi_min }}" id="psi_1" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold SC indicesMadurez">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group text-center mt-7">
                                            <label><strong>PSI</strong></label>
                                            <input type="text" name="psi_2" value="{{ $muestras->psi_max }}" id="psi_2" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold SC indicesMadurez">
                                        </div>
                                    </div>
                                </div>
                                <br>

                                <div class="row">
                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-1">
                                        <div class="form-group text-left">
                                            <label><strong>Observaciones</strong></label>
                                            <input type="text" name="observaciones" id="observaciones" value="{{ $muestras->observaciones }}"  class="form-control form-control-solid border border-secondary">
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <br>

                            <br>
                            <div class="separator separator-dotted border-secondary my-5"></div>
                            <div class="row">
                                <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                    <button type="submit" class="btn outline-2 mt-2" onclick="return confirmBrix(event);">
                                        Actualizar <i class="fa-solid fa-floppy-disk ml-1"></i>
                                    </button>
                                </div>
                            </div>
                            <br>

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
<!--Proceso JS-->
<script src="{{ asset('js/Manzana/ProcesoManzana.js') }}"></script>


<script>
    function confirmPesoCaja(e) {

        let pesoNeto = parseInt(document.getElementById("peso_neto").value);
        let contador = 0;
        while(pesoNeto >= 1){
            contador = contador+1;
            pesoNeto = pesoNeto/10;
        }


        if(contador < 4 || contador < 0){
            document.getElementById("avisoPesoNeto").innerHTML="<h5 class='fs-8 text-danger'>Atención! tu peso neto no es correcto, favor revisa tu información</h5>";
            document.getElementById("peso_neto").style.borderColor = "red";
        } else if(contador >= 4) {
            document.getElementById("avisoPesoNeto").innerHTML="";
            document.getElementById("peso_neto").style.borderColor = "green";
        } else if(contador == 0) {
            document.getElementById("avisoPesoNeto").innerHTML="";
            document.getElementById("peso_neto").style.borderColor = "green";
        }

    }
</script>


<script>
    function confirmIndicesMadurez(e){
        $('.indicesMadurez').each(function() {

            var valorIndicesMadurez = $(this).val();

            if(valorIndicesMadurez != ""){

                if (valorIndicesMadurez < 30 && $.isNumeric(valorIndicesMadurez)) {

                $(this).css('border-color', 'green');
                return true;

                } else {

                    Swal.fire({
                        icon: 'error',
                        html: '<b>Atención!</b> tus presiones o brix ingresados estan con errores, favor revisa tu información',
                    })

                    $(this).css('border-color', 'red');
                    e.preventDefault();

                }

            } else {

                if (valorIndicesMadurez < 30) {
                return true;

                } else {

                    Swal.fire({
                        icon: 'error',
                        html: '<b>Atención!</b> tus presiones o brix ingresados estan con errores, favor revisa tu información',
                    })

                    $(this).css('border-color', 'red');
                    e.preventDefault();
                }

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
    window.onload=MuestraProcesosManzanas();
</script>




@endsection

