@php
    use App\Models\Especies\Especie;
    use App\Models\Exportadoras\Exportadora;

    $especiesCarozos          = Especie::where('familia', 'CAROZOS')->where('estado', 'Activo')->get();
    $especieDagen             = Especie::find(5);
    $especieManzana           = Especie::find(6);
    $especiePera              = Especie::find(7);
    $exportadoraMonfrut       = Exportadora::find(1);
@endphp


<!--CONSOLIDADOS PRE COSECHAS CAROZOS-->
<section>
    <div class="modal fade" tabindex="-1" id="consolidadosPreCosechasCarozos">
        <div class="modal-dialog default">
            <div class="modal-content no-border">
                <div style="height: 60px" class="modal-header no-border azul-tabla">
                    <h3 style="font-size: 12px" class="modal-title text-white">CONSOLIDADOS PRE COSECHAS CAROZOS</h3>
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </div>
                </div>

                <div class="modal-body">

                    <form action="{{ route('PreCosechas.Carozos.Consolidado') }}" target="_blank" class="mt-2 Registro-guardar" method="GET">
                        @csrf

                        <div class="row">
                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                <div class="form-group">
                                    <label>Exportadora <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid border-secondary" name="exportadora_id" aria-label="Select example" required="">
                                        <option value="{{ $exportadoraMonfrut->id }}">{{ $exportadoraMonfrut->nombre }}</option>
                                        {{-- @foreach ($exportadorasEspecie as $item)
                                            <option value="{{ $item->exportadora_id }}">{{ $item->Exportadora->nombre }}</option>
                                        @endforeach --}}
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                <div class="form-group">
                                    <label>Especie <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid border-secondary" name="especie_id"  aria-label="Select example" required="">
                                        <option></option>
                                        @foreach ($especiesCarozos as $item)
                                            <option value="{{ $item->id }}">{{ $item->nombre }}</option>
                                        @endforeach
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



<!--CONSOLIDADOS PRE COSECHAS DAGEN-->
<section>
    <div class="modal fade" tabindex="-1" id="consolidadosPreCosechasDagen">
        <div class="modal-dialog default">
            <div class="modal-content no-border">
                <div style="height: 60px" class="modal-header no-border azul-tabla">
                    <h3 style="font-size: 12px" class="modal-title text-white">CONSOLIDADOS PRE COSECHAS D'AGEN</h3>
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </div>
                </div>

                <div class="modal-body">

                    <form action="{{ route('PreCosechas.Dagen.Consolidado') }}" target="_blank" class="mt-2 Registro-guardar" method="GET">
                        @csrf

                        <div class="row">
                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                <div class="form-group">
                                    <label>Exportadora <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid border-secondary" name="exportadora_id" aria-label="Select example" required="">
                                        <option value="{{ $exportadoraMonfrut->id }}">{{ $exportadoraMonfrut->nombre }}</option>
                                        {{-- @foreach ($exportadorasEspecie as $item)
                                            <option value="{{ $item->exportadora_id }}">{{ $item->Exportadora->nombre }}</option>
                                        @endforeach --}}
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                <div class="form-group">
                                    <label>Especie <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid border-secondary" name="especie_id"  aria-label="Select example" required="">
                                        <option value="{{ $especieDagen->id }}">{{ $especieDagen->nombre }}</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                <div class="form-group">
                                    <label>Tipo Consolidado <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid border-secondary" name="tipo_consolidado" aria-label="Select example" required="">
                                      <option></option>
                                      <option value="MEDICIONES">MEDICIONES</option>
                                      <option value="CALIBRE/COLOR">CALIBRE/COLOR</option>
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



<!--CONSOLIDADOS PRE COSECHAS MANZANAS-->
<section>
    <div class="modal fade" tabindex="-1" id="consolidadosPreCosechasManzanas">
        <div class="modal-dialog default">
            <div class="modal-content no-border">
                <div style="height: 60px" class="modal-header no-border azul-tabla">
                    <h3 style="font-size: 12px" class="modal-title text-white">CONSOLIDADOS PRE COSECHAS MANZANAS</h3>
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </div>
                </div>

                <div class="modal-body">

                    <form action="{{ route('PreCosechas.Manzanas.Consolidado') }}" target="_blank" class="mt-2 Registro-guardar" method="GET">
                        @csrf

                        <div class="row">
                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                <div class="form-group">
                                    <label>Exportadora <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid border-secondary" name="exportadora_id" aria-label="Select example" required="">
                                        <option value="{{ $exportadoraMonfrut->id }}">{{ $exportadoraMonfrut->nombre }}</option>
                                        {{-- @foreach ($exportadorasEspecie as $item)
                                            <option value="{{ $item->exportadora_id }}">{{ $item->Exportadora->nombre }}</option>
                                        @endforeach --}}
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                <div class="form-group">
                                    <label>Especie <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid border-secondary" name="especie_id"  aria-label="Select example" required="">
                                        <option value="{{ $especieManzana->id }}">{{ $especieManzana->nombre }}</option>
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



<!--CONSOLIDADOS PRE COSECHAS PERAS-->
<section>
    <div class="modal fade" tabindex="-1" id="consolidadosPreCosechasPeras">
        <div class="modal-dialog default">
            <div class="modal-content no-border">
                <div style="height: 60px" class="modal-header no-border azul-tabla">
                    <h3 style="font-size: 12px" class="modal-title text-white">CONSOLIDADOS PRE COSECHAS PERAS</h3>
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </div>
                </div>

                <div class="modal-body">

                    <form action="{{ route('PreCosechas.Peras.Consolidado') }}" target="_blank" class="mt-2 Registro-guardar" method="GET">
                        @csrf

                        <div class="row">
                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                <div class="form-group">
                                    <label>Exportadora <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid border-secondary" name="exportadora_id" aria-label="Select example" required="">
                                        <option value="{{ $exportadoraMonfrut->id }}">{{ $exportadoraMonfrut->nombre }}</option>
                                        {{-- @foreach ($exportadorasEspecie as $item)
                                            <option value="{{ $item->exportadora_id }}">{{ $item->Exportadora->nombre }}</option>
                                        @endforeach --}}
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                <div class="form-group">
                                    <label>Especie <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid border-secondary" name="especie_id"  aria-label="Select example" required="">
                                        <option value="{{ $especiePera->id }}">{{ $especiePera->nombre }}</option>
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




