@extends('layouts.user')

@section('content')
<div class="container my-5">

    <h2 class="fw-bold mb-3">{{ $ekskul->name }}</h2>

    <p><strong>Deskripsi:</strong></p>
    <p>{{ $ekskul->description }}</p>

    <p><strong>Jadwal:</strong> {{ $ekskul->schedule }}</p>

    <p><strong>Pembina (ID):</strong> {{ $ekskul->teacher_id }}</p>

</div>
@endsection