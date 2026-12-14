<!--Nav Muestras-->
<ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-5 fw-bold mb-5">

    @foreach ($muestras as $mues)
        <li class="nav-item">
            @if (Request::url() == url('Nueces/Recepciones/Muestra', ['id' => $recepciones->id, 'muestra' => $mues->numero ]) )
                <a class="nav-link text-active-primary fs-7 ml-2 me-6 active"  href="{{ url('Nueces/Recepciones/Muestra', ['id' => $recepciones->id, 'muestra' => $mues->numero ])  }}">{{ $mues->tipo }} N°{{ $mues->numero }}</a>
                @else
                <a class="nav-link text-active-primary fs-7 ml-2 me-6" href="{{ url('Nueces/Recepciones/Muestra', ['id' => $recepciones->id, 'muestra' => $mues->numero ])  }}">{{ $mues->tipo }} N°{{ $mues->numero }}</a>
            @endif
        </li>
    @endforeach

    <li class="nav-item">
        @if (Request::url() == route('nueces.recepciones.info', $recepciones->id) )
            <a class="nav-link text-active-primary fs-7 me-6 active"  href="{{ route('nueces.recepciones.info', $recepciones->id)  }}">INFORMACION</a>
            @else
            <a class="nav-link text-active-primary fs-7 me-6" href="{{ route('nueces.recepciones.info', $recepciones->id)  }}">INFORMACION</a>
        @endif
    </li>
</ul>


<div class="row mt-3">
    <div class="col-12 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center mb-2">
        <h4 class="fs-5 ml-2">
            @if (Request::url() == route('nueces.recepciones.info', $recepciones->id))
                <span class="svg-icon svg-icon-3 svg-icon-success">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                    <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                    <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                    <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                    </svg>
                </span>
                <h3 class="fs-7 ml-3">INFORMACION RECEPCION</h3>
                @else

                <span class="svg-icon svg-icon-3 svg-icon-success">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                    <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                    <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                    <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                    </svg>
                </span>
                <h3 class="fs-7 ml-3">RECEPCION {{ Str::upper($recepciones->Especie->nombre) }}</h3>
            @endif
        </h4>
    </div>



    <div class="col-12 col-md-6 col-lg-6 col-xl-6 d-flex align-items-center d-flex justify-content-end">
        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
            <form action="{{ route('nueces.recepciones.samples.new', $recepciones->id) }}" class="Muestra-new" method="POST">
                @csrf

                <button  class="btn btn-outline btn-outline-dashed btn-outline-primary btn-active-light-primary btn-sm">
                    Agregar Contramuestra <i class="fa-solid fa-circle-plus pl-1"></i>
                </button>
            </form>
        </div>

    </div>
</div>











