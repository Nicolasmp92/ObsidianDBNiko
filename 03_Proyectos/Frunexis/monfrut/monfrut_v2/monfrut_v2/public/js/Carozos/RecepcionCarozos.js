function MuestraRecepcionCarozos(){

    //Muestra
    var frutosMuestra = Number(document.getElementById("frutos_muestra").value);



    //--------------------------Defectos de Calidad----------------------------//
    //FaltaCubrimiento
    var FaltaCubrimiento = Number(document.getElementById("falta_cubrimiento").value);
    porcentFaltaCubrimiento = FaltaCubrimiento*100/frutosMuestra;
    document.getElementById("falta_cubrimiento_porcent").value = porcentFaltaCubrimiento.toFixed(2);

    if(FaltaCubrimiento > 0){
        document.getElementById("falta_cubrimiento").style.borderColor = "green";
        document.getElementById("falta_cubrimiento_porcent").style.borderColor = "green";
    } else if(FaltaCubrimiento == ""){
        document.getElementById("falta_cubrimiento").style.borderColor = "#e2e4e6";
        document.getElementById("falta_cubrimiento_porcent").style.borderColor = "#e2e4e6";
    }

    //FrutosDeformes
    var FrutosDeformes = Number(document.getElementById("deformes").value);
    porcentFrutosDeformes = FrutosDeformes*100/frutosMuestra;
    document.getElementById("deformes_porcent").value = porcentFrutosDeformes.toFixed(2);

    if(FrutosDeformes > 0){
        document.getElementById("deformes").style.borderColor = "green";
        document.getElementById("deformes_porcent").style.borderColor = "green";
    } else if(FrutosDeformes == ""){
        document.getElementById("deformes").style.borderColor = "#e2e4e6";
        document.getElementById("deformes_porcent").style.borderColor = "#e2e4e6";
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

    //Precalibre
    var Precalibre = Number(document.getElementById("precalibre").value);
    porcentPrecalibre = Precalibre*100/frutosMuestra;
    document.getElementById("precalibre_porcent").value = porcentPrecalibre.toFixed(2);

    if(Precalibre > 0){
        document.getElementById("precalibre").style.borderColor = "green";
        document.getElementById("precalibre_porcent").style.borderColor = "green";
    } else if(Precalibre == ""){
        document.getElementById("precalibre").style.borderColor = "#e2e4e6";
        document.getElementById("precalibre_porcent").style.borderColor = "#e2e4e6";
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

    //FondoVerde
    var FondoVerde = Number(document.getElementById("fondo_verde").value);
    porcentFondoVerde = FondoVerde*100/frutosMuestra;
    document.getElementById("fondo_verde_porcent").value = porcentFondoVerde.toFixed(2);

    if(FondoVerde > 0){
        document.getElementById("fondo_verde").style.borderColor = "green";
        document.getElementById("fondo_verde_porcent").style.borderColor = "green";
    } else if(FondoVerde == ""){
        document.getElementById("fondo_verde").style.borderColor = "#e2e4e6";
        document.getElementById("fondo_verde_porcent").style.borderColor = "#e2e4e6";
    }

    //Virosis
    var Virosis = Number(document.getElementById("virosis").value);
    porcentVirosis = Virosis*100/frutosMuestra;
    document.getElementById("virosis_porcent").value = porcentVirosis.toFixed(2);

    if(Virosis > 0){
        document.getElementById("virosis").style.borderColor = "green";
        document.getElementById("virosis_porcent").style.borderColor = "green";
    } else if(Virosis == ""){
        document.getElementById("virosis").style.borderColor = "#e2e4e6";
        document.getElementById("virosis_porcent").style.borderColor = "#e2e4e6";
    }

    //GomaExterna
    var GomaExterna = Number(document.getElementById("goma_externa").value);
    porcentGomaExterna = GomaExterna*100/frutosMuestra;
    document.getElementById("goma_externa_porcent").value = porcentGomaExterna.toFixed(2);

    if(GomaExterna > 0){
        document.getElementById("goma_externa").style.borderColor = "green";
        document.getElementById("goma_externa_porcent").style.borderColor = "green";
    } else if(GomaExterna == ""){
        document.getElementById("goma_externa").style.borderColor = "#e2e4e6";
        document.getElementById("goma_externa_porcent").style.borderColor = "#e2e4e6";
    }

    //Inking
    var Inking = Number(document.getElementById("inking").value);
    porcentInking = Inking*100/frutosMuestra;
    document.getElementById("inking_porcent").value = porcentInking.toFixed(2);

    if(Inking > 0){
        document.getElementById("inking").style.borderColor = "green";
        document.getElementById("inking_porcent").style.borderColor = "green";
    } else if(Inking == ""){
        document.getElementById("inking").style.borderColor = "#e2e4e6";
        document.getElementById("inking_porcent").style.borderColor = "#e2e4e6";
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



    //DescuentoExtra
    var DescuentoExtra = Number(document.getElementById("descuento_extra").value);
    porcentDescuentoExtra = DescuentoExtra*100/frutosMuestra;
    document.getElementById("descuento_extra_porcent").value = porcentDescuentoExtra.toFixed(2);

    if(DescuentoExtra > 0){
        document.getElementById("descuento_extra").style.borderColor = "green";
        document.getElementById("descuento_extra_porcent").style.borderColor = "green";
    } else if(DescuentoExtra == ""){
        document.getElementById("descuento_extra").style.borderColor = "#e2e4e6";
        document.getElementById("descuento_extra_porcent").style.borderColor = "#e2e4e6";
    }


    //SUMATORIAS DE CALIDAD
    //CALIDAD FRUTOS
    var SumCalidad = FaltaCubrimiento+FrutosDeformes+Manchas+GolpeSol+Russet+Precalibre+Roce+FondoVerde+Virosis+GomaExterna+Inking+
    OtrosCalidad+DescuentoExtra;

    document.getElementById("sum_calidad").value = SumCalidad.toFixed(0);

    if(SumCalidad > 0){
        document.getElementById("sum_calidad").style.borderColor = "green";
    } else if(SumCalidad == ""){
        document.getElementById("sum_calidad").style.borderColor = "#e2e4e6";
    }

    //CALIDAD PORCENTAJE
    var SumCalidadPorcent = porcentFaltaCubrimiento+porcentFrutosDeformes+porcentManchas+porcentGolpeSol+porcentRusset+porcentPrecalibre+porcentRoce+porcentFondoVerde+
    porcentVirosis+porcentGomaExterna+porcentInking+porcentRamaleo+porcentOtrosCalidad+porcentDescuentoExtra;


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

     //DanoPolillas
     var DanoPolillas = Number(document.getElementById("dano_polilla").value);
     porcentDanoPolillas = DanoPolillas*100/frutosMuestra;
     document.getElementById("dano_polilla_porcent").value = porcentDanoPolillas.toFixed(2);

     if(DanoPolillas > 0){
         document.getElementById("dano_polilla").style.borderColor = "green";
         document.getElementById("dano_polilla_porcent").style.borderColor = "green";
     } else if(DanoPolillas == ""){
         document.getElementById("dano_polilla").style.borderColor = "#e2e4e6";
         document.getElementById("dano_polilla_porcent").style.borderColor = "#e2e4e6";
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


     //Heridas
     var Heridas = Number(document.getElementById("heridas").value);
     porcentHeridas = Heridas*100/frutosMuestra;
     document.getElementById("heridas_porcent").value = porcentHeridas.toFixed(2);

     if(Heridas > 0){
         document.getElementById("heridas").style.borderColor = "green";
         document.getElementById("heridas_porcent").style.borderColor = "green";
     } else if(Heridas == ""){
         document.getElementById("heridas").style.borderColor = "#e2e4e6";
         document.getElementById("heridas_porcent").style.borderColor = "#e2e4e6";
     }

     //HeridaCicatrizada
     var HeridaCicatrizada = Number(document.getElementById("heridas_cicatrizadas").value);
     porcentHeridaCicatrizada = HeridaCicatrizada*100/frutosMuestra;
     document.getElementById("heridas_cicatrizadas_porcent").value = porcentHeridaCicatrizada.toFixed(2);

     if(HeridaCicatrizada > 0){
         document.getElementById("heridas_cicatrizadas").style.borderColor = "green";
         document.getElementById("heridas_cicatrizadas_porcent").style.borderColor = "green";
     } else if(HeridaCicatrizada == ""){
         document.getElementById("heridas_cicatrizadas").style.borderColor = "#e2e4e6";
         document.getElementById("heridas_cicatrizadas_porcent").style.borderColor = "#e2e4e6";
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

     //Pudriciones
     var Pudriciones = Number(document.getElementById("pudricion").value);
     porcentPudriciones = Pudriciones*100/frutosMuestra;
     document.getElementById("pudricion_porcent").value = porcentPudriciones.toFixed(2);

     if(Pudriciones > 0){
         document.getElementById("pudricion").style.borderColor = "green";
         document.getElementById("pudricion_porcent").style.borderColor = "green";
     } else if(Pudriciones == ""){
         document.getElementById("pudricion").style.borderColor = "#e2e4e6";
         document.getElementById("pudricion_porcent").style.borderColor = "#e2e4e6";
     }

     //ResiduosProductos
     var ResiduosProductos = Number(document.getElementById("residuos_productos").value);
     porcentResiduosProductos = ResiduosProductos*100/frutosMuestra;
     document.getElementById("residuos_productos_porcent").value = porcentResiduosProductos.toFixed(2);

     if(ResiduosProductos > 0){
         document.getElementById("residuos_productos").style.borderColor = "green";
         document.getElementById("residuos_productos_porcent").style.borderColor = "green";
     } else if(ResiduosProductos == ""){
         document.getElementById("residuos_productos").style.borderColor = "#e2e4e6";
         document.getElementById("residuos_productos_porcent").style.borderColor = "#e2e4e6";
     }

     //FrutaBlanda
     var FrutaBlanda = Number(document.getElementById("fruta_blanda").value);
     porcentFrutaBlanda = FrutaBlanda*100/frutosMuestra;
     document.getElementById("fruta_blanda_porcent").value = porcentFrutaBlanda.toFixed(2);

     if(FrutaBlanda > 0){
         document.getElementById("fruta_blanda").style.borderColor = "green";
         document.getElementById("fruta_blanda_porcent").style.borderColor = "green";
     } else if(FrutaBlanda == ""){
         document.getElementById("fruta_blanda").style.borderColor = "#e2e4e6";
         document.getElementById("fruta_blanda_porcent").style.borderColor = "#e2e4e6";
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

     //QuemaduraSol
     var QuemaduraSol = Number(document.getElementById("quemadura_sol").value);
     porcentQuemaduraSol = QuemaduraSol*100/frutosMuestra;
     document.getElementById("quemadura_sol_porcent").value = porcentQuemaduraSol.toFixed(2);

     if(QuemaduraSol > 0){
         document.getElementById("quemadura_sol").style.borderColor = "green";
         document.getElementById("quemadura_sol_porcent").style.borderColor = "green";
     } else if(QuemaduraSol == ""){
         document.getElementById("quemadura_sol").style.borderColor = "#e2e4e6";
         document.getElementById("quemadura_sol_porcent").style.borderColor = "#e2e4e6";
     }

     //CarozoPartido
     var CarozoPartido = Number(document.getElementById("carozo_partido").value);
     porcentCarozoPartido = CarozoPartido*100/frutosMuestra;
     document.getElementById("carozo_partido_porcent").value = porcentCarozoPartido.toFixed(2);

     if(CarozoPartido > 0){
         document.getElementById("carozo_partido").style.borderColor = "green";
         document.getElementById("carozo_partido_porcent").style.borderColor = "green";
     } else if(CarozoPartido == ""){
         document.getElementById("carozo_partido").style.borderColor = "#e2e4e6";
         document.getElementById("carozo_partido_porcent").style.borderColor = "#e2e4e6";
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

     //DanoTrips
     var DanoTrips = Number(document.getElementById("dano_trips").value);
     porcentDanoTrips = DanoTrips*100/frutosMuestra;
     document.getElementById("dano_trips_porcent").value = porcentDanoTrips.toFixed(2);

     if(DanoTrips > 0){
         document.getElementById("dano_trips").style.borderColor = "green";
         document.getElementById("dano_trips_porcent").style.borderColor = "green";
     } else if(DanoTrips == ""){
         document.getElementById("dano_trips").style.borderColor = "#e2e4e6";
         document.getElementById("dano_trips_porcent").style.borderColor = "#e2e4e6";
     }

     //HombrosBlandos
     var HombrosBlandos = Number(document.getElementById("hombros_blandos").value);
     porcentHombrosBlandos = HombrosBlandos*100/frutosMuestra;
     document.getElementById("hombros_blandos_porcent").value = porcentHombrosBlandos.toFixed(2);

     if(HombrosBlandos > 0){
         document.getElementById("hombros_blandos").style.borderColor = "green";
         document.getElementById("hombros_blandos_porcent").style.borderColor = "green";
     } else if(HombrosBlandos == ""){
         document.getElementById("hombros_blandos").style.borderColor = "#e2e4e6";
         document.getElementById("hombros_blandos_porcent").style.borderColor = "#e2e4e6";
     }

     //PuntasBlandas
     var PuntasBlandas = Number(document.getElementById("punta_blanda").value);
     porcentPuntasBlandas = PuntasBlandas*100/frutosMuestra;
     document.getElementById("punta_blanda_porcent").value = porcentPuntasBlandas.toFixed(2);

     if(PuntasBlandas > 0){
         document.getElementById("punta_blanda").style.borderColor = "green";
         document.getElementById("punta_blanda_porcent").style.borderColor = "green";
     } else if(PuntasBlandas == ""){
         document.getElementById("punta_blanda").style.borderColor = "#e2e4e6";
         document.getElementById("punta_blanda_porcent").style.borderColor = "#e2e4e6";
     }

     //SuturasAbiertas
     var SuturasAbiertas = Number(document.getElementById("sutura_abierta").value);
     porcentSuturasAbiertas = SuturasAbiertas*100/frutosMuestra;
     document.getElementById("sutura_abierta_porcent").value = porcentSuturasAbiertas.toFixed(2);

     if(SuturasAbiertas > 0){
         document.getElementById("sutura_abierta").style.borderColor = "green";
         document.getElementById("sutura_abierta_porcent").style.borderColor = "green";
     } else if(SuturasAbiertas == ""){
         document.getElementById("sutura_abierta").style.borderColor = "#e2e4e6";
         document.getElementById("sutura_abierta_porcent").style.borderColor = "#e2e4e6";
     }


    //DanoMecanico
    var DanoMecanico = Number(document.getElementById("dano_mecanico").value);
    porcentDanoMecanico = DanoMecanico*100/frutosMuestra;
    document.getElementById("dano_mecanico_porcent").value = porcentDanoMecanico.toFixed(2);

    if(DanoMecanico > 0){
        document.getElementById("dano_mecanico").style.borderColor = "green";
        document.getElementById("dano_mecanico_porcent").style.borderColor = "green";
    } else if(DanoMecanico == ""){
        document.getElementById("dano_mecanico").style.borderColor = "#e2e4e6";
        document.getElementById("dano_mecanico_porcent").style.borderColor = "#e2e4e6";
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


    //SUMATORIAS DE CONDICION
    //CONDICION FRUTOS
    var SumCondicion = ChanchitoBlanco+DanoPolillas+Deshidratacion+Escamas+Heridas+HeridaCicatrizada+Machucones+Pudriciones+ResiduosProductos+
    FrutaBlanda+DesgarroPeduncular+QuemaduraSol+CarozoPartido+GrietaCrecimiento+DanoTrips+HombrosBlandos+PuntasBlandas+SuturasAbiertas+DanoMecanico+OtrosCondicion;

    document.getElementById("sum_condicion").value = SumCondicion.toFixed(0);

    if(SumCondicion > 0){
        document.getElementById("sum_condicion").style.borderColor = "green";
    } else if(SumCondicion == ""){
        document.getElementById("sum_condicion").style.borderColor = "#e2e4e6";
    }

    //CONDICION PORCENTAJE
    var SumCondicionPorcent = porcentChanchitoBlanco+porcentDanoPolillas+porcentDeshidratacion+porcentEscamas+porcentHeridas+porcentHeridaCicatrizada+
    porcentMachucones+porcentPudriciones+porcentResiduosProductos+porcentFrutaBlanda+porcentDesgarroPeduncular+porcentQuemaduraSol+porcentCarozoPartido+
    porcentGrietaCrecimiento+porcentDanoTrips+porcentHombrosBlandos+porcentPuntasBlandas+porcentSuturasAbiertas+porcentDanoMecanico+porcentOtrosCondicion;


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
