<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class ProdukController extends Controller
{
    // TAMPIL DATA
    public function index()
    {
        $data = Produk::all();

        return view('produk.produk', compact('data'));
    }

    // FORM TAMBAH
    public function create()
    {
        return view('produk.tambah_produk');
    }

    // SIMPAN DATA
    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required',
            'stok' => 'required',
            'deskripsi' => 'required'
        ],[
            'nama_produk.required' => 'Nama produk wajib diisi',
            'harga.required' => 'Harga wajib diisi',
            'stok.required' => 'Stok wajib diisi',
            'deskripsi.required' => 'Deskripsi wajib diisi'
        ]);

        Produk::create([
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'deskripsi' => $request->deskripsi
        ]);

        return redirect('/produk');
    }

    // FORM EDIT
    public function edit($id)
    {
        $data = Produk::find($id);

        return view('produk.edit_produk', compact('data'));
    }

    // UPDATE DATA
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required',
            'stok' => 'required',
            'deskripsi' => 'required'
        ],[
            'nama_produk.required' => 'Nama produk wajib diisi',
            'harga.required' => 'Harga wajib diisi',
            'stok.required' => 'Stok wajib diisi',
            'deskripsi.required' => 'Deskripsi wajib diisi'
        ]);

        $data = Produk::find($id);

        $data->update([
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'deskripsi' => $request->deskripsi
        ]);

        return redirect('/produk');
    }

    // HAPUS DATA
    public function delete($id)
    {
        $data = Produk::find($id);

        $data->delete();

        return redirect('/produk');
    }
}