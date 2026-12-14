@extends('plantillas.Plataforma')
@section('content')
@include('Spinner.Spinner')

<style>
    .highcharts-figure,

    #containerChart{
        width: 100%;
        margin: auto;
        padding: 0;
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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">CONTROL DE PESOS | EMBALAJE: {{ $embalajeSelect->embalaje }} | TARA: {{ $embalajeSelect->tara_gramos }} GRS | {{ $controlPesos->especie }} | {{ $controlPesos->exportadora }} | {{ $controlPesos->planta }} | {{ $controlPesos->fecha->format('d-m-Y') }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('controlPesos.index') }}" class="text-muted text-hover-primary">Pesos</a>
                        </li>

                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Embalaje</li>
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
                @include('Includes.ControlPesos.Header')

                <div class="card no-border shadow mt-3">
                    <div class="card-body">

                        <!--Guardar Muestras-->
                        <form action="{{ route('controlPesos.muestras.save', $controlPesos->id) }}" class="" method="POST" id="form-Muestras">
                            @csrf

                            <!--Input Hidden-->
                            <input type="hidden" name="embalaje_id" value="{{ $embalajeSelect->id }}">

                            <div class="row">
                                <div class="col-6 col-md-2 col-lg-2 col-xl-2">
                                    <div class="form-group">
                                        <label>Hora <span class="text-danger">*</span></label>
                                        <input type="time" name="hora" value="{{ $hora }}" class="form-control form-control-solid border border-secondary">
                                    </div>
                                </div>
                                <div class="col-6 col-md-2 col-lg-2 col-xl-2">
                                    <div class="form-group">
                                        <label>P. Bruto (Grs) <span class="text-danger">*</span></label>
                                        <input type="text" name="peso_bruto_gramos" id="peso_bruto_gramos" inputmode="numeric" class="form-control form-control-solid text-uppercase SPC" placeholder="Gramos" required="" onkeyup="confirmPesoMuestra();">
                                    </div>
                                </div>
                                <div class="col-6 col-md-2 col-lg-2 col-xl-2">
                                    <div class="form-group">
                                        <label>P. Neto (Grs) <span class="text-danger">*</span></label>
                                        <input type="text" name="peso_neto_gramos" id="peso_neto_gramos" inputmode="numeric" class="form-control form-control-solid text-uppercase SPC" placeholder="Gramos" required="" onkeyup="confirmPesoMuestra();">
                                    </div>
                                </div>
                                <div class="col-6 col-md-2 col-lg-2 col-xl-2">
                                    <div class="form-group">
                                        <label>N° Proc.</label>
                                        <input type="text" name="proceso" inputmode="numeric" class="form-control form-control-solid border border-secondary text-uppercase SPC">
                                    </div>
                                </div>
                                <div class="col-6 col-md-2 col-lg-2 col-xl-2">
                                    <div class="form-group">
                                        <label>Calibre</label>
                                        <input type="text" name="calibre" class="form-control form-control-solid border border-secondary text-uppercase">
                                    </div>
                                </div>

                                <div class="col-12 col-md-1 col-lg-1 col-xl-1 d-flex justify-content-end">
                                    <div class="form-group">
                                        <div style="opacity: 0; margin-top:5px">Button</div>
                                        <button type="submit" class="btn btn-icon btn-light-linkedin me-5" id="btnMuestras" onclick="confirmFormMuestra();">
                                            <i class="fa-solid fa-floppy-disk"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>

                        <div class="mt-5" id="avisoPesoBruto"></div>
                        <br>


                        <!--Tabla y gráfico sellados-->
                        <div class="row">
                            <div class="col-12 col-md-8 col-lg-8 col-xl-8 mb-6">
                                <section>
                                    <div class="table-responsive">
                                        <table class="table table-hover table-row-dashed no-wrap gy-2">
                                            <thead class="text-white azul-tabla">
                                                <tr class="fw-bold fs-7">
                                                    <th class="text-center border px-2">HORA</th>
                                                    <th class="text-center border">N° PROC.</th>
                                                    <th class="text-center border">P. NETO (GRS)</th>
                                                    <th class="text-center border">P. BRUTO (GRS)</th>
                                                    <th class="text-center border">CALIBRE</th>
                                                    <th class="text-center border"></th>
                                                </tr>
                                            </thead>

                                            <tbody  id="tbodyListaRegistros">

                                            </tbody>
                                        </table>
                                    </div>
                                </section>
                            </div>


                            <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-4">
                                <div class="text-center mt-5"><h3 class="fs-7">PESO MIN NETO EMBALAJE: {{ number_format($embalajeSelect->peso_std) }} (GRS)</b></h3></div>

                                <div>
                                    <figure class="highcharts-figure">
                                        <div id="containerChart"></div>
                                    </figure>

                                </div>
                            </div>
                        </div>


                    </div>
                </div>

            </div>
        </div>




    </div>
</div>








@endsection


<!--Input Hidden-->
<input type="hidden" id="tara_gramos_save" value="{{ $embalajeSelect->tara_gramos }}">
<input type="hidden" id="control_pesos_id" value="{{ $controlPesos->id }}">
<input type="hidden" id="embalaje_id" value="{{ $embalajeSelect->id }}">



@section('js')
<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>

<!--Muestras Control Pesos-->
<script src="{{ asset('js/ControlPesos/Muestras.js') }}"></script>






<script>
    function confirmPesoTara(e) {

        let taraGramos = parseInt(document.getElementById("tara_gramos").value);
        let contador = 0;
        while(taraGramos >= 1){
            contador = contador+1;
            taraGramos = taraGramos/10;
        }


        if(contador < 2 || contador < 0){
            document.getElementById("avisoPesoTara").innerHTML="<h5 class='fs-8 text-danger'>Atención! tu peso de <b>TARA</b> no es correcto, favor revisa tu información</h5>";
            document.getElementById("tara_gramos").style.borderColor = "red";
        } else if(contador >= 3) {
            document.getElementById("avisoPesoTara").innerHTML="";
            document.getElementById("tara_gramos").style.borderColor = "green";
        } else if(contador == 0) {
            document.getElementById("avisoPesoTara").innerHTML="";
            document.getElementById("tara_gramos").style.borderColor = "green";
        }

    }
</script>



<script>
    function confirmForm(e) {

        let taraGramos = parseInt(document.getElementById("tara_gramos").value);
        let contador = 0;
        while(taraGramos >= 1){
            contador = contador+1;
            taraGramos = taraGramos/10;
        }


        // Verificamos
        if (contador < 2 || contador < 0) {
            // Si no coinciden mostramos un mensaje
            Swal.fire({
                icon: 'error',
                html: 'Atención! tu peso de <b>TARA</b> no es correcto, favor revisa tu información',
            })

            e.preventDefault();
        } else {

            return true;
        }

    }
</script>




<!--PESOS MUESTRAS-->
<script>
    function confirmPesoMuestra(e) {

        var pesoBrutoGramos = parseInt(document.getElementById("peso_bruto_gramos").value);

        let contador = 0;
        while(pesoBrutoGramos >= 1){
            contador = contador+1;
            pesoBrutoGramos = pesoBrutoGramos/10;
        }

        var BrutoGramos = Number(document.getElementById("peso_bruto_gramos").value);
        var TaraGramos  = Number(document.getElementById("tara_gramos_save").value);

        if(TaraGramos > 0){
            var NetoGramos  = BrutoGramos-TaraGramos;
        } else {
            var NetoGramos  = 0;
        }

        document.getElementById("peso_neto_gramos").value = NetoGramos.toFixed(0);




        if(contador < 4 || contador < 0){
            document.getElementById("avisoPesoBruto").innerHTML="<h5 class='fs-8 text-danger'>Atención! tu peso <b>BRUTO</b> no es correcto, favor revisa tu información</h5>";
            document.getElementById("peso_bruto_gramos").style.borderColor = "red";
            document.getElementById("peso_neto_gramos").style.borderColor = "red";
        } else if(contador >= 4) {
            document.getElementById("avisoPesoBruto").innerHTML="";
            document.getElementById("peso_bruto_gramos").style.borderColor = "green";
            document.getElementById("peso_neto_gramos").style.borderColor = "green";
        } else if(contador == 0) {
            document.getElementById("avisoPesoBruto").innerHTML="";
            document.getElementById("peso_bruto_gramos").style.borderColor = "green";
            document.getElementById("peso_neto_gramos").style.borderColor = "green";
        }

    }
</script>



{{-- <script>
    function confirmFormMuestra(e) {

        let pesoBrutoGramos = parseInt(document.getElementById("peso_bruto_gramos").value);
        let contador = 0;
        while(pesoBrutoGramos >= 1){
            contador = contador+1;
            pesoBrutoGramos = pesoBrutoGramos/10;
        }


        // Verificamos
        if (contador < 4 || contador < 0) {
            // Si no coinciden mostramos un mensaje
            Swal.fire({
                icon: 'error',
                html: 'Atención! tu peso <b>BRUTO</b> no es correcto, favor revisa tu información',
            })

            e.preventDefault();
        } else {

            return true;
        }

    }
</script> --}}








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




<!--ValidarImagenes-->
@if (session('ValidarImagenes') == 'ok')

<script>
    Swal.fire({
            text: "Lo sentimos, exediste el máximo de imágenes por embalaje. Sólo puedes ingresar hasta 4 imágenes",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });
</script>
@endif





<!--ValidacionEmbalaje-->
@if (session('ValidacionEmbalaje') == 'ok')

<script>
    Swal.fire({
            text: "Lo sentimos este embalaje ya se encuentra registrado en este informe",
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

