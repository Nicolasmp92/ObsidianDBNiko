@extends('plantillas.Plataforma')
@section('content')

<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">

            <!--begin::Toolbar container-->
            <div id="kt_app_toolbar_container" class="app-container  d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">EDITAR REGISTRO | CONTROL PACKING | ID: {{ $controles->id }} | {{ $controles->exportadora }} | {{ $controles->productor }} | {{ $controles->csg }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('temperaturasControlPacking.index') }}" class="text-muted text-hover-primary">Lista</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Editar</li>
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

                        <!--Logo-->
                        @include('Includes.ImagenLogo')

                        <div class="row">
                            <div class="col-12 col-md-1 col-lg-1 col-xl-1"></div>
                            <div class="col-12 col-md-10 col-lg-10 col-xl-10">

                                <form action="{{ route('temperaturasControlPacking.update', $controles->id) }}" class="mt-2 Registro-update" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="row">
                                        <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                            <div class="form-group text-input">
                                                <label>Especie <span class="text-danger">*</span></label>
                                                <select class="form-select form-select-solid border-secondary" name="especie_id" id="especie_id" aria-label="Select example" required="">
                                                    <option value="{{ $controles->especie_id }}">{{ $controles->especie }}</option>
                                                    @foreach ($especies as $item)
                                                        @if ($item->id != $controles->especie_id)
                                                            <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                            <div class="form-group text-input">
                                                <label>Fecha <span class="text-danger">*</span></label>
                                                <input type="text" name="fecha" value="{{ $controles->fecha->format('d-m-Y') }}" class="form-control form-control-solid border-secondary datepicker"  required="">
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                            <div class="form-group">
                                                <label>Exportadora <span class="text-danger">*</span></label>
                                                <select class="form-select form-select-solid border-secondary" name="exportadora_id" id="exportadora_id" aria-label="Select example" required="">
                                                    <option value="{{ $controles->exportadora_id }}">{{ $controles->exportadora }}</option>
                                                    @foreach ($exportadoras as $item)
                                                        @if ($item->id != $controles->exportadora_id)
                                                            <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                            <div class="form-group">
                                                <label>CSG <span class="text-danger">*</span></label>
                                                <select class="form-select form-select-solid border-secondary" name="csg" id="csg" aria-label="Select example" data-control="select2" data-placeholder="Seleccione CSG" data-allow-clear="true" required="">
                                                    <option value="{{ $controles->csg }}">{{ $controles->csg }}</option>
                                                </select>
                                            </div>
                                        </div>


                                        <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                            <div class="form-group">
                                                <label>Campo/Predio <span class="text-danger">*</span></label>
                                                <select class="form-select form-select-solid border-secondary" name="campo_id" id="campo_id" aria-label="Select example" required="">
                                                    <option value="{{ $controles->campo_id }}">{{ $controles->campo }}</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                            <div class="form-group">
                                                <label>Productor <span class="text-danger">*</span></label>
                                                <select class="form-select form-select-solid border-secondary" name="productor_id" id="productor_id" data-control="select2" data-placeholder="Seleccione Productor" data-allow-clear="true" required="">
                                                    <option value="{{ $controles->productor_id }}">{{ $controles->productor }}</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                            <div class="form-group text-input">
                                                <label>Variedad <span class="text-danger">*</span></label>
                                                <select class="form-select form-select-solid border-secondary" name="variedad_id" id="variedad_id" aria-label="Select example" required="">
                                                    <option value="{{ $controles->variedad_id }}">{{ $controles->variedad }}</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                            <div class="form-group text-input">
                                                <label>Hora</label>
                                                <input type="time" name="hora" value="{{ $controles->hora }}"  class="form-control form-control-solid border-secondary">
                                            </div>
                                        </div>

                                        <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                            <div class="form-group text-input">
                                                <label>
                                                    <div style="opacity: 0">Lote</div>
                                                    <div>Lote</div>
                                                </label>
                                                <input type="text" name="lote" value="{{ $controles->lote }}" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                            </div>
                                        </div>

                                        <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                            <div class="form-group text-input">
                                                <label>
                                                    <div>T° Ambiente</div>
                                                    <div>Packing</div>
                                                </label>
                                                <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="temp_ambiente_packing" value="{{ $controles->temp_ambiente_packing }}" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                            </div>
                                        </div>

                                        <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                            <div class="form-group text-input">
                                                <label>
                                                    <div>T° Agua</div>
                                                    <div>Vaciado</div>
                                                </label>
                                                <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="temp_agua_vaciado" value="{{ $controles->temp_agua_vaciado }}" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                            </div>
                                        </div>

                                        <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                            <div class="form-group text-input">
                                                <label>
                                                    <div>T° Agua</div>
                                                    <div>Corta Pedicelo</div>
                                                </label>
                                                <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="temp_agua_corta_pedicelo" value="{{ $controles->temp_agua_corta_pedicelo }}" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                            </div>
                                        </div>

                                        <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                            <div class="form-group text-input">
                                                <label>
                                                    <div>T° Agua</div>
                                                    <div>Fungicida</div>
                                                </label>
                                                <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="temp_agua_fungicida" value="{{ $controles->temp_agua_fungicida }}" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                            </div>
                                        </div>

                                        <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                            <div class="form-group text-input">
                                                <label>
                                                    <div>T° 1 - Pulpa</div>
                                                    <div>Try Pack</div>
                                                </label>
                                                <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="temp_pulpa_trypack_1" value="{{ $controles->temp_pulpa_trypack_1 }}" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                            </div>
                                        </div>

                                        <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                            <div class="form-group text-input">
                                                <label>
                                                    <div>T° 2 - Pulpa</div>
                                                    <div>Try Pack</div>
                                                </label>
                                                <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="temp_pulpa_trypack_2" value="{{ $controles->temp_pulpa_trypack_2 }}" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                            </div>
                                        </div>

                                        <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                            <div class="form-group text-input">
                                                <label>
                                                    <div>T° 3 - Pulpa</div>
                                                    <div>Try Pack</div>
                                                </label>
                                                <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="temp_pulpa_trypack_3" value="{{ $controles->temp_pulpa_trypack_3 }}" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                            </div>
                                        </div>

                                        <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                            <div class="form-group text-input">
                                                <label>
                                                    <div>T° 4 - Pulpa</div>
                                                    <div>Try Pack</div>
                                                </label>
                                                <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="temp_pulpa_trypack_4" value="{{ $controles->temp_pulpa_trypack_4 }}" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                            </div>
                                        </div>

                                        <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                            <div class="form-group text-input">
                                                <label>
                                                    <div>T° 5 - Pulpa</div>
                                                    <div>Try Pack</div>
                                                </label>
                                                <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="temp_pulpa_trypack_5" value="{{ $controles->temp_pulpa_trypack_5 }}" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                            </div>
                                        </div>

                                        <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                            <div class="form-group text-input">
                                                <label>
                                                    <div>T° 6 - Pulpa</div>
                                                    <div>Try Pack</div>
                                                </label>
                                                <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="temp_pulpa_trypack_6" value="{{ $controles->temp_pulpa_trypack_6 }}" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                            </div>
                                        </div>

                                        <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                            <div class="form-group text-input">
                                                <label>
                                                    <div>T° 1 - Pulpa</div>
                                                    <div>Sellado</div>
                                                </label>
                                                <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="temp_pulpa_sellado_1" value="{{ $controles->temp_pulpa_sellado_1 }}" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                            </div>
                                        </div>

                                        <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                            <div class="form-group text-input">
                                                <label>
                                                    <div>T° 2 - Pulpa</div>
                                                    <div>Sellado</div>
                                                </label>
                                                <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="temp_pulpa_sellado_2" value="{{ $controles->temp_pulpa_sellado_2 }}" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                            </div>
                                        </div>

                                        <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                            <div class="form-group text-input">
                                                <label>
                                                    <div>T° 3 - Pulpa</div>
                                                    <div>Sellado</div>
                                                </label>
                                                <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="temp_pulpa_sellado_3" value="{{ $controles->temp_pulpa_sellado_3 }}" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                            </div>
                                        </div>

                                        <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                            <div class="form-group text-input">
                                                <label>
                                                    <div>T° 4 - Pulpa</div>
                                                    <div>Sellado</div>
                                                </label>
                                                <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="temp_pulpa_sellado_4" value="{{ $controles->temp_pulpa_sellado_4 }}" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                            </div>
                                        </div>

                                        <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                            <div class="form-group text-input">
                                                <label>
                                                    <div>T° 5 - Pulpa</div>
                                                    <div>Sellado</div>
                                                </label>
                                                <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="temp_pulpa_sellado_5" value="{{ $controles->temp_pulpa_sellado_5 }}" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                            </div>
                                        </div>

                                        <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                            <div class="form-group text-input">
                                                <label>
                                                    <div>T° Ambiente</div>
                                                    <div>Sellado</div>
                                                </label>
                                                <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="temp_ambiente_sellado" value="{{ $controles->temp_ambiente_sellado }}" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                            </div>
                                        </div>

                                        <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                            <div class="form-group text-input">
                                                <label>
                                                    <div>T° Ambiente</div>
                                                    <div>Paletizado</div>
                                                </label>
                                                <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="temp_ambiente_paletizado" value="{{ $controles->temp_ambiente_paletizado }}" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                            </div>
                                        </div>

                                        <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                            <div class="form-group text-input">
                                                <label>
                                                    <div>H. Relativa</div>
                                                    <div>Paletizado</div>
                                                </label>
                                                <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="humedad_relativa_paletizado" value="{{ $controles->humedad_relativa_paletizado }}" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                            </div>
                                        </div>

                                        <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                            <div class="form-group text-input">
                                                <label>
                                                    <div>T° 1 - Pulpa</div>
                                                    <div>Paletizado</div>
                                                </label>
                                                <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="temp_pulpa_paletizado_1" value="{{ $controles->temp_pulpa_paletizado_1 }}" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                            </div>
                                        </div>

                                        <div class="col-6 col-md-3 col-lg-3 col-xl-3 mb-2">
                                            <div class="form-group text-input">
                                                <label>
                                                    <div>T° 2 - Pulpa</div>
                                                    <div>Paletizado</div>
                                                </label>
                                                <input type="text" inputmode="numeric" pattern="[0-9.-]*" name="temp_pulpa_paletizado_2" value="{{ $controles->temp_pulpa_paletizado_2 }}" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                            <div class="form-group">
                                                <label>Planta <span class="text-danger">*</span></label>
                                                <select class="form-select form-select-solid border-secondary" name="planta" id="planta" aria-label="Select example" required="">
                                                    <option value="{{ $controles->planta }}">{{ $controles->planta }}</option>
                                                    @foreach ($plantas as $item)
                                                        @if ($item->nombre != $controles->planta)
                                                            <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-9 col-lg-9 col-xl-9 mb-2">
                                            <div class="form-group text-input">
                                                <label>Observaciones</label>
                                                <input type="text" name="observaciones" value="{{ $controles->observaciones }}" class="form-control form-control-solid border-secondary text-uppercase">
                                            </div>
                                        </div>
                                    </div>


                                    <br>
                                    <div class="separator separator-dotted border-secondary my-5"></div>
                                    <div class="row">
                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                            <button type="submit" class="btn outline-2 mt-2">
                                                Actualizar <i class="fa-solid fa-floppy-disk ml-1"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>

                            </div>
                            <div class="col-12 col-md-1 col-lg-1 col-xl-1"></div>
                        </div>



                    </div>
                </div>
            </div>
        </div>



    </div>
</div>








@endsection

@section('js')
<!--Select Controller Packing-->
<script src="{{ asset('js/SelectDinamic/ControlesPacking.js') }}"></script>



<!--Editar-->
<script>
    $('.Registro-update').submit(function(g){
         g.preventDefault();

       this.submit();

       });
</script>



<!--Validacion-->
@if (session('Validacion') == 'ok')

<script>
    Swal.fire({
            text: "Lo sentimos los datos que estas actualizando ya se encuentran registrados en sistema, intenta con otros",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });
</script>
@endif



@endsection
