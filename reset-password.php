<?php
include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-8 col-12">
            <div class="card-modern p-5 border-0 shadow">
                <div class="text-center mb-4">
                    <i class="fa-solid fa-key-skeleton fs-1 text-primary mb-2"></i>
                    <h3 class="fw-bold text-gradient">Setel Ulang Password</h3>
                    <p class="text-muted-custom small">Masukkan password baru yang gampang diingat namun tetap aman</p>
                </div>

                <form id="formResetPassword">
                    <div class="mb-3">
                        <label for="resetPass" class="form-label small text-muted-custom fw-semibold">Password Baru:</label>
                        <div class="input-group">
                            <input type="password" class="form-control border-custom" id="resetPass" placeholder="Minimal 6 karakter" required>
                            <button class="btn btn-outline-secondary border-custom" type="button" id="btnToggleResetPass" style="border-left: none;">
                                <i class="fa-solid fa-eye text-primary"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="resetConfirmPass" class="form-label small text-muted-custom fw-semibold">Konfirmasi Password Baru:</label>
                        <div class="input-group">
                            <input type="password" class="form-control border-custom" id="resetConfirmPass" placeholder="Ulangi password baru" required>
                            <button class="btn btn-outline-secondary border-custom" type="button" id="btnToggleResetConfirmPass" style="border-left: none;">
                                <i class="fa-solid fa-eye text-primary"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2.5 rounded-3 fw-bold shadow-sm">
                        Simpan Sandi Baru
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Toggle Password Visibility
    $("#btnToggleResetPass").click(function() {
        const passInput = $("#resetPass");
        const icon = $(this).find("i");
        if (passInput.attr("type") === "password") {
            passInput.attr("type", "text");
            icon.removeClass("fa-eye").addClass("fa-eye-slash");
        } else {
            passInput.attr("type", "password");
            icon.removeClass("fa-eye-slash").addClass("fa-eye");
        }
    });

    $("#btnToggleResetConfirmPass").click(function() {
        const passInput = $("#resetConfirmPass");
        const icon = $(this).find("i");
        if (passInput.attr("type") === "password") {
            passInput.attr("type", "text");
            icon.removeClass("fa-eye").addClass("fa-eye-slash");
        } else {
            passInput.attr("type", "password");
            icon.removeClass("fa-eye-slash").addClass("fa-eye");
        }
    });

    $("#formResetPassword").submit(function(e) {
        e.preventDefault();

        const pass = $("#resetPass").val();
        const confPass = $("#resetConfirmPass").val();

        if (pass.length < 6) {
            Swal.fire({ icon: 'warning', title: 'Validasi!', text: 'Sandi harus minimal 6 karakter!' });
            return;
        }

        if (pass !== confPass) {
            Swal.fire({ icon: 'warning', title: 'Validasi!', text: 'Konfirmasi password baru tidak cocok!' });
            return;
        }

        Swal.fire({
            title: 'Memproses setel ulang...',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading() }
        });

        setTimeout(() => {
            Swal.close();
            Swal.fire({
                icon: 'success',
                title: 'Password Diperbarui!',
                text: 'Sandi baru berhasil disimpan. Silakan masuk kembali.',
                confirmButtonColor: '#2563EB'
            }).then(() => {
                window.location.href = "/login.php";
            });
        }, 1500);
    });
});
</script>

<?php
include 'includes/footer.php';
?>
