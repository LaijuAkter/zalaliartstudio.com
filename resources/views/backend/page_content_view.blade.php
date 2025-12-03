@extends('backend.layout.master')

@section('content')
    <!-- Breadcrumb -->
    <div class="page-breadcrumb">
        <div class="row">
            <div class="col-12 d-flex no-block align-items-center">
                <h4 class="page-title mb-3">Page Content - {{ $category->name }}</h4>
                <div class="ml-auto text-right">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.master') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('page-category') }}">Content By Page</a></li>
                            <li class="breadcrumb-item active" aria-current="page">View Content</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>


    <div class="container-fluid px-0">
        <div class="card mb-4">
            <div class="card-body">
                @foreach ($contents as $content)
                    <div class="row py-2 border-bottom">
                        <div class="col-lg-1">
                            <div class="image-wrapper text-center">
                                <img src="{{ $content->img }}" alt="" class="content-image">
                            </div>
                            @if ($content->image_only == 1)
                                [Img only]
                            @endif
                        </div>
                        <div class="col-lg-3">
                            <b>{!! $content->name !!}</b>
                        </div>
                        @if ($content->cat_id == 4 || $content->cat_id == 5)
                            <div class="col-lg-7">
                                {!! $content->details !!}
                            </div>
                        @else
                            <div class="col-lg-4">
                                Materials: {{ $content->materials ?? '-' }} <br>
                                Size: {{ $content->size ?? '-' }}
                            </div>
                            <div class="col-lg-3">
                                Colours: {{ $content->color ?? '-' }} <br>
                                Price: $ {{ $content->price ?? '-' }}
                            </div>
                        @endif
                        <div class="col-lg-1">
                            <a href="{{ route('pageContent.edit', $content->id) }}"
                                class="btn btn-sm btn-primary mb-2">Edit</a> <br>
                            <form action="{{ route('pageContent.destroy', $content->id) }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this property?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                            </form>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </div>

@stop
