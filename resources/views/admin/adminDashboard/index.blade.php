<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link rel="shortcut icon" href="img/icons/icon-48x48.png" />

    <link rel="canonical" href="https://demo-basic.adminkit.io/pages-blank.html" />

    {{-- <title>Admin Dashboard</title> --}}
    <title>@yield('title', 'Admin Dashboard')</title>


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
    <link href="{{ asset('template/css/app.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
</head>

<body>
    <div class="wrapper">

        @include('partials.admin.sidebar')

        <div class="main">

            @include('partials.admin.topbar')

            <main class="content">
                <div class="container-fluid p-0">

                    <h1 class="h3 mb-4">Dashboard Overview</h1>

                    <div class="row">
                        <!-- Total Users -->
                        <div class="col-xl-2 col-md-4 col-sm-6 mb-4">
                            <a href="{{ route('admin.users.index') }}" class="text-decoration-none">
                                <div class="card bg-primary text-white shadow h-100 py-2 rounded">
                                    <div class="card-body">
                                        <div class="text-uppercase fw-bold small mb-1">Total Users</div>
                                        <div class="h5 mb-0 fw-bold text-white">{{ $totalUsers }}</div>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <!-- Total Artists -->
                        <div class="col-xl-2 col-md-4 col-sm-6 mb-4">
                            <a href="{{ route('admin.artists.index') }}" class="text-decoration-none">
                                <div class="card bg-success text-white shadow h-100 py-2 rounded">
                                    <div class="card-body">
                                        <div class="text-uppercase fw-bold small mb-1">Total Artists</div>
                                        <div class="h5 mb-0 fw-bold text-white">{{ $totalArtists }}</div>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <!-- Total Artworks -->
                        <div class="col-xl-2 col-md-4 col-sm-6 mb-4">
                            <a href="{{ route('admin.artworks.index') }}" class="text-decoration-none">
                                <div class="card text-white shadow h-100 py-2 rounded"
                                    style="background-color: #6f42c1;">
                                    <div class="card-body">
                                        <div class="text-uppercase fw-bold small mb-1">Total Artworks</div>
                                        <div class="h5 mb-0 fw-bold text-white">{{ $totalArtworks }}</div>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <!-- Exhibitions -->
                        <div class="col-xl-2 col-md-4 col-sm-6 mb-4">
                            <a href="{{ route('admin.exhibitions.index') }}" class="text-decoration-none">
                                <div class="card bg-warning text-white shadow h-100 py-2 rounded">
                                    <div class="card-body">
                                        <div class="text-uppercase fw-bold small mb-1">Exhibitions</div>
                                        <div class="h5 mb-0 fw-bold text-white">{{ $totalExhibitions }}</div>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <!-- Bids -->
                        <div class="col-xl-2 col-md-4 col-sm-6 mb-4">
                            <a href="{{ route('admin.biddings.index') }}" class="text-decoration-none">
                                <div class="card bg-danger text-white shadow h-100 py-2 rounded">
                                    <div class="card-body">
                                        <div class="text-uppercase fw-bold small mb-1">Bids</div>
                                        <div class="h5 mb-0 fw-bold text-white">{{ $totalBids }}</div>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <!-- Participation -->
                        <div class="col-xl-2 col-md-4 col-sm-6 mb-4">
                            <a href="{{ route('admin.participations.index') }}" class="text-decoration-none">
                                <div class="card bg-info text-white shadow h-100 py-2 rounded">
                                    <div class="card-body">
                                        <div class="text-uppercase fw-bold small mb-1">Participation</div>
                                        <div class="h5 mb-0 fw-bold text-white">{{ $totalParticipations }}</div>
                                    </div>
                                </div>
                            </a>
                        </div>

                    </div>

                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="mb-0">🕓 Recent Activities</h5>
                        </div>
                        <div class="card-body p-0">
                            <ul class="list-group list-group-flush">
                                @forelse($activities as $activity)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong class="text-capitalize">[{{ $activity->type }}]</strong>
                                            {{ $activity->description }}
                                        </div>
                                        <small class="text-muted">{{ $activity->created_at->diffForHumans() }}</small>
                                    </li>
                                @empty
                                    <li class="list-group-item text-muted">No recent activity logged.</li>
                                @endforelse
                            </ul>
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
