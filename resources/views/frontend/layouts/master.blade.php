<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Mobile Specific Meta -->
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Favicon -->
    <link href="{{ asset('/public/img/fav.png') }}" rel="icon">
    <!-- Author Meta -->
    <meta name="author" content="">
    <!-- Meta Description -->
    <meta name="description" content="">
    <!-- Meta Keyword -->
    <meta name="keywords" content="">
    <!-- meta character set -->
    <meta charset="UTF-8">
    <!-- Site Title -->
    <title>{{ $tittle }}</title>

    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,400,300,500,600,700" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

       <!-- ✅ Font Awesome 6.5 CDN -->
<link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
    integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+Y8l4yY7wgw=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />



        <!--
   CSS
   ============================================= -->
        <link rel="stylesheet" href="{{ asset('public/css/linearicons.css') }}">
        {{-- <link rel="stylesheet" href="{{ asset('public/css/font-awesome.min.css') }}"> --}}
        <link rel="stylesheet" href="{{ asset('public/css/bootstrap.css') }}">
        <link rel="stylesheet" href="{{ asset('public/css/magnific-popup.css') }}">
        <link rel="stylesheet" href="{{ asset('public/css/nice-select.css') }}">
        <link rel="stylesheet" href="{{ asset('public/css/animate.min.css') }}">
        <link rel="stylesheet" href="{{ asset('public/css/owl.carousel.css') }}">
        <link rel="stylesheet" href="{{ asset('public/css/main.css') }}">
</head>

<body class="home-page">

    <!-- Topbar Start -->
    @include('frontend.layouts.header')
    <!-- Topbar End -->

    @yield('content')
    <!-- Vendor End -->

    <!-- start footer Area -->
    @include('frontend.layouts.footer')
    <!-- End footer Area -->

    <script src="{{ asset('public/js/vendor/jquery-2.2.4.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"
        integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous">
    </script>
    <script src="{{ asset('public/js/vendor/bootstrap.min.js') }}"></script>
    <script type="text/javascript"
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBhOdIF3Y9382fqJYt5I_sswSrEw5eihAA"></script>
    <script src="{{ asset('public/js/easing.min.js') }}"></script>
    <script src="{{ asset('public/js/hoverIntent.js') }}"></script>
    <script src="{{ asset('public/js/superfish.min.js') }}"></script>
    <script src="{{ asset('public/js/jquery.ajaxchimp.min.js') }}"></script>
    <script src="{{ asset('public/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('public/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('public/js/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('public/js/justified.min.js') }}"></script>
    <script src="{{ asset('public/js/jquery.sticky.js') }}"></script>
    <script src="{{ asset('public/js/jquery.nice-select.min.js') }}"></script>
    <script src="{{ asset('public/js/parallax.min.js') }}"></script>
    <script src="{{ asset('public/js/mail-script.js') }}"></script>
    <script src="{{ asset('public/js/main.js') }}"></script>
</body>

</html>
