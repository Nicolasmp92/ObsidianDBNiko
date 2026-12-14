function MuestraRecepcionCerezas(){

    //Peso de Muestra
    var pesoMuestra = Number(document.getElementById("peso_muestra").value);



    //--------------------------Defectos de Calidad----------------------------//
    //FaltaColor
    var FaltaColor = Number(document.getElementById("falta_color").value);
    var porcentFaltaColor = Number(document.getElementById("falta_color_porcent").value);
    // porcentFaltaColor = FaltaColor*100/pesoMuestra;
    // document.getElementById("falta_color_porcent").value = porcentFaltaColor.toFixed(2);

    if(FaltaColor > 0){
        document.getElementById("falta_color").style.borderColor = "green";
        document.getElementById("falta_color_porcent").style.borderColor = "green";
    } else if(FaltaColor == ""){
        document.getElementById("falta_color").style.borderColor = "#e2e4e6";
        document.getElementById("falta_color_porcent").style.borderColor = "#e2e4e6";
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
    var FrutosDobles = Number(document.getElementById("frutos_dobles").value);
    porcentFrutosDobles = FrutosDobles*100/pesoMuestra;
    document.getElementById("frutos_dobles_porcent").value = porcentFrutosDobles.toFixed(2);

    if(FrutosDobles > 0){
        document.getElementById("frutos_dobles").style.borderColor = "green";
        document.getElementById("frutos_dobles_porcent").style.borderColor = "green";
    } else if(FrutosDobles == ""){
        document.getElementById("frutos_dobles").style.borderColor = "#e2e4e6";
        document.getElementById("frutos_dobles_porcent").style.borderColor = "#e2e4e6";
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


    //PreCalibre
    var PreCalibre          = Number(document.getElementById("precalibre").value);
    var porcentPreCalibre   = Number(document.getElementById("precalibre_porcent").value);
    // porcentFaltaColor = FaltaColor*100/pesoMuestra;
    // document.getElementById("falta_color_porcent").value = porcentFaltaColor.toFixed(2);

    if(PreCalibre > 0){
        document.getElementById("precalibre").style.borderColor = "green";
        document.getElementById("precalibre_porcent").style.borderColor = "green";
    } else if(PreCalibre == ""){
        document.getElementById("precalibre").style.borderColor = "#e2e4e6";
        document.getElementById("precalibre_porcent").style.borderColor = "#e2e4e6";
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


    //SuturaCompleta
    var SuturaCompleta = Number(document.getElementById("sutura_completa").value);
    porcentSuturaCompleta = SuturaCompleta*100/pesoMuestra;
    document.getElementById("sutura_completa_porcent").value = porcentSuturaCompleta.toFixed(2);

    if(SuturaCompleta > 0){
        document.getElementById("sutura_completa").style.borderColor = "green";
        document.getElementById("sutura_completa_porcent").style.borderColor = "green";
    } else if(SuturaCompleta == ""){
        document.getElementById("sutura_completa").style.borderColor = "#e2e4e6";
        document.getElementById("sutura_completa_porcent").style.borderColor = "#e2e4e6";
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


    //DEFECTOS NO SUMADOS
    //FaltaColor+PreCalibre



    //SUMATORIAS DE CALIDAD
    //CALIDAD FRUTOS
    var SumCalidad = PreCalibre+FaltaColor+Deformes+FrutosDobles+GolpeSol+Manchas+Russet+SuturaCompleta+OtrosCalidad+DescuentoExtra;

    document.getElementById("sum_calidad").value = SumCalidad.toFixed(0);

    if(SumCalidad > 0){
        document.getElementById("sum_calidad").style.borderColor = "green";
    } else if(SumCalidad == ""){
        document.getElementById("sum_calidad").style.borderColor = "#e2e4e6";
    }

    //CALIDAD PORCENTAJE
    var SumCalidadPorcent = porcentPreCalibre+porcentFaltaColor+porcentDeformes+porcentFrutosDobles+porcentGolpeSol+porcentManchas+porcentRusset+porcentSuturaCompleta+porcentOtrosCalidad+porcentDescuentoExtra;


    document.getElementById("sum_calidad_porcent").value = SumCalidadPorcent.toFixed(2);

    if(SumCalidadPorcent > 0){
        document.getElementById("sum_calidad_porcent").style.borderColor = "green";
    } else if(SumCalidadPorcent == ""){
        document.getElementById("sum_calidad_porcent").style.borderColor = "#e2e4e6";
    }


















     //--------------------------Defectos de Condición----------------------------//
    //AusenciaPedicelo
    var AusenciaPedicelo = Number(document.getElementById("ausencia_pedicelo").value);
    porcentAusenciaPedicelo = AusenciaPedicelo*100/pesoMuestra;
    document.getElementById("ausencia_pedicelo_porcent").value = porcentAusenciaPedicelo.toFixed(2);

    if(AusenciaPedicelo > 0){
        document.getElementById("ausencia_pedicelo").style.borderColor = "green";
        document.getElementById("ausencia_pedicelo_porcent").style.borderColor = "green";
    } else if(AusenciaPedicelo == ""){
        document.getElementById("ausencia_pedicelo").style.borderColor = "#e2e4e6";
        document.getElementById("ausencia_pedicelo_porcent").style.borderColor = "#e2e4e6";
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


    //DanoInsectos
    var DanoInsectos = Number(document.getElementById("dano_insecto").value);
    porcentDanoInsectos = DanoInsectos*100/pesoMuestra;
    document.getElementById("dano_insecto_porcent").value = porcentDanoInsectos.toFixed(2);

    if(DanoInsectos > 0){
        document.getElementById("dano_insecto").style.borderColor = "green";
        document.getElementById("dano_insecto_porcent").style.borderColor = "green";
    } else if(DanoInsectos == ""){
        document.getElementById("dano_insecto").style.borderColor = "#e2e4e6";
        document.getElementById("dano_insecto_porcent").style.borderColor = "#e2e4e6";
    }


    //DanoPajaros
    var DanoPajaros = Number(document.getElementById("dano_pajaro").value);
    porcentDanoPajaros = DanoPajaros*100/pesoMuestra;
    document.getElementById("dano_pajaro_porcent").value = porcentDanoPajaros.toFixed(2);

    if(DanoPajaros > 0){
        document.getElementById("dano_pajaro").style.borderColor = "green";
        document.getElementById("dano_pajaro_porcent").style.borderColor = "green";
    } else if(DanoPajaros == ""){
        document.getElementById("dano_pajaro").style.borderColor = "#e2e4e6";
        document.getElementById("dano_pajaro_porcent").style.borderColor = "#e2e4e6";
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


    //DanoTijeretas
    var DanoTijeretas = Number(document.getElementById("dano_tijereta").value);
    porcentDanoTijeretas = DanoTijeretas*100/pesoMuestra;
    document.getElementById("dano_tijereta_porcent").value = porcentDanoTijeretas.toFixed(2);

    if(DanoTijeretas > 0){
        document.getElementById("dano_tijereta").style.borderColor = "green";
        document.getElementById("dano_tijereta_porcent").style.borderColor = "green";
    } else if(DanoTijeretas == ""){
        document.getElementById("dano_tijereta").style.borderColor = "#e2e4e6";
        document.getElementById("dano_tijereta_porcent").style.borderColor = "#e2e4e6";
    }


    //DanoTrips
    var DanoTrips = Number(document.getElementById("dano_trips").value);
    porcentDanoTrips = DanoTrips*100/pesoMuestra;
    document.getElementById("dano_trips_porcent").value = porcentDanoTrips.toFixed(2);

    if(DanoTrips > 0){
        document.getElementById("dano_trips").style.borderColor = "green";
        document.getElementById("dano_trips_porcent").style.borderColor = "green";
    } else if(DanoTrips == ""){
        document.getElementById("dano_trips").style.borderColor = "#e2e4e6";
        document.getElementById("dano_trips_porcent").style.borderColor = "#e2e4e6";
    }


    //DanoDrosophila
    var DanoDrosophila = Number(document.getElementById("dano_drosophila").value);
    porcentDanoDrosophila = DanoDrosophila*100/pesoMuestra;
    document.getElementById("dano_drosophila_porcent").value = porcentDanoDrosophila.toFixed(2);

    if(DanoDrosophila > 0){
        document.getElementById("dano_drosophila").style.borderColor = "green";
        document.getElementById("dano_drosophila_porcent").style.borderColor = "green";
    } else if(DanoDrosophila == ""){
        document.getElementById("dano_drosophila").style.borderColor = "#e2e4e6";
        document.getElementById("dano_drosophila_porcent").style.borderColor = "#e2e4e6";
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


    //DeshidratacionPedicelo
    var DeshidratacionPedicelo = Number(document.getElementById("deshidratacion_pedicelo").value);
    porcentDeshidratacionPedicelo = DeshidratacionPedicelo*100/pesoMuestra;
    document.getElementById("deshidratacion_pedicelo_porcent").value = porcentDeshidratacionPedicelo.toFixed(2);

    if(DeshidratacionPedicelo > 0){
        document.getElementById("deshidratacion_pedicelo").style.borderColor = "green";
        document.getElementById("deshidratacion_pedicelo_porcent").style.borderColor = "green";
    } else if(DeshidratacionPedicelo == ""){
        document.getElementById("deshidratacion_pedicelo").style.borderColor = "#e2e4e6";
        document.getElementById("deshidratacion_pedicelo_porcent").style.borderColor = "#e2e4e6";
    }


    //Escamas
    var Escamas = Number(document.getElementById("escama").value);
    porcentEscamas = Escamas*100/pesoMuestra;
    document.getElementById("escama_porcent").value = porcentEscamas.toFixed(2);

    if(Escamas > 0){
        document.getElementById("escama").style.borderColor = "green";
        document.getElementById("escama_porcent").style.borderColor = "green";
    } else if(Escamas == ""){
        document.getElementById("escama").style.borderColor = "#e2e4e6";
        document.getElementById("escama_porcent").style.borderColor = "#e2e4e6";
    }


    //Blandos
    var Blandos = Number(document.getElementById("blandos").value);
    porcentBlandos = Blandos*100/pesoMuestra;
    document.getElementById("blandos_porcent").value = porcentBlandos.toFixed(2);

    if(Blandos > 0){
        document.getElementById("blandos").style.borderColor = "green";
        document.getElementById("blandos_porcent").style.borderColor = "green";
    } else if(Blandos == ""){
        document.getElementById("blandos").style.borderColor = "#e2e4e6";
        document.getElementById("blandos_porcent").style.borderColor = "#e2e4e6";
    }


    //HeridasAbiertas
    var HeridasAbiertas = Number(document.getElementById("heridas").value);
    porcentHeridasAbiertas = HeridasAbiertas*100/pesoMuestra;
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
    porcentHeridasCicatrizadas = HeridasCicatrizadas*100/pesoMuestra;
    document.getElementById("herida_cicatrizada_porcent").value = porcentHeridasCicatrizadas.toFixed(2);

    if(HeridasCicatrizadas > 0){
        document.getElementById("herida_cicatrizada").style.borderColor = "green";
        document.getElementById("herida_cicatrizada_porcent").style.borderColor = "green";
    } else if(HeridasCicatrizadas == ""){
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


    //Partiduras
    var Partiduras = Number(document.getElementById("partiduras").value);
    porcentPartiduras = Partiduras*100/pesoMuestra;
    document.getElementById("partiduras_porcent").value = porcentPartiduras.toFixed(2);

    if(Partiduras > 0){
        document.getElementById("partiduras").style.borderColor = "green";
        document.getElementById("partiduras_porcent").style.borderColor = "green";
    } else if(Partiduras == ""){
        document.getElementById("partiduras").style.borderColor = "#e2e4e6";
        document.getElementById("partiduras_porcent").style.borderColor = "#e2e4e6";
    }


     //PielLagarto
     var PielLagarto = Number(document.getElementById("piel_lagarto").value);
     porcentPielLagarto = PielLagarto*100/pesoMuestra;
     document.getElementById("piel_lagarto_porcent").value = porcentPielLagarto.toFixed(2);

     if(PielLagarto > 0){
         document.getElementById("piel_lagarto").style.borderColor = "green";
         document.getElementById("piel_lagarto_porcent").style.borderColor = "green";
     } else if(PielLagarto == ""){
         document.getElementById("piel_lagarto").style.borderColor = "#e2e4e6";
         document.getElementById("piel_lagarto_porcent").style.borderColor = "#e2e4e6";
     }


     //Pitting
     var Pitting = Number(document.getElementById("pitting").value);
     porcentPitting = Pitting*100/pesoMuestra;
     document.getElementById("pitting_porcent").value = porcentPitting.toFixed(2);

     if(Pitting > 0){
         document.getElementById("pitting").style.borderColor = "green";
         document.getElementById("pitting_porcent").style.borderColor = "green";
     } else if(Pitting == ""){
         document.getElementById("pitting").style.borderColor = "#e2e4e6";
         document.getElementById("pitting_porcent").style.borderColor = "#e2e4e6";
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
     var Residuos = Number(document.getElementById("residuos").value);
     porcentResiduos = Residuos*100/pesoMuestra;
     document.getElementById("residuos_porcent").value = porcentResiduos.toFixed(2);

     if(Residuos > 0){
         document.getElementById("residuos").style.borderColor = "green";
         document.getElementById("residuos_porcent").style.borderColor = "green";
     } else if(Residuos == ""){
         document.getElementById("residuos").style.borderColor = "#e2e4e6";
         document.getElementById("residuos_porcent").style.borderColor = "#e2e4e6";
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

    //SIN SUMA
    //AusenciaPedicelo


    //SUMATORIAS DE CONDICION
    //CONDICION FRUTOS
    var SumCondicion = ChanchitoBlanco+DanoInsectos+DanoPajaros+DanoPolillas+DanoTijeretas+DanoTrips+DanoDrosophila+Deshidratacion+
    DeshidratacionPedicelo+Escamas+Blandos+HeridasAbiertas+HeridasCicatrizadas+Machucones+Partiduras+PielLagarto+Pitting+Pudricion+
    Residuos+OtrosCondicion;

    document.getElementById("sum_condicion").value = SumCondicion.toFixed(0);

    if(SumCondicion > 0){
        document.getElementById("sum_condicion").style.borderColor = "green";
    } else if(SumCondicion == ""){
        document.getElementById("sum_condicion").style.borderColor = "#e2e4e6";
    }

    //CONDICION PORCENTAJE
    var SumCondicionPorcent = porcentChanchitoBlanco+porcentDanoInsectos+porcentDanoPajaros+porcentDanoPolillas+porcentDanoTijeretas+porcentDanoTrips+
    porcentDanoDrosophila+porcentDeshidratacion+porcentDeshidratacionPedicelo+porcentEscamas+porcentBlandos+porcentHeridasAbiertas+porcentHeridasCicatrizadas+
    porcentMachucones+porcentPartiduras+porcentPielLagarto+porcentPitting+porcentPudricion+porcentResiduos+porcentOtrosCondicion;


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
