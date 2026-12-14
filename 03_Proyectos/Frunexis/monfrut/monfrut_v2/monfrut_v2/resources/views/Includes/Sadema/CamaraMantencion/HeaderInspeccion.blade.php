<!--Nav Muestras-->
<ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-5 fw-bold mb-5">

    <li class="nav-item">
        @if (Request::url() == route('sadema.camaraMantencion.edit', $camaras->id) )
            <a class="nav-link text-active-primary fs-7 px-3 ml-2 me-6 active"  href="{{ route('sadema.camaraMantencion.edit', $camaras->id) }}">CAMARA MANTENCION</a>
            @else
            <a class="nav-link text-active-primary fs-7 px-3 ml-2 me-6" href="{{ route('sadema.camaraMantencion.edit', $camaras->id) }}">CAMARA MANTENCION</a>
        @endif
    </li>

    <li class="nav-item">
        @if (Request::url() == route('sadema.camaraMantencion.info', $camaras->id) )
            <a class="nav-link text-active-primary fs-7 px-3 ml-2 me-6 active"  href="{{ route('sadema.camaraMantencion.info', $camaras->id) }}">INFORMACION</a>
            @else
            <a class="nav-link text-active-primary fs-7 px-3 ml-2 me-6" href="{{ route('sadema.camaraMantencion.info', $camaras->id) }}">INFORMACION</a>
        @endif
    </li>

</ul>
