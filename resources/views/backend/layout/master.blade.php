<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <!-- Favicon icon -->
    {{-- <link rel="icon" type="image/png" href="{{ asset('public/backend/assets/img/logo.jpg') }}"> --}}
    <title>Zalali Art View-Admin</title>
    <link rel="icon" type="image/png" href="{{ asset('/public/img/fav.png') }}">
    <!-- Custom CSS -->
    <link href="{{ asset('public/backend/assets/libs/fullcalendar/dist/fullcalendar.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('public/backend/assets/extra-libs/calendar/calendar.css') }}" rel="stylesheet" />
    <link href="{{ asset('public/backend/dist/css/style.min.css') }}" rel="stylesheet">
    <script type="text/javascript" src="{{ asset('public/ckeditor/ckeditor/ckeditor.js') }}"></script>

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

</head>

<body>

    <div id="main-wrapper">

        @include('backend.layout.header')

        @include('backend.layout.sidebar')

        <div class="page-wrapper">
            <div class="container-fluid">
                @yield('content')
            </div>
        </div>


    </div>

    @include('backend.layout.footer')


    <script src="{{ asset('public/backend/assets/libs/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ asset('public/backend/dist/js/jquery.ui.touch-punch-improved.js') }}"></script>
    <script src="{{ asset('public/backend/dist/js/jquery-ui.min.js') }}"></script>
    <!-- Bootstrap tether Core JavaScript -->
    <script src="{{ asset('public/backend/assets/libs/popper.js/dist/umd/popper.min.js') }}"></script>
    <script src="{{ asset('public/backend/assets/libs/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="{{ asset('public/backend/assets/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js') }}">
    </script>
    <script src="{{ asset('public/backend/assets/extra-libs/sparkline/sparkline.js') }}"></script>
    <!--Wave Effects -->
    <script src="{{ asset('public/backend/dist/js/waves.js') }}"></script>
    <!--Menu sidebar -->
    <script src="{{ asset('public/backend/dist/js/sidebarmenu.js') }}"></script>
    <!--Custom JavaScript -->
    <script src="{{ asset('public/backend/dist/js/custom.min.js') }}"></script>
    <!-- this page js -->
    <script src="{{ asset('public/backend/assets/libs/moment/min/moment.min.js') }}"></script>
    <script src="{{ asset('public/backend/assets/libs/fullcalendar/dist/fullcalendar.min.js') }}"></script>
    <script src="{{ asset('public/backend/dist/js/pages/calendar/cal-init.js') }}"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>



</body>

</html>

{{-- <div class="preloader">
        <div class="lds-ripple">
            <div class="lds-pos"></div>
            <div class="lds-pos"></div>
        </div>
    </div> --}}
