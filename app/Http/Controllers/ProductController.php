<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $data_produk = Product::orderByDesc('id_product')->get();

        return view('pages.product.show', ['data_produk' => $data_produk]);
    }

    public function addProduct(): View
    {
        return view('pages.product.addProduct');
    }
}
