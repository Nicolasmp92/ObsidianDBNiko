<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>INFORME RECEPCIÓN DE {{ Str::upper($recepciones->especie) }}</title>
    {{-- <link href='https://fonts.googleapis.com/css?family=Poppins' rel='stylesheet'> --}}

    <style>

        .negrita{
            font-weight: 700;
        }

        /* .text-input {
            font-family: 'Poppins';
            font-size: 11px;
            color: black;
        } */

        *{
            font-family: 'sans-serif';
        }

        @page {
            margin-left: 0.5cm;
            margin-right: 0.5cm;
            margin-top: 0.5cm;
            margin-bottom: 0.5cm;
        }


        .page_break {
            page-break-before: always;
        }

        .text-1{
            font-size: 10px
        }

        .no-wrap {
            white-space: nowrap;
        }

        .row-1 {
        display: grid;
        grid-template-columns: repeat(1, 1fr);
        grid-gap: 10px;
        }

        .row-2 {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        grid-gap: 10px;
        }

        .row-3 {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        grid-gap: 10px;
        }

        .row-4 {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        grid-gap: 10px;
        }

        .col-1 {
            padding-right: 2px;
            padding-bottom: 2px;
            padding-top: 2px;
            padding-left: 2px;
            display: inline;
            float: left;
            width: 100%;

            }

        .col-2 {
            padding-right: 2px;
            padding-bottom: 2px;
            padding-top: 2px;
            padding-left: 2px;
            display: inline;
            float: left;
            width: 50%;

            }

        .col-3 {
            padding-right: 2px;
            padding-bottom: 2px;
            padding-top: 2px;
            padding-left: 2px;
            display: inline;
            float: left;
            width: 30%;

            }

            .col-4 {
            padding-right: 2px;
            padding-bottom: 2px;
            padding-top: 2px;
            padding-left: 2px;
            display: inline;
            float: left;
            width: 25%;

            }

            .col-5 {
            padding-right: 2px;
            padding-bottom: 2px;
            padding-top: 2px;
            padding-left: 2px;
            display: inline;
            float: left;
            width: 20%;

            }

            .col-6 {
            padding-right: 2px;
            padding-bottom: 2px;
            padding-top: 2px;
            padding-left: 2px;
            display: inline;
            float: left;
            width: 50%;

            }

            .col-7 {
            padding-right: 2px;
            padding-bottom: 2px;
            padding-top: 2px;
            padding-left: 2px;
            display: inline;
            float: left;
            width: 70%;

            }

            .wrap2 {
                width:100%;
                white-space: pre-wrap;      /* CSS3 */
                white-space: -moz-pre-wrap; /* Firefox */
                white-space: -pre-wrap;     /* Opera <7 */
                white-space: -o-pre-wrap;   /* Opera 7 */
                word-wrap: break-word;      /* IE */
                }

            .container-flex{
                display: flex;
                flex-wrap: wrap;
            }


            .progress {
                height: 35px;
                width: 100%;
                border: 1px solid #428bca;
                border-radius: 5px;
                background-color: #e6f3fa;
                margin-bottom: 15px;
            }

            .progress-bar {
                height: 100%;
                background: #428bca;
                display: flex;
                align-items: center;
                transition: width 0.25s;
                border-radius: 5px;
            }

            .progress-bar-text {
                margin-left: 10px;
                font-weight: bold;
                color: #cce7f5;
            }

            .base-dk {
                /* border: 1px dashed black; */
                display: inline-block;
                width: 180px;
                margin-top: 15px;
            }


            /*Tablas*/
            .table { border-collapse: collapse; margin: 0px 0; font-size: 1em; font-family: sans-serif; max-width: 100%;  box-shadow: 0 0 20px rgba(0, 0, 0, 0.15); }

            .table thead tr { background-color: white; color: black; text-align: middle; width: auto;}

            .table th, .table td { padding: 4px 4px; width: auto; overflow: auto;}

            .table tbody tr { border-bottom: 1px solid #dddddd; } .styled-table tbody tr:nth-of-type(even) { background-color: #f3f3f3; } .styled-table tbody tr:last-of-type { border-bottom: 2px solid #009879; }
     </style>

  </head>


  @php
    use App\Models\Carozos\Recepciones\CarozosRecepcionCalibre;
  @endphp



  <body style="background-color: white" class="wrap2">

      <!--header-->
      <section>
        <div class="row-2">
            <div class="col-3">
                <img  style="width: 130px; height: 70px; margin-left:12px;" src="{{ asset('img/logo/logo.png') }}" alt="">
            </div>

            <div style="text-align: center; margin-top:10px" class="col-3">
                <div style="font-size: 12px"><b>INFORME DE RECEPCION DE {{ $recepciones->especie }}</b></div>
            </div>

            <div class="col-3">
                <div style="text-align: right">
                    <div style="font-size: 12px"><b>{{ Str::upper($recepciones->especie) }}</b></div>
                    <div style="margin-top: 5px" class="text-1"><b>{{ Str::upper($recepciones->exportadora) }}</b></div>
                    <div style="margin-top: 5px" class="text-1"><b>{{ $recepciones->productor }}</b></div>
                    <div style="margin-top: 5px" class="text-1"><b>{{ $recepciones->variedad }}</b></div>
                    <div style="margin-top: 5px" class="text-1">Fecha Informe:  <b>{{ $fecha->format('d-m-Y') }}</b></div>
                </div>
            </div>
        </div>
    </section>




    <!--Exportable e Información-->
    <section style="margin-top: 130px">
        <div style="padding: 10px; border: 1px solid #666666; height: 220px;" class="row-2">

            <!--Nota Inspección y % por Nota-->
            <div class="col-4">
                <div class="text-1">
                    <div style="display: flex; text-align: center;" class="row-2">
                        <div>
                            <div style="font-size: 10px"><b>% ESTIMADO EXPORTACION</b></div>
                            <div style="margin-top:5px; font-size: 12px">{{ number_format($muestraFisrt->exportable_porcent, 1) }} %</div>
                            <div style="margin-top: 10px">
                                <img src="https://quickchart.io/chart?&c={type:'radialGauge',data:{datasets:[{data:[{{number_format($muestraFisrt->exportable_porcent)}}],backgroundColor:'rgb(24,122,87)',borderWidth:'2',}]}}" width="100%">
                            </div>
                        </div>
                    </div>

                    <!--Nota Calidad Condicion-->
                    <div style="margin-top:20px; display: flex; text-align: center;" class="row-2">
                        <span>
                            @if ($muestraFisrt->nota_calidad == 'A')
                                <span style="font-size: 25px; color: #007000"><b>{{ $muestraFisrt->nota_calidad }}</b></span>
                                @elseif ($muestraFisrt->nota_calidad == 'B')
                                <span style="font-size: 25px; color: #f6d547"><b>{{ $muestraFisrt->nota_calidad }}</b></span>
                                @elseif ($muestraFisrt->nota_calidad == 'C')
                                <span style="font-size: 25px; color: #de5c1c"><b>{{ $muestraFisrt->nota_calidad }}</b></span>
                                @elseif ($muestraFisrt->nota_calidad == '' || $muestraFisrt->nota_calidad == NULL)
                                <span style="font-size: 25px; color: #007000"><b>A</b></span>
                           @endif
                        </span>

                        <span style="margin-left: 20px">
                            @if ($muestraFisrt->nota_condicion == '1')
                                <span style="font-size: 25px; color: #007000"><b>{{ $muestraFisrt->nota_condicion }}</b></span>
                                @elseif($muestraFisrt->nota_condicion == '2')
                                <span style="font-size: 25px; color: #f6d547"><b>{{ $muestraFisrt->nota_condicion }}</b></span>
                                @elseif($muestraFisrt->nota_condicion == '3')
                                <span style="font-size: 25px; color: #de5c1c"><b>{{ $muestraFisrt->nota_condicion }}</b></span>
                                @elseif($muestraFisrt->nota_condicion == '' || $muestraFisrt->nota_condicion == NULL)
                                <span style="font-size: 25px; color: #007000"><b>1</b></span>
                            @endif
                        </span>
                    </div>
                    <div style="display: flex; text-align: center;" class="row-2">
                        <span style="font-size: 8px; color:#6c757d">CALIDAD</span>
                        <span style="font-size: 8px; color:#6c757d; margin-left: 10px">CONDICION</span>
                    </div>
                    <br>
                </div>
            </div>

            <!--Información General-->
            <div class="col-3">
                <div style="font-size: 10px; padding:left:10px"><b>INFORMACION GENERAL</b></div>
                <div style="border: 1px solid #f4f4f4; padding:left:10px;"></div>

                <div style="margin-top:10px; padding:left:10px" class="text-1">
                    <div>
                        <div>CAMPO: <span><b>{{ $recepciones->campo }}</b></span></div>
                    </div>
                    <div style="margin-top: 10px">
                        <div>CSG: <span><b>{{ $recepciones->csg }}</b></span></div>
                    </div>
                    <div style="margin-top: 10px">
                        <div>VARIEDAD: <span><b>{{ $recepciones->variedad }}</b></span></div>
                    </div>
                    <div style="margin-top: 10px">
                        <div>FECHA COSECHA: <span><b>{{ $recepciones->fecha_cosecha->format('d-m-Y') }}</b></span></div>
                    </div>
                    <div style="margin-top: 10px">
                        <div>FECHA RECEPCION: <span><b>{{ $recepciones->fecha_recepcion->format('d-m-Y') }}</b></span></div>
                    </div>
                    <div style="margin-top: 10px">
                        <div>FECHA INSPECCION: <span><b>{{ $recepciones->fecha_inspeccion->format('d-m-Y') }}</b></span></div>
                    </div>
                    <div style="margin-top: 10px">
                        <div>LOTE: <span><b>{{ $recepciones->lote }}</b></span></div>
                    </div>
                    <div style="margin-top: 10px">
                        <div>N° GUIA: <span><b>{{ $recepciones->guia }}</b></span></div>
                    </div>
                </div>
            </div>

            <div class="col-3">
                <div style="margin-top:28px; padding:left:10px" class="text-1">
                    <div>
                        <div>N° BINS: <span><b>{{ $recepciones->bins }}</b></span></div>
                    </div>
                    <div style="margin-top: 10px">
                        <div>SDP: <span><b>{{ $recepciones->sdp }}</b></span></div>
                    </div>
                    <div style="margin-top: 10px">
                        <div>CUARTEL: <span><b>{{ $recepciones->cuartel }}</b></span></div>
                    </div>
                    <div style="margin-top: 10px">
                        <div>HIDROCOOLER: <b>{{ $recepciones->hidrocooler }}</b></div>
                    </div>
                    <div style="margin-top: 10px">
                        <div>PRE FRIO: <b>{{ $recepciones->prefrio }}</b></div>
                    </div>
                    <div style="margin-top: 10px">
                        <div>PLANTA: <b>{{ $recepciones->planta }}</b></div>
                    </div>
                    <div style="margin-top: 10px">
                        <div>INSPECTOR: <b>{{ $recepciones->inspector }}</b></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <br>


     <!--DEFECTOS DE CALIDAD-->
     <section>
        <div class="row-2">

            <div class="col-1">
                <div style="padding-left:20px; padding-right:20px" class="text-1">
                    <div style="display: flex;" class="row-2">
                        <h4><b>DEFECTOS DE CALIDAD</b></h4>
                    </div>
                </div>
            </div>
        </div>
        <br>


        <div style="margin-top: 25px; text-align: center" class="row-1">

            @if ($SumaDefectosCalidad > 0)
                @foreach ($QualityCriticalPoints as $defect=>$porcent)
                    @if ($porcent == 0.0)
                    @else
                    <div class="col-4">
                        <div style="border: 1px solid black; border-radius:10px">
                            <div>
                                <div>
                                    <h4 style="font-size: 10px">{{ Str::upper($defect) }}</h4>
                                    <div style="font-size: 9px; margin-top:-8px">DEFECTO CALIDAD</div>
                                </div>
                                <div style="font-size: 14px; margin-top: 6px; padding-bottom: 10px"><b>{{ number_format($porcent, 1) }}%</b></div>
                            </div>
                        </div>
                    </div>
                    @endif
                @endforeach
            @else
            <div class="col-4">
                <div style="border: 1px solid black; border-radius:10px">
                    <div>
                        <div style="margin-top: 3px; font-size: 9px" class="text-1">NO SE ENCONTRARON DEFECTOS</div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </section>
    <br>


    <!--DEFECTOS DE CONDICION-->
    <section style="margin-top: 70px">
        <div class="row-2">
            <div class="col-1">
                <div style="padding-left:20px; padding-right:20px" class="text-1">
                    <div style="display: flex;" class="row-2">
                        <h4><b>DEFECTOS DE CONDICION</b></h4>
                    </div>
                </div>
            </div>
        </div>
        <br>


        <div style="margin-top: 25px; text-align: center" class="row-1">

            @if ($SumaDefectosCondicion > 0)
                @foreach ($ConditionCriticalPoints as $defect=>$porcent)
                    @if ($porcent == 0.0)
                    @else
                    <div class="col-4">
                        <div style="border: 1px solid black; border-radius:10px">
                            <div>
                                <div>
                                    <h4 style="font-size: 10px">{{ Str::upper($defect) }}</h4>
                                    <div style="font-size: 9px; margin-top:-8px">DEFECTO CONDICION</div>
                                </div>
                                <div style="font-size: 14px; margin-top: 6px; padding-bottom: 10px"><b>{{ number_format($porcent, 1) }}%</b></div>
                            </div>
                        </div>
                    </div>
                    @endif
                @endforeach
            @else
            <div class="col-4">
                <div style="border: 1px solid black; border-radius:10px">
                    <div>
                        <div style="margin-top: 3px; font-size: 9px" class="text-1">NO SE ENCONTRARON DEFECTOS</div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </section>
    <br>


    <!--CALIBRES Y COLORES-->
    <section style="margin-top:80px">
        <div class="row-2">

            <div class="col-2">
                <div style="padding-left:20px; padding-right:20px" class="text-1">
                    <div style="display: flex;" class="row-2">
                        <h4><b>CALIBRES</b></h4>
                    </div>

                    <div class="row-1">
                        <table style="width: 100%;"  class="table">
                            <tbody style="font-size: 10px; color: black; text-align: center;">
                                <thead style="font-size: 10px; color: white; text-align: center; border-bottom: 1px solid #2c343b">
                                    <tr>
                                        <th>CALIBRE</th>
                                        <th>FRUTOS</th>
                                        <th>PORCENTAJE</th>
                                    </tr>
                                </thead>
                                @foreach ($calibresResult as $item)

                                    @php
                                        $calibresCountFind       = CarozosRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('calibre', $item->calibre)->count();

                                        if($calibresCount > 0){
                                            $porcentCalibre   = $calibresCountFind*100/$calibresCount;
                                        } else {
                                            $porcentCalibre   = 0;
                                        }
                                    @endphp

                                        <tr style="text-align: center;">
                                            <td style="font-size: 10px">{{ $item->calibre }}</td>
                                            <td style="font-size: 10px">{{ number_format($item->numero_calibres) }}</td>
                                            <td style="font-size: 10px">{{ number_format($porcentCalibre , 1) }}</td>
                                        </tr>
                                    @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-2">
                <div style="padding-left:20px; padding-right:20px" class="text-1">
                    <div style="display: flex;" class="row-2">
                        <h4><b>MEDICIONES</b></h4>
                    </div>

                    <div class="row-1">
                        <table style="width: 100%;"  class="table">
                            <tbody style="font-size: 10px; color: black; text-align: center;">
                                <thead style="font-size: 10px; color: white; text-align: center; border-bottom: 1px solid #2c343b">
                                    <tr>
                                        <th>TIPO</th>
                                        <th>AVG</th>
                                        <th>MIN</th>
                                        <th>MAX</th>
                                    </tr>
                                </thead>
                                <tr style="text-align: center;">
                                    <td style="font-size: 10px">SOLIDOS SOLUBLES</td>
                                    <td style="font-size: 10px">@if($avgBrix > 0) {{ number_format($avgBrix, 1) }} @endif</td>
                                    <td style="font-size: 10px">@if($minBrix > 0) {{ number_format($minBrix, 1) }} @endif</td>
                                    <td style="font-size: 10px">@if($maxBrix > 0) {{ number_format($maxBrix, 1) }} @endif</td>
                                </tr>
                                @foreach ($muestrasTemperaturas as $item)
                                    <tr style="text-align: center;">
                                        <td style="font-size: 10px">TEMPERATURAS</td>
                                        <td style="font-size: 10px">@if($item->avg_temperatura > 0) {{ number_format($item->avg_temperatura, 1) }} @endif</td>
                                        <td style="font-size: 10px">@if($item->min_temperatura > 0) {{ number_format($item->min_temperatura, 1) }} @endif</td>
                                        <td style="font-size: 10px">@if($item->max_temperatura > 0) {{ number_format($item->max_temperatura, 1) }} @endif</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!--OBSERVACIONES-->
    <section style="margin-top:140px">
        <div class="row-1">

            <div class="col-1">
                <div style="padding-left:10px; padding-right:10px" class="text-1">
                    <div style="display: flex;" class="row-2">
                        <h4><b>OBSERVACIONES</b></h4>
                    </div>

                    <div class="row-1">
                        <div style="padding:left:10px; font-size:11px">
                            <p>
                                @if($muestraFisrt->observaciones != '')
                                    {!! $muestraFisrt->observaciones !!}
                                    @else
                                    SIN OBSERVACIONES
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>




    <!--RESULTADOS FIRMEZAS Y BRIX-->
    @if ($firmezasCount > 0)
        <section class="page_break">
            <div class="row-1">

                <div class="col-1">
                    <div style="padding-left:20px; padding-right:20px" class="text-1">
                        <div style="display: flex;" class="row-2">
                            <h4><b>RESULTADOS FIRMEZAS Y BRIX</b></h4>
                        </div>
                        <br>

                        <div class="row-1">
                            <table style="width: 100%;"  class="table">
                                <tbody style="font-size: 10px; color: black; text-align: center;">
                                    <thead style="font-size: 10px; color: white; text-align: center; border-bottom: 1px solid #2c343b">
                                        <tr>
                                            <th></th>
                                            <th>COLOR CUBRIN.</th>
                                            <th>PSI HOMBROS</th>
                                            <th>PSI MEJILLA 1</th>
                                            <th>PSI MEJILLA 2</th>
                                            <th>PSI PUNTA</th>
                                            <th>PSI SUTURA</th>
                                            <th>BRIX</th>
                                        </tr>
                                    </thead>
                                    @foreach ($firmezasGet as $item)
                                        <tr style="text-align: center;">
                                            <td style="font-size: 10px"></td>
                                            <td style="font-size: 10px">{{ number_format($item->color_cubrimiento) }}</td>
                                            <td style="font-size: 10px">{{ number_format($item->firmeza_hombros, 1) }}</td>
                                            <td style="font-size: 10px">{{ number_format($item->mejilla_1, 1) }}</td>
                                            <td style="font-size: 10px">{{ number_format($item->mejilla_2, 1) }}</td>
                                            <td style="font-size: 10px">{{ number_format($item->firmeza_punta, 1) }}</td>
                                            <td style="font-size: 10px">{{ number_format($item->firmeza_sutura, 1) }}</td>
                                            <td style="font-size: 10px">{{ number_format($item->brix, 1) }}</td>
                                        </tr>
                                    @endforeach
                                    <tr style="text-align: center;">
                                        <th style="border-top: #04253a 1px solid; font-size:11px"><b>AVG</b></th>
                                        <th style="border-top: #04253a 1px solid; font-size:11px">{{ number_format($colorCubrimiento) }}</th>
                                        <th style="border-top: #04253a 1px solid; font-size:11px">{{ number_format($FirmezaHombros, 1) }}</th>
                                        <th style="border-top: #04253a 1px solid; font-size:11px">{{ number_format($Mejilla_1, 1) }}</th>
                                        <th style="border-top: #04253a 1px solid; font-size:11px">{{ number_format($Mejilla_2, 1) }}</th>
                                        <th style="border-top: #04253a 1px solid; font-size:11px">{{ number_format($FirmezaPunta, 1) }}</th>
                                        <th style="border-top: #04253a 1px solid; font-size:11px">{{ number_format($FirmezaSutura, 1) }}</th>
                                        <th style="border-top: #04253a 1px solid; font-size:11px">{{ number_format($BrixAvg, 1) }}</th>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif


    <!--IMAGENES-->
    @if ($imagenesCount > 0)
        <section class="page_break">
            @foreach ($imagenes as $item)
                <div style="margin-top: 40px; text-align: center" class="base-dk">
                    <div style="font-size: 10px; margin-bottom: 5px"><b>{{ $item->descripcion }}</b></div>
                    <img style="width: 90%" src="{{ $imgInspecciones }}{{ $item->imagenes }}" alt="">
                </div>
            @endforeach
        </section>
    @endif



  </body>




</html>
