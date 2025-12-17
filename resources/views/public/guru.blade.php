@extends('layouts.user')

@section('content')
<div class="container my-5">
    <h2 class="text-center mb-4">Daftar Guru</h2>

    <div class="row">
        @foreach($teachers as $g)
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100 text-center p-3">

                {{-- FOTO GURU --}}
                @if($g->photo)
                  <img src="{{ asset('storage/'.$g->photo) }}" 
                    class="rounded-circle mb-3" width="120" height="120">
                @else
                  <img src="https://via.placeholder.com/120" 
                  class="rounded-circle mb-3">
                @endif

                <h5 class="fw-bold">{{ $g->name }}</h5>
                <p class="text-muted">{{ $g->position }}</p>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection