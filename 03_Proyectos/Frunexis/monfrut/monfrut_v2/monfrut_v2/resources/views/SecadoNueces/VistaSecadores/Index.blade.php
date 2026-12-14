<!DOCTYPE html>
<html lang="en">
<head>





    <meta charset="utf-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="shortcut icon" href="{{ asset('img/logo/favicon.ico') }}" />
    {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous"> --}}
    <title>Vista Secadores</title>

    <!-- ANIMATE CSS-->
    <link rel="stylesheet"  href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    {{-- ICONOS FONT AWESOME --}}
    <link rel="stylesheet" href="{{ asset('fontawesome/css/all.min.css') }}">


    <link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />




    <!--begin::Fonts(mandatory for all pages)-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&family=PT+Sans:ital,wght@0,400;0,700;1,400;1,700&family=Poppins:wght@200;300;400;500&display=swap" rel="stylesheet">



    <script  src="https://code.highcharts.com/stock/highstock.js"></script>

    <!--HightCharts-->
    <script  src="https://code.highcharts.com/highcharts.js"></script>
    <script  src="https://code.highcharts.com/modules/exporting.js"></script>
    <script  src="https://code.highcharts.com/modules/export-data.js"></script>
    <script  src="https://code.highcharts.com/modules/accessibility.js"></script>
    <script  src="{{ asset('js/moment.min.js') }}"></script>



    <style>
        body {
            font-family: "Poppins", serif;
            font-weight: 400;
            font-style: normal;
            background-color: #031b33; /* Cambia este color según tu diseño */
        }

        #bodyLoading {
            display: none;
            opacity: 0;
            transition: opacity 0.5s ease;
        }

        #bodyLoading.visible {
            display: block;
            opacity: 1;
        }

    </style>


</head>

@php
    use App\Models\SecadoNueces\Control\ControlHumedadMuestra;
    use App\Models\SecadoNueces\Control\ControlHumedad;
@endphp

    <body id="bodyLoading">


        <div style="max-height: 37px; min-height:37px" class="bg-white flex justify-between">
           <div class="pl-3">
                <img style="width: 70px" class="mt-[-4px]" src="{{ asset('img/logo/logo.png') }}" alt="">
           </div>

           <div class="content-center">
                <div style="color: black" class="font-medium">CONTROL HUMEDAD SECADO DE NUECES</div>
            </div>

            <div class="content-center">
                <div class="font-medium mr-4" id="reloj"></div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 pt-2 mx-2">

            @foreach ($secadores as $index => $item)
                @php
                    $fechaInicio           = $item->fecha_inicio;
                    $fechaActual           = $fecha;
                    $diasSecadorActivo     = $fechaInicio->diffInDays($fechaActual);
                    $horasSecadorActivo    = $fechaInicio->diffInHours($fechaTime); // Horas completas
                    $diasFraccionActivo    = $horasSecadorActivo/24;

                    $muestrasTake_2           = ControlHumedadMuestra::orderBy('id', 'Desc')->where('control_id', $item->id)->take(2)->get();
                    $muestrasCount            = ControlHumedadMuestra::orderBy('id', 'Desc')->where('control_id', $item->id)->count();

                     if($muestrasCount > 0){
                        $Ultimamuestra            = ControlHumedadMuestra::orderBy('id', 'Desc')->where('estado', 'Activo')->latest()->first();
                        $ultima_muestraSecador    = $Ultimamuestra->secador_id;

                        $ultimoId           = ControlHumedadMuestra::latest()->first();
                        $ultimo_id          = $ultimoId->id;
                    }  else {
                        $ultimo_id                = 1;
                        $ultima_muestraSecador    = NULL;
                    }

                @endphp


            <input type="hidden" value="{{ $ultimo_id }}" id="ultimoId">

            @if ($muestrasCount > 0)





                @if($Ultimamuestra->secador_id == $item->secador_id)
                    <div class="bg-white shadow-lg rounded-sm animate__animated animate__fadeInDown mb-4 mx-2">
                    <div  class="w-full bg-violet-700 text-white font-medium text-center flex justify-between py-1">
                       <div></div>
                       <div class="text-lg"> {{ $item->secador }}</div>
                       <div class="mr-2 flex">

                        <div class="mr-4 cursor-pointer"  data-bs-toggle="modal" data-bs-target="#DataModalSecadores{{ $item->id }}"><i class="fa-regular fa-eye text-white"></i></div>

                         <a href="{{ route('secadoNueces.controlHumedad.informeWeb', $item->url) }}" target="_blank">
                            <i class="fa-solid fa-paperclip text-white"></i>
                         </a>
                    </div>
                    </div>
                @else
                    <div class="bg-white shadow-lg rounded-sm cursor-pointer md:hover:scale-105 md:transition-all md:ease-in mb-4 mx-4 md:mx-2 lg:mx-1 xl:mx-1">
                    <div  class="w-full bg-cyan-500 text-white font-medium text-center flex justify-between py-1">
                        <div></div>
                        <div class="text-lg"> {{ $item->secador }}</div>
                        <div class="mr-2 flex">

                            <div class="mr-4"  data-bs-toggle="modal" data-bs-target="#DataModalSecadores{{ $item->id }}"><i class="fa-regular fa-eye text-white"></i></div>

                             <a href="{{ route('secadoNueces.controlHumedad.informeWeb', $item->url) }}" target="_blank">
                                <i class="fa-solid fa-paperclip text-white"></i>
                             </a>
                        </div>
                    </div>
                @endif

                    <div class="flex flex-wrap px-1 justify-between mt-1 mb-1">
                        <div class="font-medium text-sm">{{ $item->fecha_inicio->format('d-m-Y') }}</div>
                        <div class="font-medium text-sm">DIAS: {{ number_format($diasFraccionActivo, 1, ",", " ") }}</div>
                        <div class="font-medium text-sm">Hr: {{ $horasSecadorActivo }}</div>
                        <div class="font-medium text-sm">{{ $item->csg }}</div>
                    </div>

                    <div class="flex justify-between">
                        @foreach ($muestrasTake_2 as $key)

                      @php

                            $ultimaMuestra       = ControlHumedadMuestra::where('control_id', $key->control_id)->latest()->first();
                            $ultimaHora          = $ultimaMuestra->fecha_muestra;
                            $difHoras            = $ultimaHora->diffInHours($fechaTime); // Horas completas
                            $difMinutos          = $ultimaHora->diffInMinutes($fechaTime)  % 60;

                      @endphp

                            <div class="border-r-[3px] border-slate-300 rounded-sm px-3 py-1 w-full text-center">

                                        @if ($key->tipo_muestra == 'CASCARA-SEMILLA')
                                            <div class="text-lg font-medium">C+S - <span class="text-stone-400 text-sm">% H.</span></div>
                                            <div class="flex justify-between text-sm">
                                            <div>
                                                <div class="flex">
                                                    <i class="fa-solid fa-arrow-up text-stone-400 mt-1"></i>
                                                    <div class="ml-2 font-medium text-[13px]">{{ $key->humedad_arriba_cs }}</div>
                                                </div>

                                                <div class="flex">
                                                    <i class="fa-solid fa-arrow-down text-stone-400 mt-1"></i>
                                                    <div class="ml-2 font-medium text-[13px]">{{ $key->humedad_abajo_cs }}</div>
                                                </div>

                                                <div class="flex">
                                                    <div class="text-stone-400">AVG</div>
                                                    <div class="ml-2 font-medium text-[13px]">{{ $key->humedad_promedio_cs }}</div>
                                                </div>
                                            </div>

                                            <div>
                                                <div class="flex justify-center">
                                                    <div class="ml-2 font-medium">{{ $key->fecha_muestra->format('d-m') }}</div>
                                                </div>

                                                <div class="flex justify-center">
                                                    <div class="ml-2 font-medium">{{ $key->hora }}</div>
                                                </div>

                                                <div class="flex justify-center">
                                                    <div><span class="px-5 rounded-lg text-white bg-[{{ $key->color_calificacion }}]"">{{ Str::substr($key->calificacion, 0,1) }}</span></div>
                                                </div>
                                            </div>
                                        @else
                                            <div class="text-sm font-medium border-2 border-indigo-300 rounded-lg">SEMILLA - <span class="text-stone-400 text-sm">% H.</span></div>
                                            <div class="flex justify-between text-sm">
                                            <div class="pt-1">
                                                <div class="flex">
                                                    <div class="ml-2 font-medium text-[16px]">{{ $key->humedad_semilla }}</div>
                                                </div>

                                                <div class="flex justify-center mt-[6px]">
                                                    <div><span class="px-5 rounded-lg text-white bg-[{{ $key->color_calificacion }}]"">{{ Str::substr($key->calificacion, 0,1) }}</span></div>
                                                </div>
                                            </div>

                                            <div class="pt-1">
                                                <div class="flex justify-center">
                                                    <div class="ml-2 font-medium">{{ $key->fecha_muestra->format('d-m') }}</div>
                                                </div>

                                                <div class="flex justify-center mt-2">
                                                    <div class="ml-2 font-medium">{{ $key->hora }}</div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>


                            </div>
                        @endforeach

                    </div>

                    <div class="w-full border-t-2 border-t-lime-600 font-medium mt-2">
                       <div class="flex justify-between mt-1">
                            <div class="ml-2 flex">
                                <i class="fa-solid fa-clock-rotate-left"></i>
                                @if($muestrasCount > 0) <div class="text-sm ml-2">{{ $difHoras }} Hr {{ $difMinutos }} min</div> @endif
                            </div>

                            <div class="mr-2 flex">
                                <div class="text-sm ml-2">Lote V: {{ $key->lote_verde }}</div>
                            </div>
                       </div>
                    </div>
                </div>






                <!--MODAL SECADORES-->
                <div class="modal fade" tabindex="-1" id="DataModalSecadores{{ $item->id }}">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content no-border">
                            <div style="height: 60px" class="modal-header no-border azul-tabla">
                                <h3  class="modal-title text-black text-lg font-medium">CONTROL HUMEDAD SECADO DE NUECES | <span class="ml-2 text-primary">SECADOR: {{ $item->secador }}</span></h3>
                                <div class="btn btn-icon btn-sm ms-2 hover:text-white hover:bg-[#031b33]" data-bs-dismiss="modal" aria-label="Close">
                                    <i class="fa-solid fa-xmark"></i>
                                </div>
                            </div>

                            <div class="modal-body">

                                <div id="chart-{{ $index }}"></div>

                                @php
                                    $muestras                 = ControlHumedadMuestra::orderBy('id', 'Desc')->where('control_id', $item->id)->get();
                                @endphp

                                <script>

                                        var MuestrasTotal = @json($muestras);


                                        var fechaMuestra        = [];
                                        var horas = [];
                                        var humedadArriba = [];
                                        var humedadAbajo = [];
                                        var humedadSemilla = [];

                                        // Procesar los datos con foreach
                                        MuestrasTotal.forEach(dato => {
                                            horas.push(dato.hora);
                                            fechaMuestra.push(moment(dato.fecha_muestra).format('DD-MM-YY'));
                                            humedadArriba.push(parseFloat(dato.humedad_arriba_cs));
                                            humedadAbajo.push(parseFloat(dato.humedad_abajo_cs));
                                            humedadSemilla.push(parseFloat(dato.humedad_semilla));
                                        });

                                        // Crear las categorías concatenadas
                                        var categorias = horas.map((hora, index) => `${hora} / ${fechaMuestra[index]}`);




                                        Highcharts.chart('chart-{{ $index }}', {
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

                                <!--INFORMACION SECADOR-->
                                <div class="grid grid-cols-1 md:grid-cols-1 lg:grid-cols-2 xl:grid-cols-2">
                                    <div>
                                        <div class="font-medium text-md"><span class="text-gray-500 mr-2">SECADOR:</span> {{$item->secador}}</div>
                                        <div class="font-medium text-md mt-2"><span class="text-gray-500 mr-2">TIPO SECADOR:</span> {{$item->tipo_secador}}</div>
                                        <div class="font-medium text-md mt-2"><span class="text-gray-500 mr-2">ESPECIE:</span> {{$item->especie}}</div>
                                        <div class="font-medium text-md mt-2"><span class="text-gray-500 mr-2"> PRODUCTOR:</span> {{$item->productor}}</div>
                                    </div>

                                    <div>
                                        <div class="font-medium text-md mt-2"><span class="text-gray-500 mr-2">CSG:</span> {{$item->csg}}</div>
                                        <div class="font-medium text-md mt-2"><span class="text-gray-500 mr-2">VARIEDAD:</span> {{$item->variedad}}</div>
                                        <div class="font-medium text-md mt-2"><span class="text-gray-500 mr-2">FECHA INICIO:</span> {{$item->fecha_inicio->format('d-m-Y') }}</div>
                                        <div class="font-medium text-md mt-2"><span class="text-gray-500 mr-2">FECHA TERMINO:</span> @if($item->fecha_termino != "") {{$item->fecha_termino->format('d-m-Y') }} @else SIN INFO @endif</div>
                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>
                </div>

                @endif

            @endforeach


        </div>




        {{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>--}}
        <script src="https://cdn.tailwindcss.com"></script>
         <!--Jquery-->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>


        <script src="{{  asset('assets/plugins/global/plugins.bundle.js') }}"></script>
		<script src="{{  asset('assets/js/scripts.bundle.js') }}"></script>



    <script type="text/javascript">
        // window.onload = function () {
        //     setTimeout(function() {
        //         document.getElementById("bodyLoading").style.display = "";
        //     }, 200);
        // }

        window.onload = function () {
            setTimeout(function () {
                const bodyLoading = document.getElementById("bodyLoading");
                if (bodyLoading) {
                    bodyLoading.classList.add("visible");
                }
            }, 200);
        };
    </script>


    <!--Verificar API Datos-->
    <script>

            let intervalId;
            let isPageVisible = true;

            let lastId = Number(document.getElementById("ultimoId").value);

            console.log(lastId);

            function startInterval() {
            intervalId = setInterval(() => {
                if (isPageVisible) {

                    fetch('https://monfrutv2.qcmanager.cl/api/secadores/muestras') // URL de la API
                    // fetch('http://monfrutv2.test/api/secadores/muestras') // URL de la API
                            .then(response => {
                                if (!response.ok) {
                                    throw new Error('Error al obtener los datos de la API');
                                }
                                return response.json(); // Convierte la respuesta a JSON
                            })
                            .then(data => {
                                if (data.length > 0) {
                                    // Opción 1: Obtener el último registro basado en la posición del arreglo
                                    // const lastRecord = data[data.length - 1];
                                    // console.log('Último registro por posición:', lastRecord);

                                    // Opción 2: Obtener el último registro basado en un campo (ejemplo: id)
                                    const sortedById = [...data].sort((a, b) => b.id - a.id); // Orden descendente por ID
                                    const lastRecordById = sortedById[0];

                                    // console.log('Último registro por ID:', lastRecordById.id);

                                    if(lastRecordById.id == lastId){
                                        console.log('no existen registros');
                                    } else {
                                        console.log('EXISTE UN NUEVO REGISTRO!!!');


                                        location.reload();

                                        // toastr.success('EXISTE UN NUEVO REGISTRO!!!');
                                    }



                                } else {
                                    console.log('No hay registros disponibles.');
                                }
                            })
                            .catch(error => {
                                console.error('Error:', error);
                            });



                            const fecha = new Date();
                            const horas = String(fecha.getHours()).padStart(2, '0');
                            const minutos = String(fecha.getMinutes()).padStart(2, '0');
                            // const segundos = String(fecha.getSeconds()).padStart(2, '0');

                            const horaActual = `${horas}:${minutos}`;

                            document.getElementById('reloj').textContent = horaActual;

                }
            }, 30000);
        }



        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                isPageVisible = false;  // La página no está visible
            } else {
                isPageVisible = true;   // La página está visible
            }
        });

        startInterval();
    </script>


    <!--Actualización en tiempo-->
    <script>
        function actualizarReloj() {
            location.reload();
        }

        // Actualizar el reloj cada 3 Minutos
        setInterval(actualizarReloj, 180000);

        // setInterval(actualizarReloj, 60000);

    </script>

    <!--Pantalla Completa-->
    {{-- <script>
        document.addEventListener('DOMContentLoaded', () => {
            const fullscreenButton = document.getElementById('fullscreenButton');

            // Restaurar pantalla completa si estaba activa antes
            if (localStorage.getItem('fullscreen') === 'true') {
                document.documentElement.requestFullscreen();
            }

            fullscreenButton.addEventListener('click', () => {
                const docElement = document.documentElement;

                if (!document.fullscreenElement) {
                    docElement.requestFullscreen()
                        .then(() => localStorage.setItem('fullscreen', 'true'))
                        .catch(err => console.error(`Error al entrar en pantalla completa: ${err}`));
                } else {
                    document.exitFullscreen()
                        .then(() => localStorage.setItem('fullscreen', 'false'))
                        .catch(err => console.error(`Error al salir de pantalla completa: ${err}`));
                }
            });
        });
    </script> --}}




    </body>
</html>
