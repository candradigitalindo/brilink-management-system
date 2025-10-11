@extends('layouts.app')

@section('title', 'Histori Transaksi')

@push('style')
    <!-- CSS Libraries -->
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Data Transaksi</h1>
                <div class="section-header-breadcrumb">

                </div>
            </div>

            <div class="section-body">
                <div class="row">
                    <div class="col-12 col-md-12 col-lg-12">
                        <div class="card">
                            <form action="{{ route('transaction.histori.filter') }}" id="filter" method="POST">
                                @csrf
                                <div class="row mt-2 ml-2">
                                    <div class="col-md-3 col-12 mb-2">
                                        <label class="form-label fw-bold">Tanggal Awal</label>
                                        <input type="date" class="form-control" name="start_date"
                                            value="{{ old('start_date') }}" id="start_date"/>
                                        <p class="text-danger">{{ $errors->first('start_date') }}</p>
                                    </div>
                                    <div class="col-md-3 col-12 mb-2">
                                        <label class="form-label fw-bold">Tanggal Akhir</label>
                                        <input type="date" class="form-control" name="end_date"
                                            value="{{ old('end_date') }}" id="end_date" />
                                        <p class="text-danger">{{ $errors->first('end_date') }}</p>
                                    </div>
                                    <div class="col-md-3 col-12 mb-2">
                                        <label class="form-label fw-bold">Pilih Loket</label>
                                        <select class="form-control select2" name="loket" required="">
                                            <option value="all">Semua Loket</option>
                                            @foreach ($lokets as $loket)
                                                <option value="{{ $loket->kode_loket }}">[{{ $loket->kode_loket }}] - {{ $loket->nama_loket }}</option>
                                            @endforeach
                                        </select>

                                    </div>
                                    <div class="col-md-2 col-12 mb-2">
                                        <label class="form-label fw-bold text-white">*</label>
                                        <button class="btn btn-primary border-0 shadow form-control" type="submit"
                                            id="btn-filter"><i class="fa fa-search"></i>
                                            <span class="btn-txt-filter">
                                                Filter</span>
                                            <span class="spinner-border-filter spinner-border-sm d-none" role="status"
                                                aria-hidden="true"></span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                            {{-- <div class="card-header">
                            </div> --}}
                            <div class="row mt-2 ml-2">
                                <div class="col-md-3 col-12 mb-2">
                                    <label class="form-label fw-bold">Nominal</label>
                                    <input type="text" class="form-control"
                                        value="{{ formatPrice($nominal) }}" readonly/>
                                </div>
                                <div class="col-md-3 col-12 mb-2">
                                    <label class="form-label fw-bold">Fee Admin</label>
                                    <input type="text" class="form-control"
                                        value="{{ formatPrice($fee_admin) }}" readonly/>
                                </div>
                                <div class="col-md-3 col-12 mb-2">
                                    <label class="form-label fw-bold">Total</label>
                                    <input type="text" class="form-control"
                                        value="{{ formatPrice($total) }}" readonly/>

                                </div>

                            </div>
                            <div class="card-body  p-0">
                                <div class="table-responsive">
                                    <table class="table-striped table-md table">
                                        <thead>
                                            <th>Tanggal</th>
                                            <th>Kode Transaksi</th>
                                            <th>Produk</th>
                                            <th>Total</th>
                                            <th>Informasi</th>
                                            <th>Pelanggan</th>
                                            <th>Petugas</th>

                                        </thead>
                                        <tbody>
                                            @forelse ($transactions as $transaction)
                                                <tr>
                                                    <td>{{ $transaction->created_at->format('d M Y H:i:s') }} </td>
                                                    <td>{{ $transaction->kode_transaksi }}</td>
                                                    <td>
                                                        <table>
                                                            <tr>
                                                                <td>Nama Produk</td>
                                                                <td>:</td>
                                                                <td>{{ $transaction->nama_produk }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Nominal</td>
                                                                <td>:</td>
                                                                <td>{{ formatPrice($transaction->nominal) }}</td>
                                                            </tr>
                                                            
                                                        </table>
                                                    </td>
                                                    <td>
                                                        <table>
                                                            <tr>
                                                                <td>Fee Admin</td>
                                                                <td>:</td>
                                                                <td>{{ formatPrice($transaction->fee_admin) }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Fee Bank</td>
                                                                <td>:</td>
                                                                <td>{{ formatPrice($transaction->fee_bank) }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Total</td>
                                                                <td>:</td>
                                                                <td>{{ formatPrice($transaction->total) }}</td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                    <td>
                                                        <table>
                                                            <tr>
                                                                <td>Bank Asal</td>
                                                                <td>:</td>
                                                                <td>{{ $transaction->bank_asal }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Bank Tujuan</td>
                                                                <td>:</td>
                                                                <td>{{ $transaction->bank_tujuan }}</td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                    <td>
                                                        <table>
                                                            <tr>
                                                                <td>Kode Pelanggan</td>
                                                                <td>:</td>
                                                                <td>{{ $transaction->kode_pelanggan }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Nama Pelanggan</td>
                                                                <td>:</td>
                                                                <td>{{ $transaction->nama_pelanggan }}</td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                    <td>{{ $transaction->nama_petugas }}</td>


                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="7" class="text-center">Data Kosong</td>
                                                </tr>
                                            @endforelse
                                        </tbody>


                                    </table>
                                </div>
                            </div>
                            <div class="text-xs-center">{{ $transactions->links('pagination::bootstrap-4') }}</div>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <!-- JS Libraies -->
    <script src="{{ asset('library/jquery-ui-dist/jquery-ui.min.js') }}"></script>

    <!-- Page Specific JS File -->
    <script src="{{ asset('js/page/components-table.js') }}"></script>
@endpush
