<!-- Header HTML -->
<header id="header">
   
    <div class="container">
        <div class="row align-items-center justify-content-between d-flex">
            <div id="logo">
                <a href="{{ route('home') }}"><img src="{{ asset('public/img/zalali-art-studio.png') }}" alt="zalali art studio" title="Logo" /></a>
            </div>
            <nav id="nav-menu-container">
                <ul class="nav-menu">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('about') }}">Biography</a></li>
                    <li><a href="{{ route('drawing') }}">Drawing</a></li>
                    <li><a href="{{ route('painting') }}">Painting</a></li>
                    <li><a href="{{ route('ceramics') }}">Ceramics Pottery</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </nav>
        </div>
    </div>
</header>

<!-- CSS -->
<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    padding-top: 70px; /* space for fixed header */
}

/* Header */

</style>