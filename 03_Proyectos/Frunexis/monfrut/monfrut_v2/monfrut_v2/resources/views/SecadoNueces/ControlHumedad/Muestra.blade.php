@extends('plantillas.Plataforma')
@section('content')
@include('Spinner.Spinner')

<script src="https://code.highcharts.com/stock/highstock.js"></script>

<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">

            <!--begin::Toolbar container-->
            <div id="kt_app_toolbar_container" class="app-container  d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-5 flex-column justify-content-center my-0">CONTROL DE HUMEDAD NUECES | FECHA INICIO: {{ $controles->fecha_inicio->format('d-m-Y') }} | CSG: {{ $controles->csg }} | PROD: {{ $controles->productor }} | LOTE V.: {{ $controles->lote_verde }} | {{ $controles->exportadora }} | COD: {{ $controles->codigo }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('secadoNueces.controlHumedad.index') }}" class="text-muted text-hover-primary">Registros</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Control Humedad</li>
                    </ul>
                </div>
            </div>
            <!--end::Toolbar container-->
        </div>


        <!--end::Toolbar-->
        <!--begin::Content-->
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container">

                <!--HEADER-->
                @include('Includes.SecadoNueces.ControlHumedad.Header')

                <div class="card no-border shadow">
                    <div class="card-body">

                        <div class="row">

                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2 d-flex justify-content-end">
                                <div class="d-grid gap-2 d-sm-flex d-md-flex justify-content-md-end">

                                   <div class="d-flex flex-wrap">
                                        <button class="btn btn-outline btn-outline-dashed btn-outline-primary btn-active-light-primary btn-sm mr-3 mb-3" data-bs-toggle="modal" data-bs-target="#muestraData" onclick="NotaCascaraSemilla();">
                                            Cáscara + Semilla
                                            <i style="font-size:15px" class="fa-regular fa-clipboard ml-2"></i>
                                        </button>

                                        <button class="btn btn-outline btn-outline-dashed btn-outline-primary btn-active-light-primary btn-sm mr-3 mb-3" data-bs-toggle="modal" data-bs-target="#muestraDataSemilla" onclick="NotaSemilla();">
                                            Semilla
                                            <i style="font-size:15px" class="fa-regular fa-clipboard ml-2"></i>
                                        </button>
                                   </div>

                                    <button class="btn btn-outline btn-outline-dashed btn-outline-info btn-active-light-info btn-sm mb-3" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end" data-kt-menu-overflow="true">
                                        Cambiar Secador
                                        <span class="svg-icon svg-icon-2">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <rect opacity="0.5" x="11" y="18" width="13" height="2" rx="1" transform="rotate(-90 11 18)" fill="currentColor"/>
                                            <path d="M11.4343 15.4343L7.25 11.25C6.83579 10.8358 6.16421 10.8358 5.75 11.25C5.33579 11.6642 5.33579 12.3358 5.75 12.75L11.2929 18.2929C11.6834 18.6834 12.3166 18.6834 12.7071 18.2929L18.25 12.75C18.6642 12.3358 18.6642 11.6642 18.25 11.25C17.8358 10.8358 17.1642 10.8358 16.75 11.25L12.5657 15.4343C12.2533 15.7467 11.7467 15.7467 11.4343 15.4343Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                    </button>

                                    <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg-light-primary fw-semibold w-200px py-3" data-kt-menu="true">
                                        <!--begin::Heading-->
                                        <div class="menu-item px-3">
                                            <div class="menu-content text-muted pb-2 px-3 fs-8 text-uppercase">SECADORES ACTIVOS</div>
                                        </div>
                                        <!--end::Heading-->
                                        <!--begin::Menu item-->
                                       @foreach ($secadoresActivos as $item)
                                        @if ($item->id != $controles->id)
                                            <div class="menu-item px-3">
                                                <a class="menu-link px-3" href="{{ route('secadoNueces.controlHumedad.muestras.index', $item->id) }}">{{ $item->secador }}</a>
                                            </div>
                                        @endif
                                       @endforeach
                                </div>
                            </div>
                        </div>

                        <!--MODAL MUESTRA-->
                        @include('Includes.SecadoNueces.ControlHumedad.ModalMuestra')


                        <!--Tabla Registros-->
                        <div class="table-responsive mt-5">
                            <table id="MuestrasProcesos" class="table table-row-bordered text-center table-hover border  nowrap compact  gy-1 mb-5">
                                <thead  class="azul-tabla text-white">

                                    <tr  class="fw-bold fs-7 text-center">
                                        <th class="border"></th>
                                        <!--Editar Muestra-->
                                        <th class="text-center border px-2"></th>
                                        <th class="text-center border px-2">Calificación</th>
                                        <th class="text-center border px-2">ID</th>
                                        <th class="text-center border px-2">Fecha</th>
                                        <th class="text-center border px-2">Hora</th>
                                        <th class="text-center border px-2">Tipo Muestra</th>
                                        <th class="text-center border px-2">% Humedad Arriba S+C</th>
                                        <th class="text-center border px-2">% Humedad Abajo S+C</th>
                                        <th class="text-center border px-2">% Humedad AVG S+C</th>
                                        <th class="text-center border px-2">% Humedad Semilla</th>
                                        <th class="text-center border px-2">Observaciones</th>
                                        <th class="border px-3"></th>
                                    </tr>
                                </thead>
                                <tbody class="fs-7 text-center">
                                    @foreach ($muestras as $item)
                                        <tr>
                                            <!--Info General-->
                                            <td><span style="display: none">{{ $item->id }}</span></td>

                                            <!--Editar Muestra-->
                                            <td>
                                                @if ($item->tipo_muestra == 'CASCARA-SEMILLA')
                                                    <a href="{{ route('secadoNueces.controlHumedad.CascaraSemilla.edit', $item->id) }}" class="d-flex justify-content-center">
                                                    @else
                                                    <a href="{{ route('secadoNueces.controlHumedad.Semilla.edit', $item->id) }}" class="d-flex justify-content-center">
                                                @endif

                                                    <button class="btn btn-icon btn-light-linkedin btn-sm">
                                                        <span class="svg-icon svg-icon-2">
                                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="currentColor"/>
                                                            <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="currentColor"/>
                                                            </svg>
                                                        </span>
                                                    </button>
                                                </a>
                                            </td>

                                            <!--Nota Calidad y Condición-->
                                            <td>
                                                <span style="background-color: {{ $item->color_calificacion }}" class="badge text-white badge-sm">{{ $item->calificacion }}</span>
                                            </td>

                                            <td>{{ $item->id }}</td>
                                            <td>{{ $item->fecha_muestra->format('d-m-Y') }}</td>
                                            <td>{{ $item->hora }}</td>
                                            <td><b>{{ $item->tipo_muestra }}</b></td>
                                            <td>@if($item->humedad_arriba_cs != NULL) {{ $item->humedad_arriba_cs }} @else <b>--</b> @endif</td>
                                            <td>@if($item->humedad_abajo_cs != NULL) {{ $item->humedad_abajo_cs }} @else <b>--</b> @endif</td>
                                            <td>@if($item->humedad_promedio_cs != NULL) {{ $item->humedad_promedio_cs }} @else <b>--</b> @endif</td>
                                            <td>@if($item->humedad_semilla != NULL) {{ $item->humedad_semilla }} @else <b>--</b> @endif</td>
                                            <td>{{ $item->observaciones }}</td>

                                            <!--Eliminar-->
                                            <td class="px-3">
                                                <!--Eliminar-->
                                                <form  method="POST" class="Registro-delete" action="{{ route('secadoNueces.controlHumedad.muestras.delete', $item->id) }}">
                                                    @csrf
                                                    @method('delete')

                                                    <button class="btn btn-icon btn-light-youtube btn-sm">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>

            </div>


            <!--Seccion de Gráfica-->
            @if ($muestrasCount > 0)
                <section class="mt-3">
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
                </section>
            @endif


        </div>
    </div>
</div>


@endsection


@section('js')

<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>



<!--FUNCION CALIFICACION CASCARA + SEMILLA-->
<script>
    function NotaCascaraSemilla(){

        const dataCascaraSemilla     =  @json($notasDataCascaraSemillas);
        const rangoMaxCascaraSemila  =  @json($rangoMaxCascaraSemillas);
        const rangoMinCascaraSemila  =  @json($rangoMinCascaraSemillas);

        var CascaraSemillaArriba   = Number(document.getElementById("humedad_arriba_cs").value);
        var CascaraSemillaAbajo    = Number(document.getElementById("humedad_abajo_cs").value);


        var SumaCascaraSemilla          = CascaraSemillaArriba+CascaraSemillaAbajo;

        //COUNT REGISTROS
        if(CascaraSemillaArriba > 0){
            var countCascaraSemillaArriba = 1;
        } else {
            var countCascaraSemillaArriba = 0;
        }

        if(CascaraSemillaAbajo > 0){
            var countCascaraSemillaAbajo = 1;
        } else {
            var countCascaraSemillaAbajo = 0;
        }



        var sumaCountCascaraSemilla   = countCascaraSemillaArriba+countCascaraSemillaAbajo;

        if(sumaCountCascaraSemilla > 0){
            var ResultCascaraSemilla      = SumaCascaraSemilla/sumaCountCascaraSemilla;
        } else {
            var ResultCascaraSemilla      = 0;
        }

        console.log(ResultCascaraSemilla);


        document.getElementById("humedad_promedio_cs").value = Number(ResultCascaraSemilla).toFixed(1);



        dataCascaraSemilla.forEach(item => {

            if(sumaCountCascaraSemilla > 0){

                if(ResultCascaraSemilla >= item.rango_min && ResultCascaraSemilla <= item.rango_max){

                    // console.log(item.calificacion);
                    document.getElementById("calificacion_cs").value = item.calificacion;
                    document.getElementById("calificacion_cs").style.background = item.color;
                    document.getElementById("calificacion_cs").style.color = "white";
                    document.getElementById("color_calificacion").value = item.color;
                    document.getElementById("aviso_cs").innerHTML = "";


                } else if(ResultCascaraSemilla > rangoMaxCascaraSemila){

                    document.getElementById("aviso_cs").innerHTML = "<h1 class='text-danger font-weight-bold fs-7'>ATENCIÓN! TU EVALUACION ES MAYOR AL RANGO DE CONTROL PARA CASCARA+SEMILLA, RECOMENDAMOS CAMBIAR A EVALUACION DE SEMILLA O CONSULTAR A TU ADMINISTRADOR DEL SISTEMA</h1>";
                    document.getElementById("calificacion_cs").value = "";
                    document.getElementById("calificacion_cs").style.background = "";
                    document.getElementById("color_calificacion").value = "";

                } else if(ResultCascaraSemilla < rangoMinCascaraSemila){

                    document.getElementById("aviso_cs").innerHTML = "<h1 class='text-danger font-weight-bold fs-7'>ATENCIÓN! TU EVALUACION ES MENOR AL RANGO DE CONTROL PARA CASCARA+SEMILLA, RECOMENDAMOS CONSULTAR A TU ADMINISTRADOR DEL SISTEMA</h1>";
                    document.getElementById("calificacion_cs").value = "";
                    document.getElementById("calificacion_cs").style.background = "";
                    document.getElementById("color_calificacion").value = "";

                }


            } else {
                    document.getElementById("aviso_cs").innerHTML = "";
                    document.getElementById("calificacion_cs").value = "";
                    document.getElementById("calificacion_cs").style.background = "";
                    document.getElementById("color_calificacion").value = "";

                }



        });

    }
</script>



<!--FUNCION CALIFICACION  SEMILLA-->
<script>
    function NotaSemilla(){

        const dataSemilla     =  @json($notasDataSemillas);
        const rangoMaxSemila  =  @json($rangoMaxSemillas);
        const rangoMinSemila  =  @json($rangoMinSemillas);

        var HumedadSemilla   = Number(document.getElementById("humedad_semilla").value);


        dataSemilla.forEach(item => {

            if(HumedadSemilla > 0){

                if(HumedadSemilla >= item.rango_min && HumedadSemilla <= item.rango_max){

                    console.log(item.calificacion);
                    document.getElementById("calificacion_semilla").value = item.calificacion;
                    document.getElementById("calificacion_semilla").style.background = item.color;
                    document.getElementById("calificacion_semilla").style.color = "white";
                    document.getElementById("color_calificacion_semilla").value = item.color;
                    document.getElementById("aviso_semilla").innerHTML = "";


                } else if(HumedadSemilla > rangoMaxSemila){

                    document.getElementById("aviso_semilla").innerHTML = "<h1 class='text-danger font-weight-bold fs-7'>ATENCIÓN! TU EVALUACION ES MAYOR AL RANGO DE CONTROL PARA SEMILLA, RECOMENDAMOS  CONSULTAR A TU ADMINISTRADOR DEL SISTEMA</h1>";
                    document.getElementById("calificacion_semilla").value = "";
                    document.getElementById("calificacion_semilla").style.background = "";
                    document.getElementById("color_calificacion_semilla").value = "";

                } else if(HumedadSemilla < rangoMinSemila){

                    document.getElementById("aviso_semilla").innerHTML = "<h1 class='text-danger font-weight-bold fs-7'>ATENCIÓN! TU EVALUACION ES MENOR AL RANGO DE CONTROL PARA SEMILLA, RECOMENDAMOS CONSULTAR A TU ADMINISTRADOR DEL SISTEMA</h1>";
                    document.getElementById("calificacion_semilla").value = "";
                    document.getElementById("calificacion_semilla").style.background = "";
                    document.getElementById("color_calificacion_semilla").value = "";

                }


            } else {

                document.getElementById("aviso_semilla").innerHTML = "";
                document.getElementById("calificacion_semilla").value = "";
                document.getElementById("calificacion_semilla").style.background = "";
                document.getElementById("color_calificacion_semilla").value = "";

            }



        });

    }
</script>




<!--VALIDATE CALIFICACION CASCARA + SEMILLA-->
<script>
    function ValidateCascaraSemilla(e){

        var ValidateCalificacion = $('#calificacion_cs').val();

            if(ValidateCalificacion == ""){

                Swal.fire({
                    text: "Lo sentimos tener una calificación en la evaluación o al menos revisar 1 muestra de humedad es obligatorio, revisa tus datos",
                    icon: "error",
                    buttonsStyling: false,
                    confirmButtonText: "Ok, Salir!",
                    customClass: {
                    confirmButton: "btn  btn-danger"
                    }
                });

            e.preventDefault();


            } else {
                return true;
            }


    }
</script>



<!--VALIDATE CALIFICACION SEMILLA-->
<script>
    function ValidateSemilla(e){

        var ValidateCalificacion = $('#calificacion_semilla').val();

            if(ValidateCalificacion == ""){

                Swal.fire({
                    text: "Lo sentimos tener una calificación en la evaluación es obligatorio, revisa tus datos",
                    icon: "error",
                    buttonsStyling: false,
                    confirmButtonText: "Ok, Salir!",
                    customClass: {
                    confirmButton: "btn  btn-danger"
                    }
                });

            e.preventDefault();


            } else {
                return true;
            }


    }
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

                    //     series: [{
                    //     name: 'Hestavollane',
                    //     data: [
                    //     0.2, 0.8, 0.8, 0.8, 1, 1.3, 1.5, 2.9, 1.9, 2.6, 1.6, 3, 4, 3.6,
                    //     5.5, 6.2, 5.5, 4.5, 4, 3.1, 2.7, 4, 2.7, 2.3, 2.3, 4.1, 7.7, 7.1,
                    //     5.6, 6.1, 5.8, 8.6, 7.2, 9, 10.9, 11.5, 11.6, 11.1, 12, 12.3, 10.7,
                    //     9.4, 9.8, 9.6, 9.8, 9.5, 8.5, 7.4, 7.6
                    //     ]

                    // }, {
                    //     name: 'Vik',
                    //     data: [
                    //     0, 0, 0.6, 0.9, 0.8, 0.2, 0, 0, 0, 0.1, 0.6, 0.7, 0.8, 0.6, 0.2,
                    //     0, 0.1, 0.3, 0.3, 0, 0.1, 0, 0, 0, 0.2, 0.1, 0, 0.3, 0, 0.1, 0.2,
                    //     0.1, 0.3, 0.3, 0, 3.1, 3.1, 2.5, 1.5, 1.9, 2.1, 1, 2.3, 1.9, 1.2,
                    //     0.7, 1.3, 0.4, 0.3
                    //     ]
                    // }]


                });
</script>






<!--Guardar-->
<script>
    $('.Registro-guardar').submit(function(g){
         g.preventDefault();
       this.submit();
       });
</script>

@if (session('Guardar-registro') == 'ok')
<script>
    toastr.success('Registro creado exitosamente!', 'Guardado!', { "closeButton": true });
</script>
@endif


<!--Validacion-->
@if (session('Validacion') == 'ok')
<script>
    Swal.fire({
            text: "Lo sentimos esta especie ya se encuentra en uso, intenta con otra",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });
</script>
@endif


<!--Update-->
<script>
    $('.Registro-update').submit(function(g){
         g.preventDefault();
       this.submit();
       });
</script>

@if (session('Update-registro') == 'ok')
<script>
    toastr.success('Registro actualizado exitosamente!', 'Actualizado!', { "closeButton": true });
</script>
@endif



<!-------------Eliminar----------->
@if (session('Delete-registro') == 'ok')
<script>
  Swal.fire(
    'Operación exitosa!',
    '',
    'success')
</script>
@endif

<script>
  $('.Registro-delete').submit(function(e){
    e.preventDefault();
    Swal.fire({
    title: 'Esta seguro de eliminar este registro?',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#00796b',
    cancelButtonColor: '#83151a',
    cancelButtonText:'Cancelar',
    confirmButtonText: 'Si, Eliminar!'
    }).then((result) => {
    if (result.isConfirmed) {
    /**/
        this.submit();
    }
    })
  });
</script>


<script>
    window.onload=NotaCascaraSemilla();
    window.onload=NotaSemilla();
</script>

@endsection
