<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="SDN 008 Samarinda">
    <meta name="author" content="Arya Always">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">

    <link href="{{ asset('img/favicon.png') }}" rel="icon" type="image/png">

    @stack('styles')
</head>

<body id="page-top">

<div id="wrapper">

    <!-- Sidebar -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

        <!-- Brand -->
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ url('/home') }}">
            <div class="sidebar-brand-icon">
                <img src="{{ asset('img/logo-sekolah.png') }}" style="height:50px; border-radius:50%;">
            </div>
            <div class="sidebar-brand-text mx-3">SDN 008 Samarinda</div>
        </a>

        <hr class="sidebar-divider my-0">

        <!-- Dashboard -->
        <li class="nav-item {{ Nav::isRoute('home') }}">
            <a class="nav-link" href="{{ route('home') }}">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <hr class="sidebar-divider">

        <!-- Data Sekolah -->
        <li class="nav-item {{ Nav::isRoute('school.*') }}">
            <a class="nav-link" href="{{ route('school.edit') }}">
                <i class="fas fa-school"></i>
                <span>Data Sekolah</span>
            </a>
        </li>

        <!-- Guru -->
        <li class="nav-item {{ Nav::isRoute('teachers.*') }}">
            <a class="nav-link" href="{{ route('teachers.index') }}">
                <i class="fas fa-user-tie"></i>
                <span>Guru</span>
            </a>
        </li>

        <!-- Ekstrakurikuler -->
        <li class="nav-item {{ Nav::isRoute('extracurriculars.*') }}">
            <a class="nav-link" href="{{ route('extracurriculars.index') }}">
                <i class="fas fa-basketball-ball"></i>
                <span>Ekstrakurikuler</span>
            </a>
        </li>

        <!-- Berita -->
        <li class="nav-item {{ Nav::isRoute('news.*') }}">
            <a class="nav-link" href="{{ route('news.index') }}">
                <i class="fas fa-newspaper"></i>
                <span>Berita</span>
            </a>
        </li> <!-- ✅ FIXED: Tag <li> ditutup -->

        <!-- About -->
        <li class="nav-item {{ Nav::isRoute('about.index') }}">
            <a class="nav-link" href="{{ route('about.index') }}">
                <i class="fas fa-info-circle"></i>
                <span>About</span>
            </a>
        </li>

        <!-- Visi Misi -->
        <li class="nav-item {{ Nav::isRoute('visi_misi_tujuan.index') }}">
            <a class="nav-link" href="{{ route('visi_misi_tujuan.index') }}">
                <i class="fas fa-book"></i>
                <span>Visi Misi Tujuan</span>
            </a>
        </li>

        <!-- Sejarah -->
        <li class="nav-item {{ Nav::isRoute('sejarah.index') }}">
            <a class="nav-link" href="{{ route('sejarah.index') }}">
                <i class="fas fa-history"></i>
                <span>Sejarah Sekolah</span>
            </a>
        </li>

        <!-- Kontak -->
        <li class="nav-item {{ Nav::isRoute('contact.index') }}">
            <a class="nav-link" href="{{ route('contact.index') }}">
                <i class="fas fa-phone"></i>
                <span>Kontak</span>
            </a>
        </li>

        <!-- Fasilitas -->
        <li class="nav-item {{ Nav::isRoute('facility.index') }}">
            <a class="nav-link" href="{{ route('facility.index') }}">
                <i class="fas fa-building"></i>
                <span>Fasilitas</span>
            </a>
        </li>

        <!-- Prestasi -->
        <li class="nav-item {{ Nav::isRoute('achievement.index') }}">
            <a class="nav-link" href="{{ route('achievement.index') }}">
                <i class="fas fa-trophy"></i>
                <span>Prestasi</span>
            </a>
        </li>

        <!-- Akademik -->
        <li class="nav-item {{ Nav::isRoute('academic.index') }}">
            <a class="nav-link" href="{{ route('academic.index') }}">
                <i class="fas fa-calendar"></i>
                <span>Akademik</span>
            </a>
        </li>

        <!-- Motto -->
        <li class="nav-item {{ Nav::isRoute('motto.index') }}">
            <a class="nav-link" href="{{ route('motto.index') }}">
                <i class="fas fa-quote-left"></i>
                <span>Motto</span>
            </a>
        </li>

        <hr class="sidebar-divider d-none d-md-block">

        <div class="text-center d-none d-md-inline">
            <button class="rounded-circle border-0" id="sidebarToggle"></button>
        </div>

    </ul>
    <!-- End Sidebar -->

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

        <div id="content">

            <!-- Topbar -->
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 shadow">

                <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                    <i class="fa fa-bars"></i>
                </button>

                <ul class="navbar-nav ml-auto">

                    <div class="topbar-divider d-none d-sm-block"></div>

                    <!-- User Dropdown -->
                    <li class="nav-item dropdown no-arrow">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                           data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="mr-2 text-gray-600 small">{{ Auth::user()->name }}</span>
                            <figure class="img-profile rounded-circle avatar font-weight-bold"
                                    data-initial="{{ Auth::user()->name[0] }}"></figure>
                        </a>

                        <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in">

                            <!-- ✅ FIXED: route profile dihapus -->
                            {{-- <a class="dropdown-item" href="{{ route('profile') }}">Profil</a> --}}

                            <div class="dropdown-divider"></div>

                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                Logout
                            </a>
                        </div>
                    </li>

                </ul>

            </nav>

            <div class="container-fluid">
                @yield('main-content')
            </div>

        </div>

        <footer class="sticky-footer bg-white">
            <div class="container my-auto">
                <div class="text-center my-auto">
                    <span>SDN 008 Samarinda</span>
                </div>
            </div>
        </footer>

    </div>

</div>

<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
</a>

@include('partials.logout-modal')

<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>
<script src="{{ asset('js/sb-admin-2.min.js') }}"></script>

@stack('scripts')

</body>
</html>