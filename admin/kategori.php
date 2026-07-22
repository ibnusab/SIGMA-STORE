<?php
include 'includes/admin_header.php';
?>

<div class="row g-4">
    <!-- CRUD Form Card (Left side) -->
    <div class="col-lg-4 col-12">
        <div class="card-modern p-4">
            <h5 class="fw-bold mb-4" id="formTitle">Tambah Kategori Baru</h5>
            <form id="formKategori">
                <input type="hidden" id="katId" value="">
                
                <div class="mb-4">
                    <label for="katNama" class="form-label small text-muted-custom fw-semibold">Nama Kategori:</label>
                    <input type="text" class="form-control border-custom" id="katNama" placeholder="Contoh: Aksesoris Gadget" required>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100 py-2 rounded-3" id="btnSubmitForm">Simpan Kategori</button>
                    <button type="button" class="btn btn-outline-secondary w-50 py-2 rounded-3" id="btnCancelEdit" style="display: none;">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Categories List Grid (Right side) -->
    <div class="col-lg-8 col-12">
        <div class="card-modern p-4">
            <h5 class="fw-bold mb-3">Daftar Kategori Produk</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="categoriesTable">
                    <thead>
                        <tr class="text-muted-custom border-bottom">
                            <th>ID</th>
                            <th>Nama Kategori</th>
                            <th>Slug URL</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="categoriesTableBody">
                        <tr>
                            <td colspan="4" class="text-center py-4">Memuat data kategori...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $("#adminPageTitle").text("Manajemen Kategori");
    $("#adminPageSubtitle").text("Mengelola kategori pembagian produk Sigma Store");

    const loadCategories = () => {
        $.get("/api/categories.php", function(categories) {
            if (categories.length === 0) {
                $("#categoriesTableBody").html(`<tr><td colspan="4" class="text-center py-4 text-muted">Belum ada kategori terdaftar.</td></tr>`);
                return;
            }

            let html = "";
            categories.forEach(cat => {
                html += `
                    <tr class="border-bottom border-custom">
                        <td>${cat.id}</td>
                        <td class="fw-bold text-dark">${cat.nama_kategori}</td>
                        <td><span class="badge bg-light text-muted-custom border">${cat.slug}</span></td>
                        <td class="text-end">
                            <button class="btn btn-outline-primary btn-sm rounded-circle btn-edit" data-id="${cat.id}" data-nama="${cat.nama_kategori}" style="width: 32px; height: 32px; padding:0;">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-sm rounded-circle btn-delete" data-id="${cat.id}" style="width: 32px; height: 32px; padding:0;">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });
            $("#categoriesTableBody").html(html);
        });
    };

    loadCategories();

    // Form Submit
    $("#formKategori").submit(function(e) {
        e.preventDefault();
        const id = $("#katId").val();
        const nama = $("#katNama").val();
        const action = id ? "update" : "create";

        $.ajax({
            url: "/api/admin/categories.php",
            method: "POST",
            data: {
                action: action,
                id: id,
                nama_kategori: nama
            },
            success: function(resp) {
                showToast(resp.message, "success");
                resetForm();
                loadCategories();
            },
            error: function(xhr) {
                Swal.fire({ icon: 'error', title: 'Gagal!', text: xhr.responseJSON?.message || 'Error' });
            }
        });
    });

    // Edit Button Click
    $(document).on("click", ".btn-edit", function() {
        const id = $(this).data("id");
        const nama = $(this).data("nama");

        $("#katId").val(id);
        $("#katNama").val(nama);
        $("#formTitle").text("Edit Kategori");
        $("#btnSubmitForm").text("Perbarui Kategori");
        $("#btnCancelEdit").show();
    });

    // Cancel Edit Click
    $("#btnCancelEdit").click(function() {
        resetForm();
    });

    const resetForm = () => {
        $("#katId").val("");
        $("#katNama").val("");
        $("#formTitle").text("Tambah Kategori Baru");
        $("#btnSubmitForm").text("Simpan Kategori");
        $("#btnCancelEdit").hide();
    };

    // Delete Click
    $(document).on("click", ".btn-delete", function() {
        const id = $(this).data("id");

        Swal.fire({
            title: 'Hapus Kategori?',
            text: 'Tindakan ini permanen. Produk yang berada dalam kategori ini akan di-set tanpa kategori.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#EF4444',
            cancelButtonColor: '#64748B',
            confirmButtonText: 'Ya, Hapus!'
        }).then((res) => {
            if (res.isConfirmed) {
                $.ajax({
                    url: "/api/admin/categories.php",
                    method: "POST",
                    data: {
                        action: "delete",
                        id: id
                    },
                    success: function(resp) {
                        showToast(resp.message, "success");
                        loadCategories();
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
