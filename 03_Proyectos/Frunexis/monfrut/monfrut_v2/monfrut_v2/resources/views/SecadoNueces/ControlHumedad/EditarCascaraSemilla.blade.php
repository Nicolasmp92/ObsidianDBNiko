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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">EDITAR REGISTRO | {{ $muestras->tipo_muestra }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('secadoNueces.controlHumedad.muestras.index', $controles->id) }}" class="text-muted text-hover-primary">Registros</a>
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

                        <div class="d-flex justify-content-end">
                            <button class="btn btn-outline btn-outline-dashed btn-outline-primary btn-active-light-primary btn-sm mr-3 mb-3" id="buttonTipoMuestra">Tipo Medición</button>
                        </div>

                        <div class="row">
                            <div class="col-12 col-md-1 col-lg-1 col-xl-2"></div>
                            <div class="col-12 col-md-10 col-lg-10 col-xl-8">

                                <form action="{{ route('secadoNueces.controlHumedad.CascaraSemilla.update', $muestras->id) }}" class="mt-2 Registro-update" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <!--INPUT HIDDEN-->
                                    <input type="hidden" name="color_calificacion" id="color_calificacion">


                                    <div class="row">
                                        <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-6 mb-2">
                                            <div class="form-group">
                                                <label>Fecha Muestra <span class="text-danger">*</span></label>
                                                <input type="date" name="fecha_muestra" value="{{ $muestras->fecha_muestra->format('Y-m-d') }}" class="form-control form-control-solid border-secondary"  required="">
                                            </div>
                                        </div>

                                        <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-6 mb-2">
                                            <div class="form-group">
                                                <label>Hora</label>
                                                <input type="time" name="hora" value="{{ $muestras->hora }}" class="form-control form-control-solid border border-secondary">
                                            </div>
                                        </div>

                                        <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-6 mb-2">
                                            <div class="form-group">
                                                <label>% Humedad Arriba</label>
                                                <input type="text" name="humedad_arriba_cs" value="{{ $muestras->humedad_arriba_cs }}" id="humedad_arriba_cs" inputmode="numeric" class="form-control form-control-solid border border-secondary SC" onkeyup="NotaCascaraSemilla();">
                                            </div>
                                        </div>

                                        <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-6 mb-2">
                                            <div class="form-group">
                                                <label>% Humedad Abajo</label>
                                                <input type="text" name="humedad_abajo_cs" value="{{ $muestras->humedad_abajo_cs }}" id="humedad_abajo_cs" inputmode="numeric" class="form-control form-control-solid border border-secondary SC" onkeyup="NotaCascaraSemilla();">
                                            </div>
                                        </div>

                                        <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-6 mb-2">
                                            <div class="form-group">
                                                <label>% Humedad AVG</label>
                                                <input type="text" name="humedad_promedio_cs" value="{{ $muestras->humedad_promedio_cs }}" id="humedad_promedio_cs" class="form-control form-control-solid SC" readonly required="" onkeyup="NotaCascaraSemilla();">
                                            </div>
                                        </div>

                                        <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-6 mb-2">
                                            <div class="form-group">
                                                <label>Calificación</label>
                                                <input type="text" name="calificacion" value="{{ $muestras->calificacion }}" id="calificacion_cs" class="form-control form-control-solid SC" readonly required="" onkeyup="NotaCascaraSemilla();">
                                            </div>
                                        </div>

                                        <div id="TipoMuestraBlock" style="display: none" class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-6 mb-2">
                                            <div class="form-group text-input">
                                                <label>Tipo Medición <span class="text-danger">*</span></label>
                                                <select class="form-select form-select-solid border-secondary" name="tipo_muestra" id="tipo_muestra" aria-label="Select example" required="">
                                                    <option value="CASCARA-SEMILLA" @if ($muestras->tipo_muestra == "CASCARA-SEMILLA") { Selected } @endif>CASCARA-SEMILLA</option>
                                                    <option value="SEMILLA" @if ($muestras->tipo_muestra == "SEMILLA") { Selected } @endif>SEMILLA</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                            <div class="form-group">
                                                <label>Observaciones</label>
                                                <input type="text" name="observaciones" value="{{ $muestras->observaciones }}" id="observaciones" class="form-control form-control-solid border border-secondary text-uppercase">
                                            </div>
                                        </div>

                                        <div id="aviso_cs" class="mt-3"></div>


                                    </div>
                                    <br>

                                    <br>
                                    <div class="separator separator-dotted border-secondary my-5"></div>
                                    <div class="row">
                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                            <button type="submit" class="btn outline-2 mt-2" onclick="return ValidateCascaraSemilla(event);">
                                                Guardar <i class="fa-solid fa-floppy-disk ml-1"></i>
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

@section('js')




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






<!--BLOQUE TIPO DE MUESTRA-->
<script>
    $( "#buttonTipoMuestra" ).on( "click", function() {

        var HumedadPromedio = $("#humedad_promedio_cs").val();

        if(HumedadPromedio == 0){
            $( "#TipoMuestraBlock" ).toggle(300);
        } else {
            $( "#TipoMuestraBlock" ).hide(300);

            Swal.fire({
                html: "Lo sentimos, para cambiar tu tipo de muestra debes tener tu <b>% Humedad Arriba y Abajo vacíos</b>",
                icon: "error",
                buttonsStyling: false,
                confirmButtonText: "Ok, Salir!",
                customClass: {
                confirmButton: "btn  btn-danger"
                }

            });

        }


    } );
</script>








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



<script>
    window.onload=NotaCascaraSemilla();
</script>



@endsection

