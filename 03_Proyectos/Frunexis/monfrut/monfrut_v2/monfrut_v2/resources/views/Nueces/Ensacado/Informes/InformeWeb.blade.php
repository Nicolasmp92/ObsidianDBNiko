@extends('plantillas.Informes')
@section('content')


<style>
    .progress{
    animation: progress 2s ease-in-out forwards;
    }

    @keyframes progress {
    0%{
        width: 0;
        opacity: 1;
    }
    100%{
        opacity: 1;
    }
    }


    #containerGraficPesos{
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
                        <h3 class="text-white fs-5">PROCESO ENSACADO DE {{ Str::upper($procesos->especie) }}</h3>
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
                        <div><h4 class="text-uppercase fs-7">{{ $procesos->productor }}</h4></div>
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
                        <div><h4 class="text-uppercase fs-7">{{ $procesos->variedad }}</h4></div>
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
                        <div><h4 class="text-uppercase fs-7">{{ $procesos->exportadora }}</h4></div>
                        <div><h6 class="text-muted fs-8">EXPORTADOR</h6></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!--Nav Muestras-->
<section class="mx-2 mt-3">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                <ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-5 fw-bold mb-3">

                    @foreach ($embalajes as $emb)
                        <li class="nav-item">
                            @if (Request::url() == url('Nueces/Ensacado/InformeWeb', ['url' => $procesos->url, 'muestra' => $emb->numero ]) )
                                <a class="nav-link text-active-primary ml-2 me-6 active fs-7"  href="{{ url('Nueces/Ensacado/InformeWeb', ['url' => $procesos->url, 'muestra' => $emb->numero ])  }}"> {{ Str::upper($emb->embalaje) }}</a>
                                @else
                                <a class="nav-link text-active-primary ml-2 me-6 fs-7" href="{{ url('Nueces/Ensacado/InformeWeb', ['url' => $procesos->url, 'muestra' => $emb->numero ])  }}">{{ Str::upper($emb->embalaje) }}</a>
                            @endif
                        </li>
                    @endforeach

                    <li class="nav-item">
                        @if (Request::url() == route('nueces.ensacado.informeDescarte', $procesos->url) )
                            <a class="nav-link text-active-primary ml-2 me-6 active fs-7"  href="{{ route('nueces.ensacado.informeDescarte', $procesos->url)  }}">DESCARTE</a>
                            @else
                            <a class="nav-link text-active-primary ml-2 me-6 fs-7" href="{{ route('nueces.ensacado.informeDescarte', $procesos->url)  }}">DESCARTE</a>
                        @endif
                    </li>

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

            <div class="col-12 col-md-12 col-lg-12 col-xl-4 mb-3">

                <div style="padding-top: 2px; padding-bottom: 2px;" class="card no-border shadow">
                    <div class="card-body">

                        <div class="row">
                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-3">


                                <!--Nota-->
                                <div class="text-center">
                                    <div class="d-flex justify-content-center">
                                        <div  class="text-gray-800 text-hover-primary fs-7 fw-bold">NOTA INSPECCION</div>
                                    </div>

                                    <div class="d-flex justify-content-center pt-5">

                                         <!--Nota Muestra-->
                                         <div class="fw-bold text-center">
                                            @if ($embalajeSelect->nota_muestra == 'A')
                                                <div style="font-size: 45px; color: #007000">{{ $embalajeSelect->nota_muestra }}</div>
                                            @elseif($embalajeSelect->nota_muestra == 'B')
                                                <div style="font-size: 45px; color: #f6d547">{{ $embalajeSelect->nota_muestra }}</div>
                                            @elseif($embalajeSelect->nota_muestra == 'C')
                                                <div style="font-size: 45px; color: #de5c1c">{{ $embalajeSelect->nota_muestra }}</div>
                                            @elseif($embalajeSelect->nota_muestra == '')
                                                <div style="font-size: 45px; color: #007000">A</div>
                                            @endif
                                        </div>
                                    </div>

                                    @if ($embalajeSelect->nota_muestra != '')
                                        <div class="mt-3">
                                            <div><h3 class="fs-8">{{ $embalajeSelect->causal_muestra }}</h3></div>
                                            <div><h3 class="fs-9 text-muted">CAUSA NOTA</h3></div>
                                        </div>
                                        @else
                                        <div class="mt-3">
                                            <div><h3 class="fs-8">NOTA ALTA</h3></div>
                                            <div><h3 class="fs-9 text-muted">CAUSA NOTA</h3></div>
                                        </div>
                                    @endif
                                </div>
                                <br>

                                <div>
                                    <div class="border text-center border-dashed border-primary py-4 rounded w-auto w-md-475px w-lg-475px w-xl-auto mx-auto">
                                        <div><h3 class="fs-7">EMBALAJE</h3></div>
                                        <div class="mt-5"><h3 class="fs-5">{{ $embalajeSelect->embalaje }}</h3></div>
                                    </div>
                                </div>

                                <!--Descargar PDF-->
                                <section class="d-flex justify-content-center mt-10">
                                    <a href="{{ url('Nueces/Ensacado/PDFInforme', ['url' => $procesos->url, 'muestra' => $embalajeSelect->numero ]) }}" target="_blank">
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

            <div class="col-12 col-md-12 col-lg-12 col-xl-8 mb-3">
                <div style="padding-top: 16px; padding-bottom: 16px;" class="card no-border shadow">
                    <div class="card-body">

                        <div class="row pt-7 pb-3">
                            <!--Información General-->
                            <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">N° PROCESO</h5></div>
                                    <div><h5 class="fs-8">{{ $procesos->proceso }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-7"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">CODIGO</h5></div>
                                    <div><h5 class="fs-8">{{ $procesos->codigo }}{{ $procesos->id }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-7"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">PRODUCTOR</h5></div>
                                    <div><h5 class="fs-8">{{ $procesos->Productor->razon_social }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-7"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">CAMPO/PREDIO</h5></div>
                                    <div><h5 class="fs-8">{{ $procesos->campo }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-7"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">CSG</h5></div>
                                    <div><h5 class="fs-8">{{ $procesos->csg }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-7"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">TEMPORADA</h5></div>
                                    <div><h5 class="fs-8">{{ $procesos->temporada }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-4"></div>
                                <br>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">ESPECIE</h5></div>
                                    <div><h5 class="fs-8">{{ $procesos->Especie->nombre }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-7"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">VARIEDAD</h5></div>
                                    <div><h5 class="fs-8">{{ $procesos->Variedad->nombre }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-7"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">FECHA PROCESO</h5></div>
                                    <div><h5 class="fs-8">{{ $procesos->fecha_proceso->format('d-m-Y') }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-7"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">PLANTA</h5></div>
                                    <div><h5 class="fs-8">{{ $procesos->planta }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-7"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">INSPECTOR</h5></div>
                                    <div><h5 class="fs-8">{{ $procesos->inspector }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-7"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">TURNO</h5></div>
                                    <div><h5 class="fs-8">{{ $procesos->turno }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-4"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!--DEFECTOS EXTERNOS-->
<section class="mt-10">
    <div class="container-fluid">
        <div class="row">

            <!--DEFECTOS-->
            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-3">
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
                                <h5 class="fs-7 ml-2">DEFECTOS EXTERNOS</h5>
                            </div>
                            <div style="background-color: #293249; height:4px" class="separator my-1"></div>
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    @if ($SumaDefectos > 0)
                        @foreach ($DefectsCriticalPoints as $defect=>$porcent)
                            @if ($porcent == 0.0)
                            @else
                                <div class="col-12 col-md-6 col-lg-4 col-xl-4 mb-3">
                                    <div class="card shadow no-border">
                                        <div class="">

                                            <div class="d-flex justify-content-between d-flex align-items-center">
                                                <div class="pl-3">
                                                    <h5 class="fs-7 mb-3">{{ Str::upper($defect) }}</h5>

                                                    @foreach ($nombreInglesDefectos as $defect_2=>$defectoIngles)
                                                        @if($defect_2 == $defect)
                                                        <h5 class="fs-8 text-muted">{{ Str::upper($defectoIngles) }}</h5>
                                                        @endif
                                                   @endforeach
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




@if ($analisisSemillasCount > 0)

    <!--Rendimientos y Colores-->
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
                            <h5 class="fs-7 ml-2">ANALISIS DE SEMILLAS</h5>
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
                                                <h5 class="ml-3 fs-7">GRAFICA DE RENDIMIENTO</h5>
                                            </div>

                                            <div style="width: 80%" class="separator separator-dotted border-secondary"></div>
                                        </div>
                                    </div>

                                    <section class="mt-3">
                                        <figure class="highcharts-figure">
                                            <div id="graficaRendimientosSemillas"></div>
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
                                            <div id="graficaColoresSemillas"></div>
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


    <!--DEFECTOS SEMILLAS-->
    <section class="mt-10">
        <div class="container-fluid">
            <div class="row">

                <!--DEFECTOS-->
                <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-3">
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
                                    <h5 class="fs-7 ml-2">DEFECTOS SEMILLAS</h5>
                                </div>
                                <div style="background-color: #293249; height:4px" class="separator my-1"></div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        @if ($SumaDefectosSemillas > 0)
                            @foreach ($DefectsCriticalPointsSemillas as $defect=>$porcent)
                                @if ($porcent == 0.0)
                                @else
                                    <div class="col-12 col-md-6 col-lg-4 col-xl-4 mb-3">
                                        <div class="card shadow no-border">
                                            <div class="">

                                                <div class="d-flex justify-content-between d-flex align-items-center">
                                                    <div class="pl-3">
                                                        <h5 class="fs-7 mb-3">{{ Str::upper($defect) }}</h5>

                                                        @foreach ($nombreInglesDefectosSemillas as $defect_2=>$defectoIngles)
                                                            @if($defect_2 == $defect)
                                                            <h5 class="fs-8 text-muted">{{ Str::upper($defectoIngles) }}</h5>
                                                            @endif
                                                       @endforeach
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
                            <h5 class="fs-7 ml-2">PLANILLA DIGITAL ANALISIS DE SEMILLAS</h5>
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

                            <div class="row">
                                <div class="col-6 col-sm-12 col-md-12 col-lg-12 col-xl-12 mb-4 d-flex justify-content-center">

                                    <div class="text-center">

                                        <div class="d-flex justify-content-center d-flex align-items-center">

                                            <div class="fw-bold text-center animate__animated animate__fadeInUp">
                                                @if ($embalajeSelect->calificacion_semillas == 'A')
                                                    <div style="font-size: 45px; color: #007000">{{ $embalajeSelect->calificacion_semillas }}</div>
                                                    <div><h3 class="fs-9 text-muted">NOTA SEMILLA</h3></div>
                                                @elseif($embalajeSelect->calificacion_semillas == 'C')
                                                    <div style="font-size: 45px; color: #de5c1c">{{ $embalajeSelect->calificacion_semillas }}</div>
                                                    <div><h3 class="fs-9 text-muted">NOTA SEMILLA</h3></div>
                                                @elseif($embalajeSelect->calificacion_semillas == '')
                                                    <div style="font-size: 45px; color: #007000">A</div>
                                                    <div><h3 class="fs-9 text-muted">NOTA SEMILLA</h3></div>
                                                @endif
                                            </div>


                                            @if ($embalajeSelect->calificacion_semillas != '')
                                                <div class="mt-3 ms-5">
                                                    <div><h3 class="fs-8">{{ $embalajeSelect->causal_calificacion_semillas }}</h3></div>
                                                    <div><h3 class="fs-9 text-muted">CAUSA NOTA</h3></div>
                                                </div>
                                            @endif

                                        </div>
                                    </div>
                                  </div>
                               </div>

                            <div class="scroll-table">
                                <table id="informes-1" class="table table-row-bordered text-center table-responsive table-hover nowrap compact  gy-2 mb-5">
                                    <thead class="azul-tabla text-white">
                                        <tr  class="fw-bold fs-7 text-center">

                                            <th class="border"></th>
                                            <th class="border">Lote</th>
                                            <th class="border">Hora</th>
                                            <th class="border">Peso Muestra (Gr)</th>
                                            <th class="border">N° Frutos</th>
                                            <th class="border">Salida</th>
                                            <th class="border">Cáscara (%)</th>
                                            <th class="border">Semilla (%)</th>
                                            <th class="border">Merma (%)</th>
                                            <th class="border">Total (%)</th>

                                            <!--Defectos-->
                                            <th class="border">Daño Insectos (%)</th>
                                            <th class="border">Hongo Activo (%)</th>
                                            <th class="border">Hongo Inactivo (%)</th>
                                            <th class="border">Resecas Leves (%)</th>
                                            <th class="border">Resecas Graves (%)</th>
                                            <th class="border">Vanas (%)</th>
                                            <th class="border">Manchas Leves (%)</th>
                                            <th class="border">Manchas Graves (%)</th>
                                            <th class="border">Mancha Naranja (%)</th>
                                            <th class="border">Rancidez (%)</th>
                                            <th class="border">Membrana Adherida (%)</th>
                                            <th class="border">Total Defectos (%)</th>

                                            <!--Colores-->
                                            <th class="border">Extra Light (%)</th>
                                            <th class="border">Light (%)</th>
                                            <th class="border">Light Ámbar (%)</th>
                                            <th class="border">Ámbar (%)</th>
                                            <th class="border">Amarillas (%)</th>
                                            <th class="border">Total Color (%)</th>
                                            <th class="border">Observaciones</th>

                                    </thead>
                                    <tbody class="fs-7 text-center gy-4">
                                        @foreach ($analisisSemillasGet as $item)
                                            <tr>
                                                <td><span style="display: none">{{ $item->id }}</span></td>
                                                <td>{{ $item->lote }}</td>
                                                <td>{{ $item->hora }}</td>
                                                <td>{{ number_format($item->peso_muestra) }}</td>
                                                <td>{{ number_format($item->numero_frutos) }}</td>
                                                <td>{{ $item->numero_salida }}</td>
                                                <td>{{ $item->peso_cascara_porcent }}</td>
                                                <td>{{ $item->peso_semilla_porcent }}</td>
                                                <td>{{ $item->peso_merma_porcent }}</td>
                                                <td>{{ $item->peso_total_porcent }}</td>

                                                <!--Defectos-->
                                                <td>{{ $item->dano_insectos_porcent }}</td>
                                                <td>{{ $item->hongo_activo_porcent }}</td>
                                                <td>{{ $item->hongo_inactivo_porcent }}</td>
                                                <td>{{ $item->resecas_leves_porcent }}</td>
                                                <td>{{ $item->resecas_graves_porcent }}</td>
                                                <td>{{ $item->vanas_porcent }}</td>
                                                <td>{{ $item->manchas_leves_semilla_porcent }}</td>
                                                <td>{{ $item->manchas_graves_porcent }}</td>
                                                <td>{{ $item->mancha_naranja_porcent }}</td>
                                                <td>{{ $item->rancidez_porcent }}</td>
                                                <td>{{ $item->membrana_adherida_porcent }}</td>
                                                <td>{{ $item->total_defectos_porcent }}</td>

                                                <!--Colores-->
                                                <td>{{ $item->extra_light_porcent }}</td>
                                                <td>{{ $item->light_porcent }}</td>
                                                <td>{{ $item->light_ambar_porcent }}</td>
                                                <td>{{ $item->ambar_porcent }}</td>
                                                <td>{{ $item->amarillas_porcent }}</td>
                                                <td>{{ $item->total_colores_porcent }}</td>
                                                <td>{{ $item->observaciones }}</td>
                                            </tr>
                                        @endforeach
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

@endif



<!--INSPECCION DE PESOS-->
@if ($pesosEnvasesCount > 0)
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
                            <h5 class="fs-7 ml-2">INSPECCION DE PESOS</h5>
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

                            <div class="row">
                                <div class="col-12 col-md-12 col-lg-12 col-xl-8 mb-4">

                                    <div class="table-responsive">
                                        <table id="Generic-5"  class="table table-row-bordered text-center table-hover border  nowrap compact  gy-1 mb-5">
                                            <thead  class="azul-tabla text-white">
                                                <tr  class="fw-bold fs-7 text-center">
                                                    <th class="border text-center px-2"></th>
                                                    <th class="border text-center px-2">Hora</th>
                                                    <th class="border text-center px-2">Embalaje</th>
                                                    <th class="border text-center px-2">T. Envase</th>
                                                    <th class="border text-center px-2">% Aceptado</th>
                                                    <th class="border text-center px-2">Peso MÍN</th>
                                                    <th class="border text-center px-2">Peso 1</th>
                                                    <th class="border text-center px-2">Peso 2</th>
                                                    <th class="border text-center px-2">Peso 3</th>
                                                    <th class="border text-center px-2">Peso 4</th>
                                                    <th class="border text-center px-2">Peso 5</th>
                                                    <th class="border text-center px-2">Peso 6</th>
                                                    <th class="border text-center px-2">Peso 7</th>
                                                    <th class="border text-center px-2">Peso 8</th>
                                                    <th class="border text-center px-2">Peso 9</th>
                                                    <th class="border text-center px-2">Peso 10</th>
                                                    <th class="border text-center px-2">Observaciones</th>
                                                </tr>
                                            </thead>
                                            <tbody class="fs-7 text-center">
                                                @foreach ($pesosEnvases as $item)
                                                    <tr>
                                                        <!--Info General-->
                                                        <td><span style="display: none">{{ $item->id }}</span></td>
                                                        <td>{{ $item->hora }}</td>
                                                        <td>{{ $item->embalaje }}</td>
                                                        <td>{{ $item->tipo_envase }}</td>
                                                        <td><b>{{ $item->aceptado_porcent }}</b></td>
                                                        <td>{{ $item->peso_min }}</td>
                                                        <td>@if($item->peso_1  > 0) @if($item->peso_min > $item->peso_1 ) <span class="text-danger"><b>{{ number_format($item->peso_1) }}</b></span> @else {{ number_format($item->peso_1) }} @endif @endif </td>
                                                        <td>@if($item->peso_2  > 0) @if($item->peso_min > $item->peso_2 ) <span class="text-danger"><b>{{ number_format($item->peso_2) }}</b></span> @else {{ number_format($item->peso_2) }} @endif @endif </td>
                                                        <td>@if($item->peso_3  > 0) @if($item->peso_min > $item->peso_3 ) <span class="text-danger"><b>{{ number_format($item->peso_3) }}</b></span> @else {{ number_format($item->peso_3) }} @endif @endif </td>
                                                        <td>@if($item->peso_4  > 0) @if($item->peso_min > $item->peso_4 ) <span class="text-danger"><b>{{ number_format($item->peso_4) }}</b></span> @else {{ number_format($item->peso_4) }} @endif @endif </td>
                                                        <td>@if($item->peso_5  > 0) @if($item->peso_min > $item->peso_5 ) <span class="text-danger"><b>{{ number_format($item->peso_5) }}</b></span> @else {{ number_format($item->peso_5) }} @endif @endif </td>
                                                        <td>@if($item->peso_6  > 0) @if($item->peso_min > $item->peso_6 ) <span class="text-danger"><b>{{ number_format($item->peso_6) }}</b></span> @else {{ number_format($item->peso_6) }} @endif @endif </td>
                                                        <td>@if($item->peso_7  > 0) @if($item->peso_min > $item->peso_7 ) <span class="text-danger"><b>{{ number_format($item->peso_7) }}</b></span> @else {{ number_format($item->peso_7) }} @endif @endif </td>
                                                        <td>@if($item->peso_8  > 0) @if($item->peso_min > $item->peso_8 ) <span class="text-danger"><b>{{ number_format($item->peso_8) }}</b></span> @else {{ number_format($item->peso_8) }} @endif @endif </td>
                                                        <td>@if($item->peso_9  > 0) @if($item->peso_min > $item->peso_9 ) <span class="text-danger"><b>{{ number_format($item->peso_9) }}</b></span> @else {{ number_format($item->peso_9) }} @endif @endif </td>
                                                        <td>@if($item->peso_10 > 0) @if($item->peso_min > $item->peso_10) <span class="text-danger"><b>{{ number_format($item->peso_10) }}</b></span> @else {{ number_format($item->peso_10) }} @endif @endif </td>
                                                        <td>{{ $item->observaciones }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                </div>

                                <div class="col-12 col-md-12 col-lg-12 col-xl-4 mb-4">
                                    <figure class="highcharts-figure">
                                        <div id="containerGraficPesos"></div>
                                    </figure>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <br>
@endif




<!--Observaciones y Notas-->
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
                        <h5 class="fs-7 ml-2">OBSERVACIONES Y NOTAS</h5>
                    </div>
                    <div style="background-color: #293249; height:4px" class="separator my-1"></div>
                </div>
            </div>
        </div>

        <div class="card no-border shadow">
            <div class="card-body">
                <div class="row">


                   <div class="col-12 col-md-12 col-lg-12 col-xl-8 mb-5">

                    <div class="row">
                        @if ($procesos->observaciones != "")
                            <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-3">
                                <section class="mt-3">
                                    <h3 class="fs-7">{!! $procesos->observaciones !!}</h3>
                                </section>
                            </div>
                        @endif

                        <div class="col-12  @if ($procesos->observaciones != "") col-md-4 col-lg-4 col-xl-4 @else col-md-6 col-lg-6 col-xl-6 @endif mb-3">
                            <div class="d-flex">
                                <span class="svg-icon svg-icon-5 svg-icon-success">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path opacity="0.5" d="M9.63433 11.4343L5.45001 7.25C5.0358 6.83579 5.0358 6.16421 5.45001 5.75C5.86423 5.33579 6.5358 5.33579 6.95001 5.75L12.4929 11.2929C12.8834 11.6834 12.8834 12.3166 12.4929 12.7071L6.95001 18.25C6.5358 18.6642 5.86423 18.6642 5.45001 18.25C5.0358 17.8358 5.0358 17.1642 5.45001 16.75L9.63433 12.5657C9.94675 12.2533 9.94675 11.7467 9.63433 11.4343Z" fill="currentColor"/>
                                    <path d="M15.6343 11.4343L11.45 7.25C11.0358 6.83579 11.0358 6.16421 11.45 5.75C11.8642 5.33579 12.5358 5.33579 12.95 5.75L18.4929 11.2929C18.8834 11.6834 18.8834 12.3166 18.4929 12.7071L12.95 18.25C12.5358 18.6642 11.8642 18.6642 11.45 18.25C11.0358 17.8358 11.0358 17.1642 11.45 16.75L15.6343 12.5657C15.9467 12.2533 15.9467 11.7467 15.6343 11.4343Z" fill="currentColor"/>
                                    </svg>
                                </span>
                                <h5 class="fs-8 ml-2">DEFECTOS EXTERNOS | {{ Str::upper($embalajeSelect->embalaje) }}</h5>
                           </div>
                           <div class="separator separator-dotted border-secondary"></div>

                           <div class="row mt-5">
                                <!--Condición-->
                                <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                                    @foreach ($AllDefectos as $defect=>$porcent)
                                        @if ($porcent == 0.0)
                                        @else
                                        <div class="d-flex justify-content-between mb-1">
                                            <div><h5 class="fs-8">{{ Str::upper($defect, 20 ) }}</h5></div>
                                            <div><h5 class="fs-7">{{ number_format($porcent, 1) }}%</h5></div>
                                        </div>
                                        @endif
                                    @endforeach
                                </div>
                           </div>
                        </div>

                        <div class="col-12  @if ($procesos->observaciones != "") col-md-4 col-lg-4 col-xl-4 @else col-md-6 col-lg-6 col-xl-6 @endif mb-3">
                            <div class="d-flex">
                                <span class="svg-icon svg-icon-5 svg-icon-success">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path opacity="0.5" d="M9.63433 11.4343L5.45001 7.25C5.0358 6.83579 5.0358 6.16421 5.45001 5.75C5.86423 5.33579 6.5358 5.33579 6.95001 5.75L12.4929 11.2929C12.8834 11.6834 12.8834 12.3166 12.4929 12.7071L6.95001 18.25C6.5358 18.6642 5.86423 18.6642 5.45001 18.25C5.0358 17.8358 5.0358 17.1642 5.45001 16.75L9.63433 12.5657C9.94675 12.2533 9.94675 11.7467 9.63433 11.4343Z" fill="currentColor"/>
                                    <path d="M15.6343 11.4343L11.45 7.25C11.0358 6.83579 11.0358 6.16421 11.45 5.75C11.8642 5.33579 12.5358 5.33579 12.95 5.75L18.4929 11.2929C18.8834 11.6834 18.8834 12.3166 18.4929 12.7071L12.95 18.25C12.5358 18.6642 11.8642 18.6642 11.45 18.25C11.0358 17.8358 11.0358 17.1642 11.45 16.75L15.6343 12.5657C15.9467 12.2533 15.9467 11.7467 15.6343 11.4343Z" fill="currentColor"/>
                                    </svg>
                                </span>
                                <h5 class="fs-8 ml-2">DEFECTOS SEMILLA | {{ Str::upper($embalajeSelect->embalaje) }}</h5>
                           </div>
                           <div class="separator separator-dotted border-secondary"></div>

                           <div class="row mt-5">
                                <!--Condición-->
                                <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                                    @foreach ($AllDefectosSemillas as $defect=>$porcent)
                                        @if ($porcent == 0.0)
                                        @else
                                        <div class="d-flex justify-content-between mb-1">
                                            <div><h5 class="fs-8">{{ Str::upper($defect, 20 ) }}</h5></div>
                                            <div><h5 class="fs-7">{{ number_format($porcent, 1) }}%</h5></div>
                                        </div>
                                        @endif
                                    @endforeach
                                </div>
                           </div>
                        </div>
                    </div>
                   </div>


                    <!--Notas-->
                    <div class="col-12 col-md-12 col-lg-12 col-xl-4 mb-3">
                       <div class="row">

                            <!--Calidad-->
                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-3">

                                <div class="d-flex">
                                    <span class="svg-icon svg-icon-5 svg-icon-success">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path opacity="0.5" d="M9.63433 11.4343L5.45001 7.25C5.0358 6.83579 5.0358 6.16421 5.45001 5.75C5.86423 5.33579 6.5358 5.33579 6.95001 5.75L12.4929 11.2929C12.8834 11.6834 12.8834 12.3166 12.4929 12.7071L6.95001 18.25C6.5358 18.6642 5.86423 18.6642 5.45001 18.25C5.0358 17.8358 5.0358 17.1642 5.45001 16.75L9.63433 12.5657C9.94675 12.2533 9.94675 11.7467 9.63433 11.4343Z" fill="currentColor"/>
                                        <path d="M15.6343 11.4343L11.45 7.25C11.0358 6.83579 11.0358 6.16421 11.45 5.75C11.8642 5.33579 12.5358 5.33579 12.95 5.75L18.4929 11.2929C18.8834 11.6834 18.8834 12.3166 18.4929 12.7071L12.95 18.25C12.5358 18.6642 11.8642 18.6642 11.45 18.25C11.0358 17.8358 11.0358 17.1642 11.45 16.75L15.6343 12.5657C15.9467 12.2533 15.9467 11.7467 15.6343 11.4343Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                    <h5 class="fs-8 ml-2">CALIFICACIONES EN MUESTRAS</h5>
                               </div>
                               <div style="width: 90%" class="separator separator-dotted border-secondary mb-5"></div>

                               <!--A-->
                                <div style="width: 90%; margin:auto" class="row mb-5 mt-3">
                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-between">
                                        <div><h5 style="color: #007000" class="fs-6">A</h5></div>
                                        <div><h5 class="fs-6">{{ number_format($PorACalidad, 1) }}%</h5></div>
                                    </div>
                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex">
                                        <div style="height: 10px" class="w-100 bg-white bg-light-secondary">
                                            <div style="height: 10px; width:{{ number_format($PorACalidad, 1) }}%; background-color:#007000" class="progress" role="progressbar"  aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                </div>
                                <!--B-->
                                <div style="width: 90%; margin:auto" class="row mb-5 mt-3">
                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-between">
                                        <div><h5 style="color: #f6d547" class="fs-6">B</h5></div>
                                        <div><h5 class="fs-6">{{ number_format($PorBCalidad, 1) }}%</h5></div>
                                    </div>
                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex">
                                        <div style="height: 10px" class="w-100 bg-white bg-light-secondary">
                                            <div style="height: 10px; width:{{ number_format($PorBCalidad, 1) }}%; background-color:#f6d547" class="progress" role="progressbar"  aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                </div>
                                <!--C-->
                                <div style="width: 90%; margin:auto" class="row mb-5 mt-3">
                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-between">
                                        <div><h5 style="color: #de5c1c" class="fs-6">C</h5></div>
                                        <div><h5 class="fs-6">{{ number_format($PorCCalidad, 1) }}%</h5></div>
                                    </div>
                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex">
                                        <div style="height: 10px" class="w-100 bg-white bg-light-secondary">
                                            <div style="height: 10px; width:{{ number_format($PorCCalidad, 1) }}%; background-color:#de5c1c" class="progress" role="progressbar"  aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                       </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



<!--Imágenes-->
@if ($imagenesCount > 0)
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
                    <div class="col-12 col-md-3 col-lg-3 col-xl-2 mb-5">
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
                        <div class="scroll-table">
                            <table id="muestrasInformes" class="table table-row-bordered table-responsive text-center table-hover nowrap compact  gy-2 mb-5">
                                <thead class="azul-tabla text-white">
                                    <tr  class="fw-bold fs-7 text-center">

                                        <td class="text-center border px-2">N° Proceso</td>
                                        <td class="text-center border px-2">Nota Muestra (%)</td>
                                        <td class="text-center border px-2">Código</td>
                                        <td class="text-center border px-2">Exportadora</td>
                                        <td class="text-center border px-2">Productor</td>
                                        <td class="text-center border px-2">Campo</td>
                                        <td class="text-center border px-2">CSG</td>
                                        <td class="text-center border px-2">Temporada</td>
                                        <td class="text-center border px-2">Especie</td>
                                        <td class="text-center border px-2">Variedad</td>
                                        <td class="text-center border px-2">Fecha Proceso</td>
                                        <td class="text-center border px-2">Planta</td>
                                        <td class="text-center border px-2">Fecha Inspección</td>
                                        <td class="text-center border px-2">Lote</td>
                                        <td class="text-center border px-2">Hora</td>
                                        <td class="text-center border px-2">Calibre</td>
                                        <td class="text-center border px-2">N° Frutos</td>
                                        <td class="text-center border px-2">Nota Apertura</td>
                                        <td class="text-center border px-2">Nota Embalaje</td>
                                        <td class="text-center border px-2">Etiqueta</td>
                                        <td class="text-center border px-2">N° Salida</td>
                                        <td class="text-center border px-2">Peso (Gr)</td>

                                        <!--Defectos-->
                                        <th class="text-center border px-2">Casco Abierto (%)</th>
                                        <th class="text-center border px-2">Nuez Quebrada (%)</th>
                                        <th class="text-center border px-2">Nuez Trizada (%)</th>
                                        <th class="text-center border px-2">Nuez Partida (%)</th>
                                        <th class="text-center border px-2">Mancha Leve (%)</th>
                                        <th class="text-center border px-2">Mancha Severa (%)</th>
                                        <th class="text-center border px-2">Pelón Adherido (%)</th>
                                        <th class="text-center border px-2">Cáscara Imperfecta (%)</th>
                                        <th class="text-center border px-2">Manchas Humedad (%)</th>
                                        <th class="text-center border px-2">Hongos (%)</th>
                                        <th class="text-center border px-2">Mancha Dorada Leve (%)</th>
                                        <th class="text-center border px-2">Mancha Dorada Severa (%)</th>
                                        <th class="text-center border px-2">Sobre Calibre (%)</th>
                                        <th class="text-center border px-2">Bajo Calibre (%)</th>
                                        <th class="text-center border px-2">Otros Defectos (%)</th>
                                        <th class="text-center border px-2">Sum. Defectos (%)</th>
                                        <th class="text-center border px-2">Observaciones</th>
                                </thead>
                                <tbody class="fs-7 text-center gy-4">
                                    @foreach ($muestras as $item)
                                        <tr>

                                            <td>{{ $item->proceso }}</td>

                                            <!--Nota Calidad y Condición-->
                                            <td>
                                                @if ($item->nota_muestra == 'A')
                                                    <span style="background-color: #007000" class="badge badge-circle text-white badge-sm">{{ $item->nota_muestra }}</span>
                                                    @elseif ($item->nota_muestra == 'B')
                                                    <span style="background-color: #f6d547" class="badge badge-circle text-dark badge-sm">{{ $item->nota_muestra }}</span>
                                                    @elseif ($item->nota_muestra == 'C')
                                                    <span style="background-color: #de5c1c" class="badge badge-circle text-white badge-sm">{{ $item->nota_muestra }}</span>
                                                @endif
                                            </td>

                                            <td>{{ $item->codigo }}</td>
                                            <td>{{ $item->exportadora }}</td>
                                            <td>{{ $item->productor }}</td>
                                            <td>{{ $item->campo }}</td>
                                            <td>{{ $item->csg }}</td>
                                            <td>{{ $item->temporada }}</td>
                                            <td>{{ $item->especie }}</td>
                                            <td>{{ $item->variedad }}</td>
                                            <td>{{ $item->fecha_proceso->format('d-m-Y') }}</td>
                                            <td>{{ $item->planta }}</td>
                                            <td>{{ $item->fecha_proceso->format('d-m-Y') }}</td>
                                            <td>{{ $item->lote }}</td>
                                            <td>{{ $item->hora }}</td>
                                            <td>{{ $item->calibre }}</td>
                                            <td>{{ $item->numero_frutos }}</td>
                                            <td>{{ $item->nota_apertura }}</td>
                                            <td>{{ $item->nota_embalaje }}</td>
                                            <td>{{ $item->etiqueta }}</td>
                                            <td>{{ $item->numero_salida }}</td>
                                            <td>@if($item->peso_neto > 0) {{ number_format($item->peso_neto) }} @endif</td>

                                           <!--Defectos-->
                                           <td>{{ $item->casco_abierto_porcent }}</td>
                                           <td>{{ $item->nuez_quebrada_porcent }}</td>
                                           <td>{{ $item->nuez_trizada_porcent }}</td>
                                           <td>{{ $item->nuez_partida_porcent }}</td>
                                           <td>{{ $item->mancha_leve_porcent }}</td>
                                           <td>{{ $item->mancha_severa_porcent }}</td>
                                           <td>{{ $item->pelon_adherido_porcent }}</td>
                                           <td>{{ $item->cascara_imperfecta_porcent }}</td>
                                           <td>{{ $item->manchas_humedad_porcent }}</td>
                                           <td>{{ $item->hongos_porcent }}</td>
                                           <td>{{ $item->mancha_dorada_leve_porcent }}</td>
                                           <td>{{ $item->mancha_dorada_severa_porcent }}</td>
                                           <td>{{ $item->sobre_calibre_porcent }}</td>
                                           <td>{{ $item->bajo_calibre_porcent }}</td>
                                           <td>{{ $item->otros_defectos_porcent }}</td>
                                           <td>{{ $item->sum_defectos }}</td>
                                           <td>{{ $item->observaciones }}</td>
                                        </tr>
                                    @endforeach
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










@endsection

@section('js')



<script>
    // Data retrieved from https://netmarketshare.com/
    // Make monochrome colors
    const colors = Highcharts.getOptions().colors.map((c, i) =>
        // Start out with a darkened base color (negative brighten), and end
        // up with a much brighter color
        Highcharts.color(Highcharts.getOptions().colors[0])
            .brighten((i - 3) / 7)
            .get()
    );

    // Build the chart
    Highcharts.chart('containerGraficPesos', {
        chart: {
            plotBackgroundColor: null,
            plotBorderWidth: null,
            plotShadow: false,
            type: 'pie'
        },
        title: {
            text: '',
            align: 'left'
        },
        tooltip: {
            pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
        },
        accessibility: {
            point: {
                valueSuffix: '%'
            }
        },
        plotOptions: {
            pie: {
                allowPointSelect: true,
                cursor: 'pointer',
                colors,
                borderRadius: 5,
                dataLabels: {
                    enabled: true,
                    format: '<b>{point.name}</b><br><span style="font-size:13px">{point.percentage:.1f} %</span>',
                    distance: -50,
                    filter: {
                        property: 'percentage',
                        operator: '>',
                        value: 4
                    }
                }
            }
        },
        series: [{
            name: 'Share',
            data: [
                {
                    name: '<span style="font-size:13px">ACEPTADO</span>',
                    y: {{ number_format($pesosAceptacion, 1) }},
                    color:'#588100',
                },
                {
                    name: '<span style="font-size:13px">RECHAZADO</span>',
                    y: {{ number_format($pesosRechazos, 1) }},
                    color:'#e48200',
                },
            ]
        }]
    });

</script>




<!--*******************************GRAFICO RENDIMIENTOS*************************************** *-->
<script>
    const dataRendimientos = {!! json_encode($datosRendimiento) !!};

    Highcharts.chart('graficaRendimientosSemillas', {
        chart: {
            type: 'column'
        },
        title: {
            align: 'left',
            text: ''
        },
        xAxis: {
            type: 'category'
        },
        yAxis: {
            title: {
                text: 'Total porcentaje'
            }
        },
        legend: {
            enabled: false
        },
        plotOptions: {
            series: {
                borderWidth: 0,
                dataLabels: {
                    enabled: true,
                    format: '<span style="font-size:14px">{point.y:.1f}%</span>'
                }
            }
        },
        series: [{
            name: 'Rendimientos',
            colorByPoint: true,
            data: dataRendimientos
        }]
    });
</script>




<!--*******************************GRAFICO COLORES*************************************** *-->

<script>
    const dataColores = {!! json_encode($datosColores) !!};

    Highcharts.chart('graficaColoresSemillas', {
        chart: {
            plotBackgroundColor: null,
            plotBorderWidth: null,
            plotShadow: false,
            type: 'pie'
        },
        title: {
            text: '',
            align: 'left'
        },
        tooltip: {
            pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
        },
        accessibility: {
            point: {
                valueSuffix: '%'
            }
        },
        plotOptions: {
            pie: {
                allowPointSelect: true,
                cursor: 'pointer',
                dataLabels: {
                    enabled: true,
                    format: '<span style="font-size: 1.4em"><b>{point.name}</b></span><br>' +
                            '<span style="opacity: 0.7; font-size: 1.5em">{point.percentage:.1f} %</span>',
                    connectorColor: 'rgba(128,128,128,0.5)'
                }
            }
        },
        series: [{
            name: 'Colores',
            data: dataColores
        }]
    });
</script>



<script>
    AOS.init();
</script>

<script>
    $(function(){
     $('.circlechart').circlechart();
    });

</script>
















@endsection

