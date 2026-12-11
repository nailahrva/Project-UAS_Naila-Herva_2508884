@extends('admin.maindesain')

@section('kelola_produk')
<div class="page-header">
    <div class="container-fluid">
        <h2 class="h5 no-margin-bottom">Tambah Produk</h2>
    </div>
</div>

<div class="container-fluid">
    <form action="{{ route('admin.simpanproduk') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Nama Produk</label>
        <input type="text" name="nama_produk" class="form-control mb-3" placeholder="Masukkan nama produk" required>

        <label>Harga</label>
        <input type="number" name="harga" class="form-control mb-3" placeholder="Contoh: 150000" required>

        <label>Stok</label>
        <input type="number" name="stok" class="form-control mb-3" placeholder="Contoh: 10" required>

        <label>Gambar Produk</label>
        <input type="file" name="gambar" class="form-control mb-3" accept="image/*">

        <button type="submit" class="btn btn-primary">Simpan Produk</button>
        <a href="{{ route('admin.kelolaproduk') }}" class="btn btn-secondary">Kembali</a>

    </form>
</div>
@endsection