<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">


    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link rel="shortcut icon" href="img/icons/icon-48x48.png" />

    <link rel="canonical" href="https://demo-basic.adminkit.io/pages-blank.html" />

    <title>Update Profile</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
    <link href="{{ asset('template/css/app.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
</head>

<body>
    <div class="wrapper">

        @include('partials.user.sidebar')

        <div class="main">

            @include('partials.user.topbar')

            <main class="content">
                <div class="container-fluid p-0">

                    <h1>Update Profile</h1>

                    {{-- 🌟 START: Role Detection --}}
                    @php
                        $role = Auth::user()->role; // 'admin', 'artist', or 'user'
                    @endphp
                    {{-- 🌟 END: Role Detection --}}

                    <div class="card">
                        <div class="card-body">
                            @include('partials.alerts')

                            {{-- 🌟 START: Role-Based Route for Details --}}
                            <form action="{{ route($role . '.profile.details') }}" method="POST">
                                {{-- 🌟 END --}}

                                @csrf
                                <div class="mb-3">
                                    <div class="row">
                                        <div class="col-6">
                                            <label for="name" class="form-label">Name</label>
                                            <input type="text"
                                                class="form-control @error('name') is-invalid @enderror" name="name"
                                                id="name" placeholder="Enter the name!"
                                                value="{{ old('name') ?? Auth::user()->name }}">
                                            @error('name')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-6">
                                            <label for="email" class="form-label">Email</label>
                                            <input type="email"
                                                class="form-control @error('email') is-invalid @enderror" name="email"
                                                id="email" placeholder="Enter the email!"
                                                value="{{ old('email') ?? Auth::user()->email }}">
                                            @error('email')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <input type="submit" value="Update Details" class="btn btn-primary">
                                </div>
                            </form>

                            {{-- 🌟 START: Role-Based Route for Picture --}}
                            {{-- <form action="{{ route($role . '.profile.picture') }}" method="POST"
                                enctype="multipart/form-data" class="my-3"> --}}
                                {{-- 🌟 END --}}

                                {{-- @csrf
                                <div class="mb-3">
                                    <label for="picture" class="form-label">Profile Picture</label>
                                    <input type="file" class="form-control @error('picture') is-invalid @enderror"
                                        name="picture" id="picture">
                                    @error('picture')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div>
                                    <input type="submit" value="Update Picture" class="btn btn-primary">
                                </div>
                            </form> --}}

                            {{-- 🌟 START: Role-Based Route for Password --}}
                            <form action="{{ route($role . '.profile.password') }}" method="POST" class="mt-3">
                                {{-- 🌟 END --}}

                                @csrf
                                <div class="mb-3 mt-3">
                                    <div class="row">
                                        <div class="col-6">
                                            <label for="current_password" class="form-label">Current Password</label>
                                            <input type="password"
                                                class="form-control @error('current_password') is-invalid @enderror"
                                                name="current_password" id="current_password"
                                                placeholder="Enter the current password!"
                                                value="{{ old('current_password') }}">
                                            @error('current_password')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-6">
                                            <label for="password" class="form-label">New Password</label>
                                            <input type="password"
                                                class="form-control @error('password') is-invalid @enderror"
                                                name="password" id="password" placeholder="Enter the new password!"
                                                value="{{ old('password') }}">
                                            @error('password')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="row">
                                        <div class="col-6">
                                            <label for="password_confirmation" class="form-label">Confirm New
                                                Password</label>
                                            <input type="password" class="form-control" name="password_confirmation"
                                                id="password_confirmation" placeholder="Confirm your password!"
                                                value="{{ old('password_confirmation') }}">
                                            @error('password_confirmation')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <input type="submit" value="Update Password" class="btn btn-primary">
                                </div>
                            </form>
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
