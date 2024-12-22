<?php

namespace App\Http\Controllers;

use App\Models\Loket;
use App\Models\Pelanggan;
use App\Models\Transaction;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $lokets = Loket::all();
        $pelanggan = Pelanggan::count();
        $nominal_bulan = Transaction::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->sum('nominal');
        $fee_bulanan = Transaction::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->sum('fee_admin');
        return view('pages.home', compact('lokets', 'pelanggan', 'nominal_bulan', 'fee_bulanan'));
    }

    public function home_petugas()
    {
        $loket = Loket::where('kode_loket', auth()->user()->kode_loket)->first();
        if ($loket->is_open == "N") {
            return view('pages.open', compact('loket'));
        }else {
            $pelanggan = Pelanggan::where('kode_loket', auth()->user()->kode_loket)->count();
            $nominal_bulan = Transaction::where('kode_loket', auth()->user()->kode_loket)->whereDate('created_at', date('Y-m-d'))->sum('total');

            return view('pages.home-petugas', compact('loket', 'pelanggan', 'nominal_bulan'));

        }
    }

    public function update(Request $request)
    {
        $request->validate(['saldo_cash' => 'required|string']);
        $loket = Loket::where('kode_loket', auth()->user()->kode_loket)->first();
        $nominal = str_replace(".", "", $request->saldo_cash);
        $loket->update(['saldo_cash' => $loket->saldo_cash + $nominal, 'is_open' => "Y"]);

        return redirect()->route('home.petugas');
    }
}
