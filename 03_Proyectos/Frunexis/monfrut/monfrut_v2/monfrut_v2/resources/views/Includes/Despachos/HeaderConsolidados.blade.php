<!--Nav Muestras-->
<ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-5 fw-bold mb-5">

    <!--Crear Consolidados-->
    <li class="nav-item">
        @if (Request::url() == route('despachos.consolidados.index') )
            <a class="nav-link text-active-primary  fs-7 active"  href="{{ route('despachos.consolidados.index')  }}">CREAR CONSOLIDADO</a>
            @else
            <a class="nav-link text-active-primary  fs-7" href="{{ route('despachos.consolidados.index')  }}">CREAR CONSOLIDADO</a>
        @endif
    </li>


</ul>
<!--end::Nav-->

