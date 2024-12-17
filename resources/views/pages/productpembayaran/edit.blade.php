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
                <h1>Edit Produk {{ $product->nama_product }}</h1>
                <div class="section-header-breadcrumb">

                </div>
            </div>

            <div class="section-body">
                <div class="row">
                    <div class="col-12 col-md-6 col-lg-12">
                        <div class="card">
                            <form class="needs-validation" novalidate="" action="{{ route('productpembayaran.update', $product->id) }}" method="POST">
                                @method("PUT")
                                @csrf
                                <div class="card-header">
                                    <h4>Kolom Input</h4>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label>Nama Produk</label>
                                        <input type="text" name="nama_product" class="form-control" required="" value="{{ $product->nama_product }}">
                                        <div class="invalid-feedback">
                                            Nama Produk kosong
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label>Fee Admin</label>
                                        <input type="text" name="fee_admin" class="form-control" required="" id="fee_admin" value="{{ formatPrice($product->fee_admin) }}">
                                        <div class="invalid-feedback">
                                            Fee Admin kosong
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
    <script>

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
