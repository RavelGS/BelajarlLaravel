@extends('layouts.master')
@section('content')
    <h1>Tambah Produk</h1>
    <form method="POST" action="{{ route('product.store') }}" novalidate>
        @csrf
        @include('pages.product.fields')
        <button class="btn btn-primary">Simpan Data</button>
        <a href="{{ route('product.index') }}">Kembali</a>
    </form>
@endsection
