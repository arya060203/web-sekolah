@extends('layouts.user')

@section('content')
<div class="container my-5 text-center">
    <h2 class="mb-4">Motto Sekolah</h2>

    <blockquote class="blockquote">
        <p class="mb-0">{{ $data->isi }}</p>
        <footer class="blockquote-footer mt-2">{{ $data->judul }}</footer>
    </blockquote>
</div>
@endsection