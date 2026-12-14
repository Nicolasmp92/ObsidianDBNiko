function ContramuestrasPeras(){

    // Frutos Muestra
    var frutos = Number(document.getElementById("frutos_muestra").value);

    //--------------------------Defectos de Calidad----------------------------//
    //SinPLU
    var SinPLU = Number(document.getElementById("sin_plu").value);
    porcentSinPLU = SinPLU*100/frutos;
    document.getElementById("sin_plu_porcent").value = porcentSinPLU.toFixed(2);

    if(SinPLU > 0){
        document.getElementById("sin_plu").style.borderColor = "green";
        document.getElementById("sin_plu_porcent").style.borderColor = "green";
    } else if(SinPLU == ""){
        document.getElementById("sin_plu").style.borderColor = "#e2e4e6";
        document.getElementById("sin_plu_porcent").style.borderColor = "#e2e4e6";
    }

    //ConPlu
    frutosConPLU   = frutos-SinPLU;
    porcentConPLU  = 100-porcentSinPLU;

    if(SinPLU > 0){
        document.getElementById("con_plu").value = frutosConPLU.toFixed(0);
        document.getElementById("con_plu_porcent").value = porcentConPLU.toFixed(2);

        if(frutosConPLU > 0){
            document.getElementById("con_plu").style.borderColor = "green";
            document.getElementById("con_plu_porcent").style.borderColor = "green";
        } else if(frutosConPLU == ""){
            document.getElementById("con_plu").style.borderColor = "#e2e4e6";
            document.getElementById("con_plu_porcent").style.borderColor = "#e2e4e6";
        }

    } else {
        document.getElementById("con_plu").value = '';
        document.getElementById("con_plu_porcent").value = '';

        document.getElementById("con_plu").style.borderColor = "#e2e4e6";
        document.getElementById("con_plu_porcent").style.borderColor = "#e2e4e6";
    }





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








     //FondoAmarillo
    var FondoAmarillo = Number(document.getElementById("fondo_amarillo").value);
    porcentFondoAmarillo = FondoAmarillo*100/frutos;
    document.getElementById("fondo_amarillo_porcent").value = porcentFondoAmarillo.toFixed(2);

    if(FondoAmarillo > 0){
        document.getElementById("fondo_amarillo").style.borderColor = "green";
        document.getElementById("fondo_amarillo_porcent").style.borderColor = "green";
    } else if(FondoAmarillo == ""){
        document.getElementById("fondo_amarillo").style.borderColor = "#e2e4e6";
        document.getElementById("fondo_amarillo_porcent").style.borderColor = "#e2e4e6";
    }

    //DanoGranizo
    var DanoGranizo = Number(document.getElementById("dano_granizo").value);
    porcentDanoGranizo = DanoGranizo*100/frutos;
    document.getElementById("dano_granizo_porcent").value = porcentDanoGranizo.toFixed(2);

    if(DanoGranizo > 0){
        document.getElementById("dano_granizo").style.borderColor = "green";
        document.getElementById("dano_granizo_porcent").style.borderColor = "green";
    } else if(DanoGranizo == ""){
        document.getElementById("dano_granizo").style.borderColor = "#e2e4e6";
        document.getElementById("dano_granizo_porcent").style.borderColor = "#e2e4e6";
    }

    //DanoHelada
    var DanoHelada = Number(document.getElementById("dano_helada").value);
    porcentDanoHelada = DanoHelada*100/frutos;
    document.getElementById("dano_helada_porcent").value = porcentDanoHelada.toFixed(2);

    if(DanoHelada > 0){
        document.getElementById("dano_helada").style.borderColor = "green";
        document.getElementById("dano_helada_porcent").style.borderColor = "green";
    } else if(DanoHelada == ""){
        document.getElementById("dano_helada").style.borderColor = "#e2e4e6";
        document.getElementById("dano_helada_porcent").style.borderColor = "#e2e4e6";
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

    //Litiasis
    var Litiasis = Number(document.getElementById("litiasis").value);
    porcentLitiasis = Litiasis*100/frutos;
    document.getElementById("litiasis_porcent").value = porcentLitiasis.toFixed(2);

    if(Litiasis > 0){
        document.getElementById("litiasis").style.borderColor = "green";
        document.getElementById("litiasis_porcent").style.borderColor = "green";
    } else if(Litiasis == ""){
        document.getElementById("litiasis").style.borderColor = "#e2e4e6";
        document.getElementById("litiasis_porcent").style.borderColor = "#e2e4e6";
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

    //Ramaleo
    var Ramaleo = Number(document.getElementById("ramaleo").value);
    porcentRamaleo = Ramaleo*100/frutos;
    document.getElementById("ramaleo_porcent").value = porcentRamaleo.toFixed(2);

    if(Ramaleo > 0){
        document.getElementById("ramaleo").style.borderColor = "green";
        document.getElementById("ramaleo_porcent").style.borderColor = "green";
    } else if(Ramaleo == ""){
        document.getElementById("ramaleo").style.borderColor = "#e2e4e6";
        document.getElementById("ramaleo_porcent").style.borderColor = "#e2e4e6";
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
    SumCalidad = porcentFondoAmarillo+porcentDanoGranizo+porcentDanoHelada+porcentFaltaCubrimiento+porcentDeformes+
    porcentGolpeSol+porcentLitiasis+porcentManchas+porcentRamaleo+porcentRoce+porcentRusset+porcentOtrosCalidad;


    document.getElementById("sum_calidad").value = SumCalidad.toFixed(2);

    if(SumCalidad > 0){
        document.getElementById("sum_calidad").style.borderColor = "green";
    } else if(SumCalidad == ""){
        document.getElementById("sum_calidad").style.borderColor = "#e2e4e6";
    }




     //--------------------------Defectos de Condición----------------------------//


    //ChanchitoBlanco
    var ChanchitoBlanco = Number(document.getElementById("chanchito_blanco").value);
    porcentChanchitoBlanco = ChanchitoBlanco*100/frutos;
    document.getElementById("chanchito_blanco_porcent").value = porcentChanchitoBlanco.toFixed(2);

    if(ChanchitoBlanco > 0){
        document.getElementById("chanchito_blanco").style.borderColor = "green";
        document.getElementById("chanchito_blanco_porcent").style.borderColor = "green";
    } else if(ChanchitoBlanco == ""){
        document.getElementById("chanchito_blanco").style.borderColor = "#e2e4e6";
        document.getElementById("chanchito_blanco_porcent").style.borderColor = "#e2e4e6";
    }

    //DanoPolilla
    var DanoPolilla = Number(document.getElementById("dano_polilla").value);
    porcentDanoPolilla = DanoPolilla*100/frutos;
    document.getElementById("dano_polilla_porcent").value = porcentDanoPolilla.toFixed(2);

    if(DanoPolilla > 0){
        document.getElementById("dano_polilla").style.borderColor = "green";
        document.getElementById("dano_polilla_porcent").style.borderColor = "green";
    } else if(DanoPolilla == ""){
        document.getElementById("dano_polilla").style.borderColor = "#e2e4e6";
        document.getElementById("dano_polilla_porcent").style.borderColor = "#e2e4e6";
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

    //Escamas
    var Escamas = Number(document.getElementById("escamas").value);
    porcentEscamas = Escamas*100/frutos;
    document.getElementById("escamas_porcent").value = porcentEscamas.toFixed(2);

    if(Escamas > 0){
        document.getElementById("escamas").style.borderColor = "green";
        document.getElementById("escamas_porcent").style.borderColor = "green";
    } else if(Escamas == ""){
        document.getElementById("escamas").style.borderColor = "#e2e4e6";
        document.getElementById("escamas_porcent").style.borderColor = "#e2e4e6";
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

    //HeridaPeduncular
    var HeridaPeduncular = Number(document.getElementById("herida_peduncular").value);
    porcentHeridaPeduncular = HeridaPeduncular*100/frutos;
    document.getElementById("herida_peduncular_porcent").value = porcentHeridaPeduncular.toFixed(2);

    if(HeridaPeduncular > 0){
        document.getElementById("herida_peduncular").style.borderColor = "green";
        document.getElementById("herida_peduncular_porcent").style.borderColor = "green";
    } else if(HeridaPeduncular == ""){
        document.getElementById("herida_peduncular").style.borderColor = "#e2e4e6";
        document.getElementById("herida_peduncular_porcent").style.borderColor = "#e2e4e6";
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

     //HeridasCicatrizadas
     var HeridasCicatrizadas = Number(document.getElementById("herida_cicatrizada").value);
     porcentHeridasCicatrizadas = HeridasCicatrizadas*100/frutos;
     document.getElementById("herida_cicatrizada_porcent").value = porcentHeridasCicatrizadas.toFixed(2);

     if(HeridasCicatrizadas > 0){
         document.getElementById("herida_cicatrizada").style.borderColor = "green";
         document.getElementById("herida_cicatrizada_porcent").style.borderColor = "green";
     } else if(HeridasCicatrizadas == ""){
         document.getElementById("herida_cicatrizada").style.borderColor = "#e2e4e6";
         document.getElementById("herida_cicatrizada_porcent").style.borderColor = "#e2e4e6";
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
         document.getElementById("machucones_porcent").style.borderColor = "#e2e4e6";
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
    SumCondicion = porcentChanchitoBlanco+porcentDanoPolilla+porcentDesgarroPeduncular+porcentDeshidratacion+
    porcentEscamas+porcentGrietaCrecimiento+porcentHeridaPeduncular+porcentHeridasAbiertas+porcentHeridasCicatrizadas+
    porcentMachucones+porcentPartiduras+porcentPudriciones+porcentQuemadoSol+porcentResiduosQuimicos+porcentSobremadurez+
    porcentOtrosCondicion;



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
