<nav class="navbar navbar-expand navbar-light navbar-bg">
    <!-- 🔹 Hamburger Toggle -->
    <a class="sidebar-toggle js-sidebar-toggle">
        <i class="hamburger align-self-center"></i>
    </a>

    <!-- ✅ Site Title -->
    <span class="navbar-brand mb-0 h1 ms-3 text-primary fw-bold d-none d-md-block">
        Virtual Art Gallery
    </span>

    <div class="navbar-collapse collapse">
        <ul class="navbar-nav ms-auto navbar-align">

            <!-- ✅ Notifications -->
            @php
                $artist = Auth::user();
                $notifications = $artist->unreadNotifications;
            @endphp

            <li class="nav-item dropdown">
                <a class="nav-icon" href="#" data-bs-toggle="dropdown">
                    <div class="position-relative">
                        <i class="align-middle" data-feather="bell"></i>
                        @if ($notifications->count())
                            <span class="indicator">{{ $notifications->count() }}</span>
                        @endif
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end py-0">
                    <div class="dropdown-menu-header">
                        {{ $notifications->count() }} New Notification{{ $notifications->count() > 1 ? 's' : '' }}
                    </div>
                    <div class="list-group">
                        @forelse($notifications as $notification)
                            <a href="{{ route('notification.read', $notification->id) }}" class="list-group-item">
                                <div class="row g-0 align-items-center">
                                    <div class="col-2">
                                        <i class="text-primary" data-feather="info"></i>
                                    </div>
                                    <div class="col-10">
                                        <div class="text-dark">{{ $notification->data['title'] }}</div>
                                        <div class="text-muted small mt-1">{{ $notification->data['message'] ?? '' }}
                                        </div>
                                        <div class="text-muted small mt-1">
                                            {{ $notification->created_at->diffForHumans() }}
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @empty
                            <span class="list-group-item">No new notifications</span>
                        @endforelse
                    </div>
                </div>
            </li>

            <!-- 🔹 User Dropdown -->
            <li class="nav-item dropdown">
                <a class="nav-icon dropdown-toggle d-inline-block d-sm-none" href="#" data-bs-toggle="dropdown">
                    <i class="align-middle" data-feather="settings"></i>
                </a>

                <a class="nav-link dropdown-toggle d-none d-sm-inline-block" href="#" data-bs-toggle="dropdown">
                    {{-- ✅ Profile Picture --}}
                    @if (Auth::user()->artist && Auth::user()->artist->profile_picture)
                        <img src="{{ asset('storage/' . Auth::user()->artist->profile_picture) }}"
                            class="avatar img-fluid rounded-circle me-1"
                            style="width: 40px; height: 40px; object-fit: cover; object-position: top center; border: 2px solid #ccc;"
                            alt="{{ Auth::user()->name }}">
                    @else
                        <img src="{{ asset('template/img/avatars/default.png') }}" class="avatar img-fluid rounded me-1"
                            alt="Default Avatar">
                    @endif

                    <span class="text-dark">{{ Auth::user()->name ?? 'Artist' }}</span>
                </a>

                <div class="dropdown-menu dropdown-menu-end">
                    <a class="dropdown-item" href="{{ route('artist.profile.edit') }}">
                        <i class="align-middle me-1" data-feather="user"></i> Edit Profile
                    </a>
                    <a class="dropdown-item" href="{{ route('logout') }}">
                        <i class="align-middle" data-feather="log-out"></i> Log out
                    </a>
                </div>
            </li>

        </ul>
    </div>
</nav>
