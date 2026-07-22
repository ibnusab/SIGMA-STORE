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
    <title>Sigma Store - Area Pelanggan</title>
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="/assets/css/style.css" rel="stylesheet">
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.all.min.js"></script>
    <script>
      if (!window.PHP_SESSION) {
        window.PHP_SESSION = { user: null };
      }
    </script>
    <!-- App Main Utilities -->
    <script src="/assets/js/app.js"></script>
</head>
<body class="bg-light">

<!-- Top navigation navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="/index.php">
            <div class="brand-logo brand-logo-small">Σ</div>
            <span class="fw-bold tracking-tight text-gradient mb-0" style="font-size: 1.25rem;">SIGMA <span style="color: #FFFFFF;">STORE</span></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#custNavbar" aria-controls="custNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="custNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link text-white fw-semibold" href="/index.php"><i class="fa fa-store small"></i> Storefront</a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-3">
                <span class="text-white small d-none d-md-inline" id="custHeaderGreetings">Halo, Pelanggan</span>
                <a href="/api/logout.php" class="btn btn-outline-danger btn-sm rounded"><i class="fa fa-sign-out"></i> Keluar</a>
            </div>
        </div>
    </div>
</nav>

<div class="container my-5">
    <div class="row g-4">
        <!-- Sidebar Navigation Drawer (Left row) -->
        <div class="col-lg-3 col-12">
            <div class="card-modern p-4">
                <div class="text-center mb-4">
                    <img src="https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&w=150&q=80" class="rounded-circle border p-1 bg-light mb-2 shadow-sm" style="width: 80px; height: 80px; object-fit: cover;" id="custPanelProfileImg">
                    <h5 class="fw-bold text-dark mb-0 text-truncate" id="custPanelProfileName">Budi Santoso</h5>
                    <span class="badge bg-primary-subtle text-primary small rounded px-2" id="custPanelProfileRole">Pelanggan</span>
                </div>

                <hr class="border-custom">

                <!-- Navigation List Links -->
                <ul class="nav flex-column gap-2 mt-3">
                    <li class="nav-item">
                        <a href="/customer/index.php" class="nav-link text-dark fw-semibold p-2.5 rounded d-flex align-items-center gap-2 bg-light shadow-sm" id="custLinkDashboard">
                            <i class="fa-solid fa-house-chimney text-primary"></i> Dashboard Ku
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/cart.php" class="nav-link text-dark fw-semibold p-2.5 rounded d-flex align-items-center gap-2 hover-light" id="custLinkCart">
                            <i class="fa-solid fa-cart-shopping text-primary"></i> Keranjang Belanja
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Main dashboard content section -->
        <div class="col-lg-9 col-12">
