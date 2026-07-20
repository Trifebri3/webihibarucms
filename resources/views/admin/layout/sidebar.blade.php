<nav class="nxl-navigation">
    <div class="navbar-wrapper">
        <div class="m-header">
            <a href="index.html" class="b-brand">
                <!-- ========   change your logo hear   ============ -->
                <h6 class="logo logo-lg">INSTITUT HIJAU INDONESIA</h6>
                <!-- <img src="{{asset('img/logo-ihi.png')}}" style="background-color: black;" alt="" class="logo logo-lg" /> -->
                <img src="{{asset('img/logo-ihi.png')}}" style="background-color: black;" alt="" class="logo logo-sm" />
            </a>
        </div>
        <div class="navbar-content">
            <ul class="nxl-navbar">
                <li class="nxl-item nxl-caption">
                    <label>Menu</label>
                </li>
                <li class="nxl-item nxl-hasmenu">
                    <a href="{{route('viewDashboard')}}" class="nxl-link">
                        <span class="nxl-micon"><i class="fa-solid fa-house"></i></span>
                        <span class="nxl-mtext">Dashboard</span>
                    </a>
                </li>
                <li class="nxl-item nxl-hasmenu">
                    <a href="{{route('viewBerita')}}" class="nxl-link">
                        <span class="nxl-micon"><i class="fa-solid fa-newspaper"></i></span>
                        <span class="nxl-mtext">Berita</span>
                    </a>
                </li>
                <li class="nxl-item nxl-hasmenu {{ request()->routeIs('viewPartners') ? 'active' : '' }}">
                    <a href="{{route('viewPartners')}}" class="nxl-link">
                        <span class="nxl-micon"><i class="fa-solid fa-handshake"></i></span>
                        <span class="nxl-mtext">Partner / Kolaborasi</span>
                    </a>
                </li>
                <li class="nxl-item nxl-hasmenu {{ request()->routeIs('viewPrograms') ? 'active' : '' }}">
                    <a href="{{route('viewPrograms')}}" class="nxl-link">
                        <span class="nxl-micon"><i class="fa-solid fa-graduation-cap"></i></span>
                        <span class="nxl-mtext">Program Gerakan</span>
                    </a>
                </li>
                <li class="nxl-item nxl-hasmenu {{ request()->routeIs('publications.*') || request()->routeIs('publication-types.*') || request()->routeIs('publication-subprograms.*') ? 'active' : '' }}">
                    <a href="{{route('publications.index')}}" class="nxl-link">
                        <span class="nxl-micon"><i class="fa-solid fa-book-open"></i></span>
                        <span class="nxl-mtext">Publications Center</span>
                    </a>
                </li>
                <li class="nxl-item nxl-hasmenu {{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}">
                    <a href="{{route('admin.galleries.index')}}" class="nxl-link">
                        <span class="nxl-micon"><i class="fa-solid fa-image"></i></span>
                        <span class="nxl-mtext">Galeri Foto</span>
                    </a>
                </li>
                <li class="nxl-item nxl-hasmenu {{ request()->routeIs('admin.teams.*') ? 'active' : '' }}">
                    <a href="{{route('admin.teams.index')}}" class="nxl-link">
                        <span class="nxl-micon"><i class="fa-solid fa-users"></i></span>
                        <span class="nxl-mtext">Anggota Tim</span>
                    </a>
                </li>
                <li class="nxl-item nxl-hasmenu {{ request()->routeIs('admin.ads.*') ? 'active' : '' }}">
                    <a href="{{route('admin.ads.index')}}" class="nxl-link">
                        <span class="nxl-micon"><i class="fa-solid fa-rectangle-ad"></i></span>
                        <span class="nxl-mtext">Manajemen Iklan</span>
                    </a>
                </li>
                <!-- <li class="nxl-item nxl-hasmenu">
                    <a href="" class="nxl-link">
                        <span class="nxl-micon"><i class="fa-solid fa-image"></i></span>
                        <span class="nxl-mtext">Foto Berita</span>
                    </a>
                </li> -->
            </ul>
        </div>
    </div>
</nav>