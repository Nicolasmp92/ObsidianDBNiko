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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-5 flex-column justify-content-center my-0">EDITAR MUESTRA DE T° PARA CONTROL DE PRE FRIO</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            @if ($muestras->tipo_transito == 1)
                                <a href="{{ route('sadema.preFrios.edit', $preFrios->id) }}" class="text-muted text-hover-primary">Volver</a>
                                @else
                                <a href="{{ route('sadema.preFrios.muestras.transitorios', $preFrios->id) }}" class="text-muted text-hover-primary">Volver</a>
                            @endif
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
                            <div class="col-12 col-md-1 col-lg-1 col-xl-2"></div>
                            <div class="col-12 col-md-10 col-lg-10 col-xl-8">


                                <form action="{{ route('sadema.preFrios.muestras.update', $muestras->id) }}" class="mt-2 Registro-update" method="POST">
                                    @csrf
                                    @method('PUT')

                                     <!--INPUT HIDDEN-->
                                     <input type="hidden" name="tipo_transito" value="{{ $muestras->tipo_transito }}">

                                    <div class="row">
                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                            <div class="form-group">
                                                <label>Orientación <span class="text-danger">*</span></label>
                                                <select class="form-select form-select-solid border-secondary" name="orientacion" id="orientacion" aria-label="Select example" required="">

                                                    @if ($muestras->tipo_transito == 1)
                                                        <option value="{{ $muestras->orientacion }}">{{ $muestras->orientacion }}</option>
                                                        @if ($muestras->orientacion == 'DERECHA')
                                                            <option value="IZQUIERDA">IZQUIERDA</option>
                                                            @else
                                                            <option value="DERECHA">DERECHA</option>
                                                        @endif

                                                        @else
                                                        <option value="{{ $muestras->orientacion }}">{{ $muestras->orientacion }}</option>
                                                        @if ($muestras->orientacion == 'NO APLICA')
                                                            <option value="IZQUIERDA">IZQUIERDA</option>
                                                            <option value="DERECHA">DERECHA</option>
                                                            @elseif ($muestras->orientacion == 'DERECHA')
                                                            <option value="IZQUIERDA">IZQUIERDA</option>
                                                            <option value="NO APLICA">NO APLICA</option>
                                                            @elseif ($muestras->orientacion == 'IZQUIERDA')
                                                            <option value="DERECHA">DERECHA</option>
                                                            <option value="NO APLICA">NO APLICA</option>
                                                        @endif
                                                    @endif

                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                            <div class="form-group">
                                                <label>Hora <span class="text-danger">*</span></label>
                                                <input type="time" name="hora_muestra" value="{{ $muestras->hora_muestra }}" class="form-control form-control-solid border-secondary" required="">
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                            <div class="form-group">
                                                <label>Posición @if($muestras->tipo_transito == 1) <span class="text-danger">*</span> @endif</label>
                                                <input type="text" name="posicion" value="{{ $muestras->posicion }}" id="posicion" inputmode="numeric" class="form-control form-control-solid border-secondary SPC text-center font-weight-bold"  @if($muestras->tipo_transito == 1) required="" @endif>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                            <div class="form-group">
                                                <label>Folio <span class="text-danger">*</span></label>
                                                <input type="text" name="folio" value="{{ $muestras->folio }}" id="folio" class="form-control form-control-solid border-secondary text-center text-uppercase"  required="">
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                            <div class="form-group">
                                                <label>T° Exterior Túnel </label>
                                                <input type="text" name="temp_exterior_tunel" value="{{ $muestras->temp_exterior_tunel }}" id="temp_exterior_tunel" class="form-control form-control-solid text-center" oninput="this.value = this.value.replace(/,/g, '.')"  onkeyup="NuestrasPreFrio();">
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-5">
                                            <div class="form-group">
                                                <label>T° Interior Túnel </label>
                                                <input type="text" name="temp_interior_tunel" value="{{ $muestras->temp_interior_tunel }}" id="temp_interior_tunel" class="form-control form-control-solid" oninput="this.value = this.value.replace(/,/g, '.')"  onkeyup="NuestrasPreFrio();">
                                            </div>
                                        </div>

                                        <div id="alertaTemperaturas"></div>

                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-3">
                                            <div class="form-group">
                                                <label>Observaciones</label>
                                                <input type="text" name="observaciones_muestra" value="{{ $muestras->observaciones_muestra }}" id="observaciones_muestra" class="form-control form-control-solid border-secondary text-uppercase">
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
                            <div class="col-12 col-md-1 col-lg-1 col-xl-2"></div>
                        </div>










                    </div>
                </div>

            </div>
        </div>




    </div>
</div>








@endsection

<!--INPUT HIDDEN-->
<input type="hidden" id="registroID" value="{{ $preFrios->id }}">



@section('js')

<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>


<script>
    function NuestrasPreFrio(){



            //**************************IZQUIERDO****************************** */

            //EXTERIOR TUNEL
            var ExteriorTunel = Number(document.getElementById("temp_exterior_tunel").value);


            if(ExteriorTunel != "" && ExteriorTunel <= -1.5){

                document.getElementById("temp_exterior_tunel").style.borderColor = "red";

            } else if(ExteriorTunel != "" && ExteriorTunel > -1.5){

                document.getElementById("temp_exterior_tunel").style.borderColor = "green";

            } else if(ExteriorTunel == ""){

                document.getElementById("temp_exterior_tunel").style.borderColor = "#e2e4e6";
            }



            //INTERIOR TUNEL
            var InteriorTunel = Number(document.getElementById("temp_interior_tunel").value);


            if(InteriorTunel != "" && InteriorTunel <= -1.5){

                document.getElementById("temp_interior_tunel").style.borderColor = "red";

            } else if(InteriorTunel != "" && InteriorTunel > -1.5){

                document.getElementById("temp_interior_tunel").style.borderColor = "green";

            } else if(InteriorTunel == ""){

                document.getElementById("temp_interior_tunel").style.borderColor = "#e2e4e6";
            }






            if(ExteriorTunel != "" && ExteriorTunel <= -1.5){

                document.getElementById("alertaTemperaturas").innerHTML="<h5 class='fs-7 text-danger py-5'><i class='fa-solid fa-triangle-exclamation text-danger mr-2'></i> Atención! registras temperaturas igual o menor a 1.5°C</h5>";
                document.getElementById("observaciones_muestra").value = 'MUESTRA REGISTRA TEMPERATURAS IGUAL O MENOR A 1.5°C';

            } else if(InteriorTunel != "" && InteriorTunel <= -1.5){

                document.getElementById("alertaTemperaturas").innerHTML="<h5 class='fs-7 text-danger py-5'><i class='fa-solid fa-triangle-exclamation text-danger mr-2'></i> Atención! registras temperaturas igual o menor a 1.5°C</h5>";
                document.getElementById("observaciones_muestra").value = 'MUESTRA REGISTRA TEMPERATURAS IGUAL O MENOR A 1.5°C';

            } else {

                document.getElementById("alertaTemperaturas").innerHTML="";
                document.getElementById("observaciones_muestra").value ="";

            }




        }
</script>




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
    window.onload=NuestrasPreFrio();
</script>













@endsection



