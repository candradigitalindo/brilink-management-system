@extends('layouts.app')

@section('title', 'Loket')

@push('style')
    <!-- CSS Libraries -->
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Data Loket</h1>
                <div class="section-header-breadcrumb">

                </div>
            </div>

            <div class="section-body">
                <div class="row">
                    <div class="col-12 col-md-12 col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <a href="{{ route('loket.create') }}" class="btn btn-primary">Tambah Loket</a>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table-striped table-md table">
                                        <thead>
                                            <th>Kode Loket</th>
                                            <th>Nama Loket</th>
                                            <th>Alamat</th>
                                            <th>Kota</th>
                                            <th>Rekening</th>
                                            <th>Action</th>
                                        </thead>
                                        <tbody>
                                            @forelse ($lokets as $loket)
                                                <tr>
                                                    <td>{{ $loket->kode_loket }}</td>
                                                    <td>{{ $loket->nama_loket }}</td>
                                                    <td>{{ $loket->alamat_loket }}</td>
                                                    <td>{{ $loket->kota }}</td>
                                                    <td>
                                                        <table>
                                                            <tr>
                                                                <td>Saldo Cash</td>
                                                                <td>:</td>
                                                                <td>{{ formatPrice($loket->saldo_cash) }}</td>
                                                            </tr>
                                                            {{-- <tr>
                                                                <td>Saldo Rekening</td>
                                                                <td>:</td>
                                                                <td>{{ $loket->saldo_rekening }}</td>
                                                            </tr> --}}
                                                            <tr>
                                                                <td>No Rek</td>
                                                                <td>:</td>
                                                                <td>{{ $loket->nomor_rekening_loket }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Bank</td>
                                                                <td>:</td>
                                                                <td>{{ $loket->bank_loket }}</td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('loket.edit', $loket->id) }}"
                                                            class="btn btn-primary mb-2">Edit</a>
                                                            <br>
                                                            <a href="{{ route('loket.destroy', $loket->id) }}"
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
                            <div class="text-xs-center">{{ $lokets->links('pagination::bootstrap-4') }}</div>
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
