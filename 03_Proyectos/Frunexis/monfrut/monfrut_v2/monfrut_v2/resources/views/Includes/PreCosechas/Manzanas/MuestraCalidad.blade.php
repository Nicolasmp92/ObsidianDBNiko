<!--Defectos Inspección-->
<section class="mt-3">
    <div class="card no-border shadow p-2 px-4">
        <div>
            <form action="{{ route('PreCosechas.Manzanas.samples.update', $precosechas->id) }}" class="Registro-update" method="POST">
                @csrf
                @method('PUT')

                <!--Input Hidden-->
                <input type="hidden" name="numero_muestra" value="{{ $muestraFisrt->numero }}">

                <div class="row">
                    <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                        <div class="row">

                            <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-2">
                                <div class="form-group">
                                    <label>Fecha Pre Cosecha <span class="text-danger">*</span></label>
                                    @if ($muestraFisrt->fecha_precosecha == "")
                                        <input type="date" name="fecha_precosecha" class="form-control form-control-sm form-control-solid border-secondary"  required="">
                                        @else
                                        <input type="date" name="fecha_precosecha" value="{{ $muestraFisrt->fecha_precosecha->format('Y-m-d') }}" class="form-control form-control-sm form-control-solid border-secondary"  required="">
                                    @endif

                                </div>
                            </div>

                            <div class="col-12 col-md-7 col-lg-7 col-xl-7 mb-2">
                                <div class="form-group">
                                    <label>ID Muestra <span class="text-danger">*</span></label>
                                    <input type="text" name="nombre_muestra" value="{{ $muestraFisrt->nombre_muestra }}" id="nombre_muestra" class="form-control form-control-sm form-control-solid border-secondary text-uppercase" placeholder="Ej: CUARTEL 28 / MUESTRA INTERIOR / 2001" required="">
                                </div>
                            </div>

                            <div class="col-12 col-md-1 col-lg-1 col-xl-1 mb-2 d-flex justify-content-end">
                                <div class="form-group">
                                    <button style="margin-top:25px" type="submit" class="btn btn-icon btn-light-linkedin me-5 btn-sm">
                                        <i class="fa-solid fa-floppy-disk"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>


