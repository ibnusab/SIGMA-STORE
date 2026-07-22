<?php
include 'includes/admin_header.php';
?>

<div class="card-modern p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h5 class="fw-bold mb-1 d-flex align-items-center gap-2">
                <i class="fa-solid fa-user-gear text-primary"></i> Kelola User & Hak Akses
            </h5>
            <p class="text-muted-custom small mb-0">Manajemen seluruh pengguna sistem (Super Admin, Kasir, dan Customer)</p>
        </div>
        <button class="btn btn-primary rounded d-flex align-items-center gap-2" id="btnAddNewUser">
            <i class="fa-solid fa-plus"></i> Tambah User Baru
        </button>
    </div>

    <!-- Quick Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="p-3 border rounded-3 bg-light d-flex align-items-center gap-3">
                <div class="bg-danger-subtle text-danger rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="fa-solid fa-shield-halved fs-5"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-semibold">SUPER ADMIN</small>
                    <h5 class="fw-bold text-dark mb-0" id="statAdminCount">0</h5>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-3 border rounded-3 bg-light d-flex align-items-center gap-3">
                <div class="bg-success-subtle text-success rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="fa-solid fa-cash-register fs-5"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-semibold">STAFF KASIR</small>
                    <h5 class="fw-bold text-dark mb-0" id="statKasirCount">0</h5>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-3 border rounded-3 bg-light d-flex align-items-center gap-3">
                <div class="bg-primary-subtle text-primary rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="fa-solid fa-users fs-5"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-semibold">PELANGGAN (CUSTOMER)</small>
                    <h5 class="fw-bold text-dark mb-0" id="statCustomerCount">0</h5>
                </div>
            </div>
        </div>
    </div>

    <!-- Search bar -->
    <div class="row mb-3">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-light border-custom"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                <input type="text" class="form-control border-custom" id="searchUserInput" placeholder="Cari berdasarkan nama, username, email...">
            </div>
        </div>
    </div>

    <!-- User Data Table -->
    <div class="table-responsive">
        <table class="table table-hover align-middle w-100" id="usersTable">
            <thead>
                <tr class="text-muted-custom border-bottom">
                    <th>ID</th>
                    <th>Pengguna</th>
                    <th>Email</th>
                    <th>No. Telepon / WA</th>
                    <th>Role (Hak Akses)</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody id="usersTableBody">
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">Memuat data pengguna...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Add / Edit User -->
<div class="modal fade" id="userModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold" id="userModalTitle">Tambah User Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="userForm">
                <div class="modal-body">
                    <input type="hidden" id="userId" value="">
                    <input type="hidden" id="userAction" value="create">

                    <div class="mb-3">
                        <label for="inputNamaLengkap" class="form-label small fw-semibold text-muted-custom">Nama Lengkap:</label>
                        <input type="text" class="form-control" id="inputNamaLengkap" placeholder="Contoh: Budi Santoso" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label for="inputUsername" class="form-label small fw-semibold text-muted-custom">Username:</label>
                            <input type="text" class="form-control" id="inputUsername" placeholder="budi123" required>
                        </div>
                        <div class="col-6">
                            <label for="inputRoleId" class="form-label small fw-semibold text-muted-custom">Role (Hak Akses):</label>
                            <select class="form-select" id="inputRoleId" required>
                                <option value="3">Customer / Pelanggan</option>
                                <option value="2">Kasir (Staff POS)</option>
                                <option value="1">Super Admin (Full Access)</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="inputEmail" class="form-label small fw-semibold text-muted-custom">Alamat Email:</label>
                        <input type="email" class="form-control" id="inputEmail" placeholder="budi@gmail.com" required>
                    </div>

                    <div class="mb-3">
                        <label for="inputNoHp" class="form-label small fw-semibold text-muted-custom">Nomor Telepon / WA:</label>
                        <input type="text" class="form-control" id="inputNoHp" placeholder="081234567890">
                    </div>

                    <div class="mb-3">
                        <label for="inputPassword" class="form-label small fw-semibold text-muted-custom" id="labelPassword">Password:</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="inputPassword" placeholder="Masukkan password" required>
                            <button class="btn btn-outline-secondary" type="button" id="btnToggleUserPassword">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                        <small class="text-muted d-block mt-1" id="passHelpText" style="display: none;">Biarkan kosong jika tidak ingin mengubah password.</small>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4" id="btnSaveUser">Simpan User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $("#adminPageTitle").text("Kelola User");
    $("#adminPageSubtitle").text("Tambah, perbarui, dan atur hak akses akun pengelola dan pembeli");
    $("#linkUsers").addClass("active");

    let allUsers = [];

    // Toggle password visibility in modal
    $("#btnToggleUserPassword").click(function() {
        const pass = $("#inputPassword");
        const icon = $(this).find("i");
        if (pass.attr("type") === "password") {
            pass.attr("type", "text");
            icon.removeClass("fa-eye").addClass("fa-eye-slash");
        } else {
            pass.attr("type", "password");
            icon.removeClass("fa-eye-slash").addClass("fa-eye");
        }
    });

    const loadUsers = () => {
        $.get("/api/admin/users.php", function(resp) {
            if (resp.status === "success") {
                allUsers = resp.data;
                renderUsersTable(allUsers);
                updateStats(allUsers);
            }
        });
    };

    const updateStats = (users) => {
        const admins = users.filter(u => u.role_id === 1).length;
        const kasir = users.filter(u => u.role_id === 2).length;
        const cust = users.filter(u => u.role_id === 3).length;

        $("#statAdminCount").text(admins);
        $("#statKasirCount").text(kasir);
        $("#statCustomerCount").text(cust);
    };

    const renderUsersTable = (users) => {
        if (users.length === 0) {
            $("#usersTableBody").html(`<tr><td colspan="6" class="text-center py-4 text-muted">Tidak ada data user ditemukan.</td></tr>`);
            return;
        }

        let html = "";
        users.forEach(u => {
            let roleBadge = '<span class="badge bg-secondary">User</span>';
            if (u.role_id === 1) {
                roleBadge = '<span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1.5"><i class="fa-solid fa-shield-halved me-1"></i> Super Admin</span>';
            } else if (u.role_id === 2) {
                roleBadge = '<span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5"><i class="fa-solid fa-cash-register me-1"></i> Staff Kasir</span>';
            } else if (u.role_id === 3) {
                roleBadge = '<span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1.5"><i class="fa-solid fa-user me-1"></i> Customer</span>';
            }

            const isPrimaryAdmin = u.id === 1;

            html += `
                <tr class="border-bottom border-custom">
                    <td class="fw-bold text-muted">#${u.id}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-primary-subtle text-primary fw-bold rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; font-size: 0.9rem;">
                                ${u.username.charAt(0).toUpperCase()}
                            </div>
                            <div>
                                <strong class="text-dark d-block mb-0">${u.nama_lengkap}</strong>
                                <small class="text-muted font-monospace">@${u.username}</small>
                            </div>
                        </div>
                    </td>
                    <td class="small fw-semibold text-muted-custom">${u.email}</td>
                    <td class="small font-monospace">${u.no_hp}</td>
                    <td>${roleBadge}</td>
                    <td class="text-end">
                        <div class="d-flex justify-content-end gap-1">
                            <button class="btn btn-light btn-sm border rounded text-primary btn-edit-user" data-id="${u.id}" title="Edit User">
                                <i class="fa-solid fa-pen-to-square"></i> Edit
                            </button>
                            ${isPrimaryAdmin ? '' : `
                            <button class="btn btn-light btn-sm border rounded text-danger btn-delete-user" data-id="${u.id}" data-name="${u.nama_lengkap}" title="Hapus User">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                            `}
                        </div>
                    </td>
                </tr>
            `;
        });

        $("#usersTableBody").html(html);
    };

    // Live Search Filter
    $("#searchUserInput").on("keyup", function() {
        const query = $(this).val().toLowerCase();
        const filtered = allUsers.filter(u => 
            u.nama_lengkap.toLowerCase().includes(query) ||
            u.username.toLowerCase().includes(query) ||
            u.email.toLowerCase().includes(query) ||
            u.role_name.toLowerCase().includes(query)
        );
        renderUsersTable(filtered);
    });

    // Add New User Modal Trigger
    $("#btnAddNewUser").click(function() {
        $("#userModalTitle").text("Tambah User Baru");
        $("#userAction").val("create");
        $("#userId").val("");
        $("#inputNamaLengkap").val("");
        $("#inputUsername").val("");
        $("#inputEmail").val("");
        $("#inputNoHp").val("");
        $("#inputRoleId").val("3");
        $("#inputPassword").val("").attr("required", true);
        $("#labelPassword").text("Password:");
        $("#passHelpText").hide();

        $("#userModal").modal("show");
    });

    // Edit User Modal Trigger
    $(document).on("click", ".btn-edit-user", function() {
        const id = $(this).data("id");
        const u = allUsers.find(user => user.id === id);

        if (u) {
            $("#userModalTitle").text("Edit Data User");
            $("#userAction").val("update");
            $("#userId").val(u.id);
            $("#inputNamaLengkap").val(u.nama_lengkap);
            $("#inputUsername").val(u.username);
            $("#inputEmail").val(u.email);
            $("#inputNoHp").val(u.no_hp === "-" ? "" : u.no_hp);
            $("#inputRoleId").val(u.role_id);
            $("#inputPassword").val("").removeAttr("required");
            $("#labelPassword").text("Password Baru (Opsional):");
            $("#passHelpText").show();

            $("#userModal").modal("show");
        }
    });

    // Form Submit Add / Edit User
    $("#userForm").submit(function(e) {
        e.preventDefault();

        const action = $("#userAction").val();
        const id = $("#userId").val();
        const nama_lengkap = $("#inputNamaLengkap").val();
        const username = $("#inputUsername").val();
        const email = $("#inputEmail").val();
        const no_hp = $("#inputNoHp").val();
        const role_id = $("#inputRoleId").val();
        const password = $("#inputPassword").val();

        $.ajax({
            url: "/api/admin/users.php",
            method: "POST",
            data: {
                action: action,
                id: id,
                nama_lengkap: nama_lengkap,
                username: username,
                email: email,
                no_hp: no_hp,
                role_id: role_id,
                password: password
            },
            success: function(resp) {
                $("#userModal").modal("hide");
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: resp.message,
                    timer: 1500,
                    showConfirmButton: false
                });
                loadUsers();
            },
            error: function(xhr) {
                const err = xhr.responseJSON;
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: err ? err.message : 'Terjadi kesalahan sistem.'
                });
            }
        });
    });

    // Delete User Handler
    $(document).on("click", ".btn-delete-user", function() {
        const id = $(this).data("id");
        const name = $(this).data("name");

        Swal.fire({
            title: 'Hapus User ini?',
            text: `Apakah Anda yakin ingin menghapus user "${name}"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#DC2626',
            cancelButtonColor: '#64748B',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "/api/admin/users.php",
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
                        loadUsers();
                    },
                    error: function(xhr) {
                        const err = xhr.responseJSON;
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: err ? err.message : 'Tidak dapat menghapus user ini.'
                        });
                    }
                });
            }
        });
    });

    loadUsers();
});
</script>

<?php
include 'includes/admin_footer.php';
?>
