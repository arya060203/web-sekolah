@extends('layouts.admin')

@section('main-content')
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Edit Fasilitas</h1>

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

            <form action="{{ route('facility.update', $facility->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Nama -->
                <div class="form-group">
                    <label><strong>Nama Fasilitas</strong></label>
                    <input 
                        type="text" 
                        name="nama" 
                        class="form-control" 
                        value="{{ old('nama', $facility->nama) }}"
                        required
                    >
                </div>

                <!-- Deskripsi -->
                <div class="form-group mt-3">
                    <label><strong>Deskripsi</strong></label>
                    <textarea 
                        name="deskripsi" 
                        class="form-control" 
                        rows="4"
                    >{{ old('deskripsi', $facility->deskripsi) }}</textarea>
                </div>

                <!-- Foto -->
                <div class="form-group mt-3">
                    <label><strong>Foto</strong></label><br>

                    @if($facility->foto)
                        <div class="mb-2">
                            <img 
                                src="{{ asset('storage/'.$facility->foto) }}" 
                                width="150" 
                                class="img-thumbnail"
                            >
                        </div>
                    @endif

                    <input 
                        type="file" 
                        name="foto" 
                        class="form-control"
                    >
                    <small class="text-muted">Biarkan kosong jika tidak ingin mengganti foto.</small>
                </div>

                <button class="btn btn-primary mt-4">Update</button>
            </form>

        </div>
    </div>

</div>
@endsection