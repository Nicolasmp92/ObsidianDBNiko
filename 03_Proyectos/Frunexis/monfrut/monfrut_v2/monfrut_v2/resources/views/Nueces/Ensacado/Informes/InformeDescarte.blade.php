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


    #graficaColores{
        height: 300px;
    }

</style>


<!--Nav Informe-->
<section>
    <header class="fixed-top">
        <div style="background-color: #293249;" class="container-fluid" id="sidebar">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex align-items-center d-flex justify-content-between">
                    <div class="d-flex">
                        <div>
                            <img  src="{{ asset('img/logo/logoNew.png') }}" class="ml-2 d-none d-sm-block d-sm-none d-md-block" width="130px" height="65px" />
                            <img  src="{{ asset('img/logo/logoNewSmall.png') }}" class="ml-2 d-md-none d-lg-block d-lg-none d-xl-block d-xl-none" width="75px" height="70px" />
                        </div>
                    </div>
                    <div>
                        <h3 class="text-white fs-5">DESCARTE ENSACADO DE {{ Str::upper($procesos->especie) }}</h3>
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
                        <h5 class="fs-7 ml-2">EXPORTABLE EN DESCARTE</h5>
                    </div>
                    <div style="background-color: #293249; height:4px" class="separator my-1"></div>
                </div>
            </div>
        </div>

        <div class="row mt-3">

            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-3">

                <div class="row">
                    @foreach ($promExport as $item)
                    <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                        <div class="card shadow no-border">
                            <div class="">

                                <div class="d-flex justify-content-between d-flex align-items-center">
                                    <div class="pl-4">
                                        <h5 class="fs-6">{{ Str::upper($item->tipo_descarte) }}</h5>
                                        <h5 class="fs-9 text-muted">EXPORTABLE DESCARTE</h5>
                                    </div>

                                    <div>
                                        <div>
                                            <!--begin::Item-->
                                            @if ($item->total_exportable_porcent >= 0 && $item->total_exportable_porcent <= 4)
                                                <div class="d-flex flex-column flex-center h-100px w-100px h-lg-100px w-lg-100px m-3 bg-white rounded-circle shadow border border-success">
                                                    <!--begin::Info-->
                                                    <div class="mb-0">
                                                        <h3 class="fs-2 text-success" data-kt-countup="true" data-kt-countup-value="{{ number_format($item->total_exportable_porcent, 1) }}" data-kt-countup-suffix="%" data-kt-countup-decimal-places="1">0</h3>
                                                    </div>
                                                </div>
                                                @elseif($item->total_exportable_porcent >= 4.01 && $item->total_exportable_porcent <= 5)
                                                <div class="d-flex flex-column flex-center h-100px w-100px h-lg-100px w-lg-100px m-3 bg-white rounded-circle shadow border border-warning">
                                                    <!--begin::Info-->
                                                    <div class="mb-0">
                                                        <h3 class="fs-2 text-warning" data-kt-countup="true" data-kt-countup-value="{{ number_format($item->total_exportable_porcent, 1) }}" data-kt-countup-suffix="%" data-kt-countup-decimal-places="1">0</h3>
                                                    </div>
                                                </div>
                                                @elseif($item->total_exportable_porcent >= 5.01)
                                                <div class="d-flex flex-column flex-center h-100px w-100px h-lg-100px w-lg-100px m-3 bg-white rounded-circle shadow border border-danger">
                                                    <!--begin::Info-->
                                                    <div class="mb-0">
                                                        <h3 class="fs-2 text-danger" data-kt-countup="true" data-kt-countup-value="{{ number_format($item->total_exportable_porcent, 1) }}" data-kt-countup-suffix="%" data-kt-countup-decimal-places="1">0</h3>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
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
                            <table id="muestrasInformes" class="table table-row-bordered text-center table-responsive table-hover nowrap compact  gy-1 mb-5">
                                <thead class="azul-tabla text-white">
                                    <tr  class="fw-bold fs-7 text-center">

                                        <td class="text-center border px-2">N° Proceso</td>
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

                                        <td class="text-center border px-2">% Exportable</td>
                                        <td class="text-center border px-2">N° frutos</td>
                                        <td class="text-center border px-2">N° Lote</td>
                                        <td class="text-center border px-2">Hora</td>
                                        <td class="text-center border px-2">Tipo Descarte</td>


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

                                         <!--Otros-->
                                         <th class="border">Total Muestra (%)</th>
                                    </tr>
                                </thead>
                                <tbody class="fs-7 text-center gy-4">
                                    @foreach ($muestras as $item)
                                        <tr>

                                            <td>{{ $item->proceso }}</td>
                                            <td>{{ $item->codigo }}{{ $item->Proceso->id }}</td>
                                            <td>{{ $item->Exportadora->nombre }}</td>
                                            <td>{{ $item->Productor->razon_social }}</td>
                                            <td>{{ $item->campo }}</td>
                                            <td>{{ $item->csg }}</td>
                                            <td>{{ $item->temporada }}</td>
                                            <td>{{ $item->Especie->familia }}</td>
                                            <td>{{ $item->Variedad->nombre }}</td>
                                            <td>{{ $item->fecha_proceso->format('d-m-Y') }}</td>
                                            <td>{{ $item->planta }}</td>

                                            <td class="fs-6"><b>{{ $item->exportable_porcent }}</b></td>
                                            <td>{{ $item->numero_frutos }}</td>
                                            <td>{{ $item->salida_descarte }}</td>
                                            <td>{{ $item->hora }}</td>
                                            <td>{{ $item->tipo_descarte }}</td>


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

                                           <!--Otros-->
                                           <td>{{ $item->total_muestra }}</td>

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
<br>








@endsection

@section('js')
<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>

<script>
    AOS.init();
</script>

<script>
    $(function(){
     $('.circlechart').circlechart();
    });

</script>



<script>
    $( "#buttonFirmezas" ).on( "click", function() {
       $( "#firmezasMuestra" ).toggle(300);
    } );
</script>

<script>
    $( "#buttonBrix" ).on( "click", function() {
       $( "#BrixMuestra" ).toggle(300);
    } );
</script>

<script>
    $( "#buttonTemperaturas" ).on( "click", function() {
       $( "#TemperaturasMuestra" ).toggle(300);
    } );
</script>
















@endsection

