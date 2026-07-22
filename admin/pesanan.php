<?php
include 'includes/admin_header.php';
?>

<!-- Orders Table Card -->
<div class="card-modern p-4">
    <h5 class="fw-bold mb-4 d-flex align-items-center gap-2">
        <i class="fa-solid fa-clipboard-list-check text-primary"></i> Daftar Seluruh Pesanan
    </h5>

    <div class="table-responsive">
        <table class="table table-hover align-middle w-100" id="ordersTable">
            <thead>
                <tr class="text-muted-custom border-bottom">
                    <th>Kode Order</th>
                    <th>Tanggal</th>
                    <th>Total Bayar</th>
                    <th>Pembayaran</th>
                    <th>Metode</th>
                    <th>Status Pesanan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody id="ordersTableBody">
                <tr>
                    <td colspan="7" class="text-center py-4">Memuat data transaksi pesanan...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Order Detail & Action Modal -->
<div class="modal fade" id="orderModal" tabindex="-1" aria-labelledby="orderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content card-modern border-0 shadow">
            <div class="modal-header border-bottom border-custom p-4">
                <h5 class="modal-title fw-bold" id="orderModalLabel">Detail Pesanan & Verifikasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body p-4" id="orderModalBody">
                <!-- Skeletons -->
                <div class="skeleton w-50 py-2 mb-2"></div>
                <div class="skeleton w-100 py-4"></div>
            </div>

            <div class="modal-footer border-top border-custom p-4" id="orderModalFooter">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $("#adminPageTitle").text("Manajemen Transaksi Pesanan");
    $("#adminPageSubtitle").text("Memverifikasi bukti transfer pembayaran, input resi ekspedisi, dan monitoring status pesanan");

    // Fetch and search query parameter
    const urlParams = new URLSearchParams(window.location.search);
    const searchCode = urlParams.get("search") || "";

    const loadOrders = () => {
        $.get("/api/orders.php", function(orders) {
            if (orders.length === 0) {
                $("#ordersTableBody").html(`<tr><td colspan="7" class="text-center py-4 text-muted">Belum ada transaksi pesanan masuk.</td></tr>`);
                return;
            }

            // If searched
            let filtered = orders;
            if (searchCode) {
                filtered = orders.filter(o => o.kode_order.toLowerCase().includes(searchCode.toLowerCase()));
            }

            let html = "";
            filtered.forEach(order => {
                // Determine order status badge
                let statusBadge = "";
                if (order.status_order === "pending") {
                    statusBadge = `<span class="badge bg-warning text-dark"><i class="fa fa-clock"></i> Pending</span>`;
                } else if (order.status_order === "diproses") {
                    statusBadge = `<span class="badge bg-primary"><i class="fa fa-gears"></i> Diproses</span>`;
                } else if (order.status_order === "dikirim") {
                    statusBadge = `<span class="badge bg-info"><i class="fa fa-truck"></i> Dikirim</span>`;
                } else if (order.status_order === "selesai") {
                    statusBadge = `<span class="badge bg-success"><i class="fa fa-check-circle"></i> Selesai</span>`;
                } else {
                    statusBadge = `<span class="badge bg-danger"><i class="fa fa-times-circle"></i> Batal</span>`;
                }

                // Determine payment status badge
                const paymentStatus = order.pembayaran?.status_pembayaran || 'pending';
                const paymentMethod = order.pembayaran?.metode_pembayaran || 'transfer';
                let payBadge = "";

                if (paymentStatus === "terverifikasi") {
                    payBadge = `<span class="badge bg-success-subtle text-success border border-success">Terverifikasi</span>`;
                } else if (paymentStatus === "ditolak") {
                    payBadge = `<span class="badge bg-danger-subtle text-danger border border-danger">Bukti Ditolak</span>`;
                } else {
                    if (order.pembayaran?.bukti_pembayaran) {
                        payBadge = `<span class="badge bg-warning-subtle text-warning border border-warning">Perlu Verifikasi</span>`;
                    } else {
                        payBadge = `<span class="badge bg-secondary-subtle text-muted-custom border">Belum Bayar</span>`;
                    }
                }

                html += `
                    <tr class="border-bottom border-custom">
                        <td><strong class="text-gradient">${order.kode_order}</strong></td>
                        <td class="small text-muted-custom">${order.tanggal_order}</td>
                        <td class="fw-bold text-primary">${formatRupiah(order.total_bayar)}</td>
                        <td>${payBadge}</td>
                        <td class="text-capitalize small fw-semibold"><i class="fa fa-credit-card"></i> ${paymentMethod}</td>
                        <td>${statusBadge}</td>
                        <td class="text-end">
                            <button class="btn btn-primary btn-sm rounded btn-view-detail" data-id="${order.id}"><i class="fa fa-eye"></i> Detail</button>
                            <a href="/invoice.php?kode=${order.kode_order}" target="_blank" class="btn btn-outline-primary btn-sm rounded"><i class="fa fa-print"></i> Struk</a>
                        </td>
                    </tr>
                `;
            });
            $("#ordersTableBody").html(html);
        });
    };

    loadOrders();

    // View Order details Modal click
    $(document).on("click", ".btn-view-detail", function() {
        const orderId = $(this).data("id");
        
        $.get("/api/orders.php", function(orders) {
            const order = orders.find(o => o.id === Number(orderId));
            if (!order) return;

            const paymentStatus = order.pembayaran?.status_pembayaran || 'pending';
            const paymentMethod = order.pembayaran?.metode_pembayaran || 'transfer';
            const hasProof = !!order.pembayaran?.bukti_pembayaran;

            let itemsHtml = "";
            order.details.forEach(item => {
                itemsHtml += `
                    <div class="d-flex justify-content-between align-items-center border-bottom border-custom py-2">
                        <div>
                            <h6 class="mb-0 fw-bold small">${item.nama_produk}</h6>
                            <span class="text-muted small">${item.qty}x @ ${formatRupiah(item.harga_beli)} (Diskon ${item.diskon}%)</span>
                        </div>
                        <span class="fw-bold text-primary small">${formatRupiah(item.subtotal)}</span>
                    </div>
                `;
            });

            let proofSectionHtml = "";
            if (order.pembayaran?.metode_pembayaran === "transfer") {
                if (hasProof) {
                    const imgSrc = order.pembayaran.bukti_pembayaran.startsWith("data:") 
                        ? order.pembayaran.bukti_pembayaran 
                        : "https://images.unsplash.com/photo-1554415707-6e8cfc93fe23?auto=format&fit=crop&w=600&q=80";
                    proofSectionHtml = `
                        <div class="alert alert-info mt-3 p-3 rounded">
                            <h6 class="fw-bold mb-2"><i class="fa fa-image"></i> Lampiran Bukti Transfer:</h6>
                            <img src="${imgSrc}" class="img-fluid rounded border shadow-sm mb-2" style="max-height:250px; cursor:pointer;" onclick="window.open(this.src)">
                            <div class="small text-muted-custom">Klik gambar bukti untuk memperbesar. Status Bukti: <strong>${paymentStatus.toUpperCase()}</strong></div>
                        </div>
                    `;
                } else {
                    proofSectionHtml = `
                        <div class="alert alert-secondary mt-3 p-3 rounded text-center">
                            <i class="fa-solid fa-cloud-arrow-up fs-2 text-muted mb-2"></i>
                            <h6 class="fw-bold mb-1 text-muted">Belum Ada Lampiran Bukti Transfer</h6>
                            <p class="small text-muted-custom mb-0">Customer belum mengunggah foto bukti pembayaran bank transfer.</p>
                        </div>
                    `;
                }
            } else {
                proofSectionHtml = `
                    <div class="alert alert-light border border-custom mt-3 p-3 rounded">
                        <h6 class="fw-semibold mb-0"><i class="fa fa-hand-holding-dollar text-success"></i> COD (Cash on Delivery) / QRIS Kasir</h6>
                        <p class="small text-muted-custom mb-0 mt-1">Pembayaran diselesaikan langsung saat kurir mengantarkan barang atau scan QRIS di tempat.</p>
                    </div>
                `;
            }

            const bodyHtml = `
                <div class="row g-4">
                    <!-- Column Left info -->
                    <div class="col-md-6 col-12 border-end border-custom">
                        <h6 class="fw-bold text-gradient mb-3"><i class="fa fa-receipt"></i> Ringkasan Belanjaan:</h6>
                        <div class="d-flex flex-column gap-1 mb-4">
                            ${itemsHtml}
                        </div>
                        
                        <div class="d-flex justify-content-between mb-1 small">
                            <span class="text-muted">Total Belanja (Katalog)</span>
                            <span>${formatRupiah(order.total_belanja)}</span>
                        </div>
                        ${order.potongan_voucher > 0 ? `
                            <div class="d-flex justify-content-between mb-1 small text-danger">
                                <span>Potongan Kupon Voucher</span>
                                <span>-${formatRupiah(order.potongan_voucher)}</span>
                            </div>
                        ` : ''}
                        <div class="d-flex justify-content-between mb-2 small">
                            <span class="text-muted">Biaya Pengiriman</span>
                            <span>${formatRupiah(order.ongkir)}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center bg-light p-2 rounded">
                            <strong class="small">Total Tagihan:</strong>
                            <strong class="text-primary fs-5">${formatRupiah(order.total_bayar)}</strong>
                        </div>
                    </div>

                    <!-- Column Right info -->
                    <div class="col-md-6 col-12">
                        <h6 class="fw-bold text-gradient mb-2"><i class="fa fa-truck"></i> Informasi Pengiriman:</h6>
                        <p class="mb-2 small"><strong>Alamat Kirim:</strong><br><span class="text-muted-custom">${order.alamat_pengiriman}</span></p>
                        <p class="mb-2 small"><strong>Kurir Pilihan:</strong> ${order.kurir_info}</p>
                        <p class="mb-3 small"><strong>Catatan Khusus:</strong> <span class="text-muted-custom">${order.catatan || 'Tidak ada.'}</span></p>
                        
                        <hr class="border-custom">
                        ${proofSectionHtml}
                    </div>
                </div>
            `;
            $("#orderModalBody").html(bodyHtml);

            // Construct footer dynamic action buttons
            let footerHtml = `<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>`;

            // 1. Verification/Processing buttons if Pending
            if (order.status_order === "pending") {
                if (paymentMethod === "cod") {
                    footerHtml += `
                        <button class="btn btn-success btn-process-order" data-id="${order.id}"><i class="fa fa-check"></i> Konfirmasi & Proses COD</button>
                    `;
                } else if (hasProof) {
                    footerHtml += `
                        <button class="btn btn-danger btn-reject-payment" data-id="${order.id}"><i class="fa fa-times"></i> Tolak Pembayaran</button>
                        <button class="btn btn-success btn-verify-payment" data-id="${order.id}"><i class="fa fa-check"></i> Verifikasi & Proses</button>
                    `;
                } else {
                    footerHtml += `
                        <button class="btn btn-primary btn-process-order" data-id="${order.id}"><i class="fa-solid fa-gears"></i> Proses Pesanan Manual</button>
                    `;
                }
            }

            // 2. Dispatch button if Order is processed (approved payment) but not shipped yet
            if (order.status_order === "diproses") {
                footerHtml += `
                    <button class="btn btn-primary btn-ship-order" data-id="${order.id}"><i class="fa-solid fa-truck-container"></i> Input Resi & Kirim</button>
                `;
            }

            // 3. Mark complete if Order is shipped
            if (order.status_order === "dikirim") {
                footerHtml += `
                    <button class="btn btn-success btn-complete-order" data-id="${order.id}"><i class="fa fa-check-circle"></i> Selesaikan Pesanan</button>
                `;
            }

            // 4. Cancel button for active orders
            if (order.status_order !== "selesai" && order.status_order !== "dibatalkan") {
                footerHtml += `
                    <button class="btn btn-outline-danger btn-cancel-order" data-id="${order.id}"><i class="fa-solid fa-ban"></i> Batalkan Pesanan</button>
                `;
            }

            $("#orderModalFooter").html(footerHtml);
            $("#orderModal").modal("show");
        });
    });

    // Verify payment click
    $(document).on("click", ".btn-verify-payment", function() {
        const orderId = $(this).data("id");
        Swal.fire({
            title: 'Verifikasi Pembayaran?',
            text: 'Tindakan ini akan mengonfirmasi bukti transfer sukses dan mengubah status pesanan ke DIPROSES.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#22C55E',
            confirmButtonText: 'Ya, Verifikasi!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post("/api/admin/orders.php", { action: "verifikasi_pembayaran", order_id: orderId }, function(resp) {
                    $("#orderModal").modal("hide");
                    showToast(resp.message, "success");
                    loadOrders();
                });
            }
        });
    });

    // Reject payment click
    $(document).on("click", ".btn-reject-payment", function() {
        const orderId = $(this).data("id");
        Swal.fire({
            title: 'Tolak Pembayaran?',
            text: 'Bukti transfer transfer akan ditolak dan customer akan diminta mengupload ulang bukti bayar.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#EF4444',
            confirmButtonText: 'Ya, Tolak!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post("/api/admin/orders.php", { action: "tolak_pembayaran", order_id: orderId }, function(resp) {
                    $("#orderModal").modal("hide");
                    showToast(resp.message, "success");
                    loadOrders();
                });
            }
        });
    });

    // Process order click (COD or manual)
    $(document).on("click", ".btn-process-order", function() {
        const orderId = $(this).data("id");
        Swal.fire({
            title: 'Proses Pesanan?',
            text: 'Tindakan ini akan mengonfirmasi pesanan siap diproses dan dikemas.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#2563EB',
            confirmButtonText: 'Ya, Proses!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post("/api/admin/orders.php", {
                    action: "update_status",
                    order_id: orderId,
                    status_order: "diproses"
                }, function(resp) {
                    $("#orderModal").modal("hide");
                    showToast(resp.message, "success");
                    loadOrders();
                });
            }
        });
    });

    // Cancel order click
    $(document).on("click", ".btn-cancel-order", function() {
        const orderId = $(this).data("id");
        Swal.fire({
            title: 'Batalkan Pesanan?',
            text: 'Semua stok item dalam pesanan ini akan dikembalikan ke inventoris toko.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#EF4444',
            confirmButtonText: 'Ya, Batalkan!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post("/api/admin/orders.php", {
                    action: "update_status",
                    order_id: orderId,
                    status_order: "dibatalkan"
                }, function(resp) {
                    $("#orderModal").modal("hide");
                    showToast(resp.message, "success");
                    loadOrders();
                });
            }
        });
    });

    // Ship order click (Input Airway Bill / Resi)
    $(document).on("click", ".btn-ship-order", function() {
        const orderId = $(this).data("id");
        
        // Hide Bootstrap modal first to prevent focus hijacking, making SweetAlert2 input typing work
        $("#orderModal").modal("hide");
 
        Swal.fire({
            title: 'Kirim Barang & Input Resi',
            input: 'text',
            inputLabel: 'Masukkan Nomor Resi Ekspedisi (Airway Bill):',
            inputPlaceholder: 'Contoh: JNE0928374921',
            inputAttributes: {
                autocapitalize: 'off'
            },
            showCancelButton: true,
            confirmButtonColor: '#2563EB',
            confirmButtonText: 'Kirim Barang',
            cancelButtonText: 'Batal',
            inputValidator: (value) => {
                if (!value) {
                    return 'Nomor resi wajib diinput!'
                }
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.post("/api/admin/orders.php", {
                    action: "update_status",
                    order_id: orderId,
                    status_order: "dikirim",
                    resi: result.value
                }, function(resp) {
                    Swal.fire({ icon: 'success', title: 'Barang Dikirim!', text: resp.message, timer: 1500, showConfirmButton: false });
                    loadOrders();
                });
            } else {
                // Re-show Bootstrap modal if user cancels
                $("#orderModal").modal("show");
            }
        });
    });

    // Complete order click
    $(document).on("click", ".btn-complete-order", function() {
        const orderId = $(this).data("id");
        Swal.fire({
            title: 'Selesaikan Pesanan?',
            text: 'Barang telah sukses sampai di tangan customer dengan mulus.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#22C55E',
            confirmButtonText: 'Selesaikan!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post("/api/admin/orders.php", {
                    action: "update_status",
                    order_id: orderId,
                    status_order: "selesai"
                }, function(resp) {
                    $("#orderModal").modal("hide");
                    showToast(resp.message, "success");
                    loadOrders();
                });
            }
        });
    });
});
</script>

<?php
include 'includes/admin_footer.php';
?>
