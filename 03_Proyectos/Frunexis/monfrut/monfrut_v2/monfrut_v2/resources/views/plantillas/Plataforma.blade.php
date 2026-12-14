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
    <link rel="shortcut icon" href="{{ asset('img/logo/logoSmall.png') }}" />
    <link href='https://fonts.googleapis.com/css?family=Poppins' rel='stylesheet'>

    <!--Refrescar Caché-->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">


    <!--begin::Fonts(mandatory for all pages)-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <!--end::Fonts-->
    <!--begin::Global Stylesheets Bundle(mandatory for all pages)-->
    <link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
    <!--Datatables-->
    <link href="{{ asset('assets/plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />

    <!--Spinners-->
    <link rel="stylesheet" href="{{ asset('css/Spinner.css')}}">

    <!--Estilos css-->
    <link rel="stylesheet" href="{{ asset('css/Estilos.css') }}">

    {{-- ICONOS FONT AWESOME --}}
    <link rel="stylesheet" href="{{ asset('fontawesome/css/all.min.css') }}">

       <!-- ANIMATE CSS-->
    <link rel="stylesheet"  href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    {{-- FANCYBOX CSS --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.css">


    <!--Steps Wizard-->
    <link rel="stylesheet" href="{{ asset('css/wizard.css') }}">

    <!--Datepickers-->
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

    <!--Progress Circle-->
    <link rel="stylesheet" href="{{ asset('progress-circle/css/progresscircle.css') }}">

    <!--Grafic Puntos Criticos-->
    <link rel="stylesheet" href="{{ asset('css/graficPuntos.css') }}">

    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">








	</head>
	<!--end::Head-->
	<!--begin::Body-->
	<body id="kt_app_body" data-kt-app-layout="dark-sidebar" data-kt-app-header-fixed="true" data-kt-app-sidebar-enabled="true" data-kt-app-sidebar-fixed="true" data-kt-app-sidebar-hoverable="true" data-kt-app-sidebar-push-header="true" data-kt-app-sidebar-push-toolbar="true" data-kt-app-sidebar-push-footer="true" data-kt-app-toolbar-enabled="true" class="app-default">

		<!--begin::App-->
		<div class="d-flex flex-column flex-root app-root" id="kt_app_root">
			<!--begin::Page-->
			<div class="app-page flex-column flex-column-fluid" id="kt_app_page">
                @include('plantillas.Cabecera')
				<!--begin::Wrapper-->
				<div class="app-wrapper flex-column flex-row-fluid" id="kt_app_wrapper">
                    @include('Menu')
                    @yield('content')





                    <!--Scroll TOP-->
                    <div id="kt_scrolltop" class="scrolltop" data-kt-scrolltop="true">
                        <span class="svg-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect opacity="0.5" x="13" y="6" width="13" height="2" rx="1" transform="rotate(90 13 6)" fill="currentColor" />
                                <path d="M12.5657 8.56569L16.75 12.75C17.1642 13.1642 17.8358 13.1642 18.25 12.75C18.6642 12.3358 18.6642 11.6642 18.25 11.25L12.7071 5.70711C12.3166 5.31658 11.6834 5.31658 11.2929 5.70711L5.75 11.25C5.33579 11.6642 5.33579 12.3358 5.75 12.75C6.16421 13.1642 6.83579 13.1642 7.25 12.75L11.4343 8.56569C11.7467 8.25327 12.2533 8.25327 12.5657 8.56569Z" fill="currentColor" />
                            </svg>
                        </span>
                    </div>

                    @include('Includes.footer')
				</div>
			</div>
		</div>



		<!--begin::Javascript-->



		<!--begin::Global Javascript Bundle(mandatory for all pages)-->
         <!--Jquery-->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

		<script src="{{  asset('assets/plugins/global/plugins.bundle.js') }}"></script>
		<script src="{{  asset('assets/js/scripts.bundle.js') }}"></script>


		<!--end::Global Javascript Bundle-->
		<!--begin::Vendors Javascript(used for this page only)-->
		<script src="{{ asset('assets/plugins/custom/fullcalendar/fullcalendar.bundle.js') }}"></script>
		<script src="https://cdn.amcharts.com/lib/5/index.js"></script>
		<script src="https://cdn.amcharts.com/lib/5/xy.js"></script>
		<script src="https://cdn.amcharts.com/lib/5/percent.js"></script>
		<script src="https://cdn.amcharts.com/lib/5/radar.js"></script>
		<script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>
		<script src="https://cdn.amcharts.com/lib/5/map.js"></script>
		<script src="https://cdn.amcharts.com/lib/5/geodata/worldLow.js"></script>
		<script src="https://cdn.amcharts.com/lib/5/geodata/continentsLow.js"></script>
		<script src="https://cdn.amcharts.com/lib/5/geodata/usaLow.js"></script>
		<script src="https://cdn.amcharts.com/lib/5/geodata/worldTimeZonesLow.js"></script>
		<script src="https://cdn.amcharts.com/lib/5/geodata/worldTimeZoneAreasLow.js"></script>
		<!--end::Vendors Javascript-->
		<!--begin::Custom Javascript(used for this page only)-->
		<script src="{{  asset('assets/js/widgets.bundle.js') }}"></script>
		<script src="{{  asset('assets/js/custom/widgets.js') }}"></script>
		<script src="{{  asset('assets/js/custom/apps/chat/chat.js') }}"></script>
		<script src="{{  asset('assets/js/custom/utilities/modals/upgrade-plan.js') }}"></script>
		<script src="{{  asset('assets/js/custom/utilities/modals/create-app.js') }}"></script>
		<script src="{{  asset('assets/js/custom/utilities/modals/new-target.js') }}"></script>
		<script src="{{  asset('assets/js/custom/utilities/modals/users-search.js') }}"></script>
		<!--end::Custom Javascript-->
		<!--Datatables-->
        <script src="{{  asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
        <script src="{{  asset('assets/js/custom/apps/user-management/users/list/table.js') }}"></script>
		<script src="{{  asset('assets/js/custom/apps/user-management/users/list/add.js') }}"></script>


        <!-- SWEET ALERT 2-->
        <script src="{{ asset('js/sweetalert2@10.js') }}"></script>

        <!--Tablas-->
        <script src="{{ asset('js/Tablas.js') }}"></script>

         <!--PROJECTS-->
        <script src="{{ asset('assets/js/custom/apps/projects/project/project.js') }}"></script>

        <!--Steps Wizard-->
        <script src="{{ asset('js/Steeps/jqBootstrapValidation.js') }}"></script>
        <script src="{{ asset('js/Steeps/jquery.steps.min.js') }}"></script>
        <script src="{{ asset('js/Steeps/jquery.validate.min.js') }}"></script>
        <script src="{{ asset('js/Steeps/wizard-steps.js') }}"></script>

        <!--Datepickers-->
        <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>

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

       {{-- FANCY BOX --}}
       <script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>

       <!--Summernote-->
       <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
       <script src="https://cdn.ckeditor.com/ckeditor5/39.0.2/classic/ckeditor.js"></script>

        <!--Grafic Puntos Criticos-->
        <script src="{{ asset('js/graficPuntos.js') }}"></script>

        <!--Generales Js-->
        <script src="{{ asset('js/SelectDinamic/Generales.js') }}"></script>

        <!--Mis Js-->
        <script src="{{ asset('js/main.js') }}"></script>





        @yield('js')


	</body>
	<!--end::Body-->
</html>
