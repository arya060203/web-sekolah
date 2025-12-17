@extends('layouts.user')

@section('content')
<div class="container my-5">
    <h2 class="text-center mb-4">Prestasi Sekolah</h2>

    <div class="row">
        @foreach($achievements as $item)
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100 p-3">

                @if($item->foto)
                    <img src="{{ asset('storage/'.$item->foto) }}" class="img-fluid mb-3">
                @endif

                <h5 class="fw-bold">{{ $item->judul }}</h5>
                <p class="text-muted">{{ $item->kategori }}</p>

                <a href="{{ route('public.prestasi.show', $item->id) }}" class="btn btn-primary btn-sm">
                    Lihat Detail
                </a>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection