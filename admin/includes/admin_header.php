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
    <title>Sigma Store - Admin Control Center</title>
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="/assets/css/style.css" rel="stylesheet">
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.all.min.js"></script>
    <script>
      // Emulation session validation
      if (!window.PHP_SESSION) {
        window.PHP_SESSION = { user: null };
      }
    </script>
    <!-- App Main Utilities -->
    <script src="/assets/js/app.js"></script>
</head>
<body>

<div class="d-flex position-relative">
    <!-- Sidebar Backdrop Overlay for Mobile -->
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- Sticky Sidebar -->
    <aside class="sidebar d-flex flex-column justify-content-between py-4 shadow-sm" id="adminSidebar">
        <div>
            <!-- Sidebar Brand header -->
            <div class="sidebar-brand-header px-4 py-3 mb-3 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3 sidebar-brand-content">
                    <div class="brand-logo brand-logo-small flex-shrink-0">Σ</div>
                    <div class="brand-text">
                        <h5 class="fw-bold tracking-tight text-white mb-0" style="font-size: 1.15rem; letter-spacing: -0.025em;">SIGMA <span class="text-primary">STORE</span></h5>
                        <span class="small text-uppercase fw-semibold" style="color: #64748B; font-size: 0.65rem; letter-spacing: 0.1em;">ADMIN PANEL</span>
                    </div>
                </div>
                <!-- Close Button for Mobile -->
                <button class="btn btn-sm text-muted d-lg-none p-1 border-0" id="btnCloseSidebarMobile" aria-label="Tutup Sidebar">
                    <i class="fa-solid fa-xmark fs-5 text-white"></i>
                </button>
            </div>

            <!-- Nav links -->
            <ul class="nav flex-column gap-1">
                <li class="nav-item">
                    <a class="nav-link" href="/admin/index.php" id="linkDashboard" title="Dashboard">
                        <i class="fa-solid fa-chart-pie"></i>
                        <span class="nav-text">Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/admin/produk.php" id="linkProduk" title="Produk">
                        <i class="fa-solid fa-boxes-stacked"></i>
                        <span class="nav-text">Produk</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/admin/kategori.php" id="linkKategori" title="Kategori">
                        <i class="fa-solid fa-list-ul"></i>
                        <span class="nav-text">Kategori</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/admin/brand.php" id="linkBrand" title="Brand">
                        <i class="fa-solid fa-tag"></i>
                        <span class="nav-text">Brand</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/admin/pesanan.php" id="linkPesanan" title="Pesanan">
                        <i class="fa-solid fa-receipt"></i>
                        <span class="nav-text">Pesanan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/admin/customer.php" id="linkCustomer" title="Customers">
                        <i class="fa-solid fa-users"></i>
                        <span class="nav-text">Customers</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/admin/users.php" id="linkUsers" title="Kelola User">
                        <i class="fa-solid fa-user-gear"></i>
                        <span class="nav-text">Kelola User</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/admin/laporan.php" id="linkLaporan" title="Laporan">
                        <i class="fa-solid fa-chart-line"></i>
                        <span class="nav-text">Laporan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/admin/promo.php" id="linkPromo" title="Voucher & Banner">
                        <i class="fa-solid fa-ticket"></i>
                        <span class="nav-text">Voucher & Banner</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/admin/setting.php" id="linkSetting" title="Pengaturan">
                        <i class="fa-solid fa-sliders"></i>
                        <span class="nav-text">Pengaturan</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- Sidebar footer -->
        <div class="sidebar-footer px-3 pt-3">
            <div class="d-flex align-items-center gap-2 mb-3 admin-profile-container">
                <img src="https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&w=100&q=80" class="rounded-circle flex-shrink-0" style="width: 38px; height: 38px; object-fit: cover;">
                <div class="admin-profile-info">
                    <h6 class="fw-bold mb-0 text-white text-truncate" style="max-width: 130px;" id="adminSidebarName">Super Admin</h6>
                    <span class="small text-uppercase" style="color: #64748B; font-size: 0.75rem;">Admin</span>
                </div>
            </div>
            <a href="/api/logout.php" class="btn btn-outline-danger btn-sm w-100 rounded py-2 d-flex align-items-center justify-content-center gap-2 btn-logout-sidebar" style="border-color: #1E293B; color: #94A3B8;" title="Keluar Akun">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span class="logout-text">Keluar</span>
            </a>
        </div>
    </aside>

    <!-- Main Workspace Content Area -->
    <div class="flex-fill bg-light min-vh-100 p-lg-5 p-4 overflow-hidden" id="adminMainContent">
        <!-- Top navbar search/theme indicators -->
        <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom border-custom">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light border shadow-sm" id="btnToggleSidebar" title="Buka/Tutup Sidebar Menu" style="width: 42px; height: 42px; padding: 0; display: inline-flex; align-items: center; justify-content: center; border-radius: 10px;">
                    <i class="fa-solid fa-bars fs-5 text-dark"></i>
                </button>
                <div>
                    <h4 class="fw-bold mb-0" id="adminPageTitle">Control Panel</h4>
                    <p class="text-muted-custom small mb-0" id="adminPageSubtitle">Kelola e-commerce Sigma Store</p>
                </div>
            </div>
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light border rounded-circle shadow-sm" id="btnToggleDarkMode" title="Ganti Mode Gelap/Terang" style="width: 40px; height: 40px; padding:0;">
                    <i id="darkModeIcon" class="fa-solid fa-moon"></i>
                </button>
                <a href="/index.php" class="btn btn-primary btn-sm rounded px-3" target="_blank">
                    <i class="fa-solid fa-globe me-1"></i> Toko Online
                </a>
            </div>
        </div>
