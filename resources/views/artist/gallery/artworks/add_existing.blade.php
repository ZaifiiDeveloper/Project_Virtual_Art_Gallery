<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Add Existing Artwork</title>

    <link rel="shortcut icon" href="{{ asset('template/img/icons/icon-48x48.png') }}" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="{{ asset('template/css/app.css') }}" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet" />
</head>

<body>
    <div class="wrapper">
        {{-- Sidebar --}}
        @include('partials.artist.sidebar')

        <div class="main">
            {{-- Topbar --}}
            @include('partials.artist.topbar')

            <main class="content">
                <div class="container-fluid p-0">

                    @include('partials.alerts')

                    <div class="container mt-3">
                        <div class="row">
                            <div class="col-6">
                                <h4 class="mb-4">Add Existing Artwork to: {{ $gallery->title }}</h4>
                            </div>

                            <div class="col-6 text-end">
                                <a href="{{ route('artist.galleries.show', $gallery->id) }}"
                                    class="btn btn-outline-primary">Back</a>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('artist.gallery.artworks.attach', $gallery->id) }}">
                            @csrf
                            <div class="form-group mb-3">
                                <label class="form-label mb-1">Select Artwork</label>
                                <select name="artwork_id" id="artwork_id" class="form-select @error('artwork_id') is-invalid @enderror"
                                    required>
                                    <option value="">Choose...</option>
                                    @foreach ($artworks as $artwork)
                                        <option value="{{ $artwork->id }}"
                                            {{ old('artwork_id') == $artwork->id ? 'selected' : '' }}>
                                            {{ $artwork->title }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('artwork_id')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <button class="btn btn-primary" type="submit">Add to Gallery</button>
                        </form>

                    </div>

                </div>
            </main>

            {{-- Footer --}}
            @include('partials.artist.footer')

        </div>
    </div>

    <script src="{{ asset('template/js/app.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>

    <!-- ✅ Feather Icons (if not included in app.js already) -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            if (typeof feather !== 'undefined') {
                feather.replace();
            }
        });
    </script>

</body>

</html>
