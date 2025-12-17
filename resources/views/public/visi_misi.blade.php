@extends('layouts.user')

@section('content')
<div class="container my-5">
    <h2 class="text-center mb-4">Visi & Misi</h2>

    <div class="card shadow-sm p-4">
        <h4 class="fw-bold">Visi</h4>
        <p>{{ $data->visi }}</p>

        <h4 class="fw-bold mt-4">Misi</h4>
        {!! $data->misi !!}
    </div>
</div>
@endsection