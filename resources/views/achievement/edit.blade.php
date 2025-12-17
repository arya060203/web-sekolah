@extends('layouts.admin')

@section('main-content')
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Edit Prestasi</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow">
        <div class="card-body">

            <form action="{{ route('achievement.update', $achievement->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Judul -->
                <div class="form-group">
                    <label><strong>Judul Prestasi</strong></label>
                    <input 
                        type="text" 
                        name="judul" 
                        class="form-control"
                        value="{{ old('judul', $achievement->judul) }}"
                        required
                    >
                </div>

                <!-- Kategori -->
                <div class="form-group mt-3">
                    <label><strong>Kategori</strong></label>
                    <select name="kategori" class="form-control" required>
                        <option value="siswa" {{ $achievement->kategori == 'siswa' ? 'selected' : '' }}>Prestasi Siswa</option>
                        <option value="sekolah" {{ $achievement->kategori == 'sekolah' ? 'selected' : '' }}>Prestasi Sekolah</option>
                    </select>
                </div>

                <!-- Tingkat -->
                <div class="form-group mt-3">
                    <label><strong>Tingkat</strong></label>
                    <input 
                        type="text" 
                        name="tingkat" 
                        class="form-control"
                        value="{{ old('tingkat', $achievement->tingkat) }}"
                    >
                </div>

                <!-- Tahun -->
                <div class="form-group mt-3">
                    <label><strong>Tahun</strong></label>
                    <input 
                        type="text" 
                        name="tahun" 
                        class="form-control"
                        value="{{ old('tahun', $achievement->tahun) }}"
                    >
                </div>

                <!-- Deskripsi -->
                <div class="form-group mt-3">
                    <label><strong>Deskripsi</strong></label>
                    <textarea 
                        name="deskripsi" 
                        class="form-control"
                        rows="4"
                    >{{ old('deskripsi', $achievement->deskripsi) }}</textarea>
                </div>

                <!-- Foto -->
                <div class="form-group mt-3">
                    <label><strong>Foto</strong></label><br>

                    @if($achievement->foto)
                        <div class="mb-2">
                            <img 
                                src="{{ asset('storage/'.$achievement->foto) }}" 
                                width="150" 
                                class="img-thumbnail"
                            >
                        </div>
                    @endif

                    <input type="file" name="foto" class="form-control">
                    <small class="text-muted">Biarkan kosong jika tidak ingin mengganti foto.</small>
                </div>

                <button class="btn btn-primary mt-4">Update</button>
            </form>

        </div>
    </div>

</div>
@endsection