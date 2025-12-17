@extends('layouts.user')

@section('content')
<div class="container my-5">
    <h2 class="text-center mb-4">Kontak Sekolah</h2>

    <div class="card shadow-sm p-4">
        <p><strong>Alamat:</strong> {{ $data->alamat }}</p>
        <p><strong>Email:</strong> {{ $data->email }}</p>
        <p><strong>Telepon:</strong> {{ $data->telepon }}</p>
        <p><strong>Maps:</strong></p>
        {!! $data->maps !!}
    </div>
</div>
@endsection