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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">INFORMACION CONTROL PESOS | {{ $controlPesos->especie }} | {{ $controlPesos->exportadora }} | {{ $controlPesos->planta }} | {{ $controlPesos->fecha->format('d-m-Y') }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('controlPesos.index') }}" class="text-muted text-hover-primary">Sellados</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Información</li>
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



                <!--Informacion-->
                <div class="card no-border shadow mt-3">
                    <div class="card-body">

                        <form action="{{ route('controlPesos.infoUpdate', $controlPesos->id) }}" class="Registro-update" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-12 col-md-1 col-lg-2 col-xl-2"></div>

                                <div class="col-12 col-md-10 col-lg-8 col-xl-8">
                                    <div class="row">
                                        <div class="col-6 col-md-6 col-lg-6 col-xl-6 mb-3">
                                            <div class="form-group">
                                                <label>Fecha <span class="text-danger">*</span></label>
                                                <input type="text" name="fecha" value="{{ $controlPesos->fecha->format('d-m-Y') }}" class="form-control form-control-solid border-secondary datepicker"  required="">
                                            </div>
                                        </div>

                                        <div class="col-6 col-md-6 col-lg-6 col-xl-6 mb-3">
                                            <div class="form-group">
                                                <label>Turno <span class="text-danger">*</span></label>
                                                <select class="form-select form-select-solid border-secondary" name="turno" id="turno" aria-label="Select example" required="">
                                                    <option value="DIA" @if ($controlPesos->turno == "DIA") { Selected } @endif>DIA</option>
                                                    <option value="NOCHE" @if ($controlPesos->turno == "NOCHE") { Selected } @endif>NOCHE</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-6 col-md-6 col-lg-6 col-xl-6 mb-3">
                                            <div class="form-group">
                                                <label>Especie <span class="text-danger">*</span></label>
                                                <select class="form-select form-select-solid border-secondary" name="especie_id" id="especie_id" aria-label="Select example" required="">
                                                    <option value="{{ $controlPesos->especie_id }}">{{ $controlPesos->especie }}</option>
                                                    @foreach ($especies as $item)
                                                        @if ($item->id != $controlPesos->especie_id)
                                                            <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                            <div class="form-group">
                                                <label>Exportadora <span class="text-danger">*</span></label>
                                                <select class="form-select form-select-solid border-secondary" name="exportadora_id" id="exportadora_id" aria-label="Select example" required="">
                                                    <option value="{{ $controlPesos->exportadora_id }}">{{ $controlPesos->exportadora }}</option>
                                                    @foreach ($exportadoras as $item)
                                                        @if($item->id  != $controlPesos->exportadora_id)
                                                            <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                            <div class="form-group">
                                                <label><div>Planta <span class="text-danger">*</span></div></label>
                                                <select class="form-select form-select-solid border-secondary" name="planta" id="planta" aria-label="Select example" required="">
                                                    <option value="{{ $controlPesos->planta }}">{{ $controlPesos->planta }}</option>
                                                    @foreach ($plantas as $item)
                                                        @if ($item->nombre != $controlPesos->planta)
                                                            <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-md-1 col-lg-2 col-xl-2"></div>
                            </div>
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
                </div>


                <!--Embalajes-->
                <section class="mt-3">
                    <div class="card no-border shadow">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-md-7 col-lg-7 col-xl-7">
                                    <div class="d-flex">
                                        <span class="svg-icon svg-icon-4 svg-icon-success">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                        <h3 class="fs-7 ml-3">EMBALAJES</h3>
                                    </div>
                                    <div class="separator separator-dotted border-secondary my-1"></div>
                                </div>
                            </div>
                            <br>

                            <div class="table-responsive scroll-table">
                                <table class="table table-hover table-row-bordered gy-3 no-wrap">
                                    <thead style="border-bottom: 2px solid #1e1e2d">
                                        <tr class="fw-bold fs-6 text-gray-800">
                                            <th class="text-center">Embalaje</th>
                                            <th class="text-center">Peso STD Grs</th>
                                            <th class="text-center">Tara Grs</th>
                                            <th class="text-center">N°</th>
                                            <th class="text-center"></th>
                                            <th class="text-center"></th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-center">
                                       @foreach ($embalajes as $item)
                                        <tr>
                                            <td>{{ $item->embalaje }}</td>
                                            <td>{{ number_format($item->peso_std) }}</td>
                                            <td>{{ $item->tara_gramos }}</td>
                                            <td>{{ $item->numero }}</td>

                                            @if(auth()->user()->rol == 'Super Admin')
                                                <!--Editar-->
                                                <td>
                                                    <span style="cursor: pointer" class="svg-icon svg-icon-2 svg-icon-primary" data-bs-toggle="modal" data-bs-target="#actualizarEmbalajes{{ $item->id }}">
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="currentColor"/>
                                                        <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="currentColor"/>
                                                        </svg>
                                                    </span>
                                                    <!--Modal-->
                                                    <section>
                                                        <div class="modal fade" tabindex="-1" id="actualizarEmbalajes{{ $item->id }}">
                                                            <div class="modal-dialog modal-lg">
                                                                <div class="modal-content no-border">
                                                                    <div style="height: 60px" class="modal-header no-border azul-tabla">
                                                                        <h3 style="font-size: 12px" class="modal-title text-white">ACTUALIZAR EMBALAJE</h3>
                                                                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                                                            <i class="fa-solid fa-xmark"></i>
                                                                        </div>
                                                                    </div>

                                                                    <div class="modal-body">

                                                                        <form action="{{ route('controlPesos.embalaje.update', $item->id) }}" class="mt-2 Registro-update" method="POST">
                                                                            @csrf
                                                                            @method('PUT')

                                                                            <div class="row">
                                                                                <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                                                    <div class="form-group">
                                                                                        <label>Embalaje <span class="text-danger">*</span></label>
                                                                                        <select class="form-select form-select-solid border-secondary" name="embalaje_id" aria-label="Select example" required="">
                                                                                            <option value="{{ $item->embalaje_id }}">{{ $item->embalaje }}</option>
                                                                                            @foreach ($embalajesData as $emb)
                                                                                                @if ($emb->id != $item->embalaje_id)
                                                                                                    <option value="{{ $emb->id }}">{{ $emb->embalaje }}</option>
                                                                                                @endif
                                                                                            @endforeach
                                                                                        </select>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                                                    <div class="form-group">
                                                                                        <label>Tara (Grs) <span class="text-danger">*</span></label>
                                                                                        <input type="text" name="tara_gramos" value="{{ $item->tara_gramos }}" id="tara_gramos" class="form-control form-control-solid SPC" placeholder="Indique peso en gramos"  required="" onkeyup="confirmPesoTara();">
                                                                                    </div>
                                                                                </div>
                                                                            </div>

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
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </section>
                                                </td>

                                                <!--Eliminar-->
                                                <td>
                                                    @if ($item->numero != 1)
                                                        <a href="{{ route('controlPesos.embalaje.delete', $item->id) }}" onclick="return confirm('Estas seguro de eliminar este registro? podrías estar eliminando datos importantes')">
                                                            <i class="fa-solid fa-trash-can text-danger"></i>
                                                        </a>
                                                        @else
                                                        <a style="cursor: pointer" onclick="Autorizacion();">
                                                            <i style="cursor: pointer" class="fa-solid fa-trash-can text-danger"></i>
                                                        </a>
                                                    @endif

                                                </td>
                                                @else
                                                <!--Editar-->
                                                <td>
                                                    <span style="cursor: pointer" class="svg-icon svg-icon-2 svg-icon-primary" onclick="Autorizacion();">
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="currentColor"/>
                                                        <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="currentColor"/>
                                                        </svg>
                                                    </span>
                                                </td>
                                                <!--Eliminar-->
                                                <td>
                                                    <i style="cursor: pointer" class="fa-solid fa-trash-can text-danger" onclick="Autorizacion();"></i>
                                                </td>
                                            @endif
                                        </tr>
                                       @endforeach
                                </table>
                            </div>
                        </div>
                    </div>
                </section>

            </div>
        </div>
    </div>
</div>


@endsection


@section('js')


<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>
<!--Select Dinamic Procesos-->
<script src="{{ asset('js/SelectDinamic/Procesos.js') }}"></script>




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


<script>
    $( "#buttonToggle" ).on( "click", function() {
       $( "#sectionNormas" ).toggle(300);
    } );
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




<!--PLU-->
<script>
    $(document).ready(function() {

        $('#posee_plu').on('change', function() {

            var poseePLU = $(this).val();

            if(poseePLU == 'NO'){
                $('#numero_plu').hide(400);
                $('#numero_plu_2').prop('required', false);
                $('#upc').hide(400);
            } else{
                $('#numero_plu_2').prop('required', true);
                $('#numero_plu').show(400);
                $('#upc').show(400);
            }

        });
    });
</script>



<!--PLU-->
<script>
    $(document).ready(function() {

        $('#posee_plu_2').on('change', function() {

            var poseePLU_2 = $(this).val();

            if(poseePLU_2 == 'NO'){
                $('#numero_plu_3').prop('required', false);
            } else{
                $('#numero_plu_3').prop('required', true);
            }

        });
    });
</script>




<!--Autorizacion-->
<script>
    function Autorizacion(){
        Swal.fire({
            html: "Lo sentimos no estas autorizado para realizar esta operación, consulta con tu administrador del sistema",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });
    }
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

<!--Validacion-->
@if (session('Validacion') == 'ok')

<script>
    Swal.fire({
            text: "Lo sentimos los datos ingresados ya se encuentran registrados, revisa tu información",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });
</script>
@endif






<!--Eliminado-->
@if (session('Delete-Toast') == 'ok')

<script>
    toastr.error('Registro eliminado exitosamente!', 'Eliminado!', { "closeButton": true });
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
