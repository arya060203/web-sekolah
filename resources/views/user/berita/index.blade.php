@extends('layouts.user')

@section('content')

<div class="container my-5">
    <h2 class="text-center mb-4">Daftar Berita</h2>

    <div class="row">
        @foreach($news as $item)
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100">

                @if($item->image)
                    <img src="{{ asset('storage/'.$item->image) }}" class="card-img-top" alt="Berita">
                @endif

                <div class="card-body">
                    <h5 class="card-title">{{ $item->title }}</h5>
                    <p>{{ Str::limit($item->content, 120) }}</p>

                    <a href="{{ route('public.berita.show', $item->id) }}" 
                       class="btn btn-primary btn-sm">Baca Selengkapnya</a>
                </div>

            </div>
        </div>
        @endforeach
    </div>

</div>

@endsection