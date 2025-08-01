<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description"
    content="">
  <meta name="keywords"
    content="">
  <meta name="author" content="">
  <meta name="robots" content="index, follow">

  <title>Networsys crm</title>
  
  <script src="{{asset('crm/assets/js/theme-script.js')}}" type="a406ce92db3170ec03c1a937-text/javascript"></script>

  <link rel="apple-touch-icon" sizes="180x180" href="assets/img/apple-touch-icon.png">

  <link rel="icon" href="{{asset('crm/assets/img/logo/networsys-logo.png')}}" type="image/x-icon">
  <link rel="shortcut icon" href="{{asset('crm/assets/img/logo/networsys-logo.png')}}" type="image/x-icon">

  <link rel="stylesheet" href="{{asset('crm/assets/css/bootstrap.min.css')}}">

  <link rel="stylesheet" href="{{asset('crm/assets/plugins/select2/css/select2.min.css')}}">

  <link rel="stylesheet" href="{{asset('crm/assets/plugins/tabler-icons/tabler-icons.css')}}">

  <link rel="stylesheet" href="{{asset('crm/assets/css/dataTables.bootstrap5.min.css')}}">
  	<!-- Feathericon CSS -->
	<link rel="stylesheet" href="{{asset('crm/assets/css/feather.css')}}">

  <link rel="stylesheet" href="{{asset('crm/assets/plugins/fontawesome/css/fontawesome.min.css')}}">
  <link rel="stylesheet" href="{{asset('crm/assets/plugins/fontawesome/css/all.min.css')}}">

  <link rel="stylesheet" href="{{asset('crm/assets/plugins/daterangepicker/daterangepicker.css')}}">

  <link rel="stylesheet" href="{{asset('crm/assets/css/style.css')}}">
</head>

<body>

  <div class="main-wrapper">
    {{-- <div class="preloader">
      <span class="loader"></span>
    </div> --}}

 

    <!-- header -->
    @include('admin.layout.header')

    <!-- sidebar -->
    @include('admin.layout.sidebar')
   
    @yield('content')

  </div>

  <script src="{{asset('crm/assets/js/jquery-3.7.1.min.js')}}" type="a406ce92db3170ec03c1a937-text/javascript"></script>

  <script src="{{asset('crm/assets/js/bootstrap.bundle.min.js')}}" type="a406ce92db3170ec03c1a937-text/javascript"></script>

  <script src="{{asset('crm/assets/js/feather.min.js')}}" type="a406ce92db3170ec03c1a937-text/javascript"></script>

  <script src="{{asset('crm/assets/js/jquery.slimscroll.js')}}" type="a406ce92db3170ec03c1a937-text/javascript"></script>
  <script src="{{asset('crm/assets/js/jquery.slimscroll.min.js')}}" type="a406ce92db3170ec03c1a937-text/javascript"></script>

  <script src="{{asset('crm/assets/js/moment.min.js')}}" type="a406ce92db3170ec03c1a937-text/javascript"></script>
  <script src="{{asset('crm/assets/plugins/daterangepicker/daterangepicker.js')}}"
    type="a406ce92db3170ec03c1a937-text/javascript"></script>

  <script src="{{asset('crm/assets/plugins/apexchart/apexcharts.min.js')}}" type="a406ce92db3170ec03c1a937-text/javascript"></script>
  <script src="{{asset('crm/assets/plugins/apexchart/chart-data.js')}}" type="a406ce92db3170ec03c1a937-text/javascript"></script>

  <script src="{{asset('crm/assets/js/jquery.dataTables.min.js')}}" type="a406ce92db3170ec03c1a937-text/javascript"></script>
  <script src="{{asset('crm/assets/js/dataTables.bootstrap5.min.js')}}" type="a406ce92db3170ec03c1a937-text/javascript"></script>

  <script src="{{asset('crm/assets/js/jsonscript.js')}}" type="a406ce92db3170ec03c1a937-text/javascript"></script>

  <script src="{{asset('crm/assets/js/script.js')}}" type="a406ce92db3170ec03c1a937-text/javascript"></script>
  <script src="{{asset('crm/assets/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js')}}"
    data-cf-settings="a406ce92db3170ec03c1a937-|49" defer=""></script>

    <script src="{{asset('crm/assets/plugins/select2/js/select2.min.js')}}" type="c3d5657233734ceb8a65e687-text/javascript"></script>

    
  <script src="{{asset('crm/assets/plugins/tinymce/tinymce.min.js')}}"></script>
    @yield('script')
</body>

</html>