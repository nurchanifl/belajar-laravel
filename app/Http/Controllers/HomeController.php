<?php

namespace App\Http\Controllers;

use App\Models\TentangDesa;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil data Tentang Desa (1 record)
        $tentang = TentangDesa::latest('updated_at')->first();

        return view('home', compact('tentang'));
    }
}