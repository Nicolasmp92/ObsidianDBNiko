function MuestraProcesosPeras() {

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


    //ColoracionSevera
    var ColoracionSevera = Number(document.getElementById("coloracion_severa").value);
    porcentColoracionSevera = ColoracionSevera*100/frutos;
    document.getElementById("coloracion_severa_porcent").value = porcentColoracionSevera.toFixed(2);

    if(ColoracionSevera > 0){
        document.getElementById("coloracion_severa").style.borderColor = "green";
        document.getElementById("coloracion_severa_porcent").style.borderColor = "green";
    } else if(ColoracionSevera == ""){
        document.getElementById("coloracion_severa").style.borderColor = "#e2e4e6";
        document.getElementById("coloracion_severa_porcent").style.borderColor = "#e2e4e6";
    }


    //Descalibre
    var Descalibre = Number(document.getElementById("descalibre").value);
    porcentDescalibre = Descalibre*100/frutos;
    document.getElementById("descalibre_porcent").value = porcentDescalibre.toFixed(2);

    if(Descalibre > 0){
        document.getElementById("descalibre").style.borderColor = "green";
        document.getElementById("descalibre_porcent").style.borderColor = "green";
    } else if(Descalibre == ""){
        document.getElementById("descalibre").style.borderColor = "#e2e4e6";
        document.getElementById("descalibre_porcent").style.borderColor = "#e2e4e6";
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


    //HeridaCicatrizada
    var HeridaCicatrizada = Number(document.getElementById("herida_cicatrizada").value);
    porcentHeridaCicatrizada = HeridaCicatrizada*100/frutos;
    document.getElementById("herida_cicatrizada_porcent").value = porcentHeridaCicatrizada.toFixed(2);

    if(HeridaCicatrizada > 0){
        document.getElementById("herida_cicatrizada").style.borderColor = "green";
        document.getElementById("herida_cicatrizada_porcent").style.borderColor = "green";
    } else if(HeridaCicatrizada == ""){
        document.getElementById("herida_cicatrizada").style.borderColor = "#e2e4e6";
        document.getElementById("herida_cicatrizada_porcent").style.borderColor = "#e2e4e6";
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


    //CuelloCurvoSevero
    var CuelloCurvoSevero = Number(document.getElementById("cuello_curvo_severo").value);
    porcentCuelloCurvoSevero = CuelloCurvoSevero*100/frutos;
    document.getElementById("cuello_curvo_severo_porcent").value = porcentCuelloCurvoSevero.toFixed(2);

    if(CuelloCurvoSevero > 0){
        document.getElementById("cuello_curvo_severo").style.borderColor = "green";
        document.getElementById("cuello_curvo_severo_porcent").style.borderColor = "green";
    } else if(CuelloCurvoSevero == ""){
        document.getElementById("cuello_curvo_severo").style.borderColor = "#e2e4e6";
        document.getElementById("cuello_curvo_severo_porcent").style.borderColor = "#e2e4e6";
    }


    //DanoHeladas
    var DanoHeladas = Number(document.getElementById("dano_heladas").value);
    porcentDanoHeladas = DanoHeladas*100/frutos;
    document.getElementById("dano_heladas_porcent").value = porcentDanoHeladas.toFixed(2);

    if(DanoHeladas > 0){
        document.getElementById("dano_heladas").style.borderColor = "green";
        document.getElementById("dano_heladas_porcent").style.borderColor = "green";
    } else if(DanoHeladas == ""){
        document.getElementById("dano_heladas").style.borderColor = "#e2e4e6";
        document.getElementById("dano_heladas_porcent").style.borderColor = "#e2e4e6";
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


    //PedunculoCortado
    var PedunculoCortado = Number(document.getElementById("pedunculo_cortado").value);
    porcentPedunculoCortado = PedunculoCortado*100/frutos;
    document.getElementById("pedunculo_cortado_porcent").value = porcentPedunculoCortado.toFixed(2);

    if(PedunculoCortado > 0){
        document.getElementById("pedunculo_cortado").style.borderColor = "green";
        document.getElementById("pedunculo_cortado_porcent").style.borderColor = "green";
    } else if(PedunculoCortado == ""){
        document.getElementById("pedunculo_cortado").style.borderColor = "#e2e4e6";
        document.getElementById("pedunculo_cortado_porcent").style.borderColor = "#e2e4e6";
    }


    //SinPedunculo
    var SinPedunculo = Number(document.getElementById("sin_pedunculo").value);
    porcentSinPedunculo = SinPedunculo*100/frutos;
    document.getElementById("sin_pedunculo_porcent").value = porcentSinPedunculo.toFixed(2);

    if(SinPedunculo > 0){
        document.getElementById("sin_pedunculo").style.borderColor = "green";
        document.getElementById("sin_pedunculo_porcent").style.borderColor = "green";
    } else if(SinPedunculo == ""){
        document.getElementById("sin_pedunculo").style.borderColor = "#e2e4e6";
        document.getElementById("sin_pedunculo_porcent").style.borderColor = "#e2e4e6";
    }


    //PresenciaInsectos
    var PresenciaInsectos = Number(document.getElementById("presencia_insecto").value);
    porcentPresenciaInsectos = PresenciaInsectos*100/frutos;
    document.getElementById("presencia_insecto_porcent").value = porcentPresenciaInsectos.toFixed(2);

    if(PresenciaInsectos > 0){
        document.getElementById("presencia_insecto").style.borderColor = "green";
        document.getElementById("presencia_insecto_porcent").style.borderColor = "green";
    } else if(PresenciaInsectos == ""){
        document.getElementById("presencia_insecto").style.borderColor = "#e2e4e6";
        document.getElementById("presencia_insecto_porcent").style.borderColor = "#e2e4e6";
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



    //SIN SUMA
    //SOBRECALIBRE


    //SUM CALIDAD
    SumCalidad        = BajoCalibre+FondoAmarillo+FaltaCubrimiento+Manchas+Roce+Russet+ColoracionSevera+Descalibre+GolpeSol+
    Ramaleo+Deformes+HeridaCicatrizada+Litiasis+CuelloCurvoSevero+DanoHeladas+DanoGranizo+PedunculoCortado+SinPedunculo+
    PresenciaInsectos+Venturia+OtrosCalidad;

    SumCalidadPorcent = porcentBajoCalibre+porcentFondoAmarillo+porcentFaltaCubrimiento+porcentManchas+porcentRoce+porcentRusset+porcentColoracionSevera+porcentDescalibre+
    porcentGolpeSol+porcentRamaleo+porcentDeformes+porcentHeridaCicatrizada+porcentLitiasis+porcentCuelloCurvoSevero+porcentDanoHeladas+porcentDanoGranizo+porcentPedunculoCortado+
    porcentSinPedunculo+porcentPresenciaInsectos+porcentVenturia+porcentOtrosCalidad;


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
     if(porcentFondoAmarillo >= 0 && porcentFondoAmarillo <= 5.0){
        ACalidad = 'A';
        document.getElementById("nota_calidad").value = ACalidad;
        document.getElementById("nota_calidad").style.background = "#007000";
        document.getElementById("nota_calidad").style.color = "white";
    } else if(porcentDanoGranizo >= 0 && porcentDanoGranizo <= 5.0){
        ACalidad = 'A';
        document.getElementById("nota_calidad").value = ACalidad;
        document.getElementById("nota_calidad").style.background = "#007000";
        document.getElementById("nota_calidad").style.color = "white";
    } else if(porcentDanoHeladas >= 0 && porcentDanoHeladas <= 5.0){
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
    } else if (porcentHeridaCicatrizada >= 0 && porcentHeridaCicatrizada <= 5.0) {
        ACalidad = 'A';
        document.getElementById("nota_calidad").value = ACalidad;
        document.getElementById("nota_calidad").style.background = "#007000";
        document.getElementById("nota_calidad").style.color = "white";
    } else if(porcentGolpeSol >= 0 && porcentGolpeSol <= 2.0){
        ACalidad = 'A';
        document.getElementById("nota_calidad").value = ACalidad;
        document.getElementById("nota_calidad").style.background = "#007000";
        document.getElementById("nota_calidad").style.color = "white";
    } else if(porcentLitiasis >= 0 && porcentLitiasis <= 7.0){
        ACalidad = 'A';
        document.getElementById("nota_calidad").value = ACalidad;
        document.getElementById("nota_calidad").style.background = "#007000";
        document.getElementById("nota_calidad").style.color = "white";
    } else if(porcentManchas >= 0 && porcentManchas <= 7.0){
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
    } else if(porcentRusset >= 0 && porcentRusset <= 7.0){
        ACalidad = 'A';
        document.getElementById("nota_calidad").value = ACalidad;
        document.getElementById("nota_calidad").style.background = "#007000";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentCruceCategoria >= 0 && porcentCruceCategoria <= 10.0){
        ACalidad = 'A';
        document.getElementById("nota_calidad").value = ACalidad;
        document.getElementById("nota_calidad").style.background = "#007000";
        document.getElementById("nota_calidad").style.color = "white";
    }




    //Nota B
    if(porcentFondoAmarillo >= 5.0001 && porcentFondoAmarillo <= 7.0){
        BCalidad = 'B';
        document.getElementById("nota_calidad").value = BCalidad;
        document.getElementById("nota_calidad").style.background = "#f6d547";
        document.getElementById("nota_calidad").style.color = "black";
    } else if(porcentDanoGranizo >= 5.0001 && porcentDanoGranizo <= 7.0){
        BCalidad = 'B';
        document.getElementById("nota_calidad").value = BCalidad;
        document.getElementById("nota_calidad").style.background = "#f6d547";
        document.getElementById("nota_calidad").style.color = "black";
    } else if(porcentDanoHeladas >= 5.0001 && porcentDanoHeladas <= 7.0){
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
    } else if (porcentHeridaCicatrizada >= 5.0001 && porcentHeridaCicatrizada <= 7.0) {
        BCalidad = 'B';
        document.getElementById("nota_calidad").value = BCalidad;
        document.getElementById("nota_calidad").style.background = "#f6d547";
        document.getElementById("nota_calidad").style.color = "black";
    } else if(porcentGolpeSol >= 2.0001 && porcentGolpeSol <= 5.0){
        BCalidad = 'B';
        document.getElementById("nota_calidad").value = BCalidad;
        document.getElementById("nota_calidad").style.background = "#f6d547";
        document.getElementById("nota_calidad").style.color = "black";
    } else if(porcentLitiasis >= 7.0001 && porcentLitiasis <= 10.0){
        BCalidad = 'B';
        document.getElementById("nota_calidad").value = BCalidad;
        document.getElementById("nota_calidad").style.background = "#f6d547";
        document.getElementById("nota_calidad").style.color = "black";
    } else if(porcentManchas >= 7.0001 && porcentManchas <= 10.0){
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
    } else if(porcentRusset >= 7.0001 && porcentRusset <= 10.0){
        BCalidad = 'B';
        document.getElementById("nota_calidad").value = BCalidad;
        document.getElementById("nota_calidad").style.background = "#f6d547";
        document.getElementById("nota_calidad").style.color = "black";

    } else if(porcentCruceCategoria >= 10.0001 && porcentCruceCategoria <= 15.0){
        BCalidad = 'B';
        document.getElementById("nota_calidad").value = BCalidad;
        document.getElementById("nota_calidad").style.background = "#f6d547";
        document.getElementById("nota_calidad").style.color = "black";
    }





    //Nota C
    if(porcentFondoAmarillo >= 7.0001){
        CCalidad = 'C';
        document.getElementById("nota_calidad").value = CCalidad;
        document.getElementById("nota_calidad").style.background = "#de5c1c";
        document.getElementById("nota_calidad").style.color = "white";
    } else if(porcentDanoGranizo >= 7.0001){
        CCalidad = 'C';
        document.getElementById("nota_calidad").value = CCalidad;
        document.getElementById("nota_calidad").style.background = "#de5c1c";
        document.getElementById("nota_calidad").style.color = "white";
    } else if(porcentDanoHeladas >= 7.0001){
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
    } else if (porcentHeridaCicatrizada >= 7.0001) {
        CCalidad = 'C';
        document.getElementById("nota_calidad").value = CCalidad;
        document.getElementById("nota_calidad").style.background = "#de5c1c";
        document.getElementById("nota_calidad").style.color = "white";
    } else if(porcentGolpeSol >= 5.0001){
        CCalidad = 'C';
        document.getElementById("nota_calidad").value = CCalidad;
        document.getElementById("nota_calidad").style.background = "#de5c1c";
        document.getElementById("nota_calidad").style.color = "white";
    } else if(porcentLitiasis >= 10.0001){
        CCalidad = 'C';
        document.getElementById("nota_calidad").value = CCalidad;
        document.getElementById("nota_calidad").style.background = "#de5c1c";
        document.getElementById("nota_calidad").style.color = "white";
    } else if(porcentManchas >= 10.0001){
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
    } else if(porcentRusset >= 10.0001){
        CCalidad = 'C';
        document.getElementById("nota_calidad").value = CCalidad;
        document.getElementById("nota_calidad").style.background = "#de5c1c";
        document.getElementById("nota_calidad").style.color = "white";

    } else if(porcentCruceCategoria >= 15.0001){
        CCalidad = 'C';
        document.getElementById("nota_calidad").value = CCalidad;
        document.getElementById("nota_calidad").style.background = "#de5c1c";
        document.getElementById("nota_calidad").style.color = "white";
    }

















    //--------------------------Defectos de Condicion----------------------------//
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


     //FrutosBlandos
     var FrutosBlandos = Number(document.getElementById("frutos_blandos").value);
     porcentFrutosBlandos = FrutosBlandos*100/frutos;
     document.getElementById("frutos_blandos_porcent").value = porcentFrutosBlandos.toFixed(2);

     if(FrutosBlandos > 0){
         document.getElementById("frutos_blandos").style.borderColor = "green";
         document.getElementById("frutos_blandos_porcent").style.borderColor = "green";
     } else if(FrutosBlandos == ""){
         document.getElementById("frutos_blandos").style.borderColor = "#e2e4e6";
         document.getElementById("frutos_blandos_porcent").style.borderColor = "#e2e4e6";
     }


     //SobremadurezInterna
     var SobremadurezInterna = Number(document.getElementById("sobremadurez_interno").value);
     porcentSobremadurezInterna = SobremadurezInterna*100/frutos;
     document.getElementById("sobremadurez_interno_porcent").value = porcentSobremadurezInterna.toFixed(2);

     if(SobremadurezInterna > 0){
         document.getElementById("sobremadurez_interno").style.borderColor = "green";
         document.getElementById("sobremadurez_interno_porcent").style.borderColor = "green";
     } else if(SobremadurezInterna == ""){
         document.getElementById("sobremadurez_interno").style.borderColor = "#e2e4e6";
         document.getElementById("sobremadurez_interno_porcent").style.borderColor = "#e2e4e6";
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
    SumCondicion = ChanchitoBlanco+DanoPolillas+DesgarroPeduncular+Deshidratacion+Escamas+GrietaCrecimiento+HeridaPeduncular+HeridasAbiertas+Machucones+
    Partiduras+Pudriciones+QuemadoSol+ResiduosQuimicos+Sobremadurez+FrutosBlandos+SobremadurezInterna+DanoMecanico+DanoQuimico+OtrosCondicion;

    SumCondicionPorcent = porcentChanchitoBlanco+porcentDanoPolillas+porcentDesgarroPeduncular+porcentDeshidratacion+porcentEscamas+porcentGrietaCrecimiento+
    porcentHeridaPeduncular+porcentHeridasAbiertas+porcentMachucones+porcentPartiduras+porcentPudriciones+porcentQuemadoSol+porcentResiduosQuimicos+porcentSobremadurez+
    porcentFrutosBlandos+porcentSobremadurezInterna+porcentDanoMecanico+porcentDanoQuimico+porcentOtrosCondicion;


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
        if (porcentDesgarroPeduncular >= 0 && porcentDesgarroPeduncular <= 2.0) {
            ACondicion = '1';
            document.getElementById("nota_condicion").value = ACondicion;
            document.getElementById("nota_condicion").style.background = "#007000";
            document.getElementById("nota_condicion").style.color = "white";
        } else if (porcentGrietaCrecimiento >= 0 && porcentGrietaCrecimiento <= 2.0) {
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
        }  else if (porcentMachucones >= 0 && porcentMachucones <= 4.0) {
            ACondicion = '1';
            document.getElementById("nota_condicion").value = ACondicion;
            document.getElementById("nota_condicion").style.background = "#007000";
            document.getElementById("nota_condicion").style.color = "white";
        } else if (porcentPartiduras >= 0 && porcentPartiduras <= 2.0) {
            ACondicion = '1';
            document.getElementById("nota_condicion").value = ACondicion;
            document.getElementById("nota_condicion").style.background = "#007000";
            document.getElementById("nota_condicion").style.color = "white";
        }else if (porcentQuemadoSol >= 0 && porcentQuemadoSol <= 2.0) {
            ACondicion = '1';
            document.getElementById("nota_condicion").value = ACondicion;
            document.getElementById("nota_condicion").style.background = "#007000";
            document.getElementById("nota_condicion").style.color = "white";
        } else if (porcentSobremadurez >= 0 && porcentSobremadurez <= 2.0) {
            ACondicion = '1';
            document.getElementById("nota_condicion").value = ACondicion;
            document.getElementById("nota_condicion").style.background = "#007000";
            document.getElementById("nota_condicion").style.color = "white";
        }

        //Nota 2
        if (porcentDesgarroPeduncular >= 2.0001 && porcentDesgarroPeduncular <= 4.0) {
            BCondicion = '2';
            document.getElementById("nota_condicion").value = BCondicion;
            document.getElementById("nota_condicion").style.background = "#f6d547";
            document.getElementById("nota_condicion").style.color = "black";
        } else if (porcentDeshidratacion > 0 && porcentDeshidratacion <= 3.0) {
            BCondicion = '2';
            document.getElementById("nota_condicion").value = BCondicion;
            document.getElementById("nota_condicion").style.background = "#f6d547";
            document.getElementById("nota_condicion").style.color = "black";
        } else if (porcentGrietaCrecimiento >= 2.0001 && porcentGrietaCrecimiento <= 4.0) {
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
        }  else if (porcentMachucones >= 4.0001 && porcentMachucones <= 8.0) {
            BCondicion = '2';
            document.getElementById("nota_condicion").value = BCondicion;
            document.getElementById("nota_condicion").style.background = "#f6d547";
            document.getElementById("nota_condicion").style.color = "black";
        } else if (porcentPartiduras >= 2.0001 && porcentPartiduras <= 4.0) {
            BCondicion = '2';
            document.getElementById("nota_condicion").value = BCondicion;
            document.getElementById("nota_condicion").style.background = "#f6d547";
            document.getElementById("nota_condicion").style.color = "black";
        } else if (porcentPudriciones > 0 && porcentPudriciones <= 2.0) {
            BCondicion = '2';
            document.getElementById("nota_condicion").value = BCondicion;
            document.getElementById("nota_condicion").style.background = "#f6d547";
            document.getElementById("nota_condicion").style.color = "black";
        } else if (porcentQuemadoSol >= 2.0001 && porcentQuemadoSol <= 4.0) {
            BCondicion = '2';
            document.getElementById("nota_condicion").value = BCondicion;
            document.getElementById("nota_condicion").style.background = "#f6d547";
            document.getElementById("nota_condicion").style.color = "black";
        } else if (porcentSobremadurez >= 2.0001 && porcentSobremadurez <= 4.0) {
            BCondicion = '2';
            document.getElementById("nota_condicion").value = BCondicion;
            document.getElementById("nota_condicion").style.background = "#f6d547";
            document.getElementById("nota_condicion").style.color = "black";
        }



        //Nota 3
        if (porcentChanchitoBlanco > 0) {
            CCondicion = '3';
            document.getElementById("nota_condicion").value = CCondicion;
            document.getElementById("nota_condicion").style.background = "#de5c1c";
            document.getElementById("nota_condicion").style.color = "white";
        } else if (porcentDanoPolillas > 0) {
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
        } else if (porcentEscamas > 0) {
            CCondicion = '3';
            document.getElementById("nota_condicion").value = CCondicion;
            document.getElementById("nota_condicion").style.background = "#de5c1c";
            document.getElementById("nota_condicion").style.color = "white";
        } else if (porcentGrietaCrecimiento >= 4.0001) {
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
        } else if (porcentMachucones >= 8.0001) {
            CCondicion = '3';
            document.getElementById("nota_condicion").value = CCondicion;
            document.getElementById("nota_condicion").style.background = "#de5c1c";
            document.getElementById("nota_condicion").style.color = "white";
        } else if (porcentPartiduras >= 4.0001) {
            CCondicion = '3';
            document.getElementById("nota_condicion").value = CCondicion;
            document.getElementById("nota_condicion").style.background = "#de5c1c";
            document.getElementById("nota_condicion").style.color = "white";
        } else if (porcentPudriciones > 2.0001) {
            CCondicion = '3';
            document.getElementById("nota_condicion").value = CCondicion;
            document.getElementById("nota_condicion").style.background = "#de5c1c";
            document.getElementById("nota_condicion").style.color = "white";
        } else if (porcentQuemadoSol >= 4.0001) {
            CCondicion = '3';
            document.getElementById("nota_condicion").value = CCondicion;
            document.getElementById("nota_condicion").style.background = "#de5c1c";
            document.getElementById("nota_condicion").style.color = "white";
        } else if (porcentResiduosQuimicos > 0) {
            CCondicion = '3';
            document.getElementById("nota_condicion").value = CCondicion;
            document.getElementById("nota_condicion").style.background = "#de5c1c";
            document.getElementById("nota_condicion").style.color = "white";
        } else if (porcentDanoQuimico > 0) {
            CCondicion = '3';
            document.getElementById("nota_condicion").value = CCondicion;
            document.getElementById("nota_condicion").style.background = "#de5c1c";
            document.getElementById("nota_condicion").style.color = "white";
        } else if (porcentSobremadurez >= 4.0001) {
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
