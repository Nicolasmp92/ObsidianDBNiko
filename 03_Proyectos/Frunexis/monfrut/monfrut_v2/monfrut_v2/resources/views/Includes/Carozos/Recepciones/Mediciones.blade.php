@php
    use App\Models\Carozos\Recepciones\CarozosRecepcionCalibre;
@endphp


 <!--Resultados Calibres-->
@if ($calibresCount > 0)
    <section class="mt-3">
        <div class="card no-border shadow">
            <div class="card-body">
                <div class="row">
                    <div class="col-12 col-md-7 col-lg-7 col-xl-7 mb-3">
                        <div class="d-flex">
                            <span class="svg-icon svg-icon-4 svg-icon-success">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                </svg>
                            </span>
                            <h5 class="ml-3 fs-7">RESULTADOS MUESTRAS</h5>
                        </div>
                        <div style="width: 80%" class="separator separator-dotted border-secondary"></div>
                        <br>
                    </div>
                </div>


                <div class="row">
                    <!--Calibres-->
                    <div class="col-12 col-md-12 col-lg-12 col-xl-8 mb-3">
                        <figure class="highcharts-figure">
                            <div id="containerCalibres"></div>
                        </figure>
                    </div>

                    <div class="col-12 col-md-12 col-lg-12 col-xl-4 mb-3">
                        <div class="table-responsive">
                            <table class="table table-hover table-row-bordered no-wrap gy-2">
                                <thead>
                                    <tr style="border-bottom: 2px solid #04253a" class="fw-bold fs-8">
                                        <th class="text-center">CALIBRE</th>
                                        <th class="text-center">CANTIDAD</th>
                                        <th class="text-center">PORCENTAJE</th>
                                    </tr>
                                </thead>
                                <tbody id="tbodyCalibres">
                                    @foreach ($calibresResult as $item)

                                    @php
                                        $calibresCountFind       = CarozosRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('calibre', $item->calibre)->count();

                                        if($calibresCount > 0){
                                            $porcentCalibre   = $calibresCountFind*100/$calibresCount;
                                        } else {
                                            $porcentCalibre   = 0;
                                        }
                                    @endphp

                                        <tr class="text-center fs-7 font-weight-bold">
                                            <td>{{ $item->calibre }}</td>
                                            <td>{{ number_format($item->numero_calibres) }}</td>
                                            <td>{{ number_format($porcentCalibre , 1) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
@endif



 <!--Resultados Firmezas-->
 @if ($firmezasCount > 0)
 <section class="mt-3">
     <div class="card no-border shadow">
         <div class="card-body">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                    <div class="d-flex">
                        <span class="svg-icon svg-icon-5 svg-icon-success">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                            </svg>
                        </span>
                        <h5 class="ml-3 fs-8">MUESTRAS FIRMEZAS</h5>
                        <div class="ml-4">
                            <a style="margin-top: -13px"  href="{{ url('Carozos/Recepciones/Firmezas', ['id' => $recepciones->id, 'muestra' => $muestraFisrt->numero ]) }}" class="btn btn-icon btn-light-linkedin btn-sm">
                                <span class="svg-icon svg-icon-2">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M21.7 18.9L18.6 15.8C17.9 16.9 16.9 17.9 15.8 18.6L18.9 21.7C19.3 22.1 19.9 22.1 20.3 21.7L21.7 20.3C22.1 19.9 22.1 19.3 21.7 18.9Z" fill="currentColor"/>
                                    <path opacity="0.3" d="M11 20C6 20 2 16 2 11C2 6 6 2 11 2C16 2 20 6 20 11C20 16 16 20 11 20ZM11 4C7.1 4 4 7.1 4 11C4 14.9 7.1 18 11 18C14.9 18 18 14.9 18 11C18 7.1 14.9 4 11 4ZM8 11C8 9.3 9.3 8 11 8C11.6 8 12 7.6 12 7C12 6.4 11.6 6 11 6C8.2 6 6 8.2 6 11C6 11.6 6.4 12 7 12C7.6 12 8 11.6 8 11Z" fill="currentColor"/>
                                    </svg>
                                </span>
                            </a>
                        </div>
                    </div>
                    <div style="width: 80%" class="separator separator-dotted border-secondary mt-2"></div>
                </div>
            </div>
             @if ($firmezasSinDatos > 0)
                <div class="mt-5"><h3 class="fs-8 text-danger">ATENCION! TIENES MUESTRAS SIN COMPLETAR</h3></div>
             @endif
             <br>


             <div class="row">
                 <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                     <div class="table-responsive">
                         <table class="table table-hover table-row-bordered no-wrap gy-2">
                             <thead>
                                 <tr style="border-bottom: 2px solid #04253a" class="fw-bold fs-8">
                                     <th class="text-center">COLOR CUBRIN.</th>
                                     <th class="text-center">COLOR FONDO</th>
                                     <th class="text-center">PSI HOMBROS</th>
                                     <th class="text-center">PSI MEJILLA 1</th>
                                     <th class="text-center">PSI MEJILLA 2</th>
                                     <th class="text-center">PSI PUNTA</th>
                                     <th class="text-center">PSI SUTURA</th>
                                     <th class="text-center">BRIX</th>
                                 </tr>
                             </thead>
                             <tbody id="tbodyCalibres">
                                <tr class="text-center fs-7 font-weight-bold">
                                    <td>{{ number_format($colorCubrimiento) }}</td>
                                    <td>{{ number_format($colorFondo) }}</td>
                                    <td>{{ number_format($FirmezaHombros, 1) }}</td>
                                    <td>{{ number_format($Mejilla_1, 1) }}</td>
                                    <td>{{ number_format($Mejilla_2, 1) }}</td>
                                    <td>{{ number_format($FirmezaPunta, 1) }}</td>
                                    <td>{{ number_format($FirmezaSutura, 1) }}</td>
                                    <td>{{ number_format($BrixAvg, 1) }}</td>
                                </tr>
                             </tbody>
                         </table>
                     </div>
                 </div>

             </div>
         </div>
     </div>
 </section>
@endif





<!--Imagenes-->
@if ($imagenCount > 0)
    <section class="mt-3">
        <div class="card no-border shadow">
            <div class="card-body">
                <div class="row">
                    <div class="col-10 col-md-7 col-lg-7 col-xl-7">
                        <div class="d-flex">
                            <span class="svg-icon svg-icon-5 svg-icon-success">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                </svg>
                            </span>
                            <h5 class="ml-3 fs-8">IMAGENES EN MUESTRA</h5>
                        </div>

                        <div style="width: 80%" class="separator separator-dotted border-secondary"></div>
                        <br>
                    </div>

                    <div class="col-2 col-md-5 col-lg-5 col-xl-5 d-flex justify-content-end d-flex align-items-center">
                        <button class="btn btn-icon btn-outline btn-outline-dashed btn-outline-danger btn-active-light-danger btn-sm" data-bs-toggle="modal" data-bs-target="#eliminarImagenes">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </div>
                </div>
                <br>

                <form action="{{ route('carozos.recepciones.imagenes.update') }}" class="Update-registro" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row mt-4">
                        @foreach ($imagenes as $item)
                            <div class="col-12 col-md-3 col-lg-3 col-xl-2 mb-5">
                                <div>
                                    <input type="hidden" name="imagen[]" value="{{ $item->id }}">

                                    <div class="text-center">

                                        <a href="{{ $imgInspecciones }}{{ $item->imagenes }}" data-caption="{{ $item->descripcion }}"  class="fancybox imagen" data-fancybox="gallery1">
                                            <img  src="{{ $imgInspecciones }}{{ $item->imagenes }}" class="shadow pull-up imagenes" alt="">
                                        </a>

                                        <select style="height: 40px" class="form-select form-select-solid border border-secondary mt-2 text-center" name="descripcion[]" data-control="select2" data-placeholder="Seleccione Nombre" data-allow-clear="true">
                                            <option value="{{ $item->descripcion }}">{{ $item->descripcion }}</option>
                                            <option value="ESPONJAS">ESPONJAS</option>
                                            <option value="APARIENCIA DE BINS">APARIENCIA DE BINS</option>
                                            <option value="TEMPERATURAS">TEMPERATURAS</option>
                                            <option value="ETIQUETA DE CAMPO">ETIQUETA DE CAMPO</option>
                                            <option value="GUÍA">GUÍA</option>

                                            <!--Calidad-->
                                            <option value="FALTA DE CUBRIMIENTO">FALTA DE CUBRIMIENTO</option>
                                            <option value="FRUTOS DEFORMES">FRUTOS DEFORMES</option>
                                            <option value="MANCHAS">MANCHAS</option>
                                            <option value="GOLPE DE SOL">GOLPE DE SOL</option>
                                            <option value="RUSSET">RUSSET</option>
                                            <option value="PRECALIBRE">PRECALIBRE</option>
                                            <option value="ROCE">ROCE</option>
                                            <option value="FONDO VERDE">FONDO VERDE</option>
                                            <option value="VIROSIS">VIROSIS</option>
                                            <option value="GOMA EXTERNA">GOMA EXTERNA</option>
                                            <option value="INKING">INKING</option>
                                            <option value="OTROS CALIDAD">OTROS CALIDAD</option>

                                            <!--Condición-->
                                            <option value="CHANCHITO BLANCO">CHANCHITO BLANCO</option>
                                            <option value="DAÑO POR POLILLA">DAÑO POR POLILLA</option>
                                            <option value="DESHIDRATACION FRUTO">DESHIDRATACION FRUTO</option>
                                            <option value="ESCAMAS">ESCAMAS</option>
                                            <option value="HERIDAS ABIERTAS">HERIDAS ABIERTAS</option>
                                            <option value="HERIDA CICATRIZADA">HERIDA CICATRIZADA</option>
                                            <option value="MACHUCONES">MACHUCONES</option>
                                            <option value="PUDRICION">PUDRICION</option>
                                            <option value="RESIDUOS DE PRODUCTO">RESIDUOS DE PRODUCTO</option>
                                            <option value="FRUTA BLANDA">FRUTA BLANDA</option>
                                            <option value="SOBREMADUROS">SOBREMADUROS</option>
                                            <option value="DESGARRO PEDUNCULAR">DESGARRO PEDUNCULAR</option>
                                            <option value="QUEMADURA DE SOL">QUEMADURA DE SOL</option>
                                            <option value="CAROZO PARTIDO">CAROZO PARTIDO</option>
                                            <option value="GRIETA DE CRECIMIENTO">GRIETA DE CRECIMIENTO</option>
                                            <option value="DAÑO POR TRIPS">DAÑO POR TRIPS</option>
                                            <option value="HOMBROS BLANDOS">HOMBROS BLANDOS</option>
                                            <option value="PUNTA BLANDA">PUNTA BLANDA</option>
                                            <option value="SUTURA ABIERTA">SUTURA ABIERTA</option>
                                            <option value="DAÑO MECANICO">DAÑO MECANICO</option>
                                            <option value="OTROS CONDICIÓN">OTROS CONDICIÓN</option>

                                            <!--Otros-->
                                            <option value="BRIX">BRIX</option>
                                            <option value="FIRMEZAS">FIRMEZAS</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <br>

                    <div class="separator separator-dotted border-secondary my-1"></div>
                    <div class="row">
                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                            <button type="submit" class="btn outline-2 mt-2">
                                Actualizar Imágenes <i class="fa-solid fa-floppy-disk ml-1"></i>
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </section>
@endif


















