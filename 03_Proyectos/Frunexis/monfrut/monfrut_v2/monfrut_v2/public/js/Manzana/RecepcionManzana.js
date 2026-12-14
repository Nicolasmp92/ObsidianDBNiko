function MuestraRecepcionManzana(){

    //Peso de Muestra
    var frutosMuestra = Number(document.getElementById("frutos_muestra").value);



    //--------------------------Defectos de Calidad----------------------------//
    //Coloración Blanca
    var ColoracionBlanca = Number(document.getElementById("coloracion_blanca").value);
    porcentColoracionBlanca = ColoracionBlanca*100/frutosMuestra;
    document.getElementById("coloracion_blanca_porcent").value = porcentColoracionBlanca.toFixed(2);

    if(ColoracionBlanca > 0){
        document.getElementById("coloracion_blanca").style.borderColor = "green";
        document.getElementById("coloracion_blanca_porcent").style.borderColor = "green";
    } else if(ColoracionBlanca == ""){
        document.getElementById("coloracion_blanca").style.borderColor = "#e2e4e6";
        document.getElementById("coloracion_blanca_porcent").style.borderColor = "#e2e4e6";
    }

    //Coloración Blanca
    var ColoracionRojiza = Number(document.getElementById("coloracion_rojiza").value);
    porcentColoracionRojiza = ColoracionRojiza*100/frutosMuestra;
    document.getElementById("coloracion_rojiza_porcent").value = porcentColoracionRojiza.toFixed(2);

    if(ColoracionRojiza > 0){
        document.getElementById("coloracion_rojiza").style.borderColor = "green";
        document.getElementById("coloracion_rojiza_porcent").style.borderColor = "green";
    } else if(ColoracionRojiza == ""){
        document.getElementById("coloracion_rojiza").style.borderColor = "#e2e4e6";
        document.getElementById("coloracion_rojiza_porcent").style.borderColor = "#e2e4e6";
    }

    //Corcho
    var Corcho = Number(document.getElementById("corcho").value);
    porcentCorcho = Corcho*100/frutosMuestra;
    document.getElementById("corcho_porcent").value = porcentCorcho.toFixed(2);

    if(Corcho > 0){
        document.getElementById("corcho").style.borderColor = "green";
        document.getElementById("corcho_porcent").style.borderColor = "green";
    } else if(Corcho == ""){
        document.getElementById("corcho").style.borderColor = "#e2e4e6";
        document.getElementById("corcho_porcent").style.borderColor = "#e2e4e6";
    }

    //Daño Granizo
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

    //Daño Helada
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

    //Falta Color
    var FaltaColor = Number(document.getElementById("falta_color").value);
    porcentFaltaColor = FaltaColor*100/frutosMuestra;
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
    porcentDeformes = Deformes*100/frutosMuestra;
    document.getElementById("deformes_porcent").value = porcentDeformes.toFixed(2);

    if(Deformes > 0){
        document.getElementById("deformes").style.borderColor = "green";
        document.getElementById("deformes_porcent").style.borderColor = "green";
    } else if(Deformes == ""){
        document.getElementById("deformes").style.borderColor = "#e2e4e6";
        document.getElementById("deformes_porcent").style.borderColor = "#e2e4e6";
    }

    //GolpeSolSevero
    var GolpeSolSevero = Number(document.getElementById("golpe_sol_severo").value);
    porcentGolpeSolSevero = GolpeSolSevero*100/frutosMuestra;
    document.getElementById("golpe_sol_severo_porcent").value = porcentGolpeSolSevero.toFixed(2);

    if(GolpeSolSevero > 0){
        document.getElementById("golpe_sol_severo").style.borderColor = "green";
        document.getElementById("golpe_sol_severo_porcent").style.borderColor = "green";
    } else if(GolpeSolSevero == ""){
        document.getElementById("golpe_sol_severo").style.borderColor = "#e2e4e6";
        document.getElementById("golpe_sol_severo_porcent").style.borderColor = "#e2e4e6";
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

    //Infiltración
    var Infiltracion = Number(document.getElementById("infiltracion").value);
    porcentInfiltracion = Infiltracion*100/frutosMuestra;
    document.getElementById("infiltracion_porcent").value = porcentInfiltracion.toFixed(2);

    if(Infiltracion > 0){
        document.getElementById("infiltracion").style.borderColor = "green";
        document.getElementById("infiltracion_porcent").style.borderColor = "green";
    } else if(Infiltracion == ""){
        document.getElementById("infiltracion").style.borderColor = "#e2e4e6";
        document.getElementById("infiltracion_porcent").style.borderColor = "#e2e4e6";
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

    //Russet Peduncular
    var RussetPeduncular = Number(document.getElementById("russet_peduncular").value);
    porcentRussetPeduncular = RussetPeduncular*100/frutosMuestra;
    document.getElementById("russet_peduncular_porcent").value = porcentRussetPeduncular.toFixed(2);

    if(RussetPeduncular > 0){
        document.getElementById("russet_peduncular").style.borderColor = "green";
        document.getElementById("russet_peduncular_porcent").style.borderColor = "green";
    } else if(RussetPeduncular == ""){
        document.getElementById("russet_peduncular").style.borderColor = "#e2e4e6";
        document.getElementById("russet_peduncular_porcent").style.borderColor = "#e2e4e6";
    }

    //Russet Superficial
    var RussetSuperficial = Number(document.getElementById("russet_superficial").value);
    porcentRussetSuperficial = RussetSuperficial*100/frutosMuestra;
    document.getElementById("russet_superficial_porcent").value = porcentRussetSuperficial.toFixed(2);

    if(RussetSuperficial > 0){
        document.getElementById("russet_superficial").style.borderColor = "green";
        document.getElementById("russet_superficial_porcent").style.borderColor = "green";
    } else if(RussetSuperficial == ""){
        document.getElementById("russet_superficial").style.borderColor = "#e2e4e6";
        document.getElementById("russet_superficial_porcent").style.borderColor = "#e2e4e6";
    }

    //Venturia
    var Venturia = Number(document.getElementById("venturia").value);
    porcentVenturia = Venturia*100/frutosMuestra;
    document.getElementById("venturia_porcent").value = porcentVenturia.toFixed(2);

    if(Venturia > 0){
        document.getElementById("venturia").style.borderColor = "green";
        document.getElementById("venturia_porcent").style.borderColor = "green";
    } else if(Venturia == ""){
        document.getElementById("venturia").style.borderColor = "#e2e4e6";
        document.getElementById("venturia_porcent").style.borderColor = "#e2e4e6";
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



    //Sumatoria de Calidad
    SumCalidad = porcentColoracionBlanca+porcentColoracionRojiza+porcentCorcho+porcentDanoGranizo+porcentDanoHelada+porcentFaltaColor+porcentDeformes+porcentGolpeSol+
    porcentInfiltracion+porcentManchas+porcentPrecalibre+porcentRamaleo+porcentRoce+porcentRussetPeduncular+porcentRussetSuperficial+porcentVenturia+
    porcentOtrosCalidad+porcentGolpeSolSevero;

    document.getElementById("sum_calidad").value = SumCalidad.toFixed(2);

    if(SumCalidad > 0){
        document.getElementById("sum_calidad").style.borderColor = "green";
    } else if(SumCalidad == ""){
        document.getElementById("sum_calidad").style.borderColor = "#e2e4e6";
    }



















     //--------------------------Defectos de Condición----------------------------//
    //Bitter Pit
    var BitterPit = Number(document.getElementById("bitter_pit").value);
    porcentBitterPit = BitterPit*100/frutosMuestra;
    document.getElementById("bitter_pit_porcent").value = porcentBitterPit.toFixed(2);

    if(BitterPit > 0){
        document.getElementById("bitter_pit").style.borderColor = "green";
        document.getElementById("bitter_pit_porcent").style.borderColor = "green";
    } else if(BitterPit == ""){
        document.getElementById("bitter_pit").style.borderColor = "#e2e4e6";
        document.getElementById("bitter_pit_porcent").style.borderColor = "#e2e4e6";
    }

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

    //Corazon Acuoso
    var CorazonAcuoso = Number(document.getElementById("corazon_acuoso").value);
    porcentCorazonAcuoso = CorazonAcuoso*100/frutosMuestra;
    document.getElementById("corazon_acuoso_porcent").value = porcentCorazonAcuoso.toFixed(2);

    if(CorazonAcuoso > 0){
        document.getElementById("corazon_acuoso").style.borderColor = "green";
        document.getElementById("corazon_acuoso_porcent").style.borderColor = "green";
    } else if(CorazonAcuoso == ""){
        document.getElementById("corazon_acuoso").style.borderColor = "#e2e4e6";
        document.getElementById("corazon_acuoso_porcent").style.borderColor = "#e2e4e6";
    }

    //Corazon Mohoso
    var CorazonMohoso = Number(document.getElementById("corazon_mohoso").value);
    porcentCorazonMohoso = CorazonMohoso*100/frutosMuestra;
    document.getElementById("corazon_mohoso_porcent").value = porcentCorazonMohoso.toFixed(2);

    if(CorazonMohoso > 0){
        document.getElementById("corazon_mohoso").style.borderColor = "green";
        document.getElementById("corazon_mohoso_porcent").style.borderColor = "green";
    } else if(CorazonMohoso == ""){
        document.getElementById("corazon_mohoso").style.borderColor = "#e2e4e6";
        document.getElementById("corazon_mohoso_porcent").style.borderColor = "#e2e4e6";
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
    var Deshidratacion = Number(document.getElementById("deshidratacion_fruto").value);
    porcentDeshidratacion = Deshidratacion*100/frutosMuestra;
    document.getElementById("deshidratacion_fruto_porcent").value = porcentDeshidratacion.toFixed(2);

    if(Deshidratacion > 0){
        document.getElementById("deshidratacion_fruto").style.borderColor = "green";
        document.getElementById("deshidratacion_fruto_porcent").style.borderColor = "green";
    } else if(Deshidratacion == ""){
        document.getElementById("deshidratacion_fruto").style.borderColor = "#e2e4e6";
        document.getElementById("deshidratacion_fruto_porcent").style.borderColor = "#e2e4e6";
    }

    //Escaldado Superficial
    var EscaldadoSuperficial = Number(document.getElementById("escaldado_superficial").value);
    porcentEscaldadoSuperficial = EscaldadoSuperficial*100/frutosMuestra;
    document.getElementById("escaldado_superficial_porcent").value = porcentEscaldadoSuperficial.toFixed(2);

    if(EscaldadoSuperficial > 0){
        document.getElementById("escaldado_superficial").style.borderColor = "green";
        document.getElementById("escaldado_superficial_porcent").style.borderColor = "green";
    } else if(EscaldadoSuperficial == ""){
        document.getElementById("escaldado_superficial").style.borderColor = "#e2e4e6";
        document.getElementById("escaldado_superficial_porcent").style.borderColor = "#e2e4e6";
    }

    //EscamaSanJose
    var EscamaSanJose = Number(document.getElementById("escama_san_jose").value);
    porcentEscamaSanJose = EscamaSanJose*100/frutosMuestra;
    document.getElementById("escama_san_jose_porcent").value = porcentEscamaSanJose.toFixed(2);

    if(EscamaSanJose > 0){
        document.getElementById("escama_san_jose").style.borderColor = "green";
        document.getElementById("escama_san_jose_porcent").style.borderColor = "green";
    } else if(EscamaSanJose == ""){
        document.getElementById("escama_san_jose").style.borderColor = "#e2e4e6";
        document.getElementById("escama_san_jose_porcent").style.borderColor = "#e2e4e6";
    }

    //Grietas Checking
    var GrietasChecking = Number(document.getElementById("grietas_checking").value);
    porcentGrietasChecking = GrietasChecking*100/frutosMuestra;
    document.getElementById("grietas_checking_porcent").value = porcentGrietasChecking.toFixed(2);

    if(GrietasChecking > 0){
        document.getElementById("grietas_checking").style.borderColor = "green";
        document.getElementById("grietas_checking_porcent").style.borderColor = "green";
    } else if(GrietasChecking == ""){
        document.getElementById("grietas_checking").style.borderColor = "#e2e4e6";
        document.getElementById("grietas_checking_porcent").style.borderColor = "#e2e4e6";
    }

    //Grietas Cracking
    var GrietasCracking = Number(document.getElementById("grietas_cracking").value);
    porcentGrietasCracking = GrietasCracking*100/frutosMuestra;
    document.getElementById("grietas_cracking_porcent").value = porcentGrietasCracking.toFixed(2);

    if(GrietasCracking > 0){
        document.getElementById("grietas_cracking").style.borderColor = "green";
        document.getElementById("grietas_cracking_porcent").style.borderColor = "green";
    } else if(GrietasCracking == ""){
        document.getElementById("grietas_cracking").style.borderColor = "#e2e4e6";
        document.getElementById("grietas_cracking_porcent").style.borderColor = "#e2e4e6";
    }

    //Grietas Flecking
    var GrietasFlecking = Number(document.getElementById("grietas_flecking").value);
    porcentGrietasFlecking = GrietasFlecking*100/frutosMuestra;
    document.getElementById("grietas_flecking_porcent").value = porcentGrietasFlecking.toFixed(2);

    if(GrietasFlecking > 0){
        document.getElementById("grietas_flecking").style.borderColor = "green";
        document.getElementById("grietas_flecking_porcent").style.borderColor = "green";
    } else if(GrietasFlecking == ""){
        document.getElementById("grietas_flecking").style.borderColor = "#e2e4e6";
        document.getElementById("grietas_flecking_porcent").style.borderColor = "#e2e4e6";
    }

    //Herida Peduncular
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
    var Machucones = Number(document.getElementById("machucon").value);
    porcentMachucones = Machucones*100/frutosMuestra;
    document.getElementById("machucon_porcent").value = porcentMachucones.toFixed(2);

    if(Machucones > 0){
        document.getElementById("machucon").style.borderColor = "green";
        document.getElementById("machucon_porcent").style.borderColor = "green";
    } else if(Machucones == ""){
        document.getElementById("machucon").style.borderColor = "#e2e4e6";
        document.getElementById("machucon_porcent").style.borderColor = "#e2e4e6";
    }

    //Lenticelosis
    var Lenticelosis = Number(document.getElementById("lenticelosis").value);
    porcentLenticelosis = Lenticelosis*100/frutosMuestra;
    document.getElementById("lenticelosis_porcent").value = porcentLenticelosis.toFixed(2);

    if(Lenticelosis > 0){
        document.getElementById("lenticelosis").style.borderColor = "green";
        document.getElementById("lenticelosis_porcent").style.borderColor = "green";
    } else if(Lenticelosis == ""){
        document.getElementById("lenticelosis").style.borderColor = "#e2e4e6";
        document.getElementById("lenticelosis_porcent").style.borderColor = "#e2e4e6";
    }

    //Pardeamiento Interno
    var PardeamientoInterno = Number(document.getElementById("pardeamiento_interno").value);
    porcentPardeamientoInterno = PardeamientoInterno*100/frutosMuestra;
    document.getElementById("pardeamiento_interno_porcent").value = porcentPardeamientoInterno.toFixed(2);

    if(PardeamientoInterno > 0){
        document.getElementById("pardeamiento_interno").style.borderColor = "green";
        document.getElementById("pardeamiento_interno_porcent").style.borderColor = "green";
    } else if(PardeamientoInterno == ""){
        document.getElementById("pardeamiento_interno").style.borderColor = "#e2e4e6";
        document.getElementById("pardeamiento_interno_porcent").style.borderColor = "#e2e4e6";
    }

    //Partidura Peduncular
    var PartiduraPeduncular = Number(document.getElementById("partidura_peduncular").value);
    porcentPartiduraPeduncular = PartiduraPeduncular*100/frutosMuestra;
    document.getElementById("partidura_peduncular_porcent").value = porcentPartiduraPeduncular.toFixed(2);

    if(PartiduraPeduncular > 0){
        document.getElementById("partidura_peduncular").style.borderColor = "green";
        document.getElementById("partidura_peduncular_porcent").style.borderColor = "green";
    } else if(PartiduraPeduncular == ""){
        document.getElementById("partidura_peduncular").style.borderColor = "#e2e4e6";
        document.getElementById("partidura_peduncular_porcent").style.borderColor = "#e2e4e6";
    }

    //Pudricion
    var Pudricion = Number(document.getElementById("pudriciones").value);
    porcentPudricion = Pudricion*100/frutosMuestra;
    document.getElementById("pudriciones_porcent").value = porcentPudricion.toFixed(2);

    if(Pudricion > 0){
        document.getElementById("pudriciones").style.borderColor = "green";
        document.getElementById("pudriciones_porcent").style.borderColor = "green";
    } else if(Pudricion == ""){
        document.getElementById("pudriciones").style.borderColor = "#e2e4e6";
        document.getElementById("pudriciones_porcent").style.borderColor = "#e2e4e6";
    }

    //PulgonLanigero
    var PulgonLanigero = Number(document.getElementById("pulgon_lanigero").value);
    porcentPulgonLanigero = PulgonLanigero*100/frutosMuestra;
    document.getElementById("pulgon_lanigero_porcent").value = porcentPulgonLanigero.toFixed(2);

    if(PulgonLanigero > 0){
        document.getElementById("pulgon_lanigero").style.borderColor = "green";
        document.getElementById("pulgon_lanigero_porcent").style.borderColor = "green";
    } else if(PulgonLanigero == ""){
        document.getElementById("pulgon_lanigero").style.borderColor = "#e2e4e6";
        document.getElementById("pulgon_lanigero_porcent").style.borderColor = "#e2e4e6";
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

    //Residuos
    var Residuos = Number(document.getElementById("residuos_quimicos").value);
    porcentResiduos = Residuos*100/frutosMuestra;
    document.getElementById("residuos_quimicos_porcent").value = porcentResiduos.toFixed(2);

    if(Residuos > 0){
        document.getElementById("residuos_quimicos").style.borderColor = "green";
        document.getElementById("residuos_quimicos_porcent").style.borderColor = "green";
    } else if(Residuos == ""){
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

    //DanoTijeras
    var DanoTijeras = Number(document.getElementById("dano_tijera").value);
    porcentDanoTijeras = DanoTijeras*100/frutosMuestra;
    document.getElementById("dano_tijera_porcent").value = porcentDanoTijeras.toFixed(2);

    if(DanoTijeras > 0){
        document.getElementById("dano_tijera").style.borderColor = "green";
        document.getElementById("dano_tijera_porcent").style.borderColor = "green";
    } else if(DanoTijeras == ""){
        document.getElementById("dano_tijera").style.borderColor = "#e2e4e6";
        document.getElementById("dano_tijera_porcent").style.borderColor = "#e2e4e6";
    }


    //PartiduraCalicinal
    var PartiduraCalicinal = Number(document.getElementById("partidura_calicinal").value);
    porcentPartiduraCalicinal = PartiduraCalicinal*100/frutosMuestra;
    document.getElementById("partidura_calicinal_porcent").value = porcentPartiduraCalicinal.toFixed(2);

    if(PartiduraCalicinal > 0){
        document.getElementById("partidura_calicinal").style.borderColor = "green";
        document.getElementById("partidura_calicinal_porcent").style.borderColor = "green";
    } else if(PartiduraCalicinal == ""){
        document.getElementById("partidura_calicinal").style.borderColor = "#e2e4e6";
        document.getElementById("partidura_calicinal_porcent").style.borderColor = "#e2e4e6";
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


    //Sumatoria de Condición
    SumCondicion = porcentBitterPit+porcentChanchitoBlanco+porcentCorazonAcuoso+porcentCorazonMohoso+porcentDanoPolillas+porcentDesgarroPeduncular+
    porcentDeshidratacion+porcentEscaldadoSuperficial+porcentEscamaSanJose+porcentGrietasCracking+porcentGrietasFlecking+porcentHeridaPeduncular+
    porcentHeridaAbierta+porcentMachucones+porcentLenticelosis+porcentPardeamientoInterno+porcentPartiduraPeduncular+porcentPulgonLanigero+
    porcentResiduos+porcentSobremadurez+porcentDanoTijeras+porcentPartiduraCalicinal+porcentOtrosCondicion+porcentHeridaCicatrizada+porcentQuemaduraSol+
    porcentPudricion+porcentGrietasChecking;

    document.getElementById("sum_condicion").value = SumCondicion.toFixed(2);

    if(SumCondicion > 0){
        document.getElementById("sum_condicion").style.borderColor = "green";
    } else if(SumCondicion == ""){
        document.getElementById("sum_condicion").style.borderColor = "#e2e4e6";
    }





    //--------------------------Exportable Comercial----------------------------//
    ComercialPorcent = SumCalidad+SumCondicion;
    document.getElementById("comercial").value = ComercialPorcent.toFixed(2);

    if(ComercialPorcent > 0){
        document.getElementById("comercial").style.borderColor = "#f36523";
    } else if(ComercialPorcent == ""){
        document.getElementById("comercial").style.borderColor = "#e2e4e6";
    }

    ExportPorcent = 100-ComercialPorcent;
    document.getElementById("exportable").value = ExportPorcent.toFixed(2);

    if(ExportPorcent > 0){
        document.getElementById("exportable").style.borderColor = "green";
    } else if(ExportPorcent == ""){
        document.getElementById("exportable").style.borderColor = "#e2e4e6";
    }








      //--------------------------CATEGORIAS----------------------------//
      //Choice
      var Choice = Number(document.getElementById("choice").value);
      porcentChoice = Choice*100/frutosMuestra;
      document.getElementById("choice_porcent").value = porcentChoice.toFixed(1);

      if(Choice > 0){
          document.getElementById("choice").style.borderColor = "green";
          document.getElementById("choice_porcent").style.borderColor = "green";
      } else if(Choice == ""){
          document.getElementById("choice").style.borderColor = "#e2e4e6";
          document.getElementById("choice_porcent").style.borderColor = "#e2e4e6";
      }

      //Fancy
      var Fancy = Number(document.getElementById("fancy").value);
      porcentFancy = Fancy*100/frutosMuestra;
      document.getElementById("fancy_porcent").value = porcentFancy.toFixed(1);

      if(Fancy > 0){
          document.getElementById("fancy").style.borderColor = "green";
          document.getElementById("fancy_porcent").style.borderColor = "green";
      } else if(Fancy == ""){
          document.getElementById("fancy").style.borderColor = "#e2e4e6";
          document.getElementById("fancy_porcent").style.borderColor = "#e2e4e6";
      }

      //ExtraFancy
      var ExtraFancy = Number(document.getElementById("extra_fancy").value);
      porcentExtraFancy = ExtraFancy*100/frutosMuestra;
      document.getElementById("extra_fancy_porcent").value = porcentExtraFancy.toFixed(1);

      if(ExtraFancy > 0){
          document.getElementById("extra_fancy").style.borderColor = "green";
          document.getElementById("extra_fancy_porcent").style.borderColor = "green";
      } else if(ExtraFancy == ""){
          document.getElementById("extra_fancy").style.borderColor = "#e2e4e6";
          document.getElementById("extra_fancy_porcent").style.borderColor = "#e2e4e6";
      }

      //Premium
      var Premium = Number(document.getElementById("premium").value);
      porcentPremium = Premium*100/frutosMuestra;
      document.getElementById("premium_porcent").value = porcentPremium.toFixed(1);

      if(Premium > 0){
          document.getElementById("premium").style.borderColor = "green";
          document.getElementById("premium_porcent").style.borderColor = "green";
      } else if(Premium == ""){
          document.getElementById("premium").style.borderColor = "#e2e4e6";
          document.getElementById("premium_porcent").style.borderColor = "#e2e4e6";
      }

      //CrippsPink
      var CrippsPink = Number(document.getElementById("cripps_pink").value);
      porcentCrippsPink = CrippsPink*100/frutosMuestra;
      document.getElementById("cripps_pink_porcent").value = porcentCrippsPink.toFixed(1);

      if(CrippsPink > 0){
          document.getElementById("cripps_pink").style.borderColor = "green";
          document.getElementById("cripps_pink_porcent").style.borderColor = "green";
      } else if(CrippsPink == ""){
          document.getElementById("cripps_pink").style.borderColor = "#e2e4e6";
          document.getElementById("cripps_pink_porcent").style.borderColor = "#e2e4e6";
      }

      //PinkLady
      var PinkLady = Number(document.getElementById("pink_lady").value);
      porcentPinkLady = PinkLady*100/frutosMuestra;
      document.getElementById("pink_lady_porcent").value = porcentPinkLady.toFixed(1);

      if(PinkLady > 0){
          document.getElementById("pink_lady").style.borderColor = "green";
          document.getElementById("pink_lady_porcent").style.borderColor = "green";
      } else if(PinkLady == ""){
          document.getElementById("pink_lady").style.borderColor = "#e2e4e6";
          document.getElementById("pink_lady_porcent").style.borderColor = "#e2e4e6";
      }





      //SumaTotalesPorcentajes
      SumaTotalesPorcentajes = porcentChoice+porcentFancy+porcentExtraFancy+porcentPremium+porcentCrippsPink+porcentPinkLady;
      document.getElementById("totales_categoria_porcent").value = SumaTotalesPorcentajes.toFixed(1);



      if(SumaTotalesPorcentajes > 0){
          document.getElementById("totales_categoria_porcent").style.borderColor = "green";
      } else if(SumaTotalesPorcentajes == ""){
          document.getElementById("totales_categoria_porcent").style.borderColor = "#de5c1c";
      } else if(SumaTotalesPorcentajes == 0){
          document.getElementById("totales_categoria_porcent").style.borderColor = "#de5c1c";
      }



       //SumaTotalesFrutos
       SumaTotalesFrutos = Choice+Fancy+ExtraFancy+Premium+CrippsPink+PinkLady;
       document.getElementById("totales_categoria").value = SumaTotalesFrutos.toFixed(0);

       if(SumaTotalesFrutos > 0){
           document.getElementById("totales_categoria").style.borderColor = "green";
       } else if(SumaTotalesFrutos == ""){
           document.getElementById("totales_categoria").style.borderColor = "#de5c1c";
       } else if(SumaTotalesFrutos == 0){
           document.getElementById("totales_categoria").style.borderColor = "#de5c1c";
       }














}
