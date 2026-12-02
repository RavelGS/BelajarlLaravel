@extends('layouts.master')
@section('content')
    <h1>Detail Produk</h1>
    <dl>
        <dt>Nama Produk</dt><dd>{{ $produk->name_product }}</dd>
        <dt>Stok</dt><dd>{{ $produk->stock_product }}</dd>
        <dt>Harga</dt>
        <dd>Rp. {{ number_format($produk->price_product, 0, ',', '.') }}</dd>
        <dt>Deskripsi</dt><dd>{{ $produk->desc_product }}</dd>
    </dl>
    <a href="{{ route('product.index') }}">Kembali</a>
@endsection
