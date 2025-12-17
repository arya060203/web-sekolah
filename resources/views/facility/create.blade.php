@extends('layouts.admin')

@section('main-content')
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Tambah Fasilitas</h1>

    <div class="card shadow">
        <div class="card-body">
            <form action="{{ route('facility.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label>Nama Fasilitas</label>
                    <input type="text" name="nama" class="form-control">
                </div>

                <div class="form-group mt-3">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control"></textarea>
                </div>

                <div class="form-group mt-3">
                    <label>Foto</label>
                    <input type="file" name="foto" class="form-control">
                </div>

                <button class="btn btn-primary mt-4">Simpan</button>
            </form>
        </div>
    </div>

</div>
@endsection