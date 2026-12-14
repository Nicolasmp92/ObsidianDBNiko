<section>
    <div class="modal fade" tabindex="-1" id="EmailInforme{{ $item->id }}">
        <div class="modal-dialog modal-lg-2">
            <div class="modal-content">
                <div style="height: 60px" class="modal-header no-border azul-tabla">
                    <h3 style="font-size: 12px" class="modal-title  text-white">ENVIAR INFORME DE <strong>{{ Str::upper($item->Especie->nombre) }}</strong> VIA EMAIL - RECEPCIONES</h3>
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </div>
                </div>

                <div class="modal-body">

                    <div class="row">
                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-start">
                            <h5 class="fs-6">
                                <img class="h-15px me-2" src="{{ asset('assets/media/icons/duotune/arrows/arr024.svg') }}"/>
                                Favor verifica tu información antes enviar
                            </h5>
                        </div>
                    </div>
                    <br>

                    <div class="row">
                        <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-5">
                            <div><strong>Exportador</strong></div>
                            <div>{{ $item->exportadora }}</div>
                        </div>

                        <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-5">
                            <div><strong>Productor</strong></div>
                            <div>{{ $item->productor }}</div>
                        </div>

                        <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-5">
                            <div><strong>Especie</strong></div>
                            <div>{{ $item->especie }}</div>
                        </div>

                        <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-5">
                            <div><strong>Variedad</strong></div>
                            <div>{{ $item->variedad }}</div>
                        </div>

                        <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-5">
                            <div><strong>Fecha Cosecha</strong></div>
                            <div>{{ $item->fecha_cosecha->format('d-m-Y') }}</div>
                        </div>

                        <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-5">
                            <div><strong>Fecha Recepción</strong></div>
                            <div>{{ $item->fecha_recepcion->format('d-m-Y') }}</div>
                        </div>

                        <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-5">
                            <div><strong>Fecha Inspección</strong></div>
                            <div>{{ $item->fecha_inspeccion->format('d-m-Y') }}</div>
                        </div>

                        <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-5">
                            <div><strong>N° Lote</strong></div>
                            <div>{{ $item->lote }}</div>
                        </div>

                        <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-5">
                            <div><strong>N° Guía</strong></div>
                            <div>{{ $item->guia }}</div>
                        </div>

                        <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-5">
                            <div><strong>Bins</strong></div>
                            <div>{{ $item->bins }}</div>
                        </div>

                        <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-5">
                            <div><strong>Planta</strong></div>
                            <div>{{ $item->planta }}</div>
                        </div>

                        <div class="col-12 col-md-4 col-lg-4 col-xl-4 mb-5">
                            <div><strong>Inspector</strong></div>
                            <div>{{ $item->inspector }}</div>
                        </div>
                    </div>
                    <br>



                    @if ($incompleteBrix > 0)
                        <h5 class='fs-7 text-danger mb-10'><i class='fa-solid fa-circle-exclamation text-danger mr-2'></i> Estimado usuario tienes registros de BRIX sin completar, favor revisa tu información</h5>
                    @endif


                    @if ($incompleteCalibre > 0)
                        <h5 class='fs-7 text-danger mb-10'><i class='fa-solid fa-circle-exclamation text-danger mr-2'></i> Estimado usuario tienes registros de CALIBRES sin completar, favor revisa tu información</h5>
                    @endif


                    @if ($incompleteTemperaturas > 0)
                        <h5 class='fs-7 text-danger'><i class='fa-solid fa-circle-exclamation text-danger mr-2'></i> Estimado usuario tienes registros de TEMPERATURAS sin completar, favor revisa tu información</h5>
                    @endif


                    <form action="{{ route('manzana.recepciones.emails', $item->id) }}" class="Email-enviar" method="POST">
                        @csrf

                        <input type="hidden" name="estado_email" value="Enviado">
                        <input type="hidden" name="estado"       value="Inactivo">
                        <br>

                        <div class="separator separator-dotted border-secondary my-5"></div>
                        <div class="row">
                            <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                <button  type="submit" class="btn outline-2 mt-2" id="kt_button_1">
                                    <span class="indicator-label">
                                        Enviar <i class="fa-solid fa-paper-plane ml-1"></i>
                                    </span>
                                    <span class="indicator-progress">
                                        Espere por favor... <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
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



<div id="global-spinner" style="display: none; position: fixed; z-index: 9999; top: 0; left: 0; width: 100vw; height: 100vh; background-color: rgba(0, 0, 0, 0.5); justify-content: center; align-items: center; flex-direction: column;">
    <div class="spinner-border text-light" style="width: 3rem; height: 3rem;" role="status"></div>
    <span style="color: white; font-size: 1.2rem; margin-top: 10px; display: block;">Analizando y enviando email...</span>
</div>



<script>
    document.querySelectorAll(".Email-enviar").forEach(function(form) {
        form.addEventListener("submit", function(e) {
            // Mostrar el spinner de carga global
            const overlay = document.getElementById("global-spinner");
            if (overlay) {
                overlay.style.display = "flex";
            }
        });
    });
</script>
