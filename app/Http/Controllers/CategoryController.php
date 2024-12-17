<?php

namespace App\Http\Controllers;

use App\Models\Categori;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $categoris = Categori::orderBy('nama_categori', 'ASC')->paginate(20);
        $title = 'Delete Kategori!';
        $text = "Apakah yakin hapus data kategori ?, jika dihapus data produk yang didalamnya akan ikut terhapus.";
        confirmDelete($title, $text);
        return view('pages.categori.index', compact('categoris'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('pages.categori.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate(['nama_categori' => 'required|string']);
        $categori = Categori::create(['nama_categori' => strtoupper($request->nama_categori)]);
        Alert::success('Berhasil', 'Kategori baru telah ditambahkan');
        return redirect()->route('categori.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $categori = Categori::findOrFail($id);
        return view('pages.categori.edit', compact('categori'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate(['nama_categori' => 'required|string']);
        $categori = Categori::findOrFail($id);
        $categori->update(['nama_categori' => strtoupper($request->nama_categori)]);
        Alert::success('Berhasil', 'Kategori telah di update');
        return redirect()->route('categori.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $categori = Categori::findOrFail($id);
        $categori->delete();
        Alert::info('Berhasil', 'Data Kategori dihapus!');
        return redirect()->route('categori.index');
    }
}
