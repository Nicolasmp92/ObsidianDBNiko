@extends('plantillas.Plataforma')
@section('content')
@include('Spinner.Spinner')


<style>
    .estimado-export{
        width: 100%
    }


    @media(max-width: 920px) {
        .estimado-export{
            width: 100%
        }
    }


    @media(max-width: 520px) {
        .estimado-export{
            width: 100%
        }
    }

    @media(max-width: 320px) {
        .estimado-export{
            width: 100%
        }
    }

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


    #containerCalibres{
        height: 300px;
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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-5 flex-column justify-content-center my-0">{{ $recepciones->codigo }} | {{ $muestraFisrt->tipo }}: {{ $muestraFisrt->numero }} | {{ $recepciones->especie }} | {{ $recepciones->variedad }} | {{ $recepciones->planta }} | LOTE: {{ $recepciones->lote }} | {{ $recepciones->exportadora }} | {{ $recepciones->productor }} | F. RECEPCION: {{ $recepciones->fecha_recepcion->format('d-m-Y') }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            @if ($recepciones->exportadora_id == 1)
                                <a href="{{ route('cerezas.recepciones.IndexMonfrut') }}" class="text-muted text-hover-primary">Recepciones</a>
                                @else
                                <a href="{{ route('cerezas.recepciones.IndexClientes') }}" class="text-muted text-hover-primary">Recepciones</a>
                            @endif
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Muestra</li>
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
                     @include('Includes.Cerezas.Recepciones.HeaderMuestra')
                </div>

                <section class="mt-3">
                    <div class="card no-border shadow">
                        <div class="card-body">
                            <!--Nota y Botones-->
                            <div class="row">

                                <!--Estimado Exportación-->
                                <div class="col-12 col-md-12 col-lg-12 col-xl-4 mb-8">
                                    <div class="row">
                                        <div id="ExpoprtacionMuestra"></div>
                                    </div>
                                </div>


                                <!--Nota Segregación-->
                                <div class="col-12 col-md-6 col-lg-6 col-xl-4 mb-5">
                                    <div id="NotaSegregacion" style="width: 70%; margin:auto" class="text-center animate__animated animate__fadeInUp">
                                    </div>
                                </div>

                                <!--Mediciones Muestra-->
                                <div class="col-12 col-md-6 col-lg-6 col-xl-4 mb-5 px-4">
                                    <div>
                                        <button style="background-color: #293249" class="btn rounded btn-sm btn-block text-left fs-6 menu-title-gray-700 text-white text-hover-primary" id="buttonMediciones">
                                            <span class="svg-icon svg-icon-2 svg-icon-white">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect x="10" y="10" width="4" height="4" rx="2" fill="currentColor"/>
                                                <rect x="10" y="3" width="4" height="4" rx="2" fill="currentColor"/>
                                                <rect x="10" y="17" width="4" height="4" rx="2" fill="currentColor"/>
                                                </svg>
                                            </span>
                                            Mediciones Muestra
                                        </button>
                                        <!--Mediciones-->
                                        <section style="display: none" id="sectionMediciones">
                                            <br>
                                            <div class="row">
                                                <!--Calibres-->
                                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-5 text-center">
                                                    <button style="width: 90%;" class="btn btn-outline btn-outline-dashed btn-outline-primary btn-active-light-primary btn-sm" data-bs-toggle="modal" data-bs-target="#agregarCalibres" onclick="CalibresRecepcionCerezas();">Calibres</button>
                                                </div>
                                                <!--Solidos Solubles-->
                                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-5 text-center">
                                                    <button style="width: 90%;" class="btn btn-outline btn-outline-dashed btn-outline-primary btn-active-light-primary btn-sm" data-bs-toggle="modal" data-bs-target="#agregarBrix">Sólidos Solubles</button>
                                                </div>
                                            </div>
                                            <div class="row">
                                                 <!--Firmezas-->
                                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-5 text-center">
                                                    <button style="width: 90%;" class="btn btn-outline btn-outline-dashed btn-outline-primary btn-active-light-primary btn-sm" data-bs-toggle="modal" data-bs-target="#agregarFirmezas">Firmezas</button>
                                                </div>
                                                 <!--Colores-->
                                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-5 text-center">
                                                    <button style="width: 90%;" class="btn btn-outline btn-outline-dashed btn-outline-primary btn-active-light-primary btn-sm" data-bs-toggle="modal" data-bs-target="#agregarColores" onclick="ColoresRecepcionCerezas();">Colores</button>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <!--Temperaturas-->
                                               <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-5 text-center">
                                                   <button style="width: 90%;" class="btn btn-outline btn-outline-dashed btn-outline-primary btn-active-light-primary btn-sm" data-bs-toggle="modal" data-bs-target="#agregarTemperaturas">Temperaturas</button>
                                               </div>
                                           </div>
                                        </section>
                                    </div>

                                    <div class="pt-4">
                                        <button style="border: 2px solid #293249" class="btn rounded btn-sm btn-block text-left fs-6 menu-title-gray-700 text-hover-primary" data-bs-toggle="modal" data-bs-target="#agregarImagenes">
                                            <i style="color: #293249" class="fa-solid fa-camera-retro"></i>
                                            Agregar Imágenes
                                        </button>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </section>


                <!--Modales Mediciones-->
                @include('Includes.Cerezas.Recepciones.ModalesMuestra')


                <!--Muestra Calidad-->
                @include('Includes.Cerezas.Recepciones.MuestraCalidad')


                <!--Mediciones-->
                @include('Includes.Cerezas.Recepciones.Mediciones')



            </div>
        </div>



    </div>
</div>

<!--Input Hidden-->
<input type="hidden" id="recepcion_id" value="{{ $recepciones->id }}">
<input type="hidden" id="numero_muestra" value="{{ $muestraFisrt->numero }}">
<input type="hidden" id="cantidad_muestra" value="{{ $muestraFisrt->frutos_muestra }}">




@endsection

@section('js')
<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>
<!--Recepcion JS-->
<script src="{{ asset('js/Cerezas/RecepcionCerezas.js') }}"></script>
<!--Calibres-->
<script src="{{ asset('js/Cerezas/RecepcionCerezasCalibres.js') }}"></script>
<!--Colores-->
<script src="{{ asset('js/Cerezas/RecepcionCerezasColores.js') }}"></script>
<!--Brix-->
<script src="{{ asset('js/Cerezas/RecepcionCerezasBrix.js') }}"></script>
<!--Firmezas-->
<script src="{{ asset('js/Cerezas/RecepcionCerezasFirmezas.js') }}"></script>
<!--Temperaturas-->
<script src="{{ asset('js/Cerezas/RecepcionCerezasTemperaturas.js') }}"></script>








<script>
    $( "#buttonMediciones" ).on( "click", function() {
       $( "#sectionMediciones" ).toggle(300);
    } );
</script>


<!--FORMATO PESO CALIBRES-->
<script>
    const PesoFrutosFormateado        = document.getElementById('peso_frutos_calibres_formateado');
    const PesoFrutosSinFormateado     = document.getElementById('peso_frutos_calibres');

    PesoFrutosFormateado.addEventListener('input', () => {
        let value = PesoFrutosFormateado.value;

        // Eliminar cualquier carácter que no sea un número o un punto decimal
        value = value.replace(/[^0-9]/g, '');

        // Guardar la parte entera sin formatear para cálculos
        const valueSinSeparadores = value.replace(/[,]/g, '');
        PesoFrutosSinFormateado.value = valueSinSeparadores;

        // Formatear la parte entera con separadores de miles
        const parts = value.split(',');
        parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');

        // Reunir las partes y actualizar el valor del input visible
        PesoFrutosFormateado.value = parts.join(',');

    });
</script>


<!--FORMATO PESO CALIBRES-->
<script>
    const PesoFrutosColorFormateado        = document.getElementById('peso_frutos_colores_formateado');
    const PesoFrutosColorSinFormateado     = document.getElementById('peso_frutos_colores');

    PesoFrutosColorFormateado.addEventListener('input', () => {
        let value = PesoFrutosColorFormateado.value;

        // Eliminar cualquier carácter que no sea un número o un punto decimal
        value = value.replace(/[^0-9]/g, '');

        // Guardar la parte entera sin formatear para cálculos
        const valueSinSeparadores = value.replace(/[,]/g, '');
        PesoFrutosColorSinFormateado.value = valueSinSeparadores;

        // Formatear la parte entera con separadores de miles
        const parts = value.split(',');
        parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');

        // Reunir las partes y actualizar el valor del input visible
        PesoFrutosColorFormateado.value = parts.join(',');

    });
</script>





<!--Editor Texto-->
<script>
    ClassicEditor
    .create( document.querySelector( '#editor' ), {

    } )
    .catch( error => {
        console.log( error );
    } );

</script>





<!--N° Frutos-->
<script type="text/javascript">
    document.getElementById("peso_muestra").addEventListener("keyup", myFunction);
    document.getElementById("label_frutos").addEventListener("keyup", myFunction);

    function myFunction() {
        var campo = document.getElementById("peso_muestra");
        var label = document.getElementById("label_frutos");
        if (campo.value == '') {
            campo.style.borderColor = "red";
            label.style.color = "red";
                Swal.fire({
                html: "Recuerda que debes declarar el <b>Peso de frutos tu muestra</b> para poder tener resultados en tus defectos",
                icon: "info",
                buttonsStyling: false,
                confirmButtonText: "Ok, Salir!",
                customClass: {
                confirmButton: "btn btn-danger"
                }
            });
        }
        else {
        campo.style.borderColor = "#089000";
        label.style.color = "BLACK";
        }
    }
</script>



<script>
    function confirmForm(e) {

        //Conformar frutos muestra
        var confirmFrutos = document.getElementById("peso_muestra").value;
        // Verificamos
        if (confirmFrutos == '' || confirmFrutos == 0) {
            // Si no coinciden mostramos un mensaje
            Swal.fire({
                icon: 'error',
                html: 'Detectamos que no tienes un Peso de frutos, debes completarlo para continuar',
            })

            e.preventDefault();
        } else {

            return true;
        }

    }
</script>






<!--Validacion-->
@if (session('Validacion-NumeroMuestras') == 'ok')
<script>
    Swal.fire({
            text: "Lo sentimos para crear muestras debes ingresar un valor mayor a 0",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });
</script>
@endif


<!--Descuentos Extras-->
<script>
    $(document).ready(function() {
        $('#descuento_extra').on('change', function() {

            var dctoExtra = $(this).val();

            if(dctoExtra > 0){
                $('#descuento_extra_section').show(400);
                $('#descuento_extra_nombre').prop('required', true);
            } else{
                $('#descuento_extra_section').hide(400);
                $('#descuento_extra_nombre').prop('required', false);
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





<!-------------Crear Muestra----------->
@if (session('New-muestra') == 'ok')
<script>
  Swal.fire(
    'Operación exitosa!',
    '',
    'success')

</script>

@endif

<script>

  $('.Muestra-new').submit(function(e){
    e.preventDefault();

    Swal.fire({
title: 'Esta seguro de crear una nueva muestra de recepción?',
icon: 'warning',
showCancelButton: true,
confirmButtonColor: '#00796b',
cancelButtonColor: '#83151a',
cancelButtonText:'Cancelar',
confirmButtonText: 'Si, Crear!'
}).then((result) => {
if (result.isConfirmed) {
  /**/

    this.submit();


}
})

  });
</script>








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
    window.onload=MuestraRecepcionCerezas();
</script>

<script>
    window.onload=CalibresRecepcionCerezas();
</script>

<script>
    window.onload=ColoresRecepcionCerezas();
</script>



<script>
    window.onload=myFunction();
</script>






@endsection
