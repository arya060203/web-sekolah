<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $school->name ?? 'SDN 008 Samarinda' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/user.css') }}" rel="stylesheet">
</head>
<body>

@php
    $school = \App\Models\School::first();
@endphp

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container-fluid">

        <a class="navbar-brand d-flex align-items-center" href="{{ route('public.beranda') }}">
            @if($school && $school->logo)
                <img src="{{ asset('storage/' . $school->logo) }}" alt="Logo" height="40" class="me-2 rounded-circle">
            @else
                <img src="{{ asset('img/logo-sekolah.png') }}" alt="Logo" height="40" class="me-2">
            @endif

            <span class="fw-bold">
                {{ $school->name ?? 'SDN 008 Samarinda' }}
            </span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarUser">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarUser">
            <ul class="navbar-nav ms-auto d-flex flex-wrap gap-1">

                <li class="nav-item"><a class="nav-link" href="{{ route('public.beranda') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('public.about') }}">About</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('public.visi_misi') }}">Visi Misi</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('public.sejarah') }}">Sejarah</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('public.guru') }}">Guru</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('public.ekskul') }}">Ekstrakurikuler</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('public.berita') }}">Berita</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('public.fasilitas') }}">Fasilitas</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('public.prestasi') }}">Prestasi</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('public.akademik') }}">Akademik</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('public.kontak') }}">Kontak</a></li>

            </ul>
        </div>
    </div>
</nav>

@if($school && $school->description)
<div class="bg-light py-2 text-center">
    <small class="text-muted">{{ $school->description }}</small>
</div>
@endif

<main class="container my-5">
    @yield('content')
</main>

<footer class="bg-dark text-white text-center py-3">
    <small>© {{ date('Y') }} {{ $school->name ?? 'SDN 008 Samarinda' }}</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>