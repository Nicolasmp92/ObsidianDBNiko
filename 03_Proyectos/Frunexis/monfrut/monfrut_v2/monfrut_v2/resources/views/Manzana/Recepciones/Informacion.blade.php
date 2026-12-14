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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-5 flex-column justify-content-center my-0">{{ $recepciones->codigo }} | {{ $recepciones->especie }} | {{ $recepciones->variedad }} | {{ $recepciones->planta }} | LOTE: {{ $recepciones->lote }} | {{ $recepciones->exportadora }} | {{ $recepciones->productor }} | F. RECEPCION: {{ $recepciones->fecha_recepcion->format('d-m-Y') }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            @if ($recepciones->exportadora_id == 1)
                                <a href="{{ route('manzana.recepciones.monfrut') }}" class="text-muted text-hover-primary">Recepciones</a>
                            @else
                                <a href="{{ route('manzana.recepciones.clientes') }}" class="text-muted text-hover-primary">Recepciones</a>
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
                     @include('Includes.Manzana.Recepciones.HeaderMuestra')
                </div>


                <!--Información-->
                <div class="card no-border shadow mt-3">
                    <div class="card-body">

                        <form action="{{ route('manzana.recepciones.update', $recepciones->id) }}" class="mt-2 Registro-update" method="POST">
                            @csrf
                            @method('PUT')


                            <div class="row">
                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Especie <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="especie_id" id="especie_id" aria-label="Select example" required="">
                                            <option value="{{ $recepciones->especie_id }}">{{ $recepciones->Especie->nombre }}</option>
                                            @foreach ($especies as $item)
                                                @if ($item->id != $recepciones->especie_id)
                                                    <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Exportadora <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="exportadora_id" id="exportadora_id" aria-label="Select example" required="">
                                            @if ($recepciones->exportadora_id == 1)
                                                <option value="{{ $recepciones->exportadora_id }}">{{ $recepciones->Exportadora->nombre }}</option>
                                                @else
                                                <option value="{{ $recepciones->exportadora_id }}">{{ $recepciones->Exportadora->nombre }}</option>
                                                @foreach ($exportadoras as $item)
                                                    @if ($item->id != $recepciones->exportadora_id)
                                                        <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                    @endif
                                                @endforeach
                                             @endif
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>CSG <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="csg" id="csg" aria-label="Select example" data-control="select2" data-placeholder="Seleccione CSG" data-allow-clear="true" required="">
                                            <option value="{{ $recepciones->csg }}">{{ $recepciones->csg }}</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Productor <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="productor_id" id="productor_id" data-control="select2" data-placeholder="Seleccione Productor" data-allow-clear="true" required="">
                                            <option value="{{ $recepciones->productor_id }}">{{ $recepciones->Productor->razon_social }}</option>
                                            @foreach ($productores as $item)
                                                @if ($item->id != $recepciones->productor_id)
                                                    <option value="{{ $item->id }}">{{ $item->razon_social }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Campo/Predio <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="campo_id" id="campo_id" aria-label="Select example" required="">
                                            <option value="{{ $recepciones->campo_id }}">{{ $recepciones->Campo->nombre }}</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Variedad <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="variedad_id" id="variedad_id" aria-label="Select example" required="">
                                            <option value="{{ $recepciones->variedad_id }}">{{ $recepciones->Variedad->nombre }}</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Fecha Cosecha <span class="text-danger">*</span></label>
                                        <input type="text" name="fecha_cosecha" value="{{ $recepciones->fecha_cosecha->format('d-m-Y') }}" class="form-control form-control-solid border-secondary datepicker"  required="">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Fecha Recepción <span class="text-danger">*</span></label>
                                        <input type="text" name="fecha_recepcion" value="{{ $recepciones->fecha_recepcion->format('d-m-Y') }}" class="form-control form-control-solid border-secondary datepicker"  required="">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Fecha Inspección <span class="text-danger">*</span></label>
                                        <input type="text" name="fecha_inspeccion" value="{{ $recepciones->fecha_inspeccion->format('d-m-Y') }}" class="form-control form-control-solid border-secondary datepicker"  required="">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Lote </label>
                                        <input type="text" name="lote" value="{{ $recepciones->lote }}" id="lote" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>N° Guía </label>
                                        <input type="text" name="guia" value="{{ $recepciones->guia }}" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>N° Bins </label>
                                        <input type="text" name="bins" value="{{ $recepciones->bins }}" inputmode="numeric" class="form-control form-control-solid border-secondary SPC">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>SDP</label>
                                        <input type="text" name="sdp" value="{{ $recepciones->sdp }}" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Hora <span class="text-danger">*</span></label>
                                        <input type="time" name="hora" value="{{ $recepciones->hora }}" class="form-control form-control-solid border-secondary" required="">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Planta</label>
                                        <input type="text" name="planta" value="{{ $recepciones->planta }}" class="form-control form-control-solid border-secondary" readonly>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Cuartel </label>
                                        <input type="text" name="cuartel" value="{{ $recepciones->cuartel }}" inputmode="numeric" class="form-control form-control-solid border-secondary SC">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Tiene Hidrocooler? <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="hidrocooler" aria-label="Select example" required="">
                                            <option value="{{ $recepciones->hidrocooler }}">{{ $recepciones->hidrocooler }}</option>
                                            @if ($recepciones->hidrocooler == 'SI')
                                                <option value="NO">NO</option>
                                                @else
                                                <option value="SI">SI</option>
                                            @endif
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Inspector <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="inspector" required="">
                                            <option value="{{ $recepciones->inspector }}">{{ $recepciones->inspector }}</option>
                                            @foreach ($inspectores as $item)
                                                @if ($item->nombre != $recepciones->inspector)
                                                <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Tiene Pre Frío? <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="prefrio" aria-label="Select example" required="">
                                            <option value="{{ $recepciones->prefrio }}">{{ $recepciones->prefrio }}</option>
                                            @if ($recepciones->prefrio == 'SI')
                                            <option value="NO">NO</option>
                                            @else
                                            <option value="SI">SI</option>
                                        @endif
                                        </select>
                                    </div>
                                </div>

                                <input type="hidden" name="planta" value="{{ $recepciones->planta }}">

                                <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                    <div class="form-group">
                                        <label>Estado Reporte <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid border-secondary" name="estado"  required="">
                                            <option value="{{ $recepciones->estado }}">{{ $recepciones->estado }}</option>
                                            @foreach ($estados as $item)
                                                @if ($item->estado != $recepciones->estado)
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
                                    <button type="submit" class="btn outline-2 mt-2" id="submitRecepcion">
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
                                        <span class="svg-icon svg-icon-2 svg-icon-success">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                        <div><h5 class="fs-6 ml-3">Listado de Muestras</h5></div>
                                    </div>
                                    <div class="separator separator-dotted border-secondary my-1"></div>
                                </div>
                            </div>
                            <br>

                            <div class="table-responsive">
                                <table class="table table-hover table-row-dashed no-wrap gy-1">
                                    <thead>
                                        <tr class="fw-bold fs-6 text-gray-800">
                                            <th class="text-center">Productor</th>
                                            <th class="text-center">Especie</th>
                                            <th class="text-center">Variedad</th>
                                            <th class="text-center">Lote</th>
                                            <th class="text-center">N° Muestra</th>
                                            <th class="text-center">Eliminar</th>
                                        </tr>

                                    </thead>

                                    <tbody>
                                       @foreach ($muestras as $item)
                                        <tr class="text-center">
                                            <td>{{ $item->productor }}</td>
                                            <td>{{ $item->especie }}</td>
                                            <td>{{ $item->variedad }}</td>
                                            <td>{{ $item->lote }}</td>
                                            <td>{{ $item->numero }}</td>

                                            <td>

                                                <!--Eliminar-->
                                                @if ($item->numero == 1)
                                                    <button class="btn btn-icon btn-light-youtube btn-sm" onclick="DeleteMuestra();">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                    @else

                                                    <form  method="POST" class="Registro-delete" action="{{ route('manzana.recepciones.samples.delete', $item->id) }}">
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




<!--VALIDACION SIN LOTE-->
<script>
    $( "#submitRecepcion" ).on( "click", function() {

        var LoteRecepcion    = $('#lote').val();

        if(LoteRecepcion == ""){

            var alertSinLote = confirm(
                'Tu recepción no tiene un lote asignado, esta seguro de guardar los datos? \n Si desea continuar apriete Aceptar'
                );

            if(alertSinLote == true){
                return true;
            } else{
                return false;
            }

        }

    } );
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
            text: "Lo sentimos no puedes eliminar tu primera muestra, para eso debes eliminar el informe",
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




<!--Validacion-->
@if (session('Validacion') == 'ok')

<script>
    Swal.fire({
            text: "Lo sentimos, este lote ya se encuentra registrado en esta temporada, favor revisa tu información",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });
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











@endsection

