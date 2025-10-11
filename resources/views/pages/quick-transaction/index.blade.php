@extends('layouts.app')

@section('title', 'Quick Transaction')

@push('style')
<link rel="stylesheet" href="{{ asset('library/select2/dist/css/select2.min.css') }}">
<style>
.transaction-card {
    transition: all 0.3s ease;
    cursor: pointer;
    border: 2px solid transparent;
}
.transaction-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}
.transaction-card.active {
    border-color: #6777ef;
    background: #f8f9ff;
}
.quick-amount {
    display: inline-block;
    margin: 5px;
    padding: 8px 15px;
    background: #e9ecef;
    border-radius: 20px;
    cursor: pointer;
    transition: all 0.2s;
}
.quick-amount:hover, .quick-amount.active {
    background: #6777ef;
    color: white;
}
.customer-item {
    padding: 10px;
    border-bottom: 1px solid #eee;
    cursor: pointer;
}
.customer-item:hover {
    background: #f8f9fa;
}
.loading {
    display: none;
}
.fee-summary {
    background: #f8f9ff;
    border-radius: 10px;
    padding: 15px;
    margin-top: 15px;
}
</style>
@endpush

@section('main')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Quick Transaction</h1>
            <div class="section-header-button">
                <a href="{{ route('quick-transaction.history') }}" class="btn btn-success">
                    <i class="fas fa-history"></i> History
                </a>
            </div>
        </div>

        <div class="section-body">
            <!-- Loket Info -->
            <div class="row mb-3">
                <div class="col-md-12">
                    <div class="alert alert-info">
                        <strong>{{ $loket_info->nama_loket }}</strong> 
                        | Saldo Cash: <strong>{{ formatPrice($loket_info->saldo_cash) }}</strong>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Transaction Type Selection -->
                <div class="col-md-12 mb-4">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card transaction-card" data-type="transfer">
                                <div class="card-body text-center">
                                    <i class="fas fa-exchange-alt fa-3x text-primary mb-3"></i>
                                    <h5>Transfer Uang</h5>
                                    <p class="text-muted">Transfer antar bank</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card transaction-card" data-type="payment">
                                <div class="card-body text-center">
                                    <i class="fas fa-credit-card fa-3x text-success mb-3"></i>
                                    <h5>Pembayaran</h5>
                                    <p class="text-muted">PLN, Pulsa, PDAM, dll</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="card" id="transaction-form" style="display: none;">
                        <div class="card-header">
                            <h4 id="form-title">Transaksi</h4>
                        </div>
                        
                        <form id="quick-transaction-form">
                            @csrf
                            <input type="hidden" name="type" id="transaction-type">
                            
                            <div class="card-body">
                                <!-- Product Selection -->
                                <div class="form-group">
                                    <label>Pilih Produk</label>
                                    <select class="form-control select2" name="product_id" id="product-select" required>
                                        <option value="">-- Pilih Produk --</option>
                                    </select>
                                </div>

                                <!-- Quick Amount Buttons -->
                                <div class="form-group">
                                    <label>Nominal</label>
                                    <div class="mb-2" id="quick-amounts">
                                        <!-- Will be populated by JavaScript -->
                                    </div>
                                    <input type="number" class="form-control" name="nominal" id="nominal" 
                                           placeholder="Masukkan nominal" min="1000" required>
                                </div>

                                <!-- Transfer specific fields -->
                                <div id="transfer-fields" style="display: none;">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Bank Asal</label>
                                                <input type="text" class="form-control" name="bank_asal" 
                                                       placeholder="Contoh: BRI">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Rekening Asal</label>
                                                <input type="text" class="form-control" name="rekening_asal" 
                                                       placeholder="Nomor rekening">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Bank Tujuan (for both types) -->
                                <div class="row" id="destination-fields" style="display: none;">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Bank/Provider Tujuan</label>
                                            <input type="text" class="form-control" name="bank_tujuan" 
                                                   placeholder="Contoh: BCA, PLN, Telkomsel" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Nomor Tujuan</label>
                                            <input type="text" class="form-control" name="rekening_tujuan" 
                                                   placeholder="Rekening/ID Pelanggan/No HP">
                                        </div>
                                    </div>
                                </div>

                                <!-- Customer Selection -->
                                <div class="form-group">
                                    <label>Pelanggan</label>
                                    <div class="input-group">
                                        <select class="form-control select2" name="pelanggan_id" id="customer-select" required>
                                            <option value="">-- Pilih Pelanggan --</option>
                                            @foreach($recent_customers as $customer)
                                            <option value="{{ $customer->id }}">
                                                {{ $customer->kode_pelanggan }} - {{ $customer->nama_pelanggan }}
                                            </option>
                                            @endforeach
                                        </select>
                                        <div class="input-group-append">
                                            <button class="btn btn-outline-secondary" type="button" id="search-customer">
                                                <i class="fas fa-search"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Cash/Non-Cash -->
                                <div class="form-group">
                                    <label>Jenis Transaksi</label>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="custom-control custom-radio">
                                                <input type="radio" id="cash-in" name="is_cash" value="Y" class="custom-control-input">
                                                <label class="custom-control-label" for="cash-in">
                                                    <strong class="text-success">Cash In</strong> - Terima uang
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="custom-control custom-radio">
                                                <input type="radio" id="cash-out" name="is_cash" value="N" class="custom-control-input">
                                                <label class="custom-control-label" for="cash-out">
                                                    <strong class="text-danger">Cash Out</strong> - Bayar/Kirim uang
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Fee Bank (optional) -->
                                <div class="form-group">
                                    <label>Fee Bank (Opsional)</label>
                                    <input type="number" class="form-control" name="fee_bank" id="fee-bank" 
                                           placeholder="0" min="0">
                                </div>

                                <!-- Fee Summary -->
                                <div class="fee-summary" id="fee-summary" style="display: none;">
                                    <h6>Ringkasan Biaya</h6>
                                    <div class="row">
                                        <div class="col-6">
                                            <small>Nominal:</small><br>
                                            <strong id="summary-nominal">Rp 0</strong>
                                        </div>
                                        <div class="col-6">
                                            <small>Fee Admin:</small><br>
                                            <strong id="summary-fee-admin">Rp 0</strong>
                                        </div>
                                        <div class="col-6">
                                            <small>Fee Bank:</small><br>
                                            <strong id="summary-fee-bank">Rp 0</strong>
                                        </div>
                                        <div class="col-6">
                                            <small>Total:</small><br>
                                            <strong class="text-primary" id="summary-total">Rp 0</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary btn-lg btn-block">
                                    <i class="fas fa-check-circle"></i> 
                                    <span class="btn-text">Proses Transaksi</span>
                                    <span class="loading">
                                        <i class="fas fa-spinner fa-spin"></i> Processing...
                                    </span>
                                </button>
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
<script src="{{ asset('library/select2/dist/js/select2.full.min.js') }}"></script>
<script>
$(document).ready(function() {
    let transactionType = '';
    let transferCategories = @json($transfer_categories);
    let paymentProducts = @json($payment_products);
    
    // Initialize Select2
    $('.select2').select2();
    
    // Transaction type selection
    $('.transaction-card').click(function() {
        $('.transaction-card').removeClass('active');
        $(this).addClass('active');
        
        transactionType = $(this).data('type');
        $('#transaction-type').val(transactionType);
        $('#transaction-form').show();
        
        // Update form title and populate products
        if (transactionType === 'transfer') {
            $('#form-title').text('Transfer Uang');
            populateTransferProducts();
            $('#transfer-fields').show();
            generateQuickAmounts([50000, 100000, 200000, 500000, 1000000]);
        } else {
            $('#form-title').text('Pembayaran');
            populatePaymentProducts();
            $('#transfer-fields').hide();
            generateQuickAmounts([20000, 50000, 100000, 200000, 500000]);
        }
        
        $('#destination-fields').show();
        resetForm();
    });
    
    // Populate transfer products
    function populateTransferProducts() {
        let options = '<option value="">-- Pilih Kategori Transfer --</option>';
        transferCategories.forEach(function(category) {
            options += `<option value="${category.id}">${category.nama_categori}</option>`;
        });
        $('#product-select').html(options);
    }
    
    // Populate payment products
    function populatePaymentProducts() {
        let options = '<option value="">-- Pilih Jenis Pembayaran --</option>';
        paymentProducts.forEach(function(product) {
            options += `<option value="${product.id}">${product.nama_product}</option>`;
        });
        $('#product-select').html(options);
    }
    
    // Generate quick amount buttons
    function generateQuickAmounts(amounts) {
        let html = '';
        amounts.forEach(function(amount) {
            html += `<span class="quick-amount" data-amount="${amount}">Rp ${formatNumber(amount)}</span>`;
        });
        $('#quick-amounts').html(html);
    }
    
    // Quick amount selection
    $(document).on('click', '.quick-amount', function() {
        $('.quick-amount').removeClass('active');
        $(this).addClass('active');
        
        let amount = $(this).data('amount');
        $('#nominal').val(amount);
        calculateFees();
    });
    
    // Calculate fees when nominal or fee bank changes
    $('#nominal, #fee-bank, #product-select').on('input change', function() {
        calculateFees();
    });
    
    // Calculate fees function
    function calculateFees() {
        let productId = $('#product-select').val();
        let nominal = $('#nominal').val();
        let feeBank = $('#fee-bank').val() || 0;
        
        if (!productId || !nominal || nominal < 1000) {
            $('#fee-summary').hide();
            return;
        }
        
        $.ajax({
            url: '{{ route("quick-transaction.calculate-fees") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                type: transactionType,
                product_id: productId,
                nominal: nominal,
                fee_bank: feeBank
            },
            success: function(response) {
                updateFeeSummary(response, nominal);
            },
            error: function(xhr) {
                console.error('Fee calculation error:', xhr.responseJSON);
                $('#fee-summary').hide();
            }
        });
    }
    
    // Update fee summary display
    function updateFeeSummary(fees, nominal) {
        $('#summary-nominal').text('Rp ' + formatNumber(nominal));
        $('#summary-fee-admin').text(fees.formatted.fee_admin);
        $('#summary-fee-bank').text(fees.formatted.fee_bank);
        $('#summary-total').text(fees.formatted.total);
        $('#fee-summary').show();
    }
    
    // Form submission
    $('#quick-transaction-form').submit(function(e) {
        e.preventDefault();
        
        let btn = $(this).find('button[type="submit"]');
        btn.prop('disabled', true);
        btn.find('.btn-text').hide();
        btn.find('.loading').show();
        
        $.ajax({
            url: '{{ route("quick-transaction.store") }}',
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    // Show success message
                    alert(`Transaksi berhasil! Kode: ${response.transaction_code}`);
                    
                    // Reset form
                    resetForm();
                    $('.transaction-card').removeClass('active');
                    $('#transaction-form').hide();
                } else {
                    alert('Transaksi gagal: ' + response.message);
                }
            },
            error: function(xhr) {
                let message = xhr.responseJSON?.message || 'Terjadi kesalahan sistem';
                alert('Error: ' + message);
                console.error('Transaction error:', xhr.responseJSON);
            },
            complete: function() {
                btn.prop('disabled', false);
                btn.find('.btn-text').show();
                btn.find('.loading').hide();
            }
        });
    });
    
    // Customer search
    $('#search-customer').click(function() {
        let search = prompt('Cari pelanggan (nama/kode/HP):');
        if (search) {
            searchCustomers(search);
        }
    });
    
    // Search customers function
    function searchCustomers(query) {
        $.ajax({
            url: '{{ route("quick-transaction.search-customers") }}',
            method: 'GET',
            data: { q: query },
            success: function(customers) {
                let options = '<option value="">-- Pilih Pelanggan --</option>';
                customers.forEach(function(customer) {
                    options += `<option value="${customer.id}">
                        ${customer.kode_pelanggan} - ${customer.nama_pelanggan} (${customer.no_hp})
                    </option>`;
                });
                $('#customer-select').html(options);
            }
        });
    }
    
    // Reset form
    function resetForm() {
        $('#quick-transaction-form')[0].reset();
        $('#fee-summary').hide();
        $('.quick-amount').removeClass('active');
    }
    
    // Format number helper
    function formatNumber(num) {
        return new Intl.NumberFormat('id-ID').format(num);
    }
});
</script>
@endpush