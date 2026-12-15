@extends('layouts.public')
 
@section('content')
<div class="bg-primary text-white py-5 mb-4" style="background: linear-gradient(135deg, #0d6efd, #6f42c1) !important;">
    <div class="container text-center">
        <h1 class="fw-bold">Data Campaign Iklan</h1>
        <p class="lead">Daftar campaign iklan produk di berbagai platform digital</p>
        <span class="badge bg-light text-primary fs-6">{{ $campaigns->count() }} Campaign</span>
    </div>
</div>
 
<div class="container">
    <div class="row">
        @forelse ($campaigns as $item)
            <div class="col-md-4 mb-4">
                <a href="{{ route('detail', $item->id) }}" class="text-decoration-none text-dark">
                <div class="card h-100 shadow-sm border-0">
                    <img src="{{ route('gambar', $item->id) }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <span class="badge bg-primary mb-2">{{ $item->platform }}</span>
                        <h5 class="card-title">{{ $item->nama_produk }}</h5>
                        <p class="text-muted mb-1">ID: {{ $item->id_campaign }}</p>
                        <p class="mb-1"><i class="bi bi-clock"></i> Durasi: {{ $item->durasi }} hari</p>
                        <p class="fw-bold text-success mb-0">Rp {{ number_format($item->biaya, 0, ',', '.') }}</p>
                    </div>
                </div>
                </a>
            </div>
        @empty
            <p class="text-center text-muted">Belum ada data campaign.</p>
        @endforelse
    </div>
</div>
@endsection
 