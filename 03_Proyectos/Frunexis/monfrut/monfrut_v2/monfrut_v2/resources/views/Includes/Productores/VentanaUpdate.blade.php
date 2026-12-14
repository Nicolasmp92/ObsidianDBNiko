<section>
    <div id="kt_drawer_example_dismiss" class="row bg-white widht-cajon" data-kt-drawer="true" data-kt-drawer-activate="true"
    data-kt-drawer-toggle="#updateRazonSocial{{ $productores->id }}"
    data-kt-drawer-close="#kt_drawer_example_dismiss_close"
    data-kt-drawer-overlay="true"
    data-kt-drawer-width="{default:'98%', 'md': '95%', 'lg': '90%', 'xl': '90%'}"
    data-kt-drawer-direction="start">

    <!--Form Razon Social-->
    <form action="{{ route('productores.update', $productores->id) }}" class="mt-10 Registro-update" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-4 d-flex align-items-center">
                <h5 class="fs-7">ACTUALIZAR PRODUCTOR</h5>
            </div>
            <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-4 d-flex justify-content-end">
                <a class="btn btn-outline btn-outline-dashed btn-outline-danger btn-active-light-danger btn-sm d-flex align-items-center" data-kt-drawer-dismiss="true">
                    Cerrar Ventana <i class="fa-solid fa-xmark ml-2"></i>
                </a>
            </div>
        </div>
        <div class="separator separator-dotted border-secondary my-1"></div>
        <br>
        <br>

        <div class="row">
            <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-2">
                <div class="form-group">
                    <label>Exportadora <span class="text-danger">*</span></label>
                    <select class="form-select form-select-solid border-secondary" name="exportadora_id" aria-label="Select example" required="">
                        <option value="{{ $productores->exportadora_id }}">{{ $productores->Exportadora->nombre }}</option>
                        @foreach ($exportadoras as $item)
                            @if ($item->id != $productores->exportadora_id)
                                <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-2">
                <div class="form-group">
                    <label>Razón Social <span class="text-danger">*</span></label>
                    <input type="text" name="razon_social" value="{{ $productores->razon_social }}" class="form-control form-control-solid border border-secondary text-uppercase"  required="">
                </div>
            </div>

            <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-2">
                <div class="form-group">
                    <label>RUT <span class="text-danger">*</span></label>
                    <input type="text" name="rut" id="rut_empresa" value="{{ $productores->rut }}" class="form-control form-control-solid border border-secondary">
                </div>
            </div>

            <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-2">
                <div class="form-group">
                    <label>Dirección</label>
                    <input type="text" name="direccion" value="{{ $productores->direccion }}" class="form-control form-control-solid border border-secondary text-uppercase">
                </div>
            </div>

            <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-2">
                <div class="form-group">
                    <label>Comuna</label>
                    <input type="text" name="comuna" value="{{ $productores->comuna }}" class="form-control form-control-solid border border-secondary text-uppercase">
                </div>
            </div>

            <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-2">
                <div class="form-group">
                    <label>Provincia</label>
                    <input type="text" name="provincia" value="{{ $productores->provincia }}" class="form-control form-control-solid border border-secondary text-uppercase">
                </div>
            </div>

            <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-2">
                <div class="form-group">
                    <label>Región</label>
                    <select class="form-select form-select-solid border-secondary" name="region" aria-label="Select example">
                        <option value="{{ $productores->region }}">{{ $productores->region }}</option>
                        @foreach ($regiones as $item)
                            @if ($item->nombre != $productores->region)
                                <option value="{{ $item->nombre }}">{{ $item->nombre }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-2">
                <div class="form-group">
                    <label>Nombre Contacto</label>
                    <input type="text" name="persona_contacto" value="{{ $productores->persona_contacto }}" class="form-control form-control-solid border border-secondary text-uppercase">
                </div>
            </div>

            <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-2">
                <div class="form-group">
                    <label>Teléfono Contacto</label>
                    <input type="text" name="telefono_contacto" value="{{ $productores->telefono_contacto }}" inputmode="numeric" class="form-control form-control-solid border border-secondary SPC">
                </div>
            </div>

            <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-2">
                <div class="form-group">
                    <label>Email Contacto</label>
                    <input type="email" name="email_contacto" value="{{ $productores->email_contacto }}" class="form-control form-control-solid border border-secondary">
                </div>
            </div>

            <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-2">
                <div class="form-group">
                    <label>Nota Segregación <span class="text-danger">*</span></label>
                    <select class="form-select form-select-solid border-secondary" name="nota_segregacion" aria-label="Select example" required="">
                        <option value="SI" @if ($productores->nota_segregacion  == "SI") { Selected } @endif>SI</option>
                        <option value="NO" @if ($productores->nota_segregacion  == "NO") { Selected } @endif>NO</option>
                    </select>
                </div>
            </div>

            <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-2">
                <div class="form-group">
                    <label>Estado <span class="text-danger">*</span></label>
                    <select class="form-select form-select-solid border-secondary" name="estado" aria-label="Select example" required="">
                        <option value="{{ $productores->estado }}">{{ $productores->estado }}</option>
                        @foreach ($estados as $item)
                            @if ($item->estado != $productores->estado)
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
                <button type="submit" class="btn outline-2 mt-2">
                    Actualizar <i class="fa-solid fa-floppy-disk ml-1"></i>
                </button>
            </div>
        </div>
        <br>
        <br>
        <br>
    </form>
    </div>
</section>
