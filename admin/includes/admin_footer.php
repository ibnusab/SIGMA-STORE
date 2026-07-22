    </div> <!-- End Main Content Area -->
</div> <!-- End Wrapper D-flex -->

<!-- Bootstrap 5.3 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.all.min.js"></script>
<!-- DataTables JS & Bootstrap bindings -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
$(document).ready(function() {
    // Check if user is logged in and authorized as admin
    const sessionUser = window.PHP_SESSION.user;
    
    if (!sessionUser || sessionUser.role_name !== "admin") {
        Swal.fire({
            icon: 'error',
            title: 'Akses Ditolak!',
            text: 'Area ini hanya dapat diakses oleh Administrator!',
            confirmButtonColor: '#2563EB',
            allowOutsideClick: false
        }).then(() => {
            window.location.href = "/login.php";
        });
        return;
    }

    // Set Admin full name on sidebar
    $("#adminSidebarName").text(sessionUser.nama_lengkap);

    // Toggle mobile sidebar
    $(document).on("click", "#btnToggleSidebar", function() {
        $("#adminSidebar").addClass("show-sidebar");
        if ($("#adminSidebarBackdrop").length === 0) {
            $("body").append('<div id="adminSidebarBackdrop" class="sidebar-backdrop"></div>');
        }
        setTimeout(() => {
            $("#adminSidebarBackdrop").addClass("show-sidebar");
        }, 10);
    });

    $(document).on("click", "#adminSidebarBackdrop", function() {
        $("#adminSidebar").removeClass("show-sidebar");
        $("#adminSidebarBackdrop").removeClass("show-sidebar");
        setTimeout(() => {
            $("#adminSidebarBackdrop").remove();
        }, 300);
    });

    // Dynamic Active sidebar link helper based on URL path
    const path = window.location.pathname;
    if (path.includes("produk.php")) {
        $("#linkProduk").addClass("active");
    } else if (path.includes("kategori.php")) {
        $("#linkKategori").addClass("active");
    } else if (path.includes("brand.php")) {
        $("#linkBrand").addClass("active");
    } else if (path.includes("pesanan.php")) {
        $("#linkPesanan").addClass("active");
    } else if (path.includes("customer.php")) {
        $("#linkCustomer").addClass("active");
    } else if (path.includes("laporan.php")) {
        $("#linkLaporan").addClass("active");
    } else if (path.includes("promo.php")) {
        $("#linkPromo").addClass("active");
    } else if (path.includes("setting.php")) {
        $("#linkSetting").addClass("active");
    } else {
        $("#linkDashboard").addClass("active");
    }
});
</script>

</body>
</html>
