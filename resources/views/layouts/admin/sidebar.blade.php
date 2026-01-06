<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="#" class="app-brand-link">
            <span class="app-brand-text demo menu-text fw-bolder ">Learnit Platform</span>
        </a>
        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none"><i
                class="bx bx-chevron-left bx-sm align-middle"></i></a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1" style="display: flex; flex-direction: column; height: 100%;">
        <li class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <a href="{{ route('admin.dashboard') }}" class="menu-link"><i
                    class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">Dashboard</div>
            </a>
        </li>


        {{-- Blogs --}}
        <li
            class="menu-item {{ (request()->routeIs('admin.blogs.*') || request()->routeIs('admin.blog-categories.*')) ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle"><i class="menu-icon tf-icons bx bx-detail"></i>
                <div data-i18n="Blogs">Blogs</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('admin.blogs.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.blogs.index') }}" class="menu-link">
                        <div data-i18n="All Blogs">All Blogs</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('admin.blog-categories.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.blog-categories.index') }}" class="menu-link">
                        <div data-i18n="Categories">Categories</div>
                    </a>
                </li>
            </ul>
        </li>

        {{-- Alumni --}}
        <li class="menu-item {{ request()->routeIs('admin.alumni.*') ? 'active' : '' }}">
            <a href="{{ route('admin.alumni.index') }}" class="menu-link"><i
                    class="menu-icon tf-icons bx bx-detail"></i>
                <div data-i18n="Alumni">Alumni</div>
            </a>
        </li>

        {{-- Teachers --}}
        <li class="menu-item {{ request()->routeIs('admin.teachers.*') ? 'active' : '' }}">
            <a href="{{ route('admin.teachers.index') }}" class="menu-link"><i
                    class="menu-icon tf-icons bx bx-detail"></i>
                <div data-i18n="Teachers">Teachers</div>
            </a>
        </li>

        {{-- Gallery --}}
        <li class="menu-item {{ request()->routeIs('admin.gallery-categories.*') ? 'active' : '' }}">
            <a href="{{ route('admin.gallery-categories.index') }}" class="menu-link"><i
                    class="menu-icon tf-icons bx bx-detail"></i>
                <div data-i18n="Gallery Categories">Gallery Categories</div>
            </a>
        </li>

        {{-- Gallery Images --}}
        <li class="menu-item {{ request()->routeIs('admin.gallery-images.*') ? 'active' : '' }}">
            <a href="{{ route('admin.gallery-images.index') }}" class="menu-link"><i
                    class="menu-icon tf-icons bx bx-detail"></i>
                <div data-i18n="Gallery Images">Gallery Images</div>
            </a>
        </li>

        {{-- Notices --}}
        <li class="menu-item {{ request()->routeIs('admin.notices.*') ? 'active' : '' }}">
            <a href="{{ route('admin.notices.index') }}" class="menu-link"><i
                    class="menu-icon tf-icons bx bx-detail"></i>
                <div data-i18n="Notices">Notices</div>
            </a>
        </li>

        {{-- Contact Info --}}
        <li class="menu-item {{ request()->routeIs('admin.contact.*') ? 'active' : '' }}">
            <a href="{{ route('admin.contact.index') }}" class="menu-link"><i
                    class="menu-icon tf-icons bx bx-detail"></i>
                <div data-i18n="Contact Info">Contact Info</div>
            </a>
        </li>

        {{-- Carousel --}}
        <li class="menu-item {{ request()->routeIs('admin.carousel.*') ? 'active' : '' }}">
            <a href="{{ route('admin.carousel.index') }}" class="menu-link"><i
                    class="menu-icon tf-icons bx bx-carousel"></i>
                <div data-i18n="Carousel">Carousel</div>
            </a>
        </li>

        {{-- Videos --}}
        <li class="menu-item {{ request()->routeIs('admin.videos.*') ? 'active' : '' }}">
            <a href="{{ route('admin.videos.index') }}" class="menu-link"><i
                    class="menu-icon tf-icons bx bx-video"></i>
                <div data-i18n="Videos">Videos</div>
            </a>
        </li>
        
        {{-- Profile --}}
        
        <li class="menu-item {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}" style="margin-top: auto;">
            <a href="{{ route('admin.profile.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-user"></i>
                <div data-i18n="Profile">Profile</div>
            </a>
        </li>

        {{-- Logout --}}
        <li class="menu-item">
            <a href="{{ route('admin.logout') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-power-off text-danger"></i>
                <div data-i18n="Logout" class="text-danger">Logout</div>
            </a>
        </li>
    </ul>
</aside>