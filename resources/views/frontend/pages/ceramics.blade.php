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
                        Ceramics Pottery
                    </h1>
                    <p class="text-white link-nav"><a href="index.html">Home </a> <span class="lnr lnr-arrow-right"></span> <a
                            href="about.html"> Ceramics Pottery</a></p>
                </div>
            </div>
        </div>
    </section>
    <!-- End banner Area -->
    <section class="image-only-gallery my-5">
        <div class="container">
            <div class="row g-4">
                @forelse ($ceramics as $d)
                    <div class="col-6 col-md-4 col-lg-3 wow fadeIn" data-wow-delay=".3s">
                        <div class="project-item">
                            <br>
                            <a href="{{ route('detail', $d->id) }}">
                                <div class="project-img" style="overflow:hidden; border-radius:0.5rem;">
                                    <img src="{{ $d->img }}" class="img-fluid w-100" alt="{{ $d->name }}"
                                        style="width:100%; height:200px; object-fit:cover;">
                                </div>
                                {{-- <p class="text-center mt-2">{{ $d->name }}</p> --}}
                                <p class="text-center mt-2"></p>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-muted">No painting found.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
