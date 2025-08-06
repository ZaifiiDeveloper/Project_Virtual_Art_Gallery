<nav id="sidebar" class="sidebar js-sidebar">
    <div class="sidebar-content js-simplebar">
        <a class="sidebar-brand" href="{{ route('artist.dashboard') }}">
            <span class="align-middle">Magicians</span>
        </a>

        <ul class="sidebar-nav">

            {{-- Dashboard --}}
            <li class="sidebar-item {{ Route::is('artist.dashboard') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('artist.dashboard') }}">
                    <i class="align-middle" data-feather="home"></i>
                    <span class="align-middle">Dashboard</span>
                </a>
            </li>

            {{-- My Artworks --}}
            <li class="sidebar-item {{ Route::is('artist.artworks.*') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('artist.artworks.index') }}">
                    <i class="align-middle" data-feather="image"></i>
                    <span class="align-middle">My Artworks</span>
                </a>
            </li>

            {{-- My Galleries --}}
            <li class="sidebar-item {{ Route::is('artist.galleries.*') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('artist.galleries.index') }}">
                    <i class="align-middle" data-feather="layers"></i>
                    <span class="align-middle">My Galleries</span>
                </a>
            </li>

            {{-- Exhibitions --}}
            <li class="sidebar-item {{ Route::is('artist.exhibitions.*') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('artist.exhibitions.index') }}">
                    <i class="align-middle" data-feather="calendar"></i>
                    <span class="align-middle">Exhibitions</span>
                </a>
            </li>

            {{-- Bids / Offers --}}
            <li class="sidebar-item {{ Route::is('artist.biddings.*') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('artist.biddings.index') }}">
                    <i class="align-middle" data-feather="dollar-sign"></i>
                    <span class="align-middle">Bids / Offers</span>
                </a>
            </li>

            {{-- Notifications --}}
            {{-- <li class="sidebar-item">
                <a class="sidebar-link" href="{{ route('artist.notifications') }}">
                    <i class="align-middle" data-feather="bell"></i>
                    <span class="align-middle">Notifications</span>
                </a>
            </li> --}}

            {{-- Profile --}}
            {{-- <li class="sidebar-item">
                <a class="sidebar-link" href="{{ route('artist.profile') }}">
                    <i class="align-middle" data-feather="user"></i>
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
