<!--Nav Muestras-->
<ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-5 fw-bold mb-5">

    <li class="nav-item">
        @if (Request::url() == route('sellados.index') )
            <a class="nav-link text-active-primary  me-6 active"  href="{{ route('sellados.index')  }}">SELLADOS</a>
            @else
            <a class="nav-link text-active-primary  me-6" href="{{ route('sellados.index')  }}">SELLADOS</a>
        @endif
    </li>

   @if(auth()->user()->rol == 'Super Admin' || auth()->user()->rol == 'Administrador')
        <li class="nav-item">
            @if (Request::url() == route('sellados.consolidados') )
                <a class="nav-link text-active-primary  me-6 active"  href="{{ route('sellados.consolidados')  }}">CONSOLIDADO</a>
                @else
                <a class="nav-link text-active-primary  me-6" href="{{ route('sellados.consolidados')  }}">CONSOLIDADO</a>
            @endif
        </li>
   @endif


</ul>
