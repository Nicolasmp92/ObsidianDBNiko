@extends('plantillas.Plataforma')
@section('content')
@include('Spinner.Spinner')


<link rel="stylesheet" href="{{ asset('css/SpinnerDescarga.css')}}">



<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">

            <!--begin::Toolbar container-->
            <div id="kt_app_toolbar_container" class="app-container  d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">CONSOLIDADO | SELLADOS DE BOLSAS | {{ $exportadora->nombre }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('home') }}" class="text-muted text-hover-primary">Home</a>
                        </li>

                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Sellados</li>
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

                            <!--Filtro-->
                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-3">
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

                                    <form action="{{ route('selladosBolsas.Consolidado.ExportExcel') }}" class="aviso-Descarga" method="GET">
                                        @csrf

                                        <!--Input Hidden-->
                                        <input type="hidden" name="url" value="{{ $selladosBolsas }}">
                                        <input type="hidden" name="start_date" value="{{ $fromDate }}">
                                        <input type="hidden" name="end_date" value="{{ $toDate }}">
                                        <input type="hidden" name="especie_id" value="{{ $RequestEspecies }}">
                                        <input type="hidden" name="exportadora_id" value="{{ $exportadora->id }}">


                                        <button type="submit" class="btn btn-outline btn-outline-dashed btn-outline-success btn-active-light-success btn-sm">
                                            Descargar
                                            <img src="{{ asset('img/svg/excel.png') }}" width="18px" alt="">
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <br>


                        <!--Busqueda Filtro-->
                        <div class="row">
                            <div class="col-12">
                                <section style="display: none" id="SectionToggle">
                                    <form action="{{ route('selladosBolsas.Consolidado') }}" class="" method="GET">
                                        @csrf

                                        <!--Input Hidden-->
                                        <input type="hidden" name="exportadora_id" value="{{ $exportadora->id }}">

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

                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                                <div class="form-group text-input">
                                                    <label>Especie</label>
                                                    <select class="form-select form-select-sm form-select-solid border-secondary" name="especie_id">
                                                        <option></option>
                                                        @foreach ($especies as $item)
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
                    </section>
                    <br>


                    <!--Tabla-->
                    <div class="scroll-table table-responsive">
                        <table class="table table-row-bordered text-center table-hover no-wrap compact  gy-1">
                            <thead  class="text-input text-white azul-tabla fs-7">
                                <tr>
                                    <th class="text-center border px-2">ID</th>
                                    <th class="text-center border px-2">Fecha</th>
                                    <th class="text-center border px-2">Turno</th>
                                    <th class="text-center border px-2">Especie</th>
                                    <th class="text-center border px-2">Expotador</th>
                                    <th class="text-center border px-2">Planta</th>
                                    <th class="text-center border px-2">Embalaje</th>
                                    <th class="text-center border px-2">Etiqueta</th>
                                    <th class="text-center border px-2">Peso STD</th>
                                    <th class="text-center border px-2">Tipo Transporte</th>
                                    <th class="text-center border px-2">Hora</th>
                                    <th class="text-center border px-2">N° Selladora</th>
                                    <th class="text-center border px-2">Calificación</th>
                                    <th class="text-center border px-2">Observaciones</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach ($sellados as $item)
                                <tr>
                                    <td>{{ $item->id }}</td>
                                    <td>{{ $item->fecha->format('d-m-Y') }}</td>
                                    <td>{{ $item->turno }}</td>
                                    <td>{{ $item->especie }}</td>
                                    <td>{{ $item->exportadora }}</td>
                                    <td>{{ $item->planta }}</td>
                                    <td>{{ $item->embalaje }}</td>
                                    <td>{{ $item->etiqueta }}</td>
                                    <td>{{ $item->peso_std }}</td>
                                    <td>{{ $item->tipo_transporte }}</td>
                                    <td>{{ $item->hora }}</td>
                                    <td>{{ $item->numero_selladora }}</td>
                                    <td>{{ $item->calificacion }}</td>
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
                                {{ $sellados->withQueryString()->links() }}
                            </ul>
                        </div>
                    </section>
                    <br>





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
<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>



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
                        link.download = 'Sellados de Bolsas - QC MANAGER.xlsx';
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

