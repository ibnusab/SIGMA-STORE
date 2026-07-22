<?php
include 'includes/admin_header.php';
?>

<!-- Header Toolbar Actions -->
<div class="card-modern p-3 mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
    <div class="d-flex align-items-center gap-2">
        <span class="text-muted-custom">Total produk terdaftar: <strong id="totalProductsCount">0</strong></span>
    </div>
    <button class="btn btn-primary btn-sm rounded d-flex align-items-center gap-2" id="btnAddNewProduct">
        <i class="fa-solid fa-plus-circle"></i> Tambah Produk Baru
    </button>
</div>

<!-- Products DataTable Card -->
<div class="card-modern p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle w-100" id="productsTable">
            <thead>
                <tr class="text-muted-custom border-bottom">
                    <th>Foto</th>
                    <th>Nama Produk</th>
                    <th>SKU / Barcode</th>
                    <th>Kategori / Brand</th>
                    <th>Harga & Diskon</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody id="productsTableBody">
                <!-- Loaded via AJAX -->
                <tr>
                    <td colspan="8" class="text-center py-4">Memuat seluruh katalog produk...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Product Form Modal -->
<div class="modal fade" id="productModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content card-modern border-0 shadow">
            <div class="modal-header border-bottom border-custom p-4">
                <h5 class="modal-title fw-bold" id="productModalLabel">Form Detail Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form id="formProduct">
                <div class="modal-body p-4">
                    <input type="hidden" id="prodId" value="">
                    
                    <div class="row g-3">
                        <!-- Left row details -->
                        <div class="col-md-6 col-12">
                            <div class="mb-3">
                                <label for="prodNama" class="form-label small text-muted-custom fw-semibold">Nama Produk:</label>
                                <input type="text" class="form-control border-custom" id="prodNama" required placeholder="Contoh: Asus ROG Phone 8">
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label for="prodSku" class="form-label small text-muted-custom fw-semibold">SKU:</label>
                                    <input type="text" class="form-control border-custom" id="prodSku" required placeholder="AS-ROG8">
                                </div>
                                <div class="col-6">
                                    <label for="prodBarcode" class="form-label small text-muted-custom fw-semibold">Barcode:</label>
                                    <input type="text" class="form-control border-custom" id="prodBarcode" required placeholder="890123456">
                                </div>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label for="prodKategori" class="form-label small text-muted-custom fw-semibold">Kategori:</label>
                                    <select class="form-select border-custom" id="prodKategori" required>
                                        <!-- Loaded via AJAX -->
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label for="prodBrand" class="form-label small text-muted-custom fw-semibold">Brand:</label>
                                    <select class="form-select border-custom" id="prodBrand" required>
                                        <!-- Loaded via AJAX -->
                                    </select>
                                </div>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label for="prodHarga" class="form-label small text-muted-custom fw-semibold">Harga Jual (IDR):</label>
                                    <input type="number" class="form-control border-custom" id="prodHarga" required placeholder="12500000">
                                </div>
                                <div class="col-6">
                                    <label for="prodDiskon" class="form-label small text-muted-custom fw-semibold">Diskon (%):</label>
                                    <input type="number" class="form-control border-custom" id="prodDiskon" min="0" max="100" value="0">
                                </div>
                            </div>
                        </div>

                        <!-- Right row details -->
                        <div class="col-md-6 col-12">
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label for="prodStok" class="form-label small text-muted-custom fw-semibold">Jumlah Stok:</label>
                                    <input type="number" class="form-control border-custom" id="prodStok" required value="10">
                                </div>
                                <div class="col-6">
                                    <label for="prodMinStok" class="form-label small text-muted-custom fw-semibold">Stok Minimum:</label>
                                    <input type="number" class="form-control border-custom" id="prodMinStok" required value="3">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="prodBerat" class="form-label small text-muted-custom fw-semibold">Berat Produk (Gram):</label>
                                <input type="number" class="form-control border-custom" id="prodBerat" required value="200" placeholder="Berat barang">
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label for="prodStatus" class="form-label small text-muted-custom fw-semibold">Status:</label>
                                    <select class="form-select border-custom" id="prodStatus">
                                        <option value="aktif">Aktif</option>
                                        <option value="nonaktif">Non-Aktif</option>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label for="prodUnggulan" class="form-label small text-muted-custom fw-semibold">Unggulan:</label>
                                    <select class="form-select border-custom" id="prodUnggulan">
                                        <option value="0">Tidak</option>
                                        <option value="1">Ya (Rekomendasi)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="prodFoto" class="form-label small text-muted-custom fw-semibold">Unggah Foto Produk (Simulator):</label>
                                <input type="file" class="form-control border-custom" id="prodFoto">
                                <div class="form-text small text-muted">File format JPG, PNG maksimal 2MB</div>
                            </div>
                        </div>

                        <!-- Full Row Description -->
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="prodDeskripsi" class="form-label small text-muted-custom fw-semibold">Deskripsi Produk Lengkap:</label>
                                <textarea class="form-control border-custom" id="prodDeskripsi" rows="4" placeholder="Tulis spesifikasi, keunggulan, garansi produk secara rinci..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top border-custom p-4">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary px-4" id="btnSaveProduct">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $("#adminPageTitle").text("Katalog & Stok Produk");
    $("#adminPageSubtitle").text("Manajemen detail data, SKU barcode, ketersediaan stok, dan galeri produk");

    let categoriesMap = {};
    let brandsMap = {};

    // 1. Fetch Categories and Brands for dropdown selection
    const loadDropdowns = () => {
        $.get("/api/categories.php", function(categories) {
            let options = "";
            categories.forEach(c => {
                categoriesMap[c.id] = c.nama_kategori;
                options += `<option value="${c.id}">${c.nama_kategori}</option>`;
            });
            $("#prodKategori").html(options);
        });

        $.get("/api/brands.php", function(brands) {
            let options = "";
            brands.forEach(b => {
                brandsMap[b.id] = b.nama_brand;
                options += `<option value="${b.id}">${b.nama_brand}</option>`;
            });
            $("#prodBrand").html(options);
        });
    };

    // 2. Load Products Data list
    const loadProducts = () => {
        $.get("/api/products.php", function(products) {
            $("#totalProductsCount").text(products.length);

            if (products.length === 0) {
                $("#productsTableBody").html(`<tr><td colspan="8" class="text-center py-4 text-muted">Belum ada produk dalam katalog.</td></tr>`);
                return;
            }

            let html = "";
            products.forEach(p => {
                const finalPrice = p.harga * (1 - p.diskon / 100);
                const discountText = p.diskon > 0 ? `<br><span class="badge bg-danger-subtle text-danger small">Diskon ${p.diskon}%</span>` : '';
                
                const isLowStock = p.stok <= p.min_stok;
                const stockBadge = isLowStock 
                    ? `<span class="badge bg-danger-subtle text-danger border border-danger">Sisa ${p.stok} (Limit!)</span>`
                    : `<span class="badge bg-success-subtle text-success border border-success">${p.stok} Unit</span>`;

                const statusBadge = p.status === "aktif"
                    ? `<span class="badge bg-success">Aktif</span>`
                    : `<span class="badge bg-secondary">Non-Aktif</span>`;

                html += `
                    <tr class="border-bottom border-custom">
                        <td>
                            <img src="/assets/images/${p.foto_utama}" class="rounded bg-light p-1" style="width: 50px; height: 50px; object-fit: contain;">
                        </td>
                        <td>
                            <div class="fw-bold text-dark">${p.nama_produk}</div>
                            ${p.unggulan ? `<span class="badge bg-warning text-dark small" style="font-size:0.65rem;"><i class="fa fa-star"></i> Unggulan</span>` : ''}
                        </td>
                        <td>
                            <span class="small font-monospace text-muted d-block">SKU: ${p.sku}</span>
                            <span class="small font-monospace text-muted d-block">Barcode: ${p.barcode}</span>
                        </td>
                        <td>
                            <div class="small fw-semibold text-primary">${categoriesMap[p.kategori_id] || 'Handphone & Gadget'}</div>
                            <div class="small text-muted-custom">${brandsMap[p.brand_id] || 'Apple'}</div>
                        </td>
                        <td>
                            <div class="fw-bold">${formatRupiah(finalPrice)}</div>
                            <div class="small text-muted-custom text-decoration-line-through" style="font-size: 0.75rem;">${p.diskon > 0 ? formatRupiah(p.harga) : ''}</div>
                            ${discountText}
                        </td>
                        <td>${stockBadge}</td>
                        <td>${statusBadge}</td>
                        <td class="text-end">
                            <button class="btn btn-outline-primary btn-sm rounded-circle btn-edit" data-id="${p.id}" style="width: 32px; height: 32px; padding:0;">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-sm rounded-circle btn-delete" data-id="${p.id}" style="width: 32px; height: 32px; padding:0;">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });

            $("#productsTableBody").html(html);
        });
    };

    // Initialize Page
    loadDropdowns();
    setTimeout(loadProducts, 200); // slight timeout to allow map variables mapping

    // Add Product button Click
    $("#btnAddNewProduct").click(function() {
        $("#prodId").val("");
        $("#formProduct")[0].reset();
        $("#productModalLabel").text("Tambah Produk Baru");
        $("#btnSaveProduct").text("Tambah Produk");
        $("#productModal").modal("show");
    });

    // Form Submit (Create / Update)
    $("#formProduct").submit(function(e) {
        e.preventDefault();

        const id = $("#prodId").val();
        const action = id ? "update" : "create";

        const data = {
            action: action,
            id: id,
            nama_produk: $("#prodNama").val(),
            sku: $("#prodSku").val(),
            barcode: $("#prodBarcode").val(),
            kategori_id: $("#prodKategori").val(),
            brand_id: $("#prodBrand").val(),
            harga: $("#prodHarga").val(),
            diskon: $("#prodDiskon").val(),
            stok: $("#prodStok").val(),
            min_stok: $("#prodMinStok").val(),
            berat: $("#prodBerat").val(),
            deskripsi: $("#prodDeskripsi").val(),
            status: $("#prodStatus").val(),
            unggulan: $("#prodUnggulan").val() === "1"
        };

        $.ajax({
            url: "/api/admin/products.php",
            method: "POST",
            data: data,
            success: function(resp) {
                $("#productModal").modal("hide");
                showToast(resp.message, "success");
                loadProducts();
            },
            error: function(xhr) {
                Swal.fire({ icon: 'error', title: 'Gagal!', text: xhr.responseJSON?.message || 'Error' });
            }
        });
    });

    // Edit Product Click
    $(document).on("click", ".btn-edit", function() {
        const id = $(this).data("id");

        $.get("/api/products.php", function(products) {
            const p = products.find(item => item.id === Number(id));
            if (p) {
                $("#prodId").val(p.id);
                $("#prodNama").val(p.nama_produk);
                $("#prodSku").val(p.sku);
                $("#prodBarcode").val(p.barcode);
                $("#prodKategori").val(p.kategori_id);
                $("#prodBrand").val(p.brand_id);
                $("#prodHarga").val(p.harga);
                $("#prodDiskon").val(p.diskon);
                $("#prodStok").val(p.stok);
                $("#prodMinStok").val(p.min_stok);
                $("#prodBerat").val(p.berat);
                $("#prodDeskripsi").val(p.deskripsi);
                $("#prodStatus").val(p.status);
                $("#prodUnggulan").val(p.unggulan ? "1" : "0");

                $("#productModalLabel").text("Edit Produk");
                $("#btnSaveProduct").text("Perbarui Produk");
                $("#productModal").modal("show");
            }
        });
    });

    // Delete Product Click
    $(document).on("click", ".btn-delete", function() {
        const id = $(this).data("id");

        Swal.fire({
            title: 'Hapus Produk?',
            text: 'Tindakan ini tidak bisa dibatalkan dari database.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#EF4444',
            cancelButtonColor: '#64748B',
            confirmButtonText: 'Ya, Hapus!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "/api/admin/products.php",
                    method: "POST",
                    data: {
                        action: "delete",
                        id: id
                    },
                    success: function(resp) {
                        showToast(resp.message, "success");
                        loadProducts();
                    }
                });
            }
        });
    });

    // Auto trigger Add view if redirect param is set
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get("action") === "add") {
        $("#btnAddNewProduct").trigger("click");
    }
});
</script>

<?php
include 'includes/admin_footer.php';
?>
