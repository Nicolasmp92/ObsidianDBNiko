function MuestraProcesosManzanas() {

    //Cantidad de Frutos
    var frutos = Number(document.getElementById("numero_frutos").value);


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


    //ColorBlanca
    var ColorBlanca = Number(document.getElementById("coloracion_blanca").value);
    porcentColorBlanca = ColorBlanca*100/frutos;
    document.getElementById("coloracion_blanca_porcent").value = porcentColorBlanca.toFixed(2);

    if(ColorBlanca > 0){
        document.getElementById("coloracion_blanca").style.borderColor = "green";
        document.getElementById("coloracion_blanca_porcent").style.borderColor = "green";
    } else if(ColorBlanca == ""){
        document.getElementById("coloracion_blanca").style.borderColor = "#e2e4e6";
        document.getElementById("coloracion_blanca_porcent").style.borderColor = "#e2e4e6";
    }

    //ColorRojiza
    var ColorRojiza = Number(document.getElementById("coloracion_rojiza").value);
    porcentColorRojiza = ColorRojiza*100/frutos;
    document.getElementById("coloracion_rojiza_porcent").value = porcentColorRojiza.toFixed(2);

    if(ColorRojiza > 0){
        document.getElementById("coloracion_rojiza").style.borderColor = "green";
        document.getElementById("coloracion_rojiza_porcent").style.borderColor = "green";
    } else if(ColorRojiza == ""){
        document.getElementById("coloracion_rojiza").style.borderColor = "#e2e4e6";
        document.getElementById("coloracion_rojiza_porcent").style.borderColor = "#e2e4e6";
    }

    //Corcho
    var Corcho = Number(document.getElementById("corcho").value);
    porcentCorcho = Corcho*100/frutos;
    document.getElementById("corcho_porcent").value = porcentCorcho.toFixed(2);

    if(Corcho > 0){
        document.getElementById("corcho").style.borderColor = "green";
        document.getElementById("corcho_porcent").style.borderColor = "green";
    } else if(Corcho == ""){
        document.getElementById("corcho").style.borderColor = "#e2e4e6";
        document.getElementById("corcho_porcent").style.borderColor = "#e2e4e6";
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
    var FaltaCubrimiento = Number(document.getElementById("falta_color").value);
    porcentFaltaCubrimiento = FaltaCubrimiento*100/frutos;
    document.getElementById("falta_color_porcent").value = porcentFaltaCubrimiento.toFixed(2);

    if(FaltaCubrimiento > 0){
        document.getElementById("falta_color").style.borderColor = "green";
        document.getElementById("falta_color_porcent").style.borderColor = "green";
    } else if(FaltaCubrimiento == ""){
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

    //Infiltracion
    var Infiltracion = Number(document.getElementById("infiltracion").value);
    porcentInfiltracion = Infiltracion*100/frutos;
    document.getElementById("infiltracion_porcent").value = porcentInfiltracion.toFixed(2);

    if(Infiltracion > 0){
        document.getElementById("infiltracion").style.borderColor = "green";
        document.getElementById("infiltracion_porcent").style.borderColor = "green";
    } else if(Infiltracion == ""){
        document.getElementById("infiltracion").style.borderColor = "#e2e4e6";
        document.getElementById("infiltracion_porcent").style.borderColor = "#e2e4e6";
    }

    //Mancha
    var Mancha = Number(document.getElementById("manchas").value);
    porcentMancha = Mancha*100/frutos;
    document.getElementById("manchas_porcent").value = porcentMancha.toFixed(2);

    if(Mancha > 0){
        document.getElementById("manchas").style.borderColor = "green";
        document.getElementById("manchas_porcent").style.borderColor = "green";
    } else if(Mancha == ""){
        document.getElementById("manchas").style.borderColor = "#e2e4e6";
        document.getElementById("manchas_porcent").style.borderColor = "#e2e4e6";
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

    //RussetPeduncular
    var RussetPeduncular = Number(document.getElementById("russet_peduncular").value);
    porcentRussetPeduncular = RussetPeduncular*100/frutos;
    document.getElementById("russet_peduncular_porcent").value = porcentRussetPeduncular.toFixed(2);

    if(RussetPeduncular > 0){
        document.getElementById("russet_peduncular").style.borderColor = "green";
        document.getElementById("russet_peduncular_porcent").style.borderColor = "green";
    } else if(RussetPeduncular == ""){
        document.getElementById("russet_peduncular").style.borderColor = "#e2e4e6";
        document.getElementById("russet_peduncular_porcent").style.borderColor = "#e2e4e6";
    }

    //RussetSuperficial
    var RussetSuperficial = Number(document.getElementById("russet_superficial").value);
    porcentRussetSuperficial = RussetSuperficial*100/frutos;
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
    porcentVenturia = Venturia*100/frutos;
    document.getElementById("venturia_porcent").value = porcentVenturia.toFixed(2);

    if(Venturia > 0){
        document.getElementById("venturia").style.borderColor = "green";
        document.getElementById("venturia_porcent").style.borderColor = "green";
    } else if(Venturia == ""){
        document.getElementById("venturia").style.borderColor = "#e2e4e6";
        document.getElementById("venturia_porcent").style.borderColor = "#e2e4e6";
    }

    //CruceCategoria
    var CruceCategoria = Number(document.getElementById("cruce_categoria").value);
    porcentCruceCategoria = CruceCategoria*100/frutos;
    document.getElementById("cruce_categoria_porcent").value = porcentCruceCategoria.toFixed(2);

    if(CruceCategoria > 0){
        document.getElementById("cruce_categoria").style.borderColor = "green";
        document.getElementById("cruce_categoria_porcent").style.borderColor = "green";
    } else if(CruceCategoria == ""){
        document.getElementById("cruce_categoria").style.borderColor = "#e2e4e6";
        document.getElementById("cruce_categoria_porcent").style.borderColor = "#e2e4e6";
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
    SumCalidad        = ColorBlanca+ColorRojiza+Corcho+DanoGranizo+DanoHelada+FaltaCubrimiento+Deformes+GolpeSol+Infiltracion+Mancha+BajoCalibre+
    SobreCalibre+Ramaleo+Roce+RussetPeduncular+RussetSuperficial+Venturia+OtrosCalidad;

    SumCalidadPorcent = porcentColorBlanca+porcentColorRojiza+porcentCorcho+porcentDanoGranizo+porcentDanoHelada+porcentFaltaCubrimiento+
    porcentDeformes+porcentGolpeSol+porcentInfiltracion+porcentMancha+porcentBajoCalibre+porcentSobreCalibre+porcentRamaleo+porcentRoce+
    porcentRussetPeduncular+porcentRussetSuperficial+porcentVenturia+porcentOtrosCalidad;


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




    //Nota Calidad
    //Nota A
    if(porcentColorBlanca >= 0 && porcentColorBlanca <= 5.0){
        ACalidad = 'A';
        document.getElementById("nota_calidad").value = ACalidad;
        document.getElementById("nota_calidad").style.background = "#007000";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentColorRojiza >= 0 && porcentColorRojiza <= 5.0){
        ACalidad = 'A';
        document.getElementById("nota_calidad").value = ACalidad;
        document.getElementById("nota_calidad").style.background = "#007000";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentCorcho >= 0 && porcentCorcho <= 7.0){
        ACalidad = 'A';
        document.getElementById("nota_calidad").value = ACalidad;
        document.getElementById("nota_calidad").style.background = "#007000";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentDanoGranizo >= 0 && porcentDanoGranizo <= 5.0){
        ACalidad = 'A';
        document.getElementById("nota_calidad").value = ACalidad;
        document.getElementById("nota_calidad").style.background = "#007000";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentDanoHelada >= 0 && porcentDanoHelada <= 5.0){
        ACalidad = 'A';
        document.getElementById("nota_calidad").value = ACalidad;
        document.getElementById("nota_calidad").style.background = "#007000";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentFaltaCubrimiento >= 0 && porcentFaltaCubrimiento <= 5.0){
        ACalidad = 'A';
        document.getElementById("nota_calidad").value = ACalidad;
        document.getElementById("nota_calidad").style.background = "#007000";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentDeformes >= 0 && porcentDeformes <= 7.0){
        ACalidad = 'A';
        document.getElementById("nota_calidad").value = ACalidad;
        document.getElementById("nota_calidad").style.background = "#007000";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentGolpeSol >= 0 && porcentGolpeSol <= 2.0){
        ACalidad = 'A';
        document.getElementById("nota_calidad").value = ACalidad;
        document.getElementById("nota_calidad").style.background = "#007000";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentInfiltracion >= 0 && porcentInfiltracion <= 5.0){
        ACalidad = 'A';
        document.getElementById("nota_calidad").value = ACalidad;
        document.getElementById("nota_calidad").style.background = "#007000";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentMancha >= 0 && porcentMancha <= 7.0){
        ACalidad = 'A';
        document.getElementById("nota_calidad").value = ACalidad;
        document.getElementById("nota_calidad").style.background = "#007000";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentBajoCalibre >= 0 && porcentBajoCalibre <= 5.0){
        ACalidad = 'A';
        document.getElementById("nota_calidad").value = ACalidad;
        document.getElementById("nota_calidad").style.background = "#007000";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentSobreCalibre >= 0 && porcentSobreCalibre <= 5.0){
        ACalidad = 'A';
        document.getElementById("nota_calidad").value = ACalidad;
        document.getElementById("nota_calidad").style.background = "#007000";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentRamaleo >= 0 && porcentRamaleo <= 7.0){
        ACalidad = 'A';
        document.getElementById("nota_calidad").value = ACalidad;
        document.getElementById("nota_calidad").style.background = "#007000";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentRoce >= 0 && porcentRoce <= 7.0){
        ACalidad = 'A';
        document.getElementById("nota_calidad").value = ACalidad;
        document.getElementById("nota_calidad").style.background = "#007000";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentRussetPeduncular >= 0 && porcentRussetPeduncular <= 7.0){
        ACalidad = 'A';
        document.getElementById("nota_calidad").value = ACalidad;
        document.getElementById("nota_calidad").style.background = "#007000";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentRussetSuperficial >= 0 && porcentRussetSuperficial <= 7.0){
        ACalidad = 'A';
        document.getElementById("nota_calidad").value = ACalidad;
        document.getElementById("nota_calidad").style.background = "#007000";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentCruceCategoria >= 0 && porcentCruceCategoria <= 5.0){
        ACalidad = 'A';
        document.getElementById("nota_calidad").value = ACalidad;
        document.getElementById("nota_calidad").style.background = "#007000";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentVenturia >= 0 && porcentVenturia <= 7.0){
        ACalidad = 'A';
        document.getElementById("nota_calidad").value = ACalidad;
        document.getElementById("nota_calidad").style.background = "#007000";
        document.getElementById("nota_calidad").style.color = "white";

    }



    //Nota B
    if(porcentColorBlanca >= 5.0001 && porcentColorBlanca <= 7.0){
        BCalidad = 'B';
        document.getElementById("nota_calidad").value = BCalidad;
        document.getElementById("nota_calidad").style.background = "#f6d547";
        document.getElementById("nota_calidad").style.color = "black";

    } else if(porcentColorRojiza >= 5.0001 && porcentColorRojiza <= 7.0){
        BCalidad = 'B';
        document.getElementById("nota_calidad").value = BCalidad;
        document.getElementById("nota_calidad").style.background = "#f6d547";
        document.getElementById("nota_calidad").style.color = "black";

    } else if(porcentCorcho >= 7.0001 && porcentCorcho <= 10.0){
        BCalidad = 'B';
        document.getElementById("nota_calidad").value = BCalidad;
        document.getElementById("nota_calidad").style.background = "#f6d547";
        document.getElementById("nota_calidad").style.color = "black";

    } else if(porcentDanoGranizo >= 5.0001 && porcentDanoGranizo <= 7.0){
        BCalidad = 'B';
        document.getElementById("nota_calidad").value = BCalidad;
        document.getElementById("nota_calidad").style.background = "#f6d547";
        document.getElementById("nota_calidad").style.color = "black";

    } else if(porcentDanoHelada >= 5.0001 && porcentDanoHelada <= 7.0){
        BCalidad = 'B';
        document.getElementById("nota_calidad").value = BCalidad;
        document.getElementById("nota_calidad").style.background = "#f6d547";
        document.getElementById("nota_calidad").style.color = "black";

    } else if(porcentFaltaCubrimiento >= 5.0001 && porcentFaltaCubrimiento <= 7.0){
        BCalidad = 'B';
        document.getElementById("nota_calidad").value = BCalidad;
        document.getElementById("nota_calidad").style.background = "#f6d547";
        document.getElementById("nota_calidad").style.color = "black";

    } else if(porcentDeformes >= 7.0001 && porcentDeformes <= 10.0){
        BCalidad = 'B';
        document.getElementById("nota_calidad").value = BCalidad;
        document.getElementById("nota_calidad").style.background = "#f6d547";
        document.getElementById("nota_calidad").style.color = "black";

    } else if(porcentGolpeSol >= 2.0001 && porcentGolpeSol <= 5.0){
        BCalidad = 'B';
        document.getElementById("nota_calidad").value = BCalidad;
        document.getElementById("nota_calidad").style.background = "#f6d547";
        document.getElementById("nota_calidad").style.color = "black";

    } else if(porcentInfiltracion >= 5.0001 && porcentInfiltracion <= 7.0){
        BCalidad = 'B';
        document.getElementById("nota_calidad").value = BCalidad;
        document.getElementById("nota_calidad").style.background = "#f6d547";
        document.getElementById("nota_calidad").style.color = "black";

    } else if(porcentMancha >= 7.0001 && porcentMancha <= 10.0){
        BCalidad = 'B';
        document.getElementById("nota_calidad").value = BCalidad;
        document.getElementById("nota_calidad").style.background = "#f6d547";
        document.getElementById("nota_calidad").style.color = "black";

    } else if(porcentBajoCalibre >= 5.0001 && porcentBajoCalibre <= 7.0){
        BCalidad = 'B';
        document.getElementById("nota_calidad").value = BCalidad;
        document.getElementById("nota_calidad").style.background = "#f6d547";
        document.getElementById("nota_calidad").style.color = "black";

    } else if(porcentSobreCalibre >= 5.0001 && porcentSobreCalibre <= 7.0){
        BCalidad = 'B';
        document.getElementById("nota_calidad").value = BCalidad;
        document.getElementById("nota_calidad").style.background = "#f6d547";
        document.getElementById("nota_calidad").style.color = "black";

    } else if(porcentRamaleo >= 7.0001 && porcentRamaleo <= 10.0){
        BCalidad = 'B';
        document.getElementById("nota_calidad").value = BCalidad;
        document.getElementById("nota_calidad").style.background = "#f6d547";
        document.getElementById("nota_calidad").style.color = "black";

    } else if(porcentRoce >= 7.0001 && porcentRoce <= 10.0){
        BCalidad = 'B';
        document.getElementById("nota_calidad").value = BCalidad;
        document.getElementById("nota_calidad").style.background = "#f6d547";
        document.getElementById("nota_calidad").style.color = "black";

    } else if(porcentRussetPeduncular >= 7.0001 && porcentRussetPeduncular <= 10.0){
        BCalidad = 'B';
        document.getElementById("nota_calidad").value = BCalidad;
        document.getElementById("nota_calidad").style.background = "#f6d547";
        document.getElementById("nota_calidad").style.color = "black";

    } else if(porcentRussetSuperficial >= 7.0001 && porcentRussetSuperficial <= 10.0){
        BCalidad = 'B';
        document.getElementById("nota_calidad").value = BCalidad;
        document.getElementById("nota_calidad").style.background = "#f6d547";
        document.getElementById("nota_calidad").style.color = "black";

    } else if(porcentCruceCategoria >= 5.0001 && porcentCruceCategoria <= 10.0){
        BCalidad = 'B';
        document.getElementById("nota_calidad").value = BCalidad;
        document.getElementById("nota_calidad").style.background = "#f6d547";
        document.getElementById("nota_calidad").style.color = "black";

    } else if(porcentVenturia >= 7.0001 && porcentVenturia <= 10.0){
        BCalidad = 'B';
        document.getElementById("nota_calidad").value = BCalidad;
        document.getElementById("nota_calidad").style.background = "#f6d547";
        document.getElementById("nota_calidad").style.color = "black";

    }




    //Nota C
    if(porcentColorBlanca >= 7.0001){
        CCalidad = 'C';
        document.getElementById("nota_calidad").value = CCalidad;
        document.getElementById("nota_calidad").style.background = "#de5c1c";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentColorRojiza >= 7.0001){
        CCalidad = 'C';
        document.getElementById("nota_calidad").value = CCalidad;
        document.getElementById("nota_calidad").style.background = "#de5c1c";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentCorcho >= 10.0001){
        CCalidad = 'C';
        document.getElementById("nota_calidad").value = CCalidad;
        document.getElementById("nota_calidad").style.background = "#de5c1c";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentDanoGranizo >= 7.0001){
        CCalidad = 'C';
        document.getElementById("nota_calidad").value = CCalidad;
        document.getElementById("nota_calidad").style.background = "#de5c1c";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentDanoHelada >= 7.0001){
        CCalidad = 'C';
        document.getElementById("nota_calidad").value = CCalidad;
        document.getElementById("nota_calidad").style.background = "#de5c1c";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentFaltaCubrimiento >= 7.0001){
        CCalidad = 'C';
        document.getElementById("nota_calidad").value = CCalidad;
        document.getElementById("nota_calidad").style.background = "#de5c1c";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentDeformes >= 10.0001){
        CCalidad = 'C';
        document.getElementById("nota_calidad").value = CCalidad;
        document.getElementById("nota_calidad").style.background = "#de5c1c";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentGolpeSol >= 5.0001){
        CCalidad = 'C';
        document.getElementById("nota_calidad").value = CCalidad;
        document.getElementById("nota_calidad").style.background = "#de5c1c";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentInfiltracion >= 7.0001){
        CCalidad = 'C';
        document.getElementById("nota_calidad").value = CCalidad;
        document.getElementById("nota_calidad").style.background = "#de5c1c";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentMancha >= 10.0001){
        CCalidad = 'C';
        document.getElementById("nota_calidad").value = CCalidad;
        document.getElementById("nota_calidad").style.background = "#de5c1c";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentBajoCalibre >= 7.0001){
        CCalidad = 'C';
        document.getElementById("nota_calidad").value = CCalidad;
        document.getElementById("nota_calidad").style.background = "#de5c1c";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentSobreCalibre >= 7.0001){
        CCalidad = 'C';
        document.getElementById("nota_calidad").value = CCalidad;
        document.getElementById("nota_calidad").style.background = "#de5c1c";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentRamaleo >= 10.0001){
        CCalidad = 'C';
        document.getElementById("nota_calidad").value = CCalidad;
        document.getElementById("nota_calidad").style.background = "#de5c1c";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentRoce >= 10.0001){
        CCalidad = 'C';
        document.getElementById("nota_calidad").value = CCalidad;
        document.getElementById("nota_calidad").style.background = "#de5c1c";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentRussetPeduncular >= 10.0001){
        CCalidad = 'C';
        document.getElementById("nota_calidad").value = CCalidad;
        document.getElementById("nota_calidad").style.background = "#de5c1c";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentRussetSuperficial >= 10.0001){
        CCalidad = 'C';
        document.getElementById("nota_calidad").value = CCalidad;
        document.getElementById("nota_calidad").style.background = "#de5c1c";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentCruceCategoria >= 10.0001){
        CCalidad = 'C';
        document.getElementById("nota_calidad").value = CCalidad;
        document.getElementById("nota_calidad").style.background = "#de5c1c";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentVenturia >= 10.0001){
        CCalidad = 'C';
        document.getElementById("nota_calidad").value = CCalidad;
        document.getElementById("nota_calidad").style.background = "#de5c1c";
        document.getElementById("nota_calidad").style.color = "white";

    }






















    //--------------------------Defectos de Condicion----------------------------//
    //BitterPit
    var BitterPit = Number(document.getElementById("bitter_pit").value);
    porcentBitterPit = BitterPit*100/frutos;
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
    porcentChanchitoBlanco = ChanchitoBlanco*100/frutos;
    document.getElementById("chanchito_blanco_porcent").value = porcentChanchitoBlanco.toFixed(2);

    if(ChanchitoBlanco > 0){
        document.getElementById("chanchito_blanco").style.borderColor = "green";
        document.getElementById("chanchito_blanco_porcent").style.borderColor = "green";
    } else if(ChanchitoBlanco == ""){
        document.getElementById("chanchito_blanco").style.borderColor = "#e2e4e6";
        document.getElementById("chanchito_blanco_porcent").style.borderColor = "#e2e4e6";
    }

    //CorazonAcuoso
    var CorazonAcuoso = Number(document.getElementById("corazon_acuoso").value);
    porcentCorazonAcuoso = CorazonAcuoso*100/frutos;
    document.getElementById("corazon_acuoso_porcent").value = porcentCorazonAcuoso.toFixed(2);

    if(CorazonAcuoso > 0){
        document.getElementById("corazon_acuoso").style.borderColor = "green";
        document.getElementById("corazon_acuoso_porcent").style.borderColor = "green";
    } else if(CorazonAcuoso == ""){
        document.getElementById("corazon_acuoso").style.borderColor = "#e2e4e6";
        document.getElementById("corazon_acuoso_porcent").style.borderColor = "#e2e4e6";
    }

    //CorazonMohoso
    var CorazonMohoso = Number(document.getElementById("corazon_mohoso").value);
    porcentCorazonMohoso = CorazonMohoso*100/frutos;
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
    porcentDanoPolillas = DanoPolillas*100/frutos;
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
    var Deshidratacion = Number(document.getElementById("deshidratacion_fruto").value);
    porcentDeshidratacion = Deshidratacion*100/frutos;
    document.getElementById("deshidratacion_fruto_porcent").value = porcentDeshidratacion.toFixed(2);

    if(Deshidratacion > 0){
        document.getElementById("deshidratacion_fruto").style.borderColor = "green";
        document.getElementById("deshidratacion_fruto_porcent").style.borderColor = "green";
    } else if(Deshidratacion == ""){
        document.getElementById("deshidratacion_fruto").style.borderColor = "#e2e4e6";
        document.getElementById("deshidratacion_fruto_porcent").style.borderColor = "#e2e4e6";
    }

    //EscaldadoSuperficial
    var EscaldadoSuperficial = Number(document.getElementById("escaldado_superficial").value);
    porcentEscaldadoSuperficial = EscaldadoSuperficial*100/frutos;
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
    porcentEscamaSanJose = EscamaSanJose*100/frutos;
    document.getElementById("escama_san_jose_porcent").value = porcentEscamaSanJose.toFixed(2);

    if(EscamaSanJose > 0){
        document.getElementById("escama_san_jose").style.borderColor = "green";
        document.getElementById("escama_san_jose_porcent").style.borderColor = "green";
    } else if(EscamaSanJose == ""){
        document.getElementById("escama_san_jose").style.borderColor = "#e2e4e6";
        document.getElementById("escama_san_jose_porcent").style.borderColor = "#e2e4e6";
    }

    //GrietaChecking
    var GrietaChecking = Number(document.getElementById("grietas_checking").value);
    porcentGrietaChecking = GrietaChecking*100/frutos;
    document.getElementById("grietas_checking_porcent").value = porcentGrietaChecking.toFixed(2);

    if(GrietaChecking > 0){
        document.getElementById("grietas_checking").style.borderColor = "green";
        document.getElementById("grietas_checking_porcent").style.borderColor = "green";
    } else if(GrietaChecking == ""){
        document.getElementById("grietas_checking").style.borderColor = "#e2e4e6";
        document.getElementById("grietas_checking_porcent").style.borderColor = "#e2e4e6";
    }

    //GrietaCracking
    var GrietaCracking = Number(document.getElementById("grietas_cracking").value);
    porcentGrietaCracking = GrietaCracking*100/frutos;
    document.getElementById("grietas_cracking_porcent").value = porcentGrietaCracking.toFixed(2);

    if(GrietaCracking > 0){
        document.getElementById("grietas_cracking").style.borderColor = "green";
        document.getElementById("grietas_cracking_porcent").style.borderColor = "green";
    } else if(GrietaCracking == ""){
        document.getElementById("grietas_cracking").style.borderColor = "#e2e4e6";
        document.getElementById("grietas_cracking_porcent").style.borderColor = "#e2e4e6";
    }

    //GrietaFlecking
    var GrietaFlecking = Number(document.getElementById("grietas_flecking").value);
    porcentGrietaFlecking = GrietaFlecking*100/frutos;
    document.getElementById("grietas_flecking_porcent").value = porcentGrietaFlecking.toFixed(2);

    if(GrietaFlecking > 0){
        document.getElementById("grietas_flecking").style.borderColor = "green";
        document.getElementById("grietas_flecking_porcent").style.borderColor = "green";
    } else if(GrietaFlecking == ""){
        document.getElementById("grietas_flecking").style.borderColor = "#e2e4e6";
        document.getElementById("grietas_flecking_porcent").style.borderColor = "#e2e4e6";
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

    //HeridasCicatrizada
    var HeridasCicatrizada = Number(document.getElementById("herida_cicatrizada").value);
    porcentHeridasCicatrizada = HeridasCicatrizada*100/frutos;
    document.getElementById("herida_cicatrizada_porcent").value = porcentHeridasCicatrizada.toFixed(2);

    if(HeridasCicatrizada > 0){
        document.getElementById("herida_cicatrizada").style.borderColor = "green";
        document.getElementById("herida_cicatrizada_porcent").style.borderColor = "green";
    } else if(HeridasCicatrizada == ""){
        document.getElementById("herida_cicatrizada").style.borderColor = "#e2e4e6";
        document.getElementById("herida_cicatrizada_porcent").style.borderColor = "#e2e4e6";
    }

    //Machucones
    var Machucones = Number(document.getElementById("machucon").value);
    porcentMachucones = Machucones*100/frutos;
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
    porcentLenticelosis = Lenticelosis*100/frutos;
    document.getElementById("lenticelosis_porcent").value = porcentLenticelosis.toFixed(2);

    if(Lenticelosis > 0){
        document.getElementById("lenticelosis").style.borderColor = "green";
        document.getElementById("lenticelosis_porcent").style.borderColor = "green";
    } else if(Lenticelosis == ""){
        document.getElementById("lenticelosis").style.borderColor = "#e2e4e6";
        document.getElementById("lenticelosis_porcent").style.borderColor = "#e2e4e6";
    }

    //PardeamientoInterno
    var PardeamientoInterno = Number(document.getElementById("pardeamiento_interno").value);
    porcentPardeamientoInterno = PardeamientoInterno*100/frutos;
    document.getElementById("pardeamiento_interno_porcent").value = porcentPardeamientoInterno.toFixed(2);

    if(PardeamientoInterno > 0){
        document.getElementById("pardeamiento_interno").style.borderColor = "green";
        document.getElementById("pardeamiento_interno_porcent").style.borderColor = "green";
    } else if(PardeamientoInterno == ""){
        document.getElementById("pardeamiento_interno").style.borderColor = "#e2e4e6";
        document.getElementById("pardeamiento_interno_porcent").style.borderColor = "#e2e4e6";
    }

    //PartiduraPeduncular
    var PartiduraPeduncular = Number(document.getElementById("partidura_peduncular").value);
    porcentPartiduraPeduncular = PartiduraPeduncular*100/frutos;
    document.getElementById("partidura_peduncular_porcent").value = porcentPartiduraPeduncular.toFixed(2);

    if(PartiduraPeduncular > 0){
        document.getElementById("partidura_peduncular").style.borderColor = "green";
        document.getElementById("partidura_peduncular_porcent").style.borderColor = "green";
    } else if(PartiduraPeduncular == ""){
        document.getElementById("partidura_peduncular").style.borderColor = "#e2e4e6";
        document.getElementById("partidura_peduncular_porcent").style.borderColor = "#e2e4e6";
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

    //PulgonLanigero
    var PulgonLanigero = Number(document.getElementById("pulgon_lanigero").value);
    porcentPulgonLanigero = PulgonLanigero*100/frutos;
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
    porcentQuemaduraSol = QuemaduraSol*100/frutos;
    document.getElementById("quemadura_sol_porcent").value = porcentQuemaduraSol.toFixed(2);

    if(QuemaduraSol > 0){
        document.getElementById("quemadura_sol").style.borderColor = "green";
        document.getElementById("quemadura_sol_porcent").style.borderColor = "green";
    } else if(QuemaduraSol == ""){
        document.getElementById("quemadura_sol").style.borderColor = "#e2e4e6";
        document.getElementById("quemadura_sol_porcent").style.borderColor = "#e2e4e6";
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

    //DanoTijera
    var DanoTijera = Number(document.getElementById("dano_tijera").value);
    porcentDanoTijera = DanoTijera*100/frutos;
    document.getElementById("dano_tijera_porcent").value = porcentDanoTijera.toFixed(2);

    if(DanoTijera > 0){
        document.getElementById("dano_tijera").style.borderColor = "green";
        document.getElementById("dano_tijera_porcent").style.borderColor = "green";
    } else if(DanoTijera == ""){
        document.getElementById("dano_tijera").style.borderColor = "#e2e4e6";
        document.getElementById("dano_tijera_porcent").style.borderColor = "#e2e4e6";
    }

    //PartiduraCalicinal
   var PartiduraCalicinal = Number(document.getElementById("partidura_calicinal").value);
   porcentPartiduraCalicinal = PartiduraCalicinal*100/frutos;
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
    SumCondicion = BitterPit+ChanchitoBlanco+CorazonAcuoso+CorazonMohoso+DanoPolillas+DesgarroPeduncular+Deshidratacion+EscaldadoSuperficial+
    EscamaSanJose+GrietaChecking+GrietaCracking+GrietaFlecking+HeridaPeduncular+HeridasAbiertas+HeridasCicatrizada+Machucones+Lenticelosis+
    PardeamientoInterno+PartiduraPeduncular+Pudriciones+PulgonLanigero+QuemaduraSol+ResiduosQuimicos+Sobremadurez+DanoTijera+PartiduraCalicinal+OtrosCondicion;

    SumCondicionPorcent = porcentBitterPit+porcentChanchitoBlanco+porcentCorazonAcuoso+porcentCorazonMohoso+porcentDanoPolillas+porcentDesgarroPeduncular+
    porcentDeshidratacion+porcentEscaldadoSuperficial+porcentEscamaSanJose+porcentGrietaChecking+porcentGrietaCracking+porcentGrietaFlecking+porcentHeridaPeduncular+
    porcentHeridasAbiertas+porcentHeridasCicatrizada+porcentMachucones+porcentLenticelosis+porcentPardeamientoInterno+porcentPartiduraPeduncular+porcentPudriciones+
    porcentPulgonLanigero+porcentQuemaduraSol+porcentResiduosQuimicos+porcentSobremadurez+porcentDanoTijera+porcentPartiduraCalicinal+porcentOtrosCondicion;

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







    //Nota 1
    if (porcentCorazonAcuoso >= 0 && porcentCorazonAcuoso <= 3.0) {
        ACondicion = '1';
        document.getElementById("nota_condicion").value = ACondicion;
        document.getElementById("nota_condicion").style.background = "#007000";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentDesgarroPeduncular >= 0 && porcentDesgarroPeduncular <= 2.0) {
        ACondicion = '1';
        document.getElementById("nota_condicion").value = ACondicion;
        document.getElementById("nota_condicion").style.background = "#007000";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentGrietaChecking >= 0 && porcentGrietaChecking <= 2.0) {
        ACondicion = '1';
        document.getElementById("nota_condicion").value = ACondicion;
        document.getElementById("nota_condicion").style.background = "#007000";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentGrietaCracking >= 0 && porcentGrietaCracking <= 2.0) {
        ACondicion = '1';
        document.getElementById("nota_condicion").value = ACondicion;
        document.getElementById("nota_condicion").style.background = "#007000";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentGrietaFlecking >= 0 && porcentGrietaFlecking <= 2.0) {
        ACondicion = '1';
        document.getElementById("nota_condicion").value = ACondicion;
        document.getElementById("nota_condicion").style.background = "#007000";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentHeridaPeduncular >= 0 && porcentHeridaPeduncular <= 2.0) {
        ACondicion = '1';
        document.getElementById("nota_condicion").value = ACondicion;
        document.getElementById("nota_condicion").style.background = "#007000";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentHeridasAbiertas >= 0 && porcentHeridasAbiertas <= 2.0) {
        ACondicion = '1';
        document.getElementById("nota_condicion").value = ACondicion;
        document.getElementById("nota_condicion").style.background = "#007000";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentHeridasCicatrizada >= 0 && porcentHeridasCicatrizada <= 5.0) {
        ACondicion = '1';
        document.getElementById("nota_condicion").value = ACondicion;
        document.getElementById("nota_condicion").style.background = "#007000";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentMachucones >= 0 && porcentMachucones <= 4.0) {
        ACondicion = '1';
        document.getElementById("nota_condicion").value = ACondicion;
        document.getElementById("nota_condicion").style.background = "#007000";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentPartiduraPeduncular >= 0 && porcentPartiduraPeduncular <= 2.0) {
        ACondicion = '1';
        document.getElementById("nota_condicion").value = ACondicion;
        document.getElementById("nota_condicion").style.background = "#007000";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentQuemaduraSol >= 0 && porcentQuemaduraSol <= 2.0) {
        ACondicion = '1';
        document.getElementById("nota_condicion").value = ACondicion;
        document.getElementById("nota_condicion").style.background = "#007000";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentSobremadurez >= 0 && porcentSobremadurez <= 2.0) {
        ACondicion = '1';
        document.getElementById("nota_condicion").value = ACondicion;
        document.getElementById("nota_condicion").style.background = "#007000";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentDanoTijera >= 0 && porcentDanoTijera <= 2.0) {
        ACondicion = '1';
        document.getElementById("nota_condicion").value = ACondicion;
        document.getElementById("nota_condicion").style.background = "#007000";
        document.getElementById("nota_condicion").style.color = "white";

    }




    //Nota 2
    if (porcentBitterPit >= 0.0001 && porcentBitterPit <= 3.0) {
        BCondicion = '2';
        document.getElementById("nota_condicion").value = BCondicion;
        document.getElementById("nota_condicion").style.background = "#f6d547";
        document.getElementById("nota_condicion").style.color = "black";

    } else if (porcentCorazonAcuoso >= 3.0001 && porcentCorazonAcuoso <= 5.0) {
        BCondicion = '2';
        document.getElementById("nota_condicion").value = BCondicion;
        document.getElementById("nota_condicion").style.background = "#f6d547";
        document.getElementById("nota_condicion").style.color = "black";

    } else if (porcentCorazonMohoso >= 0.0001 && porcentCorazonMohoso <= 3.0) {
        BCondicion = '2';
        document.getElementById("nota_condicion").value = BCondicion;
        document.getElementById("nota_condicion").style.background = "#f6d547";
        document.getElementById("nota_condicion").style.color = "black";

    } else if (porcentDesgarroPeduncular >= 2.0001 && porcentDesgarroPeduncular <= 4.0) {
        BCondicion = '2';
        document.getElementById("nota_condicion").value = BCondicion;
        document.getElementById("nota_condicion").style.background = "#f6d547";
        document.getElementById("nota_condicion").style.color = "black";

    } else if (porcentDeshidratacion >= 0.0001 && porcentDeshidratacion <= 3.0) {
        BCondicion = '2';
        document.getElementById("nota_condicion").value = BCondicion;
        document.getElementById("nota_condicion").style.background = "#f6d547";
        document.getElementById("nota_condicion").style.color = "black";

    } else if (porcentEscaldadoSuperficial >= 0.0001 && porcentEscaldadoSuperficial <= 3.0) {
        BCondicion = '2';
        document.getElementById("nota_condicion").value = BCondicion;
        document.getElementById("nota_condicion").style.background = "#f6d547";
        document.getElementById("nota_condicion").style.color = "black";

    } else if (porcentGrietaChecking >= 2.0001 && porcentGrietaChecking <= 4.0) {
        BCondicion = '2';
        document.getElementById("nota_condicion").value = BCondicion;
        document.getElementById("nota_condicion").style.background = "#f6d547";
        document.getElementById("nota_condicion").style.color = "black";

    } else if (porcentGrietaCracking >= 2.0001 && porcentGrietaCracking <= 4.0) {
        BCondicion = '2';
        document.getElementById("nota_condicion").value = BCondicion;
        document.getElementById("nota_condicion").style.background = "#f6d547";
        document.getElementById("nota_condicion").style.color = "black";

    } else if (porcentGrietaFlecking >= 2.0001 && porcentGrietaFlecking <= 4.0) {
        BCondicion = '2';
        document.getElementById("nota_condicion").value = BCondicion;
        document.getElementById("nota_condicion").style.background = "#f6d547";
        document.getElementById("nota_condicion").style.color = "black";

    } else if (porcentHeridaPeduncular >= 2.0001 && porcentHeridaPeduncular <= 4.0) {
        BCondicion = '2';
        document.getElementById("nota_condicion").value = BCondicion;
        document.getElementById("nota_condicion").style.background = "#f6d547";
        document.getElementById("nota_condicion").style.color = "black";

    } else if (porcentHeridasAbiertas >= 2.0001 && porcentHeridasAbiertas <= 4.0) {
        BCondicion = '2';
        document.getElementById("nota_condicion").value = BCondicion;
        document.getElementById("nota_condicion").style.background = "#f6d547";
        document.getElementById("nota_condicion").style.color = "black";

    } else if (porcentHeridasCicatrizada >= 5.0001 && porcentHeridasCicatrizada <= 7.0) {
        BCondicion = '2';
        document.getElementById("nota_condicion").value = BCondicion;
        document.getElementById("nota_condicion").style.background = "#f6d547";
        document.getElementById("nota_condicion").style.color = "black";

    } else if (porcentMachucones >= 4.0001 && porcentMachucones <= 8.0) {
        BCondicion = '2';
        document.getElementById("nota_condicion").value = BCondicion;
        document.getElementById("nota_condicion").style.background = "#f6d547";
        document.getElementById("nota_condicion").style.color = "black";

    } else if (porcentLenticelosis >= 0.0001 && porcentLenticelosis <= 3.0) {
        BCondicion = '2';
        document.getElementById("nota_condicion").value = BCondicion;
        document.getElementById("nota_condicion").style.background = "#f6d547";
        document.getElementById("nota_condicion").style.color = "black";

    } else if (porcentPardeamientoInterno >= 0.0001 && porcentPardeamientoInterno <= 3.0) {
        BCondicion = '2';
        document.getElementById("nota_condicion").value = BCondicion;
        document.getElementById("nota_condicion").style.background = "#f6d547";
        document.getElementById("nota_condicion").style.color = "black";

    } else if (porcentPartiduraPeduncular >= 2.0001 && porcentPartiduraPeduncular <= 4.0) {
        BCondicion = '2';
        document.getElementById("nota_condicion").value = BCondicion;
        document.getElementById("nota_condicion").style.background = "#f6d547";
        document.getElementById("nota_condicion").style.color = "black";

    } else if (porcentPudriciones >= 2.0001 && porcentPudriciones <= 4.0) {
        BCondicion = '2';
        document.getElementById("nota_condicion").value = BCondicion;
        document.getElementById("nota_condicion").style.background = "#f6d547";
        document.getElementById("nota_condicion").style.color = "black";

    } else if (porcentQuemaduraSol >= 2.0001 && porcentQuemaduraSol <= 4.0) {
        BCondicion = '2';
        document.getElementById("nota_condicion").value = BCondicion;
        document.getElementById("nota_condicion").style.background = "#f6d547";
        document.getElementById("nota_condicion").style.color = "black";

    } else if (porcentSobremadurez >= 2.0001 && porcentSobremadurez <= 4.0) {
        BCondicion = '2';
        document.getElementById("nota_condicion").value = BCondicion;
        document.getElementById("nota_condicion").style.background = "#f6d547";
        document.getElementById("nota_condicion").style.color = "black";

    } else if (porcentDanoTijera >= 2.0001 && porcentDanoTijera <= 4.0) {
        BCondicion = '2';
        document.getElementById("nota_condicion").value = BCondicion;
        document.getElementById("nota_condicion").style.background = "#f6d547";
        document.getElementById("nota_condicion").style.color = "black";

    }


    //Nota 3
    if (porcentBitterPit >= 3.0001) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentChanchitoBlanco >= 0.0001) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentCorazonAcuoso >= 5.0001) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentCorazonMohoso >= 3.0001) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentDanoPolillas >= 0.0001) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentDesgarroPeduncular >= 4.0001) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentDeshidratacion >= 3.0001) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentEscaldadoSuperficial >= 3.0001) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentEscamaSanJose >= 0.0001) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentGrietaChecking >= 4.0001) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentGrietaCracking >= 4.0001) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentGrietaFlecking >= 4.0001) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentHeridaPeduncular >= 4.0001) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentHeridasAbiertas >= 4.0001) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentHeridasCicatrizada >= 7.0001) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentMachucones >= 8.0001) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentLenticelosis >= 3.0001) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentPardeamientoInterno >= 3.0001) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentPartiduraPeduncular >= 4.0001) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentPudriciones >= 4.0001) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentPulgonLanigero >= 0.0001) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentQuemaduraSol >= 4.0001) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentResiduosQuimicos >= 0.0001) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentSobremadurez >= 4.0001) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentDanoTijera >= 4.0001) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    }














    //Notas Muestras
    notaCalidad = document.getElementById("nota_calidad").value;
    if (notaCalidad == 'A') {
        document.getElementById("nota_calidad_2").value = notaCalidad;
        document.getElementById("nota_calidad_2").style.borderColor = "#007000";
        document.getElementById("nota_calidad_2").style.color = "#007000";

    } else if (notaCalidad == 'B') {
        document.getElementById("nota_calidad_2").value = notaCalidad;
        document.getElementById("nota_calidad_2").style.borderColor = "#f6d547";
        document.getElementById("nota_calidad_2").style.color = "#f6d547";

    } else if (notaCalidad == 'C') {
        document.getElementById("nota_calidad_2").value = notaCalidad;
        document.getElementById("nota_calidad_2").style.borderColor = "#de5c1c";
        document.getElementById("nota_calidad_2").style.color = "#de5c1c";

    }



    notaCondicion = document.getElementById("nota_condicion").value;
    if (notaCondicion == '1') {
        document.getElementById("nota_condicion_2").value = notaCondicion;
        document.getElementById("nota_condicion_2").style.borderColor = "#007000";
        document.getElementById("nota_condicion_2").style.color = "#007000";

    } else if (notaCondicion == '2') {
        document.getElementById("nota_condicion_2").value = notaCondicion;
        document.getElementById("nota_condicion_2").style.borderColor = "#f6d547";
        document.getElementById("nota_condicion_2").style.color = "#f6d547";

    } else if (notaCondicion == '3') {
        document.getElementById("nota_condicion_2").value = notaCondicion;
        document.getElementById("nota_condicion_2").style.borderColor = "#de5c1c";
        document.getElementById("nota_condicion_2").style.color = "#de5c1c";

    }










}
