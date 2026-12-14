@extends('plantillas.Informes')
@section('content')

<style>
    #graficaCalibres {
        height: 300px;
        width: 100%;
    }


    #graficaColores {
        height: 300px;
        width: 100%;
    }
</style>




<!--Nav Informe-->
<section>
    <header class="fixed-top">
        <div style="background-color: #293249;" class="container-fluid" id="sidebar">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex align-items-center d-flex justify-content-between py-1">
                    <div class="d-flex">
                        <div>
                            <img  src="{{ asset('img/logo/logoNew.png') }}" class="ml-2 d-none d-sm-block d-sm-none d-md-block" width="130px" height="65px" />
                            <img  src="{{ asset('img/logo/logoNewSmall.png') }}" class="ml-2 d-md-none d-lg-block d-lg-none d-xl-block d-xl-none" width="75px" height="70px" />
                        </div>
                    </div>
                    <div>
                        <h3 class="text-white fs-5">INFORME RECEPCION DE {{ Str::upper($recepciones->especie) }}</h3>
                    </div>
                    <div></div>
                </div>
            </div>
        </div>
    </header>
</section>




<!--Cabecera Reporte-->
<section style="padding-top: 110px" >
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 col-md-12 col-lg-4 col-xl-4 mb-2">
                <div class="bg-white shadow p-3 d-flex justify-content-between">
                    <div class="d-flex align-items-center">
                        <span  class="svg-icon svg-icon-1 svg-icon-success">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="2" y="2" width="9" height="9" rx="2" fill="currentColor"/>
                            <rect opacity="0.3" x="13" y="2" width="9" height="9" rx="2" fill="currentColor"/>
                            <rect opacity="0.3" x="13" y="13" width="9" height="9" rx="2" fill="currentColor"/>
                            <rect opacity="0.3" x="2" y="13" width="9" height="9" rx="2" fill="currentColor"/>
                            </svg>
                        </span>
                    </div>

                    <div class="text-right">
                        <div><h4 class="text-uppercase fs-7">{{ $recepciones->productor }}</h4></div>
                        <div><h6 class="text-muted fs-8">PRODUCTOR</h6></div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-4 col-xl-4 mb-2">
                <div class="bg-white shadow p-3 d-flex justify-content-between">
                    <div class="d-flex align-items-center">
                        <span  class="svg-icon svg-icon-1 svg-icon-success">
                            <svg  width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect x="2" y="2" width="9" height="9" rx="2" fill="currentColor"/>
                                <rect opacity="0.3" x="13" y="2" width="9" height="9" rx="2" fill="currentColor"/>
                                <rect opacity="0.3" x="13" y="13" width="9" height="9" rx="2" fill="currentColor"/>
                                <rect opacity="0.3" x="2" y="13" width="9" height="9" rx="2" fill="currentColor"/>
                            </svg>
                        </span>
                    </div>

                    <div class="text-right">
                        <div><h4 class="text-uppercase fs-7">{{ $recepciones->variedad }}</h4></div>
                        <div><h6 class="text-muted fs-8">VARIEDAD</h6></div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-4 col-xl-4 mb-2">
                <div class="bg-white shadow p-3 d-flex justify-content-between">
                    <div class="d-flex align-items-center">
                        <span  class="svg-icon svg-icon-1 svg-icon-success">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="2" y="2" width="9" height="9" rx="2" fill="currentColor"/>
                            <rect opacity="0.3" x="13" y="2" width="9" height="9" rx="2" fill="currentColor"/>
                            <rect opacity="0.3" x="13" y="13" width="9" height="9" rx="2" fill="currentColor"/>
                            <rect opacity="0.3" x="2" y="13" width="9" height="9" rx="2" fill="currentColor"/>
                            </svg>
                        </span>
                    </div>

                    <div class="text-right">
                        <div><h4 class="text-uppercase fs-7">{{ $recepciones->exportadora }}</h4></div>
                        <div><h6 class="text-muted fs-8">EXPORTADOR</h6></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>




<!--Nav Muestras-->
<section class="mx-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                <ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-5 fw-bold mb-3">

                    @foreach ($muestras as $mues)
                        <li class="nav-item">
                            @if (Request::url() == url('Nueces/Recepciones/Informe', ['url' => $recepciones->url, 'muestra' => $mues->numero ]) )
                                <a class="nav-link text-active-primary fs-7 me-6 active"  href="{{ url('Nueces/Recepciones/Informe', ['url' => $recepciones->url, 'muestra' => $mues->numero ])  }}">{{ $mues->tipo }}  N°{{ $mues->numero }}</a>
                                @else
                                <a class="nav-link text-active-primary fs-7 me-6" href="{{ url('Nueces/Recepciones/Informe', ['url' => $recepciones->url, 'muestra' => $mues->numero ])  }}">{{ $mues->tipo }}  N°{{ $mues->numero }}</a>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>




<!--Información General-->
<section class="mt-5">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                <div >
                    <div class="d-flex">
                        <span style="color: #293249" class="svg-icon svg-icon-3">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path opacity="0.5" d="M9.63433 11.4343L5.45001 7.25C5.0358 6.83579 5.0358 6.16421 5.45001 5.75C5.86423 5.33579 6.5358 5.33579 6.95001 5.75L12.4929 11.2929C12.8834 11.6834 12.8834 12.3166 12.4929 12.7071L6.95001 18.25C6.5358 18.6642 5.86423 18.6642 5.45001 18.25C5.0358 17.8358 5.0358 17.1642 5.45001 16.75L9.63433 12.5657C9.94675 12.2533 9.94675 11.7467 9.63433 11.4343Z" fill="currentColor"/>
                            <path d="M15.6343 11.4343L11.45 7.25C11.0358 6.83579 11.0358 6.16421 11.45 5.75C11.8642 5.33579 12.5358 5.33579 12.95 5.75L18.4929 11.2929C18.8834 11.6834 18.8834 12.3166 18.4929 12.7071L12.95 18.25C12.5358 18.6642 11.8642 18.6642 11.45 18.25C11.0358 17.8358 11.0358 17.1642 11.45 16.75L15.6343 12.5657C15.9467 12.2533 15.9467 11.7467 15.6343 11.4343Z" fill="currentColor"/>
                            </svg>
                        </span>
                        <h5 class="fs-7 ml-2">INFORMACION GENERAL</h5>
                    </div>
                    <div style="background-color: #293249; height:4px" class="separator my-1"></div>
                </div>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-12 col-md-12 col-lg-12 col-xl-6 mb-3">
                <div style="padding-top: 0px; padding-bottom: 0px;" class="card no-border shadow">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-5">
                                <div class="text-center">
                                    <h5 class="fs-7">% RENDIMIENTO SEMILLA</h5>
                                    <div style="margin-top: 40px;"  class="circlechart text-center" data-percentage="{{ number_format($muestraFisrt->rendimiento_porcent, 1) }}"></div>
                                </div>


                                <div class="d-flex justify-content-center mt-5">
                                    <!--Calidad-->
                                    <div class="fw-bold text-center">
                                        <div><span class="fs-8">EXTERNOS</span></div>
                                        @if($muestraFisrt->nota_externos != "")
                                            @if ($muestraFisrt->nota_externos == 'A')
                                                <div style="font-size: 45px; color: #007000">{{ $muestraFisrt->nota_externos }}</div>
                                                @elseif($muestraFisrt->nota_externos == 'B')
                                                <div style="font-size: 45px; color: #f6d547">{{ $muestraFisrt->nota_externos }}</div>
                                                @elseif($muestraFisrt->nota_externos == 'C')
                                                <div style="font-size: 45px; color: #962a33">{{ $muestraFisrt->nota_externos }}</div>
                                            @endif
                                        @else
                                        <div style="font-size: 45px; color: #007000">A</div>
                                        @endif

                                        @if ($muestraFisrt->nota_externos != 'A')
                                            <div class="mt-3">
                                                <div><span class="fs-8">{{ $muestraFisrt->causa_externos }}</span></div>
                                                <div><span class="fs-9 text-muted">CAUSAL</span></div>
                                            </div>
                                            @else
                                            <div class="mt-3">
                                                <div><span class="fs-8">NOTA ALTA</span></div>
                                            </div>
                                        @endif
                                    </div>

                                    <!--Condición-->
                                    <div style="margin-left: 50px" class="fw-bold text-center">
                                        <div><span class="fs-8">INTERNOS</span></div>
                                        @if($muestraFisrt->nota_internos != "")
                                            @if ($muestraFisrt->nota_internos == '1')
                                                <div style="font-size: 45px; color: #007000">{{ $muestraFisrt->nota_internos }}</div>
                                                @elseif($muestraFisrt->nota_internos == '2')
                                                <div style="font-size: 45px; color: #f6d547">{{ $muestraFisrt->nota_internos }}</div>
                                                @elseif($muestraFisrt->nota_internos == '3')
                                                <div style="font-size: 45px; color: #962a33">{{ $muestraFisrt->nota_internos }}</div>
                                            @endif
                                        @else
                                        <div style="font-size: 45px; color: #007000">1</div>
                                        @endif

                                        @if ($muestraFisrt->nota_internos != '1')
                                                <div class="mt-3">
                                                    <div><span class="fs-8">{{ $muestraFisrt->causa_internos }}</span></div>
                                                    <div><span class="fs-9 text-muted">CAUSAL</span></div>
                                                </div>
                                                @else
                                                <div class="mt-3">
                                                    <div><span class="fs-8">NOTA ALTA</span></div>
                                                </div>
                                            @endif
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">

                                <!--PORCENTAJES-->
                                <section class="mx-5">
                                    <div class="d-flex align-items-center">
                                        <div><img src="{{ asset('img/svg/nuez.png') }}"  width="35px" alt=""></div>
                                        <div class="ml-4"><h3 class="fs-7">INFORMACION</h3></div>
                                    </div>

                                    <div style="padding-left: 40px" class="d-flex mt-5">
                                        <div><h3 class="fs-7" class="d-flex mt-2">EXTRA LIGHT + LIGHT:</h3></div>
                                        <div style="padding-left: 30px"><h3 class="fs-6">@if($muestraFisrt->semilla_sana_interno_porcent != null) {{ number_format($muestraFisrt->semilla_sana_interno_porcent, 1) }} %@endif</h3></div>
                                    </div>
                                    <div style="padding-left: 40px" class="d-flex mt-5">
                                        <div><h3 class="fs-7">CASCARA SANA:</h3></div>
                                        <div style="padding-left: 68px"><h3 class="fs-6">@if($muestraFisrt->cascara_sana_externo_porcent != null) {{ number_format($muestraFisrt->cascara_sana_externo_porcent, 1) }} %@endif</h3></div>
                                    </div>
                                    <div style="padding-left: 40px" class="d-flex mt-5">
                                        <div><h3 class="fs-7">HUMEDAD</h3></div>
                                        <div style="padding-left: 108px"><h3 class="fs-6">{{ number_format($muestraFisrt->humedad_1, 1) }} %</h3></div>
                                    </div>
                                    @if ($muestraFisrt->humedad_2 != "")
                                        <div style="padding-left: 40px" class="d-flex mt-5">
                                            <div><h3 class="fs-7">HUMEDAD 2</h3></div>
                                            <div style="padding-left: 97px"><h3 class="fs-6">@if($muestraFisrt->humedad_2 != null) {{ number_format($muestraFisrt->humedad_2, 1) }} %@endif</h3></div>
                                        </div>
                                    @endif
                                    <div style="padding-left: 40px" class="d-flex mt-5">
                                        <div><h3 class="fs-7">UNIDADES NCC/KG</h3></div>
                                        <div style="padding-left: 55px"><h3 class="fs-6">@if($muestraFisrt->unidades_ncc_kg != null) {{ number_format($muestraFisrt->unidades_ncc_kg, 1) }} @endif</h3></div>
                                    </div>
                                </section>
                                <br>

                                <!--Descargar PDF-->
                                <section class="d-flex justify-content-center justify-content-md-end mt-5">
                                    <a href="{{ url('Nueces/Recepciones/Informe/PDF', ['url' => $recepciones->url, 'muestra' => $muestraFisrt->numero ]) }}" target="_blank">
                                        <button class="btn btn-outline btn-outline-dashed btn-outline-danger btn-active-light-danger btn-sm">
                                            Descargar
                                            <img src="{{ asset('img/svg/pdf.png') }}" width="15px" alt="">
                                        </button>
                                    </a>
                                </section>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-12 col-lg-12 col-xl-6 mb-3">
                <div class="card no-border shadow">
                    <div style="padding-top: 34px; padding-bottom: 34px;" class="card-body">
                        <div class="row">
                            <!--Información General-->
                            <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">EXPORTADOR</h5></div>
                                    <div><h5 class="fs-8">{{ $recepciones->Exportadora->nombre }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-8"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">PRODUCTOR</h5></div>
                                    <div><h5 class="fs-8">{{ Str::limit($recepciones->Productor->razon_social, '30') }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-8"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">CAMPO</h5></div>
                                    <div><h5 class="fs-8">{{ $recepciones->campo }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-8"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">CSG</h5></div>
                                    <div><h5 class="fs-8">{{ $recepciones->csg }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-8"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">ESPECIE</h5></div>
                                    <div><h5 class="fs-8">{{ $recepciones->Especie->nombre }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-8"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">VARIEDAD</h5></div>
                                    <div><h5 class="fs-8">{{ $recepciones->Variedad->nombre }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-8"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">FECHA INSPECCION</h5></div>
                                    <div><h5 class="fs-8">@if($recepciones->fecha_inspeccion != "") {{ $recepciones->fecha_inspeccion->format('d-m-Y') }} @endif</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-5"></div>
                                <br>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">FECHA INICIO SECADOR</h5></div>
                                    <div><h5 class="fs-8">@if($recepciones->fecha_inicio_secador != "") {{ $recepciones->fecha_inicio_secador->format('d-m-Y') }} @endif</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-8"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">FECHA TERMINO SECADOR</h5></div>
                                    <div><h5 class="fs-8">@if($recepciones->fecha_termino_secador != "") {{ $recepciones->fecha_termino_secador->format('d-m-Y') }} @endif</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-8"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">LOTE SECO</h5></div>
                                    <div><h5 class="fs-8">{{ $recepciones->lote_seco }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-8"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">N° SECADOR</h5></div>
                                    <div><h5 class="fs-8">{{ $recepciones->numero_secador }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-8"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">MUESTRA CALIBRES (Grs)</h5></div>
                                    <div><h5 class="fs-8">{{ $muestraFisrt->peso_muestra_calibres }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-8"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">PLANTA</h5></div>
                                    <div><h5 class="fs-8">{{ $recepciones->planta }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-8"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">INSPECTOR</h5></div>
                                    <div><h5 class="fs-8">{{ $recepciones->inspector }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-5"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>




<!--PUNTOS CRITICOS-->
<section class="mt-10">
    <div class="container-fluid">
        <div class="row">

            <!--DEFECTOS EXTERNOS-->
            <div class="col-12 col-md-12 col-lg-12 col-xl-6 mb-3">
                <div class="row">
                    <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                        <div >
                            <div class="d-flex">
                                <span style="color: #293249" class="svg-icon svg-icon-3">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path opacity="0.5" d="M9.63433 11.4343L5.45001 7.25C5.0358 6.83579 5.0358 6.16421 5.45001 5.75C5.86423 5.33579 6.5358 5.33579 6.95001 5.75L12.4929 11.2929C12.8834 11.6834 12.8834 12.3166 12.4929 12.7071L6.95001 18.25C6.5358 18.6642 5.86423 18.6642 5.45001 18.25C5.0358 17.8358 5.0358 17.1642 5.45001 16.75L9.63433 12.5657C9.94675 12.2533 9.94675 11.7467 9.63433 11.4343Z" fill="currentColor"/>
                                    <path d="M15.6343 11.4343L11.45 7.25C11.0358 6.83579 11.0358 6.16421 11.45 5.75C11.8642 5.33579 12.5358 5.33579 12.95 5.75L18.4929 11.2929C18.8834 11.6834 18.8834 12.3166 18.4929 12.7071L12.95 18.25C12.5358 18.6642 11.8642 18.6642 11.45 18.25C11.0358 17.8358 11.0358 17.1642 11.45 16.75L15.6343 12.5657C15.9467 12.2533 15.9467 11.7467 15.6343 11.4343Z" fill="currentColor"/>
                                    </svg>
                                </span>
                                <h5 class="fs-7 ml-2">ANALISIS EXTERNO</h5>
                            </div>
                            <div style="background-color: #293249; height:4px" class="separator my-1"></div>
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    @if ($ExternosSumaDefectos > 0)
                        @foreach ($ExternosCriticalPoints as $defect=>$porcent)
                            @if ($porcent == 0.0)
                            @else
                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                    <div class="card shadow no-border">
                                        <div class="">

                                            <div class="d-flex justify-content-between d-flex align-items-center">
                                                <div class="pl-3">
                                                    <h5 class="fs-7 mb-3">{{ Str::upper($defect) }}</h5>

                                                    @foreach ($nombreInglesExternos as $defect_2=>$defectoIngles)
                                                        @if($defect_2 == $defect)
                                                        <h5 class="fs-8">{{ Str::upper($defectoIngles) }}</h5>
                                                        @endif
                                                   @endforeach

                                                    <h5 class="fs-8 text-muted">DEFECTO EXTERNO</h5>
                                                </div>

                                                <div>
                                                    <div>
                                                        <!--begin::Item-->
                                                        <div class="d-flex flex-column flex-center h-100px w-100px h-lg-100px w-lg-100px m-3 bg-white rounded-circle shadow">
                                                            <!--begin::Symbol-->
                                                            <span class="svg-icon svg-icon-1 svg-icon-primary mb-4">
                                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path d="M13.0021 10.9128V3.01281C13.0021 2.41281 13.5021 1.91281 14.1021 2.01281C16.1021 2.21281 17.9021 3.11284 19.3021 4.61284C20.7021 6.01284 21.6021 7.91285 21.9021 9.81285C22.0021 10.4129 21.5021 10.9128 20.9021 10.9128H13.0021Z" fill="currentColor"/>
                                                                <path opacity="0.3" d="M11.0021 13.7128V4.91283C11.0021 4.31283 10.5021 3.81283 9.90208 3.91283C5.40208 4.51283 1.90209 8.41284 2.00209 13.1128C2.10209 18.0128 6.40208 22.0128 11.3021 21.9128C13.1021 21.8128 14.7021 21.3128 16.0021 20.4128C16.5021 20.1128 16.6021 19.3128 16.1021 18.9128L11.0021 13.7128Z" fill="currentColor"/>
                                                                <path opacity="0.3" d="M21.9021 14.0128C21.7021 15.6128 21.1021 17.1128 20.1021 18.4128C19.7021 18.9128 19.0021 18.9128 18.6021 18.5128L13.0021 12.9128H20.9021C21.5021 12.9128 22.0021 13.4128 21.9021 14.0128Z" fill="currentColor"/>
                                                                </svg>
                                                            </span>
                                                            <!--end::Symbol-->

                                                            <!--begin::Info-->
                                                            <div class="mb-0">
                                                                <h3 class="fs-4" data-kt-countup="true" data-kt-countup-value="{{ number_format($porcent, 1) }}" data-kt-countup-suffix="%" data-kt-countup-decimal-places="1">0</h3>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                        @else
                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-3">
                            <div class="card shadow no-border">
                                <div class="">

                                    <div class="d-flex justify-content-between d-flex align-items-center">
                                        <div class="pl-4">
                                            <h5 class="fs-7">NO SE ENCONTRARON DEFECTOS</h5>
                                        </div>

                                        <div>
                                            <div>
                                                <!--begin::Item-->
                                                <div class="d-flex flex-column flex-center h-100px w-100px h-lg-100px w-lg-100px m-3 bg-white rounded-circle shadow">
                                                    <!--begin::Symbol-->
                                                    <span class="svg-icon svg-icon-2qx svg-icon-success mb-4">
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path opacity="0.5" d="M12.8956 13.4982L10.7949 11.2651C10.2697 10.7068 9.38251 10.7068 8.85731 11.2651C8.37559 11.7772 8.37559 12.5757 8.85731 13.0878L12.7499 17.2257C13.1448 17.6455 13.8118 17.6455 14.2066 17.2257L21.1427 9.85252C21.6244 9.34044 21.6244 8.54191 21.1427 8.02984C20.6175 7.47154 19.7303 7.47154 19.2051 8.02984L14.061 13.4982C13.7451 13.834 13.2115 13.834 12.8956 13.4982Z" fill="currentColor"/>
                                                        <path d="M7.89557 13.4982L5.79487 11.2651C5.26967 10.7068 4.38251 10.7068 3.85731 11.2651C3.37559 11.7772 3.37559 12.5757 3.85731 13.0878L7.74989 17.2257C8.14476 17.6455 8.81176 17.6455 9.20663 17.2257L16.1427 9.85252C16.6244 9.34044 16.6244 8.54191 16.1427 8.02984C15.6175 7.47154 14.7303 7.47154 14.2051 8.02984L9.06096 13.4982C8.74506 13.834 8.21146 13.834 7.89557 13.4982Z" fill="currentColor"/>
                                                        </svg>
                                                    </span>
                                                    <!--end::Symbol-->

                                                    <!--begin::Info-->
                                                    <div class="mb-0">
                                                        <h3 class="fs-4" data-kt-countup="true" data-kt-countup-value="0" data-kt-countup-suffix="%">0</h3>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>


             <!--DEFECTOS INTERNOS-->
             <div class="col-12 col-md-12 col-lg-12 col-xl-6 mb-3">
                <div class="row">
                    <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                        <div >
                            <div class="d-flex">
                                <span style="color: #293249" class="svg-icon svg-icon-3">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path opacity="0.5" d="M9.63433 11.4343L5.45001 7.25C5.0358 6.83579 5.0358 6.16421 5.45001 5.75C5.86423 5.33579 6.5358 5.33579 6.95001 5.75L12.4929 11.2929C12.8834 11.6834 12.8834 12.3166 12.4929 12.7071L6.95001 18.25C6.5358 18.6642 5.86423 18.6642 5.45001 18.25C5.0358 17.8358 5.0358 17.1642 5.45001 16.75L9.63433 12.5657C9.94675 12.2533 9.94675 11.7467 9.63433 11.4343Z" fill="currentColor"/>
                                    <path d="M15.6343 11.4343L11.45 7.25C11.0358 6.83579 11.0358 6.16421 11.45 5.75C11.8642 5.33579 12.5358 5.33579 12.95 5.75L18.4929 11.2929C18.8834 11.6834 18.8834 12.3166 18.4929 12.7071L12.95 18.25C12.5358 18.6642 11.8642 18.6642 11.45 18.25C11.0358 17.8358 11.0358 17.1642 11.45 16.75L15.6343 12.5657C15.9467 12.2533 15.9467 11.7467 15.6343 11.4343Z" fill="currentColor"/>
                                    </svg>
                                </span>
                                <h5 class="fs-7 ml-2">ANALISIS INTERNO</h5>
                            </div>
                            <div style="background-color: #293249; height:4px" class="separator my-1"></div>
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    @if ($InternosSumaDefectos > 0)
                        @foreach ($InternosCriticalPoints as $defect=>$porcent)
                            @if ($porcent == 0.0)
                            @else
                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                    <div class="card shadow no-border">
                                        <div class="">

                                            <div class="d-flex justify-content-between d-flex align-items-center">
                                                <div class="pl-3">
                                                    <h5 class="fs-7 mb-3">{{ Str::upper($defect) }}</h5>

                                                    @foreach ($nombreInglesInternos as $defect_2=>$defectoIngles)
                                                        @if($defect_2 == $defect)
                                                        <h5 class="fs-8">{{ Str::upper($defectoIngles) }}</h5>
                                                        @endif
                                                    @endforeach

                                                    <h5 class="fs-8 text-muted">DEFECTO INTERNO</h5>
                                                </div>

                                                <div>
                                                    <div>
                                                        <!--begin::Item-->
                                                        <div class="d-flex flex-column flex-center h-100px w-100px h-lg-100px w-lg-100px m-3 bg-white rounded-circle shadow">
                                                            <!--begin::Symbol-->
                                                            <span class="svg-icon svg-icon-1 svg-icon-primary mb-4">
                                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path d="M13.0021 10.9128V3.01281C13.0021 2.41281 13.5021 1.91281 14.1021 2.01281C16.1021 2.21281 17.9021 3.11284 19.3021 4.61284C20.7021 6.01284 21.6021 7.91285 21.9021 9.81285C22.0021 10.4129 21.5021 10.9128 20.9021 10.9128H13.0021Z" fill="currentColor"/>
                                                                <path opacity="0.3" d="M11.0021 13.7128V4.91283C11.0021 4.31283 10.5021 3.81283 9.90208 3.91283C5.40208 4.51283 1.90209 8.41284 2.00209 13.1128C2.10209 18.0128 6.40208 22.0128 11.3021 21.9128C13.1021 21.8128 14.7021 21.3128 16.0021 20.4128C16.5021 20.1128 16.6021 19.3128 16.1021 18.9128L11.0021 13.7128Z" fill="currentColor"/>
                                                                <path opacity="0.3" d="M21.9021 14.0128C21.7021 15.6128 21.1021 17.1128 20.1021 18.4128C19.7021 18.9128 19.0021 18.9128 18.6021 18.5128L13.0021 12.9128H20.9021C21.5021 12.9128 22.0021 13.4128 21.9021 14.0128Z" fill="currentColor"/>
                                                                </svg>
                                                            </span>
                                                            <!--end::Symbol-->

                                                            <!--begin::Info-->
                                                            <div class="mb-0">
                                                                <h3 class="fs-4" data-kt-countup="true" data-kt-countup-value="{{ number_format($porcent, 1) }}" data-kt-countup-suffix="%" data-kt-countup-decimal-places="1">0</h3>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                        @else
                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-3">
                            <div class="card shadow no-border">
                                <div class="">

                                    <div class="d-flex justify-content-between d-flex align-items-center">
                                        <div class="pl-4">
                                            <h5 class="fs-7">NO SE ENCONTRARON DEFECTOS</h5>
                                        </div>

                                        <div>
                                            <div>
                                                <!--begin::Item-->
                                                <div class="d-flex flex-column flex-center h-100px w-100px h-lg-100px w-lg-100px m-3 bg-white rounded-circle shadow">
                                                    <!--begin::Symbol-->
                                                    <span class="svg-icon svg-icon-2qx svg-icon-success mb-4">
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path opacity="0.5" d="M12.8956 13.4982L10.7949 11.2651C10.2697 10.7068 9.38251 10.7068 8.85731 11.2651C8.37559 11.7772 8.37559 12.5757 8.85731 13.0878L12.7499 17.2257C13.1448 17.6455 13.8118 17.6455 14.2066 17.2257L21.1427 9.85252C21.6244 9.34044 21.6244 8.54191 21.1427 8.02984C20.6175 7.47154 19.7303 7.47154 19.2051 8.02984L14.061 13.4982C13.7451 13.834 13.2115 13.834 12.8956 13.4982Z" fill="currentColor"/>
                                                        <path d="M7.89557 13.4982L5.79487 11.2651C5.26967 10.7068 4.38251 10.7068 3.85731 11.2651C3.37559 11.7772 3.37559 12.5757 3.85731 13.0878L7.74989 17.2257C8.14476 17.6455 8.81176 17.6455 9.20663 17.2257L16.1427 9.85252C16.6244 9.34044 16.6244 8.54191 16.1427 8.02984C15.6175 7.47154 14.7303 7.47154 14.2051 8.02984L9.06096 13.4982C8.74506 13.834 8.21146 13.834 7.89557 13.4982Z" fill="currentColor"/>
                                                        </svg>
                                                    </span>
                                                    <!--end::Symbol-->

                                                    <!--begin::Info-->
                                                    <div class="mb-0">
                                                        <h3 class="fs-4" data-kt-countup="true" data-kt-countup-value="0" data-kt-countup-suffix="%">0</h3>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</section>





<!--Calibres y Colores-->
<section class="mt-5">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                <div >
                    <div class="d-flex">
                        <span style="color: #293249" class="svg-icon svg-icon-3">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path opacity="0.5" d="M9.63433 11.4343L5.45001 7.25C5.0358 6.83579 5.0358 6.16421 5.45001 5.75C5.86423 5.33579 6.5358 5.33579 6.95001 5.75L12.4929 11.2929C12.8834 11.6834 12.8834 12.3166 12.4929 12.7071L6.95001 18.25C6.5358 18.6642 5.86423 18.6642 5.45001 18.25C5.0358 17.8358 5.0358 17.1642 5.45001 16.75L9.63433 12.5657C9.94675 12.2533 9.94675 11.7467 9.63433 11.4343Z" fill="currentColor"/>
                            <path d="M15.6343 11.4343L11.45 7.25C11.0358 6.83579 11.0358 6.16421 11.45 5.75C11.8642 5.33579 12.5358 5.33579 12.95 5.75L18.4929 11.2929C18.8834 11.6834 18.8834 12.3166 18.4929 12.7071L12.95 18.25C12.5358 18.6642 11.8642 18.6642 11.45 18.25C11.0358 17.8358 11.0358 17.1642 11.45 16.75L15.6343 12.5657C15.9467 12.2533 15.9467 11.7467 15.6343 11.4343Z" fill="currentColor"/>
                            </svg>
                        </span>
                        <h5 class="fs-7 ml-2">CALIBRES Y COLORES</h5>
                    </div>
                    <div style="background-color: #293249; height:4px" class="separator my-1"></div>
                </div>
            </div>
        </div>


        <div class="row mt-3">
            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-3">
                <div class="card no-border shadow">
                    <div class="card-body">

                        <div class="row">

                            <!--Grafico Calibres-->
                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">

                                <div class="row">
                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-3">
                                        <div class="d-flex">
                                            <span class="svg-icon svg-icon-3 svg-icon-success">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                                </svg>
                                            </span>
                                            <h5 class="ml-3 fs-7">GRAFICA DE CALIBRES</h5>
                                        </div>

                                        <div style="width: 80%" class="separator separator-dotted border-secondary"></div>
                                    </div>
                                </div>

                                <section class="mt-3">
                                    <figure class="highcharts-figure">
                                        <div id="graficaCalibres"></div>
                                    </figure>
                                </section>
                            </div>


                            <!--Grafico cOLORES-->
                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">

                                <div class="row">
                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-3">
                                        <div class="d-flex">
                                            <span class="svg-icon svg-icon-3 svg-icon-success">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                                </svg>
                                            </span>
                                            <h5 class="ml-3 fs-7">GRAFICA DE COLORES</h5>
                                        </div>

                                        <div style="width: 80%" class="separator separator-dotted border-secondary"></div>
                                    </div>
                                </div>

                                <section class="mt-3">
                                    <figure class="highcharts-figure">
                                        <div id="graficaColores"></div>
                                    </figure>
                                </section>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
        </div>



    </div>
</section>



<!--OBSERVACIONES Y DEFECTOS-->
<section class="mt-5">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                <div >
                    <div class="d-flex">
                        <span style="color: #293249" class="svg-icon svg-icon-3">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path opacity="0.5" d="M9.63433 11.4343L5.45001 7.25C5.0358 6.83579 5.0358 6.16421 5.45001 5.75C5.86423 5.33579 6.5358 5.33579 6.95001 5.75L12.4929 11.2929C12.8834 11.6834 12.8834 12.3166 12.4929 12.7071L6.95001 18.25C6.5358 18.6642 5.86423 18.6642 5.45001 18.25C5.0358 17.8358 5.0358 17.1642 5.45001 16.75L9.63433 12.5657C9.94675 12.2533 9.94675 11.7467 9.63433 11.4343Z" fill="currentColor"/>
                            <path d="M15.6343 11.4343L11.45 7.25C11.0358 6.83579 11.0358 6.16421 11.45 5.75C11.8642 5.33579 12.5358 5.33579 12.95 5.75L18.4929 11.2929C18.8834 11.6834 18.8834 12.3166 18.4929 12.7071L12.95 18.25C12.5358 18.6642 11.8642 18.6642 11.45 18.25C11.0358 17.8358 11.0358 17.1642 11.45 16.75L15.6343 12.5657C15.9467 12.2533 15.9467 11.7467 15.6343 11.4343Z" fill="currentColor"/>
                            </svg>
                        </span>
                        <h5 class="fs-7 ml-2">OBSERVACIONES Y DEFECTOS</h5>
                    </div>
                    <div style="background-color: #293249; height:4px" class="separator my-1"></div>
                </div>
            </div>
        </div>


        <div class="row mt-3">
            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-3">
                <div class="card no-border shadow">
                    <div class="card-body">

                        <div class="row">

                            <!--Observaciones-->
                            @if ($muestraFisrt->observaciones != "")
                                <div class="col-12 col-md-12 col-lg-12 col-xl-4 mb-3">
                                    <section class="mt-3">
                                        <h3 class="fs-7">{!! $muestraFisrt->observaciones !!}</h3>
                                    </section>
                                </div>
                            @endif


                            <!--Defectos-->
                            <div class="col-12 col-md-12 col-lg-12  @if ($muestraFisrt->observaciones != "") col-xl-8 @else col-xl-12 @endif mb-3">

                                <section>
                                    <div class="row">

                                        <!--EXTERNOS-->
                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">

                                            <div class="d-flex">
                                                <span class="svg-icon svg-icon-4 svg-icon-success">
                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                                    <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                                    <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                                    <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                                    </svg>
                                                </span>
                                                <h5 class="ml-3 fs-8">EXTERNOS</h5>
                                            </div>

                                            <div style="width: 80%" class="separator separator-dotted border-secondary"></div>
                                            <br>


                                            @foreach ($ExternosDefectos as $defect=>$porcent)
                                                @if ($porcent > 0)
                                                    <div class="d-flex justify-content-between">
                                                        <div class="d-flex"><h3 class="fs-8 mb-2">{{ Str::upper($defect) }}</h3>

                                                            @foreach ($nombreInglesExternos as $defect_2=>$defectoIngles)
                                                                @if($defect_2 == $defect)
                                                                <h5 class="fs-8 text-muted ml-2">({{ Str::title($defectoIngles) }})</h5>
                                                                @endif
                                                           @endforeach
                                                        </div>
                                                        <div><h3 class="fs-8 mb-2">{{ number_format($porcent, 2) }}%</h3></div>
                                                    </div>
                                                @endif
                                            @endforeach
                                        </div>


                                        <!--INTERNOS-->
                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">

                                            <div class="d-flex">
                                                <span class="svg-icon svg-icon-4 svg-icon-success">
                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                                    <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                                    <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                                    <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                                    </svg>
                                                </span>
                                                <h5 class="ml-3 fs-8">INTERNOS</h5>
                                            </div>

                                            <div style="width: 80%" class="separator separator-dotted border-secondary"></div>
                                            <br>


                                            @foreach ($InternosDefectos as $defect=>$porcent)
                                                @if ($porcent > 0)
                                                    <div class="d-flex justify-content-between">
                                                        <div class="d-flex"><h3 class="fs-8 mb-2">{{ Str::upper($defect) }}</h3>

                                                            @foreach ($nombreInglesInternos as $defect_2=>$defectoIngles)
                                                                @if($defect_2 == $defect)
                                                                <h5 class="fs-8 text-muted ml-2">({{ Str::title($defectoIngles) }})</h5>
                                                                @endif
                                                           @endforeach
                                                        </div>
                                                        <div><h3 class="fs-8 mb-2">{{ number_format($porcent, 2) }}%</h3></div>
                                                    </div>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>

                                </section>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
        </div>



    </div>
</section>







<!--Imágenes-->
@if ($Countimagenes > 0)
    <section class="mt-7">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                    <div >
                        <div class="d-flex">
                            <span style="color: #293249" class="svg-icon svg-icon-3">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path opacity="0.5" d="M9.63433 11.4343L5.45001 7.25C5.0358 6.83579 5.0358 6.16421 5.45001 5.75C5.86423 5.33579 6.5358 5.33579 6.95001 5.75L12.4929 11.2929C12.8834 11.6834 12.8834 12.3166 12.4929 12.7071L6.95001 18.25C6.5358 18.6642 5.86423 18.6642 5.45001 18.25C5.0358 17.8358 5.0358 17.1642 5.45001 16.75L9.63433 12.5657C9.94675 12.2533 9.94675 11.7467 9.63433 11.4343Z" fill="currentColor"/>
                                <path d="M15.6343 11.4343L11.45 7.25C11.0358 6.83579 11.0358 6.16421 11.45 5.75C11.8642 5.33579 12.5358 5.33579 12.95 5.75L18.4929 11.2929C18.8834 11.6834 18.8834 12.3166 18.4929 12.7071L12.95 18.25C12.5358 18.6642 11.8642 18.6642 11.45 18.25C11.0358 17.8358 11.0358 17.1642 11.45 16.75L15.6343 12.5657C15.9467 12.2533 15.9467 11.7467 15.6343 11.4343Z" fill="currentColor"/>
                                </svg>
                            </span>
                            <h5 class="fs-7 ml-2">IMAGENES</h5>
                        </div>
                        <div style="background-color: #293249; height:4px" class="separator my-1"></div>
                    </div>
                </div>
            </div>
            <br>

            <div class="row mt-4">
                @foreach ($imagenes as $item)
                    <div class="col-12 col-md-3 col-lg-2 col-xl-2 mb-5">
                        <div>
                            <div class="text-center">
                                <a href="{{ $imgInspecciones }}{{ $item->imagenes }}" data-caption="{{ $item->descripcion }}"  class="fancybox imagen" data-fancybox="gallery1">
                                    <img  src="{{ $imgInspecciones }}{{ $item->imagenes }}" class="shadow pull-up imagenes" alt="">
                                </a>
                                <div><h5 class="fs-7 pt-3">{{ $item->descripcion }}</h5></div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif





<!--Planilla Digital-->
<section class="mt-7">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                <div >
                    <div class="d-flex">
                        <span style="color: #293249" class="svg-icon svg-icon-3">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path opacity="0.5" d="M9.63433 11.4343L5.45001 7.25C5.0358 6.83579 5.0358 6.16421 5.45001 5.75C5.86423 5.33579 6.5358 5.33579 6.95001 5.75L12.4929 11.2929C12.8834 11.6834 12.8834 12.3166 12.4929 12.7071L6.95001 18.25C6.5358 18.6642 5.86423 18.6642 5.45001 18.25C5.0358 17.8358 5.0358 17.1642 5.45001 16.75L9.63433 12.5657C9.94675 12.2533 9.94675 11.7467 9.63433 11.4343Z" fill="currentColor"/>
                            <path d="M15.6343 11.4343L11.45 7.25C11.0358 6.83579 11.0358 6.16421 11.45 5.75C11.8642 5.33579 12.5358 5.33579 12.95 5.75L18.4929 11.2929C18.8834 11.6834 18.8834 12.3166 18.4929 12.7071L12.95 18.25C12.5358 18.6642 11.8642 18.6642 11.45 18.25C11.0358 17.8358 11.0358 17.1642 11.45 16.75L15.6343 12.5657C15.9467 12.2533 15.9467 11.7467 15.6343 11.4343Z" fill="currentColor"/>
                            </svg>
                        </span>
                        <h5 class="fs-7 ml-2">PLANILLA DIGITAL</h5>
                    </div>
                    <div style="background-color: #293249; height:4px" class="separator my-1"></div>
                </div>
            </div>
        </div>
        <br>

        <div class="row">
            <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                <div class="card no-border shadow">
                    <div class="card-body">
                        <div class="table-responsive scroll-table">
                            <table id="muestrasRecepcion" class="table table-row-bordered text-center table-hover nowrap compact  gy-2 mb-5">
                                <thead class="azul-tabla text-white">
                                    <tr  class="fw-bold fs-7 text-center">
                                        <td class="text-center border px-2">Temporada</td>
                                        <td class="text-center border px-2">Código</td>
                                        <td class="text-center border px-2">Exportadora</td>
                                        <td class="text-center border px-2">Productor</td>
                                        <td class="text-center border px-2">Campo</td>
                                        <td class="text-center border px-2">CSG</td>
                                        <td class="text-center border px-2">Especie</td>
                                        <td class="text-center border px-2">Variedad</td>
                                        <td class="text-center border px-2">Fecha Inicio Secador</td>
                                        <td class="text-center border px-2">Fecha Término Secador</td>
                                        <td class="text-center border px-2">Fecha Inspección</td>
                                        <td class="text-center border px-2">Lote Seco</td>
                                        <td class="text-center border px-2">N° Secador</td>
                                        <td class="text-center border px-2">Planta</td>
                                        <td class="text-center border px-2">Inspector</td>
                                        <td class="text-center border px-2">Frutos Muestra</td>
                                        <td class="text-center border px-2">Peso Muestra</td>
                                        <td class="text-center border px-2">Peso Muestra Cal.</td>

                                        <!--EXTERNOS-->
                                        <th class="text-center border px-2">Casco Abierto (Open shell) (%)</th>
                                        <th class="text-center border px-2">Nuez Quebrada (Broken walnut) (%)</th>
                                        <th class="text-center border px-2">Nuez Trizada (Cracked walnut) (%)</th>
                                        <th class="text-center border px-2">Nuez Partida (Split walnut) (%)</th>
                                        <th class="text-center border px-2">Pelón Adherido (Adhering hull presence) (%)</th>
                                        <th class="text-center border px-2">Manchas Leves (Slight stains) (%)</th>
                                        <th class="text-center border px-2">Manchas Graves (Serius stains) (%)</th>
                                        <th class="text-center border px-2">Cáscara Imperfecta (Imperfect shell) (%)</th>
                                        <th class="text-center border px-2">Mancha Dorada Leve (Slight stain golden) (%)</th>
                                        <th class="text-center border px-2">Mancha Dorada Severa (Serius stain golden) (%)</th>
                                        <th class="text-center border px-2">Otros Defectos (Other defects) (%)</th>
                                        <th class="text-center border px-2">Cáscara Sana (Healthy shell) (%)</th>
                                        <th class="text-center border px-2">Total Externos</th>
                                        <th class="text-center border px-2">Nota Externos</th>


                                        <!--INTERNOS-->
                                        <th class="text-center border px-2">Daño Insectos (Insects damage) (%)</th>
                                        <th class="text-center border px-2">Hongo Activo (Active fungus) (%)</th>
                                        <th class="text-center border px-2">Hongo Inactivo (Inactive fungus) (%)</th>
                                        <th class="text-center border px-2">Resecas Leves (Slight shriveling) (%)</th>
                                        <th class="text-center border px-2">Resecas Graves (Slight shriveling) (%)</th>
                                        <th class="text-center border px-2">Manchas Leves (Slight stains) (%)</th>
                                        <th class="text-center border px-2">Manchas Graves (Serius stains) (%)</th>
                                        <th class="text-center border px-2">Vanas (Empty nuts) (%)</th>
                                        <th class="text-center border px-2">Mancha Naranja (Orange spot) (%)</th>
                                        <th class="text-center border px-2">Rancidez (Rancidity) (%)</th>
                                        <th class="text-center border px-2">Membrana Adherida (attached membrane) (%)</th>
                                        <th class="text-center border px-2">Otros (Other defects) (%)</th>
                                        <th class="text-center border px-2">Semilla Sana (Healthy seed) (%)</th>
                                        <th class="text-center border px-2">Total Internos (%)</th>
                                        <th class="text-center border px-2">Nota Internos</th>

                                        <!--Calibres-->
                                        <th class="text-center border px-2">Precalibre (%)</th>
                                        <th class="text-center border px-2">Cal < 26 (%)</th>
                                        <th class="text-center border px-2">Cal 26-28 (%)</th>
                                        <th class="text-center border px-2">Cal 28-30 (%)</th>
                                        <th class="text-center border px-2">Cal 30-32 (%)</th>
                                        <th class="text-center border px-2">Cal 32-34 (%)</th>
                                        <th class="text-center border px-2">Cal 34-36 (%)</th>
                                        <th class="text-center border px-2">Cal > 36 (%)</th>

                                         <!--Colores-->
                                        <th class="text-center border px-2">Extra Light (%)</th>
                                        <th class="text-center border px-2">Light (%)</th>
                                        <th class="text-center border px-2">Light Ambar (%)</th>
                                        <th class="text-center border px-2">Ambar (%)</th>
                                        <th class="text-center border px-2">Amarillas (%)</th>

                                        <!--Rendimiento-->
                                        <th class="text-center border px-2">Rendimiento (%)</th>
                                    </tr>
                                </thead>
                                <tbody class="fs-7 text-center gy-4">
                                    <tr>
                                        <td>{{ $recepciones->temporada }}</td>
                                        <td>{{ $recepciones->codigo }}{{ $recepciones->id }}</td>
                                        <td>{{ $recepciones->Exportadora->nombre }}</td>
                                        <td>{{ $recepciones->Productor->razon_social }}</td>
                                        <td>{{ $recepciones->campo }}</td>
                                        <td>{{ $recepciones->csg }}</td>
                                        <td>{{ $recepciones->Especie->nombre }}</td>
                                        <td>{{ $recepciones->Variedad->nombre }}</td>
                                        <td>@if($recepciones->fecha_inicio_secador != "") {{ $recepciones->fecha_inicio_secador->format('d-m-Y') }} @endif</td>
                                        <td>@if($recepciones->fecha_termino_secador != "") {{ $recepciones->fecha_termino_secador->format('d-m-Y') }} @endif</td>
                                        <td>@if($recepciones->fecha_inspeccion != "") {{ $recepciones->fecha_inspeccion->format('d-m-Y') }} @endif</td>
                                        <td>{{ $recepciones->lote_seco }}</td>
                                        <td>{{ $recepciones->numero_secador }}</td>
                                        <td>{{ $recepciones->planta }}</td>
                                        <td>{{ $recepciones->inspector }}</td>
                                        <td>{{ $muestraFisrt->frutos_muestras }}</td>
                                        <td>{{ $muestraFisrt->peso_muestra }}</td>
                                        <td>{{ $muestraFisrt->peso_muestra_calibres }}</td>


                                        <!--Externos-->
                                        <td>{{ $muestraFisrt->casco_abierto_externo_porcent }}</td>
                                        <td>{{ $muestraFisrt->nuez_quebrada_externo_porcent }}</td>
                                        <td>{{ $muestraFisrt->nuez_trizada_externo_porcent }}</td>
                                        <td>{{ $muestraFisrt->nuez_partida_externo_porcent }}</td>
                                        <td>{{ $muestraFisrt->pelon_adherido_externo_porcent }}</td>
                                        <td>{{ $muestraFisrt->machas_leves_externo_porcent }}</td>
                                        <td>{{ $muestraFisrt->manchas_graves_externo_porcent }}</td>
                                        <td>{{ $muestraFisrt->cascara_imperfecta_externo_porcent }}</td>
                                        <td>{{ $muestraFisrt->mancha_dorada_leve_externo_porcent }}</td>
                                        <td>{{ $muestraFisrt->mancha_dorada_severo_externo_porcent }}</td>
                                        <td>{{ $muestraFisrt->otros_externo_porcent }}</td>
                                        <td>{{ $muestraFisrt->cascara_sana_externo_porcent }}</td>
                                        <td>{{ $muestraFisrt->total_extrenos_porcent }}</td>
                                        <td>{{ $muestraFisrt->nota_externos }}</td>

                                       <!--Externos-->
                                       <td>{{ $muestraFisrt->dano_insectos_interno_porcent }}</td>
                                       <td>{{ $muestraFisrt->hongo_activo_interno_porcent }}</td>
                                       <td>{{ $muestraFisrt->hongo_inactivo_interno_porcent }}</td>
                                       <td>{{ $muestraFisrt->resecas_leves_interno_porcent }}</td>
                                       <td>{{ $muestraFisrt->resecas_graves_interno_porcent }}</td>
                                       <td>{{ $muestraFisrt->manchas_leves_interno_porcent }}</td>
                                       <td>{{ $muestraFisrt->manchas_graves_interno_porcent }}</td>
                                       <td>{{ $muestraFisrt->vanas_interno_porcent }}</td>
                                       <td>{{ $muestraFisrt->mancha_naranja_interno_porcent }}</td>
                                       <td>{{ $muestraFisrt->rancidez_interno_porcent }}</td>
                                       <td>{{ $muestraFisrt->membrana_adherida_interno_porcent }}</td>
                                       <td>{{ $muestraFisrt->otros_interno_porcent }}</td>
                                       <td>{{ $muestraFisrt->semilla_sana_interno_porcent }}</td>
                                       <td>{{ $muestraFisrt->total_internos_porcent }}</td>
                                       <td>{{ $muestraFisrt->nota_internos }}</td>

                                       <!--Calibres-->
                                       <td>{{ $muestraFisrt->precalibre_porcent }}</td>
                                       <td>{{ $muestraFisrt->cal_menor_26_porcent }}</td>
                                       <td>{{ $muestraFisrt->cal_26_28_porcent }}</td>
                                       <td>{{ $muestraFisrt->cal_28_30_porcent }}</td>
                                       <td>{{ $muestraFisrt->cal_30_32_porcent }}</td>
                                       <td>{{ $muestraFisrt->cal_32_34_porcent }}</td>
                                       <td>{{ $muestraFisrt->cal_34_36_porcent }}</td>
                                       <td>{{ $muestraFisrt->cal_mayor_36_porcent }}</td>

                                        <!--Colores-->
                                       <td>{{ $muestraFisrt->extra_light_porcent }}</td>
                                       <td>{{ $muestraFisrt->light_porcent }}</td>
                                       <td>{{ $muestraFisrt->light_ambar_porcent }}</td>
                                       <td>{{ $muestraFisrt->ambar_porcent }}</td>
                                       <td>{{ $muestraFisrt->amarillas_porcent }}</td>

                                       <!--Rendimiento-->
                                       <td>{{ $muestraFisrt->rendimiento_porcent }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<br>





<!--Input Hidden Graficos-->

<!--Calibres-->
<input type="hidden" id="precalibre_porcent" value="{{ $muestraFisrt->precalibre_porcent }}">
<input type="hidden" id="cal_menor_26_porcent" value="{{ $muestraFisrt->cal_menor_26_porcent }}">
<input type="hidden" id="cal_26_28_porcent" value="{{ $muestraFisrt->cal_26_28_porcent }}">
<input type="hidden" id="cal_28_30_porcent" value="{{ $muestraFisrt->cal_28_30_porcent }}">
<input type="hidden" id="cal_30_32_porcent" value="{{ $muestraFisrt->cal_30_32_porcent }}">
<input type="hidden" id="cal_32_34_porcent" value="{{ $muestraFisrt->cal_32_34_porcent }}">
<input type="hidden" id="cal_34_36_porcent" value="{{ $muestraFisrt->cal_34_36_porcent }}">
<input type="hidden" id="cal_mayor_36_porcent" value="{{ $muestraFisrt->cal_mayor_36_porcent }}">

<!--Colores-->
<input type="hidden" id="extra_light_porcent" value="{{ $muestraFisrt->extra_light_porcent }}">
<input type="hidden" id="light_porcent" value="{{ $muestraFisrt->light_porcent }}">
<input type="hidden" id="light_ambar_porcent" value="{{ $muestraFisrt->light_ambar_porcent }}">
<input type="hidden" id="ambar_porcent" value="{{ $muestraFisrt->ambar_porcent }}">
<input type="hidden" id="amarillas_porcent" value="{{ $muestraFisrt->amarillas_porcent }}">



<!--Pre Embarques-->
<input type="hidden" id="pre_embarque" value="0">

@endsection

@section('js')

<!--Js Graficos-->
<script src="{{ asset('js/Nueces/InformeRecepcionNueces.js') }}"></script>

<script>
    AOS.init();
</script>

<script>
    $(function(){
     $('.circlechart').circlechart();
    });

</script>



@endsection

