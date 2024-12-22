<?php

namespace App\Http\Controllers;

use App\Models\Categori;
use App\Models\Product;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class ProducTransaksiController extends Controller
{
    public function index($id)
    {
        $categori = Categori::findOrFail($id);
        $products = Product::where('categori_id', $categori->id)->orderBy('fee_admin', 'ASC')->paginate(20);
        $title = 'Delete Produk!';
        $text = "Apakah yakin hapus data produk ?";
        confirmDelete($title, $text);
        return view('pages.produktransaksi.index',compact('products', 'categori'));
    }

    public function create($id)
    {
        $categori = Categori::findOrFail($id);
        return view('pages.produktransaksi.create',compact('categori'));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'nominal_awal'  => 'required|string',
            'nominal_akhir' => 'required|string',
            'fee_admin'     => 'required|string',
            'is_cash'       => 'required|string'
        ]);

        $categori = Categori::findOrFail($id);
        $product = Product::create([
            'categori_id'   => $categori->id,
            'nominal_awal'  => str_replace(".", "", $request->nominal_awal),
            'nominal_akhir' => str_replace(".", "", $request->nominal_akhir),
            'fee_admin'     => str_replace(".", "", $request->fee_admin),
            'is_cash'       => $request->is_cash
        ]);

        Alert::success('Berhasil', 'Produk baru telah ditambahkan');
        return redirect()->route('produktransaksi.index', $categori->id);
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categoris = Categori::orderBy('nama_categori', 'ASC')->get();
        return view('pages.produktransaksi.edit', compact('product', 'categoris'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'loket'         => 'required|string',
            'nominal_awal'  => 'required|string',
            'nominal_akhir' => 'required|string',
            'fee_admin'     => 'required|string',
            'is_cash'       => 'required|string',

        ]);
        $product = Product::findOrFail($id);
        $product->update([
            'categori_id'   => $request->loket,
            'nominal_awal'  => str_replace(".", "", $request->nominal_awal),
            'nominal_akhir' => str_replace(".", "", $request->nominal_akhir),
            'fee_admin'     => str_replace(".", "", $request->fee_admin),
            'is_cash'       => $request->is_cash
        ]);

        Alert::success('Berhasil', 'Produk telah diubah');
        return redirect()->route('produktransaksi.index', $product->categori_id);
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        Alert::info('Berhasil', 'Data Loket dihapus!');
        return redirect()->route('produktransaksi.index', $product->categori_id);
    }
}
