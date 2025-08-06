<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Add Galleries</title>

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
                            <h1 class="h3 mb-3">Add Gallery</h1>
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

                                    <form action="{{ route('artist.galleries.store') }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf

                                        {{-- Gallery Name --}}
                                        <div class="mb-3">
                                            <label class="form-label">Gallery Title</label>
                                            <input type="text"
                                                class="form-control @error('title') is-invalid @enderror" id="title"
                                                name="title" placeholder="Enter the title!"
                                                value="{{ old('title') }}">
                                            @error('title')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        {{-- Description (NEW) --}}
                                        <div class="mb-3">
                                            <label class="form-label">Description</label>
                                            <textarea class="form-control @error('description') is-invalid @enderror" name="description" id="description"
                                                rows="3" placeholder="Enter Gallery description...">{{ old('description') }}</textarea>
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
                                        </div>

                                        {{-- Price (NEW) --}}
                                        {{-- <div class="mb-3">
                                            <label class="form-label">Price (Rs)</label>
                                            <input type="number" name="price" id="price" step="50"
                                                class="form-control @error('price') is-invalid @enderror"
                                                placeholder="Enter price" value="{{ old('price') }}">
                                            @error('price')
                                                <div class="text-danger mt-1">{{ $message }}</div>
                                            @enderror
                                        </div> --}}

                                        {{-- Submit --}}
                                        <div>
                                            <input type="submit" class="btn btn-primary" value="Submit">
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
