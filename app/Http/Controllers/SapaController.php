<?php

namespace App\Http\Controllers;

class SapaController extends Controller
{
    public function index()
    {
        $nama = 'Ravelio G.S.';

        return view('pages.sapa', [
            'nama' => $nama,
        ]);
    }
}
