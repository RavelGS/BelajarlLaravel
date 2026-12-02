@extends('layouts.master')
@section('content')
    <h1>Daftar Kategori</h1>
    <table class="table table-bordered table-striped">
        <thead>
            <tr><th>No</th><th>Nama Kategori</th><th>Deskripsi</th></tr>
        </thead>
        <tbody>
            @forelse ($kategori as $item)
                <tr>
                    <th>{{ $kategori->firstItem() + $loop->index }}</th>
                    <td>{{ $item->category_name }}</td>
                    <td>{{ $item->description }}</td>
                </tr>
            @empty
                <tr><td colspan="3">Belum ada kategori.</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $kategori->links('pagination::bootstrap-5') }}
@endsection
