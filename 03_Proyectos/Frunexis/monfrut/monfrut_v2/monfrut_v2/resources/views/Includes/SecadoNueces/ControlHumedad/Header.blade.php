<div class="row">
    <div class="col-8 col-sm-6 col-md-4 col-lg-4 col-xl-4 mb-2">
        <!--Nav Muestras-->
        <ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-5 fw-bold">

            <li class="nav-item">
                @if (Request::url() == route('secadoNueces.controlHumedad.muestras.index', $controles->id) )
                    <a class="nav-link text-active-primary fs-7 me-6 active"  href="{{ route('secadoNueces.controlHumedad.muestras.index', $controles->id)  }}">CONTROL HUMEDAD</a>
                    @else
                    <a class="nav-link text-active-primary fs-7 me-6" href="{{ route('secadoNueces.controlHumedad.muestras.index', $controles->id)  }}">CONTROL HUMEDAD</a>
                @endif
            </li>

            <li class="nav-item">
                @if (Request::url() == route('secadoNueces.controlHumedad.info', $controles->id) )
                    <a class="nav-link text-active-primary fs-7 me-6 active"  href="{{ route('secadoNueces.controlHumedad.info', $controles->id)  }}">INFORMACION</a>
                    @else
                    <a class="nav-link text-active-primary fs-7 me-6" href="{{ route('secadoNueces.controlHumedad.info', $controles->id)  }}">INFORMACION</a>
                @endif
            </li>
        </ul>
    </div>

    <div class="col-4 col-sm-6 col-md-8 col-lg-8 col-xl-8 mb-2 d-flex justify-content-end d-flex align-items-center">
        <div>
            <h1 class="fs-6">SECADOR</h1>
            <span style="font-size: 20px;" class="ml-2 badge badge-lg badge-outline badge-primary">{{ $controles->secador }}</span>
        </div>
    </div>
</div>













