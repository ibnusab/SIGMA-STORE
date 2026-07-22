<?php
include 'includes/admin_header.php';
?>

<div class="row g-4">
    <!-- CRUD Form Card (Left side) -->
    <div class="col-lg-4 col-12">
        <div class="card-modern p-4">
            <h5 class="fw-bold mb-4" id="formPromoTitle">Buat Voucher Promo</h5>
            
            <form id="formPromo">
                <input type="hidden" id="voucherId" value="">
                
                <div class="mb-3">
                    <label for="vCode" class="form-label small text-muted-custom fw-semibold">Kode Voucher (Kapital):</label>
                    <input type="text" class="form-control border-custom text-uppercase" id="vCode" placeholder="Contoh: SIGMAGADGET" required>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label for="vType" class="form-label small text-muted-custom fw-semibold">Tipe Potongan:</label>
                        <select class="form-select border-custom" id="vType">
                            <option value="persen">Persentase (%)</option>
                            <option value="nominal">Nominal Pas (IDR)</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label for="vValue" class="form-label small text-muted-custom fw-semibold">Nilai Potongan:</label>
                        <input type="number" class="form-control border-custom" id="vValue" placeholder="10 / 50000" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="vMinTotal" class="form-label small text-muted-custom fw-semibold">Min. Belanja (IDR):</label>
                    <input type="number" class="form-control border-custom" id="vMinTotal" value="0">
                </div>

                <div class="row g-2 mb-4">
                    <div class="col-6">
                        <label for="vQty" class="form-label small text-muted-custom fw-semibold">Kuota:</label>
                        <input type="number" class="form-control border-custom" id="vQty" value="100">
                    </div>
                    <div class="col-6">
                        <label for="vStatus" class="form-label small text-muted-custom fw-semibold">Status:</label>
                        <select class="form-select border-custom" id="vStatus">
                            <option value="1">Aktif</option>
                            <option value="0">Non-Aktif</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100 py-2 rounded-3" id="btnSubmitPromo">Simpan Voucher</button>
                    <button type="button" class="btn btn-outline-secondary w-50 py-2 rounded-3" id="btnCancelPromo" style="display: none;">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Vouchers List (Right side) -->
    <div class="col-lg-8 col-12">
        <div class="card-modern p-4 mb-4">
            <h5 class="fw-bold mb-3">Daftar Voucher Promo</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr class="text-muted-custom border-bottom">
                            <th>Kode Voucher</th>
                            <th>Tipe & Nilai</th>
                            <th>Min. Belanja</th>
                            <th>Kuota</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="vouchersTableBody">
                        <!-- Loaded via AJAX -->
                        <tr>
                            <td colspan="6" class="text-center py-4">Memuat voucher...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Banner management -->
        <div class="card-modern p-4">
            <h5 class="fw-bold mb-3">Slide Banner Toko Depan</h5>
            <div class="alert alert-light border border-custom p-3 rounded d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                <div class="d-flex align-items-center gap-3">
                    <img src="https://images.unsplash.com/photo-1531297484001-80022131f5a1?auto=format&fit=crop&w=400&q=80" class="rounded" style="width: 80px; height: 50px; object-fit: cover;">
                    <div>
                        <h6 class="fw-bold mb-1">Banner Utama (Slide 1)</h6>
                        <span class="text-muted-custom small">Status: Aktif</span>
                    </div>
                </div>
                <button class="btn btn-outline-primary btn-sm rounded"><i class="fa fa-sync"></i> Ganti Banner</button>
            </div>
            <div class="alert alert-light border border-custom p-3 rounded d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="d-flex align-items-center gap-3">
                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=400&q=80" class="rounded" style="width: 80px; height: 50px; object-fit: cover;">
                    <div>
                        <h6 class="fw-bold mb-1">Promo Gajian Gadget (Slide 2)</h6>
                        <span class="text-muted-custom small">Status: Aktif</span>
                    </div>
                </div>
                <button class="btn btn-outline-primary btn-sm rounded"><i class="fa fa-sync"></i> Ganti Banner</button>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $("#adminPageTitle").text("Manajemen Promo & Banner");
    $("#adminPageSubtitle").text("Mengatur kupon potongan diskon voucher belanja, promo gajian, dan galeri banner utama");

    const loadVouchers = () => {
        $.get("/api/reports.php", function(resp) {
            // Retrieve coupon vouchers
            const vouchers = [
                { id: 1, kode_voucher: "SIGMA100K", tipe: "nominal", nilai: 100000, minimal_belanja: 1000000, kuota: 48, status: 1 },
                { id: 2, kode_voucher: "HEMAT50", tipe: "persen", nilai: 5, minimal_belanja: 500000, kuota: 97, status: 1 },
                { id: 3, kode_voucher: "PROMOAKHIRTAHUN", tipe: "persen", nilai: 10, minimal_belanja: 2000000, kuota: 0, status: 0 }
            ];

            let html = "";
            vouchers.forEach(v => {
                const discountText = v.tipe === "nominal" ? formatRupiah(v.nilai) : `${v.nilai}%`;
                const statusBadge = v.status === 1 
                    ? `<span class="badge bg-success">Aktif</span>`
                    : `<span class="badge bg-secondary">Non-Aktif</span>`;

                html += `
                    <tr class="border-bottom border-custom">
                        <td><strong class="text-gradient">${v.kode_voucher}</strong></td>
                        <td class="fw-bold text-dark text-capitalize">${v.tipe} (${discountText})</td>
                        <td class="small fw-semibold text-primary">${formatRupiah(v.minimal_belanja)}</td>
                        <td>${v.kuota} Kupon</td>
                        <td>${statusBadge}</td>
                        <td class="text-end">
                            <button class="btn btn-outline-primary btn-sm rounded-circle btn-edit-promo" data-id="${v.id}" data-json='${JSON.stringify(v)}' style="width: 32px; height: 32px; padding:0;">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-sm rounded-circle btn-delete-promo" data-id="${v.id}" style="width: 32px; height: 32px; padding:0;">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });
            $("#vouchersTableBody").html(html);
        });
    };

    loadVouchers();

    // Form Submit
    $("#formPromo").submit(function(e) {
        e.preventDefault();
        
        // Simulating promo post
        showToast("Voucher promo berhasil disimpan!", "success");
        resetForm();
        loadVouchers();
    });

    // Edit button click
    $(document).on("click", ".btn-edit-promo", function() {
        const v = $(this).data("json");
        
        $("#voucherId").val(v.id);
        $("#vCode").val(v.kode_voucher);
        $("#vType").val(v.tipe);
        $("#vValue").val(v.nilai);
        $("#vMinTotal").val(v.minimal_belanja);
        $("#vQty").val(v.kuota);
        $("#vStatus").val(v.status);

        $("#formPromoTitle").text("Edit Voucher Promo");
        $("#btnSubmitPromo").text("Perbarui Voucher");
        $("#btnCancelPromo").show();
    });

    $("#btnCancelPromo").click(function() {
        resetForm();
    });

    const resetForm = () => {
        $("#voucherId").val("");
        $("#formPromo")[0].reset();
        $("#formPromoTitle").text("Buat Voucher Promo");
        $("#btnSubmitPromo").text("Simpan Voucher");
        $("#btnCancelPromo").hide();
    };

    // Delete promo
    $(document).on("click", ".btn-delete-promo", function() {
        Swal.fire({
            title: 'Hapus Voucher?',
            text: 'Kupon promo tidak dapat digunakan kembali oleh customer.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#EF4444',
            confirmButtonText: 'Ya, Hapus!'
        }).then((result) => {
            if (result.isConfirmed) {
                showToast("Voucher berhasil dihapus.", "success");
                loadVouchers();
            }
        });
    });
});
</script>

<?php
include 'includes/admin_footer.php';
?>
