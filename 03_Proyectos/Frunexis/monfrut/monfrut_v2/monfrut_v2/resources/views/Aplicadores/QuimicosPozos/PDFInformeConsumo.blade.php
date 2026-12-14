<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>INFORME CONSUMO QUIMICOS</title>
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
                padding-bottom: 105px;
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
                <div style="font-size: 12px"><b>INFORME DE CONSUMO DE QUIMICOS EN POZO</b></div>
            </div>

            <div class="col-3">
                <div style="text-align: right">
                    <div style="margin-top: 5px" class="text-1">CODIGO: <b>R-SGCB-18-2</b></div>
                    <div style="margin-top: 5px" class="text-1">VERSION: <b>08</b></div>
                    <div style="margin-top: 5px" class="text-1">FECHA:  <b>MARZO 2025</b></div>
                    <div style="margin-top: 5px" class="text-1">DOCUMENTO:  <b>CONTROLADO</b></div>
                </div>
            </div>
        </div>
    </section>


    <!--INFORMACION-->
    <section style="margin-top: 90px">
        <div style="padding: 10px; border: 1px solid #666666; height: 120px;" class="row-2">

            <!--Información General-->
            <div class="col-6">
                <div style="padding:left:5px" class="text-1">
                    <div>FECHA DESDE: <span><b>{{ $fechaDesdeFormat }}</b></span></div>
                    <div style="margin-top: 5px">FECHA HASTA: <span><b>{{ $fechaHastaFormat }}</b></span></div>
                    <div style="margin-top: 5px">POZO: <span><b>{{ $pozoName }}</b></span></div>
                    <div style="margin-top: 5px">MAQUINA: <span><b>{{ $maquinaName }}</b></span></div>
                    <div style="margin-top: 5px">EXPORTADORA: <span><b>{{ $exportadoraName }}</b></span></div>
                    <div style="margin-top: 5px">PRODUCTOR: <span><b>{{ $productorName }}</b></span></div>
                </div>
            </div>

            <div class="col-6">
                <div style="padding:left:5px" class="text-1">
                    <div>CSG: <span><b>{{ $csgName }}</b></span></div>
                    <div style="margin-top: 5px">ESPECIE: <span><b>{{ $especieName }}</b></span></div>
                    <div style="margin-top: 5px">VARIEDAD: <span><b>{{ $variedadName }}</b></span></div>
                    <div style="margin-top: 5px">PRODUCTO: <span><b>{{ $productoName }}</b></span></div>
                </div>
            </div>

        </div>
    </section>
    <br>
    <br>



    <!--REGISTRO DE CONSUMO DE QUIMICOS EN POZO-->
    <section>
        <div style="display: flex;" class="row-2">
            <h3 style="font-size: 10px">REGISTRO DE CONSUMO DE QUIMICOS EN POZO</h3>
        </div>

        <div class="row-1">

            <div class="col-1">
                <div class="text-1">
                    <div class="row-1">
                        <table style="width: 100%;"  class="table">
                            <tbody style="font-size: 10px; color: black; text-align: center;">
                                <thead style="font-size: 10px; color: white; text-align: center; border-bottom: 1px solid #2c343b">
                                    <tr>
                                        <th class="no-wrap">Exportadora</th>
                                        <th class="no-wrap">Producto</th>
                                        <th class="no-wrap">U/M</th>
                                        <th class="no-wrap">Cant./Consumo</th>
                                    </tr>
                                </thead>
                                @foreach ($muestras as $item)
                                    <tr style="text-align: center;">
                                        <td style="font-size: 10px">{{ $item->exportadora }}</td>
                                        <td style="font-size: 10px">{{ $item->producto }}</td>
                                        <td style="font-size: 10px">{{ $item->unidad_medida }}</td>
                                        <td style="font-size: 10px">{{ number_format($item->total_dosis_aplicada) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </section>







  </body>




</html>
