function MuestraDescarteNueces() {

    //Cantidad de Frutos
    var frutos = Number(document.getElementById("numero_frutos").value);


     //--------------------------Defectos de Calidad----------------------------//
    //CascoAbierto
    var CascoAbierto = Number(document.getElementById("casco_abierto").value);
    porcentCascoAbierto = CascoAbierto*100/frutos;
    document.getElementById("casco_abierto_porcent").value = porcentCascoAbierto.toFixed(2);

    if(CascoAbierto > 0){
        document.getElementById("casco_abierto").style.borderColor = "green";
        document.getElementById("casco_abierto_porcent").style.borderColor = "green";
    } else if(CascoAbierto == ""){
        document.getElementById("casco_abierto").style.borderColor = "#e2e4e6";
        document.getElementById("casco_abierto_porcent").style.borderColor = "#e2e4e6";
    }


    //NuezQuebrada
    var NuezQuebrada = Number(document.getElementById("nuez_quebrada").value);
    porcentNuezQuebrada = NuezQuebrada*100/frutos;
    document.getElementById("nuez_quebrada_porcent").value = porcentNuezQuebrada.toFixed(2);

    if(NuezQuebrada > 0){
        document.getElementById("nuez_quebrada").style.borderColor = "green";
        document.getElementById("nuez_quebrada_porcent").style.borderColor = "green";
    } else if(NuezQuebrada == ""){
        document.getElementById("nuez_quebrada").style.borderColor = "#e2e4e6";
        document.getElementById("nuez_quebrada_porcent").style.borderColor = "#e2e4e6";
    }


    //NuezTrizada
    var NuezTrizada = Number(document.getElementById("nuez_trizada").value);
    porcentNuezTrizada = NuezTrizada*100/frutos;
    document.getElementById("nuez_trizada_porcent").value = porcentNuezTrizada.toFixed(2);

    if(NuezTrizada > 0){
        document.getElementById("nuez_trizada").style.borderColor = "green";
        document.getElementById("nuez_trizada_porcent").style.borderColor = "green";
    } else if(NuezTrizada == ""){
        document.getElementById("nuez_trizada").style.borderColor = "#e2e4e6";
        document.getElementById("nuez_trizada_porcent").style.borderColor = "#e2e4e6";
    }


    //NuezPartida
    var NuezPartida = Number(document.getElementById("nuez_partida").value);
    porcentNuezPartida = NuezPartida*100/frutos;
    document.getElementById("nuez_partida_porcent").value = porcentNuezPartida.toFixed(2);

    if(NuezPartida > 0){
        document.getElementById("nuez_partida").style.borderColor = "green";
        document.getElementById("nuez_partida_porcent").style.borderColor = "green";
    } else if(NuezPartida == ""){
        document.getElementById("nuez_partida").style.borderColor = "#e2e4e6";
        document.getElementById("nuez_partida_porcent").style.borderColor = "#e2e4e6";
    }


    //ManchaLeve
    var ManchaLeve = Number(document.getElementById("mancha_leve").value);
    porcentManchaLeve = ManchaLeve*100/frutos;
    document.getElementById("mancha_leve_porcent").value = porcentManchaLeve.toFixed(2);

    if(ManchaLeve > 0){
        document.getElementById("mancha_leve").style.borderColor = "green";
        document.getElementById("mancha_leve_porcent").style.borderColor = "green";
    } else if(ManchaLeve == ""){
        document.getElementById("mancha_leve").style.borderColor = "#e2e4e6";
        document.getElementById("mancha_leve_porcent").style.borderColor = "#e2e4e6";
    }


    //ManchaSevera
    var ManchaSevera = Number(document.getElementById("mancha_severa").value);
    porcentManchaSevera = ManchaSevera*100/frutos;
    document.getElementById("mancha_severa_porcent").value = porcentManchaSevera.toFixed(2);

    if(ManchaSevera > 0){
        document.getElementById("mancha_severa").style.borderColor = "green";
        document.getElementById("mancha_severa_porcent").style.borderColor = "green";
    } else if(ManchaSevera == ""){
        document.getElementById("mancha_severa").style.borderColor = "#e2e4e6";
        document.getElementById("mancha_severa_porcent").style.borderColor = "#e2e4e6";
    }


    //PelonAdherido
    var PelonAdherido = Number(document.getElementById("pelon_adherido").value);
    porcentPelonAdherido = PelonAdherido*100/frutos;
    document.getElementById("pelon_adherido_porcent").value = porcentPelonAdherido.toFixed(2);

    if(PelonAdherido > 0){
        document.getElementById("pelon_adherido").style.borderColor = "green";
        document.getElementById("pelon_adherido_porcent").style.borderColor = "green";
    } else if(PelonAdherido == ""){
        document.getElementById("pelon_adherido").style.borderColor = "#e2e4e6";
        document.getElementById("pelon_adherido_porcent").style.borderColor = "#e2e4e6";
    }


    //CascaraImperfecta
    var CascaraImperfecta = Number(document.getElementById("cascara_imperfecta").value);
    porcentCascaraImperfecta = CascaraImperfecta*100/frutos;
    document.getElementById("cascara_imperfecta_porcent").value = porcentCascaraImperfecta.toFixed(2);

    if(CascaraImperfecta > 0){
        document.getElementById("cascara_imperfecta").style.borderColor = "green";
        document.getElementById("cascara_imperfecta_porcent").style.borderColor = "green";
    } else if(CascaraImperfecta == ""){
        document.getElementById("cascara_imperfecta").style.borderColor = "#e2e4e6";
        document.getElementById("cascara_imperfecta_porcent").style.borderColor = "#e2e4e6";
    }


    //ManchasHumedad
    var ManchasHumedad = Number(document.getElementById("manchas_humedad").value);
    porcentManchasHumedad = ManchasHumedad*100/frutos;
    document.getElementById("manchas_humedad_porcent").value = porcentManchasHumedad.toFixed(2);

    if(ManchasHumedad > 0){
        document.getElementById("manchas_humedad").style.borderColor = "green";
        document.getElementById("manchas_humedad_porcent").style.borderColor = "green";
    } else if(ManchasHumedad == ""){
        document.getElementById("manchas_humedad").style.borderColor = "#e2e4e6";
        document.getElementById("manchas_humedad_porcent").style.borderColor = "#e2e4e6";
    }


    //Hongos
    var Hongos = Number(document.getElementById("hongos").value);
    porcentHongos = Hongos*100/frutos;
    document.getElementById("hongos_porcent").value = porcentHongos.toFixed(2);

    if(Hongos > 0){
        document.getElementById("hongos").style.borderColor = "green";
        document.getElementById("hongos_porcent").style.borderColor = "green";
    } else if(Hongos == ""){
        document.getElementById("hongos").style.borderColor = "#e2e4e6";
        document.getElementById("hongos_porcent").style.borderColor = "#e2e4e6";
    }


    //ManchaDoradaLeve
    var ManchaDoradaLeve = Number(document.getElementById("mancha_dorada_leve").value);
    porcentManchaDoradaLeve = ManchaDoradaLeve*100/frutos;
    document.getElementById("mancha_dorada_leve_porcent").value = porcentManchaDoradaLeve.toFixed(2);

    if(ManchaDoradaLeve > 0){
        document.getElementById("mancha_dorada_leve").style.borderColor = "green";
        document.getElementById("mancha_dorada_leve_porcent").style.borderColor = "green";
    } else if(ManchaDoradaLeve == ""){
        document.getElementById("mancha_dorada_leve").style.borderColor = "#e2e4e6";
        document.getElementById("mancha_dorada_leve_porcent").style.borderColor = "#e2e4e6";
    }


    //ManchaDoradaSevera
    var ManchaDoradaSevera = Number(document.getElementById("mancha_dorada_severa").value);
    porcentManchaDoradaSevera = ManchaDoradaSevera*100/frutos;
    document.getElementById("mancha_dorada_severa_porcent").value = porcentManchaDoradaSevera.toFixed(2);

    if(ManchaDoradaSevera > 0){
        document.getElementById("mancha_dorada_severa").style.borderColor = "green";
        document.getElementById("mancha_dorada_severa_porcent").style.borderColor = "green";
    } else if(ManchaDoradaSevera == ""){
        document.getElementById("mancha_dorada_severa").style.borderColor = "#e2e4e6";
        document.getElementById("mancha_dorada_severa_porcent").style.borderColor = "#e2e4e6";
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


     //OtrosDefectos
     var OtrosDefectos = Number(document.getElementById("otros_defectos").value);
     porcentOtrosDefectos = OtrosDefectos*100/frutos;
     document.getElementById("otros_defectos_porcent").value = porcentOtrosDefectos.toFixed(2);

     if(OtrosDefectos > 0){
         document.getElementById("otros_defectos").style.borderColor = "green";
         document.getElementById("otros_defectos_porcent").style.borderColor = "green";
     } else if(OtrosDefectos == ""){
         document.getElementById("otros_defectos").style.borderColor = "#e2e4e6";
         document.getElementById("otros_defectos_porcent").style.borderColor = "#e2e4e6";
     }




    //Sumatoria de Calidad
    PorcentSumDefectos = porcentCascoAbierto+porcentNuezQuebrada+porcentNuezTrizada+porcentNuezPartida+porcentManchaLeve+porcentManchaSevera+
    porcentPelonAdherido+porcentCascaraImperfecta+porcentManchasHumedad+porcentHongos+porcentManchaDoradaLeve+porcentManchaDoradaSevera+
    porcentSobreCalibre+porcentBajoCalibre+porcentOtrosDefectos;

    document.getElementById("sum_defectos").value = PorcentSumDefectos.toFixed(2);

    if(PorcentSumDefectos > 0){
        document.getElementById("sum_defectos").style.borderColor = "green";
    } else if(PorcentSumDefectos == ""){
        document.getElementById("sum_defectos").style.borderColor = "#e2e4e6";
    }





   //Exportable
   var Exportable = Number(document.getElementById("exportable").value);
   porcentExportable = Exportable * 100 / frutos;
   document.getElementById("exportable_porcent").value = porcentExportable.toFixed(2);

   if (Exportable > 0) {
       document.getElementById("exportable").style.borderColor = "green";
       document.getElementById("exportable_porcent").style.borderColor = "green";
   } else if (Exportable == "") {
       document.getElementById("exportable").style.borderColor = "#e2e4e6";
       document.getElementById("exportable_porcent").style.borderColor = "#e2e4e6";
   }




    //Total Muestra
    var totalMuestra = PorcentSumDefectos+porcentExportable;

    document.getElementById("total_muestra").value = totalMuestra.toFixed(2);

    if (totalMuestra == 100) {
        document.getElementById("total_muestra").style.borderColor = "green";
    } else {
        document.getElementById("total_muestra").style.borderColor = "#de5c1c";
    }






}
