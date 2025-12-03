@extends('backend.layout.master')

@section('content')

@php
    $title = 'Edit Page Content';
@endphp

<!-- Breadcrumb -->
<div class="page-breadcrumb">
    <div class="row">
        <div class="col-12 d-flex no-block align-items-center">
            <h4 class="page-title">Edit Page Content</h4>
            <div class="ml-auto text-right">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Page Content</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="container-fluid px-0">

    <!-- Alerts -->
    @if (session('PageContentUpdateSuccess'))
        <div class="alert alert-success">{{ session('PageContentUpdateSuccess') }}</div>
    @endif
    @if (session('PageContentUpdateError'))
        <div class="alert alert-danger">{{ session('PageContentUpdateError') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
        </div>
    @endif

    <!-- Edit Page Content Form -->
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">Edit Page Content</h5>
            <div class="border-bottom mb-3"></div>

            <form method="POST" action="{{ route('pageContent.update', $page_content->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Page Name -->
                <div class="form-group row">
                    <label class="col-md-3 text-right">Page Name:</label>
                    <div class="col-md-6">
                        <select name="cat_id" class="form-control" required>
                            <option value="">-- Select Page Name --</option>
                            @foreach ($pages as $p)
                                <option value="{{ $p->id }}" 
                                    {{ old('cat_id', $page_content->cat_id) == $p->id ? 'selected' : '' }}>
                                    {{ $p->name }}
                                </option>
                            @endforeach
                        </select>
                        <span class="text-danger">{{ $errors->first('cat_id') }}</span>
                    </div>
                </div>

                <!-- Name -->
                <div class="form-group row">
                    <label class="col-md-3 text-right">Name:</label>
                    <div class="col-md-6">
                        <input type="text" name="name" class="form-control" 
                               value="{{ old('name', $page_content->name) }}">
                        <span class="text-danger">{{ $errors->first('name') }}</span>
                    </div>
                </div>

                <!-- Materials -->
                <div class="form-group row">
                    <label class="col-md-3 text-right">Materials:</label>
                    <div class="col-md-6">
                        <input type="text" name="materials" class="form-control" 
                               value="{{ old('materials', $page_content->materials) }}">
                        <span class="text-danger">{{ $errors->first('materials') }}</span>
                    </div>
                </div>

                <!-- Size -->
                <div class="form-group row">
                    <label class="col-md-3 text-right">Size :</label>
                    <div class="col-md-6">
                        <input type="text" name="size" class="form-control" 
                               value="{{ old('size', $page_content->size) }}">
                        <span class="text-danger">{{ $errors->first('size') }}</span>
                    </div>
                </div>

                <!-- Color -->
                <div class="form-group row">
                    <label class="col-md-3 text-right">Color:</label>
                    <div class="col-md-6">
                        <input type="text" name="color" class="form-control" 
                               value="{{ old('color', $page_content->color) }}">
                        <span class="text-danger">{{ $errors->first('color') }}</span>
                    </div>
                </div>

                <!-- Price -->
                <div class="form-group row">
                    <label class="col-md-3 text-right">Price:</label>
                    <div class="col-md-6">
                        <input type="text" name="price" class="form-control" 
                               value="{{ old('price', $page_content->price) }}">
                        <span class="text-danger">{{ $errors->first('price') }}</span>
                    </div>
                </div>

                <!-- Details -->
                <div class="form-group row">
                    <label class="col-md-3 text-right">Details:</label>
                    <div class="col-md-6">
                        <textarea class="form-control" name="details" cols="30" rows="4">{{ old('details', $page_content->details) }}</textarea>
                        <script type="text/javascript">
                            CKEDITOR.replace('details', { fullPage: true });
                        </script>
                        <span class="text-danger">{{ $errors->first('details') }}</span>
                    </div>
                </div>

                <!-- Current Image -->
                @if($page_content->img)
                    <div class="form-group row">
                        <label class="col-md-3 text-right">Current Image:</label>
                        <div class="col-md-6">
                            <img src="{{ asset($page_content->img) }}" alt="Current Image" class="img-thumbnail mb-2" width="120">
                        </div>
                    </div>
                @endif

                <!-- Image Upload -->
                <div class="form-group row">
                    <label class="col-md-3 text-right">Change Image:</label>
                    <div class="col-md-6">
                        <input type="file" name="img" accept="image/*">
                        <span class="text-danger">{{ $errors->first('img') }}</span>
                    </div>
                </div>

                <!-- Image Only Checkbox -->
                <div class="form-group row">
                    <label class="col-md-3 text-right"></label>
                    <div class="col-md-6">
                        <input class="form-check-input" type="checkbox" name="image_only" id="optionA" value="1"
                               {{ old('image_only', $page_content->image_only) ? 'checked' : '' }}>
                        <label class="form-check-label" for="optionA">Image Only</label>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="text-center">
                    <button type="submit" class="btn btn-primary mb-4">Update</button>
                </div>

            </form>
        </div>
    </div>

</div>

@stop
