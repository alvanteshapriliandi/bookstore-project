<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        return view('booklovers.index');
    }

    public function daftar()
    {
        return view('booklovers.daftar');
    }

    public function resume(Request $request)
    {
        return view('booklovers.resume', [
            'judul_buku' => $request->judul_buku,
            'ringkasan' => $request->ringkasan,
        ]);
    }
}
