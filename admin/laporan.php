<?php
include 'includes/admin_header.php';
?>

<!-- Filter Card -->
<div class="card-modern p-4 mb-4">
    <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
        <i class="fa-solid fa-filter text-primary"></i> Filter Periode Penjualan
    </h5>
    
    <form id="formFilterLaporan" class="row g-3 align-items-end">
        <div class="col-md-4 col-12">
            <label for="startDate" class="form-label small text-muted-custom fw-semibold">Tanggal Mulai:</label>
            <input type="date" class="form-control border-custom" id="startDate" required>
        </div>
        <div class="col-md-4 col-12">
            <label for="endDate" class="form-label small text-muted-custom fw-semibold">Tanggal Selesai:</label>
            <input type="date" class="form-control border-custom" id="endDate" required>
        </div>
        <div class="col-md-4 col-12 d-flex gap-2">
            <button type="submit" class="btn btn-primary w-100 py-2.5 rounded d-flex align-items-center justify-content-center gap-2">
                <i class="fa fa-sync"></i> Tampilkan Laporan
            </button>
            <button type="button" class="btn btn-outline-secondary w-50" id="btnResetFilter">Reset</button>
        </div>
    </form>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-4 col-12">
        <div class="card-modern p-4 d-flex align-items-center justify-content-between border-start border-primary border-5">
            <div>
                <span class="small text-muted-custom d-block mb-1">TOTAL OMSET</span>
                <h4 class="fw-bold text-primary mb-0" id="reportOmset">Rp 0</h4>
            </div>
            <i class="fa-solid fa-coins fs-2 text-primary opacity-50"></i>
        </div>
    </div>
    <div class="col-md-4 col-12">
        <div class="card-modern p-4 d-flex align-items-center justify-content-between border-start border-success border-5">
            <div>
                <span class="small text-muted-custom d-block mb-1">TOTAL TRANSAKSI</span>
                <h4 class="fw-bold text-success mb-0" id="reportTransactions">0 Transaksi</h4>
            </div>
            <i class="fa-solid fa-cash-register fs-2 text-success opacity-50"></i>
        </div>
    </div>
    <div class="col-md-4 col-12">
        <div class="card-modern p-4 d-flex align-items-center justify-content-between border-start border-warning border-5">
            <div>
                <span class="small text-muted-custom d-block mb-1">UNIT TERJUAL</span>
                <h4 class="fw-bold text-warning mb-0" id="reportUnits">0 Unit</h4>
            </div>
            <i class="fa-solid fa-box-open fs-2 text-warning opacity-50"></i>
        </div>
    </div>
</div>

<!-- Chart & Details row -->
<div class="row g-4 mb-4">
    <div class="col-lg-8 col-12">
        <div class="card-modern p-4 h-100">
            <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
                <i class="fa-solid fa-chart-line text-primary"></i> Grafik Pendapatan Penjualan
            </h5>
            <div style="height: 280px; position: relative;">
                <canvas id="reportChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-12">
        <div class="card-modern p-4 h-100">
            <h5 class="fw-bold mb-3">Tindakan Ekspor</h5>
            <p class="small text-muted-custom mb-4">Unduh salinan data laporan ini ke dalam format PDF standar ataupun Excel untuk kebutuhan arsip dan pembukuan perusahaan.</p>
            
            <div class="d-flex flex-column gap-2">
                <button class="btn btn-outline-danger p-3 text-start rounded d-flex align-items-center gap-2 shadow-sm bg-white" id="btnExportPDF">
                    <i class="fa-solid fa-file-pdf text-danger fs-4"></i> Ekspor Laporan ke PDF
                </button>
                <button class="btn btn-outline-success p-3 text-start rounded d-flex align-items-center gap-2 shadow-sm bg-white" id="btnExportExcel">
                    <i class="fa-solid fa-file-excel text-success fs-4"></i> Ekspor Laporan ke Excel
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Transactions details Table -->
<div class="card-modern p-4">
    <h5 class="fw-bold mb-3">Detil Transaksi Laporan</h5>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr class="text-muted-custom border-bottom">
                    <th>Kode Order</th>
                    <th>Nama Penerima</th>
                    <th>Tanggal Order</th>
                    <th>Ekspedisi</th>
                    <th class="text-end">Jumlah Pembayaran</th>
                </tr>
            </thead>
            <tbody id="reportTableBody">
                <tr>
                    <td colspan="5" class="text-center py-4">Pilih filter periode terlebih dahulu atau klik Tampilkan Laporan.</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script>
$(document).ready(function() {
    $("#adminPageTitle").text("Laporan Analitik Penjualan");
    $("#adminPageSubtitle").text("Monitoring performa pendapatan omset, jumlah pesanan, dan konversi profit");

    // Default dates (current month)
    const today = new Date();
    const firstDay = new Date(today.getFullYear(), today.getMonth(), 1).toISOString().split('T')[0];
    const lastDay = today.toISOString().split('T')[0];

    $("#startDate").val(firstDay);
    $("#endDate").val(lastDay);

    let currentChart = null;

    const renderChart = (labels, data) => {
        const ctx = document.getElementById('reportChart').getContext('2d');
        
        if (currentChart) {
            currentChart.destroy();
        }

        currentChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Omset Penjualan (IDR)',
                    data: data,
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
                            callback: function(value) { return formatRupiah(value); }
                        }
                    },
                    x: { grid: { display: false } }
                }
            }
        });
    };

    const loadReportData = () => {
        const start = $("#startDate").val();
        const end = $("#endDate").val();

        Swal.fire({
            title: 'Menganalisis Data...',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading() }
        });

        $.ajax({
            url: "/api/reports.php",
            method: "GET",
            data: {
                start_date: start,
                end_date: end
            },
            success: function(resp) {
                Swal.close();
                // Update statistic boxes
                $("#reportOmset").text(formatRupiah(resp.summary.totalPenjualan));
                $("#reportTransactions").text(resp.summary.totalPesanan + " Transaksi");
                $("#reportUnits").text(resp.summary.totalUnitsSold + " Unit");

                // Update details table
                $.get(`/api/orders.php?start_date=${start}&end_date=${end}`, function(orders) {
                    let tableHtml = "";
                    if (orders.length === 0) {
                        tableHtml = `<tr><td colspan="5" class="text-center py-4 text-muted">Tidak ada transaksi pada periode ini.</td></tr>`;
                    } else {
                        orders.forEach(o => {
                            tableHtml += `
                                <tr class="border-bottom border-custom">
                                    <td><strong class="text-gradient">${o.kode_order}</strong></td>
                                    <td class="small fw-semibold text-dark">${o.alamat_pengiriman.split(' - ')[0]}</td>
                                    <td class="small text-muted-custom">${o.tanggal_order}</td>
                                    <td class="small">${o.kurir_info}</td>
                                    <td class="text-end fw-bold text-primary">${formatRupiah(o.total_bayar)}</td>
                                </tr>
                            `;
                        });
                    }
                    $("#reportTableBody").html(tableHtml);
                });

                // Render Chart graph
                const labels = resp.salesMonthly.map(s => s.bulan);
                const data = resp.salesMonthly.map(s => s.total);
                renderChart(labels, data);
            }
        });
    };

    loadReportData();

    $("#formFilterLaporan").submit(function(e) {
        e.preventDefault();
        loadReportData();
    });

    $("#btnResetFilter").click(function() {
        $("#startDate").val(firstDay);
        $("#endDate").val(lastDay);
        loadReportData();
    });

    // Action button triggers
    $("#btnExportPDF").click(function() {
        const start = $("#startDate").val();
        const end = $("#endDate").val();
        
        // Open print window
        const printUrl = `/admin/cetak-laporan.php?start_date=${start}&end_date=${end}&autoprint=1`;
        window.open(printUrl, '_blank');
    });

    $("#btnExportExcel").click(function() {
        const start = $("#startDate").val();
        const end = $("#endDate").val();

        Swal.fire({
            title: 'Mengekspor Laporan Excel...',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });

        $.get(`/api/orders.php?start_date=${start}&end_date=${end}`, function(orders) {
            Swal.close();
            let csvContent = "data:text/csv;charset=utf-8,";
            csvContent += "Kode Order,Tanggal Order,Penerima,Ekspedisi,Metode Pembayaran,Status,Total Bayar (IDR)\n";

            orders.forEach(o => {
                const penerima = o.alamat_pengiriman ? o.alamat_pengiriman.split(' - ')[0].replace(/,/g, ' ') : 'Pelanggan';
                const kurir = (o.kurir_info || '-').replace(/,/g, ' ');
                const metode = o.pembayaran ? o.pembayaran.metode_pembayaran.toUpperCase() : 'TRANSFER';
                csvContent += `"${o.kode_order}","${o.tanggal_order}","${penerima}","${kurir}","${metode}","${o.status_order}",${o.total_bayar}\n`;
            });

            const encodedUri = encodeURI(csvContent);
            const link = document.createElement("a");
            link.setAttribute("href", encodedUri);
            link.setAttribute("download", `Laporan_Penjualan_${start}_sd_${end}.csv`);
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);

            showToast("Laporan Excel (CSV) berhasil diunduh!", "success");
        });
    });
});
</script>

<?php
include 'includes/admin_footer.php';
?>
