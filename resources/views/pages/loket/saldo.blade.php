@extends('layouts.app')

@section('title', 'Open Loket')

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
                <h1>Tambah Cash</h1>
                <div class="section-header-breadcrumb">

                </div>
            </div>

            <div class="section-body">
                <div class="row">
                    <div class="col-12 col-md-6 col-lg-12">
                        <div class="card">

                            <form class="needs-validation" novalidate="" action="{{ route('home.store_saldo', $loket->id) }}" method="POST">
                                @csrf
                                <div class="card-header">
                                    <h4>Kolom Input</h4>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label>Saldo Sekarang</label>
                                        <input type="text" class="form-control" value="{{ formatPrice($loket->saldo_cash) }}" disabled>

                                    </div>
                                    <div class="form-group">
                                        <label>Jenis</label>
                                        <select class="form-control select2" name="jenis" required="">
                                            <option value=""></option>
                                            <option value="T">Tambah Cash</option>
                                            <option value="K">Kurang Cash</option>
                                        </select>
                                        <div class="invalid-feedback">
                                            Kolom masih kosong
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Saldo Sekarang</label>
                                        <input type="text" name="saldo_cash" class="form-control" id="saldo_cash" required="">
                                        <div class="invalid-feedback">
                                            Kolom masih kosong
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
        var nominal_awal = document.getElementById('saldo_cash');
        nominal_awal.addEventListener('keyup', function(e) {
            nominal_awal.value = formatRupiah(this.value);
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
