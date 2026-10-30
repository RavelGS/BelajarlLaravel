<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Menampilkan halaman daftar produk
    public function getProduct()
    {
        $data = [
            'sName'    => 'Toko Modar Jaya Abadi Putra',
            'sAddress' => 'Jl. Kertanegara No. 4, RT.6/RW.1',
            'sStatus'  => '-1 Balls',
        ];

        return view('pages.product', $data);
    }

    // Menampilkan halaman tambah produk
    public function addProduct()
    {
        return view('pages.addProduct');
    }
}
