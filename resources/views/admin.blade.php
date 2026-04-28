@extends('layouts.app')

@section('title', 'Admin Dashboard - Kelola Pesanan')

@section('content')
    <div class="container-fluid mt-4">
        <!-- Statistik Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white shadow">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Total Pesanan</h6>
                                <h2 class="mb-0" id="totalOrders">0</h2>
                            </div>
                            <i class="fas fa-shopping-cart fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-dark shadow">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Pesanan Baru</h6>
                                <h2 class="mb-0" id="newOrders">0</h2>
                            </div>
                            <i class="fas fa-clock fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white shadow">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Diproses</h6>
                                <h2 class="mb-0" id="processedOrders">0</h2>
                            </div>
                            <i class="fas fa-spinner fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white shadow">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Selesai</h6>
                                <h2 class="mb-0" id="completedOrders">0</h2>
                            </div>
                            <i class="fas fa-check-circle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Pesanan -->
        <div class="card shadow">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fas fa-list"></i> Manajemen Pesanan
                </h4>
                <div>
                    <button class="btn btn-sm btn-light me-2" onclick="loadOrders()">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
                    <button class="btn btn-sm btn-success" onclick="exportToExcel()">
                        <i class="fas fa-file-excel"></i> Export Excel
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Loading Spinner -->
                <div id="loadingSpinner" class="text-center py-5" style="display: none;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Memuat data...</p>
                </div>

                <!-- Error Message -->
                <div id="errorMessage" class="alert alert-danger" style="display: none;">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span id="errorText"></span>
                    <button class="btn btn-sm btn-outline-danger ms-3" onclick="loadOrders()">Coba Lagi</button>
                </div>

                <!-- Tabel Data -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="ordersTable">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nama Pemesan</th>
                                <th>WhatsApp</th>
                                <th>Email</th>
                                <th>Produk</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                                <th>Tanggal Dibuat</th>
                                <th>Terakhir Update</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="ordersTableBody">
                            <tr>
                                <td colspan="10" class="text-center text-muted py-5">
                                    <i class="fas fa-database fa-3x mb-3 d-block"></i>
                                    Belum ada data pesanan
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit -->
    <div class="modal fade" id="editModal" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title">
                        <i class="fas fa-edit"></i> Edit Pesanan
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editForm">
                        <input type="hidden" id="edit_id">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Pemesan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="edit_nama_pemesan" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nomor WhatsApp <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="edit_nomor_wa" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="edit_email" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Produk <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="edit_nama_produk" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jumlah <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="edit_jumlah" min="1" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select" id="edit_status">
                                    <option value="baru">Baru</option>
                                    <option value="diproses">Diproses</option>
                                    <option value="selesai">Selesai</option>
                                </select>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="button" class="btn btn-primary" onclick="updateOrder()">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Detail -->
    <div class="modal fade" id="detailModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-info-circle"></i> Detail Pesanan
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="detailContent">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Variabel global
        let allOrders = [];

        // Fungsi untuk memuat data
        function loadOrders() {
            // Tampilkan loading spinner
            $('#loadingSpinner').show();
            $('#errorMessage').hide();
            $('#ordersTableBody').html('');

            // Ambil data dari API
            $.ajax({
                url: '/api/orders',
                method: 'GET',
                dataType: 'json',
                timeout: 10000, // 10 seconds timeout
                success: function(response) {
                    console.log('Response received:', response);

                    if (response.success && response.data) {
                        allOrders = response.data;
                        updateStatistics(allOrders);
                        renderOrdersTable(allOrders);
                        showNotification('Data berhasil dimuat', 'success');
                    } else {
                        throw new Error(response.message || 'Invalid response format');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error details:', {
                        xhr,
                        status,
                        error
                    });

                    let errorMsg = '';
                    if (status === 'timeout') {
                        errorMsg = 'Waktu koneksi habis. Periksa koneksi Anda.';
                    } else if (xhr.status === 0) {
                        errorMsg =
                            'Tidak dapat terhubung ke server. Pastikan server Laravel berjalan di http://localhost:8000';
                    } else if (xhr.status === 404) {
                        errorMsg = 'API endpoint tidak ditemukan. Periksa route API.';
                    } else if (xhr.status === 500) {
                        errorMsg = 'Server error. Periksa log Laravel untuk detail.';
                    } else {
                        errorMsg = xhr.responseJSON?.message || error || 'Gagal memuat data';
                    }

                    $('#errorText').html(errorMsg);
                    $('#errorMessage').show();
                    showNotification(errorMsg, 'danger');
                },
                complete: function() {
                    $('#loadingSpinner').hide();
                }
            });
        }

        // Update statistik
        function updateStatistics(orders) {
            const total = orders.length;
            const baru = orders.filter(o => o.status === 'baru').length;
            const diproses = orders.filter(o => o.status === 'diproses').length;
            const selesai = orders.filter(o => o.status === 'selesai').length;

            $('#totalOrders').text(total);
            $('#newOrders').text(baru);
            $('#processedOrders').text(diproses);
            $('#completedOrders').text(selesai);
        }

        // Render tabel
        function renderOrdersTable(orders) {
            if (!orders || orders.length === 0) {
                $('#ordersTableBody').html(`
            <tr>
                <td colspan="10" class="text-center text-muted py-5">
                    <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                    Tidak ada data pesanan
                </td>
            </tr>
        `);
                return;
            }

            let html = '';
            orders.forEach(order => {
                let statusClass = '';
                let statusIcon = '';

                switch (order.status) {
                    case 'baru':
                        statusClass = 'bg-warning text-dark';
                        statusIcon = 'fa-clock';
                        break;
                    case 'diproses':
                        statusClass = 'bg-info text-white';
                        statusIcon = 'fa-spinner';
                        break;
                    case 'selesai':
                        statusClass = 'bg-success text-white';
                        statusIcon = 'fa-check-circle';
                        break;
                }

                const createdDate = new Date(order.created_at).toLocaleString('id-ID');
                const updatedDate = new Date(order.updated_at).toLocaleString('id-ID');

                html += `
            <tr>
                <td>${order.id}</td>
                <td><strong>${escapeHtml(order.nama_pemesan)}</strong></td>
                <td>${escapeHtml(order.nomor_wa)}</td>
                <td>${escapeHtml(order.email)}</td>
                <td>${escapeHtml(order.nama_produk)}</td>
                <td class="text-center">${order.jumlah}</td>
                <td>
                    <span class="badge ${statusClass}">
                        <i class="fas ${statusIcon}"></i> 
                        ${order.status.toUpperCase()}
                    </span>
                </td>
                <td>${createdDate}</td>
                <td>${updatedDate}</td>
                <td>
                    <div class="btn-group btn-group-sm" role="group">
                        <button class="btn btn-info" onclick="viewOrder(${order.id})" title="Detail">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="btn btn-warning" onclick="editOrder(${order.id})" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-danger" onclick="deleteOrder(${order.id})" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
            });

            $('#ordersTableBody').html(html);
        }

        // Escape HTML untuk keamanan
        function escapeHtml(text) {
            if (!text) return '';
            const map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            };
            return text.replace(/[&<>"']/g, function(m) {
                return map[m];
            });
        }

        // View order detail
        function viewOrder(id) {
            const order = allOrders.find(o => o.id == id);
            if (order) {
                const detailHtml = `
            <table class="table table-bordered">
                <tr>
                    <th width="35%">ID Pesanan</th>
                    <td>#${order.id}</td>
                </tr>
                <tr>
                    <th>Nama Pemesan</th>
                    <td>${escapeHtml(order.nama_pemesan)}</td>
                </tr>
                <tr>
                    <th>Nomor WhatsApp</th>
                    <td>${escapeHtml(order.nomor_wa)}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>${escapeHtml(order.email)}</td>
                </tr>
                <tr>
                    <th>Nama Produk</th>
                    <td>${escapeHtml(order.nama_produk)}</td>
                </tr>
                <tr>
                    <th>Jumlah</th>
                    <td>${order.jumlah}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>${order.status.toUpperCase()}</td>
                </tr>
                <tr>
                    <th>Tanggal Dibuat</th>
                    <td>${new Date(order.created_at).toLocaleString('id-ID')}</td>
                </tr>
                <tr>
                    <th>Terakhir Update</th>
                    <td>${new Date(order.updated_at).toLocaleString('id-ID')}</td>
                </tr>
            </table>
        `;
                $('#detailContent').html(detailHtml);
                $('#detailModal').modal('show');
            }
        }

        // Edit order
        function editOrder(id) {
            const order = allOrders.find(o => o.id == id);
            if (order) {
                $('#edit_id').val(order.id);
                $('#edit_nama_pemesan').val(order.nama_pemesan);
                $('#edit_nomor_wa').val(order.nomor_wa);
                $('#edit_email').val(order.email);
                $('#edit_nama_produk').val(order.nama_produk);
                $('#edit_jumlah').val(order.jumlah);
                $('#edit_status').val(order.status);
                $('#editModal').modal('show');
            }
        }

        // Update order
        function updateOrder() {
            const id = $('#edit_id').val();
            const data = {
                nama_pemesan: $('#edit_nama_pemesan').val(),
                nomor_wa: $('#edit_nomor_wa').val(),
                email: $('#edit_email').val(),
                nama_produk: $('#edit_nama_produk').val(),
                jumlah: parseInt($('#edit_jumlah').val()),
                status: $('#edit_status').val(),
                _method: 'PUT'
            };

            // Validasi sederhana
            if (!data.nama_pemesan || !data.nomor_wa || !data.email || !data.nama_produk) {
                showNotification('Semua field harus diisi!', 'danger');
                return;
            }

            $.ajax({
                url: `/api/orders/${id}`,
                method: 'POST',
                data: data,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        showNotification(response.message, 'success');
                        $('#editModal').modal('hide');
                        loadOrders(); // Reload data
                    } else {
                        showNotification(response.message || 'Gagal mengupdate', 'danger');
                    }
                },
                error: function(xhr) {
                    const error = xhr.responseJSON;
                    showNotification(error?.message || 'Gagal mengupdate pesanan', 'danger');
                }
            });
        }

        // Delete order
        function deleteOrder(id) {
            if (confirm('Apakah Anda yakin ingin menghapus pesanan ini? Tindakan ini tidak dapat dibatalkan.')) {
                $.ajax({
                    url: `/api/orders/${id}`,
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            showNotification(response.message, 'success');
                            loadOrders(); // Reload data
                        } else {
                            showNotification(response.message || 'Gagal menghapus', 'danger');
                        }
                    },
                    error: function(xhr) {
                        const error = xhr.responseJSON;
                        showNotification(error?.message || 'Gagal menghapus pesanan', 'danger');
                    }
                });
            }
        }

        // Export to Excel
        function exportToExcel() {
            if (!allOrders || allOrders.length === 0) {
                showNotification('Tidak ada data untuk diexport', 'warning');
                return;
            }

            let csv = "ID,Nama Pemesan,Nomor WA,Email,Nama Produk,Jumlah,Status,Tanggal Dibuat\n";
            allOrders.forEach(order => {
                csv +=
                    `${order.id},${order.nama_pemesan},${order.nomor_wa},${order.email},${order.nama_produk},${order.jumlah},${order.status},${order.created_at}\n`;
            });

            const blob = new Blob([csv], {
                type: 'text/csv'
            });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `orders_${new Date().toISOString().slice(0,19)}.csv`;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);

            showNotification('Data berhasil diexport', 'success');
        }

        // Cek koneksi ke server Laravel
        function checkConnection() {
            $.ajax({
                url: '/api/orders',
                method: 'GET',
                timeout: 5000,
                success: function() {
                    console.log('Connection to Laravel API successful');
                },
                error: function() {
                    showNotification(
                        'Tidak dapat terhubung ke server Laravel. Pastikan server berjalan di port 8000',
                        'warning');
                }
            });
        }

        // Load data when page ready
        $(document).ready(function() {
            console.log('Admin page loaded');
            loadOrders();
            checkConnection();

            // Auto refresh every 30 seconds
            setInterval(loadOrders, 30000);
        });
    </script>
@endpush
