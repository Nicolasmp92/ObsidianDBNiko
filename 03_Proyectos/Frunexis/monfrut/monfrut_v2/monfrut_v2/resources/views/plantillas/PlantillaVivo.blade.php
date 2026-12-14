<!DOCTYPE html>
<!--
Author: Keenthemes
Product Name: Metronic
Product Version: 8.1.7
Purchase: https://1.envato.market/EA4JP
Website: http://www.keenthemes.com
Contact: support@keenthemes.com
Follow: www.twitter.com/keenthemes
Dribbble: www.dribbble.com/keenthemes
Like: www.facebook.com/keenthemes
License: For each use you must have a valid license purchased only from above link in order to legally use the theme for your project.
-->
<html lang="en">


	<head>
    <title>QC MANAGER</title>
    <meta charset="utf-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="article" />
    <link rel="shortcut icon" href="{{ asset('img/logo/favicon32.png') }}" />
    <link href='https://fonts.googleapis.com/css?family=Poppins' rel='stylesheet'>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">




    <!--begin::Fonts(mandatory for all pages)-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <!--end::Fonts-->
    <!--begin::Global Stylesheets Bundle(mandatory for all pages)-->
    <link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
    <!--Datatables-->
    <link href="{{ asset('assets/plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />


    <!--Estilos css-->
    <link rel="stylesheet" href="{{ asset('css/Estilos.css') }}">

    {{-- ICONOS FONT AWESOME --}}
    <link rel="stylesheet" href="{{ asset('fontawesome/css/all.min.css') }}">

       <!-- ANIMATE CSS-->
    <link rel="stylesheet"  href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <!--Steps Wizard-->
    <link rel="stylesheet" href="{{ asset('css/wizard.css') }}">


    <!--Progress Circle-->
    <link rel="stylesheet" href="{{ asset('progress-circle/css/progresscircle.css') }}">

    <!--Grafic Puntos Criticos-->
    <link rel="stylesheet" href="{{ asset('css/graficPuntos.css') }}">



	</head>
	<!--end::Head-->
	<!--begin::Body-->
	<body style="background-color: #f1f3f4">






		<!--begin::Javascript-->



		<!--begin::Global Javascript Bundle(mandatory for all pages)-->
         <!--Jquery-->
         <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

         <script src="{{  asset('assets/plugins/global/plugins.bundle.js') }}"></script>
         <script src="{{  asset('assets/js/scripts.bundle.js') }}"></script>



         <!-- SWEET ALERT 2-->
         <script src="{{ asset('js/sweetalert2@10.js') }}"></script>


         <!--Steps Wizard-->
         <script src="{{ asset('js/Steeps/jqBootstrapValidation.js') }}"></script>
         <script src="{{ asset('js/Steeps/jquery.steps.min.js') }}"></script>
         <script src="{{ asset('js/Steeps/jquery.validate.min.js') }}"></script>
         <script src="{{ asset('js/Steeps/wizard-steps.js') }}"></script>


         <!--HightCharts-->
         <script src="https://code.highcharts.com/highcharts.js"></script>
         <script src="https://code.highcharts.com/highcharts-more.js"></script>
         <script src="https://code.highcharts.com/modules/data.js"></script>
         <script src="https://code.highcharts.com/modules/drilldown.js"></script>
         <script src="https://code.highcharts.com/modules/exporting.js"></script>
         <script src="https://code.highcharts.com/modules/export-data.js"></script>
         <script src="https://code.highcharts.com/modules/accessibility.js"></script>

          <!--Progress Circle-->
        <script src="{{ asset('progress-circle/js/progresscircle.js') }}"></script>

         <!--Grafic Puntos Criticos-->
         <script src="{{ asset('js/graficPuntos.js') }}"></script>

         <!--SEMI CIRCLE JS-->
         <script src="{{ asset('js/jquery-3.3.1.semiCircle.slim.min.js') }}"></script>

        @yield('js')


	</body>
	<!--end::Body-->
</html>
