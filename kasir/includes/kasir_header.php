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
    <title>Sigma Store - Kasir Point of Sales (POS)</title>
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
<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm py-3 border-bottom border-custom" style="background: #FFFFFF !important;">
    <div class="container-fluid px-lg-5">
        <a class="navbar-brand d-flex align-items-center gap-2" href="#">
            <div class="brand-logo brand-logo-small">Σ</div>
            <span class="fw-bold tracking-tight text-slate-900 mb-0" style="font-size: 1.25rem;">SIGMA <strong class="text-primary">POS</strong></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#kasirNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="kasirNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <span class="nav-link text-muted-custom small"><i class="fa fa-calendar-day"></i> Shift Aktif: <strong class="text-slate-800">Pagi (08:00 - 16:00)</strong></span>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-3">
                <span class="text-slate-700 small fw-bold" id="kasirHeaderGreetings">Operator: Kasir Toko</span>
                <a href="/api/logout.php" class="btn btn-outline-danger btn-sm rounded"><i class="fa fa-sign-out"></i> Keluar</a>
            </div>
        </div>
    </div>
</nav>

<div class="container-fluid px-lg-5 my-4">
