@extends('layouts.app')

@section('title', 'Pelanggan')

@push('style')
    <!-- CSS Libraries -->
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Data Pelanggan</h1>
                <div class="section-header-breadcrumb">

                </div>
            </div>

            <div class="section-body">
                <div class="row">
                    <div class="col-12 col-md-12 col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <a href="{{ route('pelanggan.create') }}" class="btn btn-primary">Tambah Pelanggan</a>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table-striped table-md table">
                                        <thead>
                                            <th>Kode Pelanggan</th>
                                            <th>Nama Pelanggan</th>
                                            <th>NIK</th>
                                            <th>No HP</th>
                                            <th>Kota</th>
                                            <th>Action</th>
                                        </thead>
                                        <tbody>
                                            @forelse ($pelanggans as $pelanggan)
                                                <tr>
                                                    <td>{{ $pelanggan->kode_pelanggan }}  </td>
                                                    <td>{{ $pelanggan->nama_pelanggan }}</td>
                                                    <td>{{ $pelanggan->nik }}</td>
                                                    <td>{{ $pelanggan->no_hp }}</td>
                                                    <td>{{ $pelanggan->kota }}</td>
                                                    <td>
                                                        <a href="{{ route('pelanggan.edit', $pelanggan->id) }}"
                                                            class="btn btn-primary">Edit</a>

                                                        <a href="{{ route('pelanggan.destroy', $pelanggan->id) }}"
                                                            class="btn btn-danger" data-confirm-delete="true">Hapus</a>
                                                    </td>

                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="text-center">Data Kosong</td>
                                                </tr>
                                            @endforelse
                                        </tbody>


                                    </table>
                                </div>
                            </div>
                            <div class="text-xs-center">{{ $pelanggans->links('pagination::bootstrap-4') }}</div>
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
