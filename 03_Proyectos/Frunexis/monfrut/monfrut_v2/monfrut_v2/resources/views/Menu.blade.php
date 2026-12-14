@php
    use App\Models\Temporadas\UsoTemporada;
    use App\Models\Cerezas\Procesos\CerezasProceso;
    use App\Models\SecadoNueces\Control\ControlHumedadMuestra;


    $temporada          = UsoTemporada::find(1);
    $fromDate           = $temporada->start_date;
    $toDate             = $temporada->end_date;


    $procesosCount            = CerezasProceso::where('temporada', $temporada->temporada)->count();
    $muestrasActivas          = ControlHumedadMuestra::where('estado', 'Activo')->count();

@endphp

<!--begin::Sidebar-->
<div id="kt_app_sidebar" class="app-sidebar flex-column" data-kt-drawer="true" data-kt-drawer-name="app-sidebar" data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="225px" data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_app_sidebar_mobile_toggle">
    <div class="app-sidebar-logo px-6 bg-white border shadow" id="kt_app_sidebar_logo">
        <a href="{{ route('home') }}">
            <div style="margin-left: 20px" class="d-flex">
                <div>
                    <img  src="{{ asset('img/logo/logo.png') }}" width="125px" height="65px" />
                    <img alt="Logo" src="{{ asset('img/logo/logo.png') }}" class="h-20px app-sidebar-logo-minimize" />
                </div>
            </div>
        </a>
    </div>

    <div class="app-sidebar-menu overflow-hidden flex-column-fluid">
        <div id="kt_app_sidebar_menu_wrapper" class="app-sidebar-wrapper hover-scroll-overlay-y my-5" data-kt-scroll="true" data-kt-scroll-activate="true" data-kt-scroll-height="auto" data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer" data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px" data-kt-scroll-save-state="true">
            <div class="menu menu-column menu-rounded menu-sub-indention px-3" id="#kt_app_sidebar_menu" data-kt-menu="true" data-kt-menu-expand="false">
                <div class="menu-item pt-5">
                    <!--begin:Menu content-->
                    <div class="menu-content">
                        <span class="fw-bold text-uppercase fs-7 text-white">{{ auth()->user()->name }}</span>
                        <div class="text-muted">{{ auth()->user()->rol }}</div>
                    </div>
                </div>

                <div class="menu-item pt-5">
                    <div class="menu-content">
                        <span class="fw-bold text-uppercase fs-7 text-white">Módulos</span>
                    </div>
                </div>

                <!--Menu Super Admin-->
                @if (auth()->user()->rol == 'Super Admin')

                    <!------------Inicio-------------->
                    <section>
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="menu-link" href="{{ route('home') }}">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <rect x="2" y="2" width="9" height="9" rx="2" fill="currentColor" />
                                            <rect opacity="0.3" x="13" y="2" width="9" height="9" rx="2" fill="currentColor" />
                                            <rect opacity="0.3" x="13" y="13" width="9" height="9" rx="2" fill="currentColor" />
                                            <rect opacity="0.3" x="2" y="13" width="9" height="9" rx="2" fill="currentColor" />
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Inicio</span>
                                <span style="padding-left:20px" class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                            </a>
                        </div>
                    </section>

                    <!------------Database-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path opacity="0.3" d="M21.25 18.525L13.05 21.825C12.35 22.125 11.65 22.125 10.95 21.825L2.75 18.525C1.75 18.125 1.75 16.725 2.75 16.325L4.04999 15.825L10.25 18.325C10.85 18.525 11.45 18.625 12.05 18.625C12.65 18.625 13.25 18.525 13.85 18.325L20.05 15.825L21.35 16.325C22.35 16.725 22.35 18.125 21.25 18.525ZM13.05 16.425L21.25 13.125C22.25 12.725 22.25 11.325 21.25 10.925L13.05 7.62502C12.35 7.32502 11.65 7.32502 10.95 7.62502L2.75 10.925C1.75 11.325 1.75 12.725 2.75 13.125L10.95 16.425C11.65 16.725 12.45 16.725 13.05 16.425Z" fill="currentColor" />
                                            <path d="M11.05 11.025L2.84998 7.725C1.84998 7.325 1.84998 5.925 2.84998 5.525L11.05 2.225C11.75 1.925 12.45 1.925 13.15 2.225L21.35 5.525C22.35 5.925 22.35 7.325 21.35 7.725L13.05 11.025C12.45 11.325 11.65 11.325 11.05 11.025Z" fill="currentColor" />
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Base de Datos</span>
                                <span class="menu-arrow"></span>
                            </span>
                            <!--Temporada-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('temporadas') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Temporadas</span>
                                    </a>
                                </div>
                            </div>
                            <!--Mis Emails-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('data.MisEmails') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Mis Emails</span>
                                    </a>
                                </div>
                            </div>
                            <!--Inspectores-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('data.inspectores') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Inspectores</span>
                                    </a>
                                </div>
                            </div>
                             <!--Plantas-->
                             <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" @if(Auth()->user()->email == 'esuarez@qcagrez.com') href="{{ route('data.plantas') }}" @else onclick="SectionAuth();" @endif>
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Plantas</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!------------Especies-------------->
                    <section>
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="menu-link" href="{{ route('especies') }}">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M16.925 3.90078V8.00077L12.025 10.8008V5.10078L15.525 3.10078C16.125 2.80078 16.925 3.20078 16.925 3.90078ZM2.525 13.5008L6.025 15.5008L10.925 12.7008L6.025 9.90078L2.525 11.9008C1.825 12.3008 1.825 13.2008 2.525 13.5008ZM18.025 19.7008V15.6008L13.125 12.8008V18.5008L16.625 20.5008C17.225 20.8008 18.025 20.4008 18.025 19.7008Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M8.52499 3.10078L12.025 5.10078V10.8008L7.125 8.00077V3.90078C7.125 3.20078 7.92499 2.80078 8.52499 3.10078ZM7.42499 20.5008L10.925 18.5008V12.8008L6.02499 15.6008V19.7008C6.02499 20.4008 6.82499 20.8008 7.42499 20.5008ZM21.525 11.9008L18.025 9.90078L13.125 12.7008L18.025 15.5008L21.525 13.5008C22.225 13.2008 22.225 12.3008 21.525 11.9008Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Especies</span>
                                <span style="padding-left:20px" class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                            </a>
                        </div>
                    </section>

                     <!------------Exportadoras-------------->
                     <section>
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="menu-link" href="{{ route('exportadoras') }}">
                                <div class="menu-icon">
                                    <i style="font-size: 17px" class="fa-regular fa-handshake"></i>
                                </div>
                                <span class="menu-title text-white">Exportadoras</span>
                                <span style="padding-left:20px" class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                            </a>
                        </div>
                    </section>


                    <!------------Productores-------------->
                    <section>
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="menu-link" href="{{ route('productores') }}">
                                <div class="menu-icon">
                                    <i style="font-size: 16px" class="fa-solid fa-tractor"></i>
                                </div>
                                <span class="menu-title text-white">Productores</span>
                                <span style="padding-left:20px" class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                            </a>
                        </div>
                    </section>

                    <!------------Usuarios-------------->
                    <section>
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="menu-link" href="{{ route('usuarios.index') }}">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6.28548 15.0861C7.34369 13.1814 9.35142 12 11.5304 12H12.4696C14.6486 12 16.6563 13.1814 17.7145 15.0861L19.3493 18.0287C20.0899 19.3618 19.1259 21 17.601 21H6.39903C4.87406 21 3.91012 19.3618 4.65071 18.0287L6.28548 15.0861Z" fill="currentColor" />
                                            <rect opacity="0.3" x="8" y="3" width="8" height="8" rx="4" fill="currentColor" />
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Usuarios</span>
                                <span style="padding-left:20px" class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                            </a>
                        </div>
                    </section>

                    <div class="separator separator-dotted border-white my-3"></div>

                    <!------------Cerezas-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M16.925 3.90078V8.00077L12.025 10.8008V5.10078L15.525 3.10078C16.125 2.80078 16.925 3.20078 16.925 3.90078ZM2.525 13.5008L6.025 15.5008L10.925 12.7008L6.025 9.90078L2.525 11.9008C1.825 12.3008 1.825 13.2008 2.525 13.5008ZM18.025 19.7008V15.6008L13.125 12.8008V18.5008L16.625 20.5008C17.225 20.8008 18.025 20.4008 18.025 19.7008Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M8.52499 3.10078L12.025 5.10078V10.8008L7.125 8.00077V3.90078C7.125 3.20078 7.92499 2.80078 8.52499 3.10078ZM7.42499 20.5008L10.925 18.5008V12.8008L6.02499 15.6008V19.7008C6.02499 20.4008 6.82499 20.8008 7.42499 20.5008ZM21.525 11.9008L18.025 9.90078L13.125 12.7008L18.025 15.5008L21.525 13.5008C22.225 13.2008 22.225 12.3008 21.525 11.9008Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Cerezas</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Recepciones-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Recepciones</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <!--Monfrut-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('cerezas.recepciones.IndexMonfrut') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Monfrut</span>
                                            </a>
                                        </div>

                                        <!--Clientes-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('cerezas.recepciones.IndexClientes') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Clientes</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!--Procesos-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Procesos</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('cerezas.procesos.index') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Crear Proceso</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <!--Consolidados-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Consolidados</span>
                                        <span class="menu-arrow"></span>
                                    </span>

                                     <!--Recepciones-->
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosRecepcionesCerezas">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Recepciones</span>
                                            </a>
                                        </div>
                                    </div>

                                     <!--Producto Terminado-->
                                     <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosPTerminadoCerezas">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Producto Terminado</span>
                                            </a>
                                        </div>
                                    </div>

                                     <!--Descarte Procesos-->
                                     <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosDescarteProcesosCerezas">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Descarte Procesos</span>
                                            </a>
                                        </div>
                                    </div>

                                     <!--Pesos Procesos-->
                                     <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosDescarteProcesosPesos">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Pesos Procesos</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                     <!------------Carozos-------------->
                     <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M16.925 3.90078V8.00077L12.025 10.8008V5.10078L15.525 3.10078C16.125 2.80078 16.925 3.20078 16.925 3.90078ZM2.525 13.5008L6.025 15.5008L10.925 12.7008L6.025 9.90078L2.525 11.9008C1.825 12.3008 1.825 13.2008 2.525 13.5008ZM18.025 19.7008V15.6008L13.125 12.8008V18.5008L16.625 20.5008C17.225 20.8008 18.025 20.4008 18.025 19.7008Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M8.52499 3.10078L12.025 5.10078V10.8008L7.125 8.00077V3.90078C7.125 3.20078 7.92499 2.80078 8.52499 3.10078ZM7.42499 20.5008L10.925 18.5008V12.8008L6.02499 15.6008V19.7008C6.02499 20.4008 6.82499 20.8008 7.42499 20.5008ZM21.525 11.9008L18.025 9.90078L13.125 12.7008L18.025 15.5008L21.525 13.5008C22.225 13.2008 22.225 12.3008 21.525 11.9008Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Carozos</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Recepciones-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Recepciones</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <!--Monfrut-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('carozos.recepciones.IndexMonfrut') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Monfrut</span>
                                            </a>
                                        </div>

                                        <!--Clientes-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('carozos.recepciones.IndexClientes') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Clientes</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!--Procesos-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Procesos</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('carozos.procesos.index') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Crear Proceso</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>


                             <!--Consolidados-->
                             <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Consolidados</span>
                                        <span class="menu-arrow"></span>
                                    </span>

                                     <!--Recepciones-->
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosRecepcionesCarozos">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Recepciones</span>
                                            </a>
                                        </div>
                                    </div>

                                     <!--Producto Terminado-->
                                     <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosPTerminadoCarozos">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Producto Terminado</span>
                                            </a>
                                        </div>
                                    </div>

                                     <!--Descarte Procesos-->
                                     <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosDescarteProcesosCarozos">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Descarte Procesos</span>
                                            </a>
                                        </div>
                                    </div>

                                    <!--Pesos Procesos-->
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosDescarteProcesosPesosCarozos">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Pesos Procesos</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!------------Ciruela D'agen-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M16.925 3.90078V8.00077L12.025 10.8008V5.10078L15.525 3.10078C16.125 2.80078 16.925 3.20078 16.925 3.90078ZM2.525 13.5008L6.025 15.5008L10.925 12.7008L6.025 9.90078L2.525 11.9008C1.825 12.3008 1.825 13.2008 2.525 13.5008ZM18.025 19.7008V15.6008L13.125 12.8008V18.5008L16.625 20.5008C17.225 20.8008 18.025 20.4008 18.025 19.7008Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M8.52499 3.10078L12.025 5.10078V10.8008L7.125 8.00077V3.90078C7.125 3.20078 7.92499 2.80078 8.52499 3.10078ZM7.42499 20.5008L10.925 18.5008V12.8008L6.02499 15.6008V19.7008C6.02499 20.4008 6.82499 20.8008 7.42499 20.5008ZM21.525 11.9008L18.025 9.90078L13.125 12.7008L18.025 15.5008L21.525 13.5008C22.225 13.2008 22.225 12.3008 21.525 11.9008Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Ciruela D'agen</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Recepciones-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Recepciones</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <!--Monfrut-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('dagen.recepciones.IndexMonfrut') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Monfrut</span>
                                            </a>
                                        </div>

                                        <!--Clientes-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('dagen.recepciones.IndexClientes') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Clientes</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!--Procesos-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Procesos</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('dagen.procesos.index') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Crear Proceso</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>


                             <!--Consolidados-->
                             <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Consolidados</span>
                                        <span class="menu-arrow"></span>
                                    </span>

                                     <!--Recepciones-->
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosRecepcionesDagen">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Recepciones</span>
                                            </a>
                                        </div>
                                    </div>

                                     <!--Producto Terminado-->
                                     <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosPTerminadoDagen">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Producto Terminado</span>
                                            </a>
                                        </div>
                                    </div>

                                     <!--Descarte Procesos-->
                                     <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosDescarteProcesosDagen">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Descarte Procesos</span>
                                            </a>
                                        </div>
                                    </div>

                                     <!--Pesos Procesos-->
                                     <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosDescarteProcesosPesosDagen">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Pesos Procesos</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                      <!------------Manzana-------------->
                      <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M16.925 3.90078V8.00077L12.025 10.8008V5.10078L15.525 3.10078C16.125 2.80078 16.925 3.20078 16.925 3.90078ZM2.525 13.5008L6.025 15.5008L10.925 12.7008L6.025 9.90078L2.525 11.9008C1.825 12.3008 1.825 13.2008 2.525 13.5008ZM18.025 19.7008V15.6008L13.125 12.8008V18.5008L16.625 20.5008C17.225 20.8008 18.025 20.4008 18.025 19.7008Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M8.52499 3.10078L12.025 5.10078V10.8008L7.125 8.00077V3.90078C7.125 3.20078 7.92499 2.80078 8.52499 3.10078ZM7.42499 20.5008L10.925 18.5008V12.8008L6.02499 15.6008V19.7008C6.02499 20.4008 6.82499 20.8008 7.42499 20.5008ZM21.525 11.9008L18.025 9.90078L13.125 12.7008L18.025 15.5008L21.525 13.5008C22.225 13.2008 22.225 12.3008 21.525 11.9008Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Manzanas</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Recepciones-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Recepciones</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <!--Monfrut-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('manzana.recepciones.monfrut') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Monfrut</span>
                                            </a>
                                        </div>

                                        <!--Clientes-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('manzana.recepciones.clientes') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Clientes</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>


                             <!--Procesos-->
                             <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Procesos</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('manzanas.procesos.index') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Crear Proceso</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <!--Consolidados-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Consolidados</span>
                                        <span class="menu-arrow"></span>
                                    </span>

                                     <!--Recepciones-->
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosRecepcionesManzanas">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Recepciones</span>
                                            </a>
                                        </div>
                                    </div>

                                     <!--Producto Terminado-->
                                     <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosPTerminadoManzanas">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Producto Terminado</span>
                                            </a>
                                        </div>
                                    </div>

                                     <!--Descarte Procesos-->
                                     <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosDescarteProcesosManzanas">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Descarte Procesos</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>


                    <!------------Peras-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M16.925 3.90078V8.00077L12.025 10.8008V5.10078L15.525 3.10078C16.125 2.80078 16.925 3.20078 16.925 3.90078ZM2.525 13.5008L6.025 15.5008L10.925 12.7008L6.025 9.90078L2.525 11.9008C1.825 12.3008 1.825 13.2008 2.525 13.5008ZM18.025 19.7008V15.6008L13.125 12.8008V18.5008L16.625 20.5008C17.225 20.8008 18.025 20.4008 18.025 19.7008Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M8.52499 3.10078L12.025 5.10078V10.8008L7.125 8.00077V3.90078C7.125 3.20078 7.92499 2.80078 8.52499 3.10078ZM7.42499 20.5008L10.925 18.5008V12.8008L6.02499 15.6008V19.7008C6.02499 20.4008 6.82499 20.8008 7.42499 20.5008ZM21.525 11.9008L18.025 9.90078L13.125 12.7008L18.025 15.5008L21.525 13.5008C22.225 13.2008 22.225 12.3008 21.525 11.9008Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Peras</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Recepciones-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Recepciones</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <!--Monfrut-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('peras.recepciones.IndexMonfrut') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Monfrut</span>
                                            </a>
                                        </div>

                                        <!--Clientes-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('peras.recepciones.IndexClientes') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Clientes</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!--Procesos-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Procesos</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('peras.procesos.index') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Crear Proceso</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>


                             <!--Consolidados-->
                             <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Consolidados</span>
                                        <span class="menu-arrow"></span>
                                    </span>

                                     <!--Recepciones-->
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosRecepcionesPeras">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Recepciones</span>
                                            </a>
                                        </div>
                                    </div>

                                     <!--Producto Terminado-->
                                     <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosPTerminadoPeras">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Producto Terminado</span>
                                            </a>
                                        </div>
                                    </div>

                                     <!--Descarte Procesos-->
                                     <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosDescarteProcesosPeras">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Descarte Procesos</span>
                                            </a>
                                        </div>
                                    </div>

                                    <!--Pesos Procesos-->
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosDescarteProcesosPesosPeras">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Pesos Procesos</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!------------Nueces-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M16.925 3.90078V8.00077L12.025 10.8008V5.10078L15.525 3.10078C16.125 2.80078 16.925 3.20078 16.925 3.90078ZM2.525 13.5008L6.025 15.5008L10.925 12.7008L6.025 9.90078L2.525 11.9008C1.825 12.3008 1.825 13.2008 2.525 13.5008ZM18.025 19.7008V15.6008L13.125 12.8008V18.5008L16.625 20.5008C17.225 20.8008 18.025 20.4008 18.025 19.7008Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M8.52499 3.10078L12.025 5.10078V10.8008L7.125 8.00077V3.90078C7.125 3.20078 7.92499 2.80078 8.52499 3.10078ZM7.42499 20.5008L10.925 18.5008V12.8008L6.02499 15.6008V19.7008C6.02499 20.4008 6.82499 20.8008 7.42499 20.5008ZM21.525 11.9008L18.025 9.90078L13.125 12.7008L18.025 15.5008L21.525 13.5008C22.225 13.2008 22.225 12.3008 21.525 11.9008Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Nueces</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Recepciones-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Recepciones</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <!--Monfrut-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('nueces.recepciones.monfrut') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Monfrut</span>
                                            </a>
                                        </div>

                                        <!--Clientes-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('nueces.recepciones.clientes') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Clientes</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!--Ensacado-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Ensacado</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <!--Crear Proceso-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('nueces.ensacado.index') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Crear Proceso</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!--Pre Embarques-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('nueces.preEmbarques.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Pre Embarques</span>
                                    </a>
                                </div>
                            </div>


                             <!--Consolidados-->
                             <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Consolidados</span>
                                        <span class="menu-arrow"></span>
                                    </span>

                                     <!--Recepciones-->
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadoRecepcionesNueces">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Recepciones</span>
                                            </a>
                                        </div>
                                    </div>

                                     <!--Ensacado-->
                                     <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosEnsacadoNueces">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Ensacado</span>
                                            </a>
                                        </div>
                                    </div>

                                    <!--Descarte Ensacado-->
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosDescarteEnsacadoNueces">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Descarte Ensacado</span>
                                            </a>
                                        </div>
                                    </div>

                                    <!--Pesos Procesos-->
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosProcesosPesosNueces">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Pesos Procesos</span>
                                            </a>
                                        </div>
                                    </div>

                                     <!--Análisis de Semillas-->
                                     <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosAnalisisSemillas">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Análisis de Semillas</span>
                                            </a>
                                        </div>
                                    </div>

                                     <!--Pre Embarques-->
                                     <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                             <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosPreEmbarques">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Pre Embarques</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>


                    <!------------Despachos-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <i class="fa-solid fa-truck-fast"></i>
                                </span>
                                <span class="menu-title text-white">Despachos</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Crear Consolidado-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('despachos.consolidados.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Crear Consolidado</span>
                                    </a>
                                </div>
                            </div>

                             <!--Consolidado Datos-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Consolidado Datos</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">

                                        <!--Despachos-->
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadoDespachosData">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Despachos</span>
                                            </a>
                                        </div>

                                        <!--Estiba Cargas-->
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadoEstibasData">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Estiba Cargas</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <!--Base de Datos-->
                           <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Base de Datos</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">

                                        <!--Recibidores-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('data.recibidores') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Recibidores</span>
                                            </a>
                                        </div>

                                        <!--Naves-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('data.naves') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Naves</span>
                                            </a>
                                        </div>

                                        <!--Termógrafos-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('data.termografos') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Termógrafos</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                           </div>
                        </div>
                    </section>


                    <!------------Controles Packing-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M21.7 18.9L18.6 15.8C17.9 16.9 16.9 17.9 15.8 18.6L18.9 21.7C19.3 22.1 19.9 22.1 20.3 21.7L21.7 20.3C22.1 19.9 22.1 19.3 21.7 18.9Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M11 20C6 20 2 16 2 11C2 6 6 2 11 2C16 2 20 6 20 11C20 16 16 20 11 20ZM11 4C7.1 4 4 7.1 4 11C4 14.9 7.1 18 11 18C14.9 18 18 14.9 18 11C18 7.1 14.9 4 11 4ZM8 11C8 9.3 9.3 8 11 8C11.6 8 12 7.6 12 7C12 6.4 11.6 6 11 6C8.2 6 6 8.2 6 11C6 11.6 6.4 12 7 12C7.6 12 8 11.6 8 11Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Controles Packing</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Control Recepción e Hidrocooler-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('hidrocooler.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">T° Recepción e Hidro.</span>
                                    </a>
                                </div>
                            </div>

                            <!--Temperaturas Granel-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('temperaturasGranel.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">T° Fruta a Granel</span>
                                    </a>
                                </div>
                            </div>

                            <!--Temperaturas Vaciado-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('temperaturasVaciado.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">T° Vaciado</span>
                                    </a>
                                </div>
                            </div>

                            <!--Temperaturas Control Packing-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('temperaturasControlPacking.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">T° Control Packing</span>
                                    </a>
                                </div>
                            </div>

                             <!--Temperaturas Producto Terminado-->
                             <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('temperaturasProductoTerminado.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">T° Producto Terminado</span>
                                    </a>
                                </div>
                            </div>

                            <!--Control Diario T°-->
                            {{-- <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('tempControlDiario.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">T° Vaciado</span>
                                    </a>
                                </div>
                            </div> --}}

                            <!--Control T° Packing-->
                            {{-- <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('teperaturasPacking.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Control T° Packing</span>
                                    </a>
                                </div>
                            </div> --}}

                            <!--T° Producto Terminado-->
                            {{-- <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('tempProductoTerminado.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">T° Producto Terminado</span>
                                    </a>
                                </div>
                            </div> --}}

                            <!--Sellado de Bolsas-->
                            {{-- <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('sellados.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Sellado de Bolsas</span>
                                    </a>
                                </div>
                            </div> --}}
                        </div>
                    </section>


                     <!------------Sellados de Bolsas-------------->
                     <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M17.1 15.8C16.6 15.7 16 16 15.9 16.5C15.7 17.4 14.9 18 14 18H6C4.9 18 4 17.1 4 16V8C4 6.9 4.9 6 6 6H14C15.1 6 16 6.9 16 8V9.4H18V8C18 5.8 16.2 4 14 4H6C3.8 4 2 5.8 2 8V16C2 18.2 3.8 20 6 20H14C15.8 20 17.4 18.8 17.9 17.1C17.9 16.5 17.6 16 17.1 15.8Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M11.9 9.39999H21.9L17.6 13.7C17.2 14.1 16.6 14.1 16.2 13.7L11.9 9.39999Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Sellados de Bolsas</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Crear Inspección-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('selladosBolsas.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Crear Inspección</span>
                                    </a>
                                </div>
                            </div>

                            <!--Consolidado-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadoSelladosBolsasData">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Consolidado</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </section>


                    <!------------Contramuestras-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path opacity="0.3" d="M5 8.04999L11.8 11.95V19.85L5 15.85V8.04999Z" fill="currentColor"/>
                                        <path d="M20.1 6.65L12.3 2.15C12 1.95 11.6 1.95 11.3 2.15L3.5 6.65C3.2 6.85 3 7.15 3 7.45V16.45C3 16.75 3.2 17.15 3.5 17.25L11.3 21.75C11.5 21.85 11.6 21.85 11.8 21.85C12 21.85 12.1 21.85 12.3 21.75L20.1 17.25C20.4 17.05 20.6 16.75 20.6 16.45V7.45C20.6 7.15 20.4 6.75 20.1 6.65ZM5 15.85V7.95L11.8 4.05L18.6 7.95L11.8 11.95V19.85L5 15.85Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Contramuestras</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Cerezas-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('contramuestras.cerezas.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Cerezas</span>
                                    </a>
                                </div>
                            </div>

                             <!--Carozos-->
                             <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('contramuestras.carozos.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Carozos</span>
                                    </a>
                                </div>
                            </div>

                             <!--Ciruela D'agen-->
                             <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('contramuestras.dagen.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Ciruela D'agen</span>
                                    </a>
                                </div>
                            </div>

                             <!--Manzanas-->
                             <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('contramuestras.manzanas.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Manzanas</span>
                                    </a>
                                </div>
                            </div>

                             <!--Peras-->
                             <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('contramuestras.peras.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Peras</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </section>


                    <!------------Secado de Nueces-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <i class="fa-solid fa-toilets-portable"></i>
                                </span>
                                <span class="menu-title text-white">Secado de Nueces</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Control Humedad-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('secadoNueces.controlHumedad.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Control Humedad</span>
                                    </a>
                                </div>
                            </div>

                             <!--Consolidado-->
                             <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('secadoNueces.controlHumedad.consolidado.index') }}" target="_blank">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Consolidado</span>
                                    </a>
                                </div>
                            </div>


                            <!--Base de Datos-->
                            <div class="menu-sub menu-sub-accordion">
                                    <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                        <span class="menu-link">
                                            <span class="menu-bullet">
                                                <span class="bullet bullet-dot"></span>
                                            </span>
                                            <span class="menu-title">Base de Datos</span>
                                            <span class="menu-arrow"></span>
                                        </span>
                                        <div class="menu-sub menu-sub-accordion menu-active-bg">

                                            <!--Rangos Humedad-->
                                            <div class="menu-item">
                                                <a class="menu-link" href="{{ route('secadoNueces.data.rangos.index') }}">
                                                    <span class="menu-bullet">
                                                        <span class="bullet bullet-dot"></span>
                                                    </span>
                                                    <span class="menu-title">Rangos Humedad</span>
                                                </a>
                                            </div>

                                            <!--Secadores-->
                                            <div class="menu-item">
                                                <a class="menu-link" href="{{ route('secadoNueces.data.secadores.index') }}">
                                                    <span class="menu-bullet">
                                                        <span class="bullet bullet-dot"></span>
                                                    </span>
                                                    <span class="menu-title">Secadores</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                            </div>
                        </div>
                    </section>

                    <!------------Proyecciones-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <i class="fa-solid fa-tv"></i>
                                </span>
                                <span class="menu-title text-white">Proyecciones</span>
                                <span class="menu-arrow"></span>
                            </span>

                             <!--Vista Secadores-->
                             <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    @if ($muestrasActivas > 0)
                                        <a class="menu-link" href="{{ route('secadoNueces.vistaSecadores.index') }}" target="_blank">
                                        @else
                                        <a class="menu-link" onclick="MuestrasSecadoresActivas();">
                                    @endif

                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Vista Secadores</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </section>


                     <!------------Pre Cosechas-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <i style="font-size: 18px" class="fa-brands fa-pagelines"></i>
                                </span>
                                <span class="menu-title text-white">Pre Cosechas</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Carozos-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('PreCosechas.Carozos.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Carozos</span>
                                    </a>
                                </div>
                            </div>


                             <!--D'Agen-->
                             <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('PreCosechas.Dagen.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">D'Agen</span>
                                    </a>
                                </div>
                            </div>

                             <!--Manzanas-->
                             <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('PreCosechas.Manzanas.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Manzanas</span>
                                    </a>
                                </div>
                            </div>


                             <!--Peras-->
                             <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('PreCosechas.Peras.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Peras</span>
                                    </a>
                                </div>
                            </div>

                             <!--Consolidados-->
                             <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Consolidados</span>
                                        <span class="menu-arrow"></span>
                                    </span>

                                     <!--Carozos-->
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosPreCosechasCarozos">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Carozos</span>
                                            </a>
                                        </div>
                                    </div>

                                     <!--D'Agen<-->
                                     <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosPreCosechasDagen">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">D'Agen</span>
                                            </a>
                                        </div>
                                    </div>

                                     <!--Manzanas-->
                                     <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosPreCosechasManzanas">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Manzanas</span>
                                            </a>
                                        </div>
                                    </div>


                                    <!--Peras-->
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosPreCosechasPeras">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Peras</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>


                    <!------------Sadema-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <i style="font-size: 15px" class="fa-solid fa-house-flood-water"></i>
                                </span>
                                <span class="menu-title text-white">Sadema</span>
                                <span class="menu-arrow"></span>
                            </span>


                            <!--Contro Pre Frío-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Contro Pre Frío</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">

                                        <!--Crear Inspección-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('sadema.preFrios.index') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Crear Inspección</span>
                                            </a>
                                        </div>

                                        <!--Consolidado-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('sadema.preFrios.consolidado') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Consolidado</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <!--Hidrocooler-->
                            <div class="menu-sub menu-sub-accordion">
                                    <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                        <span class="menu-link">
                                            <span class="menu-bullet">
                                                <span class="bullet bullet-dot"></span>
                                            </span>
                                            <span class="menu-title">Hidrocooler</span>
                                            <span class="menu-arrow"></span>
                                        </span>
                                        <div class="menu-sub menu-sub-accordion menu-active-bg">

                                            <!--Crear Inspección-->
                                            <div class="menu-item">
                                                <a class="menu-link" href="{{ route('v2.Hidrocooler.index') }}">
                                                    <span class="menu-bullet">
                                                        <span class="bullet bullet-dot"></span>
                                                    </span>
                                                    <span class="menu-title">Crear Inspección</span>
                                                </a>
                                            </div>

                                            <!--Consolidado-->
                                            <div class="menu-item">
                                                <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosHidrocooler">
                                                    <span class="menu-bullet">
                                                        <span class="bullet bullet-dot"></span>
                                                    </span>
                                                    <span class="menu-title">Consolidado</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                            </div>


                              <!--T° Cámara Mantención-->
                              <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">T° Cámara Mantención</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">

                                        <!--Crear Inspección-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('sadema.camaraMantencion.index') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Crear Inspección</span>
                                            </a>
                                        </div>

                                        <!--Consolidado-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('sadema.camaraMantencion.consolidado') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Consolidado</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </section>


                    <!------------Aplicadores-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <i style="font-size: 17px" class="fa-solid fa-flask"></i>
                                </span>
                                <span class="menu-title text-white">Aplicadores</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Pozos-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('aplicadores.pozos.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Pozos</span>
                                    </a>
                                </div>
                            </div>

                            <!--Productos Químicos-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('aplicadores.productos.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Productos Químicos</span>
                                    </a>
                                </div>
                            </div>


                            <!--Químicos en Pozos-->
                             <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Químicos en Pozos</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">

                                        <!--Crear Inspección-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('aplicadores.quimicosPozo.index') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Crear Inspección</span>
                                            </a>
                                        </div>

                                         <!--Informe Consumo-->
                                         <div class="menu-item">
                                            <a class="menu-link" href="{{ route('aplicadores.quimicosPozo.informeConsumo') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Informe Consumo</span>
                                            </a>
                                        </div>

                                        <!--Consolidado-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('aplicadores.quimicosPozo.consolidado') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Consolidado</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>


                              <!--Verificación Agua-->
                              <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Verificación Agua</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">

                                        <!--Crear Inspección-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('aplicadores.verificacionAgua.index') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Crear Inspección</span>
                                            </a>
                                        </div>

                                        <!--Consolidado-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('aplicadores.verificacionAgua.consolidado') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Consolidado</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </section>



                    <!------------Hidrocooler-------------->
                    {{-- <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <i style="font-size: 15px" class="fa-solid fa-house-flood-water"></i>
                                </span>
                                <span class="menu-title text-white">Hidrocooler</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Crear Inspección-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('v2.Hidrocooler.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Crear Inspección</span>
                                    </a>
                                </div>
                            </div>



                            <!--Consolidado-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosHidrocooler">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Consolidado</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </section> --}}


                    <!------------OPERARIOS-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M11.7 8L7.49998 15.3L4.59999 20.3C3.49999 18.4 3.1 17.7 2.3 16.3C1.9 15.7 1.9 14.9 2.3 14.3L8.8 3L11.7 8Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M11.7 8L8.79999 3H13.4C14.1 3 14.8 3.4 15.2 4L20.6 13.3H14.8L11.7 8ZM7.49997 15.2L4.59998 20.2H17.6C18.3 20.2 19 19.8 19.4 19.2C20.2 17.7 20.6 17 21.7 15.2H7.49997Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Operarios</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Cerezas-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('preSif.cerezas.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Lotes Cerezas</span>
                                    </a>
                                </div>
                            </div>

                            <!--Carozos-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('preSif.carozos.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Lotes Carozos</span>
                                    </a>
                                </div>
                            </div>

                            <!--D'Agen-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('preSif.dagen.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Lotes D'Agen</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </section>



                    <!------------Normas Calidad-------------->
                    <section>
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="menu-link" href="{{ route('data.normasCalidad') }}">
                                <div class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path opacity="0.3" d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22ZM12.5 18C12.5 17.4 12.6 17.5 12 17.5H8.5C7.9 17.5 8 17.4 8 18C8 18.6 7.9 18.5 8.5 18.5L12 18C12.6 18 12.5 18.6 12.5 18ZM16.5 13C16.5 12.4 16.6 12.5 16 12.5H8.5C7.9 12.5 8 12.4 8 13C8 13.6 7.9 13.5 8.5 13.5H15.5C16.1 13.5 16.5 13.6 16.5 13ZM12.5 8C12.5 7.4 12.6 7.5 12 7.5H8C7.4 7.5 7.5 7.4 7.5 8C7.5 8.6 7.4 8.5 8 8.5H12C12.6 8.5 12.5 8.6 12.5 8Z" fill="currentColor"/>
                                        <rect x="7" y="17" width="6" height="2" rx="1" fill="currentColor"/>
                                        <rect x="7" y="12" width="10" height="2" rx="1" fill="currentColor"/>
                                        <rect x="7" y="7" width="6" height="2" rx="1" fill="currentColor"/>
                                        <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </div>
                                <span class="menu-title text-white">Normas de Calidad</span>
                                <span style="padding-left:20px" class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                            </a>
                        </div>
                    </section>

                     <!------------Procesos en Vivo-------------->
                     {{-- <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <i class="fa-solid fa-tv"></i>
                                </span>
                                <span class="menu-title text-white">Procesos en Vivo</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Cerezas-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    @if($procesosCount == 0)
                                        <a class="menu-link" onclick="SinProcesosVivo();">
                                        @else
                                        <a class="menu-link" target="_blank" href="{{ route('ProcesosVivo.cerezas.index') }}">
                                    @endif
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Cerezas</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </section> --}}


                @endif

                <!--Administrador-->
                @if (auth()->user()->rol == 'Administrador')

                    <!------------Inicio-------------->
                    <section>
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="menu-link" href="{{ route('home') }}">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <rect x="2" y="2" width="9" height="9" rx="2" fill="currentColor" />
                                            <rect opacity="0.3" x="13" y="2" width="9" height="9" rx="2" fill="currentColor" />
                                            <rect opacity="0.3" x="13" y="13" width="9" height="9" rx="2" fill="currentColor" />
                                            <rect opacity="0.3" x="2" y="13" width="9" height="9" rx="2" fill="currentColor" />
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Inicio</span>
                                <span style="padding-left:20px" class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                            </a>
                        </div>
                    </section>

                    <!------------Database-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path opacity="0.3" d="M21.25 18.525L13.05 21.825C12.35 22.125 11.65 22.125 10.95 21.825L2.75 18.525C1.75 18.125 1.75 16.725 2.75 16.325L4.04999 15.825L10.25 18.325C10.85 18.525 11.45 18.625 12.05 18.625C12.65 18.625 13.25 18.525 13.85 18.325L20.05 15.825L21.35 16.325C22.35 16.725 22.35 18.125 21.25 18.525ZM13.05 16.425L21.25 13.125C22.25 12.725 22.25 11.325 21.25 10.925L13.05 7.62502C12.35 7.32502 11.65 7.32502 10.95 7.62502L2.75 10.925C1.75 11.325 1.75 12.725 2.75 13.125L10.95 16.425C11.65 16.725 12.45 16.725 13.05 16.425Z" fill="currentColor" />
                                            <path d="M11.05 11.025L2.84998 7.725C1.84998 7.325 1.84998 5.925 2.84998 5.525L11.05 2.225C11.75 1.925 12.45 1.925 13.15 2.225L21.35 5.525C22.35 5.925 22.35 7.325 21.35 7.725L13.05 11.025C12.45 11.325 11.65 11.325 11.05 11.025Z" fill="currentColor" />
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Base de Datos</span>
                                <span class="menu-arrow"></span>
                            </span>
                            <!--Temporada-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('temporadas') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Temporadas</span>
                                    </a>
                                </div>
                            </div>
                            <!--Mis Emails-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('data.MisEmails') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Mis Emails</span>
                                    </a>
                                </div>
                            </div>
                            <!--Inspectores-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('data.inspectores') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Inspectores</span>
                                    </a>
                                </div>
                            </div>
                            <!--Plantas-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" @if(Auth()->user()->email == 'esuarez@qcagrez.com') href="{{ route('data.plantas') }}" @else onclick="SectionAuth();" @endif>
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Plantas</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!------------Especies-------------->
                    <section>
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="menu-link" href="{{ route('especies') }}">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M16.925 3.90078V8.00077L12.025 10.8008V5.10078L15.525 3.10078C16.125 2.80078 16.925 3.20078 16.925 3.90078ZM2.525 13.5008L6.025 15.5008L10.925 12.7008L6.025 9.90078L2.525 11.9008C1.825 12.3008 1.825 13.2008 2.525 13.5008ZM18.025 19.7008V15.6008L13.125 12.8008V18.5008L16.625 20.5008C17.225 20.8008 18.025 20.4008 18.025 19.7008Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M8.52499 3.10078L12.025 5.10078V10.8008L7.125 8.00077V3.90078C7.125 3.20078 7.92499 2.80078 8.52499 3.10078ZM7.42499 20.5008L10.925 18.5008V12.8008L6.02499 15.6008V19.7008C6.02499 20.4008 6.82499 20.8008 7.42499 20.5008ZM21.525 11.9008L18.025 9.90078L13.125 12.7008L18.025 15.5008L21.525 13.5008C22.225 13.2008 22.225 12.3008 21.525 11.9008Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Especies</span>
                                <span style="padding-left:20px" class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                            </a>
                        </div>
                    </section>

                    <!------------Exportadoras-------------->
                    <section>
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="menu-link" href="{{ route('exportadoras') }}">
                                <div class="menu-icon">
                                    <i style="font-size: 17px" class="fa-regular fa-handshake"></i>
                                </div>
                                <span class="menu-title text-white">Exportadoras</span>
                                <span style="padding-left:20px" class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                            </a>
                        </div>
                    </section>


                    <!------------Productores-------------->
                    <section>
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="menu-link" href="{{ route('productores') }}">
                                <div class="menu-icon">
                                    <i style="font-size: 16px" class="fa-solid fa-tractor"></i>
                                </div>
                                <span class="menu-title text-white">Productores</span>
                                <span style="padding-left:20px" class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                            </a>
                        </div>
                    </section>

                    <!------------Usuarios-------------->
                    <section>
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="menu-link" href="{{ route('usuarios.index') }}">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6.28548 15.0861C7.34369 13.1814 9.35142 12 11.5304 12H12.4696C14.6486 12 16.6563 13.1814 17.7145 15.0861L19.3493 18.0287C20.0899 19.3618 19.1259 21 17.601 21H6.39903C4.87406 21 3.91012 19.3618 4.65071 18.0287L6.28548 15.0861Z" fill="currentColor" />
                                            <rect opacity="0.3" x="8" y="3" width="8" height="8" rx="4" fill="currentColor" />
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Usuarios</span>
                                <span style="padding-left:20px" class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                            </a>
                        </div>
                    </section>

                    <div class="separator separator-dotted border-white my-3"></div>

                    <!------------Cerezas-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M16.925 3.90078V8.00077L12.025 10.8008V5.10078L15.525 3.10078C16.125 2.80078 16.925 3.20078 16.925 3.90078ZM2.525 13.5008L6.025 15.5008L10.925 12.7008L6.025 9.90078L2.525 11.9008C1.825 12.3008 1.825 13.2008 2.525 13.5008ZM18.025 19.7008V15.6008L13.125 12.8008V18.5008L16.625 20.5008C17.225 20.8008 18.025 20.4008 18.025 19.7008Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M8.52499 3.10078L12.025 5.10078V10.8008L7.125 8.00077V3.90078C7.125 3.20078 7.92499 2.80078 8.52499 3.10078ZM7.42499 20.5008L10.925 18.5008V12.8008L6.02499 15.6008V19.7008C6.02499 20.4008 6.82499 20.8008 7.42499 20.5008ZM21.525 11.9008L18.025 9.90078L13.125 12.7008L18.025 15.5008L21.525 13.5008C22.225 13.2008 22.225 12.3008 21.525 11.9008Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Cerezas</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Recepciones-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Recepciones</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <!--Monfrut-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('cerezas.recepciones.IndexMonfrut') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Monfrut</span>
                                            </a>
                                        </div>

                                        <!--Clientes-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('cerezas.recepciones.IndexClientes') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Clientes</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!--Procesos-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Procesos</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('cerezas.procesos.index') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Crear Proceso</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <!--Consolidados-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Consolidados</span>
                                        <span class="menu-arrow"></span>
                                    </span>

                                    <!--Recepciones-->
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosRecepcionesCerezas">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Recepciones</span>
                                            </a>
                                        </div>
                                    </div>

                                    <!--Producto Terminado-->
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosPTerminadoCerezas">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Producto Terminado</span>
                                            </a>
                                        </div>
                                    </div>

                                    <!--Descarte Procesos-->
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosDescarteProcesosCerezas">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Descarte Procesos</span>
                                            </a>
                                        </div>
                                    </div>

                                    <!--Pesos Procesos-->
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosDescarteProcesosPesos">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Pesos Procesos</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!------------Carozos-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M16.925 3.90078V8.00077L12.025 10.8008V5.10078L15.525 3.10078C16.125 2.80078 16.925 3.20078 16.925 3.90078ZM2.525 13.5008L6.025 15.5008L10.925 12.7008L6.025 9.90078L2.525 11.9008C1.825 12.3008 1.825 13.2008 2.525 13.5008ZM18.025 19.7008V15.6008L13.125 12.8008V18.5008L16.625 20.5008C17.225 20.8008 18.025 20.4008 18.025 19.7008Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M8.52499 3.10078L12.025 5.10078V10.8008L7.125 8.00077V3.90078C7.125 3.20078 7.92499 2.80078 8.52499 3.10078ZM7.42499 20.5008L10.925 18.5008V12.8008L6.02499 15.6008V19.7008C6.02499 20.4008 6.82499 20.8008 7.42499 20.5008ZM21.525 11.9008L18.025 9.90078L13.125 12.7008L18.025 15.5008L21.525 13.5008C22.225 13.2008 22.225 12.3008 21.525 11.9008Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Carozos</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Recepciones-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Recepciones</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <!--Monfrut-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('carozos.recepciones.IndexMonfrut') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Monfrut</span>
                                            </a>
                                        </div>

                                        <!--Clientes-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('carozos.recepciones.IndexClientes') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Clientes</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!--Procesos-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Procesos</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('carozos.procesos.index') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Crear Proceso</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <!--Consolidados-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Consolidados</span>
                                        <span class="menu-arrow"></span>
                                    </span>

                                    <!--Recepciones-->
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosRecepcionesCarozos">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Recepciones</span>
                                            </a>
                                        </div>
                                    </div>

                                    <!--Producto Terminado-->
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosPTerminadoCarozos">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Producto Terminado</span>
                                            </a>
                                        </div>
                                    </div>

                                    <!--Descarte Procesos-->
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosDescarteProcesosCarozos">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Descarte Procesos</span>
                                            </a>
                                        </div>
                                    </div>

                                    <!--Pesos Procesos-->
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosDescarteProcesosPesosCarozos">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Pesos Procesos</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!------------Ciruela D'agen-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M16.925 3.90078V8.00077L12.025 10.8008V5.10078L15.525 3.10078C16.125 2.80078 16.925 3.20078 16.925 3.90078ZM2.525 13.5008L6.025 15.5008L10.925 12.7008L6.025 9.90078L2.525 11.9008C1.825 12.3008 1.825 13.2008 2.525 13.5008ZM18.025 19.7008V15.6008L13.125 12.8008V18.5008L16.625 20.5008C17.225 20.8008 18.025 20.4008 18.025 19.7008Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M8.52499 3.10078L12.025 5.10078V10.8008L7.125 8.00077V3.90078C7.125 3.20078 7.92499 2.80078 8.52499 3.10078ZM7.42499 20.5008L10.925 18.5008V12.8008L6.02499 15.6008V19.7008C6.02499 20.4008 6.82499 20.8008 7.42499 20.5008ZM21.525 11.9008L18.025 9.90078L13.125 12.7008L18.025 15.5008L21.525 13.5008C22.225 13.2008 22.225 12.3008 21.525 11.9008Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Ciruela D'agen</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Recepciones-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Recepciones</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <!--Monfrut-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('dagen.recepciones.IndexMonfrut') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Monfrut</span>
                                            </a>
                                        </div>

                                        <!--Clientes-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('dagen.recepciones.IndexClientes') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Clientes</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!--Procesos-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Procesos</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('dagen.procesos.index') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Crear Proceso</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <!--Consolidados-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Consolidados</span>
                                        <span class="menu-arrow"></span>
                                    </span>

                                     <!--Recepciones-->
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosRecepcionesDagen">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Recepciones</span>
                                            </a>
                                        </div>
                                    </div>

                                     <!--Producto Terminado-->
                                     <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosPTerminadoDagen">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Producto Terminado</span>
                                            </a>
                                        </div>
                                    </div>

                                     <!--Descarte Procesos-->
                                     <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosDescarteProcesosDagen">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Descarte Procesos</span>
                                            </a>
                                        </div>
                                    </div>

                                     <!--Pesos Procesos-->
                                     <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosDescarteProcesosPesosDagen">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Pesos Procesos</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!------------Manzana-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M16.925 3.90078V8.00077L12.025 10.8008V5.10078L15.525 3.10078C16.125 2.80078 16.925 3.20078 16.925 3.90078ZM2.525 13.5008L6.025 15.5008L10.925 12.7008L6.025 9.90078L2.525 11.9008C1.825 12.3008 1.825 13.2008 2.525 13.5008ZM18.025 19.7008V15.6008L13.125 12.8008V18.5008L16.625 20.5008C17.225 20.8008 18.025 20.4008 18.025 19.7008Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M8.52499 3.10078L12.025 5.10078V10.8008L7.125 8.00077V3.90078C7.125 3.20078 7.92499 2.80078 8.52499 3.10078ZM7.42499 20.5008L10.925 18.5008V12.8008L6.02499 15.6008V19.7008C6.02499 20.4008 6.82499 20.8008 7.42499 20.5008ZM21.525 11.9008L18.025 9.90078L13.125 12.7008L18.025 15.5008L21.525 13.5008C22.225 13.2008 22.225 12.3008 21.525 11.9008Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Manzanas</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Recepciones-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Recepciones</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <!--Monfrut-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('manzana.recepciones.monfrut') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Monfrut</span>
                                            </a>
                                        </div>

                                        <!--Clientes-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('manzana.recepciones.clientes') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Clientes</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <!--Procesos-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Procesos</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('manzanas.procesos.index') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Crear Proceso</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <!--Consolidados-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Consolidados</span>
                                        <span class="menu-arrow"></span>
                                    </span>

                                    <!--Recepciones-->
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosRecepcionesManzanas">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Recepciones</span>
                                            </a>
                                        </div>
                                    </div>

                                    <!--Producto Terminado-->
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosPTerminadoManzanas">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Producto Terminado</span>
                                            </a>
                                        </div>
                                    </div>

                                    <!--Descarte Procesos-->
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosDescarteProcesosManzanas">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Descarte Procesos</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>


                    <!------------Peras-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M16.925 3.90078V8.00077L12.025 10.8008V5.10078L15.525 3.10078C16.125 2.80078 16.925 3.20078 16.925 3.90078ZM2.525 13.5008L6.025 15.5008L10.925 12.7008L6.025 9.90078L2.525 11.9008C1.825 12.3008 1.825 13.2008 2.525 13.5008ZM18.025 19.7008V15.6008L13.125 12.8008V18.5008L16.625 20.5008C17.225 20.8008 18.025 20.4008 18.025 19.7008Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M8.52499 3.10078L12.025 5.10078V10.8008L7.125 8.00077V3.90078C7.125 3.20078 7.92499 2.80078 8.52499 3.10078ZM7.42499 20.5008L10.925 18.5008V12.8008L6.02499 15.6008V19.7008C6.02499 20.4008 6.82499 20.8008 7.42499 20.5008ZM21.525 11.9008L18.025 9.90078L13.125 12.7008L18.025 15.5008L21.525 13.5008C22.225 13.2008 22.225 12.3008 21.525 11.9008Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Peras</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Recepciones-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Recepciones</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <!--Monfrut-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('peras.recepciones.IndexMonfrut') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Monfrut</span>
                                            </a>
                                        </div>

                                        <!--Clientes-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('peras.recepciones.IndexClientes') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Clientes</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!--Procesos-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Procesos</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('peras.procesos.index') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Crear Proceso</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>


                    <!------------Nueces-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M16.925 3.90078V8.00077L12.025 10.8008V5.10078L15.525 3.10078C16.125 2.80078 16.925 3.20078 16.925 3.90078ZM2.525 13.5008L6.025 15.5008L10.925 12.7008L6.025 9.90078L2.525 11.9008C1.825 12.3008 1.825 13.2008 2.525 13.5008ZM18.025 19.7008V15.6008L13.125 12.8008V18.5008L16.625 20.5008C17.225 20.8008 18.025 20.4008 18.025 19.7008Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M8.52499 3.10078L12.025 5.10078V10.8008L7.125 8.00077V3.90078C7.125 3.20078 7.92499 2.80078 8.52499 3.10078ZM7.42499 20.5008L10.925 18.5008V12.8008L6.02499 15.6008V19.7008C6.02499 20.4008 6.82499 20.8008 7.42499 20.5008ZM21.525 11.9008L18.025 9.90078L13.125 12.7008L18.025 15.5008L21.525 13.5008C22.225 13.2008 22.225 12.3008 21.525 11.9008Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Nueces</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Recepciones-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Recepciones</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <!--Monfrut-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('nueces.recepciones.monfrut') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Monfrut</span>
                                            </a>
                                        </div>

                                        <!--Clientes-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('nueces.recepciones.clientes') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Clientes</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!--Ensacado-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Ensacado</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <!--Crear Proceso-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('nueces.ensacado.index') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Crear Proceso</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                             <!--Pre Embarques-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('nueces.preEmbarques.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Pre Embarques</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </section>


                    <!------------Despachos-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <i class="fa-solid fa-truck-fast"></i>
                                </span>
                                <span class="menu-title text-white">Despachos</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Crear Consolidado-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('despachos.consolidados.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Crear Consolidado</span>
                                    </a>
                                </div>
                            </div>

                            <!--Consolidado Datos-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Consolidado Datos</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">

                                        <!--Despachos-->
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadoDespachosData">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Despachos</span>
                                            </a>
                                        </div>

                                        <!--Estiba Cargas-->
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadoEstibasData">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Estiba Cargas</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <!--Base de Datos-->
                        <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Base de Datos</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">

                                        <!--Recibidores-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('data.recibidores') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Recibidores</span>
                                            </a>
                                        </div>

                                        <!--Naves-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('data.naves') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Naves</span>
                                            </a>
                                        </div>

                                        <!--Termógrafos-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('data.termografos') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Termógrafos</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                        </div>
                        </div>
                    </section>


                    <!------------Controles Packing-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M21.7 18.9L18.6 15.8C17.9 16.9 16.9 17.9 15.8 18.6L18.9 21.7C19.3 22.1 19.9 22.1 20.3 21.7L21.7 20.3C22.1 19.9 22.1 19.3 21.7 18.9Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M11 20C6 20 2 16 2 11C2 6 6 2 11 2C16 2 20 6 20 11C20 16 16 20 11 20ZM11 4C7.1 4 4 7.1 4 11C4 14.9 7.1 18 11 18C14.9 18 18 14.9 18 11C18 7.1 14.9 4 11 4ZM8 11C8 9.3 9.3 8 11 8C11.6 8 12 7.6 12 7C12 6.4 11.6 6 11 6C8.2 6 6 8.2 6 11C6 11.6 6.4 12 7 12C7.6 12 8 11.6 8 11Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Controles Packing</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Control Recepción e Hidrocooler-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('hidrocooler.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">T° Recepción e Hidro.</span>
                                    </a>
                                </div>
                            </div>

                            <!--Temperaturas Granel-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('temperaturasGranel.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">T° Fruta a Granel</span>
                                    </a>
                                </div>
                            </div>

                            <!--Temperaturas Vaciado-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('temperaturasVaciado.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">T° Vaciado</span>
                                    </a>
                                </div>
                            </div>

                            <!--Temperaturas Control Packing-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('temperaturasControlPacking.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">T° Control Packing</span>
                                    </a>
                                </div>
                            </div>

                            <!--Temperaturas Producto Terminado-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('temperaturasProductoTerminado.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">T° Producto Terminado</span>
                                    </a>
                                </div>
                            </div>

                            <!--Control Diario T°-->
                            {{-- <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('tempControlDiario.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">T° Vaciado</span>
                                    </a>
                                </div>
                            </div> --}}

                            <!--Control T° Packing-->
                            {{-- <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('teperaturasPacking.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Control T° Packing</span>
                                    </a>
                                </div>
                            </div> --}}

                            <!--T° Producto Terminado-->
                            {{-- <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('tempProductoTerminado.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">T° Producto Terminado</span>
                                    </a>
                                </div>
                            </div> --}}

                            <!--Sellado de Bolsas-->
                            {{-- <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('sellados.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Sellado de Bolsas</span>
                                    </a>
                                </div>
                            </div> --}}
                        </div>
                    </section>


                    <!------------Sellados de Bolsas-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M17.1 15.8C16.6 15.7 16 16 15.9 16.5C15.7 17.4 14.9 18 14 18H6C4.9 18 4 17.1 4 16V8C4 6.9 4.9 6 6 6H14C15.1 6 16 6.9 16 8V9.4H18V8C18 5.8 16.2 4 14 4H6C3.8 4 2 5.8 2 8V16C2 18.2 3.8 20 6 20H14C15.8 20 17.4 18.8 17.9 17.1C17.9 16.5 17.6 16 17.1 15.8Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M11.9 9.39999H21.9L17.6 13.7C17.2 14.1 16.6 14.1 16.2 13.7L11.9 9.39999Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Sellados de Bolsas</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Crear Inspección-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('selladosBolsas.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Crear Inspección</span>
                                    </a>
                                </div>
                            </div>

                            <!--Consolidado-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadoSelladosBolsasData">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Consolidado</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </section>


                    <!------------Secado de Nueces-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <i class="fa-solid fa-toilets-portable"></i>
                                </span>
                                <span class="menu-title text-white">Secado de Nueces</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Control Humedad-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('secadoNueces.controlHumedad.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Control Humedad</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </section>


                    <!------------Proyecciones-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <i class="fa-solid fa-tv"></i>
                                </span>
                                <span class="menu-title text-white">Proyecciones</span>
                                <span class="menu-arrow"></span>
                            </span>

                             <!--Vista Secadores-->
                             <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    @if ($muestrasActivas > 0)
                                        <a class="menu-link" href="{{ route('secadoNueces.vistaSecadores.index') }}" target="_blank">
                                        @else
                                        <a class="menu-link" onclick="MuestrasSecadoresActivas();">
                                    @endif

                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Vista Secadores</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </section>


                    <!------------Normas Calidad-------------->
                    <section>
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="menu-link" href="{{ route('data.normasCalidad') }}">
                                <div class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path opacity="0.3" d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22ZM12.5 18C12.5 17.4 12.6 17.5 12 17.5H8.5C7.9 17.5 8 17.4 8 18C8 18.6 7.9 18.5 8.5 18.5L12 18C12.6 18 12.5 18.6 12.5 18ZM16.5 13C16.5 12.4 16.6 12.5 16 12.5H8.5C7.9 12.5 8 12.4 8 13C8 13.6 7.9 13.5 8.5 13.5H15.5C16.1 13.5 16.5 13.6 16.5 13ZM12.5 8C12.5 7.4 12.6 7.5 12 7.5H8C7.4 7.5 7.5 7.4 7.5 8C7.5 8.6 7.4 8.5 8 8.5H12C12.6 8.5 12.5 8.6 12.5 8Z" fill="currentColor"/>
                                        <rect x="7" y="17" width="6" height="2" rx="1" fill="currentColor"/>
                                        <rect x="7" y="12" width="10" height="2" rx="1" fill="currentColor"/>
                                        <rect x="7" y="7" width="6" height="2" rx="1" fill="currentColor"/>
                                        <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </div>
                                <span class="menu-title text-white">Normas de Calidad</span>
                                <span style="padding-left:20px" class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                            </a>
                        </div>
                    </section>

                    <!------------Procesos en Vivo-------------->
                    {{-- <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <i class="fa-solid fa-tv"></i>
                                </span>
                                <span class="menu-title text-white">Procesos en Vivo</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Cerezas-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    @if($procesosCount == 0)
                                        <a class="menu-link" onclick="SinProcesosVivo();">
                                        @else
                                        <a class="menu-link" target="_blank" href="{{ route('ProcesosVivo.cerezas.index') }}">
                                    @endif
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Cerezas</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </section> --}}


                @endif


                @if (auth()->user()->rol == 'Inspector')
                     <!------------Cerezas-------------->
                     <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M16.925 3.90078V8.00077L12.025 10.8008V5.10078L15.525 3.10078C16.125 2.80078 16.925 3.20078 16.925 3.90078ZM2.525 13.5008L6.025 15.5008L10.925 12.7008L6.025 9.90078L2.525 11.9008C1.825 12.3008 1.825 13.2008 2.525 13.5008ZM18.025 19.7008V15.6008L13.125 12.8008V18.5008L16.625 20.5008C17.225 20.8008 18.025 20.4008 18.025 19.7008Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M8.52499 3.10078L12.025 5.10078V10.8008L7.125 8.00077V3.90078C7.125 3.20078 7.92499 2.80078 8.52499 3.10078ZM7.42499 20.5008L10.925 18.5008V12.8008L6.02499 15.6008V19.7008C6.02499 20.4008 6.82499 20.8008 7.42499 20.5008ZM21.525 11.9008L18.025 9.90078L13.125 12.7008L18.025 15.5008L21.525 13.5008C22.225 13.2008 22.225 12.3008 21.525 11.9008Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Cerezas</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Recepciones-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Recepciones</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <!--Monfrut-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('cerezas.recepciones.IndexMonfrut') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Monfrut</span>
                                            </a>
                                        </div>

                                        <!--Clientes-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('cerezas.recepciones.IndexClientes') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Clientes</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!--Procesos-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Procesos</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('cerezas.procesos.index') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Crear Proceso</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!------------Carozos-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M16.925 3.90078V8.00077L12.025 10.8008V5.10078L15.525 3.10078C16.125 2.80078 16.925 3.20078 16.925 3.90078ZM2.525 13.5008L6.025 15.5008L10.925 12.7008L6.025 9.90078L2.525 11.9008C1.825 12.3008 1.825 13.2008 2.525 13.5008ZM18.025 19.7008V15.6008L13.125 12.8008V18.5008L16.625 20.5008C17.225 20.8008 18.025 20.4008 18.025 19.7008Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M8.52499 3.10078L12.025 5.10078V10.8008L7.125 8.00077V3.90078C7.125 3.20078 7.92499 2.80078 8.52499 3.10078ZM7.42499 20.5008L10.925 18.5008V12.8008L6.02499 15.6008V19.7008C6.02499 20.4008 6.82499 20.8008 7.42499 20.5008ZM21.525 11.9008L18.025 9.90078L13.125 12.7008L18.025 15.5008L21.525 13.5008C22.225 13.2008 22.225 12.3008 21.525 11.9008Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Carozos</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Recepciones-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Recepciones</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <!--Monfrut-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('carozos.recepciones.IndexMonfrut') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Monfrut</span>
                                            </a>
                                        </div>

                                        <!--Clientes-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('carozos.recepciones.IndexClientes') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Clientes</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!--Procesos-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Procesos</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('carozos.procesos.index') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Crear Proceso</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!------------Ciruela D'agen-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M16.925 3.90078V8.00077L12.025 10.8008V5.10078L15.525 3.10078C16.125 2.80078 16.925 3.20078 16.925 3.90078ZM2.525 13.5008L6.025 15.5008L10.925 12.7008L6.025 9.90078L2.525 11.9008C1.825 12.3008 1.825 13.2008 2.525 13.5008ZM18.025 19.7008V15.6008L13.125 12.8008V18.5008L16.625 20.5008C17.225 20.8008 18.025 20.4008 18.025 19.7008Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M8.52499 3.10078L12.025 5.10078V10.8008L7.125 8.00077V3.90078C7.125 3.20078 7.92499 2.80078 8.52499 3.10078ZM7.42499 20.5008L10.925 18.5008V12.8008L6.02499 15.6008V19.7008C6.02499 20.4008 6.82499 20.8008 7.42499 20.5008ZM21.525 11.9008L18.025 9.90078L13.125 12.7008L18.025 15.5008L21.525 13.5008C22.225 13.2008 22.225 12.3008 21.525 11.9008Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Ciruela D'agen</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Recepciones-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Recepciones</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <!--Monfrut-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('dagen.recepciones.IndexMonfrut') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Monfrut</span>
                                            </a>
                                        </div>

                                        <!--Clientes-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('dagen.recepciones.IndexClientes') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Clientes</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!--Procesos-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Procesos</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('dagen.procesos.index') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Crear Proceso</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!------------Manzana-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M16.925 3.90078V8.00077L12.025 10.8008V5.10078L15.525 3.10078C16.125 2.80078 16.925 3.20078 16.925 3.90078ZM2.525 13.5008L6.025 15.5008L10.925 12.7008L6.025 9.90078L2.525 11.9008C1.825 12.3008 1.825 13.2008 2.525 13.5008ZM18.025 19.7008V15.6008L13.125 12.8008V18.5008L16.625 20.5008C17.225 20.8008 18.025 20.4008 18.025 19.7008Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M8.52499 3.10078L12.025 5.10078V10.8008L7.125 8.00077V3.90078C7.125 3.20078 7.92499 2.80078 8.52499 3.10078ZM7.42499 20.5008L10.925 18.5008V12.8008L6.02499 15.6008V19.7008C6.02499 20.4008 6.82499 20.8008 7.42499 20.5008ZM21.525 11.9008L18.025 9.90078L13.125 12.7008L18.025 15.5008L21.525 13.5008C22.225 13.2008 22.225 12.3008 21.525 11.9008Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Manzanas</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Recepciones-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Recepciones</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <!--Monfrut-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('manzana.recepciones.monfrut') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Monfrut</span>
                                            </a>
                                        </div>

                                        <!--Clientes-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('manzana.recepciones.clientes') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Clientes</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <!--Procesos-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Procesos</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('manzanas.procesos.index') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Crear Proceso</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                     <!------------Peras-------------->
                     <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M16.925 3.90078V8.00077L12.025 10.8008V5.10078L15.525 3.10078C16.125 2.80078 16.925 3.20078 16.925 3.90078ZM2.525 13.5008L6.025 15.5008L10.925 12.7008L6.025 9.90078L2.525 11.9008C1.825 12.3008 1.825 13.2008 2.525 13.5008ZM18.025 19.7008V15.6008L13.125 12.8008V18.5008L16.625 20.5008C17.225 20.8008 18.025 20.4008 18.025 19.7008Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M8.52499 3.10078L12.025 5.10078V10.8008L7.125 8.00077V3.90078C7.125 3.20078 7.92499 2.80078 8.52499 3.10078ZM7.42499 20.5008L10.925 18.5008V12.8008L6.02499 15.6008V19.7008C6.02499 20.4008 6.82499 20.8008 7.42499 20.5008ZM21.525 11.9008L18.025 9.90078L13.125 12.7008L18.025 15.5008L21.525 13.5008C22.225 13.2008 22.225 12.3008 21.525 11.9008Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Peras</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Recepciones-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Recepciones</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <!--Monfrut-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('peras.recepciones.IndexMonfrut') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Monfrut</span>
                                            </a>
                                        </div>

                                        <!--Clientes-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('peras.recepciones.IndexClientes') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Clientes</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!--Procesos-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Procesos</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('peras.procesos.index') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Crear Proceso</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>


                    <!------------Nueces-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M16.925 3.90078V8.00077L12.025 10.8008V5.10078L15.525 3.10078C16.125 2.80078 16.925 3.20078 16.925 3.90078ZM2.525 13.5008L6.025 15.5008L10.925 12.7008L6.025 9.90078L2.525 11.9008C1.825 12.3008 1.825 13.2008 2.525 13.5008ZM18.025 19.7008V15.6008L13.125 12.8008V18.5008L16.625 20.5008C17.225 20.8008 18.025 20.4008 18.025 19.7008Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M8.52499 3.10078L12.025 5.10078V10.8008L7.125 8.00077V3.90078C7.125 3.20078 7.92499 2.80078 8.52499 3.10078ZM7.42499 20.5008L10.925 18.5008V12.8008L6.02499 15.6008V19.7008C6.02499 20.4008 6.82499 20.8008 7.42499 20.5008ZM21.525 11.9008L18.025 9.90078L13.125 12.7008L18.025 15.5008L21.525 13.5008C22.225 13.2008 22.225 12.3008 21.525 11.9008Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Nueces</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Recepciones-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Recepciones</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <!--Monfrut-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('nueces.recepciones.monfrut') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Monfrut</span>
                                            </a>
                                        </div>

                                        <!--Clientes-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('nueces.recepciones.clientes') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Clientes</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!--Ensacado-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Ensacado</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <!--Crear Proceso-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('nueces.ensacado.index') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Crear Proceso</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                             <!--Pre Embarques-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('nueces.preEmbarques.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Pre Embarques</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!------------Despachos-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <i class="fa-solid fa-truck-fast"></i>
                                </span>
                                <span class="menu-title text-white">Despachos</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Crear Consolidado-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('despachos.consolidados.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Crear Consolidado</span>
                                    </a>
                                </div>
                            </div>

                            <!--Base de Datos-->
                            <div class="menu-sub menu-sub-accordion">
                                    <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                        <span class="menu-link">
                                            <span class="menu-bullet">
                                                <span class="bullet bullet-dot"></span>
                                            </span>
                                            <span class="menu-title">Base de Datos</span>
                                            <span class="menu-arrow"></span>
                                        </span>
                                        <div class="menu-sub menu-sub-accordion menu-active-bg">

                                            <!--Recibidores-->
                                            <div class="menu-item">
                                                <a class="menu-link" href="{{ route('data.recibidores') }}">
                                                    <span class="menu-bullet">
                                                        <span class="bullet bullet-dot"></span>
                                                    </span>
                                                    <span class="menu-title">Recibidores</span>
                                                </a>
                                            </div>

                                            <!--Naves-->
                                            <div class="menu-item">
                                                <a class="menu-link" href="{{ route('data.naves') }}">
                                                    <span class="menu-bullet">
                                                        <span class="bullet bullet-dot"></span>
                                                    </span>
                                                    <span class="menu-title">Naves</span>
                                                </a>
                                            </div>

                                            <!--Termógrafos-->
                                            <div class="menu-item">
                                                <a class="menu-link" href="{{ route('data.termografos') }}">
                                                    <span class="menu-bullet">
                                                        <span class="bullet bullet-dot"></span>
                                                    </span>
                                                    <span class="menu-title">Termógrafos</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                            </div>
                        </div>
                    </section>


                    <!------------Controles Packing-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M21.7 18.9L18.6 15.8C17.9 16.9 16.9 17.9 15.8 18.6L18.9 21.7C19.3 22.1 19.9 22.1 20.3 21.7L21.7 20.3C22.1 19.9 22.1 19.3 21.7 18.9Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M11 20C6 20 2 16 2 11C2 6 6 2 11 2C16 2 20 6 20 11C20 16 16 20 11 20ZM11 4C7.1 4 4 7.1 4 11C4 14.9 7.1 18 11 18C14.9 18 18 14.9 18 11C18 7.1 14.9 4 11 4ZM8 11C8 9.3 9.3 8 11 8C11.6 8 12 7.6 12 7C12 6.4 11.6 6 11 6C8.2 6 6 8.2 6 11C6 11.6 6.4 12 7 12C7.6 12 8 11.6 8 11Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Controles Packing</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Control Recepción e Hidrocooler-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('hidrocooler.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">T° Recepción e Hidro.</span>
                                    </a>
                                </div>
                            </div>

                            <!--Temperaturas Granel-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('temperaturasGranel.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">T° Fruta a Granel</span>
                                    </a>
                                </div>
                            </div>

                            <!--Temperaturas Vaciado-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('temperaturasVaciado.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">T° Vaciado</span>
                                    </a>
                                </div>
                            </div>

                            <!--Temperaturas Control Packing-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('temperaturasControlPacking.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">T° Control Packing</span>
                                    </a>
                                </div>
                            </div>

                            <!--Temperaturas Producto Terminado-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('temperaturasProductoTerminado.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">T° Producto Terminado</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </section>


                    <!------------Sellados de Bolsas-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M17.1 15.8C16.6 15.7 16 16 15.9 16.5C15.7 17.4 14.9 18 14 18H6C4.9 18 4 17.1 4 16V8C4 6.9 4.9 6 6 6H14C15.1 6 16 6.9 16 8V9.4H18V8C18 5.8 16.2 4 14 4H6C3.8 4 2 5.8 2 8V16C2 18.2 3.8 20 6 20H14C15.8 20 17.4 18.8 17.9 17.1C17.9 16.5 17.6 16 17.1 15.8Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M11.9 9.39999H21.9L17.6 13.7C17.2 14.1 16.6 14.1 16.2 13.7L11.9 9.39999Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Sellados de Bolsas</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Crear Inspección-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('selladosBolsas.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Crear Inspección</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!------------Secado de Nueces-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <i class="fa-solid fa-toilets-portable"></i>
                                </span>
                                <span class="menu-title text-white">Secado de Nueces</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Control Humedad-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('secadoNueces.controlHumedad.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Control Humedad</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!------------Normas Calidad-------------->
                    <section>
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="menu-link" href="{{ route('data.normasCalidad') }}">
                                <div class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path opacity="0.3" d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22ZM12.5 18C12.5 17.4 12.6 17.5 12 17.5H8.5C7.9 17.5 8 17.4 8 18C8 18.6 7.9 18.5 8.5 18.5L12 18C12.6 18 12.5 18.6 12.5 18ZM16.5 13C16.5 12.4 16.6 12.5 16 12.5H8.5C7.9 12.5 8 12.4 8 13C8 13.6 7.9 13.5 8.5 13.5H15.5C16.1 13.5 16.5 13.6 16.5 13ZM12.5 8C12.5 7.4 12.6 7.5 12 7.5H8C7.4 7.5 7.5 7.4 7.5 8C7.5 8.6 7.4 8.5 8 8.5H12C12.6 8.5 12.5 8.6 12.5 8Z" fill="currentColor"/>
                                        <rect x="7" y="17" width="6" height="2" rx="1" fill="currentColor"/>
                                        <rect x="7" y="12" width="10" height="2" rx="1" fill="currentColor"/>
                                        <rect x="7" y="7" width="6" height="2" rx="1" fill="currentColor"/>
                                        <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </div>
                                <span class="menu-title text-white">Normas de Calidad</span>
                                <span style="padding-left:20px" class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                            </a>
                        </div>
                    </section>
                @endif


                <!--Operarios-->
                @if (auth()->user()->rol == 'Operarios')

                    <!------------OPERARIOS-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M11.7 8L7.49998 15.3L4.59999 20.3C3.49999 18.4 3.1 17.7 2.3 16.3C1.9 15.7 1.9 14.9 2.3 14.3L8.8 3L11.7 8Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M11.7 8L8.79999 3H13.4C14.1 3 14.8 3.4 15.2 4L20.6 13.3H14.8L11.7 8ZM7.49997 15.2L4.59998 20.2H17.6C18.3 20.2 19 19.8 19.4 19.2C20.2 17.7 20.6 17 21.7 15.2H7.49997Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Operarios</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Cerezas-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('preSif.cerezas.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Lotes Cerezas</span>
                                    </a>
                                </div>
                            </div>

                            <!--Carozos-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('preSif.carozos.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Lotes Carozos</span>
                                    </a>
                                </div>
                            </div>

                            <!--D'Agen-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('preSif.dagen.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Lotes D'Agen</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </section>

                @endif


                <!--Sadema-->
                @if (auth()->user()->rol == 'Sadema')

                    <!------------Hidrocooler-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <i style="font-size: 15px" class="fa-solid fa-house-flood-water"></i>
                                </span>
                                <span class="menu-title text-white">Hidrocooler</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Crear Inspección-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('v2.Hidrocooler.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Crear Inspección</span>
                                    </a>
                                </div>
                            </div>



                            <!--Consolidado-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosHidrocooler">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Consolidado</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </section>


                    <!------------Pre Frío-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <i style="font-size: 15px" class="fa-solid fa-house-flood-water"></i>
                                </span>
                                <span class="menu-title text-white">Pre Frío</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Crear Inspección-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('sadema.preFrios.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Crear Inspección</span>
                                    </a>
                                </div>
                            </div>



                            <!--Consolidado-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('sadema.preFrios.consolidado') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Consolidado</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </section>


                     <!------------T° Cámara Mantención-------------->
                     <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <i style="font-size: 15px" class="fa-solid fa-house-flood-water"></i>
                                </span>
                                <span class="menu-title text-white">T° Cámara Mantención</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Crear Inspección-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('sadema.camaraMantencion.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Crear Inspección</span>
                                    </a>
                                </div>
                            </div>



                            <!--Consolidado-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('sadema.camaraMantencion.consolidado') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Consolidado</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </section>

                @endif


                <!--Aplicadores-->
                @if (auth()->user()->rol == 'Aplicadores')

                    <!------------Pozos-------------->
                    <section>
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="menu-link" href="{{ route('aplicadores.pozos.index') }}">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M16.925 3.90078V8.00077L12.025 10.8008V5.10078L15.525 3.10078C16.125 2.80078 16.925 3.20078 16.925 3.90078ZM2.525 13.5008L6.025 15.5008L10.925 12.7008L6.025 9.90078L2.525 11.9008C1.825 12.3008 1.825 13.2008 2.525 13.5008ZM18.025 19.7008V15.6008L13.125 12.8008V18.5008L16.625 20.5008C17.225 20.8008 18.025 20.4008 18.025 19.7008Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M8.52499 3.10078L12.025 5.10078V10.8008L7.125 8.00077V3.90078C7.125 3.20078 7.92499 2.80078 8.52499 3.10078ZM7.42499 20.5008L10.925 18.5008V12.8008L6.02499 15.6008V19.7008C6.02499 20.4008 6.82499 20.8008 7.42499 20.5008ZM21.525 11.9008L18.025 9.90078L13.125 12.7008L18.025 15.5008L21.525 13.5008C22.225 13.2008 22.225 12.3008 21.525 11.9008Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Pozos</span>
                                <span style="padding-left:20px" class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                            </a>
                        </div>
                    </section>

                     <!------------Productos Químicos-------------->
                     <section>
                        <div class="menu-item">
                            <!--begin:Menu link-->
                            <a class="menu-link" href="{{ route('aplicadores.productos.index') }}">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M16.925 3.90078V8.00077L12.025 10.8008V5.10078L15.525 3.10078C16.125 2.80078 16.925 3.20078 16.925 3.90078ZM2.525 13.5008L6.025 15.5008L10.925 12.7008L6.025 9.90078L2.525 11.9008C1.825 12.3008 1.825 13.2008 2.525 13.5008ZM18.025 19.7008V15.6008L13.125 12.8008V18.5008L16.625 20.5008C17.225 20.8008 18.025 20.4008 18.025 19.7008Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M8.52499 3.10078L12.025 5.10078V10.8008L7.125 8.00077V3.90078C7.125 3.20078 7.92499 2.80078 8.52499 3.10078ZM7.42499 20.5008L10.925 18.5008V12.8008L6.02499 15.6008V19.7008C6.02499 20.4008 6.82499 20.8008 7.42499 20.5008ZM21.525 11.9008L18.025 9.90078L13.125 12.7008L18.025 15.5008L21.525 13.5008C22.225 13.2008 22.225 12.3008 21.525 11.9008Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Productos Químicos</span>
                                <span style="padding-left:20px" class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                            </a>
                        </div>
                    </section>


                     <!------------Químicos en Pozos-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <i style="font-size: 17px" class="fa-solid fa-flask"></i>
                                </span>
                                <span class="menu-title text-white">Químicos en Pozos</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Crear Inspección -->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('aplicadores.quimicosPozo.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Crear Inspección </span>
                                    </a>
                                </div>
                            </div>

                            <!--Informe Consumo-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('aplicadores.quimicosPozo.informeConsumo') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Informe Consumo</span>
                                    </a>
                                </div>
                            </div>

                            <!--Consolidado-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('aplicadores.quimicosPozo.consolidado') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Consolidado</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </section>


                     <!------------Verificacion Agua-------------->
                     <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <i style="font-size: 17px" class="fa-solid fa-flask"></i>
                                </span>
                                <span class="menu-title text-white">Verificacion Agua</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Crear Inspección -->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('aplicadores.verificacionAgua.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Crear Inspección </span>
                                    </a>
                                </div>
                            </div>

                            <!--Consolidado-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('aplicadores.verificacionAgua.consolidado') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Consolidado</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </section>

                @endif


                <!--Administracion-->
                @if (auth()->user()->rol == 'Administracion')

                <!------------Sadema-------------->
                <section>
                    <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                        <span class="menu-link">
                            <span class="menu-icon">
                                <i style="font-size: 15px" class="fa-solid fa-house-flood-water"></i>
                            </span>
                            <span class="menu-title text-white">Sadema</span>
                            <span class="menu-arrow"></span>
                        </span>


                        <!--Contro Pre Frío-->
                        <div class="menu-sub menu-sub-accordion">
                            <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                <span class="menu-link">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Control Pre Frío</span>
                                    <span class="menu-arrow"></span>
                                </span>
                                <div class="menu-sub menu-sub-accordion menu-active-bg">

                                    <!--Crear Inspección-->
                                    <div class="menu-item">
                                        <a class="menu-link" href="{{ route('sadema.preFrios.index') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet bullet-dot"></span>
                                            </span>
                                            <span class="menu-title">Crear Inspección</span>
                                        </a>
                                    </div>

                                    <!--Consolidado-->
                                    <div class="menu-item">
                                        <a class="menu-link" href="{{ route('sadema.preFrios.consolidado') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet bullet-dot"></span>
                                            </span>
                                            <span class="menu-title">Consolidado</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <!--Hidrocooler-->
                        <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Hidrocooler</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">

                                        <!--Crear Inspección-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('v2.Hidrocooler.index') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Crear Inspección</span>
                                            </a>
                                        </div>

                                        <!--Consolidado-->
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosHidrocooler">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Consolidado</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                        </div>


                            <!--T° Cámara Mantención<-->
                        <div class="menu-sub menu-sub-accordion">
                            <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                <span class="menu-link">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">T° Cámara Mantención<</span>
                                    <span class="menu-arrow"></span>
                                </span>
                                <div class="menu-sub menu-sub-accordion menu-active-bg">

                                    <!--Crear Inspección-->
                                    <div class="menu-item">
                                        <a class="menu-link" href="{{ route('sadema.camaraMantencion.index') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet bullet-dot"></span>
                                            </span>
                                            <span class="menu-title">Crear Inspección</span>
                                        </a>
                                    </div>

                                    <!--Consolidado-->
                                    <div class="menu-item">
                                        <a class="menu-link" href="{{ route('sadema.camaraMantencion.consolidado') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet bullet-dot"></span>
                                            </span>
                                            <span class="menu-title">Consolidado</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </section>


                <!------------Aplicadores-------------->
                <section>
                    <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                        <span class="menu-link">
                            <span class="menu-icon">
                                <i style="font-size: 17px" class="fa-solid fa-flask"></i>
                            </span>
                            <span class="menu-title text-white">Aplicadores</span>
                            <span class="menu-arrow"></span>
                        </span>

                        <!--Pozos-->
                        <div class="menu-sub menu-sub-accordion">
                            <div class="menu-item">
                                <a class="menu-link" href="{{ route('aplicadores.pozos.index') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Pozos</span>
                                </a>
                            </div>
                        </div>

                        <!--Productos Químicos-->
                        <div class="menu-sub menu-sub-accordion">
                            <div class="menu-item">
                                <a class="menu-link" href="{{ route('aplicadores.productos.index') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Productos Químicos</span>
                                </a>
                            </div>
                        </div>


                        <!--Químicos en Pozos-->
                        <div class="menu-sub menu-sub-accordion">
                            <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                <span class="menu-link">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Químicos en Pozos</span>
                                    <span class="menu-arrow"></span>
                                </span>
                                <div class="menu-sub menu-sub-accordion menu-active-bg">

                                    <!--Crear Inspección-->
                                    <div class="menu-item">
                                        <a class="menu-link" href="{{ route('aplicadores.quimicosPozo.index') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet bullet-dot"></span>
                                            </span>
                                            <span class="menu-title">Crear Inspección</span>
                                        </a>
                                    </div>

                                        <!--Informe Consumo-->
                                        <div class="menu-item">
                                        <a class="menu-link" href="{{ route('aplicadores.quimicosPozo.informeConsumo') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet bullet-dot"></span>
                                            </span>
                                            <span class="menu-title">Informe Consumo</span>
                                        </a>
                                    </div>

                                    <!--Consolidado-->
                                    <div class="menu-item">
                                        <a class="menu-link" href="{{ route('aplicadores.quimicosPozo.consolidado') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet bullet-dot"></span>
                                            </span>
                                            <span class="menu-title">Consolidado</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <!--Verificación Agua-->
                        <div class="menu-sub menu-sub-accordion">
                            <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                <span class="menu-link">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Verificación Agua</span>
                                    <span class="menu-arrow"></span>
                                </span>
                                <div class="menu-sub menu-sub-accordion menu-active-bg">

                                    <!--Crear Inspección-->
                                    <div class="menu-item">
                                        <a class="menu-link" href="{{ route('aplicadores.verificacionAgua.index') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet bullet-dot"></span>
                                            </span>
                                            <span class="menu-title">Crear Inspección</span>
                                        </a>
                                    </div>

                                    <!--Consolidado-->
                                    <div class="menu-item">
                                        <a class="menu-link" href="{{ route('aplicadores.verificacionAgua.consolidado') }}">
                                            <span class="menu-bullet">
                                                <span class="bullet bullet-dot"></span>
                                            </span>
                                            <span class="menu-title">Consolidado</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </section>


                <!------------OPERARIOS-------------->
                <section>
                    <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                        <span class="menu-link">
                            <span class="menu-icon">
                                <span class="svg-icon svg-icon-2">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11.7 8L7.49998 15.3L4.59999 20.3C3.49999 18.4 3.1 17.7 2.3 16.3C1.9 15.7 1.9 14.9 2.3 14.3L8.8 3L11.7 8Z" fill="currentColor"/>
                                    <path opacity="0.3" d="M11.7 8L8.79999 3H13.4C14.1 3 14.8 3.4 15.2 4L20.6 13.3H14.8L11.7 8ZM7.49997 15.2L4.59998 20.2H17.6C18.3 20.2 19 19.8 19.4 19.2C20.2 17.7 20.6 17 21.7 15.2H7.49997Z" fill="currentColor"/>
                                    </svg>
                                </span>
                            </span>
                            <span class="menu-title text-white">Operarios</span>
                            <span class="menu-arrow"></span>
                        </span>

                        <!--Cerezas-->
                        <div class="menu-sub menu-sub-accordion">
                            <div class="menu-item">
                                <a class="menu-link" href="{{ route('preSif.cerezas.index') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Lotes Cerezas</span>
                                </a>
                            </div>
                        </div>

                        <!--Carozos-->
                        <div class="menu-sub menu-sub-accordion">
                            <div class="menu-item">
                                <a class="menu-link" href="{{ route('preSif.carozos.index') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Lotes Carozos</span>
                                </a>
                            </div>
                        </div>

                        <!--D'Agen-->
                        <div class="menu-sub menu-sub-accordion">
                            <div class="menu-item">
                                <a class="menu-link" href="{{ route('preSif.dagen.index') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Lotes D'Agen</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </section>

                <!------------Controles Packing-------------->
                <section>
                    <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                        <span class="menu-link">
                            <span class="menu-icon">
                                <span class="svg-icon svg-icon-2">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M21.7 18.9L18.6 15.8C17.9 16.9 16.9 17.9 15.8 18.6L18.9 21.7C19.3 22.1 19.9 22.1 20.3 21.7L21.7 20.3C22.1 19.9 22.1 19.3 21.7 18.9Z" fill="currentColor"/>
                                    <path opacity="0.3" d="M11 20C6 20 2 16 2 11C2 6 6 2 11 2C16 2 20 6 20 11C20 16 16 20 11 20ZM11 4C7.1 4 4 7.1 4 11C4 14.9 7.1 18 11 18C14.9 18 18 14.9 18 11C18 7.1 14.9 4 11 4ZM8 11C8 9.3 9.3 8 11 8C11.6 8 12 7.6 12 7C12 6.4 11.6 6 11 6C8.2 6 6 8.2 6 11C6 11.6 6.4 12 7 12C7.6 12 8 11.6 8 11Z" fill="currentColor"/>
                                    </svg>
                                </span>
                            </span>
                            <span class="menu-title text-white">Controles Packing</span>
                            <span class="menu-arrow"></span>
                        </span>

                        <!--Control Recepción e Hidrocooler-->
                        <div class="menu-sub menu-sub-accordion">
                            <div class="menu-item">
                                <a class="menu-link" href="{{ route('hidrocooler.index') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">T° Recepción e Hidro.</span>
                                </a>
                            </div>
                        </div>

                        <!--Temperaturas Granel-->
                        <div class="menu-sub menu-sub-accordion">
                            <div class="menu-item">
                                <a class="menu-link" href="{{ route('temperaturasGranel.index') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">T° Fruta a Granel</span>
                                </a>
                            </div>
                        </div>

                        <!--Temperaturas Vaciado-->
                        <div class="menu-sub menu-sub-accordion">
                            <div class="menu-item">
                                <a class="menu-link" href="{{ route('temperaturasVaciado.index') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">T° Vaciado</span>
                                </a>
                            </div>
                        </div>

                        <!--Temperaturas Control Packing-->
                        <div class="menu-sub menu-sub-accordion">
                            <div class="menu-item">
                                <a class="menu-link" href="{{ route('temperaturasControlPacking.index') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">T° Control Packing</span>
                                </a>
                            </div>
                        </div>

                        <!--Temperaturas Producto Terminado-->
                        <div class="menu-sub menu-sub-accordion">
                            <div class="menu-item">
                                <a class="menu-link" href="{{ route('temperaturasProductoTerminado.index') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">T° Producto Terminado</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </section>


                <!------------Sellados de Bolsas-------------->
                <section>
                    <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                        <span class="menu-link">
                            <span class="menu-icon">
                                <span class="svg-icon svg-icon-2">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M17.1 15.8C16.6 15.7 16 16 15.9 16.5C15.7 17.4 14.9 18 14 18H6C4.9 18 4 17.1 4 16V8C4 6.9 4.9 6 6 6H14C15.1 6 16 6.9 16 8V9.4H18V8C18 5.8 16.2 4 14 4H6C3.8 4 2 5.8 2 8V16C2 18.2 3.8 20 6 20H14C15.8 20 17.4 18.8 17.9 17.1C17.9 16.5 17.6 16 17.1 15.8Z" fill="currentColor"/>
                                    <path opacity="0.3" d="M11.9 9.39999H21.9L17.6 13.7C17.2 14.1 16.6 14.1 16.2 13.7L11.9 9.39999Z" fill="currentColor"/>
                                    </svg>
                                </span>
                            </span>
                            <span class="menu-title text-white">Sellados de Bolsas</span>
                            <span class="menu-arrow"></span>
                        </span>

                        <!--Crear Inspección-->
                        <div class="menu-sub menu-sub-accordion">
                            <div class="menu-item">
                                <a class="menu-link" href="{{ route('selladosBolsas.index') }}">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Crear Inspección</span>
                                </a>
                            </div>
                        </div>

                        <!--Consolidado-->
                        <div class="menu-sub menu-sub-accordion">
                            <div class="menu-item">
                                <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadoSelladosBolsasData">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Consolidado</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </section>


                <!------------Secado de Nueces-------------->
                <section>
                    <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                        <span class="menu-link">
                            <span class="menu-icon">
                                <i class="fa-solid fa-toilets-portable"></i>
                            </span>
                            <span class="menu-title text-white">Secado de Nueces</span>
                            <span class="menu-arrow"></span>
                        </span>

                        <!--Vista Secadores-->
                        <div class="menu-sub menu-sub-accordion">
                            <div class="menu-item">
                                @if ($muestrasActivas > 0)
                                    <a class="menu-link" href="{{ route('secadoNueces.vistaSecadores.index') }}" target="_blank">
                                    @else
                                    <a class="menu-link" onclick="MuestrasSecadoresActivas();">
                                @endif

                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Vista Secadores</span>
                                </a>
                            </div>
                        </div>

                            <!--Consolidado-->
                            <div class="menu-sub menu-sub-accordion">
                            <div class="menu-item">
                                <a class="menu-link" href="{{ route('secadoNueces.controlHumedad.consolidado.index') }}" target="_blank">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Consolidado</span>
                                </a>
                            </div>
                        </div>

                    </div>
                </section>

                @endif


                <!--ASESOR-->
                @if (auth()->user()->rol == 'Asesor')

                    <!------------Nueces-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <span class="svg-icon svg-icon-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M16.925 3.90078V8.00077L12.025 10.8008V5.10078L15.525 3.10078C16.125 2.80078 16.925 3.20078 16.925 3.90078ZM2.525 13.5008L6.025 15.5008L10.925 12.7008L6.025 9.90078L2.525 11.9008C1.825 12.3008 1.825 13.2008 2.525 13.5008ZM18.025 19.7008V15.6008L13.125 12.8008V18.5008L16.625 20.5008C17.225 20.8008 18.025 20.4008 18.025 19.7008Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M8.52499 3.10078L12.025 5.10078V10.8008L7.125 8.00077V3.90078C7.125 3.20078 7.92499 2.80078 8.52499 3.10078ZM7.42499 20.5008L10.925 18.5008V12.8008L6.02499 15.6008V19.7008C6.02499 20.4008 6.82499 20.8008 7.42499 20.5008ZM21.525 11.9008L18.025 9.90078L13.125 12.7008L18.025 15.5008L21.525 13.5008C22.225 13.2008 22.225 12.3008 21.525 11.9008Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </span>
                                <span class="menu-title text-white">Nueces</span>
                                <span class="menu-arrow"></span>
                            </span>

                            <!--Recepciones-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Recepciones</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <!--Monfrut-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('nueces.recepciones.monfrut') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Monfrut</span>
                                            </a>
                                        </div>

                                        <!--Clientes-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('nueces.recepciones.clientes') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Clientes</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!--Ensacado-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Ensacado</span>
                                        <span class="menu-arrow"></span>
                                    </span>
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <!--Crear Proceso-->
                                        <div class="menu-item">
                                            <a class="menu-link" href="{{ route('nueces.ensacado.index') }}">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Crear Proceso</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                             <!--Pre Embarques-->
                            <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    <a class="menu-link" href="{{ route('nueces.preEmbarques.index') }}">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Pre Embarques</span>
                                    </a>
                                </div>
                            </div>


                            <!--Consolidados-->
                            <div class="menu-sub menu-sub-accordion">
                                <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                                    <span class="menu-link">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Consolidados</span>
                                        <span class="menu-arrow"></span>
                                    </span>

                                     <!--Recepciones-->
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadoRecepcionesNueces">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Recepciones</span>
                                            </a>
                                        </div>
                                    </div>

                                     <!--Ensacado-->
                                     <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosEnsacadoNueces">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Ensacado</span>
                                            </a>
                                        </div>
                                    </div>

                                    <!--Descarte Ensacado-->
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosDescarteEnsacadoNueces">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Descarte Ensacado</span>
                                            </a>
                                        </div>
                                    </div>

                                    <!--Pesos Procesos-->
                                    <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosProcesosPesosNueces">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Pesos Procesos</span>
                                            </a>
                                        </div>
                                    </div>

                                     <!--Análisis de Semillas-->
                                     <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                            <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosAnalisisSemillas">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Análisis de Semillas</span>
                                            </a>
                                        </div>
                                    </div>

                                     <!--Pre Embarques-->
                                     <div class="menu-sub menu-sub-accordion menu-active-bg">
                                        <div class="menu-item">
                                             <a class="menu-link" data-bs-toggle="modal" data-bs-target="#consolidadosPreEmbarques">
                                                <span class="menu-bullet">
                                                    <span class="bullet bullet-dot"></span>
                                                </span>
                                                <span class="menu-title">Pre Embarques</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>


                    <!------------Proyecciones-------------->
                    <section>
                        <div data-kt-menu-trigger="click" class="menu-item menu-accordion">
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <i class="fa-solid fa-tv"></i>
                                </span>
                                <span class="menu-title text-white">Proyecciones</span>
                                <span class="menu-arrow"></span>
                            </span>

                             <!--Vista Secadores-->
                             <div class="menu-sub menu-sub-accordion">
                                <div class="menu-item">
                                    @if ($muestrasActivas > 0)
                                        <a class="menu-link" href="{{ route('secadoNueces.vistaSecadores.index') }}" target="_blank">
                                        @else
                                        <a class="menu-link" onclick="MuestrasSecadoresActivas();">
                                    @endif

                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Vista Secadores</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </section>


                @endif



            </div>
        </div>
    </div>
</div>
<!--end::Sidebar-->






<!--Modales Consolidados Despachos-->
@include('Includes.Despachos.ModalesConsolidadosDespachos')

<!--Modales Consolidados Sellado de Bolsas-->
@include('Includes.SelladosBolsas.ModalesConsolidadoSellados')


<!--Modales Consolidados Cerezas-->
@include('Includes.Cerezas.ModalesConsolidadoCerezas')

<!--Modales Consolidados Carozos-->
@include('Includes.Carozos.ModalesConsolidadoCarozos')

<!--Modales Consolidados Cerezas-->
@include('Includes.Dagen.ModalesConsolidadoDagen')

<!--Modales Consolidados Manzanas-->
@include('Includes.Manzana.ModalesConsolidado')

<!--Modales Consolidados Peras-->
@include('Includes.Peras.ModalesConsolidadoPeras')

<!--Modales Consolidados Nueces-->
@include('Includes.Nueces.ModalesConsolidadoNueces')

<!--Modales Consolidados Pre Cosechas-->
@include('Includes.PreCosechas.ModalesConsolidadoCerezas')

<!--Consolidados Hidrocooler-->
@include('Hidrocooler.ModalConsolidados')





<script>
    function EnConstruccion(){
        Swal.fire({
            text: "Lo sentimos esta sección no esta disponible por el momento",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });
    }
</script>


<script>
    function SinProcesosVivo(){
        Swal.fire({
            html: "Lo sentimos! no existen registros para revisar <b>PROCESOS EN VIVO</b>",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });
    }
</script>



<script>
    function MuestrasSecadoresActivas(){
        Swal.fire({
            html: "Lo sentimos debes tener al menos 1 muestra creada en algún secador activo para visualizar",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok, Salir!",
            customClass: {
            confirmButton: "btn  btn-danger"
            }
        });
    }
</script>



