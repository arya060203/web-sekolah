@extends('layouts.user')

@section('content')

@php
    $school = \App\Models\School::first();
@endphp

{{-- HERO --}}
<section class="hero-section bg-dark text-white py-5"
    style="background: url(
        '{{ $school && $school->logo 
            ? asset('storage/' . $school->logo) 
            : asset('img/hero-sekolah.jpg') 
        }}'
    ) center/cover no-repeat;">
    <div class="container text-center py-5"
         style="background-color: rgba(0,0,0,0.5); border-radius: 10px;">

        @if($school && $school->logo)
            <img src="{{ asset('storage/' . $school->logo) }}" alt="Logo" height="80" class="mb-3 rounded-circle">
        @else
            <img src="{{ asset('img/logo-sekolah.png') }}" alt="Logo" height="80" class="mb-3">
        @endif

        <h1 class="fw-bold display-5">
            {{ $school->name ?? 'SDN Negeri 008 Samarinda' }}
        </h1>

        <p class="lead">
            {{ $school->description ?? 'MANTAP' }}
        </p>
    </div>
</section>

{{-- TAG KATEGORI --}}
<div class="container text-center my-4">
    <span class="badge bg-primary mx-1 px-3 py-2">PPDB</span>
    <span class="badge bg-success mx-1 px-3 py-2">O2SN</span>
    <span class="badge bg-warning text-dark mx-1 px-3 py-2">Kerjasama</span>
    <span class="badge bg-info text-dark mx-1 px-3 py-2">ANBK</span>
</div>

{{-- BERITA --}}
<div class="container my-5">
    <h3 class="text-center mb-4">Berita Terbaru</h3>

    <div class="row">
        @foreach($berita as $item)
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100">

                @if($item->foto)
                    <img src="{{ asset('storage/'.$item->foto) }}" class="card-img-top" alt="Berita">
                @endif

                <div class="card-body">
                    <h5 class="card-title">{{ $item->judul }}</h5>
                    <p class="card-text">{{ Str::limit($item->isi, 100) }}</p>

                    <a href="{{ route('public.berita') }}"
                       class="btn btn-outline-primary btn-sm">Baca Selengkapnya</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

{{-- PRESTASI --}}
@if($prestasi->count())
<div class="container my-5">
    <h3 class="text-center mb-4">Prestasi Sekolah</h3>

    <div class="row">
        @foreach($prestasi as $item)
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100 p-3">
                <h5 class="fw-bold">{{ $item->judul }}</h5>
                <p>{{ Str::limit($item->deskripsi, 120) }}</p>
            </div>
        </div>
        @endforeach
    </div>

    <div class="text-center mt-3">
        <a href="{{ route('public.prestasi') }}" class="btn btn-outline-success">
            Lihat Semua Prestasi
        </a>
    </div>
</div>
@endif

{{-- TEACHER --}}
<div class="container my-5">
    <h3 class="text-center mb-4">Guru Kami</h3>

    <div class="row">
        @foreach($teachers as $teacher)
        <div class="col-md-4 mb-4">
            <div class="card text-center shadow-sm p-3">

                @if($teacher->foto)
                    <img src="{{ asset('storage/'.$teacher->foto) }}"
                         class="rounded-circle mb-2" width="100" height="100">
                @else
                    <img src="https://via.placeholder.com/100"
                         class="rounded-circle mb-2">
                @endif

                <h5 class="fw-bold">{{ $teacher->nama }}</h5>
                <p class="text-muted">{{ $teacher->jabatan }}</p>
            </div>
        </div>
        @endforeach
    </div>

    <div class="text-center mt-3">
        <a href="{{ route('public.guru') }}" class="btn btn-outline-primary">
            Lihat Semua Guru
        </a>
    </div>
</div>

@endsection