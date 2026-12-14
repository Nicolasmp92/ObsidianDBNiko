<!--Nav Muestras-->
<ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-5 fw-bold mb-5">

    <li class="nav-item">
        @if (Request::url() == route('aplicadores.verificacionAgua.edit', $verificaciones->id) )
            <a class="nav-link text-active-primary fs-7 px-3 ml-2 me-6 active"  href="{{ route('aplicadores.verificacionAgua.edit', $verificaciones->id) }}">VERIFICACION AGUA</a>
            @else
            <a class="nav-link text-active-primary fs-7 px-3 ml-2 me-6" href="{{ route('aplicadores.verificacionAgua.edit', $verificaciones->id) }}">VERIFICACION AGUA</a>
        @endif
    </li>


    <li class="nav-item">
        @if (Request::url() == route('aplicadores.verificacionAgua.info', $verificaciones->id) )
            <a class="nav-link text-active-primary fs-7 px-3 ml-2 me-6 active"  href="{{ route('aplicadores.verificacionAgua.info', $verificaciones->id) }}">INFORMACION</a>
            @else
            <a class="nav-link text-active-primary fs-7 px-3 ml-2 me-6" href="{{ route('aplicadores.verificacionAgua.info', $verificaciones->id) }}">INFORMACION</a>
        @endif
    </li>

</ul>
