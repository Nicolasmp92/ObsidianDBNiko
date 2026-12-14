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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-5 flex-column justify-content-center my-0">INSPECCION DE PRE FRIO | FECHA REVISION: {{ $preFrios->fecha->format('d-m-Y') }} | N° PRE FRIO: {{ $preFrios->numero_prefrio }} | ESPECIE: {{ $preFrios->especie }} | HORA INICIO: {{ $preFrios->hora_inicio }} | ESTADO: {{ Str::upper($preFrios->estado) }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('sadema.preFrios.index') }}" class="text-muted text-hover-primary">Volver</a>
                        </li>

                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Inspección</li>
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
                @include('Includes.Sadema.PreFrios.HeaderInspeccion')

                <div class="card no-border shadow mt-3">
                    <div class="card-body">



                        <div class="row">
                            <div class="col-6 col-md-6 col-lg-6 col-xl-6">
                                <div class="d-flex flex-column flex-md-row">
                                    <div class="animate__animated animate__fadeInLeft mb-4">
                                        <div class="d-flex">
                                            <h1 class="fs-7 text-muted">N° PRE FRIO:</h1>
                                            <h1 class="fs-7 text-primary ml-2">{{ $preFrios->numero_prefrio }}</h1>
                                        </div>
                                        <div class="d-flex mt-2">
                                            <h1 class="fs-7 text-muted">ESPECIE:</h1>
                                            <h1 class="fs-7 text-primary ml-2">{{ $preFrios->especie }}</h1>
                                        </div>
                                        <div class="d-flex mt-2">
                                            <h1 class="fs-7 text-muted">FECHA TERMINO:</h1>
                                            <h1 class="fs-7 text-primary ml-2">@if($preFrios->fecha_termino != "") {{ $preFrios->fecha_termino->format('d-m-Y') }} @else <i class="fa-solid fa-triangle-exclamation text-danger"></i> @endif</h1>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-md-6 col-lg-6 col-xl-6 mb-3 d-flex justify-content-end d-flex align-items-center">
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">

                                    <!--AGREGAR MUESTRAS IZQUIERDA-->
                                    <button class="btn btn-outline btn-outline-dashed btn-outline-info btn-active-light-info btn-sm mb-2 mr-2" id="modalMuestraIzquierda" type="button" data-bs-toggle="modal" data-bs-target="#agregarMuestrasIzquierda">
                                        <span class="svg-icon svg-icon-2">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path opacity="0.5" d="M14.2657 11.4343L18.45 7.25C18.8642 6.83579 18.8642 6.16421 18.45 5.75C18.0358 5.33579 17.3642 5.33579 16.95 5.75L11.4071 11.2929C11.0166 11.6834 11.0166 12.3166 11.4071 12.7071L16.95 18.25C17.3642 18.6642 18.0358 18.6642 18.45 18.25C18.8642 17.8358 18.8642 17.1642 18.45 16.75L14.2657 12.5657C13.9533 12.2533 13.9533 11.7467 14.2657 11.4343Z" fill="currentColor"/>
                                            <path d="M8.2657 11.4343L12.45 7.25C12.8642 6.83579 12.8642 6.16421 12.45 5.75C12.0358 5.33579 11.3642 5.33579 10.95 5.75L5.40712 11.2929C5.01659 11.6834 5.01659 12.3166 5.40712 12.7071L10.95 18.25C11.3642 18.6642 12.0358 18.6642 12.45 18.25C12.8642 17.8358 12.8642 17.1642 12.45 16.75L8.2657 12.5657C7.95328 12.2533 7.95328 11.7467 8.2657 11.4343Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                        Izquierda
                                    </button>


                                    <!--AGREGAR MUESTRAS DERECHA-->
                                    <button class="btn btn-outline btn-outline-dashed btn-outline-info btn-active-light-info btn-sm mb-2 mr-2" id="modalMuestraDerecha" type="button" data-bs-toggle="modal" data-bs-target="#agregarMuestrasDerecha">
                                        Derecha
                                        <span class="svg-icon svg-icon-2">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path opacity="0.5" d="M9.63433 11.4343L5.45001 7.25C5.0358 6.83579 5.0358 6.16421 5.45001 5.75C5.86423 5.33579 6.5358 5.33579 6.95001 5.75L12.4929 11.2929C12.8834 11.6834 12.8834 12.3166 12.4929 12.7071L6.95001 18.25C6.5358 18.6642 5.86423 18.6642 5.45001 18.25C5.0358 17.8358 5.0358 17.1642 5.45001 16.75L9.63433 12.5657C9.94675 12.2533 9.94675 11.7467 9.63433 11.4343Z" fill="currentColor"/>
                                            <path d="M15.6343 11.4343L11.45 7.25C11.0358 6.83579 11.0358 6.16421 11.45 5.75C11.8642 5.33579 12.5358 5.33579 12.95 5.75L18.4929 11.2929C18.8834 11.6834 18.8834 12.3166 18.4929 12.7071L12.95 18.25C12.5358 18.6642 11.8642 18.6642 11.45 18.25C11.0358 17.8358 11.0358 17.1642 11.45 16.75L15.6343 12.5657C15.9467 12.2533 15.9467 11.7467 15.6343 11.4343Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                    </button>


                                    <!--NAVEGAR PRE FRIO-->
                                    <div class="dropdown">
                                        <button class="btn btn-outline btn-outline-dashed btn-outline-primary btn-active-light-primary btn-sm mb-2" type="button" id="registros" data-bs-toggle="dropdown" aria-expanded="false" onclick="NuestrasPreFrio();">
                                            <span class="svg-icon svg-icon-2">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M17.4 7H4C3.4 7 3 7.4 3 8C3 8.6 3.4 9 4 9H17.4V7ZM6.60001 15H20C20.6 15 21 15.4 21 16C21 16.6 20.6 17 20 17H6.60001V15Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M17.4 3V13L21.7 8.70001C22.1 8.30001 22.1 7.69999 21.7 7.29999L17.4 3ZM6.6 11V21L2.3 16.7C1.9 16.3 1.9 15.7 2.3 15.3L6.6 11Z" fill="currentColor"/>
                                                </svg>
                                            </span>
                                            Pre Fríos
                                            <span class="svg-icon svg-icon-2"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect opacity="0.5" x="11" y="18" width="13" height="2" rx="1" transform="rotate(-90 11 18)" fill="currentColor"/>
                                                <path d="M11.4343 15.4343L7.25 11.25C6.83579 10.8358 6.16421 10.8358 5.75 11.25C5.33579 11.6642 5.33579 12.3358 5.75 12.75L11.2929 18.2929C11.6834 18.6834 12.3166 18.6834 12.7071 18.2929L18.25 12.75C18.6642 12.3358 18.6642 11.6642 18.25 11.25C17.8358 10.8358 17.1642 10.8358 16.75 11.25L12.5657 15.4343C12.2533 15.7467 11.7467 15.7467 11.4343 15.4343Z" fill="currentColor"/>
                                                </svg>
                                            </span>
                                        </button>
                                        @foreach ($preFriosActivos as $item)
                                            @if ($item->id != $preFrios->id)
                                                <ul class="dropdown-menu text-center" aria-labelledby="registros">
                                                    <a class="dropdown-item fs-7" href="{{ route('sadema.preFrios.edit', $item->id) }}">PRE FRIO: <b class="fs-3">{{ $item->numero_prefrio }}</b></a>
                                                </ul>
                                            @endif
                                        @endforeach

                                    </div>

                                </div>
                            </div>
                        </div>



                        <!--MODALES MUESTRAS-->
                        @include('Includes.Sadema.PreFrios.ModalesMuestras')



                        <!--PLANO REGISTROS-->
                        <section class="mt-5">
                            <div class="row">

                                <!--PLANO IZQUIERDO-->
                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-10">
                                    <div class="px-0 px-md-2">
                                        <div class="d-flex">
                                            <span class="svg-icon svg-icon-3 svg-icon-success">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                                </svg>
                                            </span>
                                            <h5 class="fs-7 ml-3">PLANO <b>IZQUIERDA</b></h5>
                                        </div>
                                        <div class="separator separator-dotted border-secondary my-1"></div>
                                        <br>


                                        <div class="table-responsive">
                                            <table class="table table-hover table-row-bordered gy-2 no-wrap table-striped">
                                                <thead>
                                                    <tr class="fw-bold fs-6 text-gray-800 text-center">
                                                        <th></th>
                                                        <th>Posición</th>
                                                        <th>Hora</th>
                                                        <th>Folio</th>
                                                        <th>T° Exterior</th>
                                                        <th>T° Interior</th>
                                                        <th></th>
                                                    </tr>
                                                </thead>
                                                <tbody class="text-center">
                                                   @foreach ($muestrasIzquierda as $item)
                                                    <tr>
                                                        <td style="width: 2%" class="px-2">
                                                            <a href="{{ route('sadema.preFrios.muestras.edit', $item->id) }}">
                                                                <span class="svg-icon svg-icon-2 svg-icon-primary">
                                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="currentColor"/>
                                                                    <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="currentColor"/>
                                                                    </svg>
                                                                </span>
                                                            </a>
                                                        </td>

                                                        <td><b>{{ $item->posicion }}</b></td>
                                                        <td>{{ $item->hora_muestra }}</td>
                                                        <td>{{ $item->folio }}</td>
                                                        <td>@if($item->temp_exterior_tunel > -1.5) <span class="text-success"><b>{{ $item->temp_exterior_tunel }}</b></span> @else <span class="text-danger"><b>{{ $item->temp_exterior_tunel }}</b></span> @endif</td>
                                                        <td>@if($item->temp_interior_tunel > -1.5) <span class="text-success"><b>{{ $item->temp_interior_tunel }}</b></span> @else <span class="text-danger"><b>{{ $item->temp_interior_tunel }}</b></span> @endif</td>

                                                        <td style="width: 2%">
                                                            <a href="{{ route('sadema.preFrios.muestras.delete', $item->id) }}" class="px-2" onclick="return confirm('Estas seguro de eliminar este registro?')">
                                                                <span class="svg-icon svg-icon-2 svg-icon-danger">
                                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path d="M5 9C5 8.44772 5.44772 8 6 8H18C18.5523 8 19 8.44772 19 9V18C19 19.6569 17.6569 21 16 21H8C6.34315 21 5 19.6569 5 18V9Z" fill="currentColor"/>
                                                                    <path opacity="0.5" d="M5 5C5 4.44772 5.44772 4 6 4H18C18.5523 4 19 4.44772 19 5V5C19 5.55228 18.5523 6 18 6H6C5.44772 6 5 5.55228 5 5V5Z" fill="currentColor"/>
                                                                    <path opacity="0.5" d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V4H9V4Z" fill="currentColor"/>
                                                                    </svg>
                                                                </span>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                   @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>



                                <!--PLANO DERECHO-->
                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-10">
                                    <div class="px-0 px-md-2">
                                        <div class="d-flex">
                                            <span class="svg-icon svg-icon-3 svg-icon-success">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                                </svg>
                                            </span>
                                            <h5 class="fs-7 ml-3">PLANO <b>DERECHA</b></h5>
                                        </div>
                                        <div class="separator separator-dotted border-secondary my-1"></div>
                                        <br>


                                        <div class="table-responsive">
                                            <table class="table table-hover table-row-bordered gy-2 no-wrap table-striped">
                                                <thead>
                                                    <tr class="fw-bold fs-6 text-gray-800 text-center">
                                                        <th></th>
                                                        <th>Posición</th>
                                                        <th>Hora</th>
                                                        <th>Folio</th>
                                                        <th>T° Ext. Tunel</th>
                                                        <th>T° Int. Tunel</th>
                                                        <th></th>
                                                    </tr>
                                                </thead>
                                                <tbody class="text-center">
                                                    @foreach ($muestrasDerecha as $item)
                                                     <tr>
                                                        <td style="width: 2%" class="px-2">
                                                            <a href="{{ route('sadema.preFrios.muestras.edit', $item->id) }}">
                                                                <span class="svg-icon svg-icon-2 svg-icon-primary">
                                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="currentColor"/>
                                                                    <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="currentColor"/>
                                                                    </svg>
                                                                </span>
                                                            </a>
                                                        </td>

                                                         <td><b>{{ $item->posicion }}</b></td>
                                                         <td>{{ $item->hora_muestra }}</td>
                                                         <td>{{ $item->folio }}</td>
                                                         <td>@if($item->temp_exterior_tunel > -1.5) <span class="text-success"><b>{{ $item->temp_exterior_tunel }}</b></span> @else <span class="text-danger"><b>{{ $item->temp_exterior_tunel }}</b></span> @endif</td>
                                                         <td>@if($item->temp_interior_tunel > -1.5) <span class="text-success"><b>{{ $item->temp_interior_tunel }}</b></span> @else <span class="text-danger"><b>{{ $item->temp_interior_tunel }}</b></span> @endif</td>

                                                         <td style="width: 2%">
                                                            <a href="{{ route('sadema.preFrios.muestras.delete', $item->id) }}" class="px-2" onclick="return confirm('Estas seguro de eliminar este registro?')">
                                                                <span class="svg-icon svg-icon-2 svg-icon-danger">
                                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path d="M5 9C5 8.44772 5.44772 8 6 8H18C18.5523 8 19 8.44772 19 9V18C19 19.6569 17.6569 21 16 21H8C6.34315 21 5 19.6569 5 18V9Z" fill="currentColor"/>
                                                                    <path opacity="0.5" d="M5 5C5 4.44772 5.44772 4 6 4H18C18.5523 4 19 4.44772 19 5V5C19 5.55228 18.5523 6 18 6H6C5.44772 6 5 5.55228 5 5V5Z" fill="currentColor"/>
                                                                    <path opacity="0.5" d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V4H9V4Z" fill="currentColor"/>
                                                                    </svg>
                                                                </span>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                 </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>


                            </div>
                        </section>







                    </div>
                </div>

            </div>
        </div>




    </div>
</div>




<!--INPUT HIDDEN-->
<input type="hidden" id="registroID" value="{{ $preFrios->id }}">


@endsection





@section('js')

<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>


<!--MUESTRAS JS-->
<script src="{{ asset('js/Sadema/MuestrasPrefrio.js') }}"></script>







<script>
    function confirFormMuestrasPalletBins(e) {

        var confirmCantPalletBins = Number(document.getElementById("cantidad_pallets_bins").value);

        // Verificamos
        if (confirmCantPalletBins > 10 || confirmCantPalletBins == 0 || confirmCantPalletBins == "") {
            // Si no coinciden mostramos un mensaje

            Swal.fire({
                icon: 'error',
                html: '<b>Atención!</b> la cantidad de muestras indicada no es correcta, tu valor debe ser entre 1 a 20',
            })

            e.preventDefault();
        } else {

            return true;
        }

    }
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




<!--ValidacionMuestra-->
@if (session('ValidacionMuestra') == 'ok')

<script>
    Swal.fire({
            text: "Lo sentimos ya posees un registro con el numero de folio que indicas, favor revisa tu información",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });
</script>
@endif




<!--ValidacionCantMuestras-->
@if (session('ValidacionCantMuestras') == 'ok')

<script>
    Swal.fire({
            text: "Lo sentimos la cantidad de muestras que puedes agregar por orientacion es 20, favor revisa tus datos",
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


<!--Eliminado-->
@if (session('Delete-Toast') == 'ok')

<script>
    toastr.error('Registro eliminado exitosamente!', 'Eliminado!', { "closeButton": true });
</script>
@endif






<script>
    window.onload=NuestrasPreFrio();
</script>











@endsection



