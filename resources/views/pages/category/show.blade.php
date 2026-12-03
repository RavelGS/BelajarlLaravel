@extends('layouts.master')

@section('content')
    <h1>Daftar Kategori</h1>
    <hr>

    <div class="card">
        <div class="card-header">Kategori Kami</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Nama Kategori</th>
                            <th scope="col">Deskripsi</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kategori as $item)
                            <tr>
                                <th scope="row">{{ $kategori->firstItem() + $loop->index }}</th>
                                <td>{{ $item->category_name }}</td>
                                <td>{{ $item->description }}</td>
                                <td class="text-nowrap">
                                    <button type="button" class="btn btn-warning" disabled>Edit</button>
                                    <button type="button" class="btn btn-danger" disabled>Hapus</button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4">Belum ada kategori.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @include('layouts.ringkasan-paginasi', ['paginator' => $kategori])
        </div>
    </div>
@endsection
