@extends('layouts.app')

@section('title', 'Produk Transaksi')

@push('style')
    <!-- CSS Libraries -->
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Data Produk Transaksi {{ $categori->nama_categori }}</h1>
                <div class="section-header-breadcrumb">

                </div>
            </div>

            <div class="section-body">
                <div class="row">
                    <div class="col-12 col-md-12 col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <a href="{{ route('produktransaksi.create', $categori->id) }}" class="btn btn-primary">Tambah Produk</a>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table-striped table-md table">
                                        <thead>
                                            <th>Nominal</th>
                                            <th>Admin</th>
                                            <th>Action</th>
                                        </thead>
                                        <tbody>
                                            @forelse ($products as $product)
                                                <tr>
                                                    <td>{{ formatPrice($product->nominal_awal) }} s/d {{ formatPrice($product->nominal_akhir) }} </td>
                                                    <td>{{ formatPrice($product->fee_admin) }}</td>

                                                    <td>
                                                        <a href="{{ route('produktransaksi.edit', $product->id) }}"
                                                            class="btn btn-primary">Edit</a>

                                                        <a href="{{ route('produktransaksi.destroy', $product->id) }}"
                                                            class="btn btn-danger" data-confirm-delete="true">Hapus</a>
                                                    </td>

                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="3" class="text-center">Data Kosong</td>
                                                </tr>
                                            @endforelse
                                        </tbody>


                                    </table>
                                </div>
                            </div>
                            <div class="text-xs-center">{{ $products->links('pagination::bootstrap-4') }}</div>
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
