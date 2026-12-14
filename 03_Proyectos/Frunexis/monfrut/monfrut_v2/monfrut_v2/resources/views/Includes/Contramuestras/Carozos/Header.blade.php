<!--Nav Muestras-->
<ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fw-bold mb-5">

    <!--Contramuestra-->
    <li class="nav-item">
        @if (Request::url() == route('contramuestras.carozos.edit', $contramuestras->id) )
            <a class="nav-link text-active-primary fs-6 me-6 active"  href="{{ route('contramuestras.carozos.edit', $contramuestras->id)  }}">CONTRAMUESTRA</a>
            @else
            <a class="nav-link text-active-primary fs-6 me-6" href="{{ route('contramuestras.carozos.edit', $contramuestras->id)  }}">CONTRAMUESTRA</a>
        @endif
    </li>

    <!--Información-->
    <li class="nav-item">
        @if (Request::url() == route('contramuestras.carozos.info', $contramuestras->id) )
            <a class="nav-link text-active-primary fs-6 me-6 active"  href="{{ route('contramuestras.carozos.info', $contramuestras->id)  }}">INFORMACIÓN</a>
            @else
            <a class="nav-link text-active-primary fs-6 me-6" href="{{ route('contramuestras.carozos.info', $contramuestras->id)  }}">INFORMACIÓN</a>
        @endif
    </li>

</ul>
<!--end::Nav-->
