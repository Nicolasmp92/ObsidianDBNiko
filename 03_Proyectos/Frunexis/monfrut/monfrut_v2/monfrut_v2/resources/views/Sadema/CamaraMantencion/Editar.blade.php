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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-5 flex-column justify-content-center my-0">INSPECCION DE T° EN CAMARA DE MANTENCION | FECHA REVISION: {{ $camaras->fecha->format('d-m-Y') }} | CAMARA: {{ $camaras->camara }} | HORA INICIO: {{ $camaras->hora_inicio }} | ESTADO: {{ Str::upper($camaras->estado) }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('sadema.camaraMantencion.index') }}" class="text-muted text-hover-primary">Volver</a>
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
                @include('Includes.Sadema.CamaraMantencion.HeaderInspeccion')

                <div class="card no-border shadow mt-3">
                    <div class="card-body">

                        {{-- {{ $HoraInicio }}
                        {{ $horaFinal }}
                        {{ $horaActual }} --}}

                        <div class="row">
                            <div class="col-12 col-md-9 col-lg-9 col-xl-9">
                                <div class="d-flex flex-column flex-md-row">
                                    <div class="animate__animated animate__fadeInLeft mb-4">
                                        <div class="d-flex">
                                            <h1 class="fs-7 text-muted">CAMARA:</h1>
                                            <h1 class="fs-7 text-primary ml-2">{{ $camaras->camara }}</h1>
                                        </div>
                                        <div class="d-flex mt-2">
                                            <h1 class="fs-7 text-muted">OPERADOR INICIO:</h1>
                                            <h1 class="fs-7 text-primary ml-2">{{ $camaras->operador_inicio }}</h1>
                                        </div>
                                        <div class="d-flex mt-2">
                                            <h1 class="fs-7 text-muted">OPERADOR TERMINO:</h1>
                                            <h1 class="fs-7 text-primary ml-2">
                                                @if($horaActual > $horaFinal && $camaras->operador_termino == "")
                                                    <span class="text-danger fs-8"> <i class="fa-solid fa-triangle-exclamation text-danger mr-1"></i> RECOMENDAMOS AGREGAR UN OPERADOR DE TERMINO</span>
                                                    @elseif($camaras->operador_termino == "")
                                                    <i class="fa-solid fa-triangle-exclamation text-danger"></i>
                                                    @else
                                                    {{ $camaras->operador_termino }}
                                                @endif
                                            </h1>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3 d-flex justify-content-center justify-content-md-end d-flex align-items-center">
                                <div class="d-grid gap-2 flex-column d-md-flex justify-content-md-end">
                                    <!--AGREGAR MUESTRAS-->
                                    <button class="btn btn-outline btn-outline-dashed btn-outline-info btn-active-light-info btn-sm mb-2 mr-2" id="modalMuestras" type="button" data-bs-toggle="modal" data-bs-target="#agregarMuestras">
                                        <span class="svg-icon svg-icon-2">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path opacity="0.5" d="M11.4343 14.3657L7.25 18.55C6.83579 18.9643 6.16421 18.9643 5.75 18.55C5.33579 18.1358 5.33579 17.4643 5.75 17.05L11.2929 11.5072C11.6834 11.1166 12.3166 11.1166 12.7071 11.5072L18.25 17.05C18.6642 17.4643 18.6642 18.1358 18.25 18.55C17.8358 18.9643 17.1642 18.9643 16.75 18.55L12.5657 14.3657C12.2533 14.0533 11.7467 14.0533 11.4343 14.3657Z" fill="currentColor"/>
                                            <path d="M11.4343 8.36573L7.25 12.55C6.83579 12.9643 6.16421 12.9643 5.75 12.55C5.33579 12.1358 5.33579 11.4643 5.75 11.05L11.2929 5.50716C11.6834 5.11663 12.3166 5.11663 12.7071 5.50715L18.25 11.05C18.6642 11.4643 18.6642 12.1358 18.25 12.55C17.8358 12.9643 17.1642 12.9643 16.75 12.55L12.5657 8.36573C12.2533 8.05331 11.7467 8.05332 11.4343 8.36573Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                        Agregar Muestras
                                    </button>

                                    <div class="text-right mr-2 mt-3">
                                        <div>AVG Pulpa 1 : @if($avgPulpa_1 > -1.5) <span class="badge badge-light-success ml-2"><i class="fa-solid fa-arrow-up text-success mr-2"></i> @else <span class="badge badge-light-danger ml-2"><i class="fa-solid fa-arrow-down text-danger mr-2"></i> @endif <span class="fs-5">{{ number_format($avgPulpa_1, 2) }}</span></span></div>
                                        <div class="mt-3">AVG Pulpa 1 : @if($avgPulpa_2 > -1.5) <span class="badge badge-light-success ml-2"><i class="fa-solid fa-arrow-up text-success mr-2"></i> @else <span class="badge badge-light-danger ml-2"><i class="fa-solid fa-arrow-down text-danger mr-2"></i> @endif <span class="fs-5">{{ number_format($avgPulpa_2, 2) }}</span></span></div>
                                        <div class="mt-3">AVG Ambiente : @if($avgAmbiente > -1.5) <span class="badge badge-light-success ml-2"><i class="fa-solid fa-arrow-up text-success mr-2"></i> @else <span class="badge badge-light-danger ml-2"><i class="fa-solid fa-arrow-down text-danger mr-2"></i> @endif <span class="fs-5">{{ number_format($avgAmbiente, 2) }}</span></span></div>
                                    </div>
                                </div>


                            </div>
                        </div>



                        <!--MODALES MUESTRAS-->
                        @include('Includes.Sadema.CamaraMantencion.ModalesMuestras')



                        <!--PLANO REGISTROS-->
                        <section class="mt-5">
                            <div class="row">

                                <!--PLANO IZQUIERDO-->
                                <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-10">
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
                                            <h5 class="fs-7 ml-3">REGISTRO DE MUESTRAS</h5>
                                        </div>
                                        <div class="separator separator-dotted border-secondary my-1"></div>
                                        <br>

                                        <div class="table-responsive">
                                            <table id="MuestrasProcesos" class="table table-row-bordered text-center table-hover border  nowrap compact  gy-1 mb-5">
                                                <thead  class="azul-tabla text-white">

                                                    <tr  class="fw-bold fs-7 text-center">
                                                        <th class="border"></th>
                                                        <th class="border"></th>
                                                        <!--Editar Muestra-->
                                                        <th class="text-center border px-2">Hora</th>
                                                        <th class="text-center border px-2">Especie</th>
                                                        <th class="text-center border px-2">Variedad</th>
                                                        <th class="text-center border px-2">Envase</th>
                                                        <th class="text-center border px-2">Fecha Emb/Recep</th>
                                                        <th class="text-center border px-2">N° Folio/Lote</th>
                                                        <th class="text-center border px-2">Deshielo</th>
                                                        <th class="text-center border px-2">T° Pulpa</th>
                                                        <th class="text-center border px-2">T° Pulpa</th>
                                                        <th class="text-center border px-2">T° Ambiente</th>
                                                        <th class="text-center border px-2">Operador</th>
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
                                                                <a href="{{ route('sadema.camaraMantencion.muestras.edit', $item->id) }}" class="d-flex justify-content-center">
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
                                                            <td>{{ $item->especie }}</td>
                                                            <td>{{ $item->variedad }}</td>
                                                            <td>{{ $item->envase }}</td>
                                                            <td>{{ $item->fecha_embalaje->format('d-m-Y') }}</td>
                                                            <td>{{ $item->folio_lote }}</td>
                                                            <td>{{ $item->deshielo }}</td>
                                                            <td>@if($item->temp_pulpa_1 > -1.5) <span class="text-success"><b>{{ $item->temp_pulpa_1 }}</b></span> @else <span class="text-danger"><b>{{ $item->temp_pulpa_1 }}</b></span> @endif</td>
                                                            <td>@if($item->temp_pulpa_2 > -1.5) <span class="text-success"><b>{{ $item->temp_pulpa_2 }}</b></span> @else <span class="text-danger"><b>{{ $item->temp_pulpa_2 }}</b></span> @endif</td>
                                                            <td>@if($item->temp_ambiente > -1.5) <span class="text-success"><b>{{ $item->temp_ambiente }}</b></span> @else <span class="text-danger"><b>{{ $item->temp_ambiente }}</b></span> @endif</td>
                                                            <td>@if($item->operador_inicio == "") {{ $item->operador_termino }} @else {{ $item->operador_inicio }} @endif</td>
                                                            <td>{{ $item->observaciones_muestra }}</td>

                                                            <!--Eliminar-->
                                                            <td class="px-3">
                                                                <!--Eliminar-->
                                                                <form  method="POST" class="Registro-delete" action="{{ route('sadema.camaraMantencion.muestras.delete', $item->id) }}">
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


<!--MUESTRAS JS-->
<script src="{{ asset('js/Sadema/MuestrasCamaraMantencion.js') }}"></script>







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






<!--ValidacionMuestra-->
@if (session('ValidacionMuestra') == 'ok')

<script>
    Swal.fire({
            text: "Lo sentimos la muestra que intentas registrar ya se encuentra en este informe, favor revisa tu información",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });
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
    window.onload=NuestrasCamaraMantencion();
</script>











@endsection



