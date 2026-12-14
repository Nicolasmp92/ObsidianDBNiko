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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-5 flex-column justify-content-center my-0">PRE COSECHA CIRUELA D'AGEN | {{ $precosechas->especie }} | CODIGO: {{ $precosechas->codigo }} | N°- {{ $muestraFisrt->numero }} | {{ $precosechas->variedad }} | {{ $precosechas->exportadora }} | {{ $precosechas->productor }} | CSG: {{ $precosechas->csg }} | FECHA: {{ $precosechas->fecha->format('d-m-Y') }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('PreCosechas.Dagen.index') }}" class="text-muted text-hover-primary">Pre Cosechas</a>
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
                     @include('Includes.PreCosechas.Dagen.HeaderMuestra')
                </div>

                <!--Mediciones-->
                @include('Includes.PreCosechas.Dagen.Mediciones')

                <!--Modales Mediciones-->
                @include('Includes.PreCosechas.Dagen.ModalesMuestra')






            </div>
        </div>



    </div>
</div>

<!--INPUT HIDDEN-->
<input type="hidden" id="exportadoraId" value="{{ $precosechas->exportadora_id }}">
<input type="hidden" id="especieId" value="{{ $precosechas->especie_id }}">
<input type="hidden" id="variedadId" value="{{ $precosechas->variedad_id }}">



@endsection

@section('js')
<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>

<!--PreCosechas-->
<script src="{{ asset('js/PreCosechas/DagenPreCosechas.js') }}"></script>


<script>
    function CalibreColorAviso(){

        Swal.fire({
            html: "Lo sentimos para acceder a este muestreo debes completar tu <b>FECHA DE PRE COSECHA E ID DE MUESTRA<b/>",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });


    }
</script>





<script>
    function confirFormMuestras(e) {

        var confirmCant = Number(document.getElementById("numero_muestras").value);

        // Verificamos
        if (confirmCant > 30 || confirmCant == 0 || confirmCant == "") {
            // Si no coinciden mostramos un mensaje

            Swal.fire({
                icon: 'error',
                html: '<b>Atención!</b> la cantidad de muestras indicada no es correcta, tu valor debe ser entre 1 a 30',
            })

            e.preventDefault();
        } else {

            return true;
        }



    }

</script>

<script>
    $('.valoresMuestras').css('border-color', '#e2e4e6');
</script>

<script>
    function confirmFormValor(e){

        $('.valoresMuestras').each(function() {

            var valorBrixMuestra = $(this).val();


            if(valorBrixMuestra != ""){

                if (valorBrixMuestra < 40 && $.isNumeric(valorBrixMuestra)) {

                $(this).css('border-color', 'green');
                return true;

                } else {

                    Swal.fire({
                        icon: 'error',
                        html: '<b>Atención!</b> hay errores en tus datos, favor revisa tu información',
                    })

                    $(this).css('border-color', 'red');
                    // $("#alertaBrix").innerHTML("<i style='font-size:18px' class='fa-solid fa-triangle-exclamation ml-3 text-danger'></i>");

                    e.preventDefault();

                }

            } else {

                if (valorBrixMuestra < 40) {


                return true;

                } else {

                    Swal.fire({
                        icon: 'error',
                        html: '<b>Atención!</b> hay errores en tus datos, favor revisa tu información',
                    })

                    $(this).css('border-color', 'red');

                    e.preventDefault();

                }

            }





        });

    }
</script>





<script>
    $( "#buttonMediciones" ).on( "click", function() {
       $( "#sectionMediciones" ).toggle(300);
    } );
</script>






<!--Eliminado-->
@if (session('Delete-Toast') == 'ok')

<script>
    toastr.error('Registro eliminado exitosamente!', 'Eliminado!', { "closeButton": true });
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
title: 'Esta seguro de crear una nueva muestra?',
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
    window.onload=PreCosechaDagen();
</script>



@endsection
