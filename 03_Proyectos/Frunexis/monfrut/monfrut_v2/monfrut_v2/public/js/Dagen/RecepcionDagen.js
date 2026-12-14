function MuestraRecepcionDagen(){

    //Peso de Muestra
    var pesoMuestra = Number(document.getElementById("peso_muestra").value);



    //--------------------------Defectos de Calidad----------------------------//
    //FondoVerde
    var FondoVerde = Number(document.getElementById("fondo_verde").value);
    porcentFondoVerde = FondoVerde*100/pesoMuestra;
    document.getElementById("fondo_verde_porcent").value = porcentFondoVerde.toFixed(2);

    if(FondoVerde > 0){
        document.getElementById("fondo_verde").style.borderColor = "green";
        document.getElementById("fondo_verde_porcent").style.borderColor = "green";
    } else if(FondoVerde == ""){
        document.getElementById("fondo_verde").style.borderColor = "#e2e4e6";
        document.getElementById("fondo_verde_porcent").style.borderColor = "#e2e4e6";
    }

    //Cuerudo
    var Cuerudo = Number(document.getElementById("cuerudo_severo").value);
    porcentCuerudo = Cuerudo*100/pesoMuestra;
    document.getElementById("cuerudo_severo_porcent").value = porcentCuerudo.toFixed(2);

    if(Cuerudo > 0){
        document.getElementById("cuerudo_severo").style.borderColor = "green";
        document.getElementById("cuerudo_severo_porcent").style.borderColor = "green";
    } else if(Cuerudo == ""){
        document.getElementById("cuerudo_severo").style.borderColor = "#e2e4e6";
        document.getElementById("cuerudo_severo_porcent").style.borderColor = "#e2e4e6";
    }

    //FaltaCubrimiento
    var FaltaCubrimiento = Number(document.getElementById("falta_cubrimiento").value);
    porcentFaltaCubrimiento = FaltaCubrimiento*100/pesoMuestra;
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
    porcentDeformes = Deformes*100/pesoMuestra;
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
    porcentFrutosDobles = FrutosDobles*100/pesoMuestra;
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
    porcentManchas = Manchas*100/pesoMuestra;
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
    porcentRoce = Roce*100/pesoMuestra;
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
    porcentGolpeSol = GolpeSol*100/pesoMuestra;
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
    porcentRusset = Russet*100/pesoMuestra;
    document.getElementById("russet_porcent").value = porcentRusset.toFixed(2);

    if(Russet > 0){
        document.getElementById("russet").style.borderColor = "green";
        document.getElementById("russet_porcent").style.borderColor = "green";
    } else if(Russet == ""){
        document.getElementById("russet").style.borderColor = "#e2e4e6";
        document.getElementById("russet_porcent").style.borderColor = "#e2e4e6";
    }


     //PreCalibre
     var PreCalibre          = Number(document.getElementById("pre_calibre").value);
     var porcentPreCalibre   = Number(document.getElementById("pre_calibre_porcent").value);

     if(PreCalibre > 0){
         document.getElementById("pre_calibre").style.borderColor = "green";
         document.getElementById("pre_calibre_porcent").style.borderColor = "green";
     } else if(PreCalibre == ""){
         document.getElementById("pre_calibre").style.borderColor = "#e2e4e6";
         document.getElementById("pre_calibre_porcent").style.borderColor = "#e2e4e6";
     }


    //GomaExterna
    var GomaExterna = Number(document.getElementById("goma_externa").value);
    porcentGomaExterna = GomaExterna*100/pesoMuestra;
    document.getElementById("goma_externa_porcent").value = porcentGomaExterna.toFixed(2);

    if(GomaExterna > 0){
        document.getElementById("goma_externa").style.borderColor = "green";
        document.getElementById("goma_externa_porcent").style.borderColor = "green";
    } else if(GomaExterna == ""){
        document.getElementById("goma_externa").style.borderColor = "#e2e4e6";
        document.getElementById("goma_externa_porcent").style.borderColor = "#e2e4e6";
    }


    //OtrosCalidad
    var OtrosCalidad = Number(document.getElementById("otros_calidad").value);
    porcentOtrosCalidad = OtrosCalidad*100/pesoMuestra;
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
    porcentDescuentoExtra = DescuentoExtra*100/pesoMuestra;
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
    var SumCalidad = FondoVerde+Cuerudo+FaltaCubrimiento+Deformes+FrutosDobles+Manchas+Roce+GolpeSol+Russet+PreCalibre+GomaExterna+OtrosCalidad+DescuentoExtra;

    document.getElementById("sum_calidad").value = SumCalidad.toFixed(0);

    if(SumCalidad > 0){
        document.getElementById("sum_calidad").style.borderColor = "green";
    } else if(SumCalidad == ""){
        document.getElementById("sum_calidad").style.borderColor = "#e2e4e6";
    }

    //CALIDAD PORCENTAJE
    var SumCalidadPorcent = porcentFondoVerde+porcentCuerudo+porcentFaltaCubrimiento+porcentDeformes+porcentFrutosDobles+porcentManchas+porcentRoce+porcentGolpeSol+
    porcentRusset+porcentPreCalibre+porcentGomaExterna+porcentOtrosCalidad+porcentDescuentoExtra;


    document.getElementById("sum_calidad_porcent").value = SumCalidadPorcent.toFixed(2);

    if(SumCalidadPorcent > 0){
        document.getElementById("sum_calidad_porcent").style.borderColor = "green";
    } else if(SumCalidadPorcent == ""){
        document.getElementById("sum_calidad_porcent").style.borderColor = "#e2e4e6";
    }


















     //--------------------------Defectos de Condición----------------------------//
     //AusenciaPedunculo
     var AusenciaPedunculo = Number(document.getElementById("ausencia_pedunculo").value);
     porcentAusenciaPedunculo = AusenciaPedunculo*100/pesoMuestra;
     document.getElementById("ausencia_pedunculo_porcent").value = porcentAusenciaPedunculo.toFixed(2);

     if(AusenciaPedunculo > 0){
         document.getElementById("ausencia_pedunculo").style.borderColor = "green";
         document.getElementById("ausencia_pedunculo_porcent").style.borderColor = "green";
     } else if(AusenciaPedunculo == ""){
         document.getElementById("ausencia_pedunculo").style.borderColor = "#e2e4e6";
         document.getElementById("ausencia_pedunculo_porcent").style.borderColor = "#e2e4e6";
     }

     //ChanchitoBlanco
     var ChanchitoBlanco = Number(document.getElementById("chanchito_blanco").value);
     porcentChanchitoBlanco = ChanchitoBlanco*100/pesoMuestra;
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
     porcentDanoPolillas = DanoPolillas*100/pesoMuestra;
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
     porcentDeshidratacion = Deshidratacion*100/pesoMuestra;
     document.getElementById("deshidratacion_porcent").value = porcentDeshidratacion.toFixed(2);

     if(Deshidratacion > 0){
         document.getElementById("deshidratacion").style.borderColor = "green";
         document.getElementById("deshidratacion_porcent").style.borderColor = "green";
     } else if(Deshidratacion == ""){
         document.getElementById("deshidratacion").style.borderColor = "#e2e4e6";
         document.getElementById("deshidratacion_porcent").style.borderColor = "#e2e4e6";
     }

     //DegarroPeduncular
     var DegarroPeduncular = Number(document.getElementById("desgarro_peduncular").value);
     porcentDegarroPeduncular = DegarroPeduncular*100/pesoMuestra;
     document.getElementById("desgarro_peduncular_porcent").value = porcentDegarroPeduncular.toFixed(2);

     if(DegarroPeduncular > 0){
         document.getElementById("desgarro_peduncular").style.borderColor = "green";
         document.getElementById("desgarro_peduncular_porcent").style.borderColor = "green";
     } else if(DegarroPeduncular == ""){
         document.getElementById("desgarro_peduncular").style.borderColor = "#e2e4e6";
         document.getElementById("desgarro_peduncular_porcent").style.borderColor = "#e2e4e6";
     }

     //EscamaSanJose
     var EscamaSanJose = Number(document.getElementById("escama_san_jose").value);
     porcentEscamaSanJose = EscamaSanJose*100/pesoMuestra;
     document.getElementById("escama_san_jose_porcent").value = porcentEscamaSanJose.toFixed(2);

     if(EscamaSanJose > 0){
         document.getElementById("escama_san_jose").style.borderColor = "green";
         document.getElementById("escama_san_jose_porcent").style.borderColor = "green";
     } else if(EscamaSanJose == ""){
         document.getElementById("escama_san_jose").style.borderColor = "#e2e4e6";
         document.getElementById("escama_san_jose_porcent").style.borderColor = "#e2e4e6";
     }

     //Sobremadurez
     var Sobremadurez = Number(document.getElementById("sobremadurez").value);
     porcentSobremadurez = Sobremadurez*100/pesoMuestra;
     document.getElementById("sobremadurez_porcent").value = porcentSobremadurez.toFixed(2);

     if(Sobremadurez > 0){
         document.getElementById("sobremadurez").style.borderColor = "green";
         document.getElementById("sobremadurez_porcent").style.borderColor = "green";
     } else if(Sobremadurez == ""){
         document.getElementById("sobremadurez").style.borderColor = "#e2e4e6";
         document.getElementById("sobremadurez_porcent").style.borderColor = "#e2e4e6";
     }

     //FrutaBlanda
     var FrutaBlanda = Number(document.getElementById("fruta_blanda").value);
     porcentFrutaBlanda = FrutaBlanda*100/pesoMuestra;
     document.getElementById("fruta_blanda_porcent").value = porcentFrutaBlanda.toFixed(2);

     if(FrutaBlanda > 0){
         document.getElementById("fruta_blanda").style.borderColor = "green";
         document.getElementById("fruta_blanda_porcent").style.borderColor = "green";
     } else if(FrutaBlanda == ""){
         document.getElementById("fruta_blanda").style.borderColor = "#e2e4e6";
         document.getElementById("fruta_blanda_porcent").style.borderColor = "#e2e4e6";
     }

     //Partiduras
     var Partiduras = Number(document.getElementById("partidura").value);
     porcentPartiduras = Partiduras*100/pesoMuestra;
     document.getElementById("partidura_porcent").value = porcentPartiduras.toFixed(2);

     if(Partiduras > 0){
         document.getElementById("partidura").style.borderColor = "green";
         document.getElementById("partidura_porcent").style.borderColor = "green";
     } else if(Partiduras == ""){
         document.getElementById("partidura").style.borderColor = "#e2e4e6";
         document.getElementById("partidura_porcent").style.borderColor = "#e2e4e6";
     }

     //SturaAbierta
     var SturaAbierta = Number(document.getElementById("sutura_abierta").value);
     porcentSturaAbierta = SturaAbierta*100/pesoMuestra;
     document.getElementById("sutura_abierta_porcent").value = porcentSturaAbierta.toFixed(2);

     if(SturaAbierta > 0){
         document.getElementById("sutura_abierta").style.borderColor = "green";
         document.getElementById("sutura_abierta_porcent").style.borderColor = "green";
     } else if(SturaAbierta == ""){
         document.getElementById("sutura_abierta").style.borderColor = "#e2e4e6";
         document.getElementById("sutura_abierta_porcent").style.borderColor = "#e2e4e6";
     }

     //HeridaAbierta
     var HeridaAbierta = Number(document.getElementById("herida_abierta").value);
     porcentHeridaAbierta = HeridaAbierta*100/pesoMuestra;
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
     porcentHeridaCicatrizada = HeridaCicatrizada*100/pesoMuestra;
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
     porcentMachucones = Machucones*100/pesoMuestra;
     document.getElementById("machucon_porcent").value = porcentMachucones.toFixed(2);

     if(Machucones > 0){
         document.getElementById("machucon").style.borderColor = "green";
         document.getElementById("machucon_porcent").style.borderColor = "green";
     } else if(Machucones == ""){
         document.getElementById("machucon").style.borderColor = "#e2e4e6";
         document.getElementById("machucon_porcent").style.borderColor = "#e2e4e6";
     }

     //Pudricion
     var Pudricion = Number(document.getElementById("pudricion").value);
     porcentPudricion = Pudricion*100/pesoMuestra;
     document.getElementById("pudricion_porcent").value = porcentPudricion.toFixed(2);

     if(Pudricion > 0){
         document.getElementById("pudricion").style.borderColor = "green";
         document.getElementById("pudricion_porcent").style.borderColor = "green";
     } else if(Pudricion == ""){
         document.getElementById("pudricion").style.borderColor = "#e2e4e6";
         document.getElementById("pudricion_porcent").style.borderColor = "#e2e4e6";
     }

     //Residuos
     var Residuos = Number(document.getElementById("residuo").value);
     porcentResiduos = Residuos*100/pesoMuestra;
     document.getElementById("residuo_porcent").value = porcentResiduos.toFixed(2);

     if(Residuos > 0){
         document.getElementById("residuo").style.borderColor = "green";
         document.getElementById("residuo_porcent").style.borderColor = "green";
     } else if(Residuos == ""){
         document.getElementById("residuo").style.borderColor = "#e2e4e6";
         document.getElementById("residuo_porcent").style.borderColor = "#e2e4e6";
     }

     //HombrosBlandos
     var HombrosBlandos = Number(document.getElementById("hombros_blandos").value);
     porcentHombrosBlandos = HombrosBlandos*100/pesoMuestra;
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
     porcentQuemadoSol = QuemadoSol*100/pesoMuestra;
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
     porcentOtrosCondicion = OtrosCondicion*100/pesoMuestra;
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
    var SumCondicion =  AusenciaPedunculo+ChanchitoBlanco+DanoPolillas+Deshidratacion+DegarroPeduncular+EscamaSanJose+Sobremadurez+FrutaBlanda+Partiduras+
    SturaAbierta+HeridaAbierta+HeridaCicatrizada+Machucones+Pudricion+Residuos+HombrosBlandos+QuemadoSol+OtrosCondicion;

    document.getElementById("sum_condicion").value = SumCondicion.toFixed(0);

    if(SumCondicion > 0){
        document.getElementById("sum_condicion").style.borderColor = "green";
    } else if(SumCondicion == ""){
        document.getElementById("sum_condicion").style.borderColor = "#e2e4e6";
    }

    //CONDICION PORCENTAJE
    var SumCondicionPorcent = porcentAusenciaPedunculo+porcentChanchitoBlanco+porcentDanoPolillas+porcentDeshidratacion+porcentDegarroPeduncular+porcentEscamaSanJose+porcentSobremadurez+porcentFrutaBlanda+porcentPartiduras+
    porcentSturaAbierta+porcentHeridaAbierta+porcentHeridaCicatrizada+porcentMachucones+porcentPudricion+porcentResiduos+porcentHombrosBlandos+porcentQuemadoSol+porcentOtrosCondicion;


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
    var Exportable = pesoMuestra-Comercial;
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
