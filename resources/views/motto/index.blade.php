@extends('layouts.admin')

@section('main-content')
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Motto Sekolah</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header">
            <h6 class="m-0 font-weight-bold text-primary">Form Motto</h6>
        </div>

        <div class="card-body">
            <form action="{{ route('motto.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label><strong>Judul Motto</strong></label>
                    <input type="text" name="judul" class="form-control"
                        value="{{ old('judul', $data->judul ?? '') }}">
                </div>

                <div class="form-group mt-3">
                    <label><strong>Isi Motto</strong></label>
                    <textarea name="isi" class="form-control" rows="4">{{ old('isi', $data->isi ?? '') }}</textarea>
                </div>

                <button class="btn btn-primary mt-4">Simpan</button>
            </form>
        </div>
    </div>

</div>
@endsection