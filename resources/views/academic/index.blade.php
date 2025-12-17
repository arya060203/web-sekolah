@extends('layouts.admin')

@section('main-content')
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Data Akademik</h1>

    <a href="{{ route('academic.create') }}" class="btn btn-primary mb-3">Tambah Data Akademik</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow">
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Tahun Ajaran</th>
                        <th>File</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $item)
                    <tr>
                        <td>{{ $item->judul }}</td>
                        <td>{{ $item->tahun_ajaran }}</td>
                        <td>
                            @if($item->file)
                                <a href="{{ asset('storage/'.$item->file) }}" target="_blank">Lihat File</a>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('academic.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('academic.destroy', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection