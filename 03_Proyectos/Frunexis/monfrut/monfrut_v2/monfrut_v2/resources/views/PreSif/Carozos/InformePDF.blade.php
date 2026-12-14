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


            .col-40 {
            padding-right: 2px;
            padding-bottom: 2px;
            padding-top: 2px;
            padding-left: 2px;
            display: inline;
            float: left;
            width: 40%;

            }


            .col-60 {
            padding-right: 2px;
            padding-bottom: 2px;
            padding-top: 2px;
            padding-left: 2px;
            display: inline;
            float: left;
            width: 60%;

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
    <br>




    <!--Exportable e Información-->
    <section style="margin-top: 100px">
        <div class="row-2">

            <!--Nota Inspección y % por Nota-->
            <div class="col-40">
                <div class="text-1">
                    <div style="display: flex; text-align: center;" class="row-2">
                        <div>
                            <div style="font-size: 10px"><b>% ESTIMADO EXPORTACION</b></div>
                            <div style="margin-top:20px; font-size: 30px"><b>{{ number_format($muestras->exportable_porcent, 1) }} %</b></div>
                        </div>
                        <br>

                        <!--Nota Calidad Condicion-->
                        <div style="margin-top:10px; display: flex; text-align: center;" class="row-2">
                            <span>
                                @if ($muestras->nota_calidad == 'A')
                                    <span style="font-size: 40px; color: #007000"><b>{{ $muestras->nota_calidad }}</b></span>
                                    @elseif ($muestras->nota_calidad == 'B')
                                    <span style="font-size: 40px; color: #f6d547"><b>{{ $muestras->nota_calidad }}</b></span>
                                    @elseif ($muestras->nota_calidad == 'C')
                                    <span style="font-size: 40px; color: #de5c1c"><b>{{ $muestras->nota_calidad }}</b></span>
                                    @elseif ($muestras->nota_calidad == '' || $muestras->nota_calidad == NULL)
                                    <span style="font-size: 40px; color: #007000"><b>A</b></span>
                            @endif
                            </span>

                            <span style="margin-left: 30px">
                                @if ($muestras->nota_condicion == '1')
                                    <span style="font-size: 40px; color: #007000"><b>{{ $muestras->nota_condicion }}</b></span>
                                    @elseif($muestras->nota_condicion == '2')
                                    <span style="font-size: 40px; color: #f6d547"><b>{{ $muestras->nota_condicion }}</b></span>
                                    @elseif($muestras->nota_condicion == '3')
                                    <span style="font-size: 40px; color: #de5c1c"><b>{{ $muestras->nota_condicion }}</b></span>
                                    @elseif($muestras->nota_condicion == '' || $muestras->nota_condicion == NULL)
                                    <span style="font-size: 40px; color: #007000"><b>1</b></span>
                                @endif
                            </span>
                        </div>
                        <div style="display: flex; text-align: center;" class="row-2">
                            <span style="font-size: 8px; color:#6c757d">CALIDAD</span>
                            <span style="font-size: 8px; color:#6c757d; margin-left: 20px">CONDICION</span>
                        </div>
                    </div>
                    <br>
                    <br>


                    <div>
                        <div>EXPORTADOR: <b>{{ $recepciones->exportadora }}</b></div>
                        <div style="margin-top:5px">PRODUCTOR: <b>{{ $recepciones->productor }}</b></div>
                        <div style="margin-top:5px">CSG: <b>{{ $recepciones->csg }}</b></div>
                        <div style="margin-top:5px">LOTE: <b>{{ $recepciones->lote }}</b></div>
                        <div style="margin-top:5px">GUIA: <b>{{ $recepciones->guia }}</b></div>
                        <div style="margin-top:5px">FECHA RECEPCION: <b>{{ $recepciones->fecha_recepcion->format('d-m-Y') }}</b></div>
                    </div>
                    <br>

                    <div class="text-1">
                        <div style="display: flex;" class="row-2">
                            <h4><b>DEFECTOS ENCONTRADOS</b></h4>
                        </div>
                        <br>

                        <table style="width: 100%"  class="table">
                            <thead style="font-size: 9px; color: black; text-align: center; color:black">
                                <tr style="border-bottom: 1px solid black">
                                    <th>DEFECTO</th>
                                    <th>PORCENTAJE</th>
                                </tr>
                            </thead>
                            <tbody style="font-size: 11px; color: black; text-align: center;">
                                @foreach ($DefectsAll as $defect=>$porcent)
                                    @if ($porcent == 0.0)
                                    @else
                                        <tr>
                                            <td>{{ Str::upper($defect) }}</td>
                                            <td><b>{{ number_format($porcent, 1) }}</b></td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>

            <div class="col-60">
                <div class="text-1">
                    <div class="row-1">
                        <img style="width: 100%" height="260px" src="{{ $graficaCalibres }}" alt="">
                        <br>
                        <br>

                        <table style="width: 100%"  class="table">
                            <thead style="font-size: 9px; color: black; text-align: center; color:black">
                                <tr style="border-bottom: 1px solid black">
                                    <th>CALIBRE</th>
                                    <th>FRUTOS</th>
                                    <th>PORCENTAJE</th>
                                </tr>
                            </thead>
                            <tbody style="font-size: 11px; color: black; text-align: center;">
                                @foreach ($calibresResult as $item)

                                @php
                                        $calibresCountFind             = CarozosRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestras->numero)->where('calibre', $item->calibre)->count();

                                        if($calibresCount > 0){
                                            $porcentCalibre   = $calibresCountFind*100/$calibresCount;
                                        } else {
                                            $porcentCalibre   = 0;
                                        }
                                @endphp

                                    <tr>
                                        <td>{{ $item->calibre }}</td>
                                        <td>{{ number_format($item->numero_calibres) }}</td>
                                        <td>{{ number_format($porcentCalibre , 1) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </section>
    <br>



  </body>




</html>
