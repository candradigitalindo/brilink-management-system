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
}
