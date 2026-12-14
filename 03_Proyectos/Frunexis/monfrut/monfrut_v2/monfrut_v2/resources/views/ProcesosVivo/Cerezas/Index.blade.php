@extends('plantillas.Plataforma')
@section('content')
@include('Spinner.Spinner')




<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">

            <!--begin::Toolbar container-->
            <div id="kt_app_toolbar_container" class="app-container  d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">PROCESOS EN VIVO | CEREZAS</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('home') }}" class="text-muted text-hover-primary">Home</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Procesos</li>
                    </ul>
                </div>


            </div>
            <!--end::Toolbar container-->
        </div>
        <!--end::Toolbar-->
        <!--begin::Content-->

        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container">
                <div class="card no-border shadow">
                    <div class="card-body">

                        <!--LISTADO DE PROCESOS-->
                        <section class="mt-5">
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
                                        <h5 class="fs-7 ml-3">ULTIMO PROCESO REGISTRADO</h5>
                                    </div>
                                    <div class="separator separator-dotted border-secondary my-1"></div>
                                </div>
                            </div>
                        </section>
                        <br>


                        <!--Tablas-->
                        <section>
                            <div class="table-responsive scroll-table">
                                <table class="table table-hover table-row-bordered no-wrap gy-1">
                                    <thead class="azul-tabla text-white">
                                        <tr class="fw-bold fs-7">
                                            <th class="border text-center"><span>Live</span></th>
                                            <th class="border text-center">N° Proceso</th>
                                            <th class="border text-center">Código</th>
                                            <th class="border text-center">Fecha Proceso</th>
                                            <th class="border text-center">Exportadora</th>
                                            <th class="border text-center">Variedad</th>
                                            <th class="border text-center">CSG</th>
                                            <th class="border text-center">Productor</th>
                                            <th class="border text-center">Campo/Predio</th>
                                            <th class="border text-center px-2">Especie</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-center">
                                        <tr>
                                            <!--Visual Vivo-->
                                            <td class="px-3">
                                                <a href="{{ route('ProcesosVivo.cerezas.VivoIndex', $procesos->id) }}" target="_blank" class="btn btn-icon btn-sm btn-white pulse pulse-danger">
                                                    <img src="{{ asset('img/svg/video.png') }}" width="23px" alt="">
                                                    <span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span>
                                                    </img>
                                                    <span class="pulse-ring"></span>
                                                </a>
                                            </td>

                                            <td>{{ $procesos->proceso }}</td>
                                            <td>{{ $procesos->codigo }}</td>
                                            <td>{{ $procesos->fecha_proceso->format('d-m-Y') }}</td>
                                            <td>{{ $procesos->exportadora }}</td>
                                            <td>{{ $procesos->variedad }}</td>
                                            <td>{{ $procesos->csg }}</td>
                                            <td>{{ $procesos->productor }}</td>
                                            <td>{{ $procesos->campo }}</td>
                                            <td class="px-2">{{ $procesos->especie }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </section>
                        <br>
                    </div>
                </div>


                <!--LISTADO DE PROCESOS-->
                <div class="card no-border shadow mt-3">
                    <div class="card-body">


                          <!--LISTADO DE PROCESOS-->
                          <section>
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
                                        <h5 class="fs-7 ml-3">LISTADO DE PROCESOS</h5>
                                    </div>
                                    <div class="separator separator-dotted border-secondary my-1"></div>
                                </div>
                            </div>
                        </section>
                        <br>


                        <!--Tablas-->
                        <section>
                            <div class="table-responsive scroll-table">
                                <table class="table table-hover table-row-bordered no-wrap gy-1">
                                    <thead class="azul-tabla text-white">
                                        <tr class="fw-bold fs-7">
                                            <th class="border text-center"></th>
                                            <th class="border text-center">N° Proceso</th>
                                            <th class="border text-center">Código</th>
                                            <th class="border text-center">Fecha Proceso</th>
                                            <th class="border text-center">Exportadora</th>
                                            <th class="border text-center">Variedad</th>
                                            <th class="border text-center">CSG</th>
                                            <th class="border text-center">Productor</th>
                                            <th class="border text-center">Campo/Predio</th>
                                            <th class="border text-center px-2">Especie</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-center">
                                       @foreach ($listaProcesos as $item)
                                        <tr>
                                            <!--Visual Vivo-->
                                            <td class="px-3">
                                                <a href="{{ route('ProcesosVivo.cerezas.AntiguosVivo', $item->id) }}" target="_blank">
                                                    <img src="{{ asset('img/svg/monitor.png') }}" width="32px" alt="">
                                                </a>
                                            </td>

                                            <td>{{ $item->proceso }}</td>
                                            <td>{{ $item->codigo }}</td>
                                            <td>{{ $item->fecha_proceso->format('d-m-Y') }}</td>
                                            <td>{{ $item->exportadora }}</td>
                                            <td>{{ $item->variedad }}</td>
                                            <td>{{ $item->csg }}</td>
                                            <td>{{ $item->productor }}</td>
                                            <td>{{ $item->campo }}</td>
                                            <td class="px-2">{{ $item->especie }}</td>
                                        </tr>
                                       @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </section>


                    </div>
                </div>


















            </div>
        </div>



    </div>
</div>








@endsection

@section('js')
<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>
<!--Select Dinamic Procesos-->
<script src="{{ asset('js/SelectDinamic/Inspecciones.js') }}"></script>








<script>
    $( "#buttonToggle" ).on( "click", function() {
       $( "#SectionToggle" ).toggle(300);
    } );
</script>


<!--Validaciones Filtros-->
<script>
    $(document).ready(function() {
        $('#buttonFilter').click(function() {
            var fechaDesde = $('#start_date').val();

            if(fechaDesde != ""){
                $('#end_date').prop('required', true);
            } else{
                $('#end_date').prop('required', false);
            }

        });
    });

</script>








@endsection
