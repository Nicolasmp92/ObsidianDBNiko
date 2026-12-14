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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">INSPECCION DE HIDROCOOLER | FECHA REVISION: {{ $hidrocooler->fecha_revision->format('d-m-Y') }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('v2.Hidrocooler.index') }}" class="text-muted text-hover-primary">Volver</a>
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


                <!--Header-->
                @include('Hidrocooler.Header')


                <div class="card no-border shadow">
                    <div class="card-body">

                        <div class="row">
                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-5">
                                <button type="button" class="btn outline-2 no-border" data-bs-toggle="modal" data-bs-target="#registroData">
                                    Crear Registro
                                </button>
                            </div>
                        </div>

                        <!--Modal Recepcion-->
                        <section>
                            <div class="modal fade" tabindex="-1" id="registroData">
                                <div class="modal-dialog modal-xl">
                                    <div class="modal-content no-border">
                                        <div style="height: 60px" class="modal-header no-border azul-tabla">
                                            <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR NUEVO REGISTRO DE HIDROCOOLER</h3>
                                            <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                                <i class="fa-solid fa-xmark"></i>
                                            </div>
                                        </div>

                                        <div class="modal-body">

                                            <form action="{{ route('v2.Hidrocooler.samples.save', $hidrocooler->id) }}" class="mt-2 Registro-guardar" method="POST">
                                                @csrf

                                                <div class="row">
                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>Exportadora <span class="text-danger">*</span></label>
                                                            <select class="form-select form-select-solid border-secondary" name="exportadora_id" id="exportadora_id" aria-label="Select example" required="">
                                                                <option></option>
                                                                @foreach ($exportadoras as $item)
                                                                    <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>Lote</label>
                                                            <input type="text" name="lote" inputmode="numeric" class="form-control form-control-solid border-secondary SPC">
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>Especie <span class="text-danger">*</span></label>
                                                            <select class="form-select form-select-solid border-secondary" name="especie_id" id="especie_id" aria-label="Select example" required="">
                                                                <option></option>
                                                                @foreach ($especies as $item)
                                                                    <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>Variedad <span class="text-danger">*</span></label>
                                                            <select class="form-select form-select-solid border-secondary" name="variedad_id" id="variedad_id" aria-label="Select example" required="">
                                                                {{-- <option></option>
                                                                @foreach ($variedades as $item)
                                                                    <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                                @endforeach --}}
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>Hora Recepción</label>
                                                            <input type="time" name="hora_recepcion" class="form-control form-control-solid border-secondary">
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>Hora Inicio</label>
                                                            <input type="time" name="hora_inicio" class="form-control form-control-solid border-secondary">
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>Velocidad  Cadena</label>
                                                            <select class="form-select form-select-solid border-secondary" name="velocidad_cadena" id="velocidad_cadena" aria-label="Select example">
                                                                <option></option>
                                                                <option value="1">1</option>
                                                                <option value="2">2</option>
                                                                <option value="3">3</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>Tiempo (Min)<span class="text-danger">*</span></label>
                                                            <input type="text" name="tiempo" id="tiempo" class="form-control form-control-solid border-secondary" >
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>T° Agua</label>
                                                            <input type="text" name="temp_agua" id="temp_agua" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>T° Pulpa Entrada</label>
                                                            <input type="text" name="temp_pulpa_entrada" id="temp_pulpa_entrada" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>T° P. Salida <b>A</b></label>
                                                            <input type="text" name="temp_pulpa_salida_alto" id="temp_pulpa_salida_alto" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>T° P. Salida <b>M</b></label>
                                                            <input type="text" name="temp_pulpa_salida_medio" id="temp_pulpa_salida_medio" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>T° P. Salida <b>B</b></label>
                                                            <input type="text" name="temp_pulpa_salida_bajo" id="temp_pulpa_salida_bajo" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label><b>PPM</b></label>
                                                            <input type="text" name="cloro_ppm" id="cloro_ppm" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label><b>PH</b></label>
                                                            <input type="text" name="cloro_ph" id="cloro_ph" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label><b>MV</b></label>
                                                            <input type="text" name="cloro_mv" id="cloro_mv" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                        <div class="form-group">
                                                            <label>Turbidez NTU</label>
                                                            <input type="text" name="turbidez_ntu" inputmode="numeric" id="turbidez_ntu" class="form-control form-control-solid border-secondary">
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-9 col-lg-9 col-xl-9 mb-2">
                                                        <div class="form-group">
                                                            <label>Acción Correctiva</label>
                                                            <input type="text" name="accion_correctiva" id="accion_correctiva" class="form-control form-control-solid border-secondary text-uppercase">
                                                        </div>
                                                    </div>

                                                </div>
                                                <br>

                                                <br>
                                                <div class="separator separator-dotted border-secondary my-5"></div>
                                                <div class="row">
                                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                                        <button type="submit" class="btn outline-2 mt-2">
                                                            Guardar <i class="fa-solid fa-floppy-disk ml-1"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>

                                        </div>
                                    </div>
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
                                            <th class="border text-center px-2"></th>
                                            <th class="border text-center">Exportadora</th>
                                            <th class="border text-center">Lote</th>
                                            <th class="border text-center">Especie</th>
                                            <th class="border text-center">Variedad</th>
                                            <th class="border text-center">Hora Recepción</th>
                                            <th class="border text-center">Hora Inicio</th>
                                            <th class="border text-center">Velocidad Cadena</th>
                                            <th class="border text-center">Tiempo (Min)</th>
                                            <th class="border text-center">T° Agua</th>
                                            <th class="border text-center">T° P. Entrada</th>
                                            <th class="border text-center">T° P. Salida A.</th>
                                            <th class="border text-center">T° P. Salida M.</th>
                                            <th class="border text-center">T° P. Salida B.</th>
                                            <th class="border text-center">PPM</th>
                                            <th class="border text-center">PH</th>
                                            <th class="border text-center">MV</th>
                                            <th class="border text-center">Turbidez NTU</th>
                                            <th class="border text-center">Acción Correctiva</th>
                                            <th style="width: 5%" class="border text-center px-2">Eliminar</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-center">
                                        @foreach ($muestras as $item)

                                            <tr>
                                                <!--Editar-->
                                                <td>
                                                    <a href="{{ route('v2.Hidrocooler.samples.edit', $item->id) }}" class="btn btn-icon btn-light-linkedin btn-sm ">
                                                        <span class="svg-icon svg-icon-2">
                                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="currentColor"/>
                                                            <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="currentColor"/>
                                                            </svg>
                                                        </span>
                                                    </a>
                                                </td>

                                                <td>{{ $item->exportadora }}</td>
                                                <td>{{ $item->lote }}</td>
                                                <td>{{ $item->especie }}</td>
                                                <td>{{ $item->variedad }}</td>
                                                <td>{{ $item->hora_recepcion }}</td>
                                                <td>{{ $item->hora_inicio }}</td>
                                                <td>{{ $item->velocidad_cadena }}</td>
                                                <td>{{ $item->tiempo }}</td>
                                                <td>{{ $item->temp_agua }}</td>
                                                <td>{{ $item->temp_pulpa_entrada }}</td>
                                                <td>{{ $item->temp_pulpa_salida_alto }}</td>
                                                <td>{{ $item->temp_pulpa_salida_medio }}</td>
                                                <td>{{ $item->temp_pulpa_salida_bajo }}</td>
                                                <td>{{ $item->cloro_ppm }}</td>
                                                <td>{{ $item->cloro_ph }}</td>
                                                <td>{{ $item->cloro_mv }}</td>
                                                <td>{{ $item->turbidez_ntu }}</td>
                                                <td>{{ $item->accion_correctiva }}</td>


                                                 <!--Eliminar-->
                                                 <td>
                                                    @if(auth()->user()->rol == 'Super Admin')
                                                        <form  method="POST" class="Registro-delete" action="{{ route('v2.Hidrocooler.samples.delete', $item->id) }}">
                                                            @csrf
                                                            @method('delete')
                                                            <button class="btn btn-icon btn-light-youtube btn-sm  mr-2">
                                                                <i class="fa-solid fa-trash-can"></i>
                                                            </button>
                                                        </form>
                                                        @else
                                                        <button class="btn btn-icon btn-light-youtube btn-sm  mr-2" onclick="Eliminar();">
                                                            <i class="fa-solid fa-trash-can"></i>
                                                        </button>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                             <!--Pagination-->
                            <section class="d-flex justify-content-end mt-3">
                                <div class="row">
                                    <ul class="pagination pagination-circle">
                                        {{ $muestras->withQueryString()->links() }}
                                    </ul>
                                </div>
                            </section>
                            <br>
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

<script src="{{ asset('js/SelectDinamic/ControlesPacking.js') }}"></script>

<script src="{{ asset('js/SelectDinamic/Inspecciones.js') }}"></script>

<script src="{{ asset('js/SelectDinamic/Generales.js') }}"></script>

<script>
    $(document).ready(function() {
        $('#velocidad_cadena').on('change', function() {

            var velocidad = $(this).val();

            if(velocidad == 1){
                $('#tiempo').val('5');
            } else if(velocidad == 2){
                $('#tiempo').val('3');
            } else if(velocidad == 3){
                $('#tiempo').val('1');
            } else if(velocidad == ""){
                $('#tiempo').val('');
            }


        });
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



<!--Delete Toast-->
@if (session('Delete-toats') == 'ok')

<script>
    toastr.error('Registro eliminado exitosamente!', 'Atención!', { "closeButton": true });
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
    title: 'Esta a seguro de eliminar este registro?',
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
