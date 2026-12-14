function MuestraPreEmbarquesNueces(){


    //********************Datos Muestra*************************//
    var frutosMuestra           = Number(document.getElementById("frutos_muestras").value);


    //pesoMuestra
    var pesoMuestra             = Number(document.getElementById("peso_muestra").value);
    if(pesoMuestra > 0){
        document.getElementById("peso_muestra").style.borderColor = "green";
    } else if(pesoMuestra == ""){
        document.getElementById("peso_muestra").style.borderColor = "orange";
    }


    //pesoSemillas
    var pesoSemillas            = Number(document.getElementById("peso_semillas").value);
    if(pesoSemillas > 0){
        document.getElementById("peso_semillas").style.borderColor = "green";
    } else if(pesoSemillas == ""){
        document.getElementById("peso_semillas").style.borderColor = "orange";
    }


    //pesoMuestraCalibres
    // var pesoMuestraCalibres     = Number(document.getElementById("peso_muestra_calibres").value);
    // if(pesoMuestraCalibres > 0){
    //     document.getElementById("peso_muestra_calibres").style.borderColor = "green";
    // } else if(pesoMuestraCalibres == ""){
    //     document.getElementById("peso_muestra_calibres").style.borderColor = "orange";
    // }


    //humedad_1
    var humedad_1     = Number(document.getElementById("humedad_1").value);
    if(humedad_1 > 0){
        document.getElementById("humedad_1").style.borderColor = "green";
    } else if(humedad_1 == ""){
        document.getElementById("humedad_1").style.borderColor = "orange";
    }

     //humedad_2
    //  var humedad_2     = Number(document.getElementById("humedad_2").value);
    //  if(humedad_2 > 0){
    //      document.getElementById("humedad_2").style.borderColor = "green";
    //  } else if(humedad_2 == ""){
    //      document.getElementById("humedad_2").style.borderColor = "#e2e4e6";
    //  }






    //-------------------------DEFECTOS EXTERNOS----------------------------//
    //CascoAbiertoExterno
    var CascoAbiertoExterno = Number(document.getElementById("casco_abierto_externo").value);
    porcentCascoAbiertoExterno = CascoAbiertoExterno*100/frutosMuestra;
    document.getElementById("casco_abierto_externo_porcent").value = porcentCascoAbiertoExterno.toFixed(2);

    if(CascoAbiertoExterno > 0){
        document.getElementById("casco_abierto_externo").style.borderColor = "green";
        document.getElementById("casco_abierto_externo_porcent").style.borderColor = "green";
    } else if(CascoAbiertoExterno == ""){
        document.getElementById("casco_abierto_externo").style.borderColor = "#e2e4e6";
        document.getElementById("casco_abierto_externo_porcent").style.borderColor = "#e2e4e6";
    }


    //NuezQuebradaExterno
    var NuezQuebradaExterno = Number(document.getElementById("nuez_quebrada_externo").value);
    porcentNuezQuebradaExterno = NuezQuebradaExterno*100/frutosMuestra;
    document.getElementById("nuez_quebrada_externo_porcent").value = porcentNuezQuebradaExterno.toFixed(2);

    if(NuezQuebradaExterno > 0){
        document.getElementById("nuez_quebrada_externo").style.borderColor = "green";
        document.getElementById("nuez_quebrada_externo_porcent").style.borderColor = "green";
    } else if(NuezQuebradaExterno == ""){
        document.getElementById("nuez_quebrada_externo").style.borderColor = "#e2e4e6";
        document.getElementById("nuez_quebrada_externo_porcent").style.borderColor = "#e2e4e6";
    }


    //NuezTrizadaExterno
    var NuezTrizadaExterno = Number(document.getElementById("nuez_trizada_externo").value);
    porcentNuezTrizadaExterno = NuezTrizadaExterno*100/frutosMuestra;
    document.getElementById("nuez_trizada_externo_porcent").value = porcentNuezTrizadaExterno.toFixed(2);

    if(NuezTrizadaExterno > 0){
        document.getElementById("nuez_trizada_externo").style.borderColor = "green";
        document.getElementById("nuez_trizada_externo_porcent").style.borderColor = "green";
    } else if(NuezTrizadaExterno == ""){
        document.getElementById("nuez_trizada_externo").style.borderColor = "#e2e4e6";
        document.getElementById("nuez_trizada_externo_porcent").style.borderColor = "#e2e4e6";
    }


    //NuezPartidaExterno
    var NuezPartidaExterno = Number(document.getElementById("nuez_partida_externo").value);
    porcentNuezPartidaExterno = NuezPartidaExterno*100/frutosMuestra;
    document.getElementById("nuez_partida_externo_porcent").value = porcentNuezPartidaExterno.toFixed(2);

    if(NuezPartidaExterno > 0){
        document.getElementById("nuez_partida_externo").style.borderColor = "green";
        document.getElementById("nuez_partida_externo_porcent").style.borderColor = "green";
    } else if(NuezPartidaExterno == ""){
        document.getElementById("nuez_partida_externo").style.borderColor = "#e2e4e6";
        document.getElementById("nuez_partida_externo_porcent").style.borderColor = "#e2e4e6";
    }


    //PelonAdherido
    var PelonAdherido = Number(document.getElementById("pelon_adherido_externo").value);
    porcentPelonAdherido = PelonAdherido*100/frutosMuestra;
    document.getElementById("pelon_adherido_externo_porcent").value = porcentPelonAdherido.toFixed(2);

    if(PelonAdherido > 0){
        document.getElementById("pelon_adherido_externo").style.borderColor = "green";
        document.getElementById("pelon_adherido_externo_porcent").style.borderColor = "green";
    } else if(PelonAdherido == ""){
        document.getElementById("pelon_adherido_externo").style.borderColor = "#e2e4e6";
        document.getElementById("pelon_adherido_externo_porcent").style.borderColor = "#e2e4e6";
    }


    //ManchasLevesExterno
    var ManchasLevesExterno = Number(document.getElementById("machas_leves_externo").value);
    porcentManchasLevesExterno = ManchasLevesExterno*100/frutosMuestra;
    document.getElementById("machas_leves_externo_porcent").value = porcentManchasLevesExterno.toFixed(2);

    if(ManchasLevesExterno > 0){
        document.getElementById("machas_leves_externo").style.borderColor = "green";
        document.getElementById("machas_leves_externo_porcent").style.borderColor = "green";
    } else if(ManchasLevesExterno == ""){
        document.getElementById("machas_leves_externo").style.borderColor = "#e2e4e6";
        document.getElementById("machas_leves_externo_porcent").style.borderColor = "#e2e4e6";
    }


    //ManchasGravesExterno
    var ManchasGravesExterno = Number(document.getElementById("manchas_graves_externo").value);
    porcentManchasGravesExterno = ManchasGravesExterno*100/frutosMuestra;
    document.getElementById("manchas_graves_externo_porcent").value = porcentManchasGravesExterno.toFixed(2);

    if(ManchasGravesExterno > 0){
        document.getElementById("manchas_graves_externo").style.borderColor = "green";
        document.getElementById("manchas_graves_externo_porcent").style.borderColor = "green";
    } else if(ManchasGravesExterno == ""){
        document.getElementById("manchas_graves_externo").style.borderColor = "#e2e4e6";
        document.getElementById("manchas_graves_externo_porcent").style.borderColor = "#e2e4e6";
    }


    //CascaraImperfectaExterno
    var CascaraImperfectaExterno = Number(document.getElementById("cascara_imperfecta_externo").value);
    porcentCascaraImperfectaExterno = CascaraImperfectaExterno*100/frutosMuestra;
    document.getElementById("cascara_imperfecta_externo_porcent").value = porcentCascaraImperfectaExterno.toFixed(2);

    if(CascaraImperfectaExterno > 0){
        document.getElementById("cascara_imperfecta_externo").style.borderColor = "green";
        document.getElementById("cascara_imperfecta_externo_porcent").style.borderColor = "green";
    } else if(CascaraImperfectaExterno == ""){
        document.getElementById("cascara_imperfecta_externo").style.borderColor = "#e2e4e6";
        document.getElementById("cascara_imperfecta_externo_porcent").style.borderColor = "#e2e4e6";
    }


    //ManchaDoradaLeveExterno
    var ManchaDoradaLeveExterno = Number(document.getElementById("mancha_dorada_leve_externo").value);
    porcentManchaDoradaLeveExterno = ManchaDoradaLeveExterno*100/frutosMuestra;
    document.getElementById("mancha_dorada_leve_externo_porcent").value = porcentManchaDoradaLeveExterno.toFixed(2);

    if(ManchaDoradaLeveExterno > 0){
        document.getElementById("mancha_dorada_leve_externo").style.borderColor = "green";
        document.getElementById("mancha_dorada_leve_externo_porcent").style.borderColor = "green";
    } else if(ManchaDoradaLeveExterno == ""){
        document.getElementById("mancha_dorada_leve_externo").style.borderColor = "#e2e4e6";
        document.getElementById("mancha_dorada_leve_externo_porcent").style.borderColor = "#e2e4e6";
    }


    //ManchaDoradaSeveroExterno
    var ManchaDoradaSeveroExterno = Number(document.getElementById("mancha_dorada_severo_externo").value);
    porcentManchaDoradaSeveroExterno = ManchaDoradaSeveroExterno*100/frutosMuestra;
    document.getElementById("mancha_dorada_severo_externo_porcent").value = porcentManchaDoradaSeveroExterno.toFixed(2);

    if(ManchaDoradaSeveroExterno > 0){
        document.getElementById("mancha_dorada_severo_externo").style.borderColor = "green";
        document.getElementById("mancha_dorada_severo_externo_porcent").style.borderColor = "green";
    } else if(ManchaDoradaSeveroExterno == ""){
        document.getElementById("mancha_dorada_severo_externo").style.borderColor = "#e2e4e6";
        document.getElementById("mancha_dorada_severo_externo_porcent").style.borderColor = "#e2e4e6";
    }


    //OtrosExternos
    var OtrosExternos = Number(document.getElementById("otros_externo").value);
    porcentOtrosExternos = OtrosExternos*100/frutosMuestra;
    document.getElementById("otros_externo_porcent").value = porcentOtrosExternos.toFixed(2);

    if(OtrosExternos > 0){
        document.getElementById("otros_externo").style.borderColor = "green";
        document.getElementById("otros_externo_porcent").style.borderColor = "green";
    } else if(OtrosExternos == ""){
        document.getElementById("otros_externo").style.borderColor = "#e2e4e6";
        document.getElementById("otros_externo_porcent").style.borderColor = "#e2e4e6";
    }



    //Unidades_ncc_kg
    var Unidades_ncc_kg = Number(document.getElementById("unidades_ncc_kg").value);

    if(Unidades_ncc_kg > 0){
        document.getElementById("unidades_ncc_kg").style.borderColor = "green";
    } else if(Unidades_ncc_kg == ""){
        document.getElementById("unidades_ncc_kg").style.borderColor = "orange";
    }



    //Totales Externos
    totalExternosFrutos = CascoAbiertoExterno+NuezQuebradaExterno+NuezTrizadaExterno+NuezPartidaExterno+PelonAdherido+ManchasLevesExterno+
    ManchasGravesExterno+CascaraImperfectaExterno+ManchaDoradaLeveExterno+ManchaDoradaSeveroExterno+OtrosExternos;

    totalExternosPorcent = porcentCascoAbiertoExterno+porcentNuezQuebradaExterno+porcentNuezTrizadaExterno+porcentNuezPartidaExterno+porcentPelonAdherido+
    porcentManchasLevesExterno+porcentManchasGravesExterno+porcentCascaraImperfectaExterno+porcentManchaDoradaLeveExterno+porcentManchaDoradaSeveroExterno+
    porcentOtrosExternos;


    document.getElementById("total_extrenos").value = totalExternosFrutos.toFixed(0);
    document.getElementById("total_extrenos_porcent").value = totalExternosPorcent.toFixed(2);

    if(totalExternosFrutos > 0){
        document.getElementById("total_extrenos").style.borderColor = "green";
        document.getElementById("total_extrenos_porcent").style.borderColor = "green";
    } else if(totalExternosFrutos == ""){
        document.getElementById("total_extrenos").style.borderColor = "#e2e4e6";
        document.getElementById("total_extrenos_porcent").style.borderColor = "#e2e4e6";
    }

    //Cáscara Sana
    totalCascaraSanaFrutos = frutosMuestra-totalExternosFrutos;
    totalCascaraSanaPorcent = totalCascaraSanaFrutos*100/frutosMuestra;

    document.getElementById("cascara_sana_externo").value = totalCascaraSanaFrutos.toFixed(0);
    document.getElementById("cascara_sana_externo_porcent").value = totalCascaraSanaPorcent.toFixed(2);

    if(totalCascaraSanaFrutos > 0){
        document.getElementById("cascara_sana_externo").style.borderColor = "green";
        document.getElementById("cascara_sana_externo_porcent").style.borderColor = "green";
    } else if(totalCascaraSanaFrutos == ""){
        document.getElementById("cascara_sana_externo").style.borderColor = "#e2e4e6";
        document.getElementById("cascara_sana_externo_porcent").style.borderColor = "#e2e4e6";
    }













    //-------------------------DEFECTOS INTERNOS----------------------------//
    //DanoInsectosInterno
    var DanoInsectosInterno = Number(document.getElementById("dano_insectos_interno").value);
    porcentDanoInsectosInterno = DanoInsectosInterno*100/frutosMuestra;
    document.getElementById("dano_insectos_interno_porcent").value = porcentDanoInsectosInterno.toFixed(2);

    if(DanoInsectosInterno > 0){
        document.getElementById("dano_insectos_interno").style.borderColor = "green";
        document.getElementById("dano_insectos_interno_porcent").style.borderColor = "green";
    } else if(DanoInsectosInterno == ""){
        document.getElementById("dano_insectos_interno").style.borderColor = "#e2e4e6";
        document.getElementById("dano_insectos_interno_porcent").style.borderColor = "#e2e4e6";
    }


    //HongoActivoInterno
    var HongoActivoInterno = Number(document.getElementById("hongo_activo_interno").value);
    porcentHongoActivoInterno = HongoActivoInterno*100/frutosMuestra;
    document.getElementById("hongo_activo_interno_porcent").value = porcentHongoActivoInterno.toFixed(2);

    if(HongoActivoInterno > 0){
        document.getElementById("hongo_activo_interno").style.borderColor = "green";
        document.getElementById("hongo_activo_interno_porcent").style.borderColor = "green";
    } else if(HongoActivoInterno == ""){
        document.getElementById("hongo_activo_interno").style.borderColor = "#e2e4e6";
        document.getElementById("hongo_activo_interno_porcent").style.borderColor = "#e2e4e6";
    }


    //HongoInactivoInterno
    var HongoInactivoInterno = Number(document.getElementById("hongo_inactivo_interno").value);
    porcentHongoInactivoInterno = HongoInactivoInterno*100/frutosMuestra;
    document.getElementById("hongo_inactivo_interno_porcent").value = porcentHongoInactivoInterno.toFixed(2);

    if(HongoInactivoInterno > 0){
        document.getElementById("hongo_inactivo_interno").style.borderColor = "green";
        document.getElementById("hongo_inactivo_interno_porcent").style.borderColor = "green";
    } else if(HongoInactivoInterno == ""){
        document.getElementById("hongo_inactivo_interno").style.borderColor = "#e2e4e6";
        document.getElementById("hongo_inactivo_interno_porcent").style.borderColor = "#e2e4e6";
    }


    //ResecasLevesInterno
    var ResecasLevesInterno = Number(document.getElementById("resecas_leves_interno").value);
    porcentResecasLevesInterno = ResecasLevesInterno*100/frutosMuestra;
    document.getElementById("resecas_leves_interno_porcent").value = porcentResecasLevesInterno.toFixed(2);

    if(ResecasLevesInterno > 0){
        document.getElementById("resecas_leves_interno").style.borderColor = "green";
        document.getElementById("resecas_leves_interno_porcent").style.borderColor = "green";
    } else if(ResecasLevesInterno == ""){
        document.getElementById("resecas_leves_interno").style.borderColor = "#e2e4e6";
        document.getElementById("resecas_leves_interno_porcent").style.borderColor = "#e2e4e6";
    }


    //ResecasGravesInterno
    var ResecasGravesInterno = Number(document.getElementById("resecas_graves_interno").value);
    porcentResecasGravesInterno = ResecasGravesInterno*100/frutosMuestra;
    document.getElementById("resecas_graves_interno_porcent").value = porcentResecasGravesInterno.toFixed(2);

    if(ResecasGravesInterno > 0){
        document.getElementById("resecas_graves_interno").style.borderColor = "green";
        document.getElementById("resecas_graves_interno_porcent").style.borderColor = "green";
    } else if(ResecasGravesInterno == ""){
        document.getElementById("resecas_graves_interno").style.borderColor = "#e2e4e6";
        document.getElementById("resecas_graves_interno_porcent").style.borderColor = "#e2e4e6";
    }


     //ManchasLevesInterno
     var ManchasLevesInterno = Number(document.getElementById("manchas_leves_interno").value);
     porcentManchasLevesInterno = ManchasLevesInterno*100/frutosMuestra;
     document.getElementById("manchas_leves_interno_porcent").value = porcentManchasLevesInterno.toFixed(2);

     if(ManchasLevesInterno > 0){
         document.getElementById("manchas_leves_interno").style.borderColor = "green";
         document.getElementById("manchas_leves_interno_porcent").style.borderColor = "green";
     } else if(ManchasLevesInterno == ""){
         document.getElementById("manchas_leves_interno").style.borderColor = "#e2e4e6";
         document.getElementById("manchas_leves_interno_porcent").style.borderColor = "#e2e4e6";
     }


     //ManchasGravesInterno
     var ManchasGravesInterno = Number(document.getElementById("manchas_graves_interno").value);
     porcentManchasGravesInterno = ManchasGravesInterno*100/frutosMuestra;
     document.getElementById("manchas_graves_interno_porcent").value = porcentManchasGravesInterno.toFixed(2);

     if(ManchasGravesInterno > 0){
         document.getElementById("manchas_graves_interno").style.borderColor = "green";
         document.getElementById("manchas_graves_interno_porcent").style.borderColor = "green";
     } else if(ManchasGravesInterno == ""){
         document.getElementById("manchas_graves_interno").style.borderColor = "#e2e4e6";
         document.getElementById("manchas_graves_interno_porcent").style.borderColor = "#e2e4e6";
     }


     //VanasInterno
     var VanasInterno = Number(document.getElementById("vanas_interno").value);
     porcentVanasInterno = VanasInterno*100/frutosMuestra;
     document.getElementById("vanas_interno_porcent").value = porcentVanasInterno.toFixed(2);

     if(VanasInterno > 0){
         document.getElementById("vanas_interno").style.borderColor = "green";
         document.getElementById("vanas_interno_porcent").style.borderColor = "green";
     } else if(VanasInterno == ""){
         document.getElementById("vanas_interno").style.borderColor = "#e2e4e6";
         document.getElementById("vanas_interno_porcent").style.borderColor = "#e2e4e6";
     }


     //ManchaNaranjaInterno
     var ManchaNaranjaInterno = Number(document.getElementById("mancha_naranja_interno").value);
     porcentManchaNaranjaInterno = ManchaNaranjaInterno*100/frutosMuestra;
     document.getElementById("mancha_naranja_interno_porcent").value = porcentManchaNaranjaInterno.toFixed(2);

     if(ManchaNaranjaInterno > 0){
         document.getElementById("mancha_naranja_interno").style.borderColor = "green";
         document.getElementById("mancha_naranja_interno_porcent").style.borderColor = "green";
     } else if(ManchaNaranjaInterno == ""){
         document.getElementById("mancha_naranja_interno").style.borderColor = "#e2e4e6";
         document.getElementById("mancha_naranja_interno_porcent").style.borderColor = "#e2e4e6";
     }


     //RancidezInterno
     var RancidezInterno = Number(document.getElementById("rancidez_interno").value);
     porcentRancidezInterno = RancidezInterno*100/frutosMuestra;
     document.getElementById("rancidez_interno_porcent").value = porcentRancidezInterno.toFixed(2);

     if(RancidezInterno > 0){
         document.getElementById("rancidez_interno").style.borderColor = "green";
         document.getElementById("rancidez_interno_porcent").style.borderColor = "green";
     } else if(RancidezInterno == ""){
         document.getElementById("rancidez_interno").style.borderColor = "#e2e4e6";
         document.getElementById("rancidez_interno_porcent").style.borderColor = "#e2e4e6";
     }


     //MembranaAdheridaInterno
     var MembranaAdheridaInterno = Number(document.getElementById("membrana_adherida_interno").value);
     porcentMembranaAdheridaInterno = MembranaAdheridaInterno*100/frutosMuestra;
     document.getElementById("membrana_adherida_interno_porcent").value = porcentMembranaAdheridaInterno.toFixed(2);

     if(MembranaAdheridaInterno > 0){
         document.getElementById("membrana_adherida_interno").style.borderColor = "green";
         document.getElementById("membrana_adherida_interno_porcent").style.borderColor = "green";
     } else if(MembranaAdheridaInterno == ""){
         document.getElementById("membrana_adherida_interno").style.borderColor = "#e2e4e6";
         document.getElementById("membrana_adherida_interno_porcent").style.borderColor = "#e2e4e6";
     }


     //OtrosInterno
     var OtrosInterno = Number(document.getElementById("otros_interno").value);
     porcentOtrosInterno = OtrosInterno*100/frutosMuestra;
     document.getElementById("otros_interno_porcent").value = porcentOtrosInterno.toFixed(2);

     if(OtrosInterno > 0){
         document.getElementById("otros_interno").style.borderColor = "green";
         document.getElementById("otros_interno_porcent").style.borderColor = "green";
     } else if(OtrosInterno == ""){
         document.getElementById("otros_interno").style.borderColor = "#e2e4e6";
         document.getElementById("otros_interno_porcent").style.borderColor = "#e2e4e6";
     }





    //Totales Internos
    totalInternosFrutos = DanoInsectosInterno+HongoActivoInterno+HongoInactivoInterno+ResecasLevesInterno+ResecasGravesInterno+ManchasLevesInterno+
    ManchasGravesInterno+VanasInterno+ManchaNaranjaInterno+RancidezInterno+MembranaAdheridaInterno+OtrosInterno;

    totalInternosPorcent = porcentDanoInsectosInterno+porcentHongoActivoInterno+porcentHongoInactivoInterno+porcentResecasLevesInterno+porcentResecasGravesInterno+
    porcentManchasLevesInterno+porcentManchasGravesInterno+porcentVanasInterno+porcentManchaNaranjaInterno+porcentRancidezInterno+porcentMembranaAdheridaInterno+
    porcentOtrosInterno;


    document.getElementById("total_internos").value = totalInternosFrutos.toFixed(0);
    document.getElementById("total_internos_porcent").value = totalInternosPorcent.toFixed(2);

    if(totalInternosFrutos > 0){
        document.getElementById("total_internos").style.borderColor = "green";
        document.getElementById("total_internos_porcent").style.borderColor = "green";
    } else if(totalInternosFrutos == ""){
        document.getElementById("total_internos").style.borderColor = "#e2e4e6";
        document.getElementById("total_internos_porcent").style.borderColor = "#e2e4e6";
    }




    //Semilla Sana
    var totalSemillasSanaFrutos  = Number(document.getElementById("semilla_sana_interno").value);
    var totalSemillasSanaPorcent = Number(document.getElementById("semilla_sana_interno_porcent").value);


    if(totalSemillasSanaFrutos > 0){
        document.getElementById("semilla_sana_interno").style.borderColor = "green";
        document.getElementById("semilla_sana_interno_porcent").style.borderColor = "green";
    } else if(totalSemillasSanaFrutos == ""){
        document.getElementById("semilla_sana_interno").style.borderColor = "#e2e4e6";
        document.getElementById("semilla_sana_interno_porcent").style.borderColor = "#e2e4e6";
    }










     //-------------------------CALIBRES----------------------------//
    //Cal_mayor_36
    var Cal_mayor_36 = Number(document.getElementById("cal_mayor_36").value);
    porcentCal_mayor_36 = Cal_mayor_36*100/frutosMuestra;
    document.getElementById("cal_mayor_36_porcent").value = porcentCal_mayor_36.toFixed(2);

    if(Cal_mayor_36 > 0){
        document.getElementById("cal_mayor_36").style.borderColor = "green";
        document.getElementById("cal_mayor_36_porcent").style.borderColor = "green";
    } else if(Cal_mayor_36 == ""){
        document.getElementById("cal_mayor_36").style.borderColor = "#e2e4e6";
        document.getElementById("cal_mayor_36_porcent").style.borderColor = "#e2e4e6";
    }


    //Cal_34_36
    var Cal_34_36 = Number(document.getElementById("cal_34_36").value);
    porcentCal_34_36 = Cal_34_36*100/frutosMuestra;
    document.getElementById("cal_34_36_porcent").value = porcentCal_34_36.toFixed(2);

    if(Cal_34_36 > 0){
        document.getElementById("cal_34_36").style.borderColor = "green";
        document.getElementById("cal_34_36_porcent").style.borderColor = "green";
    } else if(Cal_34_36 == ""){
        document.getElementById("cal_34_36").style.borderColor = "#e2e4e6";
        document.getElementById("cal_34_36_porcent").style.borderColor = "#e2e4e6";
    }


    //Cal_32_34
    var Cal_32_34 = Number(document.getElementById("cal_32_34").value);
    porcentCal_32_34 = Cal_32_34*100/frutosMuestra;
    document.getElementById("cal_32_34_porcent").value = porcentCal_32_34.toFixed(2);

    if(Cal_32_34 > 0){
        document.getElementById("cal_32_34").style.borderColor = "green";
        document.getElementById("cal_32_34_porcent").style.borderColor = "green";
    } else if(Cal_32_34 == ""){
        document.getElementById("cal_32_34").style.borderColor = "#e2e4e6";
        document.getElementById("cal_32_34_porcent").style.borderColor = "#e2e4e6";
    }


    //Cal_30_32
    var Cal_30_32 = Number(document.getElementById("cal_30_32").value);
    porcentCal_30_32 = Cal_30_32*100/frutosMuestra;
    document.getElementById("cal_30_32_porcent").value = porcentCal_30_32.toFixed(2);

    if(Cal_30_32 > 0){
        document.getElementById("cal_30_32").style.borderColor = "green";
        document.getElementById("cal_30_32_porcent").style.borderColor = "green";
    } else if(Cal_30_32 == ""){
        document.getElementById("cal_30_32").style.borderColor = "#e2e4e6";
        document.getElementById("cal_30_32_porcent").style.borderColor = "#e2e4e6";
    }


    //Cal_28_30
    var Cal_28_30 = Number(document.getElementById("cal_28_30").value);
    porcentCal_28_30 = Cal_28_30*100/frutosMuestra;
    document.getElementById("cal_28_30_porcent").value = porcentCal_28_30.toFixed(2);

    if(Cal_28_30 > 0){
        document.getElementById("cal_28_30").style.borderColor = "green";
        document.getElementById("cal_28_30_porcent").style.borderColor = "green";
    } else if(Cal_28_30 == ""){
        document.getElementById("cal_28_30").style.borderColor = "#e2e4e6";
        document.getElementById("cal_28_30_porcent").style.borderColor = "#e2e4e6";
    }


    //Cal_26_28
    var Cal_26_28 = Number(document.getElementById("cal_26_28").value);
    porcentCal_26_28 = Cal_26_28*100/frutosMuestra;
    document.getElementById("cal_26_28_porcent").value = porcentCal_26_28.toFixed(2);

    if(Cal_26_28 > 0){
        document.getElementById("cal_26_28").style.borderColor = "green";
        document.getElementById("cal_26_28_porcent").style.borderColor = "green";
    } else if(Cal_26_28 == ""){
        document.getElementById("cal_26_28").style.borderColor = "#e2e4e6";
        document.getElementById("cal_26_28_porcent").style.borderColor = "#e2e4e6";
    }


    //Cal_menor_26
    var Cal_menor_26 = Number(document.getElementById("cal_menor_26").value);
    porcentCal_menor_26 = Cal_menor_26*100/frutosMuestra;
    document.getElementById("cal_menor_26_porcent").value = porcentCal_menor_26.toFixed(2);

    if(Cal_menor_26 > 0){
        document.getElementById("cal_menor_26").style.borderColor = "green";
        document.getElementById("cal_menor_26_porcent").style.borderColor = "green";
    } else if(Cal_menor_26 == ""){
        document.getElementById("cal_menor_26").style.borderColor = "#e2e4e6";
        document.getElementById("cal_menor_26_porcent").style.borderColor = "#e2e4e6";
    }




    //Precalibre
    var sumPrecalibre          = Cal_28_30+Cal_26_28+Cal_menor_26;
    var sumPrecalibrePorcent   = porcentCal_28_30+porcentCal_26_28+porcentCal_menor_26;

    document.getElementById("precalibre").value = sumPrecalibre.toFixed(0);
    document.getElementById("precalibre_porcent").value = sumPrecalibrePorcent.toFixed(2);

    if(sumPrecalibre > 0){
        document.getElementById("precalibre").style.borderColor = "green";
        document.getElementById("precalibre_porcent").style.borderColor = "green";
    } else if(sumPrecalibre == ""){
        document.getElementById("precalibre").style.borderColor = "#e2e4e6";
        document.getElementById("precalibre_porcent").style.borderColor = "#e2e4e6";
    }










    //TOTALES MODAL
    //PESO MEESTRA CALIBRES
    document.getElementById("total_muestra_calibres").value = frutosMuestra.toFixed(2);
    if(frutosMuestra > 0){
        document.getElementById("total_muestra_calibres").style.borderColor = "green";
    } else if(frutosMuestra == ""){
        document.getElementById("total_muestra_calibres").style.borderColor = "#e2e4e6";
    }




    //PESO EVALUACION
    var pesoEvaluacionCalibres = Cal_mayor_36+Cal_34_36+Cal_32_34+Cal_30_32+Cal_28_30+Cal_26_28+Cal_menor_26;

    document.getElementById("total_gramos_calibres").value = pesoEvaluacionCalibres.toFixed(2);

    if(pesoEvaluacionCalibres > frutosMuestra){

        if(pesoEvaluacionCalibres > 0){
            document.getElementById("total_gramos_calibres").style.borderColor = "red";
        } else if(pesoEvaluacionCalibres == ""){
            document.getElementById("total_gramos_calibres").style.borderColor = "red";
        }


    } else {

        if(pesoEvaluacionCalibres > 0){
            document.getElementById("total_gramos_calibres").style.borderColor = "green";
        } else if(pesoEvaluacionCalibres == ""){
            document.getElementById("total_gramos_calibres").style.borderColor = "#e2e4e6";
        }

    }




    var AlertaEvaluacionCalibres = document.getElementById("alerta_evaluacion_calibres");
    if(pesoEvaluacionCalibres > frutosMuestra){
        AlertaEvaluacionCalibres.innerHTML = "<div><h3 class='fs-7 text-danger animate__animated animate__fadeInDown'>Atención! tu  evaluación es mayor al declarado en <b>Frutos Muestras</b>, favor revisa tu información</h3></div>";
    } else {
        AlertaEvaluacionCalibres.innerHTML = "";
    }




    //PORCENTAJE CALIBRES
    var totalCalibresPorcent = porcentCal_mayor_36+porcentCal_34_36+porcentCal_32_34+porcentCal_30_32+porcentCal_28_30+porcentCal_26_28+porcentCal_menor_26;

    document.getElementById("total_porcentaje_calibres").value = totalCalibresPorcent.toFixed(1);

    if(totalCalibresPorcent > 100.1){

        if(totalCalibresPorcent > 0){
            document.getElementById("total_porcentaje_calibres").style.borderColor = "red";
        } else if(totalCalibresPorcent == ""){
            document.getElementById("total_porcentaje_calibres").style.borderColor = "red";
        }


    } else {

        if(totalCalibresPorcent > 0){
            document.getElementById("total_porcentaje_calibres").style.borderColor = "green";
        } else if(totalCalibresPorcent == ""){
            document.getElementById("total_porcentaje_calibres").style.borderColor = "#e2e4e6";
        }

    }








    var frutosMuestraColores = frutosMuestra-HongoActivoInterno-HongoInactivoInterno-ResecasGravesInterno-VanasInterno;



     //-------------------------COLORES----------------------------//
    //Extra_light
    var Extra_light = Number(document.getElementById("extra_light").value);
    porcentExtra_light = Extra_light*100/frutosMuestraColores;
    document.getElementById("extra_light_porcent").value = porcentExtra_light.toFixed(2);

    if(Extra_light > 0){
        document.getElementById("extra_light").style.borderColor = "green";
        document.getElementById("extra_light_porcent").style.borderColor = "green";
    } else if(Extra_light == ""){
        document.getElementById("extra_light").style.borderColor = "#e2e4e6";
        document.getElementById("extra_light_porcent").style.borderColor = "#e2e4e6";
    }


    //Light
    var Light = Number(document.getElementById("light").value);
    porcentLight = Light*100/frutosMuestraColores;
    document.getElementById("light_porcent").value = porcentLight.toFixed(2);

    if(Light > 0){
        document.getElementById("light").style.borderColor = "green";
        document.getElementById("light_porcent").style.borderColor = "green";
    } else if(Light == ""){
        document.getElementById("light").style.borderColor = "#e2e4e6";
        document.getElementById("light_porcent").style.borderColor = "#e2e4e6";
    }


    //Light_ambar
    var Light_ambar = Number(document.getElementById("light_ambar").value);
    porcentLight_ambar = Light_ambar*100/frutosMuestraColores;
    document.getElementById("light_ambar_porcent").value = porcentLight_ambar.toFixed(2);

    if(Light_ambar > 0){
        document.getElementById("light_ambar").style.borderColor = "green";
        document.getElementById("light_ambar_porcent").style.borderColor = "green";
    } else if(Light_ambar == ""){
        document.getElementById("light_ambar").style.borderColor = "#e2e4e6";
        document.getElementById("light_ambar_porcent").style.borderColor = "#e2e4e6";
    }


    //Ambar
    var Ambar = Number(document.getElementById("ambar").value);
    porcentAmbar = Ambar*100/frutosMuestraColores;
    document.getElementById("ambar_porcent").value = porcentAmbar.toFixed(2);

    if(Ambar > 0){
        document.getElementById("ambar").style.borderColor = "green";
        document.getElementById("ambar_porcent").style.borderColor = "green";
    } else if(Ambar == ""){
        document.getElementById("ambar").style.borderColor = "#e2e4e6";
        document.getElementById("ambar_porcent").style.borderColor = "#e2e4e6";
    }


    //Amarillas
    var Amarillas = Number(document.getElementById("amarillas").value);
    porcentAmarillas = Amarillas*100/frutosMuestraColores;
    document.getElementById("amarillas_porcent").value = porcentAmarillas.toFixed(2);

    if(Amarillas > 0){
        document.getElementById("amarillas").style.borderColor = "green";
        document.getElementById("amarillas_porcent").style.borderColor = "green";
    } else if(Amarillas == ""){
        document.getElementById("amarillas").style.borderColor = "#e2e4e6";
        document.getElementById("amarillas_porcent").style.borderColor = "#e2e4e6";
    }


    //TOTALES MODAL
    //PESO MUESTRA COLORES
    document.getElementById("total_frutos_muestra").value = frutosMuestraColores.toFixed(2);
    if(frutosMuestraColores > 0){
        document.getElementById("total_frutos_muestra").style.borderColor = "green";
    } else if(frutosMuestraColores == ""){
        document.getElementById("total_frutos_muestra").style.borderColor = "#e2e4e6";
    }




    //FRUTOS EVALUACION
    var frutosEvaluacionColores = Extra_light+Light+Light_ambar+Ambar+Amarillas;

    document.getElementById("total_frutos_colores").value = frutosEvaluacionColores.toFixed(2);

    if(frutosEvaluacionColores > frutosMuestraColores){

        if(frutosEvaluacionColores > 0){
            document.getElementById("total_frutos_colores").style.borderColor = "red";
        } else if(frutosEvaluacionColores == ""){
            document.getElementById("total_frutos_colores").style.borderColor = "red";
        }


    } else {

        if(frutosEvaluacionColores > 0){
            document.getElementById("total_frutos_colores").style.borderColor = "green";
        } else if(frutosEvaluacionColores == ""){
            document.getElementById("total_frutos_colores").style.borderColor = "#e2e4e6";
        }

    }




    var AlertaEvaluacionColores = document.getElementById("alerta_evaluacion_colores");
    if(frutosEvaluacionColores > frutosMuestra){
        AlertaEvaluacionColores.innerHTML = "<div><h3 class='fs-7 text-danger animate__animated animate__fadeInDown'>Atención! tus frutos evaluados es mayor al declarado en <b>Frutos Muestra</b>, favor revisa tu información</h3></div>";
    } else {
        AlertaEvaluacionColores.innerHTML = "";
    }




    //PORCENTAJE COLORES
    var totalColoresPorcent =  porcentExtra_light+porcentLight+porcentLight_ambar+porcentAmbar+porcentAmarillas;

    document.getElementById("total_porcentaje_colores").value = totalColoresPorcent.toFixed(1);

    if(totalColoresPorcent > 100.1){

        if(totalColoresPorcent > 0){
            document.getElementById("total_porcentaje_colores").style.borderColor = "red";
        } else if(totalColoresPorcent == ""){
            document.getElementById("total_porcentaje_colores").style.borderColor = "red";
        }


    } else {

        if(totalColoresPorcent > 0){
            document.getElementById("total_porcentaje_colores").style.borderColor = "green";
        } else if(totalColoresPorcent == ""){
            document.getElementById("total_porcentaje_colores").style.borderColor = "#e2e4e6";
        }

    }











    //*******************************GRAFICO CALIBRES*************************************** */

    Highcharts.chart('graficaCalibres', {
        chart: {
            type: 'column'
        },
        title: {
            align: 'left',
            text: '<span style="font-size:13px">Total Precalibre:</span>&nbsp&nbsp <span style="font-size:13px">'+sumPrecalibrePorcent.toFixed(1)+'%</span>'
        },
        subtitle: {
            align: 'left',
            text: ''
        },
        accessibility: {
            announceNewData: {
                enabled: true
            }
        },
        xAxis: {
            type: 'category'
        },
        yAxis: {
            title: {
                text: 'Total porcentaje'
            }

        },
        legend: {
            enabled: false
        },
        plotOptions: {
            series: {
                borderWidth: 0,
                dataLabels: {
                    enabled: true,
                    format: '<span style="font-size:14px">{point.y:.1f}%</span>'
                }
            }
        },

        tooltip: {
            headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
            pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y:.1f}%</b><br/>'
        },

        series: [
            {
                name: 'Calibres',
                colorByPoint: true,
                data: [


                    {
                        name: '<span style="font-size:13px"><b>> 36</b></span>',
                        y: porcentCal_mayor_36,
                        color: '#28666e',
                    },
                    {
                        name: '<span style="font-size:13px"><b>34-36</b></span>',
                        y: porcentCal_34_36,
                        color: '#28666e',
                    },
                    {
                        name: '<span style="font-size:13px"><b>32-34</b></span>',
                        y: porcentCal_32_34,
                        color: '#28666e',
                    },
                    {
                        name: '<span style="font-size:13px"><b>30-32</b></span>',
                        y: porcentCal_30_32,
                        color: '#28666e',
                    },
                    {
                        name: '<span style="font-size:13px"><b>28-30</b></span>',
                        y: porcentCal_28_30,
                        color: '#28666e',
                    },
                    {
                        name: '<span style="font-size:13px"><b>26-28</b></span>',
                        y: porcentCal_26_28,
                        color: '#28666e',
                    },
                    {
                        name: '<span style="font-size:13px"><b>< 26</b></span>',
                        y: porcentCal_menor_26,
                        color: '#28666e',
                    },
                ]
            }
        ],
    });
















    //*******************************GRAFICO COLORES*************************************** */

        //Extra Light
        if(porcentExtra_light > 0){
            porcentGraficExtra_light   = porcentExtra_light;
            labelGraficExtra_light     = 'Extra Light';
        } else {
            porcentGraficExtra_light   = null;
            labelGraficExtra_light     = null;
        }

        //Light
        if(porcentLight > 0){
            porcentGraficLight         = porcentLight;
            labelGraficLight           = 'Light';
        } else {
            porcentGraficLight         = null;
            labelGraficLight           = null;
        }

        //Light Ambar
        if(porcentLight_ambar > 0){
            porcentGraficLight_ambar   = porcentLight_ambar;
            labelGraficLight_ambar     = 'Light Ambar';
        } else {
            porcentGraficLight_ambar   = null;
            labelGraficLight_ambar     = null;
        }

        //Ambar
        if(porcentAmbar > 0){
            porcentGraficAmbar   = porcentAmbar;
            labelGraficAmbar     = 'Ambar';
        } else {
            porcentGraficAmbar   = null;
            labelGraficAmbar     = null;
        }


        //Amarillas
        if(porcentAmarillas > 0){
            porcentGraficAmarillas   = porcentAmarillas;
            labelGraficAmarillas     = 'Amarillas';
        }  else {
            porcentGraficAmarillas   = null;
            labelGraficAmarillas     = null;
        }





    // Highcharts.setOptions({
    //     colors: Highcharts.map(Highcharts.getOptions().colors, function (color) {
    //         return {
    //             radialGradient: {
    //                 cx: 0.5,
    //                 cy: 0.3,
    //                 r: 0.7
    //             },
    //             stops: [
    //                 [0, color],
    //                 [1, Highcharts.color(color).brighten(-0.3).get('rgb')] // darken
    //             ]
    //         };
    //     })
    // });

    // Build the chart
    Highcharts.chart('graficaColores', {
        chart: {
            plotBackgroundColor: null,
            plotBorderWidth: null,
            plotShadow: false,
            type: 'pie'
        },
        title: {
            text: '<span style="font-size:13px">Gráfica de colores en muestra</span>',
            align: 'left'
        },
        tooltip: {
            pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
        },
        accessibility: {
            point: {
                valueSuffix: '%'
            }
        },
        plotOptions: {
            pie: {
                allowPointSelect: true,
                cursor: 'pointer',
                dataLabels: {
                    enabled: true,
                    format: '<span style="font-size: 1.4em"><b>{point.name}</b></span><br>' +
                        '<span style="opacity: 0.7; font-size: 1.5em">{point.percentage:.1f} %</span>',
                    connectorColor: 'rgba(128,128,128,0.5)'
                }
            }
        },
        series: [{
            name: 'Share',
            data: [
                { name: labelGraficExtra_light, y: porcentGraficExtra_light, color: '#FFF2CC' },
                { name: labelGraficLight, y: porcentGraficLight, color: '#FFD966' },
                { name: labelGraficLight_ambar, y: porcentGraficLight_ambar, color: '#BF8F00' },
                { name: labelGraficAmbar, y: porcentGraficAmbar, color: '#806000' },
                { name: labelGraficAmarillas, y: porcentGraficAmarillas, color: '#ffe900' }
            ]
        }]
    });

































































}
