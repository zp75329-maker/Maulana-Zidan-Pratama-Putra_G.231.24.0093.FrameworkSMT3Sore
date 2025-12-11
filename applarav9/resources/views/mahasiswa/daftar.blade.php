@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <nav class="navbar navbar-expand navbar-dark bg-dark mb-4">
        <a class="navbar-brand" href="#">.: SIMA :.</a>
        <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('progdi.index') }}">Data Progdi</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('pribadi.index') }}">Data Pribadi</a></li>
            <li class="nav-item"><a class="nav-link active" href="{{ route('mahasiswa.index') }}">Data Mahasiswa</a></li>
        </ul>
    </nav>

    <h2>Daftar Ulang Mahasiswa Baru</h2>
    <hr>

    @if(session('status'))
        <div class="alert alert-success mb-1 mt-1">{{ session('status') }}</div>
    @endif

    <form action="{{ route('mahasiswa.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="id_pri" value="{{ $pribadi->id }}">

        <div class="row mb-3">
            <div class="col-md-6">
                <div class="form-group">
                    <strong>Program Studi</strong>
                    <select name="id_pro" class="custom-select" required>
                        <option value="">-- Pilih Program Studi --</option>
                        @foreach($progdi as $pro)
                            <option value="{{ $pro->id_progdi }}">{{ $pro->nm_progdi }} / {{ $pro->nm_fakultas }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <strong>NIM</strong>
                    <input type="text" name="nim" class="form-control" placeholder="Nomor Induk Mahasiswa" required>
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <div class="form-group">
                    <strong>NIK:</strong>
                    <input type="text" class="form-control" value="{{ $pribadi->nik }}" disabled>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <strong>Nama Mahasiswa:</strong>
                    <input type="text" class="form-control" value="{{ $pribadi->nama_mahasiswa }}" disabled>
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <div class="form-group">
                    <strong>Tempat Lahir:</strong>
                    <input type="text" class="form-control" value="{{ $pribadi->tempat_lahir }}" disabled>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <strong>Tanggal Lahir:</strong>
                    <input type="date" class="form-control" value="{{ $pribadi->tanggal_lahir }}" disabled>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Daftar</button>
        <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
