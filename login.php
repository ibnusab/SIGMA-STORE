<?php
include 'includes/header.php';
?>

<div class="container my-5 animate-fade-in">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-8 col-12">
            <div class="card-modern p-4 p-md-5 border-0 shadow-lg rounded-4">
                <div class="text-center mb-4">
                    <div class="brand-logo brand-logo-large mx-auto mb-3 shadow-sm">Σ</div>
                    <h3 class="fw-bold text-gradient mb-1">SIGMA STORE</h3>
                    <p class="text-muted-custom small mb-0" id="loginSubTitle">Silakan pilih jenis akun untuk masuk</p>
                </div>

                <!-- Custom Role Switcher Tabs -->
                <div class="login-role-tab mb-4">
                    <button type="button" id="tabPembeli" class="login-role-btn active">
                        <i class="fa-solid fa-cart-shopping"></i> Pembeli
                    </button>
                    <button type="button" id="tabPenjual" class="login-role-btn">
                        <i class="fa-solid fa-user-shield"></i> Penjual / Staff
                    </button>
                </div>

                <!-- Quick Login Suggestions -->
                <div class="mb-4" id="quickLoginSection">
                    <p class="small text-muted-custom fw-bold mb-2 d-flex align-items-center gap-1">
                        <i class="fa-solid fa-bolt text-warning"></i> Masuk Cepat (Satu Klik):
                    </p>
                    
                    <div id="quickPembeliContainer">
                        <button type="button" class="quick-login-card btn-quick-login" data-username="budi" data-password="password">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fa-solid fa-user-check text-primary fs-5"></i>
                                <div>
                                    <strong class="text-dark d-block">Budi Santoso</strong>
                                    <small class="text-muted">Akun Pembeli (Customer)</small>
                                </div>
                            </div>
                            <span class="badge bg-primary-subtle text-primary fw-semibold px-2.5 py-1.5 rounded-pill">Masuk <i class="fa-solid fa-arrow-right ms-1"></i></span>
                        </button>
                    </div>

                    <div id="quickPenjualContainer" style="display: none;" class="d-flex flex-column gap-2">
                        <button type="button" class="quick-login-card btn-quick-login" data-username="admin" data-password="password">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fa-solid fa-shield-halved text-danger fs-5"></i>
                                <div>
                                    <strong class="text-dark d-block">Super Admin</strong>
                                    <small class="text-muted">Owner / Administrator Utama</small>
                                </div>
                            </div>
                            <span class="badge bg-danger-subtle text-danger fw-semibold px-2.5 py-1.5 rounded-pill">Masuk <i class="fa-solid fa-arrow-right ms-1"></i></span>
                        </button>

                        <button type="button" class="quick-login-card btn-quick-login" data-username="kasir1" data-password="password">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fa-solid fa-cash-register text-success fs-5"></i>
                                <div>
                                    <strong class="text-dark d-block">Kasir Sigma</strong>
                                    <small class="text-muted">Staff Penjualan POS</small>
                                </div>
                            </div>
                            <span class="badge bg-success-subtle text-success fw-semibold px-2.5 py-1.5 rounded-pill">Masuk <i class="fa-solid fa-arrow-right ms-1"></i></span>
                        </button>
                    </div>
                </div>

                <div class="text-center position-relative my-4">
                    <hr class="border-custom">
                    <span class="position-absolute top-50 start-50 translate-middle bg-white px-3 text-muted-custom small fw-semibold">ATAU LOGIN MANUAL</span>
                </div>

                <form id="formLogin">
                    <div class="mb-3">
                        <label for="loginUsername" class="form-label small text-muted-custom fw-semibold">Username / Email:</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-custom"><i class="fa-solid fa-user text-primary"></i></span>
                            <input type="text" class="form-control border-custom py-2" id="loginUsername" placeholder="Username Pembeli (e.g. budi)" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="loginPassword" class="form-label small text-muted-custom fw-semibold mb-0">Password:</label>
                            <a href="/forgot-password.php" class="small text-decoration-none text-primary fw-semibold">Lupa Password?</a>
                        </div>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-custom"><i class="fa-solid fa-lock text-primary"></i></span>
                            <input type="password" class="form-control border-custom py-2" id="loginPassword" placeholder="Masukkan password Anda" required>
                            <button class="btn btn-outline-secondary border-custom" type="button" id="btnTogglePassword" style="border-left: none;">
                                <i class="fa-solid fa-eye text-primary"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="loginRemember" checked>
                        <label class="form-check-label small text-muted-custom" for="loginRemember">Ingat Saya di perangkat ini</label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2.5 rounded-3 fw-bold shadow-sm d-flex align-items-center justify-content-center gap-2">
                        <i class="fa-solid fa-right-to-bracket"></i> Masuk Sekarang
                    </button>
                </form>

                <hr class="my-4 border-custom">

                <div class="text-center" id="registerPromptContainer">
                    <span class="small text-muted-custom">Belum memiliki akun Pembeli? <a href="/register.php" class="text-decoration-none text-primary fw-bold">Daftar Akun Baru</a></span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Toggle Password Visibility
    $("#btnTogglePassword").click(function() {
        const passInput = $("#loginPassword");
        const icon = $(this).find("i");
        if (passInput.attr("type") === "password") {
            passInput.attr("type", "text");
            icon.removeClass("fa-eye").addClass("fa-eye-slash");
        } else {
            passInput.attr("type", "password");
            icon.removeClass("fa-eye-slash").addClass("fa-eye");
        }
    });

    // Check if user is already logged in
    if (window.PHP_SESSION && window.PHP_SESSION.user) {
        let redirectUrl = "/index.php";
        const role = window.PHP_SESSION.user.role_name;
        if (role === "admin") redirectUrl = "/admin/index.php";
        if (role === "kasir") redirectUrl = "/kasir/index.php";
        window.location.href = redirectUrl;
    }

    // Tab switcher logic
    $("#tabPembeli").click(function() {
        $(this).addClass("active");
        $("#tabPenjual").removeClass("active");
        
        $("#quickPembeliContainer").show();
        $("#quickPenjualContainer").hide();
        $("#loginUsername").attr("placeholder", "Username Pembeli (e.g. budi)");
        $("#loginSubTitle").text("Masuk sebagai Pembeli untuk berbelanja gadget premium");
        $("#registerPromptContainer").show();
    });

    $("#tabPenjual").click(function() {
        $(this).addClass("active");
        $("#tabPembeli").removeClass("active");
        
        $("#quickPembeliContainer").hide();
        $("#quickPenjualContainer").show();
        $("#loginUsername").attr("placeholder", "Username Penjual / Admin / Kasir");
        $("#loginSubTitle").text("Masuk sebagai Penjual/Staff untuk mengelola pesanan & produk");
        $("#registerPromptContainer").hide(); // Register is only for buyers
    });

    // Quick Login click handler
    $(document).on("click", ".btn-quick-login", function() {
        const username = $(this).data("username");
        const password = $(this).data("password");
        
        $("#loginUsername").val(username);
        $("#loginPassword").val(password);
        
        $("#formLogin").submit();
    });

    $("#formLogin").submit(function(e) {
        e.preventDefault();

        const username = $("#loginUsername").val();
        const password = $("#loginPassword").val();

        // Show loading spinner
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Memverifikasi...',
                text: 'Mengecek kredensial akun Anda...',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading() }
            });
        }

        $.ajax({
            url: "/api/login.php",
            method: "POST",
            data: {
                username: username,
                password: password
            },
            success: function(resp) {
                if (typeof Swal !== 'undefined') {
                    Swal.close();
                    Swal.fire({
                        icon: 'success',
                        title: 'Login Berhasil!',
                        text: resp.message,
                        timer: 1200,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = resp.redirect;
                    });
                } else {
                    window.location.href = resp.redirect;
                }
            },
            error: function(xhr) {
                if (typeof Swal !== 'undefined') {
                    Swal.close();
                    const err = xhr.responseJSON;
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Masuk!',
                        text: err ? err.message : 'Username atau password salah!'
                    });
                } else {
                    alert('Username atau password salah!');
                }
            }
        });
    });
});
</script>

<?php
include 'includes/footer.php';
?>
