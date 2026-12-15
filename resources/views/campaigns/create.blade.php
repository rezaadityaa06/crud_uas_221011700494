@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header"><h5 class="mb-0">Tambah Data Campaign</h5></div>
    <div class="card-body">
        <form action="{{ route('campaigns.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label>ID Campaign</label>
                <input type="text" name="id_campaign" class="form-control @error('id_campaign') is-invalid @enderror" value="{{ old('id_campaign') }}" placeholder="contoh: CMP-009">
                @error('id_campaign') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label>Gambar</label>
                <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror">
                @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label>Nama Produk</label>
                <input type="text" name="nama_produk" class="form-control @error('nama_produk') is-invalid @enderror" value="{{ old('nama_produk') }}">
                @error('nama_produk') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label>Platform</label>
                <select name="platform" class="form-select @error('platform') is-invalid @enderror">
                    <option value="">-- Pilih Platform --</option>
                    @foreach (['Instagram', 'Facebook', 'TikTok', 'YouTube', 'Google Ads', 'Shopee Ads'] as $p)
                        <option value="{{ $p }}" {{ old('platform') == $p ? 'selected' : '' }}>{{ $p }}</option>
                    @endforeach
                </select>
                @error('platform') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label>Durasi (hari)</label>
                <input type="number" name="durasi" class="form-control @error('durasi') is-invalid @enderror" value="{{ old('durasi') }}">
                @error('durasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label>Biaya (Rp)</label>
                <input type="number" name="biaya" class="form-control @error('biaya') is-invalid @enderror" value="{{ old('biaya') }}">
                @error('biaya') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('campaigns.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
