@extends('layouts.app')

@section('title', 'Form Pemesanan Produk')

@section('content')
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Form Pemesanan Produk</h4>
                    </div>
                    <div class="card-body">
                        <form id="orderForm">
                            @csrf
                            <div class="mb-3">
                                <label for="nama_pemesan" class="form-label">Nama Pemesan *</label>
                                <input type="text" class="form-control" id="nama_pemesan" name="nama_pemesan" required>
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="mb-3">
                                <label for="nomor_wa" class="form-label">Nomor WhatsApp *</label>
                                <input type="text" class="form-control" id="nomor_wa" name="nomor_wa"
                                    placeholder="081234567890" required>
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="mb-3">
                                <label for="nama_produk" class="form-label">Nama Produk *</label>
                                <select class="form-select" id="nama_produk" name="nama_produk" required>
                                    <option value="">Pilih Produk</option>
                                    <option value="Produk A">Produk A - Rp 100.000</option>
                                    <option value="Produk B">Produk B - Rp 150.000</option>
                                    <option value="Produk C">Produk C - Rp 200.000</option>
                                    <option value="Produk D">Produk D - Rp 250.000</option>
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="mb-3">
                                <label for="jumlah" class="form-label">Jumlah *</label>
                                <input type="number" class="form-control" id="jumlah" name="jumlah" min="1"
                                    value="1" required>
                                <div class="invalid-feedback"></div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-shopping-cart"></i> Pesan Sekarang
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#orderForm').on('submit', function(e) {
                e.preventDefault();

                // Reset validation
                $('.is-invalid').removeClass('is-invalid');
                $('.invalid-feedback').text('');

                // Disable submit button
                const submitBtn = $(this).find('button[type="submit"]');
                submitBtn.prop('disabled', true).html(
                '<i class="fas fa-spinner fa-spin"></i> Memproses...');

                $.ajax({
                    url: '/api/orders',
                    method: 'POST',
                    data: $(this).serialize(),
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        showNotification(response.message, 'success');
                        $('#orderForm')[0].reset();
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON.errors;
                            $.each(errors, function(field, messages) {
                                const input = $(`#${field}`);
                                input.addClass('is-invalid');
                                input.next('.invalid-feedback').text(messages[0]);
                            });
                            showNotification('Mohon periksa kembali form Anda', 'danger');
                        } else {
                            showNotification('Terjadi kesalahan, silakan coba lagi', 'danger');
                        }
                    },
                    complete: function() {
                        submitBtn.prop('disabled', false).html(
                            '<i class="fas fa-shopping-cart"></i> Pesan Sekarang');
                    }
                });
            });
        });
    </script>
@endpush
