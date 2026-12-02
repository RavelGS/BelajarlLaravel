<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(): View
    {
        $data_produk = Product::orderByDesc('id_product')->paginate(10);
        return view('pages.product.show', compact('data_produk'));
    }

    public function addProduct(): View
    {
        return view('pages.product.addProduct', [
            'produk' => new Product(),
            'kategori' => DB::table('category_product')->orderBy('category_name')->get(),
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
}
