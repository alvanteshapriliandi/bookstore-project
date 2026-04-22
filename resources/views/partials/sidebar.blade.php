<aside class="left-sidebar">
    <!-- Sidebar scroll-->
    <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
            <a href="./index.html" class="text-nowrap logo-img">
                <img src="{{ asset('vendor/images/logos/logo-light.svg')}}" alt="" />
            </a>
            <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
                <i class="ti ti-x fs-8"></i>
            </div>
        </div>
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
            <ul id="sidebarnav">
                <li class="sidebar-item {{ request()->routeIs('dashboard') ? 'selected' : '' }}">
                    <a class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}" aria-expanded="{{ request()->routeIs('dashboard') ? 'true' : 'false' }}">
                        <span>
                            <iconify-icon icon="solar:home-smile-bold-duotone" class="fs-6"></iconify-icon>
                        </span>
                        <span class="hide-menu">Dashboard</span>
                    </a>
                </li>
                <li class="sidebar-item {{ request()->routeIs('flowers.*') ? 'selected' : '' }}">
                    <a class="sidebar-link {{ request()->routeIs('flowers.*') ? 'active' : '' }}" href="{{ route('flowers.index') }}" aria-expanded="{{ request()->routeIs('flowers.*') ? 'true' : 'false' }}">
                        <span>
                            <iconify-icon icon="mdi:flower" class="fs-6"></iconify-icon>
                        </span>
                        <span class="hide-menu">Bunga</span>
                    </a>
                </li>
            </ul>
        </nav>
        <!-- End Sidebar navigation -->
    </div>
    <!-- End Sidebar scroll-->
</aside>