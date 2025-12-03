@php
    $tittle = 'Biography of NUR ZALALI';
@endphp

@extends('frontend.layouts.master')

@section('content')
    <!-- start banner Area -->
    <section class="breadcrumb">
        <div class="container">
            <div class="row d-flex align-items-center justify-content-center">
                <div class="about-content col-lg-12">
                    <h1 class="text-white">Biography of Nur Zalali</h1>
                    <p class="text-white link-nav">
                        <a href="{{ route('home') }}">Home </a>
                        <span class="lnr lnr-arrow-right"></span>
                        <a href="#">Biography of Nur Zalali</a>
                    </p>
                </div>
            </div>
        </div>
    </section>
    <!-- End banner Area -->


    <!-- ============================= -->
    <!-- Biography Section -->
    <!-- ============================= -->
    <section class="about-writer-area section-gap py-5" style="background:#fff;">
        <div class="container" style="max-width:1140px;">
            @forelse ($biographics as $bio)
                <div class="row align-items-start" style="gap: 60px;">
                    <!-- Text -->
                    @if (!empty($bio->img))
                        <div class="col-lg-7">
                            <h2 class="mb-3 fw-bold text-uppercase">
                                {{ $bio->name ?? '' }}
                            </h2>
                            <div class="text-muted" style="white-space: normal;">
                                {!! $bio->details !!}
                            </div>
                        </div>

                        <!-- Image -->
                        <div class="col-lg-4 d-flex content-top">
                            <div class="image-wrapper text-center">
                                <img src="{{ $bio->img }}" alt="{{ $bio->name }}"
                                    class="rounded shadow content-image">   
                            </div>
                        </div>
                    @else
                        <div class="col-lg-12">
                            <h2 class="mb-3 fw-bold text-uppercase">
                                {{ $bio->name ?? '' }}
                            </h2>
                            <div class="text-muted" style="white-space: normal;">
                                {!! $bio->details !!}
                            </div>
                        </div>
                    @endif
                </div>
            @empty
                <p class="text-center text-muted">No biography content found.</p>
            @endforelse
        </div>
    </section>


    <!-- ============================= -->
    <!-- Biography Gallery (4 Images) -->
    <!-- ============================= -->
    <section class="about-gallery section-gap pt-1" style="background:#fff;">
        <div class="container">
            <div class="row">
                @forelse($galleryImages as $img)
                    <div class="col-6 col-md-3 mb-4">
                        <div class="about-img-box" style="overflow:hidden; border-radius:8px;">
                            <img src="{{ $img->img }}" alt="{{ $img->name }}" class="img-fluid"
                                style="object-fit:cover; height:250px; width:100%; transition:all .4s;">
                        </div>
                    </div>
                @empty
                    <p class="text-center text-muted">No gallery images found.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
