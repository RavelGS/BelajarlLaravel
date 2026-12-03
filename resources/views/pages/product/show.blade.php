@extends('layouts.master')
@section('content')
    <h1>Daftar produk kami</h1>
    <hr>

    <a href="{{ route('product.create') }}" class="btn btn-primary mb-3">
        Tambah Data
    </a>
    @if (session('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif
    <div class="card">
        <div class="card-header">Produk Kami</div>
        <div class="alert alert-primary rounded-0 mb-0">
            <div><strong>Nama Toko :</strong> {{ $toko['nama'] }}</div>
            <div><strong>Alamat Toko :</strong> {{ $toko['alamat'] }}</div>
            <div><strong>Status Toko :</strong> {{ $toko['status'] }}</div>
        </div>
        <div class="card-body">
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
                                    <a class="btn btn-info"
                                        href="{{ route('product.show', $item->id_product) }}">Detail</a>
                                    <a class="btn btn-warning"
                                        href="{{ route('product.edit', $item->id_product) }}">Edit</a>
                                    <button type="button" class="btn btn-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#hapus-{{ $item->id_product }}">Hapus</button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6">Belum ada produk.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @include('layouts.ringkasan-paginasi', ['paginator' => $data_produk])
        </div>
    </div>

    @foreach ($data_produk as $item)
        @include('pages.product.deleteModal', ['item' => $item])
    @endforeach
@endsection
