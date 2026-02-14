<style>
    /* Gaya dasar untuk item sidebar */
    .sidebar-item .sidebar-link {
        display: flex;
        align-items: center;
        padding: 10px 15px;
        color: #000;
        text-decoration: none;
        border-radius: 6px;
        transition: background-color 0.3s ease;
    }

    /* Warna ketika hover */
    .sidebar-item .sidebar-link:hover {
        background-color: #d4edda;
        /* Hijau muda */
    }

    /* Warna ketika item aktif */
    .sidebar-item.active .sidebar-link,
    .sidebar-item.active .sidebar-link:hover {
        background-color: #28a745;
        /* Hijau solid */
        color: white;
    }
</style>
<header class='mb-3'>
    <nav class="navbar navbar-expand navbar-light ">
        <div class="container-fluid">
            <!-- Burger Toggle di sebelah kiri -->
            <a href="#" class="burger-btn d-block d-md-none me-3" style="padding-top: 10px">
                <i class="bi bi-justify fs-3" style="color: #0f636d;"></i>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">

                <ul class="navbar-nav ms-auto mb-0 mb-lg-0">
                    <li class="nav-item dropdown me-3">
                        <a class="nav-link active dropdown-toggle" href="#" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <i class="bi bi-bell bi-sub fs-4 text-gray-600"></i>
                            @if (isset($pendingUsers) && $pendingUsers->count() > 0)
                                <span
                                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    {{ $pendingUsers->count() }}
                                </span>
                            @endif
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end p-2 w-100 w-md-75 w-lg-auto"
                            aria-labelledby="dropdownMenuButton" style="min-width: 250px;">
                            <li>
                                <h6 class="dropdown-header text-wrap text-truncate">Notifications</h6>
                            </li>
                            @if (isset($pendingUsers) && $pendingUsers->count() > 0)
                                @foreach ($pendingUsers as $user)
                                    <li>
                                        <a class="dropdown-item text-wrap" href="{{ route('admin.verify.users') }}">
                                            pengguna baru '{{ $user->name }}' perlu diverifikasi
                                        </a>
                                    </li>
                                @endforeach
                            @else
                                <li>
                                    <a class="dropdown-item text-wrap">No notification available</a>
                                </li>
                            @endif
                        </ul>
                    </li>
                </ul>


                <div class="dropdown">
                    <a href="#" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="user-menu d-flex">
                            <div class="user-name text-end me-3">
                                <h6 class="mb-0 text-gray-600">{{ Auth::user()->name }}</h6>
                                <p class="mb-0 text-sm text-gray-600">Administrator</p>
                            </div>
                            <div class="user-img d-flex align-items-center">
                                <div class="avatar avatar-md">
                                    <img src="{{ asset('assets/images/faces/1.jpg') }}">
                                </div>
                            </div>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                        <li>
                            <h6 class="dropdown-header">Hello, {{ Auth::user()->name }}!</h6>
                        </li>
                        {{-- <li><a class="dropdown-item" href="#"><i class="icon-mid bi bi-person me-2"></i> My
                                  Profile</a></li>
                          <li><a class="dropdown-item" href="#"><i class="icon-mid bi bi-gear me-2"></i>
                                  Settings</a></li>
                          <li><a class="dropdown-item" href="#"><i class="icon-mid bi bi-wallet me-2"></i>
                                  Wallet</a></li> --}}
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href=""
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="icon-mid bi bi-box-arrow-left me-2"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
</header>

<div id="sidebar" class="active">
    <div class="sidebar-wrapper active">
        <div class="sidebar-header">
            <div class="d-flex justify-content-between">
                <div class="logo d-flex align-items-center">
                    <img class="img-fluid me-2" src="{{ asset('frontside/img/icon/logo-green.svg') }}" alt="Icon"
                        style="width: 50px; height: 50px" />
                    <a href="{{ route('dashboard') }}"><h4 class="m-0 text-black">Dabelyuland</h4></a>
                </div>
                <div class="toggler">
                    <a href="#" class="sidebar-hide d-xl-none d-block" style="margin-top: 7px"><i
                            class="bi bi-x bi-middle" style="color: #0f636d"></i></a>
                </div>
            </div>
        </div>
        <div class="sidebar-menu">
            <ul class="menu">

                <!-- Dashboard -->
                <li class="sidebar-title text-dark fw-bold">Dashboard</li>
                <li class="sidebar-item @if (Request::is('admin')) active @endif">
                    <a href="{{ route('dashboard') }}" class='sidebar-link text-muted'>
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <!-- Manajemen Konten -->
                <li class="sidebar-title text-dark fw-bold">Manajemen Konten</li>

                <li class="sidebar-item has-sub">
                    <a href="#" class='sidebar-link text-muted'>
                        <i class="bi bi-speedometer2"></i>
                        <span>Konten Website</span>
                    </a>
                    <ul
                        class="submenu collapse {{ Route::is(['portofolios.index', 'banner.index', 'testimonis.index', 'contacts.index']) ? 'show' : '' }}">
                        <li class="submenu-item @if (Route::is('portofolios.index')) active @endif">
                            <a href="{{ route('portofolios.index') }}" class="text-muted">
                                <span>Portofolio</span>
                            </a>
                        </li>
                        <li class="submenu-item @if (Route::is('buildings.index')) active @endif">
                            <a href="{{ route('buildings.index') }}" class="text-muted">
                                <span>Bangunan</span>
                            </a>
                        </li>
                        <li class="submenu-item @if (Route::is('lands.index')) active @endif">
                            <a href="{{ route('lands.index') }}" class="text-muted">
                                <span>Tanah</span>
                            </a>
                        </li>
                        <li class="submenu-item @if (Route::is('banner.index')) active @endif">
                            <a href="{{ route('banner.index') }}" class="text-muted">
                                <span>Banner</span>
                            </a>
                        </li>
                        <li class="submenu-item @if (Route::is('testimonis.index')) active @endif">
                            <a href="{{ route('testimonis.index') }}" class="text-muted">
                                <span>Testimoni</span>
                            </a>
                        </li>
                        <li class="submenu-item @if (Route::is('contacts.index')) active @endif">
                            <a href="{{ route('contacts.index') }}" class="text-muted">
                                <span>Contact</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- User & Akses -->
                <li class="sidebar-title text-dark fw-bold">User & Akses</li>
                <li class="sidebar-item @if (Route::is('user')) active @endif">
                    <a href="{{ route('user') }}" class='sidebar-link text-muted'>
                        <i class="bi bi-person-fill"></i>
                        <span>Admin</span>
                    </a>
                </li>
                <li class="sidebar-item @if (Route::is('admin.verify.users')) active @endif">
                    <a href="{{ route('admin.verify.users') }}" class='sidebar-link text-muted'>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-person-fill-gear" viewBox="0 0 16 16">
                            <path
                                d="M11 5a3 3 0 1 1-6 0 3 3 0 0 1 6 0m-9 8c0 1 1 1 1 1h5.256A4.5 4.5 0 0 1 8 12.5a4.5 4.5 0 0 1 1.544-3.393Q8.844 9.002 8 9c-5 0-6 3-6 4m9.886-3.54c.18-.613 1.048-.613 1.229 0l.043.148a.64.64 0 0 0 .921.382l.136-.074c.561-.306 1.175.308.87.869l-.075.136a.64.64 0 0 0 .382.92l.149.045c.612.18.612 1.048 0 1.229l-.15.043a.64.64 0 0 0-.38.921l-.074.136c-.305.561-.309 1.175-.87.87l-.136-.075a.64.64 0 0 0-.92.382l-.045.149c-.18.612-1.048.612-1.229 0l-.043-.15a.64.64 0 0 0-.921-.38l-.136.074c-.561.305-1.175-.309-.87-.87l.075-.136a.64.64 0 0 0-.382-.92l-.148-.045c-.613-.18-.613-1.048 0-1.229l.148-.043a.64.64 0 0 0 .382-.921l-.074-.136c-.306-.561.308-1.175.869-.87l.136.075a.64.64 0 0 0 .92-.382zM14 12.5a1.5 1.5 0 1 0-3 0 1.5 1.5 0 0 0 3 0" />
                        </svg>
                        <span>User Management</span>
                    </a>
                </li>

                <!-- Laporan -->
                <li class="sidebar-title text-dark fw-bold">Laporan & Tools</li>
                <li class="sidebar-item @if (Route::is('report')) active @endif">
                    <a href="{{ route('report') }}" class='sidebar-link text-muted'>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-clipboard-check-fill" viewBox="0 0 16 16">
                            <path
                                d="M6.5 0A1.5 1.5 0 0 0 5 1.5v1A1.5 1.5 0 0 0 6.5 4h3A1.5 1.5 0 0 0 11 2.5v-1A1.5 1.5 0 0 0 9.5 0zm3 1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .5-.5z" />
                            <path
                                d="M4 1.5H3a2 2 0 0 0-2 2V14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V3.5a2 2 0 0 0-2-2h-1v1A2.5 2.5 0 0 1 9.5 5h-3A2.5 2.5 0 0 1 4 2.5zm6.854 7.354-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 0 1 .708-.708L7.5 10.793l2.646-2.647a.5.5 0 0 1 .708.708" />
                        </svg>
                        <span>Report</span>
                    </a>
                </li>
                <!-- Logout -->
                <li class="sidebar-title text-dark fw-bold">Keluar</li>
                <li class="sidebar-item {{ Request::is('shop') ? 'active' : '' }}">
                    <a href="{{ route('shop.index') }}" class='sidebar-link text-muted'>
                        <i class="bi bi-shop-window"></i>
                        <span>Lihat Properti</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="#" class='sidebar-link   text-muted'
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-door-open-fill" viewBox="0 0 16 16">
                            <path
                                d="M1.5 15a.5.5 0 0 0 0 1h13a.5.5 0 0 0 0-1H13V2.5A1.5 1.5 0 0 0 11.5 1H11V.5a.5.5 0 0 0-.57-.495l-7 1A.5.5 0 0 0 3 1.5V15zM11 2h.5a.5.5 0 0 1 .5.5V15h-1zm-2.5 8c-.276 0-.5-.448-.5-1s.224-1 .5-1 .5.448.5 1-.224 1-.5 1" />
                        </svg>
                        <span>Log out</span>
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </li>

            </ul>
        </div>
        <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
    </div>
</div>
