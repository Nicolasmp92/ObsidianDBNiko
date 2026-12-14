function MuestraRecepcionPeras(){

    //Muestra
    var frutosMuestra = Number(document.getElementById("frutos_muestra").value);



   //--------------------------Defectos de Calidad----------------------------//
    //SobreCalibre
    var SobreCalibre = Number(document.getElementById("sobre_calibre").value);
    porcentSobreCalibre = SobreCalibre*100/frutosMuestra;
    document.getElementById("sobre_calibre_porcent").value = porcentSobreCalibre.toFixed(2);

    if(SobreCalibre > 0){
        document.getElementById("sobre_calibre").style.borderColor = "green";
        document.getElementById("sobre_calibre_porcent").style.borderColor = "green";
    } else if(SobreCalibre == ""){
        document.getElementById("sobre_calibre").style.borderColor = "#e2e4e6";
        document.getElementById("sobre_calibre_porcent").style.borderColor = "#e2e4e6";
    }

    //PreCalibre
    var PreCalibre = Number(document.getElementById("precalibre").value);
    porcentPreCalibre = PreCalibre*100/frutosMuestra;
    document.getElementById("precalibre_porcent").value = porcentPreCalibre.toFixed(2);

    if(PreCalibre > 0){
        document.getElementById("precalibre").style.borderColor = "green";
        document.getElementById("precalibre_porcent").style.borderColor = "green";
    } else if(PreCalibre == ""){
        document.getElementById("precalibre").style.borderColor = "#e2e4e6";
        document.getElementById("precalibre_porcent").style.borderColor = "#e2e4e6";
    }

    //ColorFondoAmarillo
    var ColorFondoAmarillo = Number(document.getElementById("color_fondo_amarillo").value);
    porcentColorFondoAmarillo = ColorFondoAmarillo*100/frutosMuestra;
    document.getElementById("color_fondo_amarillo_porcent").value = porcentColorFondoAmarillo.toFixed(2);

    if(ColorFondoAmarillo > 0){
        document.getElementById("color_fondo_amarillo").style.borderColor = "green";
        document.getElementById("color_fondo_amarillo_porcent").style.borderColor = "green";
    } else if(ColorFondoAmarillo == ""){
        document.getElementById("color_fondo_amarillo").style.borderColor = "#e2e4e6";
        document.getElementById("color_fondo_amarillo_porcent").style.borderColor = "#e2e4e6";
    }

    //DanoGranizo
    var DanoGranizo = Number(document.getElementById("dano_granizo").value);
    porcentDanoGranizo = DanoGranizo*100/frutosMuestra;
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
     porcentDanoHelada = DanoHelada*100/frutosMuestra;
     document.getElementById("dano_helada_porcent").value = porcentDanoHelada.toFixed(2);

     if(DanoHelada > 0){
         document.getElementById("dano_helada").style.borderColor = "green";
         document.getElementById("dano_helada_porcent").style.borderColor = "green";
     } else if(DanoHelada == ""){
         document.getElementById("dano_helada").style.borderColor = "#e2e4e6";
         document.getElementById("dano_helada_porcent").style.borderColor = "#e2e4e6";
     }

     //FaltaColorCubrimiento
     var FaltaColorCubrimiento = Number(document.getElementById("falta_color_cubrimiento").value);
     porcentFaltaColorCubrimiento = FaltaColorCubrimiento*100/frutosMuestra;
     document.getElementById("falta_color_cubrimiento_porcent").value = porcentFaltaColorCubrimiento.toFixed(2);

     if(FaltaColorCubrimiento > 0){
         document.getElementById("falta_color_cubrimiento").style.borderColor = "green";
         document.getElementById("falta_color_cubrimiento_porcent").style.borderColor = "green";
     } else if(FaltaColorCubrimiento == ""){
         document.getElementById("falta_color_cubrimiento").style.borderColor = "#e2e4e6";
         document.getElementById("falta_color_cubrimiento_porcent").style.borderColor = "#e2e4e6";
     }

     //Deformes
     var Deformes = Number(document.getElementById("deformes").value);
     porcentDeformes = Deformes*100/frutosMuestra;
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
     porcentGolpeSol = GolpeSol*100/frutosMuestra;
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
     porcentLitiasis = Litiasis*100/frutosMuestra;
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
     porcentManchas = Manchas*100/frutosMuestra;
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
     porcentRamaleo = Ramaleo*100/frutosMuestra;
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
      porcentRoce = Roce*100/frutosMuestra;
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
      porcentRusset = Russet*100/frutosMuestra;
      document.getElementById("russet_porcent").value = porcentRusset.toFixed(2);

      if(Russet > 0){
          document.getElementById("russet").style.borderColor = "green";
          document.getElementById("russet_porcent").style.borderColor = "green";
      } else if(Russet == ""){
          document.getElementById("russet").style.borderColor = "#e2e4e6";
          document.getElementById("russet_porcent").style.borderColor = "#e2e4e6";
      }


    //ExtraCalidad
    var ExtraCalidad = Number(document.getElementById("extra_calidad").value);
    porcentExtraCalidad = ExtraCalidad*100/frutosMuestra;
    document.getElementById("extra_calidad_porcent").value = porcentExtraCalidad.toFixed(2);

    if(ExtraCalidad > 0){
        document.getElementById("extra_calidad").style.borderColor = "green";
        document.getElementById("extra_calidad_porcent").style.borderColor = "green";
    } else if(ExtraCalidad == ""){
        document.getElementById("extra_calidad").style.borderColor = "#e2e4e6";
        document.getElementById("extra_calidad_porcent").style.borderColor = "#e2e4e6";
    }



    //OtrosCalidad
    var OtrosCalidad = Number(document.getElementById("otros_calidad").value);
    porcentOtrosCalidad = OtrosCalidad*100/frutosMuestra;
    document.getElementById("otros_calidad_porcent").value = porcentOtrosCalidad.toFixed(2);

    if(OtrosCalidad > 0){
        document.getElementById("otros_calidad").style.borderColor = "green";
        document.getElementById("otros_calidad_porcent").style.borderColor = "green";
    } else if(OtrosCalidad == ""){
        document.getElementById("otros_calidad").style.borderColor = "#e2e4e6";
        document.getElementById("otros_calidad_porcent").style.borderColor = "#e2e4e6";
    }


    //SUMATORIAS DE CALIDAD
    //CALIDAD FRUTOS
    var SumCalidad = SobreCalibre+PreCalibre+ColorFondoAmarillo+DanoGranizo+DanoHelada+FaltaColorCubrimiento+Deformes+GolpeSol+Litiasis+Manchas+
    Ramaleo+Roce+Russet+ExtraCalidad+OtrosCalidad;

    document.getElementById("sum_calidad").value = SumCalidad.toFixed(0);

    if(SumCalidad > 0){
        document.getElementById("sum_calidad").style.borderColor = "green";
    } else if(SumCalidad == ""){
        document.getElementById("sum_calidad").style.borderColor = "#e2e4e6";
    }

    //CALIDAD PORCENTAJE
    var SumCalidadPorcent = porcentSobreCalibre+porcentPreCalibre+porcentColorFondoAmarillo+porcentDanoGranizo+porcentDanoHelada+porcentFaltaColorCubrimiento+
    porcentDeformes+porcentGolpeSol+porcentLitiasis+porcentManchas+porcentRamaleo+porcentRoce+porcentRusset+porcentExtraCalidad+porcentOtrosCalidad;


    document.getElementById("sum_calidad_porcent").value = SumCalidadPorcent.toFixed(2);

    if(SumCalidadPorcent > 0){
        document.getElementById("sum_calidad_porcent").style.borderColor = "green";
    } else if(SumCalidadPorcent == ""){
        document.getElementById("sum_calidad_porcent").style.borderColor = "#e2e4e6";
    }


















     //--------------------------Defectos de Condición----------------------------//
   //ChanchitoBlanco
   var ChanchitoBlanco = Number(document.getElementById("chanchito_blanco").value);
   porcentChanchitoBlanco = ChanchitoBlanco*100/frutosMuestra;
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
   porcentDanoPolilla = DanoPolilla*100/frutosMuestra;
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
   porcentDesgarroPeduncular = DesgarroPeduncular*100/frutosMuestra;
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
   porcentDeshidratacion = Deshidratacion*100/frutosMuestra;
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
   porcentEscamas = Escamas*100/frutosMuestra;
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
   porcentGrietaCrecimiento = GrietaCrecimiento*100/frutosMuestra;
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
   porcentHeridaPeduncular = HeridaPeduncular*100/frutosMuestra;
   document.getElementById("herida_peduncular_porcent").value = porcentHeridaPeduncular.toFixed(2);

   if(HeridaPeduncular > 0){
       document.getElementById("herida_peduncular").style.borderColor = "green";
       document.getElementById("herida_peduncular_porcent").style.borderColor = "green";
   } else if(HeridaPeduncular == ""){
       document.getElementById("herida_peduncular").style.borderColor = "#e2e4e6";
       document.getElementById("herida_peduncular_porcent").style.borderColor = "#e2e4e6";
   }

   //HeridaAbierta
   var HeridaAbierta = Number(document.getElementById("herida_abierta").value);
   porcentHeridaAbierta = HeridaAbierta*100/frutosMuestra;
   document.getElementById("herida_abierta_porcent").value = porcentHeridaAbierta.toFixed(2);

   if(HeridaAbierta > 0){
       document.getElementById("herida_abierta").style.borderColor = "green";
       document.getElementById("herida_abierta_porcent").style.borderColor = "green";
   } else if(HeridaAbierta == ""){
       document.getElementById("herida_abierta").style.borderColor = "#e2e4e6";
       document.getElementById("herida_abierta_porcent").style.borderColor = "#e2e4e6";
   }

   //HeridaCicatrizada
   var HeridaCicatrizada = Number(document.getElementById("herida_cicatrizada").value);
   porcentHeridaCicatrizada = HeridaCicatrizada*100/frutosMuestra;
   document.getElementById("herida_cicatrizada_porcent").value = porcentHeridaCicatrizada.toFixed(2);

   if(HeridaCicatrizada > 0){
       document.getElementById("herida_cicatrizada").style.borderColor = "green";
       document.getElementById("herida_cicatrizada_porcent").style.borderColor = "green";
   } else if(HeridaCicatrizada == ""){
       document.getElementById("herida_cicatrizada").style.borderColor = "#e2e4e6";
       document.getElementById("herida_cicatrizada_porcent").style.borderColor = "#e2e4e6";
   }

   //Machucones
   var Machucones = Number(document.getElementById("machucones").value);
   porcentMachucones = Machucones*100/frutosMuestra;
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
   porcentPartiduras = Partiduras*100/frutosMuestra;
   document.getElementById("partiduras_porcent").value = porcentPartiduras.toFixed(2);

   if(Partiduras > 0){
       document.getElementById("partiduras").style.borderColor = "green";
       document.getElementById("partiduras_porcent").style.borderColor = "green";
   } else if(Partiduras == ""){
       document.getElementById("partiduras").style.borderColor = "#e2e4e6";
       document.getElementById("partiduras_porcent").style.borderColor = "#e2e4e6";
   }

   //Pudriciones
   var Pudriciones = Number(document.getElementById("pudriciones").value);
   porcentPudriciones = Pudriciones*100/frutosMuestra;
   document.getElementById("pudriciones_porcent").value = porcentPudriciones.toFixed(2);

   if(Pudriciones > 0){
       document.getElementById("pudriciones").style.borderColor = "green";
       document.getElementById("pudriciones_porcent").style.borderColor = "green";
   } else if(Pudriciones == ""){
       document.getElementById("pudriciones").style.borderColor = "#e2e4e6";
       document.getElementById("pudriciones_porcent").style.borderColor = "#e2e4e6";
   }

   //Quemadurasol
   var Quemadurasol = Number(document.getElementById("quemadura_sol").value);
   porcentQuemadurasol = Quemadurasol*100/frutosMuestra;
   document.getElementById("quemadura_sol_porcent").value = porcentQuemadurasol.toFixed(2);

   if(Quemadurasol > 0){
       document.getElementById("quemadura_sol").style.borderColor = "green";
       document.getElementById("quemadura_sol_porcent").style.borderColor = "green";
   } else if(Quemadurasol == ""){
       document.getElementById("quemadura_sol").style.borderColor = "#e2e4e6";
       document.getElementById("quemadura_sol_porcent").style.borderColor = "#e2e4e6";
   }

   //ResiduosQuimicos
   var ResiduosQuimicos = Number(document.getElementById("residuos_quimicos").value);
   porcentResiduosQuimicos = ResiduosQuimicos*100/frutosMuestra;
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
   porcentSobremadurez = Sobremadurez*100/frutosMuestra;
   document.getElementById("sobremadurez_porcent").value = porcentSobremadurez.toFixed(2);

   if(Sobremadurez > 0){
       document.getElementById("sobremadurez").style.borderColor = "green";
       document.getElementById("sobremadurez_porcent").style.borderColor = "green";
   } else if(Sobremadurez == ""){
       document.getElementById("sobremadurez").style.borderColor = "#e2e4e6";
       document.getElementById("sobremadurez_porcent").style.borderColor = "#e2e4e6";
   }


   //DanoQuimico
   var DanoQuimico = Number(document.getElementById("dano_quimico").value);
   porcentDanoQuimico = DanoQuimico*100/frutosMuestra;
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
   porcentOtrosCondicion = OtrosCondicion*100/frutosMuestra;
   document.getElementById("otros_condicion_porcent").value = porcentOtrosCondicion.toFixed(2);

   if(OtrosCondicion > 0){
       document.getElementById("otros_condicion").style.borderColor = "green";
       document.getElementById("otros_condicion_porcent").style.borderColor = "green";
   } else if(OtrosCondicion == ""){
       document.getElementById("otros_condicion").style.borderColor = "#e2e4e6";
       document.getElementById("otros_condicion_porcent").style.borderColor = "#e2e4e6";
   }


   //ExtraCondicion
   var ExtraCondicion = Number(document.getElementById("extra_condicion").value);
   porcentExtraCondicion = ExtraCondicion*100/frutosMuestra;
   document.getElementById("extra_condicion_porcent").value = porcentExtraCondicion.toFixed(2);

   if(ExtraCondicion > 0){
       document.getElementById("extra_condicion").style.borderColor = "green";
       document.getElementById("extra_condicion_porcent").style.borderColor = "green";
   } else if(ExtraCondicion == ""){
       document.getElementById("extra_condicion").style.borderColor = "#e2e4e6";
       document.getElementById("extra_condicion_porcent").style.borderColor = "#e2e4e6";
   }


    //SUMATORIAS DE CONDICION
    //CONDICION FRUTOS
    var SumCondicion = ChanchitoBlanco+DanoPolilla+DesgarroPeduncular+Deshidratacion+Escamas+GrietaCrecimiento+HeridaPeduncular+HeridaAbierta+HeridaCicatrizada+
    Machucones+Partiduras+Pudriciones+Quemadurasol+ResiduosQuimicos+Sobremadurez+DanoQuimico+OtrosCondicion+ExtraCondicion;

    document.getElementById("sum_condicion").value = SumCondicion.toFixed(0);

    if(SumCondicion > 0){
        document.getElementById("sum_condicion").style.borderColor = "green";
    } else if(SumCondicion == ""){
        document.getElementById("sum_condicion").style.borderColor = "#e2e4e6";
    }

    //CONDICION PORCENTAJE
    var SumCondicionPorcent = porcentChanchitoBlanco+porcentDanoPolilla+porcentDesgarroPeduncular+porcentDeshidratacion+porcentEscamas+porcentGrietaCrecimiento+
    porcentHeridaPeduncular+porcentHeridaAbierta+porcentHeridaCicatrizada+porcentMachucones+porcentPartiduras+porcentPudriciones+porcentQuemadurasol+
    porcentResiduosQuimicos+porcentSobremadurez+porcentDanoQuimico+porcentOtrosCondicion+porcentExtraCondicion;


    document.getElementById("sum_condicion_porcent").value = SumCondicionPorcent.toFixed(2);

    if(SumCondicionPorcent > 0){
        document.getElementById("sum_condicion_porcent").style.borderColor = "green";
    } else if(SumCondicionPorcent == ""){
        document.getElementById("sum_condicion_porcent").style.borderColor = "#e2e4e6";
    }




    //--------------------------COMERCIAL----------------------------//
    var Comercial = SumCalidad+SumCondicion;
    document.getElementById("comercial").value = Comercial.toFixed(0);

    if(Comercial > 0){
        document.getElementById("comercial").style.borderColor = "#f36523";
    } else if(Comercial == ""){
        document.getElementById("comercial").style.borderColor = "#e2e4e6";
    }


    var ComercialPorcent = SumCalidadPorcent+SumCondicionPorcent;
    document.getElementById("comercial_porcent").value = ComercialPorcent.toFixed(2);

    if(ComercialPorcent > 0){
        document.getElementById("comercial_porcent").style.borderColor = "#f36523";
    } else if(ComercialPorcent == ""){
        document.getElementById("comercial_porcent").style.borderColor = "#e2e4e6";
    }





    //--------------------------EXPORTABLE----------------------------//
    var Exportable = frutosMuestra-Comercial;
    document.getElementById("exportable").value = Exportable.toFixed(0);

    if(Exportable > 0){
        document.getElementById("exportable").style.borderColor = "green";
    } else if(Exportable == ""){
        document.getElementById("exportable").style.borderColor = "#e2e4e6";
    }


    var ExportablePorcent = 100-ComercialPorcent;
    document.getElementById("exportable_porcent").value = ExportablePorcent.toFixed(2);

    if(ExportablePorcent > 0){
        document.getElementById("exportable_porcent").style.borderColor = "green";
    } else if(ExportablePorcent == ""){
        document.getElementById("exportable_porcent").style.borderColor = "#e2e4e6";
    }








      //--------------------------CATEGORIAS----------------------------//
      //Categoria_1
      var Categoria_1 = Number(document.getElementById("categoria_1").value);
      porcentCategoria_1 = Categoria_1*100/frutosMuestra;
      document.getElementById("categoria_1_porcent").value = porcentCategoria_1.toFixed(1);

      if(Categoria_1 > 0){
          document.getElementById("categoria_1").style.borderColor = "green";
          document.getElementById("categoria_1_porcent").style.borderColor = "green";
      } else if(Categoria_1 == ""){
          document.getElementById("categoria_1").style.borderColor = "#e2e4e6";
          document.getElementById("categoria_1_porcent").style.borderColor = "#e2e4e6";
      }

      //Categoria_2
      var Categoria_2 = Number(document.getElementById("categoria_2").value);
      porcentCategoria_2 = Categoria_2*100/frutosMuestra;
      document.getElementById("categoria_2_porcent").value = porcentCategoria_2.toFixed(1);

      if(Categoria_2 > 0){
          document.getElementById("categoria_2").style.borderColor = "green";
          document.getElementById("categoria_2_porcent").style.borderColor = "green";
      } else if(Categoria_2 == ""){
          document.getElementById("categoria_2").style.borderColor = "#e2e4e6";
          document.getElementById("categoria_2_porcent").style.borderColor = "#e2e4e6";
      }


      //Categoria_golden
      var Categoria_golden = Number(document.getElementById("categoria_golden").value);
      porcentCategoria_golden = Categoria_golden*100/frutosMuestra;
      document.getElementById("categoria_golden_porcent").value = porcentCategoria_golden.toFixed(1);

      if(Categoria_golden > 0){
          document.getElementById("categoria_golden").style.borderColor = "green";
          document.getElementById("categoria_golden_porcent").style.borderColor = "green";
      } else if(Categoria_golden == ""){
          document.getElementById("categoria_golden").style.borderColor = "#e2e4e6";
          document.getElementById("categoria_golden_porcent").style.borderColor = "#e2e4e6";
      }


       //Categoria_bosc
       var Categoria_bosc = Number(document.getElementById("categoria_bosc").value);
       porcentCategoria_bosc = Categoria_bosc*100/frutosMuestra;
       document.getElementById("categoria_bosc_porcent").value = porcentCategoria_bosc.toFixed(1);

       if(Categoria_bosc > 0){
           document.getElementById("categoria_bosc").style.borderColor = "green";
           document.getElementById("categoria_bosc_porcent").style.borderColor = "green";
       } else if(Categoria_bosc == ""){
           document.getElementById("categoria_bosc").style.borderColor = "#e2e4e6";
           document.getElementById("categoria_bosc_porcent").style.borderColor = "#e2e4e6";
       }




       //TotalDefectos
       var TotalDefectos       = Comercial;
       porcentTotalDefectos    = ComercialPorcent;
       document.getElementById("total_defectos_frutos").value = TotalDefectos.toFixed(0);
       document.getElementById("total_defectos_frutos_porcent").value = porcentTotalDefectos.toFixed(1);

       if(TotalDefectos > 0){
           document.getElementById("total_defectos_frutos").style.borderColor = "green";
           document.getElementById("total_defectos_frutos_porcent").style.borderColor = "green";
       } else if(TotalDefectos == ""){
           document.getElementById("total_defectos_frutos").style.borderColor = "#e2e4e6";
           document.getElementById("total_defectos_frutos_porcent").style.borderColor = "#e2e4e6";
       }


       //SumaTotalesFrutos
       SumaTotalesFrutos = Categoria_1+Categoria_2+TotalDefectos;
       document.getElementById("suma_totales_frutos").value = SumaTotalesFrutos.toFixed(0);

       if(SumaTotalesFrutos > 0){
           document.getElementById("suma_totales_frutos").style.borderColor = "green";
       } else if(SumaTotalesFrutos == ""){
           document.getElementById("suma_totales_frutos").style.borderColor = "#e2e4e6";
       }





        //SumaTotalesPorcentajes
        SumaTotalesPorcentajes = porcentCategoria_1+porcentCategoria_2+porcentCategoria_golden+porcentCategoria_bosc+porcentTotalDefectos;
        document.getElementById("suma_totales_frutos_porcent").value = SumaTotalesPorcentajes.toFixed(1);

        if(SumaTotalesPorcentajes > 0 && SumaTotalesPorcentajes <= 99){
            document.getElementById("suma_totales_frutos").style.borderColor = "orange";
            document.getElementById("suma_totales_frutos_porcent").style.borderColor = "orange";
            document.getElementById("avisoSumaCategorias").innerHTML = '';
        } else if(SumaTotalesPorcentajes >= 99.0001 && SumaTotalesPorcentajes <= 100.9){
             document.getElementById("suma_totales_frutos").style.borderColor = "green";
             document.getElementById("suma_totales_frutos_porcent").style.borderColor = "green";
             document.getElementById("avisoSumaCategorias").innerHTML = '';
        } else if(SumaTotalesPorcentajes == ""){
             document.getElementById("suma_totales_frutos").style.borderColor = "#e2e4e6";
             document.getElementById("suma_totales_frutos_porcent").style.borderColor = "#e2e4e6";
             document.getElementById("avisoSumaCategorias").innerHTML = '';
        } else{
             document.getElementById("suma_totales_frutos").style.borderColor = "red";
             document.getElementById("suma_totales_frutos_porcent").style.borderColor = "red";

             document.getElementById("avisoSumaCategorias").innerHTML = '<h1 class="fs-7 text-danger font-weight-bold mt-5 mb-4">RECOMENDAMOS REVISAR TUS CATEGORIAS, ALGO PODRIA ESTAR MAL</h1>';

        }






}







function ValidarComercial(e){

    var comercialPorcentFinal = Number(document.getElementById("comercial_porcent").value);


    // Verificamos
    if (comercialPorcentFinal > 100) {
        // Si no coinciden mostramos un mensaje

        Swal.fire({
            icon: 'error',
            html: 'Lo sentimos tu porcentaje de <b>comercial</b> no es correcto, recomendamos revisar tu información',
        })

        e.preventDefault();
    } else {

        return true;
    }


}
