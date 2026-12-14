
    //PORCENTAJES
    porcentCal_mayor_36      = Number(document.getElementById("cal_mayor_36_porcent").value);
    porcentCal_34_36         = Number(document.getElementById("cal_34_36_porcent").value);
    porcentCal_32_34         = Number(document.getElementById("cal_32_34_porcent").value);
    porcentCal_30_32         = Number(document.getElementById("cal_30_32_porcent").value);
    porcentCal_28_30         = Number(document.getElementById("cal_28_30_porcent").value);
    porcentCal_26_28         = Number(document.getElementById("cal_26_28_porcent").value);
    porcentCal_menor_26      = Number(document.getElementById("cal_menor_26_porcent").value);
    porcentPrecalibre        = Number(document.getElementById("precalibre_porcent").value);




    //COLORES
    porcentExtra_light       = Number(document.getElementById("extra_light_porcent").value);
    porcentLight             = Number(document.getElementById("light_porcent").value);
    porcentLight_ambar       = Number(document.getElementById("light_ambar_porcent").value);
    porcentAmbar             = Number(document.getElementById("ambar_porcent").value);
    porcentAmarillas         = Number(document.getElementById("amarillas_porcent").value);



    //PRE EMBARQUE
    var PreEmbarque = Number(document.getElementById("pre_embarque").value);

    if(PreEmbarque == 1){
        var NameCalibres    = 'Size';

        if(porcentPrecalibre > 0){
            var NameTotalPrecalibre = '<span style="font-size:12px">Total Pre-Caliber:</span>&nbsp&nbsp <span style="font-size:13px">'+porcentPrecalibre.toFixed(1)+'%</span>';
        } else {
            var NameTotalPrecalibre = '';
        }

        var NameAmarillas = 'Yellow';


    } else {
        var NameCalibres    = 'Calibres';

        if(porcentPrecalibre > 0){
            var NameTotalPrecalibre = '<span style="font-size:12px">Total Precalibre:</span>&nbsp&nbsp <span style="font-size:13px">'+porcentPrecalibre.toFixed(1)+'%</span>';
        } else {
            var NameTotalPrecalibre = '';
        }

        var NameAmarillas = 'Amarillas';

    }






    //*******************************GRAFICO CALIBRES*************************************** */

    Highcharts.chart('graficaCalibres', {
        chart: {
            type: 'column'
        },
        title: {
            align: 'left',
            text: NameTotalPrecalibre,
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
                name: NameCalibres,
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
            labelGraficAmarillas     = NameAmarillas;
        }  else {
            porcentGraficAmarillas   = null;
            labelGraficAmarillas     = null;
        }



    // Build the chart
    Highcharts.chart('graficaColores', {
        chart: {
            plotBackgroundColor: null,
            plotBorderWidth: null,
            plotShadow: false,
            type: 'pie'
        },
        title: {
            text: '',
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
