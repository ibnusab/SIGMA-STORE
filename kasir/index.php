<?php
include 'includes/kasir_header.php';
?>

<div class="row g-4">
    <!-- Left column: Products Catalog with live search and filtering -->
    <div class="col-lg-7 col-12">
        <div class="card-modern p-4 h-100">
            <!-- Search bar & SKU scan -->
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 pb-3 border-bottom border-custom">
                <h5 class="fw-bold mb-0 text-gradient"><i class="fa fa-boxes"></i> Katalog Produk</h5>
                <div class="input-group" style="max-width: 320px;">
                    <span class="input-group-text bg-light border-custom"><i class="fa fa-search"></i></span>
                    <input type="text" class="form-control border-custom" id="inputSearchPOS" placeholder="Cari Barcode / SKU / Nama...">
                </div>
            </div>

            <!-- Products Grid -->
            <div class="row row-cols-md-3 row-cols-sm-2 row-cols-1 g-3" id="posProductsGrid">
                <!-- Skeletons -->
                <div class="col"><div class="skeleton py-5 rounded"></div></div>
                <div class="col"><div class="skeleton py-5 rounded"></div></div>
                <div class="col"><div class="skeleton py-5 rounded"></div></div>
            </div>
        </div>
    </div>

    <!-- Right column: Active POS Bill receipt checkout -->
    <div class="col-lg-5 col-12">
        <div class="card-modern p-4 h-100 bg-white">
            <h5 class="fw-bold mb-3 d-flex align-items-center justify-content-between border-bottom border-custom pb-3">
                <span><i class="fa fa-receipt text-primary"></i> Struk Transaksi POS</span>
                <span class="small font-monospace text-muted" id="posClock">00:00:00</span>
            </h5>

            <!-- Bill list items -->
            <div class="overflow-auto border rounded border-custom bg-light p-2 mb-4" style="height: 250px;" id="posBillContainer">
                <div class="text-center py-5 text-muted small" id="emptyPosBillMessage">
                    <i class="fa-solid fa-calculator fs-2 text-muted mb-2 d-block"></i>
                    Belum ada produk terpilih.<br>Klik tombol tambah (+) pada katalog produk.
                </div>
                <!-- Selected items listed dynamically -->
                <table class="table table-sm align-middle mb-0" id="posBillTable" style="display: none;">
                    <thead>
                        <tr class="small text-muted-custom">
                            <th>Produk</th>
                            <th class="text-center" style="width: 80px;">Qty</th>
                            <th class="text-end">Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="posBillTableBody"></tbody>
                </table>
            </div>

            <!-- Summary math calculations -->
            <div class="mb-4">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted-custom small">Subtotal Belanja</span>
                    <span class="fw-semibold" id="posSubtotal">Rp 0</span>
                </div>
                <div class="d-flex justify-content-between mb-3 align-items-center">
                    <span class="text-muted-custom small">Potongan Diskon Manual</span>
                    <div class="input-group input-group-sm" style="width: 130px;">
                        <input type="number" class="form-control text-end border-custom" id="inputPosDiscount" value="0" min="0">
                        <span class="input-group-text border-custom">%</span>
                    </div>
                </div>
                <hr class="border-custom my-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Total Tagihan</h5>
                    <h4 class="fw-bold text-primary mb-0" id="posGrandTotal">Rp 0</h4>
                </div>
            </div>

            <!-- Cash Drawer & Change Calculations -->
            <div class="card p-3 bg-light border-0 rounded mb-4">
                <h6 class="fw-bold small text-muted mb-2"><i class="fa fa-wallet"></i> Pembayaran Tunai (Cash)</h6>
                <div class="row g-2 align-items-center mb-3">
                    <div class="col-6">
                        <label class="small text-muted mb-1">Diterima (Uang Tunai):</label>
                        <div class="input-group">
                            <span class="input-group-text border-custom text-muted small">Rp</span>
                            <input type="number" class="form-control border-custom fw-bold text-success" id="inputPosCashPaid" placeholder="0">
                        </div>
                    </div>
                    <div class="col-6">
                        <label class="small text-muted mb-1">Kembalian Uang:</label>
                        <h4 class="fw-bold text-dark mb-0 font-monospace pt-1" id="posChangeText">Rp 0</h4>
                    </div>
                </div>

                <!-- Shortcuts for cash denominations -->
                <div class="d-flex flex-wrap gap-1">
                    <button class="btn btn-outline-secondary btn-xs rounded text-dark btn-cash-quick" data-val="100000">100k</button>
                    <button class="btn btn-outline-secondary btn-xs rounded text-dark btn-cash-quick" data-val="200000">200k</button>
                    <button class="btn btn-outline-secondary btn-xs rounded text-dark btn-cash-quick" data-val="500000">500k</button>
                    <button class="btn btn-outline-secondary btn-xs rounded text-dark btn-cash-quick" data-val="1000000">1M</button>
                    <button class="btn btn-outline-secondary btn-xs rounded text-dark btn-cash-quick" id="btnCashPas">Uang Pas</button>
                </div>
            </div>

            <!-- Submission triggers -->
            <div class="row g-2">
                <div class="col-6">
                    <button class="btn btn-outline-danger w-100 py-2.5 rounded d-flex align-items-center justify-content-center gap-1" id="btnCancelPOS">
                        <i class="fa fa-trash"></i> Batal / Reset
                    </button>
                </div>
                <div class="col-6">
                    <button class="btn btn-primary w-100 py-2.5 rounded fw-bold shadow-sm d-flex align-items-center justify-content-center gap-1" id="btnSubmitPOS">
                        <i class="fa fa-print"></i> Bayar & Cetak
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Receipt Print Preview dialog -->
<div class="modal fade" id="printPosModal" tabindex="-1" aria-labelledby="printPosModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content card-modern p-4 border-0 shadow">
            <div class="text-center font-monospace" style="font-size: 0.8rem;">
                <h5 class="fw-bold mb-1">SIGMA STORE POS</h5>
                <p class="mb-2">Ruko Emerald Blok B No. 12, Sudirman<br>Telp: 021-99887766</p>
                <hr class="border-dashed my-2">
                
                <div class="text-start mb-2">
                    <div>No. POS: <span id="receiptPosId">POS-000000</span></div>
                    <div>Waktu: <span id="receiptPosTime">00/00/00 00:00</span></div>
                    <div>Kasir: <span id="receiptPosStaff">Kasir Toko</span></div>
                </div>

                <hr class="border-dashed my-2">

                <!-- Items -->
                <div class="text-start" id="receiptPosItemsList"></div>

                <hr class="border-dashed my-2">

                <div class="d-flex justify-content-between mb-1">
                    <span>Subtotal</span>
                    <span id="receiptPosSubtotal">Rp 0</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span>Diskon</span>
                    <span id="receiptPosDiscount">Rp 0</span>
                </div>
                <div class="d-flex justify-content-between mb-1 fw-bold">
                    <span>Grand Total</span>
                    <span id="receiptPosGrand">Rp 0</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span>Bayar (Cash)</span>
                    <span id="receiptPosCash">Rp 0</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span>Kembalian</span>
                    <span id="receiptPosChange">Rp 0</span>
                </div>

                <hr class="border-dashed my-2">
                <p class="mb-0 text-center text-muted-custom">Terima kasih atas kunjungan Anda!</p>
                <p class="mb-0 text-center text-muted-custom">Barang yang dibeli tidak dapat ditukar.</p>
            </div>
            
            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-outline-secondary btn-sm w-100" data-bs-dismiss="modal">Tutup</button>
                <button class="btn btn-primary btn-sm w-100" id="btnActuallyPrintReceipt"><i class="fa fa-print"></i> Print</button>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    let productsCatalog = [];
    let posCart = [];
    let subtotalValue = 0;
    let grandTotalValue = 0;
    let discountPercent = 0;

    // 1. Clock timer
    setInterval(() => {
        const d = new Date();
        $("#posClock").text(d.toTimeString().split(' ')[0]);
    }, 1000);

    // 2. Fetch products
    const loadProducts = () => {
        $.get("/api/products.php", function(prods) {
            productsCatalog = prods;
            renderProducts(productsCatalog);
        });
    };

    const renderProducts = (list) => {
        if (list.length === 0) {
            $("#posProductsGrid").html(`<div class="col-12 py-5 text-center text-muted">Produk tidak ditemukan.</div>`);
            return;
        }

        let html = "";
        list.forEach(p => {
            const finalPrice = p.harga * (1 - p.diskon / 100);
            html += `
                <div class="col">
                    <div class="card h-100 border border-custom p-3 text-center" style="border-radius:15px; background:var(--card-bg);">
                        <img src="/assets/images/${p.foto_utama}" class="img-fluid mb-2 mx-auto bg-light p-1 rounded" style="width:75px; height:75px; object-fit:contain;">
                        <h6 class="fw-bold text-dark text-truncate mb-1" style="font-size:0.85rem;">${p.nama_produk}</h6>
                        <div class="small font-monospace text-muted mb-2" style="font-size:0.7rem;">SKU: ${p.sku}</div>
                        <div class="fw-bold text-primary mb-3" style="font-size:0.9rem;">${formatRupiah(finalPrice)}</div>
                        <button class="btn btn-primary btn-sm rounded-circle btn-pos-add-item w-100 py-1.5" data-id="${p.id}">
                            <i class="fa fa-plus"></i> Tambah
                        </button>
                    </div>
                </div>
            `;
        });
        $("#posProductsGrid").html(html);
    };

    loadProducts();

    // 3. Search and filter logic
    $("#inputSearchPOS").on("input", function() {
        const query = $(this).val().toLowerCase();
        const filtered = productsCatalog.filter(p => 
            p.nama_produk.toLowerCase().includes(query) || 
            p.sku.toLowerCase().includes(query) || 
            p.barcode.toLowerCase().includes(query)
        );
        renderProducts(filtered);
    });

    // 4. Add item to POS receipt cart
    $(document).on("click", ".btn-pos-add-item", function() {
        const id = $(this).data("id");
        const prod = productsCatalog.find(p => p.id === Number(id));

        if (!prod) return;

        const finalPrice = prod.harga * (1 - prod.diskon / 100);
        const existing = posCart.find(item => item.id === prod.id);

        if (existing) {
            existing.qty += 1;
            existing.subtotal = existing.qty * existing.price;
        } else {
            posCart.push({
                id: prod.id,
                name: prod.nama_produk,
                price: finalPrice,
                qty: 1,
                subtotal: finalPrice
            });
        }

        renderPOSCart();
    });

    const renderPOSCart = () => {
        if (posCart.length === 0) {
            $("#posBillTable").hide();
            $("#emptyPosBillMessage").show();
            subtotalValue = 0;
            grandTotalValue = 0;
            calculatePOSBill();
            return;
        }

        $("#emptyPosBillMessage").hide();
        $("#posBillTable").show();

        let tbodyHtml = "";
        posCart.forEach((item, index) => {
            tbodyHtml += `
                <tr class="border-bottom border-custom small">
                    <td class="fw-bold text-dark py-2" style="max-width:150px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">${item.name}</td>
                    <td class="text-center">
                        <div class="input-group input-group-sm">
                            <button class="btn btn-outline-secondary btn-xs border-custom btn-pos-qty-minus" data-idx="${index}" style="padding:1px 6px;">-</button>
                            <input type="text" class="form-control text-center p-0 border-custom font-monospace text-xs" value="${item.qty}" readonly style="width:30px;">
                            <button class="btn btn-outline-secondary btn-xs border-custom btn-pos-qty-plus" data-idx="${index}" style="padding:1px 6px;">+</button>
                        </div>
                    </td>
                    <td class="text-end fw-bold text-primary">${formatRupiah(item.subtotal)}</td>
                    <td class="text-end">
                        <button class="btn btn-link text-danger btn-xs p-0 btn-pos-delete-item" data-idx="${index}"><i class="fa fa-times-circle fs-6"></i></button>
                    </td>
                </tr>
            `;
        });
        $("#posBillTableBody").html(tbodyHtml);

        // Sum calculations
        subtotalValue = posCart.reduce((sum, item) => sum + item.subtotal, 0);
        calculatePOSBill();
    };

    const calculatePOSBill = () => {
        $("#posSubtotal").text(formatRupiah(subtotalValue));
        discountPercent = parseInt($("#inputPosDiscount").val()) || 0;
        const discountAmount = (discountPercent / 100) * subtotalValue;
        grandTotalValue = subtotalValue - discountAmount;
        $("#posGrandTotal").text(formatRupiah(grandTotalValue));

        calculatePOSChange();
    };

    const calculatePOSChange = () => {
        const cashPaid = parseInt($("#inputPosCashPaid").val()) || 0;
        const change = cashPaid - grandTotalValue;
        
        if (change >= 0) {
            $("#posChangeText").text(formatRupiah(change)).removeClass("text-danger").addClass("text-success");
        } else {
            $("#posChangeText").text("-" + formatRupiah(Math.abs(change))).removeClass("text-success").addClass("text-danger");
        }
    };

    // Listeners for quantity triggers
    $(document).on("click", ".btn-pos-qty-plus", function() {
        const idx = $(this).data("idx");
        posCart[idx].qty += 1;
        posCart[idx].subtotal = posCart[idx].qty * posCart[idx].price;
        renderPOSCart();
    });

    $(document).on("click", ".btn-pos-qty-minus", function() {
        const idx = $(this).data("idx");
        if (posCart[idx].qty > 1) {
            posCart[idx].qty -= 1;
            posCart[idx].subtotal = posCart[idx].qty * posCart[idx].price;
        } else {
            posCart.splice(idx, 1);
        }
        renderPOSCart();
    });

    $(document).on("click", ".btn-pos-delete-item", function() {
        const idx = $(this).data("idx");
        posCart.splice(idx, 1);
        renderPOSCart();
    });

    $("#inputPosDiscount").on("input", calculatePOSBill);
    $("#inputPosCashPaid").on("input", calculatePOSChange);

    // Fast denominations clicks
    $(".btn-cash-quick").click(function() {
        const value = parseInt($(this).data("val"));
        $("#inputPosCashPaid").val(value);
        calculatePOSChange();
    });

    $("#btnCashPas").click(function() {
        $("#inputPosCashPaid").val(Math.ceil(grandTotalValue));
        calculatePOSChange();
    });

    // POS cancel
    $("#btnCancelPOS").click(function() {
        Swal.fire({
            title: 'Batalkan Transaksi?',
            text: 'Semua produk yang ada di receipt belanja ini akan di-reset.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#EF4444',
            confirmButtonText: 'Reset'
        }).then((res) => {
            if (res.isConfirmed) {
                posCart = [];
                renderPOSCart();
                $("#inputPosCashPaid").val("");
            }
        });
    });

    // POS submit
    $("#btnSubmitPOS").click(function() {
        if (posCart.length === 0) {
            Swal.fire({ icon: 'warning', title: 'Belanja Kosong!', text: 'Silakan pilih produk terlebih dahulu!' });
            return;
        }

        const cashPaid = parseInt($("#inputPosCashPaid").val()) || 0;
        if (cashPaid < grandTotalValue) {
            Swal.fire({ icon: 'warning', title: 'Uang Kurang!', text: 'Uang pembayaran tunai yang diinput kurang dari total tagihan!' });
            return;
        }

        Swal.fire({
            title: 'Memproses Transaksi...',
            text: 'Menyimpan penjualan POS ke database',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });

        // Setup print modal details placeholder or let the server generate
        const todayStr = new Date().toISOString().slice(0, 10).replace(/-/g, "");
        const tempId = "POS-" + todayStr + "-" + Math.floor(Math.random() * 9000 + 1000);

        $.ajax({
            url: "/api/kasir/order.php",
            method: "POST",
            contentType: "application/json",
            data: JSON.stringify({
                items: posCart,
                discount_percent: discountPercent,
                cash_paid: cashPaid,
                subtotal: subtotalValue,
                grand_total: grandTotalValue,
                kode_pos: tempId
            }),
            success: function(resp) {
                Swal.close();
                if (resp.status === "success") {
                    const formatTime = new Date().toLocaleString();

                    $("#receiptPosId").text(resp.kode_order || tempId);
                    $("#receiptPosTime").text(formatTime);
                    $("#receiptPosStaff").text(window.PHP_SESSION.user ? window.PHP_SESSION.user.nama_lengkap : "Kasir");

                    let itemsListHtml = "";
                    posCart.forEach(item => {
                        itemsListHtml += `
                            <div class="d-flex justify-content-between">
                                <span>${item.name} (${item.qty}x)</span>
                                <span>${formatRupiah(item.subtotal)}</span>
                            </div>
                        `;
                    });
                    $("#receiptPosItemsList").html(itemsListHtml);

                    $("#receiptPosSubtotal").text(formatRupiah(subtotalValue));
                    const discValue = (discountPercent / 100) * subtotalValue;
                    $("#receiptPosDiscount").text(formatRupiah(discValue));
                    $("#receiptPosGrand").text(formatRupiah(grandTotalValue));
                    $("#receiptPosCash").text(formatRupiah(cashPaid));
                    $("#receiptPosChange").text(formatRupiah(cashPaid - grandTotalValue));

                    $("#printPosModal").modal("show");
                } else {
                    Swal.fire({ icon: 'error', title: 'Gagal!', text: resp.message });
                }
            },
            error: function(xhr) {
                Swal.close();
                Swal.fire({
                    icon: 'error',
                    title: 'Kesalahan!',
                    text: xhr.responseJSON?.message || 'Gagal menyimpan transaksi ke server.'
                });
            }
        });
    });

    // Actually print receipt click
    $("#btnActuallyPrintReceipt").click(function() {
        $("#printPosModal").modal("hide");
        
        Swal.fire({
            icon: 'success',
            title: 'Transaksi Sukses!',
            text: 'Receipt fisik kasir berhasil dikirim ke antrean mesin printer thermal.',
            timer: 1500,
            showConfirmButton: false
        }).then(() => {
            // Clear POS for next customer
            posCart = [];
            renderPOSCart();
            $("#inputPosCashPaid").val("");
            $("#inputPosDiscount").val("0");
            // Reload product catalog to get latest stock levels
            loadProducts();
        });
    });
});
</script>

<?php
include 'includes/kasir_footer.php';
?>
