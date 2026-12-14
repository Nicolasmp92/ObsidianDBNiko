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
                            <a href="{{ route('peras.procesos.descarte', $procesos->id) }}" class="text-muted text-hover-primary">Descarte</a>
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


                       <form action="{{ route('peras.procesos.descarte.update', $muestras->id) }}" class="Registro-update" method="POST">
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
                                            <input type="text" name="numero_frutos" id="numero_frutos" value="{{ $muestras->numero_frutos }}" inputmode="numeric" class="form-control required form-control-solid border border-secondary SPC" onkeyup="MuestraDescartePeras();">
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
                                                <option value="COMERCIAL EMBALADORA" @if ($muestras->tipo_descarte  == "COMERCIAL EMBALADORA") { Selected } @endif>COMERCIAL EMBALADORA</option>
                                                <option value="COMERCIAL SELECTOR" @if ($muestras->tipo_descarte  == "COMERCIAL SELECTOR") { Selected } @endif>COMERCIAL SELECTOR</option>
                                                <option value="PRECALIBRE" @if ($muestras->tipo_descarte  == "PRECALIBRE") { Selected } @endif>PRECALIBRE</option>
                                                <option value="SOBRE CALIBRE" @if ($muestras->tipo_descarte  == "SOBRE CALIBRE") { Selected } @endif>SOBRE CALIBRE</option>
                                                <option value="COMERCIAL TRYPACK" @if ($muestras->tipo_descarte  == "COMERCIAL TRYPACK") { Selected } @endif>COMERCIAL TRYPACK</option>
                                                <option value="COMERCIAL MESA" @if ($muestras->tipo_descarte  == "COMERCIAL MESA") { Selected } @endif>COMERCIAL MESA</option>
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
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Bajo Calibre</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="bajo_calibre" value="{{ $muestras->bajo_calibre }}" id="bajo_calibre" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="bajo_calibre_porcent" value="{{ $muestras->bajo_calibre_porcent }}" id="bajo_calibre_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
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
                                                    <input type="text" name="sobre_calibre" value="{{ $muestras->sobre_calibre }}" id="sobre_calibre" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="sobre_calibre_porcent" value="{{ $muestras->sobre_calibre_porcent }}" id="sobre_calibre_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Fondo Amarillo</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="fondo_amarillo" value="{{ $muestras->fondo_amarillo }}" id="fondo_amarillo" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="fondo_amarillo_porcent" value="{{ $muestras->fondo_amarillo_porcent }}" id="fondo_amarillo_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Falta Cubrimiento</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="falta_cubrimiento" value="{{ $muestras->falta_cubrimiento }}" id="falta_cubrimiento" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="falta_cubrimiento_porcent" value="{{ $muestras->falta_cubrimiento_porcent }}" id="falta_cubrimiento_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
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
                                                    <input type="text" name="manchas" value="{{ $muestras->manchas }}" id="manchas" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="manchas_porcent" value="{{ $muestras->manchas_porcent }}" id="manchas_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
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
                                                    <input type="text" name="roce" value="{{ $muestras->roce }}" id="roce" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="roce_porcent" value="{{ $muestras->roce_porcent }}" id="roce_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Russet</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="russet" value="{{ $muestras->russet }}" id="russet" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="russet_porcent" value="{{ $muestras->russet_porcent }}" id="russet_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Coloración Severa</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="coloracion_severa" value="{{ $muestras->coloracion_severa }}" id="coloracion_severa" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="coloracion_severa_porcent" value="{{ $muestras->coloracion_severa_porcent }}" id="coloracion_severa_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Descalibre</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="descalibre" value="{{ $muestras->descalibre }}" id="descalibre" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="descalibre_porcent" value="{{ $muestras->descalibre_porcent }}" id="descalibre_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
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
                                                    <input type="text" name="golpe_sol" value="{{ $muestras->golpe_sol }}" id="golpe_sol" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="golpe_sol_porcent" value="{{ $muestras->golpe_sol_porcent }}" id="golpe_sol_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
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
                                                    <input type="text" name="ramaleo" value="{{ $muestras->ramaleo }}" id="ramaleo" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="ramaleo_porcent" value="{{ $muestras->ramaleo_porcent }}" id="ramaleo_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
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
                                                    <input type="text" name="deformes" value="{{ $muestras->deformes }}" id="deformes" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="deformes_porcent" value="{{ $muestras->deformes_porcent }}" id="deformes_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Heridas Cicatrizadas</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="herida_cicatrizada" value="{{ $muestras->herida_cicatrizada }}" id="herida_cicatrizada" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="herida_cicatrizada_porcent" value="{{ $muestras->herida_cicatrizada_porcent }}" id="herida_cicatrizada_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Litiasis</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="litiasis" value="{{ $muestras->litiasis }}" id="litiasis" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="litiasis_porcent" value="{{ $muestras->litiasis_porcent }}" id="litiasis_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Cuello Curvo Severo</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cuello_curvo_severo" value="{{ $muestras->cuello_curvo_severo }}" id="cuello_curvo_severo" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cuello_curvo_severo_porcent" value="{{ $muestras->cuello_curvo_severo_porcent }}" id="cuello_curvo_severo_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Daño Heladas</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dano_heladas" value="{{ $muestras->dano_heladas }}" id="dano_heladas" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dano_heladas_porcent" value="{{ $muestras->dano_heladas_porcent }}" id="dano_heladas_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Daño Granizo</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dano_granizo" value="{{ $muestras->dano_granizo }}" id="dano_granizo" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dano_granizo_porcent" value="{{ $muestras->dano_granizo_porcent }}" id="dano_granizo_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Pedúnculo Cortado</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="pedunculo_cortado" value="{{ $muestras->pedunculo_cortado }}" id="pedunculo_cortado" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="pedunculo_cortado_porcent" value="{{ $muestras->pedunculo_cortado_porcent }}" id="pedunculo_cortado_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Sin Pedúnculo</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="sin_pedunculo" value="{{ $muestras->sin_pedunculo }}" id="sin_pedunculo" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="sin_pedunculo_porcent" value="{{ $muestras->sin_pedunculo_porcent }}" id="sin_pedunculo_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Presencia Insectos</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="presencia_insecto" value="{{ $muestras->presencia_insecto }}" id="presencia_insecto" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="presencia_insecto_porcent" value="{{ $muestras->presencia_insecto_porcent }}" id="presencia_insecto_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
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
                                                    <input type="text" name="venturia" value="{{ $muestras->venturia }}" id="venturia" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="venturia_porcent" value="{{ $muestras->venturia_porcent }}" id="venturia_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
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
                                                    <input type="text" name="otros_calidad" value="{{ $muestras->otros_calidad }}" id="otros_calidad" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="otros_calidad_porcent" value="{{ $muestras->otros_calidad_porcent }}" id="otros_calidad_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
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
                                            <input type="text" name="sum_calidad" value="{{ $muestras->sum_calidad }}" id="sum_calidad" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" readonly onkeyup="MuestraDescartePeras();">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group  text-center">
                                            <label><strong>Sum. Calidad (%)</strong></label>
                                            <input type="text" name="sum_calidad_porcent" value="{{ $muestras->sum_calidad_porcent }}" id="sum_calidad_porcent" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" readonly onkeyup="MuestraDescartePeras();">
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
                                            <label><strong>Chanchito Blanco</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="chanchito_blanco" value="{{ $muestras->chanchito_blanco }}" id="chanchito_blanco" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="chanchito_blanco_porcent" value="{{ $muestras->chanchito_blanco_porcent }}" id="chanchito_blanco_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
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
                                                    <input type="text" name="dano_polilla" value="{{ $muestras->dano_polilla }}" id="dano_polilla" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dano_polilla_porcent" value="{{ $muestras->dano_polilla_porcent }}" id="dano_polilla_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Desgarro Peduncular</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="desgarro_peduncular" value="{{ $muestras->desgarro_peduncular }}" id="desgarro_peduncular" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="desgarro_peduncular_porcent" value="{{ $muestras->desgarro_peduncular_porcent }}" id="desgarro_peduncular_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Deshidratación</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="deshidratacion" value="{{ $muestras->deshidratacion }}" id="deshidratacion" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="deshidratacion_porcent" value="{{ $muestras->deshidratacion_porcent }}" id="deshidratacion_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Escamas</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="escamas" value="{{ $muestras->escamas }}" id="escamas" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="escamas_porcent" value="{{ $muestras->escamas_porcent }}" id="escamas_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Grieta Crecimiento</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="grieta_crecimiento" value="{{ $muestras->grieta_crecimiento }}" id="grieta_crecimiento" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="grieta_crecimiento_porcent" value="{{ $muestras->grieta_crecimiento_porcent }}" id="grieta_crecimiento_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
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
                                                    <input type="text" name="herida_peduncular" value="{{ $muestras->herida_peduncular }}" id="herida_peduncular" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="herida_peduncular_porcent" value="{{ $muestras->herida_peduncular_porcent }}" id="herida_peduncular_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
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
                                                    <input type="text" name="heridas" value="{{ $muestras->heridas }}" id="heridas" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="heridas_porcent" value="{{ $muestras->heridas_porcent }}" id="heridas_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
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
                                                    <input type="text" name="machucones" value="{{ $muestras->machucones }}" id="machucones" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="machucones_porcent" value="{{ $muestras->machucones_porcent }}" id="machucones_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Partiduras</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="partiduras" value="{{ $muestras->partiduras }}" id="partiduras" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="partiduras_porcent" value="{{ $muestras->partiduras_porcent }}" id="partiduras_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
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
                                                    <input type="text" name="pudriciones" value="{{ $muestras->pudriciones }}" id="pudriciones" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="pudriciones_porcent" value="{{ $muestras->pudriciones_porcent }}" id="pudriciones_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Quemado de Sol</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="quemado_sol" value="{{ $muestras->quemado_sol }}" id="quemado_sol" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="quemado_sol_porcent" value="{{ $muestras->quemado_sol_porcent }}" id="quemado_sol_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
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
                                                    <input type="text" name="residuos_quimicos" value="{{ $muestras->residuos_quimicos }}" id="residuos_quimicos" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="residuos_quimicos_porcent" value="{{ $muestras->residuos_quimicos_porcent }}" id="residuos_quimicos_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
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
                                                    <input type="text" name="sobremadurez" value="{{ $muestras->sobremadurez }}" id="sobremadurez" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="sobremadurez_porcent" value="{{ $muestras->sobremadurez_porcent }}" id="sobremadurez_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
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
                                                    <input type="text" name="frutos_blandos" value="{{ $muestras->frutos_blandos }}" id="frutos_blandos" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="frutos_blandos_porcent" value="{{ $muestras->frutos_blandos_porcent }}" id="frutos_blandos_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Sobremadurez Interna</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="sobremadurez_interno" value="{{ $muestras->sobremadurez_interno }}" id="sobremadurez_interno" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="sobremadurez_interno_porcent" value="{{ $muestras->sobremadurez_interno_porcent }}" id="sobremadurez_interno_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Daño Mecánico</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dano_mecanico" value="{{ $muestras->dano_mecanico }}" id="dano_mecanico" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dano_mecanico_porcent" value="{{ $muestras->dano_mecanico_porcent }}" id="dano_mecanico_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-center">
                                            <label><strong>Daño Químico</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dano_quimico" value="{{ $muestras->dano_quimico }}" id="dano_quimico" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="dano_quimico_porcent" value="{{ $muestras->dano_quimico_porcent }}" id="dano_quimico_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraDescartePeras();">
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
                                                    <input type="text" name="otros_condicion" value="{{ $muestras->otros_condicion }}" id="otros_condicion" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold SPC" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="otros_condicion_porcent" value="{{ $muestras->otros_condicion_porcent }}" id="otros_condicion_porcent" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold"  placeholder="%" readonly onkeyup="MuestraDescartePeras();">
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
                                            <input type="text" name="sum_condicion" value="{{ $muestras->sum_condicion }}" id="sum_condicion" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraDescartePeras();">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group text-input text-center">
                                            <label><strong>Sum. Condición (%)</strong></label>
                                            <input type="text" name="sum_condicion_porcent" value="{{ $muestras->sum_condicion_porcent }}" id="sum_condicion_porcent" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraDescartePeras();">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group text-input text-center">
                                            <label><strong>Frutos Exportables</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="exportable" id="exportable" value="{{ $muestras->exportable }}" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold SPC required" placeholder="N°" onkeyup="MuestraDescartePeras();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="exportable_porcent" id="exportable_porcent" value="{{ $muestras->exportable_porcent }}" inputmode="numeric" class="form-control form-control-solid text-center font-weight-bold required"  placeholder="%" readonly onkeyup="MuestraDescartePeras();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group text-input text-center">
                                            <label><strong>Total Muestra (%)</strong></label>
                                            <input type="text" name="total_muestra" id="total_muestra" value="{{ $muestras->total_muestra }}" inputmode="numeric" class="form-control form-control-solid SPC text-center font-weight-bold" readonly onkeyup="MuestraDescartePeras();">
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
<script src="{{ asset('js/Peras/ProcesosPerasDescarte.js') }}"></script>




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
    window.onload=MuestraDescartePeras();
</script>




@endsection

