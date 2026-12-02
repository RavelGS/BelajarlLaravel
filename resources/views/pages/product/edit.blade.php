@extends('layouts.master')
@section('content')
    <h1>Edit Produk</h1>
    <form method="POST" novalidate
        action="{{ route('product.update', $produk->id_product) }}">
        @csrf
        @method('PUT')
        @include('pages.product.fields')
        <button class="btn btn-primary">Update Data</button>
        <a href="{{ route('product.index') }}">Kembali</a>
    </form>
@endsection
