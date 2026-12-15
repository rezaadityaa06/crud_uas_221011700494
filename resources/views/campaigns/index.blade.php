@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Data Campaign Iklan</h5>
        <div>
            <a href="{{ route('campaigns.pdf') }}" class="btn btn-danger btn-sm"><i class="bi bi-file-pdf"></i> Export PDF</a>
            <a href="{{ route('campaigns.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus"></i> Tambah Data</a>
        </div>
    </div>
    <div class="card-body">
        <table id="tabel" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Campaign</th>
                    <th>Gambar</th>
                    <th>Nama Produk</th>
                    <th>Platform</th>
                    <th>Durasi</th>
                    <th>Biaya</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($campaigns as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->id_campaign }}</td>
                    <td><img src="{{ route('gambar', $item->id) }}" width="80"></td>
                    <td>{{ $item->nama_produk }}</td>
                    <td>{{ $item->platform }}</td>
                    <td>{{ $item->durasi }} hari</td>
                    <td>Rp {{ number_format($item->biaya, 0, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('campaigns.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('campaigns.destroy', $item->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('script')
<script>
    $(document).ready(function () {
        $('#tabel').DataTable();
    });
</script>
@endsection
