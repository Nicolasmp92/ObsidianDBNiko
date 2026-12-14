<!--Nav Muestras-->
<ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-5 fw-bold mb-5">

    <li class="nav-item">
        @if (Request::url() == route('aplicadores.productos.index') )
            <a class="nav-link text-active-primary fs-7 me-6 active"  href="{{ route('aplicadores.productos.index')  }}">PRODUCTOS QUIMICOS</a>
            @else
            <a class="nav-link text-active-primary fs-7 me-6" href="{{ route('aplicadores.productos.index')  }}">PRODUCTOS QUIMICOS</a>
        @endif
    </li>


    <li class="nav-item">
        @if (Request::url() == route('aplicadores.productosEspecies.index') )
            <a class="nav-link text-active-primary fs-7 me-6 active"  href="{{ route('aplicadores.productosEspecies.index')  }}">ESPECIES / PRODUCTOS</a>
            @else
            <a class="nav-link text-active-primary fs-7 me-6" href="{{ route('aplicadores.productosEspecies.index')  }}">ESPECIES / PRODUCTOS</a>
        @endif
    </li>

</ul>
