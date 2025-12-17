@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Edit Visi, Misi, dan Tujuan</h1>

    <div class="card shadow mb-4">
        <div class="card-body">

            <form action="{{ route('admin.visi_misi_tujuan.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label><strong>Visi</strong></label>
                    <textarea name="visi" class="form-control" rows="3">{{ old('visi', $data->visi) }}</textarea>
                </div>

                <div class="form-group mt-3">
                    <label><strong>Misi</strong></label>
                    <textarea name="misi" class="form-control" rows="5">{{ old('misi', $data->misi) }}</textarea>
                </div>

                <div class="form-group mt-3">
                    <label><strong>Tujuan</strong></label>
                    <textarea name="tujuan" class="form-control" rows="5">{{ old('tujuan', $data->tujuan) }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary mt-4">Simpan</button>
                <a href="{{ route('admin.visi_misi_tujuan.index') }}" class="btn btn-secondary mt-4">Kembali</a>
            </form>

        </div>
    </div>

</div>
@endsection