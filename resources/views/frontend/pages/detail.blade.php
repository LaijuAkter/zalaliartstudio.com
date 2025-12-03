@php
    $tittle = $details->name . ' | Zalali Art Studio';
@endphp

@extends('frontend.layouts.master')
@section('content')

<!-- start banner Area -->
<section class="breadcrumb">
    <div class="container">
        <div class="row d-flex align-items-center justify-content-center">
            <div class="about-content col-lg-12">
                <h1 class="text-white">Details</h1>
                <p class="text-white link-nav">
                    <a href="{{ route('home') }}">Home </a>
                    <span class="lnr lnr-arrow-right"></span>
                    <a href="#"> Details</a>
                </p>
            </div>
        </div>
    </div>
</section>
<!-- End banner Area -->

<section class="py-5">
    <div class="container">
        @if ($details)
            <div class="row g-5 align-items-start">

                {{-- Left Column: Image --}}
                <div class="col-lg-6 col-md-12">
                    <div class="rounded overflow-hidden shadow-sm">
                        <img src="{{ $details->img }}" 
                             alt="{{ $details->name }}" 
                             class="img-fluid"
                             style="border-radius:10px; width:100%; height:auto; object-fit:contain;">
                    </div>
                </div>

                {{-- Right Column: Details --}}
                <div class="col-lg-6 col-md-12">
                    <h2 class="fw-bold mb-4">{{ $details->name ?? 'Artwork' }}</h2>

                    <ul class="list-unstyled mb-4" style="font-size:16px; line-height:1.8;">
                        {{-- Materials --}}
                        @if (!empty($details->materials))
                            <li><strong>Materials:</strong> {{ $details->materials }}</li>
                        @endif

                        {{-- Size --}}
                        @if (!empty($details->size))
                            <li><strong>Size:</strong> {{ $details->size }}</li>
                        @endif

                        {{-- Color --}}
                        @if (!empty($details->color))
                            <li><strong>Color:</strong> {{ $details->color }}</li>
                        @endif

                        {{-- Price --}}
                        @if (!empty($details->price))
                            <li><strong>Price:</strong> $ {{ $details->price }}</li>
                        @endif

                        {{-- Category --}}
                        <li><strong>Category:</strong>
                            @if ($details->cat_id == 1)
                                Drawing
                            @elseif($details->cat_id == 2)
                                Painting
                            @elseif($details->cat_id == 3)
                                Ceramics
                            @elseif($details->cat_id == 4)
                                Biography
                            @else
                                Other
                            @endif
                        </li>
                    </ul>

                    {{-- Details Description --}}
                    @if (!empty($details->details))
                        <div class="text-muted mb-4" style="text-align:justify; line-height:1.8;">
                            {!! $details->details !!}
                        </div>
                    @endif

                    {{-- Created Date --}}
                    {{-- <p class="mt-3 text-secondary small">
                        Added on {{ $details->created_at->format('F d, Y') }}
                    </p> --}}

                    {{-- Back Button --}}
                    <a href="{{ url()->previous() }}" class="btn btn-outline-dark rounded-pill px-4 py-2 mt-3">
                        ← Back
                    </a>
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <h4>No details found for this item.</h4>
            </div>
        @endif
    </div>
</section>
@endsection
