<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Artist Details</title>

    <link rel="shortcut icon" href="{{ asset('template/img/icons/icon-48x48.png') }}" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="{{ asset('template/css/app.css') }}" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet" />
</head>

<body>
    <div class="wrapper">
        {{-- Sidebar --}}
        @include('partials.admin.sidebar')

        <div class="main">
            {{-- Topbar --}}
            @include('partials.admin.topbar')

            <main class="content">
                <div class="container-fluid p-0">

                    <div class="row">
                        <div class="col-6">
                            <h1 class="h3 mb-3">Artist Profile</h1>
                        </div>
                        
                        <div class="col-6 text-end">
                            <a href="{{ route('admin.artists.index') }}" class="btn btn-outline-primary">Back</a>
                        </div>

                    </div>

                    {{-- Alerts --}}
                    @include('partials.alerts')

                    <div class="card">
                        <div class="card-body">
                            <div class="row g-4">
                                {{-- Profile Picture --}}
                                <div class="col-md-4 text-center">
                                    @if ($artist->artist && $artist->artist->profile_picture)
                                        <img src="{{ asset('storage/' . $artist->artist->profile_picture) }}"
                                            alt="Profile Picture" class="img-fluid rounded" style="max-width: 200px;">
                                    @else
                                        <img src="{{ asset('template/img/avatars/default.png') }}" alt="Default"
                                            class="img-fluid rounded" style="max-width: 200px;">
                                    @endif
                                </div>

                                {{-- Info Section --}}
                                <div class="col-md-8">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th>Name</th>
                                            <td>{{ $artist->name }}</td>
                                        </tr>
                                        <tr>
                                            <th>Email</th>
                                            <td>{{ $artist->email }}</td>
                                        </tr>
                                        <tr>
                                            <th>Username</th>
                                            <td>{{ $artist->artist->username ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Phone</th>
                                            <td>{{ $artist->artist->phone_number ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Art Style</th>
                                            <td>{{ $artist->artist->art_style ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Status</th>
                                            <td>
                                                @if ($artist->artist->status === 'approved')
                                                    <span class="badge bg-success">Approved</span>
                                                @elseif($artist->artist->status === 'rejected')
                                                    <span class="badge bg-danger">Rejected</span>
                                                @else
                                                    <span class="badge bg-warning text-dark">Pending</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Registered At</th>
                                            <td>{{ $artist->created_at->format('d M Y h:i A') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            {{-- Bio --}}
                            <div class="mt-4">
                                <h5>Bio</h5>
                                <p>{{ $artist->artist->bio ?? 'No bio provided.' }}</p>
                            </div>

                            {{-- Sample Artwork --}}
                            @if ($artist->artist->sample_artworks)
                                <div class="mt-4">
                                    <h5>Sample Artwork</h5>
                                    <img src="{{ asset('storage/' . $artist->artist->sample_artworks) }}"
                                        class="img-fluid rounded shadow-sm" style="max-width: 300px;">
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </main>

            {{-- Footer --}}
            @include('partials.admin.footer')
        </div>
    </div>

    <script src="{{ asset('template/js/app.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
