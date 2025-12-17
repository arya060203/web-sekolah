@extends('layouts.user')

@section('content')

<div class="container my-5">
    <h2 class="text-center mb-4">Informasi Akademik</h2>

    <div class="row">
        @foreach($akademik as $item)
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100 p-3">
                <h5 class="fw-bold">{{ $item->judul }}</h5>
                <p>{{ Str::limit($item->deskripsi, 120) }}</p>

                @if($item->file)
                    <a href="{{ asset('storage/'.$item->file) }}" 
                       class="btn btn-primary btn-sm mt-2" target="_blank">
                        Lihat Dokumen
                    </a>
                @endif
            </div>
        </div>
        @endforeach
    </div>
</div>

@endsection