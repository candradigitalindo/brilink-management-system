@extends('layouts.app')

@section('title', 'Transaksi Financial')

@push('style')
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('library/select2/dist/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('library/selectric/public/selectric.css') }}">
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Transaksi Financial</h1>
                <div class="section-header-breadcrumb">

                </div>
            </div>

            <div class="section-body">
                <div class="row">
                    <div class="col-12 col-md-6 col-lg-12">
                        <div class="card">
                            <form class="needs-validation" novalidate="" action="{{ route('transaction.store') }}"
                                method="POST">
                                @csrf
                                <div class="card-header">
                                    <h4>Kolom Input</h4>
                                </div>
                                <div class="card-body">
                                    <h6>Kolom Transaksi</h6>
                                    <hr>
                                    <div class="form-group">
                                        <label>Jenis Transaksi</label>
                                        <select class="form-control select2" name="produk" required="" id="produk">
                                            <option value=""></option>
                                            @foreach ($categoris as $categori)
                                                <option value="{{ $categori->id }}">{{ $categori->nama_categori }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback">
                                            Jenis Transaksi masih kosong
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-sm-3">
                                            <label>Nominal</label>
                                            <input type="text" name="nominal" class="form-control" required=""
                                                id="nominal">
                                            <div class="invalid-feedback">
                                                Nominal masih kosong
                                            </div>
                                        </div>
                                        <div class="form-group col-sm-3">
                                            <label>Fee Bank</label>
                                            <input type="text" name="fee_bank" class="form-control" id="fee_bank">

                                        </div>
                                        <div class="form-group col-sm-3">
                                            <label>Fee Admin</label>
                                            <input type="text" name="fee_admin" class="form-control" id="fee_admin" readonly>

                                        </div>
                                        
                                        <div class="form-group col-sm-3">
                                            <label>Total</label>
                                            <input type="text" name="total" class="form-control" id="total"
                                            readonly>

                                        </div>

                                    </div>
                                    <h6>Bank Asal</h6>
                                    <hr>
                                    <div class="row">
                                        <div class="form-group col-sm-6">
                                            <label>Nama Bank</label>
                                            <input type="text" name="bank_asal" class="form-control" required="">
                                            <div class="invalid-feedback">
                                                Nama Bank masih kosong
                                            </div>
                                        </div>
                                        <div class="form-group col-sm-6">
                                            <label>No Rekening</label>
                                            <input type="text" name="rekening_asal" class="form-control">
                                        </div>
                                    </div>
                                    <h6>Bank Tujuan</h6>
                                    <hr>
                                    <div class="row">
                                        <div class="form-group col-sm-6">
                                            <label>Nama Bank</label>
                                            <input type="text" name="bank_tujuan" class="form-control" required="">
                                            <div class="invalid-feedback">
                                                Nama Bank masih kosong
                                            </div>
                                        </div>
                                        <div class="form-group col-sm-6">
                                            <label>No Rekening</label>
                                            <input type="text" name="rekening_tujuan" class="form-control">
                                        </div>
                                    </div>
                                    <h6>Pelanggan</h6>
                                    <hr>
                                    <div class="form-group">
                                        <label>Pelanggan</label>
                                        <select class="form-control select2" name="pelanggan" required="" id="pelanggan">
                                            <option value=""></option>
                                            @foreach ($pelanggans as $pelanggan)
                                                <option value="{{ $pelanggan->id }}">[{{ $pelanggan->no_hp }}] - {{ $pelanggan->nama_pelanggan }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback">
                                            Jenis Transaksi masih kosong
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Transaksi Cash ?</label>
                                        <select class="form-control select2" name="is_cash" required="">
                                            <option value=""></option>
                                            <option value="T">Cash Tetap</option>
                                            <option value="Y">Cash Bertambah</option>
                                            <option value="N">Cash Berkurang</option>
                                        </select>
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
    {{-- <script src="{{ asset('js/page/forms-advanced-forms.js') }}"></script> --}}
    <script>
        $("#fee_bank").on("keyup", function(event) {
            if($("#nominal").val() == ""){
                alert("Kolom Nominal masih kosong");
            }else {
                
                nominal = $("#nominal").val();
                produk = $("#produk").val();
                fee_bank = $("#fee_bank").val();
                
                $.ajax({
                        url: "{{ route('transaction.cek_fee_bank') }}",
                        type: 'GET',
                        data: {
                            _token: "{{ csrf_token() }}",
                            nominal: nominal,
                            produk: produk,
                            fee_bank:fee_bank
                        },
                        success: function(res) {
                            $("#fee_admin").val(res.fee_admin);
                            $("#total").val(res.total);
                        }
                    });
            }
        });
        $("#nominal").on("keyup", function(event) {
            nominal = $("#nominal").val();
            produk = $("#produk").val();
            if ($("#produk").val() == "") {
                alert('Pilih Jenis Transaksi dahulu!');
            }else{
                $.ajax({
                    url: "{{ route('transaction.cek_fee_admin') }}",
                    type: 'GET',
                    data: {
                        _token: "{{ csrf_token() }}",
                        nominal: nominal,
                        produk: produk
                    },
                    success: function(res) {
                        $("#fee_admin").val(res.fee_admin);
                        $("#total").val(res.total);
                    }
                });

            }
        });
        
        var nome = document.getElementById('fee_bank');
        nome.addEventListener('keyup', function(e) {
            nome.value = formatRupiah(this.value);
        });

        var nom = document.getElementById('nominal');
        nom.addEventListener('keyup', function(e) {
            nom.value = formatRupiah(this.value);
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
