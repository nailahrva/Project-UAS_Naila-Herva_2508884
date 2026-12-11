@extends('admin.maindesain')

@section('kelola_produk')
<div class="page-header">
    <div class="container-fluid">
        <h2 class="h5 no-margin-bottom">Kelola Produk</h2>
    </div>
</div>

<div class="container-fluid">
<a href="{{route('admin.tambahproduk')}}" class="btn btn-primary mb-3">+ Tambah Produk</a>


<table class="table table-dark">
    <thead>
        <tr>
            <th>Gambar</th>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($products as $item)
        <tr>
            <td>
                <img src="{{ asset('products/' . $item->gambar) }}" width="70" class="rounded">.
            </td>
            <td>{{ $item->nama_produk }}</td>
            <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
            <td>{{ $item->stok }}</td>
            <td>
                <a href="{{route('admin.editproduk', $item->id)}}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('admin.hapusproduk', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center">Belum ada data produk</td>
            </tr>
        @endforelse
    </tbody>
</table>
</div>
@endsection