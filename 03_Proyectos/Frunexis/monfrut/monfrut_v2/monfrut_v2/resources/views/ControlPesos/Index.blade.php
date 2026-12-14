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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">CONTROL DE PESOS</h1>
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

                            <!--Crear-->
                            <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-3">
                                <div class="card-toolbar">
                                    <div class="d-flex">
                                        <button type="button" class="btn outline-2 no-border" data-bs-toggle="modal" data-bs-target="#agregarData">
                                            Agregar Inspección
                                        </button>

                                        <!--Modal-->
                                        <div class="modal fade" tabindex="-1" id="agregarData">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content no-border">
                                                    <div style="height: 60px" class="modal-header no-border azul-tabla">
                                                        <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR NUEVO CONTROL DE PESOS</h3>
                                                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                                            <i class="fa-solid fa-xmark"></i>
                                                        </div>
                                                    </div>

                                                    <div class="modal-body">

                                                        <!--Logo-->
                                                        @include('Includes.ImagenLogo')

                                                        <form action="{{ route('controlPesos.save') }}" class="mt-2 Registro-guardar" method="POST">
                                                            @csrf

                                                            <div class="row">
                                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 mb-3">
                                                                    <div class="form-group">
                                                                        <label>Fecha <span class="text-danger">*</span></label>
                                                                        <input type="date" name="fecha" class="form-control form-control-solid border-secondary"  required="">
                                                                    </div>
                                                                </div>

                                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 mb-3">
                                                                    <div class="form-group">
                                                                        <label>Turno <span class="text-danger">*</span></label>
                                                                        <select class="form-select form-select-solid border-secondary" name="turno" id="turno" aria-label="Select example" required="">
                                                                            <option></option>
                                                                            <option value="DIA">DIA</option>
                                                                            <option value="NOCHE">NOCHE</option>
                                                                        </select>
                                                                    </div>
                                                                </div>

                                                                <div class="col-6 col-md-6 col-lg-6 col-xl-6 mb-3">
                                                                    <div class="form-group">
                                                                        <label>Especie <span class="text-danger">*</span></label>
                                                                        <select class="form-select form-select-solid border-secondary" name="especie_id" id="especie_id" aria-label="Select example" required="">
                                                                            <option></option>
                                                                            @foreach ($especies as $item)
                                                                                <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>

                                                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                                                    <div class="form-group">
                                                                        <label>Exportadora <span class="text-danger">*</span></label>
                                                                        <select class="form-select form-select-solid border-secondary" name="exportadora_id" id="exportadora_id" aria-label="Select example" required="">
                                                                            <option></option>
                                                                            @foreach ($exportadoras as $item)
                                                                                <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>

                                                                <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                                                                    <div class="form-group">
                                                                        <label><div>Planta <span class="text-danger">*</span></div></label>
                                                                        <select class="form-select form-select-solid border-secondary" name="planta" id="planta" aria-label="Select example" required="">
                                                                            @if ($plantasCount == 1)
                                                                                @foreach ($plantas as $item)
                                                                                    <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                                                @endforeach
                                                                                @else
                                                                                <option></option>
                                                                                @foreach ($plantas as $item)
                                                                                    <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                                                                                @endforeach
                                                                            @endif
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <br>

                                                            <div class="row">
                                                                <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                                    <div class="form-group">
                                                                        <label>Embalaje <span class="text-danger">*</span></label>
                                                                        <select class="form-select form-select-solid border-secondary" name="embalaje_id" id="embalaje" aria-label="Select example" required="">

                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                                    <div class="form-group">
                                                                        <label>Tara (Grs) <span class="text-danger">*</span></label>
                                                                        <input type="text" name="tara_gramos" id="tara_gramos" class="form-control form-control-solid SPC" placeholder="Indique peso en gramos"  required="" onkeyup="confirmPesoTara();">
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="mt-5" id="avisoPesoTara"></div>

                                                            <br>
                                                            <div class="separator separator-dotted border-secondary my-5"></div>
                                                            <div class="row">
                                                                <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                                                    <button type="submit" class="btn outline-2 mt-2" onclick="confirmForm(event)">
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

                            <!--Filtro-->
                            <div class="col-12 col-md-8 col-lg-8 col-xl-8 mb-3">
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
                                </div>
                            </div>
                        </div>
                        <br>


                        <!--Busqueda Filtro-->
                        <div class="row">
                            <div class="col-12">
                                <section style="display: none" id="SectionToggle">
                                    <form action="{{ route('controlPesos.index') }}" class="" method="GET">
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

                                            <div class="col-12 col-md-3 col-lg-3 col-xl-3 mb-1">
                                                <div class="form-group text-input">
                                                    <label>Exportadora</label>
                                                    <select class="form-select form-select-sm form-select-solid border-secondary" name="exportadora_id">
                                                        <option></option>
                                                        @foreach ($exportadoras as $item)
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
                    <br>


                    <!--Tabla-->
                    <div class="scroll-table table-responsive">
                        <table class="table table-row-bordered text-center table-hover no-wrap compact  gy-1">
                            <thead  class="text-input text-white azul-tabla fs-7">
                                <tr>
                                    <th class="text-center border px-2">ID</th>
                                    <th style="width: 5%" class="text-center border px-2"></th>
                                    <th style="width: 5%" class="text-center border px-2">Informe</th>
                                    <th style="width: 5%" class="text-center border px-2">Excel</th>
                                    <th class="text-center border px-2">Fecha</th>
                                    <th class="text-center border px-2">Turno</th>
                                    <th class="text-center border px-2">Especie</th>
                                    <th class="text-center border px-2">Expotador</th>
                                    <th class="text-center border px-2">Planta</th>
                                    <th style="width: 5%" class="text-center border"></th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach ($sellados as $item)
                                <tr>
                                    <td>{{ $item->id }}</td>

                                    <td>
                                        <a href="{{ url('ControlPesos/Embalaje', ['id' => $item->id, 'muestra' => 1 ]) }}" class="btn btn-icon btn-light-linkedin btn-sm ">
                                            <span class="svg-icon svg-icon-2">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="currentColor"/>
                                                <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="currentColor"/>
                                                </svg>
                                            </span>
                                        </a>
                                    </td>

                                    @if (Auth()->user()->rol == 'Super Admin' || Auth()->user()->rol == 'Administrador')
                                          <!--Informe-->
                                        <td>
                                            <a href="{{ route('controlPesos.informe.PDF', $item->id) }}" target="__blank">
                                                <img src="{{ asset('img/svg/pdf.png') }}" width="19px" alt="">
                                            </a>
                                        </td>

                                        <!--Excel-->
                                        <td>
                                            <form action="{{ route('controlPesos.informe.Excel', $item->id) }}" method="GET" class="Aviso-Descarga">
                                                @csrf

                                                <button style="background-color: white; border:none" type="submit">
                                                    <img src="{{ asset('img/svg/excel.png') }}" width="24px" alt="">
                                                </button>
                                            </form>
                                        </td>
                                        @else
                                          <!--Informe-->
                                        <td>
                                            <a style="cursor: pointer" onclick="Autorizacion();">
                                                <img src="{{ asset('img/svg/pdf.png') }}" width="19px" alt="">
                                            </a>
                                        </td>

                                        <!--Excel-->
                                        <td>
                                            <a style="cursor: pointer" onclick="Autorizacion();">
                                                <img src="{{ asset('img/svg/excel.png') }}" width="24px" alt="">
                                            </a>
                                        </td>
                                    @endif



                                    <td>{{ $item->fecha->format('d-m-Y') }}</td>
                                    <td>{{ $item->turno }}</td>
                                    <td>{{ $item->especie }}</td>
                                    <td>{{ $item->exportadora }}</td>
                                    <td>{{ $item->planta }}</td>

                                    <td>
                                        <!--Eliminar-->
                                        <form  method="POST" class="Registro-delete" action="{{ route('controlPesos.delete', $item->id) }}">
                                            @csrf
                                            @method('delete')
                                            <button class="btn btn-icon btn-light-youtube me-5 btn-sm">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </td>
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








@endsection


@section('js')
<!--Spinner-->
<script src="{{ asset('js/spinner.js') }}"></script>

<!--Controles Packing-->
<script src="{{ asset('js/SelectDinamic/ControlesPacking.js') }}"></script>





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




<!--ValidacionDescarga-->
@if (session('ValidacionDescarga') == 'ok')

<script>
    Swal.fire({
            text: "Lo sentimos superaste el límite permitido de descarga, para más información contacta a tu administrador del sistema",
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



<!--Autorizacion-->
<script>
    function Autorizacion(){
        Swal.fire({
            text: "Lo sentimos, no estas autorizado para esta operación",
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



<!-------------Aviso Descarga----------->
<script>

    $('.Aviso-Descarga').submit(function(e){
      e.preventDefault();

      Swal.fire({
      html: 'Es posible que por la descarga masiva de datos demore un momento, <br> <b>favor sea paciente, espere y no cierre la página</b>',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#00796b',
      cancelButtonColor: '#83151a',
      cancelButtonText:'Cancelar',
      confirmButtonText: 'Si, Continuar!'
      }).then((result) => {
      if (result.isConfirmed) {
      /**/

          this.submit();


      }
      })

    });
  </script>








@endsection

