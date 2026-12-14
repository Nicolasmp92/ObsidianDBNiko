function MuestraDescarteDagen() {

    //Cantidad de Frutos
    var frutos = Number(document.getElementById("numero_frutos").value);


    //--------------------------Defectos de Calidad----------------------------//
   //FondoVerde
   var FondoVerde = Number(document.getElementById("fondo_verde").value);
   porcentFondoVerde = FondoVerde*100/frutos;
   document.getElementById("fondo_verde_porcent").value = porcentFondoVerde.toFixed(2);

   if(FondoVerde > 0){
       document.getElementById("fondo_verde").style.borderColor = "green";
       document.getElementById("fondo_verde_porcent").style.borderColor = "green";
   } else if(FondoVerde == ""){
       document.getElementById("fondo_verde").style.borderColor = "#e2e4e6";
       document.getElementById("fondo_verde_porcent").style.borderColor = "#e2e4e6";
   }

   //CuerudoSevero
   var CuerudoSevero = Number(document.getElementById("cuerudo_severo").value);
   porcentCuerudoSevero = CuerudoSevero*100/frutos;
   document.getElementById("cuerudo_severo_porcent").value = porcentCuerudoSevero.toFixed(2);

   if(CuerudoSevero > 0){
       document.getElementById("cuerudo_severo").style.borderColor = "green";
       document.getElementById("cuerudo_severo_porcent").style.borderColor = "green";
   } else if(CuerudoSevero == ""){
       document.getElementById("cuerudo_severo").style.borderColor = "#e2e4e6";
       document.getElementById("cuerudo_severo_porcent").style.borderColor = "#e2e4e6";
   }

    //FaltaCubrimiento
    var FaltaCubrimiento = Number(document.getElementById("falta_cubrimiento").value);
    porcentFaltaCubrimiento = FaltaCubrimiento*100/frutos;
    document.getElementById("falta_cubrimiento_porcent").value = porcentFaltaCubrimiento.toFixed(2);

    if(FaltaCubrimiento > 0){
        document.getElementById("falta_cubrimiento").style.borderColor = "green";
        document.getElementById("falta_cubrimiento_porcent").style.borderColor = "green";
    } else if(FaltaCubrimiento == ""){
        document.getElementById("falta_cubrimiento").style.borderColor = "#e2e4e6";
        document.getElementById("falta_cubrimiento_porcent").style.borderColor = "#e2e4e6";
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

     //Roce
     var Roce = Number(document.getElementById("roce").value);
     porcentRoce = Roce*100/frutos;
     document.getElementById("roce_porcent").value = porcentRoce.toFixed(2);

     if(Roce > 0){
         document.getElementById("roce").style.borderColor = "green";
         document.getElementById("roce_porcent").style.borderColor = "green";
     } else if(Roce == ""){
         document.getElementById("roce").style.borderColor = "#e2e4e6";
         document.getElementById("roce_porcent").style.borderColor = "#e2e4e6";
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

     //HeridaCicatrizada
     var HeridaCicatrizada = Number(document.getElementById("heridas_cicatrizadas").value);
     porcentHeridaCicatrizada = HeridaCicatrizada*100/frutos;
     document.getElementById("heridas_cicatrizadas_porcent").value = porcentHeridaCicatrizada.toFixed(2);

     if(HeridaCicatrizada > 0){
         document.getElementById("heridas_cicatrizadas").style.borderColor = "green";
         document.getElementById("heridas_cicatrizadas_porcent").style.borderColor = "green";
     } else if(HeridaCicatrizada == ""){
         document.getElementById("heridas_cicatrizadas").style.borderColor = "#e2e4e6";
         document.getElementById("heridas_cicatrizadas_porcent").style.borderColor = "#e2e4e6";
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




   //SUM CALIDAD
   SumCalidad        = FondoVerde+CuerudoSevero+FaltaCubrimiento+Deformes+FrutosDobles+Manchas+Roce+GolpeSol+Russet+HeridaCicatrizada+BajoCalibre+SobreCalibre+OtrosCalidad;

   SumCalidadPorcent = porcentFondoVerde+porcentCuerudoSevero+porcentFaltaCubrimiento+porcentDeformes+porcentFrutosDobles+porcentManchas+porcentRoce+
   porcentGolpeSol+porcentRusset+porcentHeridaCicatrizada+porcentBajoCalibre+porcentSobreCalibre+porcentOtrosCalidad;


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
    //AusenciaPedunculo
    var AusenciaPedunculo = Number(document.getElementById("ausencia_pedunculo").value);
    porcentAusenciaPedunculo = AusenciaPedunculo*100/frutos;
    document.getElementById("ausencia_pedunculo_porcent").value = porcentAusenciaPedunculo.toFixed(2);

    if(AusenciaPedunculo > 0){
        document.getElementById("ausencia_pedunculo").style.borderColor = "green";
        document.getElementById("ausencia_pedunculo_porcent").style.borderColor = "green";
    } else if(AusenciaPedunculo == ""){
        document.getElementById("ausencia_pedunculo").style.borderColor = "#e2e4e6";
        document.getElementById("ausencia_pedunculo_porcent").style.borderColor = "#e2e4e6";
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

    //DesgarroPeduncular
    var DesgarroPeduncular = Number(document.getElementById("desgarro_peduncular").value);
    porcentDesgarroPeduncular = DesgarroPeduncular*100/frutos;
    document.getElementById("desgarro_peduncular_porcent").value = porcentDesgarroPeduncular.toFixed(2);

    if(DesgarroPeduncular > 0){
        document.getElementById("desgarro_peduncular").style.borderColor = "green";
        document.getElementById("desgarro_peduncular_porcent").style.borderColor = "green";
    } else if(DesgarroPeduncular == ""){
        document.getElementById("desgarro_peduncular").style.borderColor = "#e2e4e6";
        document.getElementById("desgarro_peduncular_porcent").style.borderColor = "#e2e4e6";
    }

    //FrutosBlandos
    var FrutosBlandos = Number(document.getElementById("fruta_blanda").value);
    porcentFrutosBlandos = FrutosBlandos*100/frutos;
    document.getElementById("fruta_blanda_porcent").value = porcentFrutosBlandos.toFixed(2);

    if(FrutosBlandos > 0){
        document.getElementById("fruta_blanda").style.borderColor = "green";
        document.getElementById("fruta_blanda_porcent").style.borderColor = "green";
    } else if(FrutosBlandos == ""){
        document.getElementById("fruta_blanda").style.borderColor = "#e2e4e6";
        document.getElementById("fruta_blanda_porcent").style.borderColor = "#e2e4e6";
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

    //GomaExterna
    var GomaExterna = Number(document.getElementById("goma_externa").value);
    porcentGomaExterna = GomaExterna*100/frutos;
    document.getElementById("goma_externa_porcent").value = porcentGomaExterna.toFixed(2);

    if(GomaExterna > 0){
        document.getElementById("goma_externa").style.borderColor = "green";
        document.getElementById("goma_externa_porcent").style.borderColor = "green";
    } else if(GomaExterna == ""){
        document.getElementById("goma_externa").style.borderColor = "#e2e4e6";
        document.getElementById("goma_externa_porcent").style.borderColor = "#e2e4e6";
    }

    //GrietaCrecimiento
    var GrietaCrecimiento = Number(document.getElementById("grieta_crecimiento").value);
    porcentGrietaCrecimiento = GrietaCrecimiento*100/frutos;
    document.getElementById("grieta_crecimiento_porcent").value = porcentGrietaCrecimiento.toFixed(2);

    if(GrietaCrecimiento > 0){
        document.getElementById("grieta_crecimiento").style.borderColor = "green";
        document.getElementById("grieta_crecimiento_porcent").style.borderColor = "green";
    } else if(GrietaCrecimiento == ""){
        document.getElementById("grieta_crecimiento").style.borderColor = "#e2e4e6";
        document.getElementById("grieta_crecimiento_porcent").style.borderColor = "#e2e4e6";
    }

    //HeridasAbiertas
    var HeridasAbiertas = Number(document.getElementById("herida_abierta").value);
    porcentHeridasAbiertas = HeridasAbiertas*100/frutos;
    document.getElementById("herida_abierta_porcent").value = porcentHeridasAbiertas.toFixed(2);

    if(HeridasAbiertas > 0){
        document.getElementById("herida_abierta").style.borderColor = "green";
        document.getElementById("herida_abierta_porcent").style.borderColor = "green";
    } else if(HeridasAbiertas == ""){
        document.getElementById("herida_abierta").style.borderColor = "#e2e4e6";
        document.getElementById("herida_abierta_porcent").style.borderColor = "#e2e4e6";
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
    var Partiduras = Number(document.getElementById("partidura").value);
    porcentPartiduras = Partiduras*100/frutos;
    document.getElementById("partidura_porcent").value = porcentPartiduras.toFixed(2);

    if(Partiduras > 0){
        document.getElementById("partidura").style.borderColor = "green";
        document.getElementById("partidura_porcent").style.borderColor = "green";
    } else if(Partiduras == ""){
        document.getElementById("partidura").style.borderColor = "#e2e4e6";
        document.getElementById("partidura_porcent").style.borderColor = "#e2e4e6";
    }

    //SuturaAbierta
    var SuturaAbierta = Number(document.getElementById("sutura_abierta").value);
    porcentSuturaAbierta = SuturaAbierta*100/frutos;
    document.getElementById("sutura_abierta_porcent").value = porcentSuturaAbierta.toFixed(2);

    if(SuturaAbierta > 0){
        document.getElementById("sutura_abierta").style.borderColor = "green";
        document.getElementById("sutura_abierta_porcent").style.borderColor = "green";
    } else if(SuturaAbierta == ""){
        document.getElementById("sutura_abierta").style.borderColor = "#e2e4e6";
        document.getElementById("sutura_abierta_porcent").style.borderColor = "#e2e4e6";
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

    //ResiduosQuimicos
    var ResiduosQuimicos = Number(document.getElementById("residuos_quimicos").value);
    porcentResiduosQuimicos = ResiduosQuimicos*100/frutos;
    document.getElementById("residuos_quimicos_porcent").value = porcentResiduosQuimicos.toFixed(2);

    if(ResiduosQuimicos > 0){
        document.getElementById("residuos_quimicos").style.borderColor = "green";
        document.getElementById("residuos_quimicos_porcent").style.borderColor = "green";
    } else if(ResiduosQuimicos == ""){
        document.getElementById("residuos_quimicos").style.borderColor = "#e2e4e6";
        document.getElementById("residuos_quimicos_porcent").style.borderColor = "#e2e4e6";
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

    //HombrosBlandos
    var HombrosBlandos = Number(document.getElementById("hombros_blandos").value);
    porcentHombrosBlandos = HombrosBlandos*100/frutos;
    document.getElementById("hombros_blandos_porcent").value = porcentHombrosBlandos.toFixed(2);

    if(HombrosBlandos > 0){
        document.getElementById("hombros_blandos").style.borderColor = "green";
        document.getElementById("hombros_blandos_porcent").style.borderColor = "green";
    } else if(HombrosBlandos == ""){
        document.getElementById("hombros_blandos").style.borderColor = "#e2e4e6";
        document.getElementById("hombros_blandos_porcent").style.borderColor = "#e2e4e6";
    }

    //QuemadoSol
    var QuemadoSol = Number(document.getElementById("quemado_sol").value);
    porcentQuemadoSol = QuemadoSol*100/frutos;
    document.getElementById("quemado_sol_porcent").value = porcentQuemadoSol.toFixed(2);

    if(QuemadoSol > 0){
        document.getElementById("quemado_sol").style.borderColor = "green";
        document.getElementById("quemado_sol_porcent").style.borderColor = "green";
    } else if(QuemadoSol == ""){
        document.getElementById("quemado_sol").style.borderColor = "#e2e4e6";
        document.getElementById("quemado_sol_porcent").style.borderColor = "#e2e4e6";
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
     SumCondicion = AusenciaPedunculo+Deshidratacion+DesgarroPeduncular+FrutosBlandos+Sobremadurez+GomaExterna+GrietaCrecimiento+HeridasAbiertas+Machucones+
     Partiduras+SuturaAbierta+Pudriciones+ResiduosQuimicos+DanoInsectos+HombrosBlandos+QuemadoSol+OtrosCondicion;

     SumCondicionPorcent = porcentAusenciaPedunculo+porcentDeshidratacion+porcentDesgarroPeduncular+porcentFrutosBlandos+porcentSobremadurez+porcentGomaExterna+
     porcentGrietaCrecimiento+porcentHeridasAbiertas+porcentMachucones+porcentPartiduras+porcentSuturaAbierta+porcentPudriciones+porcentResiduosQuimicos+porcentDanoInsectos+
     porcentHombrosBlandos+porcentQuemadoSol+porcentOtrosCondicion;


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
   porcentExportable = Exportable*100/frutos;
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
