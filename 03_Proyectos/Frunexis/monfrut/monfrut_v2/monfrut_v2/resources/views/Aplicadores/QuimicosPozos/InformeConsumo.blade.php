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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-5 flex-column justify-content-center my-0">INFORME DE CONSUMO PARA QUIMICOS EN POZO</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('home') }}" class="text-muted text-hover-primary">Home</a>
                        </li>

                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Informe</li>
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




                        <div class="row">
                            <div class="col-12">
                                <section>
                                    <form action="{{ route('aplicadores.quimicosPozo.informeConsumo.PDF') }}" class="mt-5" method="POST" target="_blank">
                                        @csrf


                                        <div class="row">
                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                <div class="form-group text-input">
                                                    <label>Desde</label>
                                                    <input type="date" name="start_date" id="start_date" class="form-control form-control-sm form-control-solid border-secondary">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                <div class="form-group text-input">
                                                    <label>Hasta</label>
                                                    <input type="date" name="end_date" id="end_date" class="form-control form-control-sm form-control-solid border-secondary">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                <div class="form-group text-input">
                                                    <label>Pozo </label>
                                                    <select class="form-select form-select-sm form-select-solid border-secondary" name="pozo_id">
                                                        <option></option>
                                                        @foreach ($pozos as $item)
                                                            <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                <div class="form-group text-input">
                                                    <label>Máquina</label>
                                                    <input type="text" name="nombre_maquina" class="form-control form-control-sm form-control-solid border-secondary text-uppercase">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                <div class="form-group text-input">
                                                    <label>Código</label>
                                                    <input type="text" name="codigo" class="form-control form-control-sm form-control-solid border-secondary text-uppercase" placeholder="Indique un Código">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                <div class="form-group text-input">
                                                    <label>Exportadora </label>
                                                    <select class="form-select form-select-sm form-select-solid border-secondary" name="exportadora_id">
                                                        <option></option>
                                                        @foreach ($exportadoras as $item)
                                                            <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                <div class="form-group text-input">
                                                    <label>Productor </label>
                                                    <select class="form-select form-select-sm form-select-solid border-secondary" name="productor_id" data-control="select2" data-placeholder="Seleccione Productor" data-allow-clear="true">
                                                        <option></option>
                                                        @foreach ($productores as $item)
                                                            <option value="{{ $item->id }}">{{ $item->razon_social }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                <div class="form-group text-input">
                                                    <label>CSG</label>
                                                    <input type="text" name="csg" class="form-control form-control-sm form-control-solid border-secondary">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                <div class="form-group text-input">
                                                    <label>Especie </label>
                                                    <select class="form-select form-select-sm form-select-solid border-secondary" name="especie_id" id="especie_id">
                                                        <option></option>
                                                        @foreach ($especies as $item)
                                                            <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                <div class="form-group text-input">
                                                    <label>Variedad </label>
                                                    <select class="form-select form-select-sm form-select-solid border-secondary" name="variedad_id" id="variedad_id">

                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                <div class="form-group text-input">
                                                    <label>Producto </label>
                                                    <select class="form-select form-select-sm form-select-solid border-secondary" name="producto_id">
                                                        <option></option>
                                                        @foreach ($productos as $item)
                                                            <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="separator separator-dotted border-secondary my-5"></div>
                                        <div class="row">
                                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                                <button type="submit" class="btn outline-2 mt-2 btn-sm" id="buttonFilter">
                                                    Buscar
                                                    <span class="svg-icon svg-icon-2">
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M21.7 18.9L18.6 15.8C17.9 16.9 16.9 17.9 15.8 18.6L18.9 21.7C19.3 22.1 19.9 22.1 20.3 21.7L21.7 20.3C22.1 19.9 22.1 19.3 21.7 18.9Z" fill="currentColor"/>
                                                        <path opacity="0.3" d="M11 20C6 20 2 16 2 11C2 6 6 2 11 2C16 2 20 6 20 11C20 16 16 20 11 20ZM11 4C7.1 4 4 7.1 4 11C4 14.9 7.1 18 11 18C14.9 18 18 14.9 18 11C18 7.1 14.9 4 11 4ZM8 11C8 9.3 9.3 8 11 8C11.6 8 12 7.6 12 7C12 6.4 11.6 6 11 6C8.2 6 6 8.2 6 11C6 11.6 6.4 12 7 12C7.6 12 8 11.6 8 11Z" fill="currentColor"/>
                                                        </svg>
                                                    </span>
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </section>
                            </div>
                        </div>
                        <br>



                        {{-- @if ($fechaDesdeFormat != "" || $fechaHastaFormat != "" || $pozoName != "" || $maquinaName != "" || $exportadoraName != "" || $productorName != "" || $csgName != "" || $especieName != "" || $variedadName != "" || $productoName != "")
                        <section class="mt-10">
                            <div class="row">
                                <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                    <div class="d-flex">
                                        <span class="svg-icon svg-icon-2 svg-icon-success">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                        <h5 class="fs-7 ml-3">MIS DATOS DE BUSQUEDA</h5>
                                    </div>
                                    <div class="separator separator-dotted border-secondary my-1"></div>
                                </div>
                            </div>
                            <br>


                            <div class="row">
                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-4">
                                    <div>
                                        <div><h1 class="fs-7">{{ $fechaDesdeFormat }}</h1></div>
                                        <div><h1 class="fs-7 text-muted mt-2">FECHA DESDE</h1></div>
                                    </div>
                                    <br>

                                    <div>
                                        <div><h1 class="fs-7">{{ $fechaHastaFormat }}</h1></div>
                                        <div><h1 class="fs-7 text-muted mt-2">FECHA HASTA</h1></div>
                                    </div>
                                    <br>

                                    <div>
                                        <div><h1 class="fs-7">{{ $pozoName }}</h1></div>
                                        <div><h1 class="fs-7 text-muted mt-2">POZO</h1></div>
                                    </div>
                                    <br>

                                    <div>
                                        <div><h1 class="fs-7">{{ $maquinaName }}</h1></div>
                                        <div><h1 class="fs-7 text-muted mt-2">MAQUINA</h1></div>
                                    </div>
                                    <br>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-4">
                                    <div>
                                        <div><h1 class="fs-7">{{ $exportadoraName }}</h1></div>
                                        <div><h1 class="fs-7 text-muted mt-2">EXPORTADORA</h1></div>
                                    </div>
                                    <br>

                                    <div>
                                        <div><h1 class="fs-7">{{ $productorName }}</h1></div>
                                        <div><h1 class="fs-7 text-muted mt-2">PRODUCTOR</h1></div>
                                    </div>
                                    <br>

                                    <div>
                                        <div><h1 class="fs-7">{{ $csgName }}</h1></div>
                                        <div><h1 class="fs-7 text-muted mt-2">CSG</h1></div>
                                    </div>
                                    <br>

                                    <div>
                                        <div><h1 class="fs-7">{{ $especieName }}</h1></div>
                                        <div><h1 class="fs-7 text-muted mt-2">ESPECIE</h1></div>
                                    </div>
                                    <br>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-4">
                                    <div>
                                        <div><h1 class="fs-7">{{ $variedadName }}</h1></div>
                                        <div><h1 class="fs-7 text-muted mt-2">VARIEDAD</h1></div>
                                    </div>
                                    <br>

                                    <div>
                                        <div><h1 class="fs-7">{{ $productoName }}</h1></div>
                                        <div><h1 class="fs-7 text-muted mt-2">PRODUCTO</h1></div>
                                    </div>
                                    <br>
                                </div>
                            </div>

                        </section>
                        @endif --}}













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

















@endsection



