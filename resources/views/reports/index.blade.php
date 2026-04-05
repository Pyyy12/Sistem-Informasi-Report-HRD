@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card p-3 shadow-sm">
            <h5>Upload Laporan {{ ucfirst($type) }}</h5>
            <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="type" value="{{ $type }}">
                <div class="mb-3">
                    <label>Judul Laporan</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Tanggal</label>
                    <input type="date" name="report_date" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>File (PDF/Excel)</label>
                    <input type="file" name="file" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Backup Sekarang</button>
            </form>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card p-3 shadow-sm">
            <h5>Daftar Backup: {{ ucfirst($type) }}</h5>
            <table class="table">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reports as $r)
                    <tr>
                        <td>{{ $r->title }}</td>
                        <td>{{ $r->report_date }}</td>
                        <td><a href="{{ asset('storage/'.$r->file_path) }}" class="btn btn-sm btn-success">Download</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection