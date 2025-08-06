<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Edit Gallery</title>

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
                            <h1 class="h3 mb-3">Edit Gallery</h1>
                        </div>
                        <div class="col-6 text-end">
                            <a href="{{ route('artist.galleries.index') }}" class="btn btn-outline-primary">Back</a>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">

                                    @include('partials.alerts')

                                    <form action="{{ route('artist.galleries.update', $gallery->id) }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')

                                        {{-- Gallery Title --}}
                                        <div class="mb-3">
                                            <label class="form-label">Gallery Title</label>
                                            <input type="text"
                                                class="form-control @error('title') is-invalid @enderror" name="title"
                                                id="title" value="{{ old('title', $gallery->title) }}"
                                                placeholder="Enter the title!">
                                            @error('title')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        {{-- Description --}}
                                        <div class="mb-3">
                                            <label class="form-label">Description</label>
                                            <textarea class="form-control @error('description') is-invalid @enderror" name="description" id="description"
                                                rows="3" placeholder="Enter Gallery description...">{{ old('description', $gallery->description) }}</textarea>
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
                                                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                        {{ $category->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('category_id')
                                                <div class="text-danger mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        {{-- Cover Image --}}
                                        <div class="mb-3">
                                            <label class="form-label">Gallery Cover Image</label>
                                            <input type="file" name="cover_image" id="cover_image"
                                                class="form-control @error('cover_image') is-invalid @enderror">
                                            @error('cover_image')
                                                <div class="text-danger mt-1">{{ $message }}</div>
                                            @enderror

                                            @if ($gallery->cover_image)
                                                <div class="mt-2">
                                                    <p class="mb-1"><strong>Current Image:</strong></p>
                                                    <img src="{{ asset('storage/' . $gallery->cover_image) }}"
                                                        alt="Current Cover" width="200" class="img-thumbnail">
                                                </div>
                                            @endif
                                        </div>

                                        {{-- Submit --}}
                                        <div>
                                            <input type="submit" class="btn btn-primary" value="Update">
                                        </div>
                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </main>

            @include('partials.artist.footer')
        </div>
    </div>

    <script src="{{ asset('template/js/app.js') }}"></script>
</body>

</html>
