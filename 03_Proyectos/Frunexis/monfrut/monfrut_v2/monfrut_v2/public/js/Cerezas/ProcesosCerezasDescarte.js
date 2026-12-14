function MuestraDescarteCerezas() {

    //Cantidad de Frutos
    var frutos = Number(document.getElementById("numero_frutos").value);


    //--------------------------Defectos de Calidad----------------------------//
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

    //HeridaCicatrizada
    var HeridaCicatrizada = Number(document.getElementById("cicatrizadas").value);
    porcentHeridaCicatrizada = HeridaCicatrizada*100/frutos;
    document.getElementById("cicatrizadas_porcent").value = porcentHeridaCicatrizada.toFixed(2);

    if(HeridaCicatrizada > 0){
        document.getElementById("cicatrizadas").style.borderColor = "green";
        document.getElementById("cicatrizadas_porcent").style.borderColor = "green";
    } else if(HeridaCicatrizada == ""){
        document.getElementById("cicatrizadas").style.borderColor = "#e2e4e6";
        document.getElementById("cicatrizadas_porcent").style.borderColor = "#e2e4e6";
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

    //BajoCalibre
    var BajoCalibre = Number(document.getElementById("precalibre").value);
    porcentBajoCalibre = BajoCalibre*100/frutos;
    document.getElementById("precalibre_porcent").value = porcentBajoCalibre.toFixed(2);

    if(BajoCalibre > 0){
        document.getElementById("precalibre").style.borderColor = "green";
        document.getElementById("precalibre_porcent").style.borderColor = "green";
    } else if(BajoCalibre == ""){
        document.getElementById("precalibre").style.borderColor = "#e2e4e6";
        document.getElementById("precalibre_porcent").style.borderColor = "#e2e4e6";
    }


    //SobreCalibre
    var SobreCalibre = Number(document.getElementById("sobre_calibre").value);
    porcentSobreCalibre = SobreCalibre*100/frutos;
    document.getElementById("sobre_calibre_porcent").value = porcentSobreCalibre.toFixed(2);

    if(SobreCalibre > 0){
        document.getElementById("sobre_calibre").style.borderColor = "green";
        document.getElementById("sobre_calibre_porcent").style.borderColor = "green";
    } else if(SobreCalibre == ""){
        document.getElementById("sobre_calibre").style.borderColor = "#e2e4e6";
        document.getElementById("sobre_calibre_porcent").style.borderColor = "#e2e4e6";
    }


    //RestosFlorales
    var RestosFlorales = Number(document.getElementById("resto_floral").value);
    porcentRestosFlorales = RestosFlorales*100/frutos;
    document.getElementById("resto_floral_porcent").value = porcentRestosFlorales.toFixed(2);

    if(RestosFlorales > 0){
        document.getElementById("resto_floral").style.borderColor = "green";
        document.getElementById("resto_floral_porcent").style.borderColor = "green";
    } else if(RestosFlorales == ""){
        document.getElementById("resto_floral").style.borderColor = "#e2e4e6";
        document.getElementById("resto_floral_porcent").style.borderColor = "#e2e4e6";
    }



    //OtrosCalidad
    var OtrosCalidad = Number(document.getElementById("otros_calidad").value);
    porcentOtrosCalidad = OtrosCalidad * 100 / frutos;
    document.getElementById("otros_calidad_porcent").value = porcentOtrosCalidad.toFixed(2);

    if(OtrosCalidad > 0){
        document.getElementById("otros_calidad").style.borderColor = "green";
        document.getElementById("otros_calidad_porcent").style.borderColor = "green";
    } else if(OtrosCalidad == ""){
        document.getElementById("otros_calidad").style.borderColor = "#e2e4e6";
        document.getElementById("otros_calidad_porcent").style.borderColor = "#e2e4e6";
    }



    //SIN SUMA
    //AUSENCIA PEDICELO


    //SUM CALIDAD
    SumCalidad        = Manchas+FrutosDobles+HeridaCicatrizada+Russet+AusenciaPedicelo+GolpeSol+Deformes+SuturaCompleta+FaltaColor+BajoCalibre+SobreCalibre+
    RestosFlorales+OtrosCalidad;

    SumCalidadPorcent = porcentManchas+porcentFrutosDobles+porcentHeridaCicatrizada+porcentRusset+porcentAusenciaPedicelo+porcentGolpeSol+porcentDeformes+porcentSuturaCompleta+
    porcentFaltaColor+porcentBajoCalibre+porcentSobreCalibre+porcentRestosFlorales+porcentOtrosCalidad;


    //SUM CALIDAD FRUTOS
    document.getElementById("sum_calidad").value = Number(SumCalidad).toFixed(0);

    if(SumCalidad > 0){
        document.getElementById("sum_calidad").style.borderColor = "green";
    } else if(SumCalidad == ""){
        document.getElementById("sum_calidad").style.borderColor = "#e2e4e6";
    }

    //SUM CALIDAD PORCENTAJE
    document.getElementById("sum_calidad_porcent").value = Number(SumCalidadPorcent).toFixed(2);

    if(SumCalidadPorcent > 0){
        document.getElementById("sum_calidad_porcent").style.borderColor = "green";
    } else if(SumCalidadPorcent == ""){
        document.getElementById("sum_calidad_porcent").style.borderColor = "#e2e4e6";
    }










    //--------------------------Defectos de Condicion----------------------------//
    //DeshiPedicelo
    var DeshiPedicelo = Number(document.getElementById("deshidratacion_pedicelo").value);
    porcentDeshiPedicelo = DeshiPedicelo*100/frutos;
    document.getElementById("deshidratacion_pedicelo_porcent").value = porcentDeshiPedicelo.toFixed(2);

    if(DeshiPedicelo > 0){
        document.getElementById("deshidratacion_pedicelo").style.borderColor = "green";
        document.getElementById("deshidratacion_pedicelo_porcent").style.borderColor = "green";
    } else if(DeshiPedicelo == ""){
        document.getElementById("deshidratacion_pedicelo").style.borderColor = "#e2e4e6";
        document.getElementById("deshidratacion_pedicelo_porcent").style.borderColor = "#e2e4e6";
    }

    //DeshiPediceloSevero
    var DeshiPediceloSevero = Number(document.getElementById("deshidratacion_pedicelo_severa").value);
    porcentDeshiPediceloSevero = DeshiPediceloSevero*100/frutos;
    document.getElementById("deshidratacion_pedicelo_severa_porcent").value = porcentDeshiPediceloSevero.toFixed(2);

    if(DeshiPediceloSevero > 0){
        document.getElementById("deshidratacion_pedicelo_severa").style.borderColor = "green";
        document.getElementById("deshidratacion_pedicelo_severa_porcent").style.borderColor = "green";
    } else if(DeshiPediceloSevero == ""){
        document.getElementById("deshidratacion_pedicelo_severa").style.borderColor = "#e2e4e6";
        document.getElementById("deshidratacion_pedicelo_severa_porcent").style.borderColor = "#e2e4e6";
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
    var Partiduras = Number(document.getElementById("partiduras_longitudinal").value);
    porcentPartiduras = Partiduras*100/frutos;
    document.getElementById("partiduras_longitudinal_porcent").value = porcentPartiduras.toFixed(2);

    if(Partiduras > 0){
        document.getElementById("partiduras_longitudinal").style.borderColor = "green";
        document.getElementById("partiduras_longitudinal_porcent").style.borderColor = "green";
    } else if(Partiduras == ""){
        document.getElementById("partiduras_longitudinal").style.borderColor = "#e2e4e6";
        document.getElementById("partiduras_longitudinal_porcent").style.borderColor = "#e2e4e6";
    }

    //PartiduraMediaLuna
    var PartiduraMediaLuna = Number(document.getElementById("partidura_media_luna").value);
    porcentPartiduraMediaLuna = PartiduraMediaLuna*100/frutos;
    document.getElementById("partidura_media_luna_porcent").value = porcentPartiduraMediaLuna.toFixed(2);

    if(PartiduraMediaLuna > 0){
        document.getElementById("partidura_media_luna").style.borderColor = "green";
        document.getElementById("partidura_media_luna_porcent").style.borderColor = "green";
    } else if(PartiduraMediaLuna == ""){
        document.getElementById("partidura_media_luna").style.borderColor = "#e2e4e6";
        document.getElementById("partidura_media_luna_porcent").style.borderColor = "#e2e4e6";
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

    //Pitting
    var Pitting = Number(document.getElementById("pitting").value);
    porcentPitting = Pitting*100/frutos;
    document.getElementById("pitting_porcent").value = porcentPitting.toFixed(2);

    if(Pitting > 0){
        document.getElementById("pitting").style.borderColor = "green";
        document.getElementById("pitting_porcent").style.borderColor = "green";
    } else if(Pitting == ""){
        document.getElementById("pitting").style.borderColor = "#e2e4e6";
        document.getElementById("pitting_porcent").style.borderColor = "#e2e4e6";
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

    //Pudriciones
    var Pudriciones = Number(document.getElementById("pudriciones").value);
    porcentPudriciones = Pudriciones*100/frutos;
    document.getElementById("pudriciones_porcent").value = porcentPudriciones.toFixed(2);

    if(Pudriciones > 0){
        document.getElementById("pudriciones").style.borderColor = "green";
        document.getElementById("pudriciones_porcent").style.borderColor = "green";
    } else if(Pudriciones == ""){
        document.getElementById("pudriciones").style.borderColor = "#e2e4e6";
        document.getElementById("pudriciones_porcent").style.borderColor = "#e2e4e6";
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


    //DanoInsectos
    var DanoInsectos = Number(document.getElementById("dano_insectos").value);
    porcentDanoInsectos = DanoInsectos*100/frutos;
    document.getElementById("dano_insectos_porcent").value = porcentDanoInsectos.toFixed(2);

    if(DanoInsectos > 0){
        document.getElementById("dano_insectos").style.borderColor = "green";
        document.getElementById("dano_insectos_porcent").style.borderColor = "green";
    } else if(DanoInsectos == ""){
        document.getElementById("dano_insectos").style.borderColor = "#e2e4e6";
        document.getElementById("dano_insectos_porcent").style.borderColor = "#e2e4e6";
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



    //Residuos
    var Residuos = Number(document.getElementById("residuos").value);
    porcentResiduos = Residuos*100/frutos;
    document.getElementById("residuos_porcent").value = porcentResiduos.toFixed(2);

    if(Residuos > 0){
        document.getElementById("residuos").style.borderColor = "green";
        document.getElementById("residuos_porcent").style.borderColor = "green";
    } else if(Residuos == ""){
        document.getElementById("residuos").style.borderColor = "#e2e4e6";
        document.getElementById("residuos_porcent").style.borderColor = "#e2e4e6";
    }

    //PresenciaInsectos
    var PresenciaInsectos = Number(document.getElementById("presencia_insectos").value);
    porcentPresenciaInsectos = PresenciaInsectos*100/frutos;
    document.getElementById("presencia_insectos_porcent").value = porcentPresenciaInsectos.toFixed(2);

    if(PresenciaInsectos > 0){
        document.getElementById("presencia_insectos").style.borderColor = "green";
        document.getElementById("presencia_insectos_porcent").style.borderColor = "green";
    } else if(PresenciaInsectos == ""){
        document.getElementById("presencia_insectos").style.borderColor = "#e2e4e6";
        document.getElementById("presencia_insectos_porcent").style.borderColor = "#e2e4e6";
    }



    //OtrosCondicion
    var OtrosCondicion = Number(document.getElementById("otros_condicion").value);
    porcentOtrosCondicion = OtrosCondicion * 100 / frutos;
    document.getElementById("otros_condicion_porcent").value = porcentOtrosCondicion.toFixed(2);

    if(OtrosCondicion > 0){
        document.getElementById("otros_condicion").style.borderColor = "green";
        document.getElementById("otros_condicion_porcent").style.borderColor = "green";
    } else if(OtrosCondicion == ""){
        document.getElementById("otros_condicion").style.borderColor = "#e2e4e6";
        document.getElementById("otros_condicion_porcent").style.borderColor = "#e2e4e6";
    }




    //SUM CONDICION
    SumCondicion = DeshiPedicelo+DeshiPediceloSevero+FrutosBlandos+Machucones+Partiduras+PartiduraMediaLuna+PartiduraApical+Pitting+Deshidratacion+
    Pudriciones+HeridasAbiertas+DanoInsectos+DanoPajaros+Residuos+PresenciaInsectos+OtrosCondicion;

    SumCondicionPorcent = porcentDeshiPedicelo+porcentDeshiPediceloSevero+porcentFrutosBlandos+porcentMachucones+porcentPartiduras+porcentPartiduraMediaLuna+
    porcentPartiduraApical+porcentPitting+porcentDeshidratacion+porcentPudriciones+porcentHeridasAbiertas+porcentDanoInsectos+porcentDanoPajaros+porcentResiduos+
    porcentPresenciaInsectos+porcentOtrosCondicion;


    //SUM CONDICION FRUTOS
    document.getElementById("sum_condicion").value = Number(SumCondicion).toFixed(0);

    if(SumCondicion > 0){
        document.getElementById("sum_condicion").style.borderColor = "green";
    } else if(SumCondicion == ""){
        document.getElementById("sum_condicion").style.borderColor = "#e2e4e6";
    }

    //SUM CONDICION PORCENTAJE
    document.getElementById("sum_condicion_porcent").value = Number(SumCondicionPorcent).toFixed(2);

    if(SumCondicionPorcent > 0){
        document.getElementById("sum_condicion_porcent").style.borderColor = "green";
    } else if(SumCondicionPorcent == ""){
        document.getElementById("sum_condicion_porcent").style.borderColor = "#e2e4e6";
    }





   //Exportable
   var Exportable = Number(document.getElementById("exportable").value);
   porcentExportable = Exportable * 100 / frutos;
   document.getElementById("exportable_porcent").value = porcentExportable.toFixed(2);

   if (Exportable > 0) {
       document.getElementById("exportable").style.borderColor = "green";
       document.getElementById("exportable_porcent").style.borderColor = "green";
   } else if (Exportable == "") {
       document.getElementById("exportable").style.borderColor = "#e2e4e6";
       document.getElementById("exportable_porcent").style.borderColor = "#e2e4e6";
   }




    //Total Muestra
    var totalMuestra = SumCalidadPorcent+SumCondicionPorcent+porcentExportable;

    document.getElementById("total_muestra").value = totalMuestra.toFixed(2);

    if (totalMuestra == 100) {
        document.getElementById("total_muestra").style.borderColor = "green";
    } else {
        document.getElementById("total_muestra").style.borderColor = "#de5c1c";
    }








}
