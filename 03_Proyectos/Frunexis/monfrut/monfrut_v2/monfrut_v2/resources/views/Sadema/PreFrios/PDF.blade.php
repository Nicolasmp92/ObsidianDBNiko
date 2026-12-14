<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>INFORME MUESTRAS DE PRE FRÍO</title>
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


        .col-33 {
            padding-right: 2px;
            padding-bottom: 2px;
            padding-top: 2px;
            padding-left: 2px;
            display: inline;
            float: left;
            width: 33%;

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
                width: 200px;
            }


            .item {
                padding: 15px;
                margin-bottom: 40px;
                page-break-inside: avoid; /* Evita que el bloque se divida en dos páginas */
            }


            /*Tablas*/
            .table { border-collapse: collapse; margin: 0px 0; font-size: 1em; font-family: sans-serif; max-width: 100%;  box-shadow: 0 0 20px rgba(0, 0, 0, 0.15); }

            .table thead tr { background-color: white; color: black; text-align: middle; width: auto;}

            .table th, .table td { padding: 3px 3px; width: auto; overflow: auto;}

            .table tbody tr { border-bottom: 1px solid #dddddd; } .styled-table tbody tr:nth-of-type(even) { background-color: #f3f3f3; } .styled-table tbody tr:last-of-type { border-bottom: 2px solid #009879; }
     </style>

  </head>





  <body style="background-color: white" class="wrap2">

    <!--header-->
    <section>
        <div class="row-2">
            <div class="col-3">
                <img  style="width: 130px; height: 70px; margin-left:12px;" src="{{ asset('img/logo/logo.png') }}" alt="">
            </div>

            <div style="text-align: center; margin-top:10px" class="col-3">
                <div style="font-size: 12px"><b>REGISTRO CONTROL DE PRE FRÍO </b></div>
                <div style="font-size: 12px; margin-top: 10px">N° PRE FRÍO: <b style="font-size: 14px"> {{ $preFrios->numero_prefrio }} </b></div>
            </div>

            <div class="col-3">
                <div style="text-align: right">
                    <div style="margin-top: 5px" class="text-1">CODIGO: <b>R-SGCB-39-1</b></div>
                    <div style="margin-top: 5px" class="text-1">VERSION: <b>04</b></div>
                    <div style="margin-top: 5px" class="text-1">FECHA:  <b>FEBRERO 2025</b></div>
                    <div style="margin-top: 5px" class="text-1">DOCUMENTO:  <b>CONTROLADO</b></div>
                </div>
            </div>
        </div>
    </section>


    <!--INFORMACION-->
    <section style="margin-top: 90px">
        <div style="padding: 10px; border: 1px solid #666666; height: 120px;" class="row-2">

            <!--Información General-->
            <div class="col-33">
                <div style="padding:left:5px" class="text-1">
                    <div>TEMPORADA: <span><b>{{ $preFrios->temporada }}</b></span></div>
                    <div style="margin-top: 5px">FECHA: <span><b>{{ $preFrios->fecha->format('d-m-Y') }}</b></span></div>
                    <div style="margin-top: 5px">ESPECIE: <span><b>{{ $preFrios->especie }}</b></span></div>
                    <div style="margin-top: 5px">TIPO EMBALAJE: <span><b>{{ $preFrios->tipo_embalaje }}</b></span></div>
                    <div style="margin-top: 5px">TIPO INGRESO: <span><b>{{ $preFrios->tipo_ingreso }}</b></span></div>
                    <div style="margin-top: 5px">CANT. PALLETS: <span><b>{{ $preFrios->cant_pallets }}</b></span></div>
                </div>
            </div>

            <div class="col-33">
                <div style="padding:left:5px" class="text-1">
                    <div>CANT. BINS: <span><b>{{ $preFrios->cant_bins }}</b></span></div>
                    <div style="margin-top: 5px">HORA INICIO: <span><b>{{ $preFrios->hora_inicio }}</b></span></div>
                    <div style="margin-top: 5px">HORA INVERSION 1: <span><b>{{ $preFrios->hora_inversion_1 }}</b></span></div>
                    <div style="margin-top: 5px">HORA REANUDACION 1: <span><b>{{ $preFrios->hora_reanudacion_1 }}</b></span></div>
                    <div style="margin-top: 5px">N° PRE FRIO: <span><b>{{ $preFrios->numero_prefrio }}</b></span></div>
                    <div style="margin-top: 5px">HORA INVERSION 2: <span><b>{{ $preFrios->hora_inversion_2 }}</b></span></div>
                </div>
            </div>

            <div class="col-33">
                <div style="padding:left:5px" class="text-1">
                    <div>HORA REANUDACION 2: <span><b>{{ $preFrios->hora_reanudacion_2 }}</b></span></div>
                    <div style="margin-top: 5px">OPERADOR INICIO: <span><b>{{ $preFrios->operador_inicio }}</b></span></div>
                    <div style="margin-top: 5px">OPERADOR TERMINO: <span><b>{{ $preFrios->operador_termino }}</b></span></div>
                    <div style="margin-top: 5px">HORA TERMINO: <span><b>{{ $preFrios->hora_termino }}</b></span></div>
                    <div style="margin-top: 5px">FECHA TERMINO: <span><b>@if($preFrios->fecha_termino != "") {{ $preFrios->fecha_termino->format('d-m-Y') }} @endif</b></span></div>
                    <div style="margin-top: 5px">ESTADO: <span><b>{{ $preFrios->estado }}</b></span></div>
                </div>
            </div>
        </div>
    </section>



    <!--REGISTROS DE PREFRIO-->
    <section class="item">
        <div style="display: flex;" class="row-2">
            <h3 style="font-size: 10px">REGISTROS CONTROL DE PRE FRIO</h3>
        </div>

        <div class="row-2">

            <div class="col-2">
                <div style="padding-left:20px; padding-right:20px" class="text-1">
                    <div style="display: flex;" class="row-2">
                        <h4><b>PLANO IZQUIERDA</b></h4>
                    </div>

                    <div class="row-1">
                        <table style="width: 100%;"  class="table">
                            <tbody style="font-size: 10px; color: black; text-align: center;">
                                <thead style="font-size: 10px; color: white; text-align: center; border-bottom: 1px solid #2c343b">
                                    <tr>
                                        <th class="no-wrap">Posición</th>
                                        <th class="no-wrap">Hora</th>
                                        <th class="no-wrap">Folio</th>
                                        <th class="no-wrap">T° Exterior</th>
                                        <th class="no-wrap">T° Interior</th>
                                    </tr>
                                </thead>
                                @foreach ($muestrasIzquierda as $item)
                                    <tr style="text-align: center;">
                                        <td style="font-size: 10px"><b>{{ $item->posicion }}</b></td>
                                        <td style="font-size: 10px">{{ $item->hora_muestra }}</td>
                                        <td style="font-size: 10px">{{ $item->folio }}</td>
                                        <td style="font-size: 10px">@if($item->temp_exterior_tunel > -1.5) <span><b>{{ $item->temp_exterior_tunel }}</b></span> @else <span style="color: red"><b>{{ $item->temp_exterior_tunel }}</b></span> @endif</td>
                                        <td style="font-size: 10px">@if($item->temp_interior_tunel > -1.5) <span><b>{{ $item->temp_interior_tunel }}</b></span> @else <span style="color: red"><b>{{ $item->temp_interior_tunel }}</b></span> @endif</td>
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
                        <h4><b>PLANO DERECHA</b></h4>
                    </div>

                    <div class="row-1">
                        <table style="width: 100%;"  class="table">
                            <tbody style="font-size: 10px; color: black; text-align: center;">
                                <thead style="font-size: 10px; color: white; text-align: center; border-bottom: 1px solid #2c343b">
                                    <tr>
                                        <th class="no-wrap">Posición</th>
                                        <th class="no-wrap">Hora</th>
                                        <th class="no-wrap">Folio</th>
                                        <th class="no-wrap">T° Exterior</th>
                                        <th class="no-wrap">T° Interior</th>
                                    </tr>
                                </thead>
                                @foreach ($muestrasDerecha as $item)
                                    <tr style="text-align: center;">
                                        <td style="font-size: 10px"><b>{{ $item->posicion }}</b></td>
                                        <td style="font-size: 10px">{{ $item->hora_muestra }}</td>
                                        <td style="font-size: 10px">{{ $item->folio }}</td>
                                        <td style="font-size: 10px">@if($item->temp_exterior_tunel > -1.5) <span><b>{{ $item->temp_exterior_tunel }}</b></span> @else <span style="color: red"><b>{{ $item->temp_exterior_tunel }}</b></span> @endif</td>
                                        <td style="font-size: 10px">@if($item->temp_interior_tunel > -1.5) <span><b>{{ $item->temp_interior_tunel }}</b></span> @else <span style="color: red"><b>{{ $item->temp_interior_tunel }}</b></span> @endif</td>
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
    <br>
    <br>




    @if ($muestrasIzquierdaCount > 15 || $muestrasDerechaCount > 15)
        <section class="item page_break">
            <div class="row-2">
                <!--Información General-->
                <div class="col-12">
                    <div style="padding:left:5px" class="text-1">
                        @if ($preFrios->observaciones != "")
                            <div style="font-size: 9px; margin-top:10px"><b>OBSERVACIONES:</b> {!! $preFrios->observaciones !!}</div>
                        @endif
                        <div style="font-size: 9px; margin-top:5px">Planta: Embalajes y Frío Bonaterra S.A., Fundo santa Ana, Camino Camarico Las Virginias 1500, Rengo, del Libertador Gral. Bernardo O'higgins, Chile</div>

                        <div style="font-size: 9px; margin-top:20px">Realizado por: ______________________________________________  Revisado por: ______________________________________________  Fecha: _____________</div>
                    </div>
                </div>
            </div>
        </section>


        <!--FOLIOS TRANSITORIOS-->
        @if ($muestrasTransitoriasCount > 0)
            <section style="margin-top: 60px" class="item">
                <div style="display: flex;" class="row-2">
                    <h3 style="font-size: 10px">REGISTROS CONTROL DE FOLIOS TRANSITORIOS</h3>
                </div>
                <br>

                <div class="row-1">

                    <div class="col-7">
                        <div style="padding-left:20px; padding-right:20px" class="text-1">
                            <div class="row-1">
                                <table style="width: 100%;"  class="table">
                                    <tbody style="font-size: 10px; color: black; text-align: center;">
                                        <thead style="font-size: 10px; color: white; text-align: center; border-bottom: 1px solid #2c343b">
                                            <tr>
                                                <th class="no-wrap">Posición</th>
                                                <th class="no-wrap">Hora</th>
                                                <th class="no-wrap">Folio</th>
                                                <th class="no-wrap">T° Exterior</th>
                                                <th class="no-wrap">T° Interior</th>
                                            </tr>
                                        </thead>
                                        @foreach ($muestrasTransitorias as $item)
                                            <tr style="text-align: center;">
                                                <td style="font-size: 10px"><b>{{ $item->posicion }}</b></td>
                                                <td style="font-size: 10px">{{ $item->hora_muestra }}</td>
                                                <td style="font-size: 10px">{{ $item->folio }}</td>
                                                <td style="font-size: 10px">@if($item->temp_exterior_tunel > -1.5) <span><b>{{ $item->temp_exterior_tunel }}</b></span> @else <span style="color: red"><b>{{ $item->temp_exterior_tunel }}</b></span> @endif</td>
                                                <td style="font-size: 10px">@if($item->temp_interior_tunel > -1.5) <span><b>{{ $item->temp_interior_tunel }}</b></span> @else <span style="color: red"><b>{{ $item->temp_interior_tunel }}</b></span> @endif</td>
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
        @endif


        @else

        <section style="margin-top: 220px" class="item">
            <div class="row-2">
                <!--Información General-->
                <div class="col-12">
                    <div style="padding:left:5px" class="text-1">
                        @if ($preFrios->observaciones != "")
                            <div style="font-size: 9px; margin-top:10px"><b>OBSERVACIONES:</b> {!! $preFrios->observaciones !!}</div>
                        @endif
                        <div style="font-size: 9px; margin-top:5px">Planta: Embalajes y Frío Bonaterra S.A., Fundo santa Ana, Camino Camarico Las Virginias 1500, Rengo, del Libertador Gral. Bernardo O'higgins, Chile</div>

                        <div style="font-size: 9px; margin-top:20px">Realizado por: ______________________________________________  Revisado por: ______________________________________________  Fecha: _____________</div>
                    </div>
                </div>
            </div>
        </section>

         <!--FOLIOS TRANSITORIOS-->
         @if ($muestrasTransitoriasCount > 0)
            <section class="item page_break">
                <div style="display: flex;" class="row-2">
                    <h3 style="font-size: 10px">REGISTROS CONTROL DE FOLIOS TRANSITORIOS</h3>
                </div>
                <br>

                <div class="row-1">

                    <div class="col-7">
                        <div style="padding-left:20px; padding-right:20px" class="text-1">

                            <div class="row-1">
                                <table style="width: 100%;"  class="table">
                                    <tbody style="font-size: 10px; color: black; text-align: center;">
                                        <thead style="font-size: 10px; color: white; text-align: center; border-bottom: 1px solid #2c343b">
                                            <tr>
                                                <th class="no-wrap">Posición</th>
                                                <th class="no-wrap">Hora</th>
                                                <th class="no-wrap">Folio</th>
                                                <th class="no-wrap">T° Exterior</th>
                                                <th class="no-wrap">T° Interior</th>
                                            </tr>
                                        </thead>
                                        @foreach ($muestrasTransitorias as $item)
                                            <tr style="text-align: center;">
                                                <td style="font-size: 10px"><b>{{ $item->posicion }}</b></td>
                                                <td style="font-size: 10px">{{ $item->hora_muestra }}</td>
                                                <td style="font-size: 10px">{{ $item->folio }}</td>
                                                <td style="font-size: 10px">@if($item->temp_exterior_tunel > -1.5) <span><b>{{ $item->temp_exterior_tunel }}</b></span> @else <span style="color: red"><b>{{ $item->temp_exterior_tunel }}</b></span> @endif</td>
                                                <td style="font-size: 10px">@if($item->temp_interior_tunel > -1.5) <span><b>{{ $item->temp_interior_tunel }}</b></span> @else <span style="color: red"><b>{{ $item->temp_interior_tunel }}</b></span> @endif</td>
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
        @endif
    @endif







  </body>




</html>
