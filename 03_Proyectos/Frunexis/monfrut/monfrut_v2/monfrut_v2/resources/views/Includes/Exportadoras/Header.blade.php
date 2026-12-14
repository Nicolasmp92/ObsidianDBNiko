  <!--Info Exportadora-->
  <section>
    <div class="card no-border shadow">
        <div class="card-body">
            <div class="row">
                <div class="col-12 col-md-8 col-lg-8 col-xl-8 mb-3">
                    <ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-5 fw-bold mt-2">
                        <li class="nav-item">
                            @if (Request::url() == route('exportadoras.embalajesIndex', $exportadoras->id) )
                                <a class="nav-link text-active-primary fs-7 active"  href="{{ route('exportadoras.embalajesIndex', $exportadoras->id)  }}">EMBALAJES</a>
                                @else
                                <a class="nav-link text-active-primary fs-7" href="{{ route('exportadoras.embalajesIndex', $exportadoras->id)  }}">EMBALAJES</a>
                            @endif
                        </li>

                        <li class="nav-item">
                            @if (Request::url() == route('exportadoras.emailsIndex', $exportadoras->id) )
                                <a class="nav-link text-active-primary fs-7 active"  href="{{ route('exportadoras.emailsIndex', $exportadoras->id)  }}">EMAILS</a>
                                @else
                                <a class="nav-link text-active-primary fs-7" href="{{ route('exportadoras.emailsIndex', $exportadoras->id)  }}">EMAILS</a>
                            @endif
                        </li>

                        <li class="nav-item">
                            @if (Request::url() == route('exportadoras.especies.index', $exportadoras->id) )
                                <a class="nav-link text-active-primary fs-7 active"  href="{{ route('exportadoras.especies.index', $exportadoras->id)  }}">ESPECIES/CALIBRES</a>
                                @else
                                <a class="nav-link text-active-primary fs-7" href="{{ route('exportadoras.especies.index', $exportadoras->id)  }}">ESPECIES/CALIBRES</a>
                            @endif
                        </li>

                        <li class="nav-item">
                            @if (Request::url() == route('exportadoras.variedades.index', $exportadoras->id) )
                                <a class="nav-link text-active-primary fs-7 active"  href="{{ route('exportadoras.variedades.index', $exportadoras->id)  }}">VARIEDADES/CALIBRES</a>
                                @else
                                <a class="nav-link text-active-primary fs-7" href="{{ route('exportadoras.variedades.index', $exportadoras->id)  }}">VARIEDADES/CALIBRES</a>
                            @endif
                        </li>

                        {{-- <li class="nav-item">
                            @if (Request::url() == route('exportadoras.contratistasIndex', $exportadoras->id) )
                                <a class="nav-link text-active-primary fs-7 active"  href="{{ route('exportadoras.contratistasIndex', $exportadoras->id)  }}">CONTRATISTAS</a>
                                @else
                                <a class="nav-link text-active-primary fs-7" href="{{ route('exportadoras.contratistasIndex', $exportadoras->id)  }}">CONTRATISTAS</a>
                            @endif
                        </li> --}}
                    </ul>
                </div>

                <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-3 d-flex justify-content-end d-flex align-items-center">
                    <button class="btn btn-outline btn-outline-dashed btn-outline-primary btn-active-light-primary btn-sm" id="updateRazonSocial{{ $exportadoras->id }}">
                        Editar Exportadora
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
