<ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-5 fw-bold mb-5">

    <li class="nav-item">
        @if (Request::url() == route('manzana.procesos.consolidados.resumen') )
            <a class="nav-link text-active-primary fs-7 me-6 active"  href="{{ route('manzana.procesos.consolidados.resumen')  }}">PROCESOS</a>
            @else
            <a class="nav-link text-active-primary fs-7 me-6" href="{{ route('manzana.procesos.consolidados.resumen')  }}">PROCESOS</a>
        @endif
    </li>

    <li class="nav-item">
        @if (Request::url() == route('manzana.procesos.consolidados.descartes') )
            <a class="nav-link text-active-primary fs-7 me-6 active"  href="{{ route('manzana.procesos.consolidados.descartes')  }}">DESCARTE</a>
            @else
            <a class="nav-link text-active-primary fs-7 me-6" href="{{ route('manzana.procesos.consolidados.descartes')  }}">DESCARTE</a>
        @endif
    </li>
</ul>
