        </div> <!-- End Main Content area -->
    </div> <!-- End Row -->
</div> <!-- End Container -->

<!-- Bootstrap 5.3 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.all.min.js"></script>

<script>
$(document).ready(function() {
    const sessionUser = window.PHP_SESSION.user;
    
    // Auth Guard check
    if (!sessionUser) {
        Swal.fire({
            icon: 'warning',
            title: 'Wajib Login!',
            text: 'Silakan login terlebih dahulu untuk mengakses area member pelanggan.',
            timer: 2000,
            showConfirmButton: false,
            allowOutsideClick: false
        }).then(() => {
            window.location.href = "/login.php";
        });
        return;
    }

    // Bind real user details
    $("#custHeaderGreetings").text(`Selamat Datang, ${sessionUser.nama_lengkap}!`);
    $("#custPanelProfileName").text(sessionUser.nama_lengkap);

    // Active link highlighting
    const path = window.location.pathname;
    if (path.includes("cart.php")) {
        $("#custLinkCart").addClass("bg-light shadow-sm");
        $("#custLinkDashboard").removeClass("bg-light shadow-sm");
    }
});
</script>

</body>
</html>
