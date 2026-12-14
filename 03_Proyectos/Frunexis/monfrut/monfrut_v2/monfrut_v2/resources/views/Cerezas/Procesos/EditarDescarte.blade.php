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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-5 flex-column justify-content-center my-0">EDITAR MUESTRA DESCARTE | {{ $procesos->codigo }} | N° PROCESO: {{ $procesos->proceso }} | {{ $procesos->Productor->nombre }}  | {{ $procesos->Variedad->nombre }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('cerezas.procesos.descarte', $procesos->id) }}" class="text-muted text-hover-primary">Descarte</a>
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


                       <form action="{{ route('cerezas.procesos.descarte.update', $muestras->id) }}" class="Registro-update" method="POST">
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
                                            <label>N° Frutos <span class="text-danger">*</span></label>
                                            <input type="text" name="numero_frutos" id="numero_frutos" value="{{ $muestras->numero_frutos }}" inputmode="numeric" class="form-control required form-control-solid border border-secondary SPC" onkeyup="MuestraDescarteCerezas();">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group">
                                            <label>N° Lote</label>
                                            <input type="text" name="lote" value="{{ $muestras->lote }}" class="form-control form-control-solid border border-secondary SC">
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
                                            <label>Tipo Descarte <span class="text-danger">*</span></label>
                                            <select class="form-select form-select-solid border border-secondary required" name="tipo_descarte" aria-label="Select example">
                                                <option value="COMERCIAL" @if ($muestras->tipo_descarte  == "COMERCIAL") { Selected } @endif>COMERCIAL</option>
                                                <option value="DESECHO" @if ($muestras->tipo_descarte  == "DESECHO") { Selected } @endif>DESECHO</option>
                                                <option value="PRECALIBRE" @if ($muestras->tipo_descarte  == "PRECALIBRE") { Selected } @endif>PRECALIBRE</option>
                                            </select>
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
                                        <h3 class="fs-7 ml-3">DEFECTOS DE CALIDAD</h3>
                                    </div>
                                    <div class="separator separator-dotted border-secondary my-1"></div>
                                </div>
                            </div>
                            <br>

                            <!--Defectos de Calidad-->
                            <section>
                                <div class="row mt-4">
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>Manchas</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="manchas" value="{{ $muestras->manchas }}" id="manchas" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="manchas_porcent" value="{{ $muestras->manchas_porcent }}" id="manchas_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>Frutos Dobles</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dobles" value="{{ $muestras->dobles }}" id="dobles" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dobles_porcent" value="{{ $muestras->dobles_porcent }}" id="dobles_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>Heridas Cicatrizadas</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cicatrizadas" value="{{ $muestras->cicatrizadas }}" id="cicatrizadas" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cicatrizadas_porcent" value="{{ $muestras->cicatrizadas_porcent }}" id="cicatrizadas_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>Russet</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="russet" value="{{ $muestras->russet }}" id="russet" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="russet_porcent" value="{{ $muestras->russet_porcent }}" id="russet_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>Ausencia Pedicelo</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="ausencia_pedicelo" value="{{ $muestras->ausencia_pedicelo }}" id="ausencia_pedicelo" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="ausencia_pedicelo_porcent" value="{{ $muestras->ausencia_pedicelo_porcent }}" id="ausencia_pedicelo_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>Golpe de Sol</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="golpe_sol" value="{{ $muestras->golpe_sol }}" id="golpe_sol" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="golpe_sol_porcent" value="{{ $muestras->golpe_sol_porcent }}" id="golpe_sol_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>Deformes</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="deformes" value="{{ $muestras->deformes }}" id="deformes" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="deformes_porcent" value="{{ $muestras->deformes_porcent }}" id="deformes_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>Sutura Completa</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="sutura_completa" value="{{ $muestras->sutura_completa }}" id="sutura_completa" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="sutura_completa_porcent" value="{{ $muestras->sutura_completa_porcent }}" id="sutura_completa_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>Falta de Color</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="falta_color" value="{{ $muestras->falta_color }}" id="falta_color" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="falta_color_porcent" value="{{ $muestras->falta_color_porcent }}" id="falta_color_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>Bajo Calibre</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="precalibre" value="{{ $muestras->precalibre }}" id="precalibre" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="precalibre_porcent" value="{{ $muestras->precalibre_porcent }}" id="precalibre_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>Sobre Calibre</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="sobre_calibre" value="{{ $muestras->sobre_calibre }}" id="sobre_calibre" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="sobre_calibre_porcent" value="{{ $muestras->sobre_calibre_porcent }}" id="sobre_calibre_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>Resto Floral</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="resto_floral" value="{{ $muestras->resto_floral }}" id="resto_floral" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="resto_floral_porcent" value="{{ $muestras->resto_floral_porcent }}" id="resto_floral_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                        <div class="form-group  text-center">
                                            <label><strong>Otros Calidad</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="otros_calidad" value="{{ $muestras->otros_calidad }}" id="otros_calidad" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="otros_calidad_porcent" value="{{ $muestras->otros_calidad_porcent }}" id="otros_calidad_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group  text-center">
                                            <label><strong>Sum. Calidad (N°)</strong></label>
                                            <input type="text" name="sum_calidad" value="{{ $muestras->sum_calidad }}" id="sum_calidad" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" readonly onkeyup="MuestraDescarteCerezas();">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group  text-center">
                                            <label><strong>Sum. Calidad (%)</strong></label>
                                            <input type="text" name="sum_calidad_porcent" value="{{ $muestras->sum_calidad_porcent }}" id="sum_calidad_porcent" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" readonly onkeyup="MuestraDescarteCerezas();">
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

                            <!--Defectos de Condición-->
                            <section>
                                <div class="row mt-4">
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Desh. Pedicelo</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="deshidratacion_pedicelo" value="{{ $muestras->deshidratacion_pedicelo }}" id="deshidratacion_pedicelo" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="deshidratacion_pedicelo_porcent" value="{{ $muestras->deshidratacion_pedicelo_porcent }}" id="deshidratacion_pedicelo_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Desh. Pedicelo Severa</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="deshidratacion_pedicelo_severa" value="{{ $muestras->deshidratacion_pedicelo_severa }}" id="deshidratacion_pedicelo_severa" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="deshidratacion_pedicelo_severa_porcent" value="{{ $muestras->deshidratacion_pedicelo_severa_porcent }}" id="deshidratacion_pedicelo_severa_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Frutos Blandos</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="blandos" value="{{ $muestras->blandos }}" id="blandos" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="blandos_porcent" value="{{ $muestras->blandos_porcent }}" id="blandos_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Machucones</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="machucones" value="{{ $muestras->machucones }}" id="machucones" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="machucones_porcent" value="{{ $muestras->machucones_porcent }}" id="machucones_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Part. Logitudinal</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="partiduras_longitudinal" value="{{ $muestras->partiduras_longitudinal }}" id="partiduras_longitudinal" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="partiduras_longitudinal_porcent" value="{{ $muestras->partiduras_longitudinal_porcent }}" id="partiduras_longitudinal_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Part. Media Luna</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="partidura_media_luna" value="{{ $muestras->partidura_media_luna }}" id="partidura_media_luna" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="partidura_media_luna_porcent" value="{{ $muestras->partidura_media_luna_porcent }}" id="partidura_media_luna_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Part. Apical</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="partidura_apical" value="{{ $muestras->partidura_apical }}" id="partidura_apical" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="partidura_apical_porcent" value="{{ $muestras->partidura_apical_porcent }}" id="partidura_apical_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Pitting</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="pitting" value="{{ $muestras->pitting }}" id="pitting" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="pitting_porcent" value="{{ $muestras->pitting_porcent }}" id="pitting_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Deshi. Frutos</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="deshidratacion" value="{{ $muestras->deshidratacion }}" id="deshidratacion" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="deshidratacion_porcent" value="{{ $muestras->deshidratacion_porcent }}" id="deshidratacion_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescarteCerezas();">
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
                                                    <input type="text" name="pudriciones" value="{{ $muestras->pudriciones }}" id="pudriciones" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="pudriciones_porcent" value="{{ $muestras->pudriciones_porcent }}" id="pudriciones_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Heridas Abiertas</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="heridas" value="{{ $muestras->heridas }}" id="heridas" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="heridas_porcent" value="{{ $muestras->heridas_porcent }}" id="heridas_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Daño por Pájaros</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dano_pajaros" value="{{ $muestras->dano_pajaros }}" id="dano_pajaros" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dano_pajaros_porcent" value="{{ $muestras->dano_pajaros_porcent }}" id="dano_pajaros_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Daño Insectos</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dano_insectos" value="{{ $muestras->dano_insectos }}" id="dano_insectos" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dano_insectos_porcent" value="{{ $muestras->dano_insectos_porcent }}" id="dano_insectos_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Residuos</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="residuos" value="{{ $muestras->residuos }}" id="residuos" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="residuos_porcent" value="{{ $muestras->residuos_porcent }}" id="residuos_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Presencia Insectos</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="presencia_insectos" value="{{ $muestras->presencia_insectos }}" id="presencia_insectos" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="presencia_insectos_porcent" value="{{ $muestras->presencia_insectos_porcent }}" id="presencia_insectos_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Otros Condición</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="otros_condicion" value="{{ $muestras->otros_condicion }}" id="otros_condicion" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="otros_condicion_porcent" value="{{ $muestras->otros_condicion_porcent }}" id="otros_condicion_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group text-input text-center">
                                            <label><strong>Sum. Condición (N°)</strong></label>
                                            <input type="text" name="sum_condicion" value="{{ $muestras->sum_condicion }}" id="sum_condicion" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraDescarteCerezas();">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group text-input text-center">
                                            <label><strong>Sum. Condición (%)</strong></label>
                                            <input type="text" name="sum_condicion_porcent" value="{{ $muestras->sum_condicion_porcent }}" id="sum_condicion_porcent" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraDescarteCerezas();">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-input text-center">
                                            <label><strong>Frutos Exportables</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="exportable" id="exportable" value="{{ $muestras->exportable }}" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold SPC required" placeholder="N°" onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="exportable_porcent" id="exportable_porcent" value="{{ $muestras->exportable_porcent }}" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold required"  placeholder="%" readonly onkeyup="MuestraDescarteCerezas();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group text-input text-center">
                                            <label><strong>Total Muestra (%)</strong></label>
                                            <input type="text" name="total_muestra" id="total_muestra" value="{{ $muestras->total_muestra }}" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraDescarteCerezas();">
                                        </div>
                                    </div>
                                </div>
                                <br>

                                <div class="row">
                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-1">
                                        <div class="form-group text-left">
                                            <label><strong>Observaciones</strong></label>
                                            <input type="text" name="observaciones" value="{{ $muestras->observaciones }}" id="observaciones"  class="form-control form-control-solid border border-secondary text-uppercase">
                                        </div>
                                    </div>
                                </div>
                            </section>


                            <div class="separator separator-dotted border-secondary my-5"></div>
                            <div class="row">
                                <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end" onclick="return ValidarMuestra(event);">
                                    <button type="submit" class="btn outline-2 mt-2">
                                        Actualizar <i class="fa-solid fa-floppy-disk ml-1"></i>
                                    </button>
                                </div>
                            </div>
                            <br>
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
<!--Descarte JS-->
<script src="{{ asset('js/Cerezas/ProcesosCerezasDescarte.js') }}"></script>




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



<script>
    function ValidarMuestra(e){

    //Cajas exportados
    var total_muestra       = Number(document.getElementById("total_muestra").value);

    if (total_muestra > 100.09 || total_muestra < 100) {
            // Si no coinciden mostramos un mensaje
            Swal.fire({
                icon: 'error',
                html: 'La suma de tus defectos y exportable no corresponde a un 100%, debes revisar tu información.',
            })

            e.preventDefault();
        } else {

            return true;
        }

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
    window.onload=MuestraDescarteCerezas();
</script>




@endsection

