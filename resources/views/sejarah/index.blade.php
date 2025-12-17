@extends('layouts.admin')

@section('main-content')
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Sejarah Singkat Sekolah</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header">
            <h6 class="m-0 font-weight-bold text-primary">Form Sejarah</h6>
        </div>

        <div class="card-body">
            <form action="{{ route('sejarah.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label><strong>Isi Sejarah</strong></label>
                    <textarea name="isi" class="form-control" rows="8">{{ old('isi', $data->isi ?? '') }}</textarea>
                </div>

                <button class="btn btn-primary mt-3">Simpan</button>
            </form>
        </div>
    </div>

</div>
@endsection