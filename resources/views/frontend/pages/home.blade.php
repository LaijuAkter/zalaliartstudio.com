@php
    $tittle = 'Zalali Art Studio';
@endphp

@extends('frontend.layouts.master')
@section('content')
    @include('frontend.layouts.slider')

    <!-- Start Biography Area -->
    <section class="biography-area section-gap" id="biography">
        <div class="container">
            <!-- Description + Button -->
            <div class="row d-flex justify-content-center">
                <div class="menu-content pb-30 col-lg-12">
                    <div class="title text-center mb-3">
                        <h1 class="mb-4 text-success">Welcome To Zalali Art Studio</h1>
                        <a href="{{ route('about') }}">
                            <img src="{{ asset('public/img/writter.jpg') }}" alt="" class="img-fluid">
                        </a>
                    </div>
                    {!! $bio->details !!}
                </div>
            </div>

            <!-- Row of Images (max 4 per row) -->
            <div class="row mt-0">
                @foreach ($biographics->take(4) as $bio)
                    <div class="col-6 col-md-3 mb-4">
                        <div class="bio-img-box" style="overflow:hidden; border-radius:8px;">
                            <img src="{{ $bio->img }}" alt="{{ $bio->name }}" class="img-fluid"
                                style="object-fit:cover; height:250px; width:100%;">
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <!-- End Biography Area -->

    <!-- Start gallery Area -->
    <section class="gallery-area section-gap " id="gallery" style="padding-top:70px; >
        <div class="container">
        <div class="row d-flex justify-content-center">
            <div class="menu-content pb-70 col-lg-8">
                <div class="title text-center">
                    <h1 class="mb-10 text-white">Our Art Studio</h1>
                    <p>Our Art Studio is a space where creativity flows freely and every piece tells a story.
                        From delicate drawings to vibrant paintings and timeless ceramics — each creation reflects heart and
                        skill.</p>
                </div>
            </div>
        </div>

        {{-- Drawing Gallery --}}
        <h2 class="mb-10 text-white text-center">Drawing Gallery</h2>
        <div id="grid-container" class="row">
            @foreach ($drowings->take(8) as $d)
                <div class="col-6 col-md-3 mb-4">
                    <div class="project-item text-center wow fadeIn bg-dark">
                        <br>
                        <a class="d-block" href="{{ route('detail', $d->id) }}">
                            <div class="project-img">
                                <img src="{{ $d->img }}" class="img-fluid" alt="{{ $d->name }}"
                                    style="height:200px">
                            </div>
                        </a>
                        <p class="text-center">{{ $d->name }}&nbsp;</p>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="text-center mt-3 mb-5">
            <a href="{{ route('drawing') }}" class="btn btn-outline-light px-4 py-2"
                style="border-radius:30px; font-weight:500; transition:0.3s;">
                See More →
            </a>
        </div>

        <hr class="border-light opacity-50 my-5">

        {{-- Painting Gallery --}}
        <h2 class="mb-20 text-white text-center">Painting Gallery</h2>
        <div id="grid-container" class="row">
            @foreach ($paintings->take(8) as $d)
                <div class="col-6 col-md-3 mb-4">
                    <a class="d-block" href="{{ route('detail', $d->id) }}" target="_blank">
                        <img src="{{ $d->img }}" class="img-fluid w-100" alt="{{ $d->name }}"
                            style="height:200px; object-fit:cover; border-radius:6px;">
                    </a>
                </div>
            @endforeach
        </div>
        <div class="text-center mt-3 mb-5">
            <a href="{{ route('painting') }}" class="btn btn-outline-light px-4 py-2"
                style="border-radius:30px; font-weight:500; transition:0.3s;">
                See More →
            </a>
        </div>

        <hr class="border-light opacity-50 my-5">

        {{-- Ceramics Pottery --}}
        <h2 class="mb-20 text-white text-center">Ceramics Pottery</h2>
        <div id="grid-container" class="row">
            @foreach ($ceramics->take(8) as $d)
                <div class="col-6 col-md-3 mb-4">
                    <a class="d-block" href="{{ route('detail', $d->id) }}">
                        <img src="{{ $d->img }}" class="img-fluid w-100" alt="{{ $d->name }}"
                            style="height:200px; object-fit:cover; border-radius:6px;">
                    </a>
                </div>
            @endforeach
        </div>
        <div class="text-center mt-3 mb-5">
            <a href="{{ route('ceramics') }}" class="btn btn-outline-light px-4 py-2"
                style="border-radius:30px; font-weight:500; transition:0.3s;">
                See More →
            </a>
        </div>
        </div>
    </section>
    
@endsection
