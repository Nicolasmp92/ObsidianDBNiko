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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-5 flex-column justify-content-center my-0">CONSOLIDADO @if($tipoConsolidado == 'MEDICIONES') MEDICIONES @else CALIBRE/COLOR @endif PRE COSECHAS D'AGEN | {{ $exportadora->nombre }} | {{ $especie->nombre }}</h1>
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
                                    <img src="{{ asset('img/logo/logoSF.png') }}" width="125px" height="75px" alt="">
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

                                    @if ($tipoConsolidado == 'MEDICIONES')
                                        <form action="{{ route('PreCosechas.DagenExportExcel') }}" class="aviso-Descarga" method="GET" id="form-data">
                                            @csrf

                                            <!--Input Hidden-->
                                            <input type="hidden" name="url" value="{{ $DescargaConsolidadosPreCosechas }}">
                                            <input type="hidden" name="exportadora_id" value="{{ $exportadora->id }}">
                                            <input type="hidden" name="especie_id" value="{{ $especie->id }}">
                                            <input type="hidden" name="start_date" value="{{ $fromDate }}">
                                            <input type="hidden" name="end_date" value="{{ $toDate }}">
                                            <input type="hidden" name="productor_id" value="{{ $RequestProductores }}">
                                            <input type="hidden" name="csg" value="{{ $RequestCSG }}">
                                            <input type="hidden" name="variedad_id" value="{{ $RequestVariedades }}">
                                            <input type="hidden" name="codigo" value="{{ $RequestCodigo }}">
                                             <input type="hidden" name="tipo_consolidado" value="{{ $tipoConsolidado }}">



                                            <button type="submit" class="btn btn-outline btn-outline-dashed btn-outline-success btn-active-light-success btn-sm ml-2">
                                                Descargar
                                                <img src="{{ asset('img/svg/excel.png') }}" width="18px" alt="">
                                            </button>
                                        </form>

                                        @else

                                        <form action="{{ route('PreCosechas.DagenExportExcel') }}" class="aviso-Descarga" method="GET" id="form-data">
                                            @csrf

                                            <!--Input Hidden-->
                                            <input type="hidden" name="url" value="{{ $DescargaConsolidadosPreCosechas }}">
                                            <input type="hidden" name="exportadora_id" value="{{ $exportadora->id }}">
                                            <input type="hidden" name="especie_id" value="{{ $especie->id }}">
                                            <input type="hidden" name="start_date" value="{{ $fromDate }}">
                                            <input type="hidden" name="end_date" value="{{ $toDate }}">
                                            <input type="hidden" name="productor_id" value="{{ $RequestProductores }}">
                                            <input type="hidden" name="csg" value="{{ $RequestCSG }}">
                                            <input type="hidden" name="variedad_id" value="{{ $RequestVariedades }}">
                                            <input type="hidden" name="codigo" value="{{ $RequestCodigo }}">
                                             <input type="hidden" name="tipo_consolidado" value="{{ $tipoConsolidado }}">



                                            <button type="submit" class="btn btn-outline btn-outline-dashed btn-outline-success btn-active-light-success btn-sm ml-2">
                                                Descargar
                                                <img src="{{ asset('img/svg/excel.png') }}" width="18px" alt="">
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </div>
                        </div>
                        <br>

                        <!--Busqueda Filtro-->
                        <div class="row">
                            <div class="col-12">
                                <section style="display: none" id="SectionToggle">
                                    <form action="{{ route('PreCosechas.Dagen.Consolidado') }}" class="" method="GET">
                                        @csrf

                                        <input type="hidden" name="tipo_consolidado" value="{{ $tipoConsolidado }}">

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

                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                <div class="form-group text-input">
                                                    <label>Productor</label>
                                                    <select class="form-select form-select-sm form-select-solid border-secondary" name="productor_id" id="productor_id_2"   data-placeholder="Seleccione Productor" data-allow-clear="true" data-control="select2">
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
                                                    <input type="text" name="csg" class="form-control form-control-sm form-control-solid border-secondary" placeholder="Indique CSG">
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                <div class="form-group text-input">
                                                    <label>Especie</label>
                                                    <select class="form-select form-select-sm form-select-solid border-secondary" name="especie_id"  data-control="select2">
                                                        <option value="{{ $especie->id }}">{{ $especie->nombre }}</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                <div class="form-group text-input">
                                                    <label>Variedad</label>
                                                    <select class="form-select form-select-sm form-select-solid border-secondary" name="variedad_id"    data-placeholder="Seleccione Variedad" data-allow-clear="true" data-control="select2">
                                                        <option></option>
                                                        @foreach ($variedades as $item)
                                                            <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-2">
                                                <div class="form-group">
                                                    <label>Exportadora</label>
                                                    <select class="form-select form-select-sm form-select-solid border-secondary" name="exportadora_id"  aria-label="Select example" required="">
                                                        <option value="{{ $exportadora->id }}">{{ $exportadora->nombre }}</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-3">
                                                <div class="form-group text-input">
                                                    <label>Código</label>
                                                    <input type="text" name="codigo" class="form-control form-control-sm form-control-solid border-secondary" placeholder="Indique Código">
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
                    </section>
                        <br>


                         <!--Tabla-->
                         @if ($tipoConsolidado == 'MEDICIONES')

                            <section>
                                <div class="table-responsive scroll-table">
                                    <table class="table table-row-bordered text-center table-hover no-wrap compact gy-1 mb-5">
                                        <thead class="azul-tabla text-white">
                                            <tr  class="fw-bold fs-7 text-center">
                                                <td class="text-center border px-2">Temporada</td>
                                                <td class="text-center border px-2">Código</td>
                                                <td class="text-center border px-2">Exportadora</td>
                                                <td class="text-center border px-2">Productor</td>
                                                <td class="text-center border px-2">Campo</td>
                                                <td class="text-center border px-2">CSG</td>
                                                <td class="text-center border px-2">Especie</td>
                                                <td class="text-center border px-2">Variedad</td>
                                                <td class="text-center border px-2">Fecha Inspección</td>
                                                <td class="text-center border px-2">Fecha Pre Cosecha</td>
                                                <td class="text-center border px-2">ID Muestra</td>

                                                <th class="text-center border px-2">Tipo</th>
                                                <th class="text-center border px-2">Mejilla 1</th>
                                                <th class="text-center border px-2">Mejilla 2</th>
                                                <th class="text-center border px-2">Brix</th>
                                                <th class="text-center border px-2">Observaciones</th>
                                            </tr>
                                        </thead>
                                        <tbody class="fs-7 text-center gy-4">
                                            @foreach ($precosechas as $item)

                                                <tr>

                                                    <td>{{ $item->temporada }}</td>
                                                    <td>{{ $item->codigo }}</td>
                                                    <td>{{ $item->exportadora }}</td>
                                                    <td>{{ $item->productor }}</td>
                                                    <td>{{ $item->campo }}</td>
                                                    <td>{{ $item->csg }}</td>
                                                    <td>{{ $item->especie }}</td>
                                                    <td>{{ $item->variedad }}</td>
                                                    <td>{{ $item->fecha->format('d-m-Y') }}</td>
                                                    <td>@if($item->fecha_precosecha != "") {{ $item->fecha_precosecha->format('d-m-Y') }} @else SIN INFO @endif</td>
                                                    <td>{{ $item->nombre_muestra }}</td>

                                                    <td>{{ $item->tipo }}</td>
                                                    <td>{{ $item->mejilla_1 }}</td>
                                                    <td>{{ $item->mejilla_2 }}</td>
                                                    <td>{{ $item->brix }}</td>
                                                    <td>{{ $item->observaciones }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <!--Pagination-->
                                <section class="d-flex justify-content-end mt-3">
                                    <div class="row">
                                        <ul class="pagination pagination-circle">
                                            {{ $precosechas->withQueryString()->links() }}
                                        </ul>
                                    </div>
                                </section>
                                <br>
                            </section>
                            @else

                            <section>
                                <div class="table-responsive scroll-table">
                                    <table class="table table-row-bordered text-center table-hover no-wrap compact gy-1 mb-5">
                                        <thead class="azul-tabla text-white">
                                            <tr  class="fw-bold fs-7 text-center">
                                                <td class="text-center border px-2">Temporada</td>
                                                <td class="text-center border px-2">Código</td>
                                                <td class="text-center border px-2">Exportadora</td>
                                                <td class="text-center border px-2">Productor</td>
                                                <td class="text-center border px-2">Campo</td>
                                                <td class="text-center border px-2">CSG</td>
                                                <td class="text-center border px-2">Especie</td>
                                                <td class="text-center border px-2">Variedad</td>
                                                <td class="text-center border px-2">Fecha Inspección</td>
                                                <td class="text-center border px-2">Fecha Pre Cosecha</td>
                                                <td class="text-center border px-2">ID Muestra</td>

                                                <th class="text-center border px-2">Precalibre</th>
                                                <th class="text-center border px-2">XL</th>
                                                <th class="text-center border px-2">J</th>
                                                <th class="text-center border px-2">2J</th>
                                                <th class="text-center border px-2">3J</th>
                                                <th class="text-center border px-2">4J</th>
                                                <th class="text-center border px-2">Color < 30%</th>
                                                <th class="text-center border px-2">Color 30% - 50%</th>
                                                <th class="text-center border px-2">Color 50% - 70%</th>
                                                <th class="text-center border px-2">Color > 70%</th>
                                            </tr>
                                        </thead>
                                        <tbody class="fs-7 text-center gy-4">
                                            @foreach ($precosechas as $item)

                                                <tr>

                                                    <td>{{ $item->temporada }}</td>
                                                    <td>{{ $item->codigo }}</td>
                                                    <td>{{ $item->exportadora }}</td>
                                                    <td>{{ $item->productor }}</td>
                                                    <td>{{ $item->campo }}</td>
                                                    <td>{{ $item->csg }}</td>
                                                    <td>{{ $item->especie }}</td>
                                                    <td>{{ $item->variedad }}</td>
                                                    <td>{{ $item->fecha->format('d-m-Y') }}</td>
                                                    <td>@if($item->fecha_precosecha != "") {{ $item->fecha_precosecha->format('d-m-Y') }} @else SIN INFO @endif</td>
                                                    <td>{{ $item->nombre_muestra }}</td>

                                                    <td>{{ $item->cal_precalibre_porcent }}</td>
                                                    <td>{{ $item->cal_xl_porcent }}</td>
                                                    <td>{{ $item->cal_j_porcent }}</td>
                                                    <td>{{ $item->cal_2j_porcent }}</td>
                                                    <td>{{ $item->cal_3j_porcent }}</td>
                                                    <td>{{ $item->cal_4j_porcent }}</td>
                                                    <td>{{ $item->color_menos_30_porcent }}</td>
                                                    <td>{{ $item->color_30_50_porcent }}</td>
                                                    <td>{{ $item->color_50_70_porcent }}</td>
                                                    <td>{{ $item->color_mayor_70_porcent }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <!--Pagination-->
                                <section class="d-flex justify-content-end mt-3">
                                    <div class="row">
                                        <ul class="pagination pagination-circle">
                                            {{ $precosechas->withQueryString()->links() }}
                                        </ul>
                                    </div>
                                </section>
                                <br>
                            </section>
                         @endif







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

<!--Select Dinamic Inspecciones-->
<script src="{{ asset('js/SelectDinamic/Inspecciones.js')}}"></script>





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





<!--Update-->
@if (session('Update-registro') == 'ok')
<script>
    toastr.success('Registro actualizado exitosamente!', 'Actualizado!', { "closeButton": true });
</script>
@endif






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
                        link.download = 'Consolidado Pre Cosechas Ciruela Dagen - QC MANAGER.xlsx';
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

