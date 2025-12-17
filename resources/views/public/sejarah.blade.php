@extends('layouts.user')

@section('content')
<div class="container my-5">
    <h2 class="text-center mb-4">Sejarah Sekolah</h2>

    <div class="card shadow-sm p-4">
        {!! $data->isi !!}
    </div>
</div>
@endsection