<?php
include 'includes/header.php';
?>

<div class="container my-5">
    <h2 class="fw-bold text-gradient mb-4 d-flex align-items-center gap-2">
        <i class="fa-solid fa-cart-shopping"></i> Keranjang Belanja Saya
    </h2>

    <div class="row g-4">
        <!-- Cart Items Area -->
        <div class="col-lg-8 col-12">
            <div class="card-modern p-4" id="cartContainer">
                <!-- Skeletons first -->
                <div class="d-flex align-items-center gap-3 mb-3 border-bottom border-custom pb-3">
                    <div class="skeleton rounded" style="width: 80px; height: 80px;"></div>
                    <div class="w-100">
                        <div class="skeleton w-50 py-2 rounded mb-2"></div>
                        <div class="skeleton w-30 py-2 rounded"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Summary & Voucher Sidebar -->
        <div class="col-lg-4 col-12">
            <!-- Voucher Promo -->
            <div class="card-modern p-4 mb-4">
                <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-ticket text-primary"></i> Gunakan Voucher Promo
                </h5>
                <form id="formVoucher" class="d-flex gap-2">
                    <input type="text" class="form-control border-custom text-uppercase" id="inputVoucherCode" placeholder="KODE VOUCHER" required>
                    <button type="submit" class="btn btn-primary" id="btnApplyVoucher">Gunakan</button>
                </form>
                <div id="voucherStatusText" class="mt-2 small" style="display: none;"></div>
            </div>

            <!-- Shopping Bill Summary -->
            <div class="card-modern p-4">
                <h5 class="fw-bold mb-4">Ringkasan Belanja</h5>
                
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted-custom">Total Belanja (Barang)</span>
                    <span class="fw-semibold" id="summarySubtotal">Rp 0</span>
                </div>
                <div class="d-flex justify-content-between mb-3 text-danger" id="summaryVoucherRow" style="display: none !important;">
                    <span class="text-danger">Diskon Voucher <span id="summaryVoucherCodeDisplay"></span></span>
                    <span class="fw-semibold" id="summaryVoucherDiscount">-Rp 0</span>
                </div>
                <div class="d-flex justify-content-between mb-4">
                    <span class="text-muted-custom">Estimasi Ongkir</span>
                    <span class="fw-semibold text-success">Mulai Rp 8.000</span>
                </div>

                <hr class="border-custom my-3">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">Total Tagihan</h5>
                    <h4 class="fw-bold text-primary mb-0" id="summaryTotalBayar">Rp 0</h4>
                </div>

                <a href="/checkout.php" class="btn btn-primary w-100 py-3 rounded-3 shadow-sm d-flex align-items-center justify-content-center gap-2 fw-semibold" id="btnGoToCheckout">
                    <i class="fa-solid fa-bag-shopping"></i> Lanjut ke Checkout
                </a>
                <a href="/index.php" class="btn btn-outline-primary w-100 py-2 rounded-3 mt-2 btn-sm">
                    <i class="fa-solid fa-arrow-left"></i> Lanjut Belanja
                </a>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    let appliedVoucher = null;
    let originalSubtotal = 0;
    let appliedDiscount = 0;

    const loadCartItems = () => {
        $.get("/api/cart.php", function(resp) {
            if (resp.status !== "success" || resp.items.length === 0) {
                $("#cartContainer").html(`
                    <div class="text-center py-5">
                        <i class="fa-solid fa-cart-flatbed-empty fs-1 text-muted mb-3 d-block"></i>
                        <h4 class="fw-bold text-muted">Keranjang Belanja Kosong</h4>
                        <p class="text-muted-custom mb-4">Kamu belum menambahkan gadget apapun ke dalam keranjang.</p>
                        <a href="/index.php" class="btn btn-primary btn-sm rounded"><i class="fa-solid fa-store"></i> Mulai Belanja Sekarang</a>
                    </div>
                `);
                $("#btnGoToCheckout").addClass("disabled");
                $("#summarySubtotal").text("Rp 0");
                $("#summaryTotalBayar").text("Rp 0");
                return;
            }

            $("#btnGoToCheckout").removeClass("disabled");
            originalSubtotal = resp.total;
            recalculateSummary();

            let itemsHtml = `<div class="table-responsive"><table class="table align-middle">
                <thead>
                    <tr class="text-muted-custom border-bottom">
                        <th>Produk</th>
                        <th class="text-center">Harga Satuan</th>
                        <th class="text-center">Jumlah</th>
                        <th class="text-end">Subtotal</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>`;

            resp.items.forEach(item => {
                const finalItemPrice = item.harga * (1 - item.diskon / 100);
                itemsHtml += `
                    <tr class="border-bottom border-custom">
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="/assets/images/${item.foto_utama}" alt="${item.nama_produk}" class="rounded-3 bg-light p-1" style="width: 60px; height: 60px; object-fit: contain;">
                                <div>
                                    <h6 class="fw-bold mb-0">${item.nama_produk}</h6>
                                    ${item.diskon > 0 ? `<span class="badge bg-danger-subtle text-danger p-1 rounded small">Diskon ${item.diskon}%</span>` : ''}
                                </div>
                            </div>
                        </td>
                        <td class="text-center fw-medium">${formatRupiah(finalItemPrice)}</td>
                        <td class="text-center">
                            <div class="input-group input-group-sm mx-auto" style="width: 100px;">
                                <button class="btn btn-outline-secondary btn-qty-change border-custom" type="button" data-id="${item.id}" data-action="minus" data-qty="${item.qty}">-</button>
                                <input type="number" class="form-control text-center border-custom" value="${item.qty}" min="1" readonly>
                                <button class="btn btn-outline-secondary btn-qty-change border-custom" type="button" data-id="${item.id}" data-action="plus" data-qty="${item.qty}">+</button>
                            </div>
                        </td>
                        <td class="text-end fw-bold text-primary">${formatRupiah(item.subtotal)}</td>
                        <td class="text-end">
                            <button class="btn btn-outline-danger btn-sm rounded-circle btn-delete-item" data-id="${item.id}" style="width: 32px; height: 32px; padding: 0;">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });

            itemsHtml += `</tbody></table></div>`;
            $("#cartContainer").html(itemsHtml);
        });
    };

    const recalculateSummary = () => {
        $("#summarySubtotal").text(formatRupiah(originalSubtotal));
        
        if (appliedVoucher) {
            appliedDiscount = 0;
            if (appliedVoucher.tipe === "nominal") {
                appliedDiscount = Number(appliedVoucher.nilai);
            } else {
                appliedDiscount = (Number(appliedVoucher.nilai) / 100) * originalSubtotal;
            }

            $("#summaryVoucherCodeDisplay").text(`(${appliedVoucher.kode_voucher})`);
            $("#summaryVoucherDiscount").text(`-${formatRupiah(appliedDiscount)}`);
            $("#summaryVoucherRow").attr("style", "display: flex !important;");
        } else {
            appliedDiscount = 0;
            $("#summaryVoucherRow").attr("style", "display: none !important;");
        }

        const grandTotal = originalSubtotal - appliedDiscount;
        $("#summaryTotalBayar").text(formatRupiah(grandTotal > 0 ? grandTotal : 0));
    };

    loadCartItems();

    // Qty Change Click handlers
    $(document).on("click", ".btn-qty-change", function() {
        const itemId = $(this).data("id");
        const act = $(this).data("action");
        const currentQty = parseInt($(this).data("qty"));
        let newQty = currentQty;

        if (act === "minus") {
            if (currentQty > 1) newQty = currentQty - 1;
        } else {
            newQty = currentQty + 1;
        }

        if (newQty === currentQty) return;

        $.ajax({
            url: "/api/cart.php",
            method: "POST",
            data: {
                action: "update",
                id: itemId,
                qty: newQty
            },
            success: function() {
                loadCartItems();
                window.loadCartCount();
            },
            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: xhr.responseJSON?.message || 'Gagal mengubah kuantitas.'
                });
            }
        });
    });

    // Delete item click
    $(document).on("click", ".btn-delete-item", function() {
        const itemId = $(this).data("id");
        Swal.fire({
            title: 'Hapus Item?',
            text: "Produk akan dihapus dari keranjang belanja Anda.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#2563EB',
            cancelButtonColor: '#EF4444',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "/api/cart.php",
                    method: "POST",
                    data: {
                        action: "delete",
                        id: itemId
                    },
                    success: function(response) {
                        showToast(response.message, "success");
                        loadCartItems();
                        window.loadCartCount();
                    }
                });
            }
        });
    });

    // Apply Voucher
    $("#formVoucher").submit(function(e) {
        e.preventDefault();
        const code = $("#inputVoucherCode").val().toUpperCase();

        $.ajax({
            url: "/api/voucher.php",
            method: "POST",
            data: {
                kode_voucher: code,
                total_belanja: originalSubtotal
            },
            success: function(resp) {
                if (resp.status === "success") {
                    appliedVoucher = resp.voucher;
                    recalculateSummary();
                    // Save voucher state to local storage for checkout page
                    localStorage.setItem("applied_voucher_code", code);
                    
                    $("#voucherStatusText").text(resp.message).removeClass("text-danger").addClass("text-success").show();
                    Swal.fire({
                        icon: 'success',
                        title: 'Promo Aktif!',
                        text: resp.message,
                        timer: 1500,
                        showConfirmButton: false
                    });
                } else {
                    appliedVoucher = null;
                    recalculateSummary();
                    localStorage.removeItem("applied_voucher_code");
                    $("#voucherStatusText").text(resp.message).removeClass("text-success").addClass("text-danger").show();
                }
            }
        });
    });
});
</script>

<?php
include 'includes/footer.php';
?>
