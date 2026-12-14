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

<script src="https://code.highcharts.com/stock/highstock.js"></script>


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
                        <h3 class="text-white fs-5">INFORME CONTROL HUMEDAD SECADO DE NUECES</h3>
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
                        <div><h4 class="text-uppercase fs-7">{{ $controles->productor }}</h4></div>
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
                        <div><h4 class="text-uppercase fs-7">{{ $controles->variedad }}</h4></div>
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
                        <div><h4 class="text-uppercase fs-7">{{ $controles->exportadora }}</h4></div>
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

                    <li class="nav-item">
                        @if (Request::url() == route('secadoNueces.controlHumedad.informeWeb', $controles->url) )
                            <a class="nav-link text-active-primary fs-7 me-6 active"  href="{{ route('secadoNueces.controlHumedad.informeWeb', $controles->url)  }}">INFORME</a>
                            @else
                            <a class="nav-link text-active-primary fs-7 me-6" href="{{ route('secadoNueces.controlHumedad.informeWeb', $controles->url)  }}">INFORME</a>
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

                <div style="padding-top: 1px; padding-bottom: 1px;" class="card no-border shadow">
                    <div class="card-body">

                        <div class="row">

                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-3">

                                <div class="text-center"><h3 class="fs-7 text-muted"><b>SECADOR</b></h3></div>

                                <!--Nota segregación-->
                                <div class="mt-5 text-center">

                                    <div style="font-size: 45px" class="font-weight-bold text-primary">{{ $controles->secador }}</div>
                                    @if ($controles->estado == 'Activo')
                                        <div class="badge badge-lg badge-outline badge-success mt-2">{{ $controles->estado }}</div>
                                        @else
                                        <div class="badge badge-lg badge-outline badge-danger mt-2">{{ $controles->estado }}</div>
                                    @endif


                                </div>
                                <br>

                                <!--CASCARA + SEMILLA-->
                                <section class="mx-5">
                                        <div class="d-flex align-items-center">
                                            <div><img src="{{ asset('img/svg/humidity.png') }}"  width="30px" alt=""></div>
                                            <div class="mt-3 ml-2"><h3 class="fs-7">ULTIMA MUESTRA CASCARA+SEMILLA</h3></div>
                                        </div>
                                        <br>
                                        <div style="padding-left: 40px" class="d-flex">
                                            <div><h3 class="fs-7">% HUMEDAD ARRIBA:</h3></div>
                                            <div style="padding-left: 20px"><h3 class="fs-6">@if($HumedadArriba != NULL) {{ number_format($HumedadArriba, 1) }} @endif</h3></div>
                                        </div>
                                        <div style="padding-left: 40px" class="d-flex mt-1">
                                            <div><h3 class="fs-7">% HUMEDAD ABAJO:</h3></div>
                                            <div style="padding-left: 24px"><h3 class="fs-6">@if($HumedadAbajo != NULL) {{ number_format($HumedadAbajo, 1) }} @endif</h3></div>
                                        </div>
                                        <div style="padding-left: 40px" class="d-flex mt-1">
                                            <div><h3 class="fs-7">% HUMEDAD AVG:</h3></div>
                                            <div style="padding-left: 40px"><h3 class="fs-6">@if($humedadPromedio != NULL) {{ number_format($humedadPromedio, 1) }} @endif</h3></div>
                                        </div>
                                </section>
                                <br>

                                <!--SEMILLA-->
                                <section class="mx-5">
                                    <div class="d-flex align-items-center">
                                        <div><img src="{{ asset('img/svg/humidity.png') }}"  width="30px" alt=""></div>
                                        <div class="mt-3 ml-2"><h3 class="fs-7">ULTIMA MUESTRA SEMILLA</h3></div>
                                    </div>
                                    <br>
                                    <div style="padding-left: 40px" class="d-flex">
                                        <div><h3 class="fs-7">% HUMEDAD SEMILLA:</h3></div>
                                        <div style="padding-left: 15px"><h3 class="fs-6">@if($HumedadSemilla != NULL) {{ number_format($HumedadSemilla, 1) }} @endif</h3></div>
                                    </div>
                                </section>

                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-12 col-md-12 col-lg-12 col-xl-8 mb-3">
                <div style="padding-top: 25px; padding-bottom: 25px;" class="card no-border shadow">
                    <div class="card-body">

                        <div class="row pt-7 pb-3">
                            <!--Información General-->
                            <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">SECADOR</h5></div>
                                    <div><h5 class="fs-8">{{ $controles->secador }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-5"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">TIPO SECADOR</h5></div>
                                    <div><h5 class="fs-8">{{ $controles->tipo_secador }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-5"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">CODIGO</h5></div>
                                    <div><h5 class="fs-8">{{ $controles->codigo }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-5"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">PRODUCTOR</h5></div>
                                    <div><h5 class="fs-8">{{ $controles->productor }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-5"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">CSG</h5></div>
                                    <div><h5 class="fs-8">{{ $controles->csg }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-5"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">CAMPO</h5></div>
                                    <div><h5 class="fs-8">{{ $controles->campo }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-5"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">EXPORTADOR</h5></div>
                                    <div><h5 class="fs-8">{{ $controles->exportadora }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-5"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">ESPECIE</h5></div>
                                    <div><h5 class="fs-8">{{ $controles->especie }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-5"></div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">VARIEDAD</h5></div>
                                    <div><h5 class="fs-8">{{ $controles->variedad }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-5"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">FECHA INICIO</h5></div>
                                    <div><h5 class="fs-8">{{ $controles->fecha_inicio->format('d-m-Y') }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-5"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">FECHA TERMINO</h5></div>
                                    <div><h5 class="fs-8">@if($controles->fecha_termino != "") {{ $controles->fecha_termino->format('d-m-Y') }} @else SIN INFO @endif</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-5"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">PLANTA</h5></div>
                                    <div><h5 class="fs-8">{{ $controles->planta }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-5"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">INSPECTOR</h5></div>
                                    <div><h5 class="fs-8">{{ $controles->inspector }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-5"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">LOTE VERDE</h5></div>
                                    <div><h5 class="fs-8">{{ $controles->lote_verde }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-4"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">LOTE SECO</h5></div>
                                    <div><h5 class="fs-8">{{ $controles->lote_seco }}</h5></div>
                                </div>
                                <div class="separator separator-dotted border-secondary mb-4"></div>

                                <div class="d-flex justify-content-between">
                                    <div><h5 class="fs-8 text-muted">CUARTEL</h5></div>
                                    <div><h5 class="fs-8">{{ $controles->cuartel }}</h5></div>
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



<!--Seccion de Gráfica-->
@if ($muestrasCount > 0)
   <section class="mt-3">
    <div class="container-fluid">
       <div class="card no-border shadow">
           <div class="card-body">

               <div class="row">
                   <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                       <div class="d-flex">
                           <span class="svg-icon svg-icon-3 svg-icon-success">
                               <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                               <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                               <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                               <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                               <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                               </svg>
                           </span>
                           <h5 class="fs-7 ml-3">GRAFICA DE COMPORTAMIENTO DE MUESTRAS</h5>
                       </div>
                       <div class="separator separator-dotted border-secondary my-1"></div>
                   </div>
               </div>


               <section>
                   <figure class="highcharts-figure">
                       <div  id="container"></div>
                   </figure>
               </section>


           </div>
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

                                        <td class="text-center border px-2">Calificación</td>
                                        <td class="text-center border px-2">Código</td>
                                        <td class="text-center border px-2">Exportadora</td>
                                        <td class="text-center border px-2">Productor</td>
                                        <td class="text-center border px-2">Campo</td>
                                        <td class="text-center border px-2">CSG</td>
                                        <td class="text-center border px-2">Especie</td>
                                        <td class="text-center border px-2">Variedad</td>
                                        <td class="text-center border px-2">Fecha Inicio</td>
                                        <td class="text-center border px-2">Fecha Término</td>
                                        <td class="text-center border px-2">Tipo Secador</td>
                                        <td class="text-center border px-2">Secador</td>
                                        <td class="text-center border px-2">Cuartel</td>
                                        <td class="text-center border px-2">Lote Verde</td>
                                        <td class="text-center border px-2">Lote Seco</td>
                                        <td class="text-center border px-2">Planta</td>
                                        <td class="text-center border px-2">Estado</td>
                                        <td class="text-center border px-2">Fecha Muestra</td>
                                        <td class="text-center border px-2">Hora</td>
                                        <td class="text-center border px-2">Tipo Muestra</td>
                                        <td class="text-center border px-2">% Humedad Arriba C+S</td>
                                        <td class="text-center border px-2">% Humedad Abajo C+S</td>
                                        <td class="text-center border px-2">AVG Humedad C+S</td>
                                        <td class="text-center border px-2">% Humedad Semilla</td>
                                        <th class="text-center border px-2">Observaciones</th>
                                    </tr>
                                </thead>
                                <tbody class="fs-7 text-center gy-4">
                                    @foreach ($muestras as $item)
                                        <tr>

                                             <!--Nota-->
                                             <td>
                                                <span style="background-color: {{ $item->color_calificacion }}" class="badge badge-circle text-white badge-sm">{{ Str::substr($item->calificacion, 0, 1) }}</span>
                                             </td>

                                             <td>{{ $item->codigo }}</td>
                                             <td>{{ $item->exportadora }}</td>
                                             <td>{{ $item->productor }}</td>
                                             <td>{{ $item->campo }}</td>
                                             <td>{{ $item->csg }}</td>
                                             <td>{{ $item->especie }}</td>
                                             <td>{{ $item->variedad }}</td>
                                             <td>{{ $item->fecha_inicio->format('d-m-Y') }}</td>
                                             <td>@if($item->fecha_termino != "") {{ $item->fecha_termino->format('d-m-Y') }} @endif</td>
                                             <td>{{ $item->tipo_secador }}</td>
                                             <td>{{ $item->secador }}</td>
                                             <td>{{ $item->cuartel }}</td>
                                             <td>{{ $item->lote_verde }}</td>
                                             <td>{{ $item->lote_seco }}</td>
                                             <td>{{ $item->planta }}</td>
                                             <td>{{ $item->estado }}</td>
                                             <td>@if($item->fecha_muestra != "") {{ $item->fecha_muestra->format('d-m-Y') }} @endif</td>
                                             <td>{{ $item->hora }}</td>
                                             <td>{{ $item->tipo_muestra }}</td>
                                             <td>{{ $item->humedad_arriba_cs }}</td>
                                             <td>{{ $item->humedad_abajo_cs }}</td>
                                             <td>{{ $item->humedad_promedio_cs }}</td>
                                             <td>{{ $item->humedad_semilla }}</td>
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
    AOS.init();
</script>

<script>
    $(function(){
     $('.circlechart').circlechart();
    });

</script>








<script>

    const dataMuestrasTotal     =  @json($muestras);

    // console.log(dataMuestrasTotal);

    const fechaMuestra        = [];
    const horas               = [];
    const humedadArriba       = [];
    const humedadAbajo        = [];
    const humedadSemilla      = [];

    // Procesar los datos con foreach
    dataMuestrasTotal.forEach(dato => {
        horas.push(dato.hora);
        fechaMuestra.push(moment(dato.fecha_muestra).format('DD-MM-YY'));
        humedadArriba.push(parseFloat(dato.humedad_arriba_cs));
        humedadAbajo.push(parseFloat(dato.humedad_abajo_cs));
        humedadSemilla.push(parseFloat(dato.humedad_semilla));

    });

    // Crear las categorías concatenadas
    const categorias = horas.map((hora, index) => `${hora} / ${fechaMuestra[index]}`);




    Highcharts.chart('container', {
            chart: {
                type: 'line',
                    scrollablePlotArea: {
                                minWidth: 800, // Ancho mínimo del área de scroll
                                scrollPositionX: 0 // Inicialmente desplazado al final
                            }
            },
            title: {
                text: '% Humedad Muestras'
            },
            subtitle: {
                text: '',
            },
            xAxis: {
                categories: categorias,
                // min: categorias.length - 11, // Mostrar las últimas 10 categorías inicialmente
                // max: categorias.length - 0,
                reversed: true,
                scrollbar: {
                    enabled: true,
                    scrollPositionX: 0
                },
                min: 0, // Rango inicial visible
                max: 5  // Número de puntos visibles al cargar

            },
            yAxis: {
                title: {
                    text: 'Humedad'
                }
            },
            plotOptions: {
                line: {
                    dataLabels: {
                        enabled: true,
                        format: '<span style="font-size:13px">{point.y:.1f}%</span>'
                    },
                    enableMouseTracking: false
                }
            },
            series: [{
                name: '<span class="fs-7"><b>% Humedad Arriba S+C</b></span>',
                data: humedadArriba,
            },
            {
                name: '<span class="fs-7"><b>% Humedad Abajo S+C</b></span>',
                data: humedadAbajo,
            },
            {
                name: '<span class="fs-7"><b>% Humedad Semilla</b></span>',
                data: humedadSemilla,
            },
            ]


    });
</script>




















@endsection

