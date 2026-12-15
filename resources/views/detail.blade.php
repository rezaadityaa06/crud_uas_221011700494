@extends('layouts.public')

@section('content')
<div class="container py-5">
    <div class="card shadow-sm border-0">
        <div class="row g-0">
            <div class="col-md-6">
                <img src="{{ route('gambar', $campaign->id) }}" class="img-fluid w-100 h-100" style="object-fit: cover;">
            </div>
            <div class="col-md-6">
                <div class="card-body p-4">
                    <span class="badge bg-primary mb-2">{{ $campaign->platform }}</span>
                    <h3>{{ $campaign->nama_produk }}</h3>
                    <table class="table mt-3">
                        <tr><th>ID Campaign</th><td>{{ $campaign->id_campaign }}</td></tr>
                        <tr><th>Nama Produk</th><td>{{ $campaign->nama_produk }}</td></tr>
                        <tr><th>Platform</th><td>{{ $campaign->platform }}</td></tr>
                        <tr><th>Durasi</th><td>{{ $campaign->durasi }} hari</td></tr>
                        <tr><th>Biaya</th><td class="fw-bold text-success">Rp {{ number_format($campaign->biaya, 0, ',', '.') }}</td></tr>
                    </table>
                    <a href="/" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
