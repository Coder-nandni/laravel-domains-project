<aside class="main-sidebar custom-sidebar elevation-4">

    <!-- Logo -->
    <a href="/dashboard" class="brand-link text-center">
        <span class="brand-text font-weight-light">🌐 Domain Panel</span>
    </a>

    <div class="sidebar">

        <!-- User -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
            <div class="image">
                <img src="{{ asset('dist/img/avatar.png') }}" class="img-circle elevation-2">
            </div>
            <div class="info">
                <span class="d-block text-white">
                    {{ auth('admin')->user()->username ?? 'Admin' }}
                </span>
            </div>
        </div>

        <!-- Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview">

                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="/dashboard"
                       class="nav-link {{ Request::is('dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- Customers -->
                @can('view customer')
<li class="nav-item">
    <a href="/customers"
       class="nav-link {{ Request::is('customers*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-users"></i>
        <p>Customers</p>
    </a>
</li>
@endcan

                <!-- Domains -->
                @can('view domain')
<li class="nav-item">
    <a href="/domain"
       class="nav-link {{ Request::is('domain*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-globe"></i>
        <p>Domains</p>
    </a>
</li>
@endcan

                <!-- Hosting -->
                @can('view hosting')
<li class="nav-item">
    <a href="/hostings"
       class="nav-link {{ Request::is('hostings*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-server"></i>
        <p>Hosting</p>
    </a>
</li>
@endcan

                <!-- 🔐 Permissions Dropdown (ONLY ADMIN) -->
                @role('admin')
                <li class="nav-item has-treeview 
                    {{ Request::is('roles*') || Request::is('admins*') ? 'menu-open' : '' }}">

                    <a href="#" class="nav-link 
                        {{ Request::is('roles*') || Request::is('admins*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-user-shield"></i>
                        <p>
                            Permissions
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview">

                        <!-- Roles -->
                        <li class="nav-item">
                            <a href="{{ route('roles.index') }}"
                               class="nav-link {{ Request::is('roles*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Roles</p>
                            </a>
                        </li>

                        <!-- Users -->
                        <li class="nav-item">
                            <a href="{{ route('admins.index') }}"
                               class="nav-link {{ Request::is('admins*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Users</p>
                            </a>
                        </li>

                    </ul>
                </li>
                @endrole

            </ul>
        </nav>

        <!-- Logout -->
        <div class="p-3">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-danger w-100 rounded-pill">
                    Logout
                </button>
            </form>
        </div>

    </div>
</aside>