</div> <!-- End Main Wrapper fluid -->

<!-- Bootstrap 5.3 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.all.min.js"></script>

<script>
$(document).ready(function() {
    const sessionUser = window.PHP_SESSION.user;
    
    // Auth Guard check for Kasir or Admin
    if (!sessionUser || (sessionUser.role_name !== "kasir" && sessionUser.role_name !== "admin")) {
        Swal.fire({
            icon: 'error',
            title: 'Akses Ditolak!',
            text: 'Area ini hanya dapat diakses oleh Kasir atau Admin!',
            confirmButtonColor: '#2563EB',
            allowOutsideClick: false
        }).then(() => {
            window.location.href = "/login.php";
        });
        return;
    }

    $("#kasirHeaderGreetings").text(`Kasir: ${sessionUser.nama_lengkap}`);
});
</script>

</body>
</html>
