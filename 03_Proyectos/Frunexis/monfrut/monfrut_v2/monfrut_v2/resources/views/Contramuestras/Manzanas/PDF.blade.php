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
                width: 330px;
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
                <div style="font-size: 14px"><b>INFORME DE CONTRAMUESTRA</b></div>
            </div>

            <div class="col-3">
                <div style="text-align: right">
                    <div style="font-size: 14px"><b>{{ Str::upper($contramuestras->Especie->familia) }}</b></div>
                    <div style="margin-top: 5px" class="text-1"><b>{{ $contramuestras->Exportadora->nombre }}</b></div>
                    <div style="margin-top: 5px" class="text-1"><b>{{ $contramuestras->Productor->razon_social }}</b></div>
                    {{-- <div style="margin-top: 5px" class="text-1">Fecha Informe:  <b>{{ $fecha->format('d-m-Y') }}</b></div> --}}
                </div>
            </div>
        </div>
    </section>




    <!--DESCRIPCION-->
    <section style="margin-top: 100px">
        <div style="padding: 10px; border: 1px solid #666666; height: 175px;" class="row-2">
            <!--Información General-->
            <div class="col-2">
                <div style="padding:left:10px" class="text-1">
                    <div>FECHA PROCESO: <span><b style="margin-left: 30px">{{ $contramuestras->fecha_proceso->format('d-m-Y') }}</b></span></div>
                    <div style="margin-top:5px">FECHA INSPECCION: <span><b style="margin-left: 18px">{{ $contramuestras->fecha_inspeccion->format('d-m-Y') }}</b></span></div>
                    <div style="margin-top:5px">CSG: <span><b style="margin-left: 95px">{{ $contramuestras->csg }}</b></span></div>
                    <div style="margin-top:5px">CAMPO: <span><b style="margin-left: 79px">{{ Str::limit($contramuestras->Campo->nombre, '35') }}</b></span></div>
                    <div style="margin-top:5px">VARIEDAD: <span><b style="margin-left: 66px">{{ $contramuestras->Variedad->nombre }}</b></span></div>
                    <div style="margin-top:5px">EMBALAJE: <span><b style="margin-left: 64px">{{ $contramuestras->embalaje }}</b></span></div>
                    <div style="margin-top:5px">ETIQUETA: <span><b style="margin-left: 65px">{{ $contramuestras->etiqueta }}</b></span></div>
                    <div style="margin-top:5px">PESO STD: <span><b style="margin-left: 66px">{{ $contramuestras->peso_std }}</b></span></div>
                    <div style="margin-top:5px">INSPECTOR: <span><b style="margin-left: 56px">{{ $contramuestras->inspector }}</b></span></div>
                    <div style="margin-top:5px">PLANTA: <span><b style="margin-left: 75px">{{ $contramuestras->planta }}</b></span></div>

                </div>
            </div>

            <!--Información General-->
            <div class="col-2">
                <div style="padding:left:10px" class="text-1">
                    <div>TEMPORADA <span><b style="margin-left: 67px">{{ $contramuestras->temporada }}</b></span></div>
                    <div style="margin-top:5px">TEPERATURA: <span><b style="margin-left: 62px">{{ $contramuestras->temperatura }} °C</b></span></div>
                    <div style="margin-top:5px">° BRIX: <span><b style="margin-left: 98px">{{ $contramuestras->brix }}</b></span></div>
                    <div style="margin-top:5px">FRUTOS MUESTRA: <span><b style="margin-left: 35px">{{ $contramuestras->frutos_muestra }}</b></span></div>
                    <div style="margin-top:5px">APARIENCIA APERTURA: <span><b style="margin-left: 10px">{{ $contramuestras->apariencia_apertura }}</b></span></div>
                    <div style="margin-top:5px">N° PLU: <span><b style="margin-left: 95px">{{ $contramuestras->plu_numero }}</b></span></div>
                    <div style="margin-top:5px">CALIBRE: <span><b style="margin-left: 86px">{{ $contramuestras->calibre }}</b></span></div>
                    <div style="margin-top:5px">FRUTOS SANOS (%): <span><b style="margin-left: 32px">{{ $contramuestras->frutos_sanos_porcent }}</b></span></div>
                    <div style="margin-top:5px">TOTAL DEFECTOS (%): <span><b style="margin-left: 21px">{{ $contramuestras->total_defectos }}</b></span></div>
                </div>
            </div>


        </div>
    </section>


    <!--OBSERVACIONES-->
    <section style="margin-top: 18px">
        <div class="col-1">
            <div style="font-size: 10px; padding:left:10px"><b>OBSERVACIONES</b></div>
        </div>
        <br>
        <div class="row-1">
            <!--Información General-->
            <div class="col-1">
                <div style="padding:left:10px; font-size:9px">
                    <p>
                        @if($contramuestras->observaciones != '')
                            {!! $contramuestras->observaciones !!}
                            @else
                            SIN OBSERVACIONES
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </section>
    <br>



    <!--DEFECTOS DE CALIDAD Y CONDICIÓN-->
    <section style="margin-top: 100px">
        <div class="row-2">
            <div class="col-2">

                <div style="padding-left:20px; padding-right:20px" class="text-1">
                    <div class="row-1">
                        <table style="width: 100%"  class="table">
                            <thead style="font-size: 11px; color: black; text-align: center; color:black">
                                <tr style="border-bottom: 1px solid black">
                                    <th style="width: 70%"><b>DEFECTOS DE CALIDAD</b></th>
                                    <th style="width: 30%">%</th>
                                </tr>
                            </thead>
                            <tbody style="font-size: 11px; color: black; text-align: center;">
                                <tr>
                                    <td style="font-size: 9px">SIN PLU</td>
                                    <td style="font-size: 9px">{{ $contramuestras->sin_plu_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">CON PLU</td>
                                    <td style="font-size: 9px">{{ $contramuestras->con_plu_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">SOBRE CALIBRE</td>
                                    <td style="font-size: 9px">{{ $contramuestras->sobre_calibre_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">BAJO CALIBRE</td>
                                    <td style="font-size: 9px">{{ $contramuestras->bajo_calibre_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">CALIBRE OK</td>
                                    <td style="font-size: 9px">{{ $contramuestras->calibre_ok_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">COLORACION BLANCA</td>
                                    <td style="font-size: 9px">{{ $contramuestras->coloracion_blanca_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">COLORACION ROJIZA</td>
                                    <td style="font-size: 9px">{{ $contramuestras->coloracion_rojiza_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">CORCHO</td>
                                    <td style="font-size: 9px">{{ $contramuestras->corcho_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">DAÑO GRANIZO</td>
                                    <td style="font-size: 9px">{{ $contramuestras->dano_granizo_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">DAÑO HELADA</td>
                                    <td style="font-size: 9px">{{ $contramuestras->dano_helada_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">FALTA COLOR</td>
                                    <td style="font-size: 9px">{{ $contramuestras->falta_color_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">DEFORMES</td>
                                    <td style="font-size: 9px">{{ $contramuestras->deformes_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">GOLPE DE SOL</td>
                                    <td style="font-size: 9px">{{ $contramuestras->golpe_sol_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">INFILTRACION</td>
                                    <td style="font-size: 9px">{{ $contramuestras->infiltracion_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">MANCHAS</td>
                                    <td style="font-size: 9px">{{ $contramuestras->manchas_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">RAMALEO</td>
                                    <td style="font-size: 9px">{{ $contramuestras->ramaleo_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">ROCE</td>
                                    <td style="font-size: 9px">{{ $contramuestras->roce_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">RUSSET PEDUNCULAR</td>
                                    <td style="font-size: 9px">{{ $contramuestras->russet_peduncular_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">RUSSET SUPERFICIAL</td>
                                    <td style="font-size: 9px">{{ $contramuestras->russet_superficial_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">VENTURIA</td>
                                    <td style="font-size: 9px">{{ $contramuestras->venturia_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">CRUCE CATEGORIA</td>
                                    <td style="font-size: 9px">{{ $contramuestras->cruce_categoria_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">OTROS CALIDAD</td>
                                    <td style="font-size: 9px">{{ $contramuestras->otros_calidad_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">SUM. CALIDAD</td>
                                    <td style="font-size: 9px">{{ $contramuestras->sum_calidad }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

             <div class="col-2">
                <div style="padding-left:20px; padding-right:20px" class="text-1">
                    <div class="row-1">
                        <table style="width: 100%"  class="table">
                            <thead style="font-size: 11px; color: black; text-align: center; color:black">
                                <tr style="border-bottom: 1px solid black">
                                    <th style="width: 70%"><b>DEFECTOS DE CONDICION</b></th>
                                    <th style="width: 30%">%</th>
                                </tr>
                            </thead>
                            <tbody style="font-size: 11px; color: black; text-align: center;">
                                <tr> <tr>
                                    <td style="font-size: 9px">BITTER PIT</td>
                                    <td style="font-size: 9px">{{ $contramuestras->bitter_pit_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">CHANCHITO BLANCO</td>
                                    <td style="font-size: 9px">{{ $contramuestras->chanchito_blanco_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">CORAZON ACUOSO</td>
                                    <td style="font-size: 9px">{{ $contramuestras->corazon_acuoso_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">CORAZON MOHOSO</td>
                                    <td style="font-size: 9px">{{ $contramuestras->corazon_mohoso_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">DAÑO POLILLA</td>
                                    <td style="font-size: 9px">{{ $contramuestras->dano_polilla_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">DESGARRO PEDUNCULAR</td>
                                    <td style="font-size: 9px">{{ $contramuestras->desgarro_peduncular_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">DESHIDRATACION FRUTO</td>
                                    <td style="font-size: 9px">{{ $contramuestras->deshidratacion_fruto_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">ESCALDADO SUPERFICIAL</td>
                                    <td style="font-size: 9px">{{ $contramuestras->escaldado_superficial_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">ESCAMA SAN JOSE</td>
                                    <td style="font-size: 9px">{{ $contramuestras->escama_san_jose_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">GRIETAS CHECKING</td>
                                    <td style="font-size: 9px">{{ $contramuestras->grietas_checking_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">GRIETAS CRACKING</td>
                                    <td style="font-size: 9px">{{ $contramuestras->grietas_cracking_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">GRIETAS FLECKING</td>
                                    <td style="font-size: 9px">{{ $contramuestras->grietas_flecking_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">HERIDA PEDUNCULAR</td>
                                    <td style="font-size: 9px">{{ $contramuestras->herida_peduncular_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">HERIDAS ABIERTAS</td>
                                    <td style="font-size: 9px">{{ $contramuestras->herida_abierta_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">HERIDA CICATRIZADA</td>
                                    <td style="font-size: 9px">{{ $contramuestras->herida_cicatrizada_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">MACHUCONES</td>
                                    <td style="font-size: 9px">{{ $contramuestras->machucon_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">LENTICELOSIS</td>
                                    <td style="font-size: 9px">{{ $contramuestras->lenticelosis_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">PARDEAMIENTO INTERNO</td>
                                    <td style="font-size: 9px">{{ $contramuestras->pardeamiento_interno_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">PARTIDURA PEDUNCULAR</td>
                                    <td style="font-size: 9px">{{ $contramuestras->partidura_peduncular_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">PUDRICIONES</td>
                                    <td style="font-size: 9px">{{ $contramuestras->pudriciones_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">PULGON LANIGERO</td>
                                    <td style="font-size: 9px">{{ $contramuestras->pulgon_lanigero_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">QUEMADURA DE SOL</td>
                                    <td style="font-size: 9px">{{ $contramuestras->quemadura_sol_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">RESIDUOS QUIMICOS</td>
                                    <td style="font-size: 9px">{{ $contramuestras->residuos_quimicos_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">SOBREMADUREZ</td>
                                    <td style="font-size: 9px">{{ $contramuestras->sobremadurez_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">DAÑO TIJERAS</td>
                                    <td style="font-size: 9px">{{ $contramuestras->dano_tijera_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">OTROS CONDICION</td>
                                    <td style="font-size: 9px">{{ $contramuestras->otros_condicion_porcent }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">SUM. CONDICION</td>
                                    <td style="font-size: 9px">{{ $contramuestras->sum_condicion }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <br>
    <br>

    <!--DEFECTOS DE CALIDAD Y CONDICIÓN-->
    <section class="page_break">
        <div class="row-2">
            <div class="col-1">

                <div style="padding-left:20px; padding-right:20px" class="text-1">
                    <div class="row-1">
                        <table style="width: 100%"  class="table">
                            <thead style="font-size: 11px; color: black; text-align: center; color:black">
                                <tr style="border-bottom: 1px solid black">
                                    <th style="width: 30%"><b>PSI 1</b></th>
                                    <th style="width: 30%"><b>PSI 2</b></th>
                                    <th style="width: 30%">BRIX</th>
                                </tr>
                            </thead>
                            <tbody style="font-size: 11px; color: black; text-align: center;">
                                <tr>
                                    <td style="font-size: 9px">{{ $contramuestras->psi_1 }}</td>
                                    <td style="font-size: 9px">{{ $contramuestras->psi_2 }}</td>
                                    <td style="font-size: 9px">{{ $contramuestras->brix_1 }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">{{ $contramuestras->psi_3 }}</td>
                                    <td style="font-size: 9px">{{ $contramuestras->psi_4 }}</td>
                                    <td style="font-size: 9px">{{ $contramuestras->brix_2 }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">{{ $contramuestras->psi_5 }}</td>
                                    <td style="font-size: 9px">{{ $contramuestras->psi_6 }}</td>
                                    <td style="font-size: 9px">{{ $contramuestras->brix_3 }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">{{ $contramuestras->psi_7 }}</td>
                                    <td style="font-size: 9px">{{ $contramuestras->psi_8 }}</td>
                                    <td style="font-size: 9px">{{ $contramuestras->brix_4 }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">{{ $contramuestras->psi_9 }}</td>
                                    <td style="font-size: 9px">{{ $contramuestras->psi_10 }}</td>
                                    <td style="font-size: 9px">{{ $contramuestras->brix_5 }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">{{ $contramuestras->psi_11 }}</td>
                                    <td style="font-size: 9px">{{ $contramuestras->psi_12 }}</td>
                                    <td style="font-size: 9px">{{ $contramuestras->brix_6 }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <br>





    <!--IMAGENES-->
    <section class="page_break">
        @foreach ($imagenes as $item)
            <div style="margin-top: 70px;" class="base-dk">
                <div style="font-size: 11px; margin-bottom: 10px"><b>{{ $item->descripcion }}</b></div>
                <img style="width: 90%" src="{{ $imgInspecciones }}{{ $item->imagenes }}" alt="">
            </div>
        @endforeach
    </section>
  </body>


</html>
