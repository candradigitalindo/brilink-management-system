@extends('layouts.app')

@section('title', 'Categori')

@push('style')
    <!-- CSS Libraries -->
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Data Kategori</h1>
                <div class="section-header-breadcrumb">

                </div>
            </div>

            <div class="section-body">
                <div class="row">
                    <div class="col-12 col-md-12 col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <a href="{{ route('categori.create') }}" class="btn btn-primary">Tambah Kategori Transaksi</a>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table-striped table-md table">
                                        <thead>
                                            <th>Nama</th>
                                            <th>Jumlah Produk Transaksi</th>
                                            <th>Produk Transaksi</th>
                                            <th>Action</th>
                                        </thead>
                                        <tbody>
                                            @forelse ($categoris as $categori)
                                                <tr>
                                                    <td>{{ $categori->nama_categori }}</td>
                                                    <td>{{ $categori->product->count() }}</td>
                                                    <td>
                                                        <a href="{{ route('produktransaksi.index', $categori->id) }}"
                                                            class="btn btn-primary mb-2">List Produk</a>

                                                    </td>

                                                    <td>
                                                        <a href="{{ route('categori.edit', $categori->id) }}"
                                                            class="btn btn-primary">Edit</a>

                                                        <a href="{{ route('categori.destroy', $categori->id) }}"
                                                            class="btn btn-danger" data-confirm-delete="true">Hapus</a>
                                                    </td>

                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="text-center">Data Kosong</td>
                                                </tr>
                                            @endforelse
                                        </tbody>


                                    </table>
                                </div>
                            </div>
                            <div class="text-xs-center">{{ $categoris->links('pagination::bootstrap-4') }}</div>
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
