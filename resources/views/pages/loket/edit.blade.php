@extends('layouts.app')

@section('title', 'Edit Loket')

@push('style')
    <!-- CSS Libraries -->
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Edit {{ $loket->nama_loket }}</h1>
                <div class="section-header-breadcrumb">

                </div>
            </div>

            <div class="section-body">
                <div class="row">
                    <div class="col-12 col-md-6 col-lg-12">
                        <div class="card">
                            <form class="needs-validation" novalidate="" action="{{ route('loket.update', $loket->id) }}" method="POST">
                                @method("PUT")
                                @csrf
                                <div class="card-header">
                                    <h4>Kolom Input</h4>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label>Nama Loket</label>
                                        <input type="text" name="nama_loket" class="form-control" required="" value="{{ $loket->nama_loket }}">
                                        <div class="invalid-feedback">
                                            Nama Loket masih kosong
                                        </div>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label>Alamat</label>
                                        <textarea class="form-control" data-height="150" name="alamat_loket" required="">{{ $loket->alamat_loket }}</textarea>
                                        <div class="invalid-feedback">
                                            Alamat Loket masih kosong
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Kota</label>
                                        <input type="text" name="kota" class="form-control" required="" value="{{ $loket->kota }}">
                                        <div class="invalid-feedback">
                                            Kota masih kosong
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>No Rekening Loket</label>
                                        <input type="text" name="nomor_rekening_loket" class="form-control" required="" value="{{ $loket->nomor_rekening_loket }}">
                                        <div class="invalid-feedback">
                                            Nomor Rekening loket masih kosong
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Bank</label>
                                        <input type="text" name="bank_loket" class="form-control" required="" value="{{ $loket->bank_loket }}">
                                        <div class="invalid-feedback">
                                            Nama Bank masih kosong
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

    <!-- Page Specific JS File -->
@endpush
