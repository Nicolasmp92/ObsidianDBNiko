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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-5 flex-column justify-content-center my-0">EDITAR MUESTRA  PARA CONTROL DE QUIMICOS EN POZO</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('aplicadores.quimicosPozo.edit', $quimicosPozos->id) }}" class="text-muted text-hover-primary">Volver</a>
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




                        <div class="row">
                            <div class="col-12 col-md-1 col-lg-1 col-xl-1"></div>
                            <div class="col-12 col-md-10 col-lg-10 col-xl-10">


                                <form action="{{ route('aplicadores.quimicosPozo.muestras.update', $muestras->id) }}" class="mt-2 Registro-update" method="POST">
                                    @csrf
                                    @method('PUT')


                                    <div class="row">
                                        <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-3">
                                            <div class="form-group">
                                                <label>Exportadora <span class="text-danger">*</span></label>
                                                <select class="form-select form-select-solid border-secondary" name="exportadora_id" id="exportadora_id" aria-label="Select example" required="">
                                                    <option value="{{ $muestras->exportadora_id }}">{{ $muestras->exportadora }}</option>
                                                    @foreach ($exportadoras as $item)
                                                        @if ($item->id != $muestras->exportadora_id)
                                                            <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-3">
                                            <div class="form-group">
                                                <label>Especie <span class="text-danger">*</span></label>
                                                <select class="form-select form-select-solid border-secondary" name="especie_id" id="especie_id" aria-label="Select example" required="">
                                                    <option value="{{ $muestras->especie_id }}">{{ $muestras->especie }}</option>
                                                    @foreach ($especies as $item)
                                                        @if ($item->id != $muestras->especie_id)
                                                            <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-3">
                                            <div class="form-group">
                                                <label>CSG <span class="text-danger">*</span></label>
                                                <select class="form-select form-select-solid border-secondary" name="csg" id="csg"  data-control="select2" data-placeholder="Seleccione Productor" data-dropdown-parent="#agregarMuestras" data-allow-clear="true" required="">
                                                    <option value="{{ $muestras->csg }}">{{ $muestras->csg }}</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-3">
                                            <div class="form-group">
                                                <label>Productor <span class="text-danger">*</span></label>
                                                <select class="form-select form-select-solid border-secondary" name="productor_id" id="productor_id" data-control="select2" data-placeholder="Seleccione Productor" data-dropdown-parent="#agregarMuestras" data-allow-clear="true" required="">
                                                    <option value="{{ $muestras->productor_id }}">{{ $muestras->productor }}</option>
                                                </select>
                                            </div>
                                        </div>



                                        <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-3">
                                            <div class="form-group">
                                                <label>Campo/Predio <span class="text-danger">*</span></label>
                                                <select class="form-select form-select-solid border-secondary" name="campo_id" id="campo_id" aria-label="Select example" required="">
                                                    <option value="{{ $muestras->campo_id }}">{{ $muestras->campo }}</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-3">
                                            <div class="form-group">
                                                <label>Variedad <span class="text-danger">*</span></label>
                                                <select class="form-select form-select-solid border-secondary" name="variedad_id" id="variedad_id" aria-label="Select example" required="">
                                                    <option value="{{ $muestras->variedad_id }}">{{ $muestras->variedad }}</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-3">
                                            <div class="form-group">
                                                <label>Fecha <span class="text-danger">*</span></label>
                                                <input type="date" name="fecha_muestra" value="{{ $muestras->fecha_muestra->format('Y-m-d') }}" class="form-control form-control-solid border-secondary"  required="">
                                            </div>
                                        </div>

                                        <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-3">
                                            <div class="form-group">
                                                <label>Hora <span class="text-danger">*</span></label>
                                                <input type="time" name="hora" id="hora" value="{{ $muestras->hora }}" class="form-control form-control-solid border-secondary" required="">
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-3">
                                            <div class="form-group">
                                                <label>Producto <span class="text-danger">*</span></label>
                                                <select class="form-select form-select-solid border-secondary" name="producto_id" id="producto_id" aria-label="Select example" required="">
                                                    <option value="{{ $muestras->producto_especie_id }}">{{ $muestras->producto }}</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-3">
                                            <div class="form-group">
                                                <label>Unid. Medida</label>
                                                <input type="text" name="unidad_medida" value="{{ $muestras->unidad_medida }}" id="unidad_medida" class="form-control form-control-solid border-secondary text-uppercase" readonly>
                                            </div>
                                        </div>

                                        <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-2">
                                            <div class="form-group">
                                                <label>Dosis Aplicada <span class="text-danger">*</span></label>
                                                <input type="text" name="dosis_aplicada" value="{{ $muestras->dosis_aplicada }}" id="dosis_aplicada" inputmode="decimal" class="form-control form-control-solid border-secondary" oninput="this.value = this.value.replace(/,/g, '.')" required="">
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-2">
                                            <div class="form-group">
                                                <label>Calificación <span class="text-danger">*</span></label>
                                                <input type="text" name="calificacion" value="{{ $muestras->calificacion }}" id="calificacion" class="form-control form-control-solid text-uppercase" readonly required="">
                                            </div>
                                        </div>

                                        <div id="alertaTemperaturas"></div>

                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-3">
                                            <div class="form-group">
                                                <label>Acción Correctiva</label>
                                                <input type="text" name="accion_correctiva" value="{{ $muestras->accion_correctiva }}" id="accion_correctiva" class="form-control form-control-solid border-secondary text-uppercase">
                                            </div>
                                        </div>
                                    </div>
                                    <br>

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

<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>

<!--Select Dinamic Inspecciones-->
<script src="{{ asset('js/SelectDinamic/Inspecciones.js')}}"></script>

<!--Quimicos Pozos JS-->
<script src="{{ asset('js/Aplicadores/QuimicosPozos.js') }}"></script>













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
            html: "<b>Ops! Alago ha pasado!</b> <br><br> favor revisa si tu información ha sido guardada correctamente",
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
    window.onload=NuestrasPreFrio();
</script>













@endsection



