<?php
include 'includes/header.php';
?>

<div class="container my-5">
    <div class="card-modern p-5 shadow border-0" id="invoiceMainContent">
        <!-- Loader Skeleton -->
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="text-muted-custom mt-2">Memuat struk invoice pesanan Anda...</p>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    const urlParams = new URLSearchParams(window.location.search);
    const kodeOrder = urlParams.get("kode");

    if (!kodeOrder) {
        window.location.href = "/index.php";
        return;
    }

    const loadInvoice = () => {
        $.get("/api/orders.php", function(orders) {
            const order = orders.find(o => o.kode_order === kodeOrder);

            if (!order) {
                $("#invoiceMainContent").html(`
                    <div class="text-center py-5">
                        <i class="fa-solid fa-file-circle-exclamation fs-1 text-danger mb-3"></i>
                        <h4 class="fw-bold">Invoice Tidak Ditemukan!</h4>
                        <p class="text-muted-custom">Pesanan dengan kode ${kodeOrder} tidak terdaftar di sistem kami.</p>
                        <a href="/index.php" class="btn btn-primary btn-sm rounded mt-3">Kembali ke Beranda</a>
                    </div>
                `);
                return;
            }

            // Determine statuses
            let statusBadge = "";
            if (order.status_order === "pending") {
                statusBadge = `<span class="badge bg-warning text-dark badge-custom px-3 py-2"><i class="fa-solid fa-clock"></i> Menunggu Verifikasi / Pembayaran</span>`;
            } else if (order.status_order === "diproses") {
                statusBadge = `<span class="badge bg-primary badge-custom px-3 py-2"><i class="fa-solid fa-gears"></i> Sedang Diproses</span>`;
            } else if (order.status_order === "dikirim") {
                statusBadge = `<span class="badge bg-info text-dark badge-custom px-3 py-2"><i class="fa-solid fa-truck"></i> Sedang Dikirim (Resi: ${order.resi || '-'})</span>`;
            } else if (order.status_order === "selesai") {
                statusBadge = `<span class="badge bg-success badge-custom px-3 py-2"><i class="fa-solid fa-circle-check"></i> Selesai</span>`;
            } else {
                statusBadge = `<span class="badge bg-danger badge-custom px-3 py-2"><i class="fa-solid fa-circle-xmark"></i> Dibatalkan</span>`;
            }

            const paymentStatus = order.pembayaran?.status_pembayaran || 'pending';
            let payBadge = "";
            if (paymentStatus === "terverifikasi") {
                payBadge = `<span class="badge bg-success badge-custom"><i class="fa fa-check"></i> Sudah Dibayar</span>`;
            } else if (paymentStatus === "ditolak") {
                payBadge = `<span class="badge bg-danger badge-custom"><i class="fa fa-times"></i> Bukti Ditolak</span>`;
            } else {
                payBadge = `<span class="badge bg-warning text-dark badge-custom"><i class="fa fa-clock"></i> Belum Verifikasi</span>`;
            }

            let invoiceHtml = `
                <!-- Invoice Header -->
                <div class="d-flex flex-wrap justify-content-between align-items-start border-bottom border-custom pb-4 mb-4 gap-3">
                    <div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="fa-solid fa-square-sigma fs-2 text-primary me-2"></i>
                            <h3 class="fw-bold tracking-tight mb-0">SIGMA STORE</h3>
                        </div>
                        <p class="text-muted-custom small mb-0">Ruko Emerald Blok B No. 12, Sudirman, Jakarta Selatan</p>
                        <p class="text-muted-custom small mb-0">Telp: 021-99887766 | Email: support@sigmastore.com</p>
                    </div>
                    <div class="text-md-end">
                        <h4 class="fw-bold text-gradient mb-1">INVOICE PEMBELIAN</h4>
                        <p class="mb-1"><strong>No. Invoice:</strong> INV/${order.tanggal_order.split(' ')[0].replace(/-/g, '')}/${order.id}</p>
                        <p class="mb-2"><strong>Tanggal:</strong> ${order.tanggal_order}</p>
                        <div>${statusBadge}</div>
                    </div>
                </div>

                <!-- Info Buyer / Alamat -->
                <div class="row g-4 mb-4 border-bottom border-custom pb-4">
                    <div class="col-md-6 col-12">
                        <h6 class="fw-bold text-gradient mb-2">Ditujukan Kepada:</h6>
                        <p class="mb-0"><strong>${order.alamat_pengiriman.split(' - ')[0]}</strong></p>
                        <p class="text-muted-custom small mb-0">Alamat Kirim: ${order.alamat_pengiriman}</p>
                    </div>
                    <div class="col-md-6 col-12 text-md-end">
                        <h6 class="fw-bold text-gradient mb-2">Informasi Ekspedisi:</h6>
                        <p class="mb-0"><strong>Kurir:</strong> ${order.kurir_info}</p>
                        <p class="mb-0"><strong>Resi Pengiriman:</strong> ${order.resi ? `<span class="text-primary fw-bold">${order.resi}</span>` : '<span class="text-muted small">Belum diinput kurir</span>'}</p>
                        <p class="mb-0"><strong>Metode Bayar:</strong> <span class="text-capitalize">${order.pembayaran?.metode_pembayaran || 'transfer'}</span> (${payBadge})</p>
                    </div>
                </div>

                <!-- Items Table -->
                <h6 class="fw-bold mb-3 text-gradient">Rincian Barang Belanjaan:</h6>
                <div class="table-responsive mb-4">
                    <table class="table align-middle">
                        <thead>
                            <tr class="table-light">
                                <th>Nama Produk</th>
                                <th class="text-center">Harga Satuan</th>
                                <th class="text-center">Diskon</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
            `;

            order.details.forEach(detail => {
                invoiceHtml += `
                    <tr>
                        <td><strong>${detail.nama_produk}</strong></td>
                        <td class="text-center">${formatRupiah(detail.harga_beli)}</td>
                        <td class="text-center">${detail.diskon > 0 ? `${detail.diskon}%` : '-'}</td>
                        <td class="text-center">${detail.qty}</td>
                        <td class="text-end fw-bold text-primary">${formatRupiah(detail.subtotal)}</td>
                    </tr>
                `;
            });

            invoiceHtml += `
                        </tbody>
                    </table>
                </div>

                <!-- Summary Bills -->
                <div class="row justify-content-end mb-4">
                    <div class="col-lg-5 col-md-7 col-12">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted-custom">Total Belanja</span>
                            <span>${formatRupiah(order.total_belanja)}</span>
                        </div>
                        ${order.potongan_voucher > 0 ? `
                            <div class="d-flex justify-content-between mb-2 text-danger">
                                <span>Potongan Voucher</span>
                                <span class="fw-semibold">-${formatRupiah(order.potongan_voucher)}</span>
                            </div>
                        ` : ''}
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted-custom">Biaya Pengiriman (Ongkir)</span>
                            <span>${formatRupiah(order.ongkir)}</span>
                        </div>
                        <hr class="my-2 border-custom">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="fw-bold mb-0">Total Pembayaran</h5>
                            <h4 class="fw-bold text-primary mb-0">${formatRupiah(order.total_bayar)}</h4>
                        </div>
                    </div>
                </div>

                <!-- QR & Barcode Section -->
                <div class="row align-items-center border-top border-custom pt-4 mb-4 gap-3">
                    <div class="col-md-6 col-12 text-center text-md-start">
                        <p class="mb-1 text-muted-custom small"><i class="fa fa-info-circle"></i> Catatan: <strong>${order.catatan || 'Tidak ada catatan khusus.'}</strong></p>
                    </div>
                    <div class="col-md-5 col-12 d-flex flex-wrap align-items-center justify-content-center justify-content-md-end gap-3 ms-auto">
                        <div class="text-center">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=INV-${order.kode_order}" alt="QR Code Invoice" class="img-fluid border p-1 rounded" style="width: 85px;">
                            <div style="font-size: 0.65rem;" class="text-muted-custom mt-1">Scan Invoice</div>
                        </div>
                        <div class="text-center">
                            <div class="p-2 border rounded bg-white text-dark d-flex flex-column align-items-center justify-content-center">
                                <i class="fa-solid fa-barcode fs-2"></i>
                                <span style="font-size: 0.65rem;" class="font-monospace text-muted">${order.kode_order}</span>
                            </div>
                            <div style="font-size: 0.65rem;" class="text-muted-custom mt-1">Barcode Barcode</div>
                        </div>
                    </div>
                </div>

                <!-- Payment Upload Proof (if Transfer + Pending) -->
                ${(order.status_order === 'pending' || paymentStatus !== 'terverifikasi') && order.pembayaran?.metode_pembayaran === 'transfer' ? `
                    <div class="card-modern p-4 bg-light border-0 mb-4" id="uploadProofSection">
                        <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
                            <i class="fa-solid fa-cloud-arrow-up text-primary"></i> Upload Bukti Transfer Bank
                        </h5>
                        <p class="small text-muted-custom mb-3">Silakan lakukan transfer senilai <strong>${formatRupiah(order.total_bayar)}</strong> ke Rekening <strong>BCA: 123-456-7890 (a/n PT SIGMA STORE INDONESIA)</strong>, kemudian lampirkan foto bukti transfer Anda di bawah ini:</p>
                        
                        <form id="formUploadPaymentProof" class="row g-3">
                            <input type="hidden" name="order_id" value="${order.id}">
                            <input type="hidden" name="metode_pembayaran" value="transfer">
                            
                            <div class="col-md-8 col-12">
                                <input type="file" class="form-control border-custom" id="paymentProofFile" required accept="image/*">
                            </div>
                            <div class="col-md-4 col-12">
                                <button type="submit" class="btn btn-primary w-100"><i class="fa fa-upload"></i> Unggah Bukti</button>
                            </div>
                        </form>
                    </div>
                ` : ''}

                <!-- Actions Button -->
                <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-md-end">
                    <button onclick="window.print()" class="btn btn-outline-primary rounded"><i class="fa fa-print"></i> Cetak Invoice</button>
                    <a href="/index.php" class="btn btn-primary rounded"><i class="fa fa-home"></i> Kembali Belanja</a>
                </div>
            `;
            $("#invoiceMainContent").html(invoiceHtml);

            // Bind Upload payment proof
            $("#formUploadPaymentProof").submit(function(e) {
                e.preventDefault();

                const fileInput = document.getElementById('paymentProofFile');
                if (!fileInput || !fileInput.files || fileInput.files.length === 0) {
                    Swal.fire({ icon: 'warning', title: 'File Kosong!', text: 'Silakan pilih file bukti transfer terlebih dahulu.' });
                    return;
                }

                const file = fileInput.files[0];
                const reader = new FileReader();
                reader.onload = function(evt) {
                    const base64Data = evt.target.result;

                    Swal.fire({
                        title: 'Unggah Bukti Bayar?',
                        text: 'Pastikan file foto bukti transfer sudah jelas dan nominal sesuai.',
                        icon: 'info',
                        showCancelButton: true,
                        confirmButtonColor: '#2563EB',
                        cancelButtonColor: '#EF4444',
                        confirmButtonText: 'Ya, Kirim!',
                        cancelButtonText: 'Batal'
                    }).then((res) => {
                        if (res.isConfirmed) {
                            Swal.fire({
                                title: 'Mengupload...',
                                allowOutsideClick: false,
                                didOpen: () => { Swal.showLoading() }
                            });

                            $.ajax({
                                url: "/api/payment-upload.php",
                                method: "POST",
                                contentType: "application/json",
                                data: JSON.stringify({
                                    order_id: order.id,
                                    metode_pembayaran: "transfer",
                                    bukti_pembayaran: base64Data
                                }),
                                success: function(resp) {
                                    Swal.close();
                                    if (resp.status === "success") {
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Upload Sukses!',
                                            text: resp.message,
                                            confirmButtonColor: '#2563EB'
                                        }).then(() => {
                                            loadInvoice();
                                        });
                                    } else {
                                        Swal.fire({ icon: 'error', title: 'Gagal!', text: resp.message });
                                    }
                                },
                                error: function(xhr) {
                                    Swal.close();
                                    Swal.fire({ icon: 'error', title: 'Error!', text: xhr.responseJSON?.message || 'Gagal mengupload bukti pembayaran.' });
                                }
                            });
                        }
                    });
                };
                reader.readAsDataURL(file);
            });
        });
    };

    loadInvoice();
});
</script>
