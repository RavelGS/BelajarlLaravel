@php
    $kolom = [
        'name_product' => 'Nama Produk',
        'stock_product' => 'Stok Produk',
        'price_product' => 'Harga Produk',
    ];
@endphp

@foreach ($kolom as $namaKolom => $label)
    <div class="mb-3">
        <label for="{{ $namaKolom }}" class="form-label">{{ $label }}</label>
        <input id="{{ $namaKolom }}" name="{{ $namaKolom }}" type="text"
            class="form-control @error($namaKolom) is-invalid @enderror"
            value="{{ old($namaKolom, $produk->$namaKolom) }}">
        @error($namaKolom)
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
@endforeach

<div class="mb-3">
    <label for="desc_product" class="form-label">Deskripsi Produk</label>
    <textarea id="desc_product" name="desc_product" rows="3"
        class="form-control @error('desc_product') is-invalid @enderror"
        >{{ old('desc_product', $produk->desc_product) }}</textarea>
    @error('desc_product')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="id_category" class="form-label">Kategori</label>
    <select id="id_category" name="id_category"
        class="form-select @error('id_category') is-invalid @enderror">
        <option value="">Pilih kategori</option>
        @foreach ($kategori as $item)
            <option value="{{ $item->id_category }}"
                @selected((string) old('id_category', $produk->id_category)
                    === (string) $item->id_category)>
                {{ $item->category_name }}
            </option>
        @endforeach
    </select>
    @error('id_category')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
