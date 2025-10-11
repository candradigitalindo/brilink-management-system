@extends('layouts.app')

@section('title', 'Transaction History')

@push('style')
<link rel="stylesheet" href="{{ asset('library/daterangepicker/daterangepicker.css') }}">
@endpush

@section('main')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Transaction History</h1>
            <div class="section-header-button">
                <a href="{{ route('quick-transaction.index') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> New Transaction
                </a>
            </div>
        </div>

        <div class="section-body">
            <!-- Summary Cards -->
            <div class="row mb-4">
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-primary">
                            <i class="far fa-file-alt"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Total Transaksi</h4>
                            </div>
                            <div class="card-body">
                                {{ $summary['total_transactions'] }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-success">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Total Nominal</h4>
                            </div>
                            <div class="card-body">
                                {{ formatPrice($summary['total_nominal']) }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-warning">
                            <i class="fas fa-percentage"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Total Fee</h4>
                            </div>
                            <div class="card-body">
                                {{ formatPrice($summary['total_fee_admin'] + $summary['total_fee_bank']) }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-info">
                            <i class="fas fa-coins"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Grand Total</h4>
                            </div>
                            <div class="card-body">
                                {{ formatPrice($summary['grand_total']) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Form -->
            <div class="card mb-4">
                <div class="card-header">
                    <h4>Filter Transaksi</h4>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('quick-transaction.history') }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Tanggal Dari</label>
                                    <input type="date" name="date_from" class="form-control" 
                                           value="{{ request('date_from') }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Tanggal Sampai</label>
                                    <input type="date" name="date_to" class="form-control" 
                                           value="{{ request('date_to') }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>&nbsp;</label><br>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-search"></i> Filter
                                    </button>
                                    <a href="{{ route('quick-transaction.history') }}" class="btn btn-secondary">
                                        <i class="fas fa-times"></i> Reset
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Transaction Table -->
            <div class="card">
                <div class="card-header">
                    <h4>Daftar Transaksi</h4>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-md">
                            <thead>
                                <tr>
                                    <th>Waktu</th>
                                    <th>Kode</th>
                                    <th>Produk</th>
                                    <th>Pelanggan</th>
                                    <th>Nominal</th>
                                    <th>Fee</th>
                                    <th>Total</th>
                                    <th>Tujuan</th>
                                    <th>Jenis</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transactions as $transaction)
                                <tr>
                                    <td>
                                        <div class="text-sm">
                                            {{ $transaction->created_at->format('d/m/Y') }}<br>
                                            <small class="text-muted">{{ $transaction->created_at->format('H:i') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <code>{{ $transaction->kode_transaksi }}</code>
                                    </td>
                                    <td>
                                        <div class="text-sm">
                                            {{ $transaction->nama_produk }}
                                            @if($transaction->transaction_type)
                                                <br><small class="badge badge-info">
                                                    {{ ucfirst($transaction->transaction_type) }}
                                                </small>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-sm">
                                            <strong>{{ $transaction->kode_pelanggan }}</strong><br>
                                            {{ $transaction->nama_pelanggan }}
                                        </div>
                                    </td>
                                    <td>
                                        <strong>{{ formatPrice($transaction->nominal) }}</strong>
                                    </td>
                                    <td>
                                        <div class="text-sm">
                                            Admin: {{ formatPrice($transaction->fee_admin) }}
                                            @if($transaction->fee_bank > 0)
                                                <br>Bank: {{ formatPrice($transaction->fee_bank) }}
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <strong class="text-primary">{{ formatPrice($transaction->total) }}</strong>
                                    </td>
                                    <td>
                                        <div class="text-sm">
                                            @if($transaction->bank_asal)
                                                <small>Dari: {{ $transaction->bank_asal }}</small><br>
                                            @endif
                                            <small>Ke: {{ $transaction->bank_tujuan }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @if($transaction->is_cash === 'Y')
                                            <span class="badge badge-success">Cash In</span>
                                        @else
                                            <span class="badge badge-danger">Cash Out</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge-success">Success</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="10" class="text-center py-4">
                                        <div class="empty-state">
                                            <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                                            <h5>Tidak ada transaksi</h5>
                                            <p class="text-muted">Belum ada transaksi pada periode ini</p>
                                            <a href="{{ route('quick-transaction.index') }}" class="btn btn-primary">
                                                <i class="fas fa-plus"></i> Buat Transaksi
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                
                @if($transactions->hasPages())
                <div class="card-footer">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted">
                            Menampilkan {{ $transactions->firstItem() }} - {{ $transactions->lastItem() }} 
                            dari {{ $transactions->total() }} transaksi
                        </div>
                        <div>
                            {{ $transactions->appends(request()->query())->links() }}
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script src="{{ asset('library/daterangepicker/daterangepicker.js') }}"></script>
<script>
$(document).ready(function() {
    // You can add any additional JavaScript here if needed
    console.log('Transaction history loaded');
});
</script>
@endpush