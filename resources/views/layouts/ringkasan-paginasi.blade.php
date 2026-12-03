<div>
    <div>Halaman : {{ $paginator->currentPage() }}</div>
    <div>Jumlah Data : {{ $paginator->total() }}</div>
    <div>Data Per Halaman : {{ $paginator->perPage() }}</div>
</div>

@if ($paginator->hasPages())
    <div class="mt-3">
        {{ $paginator->links('pagination::bootstrap-5') }}
    </div>
@endif
