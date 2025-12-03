@extends('backend.layout.master')

@section('content')
    @php
        $title = 'Page Content Management';
    @endphp

    <!-- Breadcrumb -->
    <div class="page-breadcrumb">
        <div class="row">
            <div class="col-12 d-flex no-block align-items-center">
                <h4 class="page-title mb-3">Page Content Management</h4>
                <div class="ml-auto text-right">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Library</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid px-0">

        <!-- Alerts -->
        @if (session('PageContentAddSuccess'))
            <div class="alert alert-success">{{ session('PageContentAddSuccess') }}</div>
        @endif
        @if (session('PageContentAddError'))
            <div class="alert alert-danger">{{ session('PageContentAddError') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if (Session::has('PageContentDeleteSuccess'))
            <div class="alert alert-success">{{ Session::get('PageContentDeleteSuccess') }}</div>
        @endif
        @if (Session::has('PageContentDeleteError'))
            <div class="alert alert-danger">{{ Session::get('PageContentDeleteError') }}</div>
        @endif

        <!-- Add Page Content Form -->
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Add Page Content</h5>
                <div class="border-bottom mb-3"></div>

                <form method="POST" action="{{ route('pageContent.store') }}" enctype="multipart/form-data">
                    @csrf

                    <!-- Page Name -->
                    <div class="form-group row">
                        <label class="col-md-3 text-right">Page Name:</label>
                        <div class="col-md-6">
                            <select name="cat_id" class="form-control" required>
                                <option value="">-- Select Page Name --</option>
                                @foreach ($pages as $p)
                                    <option value="{{ $p->id }}" {{ old('cat_id') == $p->id ? 'selected' : '' }}>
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
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}">
                            <span class="text-danger">{{ $errors->first('name') }}</span>
                        </div>
                    </div>

                    <!-- Materials -->
                    <div class="form-group row">
                        <label class="col-md-3 text-right">Materials:</label>
                        <div class="col-md-6">
                            <input type="text" name="materials" class="form-control" value="{{ old('materials') }}">
                            <span class="text-danger">{{ $errors->first('materials') }}</span>
                        </div>
                    </div>

                    <!-- Size -->
                    <div class="form-group row">
                        <label class="col-md-3 text-right">Size:</label>
                        <div class="col-md-6">
                            <input type="text" name="size" class="form-control" value="{{ old('size') }}">
                            <span class="text-danger">{{ $errors->first('size') }}</span>
                        </div>
                    </div>

                    <!-- Color -->
                    <div class="form-group row">
                        <label class="col-md-3 text-right">Color:</label>
                        <div class="col-md-6">
                            <input type="text" name="color" class="form-control" value="{{ old('color') }}">
                            <span class="text-danger">{{ $errors->first('color') }}</span>
                        </div>
                    </div>

                    <!-- Price -->
                    <div class="form-group row">
                        <label class="col-md-3 text-right">Price:</label>
                        <div class="col-md-6">
                            <input type="text" name="price" class="form-control" value="{{ old('price') }}">
                            <span class="text-danger">{{ $errors->first('price') }}</span>
                        </div>
                    </div>

                    <!-- Details -->
                    <div class="form-group row">
                        <label class="col-md-3 text-right">Details:</label>
                        <div class="col-md-6">
                            <textarea class="form-control" name="details" cols="30" rows="2">{{ old('details') }}</textarea>
                            <script type="text/javascript">
                                CKEDITOR.replace('details', {
                                    fullPage: true
                                });
                            </script>
                            <span class="text-danger">{{ $errors->first('details') }}</span>
                        </div>
                    </div>

                    <!-- Image Upload -->
                    <div class="form-group row">
                        <label class="col-md-3 text-right">Image:</label>
                        <div class="col-md-6">
                            <input type="file" name="img" accept="image/*">
                            <span class="text-danger">{{ $errors->first('img') }}</span>
                        </div>
                    </div>

                    <!-- Image Only -->
                    <div class="form-group row">
                        <label class="col-md-3 text-right"></label>
                        <div class="col-md-6">
                            <input class="form-check-input" type="checkbox" name="image_only" id="optionA" value="1">
                            <label class="form-check-label" for="optionA">Image Only</label>
                        </div>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-primary mb-4">Add</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('pageContent.index') }}"
                    class="form-inline justify-content-center">
                    <div class="form-group mx-sm-2 mb-2">
                        <select name="cat_id" class="form-control">
                            <option value="">-- Filter by Page --</option>
                            @foreach ($pages as $p)
                                <option value="{{ $p->id }}" {{ request('cat_id') == $p->id ? 'selected' : '' }}>
                                    {{ $p->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary mb-2">Search</button>

                    @if (request('search') || request('cat_id'))
                        <a href="{{ route('pageContent.index') }}" class="btn btn-secondary mb-2 ml-2">Reset</a>
                    @endif
                </form>
            </div>
        </div>

        <!-- Page Content Table -->
        <div class="card">
            <div class="card-body table-responsive">
                <table id="zero-config" class="table data-table table-bordered table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center">ID</th>
                            <th class="text-center">Page</th>
                            <th class="text-center">Name</th>
                            <th class="text-center">Materials</th>
                            <th class="text-center">Size</th>
                            <th class="text-center">Color</th>
                            <th class="text-center">Price</th>
                            <th class="text-center">Details</th>
                            <th class="text-center">Image</th>
                            <th class="text-center">View</th>
                            <th class="text-center">Edit</th>
                            <th class="text-center">Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($page_content as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->cat_id ? $pages->where('id', $item->cat_id)->first()->name ?? 'N/A' : 'N/A' }}
                                </td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->materials ?? '-' }}</td>
                                <td>{{ $item->size ?? '-' }}</td>
                                <td>{{ $item->color ?? '-' }}</td>
                                <td> $ {{ $item->price ?? '-' }}</td>
                                <td>
                                    {{ \Illuminate\Support\Str::limit(strip_tags($item->details), 200, '...') }}
                                </td>

                                <td>
                                    @if ($item->img)
                                        <img src="{{ $item->img }}" alt="Image" class="img-thumbnail"
                                            width="80">
                                    @else
                                        No Image
                                    @endif
                                </td>
                                {{-- <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-info" data-toggle="modal"
                                        data-target="#viewModal{{ $item->id }}">
                                        View
                                    </button>
                                </td> --}}
                                <td class="text-center">
                                    <a href="{{ route('pageContent.edit', $item->id) }}"
                                        class="btn btn-sm btn-primary">Edit</a>
                                </td>
                                <td class="text-center">
                                    <form action="{{ route('pageContent.destroy', $item->id) }}" method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this property?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="text-center text-muted">No records found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-3">
                    {{ $page_content->withQueryString()->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>

    @php
        session()->forget([
            'PageContentAddSuccess',
            'PageContentAddError',
            'PageContentDeleteSuccess',
            'PageContentDeleteError',
        ]);
    @endphp
@stop
