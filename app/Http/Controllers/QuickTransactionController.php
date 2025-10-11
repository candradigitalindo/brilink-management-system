<?php

namespace App\Http\Controllers;

use App\Models\Categori;
use App\Models\Loket;
use App\Models\Pelanggan;
use App\Models\Product;
use App\Models\Productpembayaran;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class QuickTransactionController extends Controller
{
    /**
     * Main transaction page - unified for all transaction types
     */
    public function index()
    {
        // Get all transaction categories and products in one query
        $transactionData = $this->getTransactionData();
        
        return view('pages.quick-transaction.index', $transactionData);
    }

    /**
     * Quick calculation of fees - single endpoint
     */
    public function calculateFees(Request $request)
    {
        $request->validate([
            'type' => 'required|in:transfer,payment',
            'product_id' => 'required|integer',
            'nominal' => 'required|numeric|min:1000',
            'fee_bank' => 'nullable|numeric'
        ]);

        $nominal = $request->nominal;
        $feeBank = $request->fee_bank ?? 0;
        
        if ($request->type === 'transfer') {
            $product = $this->findTransferProduct($request->product_id, $nominal);
        } else {
            $product = Productpembayaran::findOrFail($request->product_id);
        }

        if (!$product) {
            return response()->json(['error' => 'Product not found or nominal out of range'], 400);
        }

        $feeAdmin = $product->fee_admin;
        $total = $nominal + $feeAdmin + $feeBank;

        return response()->json([
            'fee_admin' => $feeAdmin,
            'fee_bank' => $feeBank,
            'total' => $total,
            'formatted' => [
                'fee_admin' => formatPrice($feeAdmin),
                'fee_bank' => formatPrice($feeBank),
                'total' => formatPrice($total)
            ]
        ]);
    }

    /**
     * Process transaction - single endpoint for all types
     */
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:transfer,payment',
            'product_id' => 'required|integer',
            'pelanggan_id' => 'required|integer',
            'nominal' => 'required|numeric|min:1000',
            'is_cash' => 'required|in:Y,N',
            // Optional fields for transfer
            'bank_asal' => 'required_if:type,transfer|string|max:50',
            'rekening_asal' => 'nullable|string|max:50',
            'bank_tujuan' => 'required|string|max:50',
            'rekening_tujuan' => 'nullable|string|max:50',
            'fee_bank' => 'nullable|numeric'
        ]);

        DB::beginTransaction();
        try {
            $transaction = $this->createTransaction($request);
            $this->updateLoketSaldo($transaction);
            
            DB::commit();
            
            Alert::success('Berhasil!', "Transaksi {$transaction->kode_transaksi} berhasil diproses");
            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil',
                'transaction_code' => $transaction->kode_transaksi,
                'redirect' => route('quick-transaction.index')
            ]);
            
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Transaksi gagal: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get transaction history with optimized queries
     */
    public function history(Request $request)
    {
        $query = Transaction::where('kode_loket', auth()->user()->kode_loket)
            ->latest();

        // Apply date filter if provided
        if ($request->filled('date_from') && $request->filled('date_to')) {
            $query->whereBetween('created_at', [
                $request->date_from . ' 00:00:00',
                $request->date_to . ' 23:59:59'
            ]);
        } else {
            // Default to current month
            $query->whereMonth('created_at', date('m'))
                  ->whereYear('created_at', date('Y'));
        }

        $transactions = $query->paginate(20);
        
        // Calculate summary
        $summary = $this->calculateTransactionSummary($query);

        return view('pages.quick-transaction.history', compact('transactions', 'summary'));
    }

    /**
     * Get recent customers for quick select
     */
    public function getRecentCustomers()
    {
        $customers = Pelanggan::where('kode_loket', auth()->user()->kode_loket)
            ->select('id', 'kode_pelanggan', 'nama_pelanggan', 'no_hp')
            ->latest()
            ->limit(10)
            ->get();

        return response()->json($customers);
    }

    /**
     * Search customers
     */
    public function searchCustomers(Request $request)
    {
        $search = $request->get('q');
        
        $customers = Pelanggan::where('kode_loket', auth()->user()->kode_loket)
            ->where(function($query) use ($search) {
                $query->where('nama_pelanggan', 'like', "%{$search}%")
                      ->orWhere('kode_pelanggan', 'like', "%{$search}%")
                      ->orWhere('no_hp', 'like', "%{$search}%");
            })
            ->select('id', 'kode_pelanggan', 'nama_pelanggan', 'no_hp')
            ->limit(20)
            ->get();

        return response()->json($customers);
    }

    // ====== PRIVATE HELPER METHODS ======

    private function getTransactionData()
    {
        return [
            'transfer_categories' => Categori::with(['product' => function($query) {
                $query->orderBy('fee_admin');
            }])->orderBy('nama_categori')->get(),
            
            'payment_products' => Productpembayaran::orderBy('nama_product')->get(),
            
            'recent_customers' => Pelanggan::where('kode_loket', auth()->user()->kode_loket)
                ->select('id', 'kode_pelanggan', 'nama_pelanggan', 'no_hp')
                ->latest()
                ->limit(5)
                ->get(),
            
            'loket_info' => Loket::where('kode_loket', auth()->user()->kode_loket)
                ->select('kode_loket', 'nama_loket', 'saldo_cash')
                ->first()
        ];
    }

    private function findTransferProduct($categoryId, $nominal)
    {
        $category = Categori::with('product')->find($categoryId);
        
        if (!$category) return null;

        foreach ($category->product as $product) {
            if ($nominal >= $product->nominal_awal && $nominal <= $product->nominal_akhir) {
                return $product;
            }
        }

        return null;
    }

    private function createTransaction(Request $request)
    {
        $pelanggan = Pelanggan::findOrFail($request->pelanggan_id);
        $nominal = $request->nominal;
        $feeBank = $request->fee_bank ?? 0;
        
        // Get product and calculate fees
        if ($request->type === 'transfer') {
            $product = $this->findTransferProduct($request->product_id, $nominal);
            $productName = Categori::find($request->product_id)->nama_categori;
            $bankAsal = strtoupper($request->bank_asal) . '-' . ($request->rekening_asal ?? '');
            $bankTujuan = strtoupper($request->bank_tujuan) . '-' . ($request->rekening_tujuan ?? '');
        } else {
            $product = Productpembayaran::findOrFail($request->product_id);
            $productName = $product->nama_product;
            $bankAsal = null;
            $bankTujuan = strtoupper($request->bank_tujuan) . '-' . ($request->rekening_tujuan ?? '');
        }

        $feeAdmin = $product->fee_admin;
        $total = $nominal + $feeAdmin + $feeBank;

        // Generate transaction code
        $transactionCode = $this->generateTransactionCode();

        return Transaction::create([
            'kode_transaksi' => $transactionCode,
            'nama_produk' => $productName,
            'nominal' => $nominal,
            'fee_admin' => $feeAdmin,
            'fee_bank' => $feeBank,
            'total' => $total,
            'bank_asal' => $bankAsal,
            'bank_tujuan' => $bankTujuan,
            'kode_pelanggan' => $pelanggan->kode_pelanggan,
            'nama_pelanggan' => $pelanggan->nama_pelanggan,
            'nama_petugas' => auth()->user()->name,
            'kode_loket' => auth()->user()->kode_loket,
            'nama_loket' => '-',
            'is_cash' => $request->is_cash,
            'transaction_type' => $request->type,
            'status' => 'success'
        ]);
    }

    private function updateLoketSaldo($transaction)
    {
        $loket = Loket::where('kode_loket', $transaction->kode_loket)->first();
        
        if ($transaction->is_cash === 'Y') {
            // Cash in - add total to saldo
            $loket->increment('saldo_cash', $transaction->total);
        } else {
            // Cash out - subtract nominal from saldo
            $loket->decrement('saldo_cash', $transaction->nominal);
        }
    }

    private function generateTransactionCode()
    {
        $today = date('Ymd');
        $lastTransaction = Transaction::whereDate('created_at', today())
            ->orderBy('created_at', 'desc')
            ->first();

        if ($lastTransaction) {
            $lastNumber = (int) substr($lastTransaction->kode_transaksi, -3);
            $newNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '001';
        }

        return $today . $newNumber;
    }

    private function calculateTransactionSummary($query)
    {
        // Clone query for summary calculation
        $summaryQuery = clone $query;
        
        return [
            'total_transactions' => $summaryQuery->count(),
            'total_nominal' => $summaryQuery->sum('nominal'),
            'total_fee_admin' => $summaryQuery->sum('fee_admin'),
            'total_fee_bank' => $summaryQuery->sum('fee_bank'),
            'grand_total' => $summaryQuery->sum('total')
        ];
    }
}