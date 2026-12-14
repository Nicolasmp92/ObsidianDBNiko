<!--Nav Muestras-->
<ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-5 fw-bold mb-5">

    <li class="nav-item">
        @if (Request::url() == route('aplicadores.quimicosPozo.edit', $quimicosPozos->id) )
            <a class="nav-link text-active-primary fs-7 px-3 ml-2 me-6 active"  href="{{ route('aplicadores.quimicosPozo.edit', $quimicosPozos->id) }}">QUIMICOS EN POZO</a>
            @else
            <a class="nav-link text-active-primary fs-7 px-3 ml-2 me-6" href="{{ route('aplicadores.quimicosPozo.edit', $quimicosPozos->id) }}">QUIMICOS EN POZO</a>
        @endif
    </li>


    <li class="nav-item">
        @if (Request::url() == route('aplicadores.quimicosPozo.info', $quimicosPozos->id) )
            <a class="nav-link text-active-primary fs-7 px-3 ml-2 me-6 active"  href="{{ route('aplicadores.quimicosPozo.info', $quimicosPozos->id) }}">INFORMACION</a>
            @else
            <a class="nav-link text-active-primary fs-7 px-3 ml-2 me-6" href="{{ route('aplicadores.quimicosPozo.info', $quimicosPozos->id) }}">INFORMACION</a>
        @endif
    </li>

</ul>
