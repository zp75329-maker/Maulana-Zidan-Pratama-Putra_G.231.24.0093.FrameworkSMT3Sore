@extends('layouts.app')
@section('content')
<div class="container mt-4">
    <h2>Data Mahasiswa</h2>
    <form class="form mb-3" method="GET" action="{{ route('search') }}">
        <div class="row">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="Cari NIK / Nama / NIM" value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary">Cari</button>
            </div>
        </div>
    </form>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>NIK</th>
                <th>Nama</th>
                <th>Tempat / Tanggal Lahir</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mahasiswa as $index=>$m)
            <tr>
                <td>{{ $mahasiswa->firstItem()+$index }}</td>
                <td>{{ $m->nik }}</td>
                <td>{{ $m->nama_mahasiswa }}</td>
                <td>{{ $m->tempat_lahir }}/{{ $m->tanggal_lahir }}</td>
                <td>
                    @if(empty($m->nim))
                        <span class="badge badge-warning">Belum DU</span>
                    @else
                        <span class="badge badge-success">Sudah Terdaftar</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center">Data kosong</td></tr>
            @endforelse
        </tbody>
    </table>
    {!! $mahasiswa->links() !!}
</div>
@endsection
