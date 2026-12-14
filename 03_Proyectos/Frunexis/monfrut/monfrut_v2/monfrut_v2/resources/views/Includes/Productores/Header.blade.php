<section>
    <div class="card no-border shadow">
        <div class="card-body">
            <div class="row">
                <div class="col-12 col-md-8 col-lg-8 col-xl-8 mb-3">
                    <ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-5 fw-bold">

                    <!--CAMPOS/PREDIOS-->
                    <li class="nav-item">
                        @if (Request::url() == route('productores.campos.index', $productores->id))
                            <a class="nav-link text-active-primary fs-7 active" href="{{ route('productores.campos.index', $productores->id) }}">CAMPOS/PREDIOS</a>
                            @else
                            <a class="nav-link text-active-primary fs-7" href="{{ route('productores.campos.index', $productores->id) }}">CAMPOS/PREDIOS</a>
                        @endif
                    </li>

                     <!--ESPECIES/VARIEDADES-->
                     <li class="nav-item">
                        @if (Request::url() == route('productores.especieVariedad', $productores->id))
                            <a class="nav-link text-active-primary fs-7 active" href="{{ route('productores.especieVariedad', $productores->id) }}">ESPECIES/VARIEDADES</a>
                            @else
                            <a class="nav-link text-active-primary fs-7" href="{{ route('productores.especieVariedad', $productores->id) }}">ESPECIES/VARIEDADES</a>
                        @endif
                    </li>


                    <!--EMAILS-->
                    <li class="nav-item">
                        @if (Request::url() == route('productores.emails', $productores->id))
                            <a class="nav-link text-active-primary fs-7 active" href="{{ route('productores.emails', $productores->id) }}">EMAILS</a>
                            @else
                            <a class="nav-link text-active-primary fs-7" href="{{ route('productores.emails', $productores->id) }}">EMAILS</a>
                        @endif
                    </li>

                    </ul>
                </div>

                <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-3 d-flex justify-content-end d-flex align-items-center">
                    <button class="btn btn-outline btn-outline-dashed btn-outline-primary btn-active-light-primary btn-sm" id="updateRazonSocial{{ $productores->id }}">
                        Editar Productor
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>







