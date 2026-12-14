function MuestraProcesosCarozos() {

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


    //Gomosis
    var Gomosis = Number(document.getElementById("gomosis").value);
    porcentGomosis = Gomosis*100/frutos;
    document.getElementById("gomosis_porcent").value = porcentGomosis.toFixed(2);

    if(Gomosis > 0){
        document.getElementById("gomosis").style.borderColor = "green";
        document.getElementById("gomosis_porcent").style.borderColor = "green";
    } else if(Gomosis == ""){
        document.getElementById("gomosis").style.borderColor = "#e2e4e6";
        document.getElementById("gomosis_porcent").style.borderColor = "#e2e4e6";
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
    //SOBRECALIBRE


    //SUM CALIDAD
    SumCalidad        = FondoVerde+FaltaCubrimiento+HeridasCicatrizadas+Russet+ManchaRoce+GolpeSol+Deformes+Inking+Virosis+BajoCalibre+Gomosis+
    Ramaleo+OtrosCalidad;

    SumCalidadPorcent = porcentFondoVerde+porcentFaltaCubrimiento+porcentHeridasCicatrizadas+porcentRusset+porcentManchaRoce+porcentGolpeSol+porcentDeformes+
    porcentInking+porcentVirosis+porcentBajoCalibre+porcentGomosis+porcentRamaleo+porcentOtrosCalidad;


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
    if(porcentFondoVerde >= 0 && porcentFondoVerde <= 5.0){
        ACalidad = 'A';
        document.getElementById("nota_calidad").value = ACalidad;
        document.getElementById("nota_calidad").style.background = "#007000";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentFaltaCubrimiento >= 0 && porcentFaltaCubrimiento <= 5.0){
        ACalidad = 'A';
        document.getElementById("nota_calidad").value = ACalidad;
        document.getElementById("nota_calidad").style.background = "#007000";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentHeridasCicatrizadas >= 0 && porcentHeridasCicatrizadas <= 5.0){
        ACalidad = 'A';
        document.getElementById("nota_calidad").value = ACalidad;
        document.getElementById("nota_calidad").style.background = "#007000";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentRusset >= 0 && porcentRusset <= 7.0){
        ACalidad = 'A';
        document.getElementById("nota_calidad").value = ACalidad;
        document.getElementById("nota_calidad").style.background = "#007000";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentManchaRoce >= 0 && porcentManchaRoce <= 7.0){
        ACalidad = 'A';
        document.getElementById("nota_calidad").value = ACalidad;
        document.getElementById("nota_calidad").style.background = "#007000";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentGolpeSol >= 0 && porcentGolpeSol <= 2.0){
        ACalidad = 'A';
        document.getElementById("nota_calidad").value = ACalidad;
        document.getElementById("nota_calidad").style.background = "#007000";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentDeformes >= 0 && porcentDeformes <= 7.0){
        ACalidad = 'A';
        document.getElementById("nota_calidad").value = ACalidad;
        document.getElementById("nota_calidad").style.background = "#007000";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentInking >= 0 && porcentInking <= 5.0){
        ACalidad = 'A';
        document.getElementById("nota_calidad").value = ACalidad;
        document.getElementById("nota_calidad").style.background = "#007000";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentVirosis >= 0 && porcentVirosis <= 5.0){
        ACalidad = 'A';
        document.getElementById("nota_calidad").value = ACalidad;
        document.getElementById("nota_calidad").style.background = "#007000";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentBajoCalibre >= 0 && porcentBajoCalibre <= 5.0){
        ACalidad = 'A';
        document.getElementById("nota_calidad").value = ACalidad;
        document.getElementById("nota_calidad").style.background = "#007000";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentSobreCalibre >= 0 && porcentSobreCalibre <= 10.0){
        ACalidad = 'A';
        document.getElementById("nota_calidad").value = ACalidad;
        document.getElementById("nota_calidad").style.background = "#007000";
        document.getElementById("nota_calidad").style.color = "white";

    }




    //Nota B
    if(porcentFondoVerde >= 5.0001 && porcentFondoVerde <= 7.0){
        BCalidad = 'B';
        document.getElementById("nota_calidad").value = BCalidad;
        document.getElementById("nota_calidad").style.background = "#f6d547";
        document.getElementById("nota_calidad").style.color = "black";

    } else if(porcentFaltaCubrimiento >= 5.0001 && porcentFaltaCubrimiento <= 7.0){
        BCalidad = 'B';
        document.getElementById("nota_calidad").value = BCalidad;
        document.getElementById("nota_calidad").style.background = "#f6d547";
        document.getElementById("nota_calidad").style.color = "black";

    } else if(porcentHeridasCicatrizadas >= 5.0001 && porcentHeridasCicatrizadas <= 7.0){
        BCalidad = 'B';
        document.getElementById("nota_calidad").value = BCalidad;
        document.getElementById("nota_calidad").style.background = "#f6d547";
        document.getElementById("nota_calidad").style.color = "black";

    } else if(porcentRusset >= 7.0001 && porcentRusset <= 10.0){
        BCalidad = 'B';
        document.getElementById("nota_calidad").value = BCalidad;
        document.getElementById("nota_calidad").style.background = "#f6d547";
        document.getElementById("nota_calidad").style.color = "black";

    } else if(porcentManchaRoce >= 7.0001 && porcentManchaRoce <= 10.0){
        BCalidad = 'B';
        document.getElementById("nota_calidad").value = BCalidad;
        document.getElementById("nota_calidad").style.background = "#f6d547";
        document.getElementById("nota_calidad").style.color = "black";

    } else if(porcentGolpeSol >= 2.0001 && porcentGolpeSol <= 5.0){
        BCalidad = 'B';
        document.getElementById("nota_calidad").value = BCalidad;
        document.getElementById("nota_calidad").style.background = "#f6d547";
        document.getElementById("nota_calidad").style.color = "black";

    } else if(porcentDeformes >= 7.0001 && porcentDeformes <= 10.0){
        BCalidad = 'B';
        document.getElementById("nota_calidad").value = BCalidad;
        document.getElementById("nota_calidad").style.background = "#f6d547";
        document.getElementById("nota_calidad").style.color = "black";

    } else if(porcentInking >= 5.0001 && porcentInking <= 7.0){
        BCalidad = 'B';
        document.getElementById("nota_calidad").value = BCalidad;
        document.getElementById("nota_calidad").style.background = "#f6d547";
        document.getElementById("nota_calidad").style.color = "black";

    } else if(porcentVirosis >= 5.0001 && porcentVirosis <= 7.0){
        BCalidad = 'B';
        document.getElementById("nota_calidad").value = BCalidad;
        document.getElementById("nota_calidad").style.background = "#f6d547";
        document.getElementById("nota_calidad").style.color = "black";

    } else if(porcentBajoCalibre >= 5.0001 && porcentBajoCalibre <= 7.0){
        BCalidad = 'B';
        document.getElementById("nota_calidad").value = BCalidad;
        document.getElementById("nota_calidad").style.background = "#f6d547";
        document.getElementById("nota_calidad").style.color = "black";

    } else if(porcentSobreCalibre >= 10.0001 && porcentSobreCalibre <= 15.0){
        BCalidad = 'B';
        document.getElementById("nota_calidad").value = BCalidad;
        document.getElementById("nota_calidad").style.background = "#f6d547";
        document.getElementById("nota_calidad").style.color = "black";

    }




    //Nota C
    if(porcentFondoVerde >= 7.0001){
        CCalidad = 'C';
        document.getElementById("nota_calidad").value = CCalidad;
        document.getElementById("nota_calidad").style.background = "#de5c1c";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentFaltaCubrimiento >= 7.0001){
        CCalidad = 'C';
        document.getElementById("nota_calidad").value = CCalidad;
        document.getElementById("nota_calidad").style.background = "#de5c1c";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentHeridasCicatrizadas >= 7.0001){
        CCalidad = 'C';
        document.getElementById("nota_calidad").value = CCalidad;
        document.getElementById("nota_calidad").style.background = "#de5c1c";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentRusset >= 10.0001){
        CCalidad = 'C';
        document.getElementById("nota_calidad").value = CCalidad;
        document.getElementById("nota_calidad").style.background = "#de5c1c";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentManchaRoce >= 10.0001){
        CCalidad = 'C';
        document.getElementById("nota_calidad").value = CCalidad;
        document.getElementById("nota_calidad").style.background = "#de5c1c";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentGolpeSol >= 5.0001){
        CCalidad = 'C';
        document.getElementById("nota_calidad").value = CCalidad;
        document.getElementById("nota_calidad").style.background = "#de5c1c";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentDeformes >= 10.0001){
        CCalidad = 'C';
        document.getElementById("nota_calidad").value = CCalidad;
        document.getElementById("nota_calidad").style.background = "#de5c1c";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentInking >= 7.0001){
        CCalidad = 'C';
        document.getElementById("nota_calidad").value = CCalidad;
        document.getElementById("nota_calidad").style.background = "#de5c1c";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentVirosis >= 7.0001){
        CCalidad = 'C';
        document.getElementById("nota_calidad").value = CCalidad;
        document.getElementById("nota_calidad").style.background = "#de5c1c";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentBajoCalibre >= 7.0001){
        CCalidad = 'C';
        document.getElementById("nota_calidad").value = CCalidad;
        document.getElementById("nota_calidad").style.background = "#de5c1c";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentSobreCalibre >= 15.0001){
        CCalidad = 'C';
        document.getElementById("nota_calidad").value = CCalidad;
        document.getElementById("nota_calidad").style.background = "#de5c1c";
        document.getElementById("nota_calidad").style.color = "white";

    }











    //--------------------------Defectos de Condicion----------------------------//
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


    //DanoMecanico
    var DanoMecanico = Number(document.getElementById("dano_mecanico").value);
    porcentDanoMecanico = DanoMecanico*100/frutos;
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
    SumCondicion = CarozoPartido+Deshidratacion+DesgarroPeduncular+FrutaElastica+GrietaCrecimiento+SuturaAbierta+FrutosBlandos+Machucones+PuntaBlanda+
    HeridasAbiertas+DanoInsectos+Pudriciones+ResiduosQuimicos+PresenciaInsectos+DanoMecanico+OtrosCondicion;

    SumCondicionPorcent = porcentCarozoPartido+porcentDeshidratacion+porcentDesgarroPeduncular+porcentFrutaElastica+porcentGrietaCrecimiento+porcentSuturaAbierta+porcentFrutosBlandos+
    porcentMachucones+porcentPuntaBlanda+porcentHeridasAbiertas+porcentDanoInsectos+porcentPudriciones+porcentResiduosQuimicos+porcentPresenciaInsectos+porcentDanoMecanico+
    porcentOtrosCondicion;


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
   if (porcentCarozoPartido >= 0 && porcentCarozoPartido <= 3.0) {
    ACondicion = '1';
    document.getElementById("nota_condicion").value = ACondicion;
    document.getElementById("nota_condicion").style.background = "#007000";
    document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentDeshidratacion >= 0 && porcentDeshidratacion <= 2.0) {
        ACondicion = '1';
        document.getElementById("nota_condicion").value = ACondicion;
        document.getElementById("nota_condicion").style.background = "#007000";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentDesgarroPeduncular >= 0 && porcentDesgarroPeduncular <= 2.0) {
        ACondicion = '1';
        document.getElementById("nota_condicion").value = ACondicion;
        document.getElementById("nota_condicion").style.background = "#007000";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentFrutaElastica >= 0 && porcentFrutaElastica <= 3.0) {
        ACondicion = '1';
        document.getElementById("nota_condicion").value = ACondicion;
        document.getElementById("nota_condicion").style.background = "#007000";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentGrietaCrecimiento >= 0 && porcentGrietaCrecimiento <= 2.0) {
        ACondicion = '1';
        document.getElementById("nota_condicion").value = ACondicion;
        document.getElementById("nota_condicion").style.background = "#007000";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentSuturaAbierta >= 0 && porcentSuturaAbierta <= 2.0) {
        ACondicion = '1';
        document.getElementById("nota_condicion").value = ACondicion;
        document.getElementById("nota_condicion").style.background = "#007000";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentFrutosBlandos >= 0 && porcentFrutosBlandos <= 2.0) {
        ACondicion = '1';
        document.getElementById("nota_condicion").value = ACondicion;
        document.getElementById("nota_condicion").style.background = "#007000";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentMachucones >= 0 && porcentMachucones <= 4.0) {
        ACondicion = '1';
        document.getElementById("nota_condicion").value = ACondicion;
        document.getElementById("nota_condicion").style.background = "#007000";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentPuntaBlanda >= 0 && porcentPuntaBlanda <= 2.0) {
        ACondicion = '1';
        document.getElementById("nota_condicion").value = ACondicion;
        document.getElementById("nota_condicion").style.background = "#007000";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentHeridasAbiertas >= 0 && porcentHeridasAbiertas <= 2.0) {
        ACondicion = '1';
        document.getElementById("nota_condicion").value = ACondicion;
        document.getElementById("nota_condicion").style.background = "#007000";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentDanoInsectos >= 0 && porcentDanoInsectos <= 2.0) {
        ACondicion = '1';
        document.getElementById("nota_condicion").value = ACondicion;
        document.getElementById("nota_condicion").style.background = "#007000";
        document.getElementById("nota_condicion").style.color = "white";

    }






    //Nota 2
    if (porcentCarozoPartido >= 3.01 && porcentCarozoPartido <= 6.0) {
        BCondicion = '2';
        document.getElementById("nota_condicion").value = BCondicion;
        document.getElementById("nota_condicion").style.background = "#f6d547";
        document.getElementById("nota_condicion").style.color = "black";

    } else if (porcentDeshidratacion >= 2.01 && porcentDeshidratacion <= 4.0) {
        BCondicion = '2';
        document.getElementById("nota_condicion").value = BCondicion;
        document.getElementById("nota_condicion").style.background = "#f6d547";
        document.getElementById("nota_condicion").style.color = "black";

    } else if (porcentDesgarroPeduncular >= 2.01 && porcentDesgarroPeduncular <= 4.0) {
        BCondicion = '2';
        document.getElementById("nota_condicion").value = BCondicion;
        document.getElementById("nota_condicion").style.background = "#f6d547";
        document.getElementById("nota_condicion").style.color = "black";

    } else if (porcentFrutaElastica >= 3.01 && porcentFrutaElastica <= 6.0) {
        BCondicion = '2';
        document.getElementById("nota_condicion").value = BCondicion;
        document.getElementById("nota_condicion").style.background = "#f6d547";
        document.getElementById("nota_condicion").style.color = "black";

    } else if (porcentGrietaCrecimiento >= 2.01 && porcentGrietaCrecimiento <= 4.0) {
        BCondicion = '2';
        document.getElementById("nota_condicion").value = BCondicion;
        document.getElementById("nota_condicion").style.background = "#f6d547";
        document.getElementById("nota_condicion").style.color = "black";

    } else if (porcentSuturaAbierta >= 2.01 && porcentSuturaAbierta <= 4.0) {
        BCondicion = '2';
        document.getElementById("nota_condicion").value = BCondicion;
        document.getElementById("nota_condicion").style.background = "#f6d547";
        document.getElementById("nota_condicion").style.color = "black";

    } else if (porcentFrutosBlandos >= 2.01 && porcentFrutosBlandos <= 4.0) {
        BCondicion = '2';
        document.getElementById("nota_condicion").value = BCondicion;
        document.getElementById("nota_condicion").style.background = "#f6d547";
        document.getElementById("nota_condicion").style.color = "black";

    } else if (porcentMachucones >= 4.01 && porcentMachucones <= 8.0) {
        BCondicion = '2';
        document.getElementById("nota_condicion").value = BCondicion;
        document.getElementById("nota_condicion").style.background = "#f6d547";
        document.getElementById("nota_condicion").style.color = "black";

    } else if (porcentPuntaBlanda >= 2.01 && porcentPuntaBlanda <= 4.0) {
        BCondicion = '2';
        document.getElementById("nota_condicion").value = BCondicion;
        document.getElementById("nota_condicion").style.background = "#f6d547";
        document.getElementById("nota_condicion").style.color = "black";

    } else if (porcentHeridasAbiertas >= 2.01 && porcentHeridasAbiertas <= 6.0) {
        BCondicion = '2';
        document.getElementById("nota_condicion").value = BCondicion;
        document.getElementById("nota_condicion").style.background = "#f6d547";
        document.getElementById("nota_condicion").style.color = "black";

    } else if (porcentDanoInsectos >= 2.01 && porcentDanoInsectos <= 6.0) {
        BCondicion = '2';
        document.getElementById("nota_condicion").value = BCondicion;
        document.getElementById("nota_condicion").style.background = "#f6d547";
        document.getElementById("nota_condicion").style.color = "black";

    }




    //Nota 3
    if (porcentCarozoPartido >= 6.01) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentDeshidratacion >= 4.01) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentDesgarroPeduncular >= 4.01) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentFrutaElastica >= 6.01) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentGrietaCrecimiento >= 4.01) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentSuturaAbierta >= 4.01) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentFrutosBlandos >= 4.01) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentMachucones >= 8.01) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentPuntaBlanda >= 4.01) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentHeridasAbiertas >= 6.01) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentDanoInsectos >= 6.01) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    }  else if (porcentPudriciones > 0) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentPresenciaInsectos > 0) {
        CCondicion = '3';
        document.getElementById("nota_condicion").value = CCondicion;
        document.getElementById("nota_condicion").style.background = "#de5c1c";
        document.getElementById("nota_condicion").style.color = "white";

    } else if (porcentResiduosQuimicos > 0) {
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
