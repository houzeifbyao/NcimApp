
<!DOCTYPE html>
<html>
<head>
	<!-- Basic Page Info -->
	<meta charset="utf-8">
	<title>NCIM ADMIN</title>
	<!-- Mobile Specific Metas -->
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <!-- Site favicon -->
	<link rel="apple-touch-icon" sizes="180x180" href="../uploads/sites/18/2023/10/logoncim.png">
	<link rel="icon" type="image/png" sizes="32x32" href="../uploads/sites/18/2023/10/logoncim.png">
	<link rel="icon" type="image/png" sizes="16x16" href="../uploads/sites/18/2023/10/logoncim.png">
	<!-- Google Font -->
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
	<!-- CSS -->
	<link rel="stylesheet" type="text/css" href="{{asset('admin/vendors/styles/core.css')}}">
	<link rel="stylesheet" type="text/css" href="{{asset('admin/vendors/styles/icon-font.min.css')}}">
	<link rel="stylesheet" type="text/css" href="{{asset('admin/src/plugins/datatables/css/dataTables.bootstrap4.min.css')}}">
	<link rel="stylesheet" type="text/css" href="{{asset('admin/src/plugins/datatables/css/responsive.bootstrap4.min.css')}}">
	<link rel="stylesheet" type="text/css" href="{{asset('admin/vendors/styles/style.css')}}">

	<link rel="stylesheet" type="text/css" href="{{asset('admin/src/plugins/jquery-steps/jquery.steps.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/src/plugins/cropperjs/dist/cropper.css')}}">
	<link rel="stylesheet" type="text/css" href="{{asset('admin/vendors/styles/style.css')}}">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" integrity="sha512-vKMx8UnXk60zUwyUnUPM3HbQo8QfmNx7+ltw8Pm5zLusl1XIfwcxo8DbWCqMGKaWeNxWA8yrx5v3SaVpMvR3CA==" crossorigin="anonymous" referrerpolicy="no-referrer" />


	<!-- Global site tag (gtag.js) - Google Analytics -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=UA-119386393-1"></script>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());

		gtag('config', 'UA-119386393-1');
	</script>
</head>
<body>
	{{-- <div class="pre-loader">
		<div class="pre-loader-box">
			<div class="loader-logo"><img src="{{asset('admin/vendors/images/lg.png')}}" alt=""></div>
			<div class='loader-progress' id="progress_div">
				<div class='bar' id='bar1'></div>
			</div>
			<div class='percent' id='percent1'>0%</div>
			<div class="loading-text">
				Chargement...
			</div>
		</div>
	</div> --}}

    {{--  START NAVBAR  --}}
	@extends('partials.navbar')
    {{--  END NAVBAR  --}}

    {{--  START RIGHT SIDEBAR  --}}
    @extends('partials.sidebarleft')
     {{--  END RIGHT SIDEBAR  --}}


    {{----------START LEFT SIDEBAR----------}}
    @extends('partials.sidebarright')
    {{----------END LEFT SIDEBAR----------}}

<div class="mobile-menu-overlay"></div>

      {{--  START CONTENT  --}}
    @yield('content')
     {{--  END CONTENT  --}}

       {{--  START FOOTER  --}}
            <div class="footer-wrap pd-20 mb-20 card-box">
				Copyright© 2023 NCIM, Tous droits réservés.
			</div>
       {{--  END FOOTER  --}}
		</div>
	</div>

	<!-- js -->
	<script src="{{asset('admin/vendors/scripts/core.js')}}"></script>
	<script src="{{asset('admin/vendors/scripts/script.min.js')}}"></script>
	<script src="{{asset('admin/vendors/scripts/process.js')}}"></script>
	<script src="{{asset('admin/vendors/scripts/layout-settings.js')}}"></script>
	<script src="{{asset('admin/src/plugins/apexcharts/apexcharts.min.js')}}"></script>
	<script src="{{asset('admin/src/plugins/datatables/js/jquery.dataTables.min.js')}}"></script>
	<script src="{{asset('admin/src/plugins/datatables/js/dataTables.bootstrap4.min.js')}}"></script>
	<script src="{{asset('admin/src/plugins/datatables/js/dataTables.responsive.min.js')}}"></script>
	<script src="{{asset('admin/src/plugins/datatables/js/responsive.bootstrap4.min.js')}}"></script>
	<script src="{{asset('admin/vendors/scripts/dashboard.js')}}"></script>

	<!-- buttons for Export datatable -->
	<script src="{{asset('admin/src/plugins/datatables/js/dataTables.buttons.min.js')}}"></script>
	<script src="{{asset('admin/src/plugins/datatables/js/buttons.bootstrap4.min.js')}}"></script>
	<script src="{{asset('admin/src/plugins/datatables/js/buttons.print.min.js')}}"></script>
	<script src="{{asset('admin/src/plugins/datatables/js/buttons.html5.min.js')}}"></script>
	<script src="{{asset('admin/src/plugins/datatables/js/buttons.flash.min.js')}}"></script>
	<script src="{{asset('admin/src/plugins/datatables/js/pdfmake.min.js')}}"></script>
	<script src="{{asset('admin/src/plugins/datatables/js/vfs_fonts.js')}}"></script>
    <!-- Datatable Setting js -->
	<script src="{{asset('admin/vendors/scripts/datatable-setting.js')}}"></script></body>

	<script src="{{asset('admin/src/plugins/jquery-steps/jquery.steps.js')}}"></script>
	<script src="{{asset('admin/vendors/scripts/steps-setting.js')}}"></script>

	<script src="{{asset('admin/src/plugins/cropperjs/dist/cropper.js')}}"></script>
	<script src="{{asset('admin/src/plugins/cropperjs/dist/cropper-init.js')}}"></script>
    <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>

	<!-- buttons for Export datatable -->
	<script src="{{asset('admin/src/plugins/datatables/js/dataTables.buttons.min.js')}}"></script>

    <!-- add sweet alert js & css in footer -->
	<script src="src/plugins/sweetalert2/sweetalert2.all.js"></script>
	<script src="src/plugins/sweetalert2/sweet-alert.init.js"></script>
    {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    @yield('scripts')
</body>
</html>
