<?php

namespace App\Http\Controllers;

use App\Models\CategoryProduct;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(): View
    {
        $data_produk = Product::orderByDesc('id_product')->paginate(10);
        return view('pages.product.show', [
            'data_produk' => $data_produk,
            'toko' => [
                'nama' => 'Everything Cemani',
                'alamat' => 'Jl. Amba, Ngawi Timur',
                'status' => 'Single',
            ],
        ]);
    }

    public function addProduct(): View
    {
        return view('pages.product.addProduct', [
            'produk' => new Product(),
            'kategori' => CategoryProduct::orderBy('category_name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules(), $this->messages());
        Product::create($data);

        return redirect()->route('product.index')
            ->with('message', 'Data Berhasil Ditambahkan');
    }

    /** @return array<string, string> */
    private function rules(): array
    {
        return [
            'name_product' => 'required|string|min:4|max:20',
            'stock_product' => 'required|integer|min:0|max:2147483647',
            'price_product' => 'required|integer|min:0|max:2147483647',
            'desc_product' => 'required|string',
            'id_category' => 'required|integer|exists:category_product,id_category',
        ];
    }

    /** @return array<string, string> */
    private function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'name_product.min' => 'Nama produk minimal 4 karakter.',
            'name_product.max' => 'Nama produk maksimal 20 karakter.',
            'integer' => ':attribute harus berupa angka bulat.',
            'min' => ':attribute tidak boleh kurang dari 0.',
            'id_category.exists' => 'Kategori yang dipilih tidak tersedia.',
        ];
    }

    public function show(string $id): View
    {
        return view('pages.product.detail', [
            'produk' => Product::findOrFail($id),
        ]);
    }

    public function edit(string $id): View
    {
        return view('pages.product.edit', [
            'produk' => Product::findOrFail($id),
            'kategori' => CategoryProduct::orderBy('category_name')->get(),
        ]);
    }

    public function update(string $id, Request $request): RedirectResponse
    {
        $produk = Product::findOrFail($id);
        $data = $request->validate($this->rules(), $this->messages());
        $produk->update($data);

        return redirect()->route('product.index')
            ->with('message', 'Data Berhasil Diupdate');
    }

    public function destroy(string $id): RedirectResponse
    {
        Product::findOrFail($id)->delete();

        return redirect()->route('product.index')
            ->with('message', 'Data Berhasil Dihapus');
    }
}
