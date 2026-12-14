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

                    <!--Hidrocooler-->
                    <div class="col-12 col-md-6 col-lg-4 col-xl-3 mb-10">
                        <a href="{{ route('v2.Hidrocooler.index') }}">
                            <section class="card-hover hover-elevate-up text-center">
                                <div style="position: absolute">
                                    <div class="d-flex justify-content-end ml-4 mt-2">
                                        <span class="badge badge-success">Activo</span>
                                    </div>
                                </div>
                                <img src="{{ asset('img/logo/logo.png') }}" alt="" class="home-modulos mb-1">

                                <div style="padding: 10px; background-color: #1e1e2d; width: 95%; margin:auto" class="text-input text-white text-center">
                                    <div style="font-size: 15px" class="text-hover-primary">Hidrocooler</div>
                                </div>
                            </section>
                        </a>
                    </div>


                     <!--Pre Frío-->
                     <div class="col-12 col-md-6 col-lg-4 col-xl-3 mb-10 ">
                        <a href="{{ route('sadema.preFrios.index') }}">
                            <section class="card-hover hover-elevate-up text-center">
                                <div style="position: absolute">
                                    <div class="d-flex justify-content-end ml-4 mt-2">
                                        <span class="badge badge-success">Activo</span>
                                    </div>
                                </div>
                                <img src="{{ asset('img/logo/logo.png') }}" alt="" class="home-modulos mb-1">

                                <div style="padding: 10px; background-color: #1e1e2d; width: 95%; margin:auto" class="text-input text-white text-center">
                                    <div style="font-size: 15px" class="text-hover-primary">Pre Frío</div>
                                </div>
                            </section>
                        </a>
                    </div>


                    <!--Cámara Mantención-->
                    <div class="col-12 col-md-6 col-lg-4 col-xl-3 mb-10 ">
                        <a href="{{ route('sadema.camaraMantencion.index') }}">
                            <section class="card-hover hover-elevate-up text-center">
                                <div style="position: absolute">
                                    <div class="d-flex justify-content-end ml-4 mt-2">
                                        <span class="badge badge-success">Activo</span>
                                    </div>
                                </div>
                                <img src="{{ asset('img/logo/logo.png') }}" alt="" class="home-modulos mb-1">

                                <div style="padding: 10px; background-color: #1e1e2d; width: 95%; margin:auto" class="text-input text-white text-center">
                                    <div style="font-size: 15px" class="text-hover-primary">Cámara Mantención</div>
                                </div>
                            </section>
                        </a>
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


<script>
    AOS.init();
</script>






@endsection
