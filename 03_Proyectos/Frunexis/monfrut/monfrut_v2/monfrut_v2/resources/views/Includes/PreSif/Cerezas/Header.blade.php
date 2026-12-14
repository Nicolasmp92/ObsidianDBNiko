<ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-5 fw-bold mb-5">

    <li class="nav-item">
        @if (Request::url() == route('preSif.cerezas.index') )
            <a class="nav-link text-active-primary fs-7 active"  href="{{ route('preSif.cerezas.index')  }}">LOTES RECEPCION</a>
            @else
            <a class="nav-link text-active-primary fs-7" href="{{ route('preSif.cerezas.index')  }}">LOTES RECEPCION</a>
        @endif
    </li>

    <li class="nav-item">
        @if (Request::url() == route('preSif.cerezas.registros') )
            <a class="nav-link text-active-primary fs-7 active"  href="{{ route('preSif.cerezas.registros')  }}">LOTES CREADOS</a>
            @else
            <a class="nav-link text-active-primary fs-7" href="{{ route('preSif.cerezas.registros')  }}">LOTES CREADOS</a>
        @endif
    </li>

</ul>
