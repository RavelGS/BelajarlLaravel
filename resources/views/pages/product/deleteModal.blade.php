<div class="modal fade" id="hapus-{{ $item->id_product }}" tabindex="-1"
    aria-labelledby="judul-hapus-{{ $item->id_product }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="judul-hapus-{{ $item->id_product }}">
                    KONFIRMASI ULANG !!!
                </h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Tutup"></button>
            </div>
            <div class="modal-body">Hapus produk {{ $item->name_product }}?</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary"
                    data-bs-dismiss="modal">Batal</button>
                <form method="POST"
                    action="{{ route('product.destroy', $item->id_product) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
