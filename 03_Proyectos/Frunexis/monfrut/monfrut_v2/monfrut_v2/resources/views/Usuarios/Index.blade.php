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
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">USUARIOS EN SISTEMA</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('home') }}" class="text-muted text-hover-primary">Home</a>
                        </li>
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-400 w-5px h-2px"></span>
                        </li>
                        <li class="breadcrumb-item text-muted">Usuarios</li>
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

                        <section>
                            <div class="row">
                                <!--Buscador tabla-->
                                <div class="col-12 col-md-5 col-lg-4 col-xl-4">
                                    <form action="{{ route('usuarios.index') }}" class="" method="GET">
                                            @csrf
                                            <div class="row">
                                                <div class="col-10 col-md-10 col-lg-10 col-xl-10">
                                                    <div class="form-group text-input">
                                                        <select class="form-select form-select-solid border border-secondary" name="usuario_id" data-placeholder="Buscar Usuario" data-control="select2" data-allow-clear="true">
                                                            <option></option>
                                                            @foreach ($usuariosList as $item)
                                                                <option value="{{ $item->id }}">{{ $item->name }} | {{ $item->email }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-2 col-md-2 col-lg-2 col-xl-2">
                                                    <div class="form-group">
                                                    <button type="submit" class="btn btn-icon btn-light-linkedin me-5">
                                                            <span class="svg-icon svg-icon-2x">
                                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path d="M21.7 18.9L18.6 15.8C17.9 16.9 16.9 17.9 15.8 18.6L18.9 21.7C19.3 22.1 19.9 22.1 20.3 21.7L21.7 20.3C22.1 19.9 22.1 19.3 21.7 18.9Z" fill="currentColor"/>
                                                                <path opacity="0.3" d="M11 20C6 20 2 16 2 11C2 6 6 2 11 2C16 2 20 6 20 11C20 16 16 20 11 20ZM11 4C7.1 4 4 7.1 4 11C4 14.9 7.1 18 11 18C14.9 18 18 14.9 18 11C18 7.1 14.9 4 11 4ZM8 11C8 9.3 9.3 8 11 8C11.6 8 12 7.6 12 7C12 6.4 11.6 6 11 6C8.2 6 6 8.2 6 11C6 11.6 6.4 12 7 12C7.6 12 8 11.6 8 11Z" fill="currentColor"/>
                                                                </svg>
                                                            </span>
                                                    </button>
                                                    </div>
                                                </div>
                                            </div>
                                    </form>
                               </div>

                               <!--Modal-->
                                <div class="col-12 col-md-7 col-lg-8 col-xl-8  d-flex justify-content-end">
                                        <div class="card-toolbar">
                                            <div>
                                                <button type="button" class="btn outline-2 no-border" data-bs-toggle="modal" data-bs-target="#kt_modal_1">
                                                    Agregar Usuario
                                                </button>

                                                <!--Modal-->
                                                <div class="modal fade" tabindex="-1" id="kt_modal_1">
                                                    <div class="modal-dialog modal-lg">
                                                        <div class="modal-content no-border">
                                                            <div style="height: 60px" class="modal-header no-border azul-tabla">
                                                                <h3 style="font-size: 12px" class="modal-title text-white">CREAR NUEVO USUARIO</h3>
                                                                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                                                    <i class="fa-solid fa-xmark"></i>
                                                                </div>
                                                            </div>

                                                            <div class="modal-body">

                                                                <!--Logo-->
                                                                @include('Includes.ImagenLogo')


                                                                <form action="{{ route('usuarios.guardar') }}" class="mt-2 Registro-guardar" method="POST">
                                                                    @csrf

                                                                    <div class="row">
                                                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                                                                            <div class="form-group text-input">
                                                                                <label>Nombre <span class="text-danger">*</span></label>
                                                                                <input type="text" name="name" class="form-control form-control-solid border-secondary"  placeholder="Ingrese un nombre" required="">
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                                                                            <div class="form-group text-input">
                                                                                <label>Email <span class="text-danger">*</span></label>
                                                                                <input type="text" name="email" class="form-control form-control-solid border-secondary"  placeholder="Correo Electrónico" required="">
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                                                                            <div class="fv-row mb-8" data-kt-password-meter="true">
                                                                                <div class="mb-1">
                                                                                    <div class="position-relative mb-3">
                                                                                        <label>Contraseña <span class="text-danger">*</span></label>
                                                                                        <input class="form-control form-control-solid border-secondary" type="password" placeholder="Password" name="password" minlength="4" autocomplete="off" required="" />
                                                                                        <span class="btn btn-sm btn-icon position-absolute translate-middle top-50 end-0 me-n2" data-kt-password-meter-control="visibility">
                                                                                            <i style="padding-top:20px" class="bi bi-eye-slash fs-2"></i>
                                                                                            <i style="padding-top:20px" class="bi bi-eye fs-2 d-none"></i>
                                                                                        </span>
                                                                                    </div>

                                                                                    <div class="d-flex align-items-center mb-3" data-kt-password-meter-control="highlight">
                                                                                        <div class="flex-grow-1 bg-secondary bg-active-success rounded h-5px me-2"></div>
                                                                                        <div class="flex-grow-1 bg-secondary bg-active-success rounded h-5px me-2"></div>
                                                                                        <div class="flex-grow-1 bg-secondary bg-active-success rounded h-5px me-2"></div>
                                                                                        <div class="flex-grow-1 bg-secondary bg-active-success rounded h-5px"></div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="text-muted">La contraseña debe ser igaul o mayor a 5 caracteres.</div>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row">
                                                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                                            <div class="form-group text-input">
                                                                                <label>Rol <span class="text-danger">*</span></label>
                                                                                <select class="form-select form-select-solid border-secondary" name="rol" id="rol" aria-label="Select example" required="">
                                                                                    <option></option>
                                                                                   @foreach ($roles as $item)
                                                                                        <option value="{{ $item->rol }}">{{ $item->rol }}</option>
                                                                                   @endforeach
                                                                                </select>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                                            <div class="form-group text-input">
                                                                                <label>Desea notificar vía email? <span class="text-danger">*</span></label>
                                                                                <select class="form-select form-select-solid border-secondary" name="notificar" aria-label="Select example" required="">
                                                                                    <option></option>
                                                                                    <option value="Si">Si</option>
                                                                                    <option value="No">No</option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <br>

                                                                    <div class="separator separator-dotted border-secondary my-5"></div>
                                                                    <div class="row">
                                                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                                                            <button type="submit" class="btn outline-2 mt-2">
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


                        <div class="table-responsive">
                            <table class="table table-hover table-row-dashed gy-2">
                                <thead style="border-bottom: 2px solid #1e1e2d">
                                    <tr class="fw-bold fs-6 text-gray-800">
                                        <th class="text-center">ID</th>
                                        <th></th>
                                        <th>Nombre</th>
                                        <th>Email</th>
                                        <th>Rol</th>
                                        <th>Creado en</th>
                                        <th class="text-center">Acciones</th>
                                    </tr>
                                </thead>

                                <tbody>
                                   @foreach ($usuarios as $item)
                                    <tr class="fs-7">
                                        <td class="text-center">{{ $item->id }}</td>

                                        <td>
                                            <img src="{{ asset('img/logo/logoSmallSF.png') }}" width="40px" alt="">
                                        </td>


                                        <td class="pl-2">
                                            <!--begin:: Avatar -->
                                            <a href="#" class="symbol symbol-40px symbol-circle d-flex" data-bs-toggle="modal" data-bs-target="#kt_modal_view_users">
                                                <span  class="symbol-label bg-light text-inverse-light fs-8 fw-bold text-uppercase border border-dark"  data-bs-toggle="tooltip" data-bs-trigger="hover" title="{{ $item->name }}">{{ Str::of($item->name)->substr(0, 2) }}</span>
                                                <div style="padding-left: 15px" class="d-flex flex-column">
                                                    <h5 class="fs-6">{{ $item->name }}</h5>
                                                    {{-- <span>{{ $item->email }}</span> --}}
                                                </div>
                                            </a>
                                        </td>

                                        <td>{{ $item->email }}</td>

                                        <td class="text-left">
                                            @if ($item->rol == 'Super Admin')
                                                <span style="padding:6px" class="badge badge-outline badge-primary border-dashed badge-md me-auto">{{ $item->rol }}</span>
                                               @else
                                               <span style="padding:6px" class="badge badge-outline badge-success border-dashed badge-md me-auto">{{ $item->rol }}</span>
                                            @endif
                                        </td>

                                        <td>{{ $item->created_at }}</td>

                                        <td>
                                            <div class="d-flex justify-content-center">
                                                <!--Editar-->
                                                <a href="{{ route('usuarios.editar', $item->id) }}" class="btn btn-icon btn-light-linkedin me-5 btn-sm">
                                                    <span class="svg-icon svg-icon-2">
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="currentColor"/>
                                                        <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="currentColor"/>
                                                        </svg>
                                                    </span>
                                                </a>


                                                <!--Eliminar-->
                                                @if (auth()->user()->rol == 'Super Admin')
                                                    <div class="d-flex">
                                                        <!--Eliminar-->
                                                        <form  method="POST" class="Registro-delete" action="{{ route('usuarios.delete', $item->id) }}">
                                                            @csrf
                                                            @method('delete')
                                                            <button class="btn btn-icon btn-light-youtube me-5 btn-sm">
                                                                <i class="fa-solid fa-trash-can"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                    @else

                                                    <div class="d-flex">
                                                        <!--Validación-->
                                                        <button class="btn btn-icon btn-light-youtube me-5 btn-sm" onclick="Eliminar()">
                                                            <i class="fa-solid fa-trash-can"></i>
                                                        </button>
                                                    </div>
                                               @endif
                                            </div>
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
                                    {{ $usuarios->withQueryString()->links() }}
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



<!--Required Rol-->
<script>

    $(document).ready(function() {
        $('#rol').on('change', function() {
            var rol = $(this).val();

            if (rol == 'Productor') {
                $('#productor_id').prop('required', true);
                $('#productor_id').prop('disabled', false);
                $('#productorCliente').show(400);

            } else {

                $('#productor_id').prop('required', false);
                $('#productor_id').prop('disabled', 'disabled');
                $('#productor_id').empty();
                $('#productorCliente').hide(400);

            }

        });

    });
</script>





<script>
    let nuevo = function() {
    $("<section/>").insertBefore("[name='enviar']")
        .append($(".inputs").html())
        .find("a")
        .attr("onclick", "eliminar(this)")
        .html("<i class='fa-solid fa-trash-can white'></i>");
        }

        let eliminar = function(obj) {
            $(obj).closest("section").remove();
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
    toastr.success('Usuario creado exitosamente!', 'Guardado!', { "closeButton": true });
</script>

@endif




<!--Validacion email-->
@if (session('Validacion') == 'ok')

<script>
    Swal.fire({
            text: "Lo sentimos este email ya se encuentra en uso, intenta con otro",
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

    title: 'Esta seguro de eliminar este usuario?',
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

