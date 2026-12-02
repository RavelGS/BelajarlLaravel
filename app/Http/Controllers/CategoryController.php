<?php

namespace App\Http\Controllers;

use App\Models\CategoryProduct;
use Illuminate\Contracts\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $kategori = CategoryProduct::orderBy('id_category')->paginate(5);
        return view('pages.category.show', compact('kategori'));
    }
}
