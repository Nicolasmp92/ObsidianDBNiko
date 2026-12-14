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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">RANGOS HUMEDAD SECADO DE NUECES</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('home') }}" class="text-muted text-hover-primary">Home</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Rangos</li>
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

                        <!--Sección primaria-->
                        <section>
                            <div class="row">

                                <!--Buscador tabla-->
                                <div class="col-12 col-md-4 col-lg-4 col-xl-4">
                                    <div class="d-flex align-items-center position-relative my-1">
                                        <span class="svg-icon svg-icon-1 position-absolute ms-6">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1" transform="rotate(45 17.0365 15.1223)" fill="currentColor" />
                                                <path d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z" fill="currentColor" />
                                            </svg>
                                        </span>
                                        <input type="text" id="myInput" class="form-control form-control-solid w-250px ps-14 border-secondary" placeholder="Buscar" />
                                    </div>
                                </div>

                                <!--Modal usuarios-->
                                <div class="col-12 col-md-8 col-lg-8 col-xl-8">
                                    <div class="card-toolbar">
                                        <div class="d-flex justify-content-end">
                                            <button type="button" class="btn outline-2 no-border" data-bs-toggle="modal" data-bs-target="#agregarData">
                                                Agregar Rango
                                            </button>

                                            <!--Modal-->
                                            <div class="modal fade" tabindex="-1" id="agregarData">
                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content no-border">
                                                        <div style="height: 60px" class="modal-header no-border azul-tabla">
                                                            <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR NUEVO RANGO</h3>
                                                            <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                                                <i class="fa-solid fa-xmark"></i>
                                                            </div>
                                                        </div>

                                                        <div class="modal-body">

                                                            <!--Logo-->
                                                            @include('Includes.ImagenLogo')

                                                            <form action="{{ route('secadoNueces.data.rangos.save') }}" class="mt-2 Registro-guardar" method="POST">
                                                                @csrf

                                                                <div class="row">
                                                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                                                        <div class="form-group text-input">
                                                                            <label>Tipo Secador <span class="text-danger">*</span></label>
                                                                            <select class="form-select form-select-solid border-secondary" name="tipo_secador" aria-label="Select example" required="">
                                                                                <option></option>
                                                                                <option value="SILO">SILO</option>
                                                                                <option value="CAJON">CAJON</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                                                        <div class="form-group text-input">
                                                                            <label>Tipo Medición <span class="text-danger">*</span></label>
                                                                            <select class="form-select form-select-solid border-secondary" name="tipo_medicion" aria-label="Select example" required="">
                                                                                <option></option>
                                                                                <option value="CASCARA-SEMILLA">CASCARA-SEMILLA</option>
                                                                                <option value="SEMILLA">SEMILLA</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                                                        <div class="form-group text-input">
                                                                            <label>Calificación <span class="text-danger">*</span></label>
                                                                            <input type="text" name="calificacion" class="form-control form-control-solid border-secondary text-uppercase" placeholder="Ejemplo: REGULAR"  required="">
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                                                        <div class="form-group text-input">
                                                                            <label class="d-flex">
                                                                                <div>Color Calificación <span class="text-danger">*</span></div>
                                                                                <div><span style="display: none" id="badgeColor" class="badge badge-circle ml-3"></span></div>
                                                                            </label>
                                                                            <select class="form-select form-select-solid border-secondary" name="color" id="color" aria-label="Select example" required="" onchange="CambiarColor();">
                                                                                <option></option>
                                                                                <option value="#b88b5c">CAFÉ</option>
                                                                                <option value="#255000">VERDE OSCURO</option>
                                                                                <option value="#4ea903">VERDE CLARO</option>
                                                                                <option value="#f8d547">AMARILLO</option>
                                                                                <option value="#ef763d">NARANJO</option>
                                                                                <option value="#c20000">ROJO</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                                                        <div class="form-group text-input">
                                                                            <label>Rango Mín <span class="text-danger">*</span></label>
                                                                            <input type="text" name="rango_min" id="rango_min" class="form-control form-control-solid border-secondary text-uppercase SC"  required="">
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                                                        <div class="form-group text-input">
                                                                            <label>Rango Máx <span class="text-danger">*</span></label>
                                                                            <input type="text" name="rango_max" id="rango_max" class="form-control form-control-solid border-secondary text-uppercase SC"  required="">
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                                                        <div class="form-group text-input">
                                                                            <label>Estado <span class="text-danger">*</span></label>
                                                                            <select class="form-select form-select-solid border-secondary" name="estado" aria-label="Select example" required="">
                                                                                <option></option>
                                                                                @foreach ($estados as $item)
                                                                                    <option value="{{ $item->estado }}">{{ $item->estado }}</option>
                                                                                @endforeach
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <br>


                                                                <div class="separator separator-dotted border-secondary my-5"></div>
                                                                <div class="row">
                                                                    <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                                                        <button type="submit" class="btn outline-2 mt-2" onclick="return RangosValidate(event);">
                                                                            Guardar <i class="fa-solid fa-floppy-disk ml-1"></i>
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </form>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                       </section>
                      <br>
                      <br>


                         <!--Tabla-->
                         <div class="table-responsive">
                            <table  id="Generic" class="table table-row-bordered text-center table-hover nowrap compact  gy-1">
                                <thead  class="text-white azul-tabla">
                                    <tr>
                                        <th class="text-center border">ID</th>
                                        <th class="text-center border">Tipo Secador</th>
                                        <th class="text-center border">Tipo Medicion</th>
                                        <th class="text-center border">Rango Mín</th>
                                        <th class="text-center border">Rango Máx</th>
                                        <th class="text-center border">Calificación</th>
                                        <th class="text-center border">Estado</th>
                                        <th style="width: 10%" class="text-center border">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach ($muestras as $item)
                                    <tr>
                                        <td>{{ $item->id }}</td>
                                        <td>{{ $item->tipo_secador }}</td>
                                        <td>{{ $item->tipo_medicion }}</td>
                                        <td>{{ $item->rango_min }}</td>
                                        <td>{{ $item->rango_max }}</td>
                                        <td>
                                            <span style="background: {{ $item->color }}" class="badge text-white py-2"><b>{{ $item->calificacion }}</b></span>
                                        </td>

                                        <td>
                                            @if ($item->estado == 'Activo')
                                                <span style="padding:6px" class="badge badge-success">{{ $item->estado }}</span>
                                                @else
                                                <span style="padding:6px" class="badge badge-warning">{{ $item->estado }}</span>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="d-flex justify-content-center">
                                                <!--Editar-->
                                                <a href="{{ route('secadoNueces.data.rangos.edit', $item->id) }}" class="btn btn-icon btn-light-linkedin me-5 btn-sm">
                                                    <i class="fa-solid fa-pencil"></i>
                                                </a>

                                                <!--Eliminar-->
                                                @if (Auth()->user()->rol == 'Super Admin')
                                                    <form  method="POST" class="Registro-delete" action="{{ route('secadoNueces.data.rangos.delete', $item->id) }}">
                                                        @csrf
                                                        @method('delete')
                                                        <button class="btn btn-icon btn-light-youtube me-5 btn-sm">
                                                            <i class="fa-solid fa-trash-can"></i>
                                                        </button>
                                                    </form>
                                                    @else
                                                    <button class="btn btn-icon btn-light-youtube me-5 btn-sm" onclick="Autorizacion();">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                @endif

                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                          </div>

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


<!--Badge Color-->
<script>
    function CambiarColor(){

        let inputColor = document.getElementById("color").value;

        console.log(inputColor);

        if(inputColor != ""){

            document.getElementById("badgeColor").style.display     = 'block';
            document.getElementById("badgeColor").style.background  = inputColor;

        }  else {
            document.getElementById("badgeColor").style.display     = 'none';
        }

    }
</script>




<!--Validar Rangos-->
<script>
    function RangosValidate(e){

        let RangoMin = Number(document.getElementById("rango_min").value);
        let RangoMax = Number(document.getElementById("rango_max").value);

        if(RangoMax < RangoMin){
            e.preventDefault();

            Swal.fire({
                text: "Lo sentimos el rango máximo que indicas es menor al rango mínimo, favor revisa tus datos",
                icon: "error",
                buttonsStyling: false,
                confirmButtonText: "Ok, Salir!",
                customClass: {
                confirmButton: "btn  btn-danger"
                }
            });



        } else if(RangoMin > RangoMax){
            e.preventDefault();

            Swal.fire({
                text: "Lo sentimos el rango mínimo que indicas es mayor al rango máximo, favor revisa tus datos",
                icon: "error",
                buttonsStyling: false,
                confirmButtonText: "Ok, Salir!",
                customClass: {
                confirmButton: "btn  btn-danger"
                }
            });


        }  else if(RangoMin == 0 || RangoMax == 0){
            e.preventDefault();

            Swal.fire({
                text: "Lo sentimos, tus rangos deben ser mayor a 0 ejemplo:0.1",
                icon: "error",
                buttonsStyling: false,
                confirmButtonText: "Ok, Salir!",
                customClass: {
                confirmButton: "btn  btn-danger"
                }
            });


        } else{

            return true;

        }



    }
</script>




<!--Validaciones-->
@if (session('validateCalificacion') == 'ok')

<script>
    Swal.fire({
            text: "Lo sentimos ya posees esta calificacion para este tipo de secador, favor revisa tu información",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });
</script>
@endif


@if (session('sumaValidateRangos') == 'ok')

<script>
    Swal.fire({
            html: "Lo sentimos <b>los rangos de pesos indicados ya se encuentran registrados</b> favor revisa los rangos de tus otras calificacionesen este tipo de secador",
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
    function Autorizacion(){

        Swal.fire({
            html: "Lo sentimos no estas autorizado para esta operación",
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
    window.onload=RangosValidate();
</script>

@endsection
