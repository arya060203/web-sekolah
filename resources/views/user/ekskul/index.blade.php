@extends('layouts.user')

@section('content')
<div class="container my-5">
    <h2 class="text-center mb-4">Ekstrakurikuler</h2>

    <div class="row">
        @foreach($ekskul as $item)
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100 p-3">

                <h5 class="fw-bold">{{ $item->name }}</h5>

                <p>{{ $item->description }}</p>

                <p><strong>Jadwal:</strong> {{ $item->schedule }}</p>

                <p><strong>Pembina (ID):</strong> {{ $item->teacher_id }}</p>

                <a href="{{ route('public.ekskul.show', $item->id) }}" 
                   class="btn btn-primary btn-sm mt-2">
                    Lihat Detail
                </a>

            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection