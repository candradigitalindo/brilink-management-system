@extends('layouts.app')

@section('title', 'Edit Produk')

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
                <h1>Edit Produk Fee Admin {{ formatPrice($product->fee_admin) }}</h1>
                <div class="section-header-breadcrumb">

                </div>
            </div>

            <div class="section-body">
                <div class="row">
                    <div class="col-12 col-md-6 col-lg-12">
                        <div class="card">
                            <form class="needs-validation" novalidate="" action="{{ route('produktransaksi.update', $product->id) }}" method="POST">
                                @csrf
                                <div class="card-header">
                                    <h4>Kolom Input</h4>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label>Kategori Produk</label>
                                        <select class="form-control select2" name="loket">
                                            @foreach ($categoris as $categori)
                                                <option value="{{ $categori->id }}" {{ $categori->id == $product->categori_id ? "selected" : "" }}>{{ $categori->nama_categori }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback">
                                            Loket masih kosong
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Nominal Awal</label>
                                        <input type="text" name="nominal_awal" class="form-control" required="" id="nominal_awal" value="{{ formatPrice($product->nominal_awal) }}">
                                        <div class="invalid-feedback">
                                            Nominal Awal kosong
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Nominal Akhir</label>
                                        <input type="text" name="nominal_akhir" class="form-control" required="" id="nominal_akhir" value="{{ formatPrice($product->nominal_akhir) }}">
                                        <div class="invalid-feedback">
                                            Nominal Akhir kosong
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Fee Admin</label>
                                        <input type="text" name="fee_admin" class="form-control" required="" id="fee_admin" value="{{ formatPrice($product->fee_admin) }}">
                                        <div class="invalid-feedback">
                                            Fee Admin kosong
                                        </div>
                                    </div>
                                    {{-- <div class="form-group">
                                        <label>Transaksi Cash ?</label>
                                        <select class="form-control select2" name="is_cash" required="">
                                            <option value=""></option>
                                            <option value="Y" {{ $product->is_cash == "Y" ? "selected" : "" }}>YA</option>
                                            <option value="N" {{ $product->is_cash == "N" ? "selected" : "" }}>TIDAK</option>
                                        </select>
                                        <div class="invalid-feedback">
                                            Kolom masih kosong
                                        </div>
                                    </div> --}}
                                </div>
                                <div class="card-footer text-right">
                                    <a href="{{ route('produktransaksi.index', $product->categori_id) }}" class="btn btn-warning">Kembali</a>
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
    <script>
        var nominal_awal = document.getElementById('nominal_awal');
        nominal_awal.addEventListener('keyup', function(e) {
            nominal_awal.value = formatRupiah(this.value);
        });
        var nominal_akhir = document.getElementById('nominal_akhir');
        nominal_akhir.addEventListener('keyup', function(e) {
            nominal_akhir.value = formatRupiah(this.value);
        });
        var fee_admin = document.getElementById('fee_admin');
        fee_admin.addEventListener('keyup', function(e) {
            fee_admin.value = formatRupiah(this.value);
        });
        function formatRupiah(angka, prefix) {
            var number_string = angka.replace(/[^,\d]/g, '').toString(),
                split = number_string.split(','),
                sisa = split[0].length % 3,
                rupiah = split[0].substr(0, sisa),
                ribuan = split[0].substr(sisa).match(/\d{3}/gi);

            if (ribuan) {
                separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }

            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            return prefix == undefined ? rupiah : (rupiah ? 'Rp. ' + rupiah : '');
        }
    </script>
@endpush
