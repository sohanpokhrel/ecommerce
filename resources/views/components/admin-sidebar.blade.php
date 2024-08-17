<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
        <div class="sidebar-brand">
            <a href="{{ route('admin.dashboard') }}"> <img alt="image" src="{{asset($company->logo  ?? '/assets/img/logo.png')}}" class="header-logo" />
                <span class="logo-name">{{ Auth::user()->store[0]->name ?? 'Free-' }}</span>
            </a>
        </div>
        <ul class="sidebar-menu">
            <li class="menu-header">Main</li>

            <li class="dropdown active">
                <a href="{{ route('admin.dashboard') }}" class="nav-link"><i
                        data-feather="monitor"></i><span>Dashboard</span></a>
            </li>

            <li class="dropdown">
                <a href="#" class="menu-toggle nav-link has-dropdown"><i
                        data-feather="settings"></i><span>Settings</span></a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="{{ route('admin.company.index') }}">School</a></li>
                </ul>
            </li>

            @if (Auth::guard('admin')->user()->role == 'admin')
                <li class="dropdown">
                    <a href="{{ route('admin.carousel.index') }}" class="nav-link"><i
                            data-feather="monitor"></i><span>Carousel</span></a>
                </li>
                <li class="dropdown">
                    <a href="{{ route('admin.stores.index') }}" class="nav-link"><i
                            data-feather="monitor"></i><span>Stores</span></a>
                </li>
            @endif

            @if (Auth::guard('admin')->user()->role == 'vendor')
                <li class="dropdown">
                    <a href="{{ route('admin.stores.index') }}" class="nav-link"><i
                            data-feather="monitor"></i><span>Store</span></a>
                </li>
            @endif
        </ul>
    </aside>
</div>
