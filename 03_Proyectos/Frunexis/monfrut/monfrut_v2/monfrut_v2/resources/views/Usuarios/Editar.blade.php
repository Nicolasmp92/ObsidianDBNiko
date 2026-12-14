@extends('plantillas.Plataforma')
@section('content')


<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">

            <!--begin::Toolbar container-->
            <div id="kt_app_toolbar_container" class="app-container  d-flex flex-stack">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-dark fw-bold fs-4 flex-column justify-content-center my-0">EDITAR USUARIO</h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">
                            <a href="{{ route('usuarios.index') }}" class="text-muted text-hover-primary">Usuarios</a>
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
                <div class="d-flex flex-column flex-lg-row">
                    <div class="flex-column flex-lg-row-auto w-lg-250px w-xl-350px mb-10">
                        <div  class="card mb-5 mb-xl-8 no-border shadow">
                            <div class="card-body">
                                <div class="d-flex flex-center flex-column py-5">
                                    <div class="symbol symbol-100px symbol-circle mb-7">
                                        <img src="{{ asset('img/avatar/user.jpg') }}" alt="image" />
                                    </div>
                                    <a href="#" class="fs-3 text-gray-800 text-hover-primary fw-bold mb-3">{{ $usuarios->name }}</a>
                                    <div class="mb-9">
                                        <div class="badge badge-lg badge-light-primary d-inline">{{ $usuarios->rol }}</div>
                                    </div>
                                </div>

                                <!--begin::Details toggle-->
                                <div class="d-flex flex-stack fs-4 py-3">
                                    <div class="fw-bold rotate collapsible fs-7" data-bs-toggle="collapse" href="#kt_user_view_details" role="button" aria-expanded="false" aria-controls="kt_user_view_details">
                                        DETALLE DE CUENTA
                                    <span class="ms-2 rotate-180">
                                    </span>
                                </div>
                                </div>
                                <div class="separator"></div>
                                <div id="kt_user_view_details" class="collapse show">
                                    <div class="pb-5 fs-6">
                                        <div class="fw-bold mt-8 fs-8">ID DE CUENTA</div>
                                        <div class="text-gray-600">{{ $usuarios->id }}</div>
                                        <div class="fw-bold mt-7 fs-8">EMAIL</div>
                                        <div class="text-gray-600">
                                            <a href="#" class="text-gray-600 text-hover-primary">{{ $usuarios->email }}</a>
                                        </div>
                                        <div class="fw-bold mt-6 fs-8">ROL</div>
                                        <div class="text-gray-600">{{ $usuarios->rol }}</div>
                                        <div class="fw-bold mt-8 fs-8">ULTIMA ACTUALIZACION</div>
                                        <div class="text-gray-600">{{ $usuarios->updated_at }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="flex-lg-row-fluid ms-lg-15">
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="kt_user_view_overview_tab" role="tabpanel">
                                <div class="card card-flush mb-6 mb-xl-9 no-border shadow">

                                    <div class="card-body">
                                        <div class="d-flex">
                                            <span class="svg-icon svg-icon-4 svg-icon-success"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                                <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                                </svg>
                                            </span>
                                            <h5 class="fs-7 ml-3">DATOS DE USUARIO</h5>
                                        </div>
                                        <div class="separator separator-dotted border-secondary my-1"></div>
                                        <br>

                                        <div class="row">
                                            <div class="col-12 col-md-1 col-lg-1 col-xl-1"></div>
                                            <div class="col-12 col-md-10 col-lg-10 col-xl-10">
                                                <form action="{{ route('usuarios.update', $usuarios->id) }}" class="mt-2 Registro-update" method="POST">
                                                    @csrf
                                                    @method('PUT')


                                                    <div class="row">
                                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                                                            <div class="form-group text-input">
                                                                <label>Nombre</label>
                                                                <input type="text" name="name" value="{{ $usuarios->name }}" class="form-control form-control-solid border-secondary"  placeholder="Ingrese un nombre">
                                                            </div>
                                                        </div>

                                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                                                            <div class="form-group text-input">
                                                                <label>Email</label>
                                                                <input type="text" name="email" value="{{ $usuarios->email }}" class="form-control form-control-solid border-secondary"  placeholder="Correo Electrónico">
                                                            </div>
                                                        </div>


                                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                                                            <div class="fv-row mb-8" data-kt-password-meter="true">
                                                                <!--begin::Wrapper-->
                                                                <div class="mb-1">
                                                                    <!--begin::Input wrapper-->
                                                                    <div class="position-relative mb-3">
                                                                        <label>Contraseña <span class="text-danger">*</span></label>
                                                                        <input class="form-control form-control-solid border-secondary" type="password" placeholder="Password" name="password" minlength="4" autocomplete="off" required="" />
                                                                        <span class="btn btn-sm btn-icon position-absolute translate-middle top-50 end-0 me-n2" data-kt-password-meter-control="visibility">
                                                                            <i class="bi bi-eye-slash fs-2 mt-7"></i>
                                                                            <i class="bi bi-eye fs-2 d-none mt-7"></i>
                                                                        </span>
                                                                    </div>

                                                                    <!--end::Input wrapper-->
                                                                    <!--begin::Meter-->
                                                                    <div class="d-flex align-items-center mb-3" data-kt-password-meter-control="highlight">
                                                                        <div class="flex-grow-1 bg-secondary bg-active-success rounded h-5px me-2"></div>
                                                                        <div class="flex-grow-1 bg-secondary bg-active-success rounded h-5px me-2"></div>
                                                                        <div class="flex-grow-1 bg-secondary bg-active-success rounded h-5px me-2"></div>
                                                                        <div class="flex-grow-1 bg-secondary bg-active-success rounded h-5px"></div>
                                                                    </div>
                                                                    <!--end::Meter-->
                                                                </div>

                                                                <!--end::Wrapper-->
                                                                <!--begin::Hint-->
                                                                <div class="text-muted">La contraseña debe ser igual o mayor a 5 caracteres.</div>
                                                                <!--end::Hint-->
                                                            </div>
                                                        </div>
                                                    </div>


                                                    <div class="row">
                                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6">
                                                            <div class="form-group text-input">
                                                                <label>Rol <span class="text-danger">*</span></label>
                                                                <select class="form-select form-select-solid border-secondary" name="rol" aria-label="Select example" required="">
                                                                    <option value="{{ $usuarios->rol }}">{{ $usuarios->rol }}</option>
                                                                    @foreach ($roles as $item)
                                                                        @if ($item->rol != $usuarios->rol)
                                                                            <option value="{{ $item->rol }}">{{ $item->rol }}</option>
                                                                        @endif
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

                                                    <div class="separator separator-dotted border-secondary my-3"></div>
                                                    <div class="row">
                                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                                            <button type="submit" class="btn outline-2 mt-2">
                                                                Actualizar <i class="fa-solid fa-floppy-disk ml-1"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <br>
                                                </form>
                                            </div>
                                            <div class="col-12 col-md-1 col-lg-1 col-xl-1"></div>
                                        </div>
                                    </div>
                                </div>
                                <!--end::Tasks-->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
</div>

















@endsection

@section('js')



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





<!--Eliminar Toast-->
<script>
    $('.Toast-eliminar').submit(function(g){
         g.preventDefault();

       this.submit();
       });

</script>

@if (session('Eliminar-toast') == 'ok')
<script>
    toastr.error('Registro eliminado exitisamente!', 'Eliminado!', { "closeButton": true });
</script>

@endif




<!--Validacion-->
@if (session('Validacion') == 'ok')

<script>
    Swal.fire({
            text: "Lo sentimos este registro ya se encuentra en uso, intenta con otro",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
                confirmButton: "btn  btn-danger"

            }

        });

</script>

@endif



@endsection

