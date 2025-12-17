@extends('layouts.admin')

@section('main-content')
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Kontak Sekolah</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header">
            <h6 class="m-0 font-weight-bold text-primary">Form Kontak</h6>
        </div>

        <div class="card-body">
            <form action="{{ route('contact.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Alamat</label>
                    <input type="text" name="alamat" class="form-control"
                        value="{{ old('alamat', $data->alamat ?? '') }}">
                </div>

                <div class="form-group mt-3">
                    <label>Telepon</label>
                    <input type="text" name="telepon" class="form-control"
                        value="{{ old('telepon', $data->telepon ?? '') }}">
                </div>

                <div class="form-group mt-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control"
                        value="{{ old('email', $data->email ?? '') }}">
                </div>

                <div class="form-group mt-3">
                    <label>WhatsApp</label>
                    <input type="text" name="whatsapp" class="form-control"
                        value="{{ old('whatsapp', $data->whatsapp ?? '') }}">
                </div>

                <div class="form-group mt-3">
                    <label>Link Google Maps</label>
                    <input type="text" name="maps" class="form-control"
                        value="{{ old('maps', $data->maps ?? '') }}">
                </div>

                <button class="btn btn-primary mt-4">Simpan</button>
            </form>
        </div>
    </div>

</div>
@endsection