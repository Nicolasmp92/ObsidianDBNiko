@extends('plantillas.Plataforma')
@section('content')
@include('Spinner.Spinner')

<style>
    .button-informes{
        background-color: #293249;
        border: 2px solid #293249;
        border-radius: 5px;
        color: white;
    }

    .button-informes-2{
        background-color: white;
        border: 2px solid #293249;
        border-radius: 5px;
        color: #293249;
    }


</style>


<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">

        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">

            <!--begin::Toolbar container-->
            <div id="kt_app_toolbar_container" class="app-container  d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-5 flex-column justify-content-center my-0">EVALUACION CALIBRES | {{ $procesos->codigo }} | N° PROCESO: {{ $procesos->proceso }} | {{ $procesos->exportadora }} | {{ $procesos->productor }} | CSG: {{ $procesos->csg }} | {{ $procesos->especie }} | {{ $procesos->variedad }} | FECHA: {{ $procesos->fecha_proceso->format('d-m-Y') }} | {{ $procesos->planta }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('carozos.procesos.index', $procesos->planta_id) }}" class="text-muted text-hover-primary">Procesos</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Descarte</li>
                    </ul>
                </div>
            </div>
            <!--end::Toolbar container-->
        </div>

        <!--end::Toolbar-->

        <!--begin::Content-->
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container">

            <!--Encabezado-->
            <div class="card no-border shadow p-4">
                <!--Header-->
                @include('Includes.Carozos.Procesos.HeaderInforme')
            </div>


                <div class="card no-border shadow mt-3">
                    <div class="card-body">
                        <!--Sección primaria-->
                        <section>
                            <div class="row">
                                <!--Botones-->
                                <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-5">

                                    <div class="row">
                                        <!--Crear Muestra   onclick="EvaluacionCalibresCarozos();"-->
                                        <div class="col-12 col-md-12 col-lg-10 col-xl-8">
                                            <div style="cursor: pointer" class="text-center pt-3 pb-3 text-input button-informes Form-Muestras" data-bs-toggle="modal" data-bs-target="#agregarEvaluacionCalibres">
                                                <div>
                                                    <span class="svg-icon svg-icon-muted svg-icon-2hx">
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M21.7 18.9L18.6 15.8C17.9 16.9 16.9 17.9 15.8 18.6L18.9 21.7C19.3 22.1 19.9 22.1 20.3 21.7L21.7 20.3C22.1 19.9 22.1 19.3 21.7 18.9Z" fill="currentColor"/>
                                                        <path opacity="0.3" d="M11 20C6 20 2 16 2 11C2 6 6 2 11 2C16 2 20 6 20 11C20 16 16 20 11 20ZM11 4C7.1 4 4 7.1 4 11C4 14.9 7.1 18 11 18C14.9 18 18 14.9 18 11C18 7.1 14.9 4 11 4ZM8 11C8 9.3 9.3 8 11 8C11.6 8 12 7.6 12 7C12 6.4 11.6 6 11 6C8.2 6 6 8.2 6 11C6 11.6 6.4 12 7 12C7.6 12 8 11.6 8 11Z" fill="currentColor"/>
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="pt-3">Crear</div>
                                                <div>Muestra</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-md-8 col-lg-8 col-xl-8 mb-4">

                                    <div style="width: 80%; margin:auto">

                                         <!--APROBADO-->
                                         <div class="d-flex align-items-center flex-column w-100">
                                            <div class="d-flex justify-content-between w-100 mt-auto mb-2">
                                                <span class="fw-bolder fs-7 text-dark"><span style="color: #007000">APROBADO</span></span>
                                                <span class="fw-bold fs-7">{{ number_format($porcentAprobado, 1) }}%</span>
                                            </div>
                                            <div class="h-10px mx-3 w-100 border light-border-secondary rounded">
                                                <div class="rounded h-10px progress" role="progressbar" style="width: {{ number_format($porcentAprobado, 1) }}%; background-color:#007000" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>

                                        <!--BAJO CALIBRE-->
                                        <div class="d-flex align-items-center flex-column mt-5 w-100">
                                            <div class="d-flex justify-content-between w-100 mt-auto mb-2">
                                                <span class="fw-bolder fs-7 text-dark"><span style="color: #de5c1c">BAJO CALIBRE</span></span>
                                                <span class="fw-bold fs-7">{{ number_format($porcentBajoCalibre, 1) }}%</span>
                                            </div>
                                            <div  class="h-10px mx-3 w-100 rounded border light-border-secondary">
                                                <div class="rounded h-10px progress" role="progressbar" style="width: {{ number_format($porcentBajoCalibre, 1) }}%; background-color:#de5c1c" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>

                                         <!--SOBRE CALIBRE-->
                                         <div class="d-flex align-items-center flex-column mt-5 w-100">
                                            <div class="d-flex justify-content-between w-100 mt-auto mb-2">
                                                <span class="fw-bolder fs-7 text-dark"><span style="color: #de5c1c">SOBRE CALIBRE</span></span>
                                                <span class="fw-bold fs-7">{{ number_format($porcentSobreCalibre, 1) }}%</span>
                                            </div>
                                            <div  class="h-10px mx-3 w-100 rounded border light-border-secondary">
                                                <div class="rounded h-10px progress" role="progressbar" style="width: {{ number_format($porcentSobreCalibre, 1) }}%; background-color:#de5c1c" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                            </div>
                        </section>
                        <br>

                          <!--Modal Muestra Descarte-->
                          @include('Includes.Carozos.Procesos.ModalEvaluacionCalibres')




                          <!--Tabla de Muestras-->
                          <section>
                            {{-- <!--Buscador-->
                            <div class="row mb-2">
                                <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                    <div class="d-flex align-items-center position-relative my-1">
                                        <span class="svg-icon svg-icon-1 position-absolute ms-6">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1" transform="rotate(45 17.0365 15.1223)" fill="currentColor" />
                                                <path d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z" fill="currentColor" />
                                            </svg>
                                        </span>
                                        <input type="text" id="myInput" class="form-control form-control-solid w-250px ps-14 border-secondary" placeholder="Buscar" />
                                    </div>
                                </div>
                            </div> --}}

                           <div class="table-responsive">
                                <table id="MuestrasProcesos" class="table table-row-bordered text-center table-hover border  nowrap compact  gy-1 mb-5">
                                    <thead  class="azul-tabla text-white">

                                        <tr  class="fw-bold fs-7 text-center">
                                            <th class="text-center border px-2"></th>
                                            <th class="text-center border px-2"></th>
                                            <!--Editar Muestra-->
                                            <th class="text-center border px-2">Hora</th>
                                            <th class="text-center border px-2">Inspector</th>
                                            <th class="text-center border px-2">Calibre</th>
                                            <th class="text-center border px-2">Rango Mín</th>
                                            <th class="text-center border px-2">Rango Máx</th>
                                            <th class="text-center border px-2">Medición</th>
                                            <th class="text-center border px-2">Salida</th>
                                            <th class="text-center border px-2">N° Frutos</th>
                                            <th class="text-center border px-2">Bajo Calibre (%)</th>
                                            <th class="text-center border px-2">Sobre Calibre (%)</th>
                                            <th class="text-center border px-2">% Aceptado</th>
                                            <th class="text-center border px-2">Observaciones</th>
                                            <th class="text-center border px-2"></th>
                                        </tr>
                                    </thead>
                                    <tbody class="fs-7 text-center">
                                        @foreach ($muestras as $item)
                                            <tr>
                                                <!--Info General-->
                                                <td><span style="display: none">{{ $item->id }}</span></td>

                                                <!--Editar Muestra-->
                                                <td>
                                                    <a href="{{ route('carozos.procesos.evaluacionCalibres.edit', $item->id) }}" class="d-flex justify-content-center">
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

                                                <td>{{ $item->hora }}</td>
                                                <td>{{ $item->inspector }}</td>
                                                <td>{{ $item->calibre }}</td>
                                                <td>{{ $item->rango_min }}</td>
                                                <td>{{ $item->rango_max }}</td>
                                                <td>{{ $item->tipo_medicion }}</td>
                                                <td>{{ $item->salida }}</td>
                                                <td>{{ $item->frutos_evaluados }}</td>
                                                <td>{{ $item->bajo_calibre_porcent }}</td>
                                                <td>{{ $item->sobre_calibre_porcent }}</td>
                                                <td>{{ $item->aceptado_porcent }}</td>
                                                <td>{{ $item->observaciones }}</td>


                                                <!--Eliminar-->
                                                <td class="px-3">
                                                    <!--Eliminar-->
                                                    <form  method="POST" class="Registro-delete" action="{{ route('carozos.procesos.evaluacionCalibres.delete', $item->id) }}">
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
                        </section>


                    </div>
                </div>


                <!--Resumen  Calibres-->
                <section class="mt-3">
                    <div class="card no-border shadow">
                        <div class="card-body">

                            <div class="row">
                                <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                                    <div class="d-flex align-items-center">
                                        <div><img src="{{ asset('img/svg/information_2.png') }}"  width="30px" alt=""></div>
                                        <div class="mt-3 ml-3"><h3 class="fs-7">RESUMEN EVALUACION CALIBRES</h3></div>
                                    </div>
                                    <br>

                                    <div class="table-responsive">
                                        <table class="table table-row-bordered table-hover gy-1 no-wrap">
                                            <thead style="border-bottom: 2px solid #293249">
                                                <tr class="fw-bold fs-7 text-gray-800 text-center">
                                                    <th>CALIBRE</th>
                                                    <th>RANGO MIN</th>
                                                    <th>RANGO MAX</th>
                                                    <th>MEDICION</th>
                                                    <th>APROBADO (%)</th>
                                                    <th>BAJO CALIBRE (%)</th>
                                                    <th>SOBRE CALIBRE (%)</th>
                                                </tr>
                                            </thead>
                                            <tbody class="fs-7 text-center">
                                                @foreach ($evaluacionCalibres as $item)
                                                    <tr>
                                                        <td>{{ $item->calibre }}</td>
                                                        <td>{{ $item->rango_min }}</td>
                                                        <td>{{ $item->rango_max }}</td>
                                                        <td>{{ $item->tipo_medicion }}</td>
                                                        <td><b class="text-success">{{ number_format($item->total_aceptado_porcent, 1) }}</b></td>
                                                        <td><b class="text-danger">{{ number_format($item->total_bajo_calibre_porcent, 1) }}</b></td>
                                                        <td><b class="text-danger">{{ number_format($item->total_sobre_calibre_porcent, 1) }}</b></td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </section>




            </div>
        </div>
    </div>
</div>


<input type="hidden" id="exportadora_id" value="{{ $procesos->exportadora_id }}">
<input type="hidden" id="especie_id" value="{{ $procesos->especie_id }}">

@endsection


@section('js')


<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>

<!--Evaluacion Calibres-->
<script src="{{ asset('js/Carozos/ProcesosCarozosEvaluacionCalibres.js') }}"></script>
<script src="{{ asset('js/SelectDinamic/EvaluacionCalibresRedondas.js') }}"></script>






<script>
    $( "#buttonToggle" ).on( "click", function() {
       $( "#sectionNormas" ).toggle(300);
    } );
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





<!--Update-->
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


@endsection
