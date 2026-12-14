@extends('plantillas.Plataforma')
@section('content')


<link rel="stylesheet" href="{{ asset('css/SpinnerDescarga.css')}}">




<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">

            <!--begin::Toolbar container-->
            <div id="kt_app_toolbar_container" class="app-container  d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-5 flex-column justify-content-center my-0">CONSOLIDADO REGISTROS DE QUIMICOS EN POZO</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('home') }}" class="text-muted text-hover-primary">Home</a>
                        </li>

                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Consolidado</li>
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


                    <!--Busqueda avanzada-->
                    <section>
                        <div class="row">
                            <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                <div class="animate__animated animate__fadeInLeft">
                                    <img src="{{ asset('img/logo/logoSF.png') }}" width="110px" height="55px" alt="">
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3 d-flex justify-content-end d-flex align-items-center">
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <button class="btn btn-outline btn-outline-dashed btn-outline-primary btn-active-light-primary btn-sm" id="buttonToggle">
                                        Filtro avanzado
                                        <span class="svg-icon svg-icon-2">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M21.7 18.9L18.6 15.8C17.9 16.9 16.9 17.9 15.8 18.6L18.9 21.7C19.3 22.1 19.9 22.1 20.3 21.7L21.7 20.3C22.1 19.9 22.1 19.3 21.7 18.9Z" fill="currentColor"/>
                                            <path opacity="0.3" d="M11 20C6 20 2 16 2 11C2 6 6 2 11 2C16 2 20 6 20 11C20 16 16 20 11 20ZM11 4C7.1 4 4 7.1 4 11C4 14.9 7.1 18 11 18C14.9 18 18 14.9 18 11C18 7.1 14.9 4 11 4ZM8 11C8 9.3 9.3 8 11 8C11.6 8 12 7.6 12 7C12 6.4 11.6 6 11 6C8.2 6 6 8.2 6 11C6 11.6 6.4 12 7 12C7.6 12 8 11.6 8 11Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                    </button>

                                    <form action="{{ route('aplicadores.quimicosPozo.consolidado.exportExcel') }}" class="aviso-Descarga" method="GET" id="form-data">
                                        @csrf

                                        <!--Input Hidden-->
                                        <input type="hidden" name="url" value="{{ $DescargaConsolidadosAplicadores }}">
                                        <input type="hidden" name="start_date" value="{{ $fromDate }}">
                                        <input type="hidden" name="end_date" value="{{ $toDate }}">

                                        <input type="hidden" name="pozo_id" value="{{ $RequestPozos }}">
                                        <input type="hidden" name="nombre_maquina" value="{{ $RequestMaquinas }}">
                                        <input type="hidden" name="codigo" value="{{ $RequestCodigo }}">
                                        <input type="hidden" name="exportadora_id" value="{{ $RequestExportadoras }}">
                                        <input type="hidden" name="productor_id" value="{{ $RequestProductores }}">
                                        <input type="hidden" name="csg" value="{{ $RequestCSG }}">
                                        <input type="hidden" name="especie_id" value="{{ $RequestEspecies }}">
                                        <input type="hidden" name="variedad_id" value="{{ $RequestVariedades }}">
                                        <input type="hidden" name="producto_id" value="{{ $RequestProducto }}">


                                        <button type="submit" class="btn btn-outline btn-outline-dashed btn-outline-success btn-active-light-success btn-sm ml-2">
                                            Descargar
                                            <img src="{{ asset('img/svg/excel.png') }}" width="18px" alt="">
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <br>

                        <!--FILTRO-->
                        <section>
                            <div class="row">
                                <div class="col-12">
                                    <section style="display: none" id="SectionToggle">
                                        <form action="{{ route('aplicadores.quimicosPozo.consolidado') }}" class="mt-5" method="GET">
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
                                                        <select class="form-select form-select-sm form-select-solid border-secondary" name="productor_id">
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
                        </section>

                    </section>
                    <br>





                    <!--Tabla-->
                    <section>
                        <div class="table-responsive scroll-table">
                            <table class="table table-row-bordered text-center table-hover no-wrap compact gy-1 mb-5">
                                <thead class="azul-tabla text-white">
                                    <tr  class="fw-bold fs-7 text-center">
                                        <td class="text-center border px-2">ID</td>
                                        <td class="text-center border px-2">Código</td>
                                        <td class="text-center border px-2">Temporada</td>
                                        <td class="text-center border px-2">Fecha</td>
                                        <td class="text-center border px-2">Cant. Agua Pozo</td>
                                        <td class="text-center border px-2">Capacidad Pozo</td>
                                        <td class="text-center border px-2">Máquina</td>
                                        <td class="text-center border px-2">Aplicador</td>
                                        <td class="text-center border px-2">Turno</td>
                                        <td class="text-center border px-2">Fecha Muestra</td>
                                        <td class="text-center border px-2">Hora</td>
                                        <td class="text-center border px-2">Exportadora</td>
                                        <td class="text-center border px-2">Productor</td>
                                        <td class="text-center border px-2">Campo</td>
                                        <td class="text-center border px-2">CSG</td>
                                        <td class="text-center border px-2">Especie</td>
                                        <td class="text-center border px-2">Variedad</td>
                                        <td class="text-center border px-2">Producto</td>
                                        <td class="text-center border px-2">U/M</td>
                                        <td class="text-center border px-2">Rango Mín</td>
                                        <td class="text-center border px-2">Rango Máx</td>
                                        <td class="text-center border px-2">Dosis Aplicada</td>
                                        <td class="text-center border px-2">Calificación</td>
                                        <td class="text-center border px-2">Acción Correctiva</td>
                                    </tr>
                                </thead>
                                <tbody class="fs-7 text-center gy-4">
                                    @foreach ($muestras as $item)

                                        <tr>
                                            <td>{{ $item->id }}</td>
                                            <td>{{ $item->codigo }}</td>
                                            <td>{{ $item->temporada }}</td>
                                            <td>{{ $item->fecha->format('d-m-Y') }}</td>
                                            <td>{{ $item->cant_agua_pozo }}</td>
                                            <td>{{ $item->capacidad_pozo }}</td>
                                            <td>{{ $item->nombre_maquina }}</td>
                                            <td>{{ $item->aplicador }}</td>
                                            <td>{{ $item->turno }}</td>
                                            <td>{{ $item->fecha_muestra->format('d-m-Y') }}</td>
                                            <td>{{ $item->hora }}</td>
                                            <td>{{ $item->exportadora }}</td>
                                            <td>{{ $item->productor }}</td>
                                            <td>{{ $item->campo }}</td>
                                            <td>{{ $item->csg }}</td>
                                            <td>{{ $item->especie }}</td>
                                            <td>{{ $item->variedad }}</td>
                                            <td>{{ $item->producto }}</td>
                                            <td>{{ $item->unidad_medida }}</td>
                                            <td>{{ $item->rango_min }}</td>
                                            <td>{{ $item->rango_max }}</td>
                                            <td>{{ $item->dosis_aplicada }}</td>
                                            <td>{{ $item->calificacion }}</td>
                                            <td>{{ $item->accion_correctiva }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <!--Pagination-->
                        <section class="d-flex justify-content-end mt-3">
                            <div class="row">
                                <ul class="pagination pagination-circle">
                                    {{ $muestras->withQueryString()->links() }}
                                </ul>
                            </div>
                        </section>
                        <br>
                    </section>












                    </div>
                </div>

            </div>
        </div>




    </div>
</div>



<!--Spinner-->
@include('Spinner.SpinnerDescarga')




@endsection





@section('js')

<script src="{{ asset('js/SelectDinamic/Generales.js') }}"></script>


<script>
    $( "#buttonToggle" ).on( "click", function() {
       $( "#SectionToggle" ).toggle(300);
    } );
</script>




<script>
    $("#buttonFilter").on("click", function(){
        $starDate =  $("#start_date").val();

        if($starDate != ''){
            $('#end_date').prop('required', true);
        } else{
            $('#end_date').prop('required', false);
        }

    });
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










<!-------------ExportacionesExcel----------->
@if (session('ExportacionesExcel') == 'ok')

<script>
    toastr.success('Tu exportación se ha realizado exitosamente!', 'Datos Exportados!', { "closeButton": true });
</script>
@endif

<!--Aviso Descarga-->
<script>
  $('.aviso-Descarga').submit(function(e){
    e.preventDefault();
    var form = $('.aviso-Descarga');

    Swal.fire({
    html: 'Es posible que por la descarga masiva de datos demore un momento, <br> <b>favor sea paciente, espere y no cierre la página</b>',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#00796b',
    cancelButtonColor: '#83151a',
    cancelButtonText:'Cancelar',
    confirmButtonText: 'Si, Acepto!'
    }).then((result) => {
        if (result.isConfirmed) {

        $('#spinner').show();

            $.ajax({
                type: 'GET',
                url: form.attr('action'),
                data: form.serialize(),
                headers: {
                    "_token":"{{ csrf_token() }}",
                },
                success: function (response) {
                    if(response.status === 'success'){

                        $('#spinner').hide();
                        $('#message-success').addClass(toastr.success('Descarga realizada exitosamente!', 'Descarga Exitosa'));

                        var link = document.createElement('a');
                        link.href = response.url;
                        link.download = 'Consolidado Registros de Químicos en Pozo - QC MANAGER.xlsx';
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                    } else {

                        $('#spinner').hide();
                        Swal.fire({
                            html: "Lo sentimos, se ha superado el limite de registros para descargas, te recomendamos descargar parcialmente el consolidado",
                            icon: "error",
                            buttonsStyling: false,
                            confirmButtonText: "Ok, Salir!",
                            customClass: {
                            confirmButton: "btn  btn-danger"
                            }
                        });
                    }
                },
            });

        }
    })

    });
</script>










@endsection



