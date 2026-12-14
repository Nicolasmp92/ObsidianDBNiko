function ContramuestrasCerezas(){

    // Frutos Muestra
    var frutos = Number(document.getElementById("frutos_muestra").value);

    //--------------------------Defectos de Calidad----------------------------//
    //Sobrecalibre
    var Sobrecalibre = Number(document.getElementById("sobre_calibre").value);
    porcentSobrecalibre = Sobrecalibre*100/frutos;
    document.getElementById("sobre_calibre_porcent").value = porcentSobrecalibre.toFixed(2);

    if(Sobrecalibre > 0){
        document.getElementById("sobre_calibre").style.borderColor = "green";
        document.getElementById("sobre_calibre_porcent").style.borderColor = "green";
    } else if(Sobrecalibre == ""){
        document.getElementById("sobre_calibre").style.borderColor = "#e2e4e6";
        document.getElementById("sobre_calibre_porcent").style.borderColor = "#e2e4e6";
    }

    //BajoCalibre
    var BajoCalibre = Number(document.getElementById("bajo_calibre").value);
    porcentBajoCalibre = BajoCalibre*100/frutos;
    document.getElementById("bajo_calibre_porcent").value = porcentBajoCalibre.toFixed(2);

    if(BajoCalibre > 0){
        document.getElementById("bajo_calibre").style.borderColor = "green";
        document.getElementById("bajo_calibre_porcent").style.borderColor = "green";
    } else if(BajoCalibre == ""){
        document.getElementById("bajo_calibre").style.borderColor = "#e2e4e6";
        document.getElementById("bajo_calibre_porcent").style.borderColor = "#e2e4e6";
    }


    //Calibre OK
    var sumaCalibreFrutos      = Sobrecalibre+BajoCalibre;
    var sumaCalibresPorcent    = porcentSobrecalibre+porcentBajoCalibre;
    var calibreResultPorcent   = 100-sumaCalibresPorcent;
    var calibreResultSuma      = 100-sumaCalibreFrutos;

    document.getElementById("calibre_ok").value = calibreResultSuma.toFixed(0);
    document.getElementById("calibre_ok_porcent").value = calibreResultPorcent.toFixed(2);

    if(calibreResultPorcent > 0){
        document.getElementById("calibre_ok").style.borderColor = "green";
        document.getElementById("calibre_ok_porcent").style.borderColor = "green";
    } else if(calibreResultPorcent == ""){
        document.getElementById("calibre_ok").style.borderColor = "#e2e4e6";
        document.getElementById("calibre_ok_porcent").style.borderColor = "#e2e4e6";
    }



    //FaltaColor
    var FaltaColor = Number(document.getElementById("falta_color").value);
    porcentFaltaColor = FaltaColor*100/frutos;
    document.getElementById("falta_color_porcent").value = porcentFaltaColor.toFixed(2);

    if(FaltaColor > 0){
        document.getElementById("falta_color").style.borderColor = "green";
        document.getElementById("falta_color_porcent").style.borderColor = "green";
    } else if(FaltaColor == ""){
        document.getElementById("falta_color").style.borderColor = "#e2e4e6";
        document.getElementById("falta_color_porcent").style.borderColor = "#e2e4e6";
    }

    //Deformes
    var Deformes = Number(document.getElementById("deformes").value);
    porcentDeformes = Deformes*100/frutos;
    document.getElementById("deformes_porcent").value = porcentDeformes.toFixed(2);

    if(Deformes > 0){
        document.getElementById("deformes").style.borderColor = "green";
        document.getElementById("deformes_porcent").style.borderColor = "green";
    } else if(Deformes == ""){
        document.getElementById("deformes").style.borderColor = "#e2e4e6";
        document.getElementById("deformes_porcent").style.borderColor = "#e2e4e6";
    }

    //FrutosDobles
    var FrutosDobles = Number(document.getElementById("dobles").value);
    porcentFrutosDobles = FrutosDobles*100/frutos;
    document.getElementById("dobles_porcent").value = porcentFrutosDobles.toFixed(2);

    if(FrutosDobles > 0){
        document.getElementById("dobles").style.borderColor = "green";
        document.getElementById("dobles_porcent").style.borderColor = "green";
    } else if(FrutosDobles == ""){
        document.getElementById("dobles").style.borderColor = "#e2e4e6";
        document.getElementById("dobles_porcent").style.borderColor = "#e2e4e6";
    }

    //Manchas
    var Manchas = Number(document.getElementById("manchas").value);
    porcentManchas = Manchas*100/frutos;
    document.getElementById("manchas_porcent").value = porcentManchas.toFixed(2);

    if(Manchas > 0){
        document.getElementById("manchas").style.borderColor = "green";
        document.getElementById("manchas_porcent").style.borderColor = "green";
    } else if(Manchas == ""){
        document.getElementById("manchas").style.borderColor = "#e2e4e6";
        document.getElementById("manchas_porcent").style.borderColor = "#e2e4e6";
    }

    //GolpeSol
    var GolpeSol = Number(document.getElementById("golpe_sol").value);
    porcentGolpeSol = GolpeSol*100/frutos;
    document.getElementById("golpe_sol_porcent").value = porcentGolpeSol.toFixed(2);

    if(GolpeSol > 0){
        document.getElementById("golpe_sol").style.borderColor = "green";
        document.getElementById("golpe_sol_porcent").style.borderColor = "green";
    } else if(GolpeSol == ""){
        document.getElementById("golpe_sol").style.borderColor = "#e2e4e6";
        document.getElementById("golpe_sol_porcent").style.borderColor = "#e2e4e6";
    }

    //Russet
    var Russet = Number(document.getElementById("russet").value);
    porcentRusset = Russet*100/frutos;
    document.getElementById("russet_porcent").value = porcentRusset.toFixed(2);

    if(Russet > 0){
        document.getElementById("russet").style.borderColor = "green";
        document.getElementById("russet_porcent").style.borderColor = "green";
    } else if(Russet == ""){
        document.getElementById("russet").style.borderColor = "#e2e4e6";
        document.getElementById("russet_porcent").style.borderColor = "#e2e4e6";
    }

    //SuturaCompleta
    var SuturaCompleta = Number(document.getElementById("sutura_completa").value);
    porcentSuturaCompleta = SuturaCompleta*100/frutos;
    document.getElementById("sutura_completa_porcent").value = porcentSuturaCompleta.toFixed(2);

    if(SuturaCompleta > 0){
        document.getElementById("sutura_completa").style.borderColor = "green";
        document.getElementById("sutura_completa_porcent").style.borderColor = "green";
    } else if(SuturaCompleta == ""){
        document.getElementById("sutura_completa").style.borderColor = "#e2e4e6";
        document.getElementById("sutura_completa_porcent").style.borderColor = "#e2e4e6";
    }

    //Virosis
    var Virosis = Number(document.getElementById("virosis").value);
    porcentVirosis = Virosis*100/frutos;
    document.getElementById("virosis_porcent").value = porcentVirosis.toFixed(2);

    if(Virosis > 0){
        document.getElementById("virosis").style.borderColor = "green";
        document.getElementById("virosis_porcent").style.borderColor = "green";
    } else if(Virosis == ""){
        document.getElementById("virosis").style.borderColor = "#e2e4e6";
        document.getElementById("virosis_porcent").style.borderColor = "#e2e4e6";
    }

    //OtrosCalidad
    var OtrosCalidad = Number(document.getElementById("otros_calidad").value);
    porcentOtrosCalidad = OtrosCalidad*100/frutos;
    document.getElementById("otros_calidad_porcent").value = porcentOtrosCalidad.toFixed(2);

    if(OtrosCalidad > 0){
        document.getElementById("otros_calidad").style.borderColor = "green";
        document.getElementById("otros_calidad_porcent").style.borderColor = "green";
    } else if(OtrosCalidad == ""){
        document.getElementById("otros_calidad").style.borderColor = "#e2e4e6";
        document.getElementById("otros_calidad_porcent").style.borderColor = "#e2e4e6";
    }

    //Sumatoria de Calidad
    SumCalidad = porcentFaltaColor+porcentDeformes+porcentFrutosDobles+porcentManchas+porcentGolpeSol+porcentRusset+porcentSuturaCompleta+porcentVirosis+porcentOtrosCalidad;



    document.getElementById("sum_calidad").value = SumCalidad.toFixed(2);

    if(SumCalidad > 0){
        document.getElementById("sum_calidad").style.borderColor = "green";
    } else if(SumCalidad == ""){
        document.getElementById("sum_calidad").style.borderColor = "#e2e4e6";
    }




     //--------------------------Defectos de Condición----------------------------//
    //AusenciaPedicelo
    var AusenciaPedicelo = Number(document.getElementById("ausencia_pedicelo").value);
    porcentAusenciaPedicelo = AusenciaPedicelo*100/frutos;
    document.getElementById("ausencia_pedicelo_porcent").value = porcentAusenciaPedicelo.toFixed(2);

    if(AusenciaPedicelo > 0){
        document.getElementById("ausencia_pedicelo").style.borderColor = "green";
        document.getElementById("ausencia_pedicelo_porcent").style.borderColor = "green";
    } else if(AusenciaPedicelo == ""){
        document.getElementById("ausencia_pedicelo").style.borderColor = "#e2e4e6";
        document.getElementById("ausencia_pedicelo_porcent").style.borderColor = "#e2e4e6";
    }

    //Deshidratacion
    var Deshidratacion = Number(document.getElementById("deshidratacion").value);
    porcentDeshidratacion = Deshidratacion*100/frutos;
    document.getElementById("deshidratacion_porcent").value = porcentDeshidratacion.toFixed(2);

    if(Deshidratacion > 0){
        document.getElementById("deshidratacion").style.borderColor = "green";
        document.getElementById("deshidratacion_porcent").style.borderColor = "green";
    } else if(Deshidratacion == ""){
        document.getElementById("deshidratacion").style.borderColor = "#e2e4e6";
        document.getElementById("deshidratacion_porcent").style.borderColor = "#e2e4e6";
    }

    //DeshidratacionPedLeve
    var DeshidratacionPedLeve = Number(document.getElementById("deshidratacion_pedicelo_leve").value);
    porcentDeshidratacionPedLeve = DeshidratacionPedLeve*100/frutos;
    document.getElementById("deshidratacion_pedicelo_leve_porcent").value = porcentDeshidratacionPedLeve.toFixed(2);

    if(DeshidratacionPedLeve > 0){
        document.getElementById("deshidratacion_pedicelo_leve").style.borderColor = "green";
        document.getElementById("deshidratacion_pedicelo_leve_porcent").style.borderColor = "green";
    } else if(DeshidratacionPedLeve == ""){
        document.getElementById("deshidratacion_pedicelo_leve").style.borderColor = "#e2e4e6";
        document.getElementById("deshidratacion_pedicelo_leve_porcent").style.borderColor = "#e2e4e6";
    }

    //DeshidratacionPedSevero
    var DeshidratacionPedSevero = Number(document.getElementById("deshidratacion_pedicelo_severo").value);
    porcentDeshidratacionPedSevero = DeshidratacionPedSevero*100/frutos;
    document.getElementById("deshidratacion_pedicelo_severo_porcent").value = porcentDeshidratacionPedSevero.toFixed(2);

    if(DeshidratacionPedSevero > 0){
        document.getElementById("deshidratacion_pedicelo_severo").style.borderColor = "green";
        document.getElementById("deshidratacion_pedicelo_severo_porcent").style.borderColor = "green";
    } else if(DeshidratacionPedSevero == ""){
        document.getElementById("deshidratacion_pedicelo_severo").style.borderColor = "#e2e4e6";
        document.getElementById("deshidratacion_pedicelo_severo_porcent").style.borderColor = "#e2e4e6";
    }

    //FrutosBlandos
    var FrutosBlandos = Number(document.getElementById("blandos").value);
    porcentFrutosBlandos = FrutosBlandos*100/frutos;
    document.getElementById("blandos_porcent").value = porcentFrutosBlandos.toFixed(2);

    if(FrutosBlandos > 0){
        document.getElementById("blandos").style.borderColor = "green";
        document.getElementById("blandos_porcent").style.borderColor = "green";
    } else if(FrutosBlandos == ""){
        document.getElementById("blandos").style.borderColor = "#e2e4e6";
        document.getElementById("blandos_porcent").style.borderColor = "#e2e4e6";
    }

    //HeridasAbiertas
    var HeridasAbiertas = Number(document.getElementById("heridas").value);
    porcentHeridasAbiertas = HeridasAbiertas*100/frutos;
    document.getElementById("heridas_porcent").value = porcentHeridasAbiertas.toFixed(2);

    if(HeridasAbiertas > 0){
        document.getElementById("heridas").style.borderColor = "green";
        document.getElementById("heridas_porcent").style.borderColor = "green";
    } else if(HeridasAbiertas == ""){
        document.getElementById("heridas").style.borderColor = "#e2e4e6";
        document.getElementById("heridas_porcent").style.borderColor = "#e2e4e6";
    }

    //Cicatrizadas
    var Cicatrizadas = Number(document.getElementById("cicatrizadas").value);
    porcentCicatrizadas = Cicatrizadas*100/frutos;
    document.getElementById("cicatrizadas_porcent").value = porcentCicatrizadas.toFixed(2);

    if(Cicatrizadas > 0){
        document.getElementById("cicatrizadas").style.borderColor = "green";
        document.getElementById("cicatrizadas_porcent").style.borderColor = "green";
    } else if(Cicatrizadas == ""){
        document.getElementById("cicatrizadas").style.borderColor = "#e2e4e6";
        document.getElementById("cicatrizadas_porcent").style.borderColor = "#e2e4e6";
    }

    //Machucones
    var Machucones = Number(document.getElementById("machucones").value);
    porcentMachucones = Machucones*100/frutos;
    document.getElementById("machucones_porcent").value = porcentMachucones.toFixed(2);

    if(Machucones > 0){
        document.getElementById("machucones").style.borderColor = "green";
        document.getElementById("machucones_porcent").style.borderColor = "green";
    } else if(Machucones == ""){
        document.getElementById("machucones").style.borderColor = "#e2e4e6";
        document.getElementById("machucones_porcent").style.borderColor = "#e2e4e6";
    }

    //Partiduras
    var Partiduras = Number(document.getElementById("partiduras").value);
    porcentPartiduras = Partiduras*100/frutos;
    document.getElementById("partiduras_porcent").value = porcentPartiduras.toFixed(2);

    if(Partiduras > 0){
        document.getElementById("partiduras").style.borderColor = "green";
        document.getElementById("partiduras_porcent").style.borderColor = "green";
    } else if(Partiduras == ""){
        document.getElementById("partiduras").style.borderColor = "#e2e4e6";
        document.getElementById("partiduras_porcent").style.borderColor = "#e2e4e6";
    }

    //PartiduraApical
    var PartiduraApical = Number(document.getElementById("partidura_apical").value);
    porcentPartiduraApical = PartiduraApical*100/frutos;
    document.getElementById("partidura_apical_porcent").value = porcentPartiduraApical.toFixed(2);

    if(PartiduraApical > 0){
        document.getElementById("partidura_apical").style.borderColor = "green";
        document.getElementById("partidura_apical_porcent").style.borderColor = "green";
    } else if(PartiduraApical == ""){
        document.getElementById("partidura_apical").style.borderColor = "#e2e4e6";
        document.getElementById("partidura_apical_porcent").style.borderColor = "#e2e4e6";
    }

    //PartiduraEstrella
    var PartiduraEstrella = Number(document.getElementById("partidura_estrella").value);
    porcentPartiduraEstrella = PartiduraEstrella*100/frutos;
    document.getElementById("partidura_estrella_porcent").value = porcentPartiduraEstrella.toFixed(2);

    if(PartiduraEstrella > 0){
        document.getElementById("partidura_estrella").style.borderColor = "green";
        document.getElementById("partidura_estrella_porcent").style.borderColor = "green";
    } else if(PartiduraEstrella == ""){
        document.getElementById("partidura_estrella").style.borderColor = "#e2e4e6";
        document.getElementById("partidura_estrella_porcent").style.borderColor = "#e2e4e6";
    }

    //PittingLeve
    var PittingLeve = Number(document.getElementById("pitting_leve").value);
    porcentPittingLeve = PittingLeve*100/frutos;
    document.getElementById("pitting_leve_porcent").value = porcentPittingLeve.toFixed(2);

    if(PittingLeve > 0){
        document.getElementById("pitting_leve").style.borderColor = "green";
        document.getElementById("pitting_leve_porcent").style.borderColor = "green";
    } else if(PittingLeve == ""){
        document.getElementById("pitting_leve").style.borderColor = "#e2e4e6";
        document.getElementById("pitting_leve_porcent").style.borderColor = "#e2e4e6";
    }

    //PittingSevero
    var PittingSevero = Number(document.getElementById("pitting_severo").value);
    porcentPittingSevero = PittingSevero*100/frutos;
    document.getElementById("pitting_severo_porcent").value = porcentPittingSevero.toFixed(2);

    if(PittingSevero > 0){
        document.getElementById("pitting_severo").style.borderColor = "green";
        document.getElementById("pitting_severo_porcent").style.borderColor = "green";
    } else if(PittingSevero == ""){
        document.getElementById("pitting_severo").style.borderColor = "#e2e4e6";
        document.getElementById("pitting_severo_porcent").style.borderColor = "#e2e4e6";
    }

    //PielLagarto
    var PielLagarto = Number(document.getElementById("piel_lagarto").value);
    porcentPielLagarto = PielLagarto*100/frutos;
    document.getElementById("piel_lagarto_porcent").value = porcentPielLagarto.toFixed(2);

    if(PielLagarto > 0){
        document.getElementById("piel_lagarto").style.borderColor = "green";
        document.getElementById("piel_lagarto_porcent").style.borderColor = "green";
    } else if(PielLagarto == ""){
        document.getElementById("piel_lagarto").style.borderColor = "#e2e4e6";
        document.getElementById("piel_lagarto_porcent").style.borderColor = "#e2e4e6";
    }

    //DanoInsectos
    var DanoInsectos = Number(document.getElementById("dano_insecto").value);
    porcentDanoInsectos = DanoInsectos*100/frutos;
    document.getElementById("dano_insecto_porcent").value = porcentDanoInsectos.toFixed(2);

    if(DanoInsectos > 0){
        document.getElementById("dano_insecto").style.borderColor = "green";
        document.getElementById("dano_insecto_porcent").style.borderColor = "green";
    } else if(DanoInsectos == ""){
        document.getElementById("dano_insecto").style.borderColor = "#e2e4e6";
        document.getElementById("dano_insecto_porcent").style.borderColor = "#e2e4e6";
    }

    //Pudriciones
    var Pudriciones = Number(document.getElementById("pudricion").value);
    porcentPudriciones = Pudriciones*100/frutos;
    document.getElementById("pudricion_porcent").value = porcentPudriciones.toFixed(2);

    if(Pudriciones > 0){
        document.getElementById("pudricion").style.borderColor = "green";
        document.getElementById("pudricion_porcent").style.borderColor = "green";
    } else if(Pudriciones == ""){
        document.getElementById("pudricion").style.borderColor = "#e2e4e6";
        document.getElementById("pudricion_porcent").style.borderColor = "#e2e4e6";
    }

    //DanoPajaros
    var DanoPajaros = Number(document.getElementById("dano_pajaros").value);
    porcentDanoPajaros = DanoPajaros*100/frutos;
    document.getElementById("dano_pajaros_porcent").value = porcentDanoPajaros.toFixed(2);

    if(DanoPajaros > 0){
        document.getElementById("dano_pajaros").style.borderColor = "green";
        document.getElementById("dano_pajaros_porcent").style.borderColor = "green";
    } else if(DanoPajaros == ""){
        document.getElementById("dano_pajaros").style.borderColor = "#e2e4e6";
        document.getElementById("dano_pajaros_porcent").style.borderColor = "#e2e4e6";
    }

    //ResiduosProductos
    var ResiduosProductos = Number(document.getElementById("residuos").value);
    porcentResiduosProductos = ResiduosProductos*100/frutos;
    document.getElementById("residuos_porcent").value = porcentResiduosProductos.toFixed(2);

    if(ResiduosProductos > 0){
        document.getElementById("residuos").style.borderColor = "green";
        document.getElementById("residuos_porcent").style.borderColor = "green";
    } else if(ResiduosProductos == ""){
        document.getElementById("residuos").style.borderColor = "#e2e4e6";
        document.getElementById("residuos_porcent").style.borderColor = "#e2e4e6";
    }

    //Sobremadurez
    var Sobremadurez = Number(document.getElementById("sobremadurez").value);
    porcentSobremadurez = Sobremadurez*100/frutos;
    document.getElementById("sobremadurez_porcent").value = porcentSobremadurez.toFixed(2);

    if(Sobremadurez > 0){
        document.getElementById("sobremadurez").style.borderColor = "green";
        document.getElementById("sobremadurez_porcent").style.borderColor = "green";
    } else if(Sobremadurez == ""){
        document.getElementById("sobremadurez").style.borderColor = "#e2e4e6";
        document.getElementById("sobremadurez_porcent").style.borderColor = "#e2e4e6";
    }

    //SuturasAbiertas
    var SuturasAbiertas = Number(document.getElementById("sutura_abierta").value);
    porcentSuturasAbiertas = SuturasAbiertas*100/frutos;
    document.getElementById("sutura_abierta_porcent").value = porcentSuturasAbiertas.toFixed(2);

    if(SuturasAbiertas > 0){
        document.getElementById("sutura_abierta").style.borderColor = "green";
        document.getElementById("sutura_abierta_porcent").style.borderColor = "green";
    } else if(SuturasAbiertas == ""){
        document.getElementById("sutura_abierta").style.borderColor = "#e2e4e6";
        document.getElementById("sutura_abierta_porcent").style.borderColor = "#e2e4e6";
    }

    //DanoQuimico
    var DanoQuimico = Number(document.getElementById("dano_quimico").value);
    porcentDanoQuimico = DanoQuimico*100/frutos;
    document.getElementById("dano_quimico_porcent").value = porcentDanoQuimico.toFixed(2);

    if(DanoQuimico > 0){
        document.getElementById("dano_quimico").style.borderColor = "green";
        document.getElementById("dano_quimico_porcent").style.borderColor = "green";
    } else if(DanoQuimico == ""){
        document.getElementById("dano_quimico").style.borderColor = "#e2e4e6";
        document.getElementById("dano_quimico_porcent").style.borderColor = "#e2e4e6";
    }


    //OtrosCondicion
    var OtrosCondicion = Number(document.getElementById("otros_condicion").value);
    porcentOtrosCondicion = OtrosCondicion*100/frutos;
    document.getElementById("otros_condicion_porcent").value = porcentOtrosCondicion.toFixed(2);

    if(OtrosCondicion > 0){
        document.getElementById("otros_condicion").style.borderColor = "green";
        document.getElementById("otros_condicion_porcent").style.borderColor = "green";
    } else if(OtrosCondicion == ""){
        document.getElementById("otros_condicion").style.borderColor = "#e2e4e6";
        document.getElementById("otros_condicion_porcent").style.borderColor = "#e2e4e6";
    }


    //Sumatoria de Condición
    SumCondicion = porcentDeshidratacion+porcentDeshidratacionPedLeve+porcentDeshidratacionPedSevero+porcentFrutosBlandos+porcentHeridasAbiertas+porcentCicatrizadas+
    porcentMachucones+porcentPartiduras+porcentPartiduraApical+porcentPartiduraEstrella+porcentPittingLeve+porcentPittingSevero+porcentPielLagarto+porcentDanoInsectos+
    porcentPudriciones+porcentDanoPajaros+porcentResiduosProductos+porcentSobremadurez+porcentSuturasAbiertas+porcentOtrosCondicion;



    document.getElementById("sum_condicion").value = SumCondicion.toFixed(2);

    if(SumCondicion > 0){
        document.getElementById("sum_condicion").style.borderColor = "green";
    } else if(SumCondicion == ""){
        document.getElementById("sum_condicion").style.borderColor = "#e2e4e6";
    }





    //--------------------------Totales----------------------------//
    totalDefectosPorcent = SumCalidad+SumCondicion;
    document.getElementById("total_defectos").value = totalDefectosPorcent.toFixed(2);

    if(totalDefectosPorcent > 0){
        document.getElementById("total_defectos").style.borderColor = "#f36523";
    } else if(totalDefectosPorcent == ""){
        document.getElementById("total_defectos").style.borderColor = "#e2e4e6";
    }

    frutosSanosPorcent = 100-totalDefectosPorcent;
    document.getElementById("frutos_sanos_porcent").value = frutosSanosPorcent.toFixed(2);

    if(frutosSanosPorcent > 0){
        document.getElementById("frutos_sanos_porcent").style.borderColor = "green";
    } else if(frutosSanosPorcent == ""){
        document.getElementById("frutos_sanos_porcent").style.borderColor = "#e2e4e6";
    }










}
