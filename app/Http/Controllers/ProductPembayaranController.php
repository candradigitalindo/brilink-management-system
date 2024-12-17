<?php

namespace App\Http\Controllers;

use App\Models\Productpembayaran;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class ProductPembayaranController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $products = Productpembayaran::orderBy('fee_admin', 'ASC')->paginate(20);
        $title = 'Delete Produk!';
        $text = "Apakah yakin hapus data produk ?";
        confirmDelete($title, $text);
        return view('pages.productpembayaran.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('pages.productpembayaran.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_product'      => 'required|string',
            'fee_admin'         => 'required|string'
        ]);

        $product = Productpembayaran::create(['nama_product' => $request->nama_product, 'fee_admin' => str_replace(".", "", $request->fee_admin)]);
        Alert::success('Berhasil', 'Produk baru telah ditambahkan');
        return redirect()->route('productpembayaran.index');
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
        $product = Productpembayaran::findOrFail($id);
        return view('pages.productpembayaran.edit', compact('product'));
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
        $request->validate([
            'nama_product'      => 'required|string',
            'fee_admin'         => 'required|string'
        ]);

        $product = Productpembayaran::findOrFail($id);
        $product->update(['nama_product' => $request->nama_product, 'fee_admin' => str_replace(".", "", $request->fee_admin)]);
        Alert::success('Berhasil', 'Produk diubah');
        return redirect()->route('productpembayaran.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $product = Productpembayaran::findOrFail($id);
        $product->delete();
        Alert::info('Berhasil', 'Data Produk dihapus!');
        return redirect()->route('productpembayaran.index');
    }
}
