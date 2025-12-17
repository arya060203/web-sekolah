@extends('layouts.user')

@section('content')
<div class="container my-5">

    <h2 class="fw-bold mb-3">{{ $achievement->judul }}</h2>

    @if($achievement->foto)
        <img src="{{ asset('storage/'.$achievement->foto) }}" 
             class="img-fluid mb-4" style="max-height: 350px; object-fit: cover;">
    @endif

    <p><strong>Kategori:</strong> {{ $achievement->kategori }}</p>
    <p><strong>Tingkat:</strong> {{ $achievement->tingkat }}</p>
    <p><strong>Tahun:</strong> {{ $achievement->tahun }}</p>

    <div class="mt-4">
        {!! nl2br(e($achievement->deskripsi)) !!}
    </div>

</div>
@endsection