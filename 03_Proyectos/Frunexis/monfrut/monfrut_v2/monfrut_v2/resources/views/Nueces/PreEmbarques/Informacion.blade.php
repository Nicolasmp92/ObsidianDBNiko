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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">INFORMACION PRE EMBARQUE | FECHA: {{ $preEmbarques->fecha->format('d-m-Y') }} | ORDEN: {{ $preEmbarques->orden }} | {{ $preEmbarques->especie }} | {{ $preEmbarques->variedad }} | CONTAINER: {{ $preEmbarques->contenedor }} | NAVE: {{ $preEmbarques->nave }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                      <li class="breadcrumb-item text-muted">
                            <a href="{{ route('nueces.preEmbarques.index') }}" class="text-muted text-hover-primary">Pre Embarques</a>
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

                <!--HEADER MUESTRAS-->
                <div class="card no-border shadow p-4">
                    <!--Header-->
                    @include('Includes.Nueces.PreEmbarques.HeaderMuestra')
                </div>


                <!--Información-->
                <div class="card no-border shadow mt-3">
                    <div class="card-body">

                        <form action="{{ route('nueces.preEmbarques.infoUpdate', $preEmbarques->id) }}" class="mt-2 Registro-update" method="POST">
                            @csrf
                            @method('PUT')


                            <div class="row">
                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Fecha Inspección</label>
                                        <input type="date" name="fecha" id="fecha" value="{{ $preEmbarques->fecha->format('Y-m-d') }}" class="form-control form-control-solid border-secondary" required="">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Exportadora <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="exportadora_id" aria-label="Select example" required="">
                                            <option value="{{ $preEmbarques->exportadora_id }}">{{ $preEmbarques->exportadora }}</option>
                                            @foreach ($exportadoras as $item)
                                                @if ($item->id != $preEmbarques->exportadora_id)
                                                    <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>N° Orden</label>
                                        <input type="text" name="orden" value="{{ $preEmbarques->orden }}" class="form-control form-control-solid border-secondary text-uppercase">
                                    </div>
                                </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Especie <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="especie_id" id="especie_id" aria-label="Select example" required="">
                                            <option value="{{ $preEmbarques->especie_id }}">{{ $preEmbarques->especie }}</option>
                                        </select>
                                    </div>
                                </div>

                                    <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Variedad <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="variedad_id" id="variedad_id" aria-label="Select example" required="">
                                            <option value="{{ $preEmbarques->variedad_id }}">{{ $preEmbarques->variedad }}</option>
                                            @foreach ($variedades as $item)
                                                @if ($item->id != $preEmbarques->variedad_id)
                                                    <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>N° Contenedor <span class="text-danger">*</span></label>
                                        <input type="text" name="contenedor" value="{{ $preEmbarques->contenedor }}" class="form-control form-control-solid border-secondary text-uppercase" required="">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Fecha Despacho</label>
                                        <input type="date" name="fecha_despacho" @if($preEmbarques->fecha_despacho != "") value="{{ $preEmbarques->fecha_despacho->format('Y-m-d') }}" @endif id="fecha_despacho" class="form-control form-control-solid border-secondary">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Nave</label>
                                        <select class="form-select form-select-solid border-secondary" name="nave" id="nave" aria-label="Select example" data-control="select2" data-placeholder="Seleccione Nave"  data-allow-clear="true">
                                            <option value="{{ $preEmbarques->nave }}">{{ $preEmbarques->nave }}</option>
                                            @foreach ($naves as $item)
                                                @if ($item->nombre != $preEmbarques->nave)
                                                    <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Responsable <span class="text-danger">*</span></label>
                                        <input type="text" name="responsable" value="{{ $preEmbarques->responsable }}" class="form-control form-control-solid border-secondary text-uppercase" required="" readonly>
                                    </div>
                                </div>

                                 <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Verificación <span class="text-danger">*</span></label>
                                        <input type="text" name="verificacion" value="{{ $preEmbarques->verificacion }}" class="form-control form-control-solid border-secondary text-uppercase" required="" readonly>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Planta <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="planta" id="planta" required="">
                                             <option value="{{ $preEmbarques->planta }}">{{ $preEmbarques->planta }}</option>
                                        </select>
                                    </div>
                                </div>

                                 <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Estado Reporte <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="estado"  required="">
                                            <option value="{{ $preEmbarques->estado }}">{{ $preEmbarques->estado }}</option>
                                            @foreach ($estados as $item)
                                                @if ($item->estado != $preEmbarques->estado)
                                                    <option value="{{ $item->estado }}">{{ $item->estado }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>




                            <br>
                            <div class="separator separator-dotted border-secondary my-5"></div>
                            <div class="row">
                                <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                    <button type="submit" class="btn outline-2 mt-2" onclick="return FechasPreEmbarques(event);">
                                        Actualizar <i class="fa-solid fa-floppy-disk ml-1"></i>
                                    </button>
                                </div>
                            </div>
                        </form>


                    </div>
                </div>



                <!--Listado de Muestras-->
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
                                        <div><h5 class="fs-7 ml-3">LISTADO DE MUESTRAS</h5></div>
                                    </div>
                                    <div class="separator separator-dotted border-secondary my-1"></div>
                                </div>
                            </div>
                            <br>

                            <div class="table-responsive">
                                <table class="table table-hover table-row-dashed no-wrap gy-1">
                                    <thead>
                                        <tr class="fw-bold fs-6 text-gray-800">
                                            <th class="text-center">Orden</th>
                                            <th class="text-center">Container</th>
                                            <th class="text-center">Nave</th>
                                            <th class="text-center">Variedad</th>
                                            <th class="text-center">N° Muestra</th>
                                            <th class="text-center">Eliminar</th>
                                        </tr>

                                    </thead>

                                    <tbody>
                                       @foreach ($muestras as $item)
                                        <tr class="text-center">
                                            <td>{{ $item->orden }}</td>
                                            <td>{{ $item->contenedor }}</td>
                                            <td>{{ $item->nave }}</td>
                                            <td>{{ $item->variedad }}</td>
                                            <td>{{ $item->numero }}</td>

                                            <td>

                                                <!--Eliminar-->
                                                @if ($muestrasCount == 1)
                                                    <button class="btn btn-icon btn-light-youtube btn-sm" onclick="DeleteMuestra();">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                    @else

                                                    <form  method="POST" class="Registro-delete" action="{{ route('nueces.preEmbarques.samples.delete', $item->id) }}">
                                                        @csrf
                                                        @method('delete')

                                                        <button class="btn btn-icon btn-light-youtube btn-sm">
                                                            <i class="fa-solid fa-trash-can"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                       @endforeach
                                    </tbody>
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
<!--Select Dinamic Inspecciones-->
<script src="{{ asset('js/SelectDinamic/Inspecciones.js')}}"></script>




<!--FECHA DESPACHO E INSPECCION-->
<script>
    function FechasPreEmbarques(e){

        var fechaInspeccion      = document.getElementById("fecha").value;
        var fechaDespacho        = document.getElementById("fecha_despacho").value;

        if(fechaInspeccion > fechaDespacho){

            Swal.fire({
                text: "Lo sentimos tu fecha de inspección no puede ser mayor a la de despacho",
                icon: "error",
                buttonsStyling: false,
                confirmButtonText: "Ok, Salir!",
                customClass: {
                confirmButton: "btn  btn-danger"
                }
            });

            return false;

        }

        return true;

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





<!--Validación eliminar Embalaje-->
<script>
    function DeleteMuestra(){
        Swal.fire({
            text: "Lo sentimos no puedes eliminar esta muestra, para eso debes eliminar el informe",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
       });

    }
</script>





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











@endsection

