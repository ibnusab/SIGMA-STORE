<?php
include 'includes/admin_header.php';
?>

<div class="row g-4">
    <!-- CRUD Form Card -->
    <div class="col-lg-4 col-12">
        <div class="card-modern p-4">
            <h5 class="fw-bold mb-4" id="formTitle">Tambah Brand Baru</h5>
            <form id="formBrand">
                <input type="hidden" id="brandId" value="">
                
                <div class="mb-4">
                    <label for="brandNama" class="form-label small text-muted-custom fw-semibold">Nama Brand:</label>
                    <input type="text" class="form-control border-custom" id="brandNama" placeholder="Contoh: Apple, Samsung, ASUS" required>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100 py-2 rounded-3" id="btnSubmitForm">Simpan Brand</button>
                    <button type="button" class="btn btn-outline-secondary w-50 py-2 rounded-3" id="btnCancelEdit" style="display: none;">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Brands List Grid -->
    <div class="col-lg-8 col-12">
        <div class="card-modern p-4">
            <h5 class="fw-bold mb-3">Daftar Brand Resmi</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr class="text-muted-custom border-bottom">
                            <th>ID</th>
                            <th>Nama Brand</th>
                            <th>Slug URL</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="brandsTableBody">
                        <tr>
                            <td colspan="4" class="text-center py-4">Memuat data brand...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $("#adminPageTitle").text("Manajemen Brand");
    $("#adminPageSubtitle").text("Mengelola merek dagang produk Sigma Store");

    const loadBrands = () => {
        $.get("/api/brands.php", function(brands) {
            if (brands.length === 0) {
                $("#brandsTableBody").html(`<tr><td colspan="4" class="text-center py-4 text-muted">Belum ada brand terdaftar.</td></tr>`);
                return;
            }

            let html = "";
            brands.forEach(b => {
                html += `
                    <tr class="border-bottom border-custom">
                        <td>${b.id}</td>
                        <td class="fw-bold text-dark">${b.nama_brand}</td>
                        <td><span class="badge bg-light text-muted-custom border">${b.slug}</span></td>
                        <td class="text-end">
                            <button class="btn btn-outline-primary btn-sm rounded-circle btn-edit" data-id="${b.id}" data-nama="${b.nama_brand}" style="width: 32px; height: 32px; padding:0;">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-sm rounded-circle btn-delete" data-id="${b.id}" style="width: 32px; height: 32px; padding:0;">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });
            $("#brandsTableBody").html(html);
        });
    };

    loadBrands();

    // Form Submit
    $("#formBrand").submit(function(e) {
        e.preventDefault();
        const id = $("#brandId").val();
        const nama = $("#brandNama").val();
        const action = id ? "update" : "create";

        $.ajax({
            url: "/api/admin/brands.php",
            method: "POST",
            data: {
                action: action,
                id: id,
                nama_brand: nama
            },
            success: function(resp) {
                showToast(resp.message, "success");
                resetForm();
                loadBrands();
            },
            error: function(xhr) {
                Swal.fire({ icon: 'error', title: 'Gagal!', text: xhr.responseJSON?.message || 'Error' });
            }
        });
    });

    // Edit Click
    $(document).on("click", ".btn-edit", function() {
        const id = $(this).data("id");
        const nama = $(this).data("nama");

        $("#brandId").val(id);
        $("#brandNama").val(nama);
        $("#formTitle").text("Edit Brand");
        $("#btnSubmitForm").text("Perbarui Brand");
        $("#btnCancelEdit").show();
    });

    // Cancel Click
    $("#btnCancelEdit").click(function() {
        resetForm();
    });

    const resetForm = () => {
        $("#brandId").val("");
        $("#brandNama").val("");
        $("#formTitle").text("Tambah Brand Baru");
        $("#btnSubmitForm").text("Simpan Brand");
        $("#btnCancelEdit").hide();
    };

    // Delete Click
    $(document).on("click", ".btn-delete", function() {
        const id = $(this).data("id");

        Swal.fire({
            title: 'Hapus Brand?',
            text: 'Tindakan ini tidak bisa dibatalkan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#EF4444',
            cancelButtonColor: '#64748B',
            confirmButtonText: 'Ya, Hapus!'
        }).then((res) => {
            if (res.isConfirmed) {
                $.ajax({
                    url: "/api/admin/brands.php",
                    method: "POST",
                    data: {
                        action: "delete",
                        id: id
                    },
                    success: function(resp) {
                        showToast(resp.message, "success");
                        loadBrands();
                    }
                });
            }
        });
    });
});
</script>

<?php
include 'includes/admin_footer.php';
?>
