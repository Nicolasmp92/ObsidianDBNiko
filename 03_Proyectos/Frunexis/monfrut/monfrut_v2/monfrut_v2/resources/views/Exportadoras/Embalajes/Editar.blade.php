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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">EDITAR EMBALAJE | {{ $exportadoras->nombre }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('exportadoras.embalajesIndex', $exportadoras->id) }}" class="text-muted text-hover-primary">Embalajes</a>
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

                        <!--Logo-->
                        @include('Includes.ImagenLogo')

                        <div class="row">
                            <div class="col-12 col-md-1 col-lg-2 col-xl-2"></div>
                            <div class="col-12 col-md-10 col-lg-8 col-xl-8">

                                <form action="{{ route('exportadoras.embalajesUpdate', $embalajes->id) }}" class="mt-2 Registro-update" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="row">
                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                            <div class="form-group">
                                                <label>Embalaje <span class="text-danger">*</span></label>
                                                <input type="text" name="embalaje" value="{{ $embalajes->embalaje }}" class="form-control form-control-solid border border-secondary text-uppercase" required="">
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                            <div class="form-group">
                                                <label>Envase</label>
                                                <input type="text" name="envase" value="{{ $embalajes->envase }}" class="form-control form-control-solid border border-secondary text-uppercase">
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                            <div class="form-group">
                                                <label>Etiqueta <span class="text-danger">*</span></label>
                                                <input type="text" name="etiqueta" value="{{ $embalajes->etiqueta }}" class="form-control form-control-solid border border-secondary text-uppercase" required="">
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                            <div class="form-group">
                                                <label>Tipo <span class="text-danger">*</span></label>
                                                <select class="form-select form-select-solid border-secondary" name="tipo" aria-label="Select example" required="">
                                                    <option value="EXPORTACION" @if ($embalajes->tipo == "EXPORTACION") { Selected } @endif>EXPORTACION</option>
                                                    <option value="MERCADO INTERNO" @if ($embalajes->tipo == "MERCADO INTERNO") { Selected } @endif>MERCADO INTERNO</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                            <div class="form-group">
                                                <label>Categoría <span class="text-danger">*</span></label>
                                                <select class="form-select form-select-solid border-secondary" name="categoria" aria-label="Select example" required="">
                                                    <option></option>
                                                    <option value="CAT-1" @if ($embalajes->categoria == "CAT-1") { Selected } @endif>CAT-1</option>
                                                    <option value="CAT-2" @if ($embalajes->categoria == "CAT-2") { Selected } @endif>CAT-2</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                            <div class="form-group">
                                                <label>Peso STD (Grs)</label>
                                                <input type="text" name="peso_std" value="{{ $embalajes->peso_std }}" id="peso_std" inputmode="numeric" class="form-control form-control-solid text-uppercase SPC" onkeyup="confirmPesoSTD();">
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                            <div class="form-group">
                                                <label>Especie <span class="text-danger">*</span></label>
                                                <select class="form-select form-select-solid border-secondary" name="especie_id" aria-label="Select example" required="">
                                                    <option value="{{ $embalajes->especie_id }}">{{ $embalajes->Especie->nombre }}</option>
                                                    @foreach ($especies as $item)
                                                        @if ($item->id != $embalajes->especie_id)
                                                            <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                            <div class="form-group">
                                                <label>Estado <span class="text-danger">*</span></label>
                                                <select class="form-select form-select-solid border-secondary" name="estado" aria-label="Select example" required="">
                                                    <option value="{{ $embalajes->estado }}">{{ $embalajes->estado }}</option>
                                                    @foreach ($estados as $item)
                                                        @if ($item->estado != $embalajes->estado)
                                                            <option value="{{ $item->estado }}">{{ $item->estado }}</option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-5" id="avisoPesoSTD"></div>


                                    <br>
                                    <div class="separator separator-dotted border-secondary my-5"></div>
                                    <div class="row">
                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                            <button type="submit" class="btn outline-2 mt-2" onclick="confirmForm(event);">
                                                Actualizar <i class="fa-solid fa-floppy-disk ml-1"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>

                            </div>
                            <div class="col-12 col-md-1 col-lg-2 col-xl-2"></div>
                        </div>



                    </div>
                </div>
            </div>
        </div>



    </div>
</div>








@endsection

@section('js')

<!--Editar-->
<script>
    $('.Registro-update').submit(function(g){
         g.preventDefault();

       this.submit();

       });
</script>



<script>
    function confirmPesoSTD(e) {

        let PesoSTD = parseInt(document.getElementById("peso_std").value);
        let contador = 0;
        while(PesoSTD >= 1){
            contador = contador+1;
            PesoSTD = PesoSTD/10;
        }


        if(contador < 4 || contador < 0){
            document.getElementById("avisoPesoSTD").innerHTML="<h5 class='fs-8 text-danger'>Atención! tu peso <b>STANDAR</b> no es correcto, favor revisa tu información</h5>";
            document.getElementById("peso_std").style.borderColor = "red";
        } else if(contador >= 4) {
            document.getElementById("avisoPesoSTD").innerHTML="";
            document.getElementById("peso_std").style.borderColor = "green";
        } else if(contador == 0) {
            document.getElementById("avisoPesoSTD").innerHTML="";
            document.getElementById("peso_std").style.borderColor = "green";
        }

    }
</script>



<script>
    function confirmForm(e) {

        let PesoSTD = parseInt(document.getElementById("peso_std").value);
        let contador = 0;
        while(PesoSTD >= 1){
            contador = contador+1;
            PesoSTD = PesoSTD/10;
        }


        // Verificamos
        if (contador < 4 || contador < 0) {
            // Si no coinciden mostramos un mensaje
            Swal.fire({
                icon: 'error',
                html: 'Atención! tu peso <b>STANDAR</b> no es correcto, favor revisa tu información',
            })

            e.preventDefault();
        } else {

            return true;
        }

    }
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



@endsection
