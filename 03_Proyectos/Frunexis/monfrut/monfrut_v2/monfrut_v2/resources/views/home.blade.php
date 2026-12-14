@extends('plantillas.Plataforma')
@section('content')
@include('Spinner.Spinner')


<style>
    .home-modulos {
        width: 95%;
        margin:auto;
        height:240px;
        transition: .4s ease-in-out;
    }



    .card-hover:hover {
        filter: brightness(70%);
    }


</style>




<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div style="background-color:#1e1e2d" id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">

            <!--begin::Toolbar container-->
            <div id="kt_app_toolbar_container" class="app-container  d-flex flex-stack ">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3 animate__animated animate__fadeInLeft">
                    <h2 class="page-heading d-flex text-white fw-bold fs-4 flex-column justify-content-center my-0">Bienvenido/a {{ auth()->user()->name }}</h2>
                </div>


            </div>
            <!--end::Toolbar container-->
        </div>
        <!--end::Toolbar-->
        <!--begin::Content-->

        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container animate__animated animate__fadeInDown">
                <br>

            <div class="row">

                <!--RECEPCIONES CEREZAS-->
                <div class="col-12 col-md-6 col-lg-6 col-xl-3 mb-10 ">
                    <a style="cursor: pointer" data-bs-toggle="modal" data-bs-target="#recepcionesCerezas">
                        <section class="card-hover hover-elevate-up text-center">
                            <div style="position: absolute">
                                <div class="d-flex justify-content-end ml-4 mt-2">
                                    <span class="badge badge-success">Activo</span>
                                </div>
                            </div>
                            <img src="{{ asset('img/especies/recepcion-Cerezas.jpg') }}" alt="" class="home-modulos mb-1">

                            <div style="padding: 10px; background-color: #1e1e2d; width: 95%; margin:auto" class="text-input text-white text-center">
                                <div style="font-size: 15px" class="text-hover-primary fs-7">RECEPCIONES DE CEREZAS</div>
                            </div>
                        </section>
                    </a>
                </div>


                <!--PROCESOS CEREZAS-->
                <div class="col-12 col-md-6 col-lg-6 col-xl-3 mb-10 ">
                    <a href="{{ route('cerezas.procesos.index') }}">
                        <section class="card-hover hover-elevate-up text-center">
                            <div style="position: absolute">
                                <div class="d-flex justify-content-end ml-4 mt-2">
                                    <span class="badge badge-success">Activo</span>
                                </div>
                            </div>
                            <img src="{{ asset('img/especies/cerezas_procesos.jpg') }}" alt="" class="home-modulos mb-1">

                            <div style="padding: 10px; background-color: #1e1e2d; width: 95%; margin:auto" class="text-input text-white text-center">
                                <div style="font-size: 15px" class="text-hover-primary fs-7">PROCESOS DE CEREZAS</div>
                            </div>
                        </section>
                    </a>
                </div>

                <!--RECEPCIONES CAROZOS-->
                <div class="col-12 col-md-6 col-lg-6 col-xl-3 mb-10 ">
                    <a style="cursor: pointer" data-bs-toggle="modal" data-bs-target="#recepcionesCarozos">
                        <section class="card-hover hover-elevate-up text-center">
                            <div style="position: absolute">
                                <div class="d-flex justify-content-end ml-4 mt-2">
                                    <span class="badge badge-success">Activo</span>
                                </div>
                            </div>
                            <img src="{{ asset('img/especies/Duraznos.jpeg') }}" alt="" class="home-modulos mb-1">

                            <div style="padding: 10px; background-color: #1e1e2d; width: 95%; margin:auto" class="text-input text-white text-center">
                                <div style="font-size: 15px" class="text-hover-primary fs-7">RECEPCIONES DE CAROZOS</div>
                            </div>
                        </section>
                    </a>
                </div>


                <!--PROCESOS CAROZOS-->
                <div class="col-12 col-md-6 col-lg-6 col-xl-3 mb-10 ">
                    <a href="{{ route('carozos.procesos.index') }}">
                        <section class="card-hover hover-elevate-up text-center">
                            <div style="position: absolute">
                                <div class="d-flex justify-content-end ml-4 mt-2">
                                    <span class="badge badge-success">Activo</span>
                                </div>
                            </div>
                            <img src="{{ asset('img/especies/procesos-Carozos_2.jpg') }}" alt="" class="home-modulos mb-1">

                            <div style="padding: 10px; background-color: #1e1e2d; width: 95%; margin:auto" class="text-input text-white text-center">
                                <div style="font-size: 15px" class="text-hover-primary fs-7">PROCESOS DE CAROZOS</div>
                            </div>
                        </section>
                    </a>
                </div>

                <!--RECEPCIONES D'AGEN-->
                <div class="col-12 col-md-6 col-lg-6 col-xl-3 mb-10 ">
                    <a style="cursor: pointer" data-bs-toggle="modal" data-bs-target="#recepcionesDagen">
                        <section class="card-hover hover-elevate-up text-center">
                            <div style="position: absolute">
                                <div class="d-flex justify-content-end ml-4 mt-2">
                                    <span class="badge badge-success">Activo</span>
                                </div>
                            </div>
                            <img src="{{ asset('img/especies/Dagen Recepcion.jpg') }}" alt="" class="home-modulos mb-1">

                            <div style="padding: 10px; background-color: #1e1e2d; width: 95%; margin:auto" class="text-input text-white text-center">
                                <div style="font-size: 15px" class="text-hover-primary fs-7">RECEPCIONES DE D'AGEN</div>
                            </div>
                        </section>
                    </a>
                </div>

                 <!--PROCESOS D'AGEN-->
                 <div class="col-12 col-md-6 col-lg-6 col-xl-3 mb-10 ">
                    <a href="{{ route('dagen.procesos.index') }}">
                        <section class="card-hover hover-elevate-up text-center">
                            <div style="position: absolute">
                                <div class="d-flex justify-content-end ml-4 mt-2">
                                    <span class="badge badge-success">Activo</span>
                                </div>
                            </div>
                            <img src="{{ asset('img/especies/Dagen Packing.jpeg') }}" alt="" class="home-modulos mb-1">

                            <div style="padding: 10px; background-color: #1e1e2d; width: 95%; margin:auto" class="text-input text-white text-center">
                                <div style="font-size: 15px" class="text-hover-primary fs-7">PROCESOS DE D'AGEN</div>
                            </div>
                        </section>
                    </a>
                </div>


                <!--RECEPCIONES MANZANAS-->
                <div class="col-12 col-md-6 col-lg-6 col-xl-3 mb-10 ">
                    <a style="cursor: pointer" data-bs-toggle="modal" data-bs-target="#recepcionesManzanas">
                        <section class="card-hover hover-elevate-up text-center">
                            <div style="position: absolute">
                                <div class="d-flex justify-content-end ml-4 mt-2">
                                    <span class="badge badge-success">Activo</span>
                                </div>
                            </div>
                            <img src="{{ asset('img/especies/manzanas.jpg') }}" alt="" class="home-modulos mb-1">

                            <div style="padding: 10px; background-color: #1e1e2d; width: 95%; margin:auto" class="text-input text-white text-center">
                                <div style="font-size: 15px" class="text-hover-primary fs-7">RECEPCIONES DE MANZANAS</div>
                            </div>
                        </section>
                    </a>
                </div>

                <!--PROCESOS MANZANAS-->
                <div class="col-12 col-md-6 col-lg-6 col-xl-3 mb-10 ">
                    <a href="{{ route('manzanas.procesos.index') }}">
                        <section class="card-hover hover-elevate-up text-center">
                            <div style="position: absolute">
                                <div class="d-flex justify-content-end ml-4 mt-2">
                                    <span class="badge badge-success">Activo</span>
                                </div>
                            </div>
                            <img src="{{ asset('img/especies/Manzanas-proceso.jpg') }}" alt="" class="home-modulos mb-1">

                            <div style="padding: 10px; background-color: #1e1e2d; width: 95%; margin:auto" class="text-input text-white text-center">
                                <div style="font-size: 15px" class="text-hover-primary fs-7">PROCESOS DE MANZANAS</div>
                            </div>
                        </section>
                    </a>
                </div>


                <!--RECEPCIONES PERAS-->
                <div class="col-12 col-md-6 col-lg-6 col-xl-3 mb-10 ">
                    <a style="cursor: pointer" data-bs-toggle="modal" data-bs-target="#recepcionesPeras">
                        <section class="card-hover hover-elevate-up text-center">
                            <div style="position: absolute">
                                <div class="d-flex justify-content-end ml-4 mt-2">
                                    <span class="badge badge-success">Activo</span>
                                </div>
                            </div>
                            <img src="{{ asset('img/especies/recepcion-Peras.jpg') }}" alt="" class="home-modulos mb-1">

                            <div style="padding: 10px; background-color: #1e1e2d; width: 95%; margin:auto" class="text-input text-white text-center">
                                <div style="font-size: 15px" class="text-hover-primary fs-7">RECEPCIONES DE PERAS</div>
                            </div>
                        </section>
                    </a>
                </div>


                 <!--PROCESOS PERAS-->
                 <div class="col-12 col-md-6 col-lg-6 col-xl-3 mb-10 ">
                    <a href="{{ route('peras.procesos.index') }}">
                        <section class="card-hover hover-elevate-up text-center">
                            <div style="position: absolute">
                                <div class="d-flex justify-content-end ml-4 mt-2">
                                    <span class="badge badge-success">Activo</span>
                                </div>
                            </div>
                            <img src="{{ asset('img/especies/procesos-Peras.jpg') }}" alt="" class="home-modulos mb-1">

                            <div style="padding: 10px; background-color: #1e1e2d; width: 95%; margin:auto" class="text-input text-white text-center">
                                <div style="font-size: 15px" class="text-hover-primary fs-7">PROCESOS DE PERAS</div>
                            </div>
                        </section>
                    </a>
                </div>


                <!--RECEPCIONES NUECES-->
                <div class="col-12 col-md-6 col-lg-6 col-xl-3 mb-10 ">
                    <a style="cursor: pointer" data-bs-toggle="modal" data-bs-target="#recepcionesNueces">
                        <section class="card-hover hover-elevate-up text-center">
                            <div style="position: absolute">
                                <div class="d-flex justify-content-end ml-4 mt-2">
                                    <span class="badge badge-success">Activo</span>
                                </div>
                            </div>
                            <img src="{{ asset('img/especies/recepciones-nueces.jpg') }}" alt="" class="home-modulos mb-1">

                            <div style="padding: 10px; background-color: #1e1e2d; width: 95%; margin:auto" class="text-input text-white text-center">
                                <div style="font-size: 15px" class="text-hover-primary fs-7">RECEPCIONES DE NUECES</div>
                            </div>
                        </section>
                    </a>
                </div>


                 <!--PROCESOS NUECES-->
                 <div class="col-12 col-md-6 col-lg-6 col-xl-3 mb-10 ">
                    <a href="{{ route('nueces.ensacado.index') }}">
                        <section class="card-hover hover-elevate-up text-center">
                            <div style="position: absolute">
                                <div class="d-flex justify-content-end ml-4 mt-2">
                                    <span class="badge badge-success">Activo</span>
                                </div>
                            </div>
                            <img src="{{ asset('img/especies/procesos-nueces.jpg') }}" alt="" class="home-modulos mb-1">

                            <div style="padding: 10px; background-color: #1e1e2d; width: 95%; margin:auto" class="text-input text-white text-center">
                                <div style="font-size: 15px" class="text-hover-primary fs-7">PROCESO ENSACADO DE NUECES</div>
                            </div>
                        </section>
                    </a>
                </div>


            </div>



            </div>
        </div>


          <!--Modales Secciones-->
          @include('Includes.ModalesHome.Index')



    </div>
</div>





@endsection

@section('js')
<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>


<script>
    AOS.init();
</script>


@endsection
