<?php
include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8 col-12">
            <div class="card-modern p-5 border-0 shadow">
                <div class="text-center mb-4">
                    <i class="fa-solid fa-square-sigma fs-1 text-primary mb-2"></i>
                    <h3 class="fw-bold text-gradient">Daftar Akun Sigma Store</h3>
                    <p class="text-muted-custom small">Mulai bergabung dan rasakan kemudahan belanja gadget kelas dunia</p>
                </div>

                <form id="formRegister" class="row g-3">
                    <div class="col-md-6 col-12">
                        <label for="regNama" class="form-label small text-muted-custom fw-semibold">Nama Lengkap:</label>
                        <input type="text" class="form-control border-custom" id="regNama" placeholder="Nama Lengkap Anda" required>
                    </div>

                    <div class="col-md-6 col-12">
                        <label for="regUsername" class="form-label small text-muted-custom fw-semibold">Username:</label>
                        <input type="text" class="form-control border-custom" id="regUsername" placeholder="Contoh: budi123" required>
                    </div>

                    <div class="col-md-6 col-12">
                        <label for="regEmail" class="form-label small text-muted-custom fw-semibold">Alamat Email:</label>
                        <input type="email" class="form-control border-custom" id="regEmail" placeholder="budi@example.com" required>
                    </div>

                    <div class="col-md-6 col-12">
                        <label for="regPhone" class="form-label small text-muted-custom fw-semibold">No. HP / WA:</label>
                        <input type="tel" class="form-control border-custom" id="regPhone" placeholder="08xxxxxxxxxx" required>
                    </div>

                    <div class="col-md-6 col-12">
                        <label for="regPassword" class="form-label small text-muted-custom fw-semibold">Password Baru:</label>
                        <div class="input-group">
                            <input type="password" class="form-control border-custom" id="regPassword" placeholder="Minimal 6 karakter" required>
                            <button class="btn btn-outline-secondary border-custom" type="button" id="btnToggleRegPassword" style="border-left: none;">
                                <i class="fa-solid fa-eye text-primary"></i>
                            </button>
                        </div>
                    </div>

                    <div class="col-md-6 col-12">
                        <label for="regConfirmPassword" class="form-label small text-muted-custom fw-semibold">Konfirmasi Password:</label>
                        <div class="input-group">
                            <input type="password" class="form-control border-custom" id="regConfirmPassword" placeholder="Ulangi password baru" required>
                            <button class="btn btn-outline-secondary border-custom" type="button" id="btnToggleRegConfirmPassword" style="border-left: none;">
                                <i class="fa-solid fa-eye text-primary"></i>
                            </button>
                        </div>
                    </div>

                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-primary w-100 py-2.5 rounded-3 fw-bold shadow-sm d-flex align-items-center justify-content-center gap-2">
                            <i class="fa-solid fa-user-plus"></i> Buat Akun Baru
                        </button>
                    </div>
                </form>

                <hr class="my-4 border-custom">

                <div class="text-center">
                    <span class="small text-muted-custom">Sudah punya akun? <a href="/login.php" class="text-decoration-none text-primary fw-semibold">Masuk Ke Akun Anda</a></span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Toggle Password Visibility
    $("#btnToggleRegPassword").click(function() {
        const passInput = $("#regPassword");
        const icon = $(this).find("i");
        if (passInput.attr("type") === "password") {
            passInput.attr("type", "text");
            icon.removeClass("fa-eye").addClass("fa-eye-slash");
        } else {
            passInput.attr("type", "password");
            icon.removeClass("fa-eye-slash").addClass("fa-eye");
        }
    });

    $("#btnToggleRegConfirmPassword").click(function() {
        const passInput = $("#regConfirmPassword");
        const icon = $(this).find("i");
        if (passInput.attr("type") === "password") {
            passInput.attr("type", "text");
            icon.removeClass("fa-eye").addClass("fa-eye-slash");
        } else {
            passInput.attr("type", "password");
            icon.removeClass("fa-eye-slash").addClass("fa-eye");
        }
    });

    $("#formRegister").submit(function(e) {
        e.preventDefault();

        const nama = $("#regNama").val();
        const username = $("#regUsername").val();
        const email = $("#regEmail").val();
        const phone = $("#regPhone").val();
        const password = $("#regPassword").val();
        const confirmPassword = $("#regConfirmPassword").val();

        // Pass Validation checks
        if (password.length < 6) {
            Swal.fire({ icon: 'warning', title: 'Validasi Gagal!', text: 'Password harus minimal 6 karakter!' });
            return;
        }

        if (password !== confirmPassword) {
            Swal.fire({ icon: 'warning', title: 'Validasi Gagal!', text: 'Konfirmasi password tidak cocok!' });
            return;
        }

        // Loader
        Swal.fire({
            title: 'Mendaftarkan Akun...',
            text: 'Mempersiapkan profil pelanggan Anda...',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading() }
        });

        $.ajax({
            url: "/api/register.php",
            method: "POST",
            data: {
                username: username,
                email: email,
                password: password,
                nama_lengkap: nama,
                no_hp: phone
            },
            success: function(resp) {
                Swal.close();
                if (resp.status === "success") {
                    Swal.fire({
                        icon: 'success',
                        title: 'Registrasi Berhasil!',
                        text: resp.message,
                        confirmButtonColor: '#2563EB'
                    }).then(() => {
                        window.location.href = "/login.php";
                    });
                }
            },
            error: function(xhr) {
                Swal.close();
                const err = xhr.responseJSON;
                Swal.fire({
                    icon: 'error',
                    title: 'Pendaftaran Gagal!',
                    text: err ? err.message : 'Terjadi kesalahan sistem.'
                });
            }
        });
    });
});
</script>

<?php
include 'includes/footer.php';
?>
