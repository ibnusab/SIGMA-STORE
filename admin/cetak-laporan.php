<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan & Penjualan - Cetak PDF</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #1e293b;
            background-color: #f8fafc;
        }

        .report-card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            padding: 30px;
            max-width: 1000px;
            margin: 30px auto;
        }

        .header-border {
            border-bottom: 3px double #cbd5e1;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }

        .table-report th {
            background-color: #f1f5f9 !important;
            color: #334155;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #cbd5e1;
        }

        .table-report td {
            font-size: 13.5px;
            vertical-align: middle;
        }

        .summary-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 15px;
        }

        @media print {
            body {
                background-color: #ffffff !important;
            }
            .no-print {
                display: none !important;
            }
            .report-card {
                box-shadow: none !important;
                padding: 0 !important;
                margin: 0 !important;
                max-width: 100% !important;
            }
            .page-break {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>

    <!-- Non-Print Toolbar -->
    <div class="no-print bg-dark text-white py-3 px-4 sticky-top shadow d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
            <i class="fa-solid fa-file-pdf text-danger fs-4"></i>
            <div>
                <strong class="d-block text-white mb-0">Modul Cetak Laporan Keuangan & Penjualan</strong>
                <small class="text-secondary" id="periodSubTitle">Memuat periode data...</small>
            </div>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-primary fw-bold px-3">
                <i class="fa-solid fa-print me-1"></i> Cetak / Simpan PDF
            </button>
            <button onclick="window.close()" class="btn btn-outline-light px-3">
                <i class="fa-solid fa-xmark me-1"></i> Tutup
            </button>
        </div>
    </div>

    <!-- Printable Container -->
    <div class="container-fluid">
        <div class="report-card">
            
            <!-- Company & Report Header -->
            <div class="row header-border align-items-center">
                <div class="col-8">
                    <h3 class="fw-bold text-primary mb-1 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-laptop-code"></i> TOKO ELECTRONIC & LAPTOP STORE
                    </h3>
                    <p class="mb-0 text-secondary small">
                        Jl. Sudirman No. 123, Jakarta Selatan, DKI Jakarta 12190<br>
                        Email: info@tokoelectronic.com | Telp/WA: (021) 555-0192 / 0812-3456-7890
                    </p>
                </div>
                <div class="col-4 text-end">
                    <span class="badge bg-primary fs-6 px-3 py-2 mb-2">LAPORAN KEUANGAN</span>
                    <div class="small text-muted">
                        <strong>No. Dokumen:</strong> <span id="docNo">LAP-2026-001</span><br>
                        <strong>Tgl Cetak:</strong> <span id="printDate">-</span>
                    </div>
                </div>
            </div>

            <!-- Report Meta Info -->
            <div class="row mb-4">
                <div class="col-6">
                    <div class="summary-box">
                        <small class="text-uppercase fw-bold text-muted d-block mb-1">Periode Laporan</small>
                        <h6 class="fw-bold mb-0 text-dark" id="reportPeriodText">01 Juli 2026 s/d 31 Juli 2026</h6>
                    </div>
                </div>
                <div class="col-6">
                    <div class="summary-box">
                        <small class="text-uppercase fw-bold text-muted d-block mb-1">Dicetak Oleh (Petugas)</small>
                        <h6 class="fw-bold mb-0 text-dark" id="printedByText">Administrator (Sistem Operasional)</h6>
                    </div>
                </div>
            </div>

            <!-- Executive Summary Stats -->
            <h5 class="fw-bold text-dark mb-3 border-bottom pb-2">
                <i class="fa-solid fa-chart-pie text-primary me-1"></i> Ringkasan Eksekutif Keuangan
            </h5>
            <div class="row g-3 mb-4">
                <div class="col-3">
                    <div class="border rounded p-3 text-center bg-light">
                        <small class="text-muted d-block mb-1 fw-semibold">TOTAL OMSET</small>
                        <h5 class="fw-bold text-primary mb-0" id="summaryOmset">Rp 0</h5>
                    </div>
                </div>
                <div class="col-3">
                    <div class="border rounded p-3 text-center bg-light">
                        <small class="text-muted d-block mb-1 fw-semibold">TOTAL TRANSAKSI</small>
                        <h5 class="fw-bold text-success mb-0" id="summaryOrders">0 Order</h5>
                    </div>
                </div>
                <div class="col-3">
                    <div class="border rounded p-3 text-center bg-light">
                        <small class="text-muted d-block mb-1 fw-semibold">TOTAL UNIT TERJUAL</small>
                        <h5 class="fw-bold text-warning mb-0" id="summaryUnits">0 Unit</h5>
                    </div>
                </div>
                <div class="col-3">
                    <div class="border rounded p-3 text-center bg-light">
                        <small class="text-muted d-block mb-1 fw-semibold">RATA-RATA ORDER</small>
                        <h5 class="fw-bold text-info mb-0" id="summaryAOV">Rp 0</h5>
                    </div>
                </div>
            </div>

            <!-- Detailed Sales Transactions Table -->
            <h5 class="fw-bold text-dark mb-3 border-bottom pb-2">
                <i class="fa-solid fa-list-check text-primary me-1"></i> Rincian Transaksi Penjualan
            </h5>
            <div class="table-responsive mb-4">
                <table class="table table-bordered table-report align-middle">
                    <thead>
                        <tr>
                            <th style="width: 40px;" class="text-center">No</th>
                            <th>Kode Order</th>
                            <th>Tanggal & Waktu</th>
                            <th>Pelanggan / Penerima</th>
                            <th>Metode Bayar</th>
                            <th>Kurir / Ekspedisi</th>
                            <th class="text-center">Status</th>
                            <th class="text-end">Total Bayar</th>
                        </tr>
                    </thead>
                    <tbody id="printTableBody">
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Memuat data transaksi...</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold bg-light">
                            <td colspan="7" class="text-end">TOTAL PENJUALAN KESELURUHAN:</td>
                            <td class="text-end text-primary fs-6" id="grandTotalFooter">Rp 0</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Signature & Authorization -->
            <div class="row pt-4 page-break">
                <div class="col-6 text-center">
                    <p class="small text-muted mb-5">
                        Mengetahui,<br>
                        <strong>Manager Keuangan & Operasional</strong>
                    </p>
                    <br><br>
                    <p class="fw-bold text-dark mb-0">( ___________________________ )</p>
                    <small class="text-muted">NIP. 19880211 202102 1 002</small>
                </div>
                <div class="col-6 text-center">
                    <p class="small text-muted mb-5">
                        Dibuat Oleh,<br>
                        <strong>Admin Penjualan & Sistem</strong>
                    </p>
                    <br><br>
                    <p class="fw-bold text-dark mb-0" id="signatureAdminName">( Administrator )</p>
                    <small class="text-muted">Tanggal: <span id="signatureDate">-</span></small>
                </div>
            </div>

            <!-- Footer note -->
            <div class="text-center text-muted small mt-5 pt-3 border-top">
                <em>Dokumen ini dicetak secara otomatis oleh Sistem Manajemen Penjualan & POS Laptop Store. Hak cipta dilindungi undang-undang.</em>
            </div>

        </div>
    </div>

    <script>
    $(document).ready(function() {
        const urlParams = new URLSearchParams(window.location.search);
        const startDate = urlParams.get('start_date') || '';
        const endDate = urlParams.get('end_date') || '';
        const autoPrint = urlParams.get('autoprint') === '1';

        const formatRupiah = (number) => {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(number);
        };

        const todayStr = new Date().toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
        $("#printDate").text(todayStr);
        $("#signatureDate").text(todayStr);

        const randDoc = 'LAP-' + new Date().getFullYear() + '-' + Math.floor(1000 + Math.random() * 9000);
        $("#docNo").text(randDoc);

        if (window.PHP_SESSION && window.PHP_SESSION.user) {
            $("#printedByText").text(window.PHP_SESSION.user.nama_lengkap + " (" + window.PHP_SESSION.user.role_name + ")");
            $("#signatureAdminName").text("( " + window.PHP_SESSION.user.nama_lengkap + " )");
        }

        let periodLabel = "Semua Periode";
        if (startDate && endDate) {
            periodLabel = `${startDate} s/d ${endDate}`;
        }
        $("#reportPeriodText").text(periodLabel);
        $("#periodSubTitle").text("Periode: " + periodLabel);

        // Fetch data
        $.ajax({
            url: "/api/reports.php",
            data: { start_date: startDate, end_date: endDate },
            success: function(resp) {
                $("#summaryOmset").text(formatRupiah(resp.summary.totalPenjualan));
                $("#summaryOrders").text(resp.summary.totalPesanan + " Order");
                $("#summaryUnits").text(resp.summary.totalUnitsSold + " Unit");

                const aov = resp.summary.totalPesanan > 0 ? (resp.summary.totalPenjualan / resp.summary.totalPesanan) : 0;
                $("#summaryAOV").text(formatRupiah(aov));

                // Load detailed orders table
                $.get(`/api/orders.php?start_date=${startDate}&end_date=${endDate}`, function(orders) {
                    let html = "";
                    let grandTotal = 0;

                    if (orders.length === 0) {
                        html = `<tr><td colspan="8" class="text-center py-4 text-muted">Tidak ada transaksi pada periode yang dipilih.</td></tr>`;
                    } else {
                        orders.forEach((o, index) => {
                            if (o.status_order !== 'dibatalkan') {
                                grandTotal += o.total_bayar;
                            }

                            const metode = o.pembayaran ? o.pembayaran.metode_pembayaran.toUpperCase() : 'TRANSFER';
                            const penerima = o.alamat_pengiriman ? o.alamat_pengiriman.split(' - ')[0] : 'Pelanggan';

                            let badgeStatus = 'bg-secondary';
                            if (o.status_order === 'selesai') badgeStatus = 'bg-success';
                            else if (o.status_order === 'diproses') badgeStatus = 'bg-primary';
                            else if (o.status_order === 'dikirim') badgeStatus = 'bg-info';
                            else if (o.status_order === 'dibatalkan') badgeStatus = 'bg-danger';

                            html += `
                                <tr>
                                    <td class="text-center fw-bold">${index + 1}</td>
                                    <td><strong class="text-dark">${o.kode_order}</strong></td>
                                    <td class="small text-muted">${o.tanggal_order}</td>
                                    <td class="small fw-semibold">${penerima}</td>
                                    <td class="small"><span class="badge bg-light text-dark border">${metode}</span></td>
                                    <td class="small">${o.kurir_info || '-'}</td>
                                    <td class="text-center"><span class="badge ${badgeStatus}">${o.status_order.toUpperCase()}</span></td>
                                    <td class="text-end fw-bold">${formatRupiah(o.total_bayar)}</td>
                                </tr>
                            `;
                        });
                    }

                    $("#printTableBody").html(html);
                    $("#grandTotalFooter").text(formatRupiah(grandTotal));

                    if (autoPrint) {
                        setTimeout(() => {
                            window.print();
                        }, 500);
                    }
                });
            }
        });
    });
    </script>
</body>
</html>
