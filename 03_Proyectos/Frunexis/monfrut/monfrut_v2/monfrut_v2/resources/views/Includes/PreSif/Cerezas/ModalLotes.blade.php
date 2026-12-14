@php
    use App\Models\PreSif\CerezasPreSif;
    use App\Models\PreSif\CerezasPreSifDetalle;
    use App\Models\Cerezas\Recepciones\CerezasRecepcion;
    use App\Models\Cerezas\Recepciones\CerezasRecepcionMuestra;
@endphp

<!--Modal Lotes-->
<section>
    <div class="modal fade" tabindex="-1" id="modalLotes">
        <div class="modal-dialog modal-xl">
            <div class="modal-content no-border scroll h-700px">
                <div style="height: 60px" class="modal-header no-border azul-tabla">
                    <h3 style="font-size: 14px" class="modal-title text-white">Listado de lotes</h3>
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </div>
                </div>

                <div class="modal-body">

                    <div class="row">
                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3">
                            <div class="d-flex">
                                <span class="svg-icon svg-icon-4 svg-icon-success">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M3 2H10C10.6 2 11 2.4 11 3V10C11 10.6 10.6 11 10 11H3C2.4 11 2 10.6 2 10V3C2 2.4 2.4 2 3 2Z" fill="currentColor"/>
                                    <path opacity="0.3" d="M14 2H21C21.6 2 22 2.4 22 3V10C22 10.6 21.6 11 21 11H14C13.4 11 13 10.6 13 10V3C13 2.4 13.4 2 14 2Z" fill="currentColor"/>
                                    <path opacity="0.3" d="M3 13H10C10.6 13 11 13.4 11 14V21C11 21.6 10.6 22 10 22H3C2.4 22 2 21.6 2 21V14C2 13.4 2.4 13 3 13Z" fill="currentColor"/>
                                    <path opacity="0.3" d="M14 13H21C21.6 13 22 13.4 22 14V21C22 21.6 21.6 22 21 22H14C13.4 22 13 21.6 13 21V14C13 13.4 13.4 13 14 13Z" fill="currentColor"/>
                                    </svg>
                                </span>
                                <h3 class="fs-7 ml-3">Agregar lotes a tu PRE SIF</h3>
                            </div>
                        </div>

                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-3 d-flex justify-content-end">
                            <div class="d-flex align-items-center position-relative my-1">
                                <span class="svg-icon svg-icon-1 position-absolute ms-6">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1" transform="rotate(45 17.0365 15.1223)" fill="currentColor" />
                                        <path d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z" fill="currentColor" />
                                    </svg>
                                </span>
                                <input type="text" id="myInput" class="form-control form-control-solid w-250px ps-14 border-secondary" placeholder="Buscar" />
                            </div>
                        </div>
                    </div>

                <form action="{{ route('preSif.cerezas.lotesNew.save', $preSif->id) }}" method="POST">
                    @csrf

                    <div class="table-responsive">
                        <table id="PreSif" class="table table-row-bordered table-hover nowrap compact gy-1 mb-5" style="width: 100%">
                            <thead class="azul-tabla text-white">
                                <tr style="border-bottom: 2px solid #1e1e2d" class="fw-bold fs-7 text-center">
                                    <th style="width: 1%" class="border"></th>
                                    <th style="width: 1%" class="border px-5"></th>
                                    <th class="text-center border">Exportador</th>
                                    <th class="text-center border">Lote</th>
                                    <th class="text-center border">Bins</th>
                                    <th class="text-center border">
                                        <div>Totes</div>
                                        <div>Recepción</div>
                                    </th>
                                    <th class="text-center border">Variedad</th>
                                    <th class="text-center border">Clasif.</th>
                                    <th class="text-center border">Fecha Recepción</th>
                                    <th class="text-center border">Productor</th>
                                    <th class="text-center border">Predio/Campo</th>
                                    <th class="text-center border">CSG</th>
                                </tr>
                            </thead>
                            <tbody class="fs-7 text-center gy-2">
                                @foreach ($recepciones as $item)

                                        @php
                                            //Clasificacion
                                            if(CerezasRecepcionMuestra::whereBetween('fecha_recepcion', [$fromDate, $toDate])->where('recepcion_id', $item->id)->where('numero', 1)->first()){
                                                    $recepcionMuestra = CerezasRecepcionMuestra::whereBetween('fecha_recepcion', [$fromDate, $toDate])->where('recepcion_id', $item->id)->where('numero', 1)->first();
                                                    $clasificacion    = $recepcionMuestra->nota_segregacion;
                                                } else {
                                                    $clasificacion    = null;
                                                }

                                            $countRegistros = CerezasPreSifDetalle::where('lote', $item->lote)->count();
                                        @endphp

                                        @if ($countRegistros > 0)
                                        @else
                                            <tr>
                                                <td><span style="display: none">{{ $item->lote }}</span></td>

                                                <!--Checkbox-->
                                                <td>
                                                    <input class="check-box" id="checkLotes" type="checkbox"  value="{{ $item->id }}" name="pre_sif[]">
                                                </td>

                                                <td>{{ $item->Exportadora->nombre }}</td>
                                                <td class="fs-6"><b>{{ $item->lote }}</b></td>
                                                <td>{{ number_format($item->bins) }}</td>
                                                <td>{{ number_format($item->totes) }}</td>

                                                <td>{{ $item->Variedad->nombre }}</td>
                                                <td> @if($clasificacion != null) <b>{{ $clasificacion }}</b> @else <b>Sin Info.</b> @endif </td>
                                                <td>{{ $item->fecha_recepcion->format('d-m-Y') }}</td>
                                                <td>{{ $item->Productor->razon_social }}</td>
                                                <td>{{ $item->campo }}</td>
                                                <td>{{ $item->csg }}</td>
                                            </tr>
                                        @endif
                                    @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>

                <div class="modal-footer">
                    <button style="border: 1px solid #04253a; color:#04253a" type="button" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
                    <button  type="submit" class="btn outline-2">
                        <span class="indicator-label">
                            Aceptar
                        </span>
                        {{-- <span class="indicator-progress">
                            Espere por favor... <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                        </span> --}}
                    </button>
                </div>

            </form>



            </div>
        </div>
    </div>
</section>

