@extends('layouts.admin')

@section('main-content')
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Tambah Prestasi</h1>

    <div class="card shadow">
        <div class="card-body">
            <form action="{{ route('achievement.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label>Judul Prestasi</label>
                    <input type="text" name="judul" class="form-control">
                </div>

                <div class="form-group mt-3">
                    <label>Kategori</label>
                    <select name="kategori" class="form-control">
                        <option value="siswa">Prestasi Siswa</option>
                        <option value="sekolah">Prestasi Sekolah</option>
                    </select>
                </div>

                <div class="form-group mt-3">
                    <label>Tingkat</label>
                    <input type="text" name="tingkat" class="form-control">
                </div>

                <div class="form-group mt-3">
                    <label>Tahun</label>
                    <input type="text" name="tahun" class="form-control">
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