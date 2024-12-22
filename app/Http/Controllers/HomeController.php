<?php

namespace App\Http\Controllers;

use App\Models\Loket;
use App\Models\Pelanggan;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class HomeController extends Controller
{
    public function index()
    {
        if (auth()->user()->type == 2) {
            return redirect()->route('home.petugas');
        }else {
            $lokets = Loket::all();
            $pelanggan = Pelanggan::count();
            $nominal_bulan = Transaction::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->sum('nominal');
            $fee_bulanan = Transaction::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->sum('fee_admin');
            return view('pages.home', compact('lokets', 'pelanggan', 'nominal_bulan', 'fee_bulanan'));
        }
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
        $user = User::findOrFail(auth()->user()->id);
        $user->update(['is_last' => "N"]);
        Alert::success('Berhasil', 'Loket Berhasil dibuka!');
        return redirect()->route('home.petugas');
    }

    public function tutup()
    {
        $loket = Loket::where('kode_loket', auth()->user()->kode_loket)->first();
        $loket->update(['is_open' => "N"]);
        Alert::info('Berhasil', 'Loket Berhasil ditutup!');
        return redirect()->route('home.petugas');
    }

    public function saldo($id)
    {
        $loket = Loket::findOrFail($id);
        return view('pages.loket.saldo', compact('loket'));
    }

    public function store_saldo(Request $request, $id)
    {
        $request->validate(['saldo_cash' => 'required|string', 'jenis' => 'required|string']);
        $loket = Loket::findOrFail($id);
        $nominal = str_replace(".", "", $request->saldo_cash);
        if ($request->jenis == "T") {
            $loket->update(['saldo_cash' => $loket->saldo_cash + $nominal]);
            Alert::info('Berhasil', 'Tambah Cash Berhasil!');
            return redirect()->route('home');
        }else {
            $loket->update(['saldo_cash' => $loket->saldo_cash - $nominal]);
            Alert::info('info', 'Pengurangan Cash Berhasil!');
            return redirect()->route('home');
        }
    }
}
