@extends('layouts.user')

@section('content')

<div class="container my-5">

    <h2 class="fw-bold mb-3">{{ $news->title }}</h2>

    @if($news->image)
        <img src="{{ asset('storage/'.$news->image) }}" class="img-fluid mb-4">
    @endif

    <p class="text-muted">Tanggal: {{ $news->date }}</p>

    <div>
        {!! nl2br(e($news->content)) !!}
    </div>

</div>

@endsection