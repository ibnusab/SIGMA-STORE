<?php
include 'includes/admin_header.php';
?>

<!-- Statistics Cards Row -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6 col-12">
        <div class="card-modern p-4 d-flex align-items-center justify-content-between">
            <div>
                <span class="text-muted-custom small fw-semibold d-block mb-1">TOTAL PRODUK</span>
                <h3 class="fw-bold mb-0" id="statProducts">0</h3>
            </div>
            <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                <i class="fa-solid fa-boxes-stacked fs-4"></i>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 col-12">
        <div class="card-modern p-4 d-flex align-items-center justify-content-between">
            <div>
                <span class="text-muted-custom small fw-semibold d-block mb-1">TOTAL CUSTOMER</span>
                <h3 class="fw-bold mb-0" id="statCustomers">0</h3>
            </div>
            <div class="rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                <i class="fa-solid fa-user-group fs-4"></i>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 col-12">
        <div class="card-modern p-4 d-flex align-items-center justify-content-between">
            <div>
                <span class="text-muted-custom small fw-semibold d-block mb-1">TOTAL PESANAN</span>
                <h3 class="fw-bold mb-0" id="statOrders">0</h3>
            </div>
            <div class="rounded-circle bg-warning-subtle text-warning d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                <i class="fa-solid fa-file-invoice-dollar fs-4"></i>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 col-12">
        <div class="card-modern p-4 d-flex align-items-center justify-content-between">
            <div>
                <span class="text-muted-custom small fw-semibold d-block mb-1">TOTAL PENJUALAN</span>
                <h4 class="fw-bold mb-0 text-primary" id="statSales">Rp 0</h4>
            </div>
            <div class="rounded-circle bg-danger-subtle text-danger d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                <i class="fa-solid fa-money-bill-trend-up fs-4"></i>
            </div>
        </div>
    </div>
</div>

<!-- Secondary stats (Revenue Breakdown) -->
<div class="row g-4 mb-4">
    <div class="col-md-4 col-12">
        <div class="card-modern p-3 bg-gradient-primary text-white border-0">
            <span class="small fw-light d-block mb-1 text-white-50">PENDAPATAN HARI INI</span>
            <h4 class="fw-bold mb-0" id="statRevenueToday">Rp 0</h4>
        </div>
    </div>
    <div class="col-md-4 col-12">
        <div class="card-modern p-3 bg-dark text-white border-0">
            <span class="small fw-light d-block mb-1 text-white-50">PENDAPATAN BULAN INI</span>
            <h4 class="fw-bold mb-0 text-warning" id="statRevenueMonth">Rp 0</h4>
        </div>
    </div>
    <div class="col-md-4 col-12">
        <div class="card-modern p-3 bg-light border border-custom">
            <span class="small text-muted-custom d-block mb-1">PENDAPATAN TAHUN INI</span>
            <h4 class="fw-bold mb-0 text-success" id="statRevenueYear">Rp 0</h4>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="row g-4 mb-4">
    <!-- Sales graph -->
    <div class="col-lg-8 col-12">
        <div class="card-modern p-4">
            <h5 class="fw-bold mb-4 d-flex align-items-center gap-2">
                <i class="fa-solid fa-chart-line text-primary"></i> Grafik Penjualan Bulanan
            </h5>
            <div style="height: 300px; position: relative;">
                <canvas id="salesChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Quick action links -->
    <div class="col-lg-4 col-12">
        <div class="card-modern p-4 h-100">
            <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
                <i class="fa-solid fa-bolt text-warning"></i> Tindakan Cepat
            </h5>
            <div class="d-flex flex-column gap-2 mt-4">
                <a href="/admin/produk.php?action=add" class="btn btn-primary text-start rounded p-3 d-flex align-items-center gap-2 shadow-sm">
                    <i class="fa-solid fa-circle-plus"></i> Tambah Produk Baru
                </a>
                <a href="/admin/pesanan.php" class="btn btn-outline-primary text-start rounded p-3 d-flex align-items-center gap-2 bg-white">
                    <i class="fa-solid fa-clipboard-check"></i> Verifikasi Pesanan Pending
                </a>
                <button class="btn btn-outline-secondary text-start rounded p-3 d-flex align-items-center gap-2 bg-white text-dark border-custom" id="btnAdminBackupDb">
                    <i class="fa-solid fa-database-backup text-success"></i> Backup Database (.SQL)
                </button>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Orders -->
    <div class="col-lg-7 col-12">
        <div class="card-modern p-4">
            <h5 class="fw-bold mb-3">Pesanan Terbaru</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr class="text-muted-custom">
                            <th>Kode Order</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="recentOrdersTableBody">
                        <tr>
                            <td colspan="4" class="text-center py-4">Memuat data pesanan...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- System Logs -->
    <div class="col-lg-5 col-12">
        <div class="card-modern p-4">
            <h5 class="fw-bold mb-3 d-flex align-items-center justify-content-between">
                <span>Aktivitas Sistem Terbaru</span>
                <i class="fa-solid fa-clock-rotate-left text-muted small"></i>
            </h5>
            <div class="d-flex flex-column gap-3 overflow-auto" style="max-height: 280px;" id="activityLogsList">
                <p class="text-center text-muted-custom py-3">Memuat riwayat log...</p>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Override page titles
    $("#adminPageTitle").text("Control Center Dashboard");
    $("#adminPageSubtitle").text("Ikhtisar ringkas statistik performa Sigma Store");

    const loadDashboardData = () => {
        $.get("/api/reports.php", function(resp) {
            // Populate stats
            $("#statProducts").text(resp.summary.totalProduk);
            $("#statCustomers").text(resp.summary.totalCustomer);
            $("#statOrders").text(resp.summary.totalPesanan);
            $("#statSales").text(formatRupiah(resp.summary.totalPenjualan));
            
            $("#statRevenueToday").text(formatRupiah(resp.summary.pendapatanHariIni));
            $("#statRevenueMonth").text(formatRupiah(resp.summary.pendapatanBulanIni));
            $("#statRevenueYear").text(formatRupiah(resp.summary.pendapatanTahunIni));

            // Populate Logs
            let logsHtml = "";
            resp.recentLogs.forEach(log => {
                logsHtml += `
                    <div class="border-bottom border-custom pb-2">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="badge bg-primary-subtle text-primary small rounded-pill">${log.aktivitas}</span>
                            <span class="text-muted-custom small" style="font-size: 0.7rem;">${log.created_at}</span>
                        </div>
                        <p class="mb-0 small text-dark">${log.detail}</p>
                    </div>
                `;
            });
            $("#activityLogsList").html(logsHtml);

            // Populate Chart.js
            const ctx = document.getElementById('salesChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: resp.salesMonthly.map(s => s.bulan),
                    datasets: [{
                        label: 'Penjualan (IDR)',
                        data: resp.salesMonthly.map(s => s.total),
                        borderColor: '#2563EB',
                        backgroundColor: 'rgba(37, 99, 235, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(0, 0, 0, 0.05)' },
                            ticks: {
                                callback: function(value) {
                                    return formatRupiah(value);
                                }
                            }
                        },
                        x: { grid: { display: false } }
                    }
                }
            });
        });

        // Load recent orders
        $.get("/api/orders.php", function(orders) {
            if (orders.length === 0) {
                $("#recentOrdersTableBody").html(`<tr><td colspan="4" class="text-center py-4 text-muted">Belum ada pesanan terbaru.</td></tr>`);
                return;
            }

            let ordersHtml = "";
            orders.slice(0, 5).forEach(order => {
                let statusBadge = "";
                if (order.status_order === "pending") statusBadge = `<span class="badge bg-warning text-dark">Pending</span>`;
                else if (order.status_order === "diproses") statusBadge = `<span class="badge bg-primary">Diproses</span>`;
                else if (order.status_order === "dikirim") statusBadge = `<span class="badge bg-info">Dikirim</span>`;
                else if (order.status_order === "selesai") statusBadge = `<span class="badge bg-success">Selesai</span>`;
                else statusBadge = `<span class="badge bg-danger">Batal</span>`;

                ordersHtml += `
                    <tr>
                        <td><a href="/admin/pesanan.php?search=${order.kode_order}" class="fw-bold text-decoration-none text-gradient">${order.kode_order}</a></td>
                        <td class="small text-muted-custom">${order.tanggal_order.split(' ')[0]}</td>
                        <td class="fw-semibold text-primary">${formatRupiah(order.total_bayar)}</td>
                        <td>${statusBadge}</td>
                    </tr>
                `;
            });
            $("#recentOrdersTableBody").html(ordersHtml);
        });
    };

    loadDashboardData();

    // Trigger backup click
    $("#btnAdminBackupDb").click(function(e) {
        e.preventDefault();
        
        Swal.fire({
            title: 'Ekspor database?',
            text: 'Tindakan ini akan membuat salinan backup SQL database SIGMA STORE Anda.',
            icon: 'info',
            showCancelButton: true,
            confirmButtonColor: '#2563EB',
            confirmButtonText: 'Backup Sekarang'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({ title: 'Memproses...', didOpen: () => { Swal.showLoading() } });
                
                $.post("/api/admin/database-backup.php", function(resp) {
                    Swal.close();
                    Swal.fire({
                        icon: 'success',
                        title: 'Backup Sukses!',
                        html: `${resp.message}<br><br><a href="${resp.download_link}" download class="btn btn-primary rounded btn-sm"><i class="fa fa-download"></i> Unduh File SQL</a>`
                    });
                });
            }
        });
    });
});
</script>

<?php
include 'includes/admin_footer.php';
?>
