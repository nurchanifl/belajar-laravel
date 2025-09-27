<?php

namespace App\Http\Controllers;

use App\Models\TentangDesa;
use Illuminate\Http\Request;

class TentangDesaController extends Controller
{
    public function show()
    {
        $tentang = TentangDesa::latest('updated_at')->first();
        return view('dashboard.tentang_desa.show', compact('tentang'));
    }

    public function edit()
    {
        $tentang = TentangDesa::latest('updated_at')->first();
        return view('dashboard.tentang_desa.edit', compact('tentang'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'judul'     => ['required','string','max:150'],
            'deskripsi' => ['nullable','string','max:5000'],
            'gambar'    => ['nullable','image','max:5120'],
        ]);

        $model = TentangDesa::first() ?? new TentangDesa();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('tentang', 'public');
        }

        $model->fill($data)->save();

        return redirect()->route('dashboard.tentang.show')->with('success','Profil desa diperbarui.');
    }
    public function showPublic()
    {
        $tentang = \App\Models\TentangDesa::latest('updated_at')->first();
        return view('tentang_desa', compact('tentang'));
    }
}