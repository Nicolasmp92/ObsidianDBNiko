@extends('plantillas.Plataforma')
@section('content')
@include('Spinner.Spinner')


<style>

  .circle-progress {
    --size: 80px;
    --stroke: 6;
    --value: 50; /* porcentaje */
    width: var(--size);
    height: var(--size);
    border-radius: 50%;
    position: relative;
    background: conic-gradient(currentColor calc(var(--value) * 1%), #eee 0);
    display: flex;
    align-items: center;
    justify-content: center;
    }

    .circle-content {
        background-color: white;
        border-radius: 50%;
        width: calc(var(--size) - var(--stroke)*2px);
        height: calc(var(--size) - var(--stroke)*2px);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .circle-label {
        font-weight: bold;
        font-size: 1.0rem;
        line-height: 1;
    }

    .circle-value {
        font-size: 1.3rem;
        margin-top: 2px;
        font-weight: bold;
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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">MUESTRAS PRE EMBARQUES | FECHA: {{ $preEmbarques->fecha->format('d-m-Y') }} | ORDEN: {{ $preEmbarques->orden }} | {{ $preEmbarques->especie }} | {{ $preEmbarques->variedad }} | CONTAINER: {{ $preEmbarques->contenedor }} | NAVE: {{ $preEmbarques->nave }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('nueces.preEmbarques.index') }}" class="text-muted text-hover-primary">Pre Embarques</a>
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

                {{-- <div class="card no-border shadow">
                    <div class="card-body"> --}}

                        <!--HEADER MUESTRAS-->
                         <div class="card no-border shadow p-4">
                            <!--Header-->
                            @include('Includes.Nueces.PreEmbarques.HeaderMuestra')
                        </div>



                        <section class="mt-3">
                            <div class="card no-border shadow">
                                <div class="px-3">

                                    <!--Nota y Botones-->
                                    <div class="row mt-3">

                                        <!--NOTAS-->
                                        <div class="col-12 col-sm-12 col-md-8 col-lg-8 col-xl-8 text-center mb-5">

                                            <div class="row">
                                                <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-6 mb-4 d-flex justify-content-center">
                                                    <!--EXTERNOS-->
                                                    <div class="fw-bold text-center animate__animated animate__fadeInUp">
                                                        <div><span class="fs-8">EXTERNOS</span></div>
                                                        @if($muestraFisrt->nota_externos != "")
                                                            @if ($muestraFisrt->nota_externos == 'A')
                                                                <div style="font-size: 45px; color: #007000">{{ $muestraFisrt->nota_externos }}</div>
                                                                @elseif($muestraFisrt->nota_externos == 'B')
                                                                <div style="font-size: 45px; color: #f6d547">{{ $muestraFisrt->nota_externos }}</div>
                                                                @elseif($muestraFisrt->nota_externos == 'C')
                                                                <div style="font-size: 45px; color: #de5c1c">{{ $muestraFisrt->nota_externos }}</div>
                                                            @endif
                                                        @else
                                                        <div style="font-size: 45px; color: #007000">A</div>
                                                        @endif

                                                        @if ($muestraFisrt->nota_externos != 'A')
                                                            <div class="mt-3">
                                                                <div><span class="fs-8">{{ $muestraFisrt->causa_externos }}</span></div>
                                                                <div><span class="fs-9 text-muted">CAUSA EXTERNOS</span></div>
                                                            </div>
                                                            @else
                                                            <div class="mt-3">
                                                                <div><span class="fs-8">NOTA ALTA</span></div>
                                                            </div>
                                                        @endif
                                                    </div>

                                                    <!--INTERNOS-->
                                                    <div style="margin-left: 30px" class="fw-bold text-center animate__animated animate__fadeInUp">
                                                        <div><span class="fs-8">INTERNOS</span></div>
                                                        @if($muestraFisrt->nota_internos != "")
                                                            @if ($muestraFisrt->nota_internos == '1')
                                                                <div style="font-size: 45px; color: #007000">{{ $muestraFisrt->nota_internos }}</div>
                                                                @elseif($muestraFisrt->nota_internos == '2')
                                                                <div style="font-size: 45px; color: #f6d547">{{ $muestraFisrt->nota_internos }}</div>
                                                                @elseif($muestraFisrt->nota_internos == '3')
                                                                <div style="font-size: 45px; color: #de5c1c">{{ $muestraFisrt->nota_internos }}</div>
                                                            @endif
                                                        @else
                                                        <div style="font-size: 45px; color: #007000">1</div>
                                                        @endif

                                                        @if ($muestraFisrt->nota_internos != '1')
                                                            <div class="mt-3">
                                                                <div><span class="fs-8">{{ $muestraFisrt->causa_internos}}</span></div>
                                                                <div><span class="fs-9 text-muted">CAUSA INTERNOS</span></div>
                                                            </div>
                                                            @else
                                                            <div class="mt-3">
                                                                <div><span class="fs-8">NOTA ALTA</span></div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>

                                                 <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-6 mb-4 d-flex justify-content-center">
                                                     <section class="d-flex justify-content-center gap-10 mt-5">
                                                        <!-- RENDIMIENTO -->
                                                       <div>
                                                            <div class="circle-progress" style="--value:{{ $muestraFisrt->rendimiento_porcent }}; --color: #4da93a; color: #4da93a">
                                                                <div class="circle-content">
                                                                    <div class="circle-label">R</div>
                                                                    <div class="circle-value">{{ number_format($muestraFisrt->rendimiento_porcent) }}%</div>
                                                                </div>
                                                            </div>
                                                            <div class="fs-9 text-muted mt-2">Rendimiento</div>
                                                       </div>

                                                        <!-- RENDIMIENTO COMESTIBLE -->
                                                       <div>
                                                         <div class="circle-progress" style="--value:{{ $muestraFisrt->rendimiento_comestible_porcent }}; --color: #007000; color: #007000">
                                                            <div class="circle-content">
                                                                <div class="circle-label">R/C</div>
                                                                <div class="circle-value">{{ number_format($muestraFisrt->rendimiento_comestible_porcent) }}%</div>
                                                            </div>
                                                        </div>
                                                        <div class="fs-9 text-muted mt-2">Rend. Comestible</div>
                                                       </div>
                                                    </section>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="col-12 col-sm-12 col-md-4 col-lg-4 col-xl-4 d-flex align-items-center d-flex justify-content-end mb-5">
                                            <div class="d-grid gap-2 d-flex flex-column flex-sm-row flex-md-column flex-xl-row">

                                                <button  class="btn btn-outline  btn-light-success btn-outline-success btn-active-light-success btn-sm" data-bs-toggle="modal" data-bs-target="#agregarImagenes">
                                                    Agregar Imágenes <i class="fa-solid fa-camera-retro pl-1"></i>
                                                </button>

                                                <button  class="btn btn-outline  btn-light-primary btn-outline-primary btn-active-light-primary btn-sm" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end" data-kt-menu-overflow="true">
                                                    Calibres / Colores
                                                    <span class="svg-icon svg-icon-2 svg-icon-success pl-1">
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <rect opacity="0.5" x="11" y="18" width="13" height="2" rx="1" transform="rotate(-90 11 18)" fill="currentColor"/>
                                                        <path d="M11.4343 15.4343L7.25 11.25C6.83579 10.8358 6.16421 10.8358 5.75 11.25C5.33579 11.6642 5.33579 12.3358 5.75 12.75L11.2929 18.2929C11.6834 18.6834 12.3166 18.6834 12.7071 18.2929L18.25 12.75C18.6642 12.3358 18.6642 11.6642 18.25 11.25C17.8358 10.8358 17.1642 10.8358 16.75 11.25L12.5657 15.4343C12.2533 15.7467 11.7467 15.7467 11.4343 15.4343Z" fill="currentColor"/>
                                                        </svg>
                                                    </span>
                                                </button>

                                                <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg-light-primary fw-semibold w-200px" data-kt-menu="true">
                                                    <div class="menu-item px-3 py-4 text-center">
                                                        <li class="nav-item mx-lg-1">
                                                            {{-- @if($muestraFisrt->peso_muestra_calibres > 0)
                                                                <a style="cursor: pointer" class="nav-link py-lg-2 text-active-primary text-hover-primary" data-bs-toggle="modal" data-bs-target="#agregarCalibres" onclick="MuestraPreEmbarquesNueces();">
                                                                    <span class="fs-7">AGREGAR CALIBRES</span>
                                                                </a>
                                                                @else
                                                                <a style="cursor: pointer" class="nav-link py-lg-2 text-active-primary text-hover-primary" onclick="AvisoCalibres();">
                                                                    <span class="fs-7">AGREGAR CALIBRES</span>
                                                                </a>
                                                            @endif --}}

                                                            <a style="cursor: pointer" class="nav-link py-lg-2 text-active-primary text-hover-primary" data-bs-toggle="modal" data-bs-target="#agregarCalibres" onclick="MuestraPreEmbarquesNueces();">
                                                                <span class="fs-7">AGREGAR CALIBRES</span>
                                                            </a>
                                                        </li>
                                                    </div>
                                                    <div class="separator separator-dotted border-secondary my-1"></div>
                                                    <div class="menu-item px-3 py-4 text-center">
                                                        <li class="nav-item mx-lg-1">
                                                            <a style="cursor: pointer" class="nav-link py-lg-2 text-active-primary text-hover-primary" data-bs-toggle="modal" data-bs-target="#agregarColores" onclick="MuestraPreEmbarquesNueces();">
                                                                <span class="fs-7">AGREGAR COLORES</span>
                                                            </a>
                                                        </li>
                                                    </div>
                                                </div>



                                            </div>
                                        </div>

                                        <!--Muestra Calidad-->
                                        @include('Includes.Nueces.PreEmbarques.MuestraCalidad')

                                    </div>
                                </div>
                            </div>
                        </section>


                        <!--Modales Mediciones-->
                        @include('Includes.Nueces.PreEmbarques.ModalesMuestra')




                        <!--Mediciones-->
                        @include('Includes.Nueces.PreEmbarques.Mediciones')








                    {{-- </div>
                </div> --}}

            </div>
        </div>



    </div>
</div>

















@endsection




@section('js')
<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>

<!--Pre Embarques JS-->
 <script src="{{ asset('js/Nueces/PreEmbarquesNueces.js') }}?v=1.2.1"></script>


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





<!--Editor Texto-->
<script>
    ClassicEditor
    .create( document.querySelector( '#editor' ), {

    } )
    .catch( error => {
        console.log( error );
    } );

</script>




<!--Alerta Peso Muestra-->
<script type="text/javascript">
    document.getElementById("frutos_muestras").addEventListener("keyup", myFunction);
    document.getElementById("label_frutos_muestras").addEventListener("keyup", myFunction);

    function myFunction() {
        var frutosMuestra   = document.getElementById("frutos_muestras");
        var labelMuestra  = document.getElementById("label_frutos_muestras");

        if (frutosMuestra.value == '') {
            frutosMuestra.style.borderColor = "red";
            labelMuestra.style.color = "red";
                Swal.fire({
                html: "Recuerda que debes declarar los <b>frutos en tu muestra</b> para poder tener resultados en tus defectos",
                icon: "info",
                buttonsStyling: false,
                confirmButtonText: "Ok, Salir!",
                customClass: {
                confirmButton: "btn btn-danger"
                }
            });
        }
        else {
            frutosMuestra.style.borderColor = "#089000";
            labelMuestra.style.color = "BLACK";
        }
    }
</script>




<!--Confirmar frutos muestra-->
<script>
    function confirmForm(e) {

              //Conformar frutos muestra
            var confirmFrutos = document.getElementById("peso_muestra").value;

            if(confirmFrutos == '' || confirmFrutos == 0){


                var respuesta = confirm(
                'No tienes registrados un peso de tu muestra, esto es importante para obtener un % de rendimiento en tu inspección \n Desea Continuar?'
                );

                if(respuesta == true){
                    return true;
                } else{
                    return false;
                }

            }

        }
</script>





<!--Confirmar Calibres-->
<script>
    function confirmPorcentCalibres(e) {

            //Total Calibres
            var verificarTotalCalibres     = Number(document.getElementById("total_porcentaje_calibres").value);

            if(verificarTotalCalibres > 100.09 || verificarTotalCalibres < 100){

                var respuesta = confirm(
                'Detectamos que la suma de tus % en tus CALIBRES no corresponde a un 100%, favor revisa tu informacion \n Desea Continuar?'
                );

                if(respuesta == true){
                    return true;
                } else{
                    return false;
                }

            }

        }
</script>




<!--Confirmar Colores-->
<script>
    function confirmPorcentColores(e) {

            //Total Calibres
            var verificarTotalColores     = Number(document.getElementById("total_porcentaje_colores").value);

            if(verificarTotalColores > 100.09 || verificarTotalColores < 100){

                var respuesta = confirm(
                    'Detectamos que la suma de tus % en tus COLORES no corresponde a un 100%, favor revisa tu informacion \n Desea Continuar?'
                    );

                        if(respuesta == true){
                            return true;
                        } else{
                            return false;
                        }

                    }

        }
</script>





<!--Aviso Calibres-->
<script>
    function AvisoCalibres(){
        Swal.fire({
            html: "Lo sentimos para poder agregar calibres a la muestras debes tener resultados guardados en <br><br> <b>PESO MUESTRA CALIBRE</b>",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });
    }
</script>





<!--Descuentos Extras-->
<script>
        $(document).ready(function() {
        $('#extra_calidad').on('change', function() {

            var dctoExtraCalidad = $(this).val();

            if(dctoExtraCalidad > 0){
                $('#extra_calidad_nombre').prop('required', true);
            } else{
                $('#extra_calidad_nombre').prop('required', false);
            }

        });
    });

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





<!--Validacion-Calibres-->
@if (session('Validacion-Calibres') == 'ok')

<script>
    Swal.fire({
            text: "Lo sentimos el calibre que estas ingresando ya se encuentra registrado en esta muestra, intenta con otro",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });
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





<script>
    window.onload=MuestraPreEmbarquesNueces();
</script>

<script>
    window.onload=myFunction();
</script>






@endsection



