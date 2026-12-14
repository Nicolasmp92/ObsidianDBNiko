function PreCosechaDagen(){

    //Cantidad de Frutos
    var muestraCalibres = Number(document.getElementById("muestra_calibres").value);


    //PreCalibre
    var PreCalibre = Number(document.getElementById("cal_precalibre").value);
    porcentPreCalibre = PreCalibre*100/muestraCalibres;
    document.getElementById("cal_precalibre_porcent").value = porcentPreCalibre.toFixed(2);

    if(PreCalibre > 0){
        document.getElementById("cal_precalibre").style.borderColor = "green";
        document.getElementById("cal_precalibre_porcent").style.borderColor = "green";
    } else if(PreCalibre == ""){
        document.getElementById("cal_precalibre").style.borderColor = "#e2e4e6";
        document.getElementById("cal_precalibre_porcent").style.borderColor = "#e2e4e6";
    }


     //Cal_xl
     var Cal_xl = Number(document.getElementById("cal_xl").value);
    porcentCal_xl = Cal_xl*100/muestraCalibres;
    document.getElementById("cal_xl_porcent").value = porcentCal_xl.toFixed(2);

    if(Cal_xl > 0){
        document.getElementById("cal_xl").style.borderColor = "green";
        document.getElementById("cal_xl_porcent").style.borderColor = "green";
    } else if(Cal_xl == ""){
        document.getElementById("cal_xl").style.borderColor = "#e2e4e6";
        document.getElementById("cal_xl_porcent").style.borderColor = "#e2e4e6";
    }


    //Cal_j
    var Cal_j = Number(document.getElementById("cal_j").value);
    porcentCal_j = Cal_j*100/muestraCalibres;
    document.getElementById("cal_j_porcent").value = porcentCal_j.toFixed(2);

    if(Cal_j > 0){
        document.getElementById("cal_j").style.borderColor = "green";
        document.getElementById("cal_j_porcent").style.borderColor = "green";
    } else if(Cal_j == ""){
        document.getElementById("cal_j").style.borderColor = "#e2e4e6";
        document.getElementById("cal_j_porcent").style.borderColor = "#e2e4e6";
    }


    //Cal_2j
    var Cal_2j = Number(document.getElementById("cal_2j").value);
    porcentCal_2j = Cal_2j*100/muestraCalibres;
    document.getElementById("cal_2j_porcent").value = porcentCal_2j.toFixed(2);

    if(Cal_2j > 0){
        document.getElementById("cal_2j").style.borderColor = "green";
        document.getElementById("cal_2j_porcent").style.borderColor = "green";
    } else if(Cal_2j == ""){
        document.getElementById("cal_2j").style.borderColor = "#e2e4e6";
        document.getElementById("cal_2j_porcent").style.borderColor = "#e2e4e6";
    }


    //Cal_3j
    var Cal_3j = Number(document.getElementById("cal_3j").value);
    porcentCal_3j = Cal_3j*100/muestraCalibres;
    document.getElementById("cal_3j_porcent").value = porcentCal_3j.toFixed(2);

    if(Cal_3j > 0){
        document.getElementById("cal_3j").style.borderColor = "green";
        document.getElementById("cal_3j_porcent").style.borderColor = "green";
    } else if(Cal_3j == ""){
        document.getElementById("cal_3j").style.borderColor = "#e2e4e6";
        document.getElementById("cal_3j_porcent").style.borderColor = "#e2e4e6";
    }


    //Cal_4j
    var Cal_4j = Number(document.getElementById("cal_4j").value);
    porcentCal_4j = Cal_4j*100/muestraCalibres;
    document.getElementById("cal_4j_porcent").value = porcentCal_4j.toFixed(2);

    if(Cal_4j > 0){
        document.getElementById("cal_4j").style.borderColor = "green";
        document.getElementById("cal_4j_porcent").style.borderColor = "green";
    } else if(Cal_4j == ""){
        document.getElementById("cal_4j").style.borderColor = "#e2e4e6";
        document.getElementById("cal_4j_porcent").style.borderColor = "#e2e4e6";
    }


    //TOTAL
    var totalCalibres = porcentPreCalibre+porcentCal_xl+porcentCal_j+porcentCal_2j+porcentCal_3j+porcentCal_4j;
    document.getElementById("total_calibres_porcent").value = Number(totalCalibres).toFixed(0);


    if(totalCalibres > 0 && totalCalibres < 101){
        document.getElementById("total_calibres_porcent").style.borderColor = "green";

        document.getElementById("AvisoResultadosCalibres").innerHTML = "";
    } else if(totalCalibres == ""){
        document.getElementById("total_calibres_porcent").style.borderColor = "#e2e4e6";

        document.getElementById("AvisoResultadosCalibres").innerHTML = "";
    } else if(totalCalibres >= 101){
        document.getElementById("total_calibres_porcent").style.borderColor = "red";

        document.getElementById("AvisoResultadosCalibres").innerHTML = "<h3 class='fs-8 text-danger mb-5'>ATENCIÓN! RECOMENDAMOS REVISAR TU INFORMACION, TUS RESULTADOS PODRIAN ESTAR INCORRECTOS<h3>";

    }










    //*************************COLORES*********************************** */
     //Cantidad de Frutos
     var muestraColores = Number(document.getElementById("muestra_colores").value);


     //ColorMenor_30
     var ColorMenor_30 = Number(document.getElementById("color_menos_30").value);
     porcentColorMenor_30 = ColorMenor_30*100/muestraColores;
     document.getElementById("color_menos_30_porcent").value = porcentColorMenor_30.toFixed(2);

     if(ColorMenor_30 > 0){
         document.getElementById("color_menos_30").style.borderColor = "green";
         document.getElementById("color_menos_30_porcent").style.borderColor = "green";
     } else if(ColorMenor_30 == ""){
         document.getElementById("color_menos_30").style.borderColor = "#e2e4e6";
         document.getElementById("color_menos_30_porcent").style.borderColor = "#e2e4e6";
     }


     //Color_30_50
     var Color_30_50 = Number(document.getElementById("color_30_50").value);
     porcentColor_30_50 = Color_30_50*100/muestraColores;
     document.getElementById("color_30_50_porcent").value = porcentColor_30_50.toFixed(2);

     if(Color_30_50 > 0){
         document.getElementById("color_30_50").style.borderColor = "green";
         document.getElementById("color_30_50_porcent").style.borderColor = "green";
     } else if(Color_30_50 == ""){
         document.getElementById("color_30_50").style.borderColor = "#e2e4e6";
         document.getElementById("color_30_50_porcent").style.borderColor = "#e2e4e6";
     }


     //Color_50_70
     var Color_50_70 = Number(document.getElementById("color_50_70").value);
     porcentColor_50_70 = Color_50_70*100/muestraColores;
     document.getElementById("color_50_70_porcent").value = porcentColor_50_70.toFixed(2);

     if(Color_50_70 > 0){
         document.getElementById("color_50_70").style.borderColor = "green";
         document.getElementById("color_50_70_porcent").style.borderColor = "green";
     } else if(Color_50_70 == ""){
         document.getElementById("color_50_70").style.borderColor = "#e2e4e6";
         document.getElementById("color_50_70_porcent").style.borderColor = "#e2e4e6";
     }


     //ColorMayor_70
     var ColorMayor_70 = Number(document.getElementById("color_mayor_70").value);
     porcentColorMayor_70 = ColorMayor_70*100/muestraColores;
     document.getElementById("color_mayor_70_porcent").value = porcentColorMayor_70.toFixed(2);

     if(ColorMayor_70 > 0){
         document.getElementById("color_mayor_70").style.borderColor = "green";
         document.getElementById("color_mayor_70_porcent").style.borderColor = "green";
     } else if(ColorMayor_70 == ""){
         document.getElementById("color_mayor_70").style.borderColor = "#e2e4e6";
         document.getElementById("color_mayor_70_porcent").style.borderColor = "#e2e4e6";
     }



      //TOTAL
    var totalColores = porcentColorMenor_30+porcentColor_30_50+porcentColor_50_70+porcentColorMayor_70;
    document.getElementById("total_colores_porcent").value = Number(totalColores).toFixed(0);


    if(totalColores > 0 && totalColores < 101){
        document.getElementById("total_colores_porcent").style.borderColor = "green";

        document.getElementById("AvisoResultadosColores").innerHTML = "";
    } else if(totalColores == ""){
        document.getElementById("total_colores_porcent").style.borderColor = "#e2e4e6";

        document.getElementById("AvisoResultadosColores").innerHTML = "";
    } else if(totalColores >= 101){
        document.getElementById("total_colores_porcent").style.borderColor = "red";

        document.getElementById("AvisoResultadosColores").innerHTML = "<h3 class='fs-8 text-danger mb-5'>ATENCIÓN! RECOMENDAMOS REVISAR TU INFORMACION, TUS RESULTADOS PODRIAN ESTAR INCORRECTOS<h3>";

    }





}
