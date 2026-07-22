<?php
include 'includes/admin_header.php';
?>

<div class="card-modern p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h5 class="fw-bold mb-1 d-flex align-items-center gap-2">
                <i class="fa-solid fa-users text-primary"></i> Daftar Seluruh Customer Terdaftar
            </h5>
            <p class="text-muted-custom small mb-0">Monitoring data diri pelanggan, riwayat belanja, dan alamat pengiriman</p>
        </div>
    </div>

    <!-- Quick Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="p-3 border rounded-3 bg-light d-flex align-items-center gap-3">
                <div class="bg-primary-subtle text-primary rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="fa-solid fa-users fs-5"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-semibold">TOTAL PELANGGAN</small>
                    <h5 class="fw-bold text-dark mb-0" id="statTotalCustomer">0</h5>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-3 border rounded-3 bg-light d-flex align-items-center gap-3">
                <div class="bg-success-subtle text-success rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="fa-solid fa-bag-shopping fs-5"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-semibold">PELANGGAN AKTIF</small>
                    <h5 class="fw-bold text-dark mb-0" id="statActiveCustomer">0</h5>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-3 border rounded-3 bg-light d-flex align-items-center gap-3">
                <div class="bg-info-subtle text-info rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="fa-solid fa-wallet fs-5"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-semibold">TOTAL BELANJA CUST</small>
                    <h5 class="fw-bold text-dark mb-0" id="statTotalBelanja">Rp 0</h5>
                </div>
            </div>
        </div>
    </div>

    <!-- Search filter -->
    <div class="row mb-3">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-light border-custom"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                <input type="text" class="form-control border-custom" id="searchCustomerInput" placeholder="Cari nama, email, no hp, atau alamat...">
            </div>
        </div>
    </div>

    <!-- Customers Table -->
    <div class="table-responsive">
        <table class="table table-hover align-middle w-100" id="customersTable">
            <thead>
                <tr class="text-muted-custom border-bottom">
                    <th>Customer</th>
                    <th>Email</th>
                    <th>Nomor HP / WA</th>
                    <th>Alamat Pengiriman Utama</th>
                    <th>Total Transaksi</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody id="customersTableBody">
                <tr>
                    <td colspan="6" class="text-center py-4">Memuat daftar customer...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Edit Customer -->
<div class="modal fade" id="editCustomerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold">Edit Data Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editCustomerForm">
                <div class="modal-body">
                    <input type="hidden" id="editCustId">

                    <div class="mb-3">
                        <label for="editCustNama" class="form-label small fw-semibold text-muted-custom">Nama Lengkap:</label>
                        <input type="text" class="form-control" id="editCustNama" required>
                    </div>

                    <div class="mb-3">
                        <label for="editCustEmail" class="form-label small fw-semibold text-muted-custom">Alamat Email:</label>
                        <input type="email" class="form-control" id="editCustEmail" required>
                    </div>

                    <div class="mb-3">
                        <label for="editCustHp" class="form-label small fw-semibold text-muted-custom">Nomor HP / WA:</label>
                        <input type="text" class="form-control" id="editCustHp">
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $("#adminPageTitle").text("Manajemen Customer");
    $("#adminPageSubtitle").text("Monitoring data diri pelanggan, riwayat belanja, dan alamat pengiriman");
    $("#linkCustomer").addClass("active");

    let allCustomers = [];

    const formatRupiah = (number) => {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(number);
    };

    const loadCustomers = () => {
        $.get("/api/admin/customers.php", function(resp) {
            if (resp.status === "success") {
                allCustomers = resp.data;
                renderCustomersTable(allCustomers);
                updateStats(allCustomers);
            }
        });
    };

    const updateStats = (customers) => {
        const totalCust = customers.length;
        const activeCust = customers.filter(c => c.total_orders > 0).length;
        const sumBelanja = customers.reduce((sum, c) => sum + c.total_belanja, 0);

        $("#statTotalCustomer").text(totalCust);
        $("#statActiveCustomer").text(activeCust);
        $("#statTotalBelanja").text(formatRupiah(sumBelanja));
    };

    const renderCustomersTable = (customers) => {
        if (customers.length === 0) {
            $("#customersTableBody").html(`<tr><td colspan="6" class="text-center py-4 text-muted">Tidak ada data customer terdaftar.</td></tr>`);
            return;
        }

        let html = "";
        customers.forEach(cust => {
            const avatarSrc = cust.foto.startsWith("http") ? cust.foto : "/assets/images/" + cust.foto;

            html += `
                <tr class="border-bottom border-custom">
                    <td>
                        <div class="d-flex align-items-center gap-2.5">
                            <div class="bg-primary-subtle text-primary fw-bold rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; font-size: 1rem;">
                                ${cust.nama_lengkap.charAt(0).toUpperCase()}
                            </div>
                            <div>
                                <strong class="text-dark d-block mb-0">${cust.nama_lengkap}</strong>
                                <span class="badge bg-primary-subtle text-primary font-monospace" style="font-size:0.65rem;">CUST-00${cust.id}</span>
                            </div>
                        </div>
                    </td>
                    <td class="small fw-semibold text-muted-custom">${cust.email}</td>
                    <td class="small font-monospace">${cust.no_hp}</td>
                    <td class="small text-truncate" style="max-width: 250px;" title="${cust.alamat_utama}">
                        <i class="fa-solid fa-location-dot text-danger me-1"></i> ${cust.alamat_utama}
                    </td>
                    <td>
                        <span class="small fw-bold text-success d-block">${formatRupiah(cust.total_belanja)}</span>
                        <span class="badge bg-light text-dark border" style="font-size: 0.7rem;">${cust.total_orders} Order</span>
                    </td>
                    <td class="text-end">
                        <div class="d-flex justify-content-end gap-1">
                            <button class="btn btn-light btn-sm border rounded text-primary btn-edit-cust" data-id="${cust.id}" title="Edit Customer">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                            <button class="btn btn-light btn-sm border rounded text-danger btn-delete-cust" data-id="${cust.id}" data-name="${cust.nama_lengkap}" title="Hapus Customer">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        });

        $("#customersTableBody").html(html);
    };

    // Live Search Filter
    $("#searchCustomerInput").on("keyup", function() {
        const query = $(this).val().toLowerCase();
        const filtered = allCustomers.filter(c => 
            c.nama_lengkap.toLowerCase().includes(query) ||
            c.email.toLowerCase().includes(query) ||
            c.no_hp.toLowerCase().includes(query) ||
            c.alamat_utama.toLowerCase().includes(query)
        );
        renderCustomersTable(filtered);
    });

    // Edit Customer Modal Trigger
    $(document).on("click", ".btn-edit-cust", function() {
        const id = $(this).data("id");
        const cust = allCustomers.find(c => c.id === id);

        if (cust) {
            $("#editCustId").val(cust.id);
            $("#editCustNama").val(cust.nama_lengkap);
            $("#editCustEmail").val(cust.email);
            $("#editCustHp").val(cust.no_hp === "-" ? "" : cust.no_hp);

            $("#editCustomerModal").modal("show");
        }
    });

    // Submit Edit Customer
    $("#editCustomerForm").submit(function(e) {
        e.preventDefault();

        const id = $("#editCustId").val();
        const nama_lengkap = $("#editCustNama").val();
        const email = $("#editCustEmail").val();
        const no_hp = $("#editCustHp").val();

        $.ajax({
            url: "/api/admin/customers.php",
            method: "POST",
            data: {
                action: "update",
                id: id,
                nama_lengkap: nama_lengkap,
                email: email,
                no_hp: no_hp
            },
            success: function(resp) {
                $("#editCustomerModal").modal("hide");
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: resp.message,
                    timer: 1500,
                    showConfirmButton: false
                });
                loadCustomers();
            },
            error: function(xhr) {
                const err = xhr.responseJSON;
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: err ? err.message : 'Gagal memperbarui data customer.'
                });
            }
        });
    });

    // Delete Customer
    $(document).on("click", ".btn-delete-cust", function() {
        const id = $(this).data("id");
        const name = $(this).data("name");

        Swal.fire({
            title: 'Hapus Customer?',
            text: `Apakah Anda yakin ingin menghapus customer "${name}" beserta data akunnya?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#DC2626',
            cancelButtonColor: '#64748B',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "/api/admin/customers.php",
                    method: "POST",
                    data: { action: 'delete', id: id },
                    success: function(resp) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Dihapus!',
                            text: resp.message,
                            timer: 1500,
                            showConfirmButton: false
                        });
                        loadCustomers();
                    },
                    error: function(xhr) {
                        const err = xhr.responseJSON;
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: err ? err.message : 'Gagal menghapus customer.'
                        });
                    }
                });
            }
        });
    });

    loadCustomers();
});
</script>

<?php
include 'includes/admin_footer.php';
?>
