<!DOCTYPE html>
<html lang="en">
	<!--begin::Head-->
	<head>
    <title>Almahue</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="shortcut icon" href="{{ asset('img/logo/favicon.ico') }}" />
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

    <!--Spinners-->
    <link rel="stylesheet" href="{{ asset('css/Spinner.css')}}">

    <!--Estilos css-->
    <link rel="stylesheet" href="{{ asset('css/EstilosWebPage.css') }}">

    {{-- ICONOS FONT AWESOME --}}
    <link rel="stylesheet" href="{{ asset('fontawesome/css/all.min.css') }}">

       <!-- ANIMATE CSS-->
    <link rel="stylesheet"  href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <!--FLATPICKERS-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    {{-- FANCYBOX CSS --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.css">




	</head>

<body class="bg-white" data-bs-spy="scroll">
    <div class="d-flex flex-column flex-root app-root" id="kt_app_root">
        <div class="app-page flex-column flex-column-fluid" id="kt_app_page">
            <div class="app-wrapper flex-column flex-row-fluid" id="kt_app_wrapper">
                @yield('content')















        </div>
    </div>
</div>



		<!--begin::Javascript-->



		<!--begin::Global Javascript Bundle(mandatory for all pages)-->
         <!--Jquery-->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

		<script src="{{  asset('assets/plugins/global/plugins.bundle.js') }}"></script>
		<script src="{{  asset('assets/js/scripts.bundle.js') }}"></script>



        <!-- JS BOOTSTRAP-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-p34f1UUtsS3wqzfto5wAAmdvj+osOnFyQFpp4Ua3gs/ZVWx6oOypYoCJhGGScy+8" crossorigin="anonymous"></script>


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
		{{-- <script src="{{  asset('assets/js/widgets.bundle.js') }}"></script> --}}
		{{-- <script src="{{  asset('assets/js/custom/widgets.js') }}"></script> --}}

        <!--JS NOTIFICACIONES TOAST-->
        <script src="{{ asset('app-assets/vendors/js/extensions/toastr.min.js')}}"></script>
        <script src="{{ asset('app-assets/js/scripts/extensions/toastr.js')}}"></script>


        <!-- SWEET ALERT 2-->
        <script src="{{ asset('js/sweetalert2@10.js') }}"></script>

        <!--Tablas-->
        <script src="{{ asset('js/Tablas.js') }}"></script>

         <!--PROJECTS-->
        <script src="{{ asset('assets/js/custom/apps/projects/project/project.js') }}"></script>

        <!--FLATPICKERS-->
        <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

        {{-- FANCY BOX --}}
        <script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>

        <!--Mis Js-->
        <script src="{{ asset('js/main.js') }}"></script>




        @yield('js')


	</body>
	<!--end::Body-->
</html>
