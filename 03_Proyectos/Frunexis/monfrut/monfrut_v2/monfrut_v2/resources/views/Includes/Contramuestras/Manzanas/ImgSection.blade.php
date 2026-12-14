<!--Imagenes-->

@if ($imagenCount > 0)
<section class="mt-3">
    <div class="card no-border shadow">
        <div class="card-body">
            <div class="row">
                <div class="col-10 col-md-7 col-lg-7 col-xl-7">
                    <div class="d-flex">
                        <span class="svg-icon svg-icon-3 svg-icon-success">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                            <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                            <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                            <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                            </svg>
                        </span>
                        <h5 class="ml-3 fs-7">IMAGENES EN MUESTRA</h5>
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

            <form action="{{ route('contramuestras.manzanas.ImgUpdate') }}" class="Update-registro" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row mt-4">
                    @foreach ($imagenes as $item)
                        <div class="col-12 col-md-3 col-lg-2 col-xl-2 mb-5">
                            <div>
                                <input type="hidden" name="imagen[]" value="{{ $item->id }}">
                                <div class="text-center">
                                    <a href="{{ $imgInspecciones }}{{ $item->imagenes }}" data-caption="{{ $item->descripcion }}"  class="fancybox imagen" data-fancybox="gallery1">
                                        <img  src="{{ $imgInspecciones }}{{ $item->imagenes }}" class="shadow pull-up imagenes" alt="">
                                    </a>

                                    <select style="height: 40px" class="form-select form-select-solid border border-secondary mt-2 text-center" name="descripcion[]" data-control="select2" data-placeholder="Seleccione Nombre" data-allow-clear="true">
                                        <option value="{{ $item->descripcion }}">{{ $item->descripcion }}</option>
                                        <option value="ETIQUETA CAJA">ETIQUETA CAJA</option>
                                        <option value="TRAZABILIDAD">TRAZABILIDAD</option>
                                        <option value="APARIENCIA DE APERTURA">APARIENCIA DE APERTURA</option>
                                        <option value="PESO NETO">PESO NETO</option>
                                        <option value="TEMPERATURA PULPA">TEMPERATURA PULPA</option>
                                        <option value="CALIBRE">CALIBRE</option>
                                        <option value="CATEGORIA">CATEGORIA</option>
                                        <option value="PESO PROCESO">PESO PROCESO</option>
                                        <option value="CONDICION ABSORB">CONDICION ABSORB</option>
                                        <option value="CONDICION INTERNA">CONDICION INTERNA</option>

                                        <!--Calidad-->
                                        <option value="ALMIDON">ALMIDON</option>
                                        <option value="COLORACIÓN BLANCA">COLORACIÓN BLANCA</option>
                                        <option value="COLORACIÓN ROJIZA">COLORACIÓN ROJIZA</option>
                                        <option value="CORCHO">CORCHO</option>
                                        <option value="DAÑO POR GRANIZO">DAÑO POR GRANIZO</option>
                                        <option value="DAÑO POR HELADA">DAÑO POR HELADA</option>
                                        <option value="FALTA DE COLOR DE CUBRIMIENTO">FALTA DE COLOR DE CUBRIMIENTO</option>
                                        <option value="DEFORMES">DEFORMES</option>
                                        <option value="GOLPE DE SOL (LEVE / SEVERO)">GOLPE DE SOL (LEVE / SEVERO)</option>
                                        <option value="INFILTRACIÓN">INFILTRACIÓN</option>
                                        <option value="MANCHAS">MANCHAS</option>
                                        <option value="BAJO CALIBRE">BAJO CALIBRE</option>
                                        <option value="SOBRE CALIBRE">SOBRE CALIBRE</option>
                                        <option value="RAMALEO">RAMALEO</option>
                                        <option value="ROCE">ROCE</option>
                                        <option value="RUSSET PEDUNCULAR">RUSSET PEDUNCULAR</option>
                                        <option value="RUSSET SUPERFICIAL">RUSSET SUPERFICIAL</option>
                                        <option value="VENTURIA">VENTURIA</option>
                                        <option value="CALIZ">CALIZ</option>
                                        <option value="OTROS CALIDAD">OTROS CALIDAD</option>

                                       <!--Condición-->
                                       <option value="BITTER PIT">BITTER PIT</option>
                                       <option value="CHANCHITO BLANCO">CHANCHITO BLANCO</option>
                                       <option value="CORAZÓN ACUOSO">CORAZÓN ACUOSO</option>
                                       <option value="CORAZÓN MOHOSO">CORAZÓN MOHOSO</option>
                                       <option value="DAÑO DE POLILLA">DAÑO DE POLILLA</option>
                                       <option value="DESGARRO PEDUNCULAR">DESGARRO PEDUNCULAR</option>
                                       <option value="DESHIDRATACIÓN DE FRUTO">DESHIDRATACIÓN DE FRUTO</option>
                                       <option value="ESCALDADO SUPERFICIAL">ESCALDADO SUPERFICIAL</option>
                                       <option value="ESCAMA DE SAN JOSE">ESCAMA DE SAN JOSE</option>
                                       <option value="GRIETAS CHEKING">GRIETAS CHEKING</option>
                                       <option value="GRIETAS CRACKING">GRIETAS CRACKING</option>
                                       <option value="GRIETAS FLECKING">GRIETAS FLECKING</option>
                                       <option value="HERIDA PEDUNCULAR">HERIDA PEDUNCULAR</option>
                                       <option value="HERIDA ABIERTA">HERIDA ABIERTA</option>
                                       <option value="HERIDA CICATRIZADA">HERIDA CICATRIZADA</option>
                                       <option value="MACHUCÓN">MACHUCÓN</option>
                                       <option value="LENTICELOSIS">LENTICELOSIS</option>
                                       <option value="PARDEAMIENTO INTERNO">PARDEAMIENTO INTERNO</option>
                                       <option value="PARTIDURA PEDUNCULAR">PARTIDURA PEDUNCULAR</option>
                                       <option value="PUDRICIONES">PUDRICIONES</option>
                                       <option value="PULGÓN LANÍGERO">PULGÓN LANÍGERO</option>
                                       <option value="QUEMADURA DE SOL">QUEMADURA DE SOL</option>
                                       <option value="RESIDUOS QUIMICOS">RESIDUOS QUIMICOS</option>
                                       <option value="SOBREMADUREZ">SOBREMADUREZ</option>
                                       <option value="MOLD LEVE">MOLD LEVE</option>
                                       <option value="DAÑO POR TIJERA">DAÑO POR TIJERA</option>
                                       <option value="OTROS CONDICIÓN">OTROS CONDICIÓN</option>
                                        <!--Otros-->
                                        <option value="BRIX">BRIX</option>
                                        <option value="PRESIONES">PRESIONES</option>
                                        <option value="FRUTOS SANOS">FRUTOS SANOS</option>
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
