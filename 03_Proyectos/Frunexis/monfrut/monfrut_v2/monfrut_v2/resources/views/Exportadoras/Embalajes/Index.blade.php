@extends('plantillas.Plataforma')
@section('content')



<style>
    .widht-cajon{
        padding-left: 10%;
        padding-right: 10%
    }


    @media(max-width: 920px) {
        .widht-cajon{
        padding-left: 5%;
        padding-right: 5%


      }


    }



    @media(max-width: 520px) {
        .widht-cajon{
        padding-left: 2%;
        padding-right: 2%
       }


    }

</style>









<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">


            <!--begin::Toolbar container-->

            <div id="kt_app_toolbar_container" class="app-container  d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">EMBALAJES | {{ $exportadoras->nombre }}</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('exportadoras') }}" class="text-muted text-hover-primary">Exportadoras</a>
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


                 <!--Info Exportadora-->
                 @include('Includes.Exportadoras.Header')


               <!--Tabla-->
               <section class="mt-3">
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

                                    <!--Modal-->
                                    <div class="col-12 col-md-8 col-lg-8 col-xl-8">
                                        <div class="card-toolbar">
                                            <div class="d-flex justify-content-end">
                                                <button type="button" class="btn outline-2 no-border" data-bs-toggle="modal" data-bs-target="#agregarEmbalaje">
                                                    Agregar Embalaje
                                                </button>

                                                <!--Modal-->
                                                <div class="modal fade" tabindex="-1" id="agregarEmbalaje">
                                                    <div class="modal-dialog modal-lg">
                                                        <div class="modal-content no-border">
                                                            <div style="height: 60px" class="modal-header no-border azul-tabla">
                                                                <h3 style="font-size: 12px" class="modal-title text-white">AGREGAR NUEVO EMBALAJE</h3>
                                                                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                                                    <i class="fa-solid fa-xmark"></i>
                                                                </div>
                                                            </div>


                                                            <div class="modal-body">


                                                                <!--Logo-->
                                                                @include('Includes.ImagenLogo')


                                                                <form action="{{ route('exportadoras.embalajesSave', $exportadoras->id) }}" class="mt-2 Registro-guardar" method="POST">
                                                                    @csrf


                                                                    <div class="row">
                                                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                                                            <div class="form-group">
                                                                                <label>Embalaje <span class="text-danger">*</span></label>
                                                                                <input type="text" name="embalaje" class="form-control form-control-solid border border-secondary text-uppercase" required="">
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                                                            <div class="form-group">
                                                                                <label>Envase</label>
                                                                                <input type="text" name="envase" class="form-control form-control-solid border border-secondary text-uppercase">
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                                                            <div class="form-group">
                                                                                <label>Etiqueta <span class="text-danger">*</span></label>
                                                                                <input type="text" name="etiqueta" class="form-control form-control-solid border border-secondary text-uppercase" required="">
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                                                            <div class="form-group">
                                                                                <label>Tipo <span class="text-danger">*</span></label>
                                                                                <select class="form-select form-select-solid border-secondary" name="tipo" aria-label="Select example" required="">
                                                                                    <option></option>
                                                                                    <option value="EXPORTACION">EXPORTACION</option>
                                                                                    <option value="MERCADO INTERNO">MERCADO INTERNO</option>
                                                                                </select>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                                                            <div class="form-group">
                                                                                <label>Categoría <span class="text-danger">*</span></label>
                                                                                <select class="form-select form-select-solid border-secondary" name="categoria" aria-label="Select example" required="">
                                                                                    <option></option>
                                                                                    <option value="CAT-1">CAT-1</option>
                                                                                    <option value="CAT-2">CAT-2</option>
                                                                                </select>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                                                            <div class="form-group">
                                                                                <label>Peso STD (GRS)</label>
                                                                                <input type="text" name="peso_std" id="peso_std" inputmode="numeric" class="form-control form-control-solid text-uppercase SPC" onkeyup="confirmPesoSTD();">
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                                                            <div class="form-group">
                                                                                <label>Especie <span class="text-danger">*</span></label>
                                                                                <select class="form-select form-select-solid border-secondary" name="especie_id" aria-label="Select example" required="">
                                                                                    <option></option>
                                                                                    @foreach ($especies as $item)
                                                                                        <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                                                                    @endforeach
                                                                                </select>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                                                            <div class="form-group">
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

                                                                    <div class="mt-5" id="avisoPesoSTD"></div>
                                                                    <br>

                                                                    <div class="separator separator-dotted border-secondary my-5"></div>
                                                                    <div class="row">
                                                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                                                            <button type="submit" class="btn outline-2 mt-2" onclick="confirmForm(event);">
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



                            <div class="table-responsive">
                                <table  id="Generic" class="table table-row-bordered text-center table-hover nowrap compact  gy-1">
                                    <thead  class="text-white azul-tabla">
                                        <tr class="fw-bold fs-7 text-gray-800">
                                            <th class="text-center text-white border">Embalaje</th>
                                            <th class="text-center text-white border">Envase</th>
                                            <th class="text-center text-white border">Etiqueta</th>
                                            <th class="text-center text-white border">Tipo</th>
                                            <th class="text-center text-white border">CAT</th>
                                            <th class="text-center text-white border">Peso STD (Grs)</th>
                                            <th class="text-center text-white border">Especie</th>
                                            <th class="text-center text-white border">Estado</th>
                                            <th class="text-center text-white border" style="width: 10%">Acciones</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        @foreach ($embalajes as $item)
                                            <tr>
                                                <td>{{ $item->embalaje }}</td>
                                                <td>{{ $item->envase }}</td>
                                                <td>{{ $item->etiqueta }}</td>
                                                <td>{{ $item->tipo }}</td>
                                                <td>{{ $item->categoria }}</td>
                                                <td>{{ $item->peso_std }}</td>
                                                <td>{{ $item->Especie->nombre }}</td>

                                                <td>
                                                    @if ($item->estado == 'Activo')
                                                        <span class="badge badge-success badge-sm">{{ $item->estado }}</span>
                                                        @else
                                                        <span class="badge badge-warning badge-sm">{{ $item->estado }}</span>
                                                    @endif
                                                </td>


                                                <!--Acciones-->
                                                <td>
                                                    <div class="d-flex justify-content-center">
                                                        <a href="{{ route('exportadoras.embalajesEdit', $item->id) }}">
                                                            <button class="btn btn-icon btn-light-linkedin btn-sm mr-2">
                                                                <span class="svg-icon svg-icon-2">
                                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="currentColor"/>
                                                                    <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="currentColor"/>
                                                                    </svg>
                                                                </span>
                                                            </button>
                                                        </a>


                                                         <!--Eliminar-->
                                                         @if(auth()->user()->rol == 'Super Admin')
                                                            <form  method="POST" class="Registro-delete" action="{{ route('exportadoras.embalajesDelete', $item->id) }}">
                                                                @csrf
                                                                @method('delete')
                                                                <button class="btn btn-icon btn-light-youtube btn-sm">
                                                                    <i class="fa-solid fa-trash-can"></i>
                                                                </button>
                                                            </form>
                                                            @else
                                                            <button class="btn btn-icon btn-light-youtube btn-sm" onclick="Eliminar();">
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

                            <!--Pagination-->
                            {{-- <section class="d-flex justify-content-end mt-3">
                                <div class="row">
                                    <ul class="pagination pagination-circle">
                                        {{ $embalajes->withQueryString()->links() }}
                                    </ul>
                                </div>
                            </section>
                            <br> --}}


                        </div>
                    </div>
               </section>
            </div>
        </div>


        <!--Ventana Update-->
        @include('Includes.Exportadoras.VentanaUpdate')





    </div>

</div>

















@endsection



@section('js')



<!--Input Mask-->

<script src="{{ asset('js/tiposInputMask.js') }}"></script>

<!--Spinner-->

<script src="{{ asset('js/spinner.js') }}"></script>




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






<!--Editar-->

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







<!--ValidacionEmailCount-->

@if (session('ValidacionEmailCount') == 'ok')



<script>

    Swal.fire({

            text: "Lo sentimos este embalaje ya se encuentra registrado, intenta con otro",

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

            text: "Lo sentimos el email ingresado ya se encuentra registrado",

            icon: "error",

            buttonsStyling: false,

            confirmButtonText: "Ok, Salir!",

            customClass: {

            confirmButton: "btn  btn-danger"

            }

        });

</script>

@endif









<!--Validación eliminar-->

<script>

    function Eliminar(){

        Swal.fire({

            text: "Lo sentimos no estas autorizado para esta operación",

            icon: "error",

            buttonsStyling: false,

            confirmButtonText: "Ok, Salir!",

            customClass: {

            confirmButton: "btn  btn-danger"

            }

        });

    }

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

