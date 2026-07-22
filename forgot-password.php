<?php
include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-8 col-12">
            <div class="card-modern p-5 border-0 shadow">
                <div class="text-center mb-4">
                    <i class="fa-solid fa-lock-keyhole fs-1 text-primary mb-2"></i>
                    <h3 class="fw-bold text-gradient">Lupa Password?</h3>
                    <p class="text-muted-custom small">Masukkan alamat email terdaftar Anda untuk menerima tautan pemulihan sandi</p>
                </div>

                <form id="formForgotPassword">
                    <div class="mb-4">
                        <label for="forgotEmail" class="form-label small text-muted-custom fw-semibold">Alamat Email:</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-custom"><i class="fa-solid fa-envelope text-primary"></i></span>
                            <input type="email" class="form-control border-custom" id="forgotEmail" placeholder="Contoh: budi@gmail.com" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2.5 rounded-3 fw-bold shadow-sm d-flex align-items-center justify-content-center gap-2">
                        <i class="fa-solid fa-paper-plane"></i> Kirim Tautan Pemulihan
                    </button>
                    <a href="/login.php" class="btn btn-outline-secondary w-100 py-2 rounded-3 mt-2 btn-sm"><i class="fa-solid fa-arrow-left"></i> Kembali ke Login</a>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $("#formForgotPassword").submit(function(e) {
        e.preventDefault();

        const email = $("#forgotEmail").val();

        Swal.fire({
            title: 'Mengirim Email...',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading() }
        });

        // Simulate sending email (PHPMailer simulation in JS)
        setTimeout(() => {
            Swal.close();
            Swal.fire({
                icon: 'success',
                title: 'Email Terkirim!',
                text: `Tautan reset sandi telah sukses dikirim ke email: ${email}`,
                confirmButtonColor: '#2563EB'
            }).then(() => {
                window.location.href = "/reset-password.php";
            });
        }, 1500);
    });
});
</script>

<?php
include 'includes/footer.php';
?>
