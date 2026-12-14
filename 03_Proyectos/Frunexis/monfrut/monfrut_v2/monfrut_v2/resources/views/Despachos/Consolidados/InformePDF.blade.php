<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>INFORME CONSOLIDADO DE DESPACHOS</title>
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
            margin-left: 0.8cm;
            margin-right: 0.8cm;
            margin-top: 0.8cm;
            margin-bottom: 0.8cm;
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

            .table th, .table td { padding: 5px 5px; width: auto; overflow: auto;}

            .table tbody tr { border-bottom: 1px solid #dddddd; } .styled-table tbody tr:nth-of-type(even) { background-color: #f3f3f3; } .styled-table tbody tr:last-of-type { border-bottom: 2px solid #009879; }
     </style>

  </head>




  <body style="background-color: white" class="wrap2">

    <!--header-->
    <section>
        <div class="row-2">
            <div class="col-3">
                <img  style="width: 120px; height: 75px; margin-left:12px;" src="{{ asset('img/logo/logo.png') }}" alt="">
            </div>

            <div style="text-align: center" class="col-3">
                <div style="font-size: 12px"><b>INFORME DE CONSOLIDADO DE DESPACHOS</b></div>
            </div>

            <div class="col-3">
                <div style="text-align: right">
                    <div style="font-size: 14px"><b>{{ Str::upper($despachos->especie) }}</b></div>
                    <div style="margin-top: 5px" class="text-1"><b>{{ $despachos->exportadora }}</b></div>
                    <div style="margin-top: 5px" class="text-1"><b>{{ $despachos->recibidor }}</b></div>
                    {{-- <div style="margin-top: 5px" class="text-1">Fecha Informe:  <b>{{ $fecha->format('d-m-Y') }}</b></div> --}}
                </div>
            </div>
        </div>
    </section>




    <!--DESCRIPCION-->
    <section style="margin-top: 100px">
        <div class="col-1">
            <div style="font-size: 10px; padding:left:10px"><b>DESCRIPCION</b></div>
        </div>
        <br>
        <div style="padding: 10px; border: 1px solid #666666; height: 110px;" class="row-2">
            <!--Información General-->
            <div class="col-2">
                <div style="padding:left:10px" class="text-1">
                    <div>FECHA: <span><b style="margin-left: 69px">{{ $despachos->fecha->format('d-m-Y') }}</b></span></div>
                    <div style="margin-top:5px">NAVE: <span><b style="margin-left: 75px">{{ $despachos->nave }}</b></span></div>
                    <div style="margin-top:5px">EXPORTADOR: <span><b style="margin-left: 32px">{{ $despachos->exportadora }}</b></span></div>
                    <div style="margin-top:5px">RECIBIDOR: <span><b style="margin-left: 46px">{{ $despachos->recibidor }}</b></span></div>
                    <div style="margin-top:5px">ESPECIE: <span><b style="margin-left: 56px">{{ $despachos->especie }}</b></span></div>
                </div>
            </div>

            <!--Información General-->
            <div class="col-2">
                <div style="margin-top:10px; padding:left:10px" class="text-1">
                    <div>PUERTO ORIGEN: <span><b style="margin-left: 26px">{{ $despachos->puerto_salida }}</b></span></div>
                    <div style="margin-top:5px">PAIS DESTINO: <span><b style="margin-left: 40px">{{ $despachos->pais_destino }}</b></span></div>
                    <div style="margin-top:5px">PUERTO DESTINO: <span><b style="margin-left: 22px">{{ $despachos->puerto_destino }}</b></span></div>
                    <div style="margin-top:5px">PLANTA: <span><b style="margin-left: 72px">{{ $despachos->planta }}</b></span></div>
                    <div style="margin-top:5px">N° CONTENEDOR: <span><b style="margin-left: 26px">{{ $despachos->contenedor }}</b></span></div>
                </div>
            </div>


        </div>
    </section>

    <!--INFORMACION-->
    <section style="margin-top: 15px">
        <div class="col-1">
            <div style="font-size: 10px; padding:left:10px"><b>INFORMACION</b></div>
        </div>
        <br>
        <div style="padding: 10px; border: 1px solid #666666; height: 95px;" class="row-2">
            <!--Información General-->
            <div class="col-2">
                <div style="padding:left:10px" class="text-1">
                    <div>HORA INICIO: <span><b style="margin-left: 39px">{{ $despachos->hora_inicio }}</b></span></div>
                    <div style="margin-top:5px">HORA TERMINO: <span><b style="margin-left: 25px">{{ $despachos->hora_termino }}</b></span></div>
                    <div style="margin-top:5px">N° INSTRUCTIVO: <span><b style="margin-left: 22px">{{ $despachos->instructivo }}</b></span></div>
                    <div style="margin-top:5px"># BOOKING: <span><b style="margin-left: 48px">{{ $despachos->booking }}</b></span></div>
                    <div style="margin-top:5px">CANT. PALLET: <span><b style="margin-left: 33px">{{ $despachos->cant_pallet }}</b></span></div>
                </div>
            </div>

            <!--Información General-->
            <div class="col-2">
                <div style="margin-top:10px; padding:left:10px" class="text-1">
                    <div>T° SETEO: <span><b style="margin-left: 70px">{{ $despachos->temperatura_seteo }}</b></span></div>
                    <div style="margin-top:5px">TIPO TERMOGRAFO 1: <span><b style="margin-left: 10px">{{ $despachos->tipo_termografo }}</b></span></div>
                    <div style="margin-top:5px">TIPO TERMOGRAFO 2: <span><b style="margin-left: 10px">{{ $despachos->tipo_termografo_2 }}</b></span></div>
                    <div style="margin-top:5px">INSPECTOR: <span><b style="margin-left: 58px">{{ $despachos->inspector }}</b></span></div>
                </div>
            </div>


        </div>
    </section>

    <!--SELLOS-->
    <section style="margin-top: 15px">
        <div class="col-1">
            <div style="font-size: 10px; padding:left:10px"><b>SELLOS</b></div>
        </div>
        <br>
        <div style="padding: 10px; border: 1px solid #666666; height: 45px;" class="row-2">
            <!--Información General-->
            <div class="col-2">
                <div style="padding:left:10px" class="text-1">
                    <div>SELLO NAVIERA: <span><b style="margin-left: 25px">{{ $despachos->sellos_naviera }}</b></span></div>
                    <div style="margin-top:5px">SELLO PLANTA: <span><b style="margin-left: 30px">{{ $despachos->sellos_planta }}</b></span></div>
                </div>
            </div>

            <!--Información General-->
            <div class="col-2">
                <div style="margin-top:10px; padding:left:10px" class="text-1">
                    <div>SAG/USDA: <span><b style="margin-left: 26px">{{ $despachos->sellos_sag_usda }}</b></span></div>
                    <div style="margin-top:5px">LAVADO: <span><b style="margin-left: 37px">{{ $despachos->sellos_lavado }}</b></span></div>
                </div>
            </div>


        </div>
    </section>

    <!--TRANSPORTE-->
    <section style="margin-top: 15px">
        <div class="col-1">
            <div style="font-size: 10px; padding:left:10px"><b>TRANSPORTE</b></div>
        </div>
        <br>
        <div style="padding: 10px; border: 1px solid #666666; height: 75px;" class="row-2">
            <!--Información General-->
            <div class="col-2">
                <div style="padding:left:10px" class="text-1">
                    <div>DESPACHADOR: <span><b style="margin-left: 25px">{{ $despachos->despachador }}</b></span></div>
                    <div style="margin-top:5px">EMPRESA: <span><b style="margin-left: 53px">{{ $despachos->empresa_transporte }}</b></span></div>
                    <div style="margin-top:5px">PLACA CAMION: <span><b style="margin-left: 27px">{{ $despachos->patente_camimon }}</b></span></div>
                    <div style="margin-top:5px">PLACA CARRO: <span><b style="margin-left: 31px">{{ $despachos->patente_carro }}</b></span></div>
                </div>
            </div>

            <!--Información General-->
            <div class="col-2">
                <div style="padding:left:10px" class="text-1">
                    <div>N° GUIA: <span><b style="margin-left: 40px">{{ $despachos->numero_guia }}</b></span></div>
                    <div style="margin-top:5px">CHOFER: <span><b style="margin-left: 37px">{{ $despachos->chofer }}</b></span></div>
                    <div style="margin-top:5px">RUT CHOFER: <span><b style="margin-left: 13px">{{ $despachos->rut_chofer }}</b></span></div>
                    <div style="margin-top:5px">CELULAR: <span><b style="margin-left: 33px">{{ $despachos->telefono_chofer }}</b></span></div>
                </div>
            </div>
        </div>
    </section>
    <br>

    <!--RESOLUCION-->
    <section style="margin-top: 15px">
        <div class="col-1">
            <div style="font-size: 13px; padding:left:10px"><b>RESOLUCION: @if($despachos->resolucion == 'APROBADO') <span style="color: green"><b style="margin-left: 20px">{{ $despachos->resolucion }}</b></span> @else <span style="color: red"><b style="margin-left: 20px">{{ $despachos->resulucion }}</b></span> @endif</b></div>
        </div>
    </section>
    <br>


    <!--OBSERVACIONES-->
    <section style="margin-top: 25px">
        <div class="col-1">
            <div style="font-size: 10px; padding:left:10px"><b>OBSERVACIONES</b></div>
        </div>
        <br>
        <div class="row-1">
            <!--Información General-->
            <div class="col-1">
                <div style="padding:left:10px" class="text-1">
                    <p>
                        @if($despachos->observaciones != '')
                            {{ $despachos->observaciones }}
                            @else
                            SIN OBSERVACIONES
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </section>





    <!--EXTERIOR CONTAINER Y VERIFICACION DE CARGA-->
    <section style="margin-top: 25px" class="page_break">
        <div class="row-2">
            <div class="col-2">

                <div style="padding-left:20px; padding-right:20px" class="text-1">
                    <div class="row-1">
                        <table style="width: 100%"  class="table">
                            <thead style="font-size: 11px; color: black; text-align: center; color:black">
                                <tr style="border-bottom: 1px solid black">
                                    <th style="width: 70%"><b>EXTERIOR CONTAINER</b></th>
                                    <th style="width: 30%"></th>
                                </tr>
                            </thead>
                            <tbody style="font-size: 11px; color: black; text-align: center;">
                                <tr>
                                    <td style="font-size: 9px">Verifica número de container impreso</td>
                                    <td style="font-size: 9px">{{ $despachos->numero_exterior_container }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">Verifica y aprueba año de fabricación contenedor</td>
                                    <td style="font-size: 9px">{{ $despachos->fabricacion_exterior_container }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">Sin Agujeros ni roturas en paneles</td>
                                    <td style="font-size: 9px">{{ $despachos->agujeros_exterior_container }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">Sin etiquetas de carga anterior</td>
                                    <td style="font-size: 9px">{{ $despachos->sin_etiquetas_exterior_container }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">Verifica Sello Pre-Trip Vigente</td>
                                    <td style="font-size: 9px">{{ $despachos->sello_pretrip_exterior_container }}</td>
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
                                    <th style="width: 70%"><b>INTERIOR CONTAINER</b></th>
                                    <th style="width: 30%"></th>
                                </tr>
                            </thead>
                            <tbody style="font-size: 11px; color: black; text-align: center;">
                                <tr>
                                    <td style="font-size: 9px">Temperatura pre-enfriado en rango</td>
                                    <td style="font-size: 9px">{{ $despachos->pre_enfriado_interior_container }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">Sin etiquetas de carga anterior</td>
                                    <td style="font-size: 9px">{{ $despachos->sin_etiqueta_interior_container }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">Sin suciedad, polvos o líquidos</td>
                                    <td style="font-size: 9px">{{ $despachos->suciedad_interior_container }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">Seco, libre de condensación o escarcha</td>
                                    <td style="font-size: 9px">{{ $despachos->seco_interior_container }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">Sin evidencias de pestes o plagas</td>
                                    <td style="font-size: 9px">{{ $despachos->plagas_interior_container }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">Sin malos olores</td>
                                    <td style="font-size: 9px">{{ $despachos->olores_interior_container }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">Hermético, libre de puntos de filtración</td>
                                    <td style="font-size: 9px">{{ $despachos->hermetico_interior_container }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">Espacios libres cubiertos con cartón</td>
                                    <td style="font-size: 9px">{{ $despachos->espacios_libres_interior_container }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <br>

     <!--INSPECCION DE CARGA Y VERIFICACION DE CARGA-->
    <section style="margin-top: 200px">
        <div class="row-2">
            <div class="col-2">

                <div style="padding-left:20px; padding-right:20px" class="text-1">
                    <div class="row-1">
                        <table style="width: 100%"  class="table">
                            <thead style="font-size: 11px; color: black; text-align: center; color:black">
                                <tr style="border-bottom: 1px solid black">
                                    <th style="width: 70%"><b>INSPECCION DE CARGA</b></th>
                                    <th style="width: 30%"></th>
                                </tr>
                            </thead>
                            <tbody style="font-size: 11px; color: black; text-align: center;">
                                <tr>
                                    <td style="font-size: 9px">Packing list con detalle de folios</td>
                                    <td style="font-size: 9px">{{ $despachos->packing_list_inspeccion_carga }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">Refrigeración detenida durante consolidación</td>
                                    <td style="font-size: 9px">{{ $despachos->refigeracion_detenida_inspeccion_carga }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">Registros temperaturas a cargo de la planta</td>
                                    <td style="font-size: 9px">{{ $despachos->temperaturas_inspeccion_carga }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">Instalación de bufandas base</td>
                                    <td style="font-size: 9px">{{ $despachos->bufandas_inspeccion_carga }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">Verifica identificación de cajas y marcados</td>
                                    <td style="font-size: 9px">{{ $despachos->identificacion_cajas_inspeccion_carga }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">Verifica estado de cargas y paletizaje</td>
                                    <td style="font-size: 9px">{{ $despachos->estado_carga_inspeccion_carga }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">Altura no sobrepasa demarcación límite</td>
                                    <td style="font-size: 9px">{{ $despachos->altura_inspeccion_carga }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">Registros de temperaturas en ambas caras</td>
                                    <td style="font-size: 9px">{{ $despachos->registro_temp_inspeccion_carga }}</td>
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
                                    <th style="width: 70%"><b>VERIFICACION DE CARGA</b></th>
                                    <th style="width: 30%"></th>
                                </tr>
                            </thead>
                            <tbody style="font-size: 11px; color: black; text-align: center;">
                                <tr>
                                    <td style="font-size: 9px">Verifica Temperatura de Seteo</td>
                                    <td style="font-size: 9px">{{ $despachos->verifica_temperatura_seteo }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">Verifica funcionamiento y postura termógrafos</td>
                                    <td style="font-size: 9px">{{ $despachos->termografos_verificacion_carga }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">Pallets ordenados según carga</td>
                                    <td style="font-size: 9px">{{ $despachos->pallets_ordenados_inspeccion_carga }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">Verifica correcto cierre de carga</td>
                                    <td style="font-size: 9px">{{ $despachos->cierre_carga_inspeccion_carga }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">Verifica información de sellos en documentación</td>
                                    <td style="font-size: 9px">{{ $despachos->sellos_doc_inspeccion_carga }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 9px">Verifica postura de absorvedores de etileno</td>
                                    <td style="font-size: 9px">{{ $despachos->etileno_inspeccion_carga }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>




    <!--PLANO ESTIBA-->
    <section style="margin-top:270px">
        <div class="row-2">

            <div class="col-2">
                <div style="padding-left:10px;" class="text-1">
                    <div style="display: flex;" class="row-2">
                        <div style="font-size: 10px; padding:left:10px"><b>PLANO ESTIBA - IZQUIERDO</b></div>
                    </div>
                    <br>

                    <div class="row-1">
                        <table style="width: 100%"  class="table">
                            <thead style="font-size: 9px; color: black; text-align: center; color:black">
                                <tr style="border-bottom: 1px solid black" class="">
                                    <th>N°</th>
                                    <th>N° PALLET</th>
                                    <th>CAJAS</th>
                                    <th class="no-wrap">T° 1</th>
                                    <th class="no-wrap">T° 2</th>
                                    <th>TERMOGRAFO</th>
                                    <th>SENTIDO</th>
                                    <th>CUMPLE</th>
                                </tr>
                            </thead>
                            <tbody style="font-size: 11px; color: black; text-align: center;">
                                @foreach ($estibaIzquierda as $item)

                                    <tr>
                                        <td style="font-size: 9px">{{ $item->numero_orden }}</td>
                                        <td style="font-size: 9px">{{ $item->numero_pallet }}</td>
                                        <td style="font-size: 9px">{{ $item->cajas }}</td>
                                        <td style="font-size: 9px">{{ $item->temperatura_1 }}</td>
                                        <td style="font-size: 9px">{{ $item->temperatura_2 }}</td>
                                        <td style="font-size: 9px">{{ $item->termografo }}</td>
                                        <td style="font-size: 9px">{{ $item->sentido }}</td>
                                        <td style="font-size: 9px">{{ $item->cumple }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-2">
                <div style="padding-left:10px;" class="text-1">
                    <div style="display: flex;" class="row-2">
                        <div style="font-size: 10px; padding:left:10px"><b>PLANO ESTIBA - DERECHO</b></div>
                    </div>
                    <br>

                    <div class="row-1">
                        <table style="width: 100%"  class="table">
                            <thead style="font-size: 9px; color: black; text-align: center; color:black">
                                <tr style="border-bottom: 1px solid black" class="no-wrap">
                                    <th>N°</th>
                                    <th>N° PALLET</th>
                                    <th>CAJAS</th>
                                    <th class="no-wrap">T° 1</th>
                                    <th class="no-wrap">T° 2</th>
                                    <th>TERMOGRAFO</th>
                                    <th>SENTIDO</th>
                                    <th>CUMPLE</th>
                                </tr>
                            </thead>
                            <tbody style="font-size: 11px; color: black; text-align: center;">
                                @foreach ($estibaDerecha as $item)

                                    <tr>
                                        <td style="font-size: 9px">{{ $item->numero_orden }}</td>
                                        <td style="font-size: 9px">{{ $item->numero_pallet }}</td>
                                        <td style="font-size: 9px">{{ $item->cajas }}</td>
                                        <td style="font-size: 9px">{{ $item->temperatura_1 }}</td>
                                        <td style="font-size: 9px">{{ $item->temperatura_2 }}</td>
                                        <td style="font-size: 9px">{{ $item->termografo }}</td>
                                        <td style="font-size: 9px">{{ $item->sentido }}</td>
                                        <td style="font-size: 9px">{{ $item->cumple }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>




    <!--IMAGENES-->
    @if($imagenesDespachoCount > 0)
        <section class="page_break">
            @foreach ($imagenesDespacho as $item)
                <div style="margin-top: 90px;" class="base-dk">
                    <div style="font-size: 11px; margin-bottom: 10px"><b>{{ $item->descripcion }}</b></div>
                    <img style="width: 90%" src="{{ $imgInspecciones }}{{ $item->imagenes }}" alt="">
                </div>
            @endforeach
        </section>
    @endif


  </body>




</html>
