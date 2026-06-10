            <aside class="main-sidebar sidebar-dark-primary elevation-4">
                <!-- Brand Logo -->
                <a href="{{ route('admin.dashboard') }}" class="brand-link">
                    <img src="{{asset('admin-assets/img/new-logo.JFIF')}}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
                    <span class="brand-text font-weight-light">Shopfee</span>
                </a>
                <!-- Sidebar -->
                <div class="sidebar">
                    <!-- Sidebar user (optional) -->
                    <nav class="mt-4">
                        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                        <li class="nav-item">
                            <a href="{{ route('admin.dashboard') }}" 
                               class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                                <i class="nav-icon mt-2 fas fa-tachometer-alt"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('user.index') }}" 
                               class="nav-link {{ request()->routeIs('user.*') ? 'active' : '' }}">
                                <i class="nav-icon mt-2 fas fa-users"></i>
                                <p>Users</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('order.index') }}" 
                               class="nav-link {{ request()->routeIs('order.*') ? 'active' : '' }}">
                                <i class="nav-icon mt-2 fas fa-shopping-bag"></i>
                                <p>Orders</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('product.index') }}" 
                               class="nav-link {{ request()->routeIs('product.*') ? 'active' : '' }}">
                                <i class="nav-icon mt-2 fas fa-tag"></i>
                                <p>Products</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('analytics.index') }}" 
                               class="nav-link {{ request()->routeIs('analytics.index*') ? 'active' : '' }}">
                                <i class="nav-icon mt-2 fa fa-percent"></i>
                                <p>Analytics</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('setting.index') }}" 
                               class="nav-link {{ request()->routeIs('setting.*') ? 'active' : '' }}">
                                <i class="mt-2 nav-icon fas fa-cog"></i>
                                <p>Setting</p>
                            </a>
                        </li>

                    </ul>
                    </nav>
                    <!-- /.sidebar-menu -->
                </div>
                <!-- /.sidebar -->
            </aside>
