<nav id="sidebar" class="sidebar js-sidebar">
    <div class="sidebar-content js-simplebar">
        <a class="sidebar-brand" href="{{ route('user.dashboard') }}">
            <span class="align-middle">Magicians</span>
        </a>

        <ul class="sidebar-nav">
            {{-- Dashboard --}}
            <li class="sidebar-item {{ Route::is('user.dashboard') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('user.dashboard') }}">
                    <i class="align-middle" data-feather="home"></i>
                    <span class="align-middle">Dashboard</span>
                </a>
            </li>

            {{-- Users --}}
            {{-- <li class="sidebar-item {{ Route::is('admin.users.*') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('admin.users.index') }}">
                    <i class="align-middle" data-feather="users"></i>
                    <span class="align-middle">Users</span>
                </a>
            </li> --}}

            {{-- Artworks --}}
            <li class="sidebar-item {{ Route::is('user.artworks.*') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('user.artworks.index') }}">
                    <i class="align-middle" data-feather="image"></i>
                    <span class="align-middle">Explore Artworks</span>
                </a>
            </li>

            {{-- Artists --}}
            <li class="sidebar-item {{ Route::is('user.artists.*') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('user.artists.index') }}">
                    <i class="align-middle" data-feather="user-check"></i>
                    <span class="align-middle">Artists</span>
                </a>
            </li>

            {{-- All Galleries --}}
            <li class="sidebar-item  {{ Route::is('user.galleries.*') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('user.galleries.index') }}">
                    <i class="align-middle" data-feather="layers"></i>
                    <span class="align-middle">Galleries</span>
                </a>
            </li>

            {{-- Categories --}}
            <li class="sidebar-item {{ Route::is('admin.categories.*') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('admin.categories') }}">
                    <i class="align-middle" data-feather="grid"></i>
                    <span class="align-middle">Categories</span>
                </a>
            </li>

            {{-- Exhibitions --}}
            <li class="sidebar-item  {{ Route::is('admin.exhibitions.*') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('admin.exhibitions.index') }}">
                    <i class="align-middle" data-feather="calendar"></i>
                    <span class="align-middle">Exhibitions</span>
                </a>
            </li>

            {{-- Bidding --}}
            <li class="sidebar-item {{ Route::is('admin.biddings.*') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('admin.biddings.index') }}">
                    <i class="align-middle" data-feather="dollar-sign"></i>
                    <span class="align-middle">Bidding</span>
                </a>
            </li>

            {{-- Participation Payments --}}
            <li class="sidebar-item {{ Route::is('admin.participations.*') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('admin.participations.index') }}">
                    <i class="align-middle" data-feather="credit-card"></i>
                    <span class="align-middle">Participation Payments</span>
                </a>
            </li>

            {{-- Profile --}}
            {{-- <li class="sidebar-item">
                <a class="sidebar-link" href="{{ route('admin.profile.edit') }}">
                    <i class="align-middle" data-feather="settings"></i>
                    <span class="align-middle">Profile</span>
                </a>
            </li> --}}

            {{-- Logout --}}
            {{-- <li class="sidebar-item">
                <a class="sidebar-link" href="{{ route('logout') }}">
                    <i class="align-middle" data-feather="log-out"></i>
                    <span class="align-middle">Logout</span>
                </a>
            </li> --}}
        </ul>
    </div>
</nav>
