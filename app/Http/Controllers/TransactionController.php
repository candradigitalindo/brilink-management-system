<?php

namespace App\Http\Controllers;

use App\Models\Categori;
use App\Models\Loket;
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
    
    public function cek_fee_bank(Request $request)
    {
        
        $request->validate([
            'produk' => 'required|string',
            'nominal' => 'required|string',
            'fee_bank' => 'required|string'
        ]);
        $nominal = str_replace(".", "", $request->nominal);
        $fee_bank = str_replace(".", "", $request->fee_bank);
        $categori = Categori::find($request->produk);
        foreach ($categori->product as $product) {
            if ($nominal >= $product->nominal_awal && $nominal <= $product->nominal_akhir) {
                return response()->json(['fee_admin' => formatPrice($product->fee_admin), 'total' => formatPrice($nominal + $product->fee_admin + $fee_bank)]);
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
            'pelanggan'     => 'required|string',
            'is_cash'       => 'required|string',
            'fee_bank'      => 'nullable|string'
        ]);

        $count = Transaction::whereDate('created_at', '=', date('Y-m-d'))->count();
        $product = Categori::findOrFail($request->produk);
        $pelanggan = Pelanggan::findOrFail($request->pelanggan);
        $trancation = Transaction::create([
            'kode_transaksi'    => $count == 0 ? date('Ymd') . "1" : date('Ymd') . $count + 1,
            'nama_produk'       => $product->nama_categori,
            'nominal'           => str_replace(".", "", $request->nominal),
            'fee_admin'         => str_replace(".", "", $request->fee_admin),
            'total'             => str_replace(".", "", $request->total),
            'fee_bank'          => $request->fee_bank == null ? 0 : str_replace(".", "", $request->fee_bank),
            'bank_asal'         => strtoupper($request->bank_asal) . "-" . $request->rekening_asal,
            'bank_tujuan'       => strtoupper($request->bank_tujuan) . "-" . $request->rekening_tujuan,
            'kode_pelanggan'    => $pelanggan->kode_pelanggan,
            'nama_pelanggan'    => $pelanggan->nama_pelanggan,
            'nama_petugas'      => auth()->user()->name,
            'kode_loket'        => auth()->user()->kode_loket,
            'nama_loket'        => '-',
            'is_cash'           => $request->is_cash
        ]);
        $loket = Loket::where('kode_loket', $trancation->kode_loket)->first();
        switch ($trancation->is_cash) {
            case 'Y':
                $loket->update(['saldo_cash' => $loket->saldo_cash + $trancation->total]);
                break;
            case 'N':
                $loket->update(['saldo_cash' => $loket->saldo_cash - $trancation->nominal]);
                break;

            default:
                # code...
                break;
        }

        Alert::success('Berhasil', 'Transaksi ' . $trancation->kode_transaksi . ' ditambahkan');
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
    
    public function cek_fee_bank_pembayaran(Request $request)
    {
        $request->validate([
            'produk' => 'required|string',
            'nominal' => 'required|string',
            'fee_bank' => 'required|string'
        ]);

        $nominal = str_replace(".", "", $request->nominal);
        $fee_bank = str_replace(".", "", $request->fee_bank);
        $product = Productpembayaran::find($request->produk);
        return response()->json(['fee_admin' => formatPrice($product->fee_admin), 'total' => formatPrice($nominal + $product->fee_admin + $fee_bank)]);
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
            'pelanggan'     => 'required|string',
            'fee_bank'      => 'nullable|string'
        ]);

        $count = Transaction::whereDate('created_at', '=', date('Y-m-d'))->count();
        $product = Productpembayaran::findOrFail($request->produk);
        $pelanggan = Pelanggan::findOrFail($request->pelanggan);
        $trancation = Transaction::create([
            'kode_transaksi'    => $count == 0 ? date('Ymd') . "1" : date('Ymd') . $count + 1,
            'nama_produk'       => $product->nama_product,
            'nominal'           => str_replace(".", "", $request->nominal),
            'fee_admin'         => str_replace(".", "", $request->fee_admin),
            'total'             => str_replace(".", "", $request->total),
            'fee_bank'          => $request->fee_bank == null ? 0 : str_replace(".", "", $request->fee_bank),
            'bank_tujuan'       => strtoupper($request->bank_tujuan) . "-" . $request->rekening_tujuan,
            'kode_pelanggan'    => $pelanggan->kode_pelanggan,
            'nama_pelanggan'    => $pelanggan->nama_pelanggan,
            'nama_petugas'      => auth()->user()->name,
            'kode_loket'        => auth()->user()->kode_loket,
            'nama_loket'        => '-',
            'is_cash'           => $request->is_cash
        ]);

        $loket = Loket::where('kode_loket', $trancation->kode_loket)->first();
        switch ($trancation->is_cash) {
            case 'Y':
                $loket->update(['saldo_cash' => $loket->saldo_cash + $trancation->total]);
                break;
            case 'N':
                $loket->update(['saldo_cash' => $loket->saldo_cash - $trancation->nominal]);
                break;

            default:
                # code...
                break;
        }


        Alert::success('Berhasil', 'Transaksi ' . $trancation->kode_transaksi . ' ditambahkan');
        return redirect()->route('transaction.pembayaran');
    }

    public function histori()
    {
        $transactions = Transaction::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->orderBy('created_at', 'DESC')->Paginate(50);
        $lokets = Loket::orderBy('kode_loket', 'ASC')->get();
        $nominal = Transaction::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->sum('nominal');
        $fee_admin = Transaction::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->sum('fee_admin');
        $total = Transaction::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->sum('total');
        return view('pages.transaction.histori', compact('transactions', 'lokets', 'nominal', 'fee_admin', 'total'));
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
        $loket_req = $request->loket;
        if ($request->loket == "all") {
            $transactions = Transaction::whereDate('created_at', '>=', $request->start_date)->whereDate('created_at', '<=', $request->end_date)->latest()->paginate(20);
            $nominal = Transaction::whereDate('created_at', '>=', $request->start_date)->whereDate('created_at', '<=', $request->end_date)->sum('nominal');
            $fee_admin = Transaction::whereDate('created_at', '>=', $request->start_date)->whereDate('created_at', '<=', $request->end_date)->sum('fee_admin');
            $total = Transaction::whereDate('created_at', '>=', $request->start_date)->whereDate('created_at', '<=', $request->end_date)->sum('total');
        } else {
            $transactions = Transaction::where('kode_loket', $request->loket)->whereDate('created_at', '>=', $request->start_date)->whereDate('created_at', '<=', $request->end_date)->latest()->paginate(20);
            $nominal = Transaction::where('kode_loket', $request->loket)->whereDate('created_at', '>=', $request->start_date)->whereDate('created_at', '<=', $request->end_date)->sum('nominal');
            $fee_admin = Transaction::where('kode_loket', $request->loket)->whereDate('created_at', '>=', $request->start_date)->whereDate('created_at', '<=', $request->end_date)->sum('fee_admin');
            $total = Transaction::where('kode_loket', $request->loket)->whereDate('created_at', '>=', $request->start_date)->whereDate('created_at', '<=', $request->end_date)->sum('total');
        }

        $lokets = Loket::orderBy('kode_loket', 'ASC')->get();
        return view('pages.transaction.filter', compact('transactions', 'start_date', 'end_date', 'lokets', 'loket_req', 'nominal', 'fee_admin', 'total'));
    }
}
