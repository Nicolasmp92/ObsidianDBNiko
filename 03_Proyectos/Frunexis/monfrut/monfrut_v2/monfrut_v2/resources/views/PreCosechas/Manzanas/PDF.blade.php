<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>INFORME CONTRAMUESTRA</title>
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
                width: 230px;
                margin-top: 15px;
            }


            /*Tablas*/
            .table { border-collapse: collapse; margin: 0px 0; font-size: 1em; font-family: sans-serif; max-width: 100%;  box-shadow: 0 0 20px rgba(0, 0, 0, 0.15); }

            .table thead tr { background-color: white; color: black; text-align: middle; width: auto;}

            .table th, .table td { padding: 4px 4px; width: auto; overflow: auto;}

            .table tbody tr { border-bottom: 1px solid #dddddd; } .styled-table tbody tr:nth-of-type(even) { background-color: #f3f3f3; } .styled-table tbody tr:last-of-type { border-bottom: 2px solid #009879; }
     </style>

  </head>




  <body style="background-color: white" class="wrap2">

    <!--header-->
    <section>
        <div class="row-2">
            <div class="col-3">
                <img  style="width: 120px; height: 70px; margin-left:12px;" src="{{ asset('img/logo/logo.png') }}" alt="">
            </div>

            <div style="text-align: center" class="col-3">
                <div style="font-size: 14px"><b>INFORME DE PRE COSECHA</b></div>
            </div>

            <div class="col-3">
                <div style="text-align: right">
                    <div style="font-size: 14px"><b>{{ Str::upper($precosechas->especie) }}</b></div>
                    <div style="margin-top: 5px" class="text-1"><b>{{ $precosechas->exportadora }}</b></div>
                    <div style="margin-top: 5px" class="text-1"><b>{{ $precosechas->productor }}</b></div>
                    <div style="margin-top: 5px" class="text-1"><b>CSG: {{ $precosechas->csg }}</b></div>
                </div>
            </div>
        </div>
    </section>




    <!--DESCRIPCION-->
    <section style="margin-top: 100px">
        <div style="padding: 10px; border: 1px solid #666666; height: 95px;" class="row-2">
            <!--Información General-->
            <div class="col-2">
                <div style="padding:left:10px" class="text-1">
                    <div>FECHA INSPECCION: <span><b style="margin-left: 30px">{{ $precosechas->fecha->format('d-m-Y') }}</b></span></div>
                    <div style="margin-top: 8px">FECHA PRE COSECHA: <span><b style="margin-left: 18px">@if($precosechas->fecha_precosecha != "") {{ $precosechas->fecha_precosecha->format('d-m-Y') }} @else SIN INFO @endif</b></span></div>
                    <div style="margin-top: 8px">CSG: <span><b style="margin-left: 107px">{{ $precosechas->csg }}</b></span></div>
                    <div style="margin-top: 8px">CAMPO: <span><b style="margin-left: 93px">{{ $precosechas->campo }}</b></span></div>
                    <div style="margin-top: 8px">VARIEDAD: <span><b style="margin-left: 77px">{{ $precosechas->variedad }}</b></span></div>

                </div>
            </div>

            <!--Información General-->
            <div class="col-2">
                <div style="padding:left:10px" class="text-1">
                    <div>TEMPORADA <span><b style="margin-left: 63px">{{ $precosechas->temporada }}</b></span></div>
                    <div style="margin-top:8px">N° MUESTRA: <span><b style="margin-left: 62px">{{ $muestraFisrt->numero }}</b></span></div>
                    <div style="margin-top:8px">ID MUESTRA: <span><b style="margin-left: 62px">{{ $muestraFisrt->nombre_muestra }}</b></span></div>
                </div>
            </div>


        </div>
    </section>


     <!--RESUMEN MEDICIONES-->
     <section>
        <div class="row-1">

            <div class="col-1">
                <div style="padding-left:20px; padding-right:20px" class="text-1">
                    <div style="display: flex;" class="row-2">
                        <h4><b>RESUMEN MEDICIONES</b></h4>
                    </div>

                    <div class="row-1">
                        <table style="width: 100%;"  class="table">
                            <tbody style="font-size: 10px; color: black; text-align: center;">
                                <thead style="font-size: 10px; color: white; text-align: center; border-bottom: 1px solid #2c343b">
                                    <tr>
                                        <th>Calibre</th>
                                        <th>Cant.</th>
                                        <th>%</th>
                                        <th>Peso (Gr)</th>
                                        <th>Diámetro</th>
                                        <th>M 1</th>
                                        <th>M 2</th>
                                        <th>Brix</th>
                                        <th>Almidón</th>
                                    </tr>
                                </thead>
                                @foreach ($resultadosCalibre as $item)

                                    @php
                                        if($medicionesCount > 0){
                                            $porcentMuestrasMediciones = $item->sum_id*100/$medicionesCount;
                                        } else {
                                            $porcentMuestrasMediciones = 0;
                                        }

                                    @endphp

                                    <tr style="text-align: center;">
                                        <td style="font-size: 10px">{{ $item->calibre }}</td>
                                        <td style="font-size: 10px">{{ number_format($item->sum_id) }}</td>
                                        <td style="font-size: 10px">{{ number_format($porcentMuestrasMediciones, 1) }}</td>
                                        <td style="font-size: 10px">{{ number_format($item->avg_peso, 1) }}</td>
                                        <td style="font-size: 10px">{{ number_format($item->avg_diametro, 1) }}</td>
                                        <td style="font-size: 10px">{{ number_format($item->avg_m_1, 1) }}</td>
                                        <td style="font-size: 10px">{{ number_format($item->avg_m_2, 1) }}</td>
                                        <td style="font-size: 10px">{{ number_format($item->avg_brix, 1) }}</td>
                                        <td style="font-size: 10px">{{ number_format($item->avg_almidon, 1) }}</td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>




    <!--MEDICIONES-->
    <section style="margin-top:280px">
        <div class="row-1">

            <div class="col-1">
                <div style="padding-left:20px; padding-right:20px" class="text-1">
                    <div style="display: flex;" class="row-2">
                        <h4><b>MUESTRAS MEDICIONES</b></h4>
                    </div>
                    @php $Num = 1; @endphp

                    <div class="row-1">
                        <table style="width: 100%;"  class="table">
                            <tbody style="font-size: 10px; color: black; text-align: center;">
                                <thead style="font-size: 10px; color: white; text-align: center; border-bottom: 1px solid #2c343b">
                                    <tr>
                                        <th>N°</th>
                                        <th>Peso (Gr)</th>
                                        <th>Calibre</th>
                                        <th>Diámetro</th>
                                        <th>M 1</th>
                                        <th>M 2</th>
                                        <th>Brix</th>
                                        <th>Almidón</th>
                                        <th>Color Fondo</th>
                                        <th>C. Cubrimiento</th>
                                        <th>Categoría</th>
                                    </tr>
                                </thead>
                                @foreach ($mediciones as $item)

                                @php
                                    $NumDet = $Num++;
                                @endphp

                                    <tr style="text-align: center;">
                                        <td style="font-size: 10px">{{ $NumDet }}</td>
                                        <td style="font-size: 10px">{{ $item->peso }}</td>
                                        <td style="font-size: 10px">{{ $item->calibre }}</td>
                                        <td style="font-size: 10px">{{ $item->diametro }}</td>
                                        <td style="font-size: 10px">{{ $item->m_1 }}</td>
                                        <td style="font-size: 10px">{{ $item->m_2 }}</td>
                                        <td style="font-size: 10px">{{ $item->brix }}</td>
                                        <td style="font-size: 10px">{{ $item->almidon }}</td>
                                        <td style="font-size: 10px">{{ $item->color_fondo }}</td>
                                        <td style="font-size: 10px">{{ $item->cubrimiento }}</td>
                                        <td style="font-size: 10px">{{ $item->categoria }}</td>
                                    </tr>
                                @endforeach

                                <tr style="text-align: center;">
                                    <td style="font-size: 11px"></td>
                                    <td style="font-size: 11px"></td>
                                    <td style="font-size: 10px"><b>PROMEDIOS</b></td>
                                    <td style="font-size: 11px"><b>{{ number_format($DiametroAVG, 1) }}</b></td>
                                    <td style="font-size: 11px"><b>{{ number_format($M_1_AVG, 1) }}</b></td>
                                    <td style="font-size: 11px"><b>{{ number_format($M_2_AVG, 1) }}</b></td>
                                    <td style="font-size: 11px"><b>{{ number_format($BrixAVG, 1) }}</b></td>
                                    <td style="font-size: 11px"><b>{{ number_format($AlmidonAVG, 1) }}</b></td>
                                    <td style="font-size: 11px"></td>
                                    <td style="font-size: 11px"></td>
                                    <td style="font-size: 11px"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>




    <section class="page_break">
        <div class="row-1">

            <div class="col-3">
                <div style="padding-left:20px; padding-right:20px" class="text-1">
                    <div style="display: flex;" class="row-2">
                        <h4><b>COLOR DE FONDO</b></h4>
                    </div>

                    @if ($colorFondoCount > 0)
                        @foreach ($resumenColorFondo as $item)
                            @if ($item->color_fondo != "")

                            @php
                                if($colorFondoCount > 0){
                                    $porcentColorFondo = $item->sum_id*100/$colorFondoCount;
                                } else {
                                    $porcentColorFondo = 0;
                                }
                            @endphp

                                <div style="margin-top:5px; font-size:12px"><b>{{ $item->color_fondo }} - {{ number_format($porcentColorFondo, 1) }} %</b></div>

                            @endif
                        @endforeach
                        @else
                        <div><b>SIN INFORMACION</b></div>
                    @endif
                </div>
            </div>

            <div class="col-3">
                <div style="padding-left:20px; padding-right:20px" class="text-1">
                    <div style="display: flex;" class="row-2">
                        <h4><b>COLOR DE CUBRIMIENTO</b></h4>
                    </div>

                    @if ($CubrimientoCount > 0)
                        @foreach ($resumenCubrimiento as $item)
                            @if ($item->cubrimiento != "")

                            @php
                                if($CubrimientoCount > 0){
                                    $porcentCubrimiento = $item->sum_id*100/$CubrimientoCount;
                                } else {
                                    $porcentCubrimiento = 0;
                                }
                            @endphp

                                <div style="margin-top:5px; font-size:12px"><b>{{ $item->cubrimiento }} - {{ number_format($porcentCubrimiento, 1) }} %</b></div>

                            @endif
                        @endforeach
                        @else
                        <div><b>SIN INFORMACION</b></div>
                    @endif
                </div>
            </div>


            <div class="col-3">
                <div style="padding-left:20px; padding-right:20px" class="text-1">
                    <div style="display: flex;" class="row-2">
                        <h4><b>CATEGORIAS</b></h4>
                    </div>

                    @if ($CategoriasCount > 0)
                        @foreach ($resumenCategorias as $item)
                            @if ($item->categoria != "")

                            @php
                                if($CategoriasCount > 0){
                                    $porcentCategorias = $item->sum_id*100/$CategoriasCount;
                                } else {
                                    $porcentCategorias = 0;
                                }
                            @endphp

                                <div style="margin-top:5px; font-size:12px"><b>{{ $item->categoria }} - {{ number_format($porcentCategorias, 1) }} %</b></div>

                            @endif
                        @endforeach
                        @else
                        <div><b>SIN INFORMACION</b></div>
                    @endif
                </div>
            </div>

        </div>
    </section>
    <br>
    <br>



    <!--IMAGENES-->
    @if ($imagenCount > 0)
        <section style="margin-top: 200px">
            <br>
            @foreach ($imagenes as $item)
                <div style="margin-top: 30px;" class="base-dk">
                    <div style="font-size: 11px; margin-bottom: 10px"><b>{{ $item->descripcion }}</b></div>
                    <img style="width: 90%" src="{{ $imgInspecciones }}{{ $item->imagenes }}" alt="">
                </div>
            @endforeach
        </section>
    @endif


  </body>


</html>
