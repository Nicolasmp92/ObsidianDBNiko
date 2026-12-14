function ContramuestrasCarozos(){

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

      //HeridasCicatrizadas
      var HeridasCicatrizadas = Number(document.getElementById("heridas_cicatrizadas").value);
      porcentHeridasCicatrizadas = HeridasCicatrizadas*100/frutos;
      document.getElementById("heridas_cicatrizadas_porcent").value = porcentHeridasCicatrizadas.toFixed(2);

      if(HeridasCicatrizadas > 0){
          document.getElementById("heridas_cicatrizadas").style.borderColor = "green";
          document.getElementById("heridas_cicatrizadas_porcent").style.borderColor = "green";
      } else if(HeridasCicatrizadas == ""){
          document.getElementById("heridas_cicatrizadas").style.borderColor = "#e2e4e6";
          document.getElementById("heridas_cicatrizadas_porcent").style.borderColor = "#e2e4e6";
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

      //ManchaRoce
      var ManchaRoce = Number(document.getElementById("manchas_roce").value);
      porcentManchaRoce = ManchaRoce*100/frutos;
      document.getElementById("manchas_roce_porcent").value = porcentManchaRoce.toFixed(2);

      if(ManchaRoce > 0){
          document.getElementById("manchas_roce").style.borderColor = "green";
          document.getElementById("manchas_roce_porcent").style.borderColor = "green";
      } else if(ManchaRoce == ""){
          document.getElementById("manchas_roce").style.borderColor = "#e2e4e6";
          document.getElementById("manchas_roce_porcent").style.borderColor = "#e2e4e6";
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

      //Inking
      var Inking = Number(document.getElementById("inking").value);
      porcentInking = Inking*100/frutos;
      document.getElementById("inking_porcent").value = porcentInking.toFixed(2);

      if(Inking > 0){
          document.getElementById("inking").style.borderColor = "green";
          document.getElementById("inking_porcent").style.borderColor = "green";
      } else if(Inking == ""){
          document.getElementById("inking").style.borderColor = "#e2e4e6";
          document.getElementById("inking_porcent").style.borderColor = "#e2e4e6";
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
      porcentOtrosCalidad = OtrosCalidad * 100 / frutos;
      document.getElementById("otros_calidad_porcent").value = porcentOtrosCalidad.toFixed(2);

      if(OtrosCalidad > 0){
          document.getElementById("otros_calidad").style.borderColor = "green";
          document.getElementById("otros_calidad_porcent").style.borderColor = "green";
      } else if(OtrosCalidad == ""){
          document.getElementById("otros_calidad").style.borderColor = "#e2e4e6";
          document.getElementById("otros_calidad_porcent").style.borderColor = "#e2e4e6";
      }











    //Sumatoria de Calidad
    SumCalidad = porcentFondoVerde+porcentFaltaCubrimiento+porcentHeridasCicatrizadas+porcentManchaRoce+porcentGolpeSol+porcentDeformes+porcentInking+porcentVirosis+porcentOtrosCalidad;

    document.getElementById("sum_calidad").value = SumCalidad.toFixed(2);

    if(SumCalidad > 0){
        document.getElementById("sum_calidad").style.borderColor = "green";
    } else if(SumCalidad == ""){
        document.getElementById("sum_calidad").style.borderColor = "#e2e4e6";
    }




     //--------------------------Defectos de Condición----------------------------//
     //CarozoPartido
     var CarozoPartido = Number(document.getElementById("carozo_partido").value);
     porcentCarozoPartido = CarozoPartido*100/frutos;
     document.getElementById("carozo_partido_porcent").value = porcentCarozoPartido.toFixed(2);

     if(CarozoPartido > 0){
         document.getElementById("carozo_partido").style.borderColor = "green";
         document.getElementById("carozo_partido_porcent").style.borderColor = "green";
     } else if(CarozoPartido == ""){
         document.getElementById("carozo_partido").style.borderColor = "#e2e4e6";
         document.getElementById("carozo_partido_porcent").style.borderColor = "#e2e4e6";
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

     //FrutaElastica
     var FrutaElastica = Number(document.getElementById("fruta_elastica").value);
     porcentFrutaElastica = FrutaElastica*100/frutos;
     document.getElementById("fruta_elastica_porcent").value = porcentFrutaElastica.toFixed(2);

     if(FrutaElastica > 0){
         document.getElementById("fruta_elastica").style.borderColor = "green";
         document.getElementById("fruta_elastica_porcent").style.borderColor = "green";
     } else if(FrutaElastica == ""){
         document.getElementById("fruta_elastica").style.borderColor = "#e2e4e6";
         document.getElementById("fruta_elastica_porcent").style.borderColor = "#e2e4e6";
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

     //PuntaBlanda
     var PuntaBlanda = Number(document.getElementById("punta_blanda").value);
     porcentPuntaBlanda = PuntaBlanda*100/frutos;
     document.getElementById("punta_blanda_porcent").value = porcentPuntaBlanda.toFixed(2);

     if(PuntaBlanda > 0){
         document.getElementById("punta_blanda").style.borderColor = "green";
         document.getElementById("punta_blanda_porcent").style.borderColor = "green";
     } else if(PuntaBlanda == ""){
         document.getElementById("punta_blanda").style.borderColor = "#e2e4e6";
         document.getElementById("punta_blanda_porcent").style.borderColor = "#e2e4e6";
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






    //Sumatoria de Condición
    SumCondicion = porcentCarozoPartido+porcentDeshidratacion+porcentDesgarroPeduncular+porcentFrutaElastica+porcentGrietaCrecimiento+porcentSuturaAbierta+porcentFrutosBlandos+
    porcentMachucones+porcentPuntaBlanda+porcentHeridasAbiertas+porcentDanoInsectos+porcentPudriciones+porcentResiduosQuimicos+porcentPresenciaInsectos+porcentOtrosCondicion;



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
