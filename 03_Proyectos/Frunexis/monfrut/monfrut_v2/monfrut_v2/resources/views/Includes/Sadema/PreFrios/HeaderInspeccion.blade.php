<!--Nav Muestras-->
<ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-5 fw-bold mb-5">

    <li class="nav-item">
        @if (Request::url() == route('sadema.preFrios.edit', $preFrios->id) )
            <a class="nav-link text-active-primary fs-7 px-3 ml-2 me-6 active"  href="{{ route('sadema.preFrios.edit', $preFrios->id) }}">INSPECCION PRE FRIO</a>
            @else
            <a class="nav-link text-active-primary fs-7 px-3 ml-2 me-6" href="{{ route('sadema.preFrios.edit', $preFrios->id) }}">INSPECCION PRE FRIO</a>
        @endif
    </li>

    <li class="nav-item">
        @if (Request::url() == route('sadema.preFrios.muestras.transitorios', $preFrios->id) )
            <a class="nav-link text-active-primary fs-7 px-3 ml-2 me-6 active"  href="{{ route('sadema.preFrios.muestras.transitorios', $preFrios->id) }}">TRANSITORIOS</a>
            @else
            <a class="nav-link text-active-primary fs-7 px-3 ml-2 me-6" href="{{ route('sadema.preFrios.muestras.transitorios', $preFrios->id) }}">TRANSITORIOS</a>
        @endif
    </li>

    <li class="nav-item">
        @if (Request::url() == route('sadema.preFrios.info', $preFrios->id) )
            <a class="nav-link text-active-primary fs-7 px-3 ml-2 me-6 active"  href="{{ route('sadema.preFrios.info', $preFrios->id) }}">INFORMACION</a>
            @else
            <a class="nav-link text-active-primary fs-7 px-3 ml-2 me-6" href="{{ route('sadema.preFrios.info', $preFrios->id) }}">INFORMACION</a>
        @endif
    </li>

</ul>
