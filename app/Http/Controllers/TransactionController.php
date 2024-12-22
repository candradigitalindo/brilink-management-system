<?php

namespace App\Http\Controllers;

use App\Models\Categori;
use App\Models\Pelanggan;
use App\Models\Productpembayaran;
use App\Models\Transaction;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class TransactionController extends Controller
{
    public function index()
    {
        $categoris = Categori::orderBy('nama_categori', 'ASC')->get();
        $pelanggans = Pelanggan::orderBy('kode_pelanggan', 'ASC')->get();
        return view('pages.transaction.index', compact('categoris', 'pelanggans'));
    }

    public function cek_fee_admin(Request $request)
    {
        $request->validate([
            'produk' => 'required|string',
            'nominal' => 'required|string'
        ]);
        $nominal = str_replace(".", "", $request->nominal);
        $categori = Categori::find($request->produk);
        foreach ($categori->product as $product) {
            if ($nominal >= $product->nominal_awal && $nominal <= $product->nominal_akhir) {
                return response()->json(['fee_admin' => formatPrice($product->fee_admin), 'total' => formatPrice($nominal + $product->fee_admin)]);
            }
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk'        => 'required|string',
            'nominal'       => 'required|string',
            'fee_admin'     => 'required|string',
            'total'         => 'required|string',
            'bank_asal'     => 'required|string',
            'rekening_asal' => 'nullable|string',
            'bank_tujuan'   => 'required|string',
            'rekening_tujuan' => 'nullable|string',
            'pelanggan'     => 'required|string'
        ]);

        $count = Transaction::whereDate('created_at','=',date('Y-m-d'))->count();
        $product = Categori::findOrFail($request->produk);
        $pelanggan = Pelanggan::findOrFail($request->pelanggan);
        $trancation = Transaction::create([
            'kode_transaksi'    => $count == 0 ? date('Ymd')."1" : date('Ymd').$count+1,
            'nama_produk'       => $product->nama_categori,
            'nominal'           => str_replace(".", "", $request->nominal),
            'fee_admin'         => str_replace(".", "", $request->fee_admin),
            'total'             => str_replace(".", "", $request->total),
            'bank_asal'         => strtoupper($request->bank_asal)."-".$request->rekening_asal,
            'bank_tujuan'       => strtoupper($request->bank_tujuan)."-".$request->rekening_tujuan,
            'kode_pelanggan'    => $pelanggan->kode_pelanggan,
            'nama_pelanggan'    => $pelanggan->nama_pelanggan,
            'nama_petugas'      => "-",
            'kode_loket'        => $pelanggan->kode_loket,
            'nama_loket'        => '-'
        ]);

        Alert::success('Berhasil', 'Transaksi '.$trancation->kode_transaksi.' ditambahkan');
        return redirect()->route('transaction.index');
    }

    public function pembayaran()
    {
        $products = Productpembayaran::orderBy('nama_product', 'ASC')->get();
        $pelanggans = Pelanggan::orderBy('kode_pelanggan', 'ASC')->get();
        return view('pages.transaction.pembayaran', compact('products', 'pelanggans'));
    }

    public function cek_fee_admin_pembayaran(Request $request)
    {
        $request->validate([
            'produk' => 'required|string',
            'nominal' => 'required|string'
        ]);

        $nominal = str_replace(".", "", $request->nominal);
        $product = Productpembayaran::find($request->produk);
        return response()->json(['fee_admin' => formatPrice($product->fee_admin), 'total' => formatPrice($nominal + $product->fee_admin)]);
    }

    public function store_pembayaran(Request $request)
    {
        $request->validate([
            'produk'        => 'required|string',
            'nominal'       => 'required|string',
            'fee_admin'     => 'required|string',
            'total'         => 'required|string',
            'bank_tujuan'   => 'required|string',
            'rekening_tujuan' => 'nullable|string',
            'pelanggan'     => 'required|string'
        ]);

        $count = Transaction::whereDate('created_at','=',date('Y-m-d'))->count();
        $product = Productpembayaran::findOrFail($request->produk);
        $pelanggan = Pelanggan::findOrFail($request->pelanggan);
        $trancation = Transaction::create([
            'kode_transaksi'    => $count == 0 ? date('Ymd')."1" : date('Ymd').$count+1,
            'nama_produk'       => $product->nama_product,
            'nominal'           => str_replace(".", "", $request->nominal),
            'fee_admin'         => str_replace(".", "", $request->fee_admin),
            'total'             => str_replace(".", "", $request->total),
            'bank_tujuan'       => strtoupper($request->bank_tujuan)."-".$request->rekening_tujuan,
            'kode_pelanggan'    => $pelanggan->kode_pelanggan,
            'nama_pelanggan'    => $pelanggan->nama_pelanggan,
            'nama_petugas'      => "-",
            'kode_loket'        => $pelanggan->kode_loket,
            'nama_loket'        => '-'
        ]);

        Alert::success('Berhasil', 'Transaksi '.$trancation->kode_transaksi.' ditambahkan');
        return redirect()->route('transaction.pembayaran');
    }

    public function histori()
    {
        $transactions = Transaction::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->orderBy('created_at', 'DESC')->Paginate(50);
        return view('pages.transaction.histori', compact('transactions'));
    }

    public function filter(Request $request)
    {
        $this->validate($request, [
            'start_date'    => 'required|string',
            'end_date'      => 'required|string'
        ], [
            'start_date.required'   => 'Kolom Tanggal Awal kosong',
            'end_date.required'     => 'Kolom Tanggal Akhir kosong'
        ]);
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $transactions = Transaction::whereDate('created_at', '>=', $request->start_date)->whereDate('created_at', '<=', $request->end_date)->latest()->paginate(20);
        return view('pages.transaction.histori', compact('transactions', 'start_date', 'end_date'));
    }
}
