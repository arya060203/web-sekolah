@extends('layouts.admin')

@section('main-content')
<div class="container-fluid">

    <!-- Judul Halaman -->
    <h1 class="h3 mb-4 text-gray-800">Visi, Misi, dan Tujuan</h1>

    <!-- Notifikasi -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Card Form -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Isi Data</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('visi_misi_tujuan.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label><strong>Visi</strong></label>
                    <textarea name="visi" class="form-control" rows="3">{{ old('visi', $data->visi ?? '') }}</textarea>
                </div>

                <div class="form-group mt-3">
                    <label><strong>Misi</strong></label>
                    <textarea name="misi" class="form-control" rows="5">{{ old('misi', $data->misi ?? '') }}</textarea>
                </div>

                <div class="form-group mt-3">
                    <label><strong>Tujuan</strong></label>
                    <textarea name="tujuan" class="form-control" rows="5">{{ old('tujuan', $data->tujuan ?? '') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary mt-4">Simpan</button>
            </form>
        </div>
    </div>

    <!-- Preview Hasil -->
    @if($data)
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-success">Preview</h6>
        </div>
        <div class="card-body">
            <p><strong>Visi:</strong> {{ $data->visi }}</p>
            <p><strong>Misi:</strong><br>{!! nl2br(e($data->misi)) !!}</p>
            <p><strong>Tujuan:</strong><br>{!! nl2br(e($data->tujuan)) !!}</p>
        </div>
    </div>
    @endif

</div>
@endsection