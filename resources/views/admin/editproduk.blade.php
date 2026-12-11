@extends('admin.maindesain')

@section('kelola_produk')
<div class="page-header">
    <div class="container-fluid">
        <h2 class="h5 no-margin-bottom">Edit Produk</h2>
    </div>
</div>

<div class="container-fluid">
    <form action="{{ route('admin.updateproduk', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <label>Nama Produk</label>
        <input type="text" name="nama_produk" value="{{ old('nama_produk', $product->nama_produk) }}" class="form-control mb-3" required>
        @error('nama_produk') <small class="text-danger d-block mb-2">{{ $message }}</small> @enderror

        <label>Harga</label>
        <input type="number" name="harga" value="{{ old('harga', $product->harga) }}" class="form-control mb-3" required>
        @error('harga') <small class="text-danger d-block mb-2">{{ $message }}</small> @enderror

        <label>Stok</label>
        <input type="number" name="stok" value="{{ old('stok', $product->stok) }}" class="form-control mb-3" required>
        @error('stok') <small class="text-danger d-block mb-2">{{ $message }}</small> @enderror

        <label>Gambar Produk (Kosongkan jika tidak ingin mengganti)</label>
        @if ($product->gambar)
            <img src="{{ asset('products/' . $product->gambar) }}" width="80" class="mb-2 d-block rounded">
        @endif
        <input type="file" name="gambar" class="form-control mb-3" accept="image/*">
        @error('gambar') <small class="text-danger d-block mb-2">{{ $message }}</small> @enderror

        <button type="submit" class="btn btn-primary">Update Produk</button>
        <a href="{{ route('admin.kelolaproduk') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection