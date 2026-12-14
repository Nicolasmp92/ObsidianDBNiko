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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">EDITAR MUESTRA | {{ $procesos->codigo }}{{ $procesos->id }} | N° PROCESO: {{ $procesos->proceso }} | {{ $procesos->Productor->razon_social }} | CSG: {{ $procesos->Campo->csg }} | {{ $procesos->Variedad->nombre }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ url('Nueces/Ensacado/Embalaje', ['id' => $procesos->id, 'muestra' => $muestras->Embalaje->numero ]) }}" class="text-muted text-hover-primary">Informe</a>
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


                       <form action="{{ route('nueces.ensacado.muestras.update', $muestras->id) }}" class="Registro-update" method="POST">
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
                                            <select class="form-select form-select-solid border border-secondary required" name="calibre" aria-label="Select example">
                                                <option value="{{ $muestras->calibre }}">{{ $muestras->calibre }}</option>
                                                @foreach ($calibres as $item)
                                                    @if ($item->nombre != $muestras->calibre)
                                                        <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                    @endif
                                                @endforeach
                                            </select>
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

                                    <!--Envase-->
                                    <input type="hidden" name="envase" value="{{ $muestras->envase }}">

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group">
                                            <label>Etiqueta</label>
                                            <input type="text" name="etiqueta" id="etiqueta" value="{{ $muestras->etiqueta }}" class="form-control  form-control-solid border border-secondary SPC" readonly>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group">
                                            <label>Categoría</label>
                                            <input type="text" name="categoria" id="categoria" value="{{ $muestras->categoria }}" class="form-control  form-control-solid border border-secondary text-uppercase">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group">
                                            <label>N° Salida</label>
                                            <input type="text" name="numero_salida" value="{{ $muestras->numero_salida }}" inputmode="numeric" class="form-control form-control-solid border border-secondary">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group">
                                            <label>Peso (Grs)</label>
                                            <input type="text" name="peso_neto" value="{{ $muestras->peso_neto }}" id="peso_neto" inputmode="numeric" class="form-control form-control-solid SPC" onkeyup="confirmPesoCaja();">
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
                                        <h3 class="fs-7 ml-3">DEFECTOS EN MUESTRA</h3>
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
                                            <label><strong>Casco Abierto</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="casco_abierto" value="{{ $muestras->casco_abierto }}" id="casco_abierto" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosNueces();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="casco_abierto_porcent" value="{{ $muestras->casco_abierto_porcent }}" id="casco_abierto_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosNueces();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Nuez Quebrada</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="nuez_quebrada" value="{{ $muestras->nuez_quebrada }}" id="nuez_quebrada" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosNueces();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="nuez_quebrada_porcent" value="{{ $muestras->nuez_quebrada_porcent }}" id="nuez_quebrada_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosNueces();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Nuez Trizada</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="nuez_trizada" value="{{ $muestras->nuez_trizada }}" id="nuez_trizada" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosNueces();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="nuez_trizada_porcent" value="{{ $muestras->nuez_trizada_porcent }}" id="nuez_trizada_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosNueces();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Nuez Partida</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="nuez_partida" value="{{ $muestras->nuez_partida }}" id="nuez_partida" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosNueces();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="nuez_partida_porcent" value="{{ $muestras->nuez_partida_porcent }}" id="nuez_partida_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosNueces();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Manchas Leves</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="mancha_leve" value="{{ $muestras->mancha_leve }}" id="mancha_leve" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosNueces();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="mancha_leve_porcent" value="{{ $muestras->mancha_leve_porcent }}" id="mancha_leve_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosNueces();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Manchas Severas</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="mancha_severa" value="{{ $muestras->mancha_severa }}" id="mancha_severa" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosNueces();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="mancha_severa_porcent" value="{{ $muestras->mancha_severa_porcent }}" id="mancha_severa_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosNueces();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Pelón Adherido</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="pelon_adherido" value="{{ $muestras->pelon_adherido }}" id="pelon_adherido" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosNueces();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="pelon_adherido_porcent" value="{{ $muestras->pelon_adherido_porcent }}" id="pelon_adherido_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosNueces();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Cáscara Imperfecta</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cascara_imperfecta" value="{{ $muestras->cascara_imperfecta }}" id="cascara_imperfecta" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosNueces();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="cascara_imperfecta_porcent" value="{{ $muestras->cascara_imperfecta_porcent }}" id="cascara_imperfecta_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosNueces();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Manchas Humedad</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="manchas_humedad" value="{{ $muestras->manchas_humedad }}" id="manchas_humedad" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosNueces();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="manchas_humedad_porcent" value="{{ $muestras->manchas_humedad_porcent }}" id="manchas_humedad_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosNueces();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Hongos</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="hongos" value="{{ $muestras->hongos }}" id="hongos" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosNueces();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="hongos_porcent" value="{{ $muestras->hongos_porcent }}" id="hongos_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosNueces();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Mancha Dorada</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="mancha_dorada_leve" value="{{ $muestras->mancha_dorada_leve }}" id="mancha_dorada_leve" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosNueces();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="mancha_dorada_leve_porcent" value="{{ $muestras->mancha_dorada_leve_porcent }}" id="mancha_dorada_leve_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosNueces();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Mancha Severa</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="mancha_dorada_severa" value="{{ $muestras->mancha_dorada_severa }}" id="mancha_dorada_severa" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosNueces();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="mancha_dorada_severa_porcent" value="{{ $muestras->mancha_dorada_severa_porcent }}" id="mancha_dorada_severa_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosNueces();">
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
                                                    <input type="text" name="sobre_calibre" value="{{ $muestras->sobre_calibre }}" id="sobre_calibre" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosNueces();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="sobre_calibre_porcent" value="{{ $muestras->sobre_calibre_porcent }}" id="sobre_calibre_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosNueces();">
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
                                                    <input type="text" name="bajo_calibre" value="{{ $muestras->bajo_calibre }}" id="bajo_calibre" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosNueces();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="bajo_calibre_porcent" value="{{ $muestras->bajo_calibre_porcent }}" id="bajo_calibre_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosNueces();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-5">
                                        <div class="form-group  text-center">
                                            <label><strong>Otros Defectos</strong></label>
                                           <div>
                                            <div class="row">
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="otros_defectos" value="{{ $muestras->otros_defectos }}" id="otros_defectos" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" placeholder="N°" onkeyup="MuestraProcesosNueces();">
                                                </div>
                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                                    <input type="text" name="otros_defectos_porcent" value="{{ $muestras->otros_defectos_porcent }}" id="otros_defectos_porcent" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" placeholder="%" readonly onkeyup="MuestraProcesosNueces();">
                                                </div>
                                            </div>
                                           </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group  text-center">
                                            <label><strong>Nota Muestra</strong></label>
                                            <input type="text" name="nota_muestra" value="{{ $muestras->nota_muestra }}" id="nota_muestra" inputmode="numeric" class="form-control form-control-solid  text-center font-weight-bold" readonly onkeyup="MuestraProcesosNueces();">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                        <div class="form-group  text-center">
                                            <label><strong>Sum. Defectos (%)</strong></label>
                                            <input type="text" name="sum_defectos" value="{{ $muestras->sum_defectos }}" id="sum_defectos" inputmode="numeric" class="form-control form-control-solid  SPC text-center font-weight-bold" readonly onkeyup="MuestraProcesosNueces();">
                                        </div>
                                    </div>
                                </div>
                                <br>

                                <div class="row">
                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-1">
                                        <div class="form-group text-left">
                                            <label><strong>Observaciones</strong></label>
                                            <input type="text" name="observaciones" value="{{ $muestras->observaciones }}" id="observaciones"  class="form-control form-control-solid border border-secondary">
                                        </div>
                                    </div>
                                </div>


                                <div class="separator separator-dotted border-secondary my-2"></div>
                                <div class="row">
                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                        <button type="submit" class="btn outline-2 mt-2">
                                            Actualizar <i class="fa-solid fa-floppy-disk ml-1"></i>
                                        </button>
                                    </div>
                                </div>
                                <br>
                            </section>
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
<script src="{{ asset('js/Nueces/ProcesoNueces.js') }}"></script>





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
    window.onload=MuestraProcesosNueces();
</script>




@endsection

