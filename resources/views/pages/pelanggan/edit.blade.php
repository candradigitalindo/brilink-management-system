@extends('layouts.app')

@section('title', 'Edit Pelanggan')

@push('style')
    <!-- CSS Libraries -->
    <link rel="stylesheet"
        href="{{ asset('library/select2/dist/css/select2.min.css') }}">
    <link rel="stylesheet"
        href="{{ asset('library/selectric/public/selectric.css') }}">
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Edit Pelanggan {{ $pelanggan->nama_pelanggan }}</h1>
                <div class="section-header-breadcrumb">
                </div>
            </div>

            <div class="section-body">
                <div class="row">
                    <div class="col-12 col-md-6 col-lg-12">
                        <div class="card">
                            <form class="needs-validation" novalidate="" action="{{ route('pelanggan.update', $pelanggan->id) }}" method="POST">
                                @method("PUT")
                                @csrf
                                <div class="card-header">
                                    <h4>Kolom Input</h4>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label>Kode Pelanggan</label>
                                        <input type="text" class="form-control" value="{{ $pelanggan->kode_pelanggan }}" disabled>

                                    </div>
                                    <div class="form-group">
                                        <label>Pilih Loket</label>
                                        <select class="form-control select2" name="loket" required="">
                                            @foreach ($lokets as $loket)
                                                <option value="{{ $loket->kode_loket }}" {{ $loket->kode_loket == $pelanggan->kode_loket ? "selected"  : "" }}>[{{ $loket->kode_loket }}] - {{ $loket->nama_loket }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback">
                                            Loket masih kosong
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Nama Pelanggan</label>
                                        <input type="text" name="nama_pelanggan" class="form-control" required="" value="{{ $pelanggan->nama_pelanggan }}">
                                        <div class="invalid-feedback">
                                            Nama Pelanggan masih kosong
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label>NIK</label>
                                        <input type="text" name="nik" class="form-control" value="{{ $pelanggan->nik }}">

                                    </div>
                                    <div class="form-group">
                                        <label>No HP</label>
                                        <input type="text" name="no_hp" class="form-control" required="" value="{{ $pelanggan->no_hp }}">
                                        <div class="invalid-feedback">
                                            NO HP masih kosong
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Alamat</label>
                                        <input type="text" name="alamat" class="form-control" value="{{ $pelanggan->alamat }}">

                                    </div>
                                    <div class="form-group">
                                        <label>Kota</label>
                                        <input type="text" name="kota" class="form-control" required="" value="{{ $pelanggan->kota }}">
                                        <div class="invalid-feedback">
                                            Kota masih kosong
                                        </div>
                                    </div>

                                </div>
                                <div class="card-footer text-right">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <!-- JS Libraies -->
    <script src="{{ asset('library/select2/dist/js/select2.full.min.js') }}"></script>
    <script src="{{ asset('library/selectric/public/jquery.selectric.min.js') }}"></script>

    <!-- Page Specific JS File -->
    <script src="{{ asset('js/page/forms-advanced-forms.js') }}"></script>
@endpush
