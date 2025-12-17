@extends('layouts.admin')

@section('main-content')
<h1 class="h3 mb-4 text-gray-800">Edit About</h1>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<form action="{{ route('about.update') }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label>Isi About</label>
        <textarea name="content" class="form-control" rows="6">{{ $data->content ?? '' }}</textarea>
    </div>

    <button type="submit" class="btn btn-primary mt-3">Simpan</button>
</form>
@endsection