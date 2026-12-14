<!--Nav Muestras-->
<ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-5 fw-bold mb-5">

    <!--Información-->
    <li class="nav-item">
        @if (Request::url() == route('despachos.consolidados.edit', $despachos->id) )
            <a class="nav-link text-active-primary  fs-7 active"  href="{{ route('despachos.consolidados.edit', $despachos->id)  }}">INFORMACION</a>
            @else
            <a class="nav-link text-active-primary  fs-7" href="{{ route('despachos.consolidados.edit', $despachos->id)  }}">INFORMACION</a>
        @endif
    </li>

    <!--Plano Estiba-->
    <li class="nav-item">
        @if (Request::url() == route('despachos.planoEstiba', $despachos->id) )
            <a class="nav-link text-active-primary  fs-7 active"  href="{{ route('despachos.planoEstiba', $despachos->id)  }}">PLANO ESTIBA</a>
            @else
            <a class="nav-link text-active-primary  fs-7" href="{{ route('despachos.planoEstiba', $despachos->id)  }}">PLANO ESTIBA</a>
        @endif
    </li>

    <!--Imágenes-->
    <li class="nav-item">
        @if (Request::url() == route('despachos.imagenes', $despachos->id) )
            <a class="nav-link text-active-primary  fs-7 active"  href="{{ route('despachos.imagenes', $despachos->id)  }}">IMAGENES</a>
            @else
            <a class="nav-link text-active-primary  fs-7" href="{{ route('despachos.imagenes', $despachos->id)  }}">IMAGENES</a>
        @endif
    </li>

</ul>
<!--end::Nav-->

