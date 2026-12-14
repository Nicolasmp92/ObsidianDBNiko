<!--Nav Muestras-->
<ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-5 fw-bold mb-5">

    <li class="nav-item">
        @if (Request::url() == route('v2.Hidrocooler.edit', $hidrocooler->id) )
            <a class="nav-link text-active-primary fs-7 me-6 active"  href="{{ route('v2.Hidrocooler.edit', $hidrocooler->id)  }}">INSPECCION</a>
            @else
            <a class="nav-link text-active-primary fs-7 me-6" href="{{ route('v2.Hidrocooler.edit', $hidrocooler->id)  }}">INSPECCION</a>
        @endif
    </li>
    <li class="nav-item">
        @if (Request::url() == route('v2.Hidrocooler.info', $hidrocooler->id) )
            <a class="nav-link text-active-primary fs-7 me-6 active"  href="{{ route('v2.Hidrocooler.info', $hidrocooler->id)  }}">INFORMACIÓN</a>
            @else
            <a class="nav-link text-active-primary fs-7 me-6" href="{{ route('v2.Hidrocooler.info', $hidrocooler->id)  }}">INFORMACIÓN</a>
        @endif
    </li>

</ul>
