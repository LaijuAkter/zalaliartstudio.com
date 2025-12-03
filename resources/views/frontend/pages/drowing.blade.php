<!-- Start service Area -->
@php
    $tittle = 'Ceramics Pottery | Zalali Art Studio';
@endphp

@extends('frontend.layouts.master')
@section('content')
    <!-- start banner Area -->
    <section class="breadcrumb">
        <div class="container">
            <div class="row d-flex align-items-center justify-content-center">
                <div class="about-content col-lg-12">
                    <h1 class="text-white">
                        Drawing
                    </h1>
                    <p class="text-white link-nav"><a href="index.html">Home </a> <span class="lnr lnr-arrow-right"></span> <a
                            href="about.html"> Drawing</a></p>
                </div>
            </div>
        </div>
    </section>
    <!-- End banner Area -->


    <section class="image-only-gallery  my-5">
        <div class="container">
            <div class="row g-4">

                @foreach ($drowings as $d)
                    <div class="col-6 col-md-4 col-lg-3" data-wow-delay=".3s">
                        <div class="project-item text-center wow fadeIn bg-dark">
                            <br>
                            <a href="{{ route('detail', $d->id) }}">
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
        </div>
    </section>
@endsection
