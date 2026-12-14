function MuestraAnalisisSemillas() {

    //Peso Muestra
    var pesoMuestra = Number(document.getElementById("peso_muestra").value);

    var numeroFrutos = Number(document.getElementById("numero_frutos").value);



    // var pesoMuestraTotal = document.getElementById("peso_muestra_total").value = pesoMuestra;
    // if(pesoMuestraTotal > 0){
    //     document.getElementById("peso_muestra_total").style.borderColor = "green";
    // } else if(pesoMuestraTotal == ""){
    //     document.getElementById("peso_muestra_total").style.borderColor = "#e2e4e6";
    // }


    //--------------------------INFO----------------------------//
    //PesoCascara
    var PesoCascara = Number(document.getElementById("peso_cascara").value);
    porcentPesoCascara = PesoCascara*100/pesoMuestra;
    document.getElementById("peso_cascara_porcent").value = porcentPesoCascara.toFixed(2);

    if(PesoCascara > 0){
        document.getElementById("peso_cascara").style.borderColor = "green";
        document.getElementById("peso_cascara_porcent").style.borderColor = "green";
    } else if(PesoCascara == ""){
        document.getElementById("peso_cascara").style.borderColor = "#e2e4e6";
        document.getElementById("peso_cascara_porcent").style.borderColor = "#e2e4e6";
    }



    //PesoSemilla
    var PesoSemilla = Number(document.getElementById("peso_semilla").value);
    porcentPesoSemilla = PesoSemilla*100/pesoMuestra;
    document.getElementById("peso_semilla_porcent").value = porcentPesoSemilla.toFixed(2);

    if(PesoSemilla > 0){
        document.getElementById("peso_semilla").style.borderColor = "green";
        document.getElementById("peso_semilla_porcent").style.borderColor = "green";
    } else if(PesoSemilla == ""){
        document.getElementById("peso_semilla").style.borderColor = "#e2e4e6";
        document.getElementById("peso_semilla_porcent").style.borderColor = "#e2e4e6";
    }


    //RESULTADOS TOTALES PESO SEMILLA
    if(PesoSemilla > 0){
        document.getElementById("peso_semilla_total").value = PesoSemilla.toFixed(0);
        document.getElementById("peso_semilla_total").style.borderColor = "green";

        document.getElementById("peso_semilla_porcent_total").value = porcentPesoSemilla.toFixed(2);
        document.getElementById("peso_semilla_porcent_total").style.borderColor = "green";

    } else {
        document.getElementById("peso_semilla_total").value = "";
        document.getElementById("peso_semilla_total").style.borderColor = "#e2e4e6";

        document.getElementById("peso_semilla_porcent_total").value = "";
        document.getElementById("peso_semilla_porcent_total").style.borderColor = "#e2e4e6";
    }




    //PesoMerma
    var PesoMerma = Number(document.getElementById("peso_merma").value);
    porcentPesoMerma = PesoMerma*100/pesoMuestra;
    document.getElementById("peso_merma_porcent").value = porcentPesoMerma.toFixed(2);

    if(PesoMerma > 0){
        document.getElementById("peso_merma").style.borderColor = "green";
        document.getElementById("peso_merma_porcent").style.borderColor = "green";
    } else if(PesoMerma == ""){
        document.getElementById("peso_merma").style.borderColor = "#e2e4e6";
        document.getElementById("peso_merma_porcent").style.borderColor = "#e2e4e6";
    }



     //llenado
    //  var llenado = Number(document.getElementById("llenado").value);
    //  porcentllenado = llenado*100/pesoMuestra;
    //  document.getElementById("llenado_porcent").value = porcentllenado.toFixed(2);

    //  if(llenado > 0){
    //      document.getElementById("llenado").style.borderColor = "green";
    //      document.getElementById("llenado_porcent").style.borderColor = "green";
    //  } else if(llenado == ""){
    //      document.getElementById("llenado").style.borderColor = "#e2e4e6";
    //      document.getElementById("llenado_porcent").style.borderColor = "#e2e4e6";
    //  }





    //PESO TOTAL
    if(PesoCascara > 0 || PesoSemilla > 0 || PesoMerma > 0){

        var pesoTotal          = PesoCascara+PesoSemilla+PesoMerma;
        var pesoTotalPorcent   = porcentPesoCascara+porcentPesoSemilla+porcentPesoMerma;

        if(pesoTotal == pesoMuestra){

            document.getElementById("peso_total").value = pesoTotal.toFixed(0);
            document.getElementById("peso_total").style.borderColor = "green";

            document.getElementById("peso_total_porcent").value = pesoTotalPorcent.toFixed(2);
            document.getElementById("peso_total_porcent").style.borderColor = "green";

        } else {

            document.getElementById("peso_total").value = pesoTotal.toFixed(0);
            document.getElementById("peso_total").style.borderColor = "red";

            document.getElementById("peso_total_porcent").value = pesoTotalPorcent.toFixed(2);
            document.getElementById("peso_total_porcent").style.borderColor = "red";

        }



        var AlertaPesoTotalMuestra = document.getElementById("alerta_peso_total_muestra");

        if(PesoCascara != "" && PesoSemilla != "" && PesoMerma != ""){

            if(pesoTotal == pesoMuestra){
                AlertaPesoTotalMuestra.innerHTML = "";
            } else {
                AlertaPesoTotalMuestra.innerHTML = "<div><h3 class='fs-7 mt-5 text-danger animate__animated animate__fadeInDown'>Atención! el peso total de tu evaluación no es igual al peso total de la muestra, recomendamos revisar tu información</h3></div>";
            }

        } else {
            AlertaPesoTotalMuestra.innerHTML = "";
        }




    } else {
        document.getElementById("peso_total").value = "";
        document.getElementById("peso_total").style.borderColor = "#e2e4e6";

        document.getElementById("peso_total_porcent").value = "";
        document.getElementById("peso_total_porcent").style.borderColor = "#e2e4e6";
    }











    //--------------------------CALIBRES----------------------------//
    //Cal_mayor_36
    // var Cal_mayor_36 = Number(document.getElementById("cal_mayor_36").value);
    // porcentCal_mayor_36 = Cal_mayor_36*100/pesoMuestra;
    // document.getElementById("cal_mayor_36_porcent").value = porcentCal_mayor_36.toFixed(2);

    // if(Cal_mayor_36 > 0){
    //     document.getElementById("cal_mayor_36").style.borderColor = "green";
    //     document.getElementById("cal_mayor_36_porcent").style.borderColor = "green";
    // } else if(Cal_mayor_36 == ""){
    //     document.getElementById("cal_mayor_36").style.borderColor = "#e2e4e6";
    //     document.getElementById("cal_mayor_36_porcent").style.borderColor = "#e2e4e6";
    // }


    // //Cal_34_36
    // var Cal_34_36 = Number(document.getElementById("cal_34_36").value);
    // porcentCal_34_36 = Cal_34_36*100/pesoMuestra;
    // document.getElementById("cal_34_36_porcent").value = porcentCal_34_36.toFixed(2);

    // if(Cal_34_36 > 0){
    //     document.getElementById("cal_34_36").style.borderColor = "green";
    //     document.getElementById("cal_34_36_porcent").style.borderColor = "green";
    // } else if(Cal_34_36 == ""){
    //     document.getElementById("cal_34_36").style.borderColor = "#e2e4e6";
    //     document.getElementById("cal_34_36_porcent").style.borderColor = "#e2e4e6";
    // }


    // //Cal_32_34
    // var Cal_32_34 = Number(document.getElementById("cal_32_34").value);
    // porcentCal_32_34 = Cal_32_34*100/pesoMuestra;
    // document.getElementById("cal_32_34_porcent").value = porcentCal_32_34.toFixed(2);

    // if(Cal_32_34 > 0){
    //     document.getElementById("cal_32_34").style.borderColor = "green";
    //     document.getElementById("cal_32_34_porcent").style.borderColor = "green";
    // } else if(Cal_32_34 == ""){
    //     document.getElementById("cal_32_34").style.borderColor = "#e2e4e6";
    //     document.getElementById("cal_32_34_porcent").style.borderColor = "#e2e4e6";
    // }


    //  //Cal_30_34
    //  var Cal_30_34 = Number(document.getElementById("cal_30_34").value);
    //  porcentCal_30_34 = Cal_30_34*100/pesoMuestra;
    //  document.getElementById("cal_30_34_porcent").value = porcentCal_30_34.toFixed(2);

    //  if(Cal_30_34 > 0){
    //      document.getElementById("cal_30_34").style.borderColor = "green";
    //      document.getElementById("cal_30_34_porcent").style.borderColor = "green";
    //  } else if(Cal_30_34 == ""){
    //      document.getElementById("cal_30_34").style.borderColor = "#e2e4e6";
    //      document.getElementById("cal_30_34_porcent").style.borderColor = "#e2e4e6";
    //  }


    // //Cal_30_32
    // var Cal_30_32 = Number(document.getElementById("cal_30_32").value);
    // porcentCal_30_32 = Cal_30_32*100/pesoMuestra;
    // document.getElementById("cal_30_32_porcent").value = porcentCal_30_32.toFixed(2);

    // if(Cal_30_32 > 0){
    //     document.getElementById("cal_30_32").style.borderColor = "green";
    //     document.getElementById("cal_30_32_porcent").style.borderColor = "green";
    // } else if(Cal_30_32 == ""){
    //     document.getElementById("cal_30_32").style.borderColor = "#e2e4e6";
    //     document.getElementById("cal_30_32_porcent").style.borderColor = "#e2e4e6";
    // }


    // //Cal_28_30
    // var Cal_28_30 = Number(document.getElementById("cal_28_30").value);
    // porcentCal_28_30 = Cal_28_30*100/pesoMuestra;
    // document.getElementById("cal_28_30_porcent").value = porcentCal_28_30.toFixed(2);

    // if(Cal_28_30 > 0){
    //     document.getElementById("cal_28_30").style.borderColor = "green";
    //     document.getElementById("cal_28_30_porcent").style.borderColor = "green";
    // } else if(Cal_28_30 == ""){
    //     document.getElementById("cal_28_30").style.borderColor = "#e2e4e6";
    //     document.getElementById("cal_28_30_porcent").style.borderColor = "#e2e4e6";
    // }



    // //Cal_26_28
    // var Cal_26_28 = Number(document.getElementById("cal_26_28").value);
    // porcentCal_26_28 = Cal_26_28*100/pesoMuestra;
    // document.getElementById("cal_26_28_porcent").value = porcentCal_26_28.toFixed(2);

    // if(Cal_26_28 > 0){
    //     document.getElementById("cal_26_28").style.borderColor = "green";
    //     document.getElementById("cal_26_28_porcent").style.borderColor = "green";
    // } else if(Cal_26_28 == ""){
    //     document.getElementById("cal_26_28").style.borderColor = "#e2e4e6";
    //     document.getElementById("cal_26_28_porcent").style.borderColor = "#e2e4e6";
    // }



    // //Cal_menor_26
    // var Cal_menor_26 = Number(document.getElementById("cal_menor_26").value);
    // porcentCal_menor_26 = Cal_menor_26*100/pesoMuestra;
    // document.getElementById("cal_menor_26_porcent").value = porcentCal_menor_26.toFixed(2);

    // if(Cal_menor_26 > 0){
    //     document.getElementById("cal_menor_26").style.borderColor = "green";
    //     document.getElementById("cal_menor_26_porcent").style.borderColor = "green";
    // } else if(Cal_menor_26 == ""){
    //     document.getElementById("cal_menor_26").style.borderColor = "#e2e4e6";
    //     document.getElementById("cal_menor_26_porcent").style.borderColor = "#e2e4e6";
    // }


    // //Precalibre
    // var Precalibre = Number(document.getElementById("precalibre").value);
    // porcentPrecalibre = Precalibre*100/pesoMuestra;
    // document.getElementById("precalibre_porcent").value = porcentPrecalibre.toFixed(2);

    // if(Precalibre > 0){
    //     document.getElementById("precalibre").style.borderColor = "green";
    //     document.getElementById("precalibre_porcent").style.borderColor = "green";
    // } else if(Precalibre == ""){
    //     document.getElementById("precalibre").style.borderColor = "#e2e4e6";
    //     document.getElementById("precalibre_porcent").style.borderColor = "#e2e4e6";
    // }




    // //TOTAL CALIBRES
    // var sumaGramosCalibres       = Cal_mayor_36+Cal_34_36+Cal_32_34+Cal_30_34+Cal_30_32+Cal_28_30+Cal_26_28+Cal_menor_26+Precalibre;
    // var sumaPorcentCalibres      = porcentCal_mayor_36+porcentCal_34_36+porcentCal_32_34+porcentCal_30_34+porcentCal_30_32+porcentCal_28_30+
    // porcentCal_26_28+porcentCal_menor_26+porcentPrecalibre;


    // document.getElementById("total_calibres").value          = sumaGramosCalibres.toFixed(0);
    // document.getElementById("total_calibres_porcent").value  = sumaPorcentCalibres.toFixed(2);

    // if(sumaGramosCalibres == pesoMuestra){

    //     document.getElementById("total_calibres").style.borderColor = "green";
    //     document.getElementById("total_calibres_porcent").style.borderColor = "green";

    // } else {
    //     document.getElementById("total_calibres").style.borderColor = "red";
    //     document.getElementById("total_calibres_porcent").style.borderColor = "red";
    // }




    // //PESO TOTAL
    // if(sumaGramosCalibres > 0){

    //     var AlertaTotalCalibresPesoMuestra = document.getElementById("alerta_total_calibres_muestras");

    //     if(sumaGramosCalibres == pesoMuestra){

    //         AlertaTotalCalibresPesoMuestra.innerHTML = "";

    //     } else {

    //         AlertaTotalCalibresPesoMuestra.innerHTML = "<div><h3 class='fs-7 mt-5 text-danger'>Atención! el peso total de tus calibres no es igual al peso total de la muestra, recomendamos revisar tu información</h3></div>";
    //     }

    // } else {

    //     var AlertaTotalCalibresPesoMuestra = document.getElementById("alerta_total_calibres_muestras");
    //     AlertaTotalCalibresPesoMuestra.innerHTML = "";
    // }










    //--------------------------DEFECTOS SEMILLA----------------------------//
    //DanoInsectos
    var DanoInsectos = Number(document.getElementById("dano_insectos").value);
    porcentDanoInsectos = DanoInsectos*100/numeroFrutos;
    document.getElementById("dano_insectos_porcent").value = porcentDanoInsectos.toFixed(2);

    if(DanoInsectos > 0){
        document.getElementById("dano_insectos").style.borderColor = "green";
        document.getElementById("dano_insectos_porcent").style.borderColor = "green";
    } else if(DanoInsectos == ""){
        document.getElementById("dano_insectos").style.borderColor = "#e2e4e6";
        document.getElementById("dano_insectos_porcent").style.borderColor = "#e2e4e6";
    }


     //HongoActivo
     var HongoActivo = Number(document.getElementById("hongo_activo").value);
     porcentHongoActivo = HongoActivo*100/numeroFrutos;
     document.getElementById("hongo_activo_porcent").value = porcentHongoActivo.toFixed(2);

     if(HongoActivo > 0){
         document.getElementById("hongo_activo").style.borderColor = "green";
         document.getElementById("hongo_activo_porcent").style.borderColor = "green";
     } else if(HongoActivo == ""){
         document.getElementById("hongo_activo").style.borderColor = "#e2e4e6";
         document.getElementById("hongo_activo_porcent").style.borderColor = "#e2e4e6";
     }


     //HongoInactivo
     var HongoInactivo = Number(document.getElementById("hongo_inactivo").value);
     porcentHongoInactivo = HongoInactivo*100/numeroFrutos;
     document.getElementById("hongo_inactivo_porcent").value = porcentHongoInactivo.toFixed(2);

     if(HongoInactivo > 0){
         document.getElementById("hongo_inactivo").style.borderColor = "green";
         document.getElementById("hongo_inactivo_porcent").style.borderColor = "green";
     } else if(HongoInactivo == ""){
         document.getElementById("hongo_inactivo").style.borderColor = "#e2e4e6";
         document.getElementById("hongo_inactivo_porcent").style.borderColor = "#e2e4e6";
     }


     //ResecasLeves
     var ResecasLeves = Number(document.getElementById("resecas_leves").value);
     porcentResecasLeves = ResecasLeves*100/numeroFrutos;
     document.getElementById("resecas_leves_porcent").value = porcentResecasLeves.toFixed(2);

     if(ResecasLeves > 0){
         document.getElementById("resecas_leves").style.borderColor = "green";
         document.getElementById("resecas_leves_porcent").style.borderColor = "green";
     } else if(ResecasLeves == ""){
         document.getElementById("resecas_leves").style.borderColor = "#e2e4e6";
         document.getElementById("resecas_leves_porcent").style.borderColor = "#e2e4e6";
     }


     //ResecasGraves
     var ResecasGraves = Number(document.getElementById("resecas_graves").value);
     porcentResecasGraves = ResecasGraves*100/numeroFrutos;
     document.getElementById("resecas_graves_porcent").value = porcentResecasGraves.toFixed(2);

     if(ResecasGraves > 0){
         document.getElementById("resecas_graves").style.borderColor = "green";
         document.getElementById("resecas_graves_porcent").style.borderColor = "green";
     } else if(ResecasGraves == ""){
         document.getElementById("resecas_graves").style.borderColor = "#e2e4e6";
         document.getElementById("resecas_graves_porcent").style.borderColor = "#e2e4e6";
     }



      //Vanas
      var Vanas = Number(document.getElementById("vanas").value);
      porcentVanas = Vanas*100/numeroFrutos;
      document.getElementById("vanas_porcent").value = porcentVanas.toFixed(2);

      if(Vanas > 0){
          document.getElementById("vanas").style.borderColor = "green";
          document.getElementById("vanas_porcent").style.borderColor = "green";
      } else if(Vanas == ""){
          document.getElementById("vanas").style.borderColor = "#e2e4e6";
          document.getElementById("vanas_porcent").style.borderColor = "#e2e4e6";
      }



      //ManchasLevesSemilla
      var ManchasLevesSemilla = Number(document.getElementById("manchas_leves_semilla").value);
      porcentManchasLevesSemilla = ManchasLevesSemilla*100/numeroFrutos;
      document.getElementById("manchas_leves_semilla_porcent").value = porcentManchasLevesSemilla.toFixed(2);

      if(ManchasLevesSemilla > 0){
          document.getElementById("manchas_leves_semilla").style.borderColor = "green";
          document.getElementById("manchas_leves_semilla_porcent").style.borderColor = "green";
      } else if(ManchasLevesSemilla == ""){
          document.getElementById("manchas_leves_semilla").style.borderColor = "#e2e4e6";
          document.getElementById("manchas_leves_semilla_porcent").style.borderColor = "#e2e4e6";
      }


      //ManchasGraves
      var ManchasGraves = Number(document.getElementById("manchas_graves").value);
      porcentManchasGraves = ManchasGraves*100/numeroFrutos;
      document.getElementById("manchas_graves_porcent").value = porcentManchasGraves.toFixed(2);

      if(ManchasGraves > 0){
          document.getElementById("manchas_graves").style.borderColor = "green";
          document.getElementById("manchas_graves_porcent").style.borderColor = "green";
      } else if(ManchasGraves == ""){
          document.getElementById("manchas_graves").style.borderColor = "#e2e4e6";
          document.getElementById("manchas_graves_porcent").style.borderColor = "#e2e4e6";
      }



      //ManchaNaranja
      var ManchaNaranja = Number(document.getElementById("mancha_naranja").value);
      porcentManchaNaranja = ManchaNaranja*100/numeroFrutos;
      document.getElementById("mancha_naranja_porcent").value = porcentManchaNaranja.toFixed(2);

      if(ManchaNaranja > 0){
          document.getElementById("mancha_naranja").style.borderColor = "green";
          document.getElementById("mancha_naranja_porcent").style.borderColor = "green";
      } else if(ManchaNaranja == ""){
          document.getElementById("mancha_naranja").style.borderColor = "#e2e4e6";
          document.getElementById("mancha_naranja_porcent").style.borderColor = "#e2e4e6";
      }



      //Randidez
      var Randidez = Number(document.getElementById("rancidez").value);
      porcentRandidez = Randidez*100/numeroFrutos;
      document.getElementById("rancidez_porcent").value = porcentRandidez.toFixed(2);

      if(Randidez > 0){
          document.getElementById("rancidez").style.borderColor = "green";
          document.getElementById("rancidez_porcent").style.borderColor = "green";
      } else if(Randidez == ""){
          document.getElementById("rancidez").style.borderColor = "#e2e4e6";
          document.getElementById("rancidez_porcent").style.borderColor = "#e2e4e6";
      }


      //MembranaAdherida
      var MembranaAdherida = Number(document.getElementById("membrana_adherida").value);
      porcentMembranaAdherida = MembranaAdherida*100/numeroFrutos;
      document.getElementById("membrana_adherida_porcent").value = porcentMembranaAdherida.toFixed(2);

      if(MembranaAdherida > 0){
          document.getElementById("membrana_adherida").style.borderColor = "green";
          document.getElementById("membrana_adherida_porcent").style.borderColor = "green";
      } else if(MembranaAdherida == ""){
          document.getElementById("membrana_adherida").style.borderColor = "#e2e4e6";
          document.getElementById("membrana_adherida_porcent").style.borderColor = "#e2e4e6";
      }





    //SUM DEFECTOS
    SumDefectosSemilla   = DanoInsectos+HongoActivo+HongoInactivo+ResecasLeves+ResecasGraves+Vanas+ManchasLevesSemilla+ManchasGraves+
    ManchaNaranja+Randidez+MembranaAdherida;

    SumDefectosSemillaPorcent = porcentDanoInsectos+porcentHongoActivo+porcentHongoInactivo+porcentResecasLeves+porcentResecasGraves+porcentVanas+
    porcentManchasLevesSemilla+porcentManchasGraves+porcentManchaNaranja+porcentRandidez+porcentMembranaAdherida;


    //SUM DEFECTOS
    document.getElementById("total_defectos").value           = Number(SumDefectosSemilla).toFixed(0);
    document.getElementById("total_defectos_porcent").value   = Number(SumDefectosSemillaPorcent).toFixed(2);

    if(SumDefectosSemilla > 0){
        document.getElementById("total_defectos").style.borderColor = "green";
        document.getElementById("total_defectos_porcent").style.borderColor = "green";
    } else if(SumDefectosSemilla == ""){
        document.getElementById("total_defectos").style.borderColor = "#e2e4e6";
        document.getElementById("total_defectos_porcent").style.borderColor = "#e2e4e6";
    }





    //SEMILLA SANA
    var semillaSana = numeroFrutos-SumDefectosSemilla;
    document.getElementById("semilla_sana").value           = Number(semillaSana).toFixed(0);

    var semillaSanaPorcent = semillaSana*100/numeroFrutos;
    document.getElementById("semilla_sana_porcent").value           = Number(semillaSanaPorcent).toFixed(2);

    if(semillaSana > 0){
        document.getElementById("semilla_sana").style.borderColor = "green";
        document.getElementById("semilla_sana_porcent").style.borderColor = "green";
    } else if(semillaSana == ""){
        document.getElementById("semilla_sana").style.borderColor = "#e2e4e6";
        document.getElementById("semilla_sana_porcent").style.borderColor = "#e2e4e6";
    }







    //CALIFICACION
    //Nota A
    if(porcentDanoInsectos >= 0 && porcentDanoInsectos <= 5.0){
        ACalidad = 'A';
        document.getElementById("calificacion").value = ACalidad;
        document.getElementById("calificacion").style.background = "#007000";
        document.getElementById("calificacion").style.color = "white";

        document.getElementById("causal_calificacion").style.borderColor = "#007000";
        document.getElementById("causal_calificacion").style.color = "#007000";
        document.getElementById("causal_calificacion").value       = "NOTA ALTA";

    } else if(porcentHongoActivo >= 0 && porcentHongoActivo <= 2.0){
        ACalidad = 'A';
        document.getElementById("calificacion").value = ACalidad;
        document.getElementById("calificacion").style.background = "#007000";
        document.getElementById("calificacion").style.color = "white";

        document.getElementById("causal_calificacion").style.borderColor = "#007000";
        document.getElementById("causal_calificacion").style.color = "#007000";
        document.getElementById("causal_calificacion").value       = "NOTA ALTA";

    } else if(porcentHongoInactivo >= 0 && porcentHongoInactivo <= 8.0){
        ACalidad = 'A';
        document.getElementById("calificacion").value = ACalidad;
        document.getElementById("calificacion").style.background = "#007000";
        document.getElementById("calificacion").style.color = "white";

        document.getElementById("causal_calificacion").style.borderColor = "#007000";
        document.getElementById("causal_calificacion").style.color = "#007000";
        document.getElementById("causal_calificacion").value       = "NOTA ALTA";

    } else if(porcentResecasLeves >= 0 && porcentResecasLeves <= 15.0){
        ACalidad = 'A';
        document.getElementById("calificacion").value = ACalidad;
        document.getElementById("calificacion").style.background = "#007000";
        document.getElementById("calificacion").style.color = "white";

        document.getElementById("causal_calificacion").style.borderColor = "#007000";
        document.getElementById("causal_calificacion").style.color = "#007000";
        document.getElementById("causal_calificacion").value       = "NOTA ALTA";

    } else if(porcentResecasGraves >= 0 && porcentResecasGraves <= 8.0){
        ACalidad = 'A';
        document.getElementById("calificacion").value = ACalidad;
        document.getElementById("calificacion").style.background = "#007000";
        document.getElementById("calificacion").style.color = "white";

        document.getElementById("causal_calificacion").style.borderColor = "#007000";
        document.getElementById("causal_calificacion").style.color = "#007000";
        document.getElementById("causal_calificacion").value       = "NOTA ALTA";

    } else if(porcentVanas >= 0 && porcentVanas <= 8.0){
        ACalidad = 'A';
        document.getElementById("calificacion").value = ACalidad;
        document.getElementById("calificacion").style.background = "#007000";
        document.getElementById("calificacion").style.color = "white";

        document.getElementById("causal_calificacion").style.borderColor = "#007000";
        document.getElementById("causal_calificacion").style.color = "#007000";
        document.getElementById("causal_calificacion").value       = "NOTA ALTA";

    } else if(porcentManchasLevesSemilla >= 0 && porcentManchasLevesSemilla <= 8.0){
        ACalidad = 'A';
        document.getElementById("calificacion").value = ACalidad;
        document.getElementById("calificacion").style.background = "#007000";
        document.getElementById("calificacion").style.color = "white";

        document.getElementById("causal_calificacion").style.borderColor = "#007000";
        document.getElementById("causal_calificacion").style.color = "#007000";
        document.getElementById("causal_calificacion").value       = "NOTA ALTA";

    } else if(porcentManchasGraves >= 0 && porcentManchasGraves <= 8.0){
        ACalidad = 'A';
        document.getElementById("calificacion").value = ACalidad;
        document.getElementById("calificacion").style.background = "#007000";
        document.getElementById("calificacion").style.color = "white";

        document.getElementById("causal_calificacion").style.borderColor = "#007000";
        document.getElementById("causal_calificacion").style.color = "#007000";
        document.getElementById("causal_calificacion").value       = "NOTA ALTA";

    } else if(porcentManchaNaranja >= 0 && porcentManchaNaranja <= 5.0){
        ACalidad = 'A';
        document.getElementById("calificacion").value = ACalidad;
        document.getElementById("calificacion").style.background = "#007000";
        document.getElementById("calificacion").style.color = "white";

        document.getElementById("causal_calificacion").style.borderColor = "#007000";
        document.getElementById("causal_calificacion").style.color = "#007000";
        document.getElementById("causal_calificacion").value       = "NOTA ALTA";

    } else if(porcentRandidez >= 0 && porcentRandidez <= 2.0){
        ACalidad = 'A';
        document.getElementById("calificacion").value = ACalidad;
        document.getElementById("calificacion").style.background = "#007000";
        document.getElementById("calificacion").style.color = "white";

        document.getElementById("causal_calificacion").style.borderColor = "#007000";
        document.getElementById("causal_calificacion").style.color = "#007000";
        document.getElementById("causal_calificacion").value       = "NOTA ALTA";

    } else if(porcentMembranaAdherida >= 0 && porcentMembranaAdherida <= 1.0){
        ACalidad = 'A';
        document.getElementById("calificacion").value = ACalidad;
        document.getElementById("calificacion").style.background = "#007000";
        document.getElementById("calificacion").style.color = "white";

        document.getElementById("causal_calificacion").style.borderColor = "#007000";
        document.getElementById("causal_calificacion").style.color = "#007000";
        document.getElementById("causal_calificacion").value       = "NOTA ALTA";

    } else if(SumDefectosSemillaPorcent >= 0 && SumDefectosSemillaPorcent <= 15.0){
        ACalidad = 'A';
        document.getElementById("calificacion").value = ACalidad;
        document.getElementById("calificacion").style.background = "#007000";
        document.getElementById("calificacion").style.color = "white";

        document.getElementById("causal_calificacion").style.borderColor = "#007000";
        document.getElementById("causal_calificacion").style.color = "#007000";
        document.getElementById("causal_calificacion").value       = "NOTA ALTA";

    }





    //Nota C
    if(porcentDanoInsectos >= 5.0001){
        CCalidad = 'C';
        document.getElementById("calificacion").value = CCalidad;
        document.getElementById("calificacion").style.background = "#de5c1c";
        document.getElementById("calificacion").style.color = "white";

        document.getElementById("causal_calificacion").style.borderColor = "#de5c1c";
        document.getElementById("causal_calificacion").style.color = "#de5c1c";
        document.getElementById("causal_calificacion").value       = "DAÑO INSECTOS";

    } else if(porcentHongoActivo >= 2.0001){
        CCalidad = 'C';
        document.getElementById("calificacion").value = CCalidad;
        document.getElementById("calificacion").style.background = "#de5c1c";
        document.getElementById("calificacion").style.color = "white";

        document.getElementById("causal_calificacion").style.borderColor = "#de5c1c";
        document.getElementById("causal_calificacion").style.color = "#de5c1c";
        document.getElementById("causal_calificacion").value       = "HONGO ACTIVO";

    } else if(porcentHongoInactivo >= 8.0001){
        CCalidad = 'C';
        document.getElementById("calificacion").value = CCalidad;
        document.getElementById("calificacion").style.background = "#de5c1c";
        document.getElementById("calificacion").style.color = "white";

        document.getElementById("causal_calificacion").style.borderColor = "#de5c1c";
        document.getElementById("causal_calificacion").style.color = "#de5c1c";
        document.getElementById("causal_calificacion").value       = "HONGO INACTIVO";

    } else if(porcentResecasLeves >= 15.0001){
        CCalidad = 'C';
        document.getElementById("calificacion").value = CCalidad;
        document.getElementById("calificacion").style.background = "#de5c1c";
        document.getElementById("calificacion").style.color = "white";

        document.getElementById("causal_calificacion").style.borderColor = "#de5c1c";
        document.getElementById("causal_calificacion").style.color = "#de5c1c";
        document.getElementById("causal_calificacion").value       = "RESECAS LEVES";

    } else if(porcentResecasGraves >= 8.0001){
        CCalidad = 'C';
        document.getElementById("calificacion").value = CCalidad;
        document.getElementById("calificacion").style.background = "#de5c1c";
        document.getElementById("calificacion").style.color = "white";

        document.getElementById("causal_calificacion").style.borderColor = "#de5c1c";
        document.getElementById("causal_calificacion").style.color = "#de5c1c";
        document.getElementById("causal_calificacion").value       = "RESECAS GRAVES";

    } else if(porcentVanas >= 8.0001){
        CCalidad = 'C';
        document.getElementById("calificacion").value = CCalidad;
        document.getElementById("calificacion").style.background = "#de5c1c";
        document.getElementById("calificacion").style.color = "white";

        document.getElementById("causal_calificacion").style.borderColor = "#de5c1c";
        document.getElementById("causal_calificacion").style.color = "#de5c1c";
        document.getElementById("causal_calificacion").value       = "VANAS";

    } else if(porcentManchasLevesSemilla >= 8.0001){
        CCalidad = 'C';
        document.getElementById("calificacion").value = CCalidad;
        document.getElementById("calificacion").style.background = "#de5c1c";
        document.getElementById("calificacion").style.color = "white";

        document.getElementById("causal_calificacion").style.borderColor = "#de5c1c";
        document.getElementById("causal_calificacion").style.color = "#de5c1c";
        document.getElementById("causal_calificacion").value       = "MANCHAS LEVES";

    } else if(porcentManchasGraves >= 8.0001){
        CCalidad = 'C';
        document.getElementById("calificacion").value = CCalidad;
        document.getElementById("calificacion").style.background = "#de5c1c";
        document.getElementById("calificacion").style.color = "white";

        document.getElementById("causal_calificacion").style.borderColor = "#de5c1c";
        document.getElementById("causal_calificacion").style.color = "#de5c1c";
        document.getElementById("causal_calificacion").value       = "MANCHAS GRAVES";

    } else if(porcentManchaNaranja >= 5.0001){
        CCalidad = 'C';
        document.getElementById("calificacion").value = CCalidad;
        document.getElementById("calificacion").style.background = "#de5c1c";
        document.getElementById("calificacion").style.color = "white";

        document.getElementById("causal_calificacion").style.borderColor = "#de5c1c";
        document.getElementById("causal_calificacion").style.color = "#de5c1c";
        document.getElementById("causal_calificacion").value       = "MANCHA NARANJA";

    } else if(porcentRandidez >= 2.0001){
        CCalidad = 'C';
        document.getElementById("calificacion").value = CCalidad;
        document.getElementById("calificacion").style.background = "#de5c1c";
        document.getElementById("calificacion").style.color = "white";

        document.getElementById("causal_calificacion").style.borderColor = "#de5c1c";
        document.getElementById("causal_calificacion").style.color = "#de5c1c";
        document.getElementById("causal_calificacion").value       = "RANCIDEZ";

    } else if(porcentMembranaAdherida >= 1.0001){
        CCalidad = 'C';
        document.getElementById("calificacion").value = CCalidad;
        document.getElementById("calificacion").style.background = "#de5c1c";
        document.getElementById("calificacion").style.color = "white";

        document.getElementById("causal_calificacion").style.borderColor = "#de5c1c";
        document.getElementById("causal_calificacion").style.color = "#de5c1c";
        document.getElementById("causal_calificacion").value       = "MEMBRANA AHERIDA";

    } else if(SumDefectosSemillaPorcent >= 15.0001){
        CCalidad = 'C';
        document.getElementById("calificacion").value = CCalidad;
        document.getElementById("calificacion").style.background = "#de5c1c";
        document.getElementById("calificacion").style.color = "white";

        document.getElementById("causal_calificacion").style.borderColor = "#de5c1c";
        document.getElementById("causal_calificacion").style.color = "#de5c1c";
        document.getElementById("causal_calificacion").value       = "SUM DEFECTOS";

    }





















     //--------------------------COLORES----------------------------//
    //ExtraLight
    var ExtraLight = Number(document.getElementById("extra_light").value);
    porcentExtraLight = ExtraLight*100/numeroFrutos;
    document.getElementById("extra_light_porcent").value = porcentExtraLight.toFixed(2);

    if(ExtraLight > 0){
        document.getElementById("extra_light").style.borderColor = "green";
        document.getElementById("extra_light_porcent").style.borderColor = "green";
    } else if(ExtraLight == ""){
        document.getElementById("extra_light").style.borderColor = "#e2e4e6";
        document.getElementById("extra_light_porcent").style.borderColor = "#e2e4e6";
    }


    //Light
    var Light = Number(document.getElementById("light").value);
    porcentLight = Light*100/numeroFrutos;
    document.getElementById("light_porcent").value = porcentLight.toFixed(2);

    if(Light > 0){
        document.getElementById("light").style.borderColor = "green";
        document.getElementById("light_porcent").style.borderColor = "green";
    } else if(Light == ""){
        document.getElementById("light").style.borderColor = "#e2e4e6";
        document.getElementById("light_porcent").style.borderColor = "#e2e4e6";
    }


    //LightAmbar
    var LightAmbar = Number(document.getElementById("light_ambar").value);
    porcentLightAmbar = LightAmbar*100/numeroFrutos;
    document.getElementById("light_ambar_porcent").value = porcentLightAmbar.toFixed(2);

    if(LightAmbar > 0){
        document.getElementById("light_ambar").style.borderColor = "green";
        document.getElementById("light_ambar_porcent").style.borderColor = "green";
    } else if(LightAmbar == ""){
        document.getElementById("light_ambar").style.borderColor = "#e2e4e6";
        document.getElementById("light_ambar_porcent").style.borderColor = "#e2e4e6";
    }


    //Ambar
    var Ambar = Number(document.getElementById("ambar").value);
    porcentAmbar = Ambar*100/numeroFrutos;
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
    porcentAmarillas = Amarillas*100/numeroFrutos;
    document.getElementById("amarillas_porcent").value = porcentAmarillas.toFixed(2);

    if(Amarillas > 0){
        document.getElementById("amarillas").style.borderColor = "green";
        document.getElementById("amarillas_porcent").style.borderColor = "green";
    } else if(Amarillas == ""){
        document.getElementById("amarillas").style.borderColor = "#e2e4e6";
        document.getElementById("amarillas_porcent").style.borderColor = "#e2e4e6";
    }



    //TOTAL COLORES
    var sumaGramosColores       = ExtraLight+Light+LightAmbar+Ambar+Amarillas;
    var sumaPorcentColores      = porcentExtraLight+porcentLight+porcentLightAmbar+porcentAmbar+porcentAmarillas;

    document.getElementById("total_colores").value          = sumaGramosColores.toFixed(0);
    document.getElementById("total_colores_porcent").value  = sumaPorcentColores.toFixed(2);

    if(sumaGramosColores+SumDefectosSemilla == numeroFrutos){

        document.getElementById("total_colores").style.borderColor = "green";
        document.getElementById("total_colores_porcent").style.borderColor = "green";

    } else {
        document.getElementById("total_colores").style.borderColor = "red";
        document.getElementById("total_colores_porcent").style.borderColor = "red";
    }




    //SUMA DEFECTOS Y COLORES
    var sumacoloresDefectos          = sumaGramosColores+SumDefectosSemilla;
    var sumacoloresDefectosPorcent   = sumaPorcentColores+SumDefectosSemillaPorcent;


    if(sumacoloresDefectos > 0){
        document.getElementById("total_defectos_colores").value = sumacoloresDefectos.toFixed(0);
        document.getElementById("total_colores_defectos_porcent").value = sumacoloresDefectosPorcent.toFixed(2);

        document.getElementById("total_defectos_colores").style.borderColor = "green";
        document.getElementById("total_colores_defectos_porcent").style.borderColor = "green";

    } else if(sumacoloresDefectos == ""){
        document.getElementById("total_defectos_colores").value = 0;
        document.getElementById("total_colores_defectos_porcent").value = 0;

        document.getElementById("total_defectos_colores").style.borderColor = "#e2e4e6";
        document.getElementById("total_colores_defectos_porcent").style.borderColor = "#e2e4e6";
    }





    // if(sumaGramosColores > 0){
    //     document.getElementById("total_colores").style.borderColor = "green";
    //     document.getElementById("total_colores_porcent").style.borderColor = "green";
    // } else if(sumaGramosColores == ""){
    //     document.getElementById("total_colores").style.borderColor = "#e2e4e6";
    //     document.getElementById("total_colores_porcent").style.borderColor = "#e2e4e6";
    // }




     //PESO TOTAL
     if(sumaGramosColores > 0){

        var AlertaTotalColoresPesoSemilla = document.getElementById("alerta_total_colores_semillas");


        if(sumacoloresDefectos == numeroFrutos){

            AlertaTotalColoresPesoSemilla.innerHTML = "";

        } else {

            AlertaTotalColoresPesoSemilla.innerHTML = "<div><h3 class='fs-7 mt-5 text-danger'>Atención! la suma total de tus colores y defectos no es igual al numero de frutos de la muestra, recomendamos revisar tu información</h3></div>";
        }

    } else {

        var AlertaTotalColoresPesoSemilla = document.getElementById("alerta_total_colores_semillas");
        AlertaTotalColoresPesoSemilla.innerHTML = "";
    }







}
