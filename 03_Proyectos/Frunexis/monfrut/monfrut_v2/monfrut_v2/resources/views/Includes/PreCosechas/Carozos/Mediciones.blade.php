<!--Mediciones Parámetros-->
@if ($muestraFisrt->fecha_precosecha != "" && $muestraFisrt->nombre_muestra != "")
    <section class="mt-3">
        <div class="card no-border shadow">
            <div class="card-body">

                <form action="{{ route('PreCosechas.Carozos.Mediciones.save', $muestraFisrt->id) }}" class="Registro-guardar" method="POST">
                    @csrf

                    <div class="row d-flex justify-content-end">
                        <div class="col-10 col-md-2 col-lg-2 col-xl-2">
                            <div class="form-group">
                                <label>N° Muestras <span class="text-danger">*</span></label>
                                <input type="text" name="numero_muestras" id="numero_muestras" class="form-control form-control-sm form-control-solid border-secondary SPC" inputmode="numeric" required="">
                            </div>
                        </div>

                        <div class="col-2 col-md-1 col-lg-1 col-xl-1">
                            <div class="form-group">
                                <button style="margin-top:25px" type="submit" class="btn btn-icon btn-light-linkedin me-5 btn-sm" onclick="return confirFormMuestras(event);">
                                    <i class="fa-solid fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
                <br>

                {{-- <form action="{{ route('PreCosechas.Carozos.Mediciones.save', $muestraFisrt->id) }}" class="Registro-guardar" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                            <div class="form-group">
                                <label>Peso (Gr) <span class="text-danger">*</span></label>
                                <input type="text" name="peso" id="peso" class="form-control form-control-sm form-control-solid border-secondary SPC" inputmode="numeric" required="">
                            </div>
                        </div>
                        <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                            <div class="form-group">
                                <label>Calibre <span class="text-danger">*</span></label>
                                <select class="form-select form-select-sm form-select-solid border-secondary" name="calibre" id="calibre" aria-label="Select example" required="">
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                            <div class="form-group">
                                <label>Color Fondo <span class="text-danger">*</span></label>
                                <select class="form-select form-select-sm form-select-solid border-secondary" name="color_fondo" id="color_fondo" aria-label="Select example" required="">
                                    <option></option>
                                    <option value="CREMA">CREMA</option>
                                    <option value="VERDE">VERDE</option>
                                    <option value="QUEBRADO">QUEBRADO</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                            <div class="form-group">
                                <label>Cubrimiento</label>
                                <input type="text" name="cubrimiento" id="cubrimiento" class="form-control form-control-sm form-control-solid border-secondary SPC" inputmode="numeric">
                            </div>
                        </div>
                        <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                            <div class="form-group">
                                <label>Hombro</label>
                                <input type="text" name="presion_hombro" id="presion_hombro" class="form-control form-control-sm form-control-solid border-secondary SC" inputmode="numeric">
                            </div>
                        </div>
                        <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                            <div class="form-group">
                                <label>M 1</label>
                                <input type="text" name="m_1" id="m_1" class="form-control form-control-sm form-control-solid border-secondary SC" inputmode="numeric">
                            </div>
                        </div>
                        <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                            <div class="form-group">
                                <label>M 2</label>
                                <input type="text" name="m_2" id="m_2" class="form-control form-control-sm form-control-solid border-secondary SC" inputmode="numeric">
                            </div>
                        </div>
                        <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                            <div class="form-group">
                                <label>Punta</label>
                                <input type="text" name="presion_punta" id="presion_punta" class="form-control form-control-sm form-control-solid border-secondary SC" inputmode="numeric">
                            </div>
                        </div>
                        <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                            <div class="form-group">
                                <label>Quilla</label>
                                <input type="text" name="presion_quilla" id="presion_quilla" class="form-control form-control-sm form-control-solid border-secondary SC" inputmode="numeric">
                            </div>
                        </div>
                        <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                            <div class="form-group">
                                <label>Sol Sol</label>
                                <input type="text" name="sol_sol" id="sol_sol" class="form-control form-control-sm form-control-solid border-secondary SC" inputmode="numeric">
                            </div>
                        </div>
                        <div class="col-12 col-md-2 col-lg-2 col-xl-2 mb-2">
                            <div class="form-group">
                                <label>Diámetro</label>
                                <input type="text" name="diametro" id="diametro" class="form-control form-control-sm form-control-solid border-secondary SC" inputmode="numeric">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12 col-md-9 col-lg-6 col-xl-6 mb-2">
                            <div class="form-group">
                                <label>Observaciones</label>
                                <input type="text" name="observaciones" id="observaciones" class="form-control form-control-sm form-control-solid border-secondary text-uppercase">
                            </div>
                        </div>

                        <div class="col-12 col-md-3 col-lg-6 col-xl-6 mb-2">
                            <div class="form-group">
                                <button type="submit" class="btn outline-2 mt-8 btn-sm">
                                    Guardar <i class="fa-solid fa-floppy-disk ml-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
                <br> --}}



                <!--Tabla-->
                {{-- <section>
                    <div class="table-responsive">
                        <table class="table table-hover table-row-bordered gy-1 no-wrap">
                            <thead>
                                <tr style="border-bottom: 2px solid #1e1e2d" class="fw-bold fs-7 text-gray-800 text-center">
                                    <th></th>
                                    <th>N°</th>
                                    <th>Peso (Gr)</th>
                                    <th>Calibre</th>
                                    <th>C. Fondo</th>
                                    <th>Cubrimiento</th>
                                    <th>Hombro</th>
                                    <th>M 1</th>
                                    <th>M 2</th>
                                    <th>Punta</th>
                                    <th>Quilla</th>
                                    <th>Sol Sol</th>
                                    <th>Diámetro</th>
                                    <th>Observaciones</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody class="fs-7 text-center">
                                @foreach ($mediciones as $item)
                                    <tr>

                                        <!--Editar-->
                                        <td>
                                            <span style="cursor: pointer" class="svg-icon svg-icon-2 svg-icon-primary" data-bs-toggle="modal" data-bs-target="#updateMediciones{{ $item->id }}">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="currentColor"/>
                                                <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="currentColor"/>
                                                </svg>
                                            </span>

                                            <!--Modal-->
                                            <section>
                                                <div class="modal fade" tabindex="-1" id="updateMediciones{{ $item->id }}">
                                                    <div class="modal-dialog modal-lg">
                                                        <div class="modal-content no-border">
                                                            <div style="height: 60px" class="modal-header no-border azul-tabla">
                                                                <h3 style="font-size: 12px" class="modal-title text-white">ACTUALIZAR MUESTRA N°: {{ $item->numero_muestra }}</h3>
                                                                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                                                    <i class="fa-solid fa-xmark"></i>
                                                                </div>
                                                            </div>

                                                            <div class="modal-body">

                                                                <form action="{{ route('PreCosechas.Carozos.Mediciones.update', $item->id) }}" class="mt-2 Registro-update" method="POST">
                                                                    @csrf
                                                                    @method('PUT')

                                                                    <div class="row">
                                                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                                                            <div class="form-group">
                                                                                <label>Peso (Gr) <span class="text-danger">*</span></label>
                                                                                <input type="text" name="peso" value="{{ $item->peso }}" id="peso_2" class="form-control form-control-sm form-control-solid border-secondary SPC buscarPeso" inputmode="numeric" required="">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                                                            <div class="form-group">
                                                                                <label>Calibre <span class="text-danger">*</span></label>
                                                                                <select class="form-select form-select-sm form-select-solid border-secondary buscarPeso calibre_2" name="calibre" aria-label="Select example" required="">
                                                                                    <option value="{{ $item->calibre }}">{{ $item->calibre }}</option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                                                            <div class="form-group">
                                                                                <label>Color Fondo <span class="text-danger">*</span></label>
                                                                                <select class="form-select form-select-sm form-select-solid border-secondary" name="color_fondo" id="color_fondo" aria-label="Select example" required="">
                                                                                    <option value="CREMA" @if ($item->color_fondo == "CREMA") { Selected } @endif>CREMA</option>
                                                                                    <option value="VERDE" @if ($item->color_fondo == "VERDE") { Selected } @endif>VERDE</option>
                                                                                    <option value="QUEBRADO" @if ($item->color_fondo == "QUEBRADO") { Selected } @endif>QUEBRADO</option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                                                            <div class="form-group">
                                                                                <label>Cubrimiento</label>
                                                                                <input type="text" name="cubrimiento" value="{{ $item->cubrimiento }}" id="cubrimiento" class="form-control form-control-sm form-control-solid border-secondary SPC" inputmode="numeric">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                                                            <div class="form-group">
                                                                                <label>Hombro</label>
                                                                                <input type="text" name="presion_hombro" value="{{ $item->presion_hombro }}" id="presion_hombro" class="form-control form-control-sm form-control-solid border-secondary SC" inputmode="numeric">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                                                            <div class="form-group">
                                                                                <label>M 1</label>
                                                                                <input type="text" name="m_1" id="m_1" value="{{ $item->m_1 }}" class="form-control form-control-sm form-control-solid border-secondary SC" inputmode="numeric">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                                                            <div class="form-group">
                                                                                <label>M 2</label>
                                                                                <input type="text" name="m_2" id="m_2" value="{{ $item->m_2 }}" class="form-control form-control-sm form-control-solid border-secondary SC" inputmode="numeric">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                                                            <div class="form-group">
                                                                                <label>Punta</label>
                                                                                <input type="text" name="presion_punta" value="{{ $item->presion_punta }}" id="presion_punta" class="form-control form-control-sm form-control-solid border-secondary SC" inputmode="numeric">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                                                            <div class="form-group">
                                                                                <label>Quilla</label>
                                                                                <input type="text" name="presion_quilla" value="{{ $item->presion_quilla }}" id="presion_quilla" class="form-control form-control-sm form-control-solid border-secondary SC" inputmode="numeric">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                                                            <div class="form-group">
                                                                                <label>Sol Sol</label>
                                                                                <input type="text" name="sol_sol" value="{{ $item->sol_sol }}" id="sol_sol" class="form-control form-control-sm form-control-solid border-secondary SC" inputmode="numeric">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-12 col-md-6 col-lg-6 col-xl-6 mb-2">
                                                                            <div class="form-group">
                                                                                <label>Diámetro</label>
                                                                                <input type="text" name="diametro" value="{{ $item->diametro }}" id="diametro" class="form-control form-control-sm form-control-solid border-secondary SC" inputmode="numeric">
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row">
                                                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2">
                                                                            <div class="form-group">
                                                                                <label>Observaciones</label>
                                                                                <input type="text" name="observaciones" value="{{ $item->observaciones }}" id="observaciones" class="form-control form-control-sm form-control-solid border-secondary text-uppercase">
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <br>
                                                                    <div class="separator separator-dotted border-secondary my-5"></div>
                                                                    <div class="row">
                                                                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 d-flex justify-content-end">
                                                                            <button type="submit" class="btn outline-2 mt-2">
                                                                                Guardar <i class="fa-solid fa-floppy-disk ml-1"></i>
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                </form>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </section>
                                        </td>

                                        <td>{{ $item->numero_muestra }}</td>
                                        <td>{{ $item->peso }}</td>
                                        <td>{{ $item->calibre }}</td>
                                        <td>{{ $item->color_fondo }}</td>
                                        <td>{{ $item->cubrimiento }}</td>
                                        <td>{{ $item->presion_hombro }}</td>
                                        <td>{{ $item->m_1 }}</td>
                                        <td>{{ $item->m_2 }}</td>
                                        <td>{{ $item->presion_punta }}</td>
                                        <td>{{ $item->presion_quilla }}</td>
                                        <td>{{ $item->sol_sol }}</td>
                                        <td>{{ $item->diametro }}</td>
                                        <td>{{ $item->observaciones }}</td>

                                        <!--Eliminar-->
                                        <td>
                                            <a href="{{ route('PreCosechas.Carozos.Mediciones.delete', $item->id) }}" onclick="return confirm('Estas seguro de eliminar este registro?')">
                                                <span style="cursor: pointer" class="svg-icon svg-icon-2 svg-icon-danger">
                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M5 9C5 8.44772 5.44772 8 6 8H18C18.5523 8 19 8.44772 19 9V18C19 19.6569 17.6569 21 16 21H8C6.34315 21 5 19.6569 5 18V9Z" fill="currentColor"/>
                                                    <path opacity="0.5" d="M5 5C5 4.44772 5.44772 4 6 4H18C18.5523 4 19 4.44772 19 5V5C19 5.55228 18.5523 6 18 6H6C5.44772 6 5 5.55228 5 5V5Z" fill="currentColor"/>
                                                    <path opacity="0.5" d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V4H9V4Z" fill="currentColor"/>
                                                    </svg>
                                                </span>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach

                                <tr style="border-top: 1px solid #1e1e2d">
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td class="font-weight-bold">PROMEDIOS</td>
                                    <td class="font-weight-bold">{{ number_format($CubrimientoAVG, 1) }}</td>
                                    <td class="font-weight-bold">{{ number_format($HombroAVG, 1) }}</td>
                                    <td class="font-weight-bold">{{ number_format($M_1_AVG, 1) }}</td>
                                    <td class="font-weight-bold">{{ number_format($M_2_AVG, 1) }}</td>
                                    <td class="font-weight-bold">{{ number_format($PuntaAVG, 1) }}</td>
                                    <td class="font-weight-bold">{{ number_format($QuillaAVG, 1) }}</td>
                                    <td class="font-weight-bold">{{ number_format($SolSolAVG, 1) }}</td>
                                    <td class="font-weight-bold">{{ number_format($DiametroAVG, 1) }}</td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section> --}}


                <!--Tabla-->
                <form action="{{ route('PreCosechas.Carozos.Mediciones.update') }}" class="Update-registro" method="POST">
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="precosecha_id" value="{{ $precosechas->id }}">

                    @php $Num = 1; @endphp

                    <section>
                        <div class="table-responsive">
                            <table class="table table-hover table-row-bordered gy-1 no-wrap">
                                <thead>
                                    <tr style="border-bottom: 2px solid #1e1e2d" class="fw-bold fs-7 text-gray-800 text-center">
                                        <th>N°</th>
                                        <th style="width: 100px">Peso (Gr)</th>
                                        <th style="width: 100px">Calibre</th>
                                        <th style="width: 100px">C. Fondo</th>
                                        <th style="width: 100px">% Cubrimiento</th>
                                        <th style="width: 100px">Hombro</th>
                                        <th style="width: 100px">M 1</th>
                                        <th style="width: 100px">M 2</th>
                                        <th style="width: 100px">Punta</th>
                                        <th style="width: 100px">Quilla</th>
                                        <th style="width: 100px">Sol Sol</th>
                                        <th style="width: 100px">Diámetro</th>
                                        <th style="width: 200px">Observaciones</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody class="fs-7 text-center">
                                    @foreach ($mediciones as $item)

                                        @php
                                            $NumDet = $Num++;
                                        @endphp

                                        <input type="hidden" name="muestra[]" value="{{ $item->id }}">
                                        <tr>

                                            <td>{{ $NumDet }}</td>
                                            <td><input style="width: 100px" type="text" name="peso[]" value="{{ $item->peso }}" id="peso" class="form-control form-control-sm form-control-solid border-secondary SPC" inputmode="numeric"></td>
                                            <td>
                                                <select style="width: 100px" class="form-select form-select-sm form-select-solid border-secondary" name="calibre[]" id="calibre" aria-label="Select example">
                                                    <option value="{{ $item->calibre }}">{{ $item->calibre }}</option>
                                                </select>
                                            </td>
                                            <td>
                                                <select style="width: 100px" class="form-select form-select-sm form-select-solid border-secondary" name="color_fondo[]" id="color_fondo" aria-label="Select example">
                                                    <option value="{{ $item->color_fondo }}">{{ $item->color_fondo }}</option>
                                                    <option value="CREMA">CREMA</option>
                                                    <option value="VERDE">VERDE</option>
                                                    <option value="QUEBRADO">QUEBRADO</option>
                                                </select>
                                            </td>
                                            <td><input style="width: 100px" type="text" name="cubrimiento[]" value="{{ $item->cubrimiento }}" id="cubrimiento" class="form-control form-control-sm form-control-solid border-secondary SPC" inputmode="numeric"></td>
                                            <td><input style="width: 100px" type="text" name="presion_hombro[]" value="{{ $item->presion_hombro }}" id="presion_hombro" class="form-control form-control-sm form-control-solid  SC valoresMuestras" inputmode="numeric"></td>
                                            <td><input style="width: 100px" type="text" name="m_1[]" value="{{ $item->m_1 }}" id="m_1" class="form-control form-control-sm form-control-solid  SC valoresMuestras" inputmode="numeric"></td>
                                            <td><input style="width: 100px" type="text" name="m_2[]" value="{{ $item->m_2 }}" id="m_2" class="form-control form-control-sm form-control-solid  SC valoresMuestras" inputmode="numeric"></td>
                                            <td><input style="width: 100px" type="text" name="presion_punta[]" value="{{ $item->presion_punta }}" id="presion_punta" class="form-control form-control-sm form-control-solid  SC valoresMuestras" inputmode="numeric"></td>
                                            <td><input style="width: 100px" type="text" name="presion_quilla[]" value="{{ $item->presion_quilla }}" id="presion_quilla" class="form-control form-control-sm form-control-solid  SC valoresMuestras" inputmode="numeric"></td>
                                            <td><input style="width: 100px" type="text" name="sol_sol[]" value="{{ $item->sol_sol }}" id="sol_sol" class="form-control form-control-sm form-control-solid border-secondary valoresMuestras SC" inputmode="numeric"></td>
                                            <td><input style="width: 100px" type="text" name="diametro[]" value="{{ $item->diametro }}" id="diametro" class="form-control form-control-sm form-control-solid border-secondary  SC" inputmode="numeric"></td>
                                            <td><input style="width: 200px" type="text" name="observaciones[]" value="{{ $item->observaciones }}" id="observaciones" class="form-control form-control-sm form-control-solid border-secondary  text-uppercase"></td>

                                            <!--Eliminar-->
                                            <td>
                                                <a href="{{ route('PreCosechas.Carozos.Mediciones.delete', $item->id) }}" onclick="return confirm('Estas seguro de eliminar este registro?')">
                                                    <span style="cursor: pointer" class="svg-icon svg-icon-2 svg-icon-danger">
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M5 9C5 8.44772 5.44772 8 6 8H18C18.5523 8 19 8.44772 19 9V18C19 19.6569 17.6569 21 16 21H8C6.34315 21 5 19.6569 5 18V9Z" fill="currentColor"/>
                                                        <path opacity="0.5" d="M5 5C5 4.44772 5.44772 4 6 4H18C18.5523 4 19 4.44772 19 5V5C19 5.55228 18.5523 6 18 6H6C5.44772 6 5 5.55228 5 5V5Z" fill="currentColor"/>
                                                        <path opacity="0.5" d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V4H9V4Z" fill="currentColor"/>
                                                        </svg>
                                                    </span>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach

                                    <tr style="border-top: 1px solid #1e1e2d">
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td class="font-weight-bold">PROMEDIOS</td>
                                        <td class="font-weight-bold">{{ number_format($CubrimientoAVG, 1) }}</td>
                                        <td class="font-weight-bold">{{ number_format($HombroAVG, 1) }}</td>
                                        <td class="font-weight-bold">{{ number_format($M_1_AVG, 1) }}</td>
                                        <td class="font-weight-bold">{{ number_format($M_2_AVG, 1) }}</td>
                                        <td class="font-weight-bold">{{ number_format($PuntaAVG, 1) }}</td>
                                        <td class="font-weight-bold">{{ number_format($QuillaAVG, 1) }}</td>
                                        <td class="font-weight-bold">{{ number_format($SolSolAVG, 1) }}</td>
                                        <td class="font-weight-bold">{{ number_format($DiametroAVG, 1) }}</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </section>

                    <div class="row">
                        <div class="col-12 col-md-12 col-lg-12 col-xl-12 mb-2 d-flex justify-content-end">
                            <div class="form-group">
                                <button type="submit" class="btn outline-2 mt-8 btn-sm" onclick="return confirmFormValor(event);">
                                    Guardar <i class="fa-solid fa-floppy-disk ml-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                </form>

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

                <form action="{{ route('PreCosechas.Carozos.imagenes.update') }}" class="Update-registro" method="POST" enctype="multipart/form-data">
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

                                        <input type="text" name="descripcion[]" value="{{ $item->descripcion }}"  class="form-control form-control-sm form-control-solid border-secondary text-uppercase mt-2">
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


















