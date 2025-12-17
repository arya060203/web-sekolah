@extends('layouts.user')

@section('content')

<div class="container my-5">
    <h2 class="text-center mb-4">Fasilitas Sekolah</h2>

    <div class="row">
        @foreach($fasilitas as $item)
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100">

                @if($item->foto)
                    <img src="{{ asset('storage/'.$item->foto) }}" class="card-img-top" alt="Fasilitas">
                @endif

                <div class="card-body">
                    <h5 class="fw-bold">{{ $item->nama }}</h5>
                    <p>{{ $item->deskripsi }}</p>
                </div>

            </div>
        </div>
        @endforeach
    </div>
</div>

@endsection