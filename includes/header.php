<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sigma Store - Premium E-Commerce</title>
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <!-- SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.min.css" rel="stylesheet">
    <!-- Custom Style -->
    <link href="/assets/css/style.css" rel="stylesheet">
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.all.min.js"></script>
    <script>
      // Emulation Bridge: if PHP session is not loaded (running in node server), use empty fallback
      // Node server.ts will automatically inject the session script.
      if (!window.PHP_SESSION) {
        window.PHP_SESSION = { user: null };
      }
    </script>
    <!-- App Main Utilities -->
    <script src="/assets/js/app.js"></script>
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="/index.php">
            <div class="brand-logo brand-logo-small">Σ</div>
            <span class="fw-bold tracking-tight text-gradient mb-0" style="font-size: 1.25rem;">SIGMA <span style="color: var(--text-color);">STORE</span></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <!-- Search bar -->
            <form class="d-flex mx-auto col-lg-5 col-12 my-2 my-lg-0" action="/index.php" method="GET">
                <div class="input-group">
                    <input class="form-control" type="search" placeholder="Cari gadget impianmu..." aria-label="Search" name="search" id="navbarSearch">
                    <button class="btn btn-primary" type="submit"><i class="fa fa-search"></i></button>
                </div>
            </form>
            
            <ul class="navbar-nav align-items-center ms-auto">
                <li class="nav-item">
                    <a class="nav-link position-relative px-3" href="/cart.php">
                        <i class="fa-solid fa-cart-shopping fs-5"></i>
                        <span id="cartBadgeCount" class="cart-badge" style="display: none;">0</span>
                    </a>
                </li>
                <li class="nav-item px-2">
                    <a class="nav-link" href="#" id="btnToggleDarkMode">
                        <i id="darkModeIcon" class="fa-solid fa-moon fs-5"></i>
                    </a>
                </li>
                
                <!-- Dynamic Session-Based Navigation -->
                <li class="nav-item dropdown ms-2" id="navProfileDropdown">
                    <!-- Loaded dynamically via javascript -->
                    <a class="btn btn-outline-primary d-flex align-items-center gap-2" href="/login.php" id="navLoginBtn">
                        <i class="fa-solid fa-right-to-bracket"></i> Login
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<script>
$(document).ready(function() {
    const user = window.PHP_SESSION.user;
    if (user) {
        let dashboardUrl = "/index.php";
        if (user.role_name === "admin") dashboardUrl = "/admin/index.php";
        if (user.role_name === "kasir") dashboardUrl = "/kasir/index.php";

        const dropdownHtml = `
            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&w=100&q=80" alt="Avatar" class="rounded-circle" style="width: 32px; height: 32px; object-fit: cover;">
                <span class="fw-medium d-none d-sm-inline">${user.nama_lengkap}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end card-modern border-0 mt-2 p-2 shadow-sm" aria-labelledby="userDropdown">
                <li><h6 class="dropdown-header text-muted-custom">Role: ${user.role_name.toUpperCase()}</h6></li>
                <li><a class="dropdown-item py-2" href="${dashboardUrl}"><i class="fa-solid fa-chart-line me-2 text-primary"></i> Dashboard</a></li>
                <li><a class="dropdown-item py-2" href="/customer/index.php"><i class="fa-solid fa-user me-2 text-primary"></i> Profil Saya</a></li>
                <li><hr class="dropdown-divider border-custom"></li>
                <li><a class="dropdown-item py-2 text-danger" href="/api/logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i> Keluar</a></li>
            </ul>
        `;
        $("#navProfileDropdown").html(dropdownHtml);
    }
});
</script>
