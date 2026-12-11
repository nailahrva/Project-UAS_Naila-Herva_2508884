@extends('admin.maindesain')

@section('kelola_produk')
<div class="page-header">
    <div class="container-fluid">
        <h2 class="h5 no-margin-bottom">Daftar Pesanan Masuk</h2>
    </div>
</div>

<div class="container-fluid">

<table class="table table-dark">
    <thead> 
        <tr>
            <th>No</th>
            <th>Nama Pemesan</th>
            <th>Produk</th>
            <th>Jumlah</th>
            <th>Total</th>
            <th>Status</th>
            <th>Aksi</th>
           
        </tr>
    </thead>
    <tbody>
        @forelse ($orders as $order)
        <tr>
            <td>{{ $loop->iteration}}</td>
            <td>{{ $order->user->name }}</td>
            <td>{{ $order->product->nama_produk }} </td>
            <td>{{ $order->jumlah }}</td>
            <td>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
            <td>
                @if($order->status == 'Selesai')
                    <span class="badge badge-success">Selesai</span>
                @else
                    <span class="badge badge-warning">Belum Selesai</span>
                @endif
            </td>
            <td>
                <form action="{{ route('admin.updatestatus', $order->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm {{ $order->status == 'Selesai' ? 'btn-secondary' : 'btn-success' }}">
                        {{ $order->status == 'Selesai' ? 'Batal Selesai' : 'Tandai Selesai' }}
                    </button>
                </form>
            </td>
        </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center">Belum ada pesanan masuk</td>
            </tr>
        @endforelse
    </tbody>
</table>
</div>
@endsection