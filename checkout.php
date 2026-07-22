<?php
include 'includes/header.php';
?>

<div class="container my-5">
    <h2 class="fw-bold text-gradient mb-4 d-flex align-items-center gap-2">
        <i class="fa-solid fa-truck-fast"></i> Form Pengiriman & Checkout
    </h2>

    <div class="row g-4" id="checkoutMainRow" style="display: none;">
        <!-- Checkout Form details -->
        <div class="col-lg-8 col-12">
            <!-- 1. Alamat Pengiriman -->
            <div class="card-modern p-4 mb-4">
                <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-map-location-dot text-primary"></i> Alamat Pengiriman
                </h5>
                <div class="p-3 border border-custom rounded-3 bg-light mb-3" id="selectedAddressBox">
                    <!-- Loaded via AJAX -->
                    <div class="skeleton w-50 py-2 mb-2"></div>
                    <div class="skeleton w-100 py-3"></div>
                </div>
                <!-- Button to select different address -->
                <button class="btn btn-outline-primary btn-sm rounded" id="btnSelectAddress">
                    <i class="fa-solid fa-arrows-rotate"></i> Pilih Alamat Lain / Ubah Alamat
                </button>
            </div>

            <!-- 2. Kurir & Ongkos Kirim -->
            <div class="card-modern p-4 mb-4">
                <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-box text-primary"></i> Kurir Pengiriman
                </h5>
                <div class="row g-3" id="couriersList">
                    <!-- Skeletons -->
                    <div class="col-md-6"><div class="skeleton py-4 rounded"></div></div>
                </div>
            </div>

            <!-- 3. Metode Pembayaran -->
            <div class="card-modern p-4 mb-4">
                <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-wallet text-primary"></i> Metode Pembayaran
                </h5>
                <div class="row g-3">
                    <div class="col-md-4 col-12">
                        <div class="form-check p-3 border border-custom rounded-3 d-flex align-items-center gap-2" style="cursor: pointer;" onclick="$('#payTransfer').prop('checked', true).trigger('change');">
                            <input class="form-check-input ms-0" type="radio" name="paymentMethod" id="payTransfer" value="transfer" checked>
                            <label class="form-check-label fw-semibold" for="payTransfer">
                                <i class="fa-solid fa-bank text-primary me-1"></i> Bank Transfer
                            </label>
                        </div>
                    </div>
                    <div class="col-md-4 col-12">
                        <div class="form-check p-3 border border-custom rounded-3 d-flex align-items-center gap-2" style="cursor: pointer;" onclick="$('#payCod').prop('checked', true).trigger('change');">
                            <input class="form-check-input ms-0" type="radio" name="paymentMethod" id="payCod" value="cod">
                            <label class="form-check-label fw-semibold" for="payCod">
                                <i class="fa-solid fa-hand-holding-dollar text-success me-1"></i> COD (Bayar di Tempat)
                            </label>
                        </div>
                    </div>
                    <div class="col-md-4 col-12">
                        <div class="form-check p-3 border border-custom rounded-3 d-flex align-items-center gap-2" style="cursor: pointer;" onclick="$('#payQris').prop('checked', true).trigger('change');">
                            <input class="form-check-input ms-0" type="radio" name="paymentMethod" id="payQris" value="qris">
                            <label class="form-check-label fw-semibold" for="payQris">
                                <i class="fa-solid fa-qrcode text-danger me-1"></i> QRIS (Instan)
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4. Catatan Pesanan -->
            <div class="card-modern p-4">
                <h5 class="fw-bold mb-3">Catatan untuk Penjual (Opsional)</h5>
                <textarea class="form-control border-custom" id="textareaNotes" rows="3" placeholder="Masukkan instruksi khusus (contoh: Warna cadangan, bungkus kado, dll)..."></textarea>
            </div>
        </div>

        <!-- Summary Order Sidebar -->
        <div class="col-lg-4 col-12">
            <div class="card-modern p-4 position-sticky" style="top: 100px;">
                <h5 class="fw-bold mb-4">Detail Belanja</h5>
                
                <!-- Items list -->
                <div class="d-flex flex-column gap-3 mb-4" id="orderItemsSummaryList">
                    <!-- Skeletons -->
                    <div class="skeleton py-3 rounded"></div>
                </div>

                <hr class="border-custom my-3">

                <!-- Pricing breakdown -->
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted-custom">Total Belanja</span>
                    <span class="fw-semibold" id="checkoutSubtotal">Rp 0</span>
                </div>
                <div class="d-flex justify-content-between mb-3 text-danger" id="checkoutVoucherDiscountRow" style="display: none;">
                    <span class="text-danger">Diskon Promo (<span id="checkoutVoucherCodeLabel"></span>)</span>
                    <span class="fw-semibold" id="checkoutVoucherDiscountValue">-Rp 0</span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted-custom">Biaya Ongkir</span>
                    <span class="fw-semibold" id="checkoutShippingCost">Rp 0</span>
                </div>

                <hr class="border-custom my-3">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">Total Pembayaran</h5>
                    <h4 class="fw-bold text-primary mb-0" id="checkoutGrandTotal">Rp 0</h4>
                </div>

                <button class="btn btn-primary w-100 py-3 rounded-3 shadow-sm d-flex align-items-center justify-content-center gap-2 fw-semibold fs-5" id="btnSubmitOrder">
                    <i class="fa-solid fa-shield-check"></i> Buat Pesanan Sekarang
                </button>
            </div>
        </div>
    </div>

    <!-- Empty/Fallback screen -->
    <div id="checkoutFallback" class="text-center py-5">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
        <p class="text-muted-custom mt-3">Mempersiapkan rincian checkout Anda...</p>
    </div>
</div>

<script>
$(document).ready(function() {
    // 1. Guard Authentication
    if (!window.PHP_SESSION.user) {
        Swal.fire({
            icon: 'warning',
            title: 'Wajib Login!',
            text: 'Silakan login terlebih dahulu untuk melakukan checkout.',
            timer: 2500,
            showConfirmButton: false
        });
        setTimeout(() => {
            window.location.href = "/login.php?redirect=checkout.php";
        }, 1500);
        return;
    }

    let subtotalValue = 0;
    let shippingValue = 0;
    let discountValue = 0;
    let selectedAddressId = 1; // Default first
    let selectedCourierId = 1; // Default JNE Reguler
    let appliedVoucherCode = localStorage.getItem("applied_voucher_code") || null;
    let customerAddresses = [];

    // Load active address details
    const loadAddress = () => {
        $.get("/api/alamat.php", function(addresses) {
            customerAddresses = addresses;
            if (addresses.length === 0) {
                $("#selectedAddressBox").html('<div class="text-danger small"><i class="fa fa-exclamation-triangle"></i> Anda belum memiliki alamat pengiriman! Silakan tambahkan alamat pengiriman terlebih dahulu.</div>');
                return;
            }

            // Find either the selectedAddressId, or the primary address, or fallback to first address
            let addr = addresses.find(a => a.id === selectedAddressId);
            if (!addr) {
                addr = addresses.find(a => a.status_utama === 1) || addresses[0];
            }
            
            selectedAddressId = addr.id;

            const addressHtml = `
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="badge bg-primary badge-custom">${addr.label_alamat}${addr.status_utama === 1 ? ' (Utama)' : ''}</span>
                    <span class="fw-semibold text-primary"><i class="fa fa-user"></i> ${addr.penerima} (${addr.no_hp})</span>
                </div>
                <p class="text-muted-custom mb-0 small">
                    ${addr.provinsi}, ${addr.kota_kabupaten}, Kecamatan ${addr.kecamatan}, Kode Pos ${addr.kode_pos}<br>
                    <strong>Detail:</strong> ${addr.detail_alamat}
                </p>
            `;
            $("#selectedAddressBox").html(addressHtml);
        });
    };

    // Load couriers list
    const loadCouriers = () => {
        $.get("/api/reports.php", function() {
            // Emulate available couriers
            const couriers = [
                { id: 1, nama_kurir: "JNE", layanan: "REG (Reguler)", tarif_per_kg: 10000 },
                { id: 2, nama_kurir: "JNE", layanan: "YES (Yakin Esok Sampai)", tarif_per_kg: 22000 },
                { id: 3, nama_kurir: "SiCepat", layanan: "REG (Reguler)", tarif_per_kg: 9000 },
                { id: 4, nama_kurir: "POS Indonesia", layanan: "Kilat Khusus", tarif_per_kg: 8000 }
            ];

            let html = "";
            couriers.forEach((cr, index) => {
                const isChecked = cr.id === selectedCourierId;
                html += `
                    <div class="col-md-6 col-12">
                        <div class="form-check p-3 border border-custom rounded-3 d-flex align-items-center justify-content-between gap-2" style="cursor: pointer;" onclick="$('#courier_${cr.id}').prop('checked', true).trigger('change');">
                            <div class="d-flex align-items-center">
                                <input class="form-check-input ms-0 me-2" type="radio" name="courierOption" id="courier_${cr.id}" value="${cr.id}" ${isChecked ? 'checked' : ''}>
                                <label class="form-check-label" for="courier_${cr.id}">
                                    <strong class="text-primary">${cr.nama_kurir}</strong><br>
                                    <span class="text-muted-custom small">${cr.layanan}</span>
                                </label>
                            </div>
                            <span class="fw-bold text-success">${formatRupiah(cr.tarif_per_kg)}</span>
                        </div>
                    </div>
                `;
            });
            $("#couriersList").html(html);
        });
    };

    // Calculate billing summary
    const calculateBill = () => {
        $.get("/api/cart.php", function(resp) {
            if (resp.status !== "success" || resp.items.length === 0) {
                window.location.href = "/cart.php";
                return;
            }

            $("#checkoutFallback").hide();
            $("#checkoutMainRow").show();

            subtotalValue = resp.total;
            $("#checkoutSubtotal").text(formatRupiah(subtotalValue));

            // Load items summary list
            let itemsListHtml = "";
            resp.items.forEach(item => {
                const finalItemPrice = item.harga * (1 - item.diskon / 100);
                itemsListHtml += `
                    <div class="d-flex justify-content-between align-items-center border-bottom border-custom pb-2">
                        <div style="max-width: 70%;">
                            <h6 class="fw-bold text-truncate mb-0 small">${item.nama_produk}</h6>
                            <span class="text-muted-custom small">${item.qty}x ${formatRupiah(finalItemPrice)}</span>
                        </div>
                        <span class="fw-bold text-primary small">${formatRupiah(item.subtotal)}</span>
                    </div>
                `;
            });
            $("#orderItemsSummaryList").html(itemsListHtml);

            // Fetch courier cost
            const activeCourierOption = $("input[name='courierOption']:checked").val();
            const selectedCourierVal = parseInt(activeCourierOption || selectedCourierId);
            const couriersArr = [
                { id: 1, tarif_per_kg: 10000 },
                { id: 2, tarif_per_kg: 22000 },
                { id: 3, tarif_per_kg: 9000 },
                { id: 4, tarif_per_kg: 8000 }
            ];
            const activeCourier = couriersArr.find(c => c.id === selectedCourierVal);
            shippingValue = activeCourier ? activeCourier.tarif_per_kg : 10000;
            $("#checkoutShippingCost").text(formatRupiah(shippingValue));

            // Voucher calculation
            if (appliedVoucherCode) {
                $.ajax({
                    url: "/api/voucher.php",
                    method: "POST",
                    data: {
                        kode_voucher: appliedVoucherCode,
                        total_belanja: subtotalValue
                    },
                    success: function(vResp) {
                        if (vResp.status === "success") {
                            discountValue = vResp.potongan;
                            $("#checkoutVoucherCodeLabel").text(appliedVoucherCode);
                            $("#checkoutVoucherDiscountValue").text(`-${formatRupiah(discountValue)}`);
                            $("#checkoutVoucherDiscountRow").show();
                        } else {
                            discountValue = 0;
                            $("#checkoutVoucherDiscountRow").hide();
                        }
                        updateGrandTotal();
                    }
                });
            } else {
                discountValue = 0;
                $("#checkoutVoucherDiscountRow").hide();
                updateGrandTotal();
            }
        });
    };

    const updateGrandTotal = () => {
        const grandTotal = subtotalValue - discountValue + shippingValue;
        $("#checkoutGrandTotal").text(formatRupiah(grandTotal > 0 ? grandTotal : 0));
    };

    loadAddress();
    loadCouriers();
    calculateBill();

    // Courier selection change
    $(document).on("change", "input[name='courierOption']", function() {
        selectedCourierId = parseInt($(this).val());
        calculateBill();
    });

    // Address Change / Select Another modal/popup
    $("#btnSelectAddress").click(function(e) {
        e.preventDefault();
        
        let addressCardsHtml = '<div class="text-start" style="max-height: 400px; overflow-y: auto;">';
        customerAddresses.forEach(addr => {
            const isSelected = addr.id === selectedAddressId;
            addressCardsHtml += `
                <div class="card p-3 mb-2 border btn-choose-address-item" 
                     data-id="${addr.id}" 
                     style="cursor:pointer; border-color: ${isSelected ? '#2563EB' : '#e5e7eb'} !important; background-color: ${isSelected ? '#F0F9FF' : '#ffffff'};">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <strong class="text-dark">${addr.label_alamat} ${addr.status_utama === 1 ? '<span class="badge bg-primary ms-1 text-white">Utama</span>' : ''}</strong>
                        ${isSelected ? '<span class="text-primary fw-bold small"><i class="fa fa-check-circle"></i> Terpilih</span>' : ''}
                    </div>
                    <p class="mb-0 small text-muted-custom">
                        <strong>${addr.penerima} (${addr.no_hp})</strong><br>
                        ${addr.provinsi}, ${addr.kota_kabupaten}, ${addr.kecamatan}, ${addr.kode_pos}<br>
                        Detail: ${addr.detail_alamat}
                    </p>
                </div>
            `;
        });
        addressCardsHtml += `
            <button class="btn btn-outline-primary btn-sm w-100 rounded mt-2 btn-add-address-checkout"><i class="fa fa-plus"></i> Tambah Alamat Baru</button>
        </div>`;

        Swal.fire({
            title: 'Pilih Alamat Pengiriman',
            html: addressCardsHtml,
            showConfirmButton: false,
            showCancelButton: true,
            cancelButtonText: 'Tutup',
            cancelButtonColor: '#EF4444'
        });
    });

    // Handle address selection from modal
    $(document).on("click", ".btn-choose-address-item", function() {
        const id = $(this).data("id");
        selectedAddressId = parseInt(id);
        loadAddress();
        Swal.close();
        showToast("Alamat pengiriman berhasil diganti!", "success");
    });

    // Add Address Form inside Checkout
    const showAddAddressCheckoutModal = () => {
        Swal.fire({
            title: 'Tambah Alamat Baru',
            html: `
                <div class="text-start">
                    <div class="row g-2">
                        <div class="col-6 mb-2">
                            <label class="form-label small fw-bold text-muted mb-1">Label Alamat:</label>
                            <input type="text" id="addrLabel" class="form-control form-control-sm" value="Rumah" placeholder="Rumah, Kantor..." required>
                        </div>
                        <div class="col-6 mb-2">
                            <label class="form-label small fw-bold text-muted mb-1">Penerima:</label>
                            <input type="text" id="addrPenerima" class="form-control form-control-sm" value="${window.PHP_SESSION?.user?.nama_lengkap || ''}" placeholder="Nama Penerima" required>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-muted mb-1">Nomor HP / WA:</label>
                        <input type="text" id="addrNoHp" class="form-control form-control-sm" value="${window.PHP_SESSION?.user?.no_hp || ''}" placeholder="08xxxxxxxxxx" required>
                    </div>
                    <div class="row g-2">
                        <div class="col-6 mb-2">
                            <label class="form-label small fw-bold text-muted mb-1">Provinsi:</label>
                            <input type="text" id="addrProvinsi" class="form-control form-control-sm" value="DKI Jakarta" placeholder="Provinsi" required>
                        </div>
                        <div class="col-6 mb-2">
                            <label class="form-label small fw-bold text-muted mb-1">Kota/Kabupaten:</label>
                            <input type="text" id="addrKota" class="form-control form-control-sm" value="Jakarta Selatan" placeholder="Kota/Kabupaten" required>
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col-6 mb-2">
                            <label class="form-label small fw-bold text-muted mb-1">Kecamatan:</label>
                            <input type="text" id="addrKecamatan" class="form-control form-control-sm" value="Kebayoran Baru" placeholder="Kecamatan" required>
                        </div>
                        <div class="col-6 mb-2">
                            <label class="form-label small fw-bold text-muted mb-1">Kode Pos:</label>
                            <input type="text" id="addrKodePos" class="form-control form-control-sm" value="12110" placeholder="Kode Pos" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted mb-1">Alamat Lengkap / Detail:</label>
                        <textarea id="addrDetail" class="form-control form-control-sm" rows="3" placeholder="Nama Jalan, RT/RW, No Rumah..." required></textarea>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="addrUtama" checked>
                        <label class="form-check-label small fw-semibold text-muted" for="addrUtama">Jadikan Alamat Utama</label>
                    </div>
                </div>
            `,
            showCancelButton: true,
            confirmButtonColor: '#2563EB',
            confirmButtonText: 'Simpan Alamat',
            cancelButtonText: 'Batal',
            preConfirm: () => {
                const labelVal = $("#addrLabel").val().trim();
                const penerimaVal = $("#addrPenerima").val().trim();
                const noHpVal = $("#addrNoHp").val().trim();
                const provinsiVal = $("#addrProvinsi").val().trim();
                const kotaVal = $("#addrKota").val().trim();
                const kecamatanVal = $("#addrKecamatan").val().trim();
                const kodePosVal = $("#addrKodePos").val().trim();
                const detailVal = $("#addrDetail").val().trim();
                const utamaVal = $("#addrUtama").is(":checked") ? 1 : 0;

                if (!labelVal || !penerimaVal || !noHpVal || !provinsiVal || !kotaVal || !kecamatanVal || !kodePosVal || !detailVal) {
                    Swal.showValidationMessage('Semua inputan wajib diisi!');
                    return false;
                }

                return {
                    label_alamat: labelVal,
                    penerima: penerimaVal,
                    no_hp: noHpVal,
                    provinsi: provinsiVal,
                    kota_kabupaten: kotaVal,
                    kecamatan: kecamatanVal,
                    kode_pos: kodePosVal,
                    detail_alamat: detailVal,
                    status_utama: utamaVal
                };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Menyimpan...',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading(); }
                });

                $.ajax({
                    url: "/api/alamat-save.php",
                    method: "POST",
                    contentType: "application/json",
                    data: JSON.stringify(result.value),
                    success: function(resp) {
                        Swal.close();
                        if (resp.status === "success") {
                            showToast(resp.message, "success");
                            selectedAddressId = resp.address.id;
                            loadAddress();
                        } else {
                            Swal.fire({ icon: 'error', title: 'Gagal!', text: resp.message });
                        }
                    },
                    error: function() {
                        Swal.close();
                        Swal.fire({ icon: 'error', title: 'Error!', text: 'Gagal menyimpan alamat baru.' });
                    }
                });
            }
        });
    };

    $(document).on("click", ".btn-add-address-checkout", function(e) {
        e.preventDefault();
        showAddAddressCheckoutModal();
    });

    // Create Order / Submit checkout
    $("#btnSubmitOrder").click(function(e) {
        e.preventDefault();

        const paymentMethod = $("input[name='paymentMethod']:checked").val();
        const notes = $("#textareaNotes").val();

        Swal.fire({
            title: 'Konfirmasi Pesanan?',
            text: 'Harap periksa kembali detail pesanan Anda sebelum membuat pesanan.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#2563EB',
            cancelButtonColor: '#EF4444',
            confirmButtonText: 'Ya, Buat Pesanan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Show dynamic loading
                Swal.fire({
                    title: 'Memproses Pesanan...',
                    text: 'Mohon tunggu sebentar...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading()
                    }
                });

                $.ajax({
                    url: "/api/checkout.php",
                    method: "POST",
                    data: {
                        alamat_id: selectedAddressId,
                        kurir_id: selectedCourierId,
                        kode_voucher: appliedVoucherCode,
                        catatan: notes,
                        metode_pembayaran: paymentMethod
                    },
                    success: function(resp) {
                        Swal.close();
                        if (resp.status === "success") {
                            // Clear applied voucher
                            localStorage.removeItem("applied_voucher_code");
                            
                            Swal.fire({
                                icon: 'success',
                                title: 'Pesanan Dibuat!',
                                text: 'Pesanan Anda sukses dibuat dengan kode: ' + resp.kode_order,
                                confirmButtonColor: '#2563EB'
                            }).then(() => {
                                window.location.href = `/invoice.php?kode=${resp.kode_order}`;
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.close();
                        Swal.fire({
                            icon: 'error',
                            title: 'Checkout Gagal!',
                            text: xhr.responseJSON?.message || 'Terjadi kesalahan saat checkout.'
                        });
                    }
                });
            }
        });
    });
});
</script>

<?php
include 'includes/footer.php';
?>
