<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
        <div class="sidebar-brand">
            <a href="{{ route('admin.dashboard') }}">
                @if (Auth::guard('admin')->user()->role == 'admin')
                    <img alt="image" src="/assets/img/favicon.ico" class="header-logo" />
                @elseif (Auth::guard('admin')->user()->role == 'vendor')
                    @if (!empty(Auth::user()->stores[0]->image))
                        <img alt="image" src="{{ asset(Auth::user()->stores[0]->image ?? "Null") }}" class="header-logo" />
                    @else
                        <h6 class="pt-3 m-auto">{{ Auth::user()->stores[0]->name ?? 'Null' }}</h6>
                    @endif
                @endif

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
                @if (Auth::guard('admin')->user()->role == 'admin')
                    <ul class="dropdown-menu">
                        <li><a class="nav-link" href="{{ route('admin.company.index') }}">Company</a></li>
                    </ul>
                    <ul class="dropdown-menu">
                        <li class="dropdown">
                            <a href="{{ route('admin.stores.index') }}" class="nav-link"><span>Stores</span></a>
                        </li>
                    </ul>
                @endif
                @if (Auth::guard('admin')->user()->role == 'vendor')
                    <ul class="dropdown-menu">
                        <li class="dropdown">
                            <a href="{{ route('admin.stores.index') }}"
                                class="nav-link"></i><span>{{ Auth::user()->stores[0]->name ?? 'Null' }}</span></a>
                        </li>
                    </ul>
            </li>
            <li class="dropdown">
                <a href="{{ route('admin.product.index') }}" class="nav-link"><i
                        data-feather="monitor"></i><span>Products</span></a>
            </li>
            @endif
        </ul>


        </li>
        <ul class="sidebar-menu">
            @if (Auth::guard('admin')->user()->role == 'admin')
                <li class="dropdown">
                    <a href="{{ route('admin.carousel.index') }}" class="nav-link"><i
                            data-feather="loader"></i><span>Carousel</span></a>
                </li>
            @endif


        </ul>
    </aside>
</div>
