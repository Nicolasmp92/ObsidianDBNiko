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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-5 flex-column justify-content-center my-0">EDITAR MUESTRA PARA VERIFICACION EN AGUA</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('aplicadores.verificacionAgua.edit', $verificaciones->id) }}" class="text-muted text-hover-primary">Volver</a>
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


                                <form action="{{ route('aplicadores.verificacionAgua.muestras.update', $muestras->id) }}" class="mt-2 Registro-update" method="POST">
                                    @csrf
                                    @method('PUT')


                                    <form action="{{ route('aplicadores.verificacionAgua.muestras.save', $verificaciones->id) }}" class="mt-2 Registro-guardar" method="POST">
                                        @csrf


                                        <input type="hidden" id="especie_id" value="{{ $verificaciones->especie_id }}">

                                         <div class="row">

                                            <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-3">
                                                <div class="form-group">
                                                    <label>CSG <span class="text-danger">*</span></label>
                                                    <select class="form-select form-select-solid border-secondary" name="csg" id="csg"  data-control="select2" data-placeholder="Seleccione Productor" data-allow-clear="true" required="">
                                                        <option value="{{ $muestras->campo_id }}">{{ $muestras->csg }}</option>
                                                        @foreach ($csgList as $item)
                                                            @if ($item->id != $muestras->campo_id)
                                                                <option value="{{ $item->id }}">{{ $item->csg }}</option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-3">
                                                <div class="form-group">
                                                    <label>Productor <span class="text-danger">*</span></label>
                                                    <select class="form-select form-select-solid border-secondary" name="productor_id" id="productor_id" data-control="select2" data-placeholder="Seleccione Productor" data-allow-clear="true" required="">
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

                                            <div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-3">
                                                <div class="form-group">
                                                    <label>Punto <span class="text-danger">*</span></label>
                                                    <select class="form-select form-select-solid border-secondary" name="punto" id="punto" aria-label="Select example" required="">
                                                        <option value="1. FILTRO PACKING" @if ($muestras->punto == "1. FILTRO PACKING") { Selected } @endif>1. FILTRO PACKING</option>
                                                        <option value="2. LLAVE POZO VACIADO MAFF" @if ($muestras->punto == "2. LLAVE POZO VACIADO MAFF") { Selected } @endif>2. LLAVE POZO VACIADO MAFF</option>
                                                        <option value="3. ESTANQUE HIT" @if ($muestras->punto == "3. ESTANQUE HIT") { Selected } @endif>3. ESTANQUE HIT</option>
                                                        <option value="4. BAÑOS" @if ($muestras->punto == "4. BAÑOS") { Selected } @endif>4. BAÑOS</option>
                                                        <option value="5. DUCHA LAVADO LINEA MAFF" @if ($muestras->punto == "5. DUCHA LAVADO LINEA MAFF") { Selected } @endif>5. DUCHA LAVADO LINEA MAFF</option>
                                                        <option value="6. POZO VACIADO LINEA MAFF" @if ($muestras->punto == "6. POZO VACIADO LINEA MAFF") { Selected } @endif>6. POZO VACIADO LINEA MAFF</option>
                                                        <option value="7. HIDROCOOLER" @if ($muestras->punto == "7. HIDROCOOLER") { Selected } @endif>7. HIDROCOOLER</option>
                                                        <option value="8. POZO VACIADO LINEA 1 UNITEC" @if ($muestras->punto == "8. POZO VACIADO LINEA 1 UNITEC") { Selected } @endif>8. POZO VACIADO LINEA 1 UNITEC</option>
                                                        <option value="9. POZO VACIADO LINEA 2 UNITEC" @if ($muestras->punto == "9. POZO VACIADO LINEA 2 UNITEC") { Selected } @endif>9. POZO VACIADO LINEA 2 UNITEC</option>
                                                        <option value="10. POZO FUNGICIDA" @if ($muestras->punto == "10. POZO FUNGICIDA") { Selected } @endif>10. POZO FUNGICIDA</option>
                                                        <option value="11. LAVADORA DE NUECES" @if ($muestras->punto == "11. LAVADORA DE NUECES") { Selected } @endif>11. LAVADORA DE NUECES</option>
                                                        <option value="12. DESPELONADO 1" @if ($muestras->punto == "12. DESPELONADO 1") { Selected } @endif>12. DESPELONADO 1</option>
                                                        <option value="13. DESPELONADO 2" @if ($muestras->punto == "13. DESPELONADO 2") { Selected } @endif>13. DESPELONADO 2</option>
                                                        <option value="14. DESPELONADO 3" @if ($muestras->punto == "14. DESPELONADO 3") { Selected } @endif>14. DESPELONADO 3</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-12 col-sm-6 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                <div class="form-group">
                                                    <label>PPM Cloro</label>
                                                    <input type="text" name="ppm_cloro" value="{{ $muestras->ppm_cloro }}" id="ppm_cloro" inputmode="decimal" class="form-control form-control-solid border-secondary" oninput="this.value = this.value.replace(/,/g, '.')">
                                                </div>
                                            </div>

                                            <div class="col-12 col-sm-6 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                <div class="form-group">
                                                    <label>T°</label>
                                                    <input type="text" name="temperatura" value="{{ $muestras->temperatura }}" id="temperatura" inputmode="decimal" class="form-control form-control-solid border-secondary" oninput="this.value = this.value.replace(/,/g, '.')">
                                                </div>
                                            </div>

                                            <div class="col-12 col-sm-6 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                <div class="form-group">
                                                    <label>PPM Ácido Peracético</label>
                                                    <input type="text" name="ppm_acido_peracetico" value="{{ $muestras->ppm_acido_peracetico }}" id="ppm_acido_peracetico" inputmode="decimal" class="form-control form-control-solid border-secondary" oninput="this.value = this.value.replace(/,/g, '.')">
                                                </div>
                                            </div>

                                            <div class="col-12 col-sm-6 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                <div class="form-group">
                                                    <label>Turbidez NTU</label>
                                                    <input type="text" name="turbidez_ntu" value="{{ $muestras->turbidez_ntu }}" id="turbidez_ntu" inputmode="decimal" class="form-control form-control-solid border-secondary" oninput="this.value = this.value.replace(/,/g, '.')">
                                                </div>
                                            </div>

                                            <div class="col-12 col-sm-6 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                <div class="form-group">
                                                    <label>PH</label>
                                                    <input type="text" name="ph" id="ph" value="{{ $muestras->ph }}" inputmode="decimal" class="form-control form-control-solid border-secondary" oninput="this.value = this.value.replace(/,/g, '.')">
                                                </div>
                                            </div>

                                            <div class="col-12 col-sm-6 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                <div class="form-group">
                                                    <label>MV</label>
                                                    <input type="text" name="mv" id="mv" value="{{ $muestras->mv }}" inputmode="decimal" class="form-control form-control-solid border-secondary" oninput="this.value = this.value.replace(/,/g, '.')">
                                                </div>
                                            </div>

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







@endsection



