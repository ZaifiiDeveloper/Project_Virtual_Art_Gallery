<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Artwork</title>

    <link rel="shortcut icon" href="{{ asset('template/img/icons/icon-48x48.png') }}" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="{{ asset('template/css/app.css') }}" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet" />
</head>

<body>
    <div class="wrapper">
        @include('partials.artist.sidebar')

        <div class="main">
            @include('partials.artist.topbar')

            <main class="content">
                <div class="container-fluid p-0">
                    <div class="row">
                        <div class="col-6">
                            <h1 class="h3 mb-3">Edit Artwork</h1>
                        </div>
                        <div class="col-6 text-end">
                            <a href="{{ route('artist.artworks.index') }}" class="btn btn-outline-primary">Back</a>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">

                                    <form action="{{ route('artist.artworks.update', $artwork->id) }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')

                                        {{-- Title --}}
                                        <div class="mb-3">
                                            <label class="form-label">Title</label>
                                            <input type="text" name="title"
                                                class="form-control @error('title') is-invalid @enderror" id = "title"
                                                value="{{ old('title', $artwork->title) }}">
                                            @error('title')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        {{-- Description (NEW) --}}
                                        <div class="mb-3">
                                            <label class="form-label">Description</label>
                                            <textarea class="form-control @error('description') is-invalid @enderror" name="description" id="description"
                                                rows="3">{{ old('description', $artwork->description) }}</textarea>
                                            @error('description')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        {{-- Category --}}
                                        <div class="mb-3">
                                            <label class="form-label">Category</label>
                                            <select name="category_id"
                                                class="form-select @error('category_id') is-invalid @enderror">
                                                <option value="">Select Category</option>
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category->id }}"
                                                        {{ $artwork->category_id == $category->id ? 'selected' : '' }}>
                                                        {{ $category->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('category_id')
                                                <div class="text-danger mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        {{-- Image --}}
                                        <div class="mb-3">
                                            <label class="form-label">Change Image (optional)</label>
                                            <input type="file" name="image"
                                                class="form-control @error('image') is-invalid @enderror">
                                            @if ($artwork->image_path)
                                                <img src="{{ asset('storage/' . $artwork->image_path) }}"
                                                    width="100" class="mt-2 rounded border">
                                            @endif
                                            @error('image')
                                                <div class="text-danger mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        {{-- Price (NEW) --}}
                                        <div class="mb-3">
                                            <label class="form-label">Price (Rs)</label>
                                            <input type="number" name="price" id="price" step="50"
                                                class="form-control @error('price') is-invalid @enderror"
                                                value="{{ old('price', $artwork->price) }}">
                                            @error('price')
                                                <div class="text-danger mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <button class="btn btn-primary">Update</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>

            @include('partials.admin.footer')
        </div>
    </div>

    <script src="{{ asset('template/js/app.js') }}"></script>
</body>

</html>
