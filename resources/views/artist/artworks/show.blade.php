<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Artwork Detail</title>
    <link rel="shortcut icon" href="{{ asset('template/img/icons/icon-48x48.png') }}" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="{{ asset('template/css/app.css') }}" rel="stylesheet" />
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
                            <h1 class="h3 mb-3">Artwork Detail</h1>
                        </div>
                        <div class="col-6 text-end">
                            <a href="{{ route('artist.artworks.index') }}" class="btn btn-outline-primary">Back</a>
                        </div>
                    </div>

                    <div class="card mb-4">
                        <div class="row g-0">
                            <div class="col-md-4">
                                <img src="{{ asset('storage/' . $artwork->image_path) }}"
                                    class="img-fluid rounded-start" alt="Artwork Image">
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                                    <h5 class="card-title">{{ $artwork->title }}</h5>
                                    <p class="card-text"><strong>Description:</strong> {{ $artwork->description }}</p>
                                    <p class="card-text"><strong>Category:</strong>
                                        {{ $artwork->category->name ?? 'N/A' }}</p>
                                    <p class="card-text"><strong>Price:</strong> Rs
                                        {{ number_format($artwork->price, 0) }}</p>
                                    <p class="card-text">
                                        <strong>Status:</strong>
                                        <span
                                            class="badge bg-{{ $artwork->status === 'approved' ? 'success' : ($artwork->status === 'rejected' ? 'danger' : 'warning') }}">
                                            {{ ucfirst($artwork->status) }}
                                        </span>
                                    </p>
                                    <p class="card-text"><small class="text-muted">Uploaded on:
                                            {{ $artwork->created_at->format('d M Y') }}</small></p>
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
