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


    #containerGraficCalibres{
        height: 360px;
        width: 100%;
    }

</style>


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
                        <h3 class="text-white fs-5">INFORME DE EVALUACION DE CALIBRES</h3>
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
                        <div><h4 class="text-uppercase fs-7">{{ Str::limit($procesos->productor, '35') }}</h4></div>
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
            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                <ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-5 fw-bold mb-3">

                    @foreach ($embalajes as $emb)
                        <li class="nav-item">
                            @if (Request::url() == url('Carozos/Procesos/InformeWeb', ['id' => $procesos->id, 'muestra' => $emb->numero ]) )
                                <a class="nav-link text-active-primary fs-7 ml-2 me-6 active"  href="{{ url('Carozos/Procesos/InformeWeb', ['id' => $procesos->id, 'muestra' => $emb->numero ])  }}"> {{ Str::upper($emb->embalaje) }} | {{ Str::upper($emb->categoria) }} @if($emb->posee_plu == 'SI') | PLU: {{ $emb->numero_plu }}  @endif</a>
                                @else
                                <a class="nav-link text-active-primary fs-7 ml-2 me-6" href="{{ url('Carozos/Procesos/InformeWeb', ['id' => $procesos->id, 'muestra' => $emb->numero ])  }}">{{ Str::upper($emb->embalaje) }} | {{ Str::upper($emb->categoria) }} @if($emb->posee_plu == 'SI') | PLU: {{ $emb->numero_plu }}  @endif</a>
                            @endif
                        </li>
                    @endforeach

                    @if ($muestrasCalibresCount > 0)
                        <li class="nav-item">
                            @if (Request::url() == route('carozos.procesos.InformeCalibres', $procesos->id) )
                                <a class="nav-link text-active-primary fs-7 me-6 active"  href="{{ route('carozos.procesos.InformeCalibres', $procesos->id)  }}">CALIBRES</a>
                                @else
                                <a class="nav-link text-active-primary fs-7 me-6" href="{{ route('carozos.procesos.InformeCalibres', $procesos->id)  }}">CALIBRES</a>
                            @endif
                        </li>
                    @endif

                    <li class="nav-item">
                        @if (Request::url() == route('carozos.procesos.informeDescarte', $procesos->id) )
                            <a class="nav-link text-active-primary fs-7 me-6 active"  href="{{ route('carozos.procesos.informeDescarte', $procesos->id)  }}">DESCARTE</a>
                            @else
                            <a class="nav-link text-active-primary fs-7 me-6" href="{{ route('carozos.procesos.informeDescarte', $procesos->id)  }}">DESCARTE</a>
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

        <div class="card no-border shadow">
            <div class="card-body">
                <div class="row">
                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-3">

                        <div class="row">
                            <div class="col-12 col-md-12 col-lg-12 col-xl-4 mb-3">

                                <div class="text-center"><h3 class="fs-7"><b>% EVALUACION CALIBRES</b></h3></div>

                                <!--% EFECTIVIDAD GENERAL DE SELLADO-->

                                <figure class="highcharts-figure">
                                    <div id="containerGraficCalibres"></div>
                                </figure>
                                <br>
                            </div>

                            <div class="col-12 col-md-12 col-lg-12 col-xl-8 mb-3">

                                <!--RESUMEN EVALUACION CALIBRES-->
                                <section class="mx-5">
                                    <div class="d-flex align-items-center">
                                        <div><img src="{{ asset('img/svg/information_2.png') }}"  width="30px" alt=""></div>
                                        <div class="mt-3 ml-3"><h3 class="fs-7">RESUMEN EVALUACION CALIBRES</h3></div>
                                    </div>
                                    <br>

                                    <div class="table-responsive">
                                        <table class="table table-row-bordered table-hover gy-1 no-wrap">
                                            <thead style="border-bottom: 2px solid #293249">
                                                <tr class="fw-bold fs-7 text-gray-800 text-center">
                                                    <th>CALIBRE</th>
                                                    <th>RANGO MIN</th>
                                                    <th>RANGO MAX</th>
                                                    <th>MEDICION</th>
                                                    <th>APROBADO (%)</th>
                                                    <th>BAJO CALIBRE (%)</th>
                                                    <th>SOBRE CALIBRE (%)</th>
                                                </tr>
                                            </thead>
                                            <tbody class="fs-7 text-center">
                                                @foreach ($evaluacionCalibres as $item)
                                                    <tr>
                                                        <td>{{ $item->calibre }}</td>
                                                        <td>{{ $item->rango_min }}</td>
                                                        <td>{{ $item->rango_max }}</td>
                                                        <td>{{ $item->tipo_medicion }}</td>
                                                        <td><b class="text-success">{{ number_format($item->total_aceptado_porcent, 1) }}</b></td>
                                                        <td><b class="text-danger">{{ number_format($item->total_bajo_calibre_porcent, 1) }}</b></td>
                                                        <td><b class="text-danger">{{ number_format($item->total_sobre_calibre_porcent, 1) }}</b></td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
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
                        <h5 class="fs-7 ml-2">PLANILLA DIGITAL INSPECCION</h5>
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
                        <div class="scroll-table table-responsive">
                            <table id="muestrasInformes" class="table table-row-bordered text-center  table-hover nowrap compact  gy-1 mb-5">
                                <thead class="azul-tabla text-white">
                                    <tr  class="fw-bold fs-7 text-center">

                                        <td class="text-center border px-2"></td>
                                        <th class="text-center border px-2">Hora</th>
                                        <th class="text-center border px-2">Inspector</th>
                                        <th class="text-center border px-2">Calibre</th>
                                        <th class="text-center border px-2">Rango Mín</th>
                                        <th class="text-center border px-2">Rango Máx</th>
                                        <th class="text-center border px-2">Medición</th>
                                        <th class="text-center border px-2">Salida</th>
                                        <th class="text-center border px-2">N° Frutos</th>
                                        <th class="text-center border px-2">Bajo Calibre (%)</th>
                                        <th class="text-center border px-2">Sobre Calibre (%)</th>
                                        <th class="text-center border px-2">% Aceptado</th>
                                        <th class="text-center border px-2">Observaciones</th>
                                </thead>
                                <tbody class="fs-7 text-center gy-4">
                                    @foreach ($muestras as $item)
                                        <tr>
                                            <td><span style="display: none">{{ $item->id }}</span></td>
                                            <td>{{ $item->hora }}</td>
                                            <td>{{ $item->inspector }}</td>
                                            <td>{{ $item->calibre }}</td>
                                            <td>{{ $item->rango_min }}</td>
                                            <td>{{ $item->rango_max }}</td>
                                            <td>{{ $item->tipo_medicion }}</td>
                                            <td>{{ $item->salida }}</td>
                                            <td>{{ $item->frutos_evaluados }}</td>
                                            <td>{{ $item->bajo_calibre_porcent }}</td>
                                            <td>{{ $item->sobre_calibre_porcent }}</td>
                                            <td>{{ $item->aceptado_porcent }}</td>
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
        Highcharts.setOptions({
        colors: Highcharts.getOptions().colors.map(function (color) {
            return {
                radialGradient: {
                    cx: 0.5,
                    cy: 0.3,
                    r: 0.7
                },
                stops: [
                    [0, color],
                    [1, Highcharts.color(color).brighten(-0.3).get('rgb')] // darken
                ]
            };
        })
    });

    // Build the chart
    Highcharts.chart('containerGraficCalibres', {
        chart: {
            plotBackgroundColor: null,
            plotBorderWidth: null,
            plotShadow: false,
            type: 'pie'
        },
        title: {
            text: ''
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
                    format: '<b>{point.name}</b><br><span style="font-size:11px">{point.percentage:.1f} %</span>',
                    connectorColor: 'rgba(128,128,128,0.5)'
                }
            }
        },
        series: [{
            name: 'Share',
            data: [
                {
                    name: '<span style="font-size:10px">APROBADO</span>',
                    y: {{ number_format($porcentAprobado, 1) }},
                    color:'#588100',
                },
                {
                    name: '<span style="font-size:10px">BAJO CALIBRE</span>',
                    y: {{ number_format($porcentBajoCalibre, 1) }},
                    color:'#e48200',
                },
                {
                    name: '<span style="font-size:10px">SOBRE CALIBRE</span>',
                    y: {{ number_format($porcentSobreCalibre, 1) }},
                    color:'#d09305',
                },
            ]
        }]
    });
</script>


{{-- <script>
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
    Highcharts.chart('containerGraficCalibres', {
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
                    name: '<span style="font-size:10px">APROBADO</span>',
                    y: {{ number_format($porcentAprobado, 1) }},
                    color:'#588100',
                },
                {
                    name: '<span style="font-size:10px">BAJO CAL</span>',
                    y: {{ number_format($porcentBajoCalibre, 1) }},
                    color:'#e48200',
                },
                {
                    name: '<span style="font-size:10px">SOBRE CAL</span>',
                    y: {{ number_format($porcentSobreCalibre, 1) }},
                    color:'#d09305',
                },
            ]
        }]
    });

</script> --}}


<script>
    AOS.init();
</script>

<script>
    $(function(){
     $('.circlechart').circlechart();
    });

</script>



















@endsection

