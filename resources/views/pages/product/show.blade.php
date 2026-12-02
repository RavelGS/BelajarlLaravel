@extends('layouts.master')
@section('content')
    <h1>Daftar Produk Kami</h1>
    <a href="{{ route('product.create') }}" class="btn btn-primary mb-3">
        Tambah Data
    </a>
    @if (session('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif
    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead>
                <tr>
                    <th>No</th><th>Nama Produk</th><th>Stok</th>
                    <th>Harga</th><th>Deskripsi</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data_produk as $item)
                    <tr>
                        <th>{{ $data_produk->firstItem() + $loop->index }}</th>
                        <td>{{ $item->name_product }}</td>
                        <td>{{ $item->stock_product }}</td>
                        <td>Rp. {{ number_format($item->price_product, 0, ',', '.') }}</td>
                        <td>{{ $item->desc_product }}</td>
                        <td class="text-nowrap">
                            <button type="button" class="btn btn-danger" disabled>Hapus</button>
                            <button type="button" class="btn btn-warning" disabled>Edit</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">Belum ada produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <p>Halaman {{ $data_produk->currentPage() }} |
        Jumlah Data {{ $data_produk->total() }} |
        Data Per Halaman {{ $data_produk->perPage() }}</p>
    {{ $data_produk->links('pagination::bootstrap-5') }}
@endsection
