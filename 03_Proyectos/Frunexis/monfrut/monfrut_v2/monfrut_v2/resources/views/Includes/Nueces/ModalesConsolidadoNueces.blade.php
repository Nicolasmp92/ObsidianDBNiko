@php
    use App\Models\Exportadoras\Exportadora;
    use App\Models\Especies\Especie;


    $exportadoras         = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();
    $especiesNueces       = Especie::find(12);
@endphp

<!--Modal Consolidado Recepcion-->
<section>
    <div class="modal fade" tabindex="-1" id="consolidadoRecepcionesNueces">
        <div class="modal-dialog default">
            <div class="modal-content no-border">
                <div style="height: 60px" class="modal-header no-border azul-tabla">
                    <h3 style="font-size: 12px" class="modal-title text-white">CONSOLIDADOS RECEPCIONES NUECES</h3>
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </div>
                </div>

                <div class="modal-body">

                    <form action="{{ route('nueces.recepciones.consolidados') }}" target="_blank" class="mt-2 Registro-guardar" method="GET">
                        @csrf

                        <div class="row">
                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                <div class="form-group">
                                    <label>Exportadora <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid border-secondary" name="exportadora_id" aria-label="Select example" required="">
                                        <option></option>
                                        @foreach ($exportadoras as $item)
                                            <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                <div class="form-group">
                                    <label>Especie <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid border-secondary" name="especie_id"  aria-label="Select example" required="">
                                        <option value="{{ $especiesNueces->id }}">{{ $especiesNueces->nombre }}</option>
                                    </select>
                                </div>
                            </div>
                        </div>


                        <br>
                        <div class="separator separator-dotted border-secondary my-5"></div>
                        <div class="row">
                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                <button type="submit" class="btn outline-2 mt-2">
                                    Buscar
                                    <span class="svg-icon svg-icon-2 ml-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M21.7 18.9L18.6 15.8C17.9 16.9 16.9 17.9 15.8 18.6L18.9 21.7C19.3 22.1 19.9 22.1 20.3 21.7L21.7 20.3C22.1 19.9 22.1 19.3 21.7 18.9Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M11 20C6 20 2 16 2 11C2 6 6 2 11 2C16 2 20 6 20 11C20 16 16 20 11 20ZM11 4C7.1 4 4 7.1 4 11C4 14.9 7.1 18 11 18C14.9 18 18 14.9 18 11C18 7.1 14.9 4 11 4ZM8 11C8 9.3 9.3 8 11 8C11.6 8 12 7.6 12 7C12 6.4 11.6 6 11 6C8.2 6 6 8.2 6 11C6 11.6 6.4 12 7 12C7.6 12 8 11.6 8 11Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</section>




<!--Modal Consolidado Ensacado-->
<section>
    <div class="modal fade" tabindex="-1" id="consolidadosEnsacadoNueces">
        <div class="modal-dialog default">
            <div class="modal-content no-border">
                <div style="height: 60px" class="modal-header no-border azul-tabla">
                    <h3 style="font-size: 12px" class="modal-title text-white">CONSOLIDADOS ENSACADO NUECES</h3>
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </div>
                </div>

                <div class="modal-body">

                    <form action="{{ route('nueces.ensacado.consolidados.procesos') }}" target="_blank" class="mt-2 Registro-guardar" method="GET">
                        @csrf

                        <div class="row">
                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                <div class="form-group">
                                    <label>Exportadora <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid border-secondary" name="exportadora_id" aria-label="Select example" required="">
                                        <option></option>
                                        @foreach ($exportadoras as $item)
                                            <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                <div class="form-group">
                                    <label>Especie <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid border-secondary" name="especie_id"  aria-label="Select example" required="">
                                        <option value="{{ $especiesNueces->id }}">{{ $especiesNueces->nombre }}</option>
                                    </select>
                                </div>
                            </div>
                        </div>


                        <br>
                        <div class="separator separator-dotted border-secondary my-5"></div>
                        <div class="row">
                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                <button type="submit" class="btn outline-2 mt-2">
                                    Buscar
                                    <span class="svg-icon svg-icon-2 ml-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M21.7 18.9L18.6 15.8C17.9 16.9 16.9 17.9 15.8 18.6L18.9 21.7C19.3 22.1 19.9 22.1 20.3 21.7L21.7 20.3C22.1 19.9 22.1 19.3 21.7 18.9Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M11 20C6 20 2 16 2 11C2 6 6 2 11 2C16 2 20 6 20 11C20 16 16 20 11 20ZM11 4C7.1 4 4 7.1 4 11C4 14.9 7.1 18 11 18C14.9 18 18 14.9 18 11C18 7.1 14.9 4 11 4ZM8 11C8 9.3 9.3 8 11 8C11.6 8 12 7.6 12 7C12 6.4 11.6 6 11 6C8.2 6 6 8.2 6 11C6 11.6 6.4 12 7 12C7.6 12 8 11.6 8 11Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</section>








<!--Modal Consolidado Descarte Ensacado-->
<section>
    <div class="modal fade" tabindex="-1" id="consolidadosDescarteEnsacadoNueces">
        <div class="modal-dialog default">
            <div class="modal-content no-border">
                <div style="height: 60px" class="modal-header no-border azul-tabla">
                    <h3 style="font-size: 12px" class="modal-title text-white">CONSOLIDADOS DESCARTE ENSACADO NUECES</h3>
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </div>
                </div>

                <div class="modal-body">

                    <form action="{{ route('nueces.ensacado.consolidados.descartes') }}" target="_blank" class="mt-2 Registro-guardar" method="GET">
                        @csrf

                        <div class="row">
                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                <div class="form-group">
                                    <label>Exportadora <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid border-secondary" name="exportadora_id" aria-label="Select example" required="">
                                        <option></option>
                                        @foreach ($exportadoras as $item)
                                            <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                <div class="form-group">
                                    <label>Especie <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid border-secondary" name="especie_id"  aria-label="Select example" required="">
                                        <option value="{{ $especiesNueces->id }}">{{ $especiesNueces->nombre }}</option>
                                    </select>
                                </div>
                            </div>
                        </div>


                        <br>
                        <div class="separator separator-dotted border-secondary my-5"></div>
                        <div class="row">
                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                <button type="submit" class="btn outline-2 mt-2">
                                    Buscar
                                    <span class="svg-icon svg-icon-2 ml-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M21.7 18.9L18.6 15.8C17.9 16.9 16.9 17.9 15.8 18.6L18.9 21.7C19.3 22.1 19.9 22.1 20.3 21.7L21.7 20.3C22.1 19.9 22.1 19.3 21.7 18.9Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M11 20C6 20 2 16 2 11C2 6 6 2 11 2C16 2 20 6 20 11C20 16 16 20 11 20ZM11 4C7.1 4 4 7.1 4 11C4 14.9 7.1 18 11 18C14.9 18 18 14.9 18 11C18 7.1 14.9 4 11 4ZM8 11C8 9.3 9.3 8 11 8C11.6 8 12 7.6 12 7C12 6.4 11.6 6 11 6C8.2 6 6 8.2 6 11C6 11.6 6.4 12 7 12C7.6 12 8 11.6 8 11Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</section>






<!--Modal Consolidado Pesos Procesos-->
<section>
    <div class="modal fade" tabindex="-1" id="consolidadosProcesosPesosNueces">
        <div class="modal-dialog default">
            <div class="modal-content no-border">
                <div style="height: 60px" class="modal-header no-border azul-tabla">
                    <h3 style="font-size: 12px" class="modal-title text-white">CONSOLIDADOS PESOS PROCESOS NUECES</h3>
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </div>
                </div>

                <div class="modal-body">

                    <form action="{{ route('nueces.ensacado.consolidados.PesosEnvases') }}" target="_blank" class="mt-2 Registro-guardar" method="GET">
                        @csrf

                        <div class="row">
                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                <div class="form-group">
                                    <label>Exportadora <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid border-secondary" name="exportadora_id" aria-label="Select example" required="">
                                        <option></option>
                                        @foreach ($exportadoras as $item)
                                            <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                <div class="form-group">
                                    <label>Especie <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid border-secondary" name="especie_id"  aria-label="Select example" required="">
                                        <option value="{{ $especiesNueces->id }}">{{ $especiesNueces->nombre }}</option>
                                    </select>
                                </div>
                            </div>
                        </div>


                        <br>
                        <div class="separator separator-dotted border-secondary my-5"></div>
                        <div class="row">
                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                <button type="submit" class="btn outline-2 mt-2">
                                    Buscar
                                    <span class="svg-icon svg-icon-2 ml-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M21.7 18.9L18.6 15.8C17.9 16.9 16.9 17.9 15.8 18.6L18.9 21.7C19.3 22.1 19.9 22.1 20.3 21.7L21.7 20.3C22.1 19.9 22.1 19.3 21.7 18.9Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M11 20C6 20 2 16 2 11C2 6 6 2 11 2C16 2 20 6 20 11C20 16 16 20 11 20ZM11 4C7.1 4 4 7.1 4 11C4 14.9 7.1 18 11 18C14.9 18 18 14.9 18 11C18 7.1 14.9 4 11 4ZM8 11C8 9.3 9.3 8 11 8C11.6 8 12 7.6 12 7C12 6.4 11.6 6 11 6C8.2 6 6 8.2 6 11C6 11.6 6.4 12 7 12C7.6 12 8 11.6 8 11Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</section>




<!--Modal Consolidado Pesos Procesos-->
<section>
    <div class="modal fade" tabindex="-1" id="consolidadosAnalisisSemillas">
        <div class="modal-dialog default">
            <div class="modal-content no-border">
                <div style="height: 60px" class="modal-header no-border azul-tabla">
                    <h3 style="font-size: 12px" class="modal-title text-white">CONSOLIDADOS ANALISIS DE SEMILLAS</h3>
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </div>
                </div>

                <div class="modal-body">

                    <form action="{{ route('nueces.ensacado.consolidados.AnalisisSemilla') }}" target="_blank" class="mt-2 Registro-guardar" method="GET">
                        @csrf

                        <div class="row">
                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                <div class="form-group">
                                    <label>Exportadora <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid border-secondary" name="exportadora_id" aria-label="Select example" required="">
                                        <option></option>
                                        @foreach ($exportadoras as $item)
                                            <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                <div class="form-group">
                                    <label>Especie <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid border-secondary" name="especie_id"  aria-label="Select example" required="">
                                        <option value="{{ $especiesNueces->id }}">{{ $especiesNueces->nombre }}</option>
                                    </select>
                                </div>
                            </div>
                        </div>


                        <br>
                        <div class="separator separator-dotted border-secondary my-5"></div>
                        <div class="row">
                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                <button type="submit" class="btn outline-2 mt-2">
                                    Buscar
                                    <span class="svg-icon svg-icon-2 ml-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M21.7 18.9L18.6 15.8C17.9 16.9 16.9 17.9 15.8 18.6L18.9 21.7C19.3 22.1 19.9 22.1 20.3 21.7L21.7 20.3C22.1 19.9 22.1 19.3 21.7 18.9Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M11 20C6 20 2 16 2 11C2 6 6 2 11 2C16 2 20 6 20 11C20 16 16 20 11 20ZM11 4C7.1 4 4 7.1 4 11C4 14.9 7.1 18 11 18C14.9 18 18 14.9 18 11C18 7.1 14.9 4 11 4ZM8 11C8 9.3 9.3 8 11 8C11.6 8 12 7.6 12 7C12 6.4 11.6 6 11 6C8.2 6 6 8.2 6 11C6 11.6 6.4 12 7 12C7.6 12 8 11.6 8 11Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</section>





<!--Modal Consolidado Pre Embarques-->
<section>
    <div class="modal fade" tabindex="-1" id="consolidadosPreEmbarques">
        <div class="modal-dialog default">
            <div class="modal-content no-border">
                <div style="height: 60px" class="modal-header no-border azul-tabla">
                    <h3 style="font-size: 12px" class="modal-title text-white">CONSOLIDADOS DE PRE EMBARQUES</h3>
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </div>
                </div>

                <div class="modal-body">

                    <form action="{{ route('nueces.preEmbarques.consolidados.preEmbarques') }}" target="_blank" class="mt-2 Registro-guardar" method="GET">
                        @csrf

                        <div class="row">
                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                <div class="form-group">
                                    <label>Exportadora <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid border-secondary" name="exportadora_id" aria-label="Select example" required="">
                                        <option></option>
                                        @foreach ($exportadoras as $item)
                                            <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                <div class="form-group">
                                    <label>Especie <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid border-secondary" name="especie_id"  aria-label="Select example" required="">
                                        <option value="{{ $especiesNueces->id }}">{{ $especiesNueces->nombre }}</option>
                                    </select>
                                </div>
                            </div>
                        </div>


                        <br>
                        <div class="separator separator-dotted border-secondary my-5"></div>
                        <div class="row">
                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                <button type="submit" class="btn outline-2 mt-2">
                                    Buscar
                                    <span class="svg-icon svg-icon-2 ml-2">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M21.7 18.9L18.6 15.8C17.9 16.9 16.9 17.9 15.8 18.6L18.9 21.7C19.3 22.1 19.9 22.1 20.3 21.7L21.7 20.3C22.1 19.9 22.1 19.3 21.7 18.9Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M11 20C6 20 2 16 2 11C2 6 6 2 11 2C16 2 20 6 20 11C20 16 16 20 11 20ZM11 4C7.1 4 4 7.1 4 11C4 14.9 7.1 18 11 18C14.9 18 18 14.9 18 11C18 7.1 14.9 4 11 4ZM8 11C8 9.3 9.3 8 11 8C11.6 8 12 7.6 12 7C12 6.4 11.6 6 11 6C8.2 6 6 8.2 6 11C6 11.6 6.4 12 7 12C7.6 12 8 11.6 8 11Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</section>
